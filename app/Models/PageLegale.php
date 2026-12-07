<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageLegale extends Model
{
    protected $table = 'pages_legales';

    protected $fillable = ['cle', 'titre', 'contenu'];
}
