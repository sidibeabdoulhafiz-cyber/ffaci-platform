<?php

namespace Tests\Feature;

use App\Livewire\FormulaireInscription;
use App\Models\Edition;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use App\Support\Telephone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Livewire\Livewire;
use Tests\TestCase;

class InscriptionValidationTest extends TestCase
{
    use RefreshDatabase;

    private Edition $edition;

    private Parcours $cinq;

    private Parcours $quinze;

    private Pays $ci;

    protected function setUp(): void
    {
        parent::setUp();
        Bus::fake();
        $this->edition = Edition::create([
            'annee' => 2027, 'nom' => '6e', 'slug' => 'ffaci-2027',
            'date_debut' => now()->addMonth(), 'statut' => 'active', 'est_courante' => true,
        ]);
        $this->cinq = Parcours::create(['edition_id' => $this->edition->id, 'nom' => 'Parcours 5 km', 'distance' => '5', 'actif' => true, 'ordre' => 1]);
        $this->quinze = Parcours::create(['edition_id' => $this->edition->id, 'nom' => 'Parcours 15 km', 'distance' => '15', 'actif' => true, 'ordre' => 2]);
        $this->ci = Pays::create(['nom' => "Côte d'Ivoire", 'code_iso' => 'CI', 'indicatif_telephone' => '+225']);
        Pays::create(['nom' => 'France', 'code_iso' => 'FR', 'indicatif_telephone' => '+33']);
    }

    private function formulaire(array $valeurs = [])
    {
        $test = Livewire::test(FormulaireInscription::class)
            ->set('nom', 'Koné')->set('prenom', 'Awa')->set('sexe', 'femme')
            ->set('parcours_id', $this->cinq->id)->set('consentement', true);
        foreach ($valeurs as $cle => $valeur) {
            $test->set($cle, $valeur);
        }

        return $test;
    }

    public function test_phone_rules_follow_the_country(): void
    {
        $this->assertSame('+2250700000000', Telephone::normaliser('07 00 00 00 00', 'CI', '+225'));
        $this->assertSame('+2250700000000', Telephone::normaliser('+225 07 00 00 00 00', 'CI', '+225'));
        $this->assertNull(Telephone::normaliser('3632545545454544545', 'CI', '+225'));
        $this->assertNull(Telephone::normaliser('0700', 'CI', '+225'));
        $this->assertNull(Telephone::normaliser('0900000000', 'CI', '+225')); // not a CI prefix
        $this->assertSame('+33612345678', Telephone::normaliser('06 12 34 56 78', 'FR', '+33'));
        $this->assertSame('+33612345678', Telephone::normaliser('+33612345678', 'CI', '+225')); // foreign number typed in full
    }

    public function test_ivory_coast_is_preselected(): void
    {
        Livewire::test(FormulaireInscription::class)
            ->assertSet('pays_id', $this->ci->id)
            ->assertSee('+225');
    }

    public function test_a_too_long_number_is_refused(): void
    {
        $this->formulaire(['whatsapp' => '3632545545454544545'])
            ->call('inscrire')->assertHasErrors('whatsapp');
        $this->assertSame(0, Participant::count());
    }

    public function test_number_is_stored_in_international_form(): void
    {
        $this->formulaire(['whatsapp' => '07 00 00 00 00'])->call('inscrire')->assertHasNoErrors();
        $this->assertSame('+2250700000000', Participant::first()->whatsapp);
    }

    public function test_same_number_cannot_register_twice(): void
    {
        $this->formulaire(['whatsapp' => '0700000000'])->call('inscrire')->assertHasNoErrors();
        $this->formulaire(['nom' => 'Autre', 'whatsapp' => '+225 07 00 00 00 00'])
            ->call('inscrire')->assertHasErrors('whatsapp');
        $this->assertSame(1, Participant::count());
    }

    public function test_same_email_cannot_register_twice_and_bad_emails_are_refused(): void
    {
        $this->formulaire(['whatsapp' => '0700000000', 'email' => 'awa@example.com'])->call('inscrire')->assertHasNoErrors();
        $this->formulaire(['whatsapp' => '0500000000', 'email' => 'AWA@Example.com'])->call('inscrire')->assertHasErrors('email');
        $this->formulaire(['whatsapp' => '0100000000', 'email' => 'awa@exemple'])->call('inscrire')->assertHasErrors('email');
        $this->assertSame(1, Participant::count());
    }

    public function test_receipt_downloads_as_a_pdf_only_with_a_signed_link(): void
    {
        $this->formulaire(['whatsapp' => '0700000000'])->call('inscrire')
            ->assertSee('Télécharger mon reçu')->assertSee('FFACI2027-000001');
        $participant = Participant::first();

        $reponse = $this->get($participant->urlRecuPdf())->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $reponse->getContent());
        $this->assertStringContainsString('recu-FFACI2027-000001.pdf', $reponse->headers->get('Content-Disposition'));

        $this->get('/inscription/recu/'.$participant->numero_inscription.'/pdf')->assertForbidden();
    }

    public function test_duplicate_number_is_reported_when_leaving_the_field(): void
    {
        $this->formulaire(['whatsapp' => '0700000000'])->call('inscrire');
        Livewire::test(FormulaireInscription::class)->set('whatsapp', '0700000000')->assertHasErrors('whatsapp');
    }

    public function test_choosing_woman_suggests_the_5_km_and_scan_fills_the_form(): void
    {
        Livewire::test(FormulaireInscription::class)
            ->set('sexe', 'femme')->assertSet('parcours_id', $this->cinq->id);

        Livewire::test(FormulaireInscription::class)
            ->call('remplirDepuisScan', [
                'nom' => 'KOUASSI', 'prenom' => 'JEAN MARC', 'date_naissance' => '1990-04-12',
                'sexe' => 'homme', 'numero_cni' => 'CI001234567',
            ])
            ->assertSet('nom', 'KOUASSI')->assertSet('prenom', 'JEAN MARC')
            ->assertSet('date_naissance', '1990-04-12')->assertSet('numero_cni', 'CI001234567')
            ->assertSet('parcours_id', $this->quinze->id)->assertSet('champsPreRemplis', true);

        // Values that do not look right are ignored.
        Livewire::test(FormulaireInscription::class)
            ->call('remplirDepuisScan', ['nom' => '<script>', 'date_naissance' => '2999-01-01', 'sexe' => 'x', 'numero_cni' => 'ABC'])
            ->assertSet('nom', '')->assertSet('date_naissance', null)->assertSet('sexe', null)->assertSet('numero_cni', null);
    }
}
