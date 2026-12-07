<?php

namespace Tests\Feature;

use App\Models\Edition;
use App\Models\Galerie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalerieTest extends TestCase
{
    use RefreshDatabase;

    private function galerie(string $nom, bool $publie = true): Galerie
    {
        $edition = Edition::firstOrCreate(['annee' => 2026], [
            'nom' => '4e', 'slug' => 'ffaci-2026', 'date_debut' => '2026-03-01', 'statut' => 'active',
        ]);

        return Galerie::create(['edition_id' => $edition->id, 'nom' => $nom, 'publie' => $publie]);
    }

    public function test_albums_get_unique_readable_slugs(): void
    {
        $this->assertSame('ligne-de-depart', $this->galerie('Ligne de départ')->slug);
        $this->assertSame('ligne-de-depart-2', $this->galerie('Ligne de départ')->slug);
        $this->assertSame('album-2026', $this->galerie('2026')->slug);
    }

    public function test_album_is_served_at_its_slug(): void
    {
        $galerie = $this->galerie('Ligne de départ');

        $this->get('/galerie/ligne-de-depart')->assertOk()->assertSee('Ligne de départ');
        // An album without photos is not listed yet.
        $this->get('/galerie')->assertDontSee('/galerie/ligne-de-depart', false);

        \Illuminate\Support\Facades\DB::table('photos')->insert([
            'galerie_id' => $galerie->id, 'image' => 'galeries/a.jpg', 'ordre' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->get('/galerie')->assertSee('/galerie/ligne-de-depart', false);
    }

    public function test_legacy_numeric_address_redirects_permanently(): void
    {
        $galerie = $this->galerie('Ligne de départ');

        $this->get('/galerie/'.$galerie->id)
            ->assertStatus(301)
            ->assertRedirect(route('galerie.show', $galerie));
    }

    public function test_unpublished_album_is_hidden(): void
    {
        $galerie = $this->galerie('Brouillon', publie: false);

        $this->get('/galerie/'.$galerie->id)->assertNotFound();
        $this->get('/galerie/'.$galerie->slug)->assertNotFound();
    }
}
