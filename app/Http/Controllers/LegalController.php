<?php

namespace App\Http\Controllers;

use App\Models\PageLegale;
use App\Models\ParametreSite;
use App\Support\Seo;
use Illuminate\View\View;

class LegalController extends Controller
{
    private const TITRES = [
        'mentions-legales' => 'Mentions légales',
        'confidentialite' => 'Politique de confidentialité',
        'cookies' => 'Politique de cookies',
    ];

    public function __invoke(string $page): View
    {
        $enregistree = PageLegale::firstWhere('cle', $page);
        $titre = $enregistree?->titre ?: self::TITRES[$page];

        return view('pages.legale', [
            'page' => $page,
            'titre' => $titre,
            'contenu' => $enregistree?->contenu,
            'site' => ParametreSite::current(),
            'majLe' => $enregistree?->contenu ? $enregistree->updated_at : null,
            'seo' => new Seo(
                titre: $titre,
                fil: [$titre => Seo::route('legal', $page)],
            ),
        ]);
    }
}
