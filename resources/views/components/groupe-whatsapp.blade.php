@php $lienGroupe = \App\Models\ParametreSite::current()->whatsapp_groupe_url; @endphp
@if ($lienGroupe)
    <a href="{{ $lienGroupe }}" target="_blank" rel="noopener"
       {{ $attributes->merge(['class' => 'group flex items-center gap-4 rounded-xl border border-[#25D366]/40 bg-[#25D366]/10 p-4 transition motion-safe:hover:-translate-y-0.5 hover:shadow-md']) }}>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#25D366] text-white">
            <x-icone-reseau nom="whatsapp" class="w-6 h-6" />
        </span>
        <span class="flex-1">
            <span class="block font-display font-semibold text-coffaci-ink">Rejoindre le groupe WhatsApp d'information</span>
            <span class="block text-sm text-gray-600">Dates, parcours, retrait des dossards : toutes les annonces en direct.</span>
        </span>
        <svg class="w-5 h-5 text-gray-400 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </a>
@endif
