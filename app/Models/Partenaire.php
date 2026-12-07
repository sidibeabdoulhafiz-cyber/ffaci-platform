<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partenaire extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Partenaire';

    protected $fillable = ['edition_id', 'nom', 'logo', 'site_web', 'type', 'ordre_affichage', 'actif'];

    protected $casts = ['actif' => 'boolean'];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }
}
