@props(['parcours', 'inscription' => false, 'vedette' => false])

{{-- One course, laid out like a pricing card: name, the distance as the big figure,
     who it is for, then a short description and the button.
     "vedette" = highlighted card (solid colour). Works with Parcours and ParcoursModele. --}}
@php
    $km = \App\Models\ParcoursModele::kilometres($parcours->distance);
    $enKm = $km !== null && is_numeric(str_replace(',', '.', trim((string) $parcours->distance)));
@endphp
<article {{ $attributes->class([
    'relative flex flex-col rounded-[1.75rem] p-7 transition duration-300 motion-safe:hover:-translate-y-1',
    'bg-primaire text-white shadow-2xl shadow-primaire/30 lg:-my-3 lg:py-10' => $vedette,
    'bg-white text-encre ring-1 ring-gray-200 shadow-sm hover:shadow-xl' => ! $vedette,
]) }} data-reveal>
    <h3 @class(['font-display font-bold text-lg', 'text-white/90' => $vedette, 'text-gray-700' => ! $vedette])>{{ $parcours->nom }}</h3>

    <p class="mt-5 flex items-baseline gap-1.5 font-display font-extrabold tracking-tight leading-none">
        @if ($enKm)
            <span class="text-6xl">{{ $km }}</span>
            <span @class(['text-2xl', 'text-white/70' => $vedette, 'text-gray-400' => ! $vedette])>km</span>
        @else
            <span class="text-4xl">{{ $parcours->distanceAffichee() }}</span>
        @endif
    </p>

    @if ($public = $parcours->publicAffiche())
        <p @class(['mt-5 rounded-2xl px-4 py-3 text-sm font-semibold leading-snug', 'bg-white/15 text-white' => $vedette, 'bg-papier text-primaire' => ! $vedette])>
            {{ $public }}
        </p>
    @endif

    @if ($description = $parcours->descriptionAffichee())
        <p @class(['mt-5 text-sm leading-6 flex-1', 'text-white/85' => $vedette, 'text-gray-600' => ! $vedette])>{{ $description }}</p>
    @else
        <div class="flex-1"></div>
    @endif

    @if ($inscription)
        <a href="{{ route('inscription') }}" @class([
            'mt-7 inline-flex items-center justify-center rounded-full px-6 py-3.5 text-sm font-bold transition',
            'bg-white text-primaire hover:bg-accent hover:text-encre' => $vedette,
            'bg-encre text-white hover:bg-primaire' => ! $vedette,
        ])>Je m'inscris</a>
    @endif
</article>
