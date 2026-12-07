<x-layouts.site :seo="$seo">
    <article class="max-w-3xl mx-auto px-4 py-12 md:py-20">
        <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet leading-tight">{{ $titre }}</h1>
        @if ($majLe)
            <p class="mt-2 text-sm text-gray-500">Mise à jour le {{ $majLe->translatedFormat('d F Y') }}</p>
        @endif

        <div class="legal mt-8 text-gray-700 leading-relaxed">
            @if ($contenu)
                {!! $contenu !!}
            @else
                @include('pages.legal.'.$page, ['site' => $site])
            @endif
        </div>
    </article>
</x-layouts.site>
