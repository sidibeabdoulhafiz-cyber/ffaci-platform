<?php

namespace App\Models;

use App\Support\Images;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    protected $fillable = ['galerie_id', 'image', 'legende', 'ordre', 'miniature', 'largeur', 'hauteur'];

    protected static function booted(): void
    {
        // New photos go to the end of the album.
        static::creating(function (Photo $photo) {
            $photo->ordre ??= (int) static::where('galerie_id', $photo->galerie_id)->max('ordre') + 1;
        });

        // Resize and make the thumbnail whenever the file changes.
        static::saving(function (Photo $photo) {
            if ($photo->isDirty('image') && $photo->image) {
                $photo->fill(Images::optimiser($photo->image));
            }
        });

        static::deleted(function (Photo $photo) {
            Storage::disk('public')->delete(array_filter([$photo->image, $photo->miniature]));
        });
    }

    public function galerie(): BelongsTo
    {
        return $this->belongsTo(Galerie::class);
    }

    public function urlMiniature(): string
    {
        return Storage::url($this->miniature ?: $this->image);
    }

    public function url(): string
    {
        return Storage::url($this->image);
    }
}
