<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Galerie extends Model
{
    protected $fillable = ['edition_id', 'nom', 'description', 'couverture', 'publie'];

    protected $casts = ['publie' => 'boolean'];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}