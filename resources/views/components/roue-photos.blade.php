@props(['photos' => []])

{{--
    A photo wheel: one large round photo in the middle, the other photos as
    small circles on a ring around it. The ring turns with the mouse wheel,
    a swipe, the arrow keys, a click on a small photo, or on its own every
    few seconds (never for "reduced motion" users).
--}}
@php $photos = array_values($photos); $n = count($photos); @endphp
<div wire:ignore {{ $attributes->class('relative mx-auto w-full max-w-md aspect-square select-none outline-none') }}
    x-data="rouePhotos({{ $n }})"
    @if ($n > 1)
        tabindex="0" role="region" aria-roledescription="carrousel" aria-label="Photos des éditions passées, tournez la molette ou balayez pour les faire défiler"
        @wheel="molette($event)" @touchstart.passive="debutBalayage($event)" @touchend.passive="finBalayage($event)"
        @keydown.right.prevent="suivante()" @keydown.left.prevent="precedente()"
        @mouseenter="survol = true" @mouseleave="survol = false"
    @endif
    style="touch-action: pan-y">

    {{-- Large photo --}}
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[60%] aspect-square rounded-full overflow-hidden shadow-2xl bg-primaire/10">
        @foreach ($photos as $k => $photo)
            <img src="{{ Storage::url($photo) }}" @if ($k > 0) loading="lazy" @endif decoding="async" alt=""
                 class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
                 :class="i === {{ $k }} ? 'opacity-100' : 'opacity-0'">
        @endforeach
    </div>

    @if ($n > 1)
        {{-- Ring of small photos --}}
        <div class="absolute inset-0 transition-transform duration-700 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none"
             :style="`transform: rotate(${angle}deg)`">
            @foreach ($photos as $k => $photo)
                @php $a = deg2rad($k * 360 / $n); @endphp
                <button type="button" tabindex="-1" @click="aller({{ $k }})" aria-label="Photo {{ $k + 1 }}"
                        class="absolute w-[19%] aspect-square -translate-x-1/2 -translate-y-1/2 rounded-full overflow-hidden ring-4 shadow-lg transition-[box-shadow,scale] duration-500"
                        style="left: {{ round(50 + 42 * sin($a), 3) }}%; top: {{ round(50 - 42 * cos($a), 3) }}%"
                        :class="i === {{ $k }} ? 'ring-accent scale-110' : 'ring-white'">
                    <img src="{{ Storage::url($photo) }}" loading="lazy" decoding="async" alt=""
                         class="w-full h-full object-cover transition-transform duration-700 motion-reduce:transition-none"
                         :style="`transform: rotate(${-angle}deg)`">
                </button>
            @endforeach
        </div>
    @endif
</div>
