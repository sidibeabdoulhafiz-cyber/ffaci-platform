<?php

namespace App\Http\Controllers;

use App\Models\EnvoiDestinataire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Delivery reports from the e-mail provider (Brevo transactional webhook):
 * delivered, opened, bounced… Each report updates the matching message line.
 * The URL carries a secret so nobody else can post fake reports.
 */
class RapportEmailController extends Controller
{
    private const EVENEMENTS = [
        'delivered' => EnvoiDestinataire::DELIVRE,
        'opened' => EnvoiDestinataire::OUVERT,
        'unique_opened' => EnvoiDestinataire::OUVERT,
        'click' => EnvoiDestinataire::OUVERT,
        'hard_bounce' => EnvoiDestinataire::ECHEC,
        'soft_bounce' => EnvoiDestinataire::ECHEC,
        'blocked' => EnvoiDestinataire::ECHEC,
        'invalid_email' => EnvoiDestinataire::ECHEC,
        'spam' => EnvoiDestinataire::ECHEC,
        'error' => EnvoiDestinataire::ECHEC,
    ];

    private const RAISONS = [
        'hard_bounce' => 'Adresse e-mail inexistante',
        'soft_bounce' => 'Boîte de réception pleine ou indisponible',
        'blocked' => 'Message bloqué par le fournisseur',
        'invalid_email' => 'Adresse e-mail invalide',
        'spam' => 'Signalé comme indésirable',
        'error' => 'Erreur du fournisseur d\'e-mails',
    ];

    public function __invoke(Request $request, string $secret): JsonResponse
    {
        $attendu = (string) config('services.brevo.webhook_secret');
        abort_unless($attendu !== '' && hash_equals($attendu, $secret), 404);

        $evenement = (string) $request->input('event');
        $statut = self::EVENEMENTS[$evenement] ?? null;
        if (! $statut) {
            return response()->json(['ok' => true]);
        }

        $ligne = $this->ligne($request);
        $ligne?->avancerVers($statut, $statut === EnvoiDestinataire::ECHEC ? (self::RAISONS[$evenement] ?? $request->input('reason')) : null);

        return response()->json(['ok' => true]);
    }

    private function ligne(Request $request): ?EnvoiDestinataire
    {
        $custom = (string) ($request->input('X-Mailin-custom') ?? $request->input('x-mailin-custom') ?? '');
        if (preg_match('/^envoi:(\d+)$/', trim($custom), $m)) {
            return EnvoiDestinataire::find((int) $m[1]);
        }

        $messageId = trim((string) $request->input('message-id'), '<> ');

        return $messageId !== '' ? EnvoiDestinataire::where('message_id', $messageId)->first() : null;
    }
}
