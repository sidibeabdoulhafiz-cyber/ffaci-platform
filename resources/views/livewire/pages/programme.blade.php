<div class="max-w-4xl mx-auto px-4 py-16">

    <div class="text-center mb-12">
        <span class="font-mono-tag text-xs tracking-widest text-coffaci-turquoise uppercase">
            FFACI
        </span>
        <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet mt-2">
            Programme de l'événement
        </h1>
    </div>

    {{-- Infos clés --}}
    <div class="grid sm:grid-cols-3 gap-4 mb-10">
        <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm">
            <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">Date</p>
            <p class="font-display font-semibold text-lg text-coffaci-violet">
                {{ \Carbon\Carbon::parse($this->edition->date_debut)->translatedFormat('d F Y') }}
            </p>
            @if ($this->edition->horaires)
                <p class="text-sm text-gray-500 mt-1">à partir de {{ $this->edition->horaires }}</p>
            @endif
        </div>

        <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm">
            <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">Lieu</p>
            <p class="font-display font-semibold text-lg text-coffaci-violet">
                {{ $this->edition->lieu ?? 'À confirmer' }}
            </p>
        </div>

        <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm">
            <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">Parcours</p>
            <p class="font-display font-semibold text-lg text-coffaci-violet">
                {{ $this->edition->parcours->count() }}
                parcours{{ $this->edition->parcours->count() > 1 ? '' : '' }}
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

            <div class="grid sm:grid-cols-2 gap-5">
                @foreach ($this->edition->parcours->where('actif', true)->sortBy('ordre') as $index => $parcours)
                    <div
                        class="group relative border border-gray-200 rounded-xl p-6 bg-white hover:border-coffaci-turquoise hover:shadow-md transition">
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

</div>
