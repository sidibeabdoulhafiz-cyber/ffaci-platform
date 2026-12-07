@php
    use App\Models\Contenu;
    $edition = $this->edition;
    $parcours = $this->parcours;
@endphp
<div>
    {{-- En-tête --}}
    <section class="bg-papier border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-14 md:py-20 text-center">
            @if ($edition)
                <p class="font-mono-tag text-xs font-semibold tracking-widest text-accent uppercase anim-entree">
                    Édition {{ $edition->annee }}@if ($edition->nom) · {{ $edition->nom }} édition @endif
                </p>
                <h1 class="font-display font-extrabold text-3xl md:text-5xl text-primaire mt-3 leading-tight anim-entree" style="--delai: 100ms">
                    Programme des Foulées des Forces Armées de Côte d'Ivoire
                </h1>
                @if ($edition->theme)
                    <p class="mt-4 text-gray-600 italic text-lg anim-entree" style="--delai: 200ms">« {{ $edition->theme }} »</p>
                @endif
            @else
                <p class="font-mono-tag text-xs font-semibold tracking-widest text-accent uppercase anim-entree">Programme</p>
                <h1 class="font-display font-extrabold text-3xl md:text-5xl text-primaire mt-3 leading-tight anim-entree" style="--delai: 100ms">
                    {{ Contenu::texte('programme.hors_titre') }}
                </h1>
                @foreach (Contenu::paragraphes('programme.hors_texte') as $p)
                    <p class="mt-4 text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed anim-entree" style="--delai: 200ms">{{ $p }}</p>
                @endforeach
            @endif
        </div>
    </section>

    @if ($edition)
        {{-- Infos clés --}}
        <section class="max-w-5xl mx-auto px-4 -mt-px pt-10">
            <div class="grid sm:grid-cols-3 gap-4" data-reveal-groupe>
                <div class="rounded-2xl border border-gray-200 bg-white p-6" data-reveal>
                    <p class="font-mono-tag text-xs font-semibold text-accent uppercase tracking-widest mb-2">Date</p>
                    <p class="font-display font-bold text-lg text-primaire">
                        {{ $edition->date_debut ? $edition->date_debut->translatedFormat('l j F Y') : 'Bientôt annoncée' }}
                    </p>
                    @if ($edition->horaires)
                        <p class="text-sm text-gray-600 mt-1">À partir de {{ $edition->horaires }}</p>
                    @endif
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6" data-reveal>
                    <p class="font-mono-tag text-xs font-semibold text-accent uppercase tracking-widest mb-2">Lieu</p>
                    <p class="font-display font-bold text-lg text-primaire">{{ $edition->lieu ?: 'Bientôt annoncé' }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6" data-reveal>
                    <p class="font-mono-tag text-xs font-semibold text-accent uppercase tracking-widest mb-2">Inscriptions</p>
                    <p class="font-display font-bold text-lg text-primaire">{{ $this->inscriptionsOuvertes ? 'Ouvertes' : 'Fermées pour le moment' }}</p>
                    @if ($this->inscriptionsOuvertes && $edition->cloture_inscriptions_at)
                        <p class="text-sm text-gray-600 mt-1">Jusqu'au {{ $edition->cloture_inscriptions_at->translatedFormat('j F Y à H\hi') }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Parcours --}}
    @if ($parcours->isNotEmpty())
        <section class="max-w-6xl mx-auto px-4 py-16 md:py-20">
            <x-titre-section surtitre="Parcours" :titre="$edition ? 'Choisissez votre parcours' : 'Un parcours pour chacun'">
                @unless ($edition)
                    <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Les parcours retenus, leurs horaires et le lieu sont précisés à chaque édition.</p>
                @endunless
            </x-titre-section>
            <div class="grid sm:grid-cols-2 lg:grid-cols-{{ min(4, $parcours->count()) }} gap-6 lg:py-3 {{ $parcours->count() <= 2 ? 'max-w-3xl mx-auto' : '' }}" data-reveal-groupe>
                @foreach ($parcours as $p)
                    <x-carte-parcours :parcours="$p" :inscription="$this->inscriptionsOuvertes" :vedette="$loop->count > 2 && $loop->index === intdiv($loop->count - 1, 2)" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Déroulé de la journée --}}
    @if ($edition && filled($edition->activites))
        <section class="bg-papier border-y border-gray-200 py-16 md:py-20">
            <div class="max-w-3xl mx-auto px-4">
                <x-titre-section surtitre="Le jour J" titre="Au programme de la journée" />
                <ol class="relative border-l-2 border-primaire/20 ml-3 space-y-6" data-reveal>
                    @foreach ($edition->activites as $activite)
                        <li class="pl-6 relative">
                            <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-accent ring-4 ring-papier"></span>
                            <p class="text-encre font-medium leading-7">{{ is_array($activite) ? ($activite['activite'] ?? '') : $activite }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- Comment participer --}}
    @if ($etapes = Contenu::liste('programme.etapes'))
        <section class="{{ $edition && filled($edition->activites) ? 'bg-white' : 'bg-papier border-y border-gray-200' }} py-16 md:py-20">
            <div class="max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="Mode d'emploi" :titre="Contenu::texte('programme.etapes_titre')" />
                <ol class="grid sm:grid-cols-2 lg:grid-cols-{{ min(4, count($etapes)) }} gap-5" data-reveal-groupe>
                    @foreach ($etapes as $n => $etape)
                        <li class="rounded-2xl border border-gray-200 bg-white p-6" data-reveal>
                            <span class="flex w-10 h-10 items-center justify-center rounded-full bg-primaire text-white font-display font-bold">{{ $n + 1 }}</span>
                            <h3 class="mt-4 font-display font-bold text-lg text-primaire">{{ $etape['titre'] ?? '' }}</h3>
                            @if (! empty($etape['texte']))
                                <p class="mt-2 text-sm text-gray-600 leading-6">{{ $etape['texte'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    <section class="max-w-4xl mx-auto px-4 py-16">
        <div class="rounded-2xl bg-primaire text-white p-6 md:p-10 text-center" data-reveal>
            @if ($this->inscriptionsOuvertes)
                <p class="font-display font-bold text-2xl">Prêt à prendre le départ ?</p>
                <a href="{{ route('inscription') }}" class="inline-block mt-5 bg-accent text-encre font-bold px-8 py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-white">Je m'inscris</a>
            @else
                <p class="font-display font-bold text-2xl">{{ $edition ? 'Inscriptions fermées pour le moment' : 'La prochaine édition se prépare' }}</p>
                <p class="mt-2 text-white/80">Soyez prévenu dès l'ouverture des inscriptions.</p>
                <a href="{{ route('inscription') }}" class="inline-block mt-5 bg-white text-primaire font-bold px-8 py-3.5 rounded-full transition hover:bg-accent hover:text-encre">M'avertir</a>
            @endif
        </div>


        <x-page-facebook class="mt-8" />

        <div class="mt-10 flex flex-col items-center gap-3">
            <p class="text-sm font-medium text-gray-600">Partager le programme</p>
            <x-partage :url="route('programme')" titre="Programme des Foulées des Forces Armées de Côte d'Ivoire" class="justify-center" />
        </div>
    </section>
</div>
