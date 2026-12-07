<div class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <span class="font-mono-tag text-xs tracking-widest text-coffaci-turquoise uppercase">
            COFFACI
        </span>
        <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet mt-2">
            Actualités
        </h1>
    </div>

    @if ($actualites->isEmpty())
        <p class="text-center text-gray-500 py-10">Aucune actualité publiée pour le moment.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @foreach ($actualites as $actualite)
                <a href="{{ route('actualites.show', $actualite->slug) }}"
                   class="block bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition">
                    @if ($actualite->image)
                        <img loading="lazy" decoding="async" src="{{ Storage::url($actualite->image) }}" alt="{{ $actualite->titre }}" class="w-full h-44 object-cover">
                    @endif
                    <div class="p-5">
                        <p class="font-mono-tag text-xs text-gray-400 uppercase mb-2">
                            {{ $actualite->published_at->translatedFormat('d F Y') }}
                        </p>
                        <h2 class="font-display font-semibold text-lg text-coffaci-violet leading-snug mb-2">
                            {{ $actualite->titre }}
                        </h2>
                        @if ($actualite->resume)
                            <p class="text-sm text-gray-500 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit($actualite->resume, 100) }}
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        {{ $actualites->links() }}
    @endif
</div>