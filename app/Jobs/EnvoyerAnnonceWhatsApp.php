<?php

namespace App\Jobs;

use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class EnvoyerAnnonceWhatsApp implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    /** @param array<int, string> $variables */
    public function __construct(public string $numero, public array $variables) {}

    public function handle(WhatsAppService $whatsapp): void
    {
        $whatsapp->envoyerModele($this->numero, 'annonce', $this->variables);
    }
}
