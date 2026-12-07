<div class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <span class="font-mono-tag text-xs tracking-widest text-coffaci-turquoise uppercase">
            COFFACI
        </span>
        <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet mt-2">
            Galerie
        </h1>
    </div>

    @if ($galeries->isEmpty())
        <p class="text-center text-gray-500 py-10">Aucune galerie disponible pour le moment.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($galeries as $galerie)
                <a href="{{ route('galerie.show', $galerie) }}"
                   class="group block bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition">
                    <div class="relative h-48 overflow-hidden">
                        @if ($galerie->couverture)
                            <img loading="lazy" decoding="async" src="{{ Storage::url($galerie->couverture) }}" alt="{{ $galerie->nom }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full bg-coffaci-violet/5 flex items-center justify-center">
                                <span class="text-coffaci-violet/30 font-display font-bold text-sm">COFFACI</span>
                            </div>
                        @endif
                        @if ($galerie->edition)
                            <span class="absolute top-3 left-3 font-mono-tag text-xs bg-white/90 text-coffaci-violet px-2 py-1 rounded">
                                {{ $galerie->edition->annee }}
                            </span>
                        @endif
                    </div>
                    <div class="p-5">
                        <h2 class="font-display font-semibold text-lg text-coffaci-violet leading-snug mb-1">
                            {{ $galerie->nom }}
                        </h2>
                        @if ($galerie->description)
                            <p class="text-sm text-gray-500 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit($galerie->description, 90) }}
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if ($galeries->count() < $total)
            <div class="text-center mt-10">
                <button wire:click="voirPlus"
                        wire:loading.attr="disabled"
                        class="inline-block border border-coffaci-violet text-coffaci-violet font-medium px-6 py-2.5 rounded-md text-sm hover:bg-coffaci-violet hover:text-white transition disabled:opacity-50">
                    <span wire:loading.remove wire:target="voirPlus">Voir plus</span>
                    <span wire:loading wire:target="voirPlus">Chargement...</span>
                </button>
            </div>
        @endif
    @endif
</div>