<div>
    <style>
        .pk-marker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: var(--font-mono-tag);
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--coffaci-violet-fonce);
        }
        .pk-marker::before {
            content: '';
            width: 22px;
            height: 22px;
            border: 2px solid currentColor;
            border-radius: 9999px;
            flex-shrink: 0;
        }
        .pk-connector {
            width: 1px;
            height: 2.5rem;
            margin: 0 auto;
            background: repeating-linear-gradient(180deg, rgba(30, 20, 51, 0.03) 0 6px, transparent 6px 12px);
        }
    </style>

    @if ($this->edition)

        {{-- ============================================ --}}
        {{-- CAS 1 : ÉDITION COURANTE — PK 0 : Départ      --}}
        {{-- ============================================ --}}

        <section class="relative min-h-[560px] flex items-center overflow-hidden">
            @if ($this->edition->image_couverture)
                <img fetchpriority="high" src="{{ Storage::url($this->edition->image_couverture) }}" alt="{{ $this->edition->nom }}"
                    class="absolute inset-0 w-full h-full object-cover">
            @else
                <div class="absolute inset-0 bg-gray-900"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-gray-900/20"></div>

            <div class="relative z-10 max-w-3xl mx-auto px-4 py-20 text-center w-full">
                <span class="pk-marker justify-center" style="color: rgba(255,255,255,0.8);">Départ</span>

                @if ($this->inscriptionsOuvertes)
                <div class="anim-entree" style="--delai: 100ms">
                    <span class="mt-6 inline-flex items-center gap-2 font-mono-tag text-xs uppercase tracking-wider text-white border border-white/30 bg-black/25 backdrop-blur px-4 py-1.5 rounded-full">
                        <span class="relative flex w-1.5 h-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background-color: var(--coffaci-turquoise);"></span>
                            <span class="relative inline-flex rounded-full w-1.5 h-1.5" style="background-color: var(--coffaci-turquoise);"></span>
                        </span>
                        Inscriptions ouvertes
                    </span>
                </div>
                @else
                <div class="anim-entree" style="--delai: 100ms">
                    <span class="mt-6 inline-flex items-center gap-2 font-mono-tag text-xs uppercase tracking-wider text-white border border-white/30 bg-black/25 backdrop-blur px-4 py-1.5 rounded-full">
                        {{ $this->edition->estTerminee() ? 'Merci à tous les participants' : 'Inscriptions closes' }}
                    </span>
                </div>
                @endif

                <h1 class="font-display font-extrabold text-4xl md:text-6xl mt-6 leading-tight anim-entree" style="--delai: 200ms">
                    <span style="color: var(--coffaci-turquoise);">{{ $this->edition->nom }}</span>
                    <span class="text-white">édition des Foulées des Forces Armées</span>
                    <span class="text-white"> de Côte d'Ivoire</span>
                </h1>

                <p class="text-white/80 mt-5 text-base md:text-lg anim-entree" style="--delai: 300ms">
                    {{ \Carbon\Carbon::parse($this->edition->date_debut)->translatedFormat('d F Y') }}
                    @if ($this->edition->lieu)
                        — {{ $this->edition->lieu }}
                    @endif
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3 anim-entree" style="--delai: 400ms">
                    @if ($this->inscriptionsOuvertes)
                        <a href="{{ route('inscription') }}"
                            class="inline-flex items-center gap-2 bg-coffaci-turquoise text-coffaci-ink font-bold px-8 py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-white hover:shadow-xl">
                            Je m'inscris maintenant
                        </a>
                        <a href="{{ route('programme') }}" class="inline-flex items-center gap-2 text-white font-semibold px-6 py-3.5 rounded-full border border-white/40 hover:bg-white/10 transition">
                            Voir le programme
                        </a>
                    @else
                        @if ($this->parametre->whatsapp_groupe_url)
                            <a href="{{ $this->parametre->whatsapp_groupe_url }}" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-2 bg-[#25D366] text-coffaci-ink font-bold px-7 py-3.5 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:shadow-xl">
                                <x-icone-reseau nom="whatsapp" class="w-5 h-5" />
                                Être informé sur WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('inscription') }}" class="inline-flex items-center gap-2 text-white font-semibold px-6 py-3.5 rounded-full border border-white/40 hover:bg-white/10 transition">
                            Être prévenu par e-mail
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <div class="flex h-1.5 w-full" aria-hidden="true">
            <span class="flex-1" style="background-color: var(--coffaci-turquoise);"></span>
            <span class="flex-1 bg-white"></span>
            <span class="flex-1" style="background-color: var(--coffaci-violet);"></span>
        </div>

        {{-- PK 1 : chiffres --}}
        <section class="bg-white py-16">
            <div class="max-w-5xl mx-auto px-4">
                <div class="text-center" data-reveal><span class="pk-marker justify-center">Chiffres</span></div>
                <div class="pk-connector"></div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center mt-2" data-reveal-groupe>
                    <div data-reveal>
                        <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-turquoise);">{{ $this->edition->parcours->count() }}</p>
                        <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Parcours</p>
                    </div>
                    <div data-reveal>
                        <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-violet);">1</p>
                        <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Journée sportive</p>
                    </div>
                    <div data-reveal>
                        <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-turquoise);">100%</p>
                        <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Ouvert à tous</p>
                    </div>
                    <div data-reveal>
                        <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-violet);">2022</p>
                        <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Depuis</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- PK 2 : l'organisation — mise en page asymétrique --}}
        <section class="bg-gray-50 border-y border-gray-200 py-20">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center" data-reveal><span class="pk-marker justify-center">L'organisation</span></div>
                <div class="pk-connector"></div>

                <div class="grid lg:grid-cols-5 gap-10 items-start mt-4" data-reveal>
                    @if ($this->edition->affiche)
                        <div class="lg:col-span-2 rounded-lg overflow-hidden shadow-md border border-gray-200 relative">
                            <div class="absolute top-0 left-0 right-0 h-1.5 flex z-10">
                                <span class="flex-1" style="background-color: var(--coffaci-turquoise);"></span>
                                <span class="flex-1 bg-white"></span>
                                <span class="flex-1" style="background-color: var(--coffaci-violet);"></span>
                            </div>
                            <img loading="lazy" decoding="async" src="{{ Storage::url($this->edition->affiche) }}" alt="Affiche {{ $this->edition->nom }}" class="w-full h-auto">
                        </div>
                    @endif

                    <div class="lg:col-span-3 space-y-4">
                        <div class="bg-white rounded-lg border border-gray-200 p-5">
                            <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-1.5">Organisateur</p>
                            <p class="font-display font-semibold text-coffaci-violet leading-snug">
                                COFFACI — Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire,
                                en partenariat avec la League Athlétisme Abidjan Nord.
                            </p>
                        </div>

                        @if ($this->edition->parrain)
                            <div class="bg-white rounded-lg border border-gray-200 p-5">
                                <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-1.5">Sous le haut parrainage de</p>
                                <p class="font-display font-semibold text-coffaci-violet">{{ $this->edition->parrain }}</p>
                            </div>
                        @endif

                        @if ($this->edition->theme)
                            <div class="bg-white rounded-lg border border-gray-200 p-5">
                                <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-1.5">Thème de l'édition</p>
                                <p class="font-display font-semibold text-coffaci-violet italic">« {{ $this->edition->theme }} »</p>
                            </div>
                        @endif

                        @if ($this->edition->mot_president)
                            <div class="bg-white rounded-lg border border-gray-200 p-5">
                                <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-1.5">Le mot du président</p>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $this->edition->mot_president }}</p>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-3">
                            @if ($this->inscriptionsOuvertes)
                                <a href="{{ route('inscription') }}"
                                    class="inline-flex items-center gap-2 bg-coffaci-violet text-white font-semibold px-6 py-3 rounded-md text-sm transition motion-safe:hover:-translate-y-0.5 hover:bg-coffaci-violet-fonce hover:shadow-md">
                                    Je m'inscris
                                </a>
                            @endif
                            <x-partage :url="\App\Support\Seo::absolu('/')"
                                       titre="Foulées des Forces Armées de Côte d'Ivoire : rejoins-nous sur la ligne de départ !" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @else

        {{-- ============================================ --}}
        {{-- CAS 2 : PAS D'ÉDITION — PK 0 : Départ         --}}
        {{-- ============================================ --}}

        <section class="relative min-h-[540px] flex items-center overflow-hidden">
            @if ($this->parametre->image_couverture)
                <img fetchpriority="high" src="{{ Storage::url($this->parametre->image_couverture) }}" alt="{{ $this->parametre->nom_plateforme }}" class="absolute inset-0 w-full h-full object-cover">
            @else
                <div class="absolute inset-0 bg-coffaci-violet"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-coffaci-violet via-coffaci-violet/70 to-coffaci-violet/30"></div>

            <div class="relative z-10 max-w-3xl mx-auto px-4 py-20 text-center w-full">
                <span class="pk-marker justify-center" style="color: rgba(255,255,255,0.8);">Départ</span>

                <h1 class="font-display font-bold text-3xl md:text-5xl text-white mt-6 leading-tight anim-entree">
                    <span class="block font-mono-tag text-xs md:text-sm font-semibold uppercase tracking-widest text-coffaci-turquoise mb-4">Foulées des Forces Armées de Côte d'Ivoire</span>
                    Faire du sport un terrain commun<br class="hidden md:block"> entre l'Armée et la Nation
                </h1>

                <p class="text-white/80 mt-5 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                    Organisation à but non lucratif composée de bénévoles issus des Forces de Défense
                    et de Sécurité et de la société civile, le COFFACI conçoit, organise et promeut
                    des initiatives renforçant durablement le lien Armée-Nation à travers le sport.
                </p>

                <a href="{{ route('a-propos') }}"
                    class="inline-block bg-white text-coffaci-violet font-semibold px-8 py-3.5 rounded-full mt-8 hover:bg-coffaci-turquoise hover:text-white transition motion-safe:hover:-translate-y-0.5">
                    Découvrir le COFFACI
                </a>
            </div>
        </section>

        <div class="flex h-1.5 w-full" aria-hidden="true">
            <span class="flex-1" style="background-color: var(--coffaci-turquoise);"></span>
            <span class="flex-1 bg-white"></span>
            <span class="flex-1" style="background-color: var(--coffaci-violet);"></span>
        </div>

        {{-- PK 1 : qui sommes-nous, mise en page éditoriale --}}
        <section class="bg-white py-20">
            <div class="max-w-5xl mx-auto px-4">
                <div class="text-center" data-reveal><span class="pk-marker justify-center">Qui sommes-nous</span></div>
                <div class="pk-connector"></div>

                <div class="grid md:grid-cols-12 gap-10 mt-2 items-start" data-reveal>
                    <div class="md:col-span-4">
                        <p class="font-display font-extrabold text-3xl leading-tight text-coffaci-violet">
                            Depuis <span style="color: var(--coffaci-turquoise);">2022</span>,
                            au service du lien <span style="color: var(--coffaci-violet);">Armée-Nation</span>.
                        </p>
                    </div>
                    <div class="md:col-span-8 space-y-4 text-gray-600 leading-7">
                        <p>
                            Convaincu que la cohésion nationale constitue un levier essentiel de paix,
                            de stabilité et de développement, le COFFACI œuvre à rapprocher les Forces
                            Armées et les populations civiles autour d'activités fédératrices favorisant
                            le dialogue, la confiance mutuelle et le vivre-ensemble.
                        </p>
                        <p>
                            Chaque édition des Foulées des Forces Armées de Côte d'Ivoire rassemble
                            plusieurs milliers de participants issus des Forces de Défense et de Sécurité,
                            des administrations publiques, du secteur privé, des organisations de la
                            société civile et de la population ivoirienne.
                        </p>
                        <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-coffaci-turquoise hover:text-coffaci-violet transition">
                            Lire notre histoire complète →
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- PK 2 : mission (extrait) + valeurs --}}
        <section class="bg-gray-50 border-y border-gray-200 py-20">
            <div class="max-w-5xl mx-auto px-4">
                <div class="text-center" data-reveal><span class="pk-marker justify-center">Mission &amp; valeurs</span></div>
                <div class="pk-connector"></div>

                <div class="grid md:grid-cols-2 gap-10 mt-2" data-reveal>
                    <div>
                        <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-4">Notre mission</p>
                        <ul class="space-y-3">
                            @foreach ([
                                "Organiser chaque année les Foulées des Forces Armées de Côte d'Ivoire",
                                "Renforcer les liens entre les Forces Armées et les populations civiles",
                                "Promouvoir la diplomatie sportive comme vecteur de paix et de rayonnement",
                            ] as $mission)
                                <li class="flex items-start gap-3">
                                    <span class="flex-shrink-0 mt-1 w-5 h-5 rounded-full flex items-center justify-center" style="background-color: var(--coffaci-violet);">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <span class="text-gray-600 leading-6 text-sm">{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('a-propos') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-coffaci-turquoise hover:text-coffaci-violet transition mt-4">
                            Voir toute la mission →
                        </a>
                    </div>

                    <div>
                        <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-4">Nos valeurs</p>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach (['Patriotisme', 'Discipline', 'Civisme', 'Solidarité'] as $valeur)
                                <span class="dossard font-dossard text-sm uppercase tracking-wide px-4 py-2 rounded-lg text-coffaci-violet">
                                    {{ $valeur }}
                                </span>
                            @endforeach
                        </div>

                        <p class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise mb-2 mt-8">Notre vision</p>
                        <p class="text-gray-600 italic leading-7 text-sm">
                            « Être la référence nationale et africaine de la promotion de la cohésion
                            Armée-Nation par le sport, en faisant du COFFACI un acteur majeur du
                            vivre-ensemble, de la citoyenneté et de la paix. »
                        </p>
                    </div>
                </div>
            </div>
        </section>

    @endif

    {{-- ============================================ --}}
    {{-- Partenaires — commun, seulement si édition     --}}
    {{-- ============================================ --}}
    @if ($this->edition && $this->partenaires->isNotEmpty())
        <section class="bg-white border-b border-gray-200 py-20">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center" data-reveal><span class="pk-marker justify-center"> Nos partenaires</span></div>
                <div class="pk-connector"></div>

                <div class="flex flex-wrap items-center justify-center gap-6 mt-4" data-reveal>
                    @foreach ($this->partenaires as $partenaire)
                        @if ($partenaire->site_web)
                            <a href="{{ $partenaire->site_web }}" target="_blank" rel="noopener"
                                class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition motion-safe:hover:-translate-y-0.5 p-6 w-48 h-32 flex items-center justify-center">
                                <img loading="lazy" decoding="async" src="{{ Storage::url($partenaire->logo) }}" alt="{{ $partenaire->nom }}" class="max-h-full max-w-full object-contain">
                            </a>
                        @else
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 w-48 h-32 flex items-center justify-center">
                                <img loading="lazy" decoding="async" src="{{ Storage::url($partenaire->logo) }}" alt="{{ $partenaire->nom }}" class="max-h-full max-w-full object-contain">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================================ --}}
    {{-- Actualités — commun aux deux cas               --}}
    {{-- ============================================ --}}
    <section class="bg-gray-50 py-20">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center" data-reveal><span class="pk-marker justify-center">Actualités</span></div>
            <div class="pk-connector"></div>

            <div class="flex items-end justify-between mb-8 mt-2">
                <h2 class="font-display font-bold text-2xl text-coffaci-violet">Actualités à la une</h2>
                <a href="{{ route('actualites') }}" class="text-sm font-medium text-coffaci-turquoise hover:text-coffaci-violet transition">
                    Toutes les actualités →
                </a>
            </div>

            @if ($this->actualitesPhares->isEmpty())
                <p class="text-gray-500 text-center py-10">Aucune actualité publiée pour le moment.</p>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-groupe>
                    @foreach ($this->actualitesPhares as $actualite)
                        <a href="{{ route('actualites.show', $actualite->slug) }}" data-reveal class="block bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition motion-safe:hover:-translate-y-0.5">
                            @if ($actualite->image)
                                <img loading="lazy" decoding="async" src="{{ Storage::url($actualite->image) }}" alt="{{ $actualite->titre }}" class="w-full h-40 object-cover">
                            @endif
                            <div class="p-5">
                                <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">
                                    {{ $actualite->published_at?->translatedFormat('d F Y') }}
                                </p>
                                <h3 class="font-display font-semibold text-coffaci-violet leading-snug">{{ $actualite->titre }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($this->parametre->whatsapp_groupe_url)
        <section class="bg-white py-14 border-t border-gray-200">
            <div class="max-w-2xl mx-auto px-4" data-reveal>
                <x-groupe-whatsapp />
            </div>
        </section>
    @endif

    {{-- ============================================ --}}
    {{-- PK Arrivée — bannière de clôture, slogan       --}}
    {{-- ============================================ --}}
    <section class="py-20 relative overflow-hidden" style="background-color: var(--coffaci-ink);">
        <div class="ligne-arrivee absolute top-0 left-0 right-0"></div>
        <div class="max-w-3xl mx-auto px-4 text-center">
            <span class="pk-marker justify-center" style="color: rgba(255,255,255,0.5);">Arrivée</span>
            <h2 class="mt-5 text-2xl md:text-4xl font-display font-extrabold leading-tight">
                <span style="color: var(--coffaci-turquoise);">Une Nation,</span>
                <span class="text-white"> une Armée,</span>
                <span style="color: var(--coffaci-violet);"> un même élan.</span>
            </h2>
            @if ($this->inscriptionsOuvertes)
                <a href="{{ route('inscription') }}"
                    class="inline-flex items-center gap-2 bg-coffaci-turquoise text-coffaci-ink font-bold px-8 py-3.5 rounded-full mt-8 transition motion-safe:hover:-translate-y-0.5 hover:bg-white">
                    Je m'inscris maintenant
                </a>
            @else
                <a href="{{ route('a-propos') }}"
                    class="inline-flex items-center gap-2 text-white font-bold px-8 py-3.5 rounded-full mt-8 border border-white/30 hover:bg-white/10 transition motion-safe:hover:-translate-y-0.5">
                    Découvrir le COFFACI
                </a>
            @endif
        </div>
    </section>
</div>