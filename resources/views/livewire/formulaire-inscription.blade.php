<div class="max-w-lg mx-auto px-4 py-10 md:py-16">

    @if ($inscriptionReussie)
        {{-- ============================ --}}
        {{-- CONFIRMATION: the registration code comes first. --}}
        {{-- ============================ --}}
        <div class="text-center" x-data="{ copie: false, copier() { navigator.clipboard?.writeText(@js($numeroInscription)); this.copie = true; setTimeout(() => this.copie = false, 2000) } }">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-600 text-white shadow-lg shadow-green-600/30 motion-safe:animate-[pop_.4s_ease-out]">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
            </div>
            <h1 class="mt-5 font-display text-2xl font-bold text-encre md:text-3xl">C'est validé, {{ $prenom }} !</h1>
            <p class="mt-2 text-gray-600">
                Vous êtes inscrit(e) à la {{ $this->edition?->nom }} édition{{ $parcoursInscrit ? ', '.$parcoursInscrit : '' }}.
            </p>

            {{-- Ticket --}}
            <div class="relative mt-8 overflow-hidden rounded-3xl bg-primaire text-white shadow-2xl shadow-primaire/30">
                <div class="px-6 pt-7 pb-6">
                    <p class="font-mono-tag text-xs uppercase tracking-[0.2em] text-white/70">Votre code d'inscription</p>
                    <p class="mt-3 select-all whitespace-nowrap font-display text-[1.6rem] font-extrabold tracking-wide min-[400px]:text-3xl sm:text-4xl">{{ $numeroInscription }}</p>
                    <button type="button" @click="copier()"
                        class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/15 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/25">
                        <svg x-show="!copie" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 012-2h10"/></svg>
                        <svg x-show="copie" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="copie ? 'Code copié' : 'Copier le code'">Copier le code</span>
                    </button>
                </div>
                {{-- Perforation --}}
                <div class="relative flex items-center" aria-hidden="true">
                    <span class="absolute -left-3 h-6 w-6 rounded-full bg-papier"></span>
                    <span class="mx-5 w-full border-t-2 border-dashed border-white/25"></span>
                    <span class="absolute -right-3 h-6 w-6 rounded-full bg-papier"></span>
                </div>
                <div class="px-6 py-5">
                    @if ($lienRecu)
                        <a href="{{ $lienRecu }}" download
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-accent px-6 py-3.5 text-sm font-bold text-encre transition hover:brightness-95">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/></svg>
                            Télécharger mon reçu
                        </a>
                    @endif
                    <p class="mt-3 text-xs text-white/70">Le code vous sera demandé au retrait de votre languette.</p>
                </div>
            </div>

            <x-groupe-whatsapp class="mt-6 text-left" />

            <div class="mt-8">
                <p class="text-sm font-semibold text-gray-700">Invitez vos proches à courir avec vous</p>
                <x-partage :url="route('inscription')"
                           titre="Je participe aux Foulées des Forces Armées de Côte d'Ivoire ! Inscris-toi aussi :"
                           class="mt-3 justify-center" />
            </div>

            <a href="{{ route('accueil') }}" class="mt-8 inline-block text-sm font-semibold text-primaire underline-offset-4 hover:underline">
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

        <x-page-facebook class="mt-8" />

        <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">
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

        <div class="text-center mb-6">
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
        {{-- LECTURE DE LA CNI (facultatif) --}}
        {{-- Read in the browser: the photo never leaves the phone. --}}
        {{-- ============================ --}}
        <div wire:ignore x-data="scanCni" class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 sm:p-5">
            <div class="flex items-center gap-4">
                <div class="relative h-14 w-20 shrink-0 overflow-hidden rounded-lg bg-papier ring-1 ring-gray-200">
                    <template x-if="apercu"><img :src="apercu" alt="" class="h-full w-full object-cover"></template>
                    <div x-show="!apercu" class="absolute inset-2 rounded border-2 border-dashed border-primaire/40"></div>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="font-display font-bold text-gray-800 leading-tight">Gagnez du temps avec votre CNI</p>
                    <p class="text-xs text-gray-500 mt-0.5" x-show="etat === 'attente'">Photographiez le recto : nom, prénom, date de naissance et sexe se remplissent seuls.</p>
                    <p class="text-xs text-gray-600 mt-0.5" x-show="etat === 'lecture'" x-text="message" x-cloak></p>
                    <p class="text-xs text-green-700 mt-0.5 font-medium" x-show="etat === 'termine'" x-cloak>Carte lue. Vérifiez les champs ci-dessous.</p>
                    <p class="text-xs text-red-600 mt-0.5" x-show="etat === 'erreur'" x-text="message" x-cloak></p>
                </div>
            </div>

            <div x-show="etat === 'lecture'" x-cloak class="mt-4 h-1.5 overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="Lecture de la carte">
                <div class="h-full rounded-full bg-accent transition-all duration-300" :style="`width: ${Math.round(part * 100)}%`"></div>
            </div>

            <label x-show="etat !== 'lecture'"
                class="mt-4 flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-primaire/30 px-5 py-3 text-sm font-semibold text-primaire transition hover:bg-primaire hover:text-white">
                <input type="file" accept="image/*" capture="environment" class="sr-only" @change="choisir($event)">
                <span x-text="etat === 'attente' ? 'Prendre la carte en photo' : 'Reprendre une photo'">Prendre la carte en photo</span>
            </label>

            <details class="mt-3 text-xs text-gray-500" x-show="etat !== 'termine'">
                <summary class="cursor-pointer select-none">Conseils pour une bonne lecture</summary>
                <ul class="mt-2 space-y-1 pl-4 list-disc">
                    <li>Posez la carte à plat sur un fond sombre, bien éclairée, sans flash.</li>
                    <li>Cadrez la carte entière, qu'elle remplisse presque toute la photo.</li>
                    <li>Évitez les reflets sur la partie plastifiée.</li>
                    <li>Le verso (les 3 lignes de chiffres et de lettres) fonctionne aussi.</li>
                </ul>
                <p class="mt-2">La photo est lue sur votre téléphone et n'est jamais envoyée ni conservée.</p>
            </details>
        </div>

        @error('general')
            <div class="border border-red-200 bg-red-50 text-red-600 text-sm rounded-xl p-4 mb-6">
                {{ $message }}
            </div>
        @enderror

        @php
            $champ = 'mt-1.5 w-full rounded-xl border-0 bg-gray-100 px-4 py-3 text-base text-encre transition placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent';
            $libelle = 'text-sm font-semibold text-gray-700';
            $erreur = 'text-xs text-red-500 mt-1';
        @endphp

        <form wire:submit="inscrire" x-data="progressionInscription" class="-mx-4 bg-white px-4 pb-6 sm:mx-0 sm:rounded-3xl sm:p-6 sm:ring-1 sm:ring-gray-200 sm:shadow-sm" novalidate>

            {{-- Stepper + bar, kept in view while scrolling. All steps stay on one page. --}}
            @php
                $etapes = [
                    ['Vous', "'nom','prenom','sexe'"],
                    ['Votre course', "'parcours'"],
                    ['Vous joindre', "'whatsapp','pays','consentement'"],
                ];
            @endphp
            <div class="sticky top-16 md:top-20 z-30 -mx-4 sm:-mx-6 bg-white/95 px-4 sm:px-6 pt-3 pb-3 backdrop-blur sm:rounded-t-3xl">
                <ol class="flex items-start justify-between gap-2">
                    @foreach ($etapes as $i => [$nomEtape, $champsEtape])
                        <li class="flex flex-1 flex-col items-center gap-1 text-center">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold transition"
                                :class="fait({{ $champsEtape }}) ? 'bg-green-600 text-white' : 'bg-accent/15 text-encre'">
                                <span x-show="!fait({{ $champsEtape }})">{{ $i + 1 }}</span>
                                <svg x-show="fait({{ $champsEtape }})" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-[11px] font-semibold text-gray-600">{{ $nomEtape }}</span>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="Progression de l'inscription"
                    :aria-valuenow="pourcentage" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-accent transition-[width] duration-500 ease-out"
                        :class="pourcentage === 100 && 'bg-green-600!'" :style="`width: ${pourcentage}%`" style="width: 0"></div>
                </div>
                <p class="mt-1.5 text-right text-[11px] font-semibold text-gray-500">
                    <span wire:loading.remove wire:target="inscrire" x-text="pourcentage === 100 ? 'Prêt à valider' : pourcentage + ' % complété'"></span>
                    <span wire:loading wire:target="inscrire" class="text-primaire">Inscription en cours…</span>
                </p>
            </div>

            @if ($champsPreRemplis)
                <div class="mt-4 rounded-xl bg-green-50 p-4 text-sm text-green-800">
                    Informations reprises de votre carte. Vérifiez-les, puis complétez le reste.
                </div>
            @endif

            {{-- 1. Vous --}}
            <section class="mt-6 space-y-4" aria-labelledby="etape-1">
                <h2 id="etape-1" class="font-display text-base font-bold text-encre">1. Vous</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="nom" class="{{ $libelle }}">Nom</label>
                        <input id="nom" type="text" wire:model="nom" data-requis="nom" autocomplete="family-name" autocapitalize="characters" class="{{ $champ }}">
                        @error('nom') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="prenom" class="{{ $libelle }}">Prénom(s)</label>
                        <input id="prenom" type="text" wire:model="prenom" data-requis="prenom" autocomplete="given-name" autocapitalize="words" class="{{ $champ }}">
                        @error('prenom') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <fieldset>
                    <legend class="{{ $libelle }}">Sexe</legend>
                    <div class="grid grid-cols-2 gap-3 mt-1.5">
                        @foreach ($this->sexeOptions as $option)
                            @php $valeur = $option->value ?? $option->name; @endphp
                            <label for="sexe_{{ $valeur }}" @class([
                                'flex items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold cursor-pointer transition has-focus-visible:ring-2 has-focus-visible:ring-accent',
                                'bg-primaire text-white' => $sexe === $valeur,
                                'bg-gray-100 text-gray-700 hover:bg-gray-200' => $sexe !== $valeur,
                            ])>
                                <input type="radio" id="sexe_{{ $valeur }}" wire:model.live="sexe" data-requis="sexe" value="{{ $valeur }}" class="sr-only">
                                {{ ucfirst($valeur) }}
                            </label>
                        @endforeach
                    </div>
                    @error('sexe') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </fieldset>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="date_naissance" class="{{ $libelle }}">Naissance <span class="font-normal text-gray-400">(facultatif)</span></label>
                        <input id="date_naissance" type="date" wire:model.live="date_naissance" class="{{ $champ }}">
                        @if ($this->age !== null)
                            <p class="text-xs text-gray-500 mt-1">{{ $this->age }} ans</p>
                        @endif
                        @error('date_naissance') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="numero_cni" class="{{ $libelle }}">N° CNI <span class="font-normal text-gray-400">(facultatif)</span></label>
                        <input id="numero_cni" type="text" wire:model="numero_cni" placeholder="CI000000000" autocapitalize="characters" class="{{ $champ }}">
                        @error('numero_cni') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- 2. Votre course: the automatic choice is pre-selected and can be changed. --}}
            <section class="mt-8 space-y-3" aria-labelledby="etape-2">
                <h2 id="etape-2" class="font-display text-base font-bold text-encre">2. Votre course</h2>
                <fieldset class="grid gap-2.5">
                    <legend class="sr-only">Parcours</legend>
                    @foreach ($this->parcoursListe as $parcours)
                        @php $choisi = (int) $parcours_id === $parcours->id; @endphp
                        <label for="parcours_{{ $parcours->id }}" @class([
                            'flex items-center gap-4 rounded-2xl p-3 cursor-pointer transition has-focus-visible:ring-2 has-focus-visible:ring-accent',
                            'bg-primaire text-white shadow-lg shadow-primaire/20' => $choisi,
                            'bg-gray-100 hover:bg-gray-200' => ! $choisi,
                        ])>
                            <input type="radio" id="parcours_{{ $parcours->id }}" wire:model.live="parcours_id" data-requis="parcours" value="{{ $parcours->id }}" class="sr-only">
                            <span @class([
                                'flex h-12 w-16 shrink-0 items-center justify-center rounded-xl font-display text-lg font-extrabold leading-none',
                                'bg-white/15 text-white' => $choisi,
                                'bg-white text-primaire' => ! $choisi,
                            ])>{{ $parcours->distanceAffichee() }}</span>
                            <span class="min-w-0">
                                <span class="block text-sm font-bold">{{ $parcours->nom }}</span>
                                @if ($public = $parcours->publicAffiche())
                                    <span @class(['block text-xs leading-snug', 'text-white/80' => $choisi, 'text-gray-500' => ! $choisi])>{{ $public }}</span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </fieldset>
                @error('parcours_id') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
            </section>

            {{-- 3. Vous joindre --}}
            <section class="mt-8 space-y-4" aria-labelledby="etape-3">
                <h2 id="etape-3" class="font-display text-base font-bold text-encre">3. Vous joindre</h2>
                {{-- Nationality first: it sets the dialling code of the WhatsApp number at once (no server round trip). --}}
                <div x-data="{
                        indicatif: '',
                        max: 12,
                        exemple: '',
                        lire() {
                            const o = this.$refs.pays.selectedOptions[0]
                            this.indicatif = o?.dataset.indicatif || ''
                            this.max = Number(o?.dataset.max || 12)
                            this.exemple = o?.dataset.exemple || ''
                        },
                        // Digits only; length capped by the country (16 when typed with its own +code).
                        chiffres(e) {
                            const v = e.target.value
                            const plus = v.trim().startsWith('+')
                            const propre = (plus ? '+' : '') + v.replace(/\D/g, '').slice(0, plus ? 15 : this.max)
                            if (propre !== v) e.target.value = propre
                        },
                    }" x-init="$nextTick(() => lire())" class="space-y-4">
                    <div>
                        <label for="pays_id" class="{{ $libelle }}">Nationalité</label>
                        <select id="pays_id" x-ref="pays" @change="lire()" wire:model.live="pays_id" data-requis="pays" class="{{ $champ }}">
                            <option value="">Sélectionnez…</option>
                            @foreach ($this->paysListe as $pays)
                                <option value="{{ $pays->id }}" data-indicatif="{{ $pays->indicatif_telephone }}"
                                    data-max="{{ \App\Support\Telephone::longueurMax($pays->code_iso) }}"
                                    data-exemple="{{ \App\Support\Telephone::exemple($pays->code_iso) }}">{{ $pays->nom }}</option>
                            @endforeach
                        </select>
                        @error('pays_id') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="whatsapp" class="{{ $libelle }}">Numéro WhatsApp</label>
                        <div @class([
                            'mt-1.5 flex items-stretch overflow-hidden rounded-xl bg-gray-100 transition focus-within:bg-white focus-within:ring-2 focus-within:ring-accent',
                            'ring-2 ring-red-400' => $errors->has('whatsapp'),
                        ])>
                            <span x-show="indicatif" x-text="indicatif"
                                class="flex shrink-0 items-center border-r border-gray-200 px-3 text-base font-semibold text-gray-700">{{ $this->paysChoisi?->indicatif_telephone }}</span>
                            <input id="whatsapp" type="tel" wire:model.blur="whatsapp" data-requis="whatsapp"
                                @input="chiffres($event)" maxlength="16"
                                :placeholder="exemple || 'Votre numéro'" placeholder="{{ \App\Support\Telephone::exemple($this->paysChoisi?->code_iso) }}"
                                autocomplete="tel-national" inputmode="tel"
                                class="w-full min-w-0 border-0 bg-transparent px-4 py-3 text-base tracking-wide text-encre placeholder:text-gray-400 focus:outline-none focus:ring-0"
                                aria-describedby="aide-whatsapp">
                        </div>
                        @error('whatsapp')
                            <p class="{{ $erreur }}">{{ $message }}</p>
                        @else
                            <p id="aide-whatsapp" class="text-xs text-gray-500 mt-1">Votre reçu et les informations de la course arrivent sur ce numéro.</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="{{ $libelle }}">E-mail <span class="font-normal text-gray-400">(facultatif)</span></label>
                    <input id="email" type="email" wire:model.blur="email" autocomplete="email" inputmode="email" autocapitalize="off" spellcheck="false"
                        placeholder="nom@exemple.com" @class([$champ, 'ring-2 ring-red-400' => $errors->has('email')])>
                    @error('email') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3 pt-1">
                    <div>
                        <label for="consentement" class="flex items-start gap-3 text-sm text-gray-600 leading-relaxed cursor-pointer">
                            <input type="checkbox" id="consentement" wire:model="consentement" data-requis="consentement"
                                class="mt-0.5 w-5 h-5 shrink-0 rounded border-gray-300 text-primaire focus:ring-accent">
                            <span>
                                J'accepte que les informations saisies soient utilisées par le {{ \App\Models\ParametreSite::current()->nom_plateforme }}
                                pour gérer mon inscription et l'organisation de la course.
                                <a href="{{ route('legal', 'confidentialite') }}" class="underline" target="_blank">Politique de confidentialité</a>.
                            </span>
                        </label>
                        @error('consentement') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>

                    <label for="accepte_communications" class="flex items-start gap-3 text-sm text-gray-600 leading-relaxed cursor-pointer">
                        <input type="checkbox" id="accepte_communications" wire:model="accepte_communications"
                            class="mt-0.5 w-5 h-5 shrink-0 rounded border-gray-300 text-primaire focus:ring-accent">
                        <span>Je souhaite être prévenu(e) de l'ouverture des inscriptions des prochaines éditions.</span>
                    </label>
                </div>
            </section>

            <button type="submit" wire:loading.attr="disabled" wire:target="inscrire"
                class="mt-8 w-full rounded-full bg-accent px-6 py-4 text-base font-bold text-encre shadow-lg shadow-accent/30 transition hover:brightness-95 disabled:opacity-60">
                <span wire:loading.remove wire:target="inscrire">Valider mon inscription</span>
                <span wire:loading wire:target="inscrire" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    Inscription en cours…
                </span>
            </button>
        </form>
    @endif
</div>
