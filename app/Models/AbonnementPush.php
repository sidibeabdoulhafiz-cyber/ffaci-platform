<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A browser (phone or computer) that accepted the site's notifications. */
class AbonnementPush extends Model
{
    protected $table = 'abonnements_push';

    protected $fillable = ['endpoint', 'cle_p256dh', 'cle_auth', 'appareil'];
}
