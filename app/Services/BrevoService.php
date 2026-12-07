<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Keeps the newsletter contact list in step with confirmed subscribers.
 * Does nothing until BREVO_API_KEY and BREVO_LIST_ID are configured.
 */
class BrevoService
{
    private const API = 'https://api.brevo.com/v3';

    public function estConfigure(): bool
    {
        return filled(config('services.brevo.key')) && filled(config('services.brevo.list_id'));
    }

    public function ajouter(string $email): bool
    {
        return $this->appel('post', '/contacts', [
            'email' => $email,
            'listIds' => [(int) config('services.brevo.list_id')],
            'updateEnabled' => true,
        ]);
    }

    public function retirer(string $email): bool
    {
        $liste = (int) config('services.brevo.list_id');

        return $this->appel('post', "/contacts/lists/{$liste}/contacts/remove", [
            'emails' => [$email],
        ]);
    }

    private function appel(string $methode, string $chemin, array $donnees): bool
    {
        if (! $this->estConfigure()) {
            return false;
        }

        try {
            $reponse = Http::withHeaders(['api-key' => config('services.brevo.key')])
                ->acceptJson()
                ->timeout(8)
                ->{$methode}(self::API.$chemin, $donnees);

            if ($reponse->failed()) {
                Log::warning('Newsletter list sync failed', ['path' => $chemin, 'status' => $reponse->status(), 'body' => $reponse->body()]);
            }

            return $reponse->successful();
        } catch (Throwable $e) {
            Log::warning('Newsletter list sync error', ['path' => $chemin, 'error' => $e->getMessage()]);

            return false;
        }
    }
}
