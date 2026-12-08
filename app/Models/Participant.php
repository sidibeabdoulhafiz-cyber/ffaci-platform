<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use App\Enums\Sexe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Inscription';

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
        'recu_envoye_at' => 'datetime',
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

    /** Permanent signed link that downloads the receipt as a PDF file. */
    public function urlRecuPdf(): string
    {
        return \Illuminate\Support\Facades\URL::signedRoute('inscription.recu.pdf', ['participant' => $this->numero_inscription]);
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

    public function libelleJournal(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }
}
