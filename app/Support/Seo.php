<?php

namespace App\Support;

use App\Models\Actualite;
use App\Models\Edition;
use App\Models\PageSeo;
use App\Models\ParametreSite;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Per-page search/social metadata, handed to the public layout through
 * Livewire's layoutData(['seo' => ...]).
 */
class Seo
{
    public const SOUS_TITRE = "Foulées des Forces Armées de Côte d'Ivoire";

    /**
     * @param  array<string, string>  $fil  Breadcrumb trail: label => absolute URL (home excluded).
     * @param  array<int, array>  $schemas  Extra schema.org objects.
     */
    public function __construct(
        public string $titre,
        public ?string $description = null,
        public ?string $image = null,
        public string $type = 'website',
        public array $fil = [],
        public array $schemas = [],
        public bool $titreComplet = false,
        public bool $indexable = true,
    ) {}

    /**
     * Metadata for one of the fixed pages, honouring what the admin typed in
     * "Référencement des pages".
     */
    /** Descriptions used until the admin writes its own in "Référencement des pages". */
    public const DESCRIPTIONS = [
        'actualites' => "Les actualités des Foulées des Forces Armées de Côte d'Ivoire : annonces, préparatifs des éditions et vie du comité d'organisation (COFFACI).",
        'galerie' => "Les photos des Foulées des Forces Armées de Côte d'Ivoire : départs, parcours et moments partagés entre militaires et civils, édition après édition.",
        'a-propos' => "Le COFFACI, Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire : sa mission, ses valeurs et son engagement pour le lien Armée-Nation.",
        'contact' => "Écrivez au comité d'organisation des Foulées des Forces Armées de Côte d'Ivoire : inscription, parcours, partenariat ou presse, nous vous répondons.",
        'inscription' => "Inscrivez-vous en ligne aux Foulées des Forces Armées de Côte d'Ivoire en deux minutes : choisissez votre parcours et recevez aussitôt votre numéro.",
    ];

    public static function page(string $cle, string $titre, array $fil = []): self
    {
        $page = PageSeo::pour($cle);

        return new self(
            titre: $page?->titre ?: $titre,
            description: $page?->description ?: (self::DESCRIPTIONS[$cle] ?? null),
            image: $page?->image,
            fil: $fil,
            titreComplet: filled($page?->titre),
        );
    }

    public function titreDocument(ParametreSite $site): string
    {
        return $this->titreComplet ? $this->titre : $this->titre.' | '.self::SOUS_TITRE;
    }

    public function descriptionFinale(ParametreSite $site): ?string
    {
        $texte = $this->description ?: $site->description;

        return $texte ? Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($texte))), 158) : null;
    }

    public function imageFinale(ParametreSite $site): ?string
    {
        $chemin = $this->image ?: $site->image_couverture;

        // Default share picture (site colours and name) so links always show a preview.
        return $chemin ? self::fichier($chemin) : self::absolu('/images/partage.jpg');
    }

    /**
     * Canonical URL: configured site address + current path (+ page number).
     */
    public static function canonique(): string
    {
        $url = self::absolu(request()->path());
        $page = (int) request()->query('page', 1);

        return $page > 1 ? $url.'?page='.$page : $url;
    }

    public static function absolu(string $chemin = '/'): string
    {
        $chemin = trim($chemin, '/');

        return rtrim(config('app.url'), '/').($chemin === '' ? '/' : '/'.$chemin);
    }

    public static function route(string $nom, mixed $params = []): string
    {
        return self::absolu(route($nom, $params, false));
    }

    public static function fichier(string $chemin): string
    {
        $url = Storage::disk('public')->url($chemin);

        return Str::startsWith($url, ['http://', 'https://']) ? $url : self::absolu($url);
    }

    /* ---------------------------------------------------------------------
     | schema.org builders
     * -------------------------------------------------------------------*/

    public static function organisation(ParametreSite $site): array
    {
        return array_filter([
            '@type' => 'SportsOrganization',
            '@id' => self::absolu('/').'#organisation',
            'name' => $site->nom_plateforme,
            'alternateName' => ["Comité d'Organisation des ".self::SOUS_TITRE, self::SOUS_TITRE, 'FFACI'],
            'url' => self::absolu('/'),
            'logo' => $site->logo ? self::fichier($site->logo) : null,
            'email' => $site->email_contact,
            'telephone' => $site->telephone_contact,
            'sameAs' => array_values(array_filter([$site->facebook, $site->youtube])) ?: null,
        ]);
    }

    public static function evenement(Edition $edition, ParametreSite $site): array
    {
        $image = $edition->affiche ?: $edition->image_couverture;

        return array_filter([
            '@type' => 'SportsEvent',
            'name' => self::SOUS_TITRE.' '.$edition->annee,
            'alternateName' => ['FFACI '.$edition->annee, trim($edition->nom.' édition des '.self::SOUS_TITRE)],
            'description' => $edition->theme,
            'startDate' => $edition->date_debut?->toDateString(),
            'endDate' => ($edition->date_fin ?? $edition->date_debut)?->toDateString(),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'sport' => 'Course à pied',
            'location' => array_filter([
                '@type' => 'Place',
                'name' => $edition->lieu ?: "Côte d'Ivoire",
                'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'CI'],
            ]),
            'image' => $image ? [self::fichier($image)] : null,
            'organizer' => ['@id' => self::absolu('/').'#organisation'],
            'url' => self::route('programme'),
        ]);
    }

    public static function article(Actualite $actualite, ParametreSite $site): array
    {
        return array_filter([
            '@type' => 'NewsArticle',
            'headline' => Str::limit($actualite->titre, 110, ''),
            'description' => $actualite->meta_description ?: $actualite->resume,
            'image' => $actualite->image ? [self::fichier($actualite->image)] : null,
            'datePublished' => $actualite->published_at?->toIso8601String(),
            'dateModified' => ($actualite->updated_at ?? $actualite->published_at)?->toIso8601String(),
            'mainEntityOfPage' => self::route('actualites.show', $actualite->slug),
            'author' => ['@id' => self::absolu('/').'#organisation'],
            'publisher' => ['@id' => self::absolu('/').'#organisation'],
        ]);
    }

    public function jsonLd(ParametreSite $site): string
    {
        $graphe = [self::organisation($site), ...$this->schemas];

        if ($this->fil) {
            $elements = ['Accueil' => self::absolu('/')] + $this->fil;
            $position = 1;
            $graphe[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => collect($elements)->map(fn ($url, $nom) => [
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => $nom,
                    'item' => $url,
                ])->values()->all(),
            ];
        }

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graphe],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
        );
    }
}
