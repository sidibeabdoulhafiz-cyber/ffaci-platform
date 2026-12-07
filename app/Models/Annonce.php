<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use App\Jobs\EnvoyerAnnonceWhatsApp;
use App\Mail\AnnonceMail;
use App\Services\WhatsAppService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Annonce extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Annonce';

    protected $fillable = [
        'sujet', 'message', 'cible_participants', 'cible_abonnes',
        'envoyer_whatsapp', 'nombre_destinataires', 'nombre_whatsapp', 'envoyee_at', 'user_id',
    ];

    protected $attributes = [
        'cible_participants' => true,
        'cible_abonnes' => true,
        'envoyer_whatsapp' => false,
    ];

    protected $casts = [
        'cible_participants' => 'boolean',
        'cible_abonnes' => 'boolean',
        'envoyer_whatsapp' => 'boolean',
        'envoyee_at' => 'datetime',
    ];

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Unique, lower-cased e-mail addresses this announcement goes to:
     * past participants who did not refuse news + confirmed subscribers,
     * minus anyone who unsubscribed.
     *
     * @return Collection<int, string>
     */
    public function destinataires(): Collection
    {
        $emails = collect();

        if ($this->cible_participants) {
            $emails = $emails->merge(
                Participant::whereNotNull('email')
                    ->where(fn ($q) => $q->whereNull('accepte_communications')->orWhere('accepte_communications', true))
                    ->pluck('email')
            );
        }

        if ($this->cible_abonnes) {
            $emails = $emails->merge(AbonneNewsletter::actifs()->pluck('email'));
        }

        $exclus = ContactExclu::pluck('email')
            ->merge(AbonneNewsletter::whereNotNull('desabonne_at')->pluck('email'))
            ->map(fn ($e) => Str::lower(trim($e)))
            ->flip();

        return $emails
            ->map(fn ($e) => Str::lower(trim($e)))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL) && ! $exclus->has($e))
            ->unique()
            ->values();
    }

    /**
     * Unique international WhatsApp numbers of past participants who did not refuse news.
     *
     * @return Collection<int, string>
     */
    public function numerosWhatsApp(): Collection
    {
        return Participant::with('pays')
            ->where(fn ($q) => $q->whereNull('accepte_communications')->orWhere('accepte_communications', true))
            ->get(['id', 'whatsapp', 'pays_id'])
            ->map(fn (Participant $p) => WhatsAppService::numeroParticipant($p))
            ->filter()
            ->unique()
            ->values();
    }

    /**
     * Queues one e-mail per recipient (and one WhatsApp template message per
     * number when that channel is enabled and connected). Returns the counts.
     *
     * @return array{emails: int, whatsapp: int}
     */
    public function envoyer(): array
    {
        $emails = $this->destinataires();
        foreach ($emails as $email) {
            Mail::to($email)->queue(new AnnonceMail($this, $email));
        }

        $whatsapp = 0;
        if ($this->envoyer_whatsapp && app(WhatsAppService::class)->modeleDisponible('annonce')) {
            // Template body expected: {{1}} registration link.
            foreach ($this->numerosWhatsApp() as $numero) {
                EnvoyerAnnonceWhatsApp::dispatch($numero, [route('inscription')]);
                $whatsapp++;
            }
        }

        $this->update([
            'nombre_destinataires' => $emails->count(),
            'nombre_whatsapp' => $whatsapp,
            'envoyee_at' => now(),
        ]);

        return ['emails' => $emails->count(), 'whatsapp' => $whatsapp];
    }
}
