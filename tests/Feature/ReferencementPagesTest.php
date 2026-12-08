<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferencementPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_public_page_has_a_description_and_a_share_image(): void
    {
        foreach (['/', '/programme', '/actualites', '/galerie', '/a-propos', '/contact', '/inscription'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();

            preg_match('/<meta name="description" content="([^"]*)">/', $html, $m);
            $longueur = mb_strlen(html_entity_decode($m[1] ?? '', ENT_QUOTES));
            $this->assertTrue($longueur >= 80 && $longueur <= 160, "Description absente ou de mauvaise longueur ({$longueur}) : {$page}");
            $this->assertStringContainsString('property="og:image"', $html, "Image de partage manquante : {$page}");
            $this->assertSame(1, substr_count($html, '<h1'), "Une seule h1 attendue : {$page}");
        }
    }
}
