<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A browser (phone or computer) that accepted the site's notifications. */
class AbonnementPush extends Model
{
    protected $table = 'abonnements_push';

    protected $fillable = ['endpoint', 'endpoint_hash', 'cle_p256dh', 'cle_auth', 'appareil'];

    public static function empreinte(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }

    protected static function booted(): void
    {
        static::saving(fn (self $a) => $a->endpoint_hash = self::empreinte($a->endpoint));
    }

    public function scopePourEndpoint(Builder $requete, string $endpoint): Builder
    {
        return $requete->where('endpoint_hash', self::empreinte($endpoint));
    }
}
