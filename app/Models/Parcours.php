<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcours extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Parcours';

    protected $table = 'parcours';

    protected $fillable = ['edition_id', 'nom', 'distance', 'public_vise', 'description', 'actif', 'ordre'];

    protected $casts = ['actif' => 'boolean'];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class, 'parcours_id');
    }

    /** Standard course of the same distance, used to fill blanks. */
    public function modele(): ?ParcoursModele
    {
        return ParcoursModele::pourDistance($this->distance);
    }

    public function publicAffiche(): ?string
    {
        return $this->public_vise ?: $this->modele()?->public_vise;
    }

    public function descriptionAffichee(): ?string
    {
        return $this->description ?: $this->modele()?->description;
    }

    /** "15" → "15 km"; keeps a unit already typed. */
    public function distanceAffichee(): string
    {
        $d = trim((string) $this->distance);

        return is_numeric(str_replace(',', '.', $d)) ? $d.' km' : $d;
    }
}
