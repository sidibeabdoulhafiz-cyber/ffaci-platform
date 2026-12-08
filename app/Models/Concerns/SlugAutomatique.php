<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Fills the slug from a source column when it is empty, and keeps it unique.
 * Once set, it never changes on its own, so published links stay valid.
 * The model declares: protected string $sourceSlug = 'titre';
 */
trait SlugAutomatique
{
    protected static function bootSlugAutomatique(): void
    {
        static::saving(function ($modele) {
            $source = blank($modele->slug) ? (string) $modele->{$modele->sourceSlug} : $modele->slug;
            $modele->slug = static::slugUnique($source, $modele->getKey());
        });
    }

    public static function slugUnique(string $source, mixed $ignorerId = null): string
    {
        $base = Str::limit(Str::slug($source), 80, '') ?: 'page';
        if (ctype_digit($base)) {
            $base = 'n-'.$base;
        }

        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignorerId, fn ($q) => $q->whereKeyNot($ignorerId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
