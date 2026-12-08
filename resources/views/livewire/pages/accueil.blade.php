@php
    use App\Models\Contenu;
    $edition = $this->edition;
    $ouvertes = $this->inscriptionsOuvertes;
    $diapositives = $this->diapositives;
    // Hero photos (admin: Photos du site); fall back to the edition's own images.
    $photos = Contenu::liste('accueil.photos')
        ?: array_values(array_filter([$edition?->image_couverture, $this->parametre->image_couverture, $edition?->affiche]));
    $fond = $photos[0] ?? null;
    $jours = $edition?->date_debut && $edition->date_debut->isFuture() ? (int) ceil(now()->diffInDays($edition->date_debut)) : null;
    $chiffres = $edition ? array_merge(
        $this->parcours->isNotEmpty() ? [['valeur' => $this->parcours->count(), 'libelle' => 'Parcours']] : [],
        Contenu::liste('accueil.chiffres')
    ) : [];
    $missions = array_slice(Contenu::liste('accueil.missions'), 0, 3);
    $defilant = Contenu::liste('accueil.defilant') ?: $this->parcours->pluck('nom')->all();
@endphp
<div>
    {{-- ================================================================ --}}
    {{-- HERO : grande photo, titre à gauche, carte d'inscription à droite --}}
    {{-- ================================================================ --}}
    <section class="relative bg-encre text-white overflow-hidden lg:rounded-b-[3rem]">
        @if (count($photos) > 1)
            <x-photos-defilantes :photos="array_slice($photos, 0, 8)" eager intervalle="7000" class="!absolute inset-0 !bg-encre" />
        @elseif ($fond)
            <img fetchpriority="high" src="{{ Storage::url($fond) }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        @endif
        {{-- Light veil: the photos stay visible, the text stays readable. --}}
        <div class="absolute inset-0 bg-gradient-to-t from-encre/85 via-encre/35 to-encre/20 lg:bg-gradient-to-r lg:from-encre/80 lg:via-encre/45 lg:to-transparent"></div>

        <div class="relative max-w-6xl mx-auto px-4 pt-40 pb-8 min-h-[34rem] md:min-h-0 md:pt-24 md:pb-24 flex flex-col justify-end lg:grid lg:grid-cols-[1fr_22rem] gap-8 lg:gap-12 lg:items-center [text-shadow:0_1px_12px_rgb(0_0_0/0.45)]">
            <div>
                @if ($edition)
                    <span class="inline-flex items-center gap-2 font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-wider bg-white/10 border border-white/20 backdrop-blur px-3.5 py-1.5 rounded-full anim-entree">
                        @if ($ouvertes)
                            <span class="relative flex w-2 h-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-accent"></span>
                                <span class="relative inline-flex rounded-full w-2 h-2 bg-accent"></span>
                            </span>
                            Inscriptions ouvertes
                        @elseif ($edition->estTerminee())
                            Merci à tous les participants
                        @else
                            Inscriptions fermées
                        @endif
                    </span>

                    <h1 class="font-display font-extrabold text-[1.6rem] min-[400px]:text-[1.8rem] md:text-5xl lg:text-6xl mt-4 leading-[1.1] tracking-tight anim-entree" style="--delai: 100ms">
                        @if ($edition->nom)<span class="text-accent">{{ $edition->nom }} édition</span><br class="hidden md:block"> @endif
                        des Foulées des Forces Armées de Côte d'Ivoire
                    </h1>

                    @if ($edition->theme)
                        <p class="mt-4 md:mt-6 text-white/75 italic text-sm md:text-lg max-w-xl anim-entree" style="--delai: 200ms">« {{ $edition->theme }} »</p>
                    @endif

                    @if ($edition->date_debut || $edition->lieu)
                        <p class="mt-4 text-white/90 text-sm md:text-base anim-entree" style="--delai: 250ms">
                            <x-date-lieu :date="$edition->date_debut" :lieu="$edition->lieu" />
                        </p>
                    @endif

                    <div class="mt-7 flex flex-wrap items-center gap-3 anim-entree" style="--delai: 300ms">
                        @if ($ouvertes)
                            <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 whitespace-nowrap bg-accent text-encre text-sm md:text-base font-bold pl-5 pr-2 py-2 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-white hover:shadow-xl">
                                Je m'inscris
                                <span class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-encre text-white flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                </span>
                            </a>
                        @elseif ($this->parametre->facebook)
                            <a href="{{ $this->parametre->facebook }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-[#1877F2] text-white text-sm md:text-base font-bold px-5 py-3 rounded-full transition motion-safe:hover:-translate-y-0.5">
                                <x-icone-reseau nom="facebook" class="w-5 h-5" /> Suivre l'actualité
                            </a>
                        @endif
                        <a href="{{ route('programme') }}" class="inline-flex items-center text-sm md:text-base font-semibold px-5 py-3 rounded-full border border-white/30 hover:bg-white/10 transition">
                            Voir le programme
                        </a>
                    </div>
                @else
                    <p class="font-mono-tag text-[11px] md:text-sm font-semibold uppercase tracking-widest text-accent anim-entree">{{ Contenu::texte('accueil.hero_surtitre') }}</p>
                    <h1 class="font-display font-extrabold text-[1.6rem] min-[400px]:text-[1.8rem] md:text-5xl lg:text-6xl mt-3 leading-[1.12] tracking-tight max-w-3xl anim-entree" style="--delai: 100ms">
                        {{ Contenu::texte('accueil.hero_titre') }}
                    </h1>
                    @foreach (Contenu::paragraphes('accueil.hero_texte') as $p)
                        <p class="text-white/90 mt-4 text-[13px] md:text-lg max-w-xl leading-relaxed line-clamp-4 md:line-clamp-none anim-entree" style="--delai: 200ms">{{ $p }}</p>
                    @endforeach
                    <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-2 bg-accent text-encre text-sm md:text-base font-bold px-5 py-2.5 md:px-6 md:py-3 rounded-full mt-5 md:mt-7 [text-shadow:none] hover:bg-white transition motion-safe:hover:-translate-y-0.5 anim-entree" style="--delai: 300ms">
                        {{ Contenu::texte('accueil.hero_bouton') }}
                    </a>
                @endif
            </div>

            {{-- Carte : compte à rebours + parcours (édition) --}}
            @if ($edition && ($jours !== null || $this->parcours->isNotEmpty()))
                <aside class="rounded-3xl bg-encre/55 border border-white/15 backdrop-blur-md [text-shadow:none] p-5 md:p-6 anim-entree" style="--delai: 400ms"
                       @if ($edition->date_debut && $jours !== null)
                           x-data="{ fin: {{ $edition->date_debut->getTimestamp() * 1000 }}, j: 0, h: 0, m: 0, s: 0,
                               tic() { const d = Math.max(0, this.fin - Date.now()); this.j = Math.floor(d / 864e5); this.h = Math.floor(d / 36e5) % 24; this.m = Math.floor(d / 6e4) % 60; this.s = Math.floor(d / 1e3) % 60 },
                               init() { this.tic(); setInterval(() => this.tic(), 1000) } }"
                       @endif>
                    @if ($jours !== null)
                        <p class="font-mono-tag text-[11px] uppercase tracking-widest text-white/60">Le départ dans</p>
                        <div class="mt-3 grid grid-cols-4 gap-2 text-center">
                            @foreach (['j' => 'jours', 'h' => 'heures', 'm' => 'min', 's' => 'sec'] as $cle => $libelle)
                                <div class="rounded-2xl bg-encre/60 py-2.5">
                                    <p class="font-display font-extrabold text-2xl tabular-nums" x-text="String({{ $cle }}).padStart(2, '0')">{{ $cle === 'j' ? $jours : '00' }}</p>
                                    <p class="text-[10px] uppercase tracking-wide text-white/55">{{ $libelle }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($this->parcours->isNotEmpty())
                        <ul class="{{ $jours !== null ? 'mt-5 pt-5 border-t border-white/15' : '' }} space-y-2.5">
                            @foreach ($this->parcours as $parcours)
                                <li class="flex items-center gap-3">
                                    <span class="shrink-0 w-12 h-12 rounded-2xl bg-accent text-encre font-display font-extrabold flex items-center justify-center text-sm">{{ $parcours->distanceAffichee() }}</span>
                                    <span class="text-sm leading-snug">
                                        <span class="block font-semibold">{{ $parcours->nom }}</span>
                                        @if ($public = $parcours->publicAffiche())<span class="block text-white/60 text-xs">{{ $public }}</span>@endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($ouvertes)
                        <a href="{{ route('inscription') }}" class="mt-5 flex items-center justify-center gap-2 bg-white text-encre font-bold text-sm py-3 rounded-full hover:bg-accent transition">
                            Réserver ma place
                        </a>
                        @if ($edition->cloture_inscriptions_at)
                            <p class="mt-3 text-center text-[11px] text-white/55">Clôture le {{ $edition->cloture_inscriptions_at->translatedFormat('j F Y à H\hi') }}</p>
                        @endif
                    @endif
                </aside>
            @endif
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- POURQUOI PARTICIPER : 3 cartes + chiffres                           --}}
    {{-- ================================================================ --}}
    @if ($missions)
        <section class="bg-white py-16 md:py-24">
            <div class="max-w-6xl mx-auto px-4">
                <div class="grid lg:grid-cols-2 gap-6 lg:gap-12 items-end mb-10 md:mb-14" data-reveal>
                    <div>
                        <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">Pourquoi participer</p>
                        <h2 class="font-display font-extrabold text-3xl md:text-5xl leading-[1.08] tracking-tight text-encre mt-3">
                            Le sport au service du <span class="text-primaire">lien Armée-Nation</span>
                        </h2>
                    </div>
                    @foreach (array_slice(Contenu::paragraphes('accueil.presentation_texte'), 0, 1) as $p)
                        <p class="text-gray-600 leading-relaxed">{{ $p }}</p>
                    @endforeach
                </div>

                <div class="grid md:grid-cols-3 gap-5" data-reveal-groupe>
                    @foreach ($missions as $n => $mission)
                        @php $vedette = $n === 1; @endphp
                        <article data-reveal @class([
                            'relative overflow-hidden rounded-[1.75rem] p-6 md:p-7 flex flex-col min-h-[12rem] md:min-h-[16rem]',
                            'bg-primaire text-white md:-translate-y-4 shadow-2xl shadow-primaire/25' => $vedette,
                            'bg-papier text-encre ring-1 ring-gray-200' => ! $vedette,
                        ])>
                            <span @class(['font-display font-extrabold text-5xl leading-none', 'text-white/25' => $vedette, 'text-accent' => ! $vedette])>0{{ $n + 1 }}</span>
                            <p class="mt-auto pt-8 font-display font-semibold text-lg leading-snug">{{ $mission }}</p>
                        </article>
                    @endforeach
                </div>

                @if ($chiffres)
                    <div class="mt-12 md:mt-16 grid grid-cols-2 md:grid-cols-{{ min(4, count($chiffres)) }} gap-y-8 border-t border-gray-200 pt-10" data-reveal-groupe>
                        @foreach ($chiffres as $chiffre)
                            <div data-reveal class="px-2 md:border-l first:border-l-0 border-gray-200 md:px-6">
                                <p class="font-display font-extrabold text-4xl md:text-5xl text-primaire tracking-tight">{{ $chiffre['valeur'] ?? '' }}</p>
                                <p class="mt-2 text-sm font-semibold text-encre">{{ $chiffre['libelle'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- PARCOURS : bloc sombre                                              --}}
    {{-- ================================================================ --}}
    @php
        $listeParcours = $edition ? $this->parcours : \App\Models\ParcoursModele::where('actif', true)->orderBy('ordre')->get();
    @endphp
    @if ($listeParcours->isNotEmpty())
        <section class="relative bg-primaire-fonce text-white py-16 md:py-24 overflow-hidden">
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="Parcours" :titre="Contenu::texte('accueil.parcours_titre')" clair />
                <div class="grid sm:grid-cols-2 lg:grid-cols-{{ min(4, $listeParcours->count()) }} gap-6 lg:py-3 {{ $listeParcours->count() <= 2 ? 'max-w-3xl mx-auto' : '' }}" data-reveal-groupe>
                    @foreach ($listeParcours as $parcours)
                        <x-carte-parcours :parcours="$parcours" :inscription="$edition && $ouvertes" :vedette="false" />
                    @endforeach
                </div>
                <p class="text-center mt-10">
                    <a href="{{ route('programme') }}" class="inline-flex items-center gap-2 font-semibold border border-white/30 rounded-full px-6 py-3 hover:bg-white hover:text-encre transition">
                        Tout le programme <span aria-hidden="true">→</span>
                    </a>
                </p>
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- BANDEAU DÉFILANT : grands mots en contour                           --}}
    {{-- ================================================================ --}}
    @if (Contenu::valeur('accueil.defilant_actif') && $defilant)
        <div class="bg-white overflow-hidden py-8 md:py-12 select-none" aria-hidden="true">
            <div class="defilement flex w-max">
                @for ($copie = 0; $copie < 2; $copie++)
                    <div class="flex shrink-0 items-center">
                        @for ($r = 0; $r < max(1, (int) ceil(6 / count($defilant))); $r++)
                            @foreach ($defilant as $texte)
                                <span class="px-6 md:px-10 font-display font-extrabold uppercase text-4xl md:text-7xl whitespace-nowrap text-transparent [-webkit-text-stroke:1.5px_var(--primaire)] opacity-60">{{ $texte }}</span>
                                <span class="text-accent text-2xl md:text-4xl">✦</span>
                            @endforeach
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    @endif

    {{-- ================================================================ --}}
    {{-- EN IMAGES : bande de photos                                         --}}
    {{-- ================================================================ --}}
    @if (count($photos) >= 3)
        <section class="bg-papier py-16 md:py-20 overflow-hidden">
            <div class="max-w-6xl mx-auto px-4 flex flex-wrap items-end justify-between gap-4 mb-8" data-reveal>
                <div>
                    <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">En images</p>
                    <h2 class="font-display font-extrabold text-3xl md:text-4xl tracking-tight text-encre mt-3">Revivez les éditions passées</h2>
                </div>
                <a href="{{ route('galerie') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primaire hover:text-accent transition">Toute la galerie <span aria-hidden="true">→</span></a>
            </div>
            <div class="flex gap-4 overflow-x-auto snap-x snap-mandatory px-4 md:px-[max(1rem,calc((100vw-72rem)/2))] pb-4 [scrollbar-width:none]">
                @foreach (array_slice($photos, 0, 10) as $n => $photo)
                    <a href="{{ route('galerie') }}" class="snap-start shrink-0 overflow-hidden rounded-3xl {{ $n % 2 ? 'w-56 h-72 md:w-64 md:h-80 mt-6' : 'w-64 h-72 md:w-80 md:h-80' }}">
                        <img loading="lazy" decoding="async" src="{{ Storage::url($photo) }}" alt="Photo d'une édition passée" class="w-full h-full object-cover transition duration-500 hover:scale-105">
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- S'INSCRIRE EN 4 ÉTAPES (inscriptions ouvertes)                      --}}
    {{-- ================================================================ --}}
    @if ($ouvertes)
        <section class="relative bg-encre text-white py-16 md:py-24 overflow-hidden">
            @if ($photos)
                <img loading="lazy" decoding="async" src="{{ Storage::url($photos[min(2, count($photos) - 1)]) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25">
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-encre/70 to-encre"></div>
            <div class="relative max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="Comment ça marche" titre="Votre inscription en 4 étapes" clair />
                <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5" data-reveal-groupe>
                    @foreach ([
                        ['Choisissez votre parcours', 'Marche ou course : un parcours pour chacun, selon votre âge et votre forme.'],
                        ['Remplissez le formulaire', 'Quelques informations en ligne, en deux minutes, depuis votre téléphone.'],
                        ['Recevez votre code', 'Votre numéro d\'inscription s\'affiche tout de suite, avec votre reçu à télécharger.'],
                        ['Retirez votre languette', 'Présentez votre code au retrait de la languette, puis rendez-vous au départ.'],
                    ] as $n => [$titre, $texte])
                        <li data-reveal class="rounded-3xl bg-white/5 border border-white/10 p-6 backdrop-blur-sm">
                            <span class="font-display font-extrabold text-4xl text-accent">0{{ $n + 1 }}</span>
                            <h3 class="font-display font-bold text-lg mt-4">{{ $titre }}</h3>
                            <p class="text-white/65 text-sm leading-relaxed mt-2">{{ $texte }}</p>
                        </li>
                    @endforeach
                </ol>
                <p class="text-center mt-10">
                    <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 bg-accent text-encre font-bold px-7 py-3 rounded-full hover:bg-white transition motion-safe:hover:-translate-y-0.5">Je m'inscris</a>
                </p>
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- À LA UNE : diapositives de l'admin                                  --}}
    {{-- ================================================================ --}}
    @if ($diapositives->isNotEmpty())
        <section class="bg-white py-10 md:py-20">
            <div class="max-w-6xl mx-auto px-4">
                <div class="relative overflow-hidden rounded-[1.5rem] md:rounded-[2rem] bg-encre h-[22rem] md:h-[28rem]"
                     x-data="{ actif: 0, dx: 0, total: {{ $diapositives->count() }}, init() { if (this.total > 1 && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => this.actif = (this.actif + 1) % this.total, 7000) } }"
                     x-on:touchstart.passive="dx = $event.touches[0].clientX"
                     x-on:touchend="let d = $event.changedTouches[0].clientX - dx; if (Math.abs(d) > 40) actif = (actif + (d < 0 ? 1 : total - 1)) % total"
                     aria-roledescription="carrousel" aria-label="À la une">
                    @foreach ($diapositives as $i => $diapo)
                        <div class="absolute inset-0 transition-opacity duration-700" :class="actif === {{ $i }} ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'" @if ($i) x-cloak @endif>
                            <img loading="lazy" decoding="async" src="{{ Storage::url($diapo->image) }}" alt="{{ $diapo->titre }}" class="absolute inset-0 w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-encre/90 via-encre/30 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-5 pb-10 md:p-10 text-white max-w-2xl">
                                @if ($diapo->titre)<p class="font-display font-extrabold text-xl md:text-4xl leading-tight line-clamp-3">{{ $diapo->titre }}</p>@endif
                                @if ($diapo->sous_titre)<p class="text-white/85 mt-2 md:mt-3 text-[13px] md:text-base line-clamp-2">{{ $diapo->sous_titre }}</p>@endif
                                @if ($diapo->bouton_libelle && $diapo->bouton_lien)
                                    <a href="{{ $diapo->bouton_lien }}" class="inline-block bg-accent text-encre font-bold text-sm px-5 py-2.5 md:px-6 md:py-3 rounded-full mt-4 md:mt-5 hover:bg-white transition">{{ $diapo->bouton_libelle }}</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    @if ($diapositives->count() > 1)
                        <div class="absolute bottom-4 right-5 md:bottom-5 md:right-6 z-20 flex gap-2">
                            @foreach ($diapositives as $i => $diapo)
                                <button type="button" @click="actif = {{ $i }}" aria-label="Diapositive {{ $i + 1 }}" class="h-2 rounded-full transition-all" :class="actif === {{ $i }} ? 'w-8 bg-accent' : 'w-2 bg-white/50'"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($edition)
        {{-- ================================================================ --}}
        {{-- L'ORGANISATION                                                     --}}
        {{-- ================================================================ --}}
        <section class="bg-white py-16 md:py-20">
            <div class="max-w-6xl mx-auto px-4 grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                @if ($edition->affiche)
                    <div class="rounded-[2rem] overflow-hidden shadow-xl rotate-[-1.5deg]" data-reveal>
                        <img loading="lazy" decoding="async" src="{{ Storage::url($edition->affiche) }}" alt="Affiche de l'édition {{ $edition->annee }}" class="w-full h-auto">
                    </div>
                @endif
                <div class="{{ $edition->affiche ? '' : 'lg:col-span-2 max-w-3xl mx-auto w-full' }}" data-reveal>
                    <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">L'organisation</p>
                    <h2 class="font-display font-extrabold text-3xl md:text-4xl tracking-tight text-encre mt-3">Qui porte cette édition</h2>
                    <dl class="mt-8 space-y-6">
                        <div class="flex gap-4">
                            <span class="shrink-0 w-11 h-11 rounded-2xl bg-primaire/10 text-primaire flex items-center justify-center"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/></svg></span>
                            <div>
                                <dt class="font-semibold text-encre">Organisateur</dt>
                                @foreach (Contenu::paragraphes('accueil.organisateur') as $p)
                                    <dd class="text-gray-600 text-sm leading-relaxed mt-1">{{ $p }}</dd>
                                @endforeach
                            </div>
                        </div>
                        @if ($edition->parrain)
                            <div class="flex gap-4">
                                <span class="shrink-0 w-11 h-11 rounded-2xl bg-accent/15 text-accent flex items-center justify-center"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0"/></svg></span>
                                <div>
                                    <dt class="font-semibold text-encre">Sous le haut parrainage de</dt>
                                    <dd class="text-gray-600 text-sm leading-relaxed mt-1">{{ $edition->parrain }}</dd>
                                </div>
                            </div>
                        @endif
                        @if ($edition->mot_president)
                            <div class="flex gap-4">
                                <span class="shrink-0 w-11 h-11 rounded-2xl bg-primaire/10 text-primaire flex items-center justify-center"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg></span>
                                <div>
                                    <dt class="font-semibold text-encre">Le mot du président</dt>
                                    <dd class="text-gray-600 text-sm leading-relaxed mt-1">{{ $edition->mot_president }}</dd>
                                </div>
                            </div>
                        @endif
                    </dl>
                    <div class="flex flex-wrap items-center gap-3 mt-8">
                        @if ($ouvertes)
                            <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 bg-primaire text-white font-semibold px-6 py-3 rounded-full text-sm transition motion-safe:hover:-translate-y-0.5 hover:bg-primaire-fonce">Je m'inscris</a>
                        @endif
                        <x-partage :url="\App\Support\Seo::absolu('/')" titre="Foulées des Forces Armées de Côte d'Ivoire : rejoins-nous sur la ligne de départ !" />
                    </div>
                </div>
            </div>
        </section>
    @else
        {{-- ================================================================ --}}
        {{-- SANS ÉDITION : valeurs et vision                                   --}}
        {{-- ================================================================ --}}
        <section class="bg-white py-16 md:py-20">
            <div class="max-w-5xl mx-auto px-4 grid md:grid-cols-2 gap-6" data-reveal>
                <div class="rounded-[1.75rem] bg-papier p-7">
                    <h2 class="font-display font-bold text-2xl text-primaire">Nos valeurs</h2>
                    <div class="flex flex-wrap gap-2.5 mt-5">
                        @foreach (Contenu::liste('coffaci.valeurs') as $valeur)
                            <span class="dossard font-dossard text-sm uppercase tracking-wide px-4 py-2 rounded-lg text-primaire">{{ $valeur }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-[1.75rem] bg-encre text-white p-7">
                    <h2 class="font-display font-bold text-2xl">Notre vision</h2>
                    <p class="text-white/75 italic leading-7 mt-5">« {{ Contenu::texte('coffaci.vision') }} »</p>
                    <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-white transition mt-6">Lire notre histoire <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    @endif

    {{-- Partenaires --}}
    @if ($edition && $this->partenaires->isNotEmpty())
        <section class="bg-papier py-14 md:py-16">
            <div class="max-w-6xl mx-auto px-4">
                <p class="text-center font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-gray-500 mb-8">{{ Contenu::texte('accueil.partenaires_titre') }}</p>
                <div class="flex flex-wrap items-center justify-center gap-4 md:gap-6" data-reveal>
                    @foreach ($this->partenaires as $partenaire)
                        @php $balise = $partenaire->site_web ? 'a' : 'div'; @endphp
                        <{{ $balise }} @if ($partenaire->site_web) href="{{ $partenaire->site_web }}" target="_blank" rel="noopener" @endif
                            class="bg-white rounded-2xl p-5 w-32 h-24 md:w-44 md:h-28 flex items-center justify-center grayscale hover:grayscale-0 transition">
                            <img loading="lazy" decoding="async" src="{{ Storage::url($partenaire->logo) }}" alt="{{ $partenaire->nom }}" class="max-h-full max-w-full object-contain">
                        </{{ $balise }}>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- ACTUALITÉS : une grande + liste                                     --}}
    {{-- ================================================================ --}}
    @if ($this->actualitesPhares->isNotEmpty())
        @php $une = $this->actualitesPhares->first(); $autres = $this->actualitesPhares->slice(1); @endphp
        <section class="bg-white py-16 md:py-24">
            <div class="max-w-6xl mx-auto px-4">
                <div class="flex flex-wrap items-end justify-between gap-4 mb-10" data-reveal>
                    <div>
                        <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">Actualités</p>
                        <h2 class="font-display font-extrabold text-3xl md:text-4xl tracking-tight text-encre mt-3">{{ Contenu::texte('accueil.actualites_titre') }}</h2>
                    </div>
                    <a href="{{ route('actualites') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primaire hover:text-accent transition">Toutes les actualités <span aria-hidden="true">→</span></a>
                </div>
                <div class="grid lg:grid-cols-2 gap-6" data-reveal>
                    <a href="{{ route('actualites.show', $une->slug) }}" class="group block rounded-[1.75rem] overflow-hidden bg-papier">
                        @if ($une->image)
                            <div class="overflow-hidden aspect-[16/10]"><img loading="lazy" decoding="async" src="{{ Storage::url($une->image) }}" alt="" class="w-full h-full object-cover transition duration-500 group-hover:scale-105"></div>
                        @endif
                        <div class="p-6">
                            <time class="font-mono-tag text-xs text-gray-500 uppercase" datetime="{{ $une->published_at?->toIso8601String() }}">{{ $une->published_at?->translatedFormat('j F Y') }}</time>
                            <h3 class="font-display font-bold text-xl md:text-2xl text-encre leading-snug mt-2 group-hover:text-primaire transition">{{ $une->titre }}</h3>
                        </div>
                    </a>
                    @if ($autres->isNotEmpty())
                        <div class="space-y-4">
                            @foreach ($autres as $actualite)
                                <a href="{{ route('actualites.show', $actualite->slug) }}" class="group flex gap-4 items-center rounded-2xl p-3 hover:bg-papier transition">
                                    @if ($actualite->image)
                                        <img loading="lazy" decoding="async" src="{{ Storage::url($actualite->image) }}" alt="" class="w-28 h-24 md:w-36 md:h-28 rounded-xl object-cover shrink-0">
                                    @endif
                                    <div>
                                        <time class="font-mono-tag text-xs text-gray-500 uppercase" datetime="{{ $actualite->published_at?->toIso8601String() }}">{{ $actualite->published_at?->translatedFormat('j F Y') }}</time>
                                        <h3 class="font-display font-semibold text-encre leading-snug mt-1 group-hover:text-primaire transition">{{ $actualite->titre }}</h3>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($this->parametre->facebook)
        <section class="bg-papier py-14">
            <div class="max-w-2xl mx-auto px-4" data-reveal>
                <x-page-facebook />
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- APPEL FINAL : slogan                                                --}}
    {{-- ================================================================ --}}
    @php $morceaux = array_map('trim', explode(',', Contenu::texte('coffaci.slogan'))); @endphp
    <section class="px-4 pb-16 md:pb-20 bg-white">
        <div class="max-w-6xl mx-auto relative overflow-hidden rounded-[2rem] bg-primaire text-white px-6 py-12 md:px-14 md:py-16 grid md:grid-cols-[1fr_auto] gap-8 items-center">
            <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
            <p class="relative text-2xl md:text-4xl font-display font-extrabold leading-tight" data-reveal>
                @foreach ($morceaux as $n => $morceau)
                    <span class="{{ $n % 2 ? 'text-accent' : 'text-white' }}">{{ $morceau }}{{ $loop->last ? '' : ',' }}</span>
                @endforeach
            </p>
            @if ($ouvertes)
                <a href="{{ route('inscription') }}" class="relative inline-flex items-center justify-center gap-2 bg-white text-encre font-bold px-7 py-3.5 rounded-full hover:bg-accent transition motion-safe:hover:-translate-y-0.5">Je m'inscris</a>
            @else
                <a href="{{ route('a-propos') }}" class="relative inline-flex items-center justify-center gap-2 bg-white text-encre font-bold px-7 py-3.5 rounded-full hover:bg-accent transition">Découvrir le COFFACI</a>
            @endif
        </div>
    </section>
</div>
