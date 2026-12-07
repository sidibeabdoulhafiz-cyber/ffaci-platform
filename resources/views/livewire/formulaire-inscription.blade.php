<div class="max-w-lg mx-auto px-4 py-10 md:py-16">

    @if ($inscriptionReussie)
        {{-- ============================ --}}
        {{-- CONFIRMATION                  --}}
        {{-- ============================ --}}
        <div class="text-center">
            <div class="w-16 h-16 rounded-full bg-green-50 text-green-600 flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="font-display font-bold text-2xl text-gray-800 mb-2">
                Inscription confirmée
            </h1>
            <p class="text-gray-500 mb-8">
                Merci {{ $prenom }}, votre inscription à la Foulée FFACI a bien été enregistrée.
            </p>

            <div class="border-2 border-dashed border-accent rounded-lg p-6 bg-accent/10 mb-8">
                <p class="font-mono-tag text-xs text-gray-500 uppercase mb-2">Votre numéro d'inscription</p>
                <p class="font-display font-bold text-2xl text-gray-800 tracking-wide">
                    {{ $numeroInscription }}
                </p>
            </div>

            <p class="text-sm text-gray-500 leading-relaxed mb-8">
                Conservez précieusement ce numéro.
                Vous serez contacté via WhatsApp
                pour toute information relative à votre participation.
            </p>

            <x-groupe-whatsapp class="mb-8 text-left" />

            <p class="text-sm font-medium text-gray-700 mb-3">Invitez vos proches à courir avec vous</p>
            <x-partage :url="route('inscription')"
                       titre="Je participe aux Foulées des Forces Armées de Côte d'Ivoire ! Inscris-toi aussi :"
                       class="justify-center mb-8" />

            <a href="{{ route('accueil') }}"
                class="inline-block bg-primaire text-white font-medium px-6 py-3 rounded-md text-sm hover:bg-primaire-fonce transition">
                Retour à l'accueil
            </a>
        </div>
    @elseif (! $this->ouvertes)
        {{-- ============================ --}}
        {{-- INSCRIPTIONS FERMÉES          --}}
        {{-- ============================ --}}
        <div class="text-center" data-reveal>
            <span class="inline-flex items-center gap-2 font-mono-tag text-xs uppercase tracking-wider text-primaire border border-primaire/30 px-4 py-1.5 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-primaire"></span>
                Inscriptions fermées
            </span>
            <h1 class="font-display font-bold text-2xl md:text-3xl text-primaire mt-5 leading-tight">
                Inscription aux Foulées des Forces Armées de Côte d'Ivoire
            </h1>
            <div class="mt-4 text-gray-600 leading-relaxed">
                @if ($this->edition?->message_inscriptions_fermees)
                    {!! nl2br(e($this->edition->message_inscriptions_fermees)) !!}
                @elseif ($this->edition && ! $this->edition->estTerminee())
                    Les inscriptions pour la {{ $this->edition->nom }} édition sont closes. Merci pour votre engouement !
                @else
                    Les inscriptions à la prochaine édition ne sont pas encore ouvertes.
                    Soyez parmi les premiers informés de leur ouverture.
                @endif
            </div>
        </div>

        <div class="mt-8 rounded-xl border border-gray-200 bg-white p-5">
            <livewire:inscription-newsletter variante="clair" />
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-3 text-sm">
            <a href="{{ route('programme') }}" class="font-semibold text-primaire underline-offset-4 hover:underline">Voir le programme</a>
            <span class="text-gray-300" aria-hidden="true">·</span>
            <a href="{{ route('actualites') }}" class="font-semibold text-primaire underline-offset-4 hover:underline">Lire les actualités</a>
        </div>
    @else
        @if ($photos = \App\Models\Contenu::liste('accueil.photos'))
            {{-- Past editions: a small, quiet cross-fade; loads after the form, never re-rendered. --}}
            <figure class="mb-8">
                <x-photos-defilantes :photos="$photos" intervalle="5000" class="h-32 sm:h-40 rounded-2xl" />
                <figcaption class="mt-2 text-xs text-gray-500 text-center">Souvenirs des éditions précédentes</figcaption>
            </figure>
        @endif

        <div class="text-center mb-8">
            <span class="font-mono-tag text-xs tracking-widest text-accent uppercase">
                {{ $this->edition->nom }} édition · {{ $this->edition->annee }}
            </span>
            <h1 class="font-display font-bold text-2xl md:text-3xl text-primaire mt-2 leading-tight">
                Inscription aux Foulées des Forces Armées de Côte d'Ivoire
            </h1>
            <p class="text-sm text-gray-500 mt-3">Moins d'une minute suffit.</p>
            @if ($this->edition->cloture_inscriptions_at)
                <p class="text-sm text-gray-600 mt-1">
                    Clôture des inscriptions le {{ $this->edition->cloture_inscriptions_at->translatedFormat('d F Y à H\hi') }}.
                </p>
            @endif
        </div>

        {{-- ============================ --}}
        {{-- CHOIX DU MODE D'INSCRIPTION   --}}
        {{-- ============================ --}}
        <div class="grid grid-cols-2 gap-3 mb-6">
            <button type="button" wire:click="choisirMode('classique')"
                class="border rounded-lg py-3 px-4 text-sm font-medium transition
                {{ $modeInscription === 'classique' ? 'border-primaire bg-primaire/5 text-gray-800' : 'border-gray-300 text-gray-500' }}">
                Inscription classique
            </button>
            <button type="button" wire:click="choisirMode('rapide')"
                class="border rounded-lg py-3 px-4 text-sm font-medium transition
                {{ $modeInscription === 'rapide' ? 'border-accent bg-accent/10 text-gray-800' : 'border-gray-300 text-gray-500' }}">
                ⚡ Scan de CNI (rapide)
            </button>
        </div>

        @if ($champsPreRemplis)
            <div class="border border-green-200 bg-green-50 text-green-700 text-sm rounded-md p-4 mb-6">
                Vos informations ont été pré-remplies depuis votre CNI. Vérifiez-les avant de valider.
            </div>
        @endif

        @if ($modeInscription === 'rapide')
            {{-- ============================ --}}
            {{-- MODULE SCAN CNI               --}}
            {{-- ============================ --}}
            <div class="border border-gray-200 rounded-lg p-6 text-center mb-6">
                <div
                    class="w-14 h-14 rounded-full bg-accent/10 text-primaire flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 9a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12a2 2 0 104 0 2 2 0 00-4 0z" />
                    </svg>
                </div>

                <h2 class="font-display font-semibold text-gray-800 mb-1">Scannez votre CNI</h2>
                <p class="text-sm text-gray-500 mb-5">Vos informations seront extraites automatiquement</p>

                <input type="file" id="photoCni" wire:model="photoCni" accept="image/*" capture="environment"
                    class="hidden">
                <label for="photoCni"
                    class="inline-block border border-gray-300 rounded-md px-6 py-2.5 text-sm font-medium text-gray-700 cursor-pointer hover:border-accent transition">
                    Prendre une photo / choisir un fichier
                </label>

                @if ($photoCni)
                    <div class="mt-4">
                        <img src="{{ $photoCni->temporaryUrl() }}"
                            class="max-h-48 mx-auto rounded-md border border-gray-200">
                    </div>
                @endif

                @error('photoCni')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

                @if ($erreurScan)
                    <div class="border border-red-200 bg-red-50 text-red-600 text-sm rounded-md p-4 mt-4 text-left">
                        {{ $erreurScan }}
                        <p class="mt-1 text-xs text-red-500">Vous pouvez reprendre une photo ou basculer en inscription
                            classique.</p>
                    </div>
                @endif

                @if ($photoCni)
                    <button type="button" wire:click="analyserCni" wire:loading.attr="disabled"
                        wire:target="analyserCni"
                        class="w-full bg-primaire text-white font-medium px-6 py-3 rounded-md text-sm hover:bg-primaire-fonce transition disabled:opacity-50 mt-4">
                        <span wire:loading.remove wire:target="analyserCni">Analyser ma CNI</span>
                        <span wire:loading wire:target="analyserCni">Analyse en cours...</span>
                    </button>
                @endif
            </div>
        @endif
        {{-- ============================ --}}
        {{-- FORMULAIRE                    --}}
        {{-- ============================ --}}

        @error('general')
            <div class="border border-red-200 bg-red-50 text-red-600 text-sm rounded-md p-4 mb-6">
                {{ $message }}
            </div>
        @enderror

        <form wire:submit="inscrire" class="space-y-4">

            {{-- Nom / Prénom --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" wire:model="nom" autocomplete="family-name"
                        class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                    @error('nom')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Prénom</label>
                    <input type="text" wire:model="prenom" autocomplete="given-name"
                        class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                    @error('prenom')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Nationalité --}}
            <div>
                <label class="text-sm font-medium text-gray-700">Nationalité</label>
                <select wire:model="pays_id"
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                    <option value="">Sélectionnez...</option>
                    @foreach ($this->paysListe as $pays)
                        <option value="{{ $pays->id }}">{{ $pays->nom }}</option>
                    @endforeach
                </select>
                @error('pays_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- WhatsApp — mis en avant --}}
            <div>
                <label class="text-sm font-medium text-gray-700 flex items-center gap-1.5">
                    Numéro WhatsApp
                    <span class="font-mono-tag text-[10px] bg-green-50 text-green-700 px-1.5 py-0.5 rounded">
                        Canal principal
                    </span>
                </label>
                <input type="tel" wire:model="whatsapp" placeholder="Ex: 0700000000" autocomplete="tel"
                    inputmode="tel"
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-xs text-gray-400 mt-1">Vous serez contacté uniquement via ce numéro.</p>
                @error('whatsapp')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Sexe — version robuste avec radio visible --}}
            <div>
                <label class="text-sm font-medium text-gray-700">Sexe</label>
                <div class="grid grid-cols-2 gap-3 mt-1">
                    @foreach ($this->sexeOptions as $option)
                        @php $valeur = $option->value ?? $option->name; @endphp
                        <label for="sexe_{{ $valeur }}"
                            class="flex items-center gap-3 border rounded-md px-4 py-3 text-sm cursor-pointer transition
                                   {{ $sexe === $valeur ? 'border-primaire bg-green-50 text-gray-800 font-medium' : 'border-gray-300 text-gray-600 hover:border-gray-400' }}">
                            <input type="radio" id="sexe_{{ $valeur }}" wire:model.live="sexe"
                                value="{{ $valeur }}"
                                class="w-4 h-4 text-primaire focus:ring-accent border-gray-300">
                            {{ ucfirst($valeur) }}
                        </label>
                    @endforeach
                </div>
                @error('sexe')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Parcours --}}
            <div>
                <label class="text-sm font-medium text-gray-700">Parcours</label>
                <select wire:model="parcours_id"
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                    <option value="">Sélectionnez...</option>
                    @foreach ($this->parcoursListe as $parcours)
                        <option value="{{ $parcours->id }}">
                            {{ $parcours->nom }}
                        </option>
                    @endforeach
                </select>
                @error('parcours_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Facultatifs --}}
            <details class="border border-gray-200 rounded-md">
                <summary class="px-4 py-3 text-sm font-medium text-gray-600 cursor-pointer select-none">
                    Informations complémentaires (facultatif)
                </summary>
                <div class="px-4 pb-4 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Numéro de CNI (facultatif)</label>
                        <input type="text" wire:model="numero_cni" placeholder="CI006043068"
                            class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                        @error('numero_cni')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <input type="email" wire:model="email" autocomplete="email"
                            class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                        @error('email')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Date de naissance</label>
                        <input type="date" wire:model.live="date_naissance"
                            class="mt-1 w-full border border-gray-300 rounded-md px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                        @if ($this->age !== null)
                            <p class="text-xs text-gray-400 mt-1">Âge calculé : {{ $this->age }} ans</p>
                        @endif
                        @error('date_naissance')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </details>

            <div>
                <label for="consentement" class="flex items-start gap-3 text-sm text-gray-600 leading-relaxed cursor-pointer">
                    <input type="checkbox" id="consentement" wire:model="consentement"
                        class="mt-0.5 w-5 h-5 shrink-0 rounded border-gray-300 text-primaire focus:ring-accent">
                    <span>
                        J'accepte que les informations saisies soient utilisées par le {{ \App\Models\ParametreSite::current()->nom_plateforme }}
                        pour gérer mon inscription et l'organisation de la course.
                    </span>
                </label>
                @error('consentement')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-2 ml-8">
                    En savoir plus : <a href="{{ route('legal', 'confidentialite') }}" class="underline" target="_blank">politique de confidentialité</a>.
                </p>
            </div>

            <label for="accepte_communications" class="flex items-start gap-3 text-sm text-gray-600 leading-relaxed cursor-pointer">
                <input type="checkbox" id="accepte_communications" wire:model="accepte_communications"
                    class="mt-0.5 w-5 h-5 shrink-0 rounded border-gray-300 text-primaire focus:ring-accent">
                <span>Je souhaite être prévenu(e) de l'ouverture des inscriptions des prochaines éditions (e-mail ou WhatsApp).</span>
            </label>

            <button type="submit" wire:loading.attr="disabled" wire:target="inscrire"
                class="w-full bg-primaire text-white font-semibold px-6 py-4 rounded-md text-base hover:bg-primaire-fonce transition disabled:opacity-50 mt-2">
                <span wire:loading.remove wire:target="inscrire">Valider mon inscription</span>
                <span wire:loading wire:target="inscrire">Inscription en cours...</span>
            </button>
        </form>
    @endif
</div>
