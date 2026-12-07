<div class="max-w-3xl mx-auto px-4 py-16">
    <a href="{{ route('actualites') }}" class="text-sm text-coffaci-turquoise hover:text-coffaci-violet transition">
        ← Retour aux actualités
    </a>

    <p class="font-mono-tag text-xs text-gray-400 uppercase mt-6 mb-2">
        {{ $actualite->published_at->translatedFormat('d F Y') }}
    </p>

    <h1 class="font-display font-bold text-3xl text-coffaci-violet mb-6 leading-tight">
        {{ $actualite->titre }}
    </h1>

    @if ($actualite->image)
        <img fetchpriority="high" src="{{ Storage::url($actualite->image) }}" alt="{{ $actualite->titre }}" class="w-full rounded-lg mb-8">
    @endif

  <div class="prose max-w-none text-gray-700 leading-relaxed">
    {!! $actualite->contenu !!}
</div>
</div>