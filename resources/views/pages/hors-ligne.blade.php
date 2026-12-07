<x-layouts.site :seo="$seo">
    <div class="max-w-md mx-auto px-4 py-20 text-center">
        <h1 class="font-display font-bold text-2xl text-primaire">Pas de connexion</h1>
        <p class="mt-4 text-gray-600 leading-relaxed">
            Cette page n'est pas encore disponible hors connexion.
            Vérifiez votre réseau : le site se rechargera dès que la connexion revient.
        </p>
        <button type="button" onclick="location.reload()"
            class="mt-8 inline-flex rounded-full bg-primaire px-6 py-3 text-sm font-bold text-white hover:bg-primaire-fonce">
            Réessayer
        </button>
    </div>
    <script>window.addEventListener('online', () => location.reload())</script>
</x-layouts.site>
