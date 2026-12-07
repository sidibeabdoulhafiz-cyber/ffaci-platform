@props(['parcours', 'inscription' => false])

{{-- One course: distance badge, name, who it is for, description. Works with Parcours and ParcoursModele. --}}
<article {{ $attributes->class('group relative flex flex-col bg-white rounded-2xl border border-gray-200 p-6 transition hover:shadow-lg motion-safe:hover:-translate-y-1') }} data-reveal>
    <p class="font-display font-extrabold text-4xl text-primaire leading-none">{{ $parcours->distanceAffichee() }}</p>
    <h3 class="mt-3 font-display font-bold text-lg text-encre">{{ $parcours->nom }}</h3>

    @if ($public = $parcours->publicAffiche())
        <p class="mt-3 inline-flex items-start gap-2 text-sm font-semibold text-primaire bg-primaire/5 rounded-lg px-3 py-2">
            <svg class="w-4 h-4 mt-0.5 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.4-1.8M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.8M7 20H2v-2a3 3 0 0 1 5.4-1.8M7 20v-2c0-.7.1-1.3.4-1.8m0 0a5 5 0 0 1 9.2 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
            <span><span class="sr-only">Pour qui : </span>{{ $public }}</span>
        </p>
    @endif

    @if ($description = $parcours->descriptionAffichee())
        <p class="mt-3 text-sm text-gray-600 leading-6 flex-1">{{ $description }}</p>
    @endif

    @if ($inscription)
        <a href="{{ route('inscription') }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-primaire transition">
            Je m'inscris à ce parcours <span aria-hidden="true">→</span>
        </a>
    @endif
</article>
