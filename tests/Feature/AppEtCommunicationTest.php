<?php

namespace Tests\Feature;

use App\Jobs\EnvoyerNotificationPush;
use App\Mail\ReponseContactMail;
use App\Models\AbonnementPush;
use App\Models\Activite;
use App\Models\Edition;
use App\Models\MessageContact;
use App\Models\NotificationPush;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use App\Models\User;
use App\Support\ExportParticipants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppEtCommunicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_site_is_installable(): void
    {
        $this->get('/manifest.webmanifest')->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json')
            ->assertJsonPath('display', 'standalone')
            ->assertJsonCount(3, 'icons');
        $this->get('/hors-ligne')->assertOk()->assertSee('Pas de connexion');
        $this->get('/')->assertSee('rel="manifest"', false)->assertSee('apple-touch-icon', false);
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('icones/icone-512.png'));
    }

    public function test_visitors_can_subscribe_and_unsubscribe_to_notifications(): void
    {
        $abonnement = [
            'endpoint' => 'https://push.example.test/abc',
            'keys' => ['p256dh' => 'cle-publique', 'auth' => 'secret'],
        ];
        $this->postJson('/notifications/abonnement', $abonnement)->assertOk();
        $this->postJson('/notifications/abonnement', $abonnement)->assertOk(); // same browser twice
        $this->assertSame(1, AbonnementPush::count());

        $this->postJson('/notifications/abonnement', ['endpoint' => 'pas-une-url'])->assertUnprocessable();

        $this->deleteJson('/notifications/abonnement', ['endpoint' => $abonnement['endpoint']])->assertOk();
        $this->assertSame(0, AbonnementPush::count());
    }

    public function test_notification_invitation_only_shows_when_keys_are_set(): void
    {
        config(['services.webpush.public_key' => null]);
        $this->get('/')->assertDontSee('notificationsNavigateur', false);

        config(['services.webpush.public_key' => 'BCle', 'services.webpush.private_key' => 'prive']);
        $this->get('/')->assertSee('notificationsNavigateur', false);
        // Nothing distracts from the registration form.
        $this->get('/inscription')->assertDontSee('Ne manquez pas l');
    }

    public function test_admin_sends_a_notification_from_the_list(): void
    {
        Bus::fake();
        config(['services.webpush.public_key' => 'BCle', 'services.webpush.private_key' => 'prive']);
        $this->actingAs(User::factory()->create());
        $notification = NotificationPush::create(['titre' => 'Inscriptions ouvertes', 'message' => 'Inscrivez-vous !', 'lien' => url('/inscription')]);

        \Livewire\Livewire::test(\App\Filament\Resources\NotificationsPush\Pages\ManageNotificationsPush::class)
            ->assertSee('Inscriptions ouvertes')
            ->callTableAction('envoyer', $notification);

        Bus::assertDispatched(EnvoyerNotificationPush::class);
    }

    public function test_edit_button_shows_only_to_signed_in_admins_and_points_to_the_right_screen(): void
    {
        $this->get('/a-propos')->assertDontSee('Modifier cette page');

        $this->actingAs(User::factory()->create());
        $this->get('/a-propos')->assertSee('Modifier cette page')
            ->assertSee('textes-du-site?ecran=a_propos', false);
        $this->get('/contact')->assertSee('Voir les messages');
    }

    public function test_contact_messages_are_kept_and_answered_from_the_admin(): void
    {
        Mail::fake();
        $this->actingAs($admin = User::factory()->create());
        $message = MessageContact::create([
            'nom' => 'Awa', 'email' => 'awa@example.test', 'sujet' => 'Autre demande', 'message' => 'Bonjour',
        ]);
        $this->assertSame(1, MessageContact::nonLus()->count());

        \Livewire\Livewire::test(\App\Filament\Resources\MessagesContact\Pages\ManageMessagesContact::class)
            ->callTableAction('repondre', $message, ['reponse' => 'Merci pour votre message.']);

        Mail::assertSent(ReponseContactMail::class, fn ($mail) => $mail->hasTo('awa@example.test'));
        $message->refresh();
        $this->assertSame('Merci pour votre message.', $message->reponse);
        $this->assertSame($admin->id, $message->repondu_par);
        $this->assertNotNull($message->lu_at);
    }

    public function test_export_keeps_only_the_chosen_columns_and_changes_are_logged(): void
    {
        $edition = Edition::create(['annee' => 2027, 'nom' => '6e', 'slug' => 'ffaci-2027', 'date_debut' => now()->addMonth(), 'statut' => 'active', 'est_courante' => true]);
        $parcours = Parcours::create(['edition_id' => $edition->id, 'nom' => '5 km', 'distance' => '5', 'actif' => true, 'ordre' => 1]);
        $pays = Pays::create(['nom' => "Côte d'Ivoire", 'code_iso' => 'CI', 'indicatif_telephone' => '+225']);
        Participant::create([
            'edition_id' => $edition->id, 'parcours_id' => $parcours->id, 'pays_id' => $pays->id,
            'nom' => 'Koné', 'prenom' => 'Awa', 'whatsapp' => '+2250700000000', 'sexe' => 'femme', 'consentement_at' => now(),
        ]);

        $this->assertTrue(Activite::where('action', 'ajout')->where('libelle', 'like', '%Awa%')->exists());

        $reponse = ExportParticipants::telecharger(Participant::query(), ['nom', 'prenom'], 'csv', 'participants');
        ob_start();
        $reponse->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('Koné', $csv);
        $this->assertStringNotContainsString('+2250700000000', $csv);
    }
}
