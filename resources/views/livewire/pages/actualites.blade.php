<div>
    <section class="bg-papier border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-14 md:py-16 text-center">
            <p class="font-mono-tag text-xs font-semibold tracking-widest text-accent uppercase anim-entree">Le journal des Foulées</p>
            <h1 class="font-display font-extrabold text-3xl md:text-5xl text-primaire mt-3 anim-entree" style="--delai: 100ms">Actualités</h1>
            <p class="mt-4 text-gray-600 max-w-xl mx-auto anim-entree" style="--delai: 200ms">Annonces, préparatifs et temps forts des Foulées des Forces Armées de Côte d'Ivoire.</p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 py-12 md:py-16">
        @if ($actualites->isEmpty())
            <p class="text-center text-gray-500 py-10">Aucune actualité publiée pour le moment.</p>
        @else
            @php
                $une = $actualites->onFirstPage() ? $actualites->first() : null;
                $suite = $une ? $actualites->slice(1) : $actualites;
            @endphp

            @if ($une)
                <a href="{{ route('actualites.show', $une->slug) }}" class="group grid md:grid-cols-2 gap-0 bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition mb-10" data-reveal>
                    @if ($une->image)
                        <div class="overflow-hidden h-56 md:h-full min-h-[16rem]">
                            <img fetchpriority="high" src="{{ Storage::url($une->image) }}" alt="" class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-105">
                        </div>
                    @endif
                    <div class="p-6 md:p-10 flex flex-col justify-center {{ $une->image ? '' : 'md:col-span-2' }}">
                        <span class="self-start font-mono-tag text-xs font-semibold uppercase tracking-widest text-white bg-accent rounded-full px-3 py-1">À la une</span>
                        <h2 class="mt-4 font-display font-extrabold text-2xl md:text-3xl text-primaire leading-tight group-hover:text-accent transition">{{ $une->titre }}</h2>
                        @if ($une->resume)
                            <p class="mt-3 text-gray-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($une->resume, 220) }}</p>
                        @endif
                        <x-meta-actualite :actualite="$une" class="mt-5" />
                    </div>
                </a>
            @endif

            @if ($suite->isNotEmpty())
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10" data-reveal-groupe>
                    @foreach ($suite as $actualite)
                        <a href="{{ route('actualites.show', $actualite->slug) }}" data-reveal
                           class="group flex flex-col bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition motion-safe:hover:-translate-y-1">
                            @if ($actualite->image)
                                <div class="overflow-hidden h-44">
                                    <img loading="lazy" decoding="async" src="{{ Storage::url($actualite->image) }}" alt="" class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-105">
                                </div>
                            @endif
                            <div class="p-5 flex-1 flex flex-col">
                                <x-meta-actualite :actualite="$actualite" class="text-xs" />
                                <h2 class="mt-2 font-display font-semibold text-lg text-primaire leading-snug group-hover:text-accent transition">{{ $actualite->titre }}</h2>
                                @if ($actualite->resume)
                                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($actualite->resume, 110) }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            {{ $actualites->links() }}
        @endif
    </div>
</div>
