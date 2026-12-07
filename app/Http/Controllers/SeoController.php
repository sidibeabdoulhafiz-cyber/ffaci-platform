<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use App\Models\Edition;
use App\Models\Galerie;
use App\Support\Seo;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $edition = Edition::aAfficher();

        $urls = collect([
            ['loc' => Seo::absolu('/'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => Seo::route('actualites'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => Seo::route('galerie'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => Seo::route('a-propos'), 'changefreq' => 'yearly', 'priority' => '0.6'],
            ['loc' => Seo::route('contact'), 'changefreq' => 'yearly', 'priority' => '0.4'],
        ]);

        // Always listed: these pages exist every year, open or closed.
        $urls->push(['loc' => Seo::route('programme'), 'lastmod' => $edition?->updated_at, 'changefreq' => 'weekly', 'priority' => '0.9']);
        $urls->push(['loc' => Seo::route('inscription'), 'changefreq' => 'weekly', 'priority' => '0.9']);
        foreach (['mentions-legales', 'confidentialite', 'cookies'] as $page) {
            $urls->push(['loc' => Seo::route('legal', $page), 'changefreq' => 'yearly', 'priority' => '0.2']);
        }

        Actualite::publiees()->latest('published_at')->get(['slug', 'published_at', 'updated_at'])
            ->each(fn ($a) => $urls->push([
                'loc' => Seo::route('actualites.show', $a->slug),
                'lastmod' => $a->updated_at ?? $a->published_at,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ]));

        Galerie::where('publie', true)->latest()->get(['id', 'slug', 'updated_at'])
            ->each(fn ($g) => $urls->push([
                'loc' => Seo::route('galerie.show', $g),
                'lastmod' => $g->updated_at,
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ]));

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lignes = app()->environment('production')
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', 'Disallow: /newsletter/', '', 'Sitemap: '.Seo::route('sitemap')]
            // Never let a staging/local copy get indexed.
            : ['User-agent: *', 'Disallow: /', '', 'Sitemap: '.Seo::route('sitemap')];

        return response(implode("\n", $lignes)."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
