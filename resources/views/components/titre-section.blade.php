@props(['surtitre' => null, 'titre', 'centre' => true, 'clair' => false, 'niveau' => 'h2'])

{{-- Section heading: small kicker, then a large display title. --}}
<div {{ $attributes->class(['mb-10 md:mb-12', 'text-center' => $centre]) }} data-reveal>
    @if ($surtitre)
        <p @class([
            'font-mono-tag text-xs font-semibold uppercase tracking-[0.2em]',
            'text-white/80' => $clair,
            'text-accent' => ! $clair,
        ])>
            {{ $surtitre }}
        </p>
    @endif
    <{{ $niveau }} @class([
        'font-display font-extrabold text-3xl md:text-4xl leading-tight tracking-tight',
        'mt-3' => $surtitre,
        'text-white' => $clair,
        'text-primaire' => ! $clair,
        'max-w-3xl mx-auto' => $centre,
    ])>{{ $titre }}</{{ $niveau }}>
    {{ $slot }}
</div>
