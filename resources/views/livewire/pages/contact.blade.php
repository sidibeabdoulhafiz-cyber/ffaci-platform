@php
    use App\Models\Contenu;
    $p = $this->parametre;
    $champ = 'mt-1.5 w-full rounded-xl border-0 bg-gray-100 px-4 py-3 text-base text-encre transition placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent';
    $libelle = 'text-sm font-semibold text-gray-700';
    $erreur = 'mt-1 text-xs text-red-600';
    $coordonnees = array_filter([
        ['Téléphone', $p->telephone_contact, $p->telephone_contact ? 'tel:'.preg_replace('/[^0-9+]/', '', $p->telephone_contact) : null, 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z'],
        ['WhatsApp', $p->whatsapp_contact, $p->whatsapp_contact ? 'https://wa.me/'.\App\Services\WhatsAppService::numeroInternational($p->whatsapp_contact) : null, null],
        ['E-mail', $p->email_contact, $p->email_contact ? 'mailto:'.$p->email_contact : null, 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75'],
    ], fn ($c) => filled($c[1]));
    // Second column only when there is something to put in it.
    $colonne = $coordonnees || $p->facebook || $p->reseauxSociaux();
@endphp
<div>
    <section class="bg-papier">
        <div class="max-w-3xl mx-auto px-4 pt-12 pb-8 md:pt-16 text-center">
            <p class="font-mono-tag text-xs font-semibold tracking-widest text-accent uppercase anim-entree">Contact</p>
            <h1 class="font-display font-extrabold text-3xl md:text-5xl text-primaire mt-3 anim-entree" style="--delai: 100ms">{{ Contenu::texte('contact.titre') }}</h1>
            @foreach (Contenu::paragraphes('contact.intro') as $para)
                <p class="mt-4 text-gray-600 md:text-lg leading-relaxed anim-entree" style="--delai: 200ms">{{ $para }}</p>
            @endforeach
        </div>
    </section>

    <div @class([
        'mx-auto px-4 pb-16 md:pb-24 grid gap-8',
        'max-w-6xl lg:grid-cols-5 lg:gap-10' => $colonne,
        'max-w-2xl' => ! $colonne,
    ])>
        {{-- Formulaire --}}
        <div @class(['lg:col-span-3' => $colonne])>
            <div class="relative rounded-3xl bg-white p-5 sm:p-8 shadow-xl shadow-primaire/5 ring-1 ring-gray-200/70">
                @if ($envoye)
                    <div class="text-center py-10" role="status">
                        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-600 text-white shadow-lg shadow-green-600/30 motion-safe:animate-[pop_.4s_ease-out]">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="mt-6 font-display font-bold text-2xl text-encre">Message bien reçu</p>
                        <p class="mt-2 text-gray-600">Merci ! Nous vous répondrons par e-mail dans les meilleurs délais.</p>
                        <button type="button" wire:click="$set('envoye', false)" class="mt-6 rounded-full bg-gray-100 px-5 py-2.5 text-sm font-semibold text-encre hover:bg-gray-200">Écrire un autre message</button>
                    </div>
                @else
                    <form wire:submit="envoyer" class="space-y-5" novalidate
                          x-data="{ taille: 0 }" x-init="taille = $refs.message.value.length">
                        {{-- Champ piège : invisible pour les visiteurs --}}
                        <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                            <label for="contact-site-web">Ne pas remplir ce champ</label>
                            <input type="text" id="contact-site-web" wire:model="site_web" tabindex="-1" autocomplete="off">
                        </div>

                        {{-- Sujet : one tap, no drop-down. --}}
                        <fieldset>
                            <legend class="{{ $libelle }}">Votre demande concerne</legend>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($this->sujets() as $i => $s)
                                    <label for="sujet-{{ $i }}" @class([
                                        'cursor-pointer rounded-full px-4 py-2 text-sm font-semibold transition has-focus-visible:ring-2 has-focus-visible:ring-accent',
                                        'bg-primaire text-white shadow-md shadow-primaire/20' => $sujet === $s,
                                        'bg-gray-100 text-gray-700 hover:bg-gray-200' => $sujet !== $s,
                                    ])>
                                        <input type="radio" id="sujet-{{ $i }}" wire:model.live="sujet" value="{{ $s }}" class="sr-only">
                                        {{ $s }}
                                    </label>
                                @endforeach
                            </div>
                            @error('sujet') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                        </fieldset>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="contact-nom" class="{{ $libelle }}">Nom complet</label>
                                <input type="text" id="contact-nom" wire:model.blur="nom" autocomplete="name" autocapitalize="words"
                                       @class([$champ, 'ring-2 ring-red-400' => $errors->has('nom')])>
                                @error('nom') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="contact-email" class="{{ $libelle }}">E-mail</label>
                                <input type="email" id="contact-email" wire:model.blur="email" autocomplete="email" inputmode="email"
                                       autocapitalize="off" spellcheck="false" placeholder="nom@exemple.com"
                                       @class([$champ, 'ring-2 ring-red-400' => $errors->has('email')])>
                                @error('email') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-telephone" class="{{ $libelle }}">Téléphone <span class="font-normal text-gray-400">(facultatif)</span></label>
                            <input type="tel" id="contact-telephone" wire:model.blur="telephone" autocomplete="tel" inputmode="tel" maxlength="18"
                                   @input="$el.value = $el.value.replace(/[^0-9+ ]/g, '')" placeholder="07 00 00 00 00"
                                   @class([$champ, 'ring-2 ring-red-400' => $errors->has('telephone')])>
                            @error('telephone') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <div class="flex items-baseline justify-between">
                                <label for="contact-message" class="{{ $libelle }}">Message</label>
                                <span class="text-xs text-gray-400" x-text="taille + ' / 2000'"></span>
                            </div>
                            <textarea id="contact-message" x-ref="message" wire:model="message" rows="6" maxlength="2000"
                                      @input="taille = $el.value.length" placeholder="Écrivez votre message…"
                                      @class([$champ, 'resize-y', 'ring-2 ring-red-400' => $errors->has('message')])></textarea>
                            @error('message') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="envoyer"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primaire px-8 py-4 font-bold text-white shadow-lg shadow-primaire/20 transition hover:bg-primaire-fonce disabled:opacity-60">
                            <span wire:loading.remove wire:target="envoyer">Envoyer le message</span>
                            <span wire:loading wire:target="envoyer" class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                Envoi en cours…
                            </span>
                        </button>
                        <p class="text-center text-xs text-gray-500">
                            Vos coordonnées servent uniquement à vous répondre. <a href="{{ route('legal', 'confidentialite') }}" class="underline">Confidentialité</a>
                        </p>
                    </form>
                @endif
            </div>
        </div>

        @if ($colonne)
            {{-- Coordonnées --}}
            <aside class="lg:col-span-2 space-y-4">
                @foreach ($coordonnees as [$nomCanal, $valeur, $lien, $icone])
                    <a href="{{ $lien }}" @if (str_starts_with($lien, 'http')) target="_blank" rel="noopener" @endif
                       class="group flex items-center gap-4 rounded-2xl bg-white p-4 ring-1 ring-gray-200 transition hover:ring-primaire hover:shadow-md">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaire/10 text-primaire">
                            @if ($icone)
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icone }}"/></svg>
                            @else
                                <x-icone-reseau nom="whatsapp" class="h-5 w-5" />
                            @endif
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">{{ $nomCanal }}</span>
                            <span class="block truncate font-display font-bold text-encre">{{ $valeur }}</span>
                        </span>
                        <svg class="h-5 w-5 text-gray-300 transition group-hover:translate-x-1 group-hover:text-primaire" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endforeach

                <x-page-facebook />
                <x-suivez-nous />
            </aside>
        @endif
    </div>
</div>
