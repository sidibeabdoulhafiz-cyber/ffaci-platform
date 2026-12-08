<div>
    <section class="bg-white">
        <div class="max-w-6xl mx-auto px-4 pt-6 pb-2 md:pt-14 md:pb-4">
            <p class="font-mono-tag text-[11px] md:text-xs font-semibold tracking-widest text-accent uppercase">Le journal des Foulées</p>
            <h1 class="font-display font-extrabold text-2xl md:text-4xl text-encre mt-1.5 tracking-tight">Actualités</h1>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 pt-4 pb-14 md:pt-8 md:pb-20">
        @if (! $une)
            <p class="text-center text-gray-500 py-16">Aucune actualité publiée pour le moment.</p>
        @else
            {{-- Featured article: the photo is shown whole, the text below it. --}}
            <a href="{{ route('actualites.show', $une->slug) }}" class="group block md:grid md:grid-cols-[1.35fr_1fr] md:gap-8 md:items-center">
                @if ($une->image)
                    <div class="-mx-4 sm:mx-0 overflow-hidden sm:rounded-2xl bg-papier aspect-[16/10]">
                        <img fetchpriority="high" src="{{ Storage::url($une->image) }}" alt="" class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-[1.03]">
                    </div>
                @endif
                <div class="pt-4 md:pt-0">
                    <span class="inline-block font-mono-tag text-[10px] md:text-xs font-semibold uppercase tracking-widest text-white bg-accent rounded-full px-2.5 py-1">À la une</span>
                    <h2 class="mt-3 font-display font-extrabold text-xl md:text-3xl text-encre leading-snug group-hover:text-primaire transition">{{ $une->titre }}</h2>
                    @if ($une->resume)
                        <p class="mt-2 text-sm md:text-base text-gray-600 leading-relaxed line-clamp-3">{{ $une->resume }}</p>
                    @endif
                    <x-meta-actualite :actualite="$une" class="mt-3 !text-xs md:!text-sm" />
                </div>
            </a>

            @if ($actualites->isNotEmpty())
                <div class="mt-10 md:mt-14 flex items-center gap-4">
                    <h2 class="font-display font-bold text-lg md:text-xl text-encre">Dernières actualités</h2>
                    <span class="flex-1 h-px bg-gray-200"></span>
                </div>

                {{-- Mobile: compact rows. From the tablet up: cards. --}}
                <div class="mt-3 md:mt-6 divide-y divide-gray-100 sm:divide-y-0 sm:grid sm:grid-cols-2 lg:grid-cols-3 sm:gap-6">
                    @foreach ($actualites as $actualite)
                        <a wire:key="actu-{{ $actualite->id }}" href="{{ route('actualites.show', $actualite->slug) }}"
                           class="group flex gap-3.5 py-3.5 sm:py-0 sm:flex-col sm:gap-0 sm:rounded-2xl sm:overflow-hidden sm:bg-white sm:ring-1 sm:ring-gray-200 sm:hover:shadow-lg transition">
                            <div class="shrink-0 w-28 h-20 sm:w-full sm:h-auto sm:aspect-[16/10] rounded-xl sm:rounded-none overflow-hidden bg-papier">
                                @if ($actualite->image)
                                    <img loading="lazy" decoding="async" src="{{ Storage::url($actualite->image) }}" alt="" class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-105">
                                @endif
                            </div>
                            <div class="min-w-0 sm:p-4">
                                <time class="font-mono-tag text-[10px] sm:text-xs text-gray-500 uppercase" datetime="{{ $actualite->published_at?->toIso8601String() }}">{{ $actualite->published_at?->translatedFormat('j F Y') }}</time>
                                <h3 class="mt-1 font-display font-semibold text-[15px] sm:text-base text-encre leading-snug line-clamp-3 group-hover:text-primaire transition">{{ $actualite->titre }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($encore)
                    <div class="mt-8 text-center">
                        <button type="button" wire:click="voirPlus" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-2 rounded-full ring-1 ring-gray-300 px-6 py-2.5 text-sm font-semibold text-encre hover:bg-papier transition disabled:opacity-50">
                            <span wire:loading.remove wire:target="voirPlus">Voir plus d'actualités</span>
                            <span wire:loading wire:target="voirPlus">Chargement…</span>
                        </button>
                    </div>
                @endif
            @endif
        @endif
    </div>
</div>
