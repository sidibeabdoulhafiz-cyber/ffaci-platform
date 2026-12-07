<?php

namespace App\Http\Controllers;

use App\Models\AbonneNewsletter;
use App\Services\BrevoService;
use App\Support\Seo;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function confirmer(string $token, BrevoService $liste): View
    {
        $abonne = AbonneNewsletter::where('token', $token)->firstOrFail();

        if (! $abonne->estActif()) {
            $abonne->update(['confirme_at' => now(), 'desabonne_at' => null]);
            $liste->ajouter($abonne->email);
        }

        return $this->page(
            'Inscription confirmée',
            'Votre adresse est confirmée. Vous recevrez nos prochaines annonces par e-mail.',
            $abonne
        );
    }

    public function desinscrire(string $token, BrevoService $liste): View
    {
        $abonne = AbonneNewsletter::where('token', $token)->firstOrFail();

        if ($abonne->desabonne_at === null) {
            $abonne->update(['desabonne_at' => now()]);
            $liste->retirer($abonne->email);
        }

        return $this->page(
            'Désinscription prise en compte',
            'Vous ne recevrez plus nos e-mails. Vous pouvez vous réinscrire à tout moment depuis le bas de chaque page du site.',
            $abonne
        );
    }

    private function page(string $titre, string $texte, AbonneNewsletter $abonne): View
    {
        return view('pages.newsletter', [
            'titre' => $titre,
            'texte' => $texte,
            'abonne' => $abonne,
            'seo' => new Seo(titre: $titre, indexable: false),
        ]);
    }
}
