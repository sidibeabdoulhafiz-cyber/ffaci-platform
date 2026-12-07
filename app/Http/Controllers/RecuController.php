<?php

namespace App\Http\Controllers;

use App\Models\ParametreSite;
use App\Models\Participant;
use App\Support\Seo;
use Illuminate\View\View;

/**
 * Printable registration receipt, reachable only through a signed link.
 */
class RecuController extends Controller
{
    public function __invoke(Participant $participant): View
    {
        return view('pages.recu', [
            'participant' => $participant->load(['edition', 'parcours', 'pays']),
            'site' => ParametreSite::current(),
            'seo' => new Seo(titre: 'Reçu d\'inscription '.$participant->numero_inscription, indexable: false),
        ]);
    }
}
