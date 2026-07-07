<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParametreSite extends Model
{
    protected $table = 'parametres_site';

    protected $fillable = [
        'nom_plateforme',
        'description',
        'telephone_contact',
        'whatsapp_contact',
        'email_contact',
        'facebook',
        'youtube',
        'logo',
        'favicon',
        'image_couverture',
    ];

    /**
     * Retourne l'unique ligne de paramètres, en la créant si besoin.
     */
    public static function current(): self
    {
        return static::first() ?? static::create([
            'nom_plateforme' => 'COFFACI',
        ]);
    }
}
