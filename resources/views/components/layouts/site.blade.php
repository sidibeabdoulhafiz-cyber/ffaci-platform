@php
    use App\Support\Seo;

    $parametre = \App\Models\ParametreSite::current();
    $editionProgramme = \App\Models\Edition::aAfficher();
    $inscriptionsOuvertes = (bool) \App\Models\Edition::courante()?->inscriptionsSontOuvertes();
    $reseaux = $parametre->reseauxSociaux();
    $navigation = array_filter([
        'accueil' => 'Accueil',
        'programme' => $editionProgramme ? 'Programme' : null,
        'actualites' => 'Actualités',
        'galerie' => 'Galerie',
        'a-propos' => 'À propos',
        'contact' => 'Contact',
    ]);

    $seo ??= new Seo($title ?? $parametre->nom_plateforme);
    $seoTitre = $seo->titreDocument($parametre);
    $seoDescription = $seo->descriptionFinale($parametre);
    $seoImage = $seo->imageFinale($parametre);
    $seoCanonique = Seo::canonique();

    // Event colours (Ivorian flag) while an edition is running, COFFACI colours otherwise.
    $theme ??= \App\Models\Edition::themeDuSite();
@endphp
<!DOCTYPE html>
<html lang="fr" data-theme="{{ $theme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ route('pwa.manifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icones/apple-touch-icon.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ $parametre->nom_plateforme }}">
    <title>{{ $seoTitre }}</title>
    @if ($seoDescription)
        <meta name="description" content="{{ $seoDescription }}">
    @endif
    <link rel="canonical" href="{{ $seoCanonique }}">
    @unless ($seo->indexable)
        <meta name="robots" content="noindex, follow">
    @endunless

    <meta property="og:site_name" content="{{ $parametre->nom_plateforme }}">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="{{ $seo->type }}">
    <meta property="og:title" content="{{ $seoTitre }}">
    @if ($seoDescription)
        <meta property="og:description" content="{{ $seoDescription }}">
    @endif
    <meta property="og:url" content="{{ $seoCanonique }}">
    @if ($seoImage)
        <meta property="og:image" content="{{ $seoImage }}">
    @endif
    @if ($parametre->google_site_verification)
        <meta name="google-site-verification" content="{{ $parametre->google_site_verification }}">
    @endif
    <meta name="theme-color" content="{{ $theme === 'evenement' ? '#078C3C' : '#4B2E83' }}">
    <meta name="twitter:card" content="{{ $seoImage ? 'summary_large_image' : 'summary' }}">

    @if ($parametre->favicon)
        <link rel="icon" href="{{ Storage::url($parametre->favicon) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-coffaci.svg') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance

    <script type="application/ld+json">{!! $seo->jsonLd($parametre) !!}</script>
</head>
<body class="min-h-screen flex flex-col font-body antialiased" style="background-color: var(--papier); color: var(--encre);" x-data="{ menuOuvert: false }">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:bg-white focus:px-4 focus:py-2 focus:rounded-md focus:shadow">Aller au contenu</a>


    <header class="bg-white/90 backdrop-blur border-b sticky top-0 z-50 transition-shadow" style="border-color: rgba(30,20,51,0.08);"
            x-data="{ defile: false }" @scroll.window.throttle.100ms="defile = window.scrollY > 8" :class="defile && 'shadow-sm'">
        <nav class="max-w-6xl mx-auto px-4 flex items-center justify-between h-16 md:h-20" aria-label="Navigation principale">
            <a href="{{ route('accueil') }}" class="flex items-center gap-2 font-display font-bold text-lg" style="color: var(--encre);">
                {{-- Logo uploaded in the admin, otherwise the committee's logo shipped with the site. --}}
                <img src="{{ $parametre->logo ? Storage::url($parametre->logo) : asset('images/logo-coffaci.svg') }}"
                     alt="{{ $parametre->nom_plateforme }}" class="h-12 md:h-14 w-auto" width="52" height="56">
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                @foreach ($navigation as $routeNom => $libelle)
                    <a href="{{ route($routeNom) }}" @class(['nav-link', 'is-active' => request()->routeIs($routeNom, $routeNom.'.*')])
                       @if (request()->routeIs($routeNom)) aria-current="page" @endif>{{ $libelle }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-3">
                @if ($inscriptionsOuvertes)
                    <a href="{{ route('inscription') }}"
                       class="hidden sm:inline-flex items-center gap-2 bg-primaire text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition motion-safe:hover:-translate-y-0.5 hover:bg-primaire-fonce hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primaire">
                        S'inscrire
                    </a>
                @endif

                <button type="button" @click="menuOuvert = !menuOuvert"
                        class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border focus-visible:outline-2 focus-visible:outline-primaire"
                        style="border-color: rgba(30,20,51,0.15);"
                        :aria-expanded="menuOuvert.toString()" aria-controls="menu-mobile" aria-label="Ouvrir le menu">
                    <svg x-show="!menuOuvert" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    <svg x-show="menuOuvert" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </nav>

        <div id="menu-mobile" x-show="menuOuvert" x-cloak
             x-transition:enter="motion-safe:transition motion-safe:ease-out motion-safe:duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="motion-safe:transition motion-safe:ease-in motion-safe:duration-150"
             x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
             @click.outside="menuOuvert = false" @keydown.escape.window="menuOuvert = false"
             class="md:hidden border-t bg-white" style="border-color: rgba(30,20,51,0.08);">
            <div class="max-w-6xl mx-auto px-4 py-3 flex flex-col text-base font-medium">
                @foreach ($navigation as $routeNom => $libelle)
                    <a href="{{ route($routeNom) }}" @click="menuOuvert = false"
                       @class(['py-3 border-b', 'text-primaire font-semibold' => request()->routeIs($routeNom, $routeNom.'.*')])
                       style="border-color: rgba(30,20,51,0.06);">{{ $libelle }}</a>
                @endforeach
                <a href="{{ route('inscription') }}" @click="menuOuvert = false"
                   class="mt-4 mb-2 text-center text-white font-semibold px-5 py-3 rounded-lg bg-primaire">
                    {{ $inscriptionsOuvertes ? "S'inscrire" : 'Inscriptions' }}
                </a>
            </div>
        </div>
    </header>

    <main id="contenu" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="text-white mt-auto" style="background-color: var(--encre);">
        <div class="ligne-arrivee"></div>

        <div class="max-w-6xl mx-auto px-4 py-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
            {{-- À propos + réseaux --}}
            <div class="lg:col-span-4">
                <a href="{{ route('accueil') }}" class="inline-flex mb-5 rounded-2xl bg-white p-2.5" aria-label="{{ $parametre->nom_plateforme }}">
                    <img src="{{ $parametre->logo ? Storage::url($parametre->logo) : asset('images/logo-coffaci.svg') }}"
                         alt="{{ $parametre->nom_plateforme }}" class="h-16 w-auto" width="60" height="64" loading="lazy">
                </a>
                <p class="text-sm text-white/70 leading-relaxed max-w-md">
                    {{ \Illuminate\Support\Str::limit($parametre->description, 220) ?: "Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire : le sport au service du lien Armée-Nation." }}
                </p>

                @if ($reseaux)
                    <ul class="flex flex-wrap items-center gap-2.5 mt-6" aria-label="Nos réseaux sociaux">
                        @foreach ($reseaux as $cle => [$libelle, $lien])
                            <li>
                                <a href="{{ $lien }}" target="_blank" rel="noopener" aria-label="{{ $libelle }}" title="{{ $libelle }}"
                                   class="flex items-center justify-center w-10 h-10 rounded-full bg-white/10 text-white/80 transition motion-safe:hover:-translate-y-0.5 hover:bg-accent hover:text-encre focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                    <x-icone-reseau :nom="$cle" class="w-[18px] h-[18px]" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <x-notifications-navigateur mode="pied" class="mt-6" />
            </div>

            {{-- Navigation --}}
            <div class="lg:col-span-2">
                <p class="font-dossard text-xs uppercase tracking-widest text-white/50 mb-4">Le site</p>
                <ul class="space-y-2.5 text-sm text-white/80">
                    @foreach ($navigation as $routeNom => $libelle)
                        <li><a href="{{ route($routeNom) }}" class="hover:text-white transition">{{ $libelle }}</a></li>
                    @endforeach
                    <li><a href="{{ route('inscription') }}" class="hover:text-white transition">Inscription</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="lg:col-span-2">
                <p class="font-dossard text-xs uppercase tracking-widest text-white/50 mb-4">Contact</p>
                <ul class="space-y-2.5 text-sm text-white/80">
                    @if ($parametre->telephone_contact)
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $parametre->telephone_contact) }}" class="hover:text-white transition">{{ $parametre->telephone_contact }}</a></li>
                    @endif
                    @if ($parametre->whatsapp_contact)
                        <li>WhatsApp : {{ $parametre->whatsapp_contact }}</li>
                    @endif
                    @if ($parametre->email_contact)
                        <li><a href="mailto:{{ $parametre->email_contact }}" class="hover:text-white transition break-all">{{ $parametre->email_contact }}</a></li>
                    @endif
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Écrire au comité</a></li>
                </ul>
            </div>

            {{-- Lettre d'information --}}
            <div class="sm:col-span-2 lg:col-span-4">
                <livewire:inscription-newsletter />
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-6xl mx-auto px-4 py-5 flex flex-col md:flex-row gap-3 md:items-center md:justify-between text-xs text-white/50">
                <p class="font-dossard tracking-wide">&copy; {{ date('Y') }} {{ $parametre->nom_plateforme }}, Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire</p>
                <ul class="flex flex-wrap gap-x-5 gap-y-2">
                    <li><a href="{{ route('legal', 'mentions-legales') }}" class="hover:text-white transition">Mentions légales</a></li>
                    <li><a href="{{ route('legal', 'confidentialite') }}" class="hover:text-white transition">Confidentialité</a></li>
                    <li><a href="{{ route('legal', 'cookies') }}" class="hover:text-white transition">Cookies</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <x-bouton-admin />
    @unless (request()->routeIs('inscription', 'pwa.hors-ligne'))
        {{-- Not on the registration form: nothing must distract from it. --}}
        <x-notifications-navigateur />
    @endunless

    @fluxScripts
</body>
</html>
