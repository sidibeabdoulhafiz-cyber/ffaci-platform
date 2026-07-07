<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Corps extends Model
{
    protected $table = 'corps';

    protected $fillable = ['nom', 'actif', 'ordre'];

    protected $casts = ['actif' => 'boolean'];

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class, 'corps_id');
    }
}