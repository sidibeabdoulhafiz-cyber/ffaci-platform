<?php

namespace Tests\Feature;

use App\Enums\StatutActualite;
use App\Models\Actualite;
use App\Models\Edition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActualitesEtSlugsTest extends TestCase
{
    use RefreshDatabase;

    private function article(string $titre, array $plus = []): Actualite
    {
        return Actualite::create($plus + [
            'titre' => $titre, 'image' => 'actualites/test.jpg', 'resume' => 'Résumé',
            'contenu' => '<p>Texte</p>', 'statut' => StatutActualite::Publie, 'published_at' => now()->subHour(),
        ]);
    }

    public function test_slugs_are_generated_unique_and_stable(): void
    {
        $a = $this->article('Ouverture des inscriptions');
        $b = $this->article('Ouverture des inscriptions');
        $this->assertSame('ouverture-des-inscriptions', $a->slug);
        $this->assertSame('ouverture-des-inscriptions-2', $b->slug);

        $a->update(['titre' => 'Nouveau titre']);
        $this->assertSame('ouverture-des-inscriptions', $a->fresh()->slug);

        $edition = Edition::create(['annee' => 2027, 'nom' => '6e édition', 'date_debut' => '2027-02-07']);
        $this->assertSame('6e-edition', $edition->slug);
    }

    public function test_only_one_featured_article_and_one_current_edition(): void
    {
        $a = $this->article('Premier', ['a_la_une' => true]);
        $b = $this->article('Second', ['a_la_une' => true]);
        $this->assertFalse($a->fresh()->a_la_une);
        $this->assertTrue($b->fresh()->a_la_une);

        $e1 = Edition::create(['annee' => 2026, 'nom' => 'A', 'date_debut' => '2026-02-07', 'est_courante' => true]);
        Edition::create(['annee' => 2027, 'nom' => 'B', 'date_debut' => '2027-02-07', 'est_courante' => true]);
        $this->assertFalse($e1->fresh()->est_courante);
    }

    public function test_news_page_puts_the_featured_article_first_and_limits_the_list(): void
    {
        foreach (range(1, 9) as $i) {
            $this->article("Article numéro {$i}", ['published_at' => now()->subDays($i)]);
        }
        $this->article('Le grand article', ['a_la_une' => true, 'published_at' => now()->subMonth()]);

        $html = $this->get('/actualites')->assertOk()->assertSee('Voir plus d')->getContent();
        $this->assertLessThan(strpos($html, 'Article numéro 1'), strpos($html, 'Le grand article'));
        $this->assertStringNotContainsString('Article numéro 9', $html);
    }

    public function test_an_article_can_become_a_home_carousel_slide(): void
    {
        $this->article('Article du carrousel', ['dans_carrousel' => true]);

        $this->get('/')->assertOk()->assertSee('Article du carrousel')->assertSee('Lire l’article');
    }
}
