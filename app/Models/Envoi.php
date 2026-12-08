<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A sending campaign started from the admin, followed message by message. */
class Envoi extends Model
{
    protected $table = 'envois';

    protected $fillable = ['libelle', 'edition_id', 'user_id', 'total', 'termine_at'];

    protected function casts(): array
    {
        return ['termine_at' => 'datetime'];
    }

    public function destinataires(): HasMany
    {
        return $this->hasMany(EnvoiDestinataire::class);
    }

    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Count of messages per status, e.g. ['envoye' => 12, 'echec' => 1]. */
    public function compteParStatut(): array
    {
        return $this->destinataires()->selectRaw('statut, count(*) as n')->groupBy('statut')->pluck('n', 'statut')->all();
    }

    /** Messages no longer waiting, as a percentage. */
    public function progression(): int
    {
        $total = $this->destinataires()->count();
        if ($total === 0) {
            return 100;
        }
        $restants = $this->destinataires()->whereIn('statut', [EnvoiDestinataire::EN_ATTENTE, EnvoiDestinataire::EN_COURS])->count();

        return (int) floor(($total - $restants) * 100 / $total);
    }
}
