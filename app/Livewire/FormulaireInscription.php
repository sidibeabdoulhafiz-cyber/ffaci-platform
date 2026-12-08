<?php

namespace App\Livewire;

use App\Enums\Sexe;
use App\Models\Edition;
use App\Models\Parcours;
use App\Models\ParcoursModele;
use App\Models\Participant;
use App\Models\Pays;
use App\Support\Seo;
use App\Support\Telephone;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class FormulaireInscription extends Component
{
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

    /** Signed link to the printable receipt, shown after registration. */
    public ?string $lienRecu = null;

    public ?string $parcoursInscrit = null;

    // Set when the browser filled the form from a CNI photo.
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
        // Côte d'Ivoire first: most runners are Ivorian.
        return Pays::orderByRaw("code_iso = 'CI' desc")->orderBy('nom')->get();
    }

    public function mount(): void
    {
        $this->pays_id ??= Pays::where('code_iso', 'CI')->value('id');
    }

    #[Computed]
    public function paysChoisi(): ?Pays
    {
        return $this->paysListe->firstWhere('id', $this->pays_id);
    }

    /** International form of the typed number, or null if it is not valid for the chosen country. */
    private function whatsappInternational(): ?string
    {
        return Telephone::normaliser($this->whatsapp, $this->paysChoisi?->code_iso, $this->paysChoisi?->indicatif_telephone);
    }

    /** Checked as soon as the visitor leaves the field. */
    public function updatedWhatsapp(): void
    {
        $this->validateOnly('whatsapp');
    }

    public function updatedEmail(): void
    {
        $this->email = filled($this->email) ? mb_strtolower(trim($this->email)) : null;
        $this->validateOnly('email');
    }

    public function updatedPaysId(): void
    {
        if (filled($this->whatsapp)) {
            $this->validateOnly('whatsapp');
        }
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

    /**
     * Receives what the browser read on the CNI photo (the photo itself never
     * reaches the server). Every value is checked again here.
     */
    public function remplirDepuisScan(array $donnees): void
    {
        $nom = static fn ($v) => is_string($v) && preg_match("/^[\p{L}' -]{2,80}$/u", trim($v)) ? trim($v) : null;

        $this->nom = $nom($donnees['nom'] ?? null) ?? $this->nom;
        $this->prenom = $nom($donnees['prenom'] ?? null) ?? $this->prenom;

        $date = $donnees['date_naissance'] ?? null;
        if (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && strtotime($date) && $date < now()->toDateString()) {
            $this->date_naissance = $date;
        }

        if (in_array($donnees['sexe'] ?? null, array_map(fn ($c) => $c->value, Sexe::cases()), true)) {
            $this->sexe = $donnees['sexe'];
        }

        $cni = strtoupper((string) ($donnees['numero_cni'] ?? ''));
        if (preg_match('/^C(I\d{9}|\d{10})$/', $cni)) {
            $this->numero_cni = $cni;
        }

        $this->appliquerParcoursAutomatique();
        $this->champsPreRemplis = true;
    }

    /** True once the visitor picked a course: suggestions stop overriding it. */
    public bool $parcoursChoisiALaMain = false;

    public function updatedSexe(): void
    {
        if (! $this->parcoursChoisiALaMain) {
            $this->appliquerParcoursAutomatique();
        }
    }

    public function updatedDateNaissance(): void
    {
        if (! $this->parcoursChoisiALaMain) {
            $this->appliquerParcoursAutomatique();
        }
    }

    public function updatedParcoursId(): void
    {
        $this->parcoursChoisiALaMain = true;
    }

    /**
     * Règles : Femme → 5km. Homme <18 ans → 5km. Homme ≥18 ans → 15km.
     */
    private function appliquerParcoursAutomatique(): void
    {
        // A woman's course is known from the sex alone; a man's needs the age.
        if (! $this->edition || ! $this->sexe || ($this->sexe === 'homme' && ! $this->date_naissance)) {
            return;
        }

        $age = $this->age;

        $km = match (true) {
            $this->sexe === 'femme' => 5,
            $age !== null && $age < 18 => 5,
            default => 15,
        };

        // Exact distance match ("5" must not pick the 15 km).
        $parcours = $this->parcoursListe->first(
            fn ($p) => ParcoursModele::kilometres($p->distance) == $km
                || preg_match('/(?<!\d)'.$km.'\s?km/i', (string) $p->nom)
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
            'whatsapp' => ['required', 'max:25', function (string $attribut, $valeur, \Closure $echec) {
                $numero = $this->whatsappInternational();
                if (! $numero) {
                    $pays = $this->paysChoisi;
                    $echec($pays && isset(Telephone::REGLES[$pays->code_iso])
                        ? 'Ce numéro ne correspond pas à un numéro '.$pays->indicatif_telephone.' (ex. '.Telephone::exemple($pays->code_iso).').'
                        : 'Le numéro WhatsApp n\'est pas valide.');

                    return;
                }
                if ($this->edition && Participant::where('edition_id', $this->edition->id)->where('whatsapp', $numero)->exists()) {
                    $echec('Ce numéro est déjà inscrit à cette édition. Une inscription par numéro.');
                }
            }],
            'sexe' => ['required', Rule::enum(Sexe::class)],
            'parcours_id' => [
                'required',
                Rule::exists('parcours', 'id')->where('edition_id', $this->edition?->id),
            ],
            'pays_id' => ['required', 'exists:pays,id'],
            'email' => ['nullable', 'max:255', 'email:rfc,strict,filter', 'regex:/@[^@\s]+\.[a-z]{2,}$/i', function (string $attribut, $valeur, \Closure $echec) {
                if ($this->edition && Participant::where('edition_id', $this->edition->id)
                    ->whereRaw('LOWER(email) = ?', [mb_strtolower(trim((string) $valeur))])->exists()) {
                    $echec('Cette adresse e-mail est déjà inscrite à cette édition.');
                }
            }],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'consentement' => ['accepted'],
        ];
    }

    protected array $messages = [
        'whatsapp.required' => 'Le numéro WhatsApp est obligatoire.',
        'email.email' => 'Cette adresse e-mail n\'est pas valide.',
        'email.regex' => 'Cette adresse e-mail n\'est pas valide.',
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

        // Limits automated mass sign-ups; generous enough for a family or an
        // office registering several people from the same connection.
        $cle = 'inscription:'.request()->ip();
        if (RateLimiter::tooManyAttempts($cle, 30)) {
            $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);
            $this->addError('general', "Beaucoup d'inscriptions ont été envoyées depuis cette connexion. Merci de réessayer dans {$minutes} minute(s).");

            return;
        }
        RateLimiter::hit($cle, 3600);

        // Number and e-mail duplicates are refused by the rules above.
        $donnees = [
            'edition_id' => $this->edition->id,
            'parcours_id' => $this->parcours_id,
            'pays_id' => $this->pays_id,
            'nom' => trim($this->nom),
            'prenom' => trim($this->prenom),
            'whatsapp' => $this->whatsappInternational(),
            'sexe' => $this->sexe,
            'email' => filled($this->email) ? mb_strtolower(trim($this->email)) : null,
            'numero_cni' => filled($this->numero_cni) ? strtoupper(trim($this->numero_cni)) : null,
            'date_naissance' => $this->date_naissance,
            'consentement_at' => now(),
            'accepte_communications' => $this->accepte_communications,
        ];

        // Two people validating at the same second may get the same registration
        // number: the unique index refuses the second one, which simply takes the next.
        for ($essai = 1; ; $essai++) {
            try {
                $participant = Participant::create($donnees);
                break;
            } catch (UniqueConstraintViolationException $e) {
                if ($essai >= 5) {
                    throw $e;
                }
                usleep(random_int(50, 200) * 1000);
            }
        }

        \App\Jobs\EnvoyerRecuInscription::dispatch($participant);

        $this->numeroInscription = $participant->numero_inscription;
        $this->lienRecu = $participant->urlRecuPdf();
        $this->parcoursInscrit = $participant->parcours?->nom;
        $this->inscriptionReussie = true;

        // The confirmation replaces the form: bring the visitor back to the top.
        $this->js('window.scrollTo({ top: 0, behavior: "instant" })');
    }

    public function render()
    {
        return view('livewire.formulaire-inscription')->layoutData([
            'seo' => Seo::page('inscription', 'Inscription', ['Inscription' => Seo::route('inscription')]),
        ]);
    }
}
