<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Minishlink\WebPush\VAPID;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sends queued e-mails / WhatsApp messages (receipts, announcements) on hosts
// where only a cron is available:  * * * * * php artisan schedule:run
\Illuminate\Support\Facades\Schedule::command('queue:work --stop-when-empty --max-time=55 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

// Finishes sending campaigns when nobody keeps the follow-up page open.
Schedule::call(function () {
    $service = app(\App\Services\EnvoiRecus::class);
    \App\Models\Envoi::whereNull('termine_at')->each(fn ($envoi) => $service->avancer($envoi, 40));
})->everyMinute()->name('envois')->withoutOverlapping();

// Keep the dashboard activity feed short.
Schedule::call(fn () => \App\Models\Activite::where('created_at', '<', now()->subDays(90))->delete())->daily();

// Browser notifications: prints the keys to copy into .env (once, before going live).
Artisan::command('notifications:cles', function () {
    $cles = VAPID::createVapidKeys();
    $this->line('VAPID_PUBLIC_KEY='.$cles['publicKey']);
    $this->line('VAPID_PRIVATE_KEY='.$cles['privateKey']);
    $this->comment('Copiez ces deux lignes dans .env, puis lancez php artisan config:clear.');
})->purpose('Generate the keys used to send browser notifications');
