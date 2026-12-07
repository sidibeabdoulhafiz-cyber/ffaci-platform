<?php

namespace App\Http\Controllers;

use App\Models\ParametreSite;
use App\Support\Seo;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/** Installable app: manifest and offline page. */
class PwaController extends Controller
{
    public function manifest(): JsonResponse
    {
        $site = ParametreSite::current();
        $icone = fn (string $fichier, int $taille, string $usage = 'any') => [
            'src' => asset('icones/'.$fichier), 'sizes' => $taille.'x'.$taille, 'type' => 'image/png', 'purpose' => $usage,
        ];

        return response()->json([
            'name' => "Foulées des Forces Armées de Côte d'Ivoire",
            'short_name' => $site->nom_plateforme ?: 'COFFACI',
            'description' => 'Inscriptions, programme et actualités des Foulées des Forces Armées de Côte d\'Ivoire.',
            'lang' => 'fr',
            'start_url' => '/?source=app',
            'scope' => '/',
            'display' => 'standalone',
            'background_color' => '#FAF8FC',
            'theme_color' => '#4B2E83',
            'icons' => [
                $icone('icone-192.png', 192),
                $icone('icone-512.png', 512),
                $icone('icone-masquable-512.png', 512, 'maskable'),
            ],
            'shortcuts' => [
                ['name' => "S'inscrire", 'url' => '/inscription', 'icons' => [$icone('icone-192.png', 192)]],
                ['name' => 'Programme', 'url' => '/programme', 'icons' => [$icone('icone-192.png', 192)]],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function horsLigne(): View
    {
        return view('pages.hors-ligne', [
            'seo' => new Seo(titre: 'Hors connexion', indexable: false),
        ]);
    }
}
