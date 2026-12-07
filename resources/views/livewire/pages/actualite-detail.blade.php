<article class="max-w-3xl mx-auto px-4 py-12 md:py-16">
    <a href="{{ route('actualites') }}" class="text-sm text-coffaci-turquoise hover:text-coffaci-violet transition">
        ← Retour aux actualités
    </a>

    <p class="font-mono-tag text-xs text-gray-400 uppercase mt-6 mb-2">
        <time datetime="{{ $actualite->published_at->toDateString() }}">{{ $actualite->published_at->translatedFormat('d F Y') }}</time>
    </p>

    <h1 class="font-display font-bold text-3xl text-coffaci-violet mb-6 leading-tight">
        {{ $actualite->titre }}
    </h1>

    @if ($actualite->image)
        <img fetchpriority="high" src="{{ Storage::url($actualite->image) }}" alt="{{ $actualite->titre }}" class="w-full rounded-lg mb-8">
    @endif

  <div class="legal max-w-none text-gray-700 leading-relaxed">
    {!! $actualite->contenu !!}
</div>

    <div class="mt-12 pt-8 border-t border-gray-200">
        <p class="text-sm font-medium text-gray-600 mb-3">Partager cet article</p>
        <x-partage :url="route('actualites.show', $actualite->slug)" :titre="$actualite->titre" />
    </div>

    <x-groupe-whatsapp class="mt-8" />
</article>