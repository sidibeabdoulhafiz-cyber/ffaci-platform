<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcoursModele extends Model
{
    protected $table = 'parcours_modeles';

    protected $fillable = ['nom', 'distance', 'public_vise', 'description', 'ordre', 'actif'];

    protected $casts = ['actif' => 'boolean'];

    public static function pourDistance(?string $distance): ?self
    {
        $km = self::kilometres($distance);

        return $km === null ? null : once(fn () => static::all())
            ->first(fn (self $m) => self::kilometres($m->distance) === $km);
    }

    // Same reading API as Parcours, so views can list either.
    public function publicAffiche(): ?string
    {
        return $this->public_vise;
    }

    public function descriptionAffichee(): ?string
    {
        return $this->description;
    }

    public function distanceAffichee(): string
    {
        $d = trim((string) $this->distance);

        return is_numeric(str_replace(',', '.', $d)) ? $d.' km' : $d;
    }

    /** "15 km", "15km", "15" → "15". */
    public static function kilometres(?string $distance): ?string
    {
        return preg_match('/\d+(?:[.,]\d+)?/', (string) $distance, $m) ? str_replace(',', '.', $m[0]) : null;
    }
}
