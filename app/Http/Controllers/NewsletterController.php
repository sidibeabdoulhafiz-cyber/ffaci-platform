<?php

namespace App\Http\Controllers;

use App\Models\AbonneNewsletter;
use App\Models\ContactExclu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    /**
     * One-click opt-out from announcement e-mails (past participants and subscribers).
     */
    public function desinscrireAnnonces(Request $request, BrevoService $liste): View
    {
        $email = Str::lower(trim((string) $request->query('email')));
        abort_unless(filter_var($email, FILTER_VALIDATE_EMAIL), 404);

        ContactExclu::firstOrCreate(['email' => $email]);

        $abonne = AbonneNewsletter::firstWhere('email', $email);
        if ($abonne && $abonne->desabonne_at === null) {
            $abonne->update(['desabonne_at' => now()]);
            $liste->retirer($email);
        }

        return view('pages.newsletter', [
            'titre' => 'Désinscription prise en compte',
            'texte' => 'Vous ne recevrez plus nos annonces par e-mail.',
            'abonne' => $abonne ?? new AbonneNewsletter,
            'seo' => new Seo(titre: 'Désinscription', indexable: false),
        ]);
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
