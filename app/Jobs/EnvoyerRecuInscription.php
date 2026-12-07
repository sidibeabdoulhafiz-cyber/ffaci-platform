<?php

namespace App\Jobs;

use App\Mail\RecuInscriptionMail;
use App\Models\Participant;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Sends the registration receipt by e-mail (if given) and by WhatsApp
 * (once the business account is connected).
 */
class EnvoyerRecuInscription implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public Participant $participant) {}

    public function handle(WhatsAppService $whatsapp): void
    {
        $p = $this->participant->loadMissing(['edition', 'parcours', 'pays']);

        $envoye = false;

        if ($p->email && filter_var($p->email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($p->email)->send(new RecuInscriptionMail($p));
            $envoye = true;
        }

        $numero = WhatsAppService::numeroParticipant($p);
        if ($numero && $whatsapp->modeleDisponible('recu')) {
            // Template body expected: {{1}} first name, {{2}} registration number,
            // {{3}} course, {{4}} receipt link.
            $whatsapp->envoyerModele($numero, 'recu', [
                $p->prenom,
                $p->numero_inscription,
                $p->parcours?->nom ?? '',
                $p->urlRecu(),
            ]);
            $envoye = true;
        }

        if ($envoye) {
            $p->forceFill(['recu_envoye_at' => now()])->saveQuietly();
        }
    }
}
