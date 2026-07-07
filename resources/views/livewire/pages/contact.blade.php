<div class="max-w-6xl mx-auto px-4 py-20">
    <div class="text-center mb-14">
        <span class="font-mono-tag text-xs tracking-widest text-coffaci-turquoise uppercase">
            COFFACI
        </span>
        <h1 class="font-display font-bold text-3xl md:text-4xl text-coffaci-violet mt-2">
            Contactez-nous
        </h1>
    </div>

    <div class="grid md:grid-cols-2 gap-12">

        {{-- Formulaire --}}
        <div>
            @if ($envoye)
                <div class="border border-green-200 bg-green-50 text-green-700 rounded-md p-5 text-sm">
                    Votre message a bien été envoyé. Nous vous répondrons dans les meilleurs délais.
                </div>
            @else
                <form wire:submit="envoyer" class="space-y-5">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Nom complet</label>
                        <input type="text" wire:model="nom"
                               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffaci-turquoise focus:border-transparent">
                        @error('nom') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <input type="email" wire:model="email"
                               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffaci-turquoise focus:border-transparent">
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Message</label>
                        <textarea wire:model="message" rows="5"
                                  class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffaci-turquoise focus:border-transparent"></textarea>
                        @error('message') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="envoyer"
                            class="bg-coffaci-violet text-white font-medium px-6 py-3 rounded-md text-sm hover:bg-coffaci-turquoise transition disabled:opacity-50">
                        <span wire:loading.remove wire:target="envoyer">Envoyer le message</span>
                        <span wire:loading wire:target="envoyer">Envoi en cours...</span>
                    </button>
                </form>
            @endif
        </div>

        {{-- Infos de contact --}}
        <div class="space-y-6">
            @if ($this->parametre->telephone_contact)
                <div class="border border-gray-200 rounded-lg p-5">
                    <p class="font-mono-tag text-xs text-gray-400 uppercase mb-1">Téléphone</p>
                    <p class="font-display font-semibold text-coffaci-violet">{{ $this->parametre->telephone_contact }}</p>
                </div>
            @endif

            @if ($this->parametre->whatsapp_contact)
                <div class="border border-gray-200 rounded-lg p-5">
                    <p class="font-mono-tag text-xs text-gray-400 uppercase mb-1">WhatsApp</p>
                    <p class="font-display font-semibold text-coffaci-violet">{{ $this->parametre->whatsapp_contact }}</p>
                </div>
            @endif

            @if ($this->parametre->email_contact)
                <div class="border border-gray-200 rounded-lg p-5">
                    <p class="font-mono-tag text-xs text-gray-400 uppercase mb-1">Email</p>
                    <p class="font-display font-semibold text-coffaci-violet">{{ $this->parametre->email_contact }}</p>
                </div>
            @endif

            @if ($this->parametre->facebook || $this->parametre->youtube)
                <div class="border border-gray-200 rounded-lg p-5">
                    <p class="font-mono-tag text-xs text-gray-400 uppercase mb-3">Réseaux sociaux</p>
                    <div class="flex gap-4">
                        @if ($this->parametre->facebook)
                            <a href="{{ $this->parametre->facebook }}" target="_blank" class="text-sm text-coffaci-turquoise hover:text-coffaci-violet transition">Facebook</a>
                        @endif
                        @if ($this->parametre->youtube)
                            <a href="{{ $this->parametre->youtube }}" target="_blank" class="text-sm text-coffaci-turquoise hover:text-coffaci-violet transition">YouTube</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>