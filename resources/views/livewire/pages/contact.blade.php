@php
    use App\Models\Contenu;
    $p = $this->parametre;
    $champ = 'mt-1.5 w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-primaire/40 focus:border-primaire transition';
@endphp
<div>
    <section class="bg-papier border-b border-gray-200">
        <div class="max-w-3xl mx-auto px-4 py-14 md:py-16 text-center">
            <p class="font-mono-tag text-xs font-semibold tracking-widest text-accent uppercase anim-entree">Contact</p>
            <h1 class="font-display font-extrabold text-3xl md:text-5xl text-primaire mt-3 anim-entree" style="--delai: 100ms">{{ Contenu::texte('contact.titre') }}</h1>
            @foreach (Contenu::paragraphes('contact.intro') as $para)
                <p class="mt-4 text-gray-600 text-lg leading-relaxed anim-entree" style="--delai: 200ms">{{ $para }}</p>
            @endforeach
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 py-12 md:py-16 grid lg:grid-cols-5 gap-8 lg:gap-12">
        {{-- Formulaire --}}
        <div class="lg:col-span-3">
            <div class="relative rounded-3xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm">
                @if ($envoye)
                    <div class="text-center py-8" role="status">
                        <span class="mx-auto flex w-16 h-16 items-center justify-center rounded-full bg-primaire/10 text-primaire">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="mt-5 font-display font-bold text-2xl text-primaire">Message envoyé</p>
                        <p class="mt-2 text-gray-600">Merci ! Nous vous répondrons par e-mail dans les meilleurs délais.</p>
                        <button type="button" wire:click="$set('envoye', false)" class="mt-6 text-sm font-semibold text-primaire underline underline-offset-4">Écrire un autre message</button>
                    </div>
                @else
                    <h2 class="font-display font-bold text-xl text-encre">Écrivez-nous</h2>
                    <p class="text-sm text-gray-500 mt-1">Les champs marqués d'un * sont obligatoires.</p>

                    <form wire:submit="envoyer" class="mt-6 space-y-5">
                        {{-- Champ piège : invisible pour les visiteurs --}}
                        <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                            <label for="contact-site-web">Ne pas remplir ce champ</label>
                            <input type="text" id="contact-site-web" wire:model="site_web" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="contact-sujet" class="text-sm font-semibold text-gray-800">Sujet *</label>
                            <select id="contact-sujet" wire:model="sujet" class="{{ $champ }}">
                                <option value="">Choisissez un sujet</option>
                                @foreach ($this->sujets() as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('sujet') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label for="contact-nom" class="text-sm font-semibold text-gray-800">Nom complet *</label>
                                <input type="text" id="contact-nom" wire:model="nom" autocomplete="name" class="{{ $champ }}">
                                @error('nom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="contact-telephone" class="text-sm font-semibold text-gray-800">Téléphone <span class="font-normal text-gray-500">(facultatif)</span></label>
                                <input type="tel" id="contact-telephone" wire:model="telephone" autocomplete="tel" inputmode="tel" placeholder="07 00 00 00 00" class="{{ $champ }}">
                                @error('telephone') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-email" class="text-sm font-semibold text-gray-800">E-mail *</label>
                            <input type="email" id="contact-email" wire:model="email" autocomplete="email" class="{{ $champ }}">
                            <p class="text-xs text-gray-500 mt-1">Notre réponse arrivera à cette adresse.</p>
                            @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="contact-message" class="text-sm font-semibold text-gray-800">Message *</label>
                            <textarea id="contact-message" wire:model="message" rows="6" maxlength="2000" class="{{ $champ }}"></textarea>
                            @error('message') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="envoyer"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primaire text-white font-bold px-8 py-3.5 rounded-full transition hover:bg-primaire-fonce motion-safe:hover:-translate-y-0.5 disabled:opacity-60">
                            <span wire:loading.remove wire:target="envoyer">Envoyer le message</span>
                            <span wire:loading wire:target="envoyer">Envoi en cours…</span>
                        </button>
                        <p class="text-xs text-gray-500">
                            Vos coordonnées servent uniquement à vous répondre. <a href="{{ route('legal', 'confidentialite') }}" class="underline">Confidentialité</a>
                        </p>
                    </form>
                @endif
            </div>
        </div>

        {{-- Coordonnées --}}
        <aside class="lg:col-span-2 space-y-4">
            @foreach ([
                ['Téléphone', $p->telephone_contact, $p->telephone_contact ? 'tel:'.preg_replace('/[^0-9+]/', '', $p->telephone_contact) : null],
                ['WhatsApp', $p->whatsapp_contact, $p->whatsapp_contact ? 'https://wa.me/'.\App\Services\WhatsAppService::numeroInternational($p->whatsapp_contact) : null],
                ['E-mail', $p->email_contact, $p->email_contact ? 'mailto:'.$p->email_contact : null],
            ] as [$libelle, $valeur, $lien])
                @if ($valeur)
                    <a href="{{ $lien }}" class="flex items-center justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 transition hover:border-primaire hover:shadow-md">
                        <span>
                            <span class="block font-mono-tag text-xs font-semibold uppercase tracking-widest text-accent">{{ $libelle }}</span>
                            <span class="mt-1 block font-display font-bold text-lg text-primaire break-all">{{ $valeur }}</span>
                        </span>
                        <span class="text-gray-400" aria-hidden="true">→</span>
                    </a>
                @endif
            @endforeach

            <x-page-facebook />
            <x-suivez-nous />
        </aside>
    </div>
</div>
