<?php

namespace App\Models;

use App\Enums\StatutActualite;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Actualite extends Model
{
    protected $fillable = [
        'user_id', 'titre', 'slug', 'image',
        'resume', 'contenu', 'statut', 'published_at',
        'meta_titre', 'meta_description',
    ];

    protected $casts = [
        'statut' => StatutActualite::class,
        'published_at' => 'datetime',
    ];

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Only articles that are published and whose publication date has passed.
     */
    public function scopePubliees(Builder $query): Builder
    {
        return $query->where('statut', StatutActualite::Publie)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
