<div>
    <section class="bg-papier border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-14 md:py-16 text-center">
            <p class="font-mono-tag text-xs font-semibold tracking-widest text-accent uppercase anim-entree">Galerie</p>
            <h1 class="font-display font-extrabold text-3xl md:text-5xl text-primaire mt-3 anim-entree" style="--delai: 100ms">Les Foulées en images</h1>
            <p class="mt-4 text-gray-600 max-w-xl mx-auto anim-entree" style="--delai: 200ms">Revivez chaque édition des Foulées des Forces Armées de Côte d'Ivoire.</p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 py-10 md:py-14">
        @if ($annees->count() > 1)
            <nav aria-label="Filtrer par année" class="-mx-4 px-4 mb-8 flex gap-2 overflow-x-auto pb-1 [scrollbar-width:none]">
                <button type="button" wire:click="filtrer(null)" @class(['shrink-0 rounded-full px-5 py-2 text-sm font-semibold border transition', 'bg-primaire text-white border-primaire' => ! $annee, 'bg-white text-encre border-gray-200 hover:border-primaire' => $annee])>Toutes</button>
                @foreach ($annees as $a)
                    <button type="button" wire:click="filtrer({{ $a }})" @class(['shrink-0 rounded-full px-5 py-2 text-sm font-semibold border transition', 'bg-primaire text-white border-primaire' => $annee === $a, 'bg-white text-encre border-gray-200 hover:border-primaire' => $annee !== $a])>{{ $a }}</button>
                @endforeach
            </nav>
        @endif

        @if ($galeries->isEmpty())
            <p class="text-center text-gray-500 py-10">Aucun album disponible pour le moment.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" data-reveal-groupe wire:loading.class="opacity-60" wire:target="filtrer">
                @foreach ($galeries as $galerie)
                    @php $couverture = $galerie->imageCouverture(); @endphp
                    <a href="{{ route('galerie.show', $galerie) }}" wire:key="album-{{ $galerie->id }}" data-reveal
                       class="group relative block overflow-hidden rounded-3xl bg-encre aspect-[4/3] shadow-sm hover:shadow-xl transition">
                        @if ($couverture)
                            <img loading="lazy" decoding="async" src="{{ Storage::url($couverture) }}" alt=""
                                 class="absolute inset-0 w-full h-full object-cover opacity-90 transition duration-500 motion-safe:group-hover:scale-105">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-encre/90 via-encre/30 to-transparent"></div>
                        <div class="absolute top-4 left-4 right-4 flex justify-between gap-2">
                            @if ($galerie->edition?->annee)
                                <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-primaire">{{ $galerie->edition->annee }}</span>
                            @endif
                            <span class="ml-auto rounded-full bg-black/40 backdrop-blur px-3 py-1 text-xs font-semibold text-white">{{ $galerie->photos_count }} photo{{ $galerie->photos_count > 1 ? 's' : '' }}</span>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 p-5">
                            <h2 class="font-display font-bold text-xl text-white leading-snug">{{ $galerie->nom }}</h2>
                            @if ($galerie->description)
                                <p class="mt-1 text-sm text-white/80 line-clamp-2">{{ $galerie->description }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($galeries->count() < $total)
                <div class="text-center mt-10">
                    <button wire:click="voirPlus" wire:loading.attr="disabled"
                            class="inline-flex items-center gap-2 border-2 border-primaire text-primaire font-bold px-7 py-3 rounded-full hover:bg-primaire hover:text-white transition disabled:opacity-50">
                        <span wire:loading.remove wire:target="voirPlus">Voir plus d'albums</span>
                        <span wire:loading wire:target="voirPlus">Chargement…</span>
                    </button>
                </div>
            @endif
        @endif
    </div>
</div>
