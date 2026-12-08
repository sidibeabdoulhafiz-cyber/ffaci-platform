<?php

namespace Tests\Feature;

use App\Livewire\FormulaireInscription;
use App\Livewire\InscriptionNewsletter;
use App\Livewire\Pages\Contact;
use App\Mail\ConfirmationNewsletter;
use App\Models\AbonneNewsletter;
use App\Models\Edition;
use App\Models\ParametreSite;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class FormulairesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('contact:127.0.0.1');
        RateLimiter::clear('newsletter:127.0.0.1');
    }

    public function test_contact_honeypot_sends_nothing(): void
    {
        Mail::fake();
        ParametreSite::current()->update(['email_contact' => 'comite@example.test']);

        Livewire::test(Contact::class)
            ->set('nom', 'Bot')->set('email', 'bot@example.test')->set('message', 'spam')
            ->set('site_web', 'http://spam.example')
            ->call('envoyer')
            ->assertSet('envoye', true);

        Mail::assertNothingOutgoing();
    }

    public function test_contact_is_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < Contact::LIMITE_ENVOIS; $i++) {
            Livewire::test(Contact::class)
                ->set('nom', 'Awa')->set('email', 'awa@example.test')->set('sujet', 'Autre demande')->set('message', 'Bonjour, une question.')
                ->call('envoyer')
                ->assertHasNoErrors();
        }

        Livewire::test(Contact::class)
            ->set('nom', 'Awa')->set('email', 'awa@example.test')->set('sujet', 'Autre demande')->set('message', 'Bonjour, une question.')
            ->call('envoyer')
            ->assertHasErrors('message')
            ->assertSet('envoye', false);
    }

    public function test_signup_requires_consent_and_stores_it(): void
    {
        $edition = Edition::create([
            'annee' => 2027, 'nom' => '5e', 'slug' => 'ffaci-2027',
            'date_debut' => now()->addMonth(), 'statut' => 'active', 'est_courante' => true,
        ]);
        $parcours = Parcours::create(['edition_id' => $edition->id, 'nom' => '5 km', 'distance' => '5', 'actif' => true, 'ordre' => 1]);
        $pays = Pays::create(['nom' => "Côte d'Ivoire", 'code_iso' => 'CI', 'indicatif_telephone' => '+225']);

        $form = Livewire::test(FormulaireInscription::class)
            ->set('nom', 'Koné')->set('prenom', 'Awa')->set('whatsapp', '0700000000')
            ->set('sexe', 'femme')->set('parcours_id', $parcours->id)->set('pays_id', $pays->id);

        $form->call('inscrire')->assertHasErrors(['consentement' => 'accepted']);
        $this->assertSame(0, Participant::count());

        $form->set('consentement', true)->call('inscrire')->assertHasNoErrors();
        $this->assertNotNull(Participant::first()->consentement_at);
    }

    public function test_newsletter_double_opt_in_and_unsubscribe(): void
    {
        Mail::fake();
        Http::fake(['api.brevo.com/*' => Http::response([], 201)]);
        config(['services.brevo.key' => 'test-key', 'services.brevo.list_id' => '7']);

        Livewire::test(InscriptionNewsletter::class)
            ->set('email', 'Awa@Example.test')
            ->call('inscrire')
            ->assertSet('envoye', true);

        $abonne = AbonneNewsletter::firstWhere('email', 'awa@example.test');
        $this->assertNotNull($abonne);
        $this->assertFalse($abonne->estActif());
        Mail::assertSent(ConfirmationNewsletter::class, fn ($m) => $m->hasTo('awa@example.test'));
        Http::assertNothingSent();

        $this->get(route('newsletter.confirmer', $abonne->token))->assertOk()->assertSee('Inscription confirmée');
        $this->assertTrue($abonne->fresh()->estActif());
        Http::assertSent(fn ($r) => $r->url() === 'https://api.brevo.com/v3/contacts' && $r['listIds'] === [7]);

        $this->get(route('newsletter.desinscrire', $abonne->token))->assertOk()->assertSee('Désinscription prise en compte');
        $this->assertFalse($abonne->fresh()->estActif());
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/contacts/lists/7/contacts/remove'));
    }

    public function test_newsletter_without_list_configured_still_works_locally(): void
    {
        Mail::fake();
        Http::fake();
        config(['services.brevo.key' => null, 'services.brevo.list_id' => null]);

        Livewire::test(InscriptionNewsletter::class)->set('email', 'a@example.test')->call('inscrire');
        $this->get(route('newsletter.confirmer', AbonneNewsletter::first()->token))->assertOk();

        Http::assertNothingSent();
    }

    public function test_unknown_newsletter_token_is_404(): void
    {
        $this->get('/newsletter/confirmer/inconnu')->assertNotFound();
    }
}
