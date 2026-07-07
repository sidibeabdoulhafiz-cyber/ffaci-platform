<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pays extends Model
{
    protected $table = 'pays';

    protected $fillable = ['nom', 'code_iso', 'indicatif_telephone'];

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }
}