{{-- Shown only to a signed-in administrator: opens the admin screen that edits
     what is on the current public page. --}}
@auth
    @php
        $route = request()->route();
        $nomRoute = $route?->getName();
        $textes = fn (string $ecran) => route('filament.admin.pages.textes-du-site', ['ecran' => $ecran]);
        $edition = \App\Models\Edition::courante();

        [$lien, $libelle] = match ($nomRoute) {
            'accueil' => [$textes('accueil'), 'Modifier cette page'],
            'a-propos' => [$textes('a_propos'), 'Modifier cette page'],
            'programme' => [$textes('programme'), 'Modifier cette page'],
            'contact' => [route('filament.admin.resources.messages.index'), 'Voir les messages'],
            'inscription' => $edition
                ? [route('filament.admin.resources.editions.edit', $edition), "Modifier l'édition"]
                : [route('filament.admin.resources.editions.index'), 'Gérer les éditions'],
            'actualites' => [route('filament.admin.resources.actualites.index'), 'Gérer les actualités'],
            'actualites.show' => ($article = \App\Models\Actualite::where('slug', $route->parameter('slug'))->first())
                ? [route('filament.admin.resources.actualites.edit', $article), 'Modifier cet article']
                : [route('filament.admin.resources.actualites.index'), 'Gérer les actualités'],
            'galerie' => [route('filament.admin.resources.galeries.index'), 'Gérer la galerie'],
            'galerie.show' => ($album = $route->parameter('galerie')) instanceof \App\Models\Galerie
                ? [route('filament.admin.resources.galeries.edit', $album), 'Modifier cet album']
                : [route('filament.admin.resources.galeries.index'), 'Gérer la galerie'],
            'legal' => [route('filament.admin.resources.pages-legales.index'), 'Modifier cette page'],
            default => [route('filament.admin.pages.dashboard'), 'Administration'],
        };
    @endphp
    <a href="{{ $lien }}"
       class="fixed bottom-4 left-4 z-60 inline-flex items-center gap-2 rounded-full bg-encre px-4 py-2.5 text-sm font-semibold text-white shadow-xl ring-1 ring-white/10 transition hover:bg-primaire print:hidden">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
        {{ $libelle }}
    </a>
@endauth
