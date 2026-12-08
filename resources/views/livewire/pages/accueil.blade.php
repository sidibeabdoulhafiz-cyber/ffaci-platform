@php
    use App\Models\Contenu;
    $edition = $this->edition;
    $diapositives = $this->diapositives;
    $total = 1 + $diapositives->count();
    // Past-edition photos for the split hero (registrations open); fall back to the edition's own images.
    $photos = Contenu::liste('accueil.photos')
        ?: array_values(array_filter([$edition?->image_couverture, $edition?->affiche, $this->parametre->image_couverture]));
@endphp
<div>
    @if ($this->inscriptionsOuvertes)
    {{-- ============================================ --}}
    {{-- Inscriptions ouvertes : texte à gauche,       --}}
    {{-- photos des éditions passées à droite.         --}}
    {{-- ============================================ --}}
    <section class="relative overflow-hidden bg-papier">
        <div class="max-w-6xl mx-auto px-4 pt-6 pb-12 md:py-20 grid gap-7 lg:gap-14 {{ $photos ? 'lg:grid-cols-2' : '' }} items-center">
            <div class="{{ $photos ? '' : 'text-center max-w-3xl mx-auto' }}">
                <span class="inline-flex items-center gap-2 font-mono-tag text-xs font-semibold uppercase tracking-wider text-primaire bg-white border border-primaire/20 px-4 py-1.5 rounded-full anim-entree">
                    <span class="relative flex w-2 h-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-accent"></span>
                        <span class="relative inline-flex rounded-full w-2 h-2 bg-accent"></span>
                    </span>
                    Inscriptions ouvertes
                </span>

                <h1 class="font-display font-extrabold text-[1.75rem] min-[400px]:text-3xl md:text-5xl lg:text-[3.4rem] mt-4 md:mt-6 leading-[1.1] tracking-tight text-encre anim-entree" style="--delai: 100ms">
                    @if ($edition->nom)<span class="text-primaire">{{ $edition->nom }} édition</span> des @endif
                    Foulées des Forces Armées de Côte d'Ivoire
                </h1>

                @if ($edition->date_debut || $edition->lieu)
                    <p class="mt-4 md:mt-6 text-gray-700 text-sm md:text-lg anim-entree" style="--delai: 200ms">
                        <x-date-lieu :date="$edition->date_debut" :lieu="$edition->lieu" :class="$photos ? '' : 'justify-center'" />
                    </p>
                @endif

                @if ($edition->theme)
                    <p class="mt-3 md:mt-4 text-sm md:text-base text-gray-600 italic anim-entree" style="--delai: 250ms">« {{ $edition->theme }} »</p>
                @endif

                <div class="mt-6 md:mt-8 flex flex-wrap items-center gap-x-5 gap-y-3 {{ $photos ? '' : 'justify-center' }} anim-entree" style="--delai: 300ms">
                    <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 whitespace-nowrap bg-primaire text-white text-sm md:text-base font-bold px-5 py-3 md:px-7 md:py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-primaire-fonce hover:shadow-xl">
                        Je m'inscris maintenant
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('programme') }}" class="font-semibold text-encre underline underline-offset-4 decoration-2 decoration-accent hover:text-primaire transition">
                        Voir le programme
                    </a>
                </div>

                @if ($edition->cloture_inscriptions_at)
                    <p class="mt-6 text-sm text-gray-600 anim-entree" style="--delai: 350ms">
                        Clôture des inscriptions le {{ $edition->cloture_inscriptions_at->translatedFormat('j F Y à H\hi') }}
                    </p>
                @endif
            </div>

            @if ($photos)
                @php
                    // Spread the photos over three frames; each frame cross-fades through its own share.
                    $cadres = [[], [], []];
                    foreach ($photos as $n => $photo) { $cadres[$n % 3][] = $photo; }
                    $cadres = array_values(array_filter($cadres));
                @endphp
                <div class="relative order-first lg:order-none anim-entree" style="--delai: 200ms" aria-hidden="true">
                    @if (count($cadres) === 1)
                        <x-photos-defilantes :photos="$cadres[0]" eager class="h-48 min-[400px]:h-56 md:h-[26rem] rounded-[2rem] rounded-tr-[5rem] shadow-xl" />
                    @else
                        <div class="grid grid-cols-5 grid-rows-2 gap-2.5 md:gap-4 h-48 min-[400px]:h-56 md:h-[28rem]">
                            <x-photos-defilantes :photos="$cadres[0]" eager class="col-span-3 row-span-2 rounded-3xl md:rounded-[2rem] rounded-bl-[3rem] md:rounded-bl-[5rem] shadow-xl" />
                            <x-photos-defilantes :photos="$cadres[1]" delai="2000" class="col-span-2 {{ isset($cadres[2]) ? '' : 'row-span-2' }} rounded-3xl md:rounded-[2rem] rounded-tr-[2.5rem] md:rounded-tr-[4rem] shadow-lg" />
                            @isset($cadres[2])
                                <x-photos-defilantes :photos="$cadres[2]" delai="4000" class="col-span-2 rounded-3xl md:rounded-[2rem] rounded-br-[2.5rem] md:rounded-br-[4rem] shadow-lg" />
                            @endisset
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    @else
    {{-- ============================================ --}}
    {{-- Carrousel : la 1re diapositive est le bandeau --}}
    {{-- (édition en cours ou COFFACI), les suivantes  --}}
    {{-- se gèrent dans l'admin.                       --}}
    {{-- ============================================ --}}
    <section class="relative overflow-hidden bg-encre"
        aria-roledescription="carrousel" aria-label="À la une"
        x-data="{
            actif: 0, total: {{ $total }}, minuterie: null, debutX: null,
            init() { this.lancer() },
            lancer() {
                if (this.total < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                clearInterval(this.minuterie);
                this.minuterie = setInterval(() => this.suivant(), 7000);
            },
            arreter() { clearInterval(this.minuterie) },
            suivant() { this.actif = (this.actif + 1) % this.total },
            precedent() { this.actif = (this.actif - 1 + this.total) % this.total },
            aller(i) { this.actif = i; this.lancer() },
            toucher(e) { this.debutX = e.touches[0].clientX },
            relacher(e) {
                if (this.debutX === null) return;
                const dx = e.changedTouches[0].clientX - this.debutX;
                if (Math.abs(dx) > 40) { dx < 0 ? this.suivant() : this.precedent(); this.lancer(); }
                this.debutX = null;
            }
        }"
        @mouseenter="arreter()" @mouseleave="lancer()" @focusin="arreter()"
        @touchstart.passive="toucher($event)" @touchend="relacher($event)"
        @keydown.arrow-right="suivant()" @keydown.arrow-left="precedent()">

        {{-- Diapositive 1 --}}
        <div class="relative flex items-center min-h-[600px] md:min-h-[640px] transition-opacity duration-700"
            :class="actif === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
            role="group" aria-roledescription="diapositive" aria-label="1 sur {{ $total }}" :aria-hidden="actif !== 0">
            @php $fond = $edition?->image_couverture ?: $this->parametre->image_couverture; @endphp
            @if ($fond)
                <img fetchpriority="high" src="{{ Storage::url($fond) }}" alt="" class="absolute inset-0 w-full h-full object-cover carrousel-zoom" :class="actif === 0 && 'en-cours'">
            @else
                <div class="absolute inset-0 bg-primaire"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-encre via-encre/70 to-encre/25"></div>

            <div class="relative z-10 max-w-3xl mx-auto px-4 py-24 text-center w-full">
                @if ($edition)
                    <div class="anim-entree" style="--delai: 100ms">
                        <span class="inline-flex items-center gap-2 font-mono-tag text-xs font-semibold uppercase tracking-wider text-white border border-white/30 bg-black/25 backdrop-blur px-4 py-1.5 rounded-full">
                            @if ($this->inscriptionsOuvertes)
                                <span class="relative flex w-1.5 h-1.5">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-accent"></span>
                                    <span class="relative inline-flex rounded-full w-1.5 h-1.5 bg-accent"></span>
                                </span>
                                Inscriptions ouvertes
                            @elseif ($edition->estTerminee())
                                Merci à tous les participants
                            @else
                                Inscriptions fermées
                            @endif
                        </span>
                    </div>

                    <h1 class="font-display font-extrabold text-4xl md:text-6xl mt-6 leading-tight anim-entree" style="--delai: 200ms">
                        @if ($edition->nom)<span class="text-accent">{{ $edition->nom }}</span> <span class="text-white">édition des</span>@endif
                        <span class="text-white">Foulées des Forces Armées de Côte d'Ivoire</span>
                    </h1>

                    @if ($edition->date_debut || $edition->lieu)
                        <p class="text-white/85 mt-6 text-base md:text-lg anim-entree" style="--delai: 300ms">
                            <x-date-lieu :date="$edition->date_debut" :lieu="$edition->lieu" class="justify-center" />
                        </p>
                    @endif

                    <div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3 anim-entree" style="--delai: 400ms">
                        @if ($this->inscriptionsOuvertes)
                            <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 bg-accent text-encre font-bold px-8 py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-white hover:shadow-xl">
                                Je m'inscris maintenant
                            </a>
                            <a href="{{ route('programme') }}" class="inline-flex items-center gap-2 text-white font-semibold px-6 py-3.5 rounded-full border border-white/40 hover:bg-white/10 transition">
                                Voir le programme
                            </a>
                        @else
                            @if ($this->parametre->facebook)
                                <a href="{{ $this->parametre->facebook }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-[#1877F2] text-white font-bold px-7 py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:shadow-xl">
                                    <x-icone-reseau nom="facebook" class="w-5 h-5" />
                                    Suivre l'actualité sur Facebook
                                </a>
                            @else
                                <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 bg-accent text-encre font-bold px-7 py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-white hover:shadow-xl">
                                    Être prévenu de l'ouverture
                                </a>
                            @endif
                            <a href="{{ route('programme') }}" class="inline-flex items-center gap-2 text-white font-semibold px-6 py-3.5 rounded-full border border-white/40 hover:bg-white/10 transition">
                                Voir le programme
                            </a>
                        @endif
                    </div>
                @else
                    <p class="font-mono-tag text-xs md:text-sm font-semibold uppercase tracking-widest text-accent anim-entree">{{ Contenu::texte('accueil.hero_surtitre') }}</p>
                    <h1 class="font-display font-extrabold text-4xl md:text-6xl text-white mt-5 leading-tight anim-entree" style="--delai: 100ms">
                        {{ Contenu::texte('accueil.hero_titre') }}
                    </h1>
                    @foreach (Contenu::paragraphes('accueil.hero_texte') as $p)
                        <p class="text-white/80 mt-6 text-base md:text-lg max-w-2xl mx-auto leading-relaxed anim-entree" style="--delai: 200ms">{{ $p }}</p>
                    @endforeach
                    <a href="{{ route('a-propos') }}" class="inline-block bg-white text-primaire font-semibold px-8 py-3.5 rounded-full mt-9 hover:bg-accent hover:text-encre transition motion-safe:hover:-translate-y-0.5 anim-entree" style="--delai: 300ms">
                        {{ Contenu::texte('accueil.hero_bouton') }}
                    </a>
                @endif
            </div>
        </div>

        {{-- Diapositives de l'admin --}}
        @foreach ($diapositives as $i => $diapo)
            <div x-cloak class="absolute inset-0 flex items-center transition-opacity duration-700"
                :class="actif === {{ $i + 1 }} ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
                role="group" aria-roledescription="diapositive" aria-label="{{ $i + 2 }} sur {{ $total }}" :aria-hidden="actif !== {{ $i + 1 }}">
                <img loading="lazy" decoding="async" src="{{ Storage::url($diapo->image) }}" alt="{{ $diapo->titre }}" class="absolute inset-0 w-full h-full object-cover carrousel-zoom" :class="actif === {{ $i + 1 }} && 'en-cours'">
                <div class="absolute inset-0 bg-gradient-to-t from-encre via-encre/60 to-transparent"></div>
                <div class="relative z-10 max-w-3xl mx-auto px-4 pt-40 pb-24 text-center w-full self-end">
                    @if ($diapo->titre)
                        <p class="font-display font-extrabold text-3xl md:text-5xl text-white leading-tight">{{ $diapo->titre }}</p>
                    @endif
                    @if ($diapo->sous_titre)
                        <p class="text-white/85 mt-4 text-base md:text-lg">{{ $diapo->sous_titre }}</p>
                    @endif
                    @if ($diapo->bouton_libelle && $diapo->bouton_lien)
                        <a href="{{ $diapo->bouton_lien }}" class="inline-block bg-accent text-encre font-bold px-8 py-3.5 rounded-full mt-8 hover:bg-white transition motion-safe:hover:-translate-y-0.5">
                            {{ $diapo->bouton_libelle }}
                        </a>
                    @endif
                </div>
            </div>
        @endforeach

        @if ($total > 1)
            <button type="button" @click="precedent(); lancer()" aria-label="Diapositive précédente"
                class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur hover:bg-white/30 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" @click="suivant(); lancer()" aria-label="Diapositive suivante"
                class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur hover:bg-white/30 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
            <div class="absolute bottom-6 inset-x-0 z-20 flex justify-center gap-2">
                @for ($i = 0; $i < $total; $i++)
                    <button type="button" @click="aller({{ $i }})" aria-label="Aller à la diapositive {{ $i + 1 }}"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="actif === {{ $i }} ? 'w-8 bg-accent' : 'w-2 bg-white/50 hover:bg-white'"></button>
                @endfor
            </div>
        @endif
    </section>
    @endif

    {{-- Bandeau défilant : textes libres de l'admin, sinon les parcours (inscriptions ouvertes) --}}
    @php
        $defilant = Contenu::liste('accueil.defilant')
            ?: ($this->inscriptionsOuvertes ? $this->parcours->pluck('nom')->all() : []);
    @endphp
    @if (Contenu::valeur('accueil.defilant_actif') && $defilant)
        <div class="bg-primaire-fonce text-white overflow-hidden py-4 select-none" aria-hidden="true">
            <div class="defilement flex w-max">
                @for ($copie = 0; $copie < 2; $copie++)
                    <div class="flex shrink-0 items-center">
                        @for ($r = 0; $r < max(1, (int) ceil(6 / count($defilant))); $r++)
                            @foreach ($defilant as $texte)
                                <span class="px-6 font-display font-bold text-lg md:text-2xl whitespace-nowrap">{{ $texte }}</span>
                                @if (Contenu::valeur('accueil.defilant_etoiles'))
                                    <span class="text-accent text-xl">✳</span>
                                @else
                                    <span class="px-4"></span>
                                @endif
                            @endforeach
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    @endif

    @if ($edition)
        {{-- Chiffres de l'édition --}}
        <section class="bg-white py-20">
            <div class="max-w-5xl mx-auto px-4">
                <x-titre-section surtitre="Chiffres" :titre="Contenu::texte('accueil.chiffres_titre')" />
                @php
                    $chiffres = array_merge(
                        $this->parcours->isNotEmpty() ? [['valeur' => $this->parcours->count(), 'libelle' => 'Parcours']] : [],
                        Contenu::liste('accueil.chiffres')
                    );
                @endphp
                <div class="grid grid-cols-2 md:grid-cols-{{ min(4, max(1, count($chiffres))) }} gap-4 md:gap-6" data-reveal-groupe>
                    @foreach ($chiffres as $n => $chiffre)
                        <div data-reveal class="rounded-2xl border border-gray-200 bg-papier px-4 py-7 text-center">
                            <p class="font-display font-extrabold text-4xl {{ $n % 2 ? 'text-primaire' : 'text-accent' }}">{{ $chiffre['valeur'] ?? '' }}</p>
                            <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">{{ $chiffre['libelle'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Parcours de l'édition --}}
        @if ($this->parcours->isNotEmpty())
            <section class="bg-papier border-y border-gray-200 py-20">
                <div class="max-w-6xl mx-auto px-4">
                    <x-titre-section surtitre="Parcours" :titre="Contenu::texte('accueil.parcours_titre')" />
                    <div class="grid sm:grid-cols-2 lg:grid-cols-{{ min(4, $this->parcours->count()) }} gap-6 lg:py-3 {{ $this->parcours->count() <= 2 ? 'max-w-3xl mx-auto' : '' }}" data-reveal-groupe>
                        @foreach ($this->parcours as $parcours)
                            <x-carte-parcours :parcours="$parcours" :inscription="$this->inscriptionsOuvertes" :vedette="$loop->count > 2 && $loop->index === intdiv($loop->count - 1, 2)" />
                        @endforeach
                    </div>
                    <p class="text-center mt-8">
                        <a href="{{ route('programme') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-primaire transition">Tout le programme <span aria-hidden="true">→</span></a>
                    </p>
                </div>
            </section>
        @endif

        {{-- L'organisation --}}
        <section class="bg-white py-20">
            <div class="max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="L'organisation" titre="Qui porte cette édition" />

                <div class="grid lg:grid-cols-5 gap-10 items-start" data-reveal>
                    @if ($edition->affiche)
                        <div class="lg:col-span-2 rounded-2xl overflow-hidden shadow-md border border-gray-200 relative">
                            <img loading="lazy" decoding="async" src="{{ Storage::url($edition->affiche) }}" alt="Affiche de l'édition {{ $edition->annee }}" class="w-full h-auto">
                        </div>
                    @endif

                    <div class="{{ $edition->affiche ? 'lg:col-span-3' : 'lg:col-span-5 max-w-3xl mx-auto w-full' }} space-y-4">
                        <div class="bg-papier rounded-2xl border border-gray-200 p-6">
                            <p class="font-mono-tag text-xs font-semibold uppercase tracking-widest text-accent mb-2">Organisateur</p>
                            @foreach (Contenu::paragraphes('accueil.organisateur') as $p)
                                <p class="font-display font-semibold text-primaire leading-snug">{{ $p }}</p>
                            @endforeach
                        </div>

                        @if ($edition->parrain)
                            <div class="bg-papier rounded-2xl border border-gray-200 p-6">
                                <p class="font-mono-tag text-xs font-semibold uppercase tracking-widest text-accent mb-2">Sous le haut parrainage de</p>
                                <p class="font-display font-semibold text-primaire">{{ $edition->parrain }}</p>
                            </div>
                        @endif

                        @if ($edition->theme)
                            <div class="bg-papier rounded-2xl border border-gray-200 p-6">
                                <p class="font-mono-tag text-xs font-semibold uppercase tracking-widest text-accent mb-2">Thème de l'édition</p>
                                <p class="font-display font-semibold text-primaire italic">« {{ $edition->theme }} »</p>
                            </div>
                        @endif

                        @if ($edition->mot_president)
                            <div class="bg-papier rounded-2xl border border-gray-200 p-6">
                                <p class="font-mono-tag text-xs font-semibold uppercase tracking-widest text-accent mb-2">Le mot du président</p>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $edition->mot_president }}</p>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            @if ($this->inscriptionsOuvertes)
                                <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 bg-primaire text-white font-semibold px-6 py-3 rounded-full text-sm transition motion-safe:hover:-translate-y-0.5 hover:bg-primaire-fonce hover:shadow-md">
                                    Je m'inscris
                                </a>
                            @endif
                            <x-partage :url="\App\Support\Seo::absolu('/')" titre="Foulées des Forces Armées de Côte d'Ivoire : rejoins-nous sur la ligne de départ !" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        {{-- Qui sommes-nous --}}
        <section class="bg-white py-20">
            <div class="max-w-5xl mx-auto px-4">
                <x-titre-section :surtitre="Contenu::texte('accueil.presentation_surtitre')" :titre="Contenu::texte('accueil.presentation_titre')" />
                <div class="max-w-3xl mx-auto space-y-4 text-gray-600 leading-7 text-center" data-reveal>
                    @foreach (Contenu::paragraphes('accueil.presentation_texte') as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                    <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-primaire transition">
                        Lire notre histoire complète <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Mission et valeurs --}}
        <section class="bg-papier border-y border-gray-200 py-20">
            <div class="max-w-5xl mx-auto px-4">
                <x-titre-section surtitre="Mission et valeurs" titre="Ce qui nous anime" />

                <div class="grid md:grid-cols-2 gap-6" data-reveal>
                    <div class="bg-white rounded-2xl border border-gray-200 p-7">
                        <h3 class="font-display font-bold text-xl text-primaire mb-5">Notre mission</h3>
                        <ul class="space-y-3">
                            @foreach (Contenu::liste('accueil.missions') as $mission)
                                <li class="flex items-start gap-3">
                                    <span class="flex-shrink-0 mt-1 w-5 h-5 rounded-full flex items-center justify-center bg-primaire">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    <span class="text-gray-600 leading-6 text-sm">{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-primaire transition mt-5">
                            Voir toute la mission <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200 p-7">
                        <h3 class="font-display font-bold text-xl text-primaire mb-5">Nos valeurs</h3>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach (Contenu::liste('coffaci.valeurs') as $valeur)
                                <span class="dossard font-dossard text-sm uppercase tracking-wide px-4 py-2 rounded-lg text-primaire">{{ $valeur }}</span>
                            @endforeach
                        </div>
                        <h3 class="font-display font-bold text-xl text-primaire mb-3 mt-8">Notre vision</h3>
                        <p class="text-gray-600 italic leading-7 text-sm">« {{ Contenu::texte('coffaci.vision') }} »</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Parcours types --}}
        @php $modeles = \App\Models\ParcoursModele::where('actif', true)->orderBy('ordre')->get(); @endphp
        @if ($modeles->isNotEmpty())
            <section class="bg-white py-20">
                <div class="max-w-6xl mx-auto px-4">
                    <x-titre-section surtitre="Parcours" :titre="Contenu::texte('accueil.parcours_titre')" />
                    <div class="grid sm:grid-cols-2 lg:grid-cols-{{ min(4, $modeles->count()) }} gap-6 lg:py-3 {{ $modeles->count() <= 2 ? 'max-w-3xl mx-auto' : '' }}" data-reveal-groupe>
                        @foreach ($modeles as $modele)
                            <x-carte-parcours :parcours="$modele" :vedette="$loop->count > 2 && $loop->index === intdiv($loop->count - 1, 2)" />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endif

    {{-- Partenaires --}}
    @if ($edition && $this->partenaires->isNotEmpty())
        <section class="bg-papier border-y border-gray-200 py-20">
            <div class="max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="Partenaires" :titre="Contenu::texte('accueil.partenaires_titre')" />
                <div class="flex flex-wrap items-center justify-center gap-6" data-reveal>
                    @foreach ($this->partenaires as $partenaire)
                        @php $balise = $partenaire->site_web ? 'a' : 'div'; @endphp
                        <{{ $balise }} @if ($partenaire->site_web) href="{{ $partenaire->site_web }}" target="_blank" rel="noopener" @endif
                            class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition motion-safe:hover:-translate-y-0.5 p-6 w-40 h-28 md:w-48 md:h-32 flex items-center justify-center">
                            <img loading="lazy" decoding="async" src="{{ Storage::url($partenaire->logo) }}" alt="{{ $partenaire->nom }}" class="max-h-full max-w-full object-contain">
                        </{{ $balise }}>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Actualités --}}
    <section class="bg-white py-20">
        <div class="max-w-6xl mx-auto px-4">
            <x-titre-section surtitre="Actualités" :titre="Contenu::texte('accueil.actualites_titre')" />

            @if ($this->actualitesPhares->isEmpty())
                <p class="text-gray-500 text-center py-6">Aucune actualité publiée pour le moment.</p>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-groupe>
                    @foreach ($this->actualitesPhares as $actualite)
                        <a href="{{ route('actualites.show', $actualite->slug) }}" data-reveal class="group block bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition motion-safe:hover:-translate-y-1">
                            @if ($actualite->image)
                                <div class="overflow-hidden h-44">
                                    <img loading="lazy" decoding="async" src="{{ Storage::url($actualite->image) }}" alt="" class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-105">
                                </div>
                            @endif
                            <div class="p-5">
                                <p class="font-mono-tag text-xs text-gray-500 uppercase mb-2">
                                    <time datetime="{{ $actualite->published_at?->toIso8601String() }}">{{ $actualite->published_at?->translatedFormat('j F Y') }}</time>
                                </p>
                                <h3 class="font-display font-semibold text-lg text-primaire leading-snug group-hover:text-accent transition">{{ $actualite->titre }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
                <p class="text-center mt-10">
                    <a href="{{ route('actualites') }}" class="inline-flex items-center gap-2 font-semibold text-primaire border border-primaire/30 rounded-full px-6 py-3 hover:bg-primaire hover:text-white transition">
                        Toutes les actualités <span aria-hidden="true">→</span>
                    </a>
                </p>
            @endif
        </div>
    </section>

    @if ($this->parametre->facebook)
        <section class="bg-papier py-14 border-t border-gray-200">
            <div class="max-w-2xl mx-auto px-4" data-reveal>
                <x-page-facebook />
            </div>
        </section>
    @endif

    {{-- Slogan --}}
    @php $morceaux = array_map('trim', explode(',', Contenu::texte('coffaci.slogan'))); @endphp
    <section class="py-20 relative overflow-hidden bg-encre">
        <div class="ligne-arrivee absolute top-0 left-0 right-0"></div>
        <div class="max-w-3xl mx-auto px-4 text-center">
            <p class="text-2xl md:text-4xl font-display font-extrabold leading-tight" data-reveal>
                @foreach ($morceaux as $n => $morceau)
                    <span class="{{ ['text-accent', 'text-white', 'text-primaire-clair'][$n % 3] }}">{{ $morceau }}{{ $loop->last ? '' : ',' }}</span>
                @endforeach
            </p>
            @if ($this->inscriptionsOuvertes)
                <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 bg-accent text-encre font-bold px-8 py-3.5 rounded-full mt-8 transition motion-safe:hover:-translate-y-0.5 hover:bg-white">
                    Je m'inscris maintenant
                </a>
            @else
                <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-2 text-white font-bold px-8 py-3.5 rounded-full mt-8 border border-white/30 hover:bg-white/10 transition motion-safe:hover:-translate-y-0.5">
                    Découvrir le COFFACI
                </a>
            @endif
        </div>
    </section>
</div>
