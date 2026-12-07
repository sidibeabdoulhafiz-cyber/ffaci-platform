<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;

class ParametreSite extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Paramètres du site';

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
        'instagram',
        'tiktok',
        'x_twitter',
        'linkedin',
        'whatsapp_groupe_url',
        'adresse_postale',
        'responsable_publication',
        'hebergeur',
        'google_site_verification',
    ];

    /**
     * Social profiles that are filled in, in display order: key => [label, url].
     */
    public function reseauxSociaux(): array
    {
        return collect([
            'facebook' => ['Facebook', $this->facebook],
            'instagram' => ['Instagram', $this->instagram],
            'youtube' => ['YouTube', $this->youtube],
            'tiktok' => ['TikTok', $this->tiktok],
            'x' => ['X', $this->x_twitter],
            'linkedin' => ['LinkedIn', $this->linkedin],
        ])->filter(fn ($r) => filled($r[1]))->all();
    }

    /**
     * Retourne l'unique ligne de paramètres, en la créant si besoin.
     */
    public static function current(): self
    {
        return once(fn () => static::first() ?? static::create([
            'nom_plateforme' => 'COFFACI',
            'whatsapp_groupe_url' => 'https://chat.whatsapp.com/D7rry2YUBNtL7DFMOkWlwh',
        ]));
    }

    public function libelleJournal(): string
    {
        return 'mis à jour';
    }
}
