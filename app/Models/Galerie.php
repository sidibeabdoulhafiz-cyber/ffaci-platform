<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Galerie extends Model
{
    protected $fillable = ['edition_id', 'nom', 'slug', 'description', 'couverture', 'publie'];

    protected $casts = ['publie' => 'boolean'];

    protected static function booted(): void
    {
        static::saving(function (Galerie $galerie) {
            if (blank($galerie->slug)) {
                $galerie->slug = static::slugUnique($galerie->nom, $galerie->id);
            } else {
                $galerie->slug = static::slugUnique($galerie->slug, $galerie->id);
            }
        });
    }

    /**
     * Builds a unique, non-numeric slug (numeric paths are reserved for the
     * legacy /galerie/{id} redirect).
     */
    public static function slugUnique(string $source, ?int $ignorerId = null): string
    {
        $base = Str::slug($source) ?: 'album';
        if (ctype_digit($base)) {
            $base = 'album-'.$base;
        }

        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignorerId, fn ($q) => $q->whereKeyNot($ignorerId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}
