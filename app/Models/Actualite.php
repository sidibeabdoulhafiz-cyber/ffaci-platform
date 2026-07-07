<?php
namespace App\Models;

use App\Enums\StatutActualite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Actualite extends Model
{
    protected $fillable = [
        'user_id', 'titre', 'slug', 'image',
        'resume', 'contenu', 'statut', 'published_at',
    ];

    protected $casts = [
        'statut' => StatutActualite::class,
        'published_at' => 'datetime',
    ];

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}