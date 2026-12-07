<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;

class PageLegale extends Model
{
    use Journalise;

    protected string $libelleJournal = 'Page légale';

    protected $table = 'pages_legales';

    protected $fillable = ['cle', 'titre', 'contenu'];
}
