@php
    $clair = $variante === 'clair';
@endphp
<div>
    <p class="font-dossard text-xs uppercase tracking-widest mb-4 {{ $clair ? 'text-coffaci-turquoise' : 'text-white/50' }}">Restez informé</p>

    @if ($envoye)
        <p class="text-sm leading-relaxed {{ $clair ? 'text-gray-700' : 'text-white/80' }}" role="status">
            Merci ! Un e-mail de confirmation vient de vous être envoyé. Cliquez sur le lien qu'il contient pour valider votre inscription.
        </p>
    @else
        <form wire:submit="inscrire" class="relative">
            <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                <label for="newsletter-entreprise-{{ $variante }}">Ne pas remplir ce champ</label>
                <input type="text" id="newsletter-entreprise-{{ $variante }}" wire:model="entreprise" tabindex="-1" autocomplete="off">
            </div>

            <label for="newsletter-email-{{ $variante }}" class="block text-sm mb-2 {{ $clair ? 'text-gray-700' : 'text-white/70' }}">
                Recevez par e-mail l'annonce de l'ouverture des inscriptions.
            </label>
            <div class="flex flex-col sm:flex-row {{ $clair ? '' : 'lg:flex-col xl:flex-row' }} gap-2">
                <input type="email" id="newsletter-email-{{ $variante }}" wire:model="email" autocomplete="email" required
                       placeholder="votre@email.com"
                       class="min-w-0 flex-1 rounded-md px-3 py-2.5 text-base focus:outline-none focus:ring-2 focus:ring-coffaci-turquoise {{ $clair ? 'border border-gray-300 bg-white text-gray-900' : 'bg-white/10 border border-white/20 text-white placeholder:text-white/40' }}">
                <button type="submit" wire:loading.attr="disabled" wire:target="inscrire"
                        class="rounded-md px-4 py-2.5 text-sm font-semibold transition disabled:opacity-50 {{ $clair ? 'bg-coffaci-violet text-white hover:bg-coffaci-violet-fonce' : 'bg-coffaci-turquoise text-coffaci-ink hover:bg-white' }}">
                    M'avertir
                </button>
            </div>
            @error('email') <p class="text-xs mt-2 {{ $clair ? 'text-red-600' : 'text-red-300' }}">{{ $message }}</p> @enderror
            <p class="text-xs mt-2 {{ $clair ? 'text-gray-500' : 'text-white/50' }}">Désinscription possible à tout moment, en un clic.</p>
        </form>
    @endif
</div>
