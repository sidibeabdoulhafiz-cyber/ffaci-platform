<?php

namespace App\Services;

use App\Models\AbonnementPush;
use App\Models\NotificationPush;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Browser notifications (Web Push). Needs the VAPID keys in .env:
 * generate them once with `php artisan notifications:cles`.
 */
class NotificationsNavigateur
{
    public static function estConfigure(): bool
    {
        return filled(config('services.webpush.public_key')) && filled(config('services.webpush.private_key'));
    }

    public static function clePublique(): ?string
    {
        return config('services.webpush.public_key');
    }

    /**
     * Sends to every subscribed browser; removes the ones that no longer exist.
     *
     * @return array{recus:int, echecs:int}
     */
    public function envoyer(NotificationPush $notification): array
    {
        $webPush = new WebPush(['VAPID' => [
            'subject' => config('services.webpush.subject') ?: config('app.url'),
            'publicKey' => config('services.webpush.public_key'),
            'privateKey' => config('services.webpush.private_key'),
        ]], ['TTL' => 86400, 'urgency' => 'normal']);

        $contenu = json_encode([
            'titre' => $notification->titre,
            'message' => $notification->message,
            'lien' => $notification->lien ?: url('/'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $recus = 0;
        $echecs = 0;

        AbonnementPush::query()->chunkById(500, function ($abonnements) use ($webPush, $contenu, &$recus, &$echecs) {
            foreach ($abonnements as $a) {
                $webPush->queueNotification(Subscription::create([
                    'endpoint' => $a->endpoint,
                    'publicKey' => $a->cle_p256dh,
                    'authToken' => $a->cle_auth,
                    'contentEncoding' => 'aes128gcm',
                ]), $contenu);
            }

            foreach ($webPush->flush() as $rapport) {
                if ($rapport->isSuccess()) {
                    $recus++;
                    continue;
                }
                $echecs++;
                // The visitor revoked the permission or the browser dropped it.
                if ($rapport->isSubscriptionExpired()) {
                    AbonnementPush::where('endpoint', $rapport->getEndpoint())->delete();
                }
            }
        });

        return ['recus' => $recus, 'echecs' => $echecs];
    }
}
