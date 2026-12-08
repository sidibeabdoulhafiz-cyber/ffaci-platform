<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One message to one participant on one channel, and what became of it. */
class EnvoiDestinataire extends Model
{
    protected $table = 'envois_destinataires';

    public const EN_ATTENTE = 'en_attente';
    public const EN_COURS = 'en_cours';
    public const ENVOYE = 'envoye';
    public const DELIVRE = 'delivre';
    public const OUVERT = 'ouvert';
    public const ECHEC = 'echec';
    public const IMPOSSIBLE = 'impossible';

    /** Order of progress: a later event never moves a message backwards. */
    public const RANG = [
        self::EN_ATTENTE => 0, self::EN_COURS => 1, self::ENVOYE => 2,
        self::DELIVRE => 3, self::OUVERT => 4, self::ECHEC => 5, self::IMPOSSIBLE => 5,
    ];

    public const LIBELLES = [
        self::EN_ATTENTE => 'En attente',
        self::EN_COURS => 'En cours',
        self::ENVOYE => 'Envoyé',
        self::DELIVRE => 'Délivré',
        self::OUVERT => 'Ouvert',
        self::ECHEC => 'Échec',
        self::IMPOSSIBLE => 'Aucun canal',
    ];

    public const COULEURS = [
        self::EN_ATTENTE => 'gray',
        self::EN_COURS => 'info',
        self::ENVOYE => 'info',
        self::DELIVRE => 'success',
        self::OUVERT => 'success',
        self::ECHEC => 'danger',
        self::IMPOSSIBLE => 'warning',
    ];

    public const CANAUX = ['email' => 'E-mail', 'whatsapp' => 'WhatsApp', 'aucun' => '—'];

    protected $fillable = ['envoi_id', 'participant_id', 'canal', 'adresse', 'statut', 'erreur', 'message_id', 'envoye_at'];

    protected function casts(): array
    {
        return ['envoye_at' => 'datetime'];
    }

    public function envoi(): BelongsTo
    {
        return $this->belongsTo(Envoi::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    /** Moves the status forward only (a late "delivered" never hides "opened"). */
    public function avancerVers(string $statut, ?string $erreur = null): void
    {
        if ($statut !== self::ECHEC && (self::RANG[$statut] ?? 0) <= (self::RANG[$this->statut] ?? 0)) {
            return;
        }
        $this->forceFill(['statut' => $statut, 'erreur' => $erreur ? mb_strimwidth($erreur, 0, 250) : $this->erreur])->save();
    }
}
