<x-layouts.site :seo="$seo" theme="evenement">
    <div class="max-w-lg mx-auto px-4 py-10 md:py-16">
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden print:shadow-none">
            <div class="h-1.5 flex" aria-hidden="true">
                <span class="flex-1" style="background-color: var(--drapeau-1)"></span><span class="flex-1" style="background-color: var(--drapeau-2)"></span><span class="flex-1" style="background-color: var(--drapeau-3)"></span>
            </div>
            <div class="p-6 md:p-8">
                <p class="font-mono-tag text-xs uppercase tracking-widest text-accent">Reçu d'inscription</p>
                <h1 class="font-display font-bold text-2xl text-primaire mt-2 leading-tight">
                    {{ $participant->edition?->nom }} édition des Foulées des Forces Armées de Côte d'Ivoire
                </h1>

                <div class="mt-6 border-2 border-dashed border-accent rounded-lg p-5 text-center bg-accent/10">
                    <p class="font-mono-tag text-xs text-gray-500 uppercase">Numéro d'inscription</p>
                    <p class="font-display font-bold text-2xl tracking-wide mt-1">{{ $participant->numero_inscription }}</p>
                </div>

                <dl class="mt-6 grid grid-cols-[auto,1fr] gap-x-6 gap-y-3 text-sm">
                    <dt class="text-gray-500">Nom</dt><dd class="font-medium">{{ $participant->prenom }} {{ $participant->nom }}</dd>
                    <dt class="text-gray-500">Parcours</dt><dd class="font-medium">{{ $participant->parcours?->nom }}</dd>
                    @if ($participant->edition?->date_debut)
                        <dt class="text-gray-500">Date</dt><dd class="font-medium">{{ $participant->edition->date_debut->translatedFormat('d F Y') }}@if ($participant->edition->horaires), {{ $participant->edition->horaires }}@endif</dd>
                    @endif
                    @if ($participant->edition?->lieu)
                        <dt class="text-gray-500">Lieu</dt><dd class="font-medium">{{ $participant->edition->lieu }}</dd>
                    @endif
                    <dt class="text-gray-500">Inscrit le</dt><dd class="font-medium">{{ $participant->created_at->translatedFormat('d F Y à H\hi') }}</dd>
                </dl>

                <p class="mt-6 text-sm text-gray-600">Présentez ce reçu (ou votre numéro) lors du retrait de votre dossard.</p>

                <button type="button" onclick="window.print()"
                        class="mt-6 w-full bg-primaire text-white font-semibold px-6 py-3 rounded-md text-sm hover:bg-primaire-fonce transition print:hidden">
                    Imprimer / enregistrer en PDF
                </button>
            </div>
        </div>

        <x-groupe-whatsapp class="mt-6 print:hidden" />
    </div>
</x-layouts.site>
