<?php

namespace App\Http\Controllers;

use App\Models\ParametreSite;
use App\Models\Participant;
use App\Support\RecuPdf;
use App\Support\Seo;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Registration receipt, reachable only through a signed link:
 * as a web page, or as a PDF file downloaded in one tap.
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

    public function pdf(Participant $participant): Response
    {
        return response(RecuPdf::contenu($participant), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.RecuPdf::nomFichier($participant).'"',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
