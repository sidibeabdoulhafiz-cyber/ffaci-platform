<?php

namespace App\Jobs;

use App\Models\Participant;
use App\Services\EnvoiRecus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Sends one participant's receipt (e-mail, and WhatsApp once connected),
 * recorded in the sending follow-up like the campaigns.
 */
class EnvoyerRecuInscription implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public Participant $participant) {}

    public function handle(EnvoiRecus $envois): void
    {
        $envois->envoyerMaintenant($this->participant);
    }
}
