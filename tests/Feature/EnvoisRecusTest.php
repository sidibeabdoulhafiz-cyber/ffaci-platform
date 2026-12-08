<?php

namespace Tests\Feature;

use App\Filament\Resources\Envois\Pages\SuiviEnvoi;
use App\Filament\Resources\Participants\Pages\ListParticipants;
use App\Mail\RecuInscriptionMail;
use App\Models\Edition;
use App\Models\Envoi;
use App\Models\EnvoiDestinataire;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use App\Models\User;
use App\Services\EnvoiRecus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class EnvoisRecusTest extends TestCase
{
    use RefreshDatabase;

    private Edition $edition;

    protected function setUp(): void
    {
        parent::setUp();
        $this->edition = Edition::create(['annee' => 2027, 'nom' => '6e', 'slug' => 'ffaci-2027', 'date_debut' => now()->addMonth(), 'statut' => 'active', 'est_courante' => true]);
        $parcours = Parcours::create(['edition_id' => $this->edition->id, 'nom' => '5 km', 'distance' => '5', 'actif' => true, 'ordre' => 1]);
        $pays = Pays::create(['nom' => "Côte d'Ivoire", 'code_iso' => 'CI', 'indicatif_telephone' => '+225']);

        foreach ([['Awa', 'awa@example.test'], ['Yao', 'yao@example.test'], ['Ama', null]] as $n => [$prenom, $email]) {
            Participant::create([
                'edition_id' => $this->edition->id, 'parcours_id' => $parcours->id, 'pays_id' => $pays->id,
                'nom' => 'Test', 'prenom' => $prenom, 'email' => $email, 'whatsapp' => '+22507000000'.$n,
                'sexe' => 'femme', 'consentement_at' => now(),
            ]);
        }
    }

    public function test_campaign_sends_each_message_and_records_its_channel_and_status(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $service = app(EnvoiRecus::class);
        $envoi = $service->creer('Reçus', Participant::where('edition_id', $this->edition->id), $this->edition->id);

        $this->assertSame(3, $envoi->total);
        $this->assertSame(2, $envoi->destinataires()->where('canal', 'email')->count());
        $this->assertSame(1, $envoi->destinataires()->where('statut', EnvoiDestinataire::IMPOSSIBLE)->count());
        $this->assertSame(33, $envoi->progression());

        $service->avancer($envoi, 5);

        Mail::assertSent(RecuInscriptionMail::class, 2);
        $this->assertSame(2, $envoi->destinataires()->where('statut', EnvoiDestinataire::ENVOYE)->count());
        $this->assertNotNull($envoi->fresh()->termine_at);
        $this->assertSame(100, $envoi->progression());
        $this->assertSame(2, Participant::whereNotNull('recu_envoye_at')->count());
    }

    public function test_unconfigured_email_marks_messages_as_failed_not_sent(): void
    {
        config(['mail.default' => 'log']);
        $service = app(EnvoiRecus::class);
        $envoi = $service->creer('Reçus', Participant::query());
        $service->avancer($envoi, 10);

        $this->assertSame(2, $envoi->destinataires()->where('statut', EnvoiDestinataire::ECHEC)->count());
        $this->assertSame(0, Participant::whereNotNull('recu_envoye_at')->count());
    }

    public function test_follow_up_page_advances_the_campaign_and_shows_progress(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);
        $this->actingAs(User::factory()->create());
        $envoi = app(EnvoiRecus::class)->creer('Reçus de test', Participant::query());

        Livewire::test(SuiviEnvoi::class, ['record' => $envoi->id])
            ->assertSee('Reçus de test')
            ->assertSee('En attente : 2')
            ->call('avancer')
            ->assertSee('100 %')
            ->assertSee('Ama');
    }

    public function test_launch_from_participants_shows_preview_and_opens_follow_up(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);
        $this->actingAs(User::factory()->create());

        Livewire::test(ListParticipants::class)
            ->mountTableAction('recusEdition')
            ->callMountedTableAction(['edition_id' => $this->edition->id, 'cible' => 'tous'])
            ->assertRedirect();

        $this->assertSame(1, Envoi::count());

        $apercu = (fn () => self::apercuEnvoi(Participant::query()))
            ->bindTo(null, \App\Filament\Resources\Participants\Tables\ParticipantsTable::class)();
        $this->assertStringContainsString('Aperçu de l', $apercu->toHtml());
        $this->assertStringContainsString('Sans canal', $apercu->toHtml());
        $this->assertStringContainsString('Votre inscription', $apercu->toHtml());
    }

    public function test_provider_reports_update_delivery_status(): void
    {
        config(['services.brevo.webhook_secret' => 'secret-de-test']);
        $ligne = EnvoiDestinataire::create(['participant_id' => Participant::first()->id, 'canal' => 'email', 'adresse' => 'awa@example.test', 'statut' => 'envoye']);

        $this->postJson('/webhooks/emails/mauvais', ['event' => 'delivered', 'X-Mailin-custom' => 'envoi:'.$ligne->id])->assertNotFound();

        $this->postJson('/webhooks/emails/secret-de-test', ['event' => 'opened', 'X-Mailin-custom' => 'envoi:'.$ligne->id])->assertOk();
        $this->postJson('/webhooks/emails/secret-de-test', ['event' => 'delivered', 'X-Mailin-custom' => 'envoi:'.$ligne->id])->assertOk();
        $this->assertSame(EnvoiDestinataire::OUVERT, $ligne->fresh()->statut);

        $this->postJson('/webhooks/emails/secret-de-test', ['event' => 'hard_bounce', 'X-Mailin-custom' => 'envoi:'.$ligne->id])->assertOk();
        $this->assertSame(EnvoiDestinataire::ECHEC, $ligne->fresh()->statut);
        $this->assertSame('Adresse e-mail inexistante', $ligne->fresh()->erreur);
    }
}
