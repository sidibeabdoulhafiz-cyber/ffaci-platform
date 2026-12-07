<x-layouts.site :seo="$seo">
    <div class="max-w-xl mx-auto px-4 py-16 md:py-24 text-center">
        <h1 class="font-display font-bold text-2xl md:text-3xl text-coffaci-violet">{{ $titre }}</h1>
        <p class="mt-4 text-gray-600 leading-relaxed">{{ $texte }}</p>

        @if ($abonne->exists && $abonne->estActif())
            <p class="mt-6 text-sm text-gray-500">
                Vous avez changé d'avis ?
                <a href="{{ route('newsletter.desinscrire', $abonne->token) }}" class="underline text-coffaci-violet">Se désinscrire</a>
            </p>
        @endif

        <a href="{{ route('accueil') }}"
           class="inline-block mt-8 bg-coffaci-violet text-white font-semibold px-6 py-3 rounded-md text-sm hover:bg-coffaci-violet-fonce transition">
            Retour à l'accueil
        </a>
    </div>
</x-layouts.site>
