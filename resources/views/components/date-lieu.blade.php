@props(['date' => null, 'lieu' => null])

{{-- Date and place side by side with icons (no dash between them). --}}
<span {{ $attributes->class('inline-flex flex-wrap items-center gap-x-5 gap-y-2') }}>
    @if ($date)
        <span class="inline-flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/></svg>
            <time datetime="{{ \Carbon\Carbon::parse($date)->toDateString() }}">{{ \Carbon\Carbon::parse($date)->translatedFormat('j F Y') }}</time>
        </span>
    @endif
    @if ($lieu)
        <span class="inline-flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
            {{ $lieu }}
        </span>
    @endif
</span>
