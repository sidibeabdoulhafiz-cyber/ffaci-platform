<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AbonneNewsletter extends Model
{
    protected $table = 'abonnes_newsletter';

    protected $fillable = ['email', 'token', 'confirme_at', 'desabonne_at', 'ip'];

    protected $casts = [
        'confirme_at' => 'datetime',
        'desabonne_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (AbonneNewsletter $abonne) {
            $abonne->token ??= Str::random(64);
        });
    }

    public function scopeActifs(Builder $query): Builder
    {
        return $query->whereNotNull('confirme_at')->whereNull('desabonne_at');
    }

    public function estActif(): bool
    {
        return $this->confirme_at !== null && $this->desabonne_at === null;
    }
}
