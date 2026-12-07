@props(['photos' => [], 'delai' => 0, 'intervalle' => 6000, 'eager' => false])

{{--
    A stack of photos that cross-fade on their own. Only the first image loads
    with the page; the others load once the page has finished loading, so the
    slider never slows the page down. No movement for "reduced motion" users.
    wire:ignore keeps it untouched when a Livewire form re-renders around it.
--}}
@php $photos = array_values($photos); @endphp
<div wire:ignore {{ $attributes->class('relative overflow-hidden bg-primaire/10') }}
    x-data="{
        i: 0, n: {{ count($photos) }},
        init() {
            if (this.n < 2) return;
            const charger = () => setTimeout(() => this.$el.querySelectorAll('img[data-src]').forEach(img => { img.src = img.dataset.src; img.removeAttribute('data-src'); }), 800);
            document.readyState === 'complete' ? charger() : window.addEventListener('load', charger, { once: true });
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            setTimeout(() => setInterval(() => { if (! document.hidden) this.i = (this.i + 1) % this.n }, {{ (int) $intervalle }}), {{ (int) $delai }});
        }
    }">
    @foreach ($photos as $n => $photo)
        <img
            @if ($n === 0) src="{{ Storage::url($photo) }}" @if (! $eager) loading="lazy" @endif
            @else data-src="{{ Storage::url($photo) }}" @endif
            decoding="async" alt=""
            class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000"
            :class="i === {{ $n }} ? 'opacity-100' : 'opacity-0'"
            @if ($n > 0) x-cloak @endif>
    @endforeach
</div>
