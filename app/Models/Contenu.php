<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * One editable public text or image. Defaults come from config/contenus.php.
 */
class Contenu extends Model
{
    protected $fillable = ['cle', 'valeur'];

    protected $casts = ['valeur' => 'json'];

    /**
     * Flat list of definitions: key => [type, label, default].
     */
    public static function definitions(): array
    {
        return once(function () {
            $defs = [];
            foreach (config('contenus') as $page) {
                foreach ($page['sections'] as $champs) {
                    $defs += $champs;
                }
            }

            return $defs;
        });
    }

    private static function enregistres(): Collection
    {
        return once(fn () => static::pluck('valeur', 'cle'));
    }

    /**
     * Saved value if filled in, otherwise the default.
     */
    public static function valeur(string $cle): mixed
    {
        $valeur = static::enregistres()->get($cle);

        return filled($valeur) ? $valeur : (static::definitions()[$cle][2] ?? null);
    }

    public static function texte(string $cle): string
    {
        return (string) static::valeur($cle);
    }

    /** @return array<int, string> paragraphs separated by blank lines */
    public static function paragraphes(string $cle): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', static::texte($cle)))));
    }

    /** @return array<int, mixed> */
    public static function liste(string $cle): array
    {
        $valeur = static::valeur($cle);

        return is_array($valeur) ? array_values(array_filter($valeur, fn ($v) => filled($v))) : [];
    }
}
