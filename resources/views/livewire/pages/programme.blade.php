<div class="max-w-4xl mx-auto px-4 py-12 md:py-16">
    @if (! $this->edition)
        <div class="text-center">
            <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet">Programme des Foulées des Forces Armées de Côte d'Ivoire</h1>
            <p class="mt-4 text-gray-600">Le programme de la prochaine édition sera publié ici très bientôt.</p>
            <x-groupe-whatsapp class="mt-8 text-left" />
        </div>
    @else
    <div class="text-center mb-12">
        <span class="font-mono-tag text-xs tracking-widest text-coffaci-turquoise uppercase anim-entree">
            {{ $this->edition->nom }} édition · {{ $this->edition->annee }}
        </span>
        <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet mt-2 leading-tight anim-entree" style="--delai: 100ms">
            Programme des Foulées des Forces Armées de Côte d'Ivoire
        </h1>
        @if ($this->edition->theme)
            <p class="mt-3 text-gray-600 italic anim-entree" style="--delai: 200ms">« {{ $this->edition->theme }} »</p>
        @endif
    </div>

    {{-- Infos clés --}}
    <div class="grid sm:grid-cols-3 gap-4 mb-10" data-reveal-groupe>
        <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm" data-reveal>
            <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">Date</p>
            <p class="font-display font-semibold text-lg text-coffaci-violet">
                {{ \Carbon\Carbon::parse($this->edition->date_debut)->translatedFormat('d F Y') }}
            </p>
            @if ($this->edition->horaires)
                <p class="text-sm text-gray-500 mt-1">à partir de {{ $this->edition->horaires }}</p>
            @endif
        </div>

        <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm" data-reveal>
            <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">Lieu</p>
            <p class="font-display font-semibold text-lg text-coffaci-violet">
                {{ $this->edition->lieu ?? 'À confirmer' }}
            </p>
        </div>

        <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm" data-reveal>
            <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">Parcours</p>
            <p class="font-display font-semibold text-lg text-coffaci-violet">
                {{ $this->edition->parcours->where('actif', true)->count() }} parcours
            </p>
        </div>
    </div>

    {{-- Liste des parcours --}}
    @if ($this->edition->parcours->isNotEmpty())
        <div>
            <div class="text-center mb-8">
                <span class="font-mono-tag text-xs uppercase tracking-widest text-coffaci-turquoise">
                    Choisissez votre défi
                </span>
                <h2 class="font-display font-bold text-2xl text-coffaci-violet mt-2">
                    Les parcours
                </h2>
            </div>

            <div class="grid sm:grid-cols-2 gap-5" data-reveal-groupe>
                @foreach ($this->edition->parcours->where('actif', true)->sortBy('ordre') as $index => $parcours)
                    <div
                        data-reveal class="group relative border border-gray-200 rounded-xl p-6 bg-white hover:border-coffaci-turquoise hover:shadow-md transition">
                        <div class="flex gap-5">
                            <div
                                class="w-10 h-10 rounded-full bg-coffaci-turquoise/10 text-coffaci-turquoise flex items-center justify-center font-display font-bold text-sm mb-4 group-hover:bg-coffaci-turquoise group-hover:text-white transition">
                                {{ $index + 1 }}
                            </div>

                            <h3 class="font-display font-semibold text-lg text-coffaci-violet mb-2 leading-snug">
                                {{ $parcours->nom }}
                            </h3>
                        </div>


                        @if ($parcours->description)
                            <p class="text-sm text-gray-500 leading-relaxed">
                                {{ $parcours->description }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-12 rounded-2xl bg-coffaci-violet text-white p-6 md:p-8 text-center" data-reveal>
        @if ($this->inscriptionsOuvertes)
            <p class="font-display font-bold text-xl">Prêt(e) à prendre le départ ?</p>
            <a href="{{ route('inscription') }}" class="inline-block mt-4 bg-coffaci-turquoise text-coffaci-ink font-bold px-8 py-3 rounded-full transition motion-safe:hover:-translate-y-0.5 hover:bg-white">Je m'inscris</a>
        @else
            <p class="font-display font-bold text-xl">Inscriptions fermées pour le moment</p>
            <p class="mt-2 text-white/80 text-sm">Soyez prévenu(e) dès leur ouverture.</p>
            <a href="{{ route('inscription') }}" class="inline-block mt-4 bg-white text-coffaci-violet font-bold px-8 py-3 rounded-full transition hover:bg-coffaci-turquoise hover:text-coffaci-ink">M'avertir</a>
        @endif
    </div>

    <div class="mt-8 flex flex-col items-center gap-3">
        <p class="text-sm font-medium text-gray-600">Partager le programme</p>
        <x-partage :url="route('programme')" titre="Programme des Foulées des Forces Armées de Côte d'Ivoire" class="justify-center" />
    </div>
    @endif
</div>
