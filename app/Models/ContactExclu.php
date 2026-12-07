<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactExclu extends Model
{
    protected $table = 'contacts_exclus';

    protected $fillable = ['email'];
}
