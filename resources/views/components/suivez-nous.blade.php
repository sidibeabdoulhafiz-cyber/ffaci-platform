{{-- Links to the committee's own social profiles (filled in Paramètres du site). Hidden when none is set. --}}
@php $reseaux = \App\Models\ParametreSite::current()->reseauxSociaux(); @endphp
@if ($reseaux)
    <div {{ $attributes->class('rounded-2xl border border-gray-200 bg-white p-6') }}>
        <p class="font-display font-bold text-lg text-primaire">Suivez-nous</p>
        <p class="text-sm text-gray-600 mt-1">Photos, annonces et coulisses des Foulées.</p>
        <ul class="mt-4 flex flex-wrap gap-2.5">
            @foreach ($reseaux as $cle => [$libelle, $url])
                <li>
                    <a href="{{ $url }}" target="_blank" rel="noopener me"
                       class="inline-flex items-center gap-2 rounded-full border border-gray-200 px-4 py-2 text-sm font-semibold text-encre transition hover:border-primaire hover:text-primaire motion-safe:hover:-translate-y-0.5">
                        <x-icone-reseau :nom="$cle" class="w-4 h-4" />
                        {{ $libelle }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
