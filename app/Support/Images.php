<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Keeps photos light: caps the original at 2000 px and makes a ~600 px WebP
 * thumbnail for grids. Uses GD only; silently skips what it cannot read.
 */
class Images
{
    public const LARGEUR_MAX = 2000;

    public const LARGEUR_MINIATURE = 640;

    /** @return array{miniature: ?string, largeur: ?int, hauteur: ?int} */
    public static function optimiser(string $chemin, string $disque = 'public'): array
    {
        $vide = ['miniature' => null, 'largeur' => null, 'hauteur' => null];
        $stockage = Storage::disk($disque);
        if (! function_exists('imagecreatefromstring') || ! $stockage->exists($chemin)) {
            return $vide;
        }

        $source = @imagecreatefromstring($stockage->get($chemin));
        if (! $source) {
            return $vide;
        }
        $source = self::redresser($source, $stockage->path($chemin));
        [$l, $h] = [imagesx($source), imagesy($source)];

        // Cap the original (phones send 4000+ px pictures).
        if ($l > self::LARGEUR_MAX) {
            $reduite = self::redimensionner($source, self::LARGEUR_MAX);
            ob_start();
            imagejpeg($reduite, null, 82);
            $stockage->put($chemin, ob_get_clean());
            [$l, $h] = [imagesx($reduite), imagesy($reduite)];
            imagedestroy($reduite);
        }

        $mini = self::redimensionner($source, min(self::LARGEUR_MINIATURE, $l));
        ob_start();
        function_exists('imagewebp') ? imagewebp($mini, null, 78) : imagejpeg($mini, null, 78);
        $cheminMini = 'miniatures/'.pathinfo($chemin, PATHINFO_DIRNAME).'/'.pathinfo($chemin, PATHINFO_FILENAME)
            .(function_exists('imagewebp') ? '.webp' : '.jpg');
        $stockage->put($cheminMini, ob_get_clean());
        imagedestroy($mini);
        imagedestroy($source);

        return ['miniature' => $cheminMini, 'largeur' => $l, 'hauteur' => $h];
    }

    private static function redimensionner(\GdImage $image, int $largeur): \GdImage
    {
        $hauteur = (int) round(imagesy($image) * $largeur / imagesx($image));
        $cible = imagecreatetruecolor($largeur, $hauteur);
        imagecopyresampled($cible, $image, 0, 0, 0, 0, $largeur, $hauteur, imagesx($image), imagesy($image));

        return $cible;
    }

    /** Phone photos are often stored sideways with an EXIF orientation flag. */
    private static function redresser(\GdImage $image, string $fichier): \GdImage
    {
        $exif = function_exists('exif_read_data') ? @exif_read_data($fichier) : false;
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180, 6 => -90, 8 => 90, default => 0,
        };

        return $angle ? (imagerotate($image, $angle, 0) ?: $image) : $image;
    }
}
