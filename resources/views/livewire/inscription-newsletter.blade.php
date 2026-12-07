<div>
    <p class="font-dossard text-xs uppercase tracking-widest text-white/50 mb-4">Restez informé</p>

    @if ($envoye)
        <p class="text-sm text-white/80 leading-relaxed" role="status">
            Merci ! Un e-mail de confirmation vient de vous être envoyé. Cliquez sur le lien qu'il contient pour valider votre inscription.
        </p>
    @else
        <form wire:submit="inscrire" class="relative">
            <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                <label for="newsletter-entreprise">Ne pas remplir ce champ</label>
                <input type="text" id="newsletter-entreprise" wire:model="entreprise" tabindex="-1" autocomplete="off">
            </div>

            <label for="newsletter-email" class="block text-sm text-white/70 mb-2">
                Recevez les annonces des prochaines éditions par e-mail.
            </label>
            <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-2">
                <input type="email" id="newsletter-email" wire:model="email" autocomplete="email" required
                       placeholder="votre@email.com"
                       class="min-w-0 flex-1 rounded-md bg-white/10 border border-white/20 px-3 py-2.5 text-base text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-coffaci-turquoise">
                <button type="submit" wire:loading.attr="disabled" wire:target="inscrire"
                        class="rounded-md bg-coffaci-turquoise px-4 py-2.5 text-sm font-semibold text-coffaci-ink hover:bg-white transition disabled:opacity-50">
                    S'inscrire
                </button>
            </div>
            @error('email') <p class="text-xs text-red-300 mt-2">{{ $message }}</p> @enderror
            <p class="text-xs text-white/50 mt-2">Désinscription possible à tout moment, en un clic.</p>
        </form>
    @endif
</div>
