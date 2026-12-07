<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Galerie extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Album';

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
        return $this->hasMany(Photo::class)->orderBy('ordre')->orderBy('id');
    }

    /** Chosen cover, otherwise the first photo of the album. */
    public function imageCouverture(): ?string
    {
        if ($this->couverture) {
            return $this->couverture;
        }
        $premiere = $this->relationLoaded('photos') ? $this->photos->first() : $this->photos()->first();

        return $premiere?->miniature ?: $premiere?->image;
    }
}
