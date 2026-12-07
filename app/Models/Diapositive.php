<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Diapositive extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Diapositive';

    public const AFFICHAGES = [
        'toujours' => 'Toujours',
        'evenement' => "Pendant l'événement uniquement",
        'hors_evenement' => "Hors événement uniquement",
    ];

    protected $fillable = ['image', 'titre', 'sous_titre', 'bouton_libelle', 'bouton_lien', 'affichage', 'ordre', 'actif'];

    protected $attributes = ['affichage' => 'toujours', 'actif' => true, 'ordre' => 0];

    protected $casts = ['actif' => 'boolean'];

    /**
     * Active slides for the current site mode, in order.
     */
    public static function pourAccueil(bool $evenementEnCours): Collection
    {
        return static::where('actif', true)
            ->whereIn('affichage', ['toujours', $evenementEnCours ? 'evenement' : 'hors_evenement'])
            ->orderBy('ordre')
            ->orderBy('id')
            ->get();
    }
}
