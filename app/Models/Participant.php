<?php

namespace App\Models;

use App\Enums\Sexe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    protected $fillable = [
    'edition_id',
    'parcours_id',
    'pays_id',
    'numero_inscription',
    'numero_cni',
    'nom',
    'prenom',
    'whatsapp',
    'sexe',
    'date_naissance',
    'email',
    'consentement_at',
    'accepte_communications',
];

    protected $casts = [
        'sexe' => Sexe::class,
        'date_naissance' => 'date',
        'consentement_at' => 'datetime',
        'accepte_communications' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Participant $participant) {
            if (empty($participant->numero_inscription)) {
                $participant->numero_inscription = app(\App\Services\NumeroInscriptionService::class)
                    ->generate($participant->edition);
            }
        });
    }
    /**
     * Permanent signed link to the printable receipt.
     */
    public function urlRecu(): string
    {
        return \Illuminate\Support\Facades\URL::signedRoute('inscription.recu', ['participant' => $this->numero_inscription]);
    }

    public function pays(): BelongsTo
    {
        return $this->belongsTo(Pays::class);
    }

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    public function parcours(): BelongsTo
    {
        return $this->belongsTo(Parcours::class);
    }
    
    public function corps(): BelongsTo
    {
        return $this->belongsTo(Corps::class, 'corps_id');
    }
}
