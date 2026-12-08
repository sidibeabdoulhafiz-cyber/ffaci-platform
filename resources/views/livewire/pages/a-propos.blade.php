@php
    use App\Models\Contenu;
    $image = Contenu::valeur('apropos.image') ?: $this->parametre->image_couverture;
    $morceaux = array_map('trim', explode(',', Contenu::texte('coffaci.slogan')));
    $photosApropos = Contenu::liste('apropos.photos');
    $chiffres = Contenu::liste('apropos.chiffres');
    $missions = Contenu::liste('apropos.missions');
    $initiatives = Contenu::liste('apropos.initiatives');
    $valeurs = Contenu::liste('coffaci.valeurs');
    $qui = Contenu::paragraphes('apropos.qui_texte');
@endphp
<div>
    {{-- HERO: the photo stays visible, the text sits at the bottom. --}}
    <section class="relative bg-encre text-white overflow-hidden lg:rounded-b-[3rem]">
        @if ($image)
            <img fetchpriority="high" src="{{ Storage::url($image) }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-encre/90 via-encre/45 to-encre/20 lg:bg-gradient-to-r lg:from-encre/85 lg:via-encre/50 lg:to-transparent"></div>

        <div class="relative max-w-6xl mx-auto px-4 {{ $image ? 'pt-36 md:pt-40' : 'pt-10 md:pt-20' }} pb-8 md:pb-20 [text-shadow:0_1px_12px_rgb(0_0_0/0.45)]">
            @if ($badge = Contenu::texte('apropos.badge'))
                <p class="font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-widest text-accent anim-entree">{{ $badge }}</p>
            @endif
            <h1 class="mt-2 max-w-3xl font-display font-extrabold text-[1.6rem] min-[400px]:text-[1.8rem] md:text-5xl lg:text-6xl leading-[1.1] tracking-tight anim-entree" style="--delai: 100ms">{{ Contenu::texte('apropos.titre') }}</h1>
            @foreach (Contenu::paragraphes('apropos.intro') as $p)
                <p class="mt-3 md:mt-6 max-w-2xl text-[13px] md:text-lg leading-relaxed text-white/90 anim-entree" style="--delai: 200ms">{{ $p }}</p>
            @endforeach
        </div>
    </section>

    {{-- QUI SOMMES-NOUS: short on mobile, the rest on demand. --}}
    <section class="py-10 md:py-24 bg-white overflow-x-clip">
        <div class="{{ $photosApropos ? 'max-w-6xl grid lg:grid-cols-2 gap-10 lg:gap-16' : 'max-w-3xl' }} mx-auto px-4">
            <div x-data="{ tout: false }">
                <p class="font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-[0.2em] text-accent">Qui sommes-nous</p>
                <h2 class="font-display font-extrabold text-xl md:text-4xl leading-[1.15] tracking-tight text-encre mt-2 md:mt-3">{{ Contenu::texte('apropos.qui_titre') }}</h2>
                <div class="mt-5 md:mt-8 space-y-4 text-[15px] md:text-base text-gray-600 leading-7 md:leading-8">
                    @foreach ($qui as $n => $p)
                        <p @if ($n > 0) x-show="tout" x-collapse x-cloak @endif>{{ $p }}</p>
                    @endforeach
                </div>
                @if (count($qui) > 1)
                    <button type="button" @click="tout = ! tout" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primaire hover:text-accent transition">
                        <span x-text="tout ? 'Réduire' : 'Lire la suite'">Lire la suite</span>
                        <svg class="w-4 h-4 transition" :class="tout && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </button>
                @endif
            </div>
            @if ($photosApropos)
                <div class="lg:sticky lg:top-28 lg:self-start lg:order-first" data-reveal>
                    <x-roue-photos :photos="$photosApropos" class="lg:max-w-none" />
                </div>
            @endif
        </div>
    </section>

    {{-- EN CHIFFRES --}}
    @if ($chiffres)
        <section class="bg-white pb-10 md:pb-20">
            <div class="max-w-6xl mx-auto px-4">
                <div class="grid grid-cols-2 md:grid-cols-{{ min(4, count($chiffres)) }} gap-y-7 border-y border-gray-200 py-8 md:py-10" data-reveal-groupe>
                    @foreach ($chiffres as $chiffre)
                        <div data-reveal class="px-2 md:border-l first:border-l-0 border-gray-200 md:px-6">
                            <p class="font-display font-extrabold text-3xl md:text-5xl text-primaire tracking-tight">{{ $chiffre['valeur'] ?? '' }}</p>
                            <p class="mt-1.5 text-[13px] md:text-sm font-semibold text-encre">{{ $chiffre['libelle'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- MISSION: numbered lines, read at a glance. --}}
    @if ($missions)
        <section class="bg-papier py-10 md:py-20">
            <div class="max-w-6xl mx-auto px-4 lg:grid lg:grid-cols-[18rem_1fr] lg:gap-14">
                <div class="mb-5 lg:mb-0" data-reveal>
                    <p class="font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-[0.2em] text-accent">Notre mission</p>
                    <h2 class="font-display font-extrabold text-xl md:text-3xl tracking-tight text-encre mt-2">{{ Contenu::texte('apropos.mission_titre') }}</h2>
                </div>
                <ol class="grid md:grid-cols-2 md:gap-x-10" data-reveal-groupe>
                    @foreach ($missions as $n => $mission)
                        <li data-reveal class="flex gap-4 items-baseline border-t border-gray-300/70 py-3.5 md:py-4">
                            <span class="font-display font-extrabold text-lg md:text-xl text-accent tabular-nums shrink-0">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-[15px] md:text-base font-medium text-encre leading-snug">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- AU-DELÀ DES FOULÉES: same layout as the figures. --}}
    @if ($initiatives)
        <section class="bg-white py-10 md:py-20">
            <div class="max-w-6xl mx-auto px-4">
                <div class="md:flex md:items-end md:justify-between md:gap-10" data-reveal>
                    <div>
                        <p class="font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-[0.2em] text-accent">Au-delà des Foulées</p>
                        <h2 class="font-display font-extrabold text-xl md:text-3xl tracking-tight text-encre mt-2">{{ Contenu::texte('apropos.initiatives_titre') }}</h2>
                    </div>
                    @foreach (Contenu::paragraphes('apropos.initiatives_intro') as $p)
                        <p class="mt-3 md:mt-0 md:max-w-md text-sm md:text-base text-gray-600 leading-relaxed">{{ $p }}</p>
                    @endforeach
                </div>
                <div class="mt-6 md:mt-10 grid sm:grid-cols-2 lg:grid-cols-{{ min(4, count($initiatives)) }} gap-px bg-gray-200 border-y border-gray-200" data-reveal-groupe>
                    @foreach ($initiatives as $initiative)
                        <div data-reveal class="bg-white py-5 sm:px-5 lg:px-6">
                            <h3 class="font-display font-bold text-base md:text-lg text-primaire">{{ $initiative['titre'] ?? '' }}</h3>
                            @if (! empty($initiative['texte']))
                                <p class="mt-1.5 text-sm text-gray-600 leading-6">{{ $initiative['texte'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- NOS VALEURS: big words, like the figures. --}}
    @if ($valeurs)
        <section class="bg-encre text-white py-10 md:py-20">
            <div class="max-w-6xl mx-auto px-4">
                <p class="font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-[0.2em] text-accent">Nos valeurs</p>
                <ul class="mt-5 grid grid-cols-2 md:grid-cols-{{ min(4, count($valeurs)) }} gap-y-6" data-reveal-groupe>
                    @foreach ($valeurs as $valeur)
                        <li data-reveal class="md:border-l first:border-l-0 border-white/15 md:px-6 md:first:pl-0 font-display font-extrabold text-2xl md:text-4xl tracking-tight">{{ $valeur }}</li>
                    @endforeach
                </ul>
                <blockquote class="mt-10 md:mt-14 border-l-4 border-accent pl-4 md:pl-6 max-w-3xl" data-reveal>
                    <p class="font-mono-tag text-[11px] md:text-xs uppercase tracking-[0.2em] text-white/60">Notre vision</p>
                    <p class="mt-2 font-display font-semibold text-lg md:text-2xl leading-snug">{{ Contenu::texte('coffaci.vision') }}</p>
                </blockquote>
            </div>
        </section>
    @endif

    {{-- ENGAGEMENT + SLOGAN --}}
    <section class="bg-white py-10 md:py-20">
        <div class="max-w-3xl mx-auto px-4 text-center" data-reveal>
            <p class="font-mono-tag text-[11px] md:text-xs font-semibold uppercase tracking-[0.2em] text-accent">Notre engagement</p>
            @foreach (Contenu::paragraphes('apropos.engagement') as $p)
                <p class="mt-3 text-[15px] md:text-lg text-gray-600 leading-relaxed">{{ $p }}</p>
            @endforeach
            <p class="mt-8 text-2xl md:text-4xl font-display font-extrabold leading-tight">
                @foreach ($morceaux as $n => $morceau)
                    <span class="{{ $n % 2 ? 'text-accent' : 'text-primaire' }}">{{ $morceau }}{{ $loop->last ? '' : ',' }}</span>
                @endforeach
            </p>
            <a href="{{ route('contact') }}" class="mt-7 inline-flex items-center gap-2 bg-primaire text-white font-bold text-sm md:text-base px-6 py-3 rounded-full hover:bg-accent hover:text-encre transition">Nous écrire <span aria-hidden="true">→</span></a>
        </div>
        <x-suivez-nous class="max-w-xl mx-auto px-4 mt-10 text-center [&_ul]:justify-center" />
    </section>
</div>
