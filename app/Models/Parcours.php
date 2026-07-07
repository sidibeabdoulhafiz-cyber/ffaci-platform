<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcours extends Model
{
    protected $table = 'parcours';

    protected $fillable = ['edition_id', 'nom', 'distance', 'description', 'actif', 'ordre'];

    protected $casts = ['actif' => 'boolean'];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class, 'parcours_id');
    }
}