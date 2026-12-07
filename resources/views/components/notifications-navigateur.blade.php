@props(['mode' => 'invitation'])
{{-- Browser notifications. "invitation" = small card that appears from the 2nd page seen;
     "pied" = permanent switch in the footer. Nothing shows when the keys are not set. --}}
@php $cle = \App\Services\NotificationsNavigateur::clePublique(); @endphp
@if ($cle)
    @if ($mode === 'pied')
        <div x-data="notificationsNavigateur(@js($cle))" x-cloak x-show="etat !== 'indisponible'" {{ $attributes }}>
            <button type="button" x-show="etat === 'proposer'" @click="activer()" :disabled="occupe"
                class="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                Recevoir les annonces sur cet appareil
            </button>
            <p x-show="etat === 'actif'" class="text-sm text-white/80">
                Annonces activées sur cet appareil.
                <button type="button" @click="desactiver()" class="underline hover:text-white">Désactiver</button>
            </p>
            <p x-show="etat === 'refuse'" class="text-sm text-white/60">Notifications bloquées dans les réglages du navigateur.</p>
            <p x-show="etat === 'iphone'" class="text-sm text-white/70">Sur iPhone : Partager, puis « Sur l'écran d'accueil », pour recevoir les annonces.</p>
        </div>
    @else
        <div x-data="notificationsNavigateur(@js($cle))" x-init="inviter()" x-cloak x-show="visible"
            x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-4 opacity-0"
            x-transition:leave="transition duration-200 ease-in" x-transition:leave-end="translate-y-4 opacity-0"
            class="fixed inset-x-3 bottom-3 z-50 mx-auto max-w-md rounded-2xl bg-white p-4 shadow-2xl ring-1 ring-black/5 sm:right-4 sm:left-auto sm:mx-0"
            role="dialog" aria-labelledby="titre-notifications">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primaire/10 text-primaire">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <template x-if="etat !== 'actif'">
                        <div>
                            <p id="titre-notifications" class="font-display font-bold text-encre leading-tight">Ne manquez pas l'ouverture des inscriptions</p>
                            <p class="mt-1 text-sm text-gray-600" x-show="etat !== 'iphone'">Recevez les annonces importantes directement sur cet appareil. Aucune inscription requise.</p>
                            <p class="mt-1 text-sm text-gray-600" x-show="etat === 'iphone'">Sur iPhone, touchez Partager puis « Sur l'écran d'accueil ». Ouvrez ensuite le site depuis l'icône pour activer les annonces.</p>
                        </div>
                    </template>
                    <p x-show="etat === 'actif'" class="font-display font-bold text-green-700">C'est fait : vous serez prévenu(e).</p>
                    <div class="mt-3 flex gap-2" x-show="etat !== 'actif'">
                        <button type="button" x-show="etat === 'proposer'" @click="activer()" :disabled="occupe"
                            class="rounded-full bg-primaire px-4 py-2 text-sm font-bold text-white hover:bg-primaire-fonce disabled:opacity-60">Activer</button>
                        <button type="button" @click="plusTard()" class="rounded-full px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100">Plus tard</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
