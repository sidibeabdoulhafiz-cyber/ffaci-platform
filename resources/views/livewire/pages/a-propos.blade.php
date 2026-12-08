@php
    use App\Models\Contenu;
    $image = Contenu::valeur('apropos.image') ?: $this->parametre->image_couverture;
    $morceaux = array_map('trim', explode(',', Contenu::texte('coffaci.slogan')));
    $photosApropos = Contenu::liste('apropos.photos');
    $chiffres = Contenu::liste('apropos.chiffres');
    $missions = Contenu::liste('apropos.missions');
    $initiatives = Contenu::liste('apropos.initiatives');
@endphp
<div>
    {{-- ================================================================ --}}
    {{-- HERO                                                                --}}
    {{-- ================================================================ --}}
    <section class="relative bg-encre text-white overflow-hidden lg:rounded-b-[3rem]">
        @if ($image)
            <img fetchpriority="high" src="{{ Storage::url($image) }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-encre via-encre/85 to-encre/40"></div>
        <div class="absolute -bottom-32 -right-24 w-96 h-96 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-6xl mx-auto px-4 pt-12 pb-14 md:pt-24 md:pb-28">
            @if ($badge = Contenu::texte('apropos.badge'))
                <span class="inline-flex items-center font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-wider bg-white/10 border border-white/20 backdrop-blur px-3.5 py-1.5 rounded-full anim-entree">{{ $badge }}</span>
            @endif
            <h1 class="mt-5 max-w-3xl font-display font-extrabold text-[1.9rem] min-[400px]:text-[2.1rem] md:text-6xl leading-[1.08] tracking-tight anim-entree" style="--delai: 100ms">{{ Contenu::texte('apropos.titre') }}</h1>
            @foreach (Contenu::paragraphes('apropos.intro') as $p)
                <p class="mt-5 md:mt-7 max-w-2xl text-sm md:text-lg leading-relaxed text-white/80 anim-entree" style="--delai: 200ms">{{ $p }}</p>
            @endforeach
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- QUI SOMMES-NOUS : roue de photos + texte                            --}}
    {{-- ================================================================ --}}
    <section class="py-16 md:py-24 bg-white overflow-x-clip">
        <div class="{{ $photosApropos ? 'max-w-6xl grid lg:grid-cols-2 gap-12 lg:gap-16' : 'max-w-4xl' }} mx-auto px-4">
            @if ($photosApropos)
                <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
                    <x-roue-photos :photos="$photosApropos" class="lg:max-w-none" />
                </div>
            @endif
            <div>
                <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent" data-reveal>Qui sommes-nous</p>
                <h2 class="font-display font-extrabold text-3xl md:text-4xl leading-[1.1] tracking-tight text-encre mt-3" data-reveal>{{ Contenu::texte('apropos.qui_titre') }}</h2>
                <div class="mt-8 space-y-5 text-gray-600 leading-8" data-reveal>
                    @foreach (Contenu::paragraphes('apropos.qui_texte') as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Faits marquants --}}
    @if ($chiffres)
        <section class="bg-white pb-16 md:pb-20">
            <div class="max-w-6xl mx-auto px-4">
                <div class="grid grid-cols-2 md:grid-cols-{{ min(4, count($chiffres)) }} gap-y-8 border-y border-gray-200 py-10" data-reveal-groupe>
                    @foreach ($chiffres as $chiffre)
                        <div data-reveal class="px-2 md:border-l first:border-l-0 border-gray-200 md:px-6">
                            <p class="font-display font-extrabold text-4xl md:text-5xl text-primaire tracking-tight">{{ $chiffre['valeur'] ?? '' }}</p>
                            <p class="mt-2 text-sm font-semibold text-encre">{{ $chiffre['libelle'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- MISSION : cartes numérotées                                         --}}
    {{-- ================================================================ --}}
    @if ($missions)
        <section class="relative bg-primaire-fonce text-white py-16 md:py-24 overflow-hidden">
            <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative max-w-6xl mx-auto px-4">
                <x-titre-section surtitre="Notre mission" :titre="Contenu::texte('apropos.mission_titre')" clair />
                <ol class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5" data-reveal-groupe>
                    @foreach ($missions as $n => $mission)
                        <li data-reveal class="rounded-[1.75rem] bg-white/5 border border-white/10 p-6 backdrop-blur-sm">
                            <span class="font-display font-extrabold text-4xl text-accent">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="mt-4 font-display font-semibold leading-snug">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- AU-DELÀ DES FOULÉES                                                 --}}
    {{-- ================================================================ --}}
    @if ($initiatives)
        <section class="bg-white py-16 md:py-24">
            <div class="max-w-6xl mx-auto px-4">
                <div class="grid lg:grid-cols-2 gap-6 lg:gap-12 items-end mb-10 md:mb-14" data-reveal>
                    <div>
                        <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">Au-delà des Foulées</p>
                        <h2 class="font-display font-extrabold text-3xl md:text-4xl leading-[1.1] tracking-tight text-encre mt-3">{{ Contenu::texte('apropos.initiatives_titre') }}</h2>
                    </div>
                    @foreach (Contenu::paragraphes('apropos.initiatives_intro') as $p)
                        <p class="text-gray-600 leading-relaxed">{{ $p }}</p>
                    @endforeach
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-{{ min(4, count($initiatives)) }} gap-5" data-reveal-groupe>
                    @foreach ($initiatives as $n => $initiative)
                        @php $vedette = $n === 1; @endphp
                        <article data-reveal @class([
                            'rounded-[1.75rem] p-6 md:p-7 transition motion-safe:hover:-translate-y-1',
                            'bg-primaire text-white shadow-2xl shadow-primaire/25' => $vedette,
                            'bg-papier text-encre ring-1 ring-gray-200' => ! $vedette,
                        ])>
                            <span @class(['font-display font-extrabold text-4xl leading-none', 'text-white/30' => $vedette, 'text-accent' => ! $vedette])>{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-6 font-display font-bold text-lg">{{ $initiative['titre'] ?? '' }}</h3>
                            @if (! empty($initiative['texte']))
                                <p @class(['mt-3 text-sm leading-6', 'text-white/80' => $vedette, 'text-gray-600' => ! $vedette])>{{ $initiative['texte'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- VISION, VALEURS, ENGAGEMENT                                         --}}
    {{-- ================================================================ --}}
    <section class="bg-papier py-16 md:py-24">
        <div class="max-w-6xl mx-auto px-4 grid lg:grid-cols-3 gap-5" data-reveal-groupe>
            <div data-reveal class="rounded-[1.75rem] bg-encre text-white p-7 md:p-8">
                <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">Notre vision</p>
                <p class="mt-5 font-display font-semibold text-xl leading-snug">« {{ Contenu::texte('coffaci.vision') }} »</p>
            </div>
            <div data-reveal class="rounded-[1.75rem] bg-white ring-1 ring-gray-200 p-7 md:p-8">
                <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">Nos valeurs</p>
                <div class="flex flex-wrap gap-2.5 mt-5">
                    @foreach (Contenu::liste('coffaci.valeurs') as $valeur)
                        <span class="dossard font-dossard text-sm uppercase tracking-wide px-4 py-2 rounded-lg text-primaire">{{ $valeur }}</span>
                    @endforeach
                </div>
            </div>
            <div data-reveal class="rounded-[1.75rem] bg-white ring-1 ring-gray-200 p-7 md:p-8">
                <p class="font-mono-tag text-xs font-semibold uppercase tracking-[0.2em] text-accent">Notre engagement</p>
                @foreach (Contenu::paragraphes('apropos.engagement') as $p)
                    <p class="mt-5 text-gray-600 text-sm leading-7">{{ $p }}</p>
                @endforeach
            </div>
        </div>
        <x-suivez-nous class="max-w-xl mx-auto px-4 mt-12 text-center [&_ul]:justify-center" />
    </section>

    {{-- ================================================================ --}}
    {{-- APPEL FINAL : slogan                                                --}}
    {{-- ================================================================ --}}
    <section class="px-4 py-16 md:py-20 bg-white">
        <div class="max-w-6xl mx-auto relative overflow-hidden rounded-[2rem] bg-primaire text-white px-6 py-12 md:px-14 md:py-16 grid md:grid-cols-[1fr_auto] gap-8 items-center">
            <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
            <div class="relative" data-reveal>
                <p class="font-mono-tag text-white/60 uppercase tracking-widest text-xs">Notre slogan</p>
                <p class="mt-3 text-2xl md:text-4xl font-display font-extrabold leading-tight">
                    @foreach ($morceaux as $n => $morceau)
                        <span class="{{ $n % 2 ? 'text-accent' : 'text-white' }}">{{ $morceau }}{{ $loop->last ? '' : ',' }}</span>
                    @endforeach
                </p>
            </div>
            <a href="{{ route('contact') }}" class="relative inline-flex items-center justify-center gap-2 bg-white text-encre font-bold px-7 py-3.5 rounded-full hover:bg-accent transition motion-safe:hover:-translate-y-0.5">Nous écrire</a>
        </div>
    </section>
</div>
