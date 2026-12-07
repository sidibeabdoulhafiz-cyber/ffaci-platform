<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;

/** A notification written in the admin and sent to every subscribed browser. */
class NotificationPush extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Notification';

    protected $table = 'notifications_push';

    protected $fillable = ['titre', 'message', 'lien', 'envoyee_at', 'nb_recus', 'nb_echecs'];

    protected function casts(): array
    {
        return ['envoyee_at' => 'datetime'];
    }
}
