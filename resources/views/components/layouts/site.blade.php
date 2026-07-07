@php
    $parametre = \App\Models\ParametreSite::current();
    $editionCourante = \App\Models\Edition::where('est_courante', true)->first();
    $evenementTermine = $editionCourante
        && $editionCourante->date_fin
        && \Carbon\Carbon::parse($editionCourante->date_fin)->isPast();
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? $parametre->nom_plateforme }} | Plateforme {{ $parametre->nom_plateforme }}</title>
    @if ($parametre->favicon)
        <link rel="icon" href="{{ Storage::url($parametre->favicon) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance

    <style>
        :root {
            --ffaci-orange: #F77F00;
            --ffaci-green: #078C3C;
            --ffaci-paper: #FAF7F2;
            --ffaci-ink: #16231A;
            --ffaci-terre: #B54A1D;
        }

        .font-display { font-family: 'Sora', sans-serif; }
        .font-body { font-family: 'Inter', sans-serif; }
        .font-dossard { font-family: 'JetBrains Mono', monospace; }

        /* Signature : badge "dossard de coureur" — coins carrés, bordure épaisse, typo mono */
        .dossard {
            font-family: 'JetBrains Mono', monospace;
            border: 2px solid currentColor;
            letter-spacing: 0.05em;
        }

        /* Soulignement animé au survol, façon ligne de piste */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: var(--ffaci-orange);
            transition: width 0.25s ease;
        }
        @media (prefers-reduced-motion: reduce) {
            .nav-link::after { transition: none; }
        }
        .nav-link:hover::after,
        .nav-link.is-active::after {
            width: 100%;
        }

        /* Ligne d'arrivée pointillée pour séparer le footer */
        .ligne-arrivee {
            background-image: repeating-linear-gradient(
                90deg,
                rgba(255,255,255,0.35) 0,
                rgba(255,255,255,0.35) 10px,
                transparent 10px,
                transparent 20px
            );
            height: 2px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-body" style="background-color: var(--ffaci-paper); color: var(--ffaci-ink);" x-data="{ menuOuvert: false }">

    <div class="h-2 w-full flex">
        <div class="flex-1" style="background-color: var(--ffaci-orange);"></div>
        <div class="flex-1 bg-white"></div>
        <div class="flex-1" style="background-color: var(--ffaci-green);"></div>
    </div>

    <header class="bg-white/90 backdrop-blur border-b sticky top-0 z-50" style="border-color: rgba(22,35,26,0.08);">
        <nav class="max-w-6xl mx-auto px-4 flex items-center justify-between h-20">
            <a href="{{ route('accueil') }}" class="flex items-center gap-2 font-display font-bold text-lg" style="color: var(--ffaci-ink);">
                @if ($parametre->logo)
                    <img src="{{ Storage::url($parametre->logo) }}" alt="{{ $parametre->nom_plateforme }}" class="h-9 w-auto">
                @else
                    {{ $parametre->nom_plateforme }}
                @endif
            </a>

            {{-- Navigation desktop --}}
            <div class="hidden md:flex items-center gap-8 text-sm font-medium" style="color: var(--ffaci-ink);">
                <a href="{{ route('accueil') }}" class="nav-link {{ request()->routeIs('accueil') ? 'is-active' : '' }}">Accueil</a>

                @if ($editionCourante && ! $evenementTermine)
                <a href="{{ route('programme') }}" class="nav-link {{ request()->routeIs('programme') ? 'is-active' : '' }}">Programme</a>
                @endif

                <a href="{{ route('actualites') }}" class="nav-link {{ request()->routeIs('actualites') ? 'is-active' : '' }}">Actualités</a>
                <a href="{{ route('galerie') }}" class="nav-link {{ request()->routeIs('galerie') ? 'is-active' : '' }}">Galerie</a>
                <a href="{{ route('a-propos') }}" class="nav-link {{ request()->routeIs('a-propos') ? 'is-active' : '' }}">À propos</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
            </div>

            <div class="flex items-center gap-3">
                @if ($editionCourante && ! $evenementTermine)
                    <a href="{{ route('inscription') }}"
                       class="hidden sm:inline-flex items-center gap-2 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition motion-safe:hover:-translate-y-0.5 motion-safe:hover:shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2"
                       style="background-color: var(--ffaci-green); outline-color: var(--ffaci-green);"
                       onmouseover="this.style.backgroundColor='var(--ffaci-terre)'"
                       onmouseout="this.style.backgroundColor='var(--ffaci-green)'">
                        S'inscrire
                    </a>
                @endif

                {{-- Bouton burger mobile --}}
                <button
                    type="button"
                    @click="menuOuvert = !menuOuvert"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border focus-visible:outline focus-visible:outline-2"
                    style="border-color: rgba(22,35,26,0.15); outline-color: var(--ffaci-green);"
                    :aria-expanded="menuOuvert"
                    aria-label="Ouvrir le menu"
                >
                    <svg x-show="!menuOuvert" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="menuOuvert" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Panneau mobile --}}
        <div
            x-show="menuOuvert"
            x-cloak
            x-transition:enter="motion-safe:transition motion-safe:ease-out motion-safe:duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="motion-safe:transition motion-safe:ease-in motion-safe:duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="menuOuvert = false"
            class="md:hidden border-t bg-white"
            style="border-color: rgba(22,35,26,0.08);"
        >
            <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col gap-1 text-sm font-medium" style="color: var(--ffaci-ink);">
                <a href="{{ route('accueil') }}" @click="menuOuvert = false" class="py-2.5 border-b" style="border-color: rgba(22,35,26,0.06);">Accueil</a>

                @if ($editionCourante && ! $evenementTermine)
                <a href="{{ route('programme') }}" @click="menuOuvert = false" class="py-2.5 border-b" style="border-color: rgba(22,35,26,0.06);">Programme</a>
                @endif

                <a href="{{ route('actualites') }}" @click="menuOuvert = false" class="py-2.5 border-b" style="border-color: rgba(22,35,26,0.06);">Actualités</a>
                <a href="{{ route('galerie') }}" @click="menuOuvert = false" class="py-2.5 border-b" style="border-color: rgba(22,35,26,0.06);">Galerie</a>
                <a href="{{ route('a-propos') }}" @click="menuOuvert = false" class="py-2.5 border-b" style="border-color: rgba(22,35,26,0.06);">À propos</a>
                <a href="{{ route('contact') }}" @click="menuOuvert = false" class="py-2.5 {{ $editionCourante && ! $evenementTermine ? 'border-b' : '' }}" style="border-color: rgba(22,35,26,0.06);">Contact</a>

                @if ($editionCourante && ! $evenementTermine)
                    <a href="{{ route('inscription') }}"
                       @click="menuOuvert = false"
                       class="mt-3 text-center text-white font-semibold px-5 py-3 rounded-lg text-sm"
                       style="background-color: var(--ffaci-green);">
                        S'inscrire
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="text-white mt-auto" style="background-color: var(--ffaci-ink);">
        <div class="ligne-arrivee"></div>

        <div class="max-w-6xl mx-auto px-4 py-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Colonne 1 : à propos --}}
            <div class="lg:col-span-2">
                <a href="{{ route('accueil') }}" class="flex items-center gap-2 font-display font-bold text-xl mb-4">
                    @if ($parametre->logo)
                        <img src="{{ Storage::url($parametre->logo) }}" alt="{{ $parametre->nom_plateforme }}" class="h-9 w-auto bg-white rounded-md p-1">
                    @endif
                    {{ $parametre->nom_plateforme }}
                </a>
                <p class="text-sm text-white/70 leading-relaxed max-w-md">
                    {{ \Illuminate\Support\Str::limit($parametre->description, 220) ?: "Une initiative citoyenne pour renforcer les liens entre les Forces Armées de Côte d'Ivoire et les populations civiles." }}
                </p>
            </div>

            {{-- Colonne 2 : navigation --}}
            <div>
                <p class="font-dossard text-xs uppercase tracking-widest text-white/50 mb-4">Navigation</p>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="{{ route('accueil') }}" class="hover:text-white transition">Accueil</a></li>
                    <li><a href="{{ route('actualites') }}" class="hover:text-white transition">Actualités</a></li>
                    @if ($editionCourante && ! $evenementTermine)
                        <li><a href="{{ route('programme') }}" class="hover:text-white transition">Programme</a></li>
                    @endif
                    <li><a href="{{ route('galerie') }}" class="hover:text-white transition">Galerie</a></li>
                    <li><a href="{{ route('a-propos') }}" class="hover:text-white transition">À propos</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : contact --}}
            <div>
                <p class="font-dossard text-xs uppercase tracking-widest text-white/50 mb-4">Contact</p>
                <ul class="space-y-2 text-sm text-white/80">
                    @if ($parametre->telephone_contact)
                        <li>{{ $parametre->telephone_contact }}</li>
                    @endif
                    @if ($parametre->whatsapp_contact)
                        <li>WhatsApp : {{ $parametre->whatsapp_contact }}</li>
                    @endif
                    @if ($parametre->email_contact)
                        <li>
                            <a href="mailto:{{ $parametre->email_contact }}" class="hover:text-white transition">
                                {{ $parametre->email_contact }}
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="flex items-center gap-3 mt-5">
                    @if ($parametre->facebook)
                        <a href="{{ $parametre->facebook }}" target="_blank" class="dossard text-[11px] px-2.5 py-1 rounded text-white/70 hover:text-white hover:border-white transition">FB</a>
                    @endif
                    @if ($parametre->youtube)
                        <a href="{{ $parametre->youtube }}" target="_blank" class="dossard text-[11px] px-2.5 py-1 rounded text-white/70 hover:text-white hover:border-white transition">YT</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-6xl mx-auto px-4 py-5 text-xs text-center text-white/50 font-dossard tracking-wide">
                &copy; {{ date('Y') }} {{ $parametre->nom_plateforme }} — Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire
            </div>
        </div>
    </footer>

    @fluxScripts
</body>
</html>