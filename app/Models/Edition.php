<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use App\Models\Concerns\SlugAutomatique;
use App\Enums\StatutEdition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Parcours;


class Edition extends Model
{
    use Journalise, SlugAutomatique;

    protected string $sourceSlug = 'nom';

    protected string $libelleJournal = 'Édition';

    protected $fillable = [
    'annee',
    'nom',
    'theme',
    'slug',
    'date_debut',
    'date_fin',
    'lieu',
    'horaires',
    'activites',
    'statut',
    'est_courante',
    'image_couverture',
    'affiche',
    'parrain',
    'mot_president',
    'inscriptions_ouvertes',
    'cloture_inscriptions_at',
    'message_inscriptions_fermees',
];

    protected $attributes = [
        'inscriptions_ouvertes' => true,
        'est_courante' => false,
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'activites' => 'array',
        'statut' => StatutEdition::class,
        'est_courante' => 'boolean',
        'inscriptions_ouvertes' => 'boolean',
        'cloture_inscriptions_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Only one edition is shown on the site at a time.
        static::saved(function (Edition $edition) {
            if ($edition->est_courante && ($edition->wasChanged('est_courante') || $edition->wasRecentlyCreated)) {
                static::whereKeyNot($edition->id)->where('est_courante', true)->update(['est_courante' => false]);
            }
        });
    }

    public static function courante(): ?self
    {
        return once(fn () => static::where('est_courante', true)->first());
    }

    /**
     * Edition to show on the programme page: the current one, otherwise the latest.
     */
    public static function aAfficher(): ?self
    {
        return static::courante() ?? static::orderByDesc('annee')->first();
    }

    public function estTerminee(): bool
    {
        return ($this->date_fin ?? $this->date_debut)?->endOfDay()->isPast() ?? false;
    }

    /**
     * Public site colours: 'evenement' (Ivorian flag) while an edition is
     * running — set as current and its race day not yet over — otherwise
     * 'coffaci' (the organisation's own violet/turquoise).
     */
    public static function themeDuSite(): string
    {
        $edition = static::courante();

        return $edition && ! $edition->estTerminee() ? 'evenement' : 'coffaci';
    }

    /**
     * Open only if it is the current edition, not closed by hand, before the
     * closing date and before the race itself.
     */
    public function inscriptionsSontOuvertes(): bool
    {
        return $this->est_courante
            && $this->inscriptions_ouvertes
            && ! ($this->cloture_inscriptions_at && $this->cloture_inscriptions_at->isPast())
            && ! $this->estTerminee();
    }

    public function parcours(): HasMany
    {
        return $this->hasMany(Parcours::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function galeries(): HasMany
    {
        return $this->hasMany(Galerie::class);
    }

    public function partenaires(): HasMany
    {
        return $this->hasMany(Partenaire::class);
    }
}
