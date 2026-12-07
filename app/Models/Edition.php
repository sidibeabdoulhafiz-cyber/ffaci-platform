<?php

namespace App\Models;

use App\Enums\StatutEdition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Parcours;


class Edition extends Model
{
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
];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'activites' => 'array',
        'statut' => StatutEdition::class,
        'est_courante' => 'boolean',
    ];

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
