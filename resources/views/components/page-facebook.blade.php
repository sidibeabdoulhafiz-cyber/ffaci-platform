{{-- Main public news channel: the committee's Facebook page (link set in Paramètres du site). --}}
@php $lienFacebook = \App\Models\ParametreSite::current()->facebook; @endphp
@if ($lienFacebook)
    <a href="{{ $lienFacebook }}" target="_blank" rel="noopener me"
       {{ $attributes->class('group flex items-center gap-4 rounded-2xl border border-[#1877F2]/25 bg-[#1877F2]/[0.06] p-4 sm:p-5 transition motion-safe:hover:-translate-y-0.5 hover:shadow-md') }}>
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#1877F2] text-white">
            <x-icone-reseau nom="facebook" class="w-6 h-6" />
        </span>
        <span class="flex-1 text-left">
            <span class="block font-display font-bold text-encre">Suivez-nous sur Facebook</span>
            <span class="block text-sm text-gray-600">Ouverture des inscriptions, dates, retrait des languettes : toutes les annonces.</span>
        </span>
        <span class="hidden sm:inline-flex shrink-0 rounded-full bg-[#1877F2] px-4 py-2 text-sm font-semibold text-white">S'abonner</span>
    </a>
@endif
