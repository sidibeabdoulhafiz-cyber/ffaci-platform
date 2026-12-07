<?php

namespace App\Livewire;

use App\Enums\Sexe;
use App\Models\Edition;
use App\Models\Parcours;
use App\Models\Participant;
use App\Models\Pays;
use App\Services\OcrCniService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use App\Support\Seo;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.site')]
class FormulaireInscription extends Component
{
    use WithFileUploads;

    // --- Champs existants (inchangés) ---
    public string $nom = '';
    public string $prenom = '';
    public ?string $numero_cni = null;
    public string $whatsapp = '';
    public ?string $sexe = null;
    public ?int $parcours_id = null;
    public ?string $email = null;
    public ?string $date_naissance = null;
    public ?int $pays_id = null;
    public bool $consentement = false;
    public bool $accepte_communications = true;

    public bool $inscriptionReussie = false;
    public ?string $numeroInscription = null;

    // --- Nouveau : module scan CNI ---
    public string $modeInscription = 'classique'; // 'classique' | 'rapide'
    public $photoCni = null;
    public bool $analyseEnCours = false;
    public ?string $erreurScan = null;
    public bool $champsPreRemplis = false;

    #[Computed]
    public function edition(): ?Edition
    {
        return Edition::courante();
    }

    /**
     * The page always exists (and stays indexed); the form only shows while
     * registrations are open.
     */
    #[Computed]
    public function ouvertes(): bool
    {
        return (bool) $this->edition?->inscriptionsSontOuvertes();
    }

    #[Computed]
    public function parcoursListe()
    {
        if (! $this->edition) {
            return collect();
        }

        return Parcours::where('edition_id', $this->edition->id)
            ->where('actif', true)
            ->orderBy('ordre')
            ->get();
    }

    #[Computed]
    public function paysListe()
    {
        return Pays::orderBy('nom')->get();
    }

    #[Computed]
    public function sexeOptions(): array
    {
        return Sexe::cases();
    }

    #[Computed]
    public function age(): ?int
    {
        if (! $this->date_naissance) {
            return null;
        }

        return Carbon::parse($this->date_naissance)->age;
    }

    public function choisirMode(string $mode): void
    {
        $this->modeInscription = $mode;
        $this->erreurScan = null;
    }

    /**
     * Déclenché quand l'utilisateur upload/prend une photo de sa CNI.
     */
    public function analyserCni(): void
    {
        $this->validate([
            'photoCni' => ['required', 'image', 'max:8192'],
        ], [
            'photoCni.required' => 'Merci de sélectionner une photo de votre CNI.',
            'photoCni.image' => 'Le fichier doit être une image.',
            'photoCni.max' => 'L\'image ne doit pas dépasser 8 Mo.',
        ]);

        $this->analyseEnCours = true;
        $this->erreurScan = null;

        $resultat = app(OcrCniService::class)->analyser($this->photoCni);
            // dd($resultat);

        $this->analyseEnCours = false;

        if (! $resultat['success']) {
            $this->erreurScan = match ($resultat['error']) {
                'image_illisible' => 'Impossible de lire cette image. Vérifiez qu\'elle est nette et bien éclairée, puis réessayez.',
                'informations_incompletes' => 'Certaines informations n\'ont pas pu être détectées. Vérifiez la photo ou complétez manuellement ci-dessous.',
                'echec_analyse' => 'L\'analyse a échoué. Réessayez avec une autre photo ou continuez en inscription classique.',
                default => 'Une erreur est survenue lors de l\'analyse.',
            };

            if (! empty($resultat['data'])) {
                $this->preRemplirDepuisOcr($resultat['data']);
            }
            return;
        }

        $this->preRemplirDepuisOcr($resultat['data']);
        $this->champsPreRemplis = true;
        $this->modeInscription = 'classique';
    }

    private function preRemplirDepuisOcr(array $donnees): void
    {
        $this->nom = $donnees['nom'] ?? $this->nom;
        $this->prenom = $donnees['prenom'] ?? $this->prenom;
        $this->date_naissance = $donnees['date_naissance'] ?? $this->date_naissance;
        $this->sexe = $donnees['sexe'] ?? $this->sexe;
         $this->numero_cni = $donnees['numero_cni'] ?? $this->numero_cni;

        $this->appliquerParcoursAutomatique();
    }

    /**
     * Règles : Femme → 5km. Homme <18 ans → 5km. Homme ≥18 ans → 15km.
     */
    private function appliquerParcoursAutomatique(): void
    {
        if (! $this->sexe || ! $this->date_naissance || ! $this->edition) {
            return;
        }

        $age = $this->age;

        $motCle = match (true) {
            $this->sexe === 'femme' => '5',
            $this->sexe === 'homme' && $age !== null && $age < 18 => '5',
            default => '15',
        };

        $parcours = $this->parcoursListe->first(
            fn($p) => str_contains($p->distance ?? '', $motCle) || str_contains($p->nom, $motCle)
        );

        if ($parcours) {
            $this->parcours_id = $parcours->id;
        }
    }

    protected function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
            'sexe' => ['required', Rule::enum(Sexe::class)],
            'parcours_id' => [
                'required',
                Rule::exists('parcours', 'id')->where('edition_id', $this->edition?->id),
            ],
            'pays_id' => ['required', 'exists:pays,id'],
            'email' => ['nullable', 'email', 'max:255'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'consentement' => ['accepted'],
        ];
    }

    protected array $messages = [
        'whatsapp.regex' => 'Le numéro WhatsApp n\'est pas valide.',
        'parcours_id.required' => 'Merci de choisir un parcours.',
        'pays_id.required' => 'La nationalité est obligatoire.',
        'consentement.accepted' => 'Merci de cocher cette case pour valider votre inscription.',
    ];

    public function inscrire(): void
    {
        $this->validate();

        if (! $this->ouvertes) {
            $this->addError('general', 'Les inscriptions sont fermées pour le moment.');
            return;
        }

        $doublon = Participant::where('edition_id', $this->edition->id)
            ->whereRaw('LOWER(TRIM(nom)) = ?', [mb_strtolower(trim($this->nom))])
            ->whereRaw('LOWER(TRIM(prenom)) = ?', [mb_strtolower(trim($this->prenom))])
            ->where('whatsapp', trim($this->whatsapp))
            ->exists();

        if ($doublon) {
            $this->addError('whatsapp', 'Vous êtes déjà inscrit(e) à cette édition avec ces informations.');
            return;
        }

        $participant = Participant::create([
            'edition_id' => $this->edition->id,
            'parcours_id' => $this->parcours_id,
            'pays_id' => $this->pays_id,
            'nom' => trim($this->nom),
            'prenom' => trim($this->prenom),
            'whatsapp' => trim($this->whatsapp),
            'sexe' => $this->sexe,
            'email' => $this->email,
            'date_naissance' => $this->date_naissance,
            'consentement_at' => now(),
            'accepte_communications' => $this->accepte_communications,
        ]);

        \App\Jobs\EnvoyerRecuInscription::dispatch($participant);

        $this->numeroInscription = $participant->numero_inscription;
        $this->inscriptionReussie = true;
    }

    public function render()
    {
        return view('livewire.formulaire-inscription')->layoutData([
            'seo' => Seo::page('inscription', 'Inscription', ['Inscription' => Seo::route('inscription')]),
        ]);
    }
}
