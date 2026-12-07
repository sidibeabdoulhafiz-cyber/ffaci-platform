<?php

namespace Tests\Feature;

use App\Filament\Pages\TextesDuSite;
use App\Models\Actualite;
use App\Models\Contenu;
use App\Models\Diapositive;
use App\Models\Edition;
use App\Models\Parcours;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Once;
use Livewire\Livewire;
use Tests\TestCase;

class ContenusEtPagesTest extends TestCase
{
    use RefreshDatabase;

    private function edition(array $attrs = []): Edition
    {
        return Edition::create($attrs + [
            'annee' => 2027, 'nom' => '6e', 'slug' => 'e', 'lieu' => 'Abidjan',
            'date_debut' => now()->addMonth(), 'statut' => 'active', 'est_courante' => true,
        ]);
    }

    public function test_texts_use_defaults_then_saved_values(): void
    {
        $this->get('/')->assertSee("Faire du sport un terrain commun entre l'Armée et la Nation");

        Contenu::create(['cle' => 'accueil.hero_titre', 'valeur' => 'Titre choisi par le comité']);
        Once::flush(); // each real request starts fresh

        $this->get('/')->assertSee('Titre choisi par le comité');
    }

    public function test_admin_texts_page_saves_only_changes(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(TextesDuSite::class)
            ->set('data.apropos__titre', 'Qui sommes-nous vraiment')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Qui sommes-nous vraiment', Contenu::where('cle', 'apropos.titre')->value('valeur'));
        $this->assertSame(1, Contenu::count(), 'unchanged texts stay on their defaults');
    }

    public function test_admin_screens_load(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/admin/textes-du-site', '/admin/carrousel', '/admin/parcours-types', '/admin/parcours/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_shows_flag_free_date_and_closed_wording(): void
    {
        $this->edition(['inscriptions_ouvertes' => false]);

        $this->get('/')
            ->assertSee('Inscriptions fermées')
            ->assertDontSee('Inscriptions closes')
            ->assertDontSee('— Abidjan');
    }

    public function test_carousel_slides_follow_display_mode(): void
    {
        Diapositive::create(['image' => 'a.jpg', 'titre' => 'Diapo toujours']);
        Diapositive::create(['image' => 'b.jpg', 'titre' => 'Diapo evenement', 'affichage' => 'evenement']);
        Diapositive::create(['image' => 'c.jpg', 'titre' => 'Diapo masquee', 'actif' => false]);

        $this->get('/')->assertSee('Diapo toujours')->assertDontSee('Diapo evenement')->assertDontSee('Diapo masquee');

        $this->edition(['inscriptions_ouvertes' => false]); // the carousel shows while registrations are closed
        Once::flush();
        $this->get('/')->assertSee('Diapo evenement');
    }

    public function test_programme_shows_standard_courses_without_edition(): void
    {
        $this->get('/programme')
            ->assertOk()
            ->assertSee('Marche découverte')
            ->assertSee('3 km')
            ->assertSee('Hommes de 18 ans et plus.');
    }

    public function test_programme_shows_edition_courses_with_template_fallback(): void
    {
        $edition = $this->edition();
        Parcours::create(['edition_id' => $edition->id, 'nom' => 'Course des dames', 'distance' => '5', 'actif' => true, 'ordre' => 1]);

        $this->get('/programme')
            ->assertSee('Course des dames')
            ->assertSee('Femmes de tout âge et jeunes de moins de 18 ans.')
            ->assertDontSee('Marche découverte');
    }

    public function test_article_counts_one_view_per_session_and_ignores_bots(): void
    {
        $a = Actualite::create([
            'titre' => 'Ouverture', 'slug' => 'ouverture', 'contenu' => '<p>Texte</p>',
            'statut' => 'publie', 'published_at' => now()->subHour(),
        ]);

        $this->get('/actualites/ouverture')->assertOk()->assertSee('min de lecture');
        $this->get('/actualites/ouverture');
        $this->assertSame(1, $a->fresh()->vues);

        $this->withHeader('User-Agent', 'Googlebot/2.1')->flushSession()->get('/actualites/ouverture');
        $this->assertSame(1, $a->fresh()->vues);
    }

    public function test_open_registrations_show_split_hero_with_past_photos(): void
    {
        $edition = $this->edition();
        Parcours::create(['edition_id' => $edition->id, 'nom' => 'Course 10 km', 'distance' => '10', 'actif' => true, 'ordre' => 1]);
        Contenu::create(['cle' => 'accueil.photos', 'valeur' => ['site/photos/a.jpg', 'site/photos/b.jpg', 'site/photos/c.jpg', 'site/photos/d.jpg']]);

        $this->get('/')
            ->assertSee('Inscriptions ouvertes')
            ->assertSee('site/photos/a.jpg', false)
            ->assertSee('data-src="/storage/site/photos/d.jpg"', false) // loaded after the page
            ->assertSee('Course 10 km')
            ->assertDontSee('chat.whatsapp.com', false);

        $this->get('/inscription')->assertSee('Souvenirs des éditions précédentes');
    }

    public function test_page_titles_have_no_dash(): void
    {
        $this->get('/contact')->assertSee('<title>Contact | Foulées', false);
    }
}
