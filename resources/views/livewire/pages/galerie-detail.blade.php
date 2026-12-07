<div class="max-w-6xl mx-auto px-4 py-16">
    <a href="{{ route('galerie') }}" class="text-sm text-coffaci-turquoise hover:text-coffaci-violet transition">
        ← Retour à la galerie
    </a>

    <div class="mt-6 mb-10">
        <h1 class="font-display font-bold text-3xl text-coffaci-violet leading-tight">
            {{ $galerie->nom }}
        </h1>
        @if ($galerie->description)
            <p class="text-gray-500 mt-2 max-w-2xl">{{ $galerie->description }}</p>
        @endif
    </div>

    @if ($galerie->photos->isEmpty())
        <p class="text-center text-gray-500 py-10">Aucune photo dans cette galerie pour le moment.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($galerie->photos->sortBy('ordre') as $photo)
                <div class="group relative rounded-lg overflow-hidden border border-gray-200">
                    <img loading="lazy" decoding="async" src="{{ Storage::url($photo->image) }}"
                         alt="{{ $photo->legende ?? $galerie->nom }}"
                         class="w-full h-56 object-cover group-hover:scale-105 transition duration-300">

                    @if ($photo->legende)
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent px-3 py-2">
                            <p class="text-white text-xs leading-snug">{{ $photo->legende }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>