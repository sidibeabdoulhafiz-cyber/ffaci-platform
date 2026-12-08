<?php

namespace Tests\Feature;

use App\Jobs\EnvoyerAnnonceWhatsApp;
use App\Livewire\FormulaireInscription;
use App\Mail\AnnonceMail;
use App\Mail\RecuInscriptionMail;
use App\Models\AbonneNewsletter;
use App\Models\Annonce;
use App\Models\ContactExclu;
use App\Models\Edition;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class InscriptionsEtCommunicationTest extends TestCase
{
    use RefreshDatabase;

    private Edition $edition;

    private Parcours $parcours;

    private Pays $pays;

    protected function setUp(): void
    {
        parent::setUp();
        $this->edition = Edition::create([
            'annee' => 2027, 'nom' => '5e', 'slug' => 'ffaci-2027',
            'date_debut' => now()->addMonth(), 'statut' => 'active', 'est_courante' => true,
        ]);
        $this->parcours = Parcours::create(['edition_id' => $this->edition->id, 'nom' => '5 km', 'distance' => '5', 'actif' => true, 'ordre' => 1]);
        $this->pays = Pays::create(['nom' => "Côte d'Ivoire", 'code_iso' => 'CI', 'indicatif_telephone' => '+225']);
    }

    private function participant(array $attrs = []): Participant
    {
        return Participant::create($attrs + [
            'edition_id' => $this->edition->id, 'parcours_id' => $this->parcours->id, 'pays_id' => $this->pays->id,
            'nom' => 'Koné', 'prenom' => 'Awa', 'whatsapp' => '0700000000', 'sexe' => 'femme',
        ]);
    }

    public function test_closed_registrations_keep_the_page_online_with_the_message(): void
    {
        $this->edition->update(['inscriptions_ouvertes' => false, 'message_inscriptions_fermees' => 'Rendez-vous le jour J !']);

        $this->get('/inscription')
            ->assertOk()
            ->assertSee('Inscriptions fermées')
            ->assertSee('Rendez-vous le jour J !')
            ->assertDontSee('chat.whatsapp.com', false) // the group is for registered participants
            ->assertDontSee('Valider mon inscription')
            ->assertDontSee('noindex', false);

        $this->get('/sitemap.xml')->assertSee('<loc>https://www.coffaci.com/inscription</loc>', false);
    }

    public function test_registrations_close_automatically_at_the_closing_date(): void
    {
        $this->edition->update(['cloture_inscriptions_at' => now()->subMinute()]);
        $this->assertFalse($this->edition->fresh()->inscriptionsSontOuvertes());

        Livewire::test(FormulaireInscription::class)
            ->set('nom', 'Koné')->set('prenom', 'Awa')->set('whatsapp', '0700000000')
            ->set('sexe', 'femme')->set('parcours_id', $this->parcours->id)->set('pays_id', $this->pays->id)
            ->set('consentement', true)
            ->call('inscrire')
            ->assertHasErrors('general');

        $this->assertSame(0, Participant::count());
    }

    public function test_programme_page_exists_without_any_edition(): void
    {
        Edition::query()->delete();

        $this->get('/programme')->assertOk()->assertSee('Programme des Foulées des Forces Armées');
        $this->get('/inscription')->assertOk()->assertSee('Inscriptions fermées');
    }

    public function test_receipt_is_emailed_after_registration_and_reachable_by_signed_link(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        Livewire::test(FormulaireInscription::class)
            ->set('nom', 'Koné')->set('prenom', 'Awa')->set('whatsapp', '0700000000')->set('email', 'awa@example.test')
            ->set('sexe', 'femme')->set('parcours_id', $this->parcours->id)->set('pays_id', $this->pays->id)
            ->set('consentement', true)
            ->call('inscrire')
            ->assertHasNoErrors()
            ->assertSee('Rejoindre le groupe WhatsApp');

        $p = Participant::first();
        Mail::assertSent(RecuInscriptionMail::class, fn ($m) => $m->hasTo('awa@example.test'));
        $this->assertSame('envoye', \App\Models\EnvoiDestinataire::where('participant_id', Participant::first()->id)->value('statut'));

        $this->get($p->urlRecu())->assertOk()->assertSee($p->numero_inscription)->assertSee('noindex', false);
        $this->get('/inscription/recu/'.$p->numero_inscription)->assertForbidden();
    }

    public function test_receipt_goes_out_on_whatsapp_once_connected(): void
    {
        Mail::fake();
        Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'x']]])]);
        config([
            'services.whatsapp.token' => 't', 'services.whatsapp.phone_number_id' => '123',
            'services.whatsapp.modeles.recu' => 'recu_inscription',
        ]);

        $p = $this->participant();
        (new \App\Jobs\EnvoyerRecuInscription($p))->handle(app(\App\Services\EnvoiRecus::class));

        Http::assertSent(fn ($r) => str_contains($r->url(), '/123/messages')
            && $r['to'] === '2250700000000'
            && $r['template']['name'] === 'recu_inscription'
            && $r['template']['components'][0]['parameters'][1]['text'] === $p->numero_inscription);
    }

    public function test_whatsapp_numbers_are_normalised(): void
    {
        $this->assertSame('2250700000000', WhatsAppService::numeroInternational('07 00 00 00 00', '+225'));
        $this->assertSame('2250700000000', WhatsAppService::numeroInternational('+225 07 00 00 00 00', '+33'));
        $this->assertSame('33612345678', WhatsAppService::numeroInternational('0033612345678', '+225'));
    }

    public function test_registration_numbers_stay_unique_after_a_deletion(): void
    {
        $a = $this->participant();
        $b = $this->participant(['whatsapp' => '0711111111']);
        $a->delete();

        $c = $this->participant(['whatsapp' => '0722222222']);
        $this->assertNotSame($b->numero_inscription, $c->numero_inscription);
    }

    public function test_announcement_reaches_past_participants_and_subscribers_minus_opt_outs(): void
    {
        Mail::fake();
        $this->participant(['email' => 'ancien@example.test']);
        $this->participant(['email' => 'Ancien@Example.test', 'whatsapp' => '0711111111']); // duplicate
        $this->participant(['email' => 'refus@example.test', 'whatsapp' => '0722222222', 'accepte_communications' => false]);
        $this->participant(['email' => 'parti@example.test', 'whatsapp' => '0733333333']);
        ContactExclu::create(['email' => 'parti@example.test']);
        AbonneNewsletter::create(['email' => 'abonne@example.test', 'confirme_at' => now()]);
        AbonneNewsletter::create(['email' => 'attente@example.test']);

        $annonce = Annonce::create(['sujet' => 'Inscriptions ouvertes', 'message' => 'Bonjour']);
        $this->assertEqualsCanonicalizing(['ancien@example.test', 'abonne@example.test'], $annonce->destinataires()->all());

        $res = $annonce->envoyer();
        $this->assertSame(2, $res['emails']);
        Mail::assertQueued(AnnonceMail::class, 2);
        $this->assertNotNull($annonce->fresh()->envoyee_at);
    }

    public function test_announcement_whatsapp_channel_queues_one_message_per_number(): void
    {
        Mail::fake();
        Queue::fake();
        config([
            'services.whatsapp.token' => 't', 'services.whatsapp.phone_number_id' => '123',
            'services.whatsapp.modeles.annonce' => 'ouverture_inscriptions',
        ]);
        $this->participant();
        $this->participant(['whatsapp' => '+2250700000000', 'nom' => 'Autre']); // same number
        $this->participant(['whatsapp' => '0711111111', 'accepte_communications' => false]);

        $res = Annonce::create(['sujet' => 's', 'message' => 'm', 'envoyer_whatsapp' => true])->envoyer();

        $this->assertSame(1, $res['whatsapp']);
        Queue::assertPushed(EnvoyerAnnonceWhatsApp::class, 1);
    }

    public function test_announcement_unsubscribe_link_excludes_the_address(): void
    {
        $url = URL::signedRoute('communication.desinscrire', ['email' => 'Awa@Example.test']);

        $this->get($url)->assertOk()->assertSee('Désinscription prise en compte');
        $this->assertTrue(ContactExclu::where('email', 'awa@example.test')->exists());
        $this->get('/communication/desinscription?email=awa@example.test')->assertForbidden();
    }

    public function test_legal_pages_and_footer_links(): void
    {
        foreach (['mentions-legales' => 'Mentions légales', 'confidentialite' => 'Politique de confidentialité', 'cookies' => 'Politique de cookies'] as $page => $titre) {
            $this->get('/'.$page)->assertOk()->assertSee($titre);
        }

        $this->get('/')
            ->assertSee('/confidentialite', false)
            ->assertDontSee('chat.whatsapp.com', false); // shown to participants only, after registering
    }

    public function test_back_office_pages_open(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/editions', '/admin/editions/'.$this->edition->id.'/edit', '/admin/participants',
            '/admin/annonces', '/admin/annonces/create', '/admin/pages-legales', '/admin/referencement',
            '/admin/abonnes', '/admin/parametres-site'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
