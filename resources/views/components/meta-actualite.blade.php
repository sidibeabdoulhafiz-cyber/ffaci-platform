@props(['actualite', 'complet' => false])

{{-- Publication date and time, reading time, update and view count. --}}
<p {{ $attributes->class('flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500') }}>
    <span class="inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/></svg>
        <time datetime="{{ $actualite->published_at?->toIso8601String() }}">
            {{ $actualite->published_at?->translatedFormat('j F Y') }}@if ($complet) à {{ $actualite->published_at?->format('H\hi') }}@endif
        </time>
    </span>
    <span class="inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
        {{ $actualite->tempsLecture() }} min de lecture
    </span>
    @if ($complet && $actualite->vues >= \App\Models\Actualite::VUES_MIN_AFFICHEES)
        <span class="inline-flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            {{ number_format($actualite->vues, 0, ',', ' ') }} lectures
        </span>
    @endif
    @if ($complet && $actualite->estMiseAJour())
        <span class="italic">Mis à jour le {{ $actualite->updated_at->translatedFormat('j F Y à H\hi') }}</span>
    @endif
</p>
