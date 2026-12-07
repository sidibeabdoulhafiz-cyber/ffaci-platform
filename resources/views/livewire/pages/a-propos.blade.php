<div>
    {{-- Hero --}}
    <section class="relative overflow-hidden min-h-[60vh] flex items-center">
        @if ($this->parametre->image_couverture)
            <div class="absolute inset-0">
                <img fetchpriority="high"
                    src="{{ Storage::url($this->parametre->image_couverture) }}"
                    alt="{{ $this->parametre->nom_plateforme }}"
                    class="w-full h-full object-cover">
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-r from-coffaci-violet/90 via-coffaci-violet/80 to-black/60"></div>

        <div class="relative max-w-4xl mx-auto px-6 py-24 text-center text-white">
            <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/10 backdrop-blur-md font-mono-tag text-xs uppercase tracking-[0.3em] border border-white/20">
                Depuis 2022
            </span>

            <h1 class="mt-8 text-4xl md:text-6xl font-display font-bold leading-tight">
                À propos du
                <span class="text-coffaci-turquoise">COFFACI</span>
            </h1>

            <p class="mt-8 max-w-2xl mx-auto text-lg leading-8 text-gray-200">
                Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire —
                une organisation à but non lucratif au service du lien Armée-Nation.
            </p>
        </div>
    </section>

    {{-- Ruban tricolore — signature du site, utilisée une seule fois en transition --}}
    <div class="flex h-1.5 w-full" aria-hidden="true">
        <span class="flex-1" style="background-color: var(--coffaci-turquoise);"></span>
        <span class="flex-1 bg-white"></span>
        <span class="flex-1" style="background-color: var(--coffaci-violet);"></span>
    </div>

    {{-- Qui sommes-nous --}}
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <span class="font-mono-tag text-coffaci-turquoise uppercase tracking-widest text-xs font-semibold">
                Qui sommes-nous ?
            </span>

            <h2 class="mt-4 text-3xl md:text-4xl font-display font-bold text-coffaci-violet leading-tight">
                Des bénévoles des Forces de Défense et de Sécurité et de la société civile,
                unis pour le lien Armée-Nation.
            </h2>

            <div class="mt-8 space-y-6 text-gray-600 leading-8">
                <p>
                    Le Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire (COFFACI)
                    est une organisation à but non lucratif, composée de bénévoles issus des Forces de
                    Défense et de Sécurité ainsi que de la société civile. Il a été créé pour concevoir,
                    organiser et promouvoir des initiatives contribuant au renforcement durable du lien
                    Armée-Nation à travers le sport, la citoyenneté, la solidarité et l'engagement
                    communautaire.
                </p>
                <p>
                    Convaincu que la cohésion nationale constitue un levier essentiel de paix, de
                    stabilité et de développement, le COFFACI œuvre à rapprocher les Forces Armées et
                    les populations civiles autour d'activités fédératrices favorisant le dialogue,
                    la confiance mutuelle et le vivre-ensemble.
                </p>
                <p>
                    Dans cette dynamique, le COFFACI organise depuis 2022 les Foulées des Forces Armées
                    de Côte d'Ivoire, un événement sportif, civique et institutionnel devenu l'une des
                    plus importantes manifestations de rapprochement civilo-militaire du pays. Chaque
                    édition rassemble plusieurs milliers de participants issus des Forces de Défense et
                    de Sécurité, des administrations publiques, du secteur privé, des organisations de la
                    société civile et de la population ivoirienne.
                </p>
                <p>
                    Au fil des éditions, les Foulées se sont imposées comme un symbole de cohésion, de
                    fraternité, de patriotisme et de solidarité nationale — conduisant à la mise en place
                    d'une structure permanente capable d'assurer leur organisation, leur
                    professionnalisation et leur pérennité.
                </p>
            </div>
        </div>
    </section>

    {{-- Faits marquants --}}
    <section class="bg-gray-50 py-16 border-y border-gray-200">
        <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-turquoise);">2022</p>
                <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Année de création</p>
            </div>
            <div>
                <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-violet);">Milliers</p>
                <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">De participants par édition</p>
            </div>
            <div>
                <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-turquoise);">FDS +</p>
                <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Société civile</p>
            </div>
            <div>
                <p class="font-display font-extrabold text-3xl" style="color: var(--coffaci-violet);">4</p>
                <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">Valeurs fondamentales</p>
            </div>
        </div>
    </section>

    {{-- Notre mission --}}
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="font-mono-tag text-coffaci-turquoise uppercase tracking-widest text-xs font-semibold">
                    Notre mission
                </span>
                <h2 class="mt-3 text-3xl md:text-4xl font-display font-bold text-coffaci-violet">
                    Le COFFACI a pour mission de
                </h2>
            </div>

            <ul class="grid md:grid-cols-2 gap-x-10 gap-y-5">
                @foreach ([
                    "Organiser chaque année les Foulées des Forces Armées de Côte d'Ivoire",
                    "Faire des Foulées un symbole national du rapprochement Armée-Nation",
                    "Promouvoir le sport comme levier de santé, de cohésion sociale et de citoyenneté",
                    "Renforcer les liens entre les Forces Armées et les populations civiles",
                    "Mobiliser les partenaires publics et privés autour de la cohésion Armée-Nation",
                    "Concevoir et conduire des actions sociales, communautaires et solidaires",
                    "Valoriser l'image institutionnelle des Forces de Défense et de Sécurité",
                    "Promouvoir la diplomatie sportive comme vecteur de paix, de coopération et de rayonnement",
                ] as $mission)
                    <li class="flex items-start gap-3">
                        <span class="flex-shrink-0 mt-1 w-5 h-5 rounded-full flex items-center justify-center" style="background-color: var(--coffaci-violet);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-gray-600 leading-7">{{ $mission }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Nos activités, au-delà des Foulées --}}
    <section class="bg-gray-50 py-24 border-t border-gray-200">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="font-mono-tag text-coffaci-turquoise uppercase tracking-widest text-xs font-semibold">
                    Au-delà des Foulées
                </span>
                <h2 class="mt-3 text-3xl md:text-4xl font-display font-bold text-coffaci-violet">
                    Nos autres initiatives
                </h2>
                <p class="mt-4 text-gray-500 max-w-2xl mx-auto">
                    Faire du sport un véritable outil de rapprochement entre les Forces Armées et les citoyens,
                    au-delà d'un seul événement annuel.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl border border-gray-200 p-7 hover:shadow-xl transition motion-safe:hover:-translate-y-1">
                    <p class="font-mono-tag text-xs uppercase tracking-widest" style="color: var(--coffaci-turquoise);">01</p>
                    <h3 class="mt-3 font-display font-semibold text-lg text-coffaci-violet">
                        Randonnées civilo-militaires
                    </h3>
                    <p class="mt-3 text-gray-600 text-sm leading-6">
                        Des sorties qui prolongent la rencontre entre militaires et civils au-delà du jour de course.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200 p-7 hover:shadow-xl transition motion-safe:hover:-translate-y-1">
                    <p class="font-mono-tag text-xs uppercase tracking-widest" style="color: var(--coffaci-violet);">02</p>
                    <h3 class="mt-3 font-display font-semibold text-lg text-coffaci-violet">
                        Forums et ateliers
                    </h3>
                    <p class="mt-3 text-gray-600 text-sm leading-6">
                        Des espaces de sensibilisation autour de la citoyenneté et de la cohésion nationale.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200 p-7 hover:shadow-xl transition motion-safe:hover:-translate-y-1">
                    <p class="font-mono-tag text-xs uppercase tracking-widest" style="color: var(--coffaci-turquoise);">03</p>
                    <h3 class="mt-3 font-display font-semibold text-lg text-coffaci-violet">
                        Actions sociales et humanitaires
                    </h3>
                    <p class="mt-3 text-gray-600 text-sm leading-6">
                        Des initiatives solidaires portées par le Comité au service des communautés.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200 p-7 hover:shadow-xl transition motion-safe:hover:-translate-y-1">
                    <p class="font-mono-tag text-xs uppercase tracking-widest" style="color: var(--coffaci-violet);">04</p>
                    <h3 class="mt-3 font-display font-semibold text-lg text-coffaci-violet">
                        Diplomatie sportive
                    </h3>
                    <p class="mt-3 text-gray-600 text-sm leading-6">
                        Le sport comme vecteur de paix, de coopération et de rayonnement international.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision, valeurs, engagement --}}
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6">

            {{-- Vision --}}
            <div class="text-center">
                <span class="font-mono-tag text-coffaci-turquoise uppercase tracking-widest text-xs font-semibold">
                    Notre vision
                </span>
                <p class="mt-5 text-2xl md:text-3xl font-display font-semibold text-coffaci-violet leading-snug italic">
                    « Être la référence nationale et africaine de la promotion de la cohésion Armée-Nation
                    par le sport, en faisant du COFFACI un acteur majeur du vivre-ensemble, de la
                    citoyenneté et de la paix. »
                </p>
            </div>

            {{-- Valeurs — badges façon dossard --}}
            <div class="mt-16 text-center">
                <span class="font-mono-tag text-coffaci-turquoise uppercase tracking-widest text-xs font-semibold">
                    Nos valeurs
                </span>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    @foreach (['Patriotisme', 'Discipline', 'Civisme', 'Solidarité'] as $valeur)
                        <span class="dossard font-dossard text-sm uppercase tracking-wide px-5 py-2.5 rounded-lg text-coffaci-violet">
                            {{ $valeur }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Engagement --}}
            <div class="mt-16 text-center">
                <span class="font-mono-tag text-coffaci-turquoise uppercase tracking-widest text-xs font-semibold">
                    Notre engagement
                </span>
                <p class="mt-5 text-gray-600 leading-8 max-w-2xl mx-auto">
                    Le COFFACI s'engage à faire du sport un puissant levier de cohésion sociale, de
                    dialogue civilo-militaire et de promotion des valeurs républicaines. À travers
                    chacune de ses initiatives, il œuvre à renforcer la confiance entre les Forces
                    Armées et les populations, à encourager l'engagement citoyen et à contribuer au
                    rayonnement de la Côte d'Ivoire sur les plans national et international.
                </p>
            </div>
        </div>
    </section>

    {{-- Slogan officiel --}}
    <section class="py-24 relative overflow-hidden" style="background-color: var(--coffaci-ink);">
        <div class="ligne-arrivee absolute top-0 left-0 right-0"></div>
        <div class="max-w-3xl mx-auto px-6 text-center">
            <span class="font-mono-tag text-white/50 uppercase tracking-widest text-xs">Notre slogan</span>
            <h2 class="mt-5 text-3xl md:text-5xl font-display font-extrabold leading-tight">
                <span style="color: var(--coffaci-turquoise);">Une Nation,</span>
                <span class="text-white"> une Armée,</span>
                <span style="color: var(--coffaci-violet);"> un même élan.</span>
            </h2>
        </div>
    </section>
</div>