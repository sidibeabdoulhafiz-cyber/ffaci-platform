<?php

namespace Tests\Feature;

use App\Enums\StatutActualite;
use App\Models\Actualite;
use App\Models\Edition;
use App\Models\Galerie;
use App\Models\PageSeo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function edition(): Edition
    {
        return Edition::create([
            'annee' => 2027, 'nom' => '5e', 'slug' => 'ffaci-2027',
            'date_debut' => now()->addMonth(), 'lieu' => 'Abidjan',
            'statut' => 'active', 'est_courante' => true,
        ]);
    }

    private function actualite(array $attrs = []): Actualite
    {
        return Actualite::create($attrs + [
            'titre' => 'Ouverture des inscriptions', 'slug' => 'ouverture-des-inscriptions',
            'contenu' => '<p>Texte</p>', 'resume' => 'Les inscriptions sont ouvertes.',
            'statut' => StatutActualite::Publie, 'published_at' => now()->subDay(),
        ]);
    }

    public function test_home_has_title_description_canonical_og_and_schema(): void
    {
        $this->edition();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString("<title>Foulées des Forces Armées de Côte d&#039;Ivoire | COFFACI</title>", $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://www.coffaci.com/">', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('"@type":"SportsOrganization"', $html);
        $this->assertStringContainsString('"@type":"SportsEvent"', $html);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
    }

    public function test_admin_page_settings_override_title_and_description(): void
    {
        PageSeo::where('cle', 'contact')->update([
            'titre' => 'Contacter le comité', 'description' => 'Écrivez-nous.',
        ]);

        $this->get('/contact')
            ->assertSee('<title>Contacter le comité</title>', false)
            ->assertSee('<meta name="description" content="Écrivez-nous.">', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_article_page_has_news_article_schema(): void
    {
        $this->actualite();

        $this->get('/actualites/ouverture-des-inscriptions')
            ->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('"@type":"NewsArticle"', false);
    }

    public function test_home_lists_only_published_news(): void
    {
        $this->actualite();
        $this->actualite(['titre' => 'Brouillon secret', 'slug' => 'brouillon', 'statut' => StatutActualite::Brouillon]);
        $this->actualite(['titre' => 'Article futur', 'slug' => 'futur', 'published_at' => now()->addWeek()]);

        $this->get('/')
            ->assertSee('Ouverture des inscriptions')
            ->assertDontSee('Brouillon secret')
            ->assertDontSee('Article futur');

        $this->get('/actualites/brouillon')->assertNotFound();
        $this->get('/actualites/futur')->assertNotFound();
    }

    public function test_sitemap_lists_public_content(): void
    {
        $this->edition();
        $this->actualite();
        $galerie = Galerie::create(['edition_id' => Edition::first()->id, 'nom' => 'Départ 2026', 'publie' => true]);
        Galerie::create(['edition_id' => Edition::first()->id, 'nom' => 'Privé', 'publie' => false]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://www.coffaci.com/</loc>', false)
            ->assertSee('<loc>https://www.coffaci.com/programme</loc>', false)
            ->assertSee('<loc>https://www.coffaci.com/actualites/ouverture-des-inscriptions</loc>', false)
            ->assertSee('<loc>https://www.coffaci.com/galerie/'.$galerie->slug.'</loc>', false)
            ->assertDontSee('prive');
    }

    public function test_robots_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: https://www.coffaci.com/sitemap.xml');
    }

    public function test_robots_allows_crawling_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertSee('Disallow: /admin')
            ->assertDontSee("Disallow: /\n", false);
    }
}
