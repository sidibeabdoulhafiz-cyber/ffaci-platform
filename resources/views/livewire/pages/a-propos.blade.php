@php
    use App\Models\Contenu;
    $image = Contenu::valeur('apropos.image') ?: $this->parametre->image_couverture;
    $morceaux = array_map('trim', explode(',', Contenu::texte('coffaci.slogan')));
@endphp
<div>
    {{-- Bandeau --}}
    <section class="relative overflow-hidden min-h-[60vh] flex items-center bg-primaire">
        @if ($image)
            <img fetchpriority="high" src="{{ Storage::url($image) }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-primaire/90 via-primaire/75 to-encre/60"></div>

        <div class="relative max-w-4xl mx-auto px-6 py-24 text-center text-white">
            @if ($badge = Contenu::texte('apropos.badge'))
                <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/10 backdrop-blur-md font-mono-tag text-xs uppercase tracking-[0.3em] border border-white/20 anim-entree">{{ $badge }}</span>
            @endif
            <h1 class="mt-8 text-4xl md:text-6xl font-display font-extrabold leading-tight anim-entree" style="--delai: 100ms">{{ Contenu::texte('apropos.titre') }}</h1>
            @foreach (Contenu::paragraphes('apropos.intro') as $p)
                <p class="mt-8 max-w-2xl mx-auto text-lg leading-8 text-white/85 anim-entree" style="--delai: 200ms">{{ $p }}</p>
            @endforeach
        </div>
    </section>


    {{-- Qui sommes-nous --}}
    @php
        // Photos in three circles: a large one behind, two small ones in front.
        $cercles = [[], [], []];
        foreach (Contenu::liste('apropos.photos') as $n => $photo) { $cercles[$n % 3][] = $photo; }
        $avecPhotos = (bool) $cercles[0];
    @endphp
    <section class="py-20 md:py-24 bg-white overflow-hidden">
        <div class="{{ $avecPhotos ? 'max-w-6xl grid lg:grid-cols-2 gap-14 lg:gap-16 items-center' : 'max-w-4xl' }} mx-auto px-6">
            @if ($avecPhotos)
                <div class="relative mx-auto w-full max-w-md aspect-square" aria-hidden="true" data-reveal>
                    <x-photos-defilantes :photos="$cercles[0]" class="absolute right-0 top-0 w-[78%] aspect-square rounded-full shadow-2xl" />
                    @if ($cercles[1])
                        <x-photos-defilantes :photos="$cercles[1]" delai="2000" class="absolute left-0 bottom-[4%] w-[44%] aspect-square rounded-full ring-8 ring-white shadow-xl" />
                    @endif
                    @if ($cercles[2])
                        <x-photos-defilantes :photos="$cercles[2]" delai="4000" class="absolute left-[6%] top-[6%] w-[28%] aspect-square rounded-full ring-8 ring-white shadow-lg" />
                    @endif
                    <span class="absolute right-[6%] bottom-0 w-14 h-14 rounded-full bg-accent/90"></span>
                </div>
            @endif
            <div>
                <x-titre-section surtitre="Qui sommes-nous" :titre="Contenu::texte('apropos.qui_titre')" :centre="false" />
                <div class="space-y-6 text-gray-600 leading-8" data-reveal>
                    @foreach (Contenu::paragraphes('apropos.qui_texte') as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Faits marquants --}}
    @if ($chiffres = Contenu::liste('apropos.chiffres'))
        <section class="bg-papier py-16 border-y border-gray-200">
            <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-{{ min(4, count($chiffres)) }} gap-4 md:gap-6" data-reveal-groupe>
                @foreach ($chiffres as $n => $chiffre)
                    <div data-reveal class="rounded-2xl border border-gray-200 bg-white px-4 py-7 text-center">
                        <p class="font-display font-extrabold text-3xl {{ $n % 2 ? 'text-primaire' : 'text-accent' }}">{{ $chiffre['valeur'] ?? '' }}</p>
                        <p class="font-mono-tag text-xs text-gray-500 mt-2 uppercase tracking-wide">{{ $chiffre['libelle'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Mission --}}
    <section class="py-20 md:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <x-titre-section surtitre="Notre mission" :titre="Contenu::texte('apropos.mission_titre')" />
            <ul class="grid md:grid-cols-2 gap-x-10 gap-y-5" data-reveal>
                @foreach (Contenu::liste('apropos.missions') as $mission)
                    <li class="flex items-start gap-3">
                        <span class="flex-shrink-0 mt-1 w-5 h-5 rounded-full flex items-center justify-center bg-primaire">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <span class="text-gray-600 leading-7">{{ $mission }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Autres initiatives --}}
    @if ($initiatives = Contenu::liste('apropos.initiatives'))
        <section class="bg-papier py-20 md:py-24 border-t border-gray-200">
            <div class="max-w-6xl mx-auto px-6">
                <x-titre-section surtitre="Au-delà des Foulées" :titre="Contenu::texte('apropos.initiatives_titre')">
                    @foreach (Contenu::paragraphes('apropos.initiatives_intro') as $p)
                        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">{{ $p }}</p>
                    @endforeach
                </x-titre-section>
                <div class="grid md:grid-cols-2 lg:grid-cols-{{ min(4, count($initiatives)) }} gap-6" data-reveal-groupe>
                    @foreach ($initiatives as $n => $initiative)
                        <div data-reveal class="bg-white rounded-2xl border border-gray-200 p-7 hover:shadow-xl transition motion-safe:hover:-translate-y-1">
                            <p class="font-mono-tag text-xs font-semibold uppercase tracking-widest {{ $n % 2 ? 'text-primaire' : 'text-accent' }}">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</p>
                            <h3 class="mt-3 font-display font-semibold text-lg text-primaire">{{ $initiative['titre'] ?? '' }}</h3>
                            @if (! empty($initiative['texte']))
                                <p class="mt-3 text-gray-600 text-sm leading-6">{{ $initiative['texte'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Vision, valeurs, engagement --}}
    <section class="py-20 md:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6 space-y-20">
            <div class="text-center">
                <x-titre-section surtitre="Notre vision" titre="Où nous allons" class="mb-6!" />
                <p class="text-xl md:text-2xl font-display font-semibold text-primaire leading-snug italic">« {{ Contenu::texte('coffaci.vision') }} »</p>
            </div>

            <div class="text-center">
                <x-titre-section surtitre="Nos valeurs" titre="Ce qui nous guide" class="mb-6!" />
                <div class="flex flex-wrap justify-center gap-3" data-reveal>
                    @foreach (Contenu::liste('coffaci.valeurs') as $valeur)
                        <span class="dossard font-dossard text-sm uppercase tracking-wide px-5 py-2.5 rounded-lg text-primaire">{{ $valeur }}</span>
                    @endforeach
                </div>
            </div>

            <div class="text-center">
                <x-titre-section surtitre="Notre engagement" titre="Ce que nous promettons" class="mb-6!" />
                @foreach (Contenu::paragraphes('apropos.engagement') as $p)
                    <p class="text-gray-600 leading-8 max-w-2xl mx-auto" data-reveal>{{ $p }}</p>
                @endforeach
            </div>

            <x-suivez-nous class="max-w-xl mx-auto text-center [&_ul]:justify-center" />
        </div>
    </section>

    {{-- Slogan --}}
    <section class="py-24 relative overflow-hidden bg-encre">
        <div class="ligne-arrivee absolute top-0 left-0 right-0"></div>
        <div class="max-w-3xl mx-auto px-6 text-center">
            <p class="font-mono-tag text-white/60 uppercase tracking-widest text-xs">Notre slogan</p>
            <p class="mt-5 text-3xl md:text-5xl font-display font-extrabold leading-tight" data-reveal>
                @foreach ($morceaux as $n => $morceau)
                    <span class="{{ ['text-accent', 'text-white', 'text-primaire-clair'][$n % 3] }}">{{ $morceau }}{{ $loop->last ? '' : ',' }}</span>
                @endforeach
            </p>
        </div>
    </section>
</div>
