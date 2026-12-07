<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One line of the dashboard activity feed. */
class Activite extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'action', 'sujet_type', 'sujet_id', 'libelle'];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
