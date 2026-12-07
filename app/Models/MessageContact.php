<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageContact extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Message';

    protected $table = 'messages_contact';

    protected $fillable = ['nom', 'email', 'telephone', 'sujet', 'message', 'lu_at', 'reponse', 'repondu_at', 'repondu_par'];

    protected $casts = ['lu_at' => 'datetime', 'repondu_at' => 'datetime'];

    public function scopeNonLus(Builder $query): Builder
    {
        return $query->whereNull('lu_at');
    }

    public function auteurReponse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repondu_par');
    }

    public function marquerLu(): void
    {
        if (! $this->lu_at) {
            $this->forceFill(['lu_at' => now()])->save();
        }
    }

    public function libelleJournal(): string
    {
        return ($this->sujet ? $this->sujet.' : ' : '').$this->nom;
    }
}
