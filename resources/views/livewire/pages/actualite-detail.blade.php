<div>
    <article class="max-w-3xl mx-auto px-4 pt-6 pb-10 md:py-14">
        <nav aria-label="Fil d'Ariane" class="text-sm text-gray-500">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('accueil') }}" class="hover:text-primaire transition">Accueil</a></li>
                <li aria-hidden="true">›</li>
                <li><a href="{{ route('actualites') }}" class="hover:text-primaire transition">Actualités</a></li>
            </ol>
        </nav>

        <h1 class="font-display font-extrabold text-[1.6rem] md:text-4xl text-encre mt-4 leading-tight anim-entree">
            {{ $actualite->titre }}
        </h1>

        @if ($actualite->resume)
            <p class="mt-3 md:mt-4 text-base md:text-lg text-gray-600 leading-relaxed anim-entree" style="--delai: 100ms">{{ $actualite->resume }}</p>
        @endif

        @if ($actualite->image)
            <figure class="mt-6 -mx-4 sm:mx-0">
                <img fetchpriority="high" src="{{ Storage::url($actualite->image) }}" alt="{{ $actualite->titre }}" data-agrandir
                     class="w-full max-h-[75vh] object-contain bg-papier sm:rounded-2xl cursor-zoom-in">
                <figcaption class="px-4 sm:px-0 mt-2 text-xs text-gray-400">Touchez la photo pour l'agrandir</figcaption>
            </figure>
        @endif

        <div class="mt-5 pb-5 border-b border-gray-200 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between anim-entree" style="--delai: 150ms">
            <x-meta-actualite :actualite="$actualite" complet />
            <x-partage :url="route('actualites.show', $actualite->slug)" :titre="$actualite->titre" />
        </div>

        <div class="legal article-contenu max-w-none text-gray-700 leading-relaxed mt-6 md:mt-8 [&_img]:rounded-xl [&_img]:cursor-zoom-in">
            {!! $actualite->contenu !!}
        </div>

        <div class="mt-12 rounded-2xl bg-papier border border-gray-200 p-6">
            <p class="font-display font-bold text-lg text-primaire">Cet article vous a plu ? Partagez-le</p>
            <x-partage class="mt-3" :url="route('actualites.show', $actualite->slug)" :titre="$actualite->titre" />
        </div>

        <x-page-facebook class="mt-6" />
        <x-suivez-nous class="mt-6" />
    </article>

    @if ($this->autres->isNotEmpty())
        <section class="bg-papier border-t border-gray-200 py-16">
            <div class="max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="Actualités" titre="À lire aussi" />
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-groupe>
                    @foreach ($this->autres as $autre)
                        <a href="{{ route('actualites.show', $autre->slug) }}" data-reveal class="group block bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition motion-safe:hover:-translate-y-1">
                            @if ($autre->image)
                                <div class="overflow-hidden h-40">
                                    <img loading="lazy" decoding="async" src="{{ Storage::url($autre->image) }}" alt="" class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-105">
                                </div>
                            @endif
                            <div class="p-5">
                                <x-meta-actualite :actualite="$autre" class="text-xs" />
                                <h3 class="mt-2 font-display font-semibold text-lg text-primaire leading-snug group-hover:text-accent transition">{{ $autre->titre }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
