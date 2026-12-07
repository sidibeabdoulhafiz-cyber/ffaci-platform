<?php

namespace App\Jobs;

use App\Models\NotificationPush;
use App\Services\NotificationsNavigateur;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class EnvoyerNotificationPush implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public NotificationPush $notification) {}

    public function handle(NotificationsNavigateur $service): void
    {
        $resultat = $service->envoyer($this->notification);

        $this->notification->forceFill([
            'envoyee_at' => now(),
            'nb_recus' => $resultat['recus'],
            'nb_echecs' => $resultat['echecs'],
        ])->saveQuietly();
    }
}
