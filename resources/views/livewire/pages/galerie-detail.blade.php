@php
    $photos = $galerie->photos->values();
    $diapos = $photos->map(fn ($p) => ['src' => $p->url(), 'legende' => $p->legende])->all();
@endphp
<div x-data="{
        photos: @js($diapos), ouvert: false, i: 0, debutX: null,
        ouvrir(n) { this.i = n; this.ouvert = true; document.documentElement.style.overflow = 'hidden'; this.$nextTick(() => this.$refs.fermer.focus()); },
        fermer() { this.ouvert = false; document.documentElement.style.overflow = ''; },
        suivant() { this.i = (this.i + 1) % this.photos.length },
        precedent() { this.i = (this.i - 1 + this.photos.length) % this.photos.length },
        toucher(e) { this.debutX = e.touches[0].clientX },
        relacher(e) {
            if (this.debutX === null) return;
            const dx = e.changedTouches[0].clientX - this.debutX;
            if (Math.abs(dx) > 50) dx < 0 ? this.suivant() : this.precedent();
            this.debutX = null;
        },
    }"
    @keydown.escape.window="ouvert && fermer()"
    @keydown.arrow-right.window="ouvert && suivant()"
    @keydown.arrow-left.window="ouvert && precedent()">

    <section class="bg-papier border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-10 md:py-14">
            <nav aria-label="Fil d'Ariane" class="text-sm text-gray-500">
                <a href="{{ route('galerie') }}" class="hover:text-primaire transition">Galerie</a>
                <span aria-hidden="true" class="mx-1">›</span>
                @if ($galerie->edition?->annee) <span>{{ $galerie->edition->annee }}</span> @endif
            </nav>
            <h1 class="mt-4 font-display font-extrabold text-3xl md:text-5xl text-primaire leading-tight">{{ $galerie->nom }}</h1>
            @if ($galerie->description)
                <p class="mt-3 text-gray-600 max-w-2xl text-lg">{{ $galerie->description }}</p>
            @endif
            <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3">
                <span class="text-sm font-semibold text-gray-600">{{ $photos->count() }} photo{{ $photos->count() > 1 ? 's' : '' }}</span>
                <x-partage :url="route('galerie.show', $galerie)" :titre="'Photos : '.$galerie->nom" />
            </div>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-2 sm:px-4 py-6 md:py-10">
        @if ($photos->isEmpty())
            <p class="text-center text-gray-500 py-10">Aucune photo dans cet album pour le moment.</p>
        @else
            {{-- Mobile first: 2 columns of squares, then 3 and 4 --}}
            <ul class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-1.5 sm:gap-3">
                @foreach ($photos as $n => $photo)
                    <li>
                        <button type="button" @click="ouvrir({{ $n }})"
                                class="group relative block w-full aspect-square overflow-hidden rounded-lg sm:rounded-xl bg-primaire/10 focus:outline-none focus-visible:ring-4 focus-visible:ring-accent">
                            <img loading="{{ $n < 8 ? 'eager' : 'lazy' }}" decoding="async" src="{{ $photo->urlMiniature() }}"
                                 alt="{{ $photo->legende ?: 'Photo '.($n + 1).' : '.$galerie->nom }}"
                                 @if ($photo->largeur) width="{{ min($photo->largeur, 640) }}" height="{{ (int) round(min($photo->largeur, 640) * $photo->hauteur / max(1, $photo->largeur)) }}" @endif
                                 class="w-full h-full object-cover transition duration-500 motion-safe:group-hover:scale-105">
                            <span class="sr-only">Agrandir</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-10 text-center">
            <a href="{{ route('galerie') }}" class="inline-flex items-center gap-2 font-semibold text-primaire border-2 border-primaire/30 rounded-full px-6 py-3 hover:bg-primaire hover:text-white transition">← Tous les albums</a>
        </p>
    </div>

    {{-- Visionneuse plein écran --}}
    <div x-cloak x-show="ouvert" x-transition.opacity
         class="fixed inset-0 z-[70] flex flex-col bg-black/95 text-white"
         role="dialog" aria-modal="true" aria-label="Visionneuse de photos"
         @touchstart.passive="toucher($event)" @touchend="relacher($event)">
        <div class="flex items-center justify-between px-4 py-3 text-sm">
            <span class="font-semibold tabular-nums" x-text="(i + 1) + ' / ' + photos.length"></span>
            <button type="button" x-ref="fermer" @click="fermer()" class="flex w-11 h-11 items-center justify-center rounded-full hover:bg-white/10" aria-label="Fermer">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div class="relative flex-1 flex items-center justify-center px-2 min-h-0" @click.self="fermer()">
            <template x-if="ouvert">
                <img :src="photos[i].src" :alt="photos[i].legende || ''" class="max-h-full max-w-full object-contain select-none" draggable="false">
            </template>
            {{-- Preload the neighbours only --}}
            <template x-if="ouvert && photos.length > 1">
                <div class="hidden">
                    <img :src="photos[(i + 1) % photos.length].src" alt="">
                    <img :src="photos[(i - 1 + photos.length) % photos.length].src" alt="">
                </div>
            </template>

            <template x-if="photos.length > 1">
                <div>
                    <button type="button" @click="precedent()" aria-label="Photo précédente" class="absolute left-2 top-1/2 -translate-y-1/2 hidden sm:flex w-12 h-12 items-center justify-center rounded-full bg-white/10 hover:bg-white/25">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="suivant()" aria-label="Photo suivante" class="absolute right-2 top-1/2 -translate-y-1/2 hidden sm:flex w-12 h-12 items-center justify-center rounded-full bg-white/10 hover:bg-white/25">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </template>
        </div>

        <div class="px-4 py-4 text-center min-h-[3.5rem]">
            <p class="text-sm text-white/85" x-text="photos[i]?.legende || ''"></p>
            <p class="sm:hidden mt-1 text-xs text-white/50" x-show="photos.length > 1">Glissez pour changer de photo</p>
        </div>
    </div>
</div>
