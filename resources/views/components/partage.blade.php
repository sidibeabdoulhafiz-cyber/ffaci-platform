@props(['url', 'titre' => ''])
@php
    $u = urlencode($url);
    $t = urlencode($titre);
    $liens = [
        ['whatsapp', 'WhatsApp', 'https://wa.me/?text='.urlencode(trim($titre.' '.$url))],
        ['facebook', 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.$u],
        ['x', 'X', 'https://x.com/intent/post?url='.$u.'&text='.$t],
        ['linkedin', 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url='.$u],
    ];
@endphp
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}
     x-data="{ copie: false, natif: typeof navigator !== 'undefined' && !! navigator.share }">
    <span class="sr-only">Partager sur :</span>
    @foreach ($liens as [$icone, $nom, $lien])
        <a href="{{ $lien }}" target="_blank" rel="noopener"
           class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-gray-200 bg-white text-coffaci-violet transition motion-safe:hover:-translate-y-0.5 hover:border-coffaci-violet hover:bg-coffaci-violet hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-coffaci-turquoise"
           aria-label="Partager sur {{ $nom }}" title="Partager sur {{ $nom }}">
            <x-icone-reseau :nom="$icone" class="w-4 h-4" />
        </a>
    @endforeach
    <button type="button"
            @click="navigator.clipboard.writeText(@js($url)).then(() => { copie = true; setTimeout(() => copie = false, 2000) })"
            class="inline-flex items-center gap-1.5 h-10 px-4 rounded-full border border-gray-200 bg-white text-sm font-medium text-coffaci-violet transition hover:border-coffaci-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-coffaci-turquoise">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
        <span x-text="copie ? 'Lien copié !' : 'Copier le lien'">Copier le lien</span>
    </button>
    <button type="button" x-show="natif" x-cloak
            @click="navigator.share({ title: @js($titre), url: @js($url) }).catch(() => {})"
            class="inline-flex items-center gap-1.5 h-10 px-4 rounded-full bg-coffaci-violet text-sm font-semibold text-white transition hover:bg-coffaci-violet-fonce">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
        Partager
    </button>
</div>
