<?php

namespace App\Support;

use App\Models\ParametreSite;
use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;

/** The registration receipt as a PDF (download link and e-mail attachment). */
class RecuPdf
{
    public static function nomFichier(Participant $participant): string
    {
        return 'recu-'.$participant->numero_inscription.'.pdf';
    }

    public static function contenu(Participant $participant): string
    {
        $logo = public_path('icones/icone-512.png');

        return Pdf::loadView('pdf.recu', [
            'participant' => $participant->loadMissing(['edition', 'parcours']),
            'site' => ParametreSite::current(),
            'logo' => is_file($logo) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logo)) : '',
        ])->setPaper('a5')->setOption(['isFontSubsettingEnabled' => true, 'isRemoteEnabled' => false])->output();
    }
}
