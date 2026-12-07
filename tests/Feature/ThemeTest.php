<?php

namespace Tests\Feature;

use App\Models\Edition;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_coffaci_colours_when_no_event_is_running(): void
    {
        $this->get('/')->assertSee('data-theme="coffaci"', false);
    }

    public function test_flag_colours_while_an_edition_is_running(): void
    {
        Edition::create(['annee' => 2027, 'nom' => '5e', 'slug' => 'e', 'date_debut' => now()->addWeek(), 'statut' => 'active', 'est_courante' => true]);

        foreach (['/', '/programme', '/inscription', '/actualites', '/contact'] as $url) {
            $this->get($url)->assertSee('data-theme="evenement"', false);
        }
    }

    public function test_back_to_coffaci_colours_once_race_day_is_over(): void
    {
        Edition::create(['annee' => 2026, 'nom' => '4e', 'slug' => 'e', 'date_debut' => now()->subDays(3), 'statut' => 'active', 'est_courante' => true]);

        $this->get('/')->assertSee('data-theme="coffaci"', false);
    }

    public function test_receipt_always_uses_event_colours(): void
    {
        $edition = Edition::create(['annee' => 2026, 'nom' => '4e', 'slug' => 'e', 'date_debut' => now()->subMonth(), 'statut' => 'terminee']);
        $p = Participant::create([
            'edition_id' => $edition->id,
            'parcours_id' => Parcours::create(['edition_id' => $edition->id, 'nom' => '5 km', 'distance' => '5', 'actif' => true, 'ordre' => 1])->id,
            'pays_id' => Pays::create(['nom' => 'CI', 'code_iso' => 'CI', 'indicatif_telephone' => '+225'])->id,
            'nom' => 'K', 'prenom' => 'A', 'whatsapp' => '0700000000', 'sexe' => 'femme',
        ]);

        $this->get($p->urlRecu())->assertSee('data-theme="evenement"', false);
    }
}
