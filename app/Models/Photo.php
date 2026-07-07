<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $fillable = ['galerie_id', 'image', 'legende', 'ordre'];

    public function galerie(): BelongsTo
    {
        return $this->belongsTo(Galerie::class);
    }
}