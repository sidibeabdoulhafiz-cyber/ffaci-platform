// Scroll reveal: elements marked data-reveal fade/slide in once visible.
// Skipped entirely for visitors who prefer reduced motion.
function initialiserReveal() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        return;
    }

    const elements = document.querySelectorAll('[data-reveal]:not(.est-visible)');
    if (!elements.length) return;

    document.documentElement.classList.add('js-reveal');

    const observateur = new IntersectionObserver((entrees) => {
        entrees.forEach((entree) => {
            if (entree.isIntersecting) {
                entree.target.classList.add('est-visible');
                observateur.unobserve(entree.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    elements.forEach((el) => {
        // Children of a [data-reveal-groupe] appear one after another.
        const groupe = el.closest('[data-reveal-groupe]');
        if (groupe) {
            const index = [...groupe.querySelectorAll('[data-reveal]')].indexOf(el);
            el.style.setProperty('--reveal-delai', `${Math.min(index, 6) * 80}ms`);
        }
        observateur.observe(el);
    });
}

document.addEventListener('DOMContentLoaded', initialiserReveal);
document.addEventListener('livewire:navigated', initialiserReveal);
document.addEventListener('livewire:init', () => {
    window.Livewire.hook('commit', ({ succeed }) => {
        succeed(() => requestAnimationFrame(initialiserReveal));
    });
});

// Tap a picture marked data-agrandir (or a picture inside an article) to see it full screen.
document.addEventListener('click', (e) => {
    const img = e.target.closest('img[data-agrandir], .article-contenu img');
    if (!img || img.closest('a')) return;

    const fond = document.createElement('div');
    fond.className = 'fixed inset-0 z-[80] bg-black/95 flex items-center justify-center p-3 cursor-zoom-out';
    fond.setAttribute('role', 'dialog');
    fond.setAttribute('aria-label', 'Photo agrandie');
    fond.innerHTML = '<button type="button" aria-label="Fermer" class="absolute top-3 right-3 w-11 h-11 rounded-full bg-white/15 text-white text-2xl leading-none">&times;</button>';
    const grande = document.createElement('img');
    grande.src = img.currentSrc || img.src;
    grande.alt = img.alt;
    grande.className = 'max-w-full max-h-full object-contain rounded-lg';
    fond.appendChild(grande);

    const fermer = () => { fond.remove(); document.documentElement.style.overflow = ''; document.removeEventListener('keydown', echap); };
    const echap = (ev) => ev.key === 'Escape' && fermer();
    fond.addEventListener('click', fermer);
    document.addEventListener('keydown', echap);
    document.documentElement.style.overflow = 'hidden';
    document.body.appendChild(fond);
    fond.querySelector('button').focus();
});

// Registration form: CNI scan (reading happens on the phone) and progress bar.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('scanCni', () => ({
        etat: 'attente', // attente | lecture | termine | erreur
        part: 0,
        message: '',
        apercu: null,
        trouves: 0,

        async choisir(evenement) {
            const fichier = evenement.target.files?.[0]
            evenement.target.value = ''
            if (!fichier) return
            if (!fichier.type.startsWith('image/')) {
                this.etat = 'erreur'
                this.message = 'Choisissez une photo de la carte (JPG ou PNG).'
                return
            }
            if (this.apercu) URL.revokeObjectURL(this.apercu)
            this.apercu = URL.createObjectURL(fichier)
            this.etat = 'lecture'
            this.part = 0
            try {
                const { lireCni } = await import('./cni/lecture.js')
                const r = await lireCni(fichier, (part, message) => { this.part = part; this.message = message })
                this.trouves = r.trouves
                if (r.trouves === 0) {
                    this.etat = 'erreur'
                    this.message = 'Aucune information lisible. Reprenez la photo bien à plat, sans reflet, la carte remplissant l\'image.'
                    return
                }
                await this.$wire.remplirDepuisScan(r)
                this.etat = 'termine'
            } catch (e) {
                console.error(e)
                this.etat = 'erreur'
                this.message = 'La lecture n\'a pas abouti. Réessayez avec une photo plus nette, ou remplissez le formulaire.'
            }
        },
    }))

    // Share of the required fields already filled, computed in the browser (no server round trip).
    window.Alpine.data('progressionInscription', () => ({
        faits: 0,
        total: 1,
        remplis: [],
        init() {
            this.calculer()
            this.$el.addEventListener('input', () => this.calculer())
            this.$el.addEventListener('change', () => this.calculer())
            window.Livewire?.hook('commit', ({ succeed }) => succeed(() => this.$nextTick(() => this.calculer())))
        },
        calculer() {
            const champs = [...this.$el.querySelectorAll('[data-requis]')]
            const noms = [...new Set(champs.map((c) => c.dataset.requis))]
            this.total = noms.length || 1
            this.remplis = noms.filter((n) => champs.some((c) => c.dataset.requis === n && (
                c.type === 'checkbox' || c.type === 'radio' ? c.checked : String(c.value).trim() !== ''
            )))
            this.faits = this.remplis.length
        },
        /** True when every listed field is filled (drives the step markers). */
        fait(...noms) { return noms.every((n) => this.remplis.includes(n)) },
        get pourcentage() { return Math.round((this.faits / this.total) * 100) },
    }))
})

// Installable app: the service worker gives offline pages and receives notifications.
if ('serviceWorker' in navigator && !location.pathname.startsWith('/admin')) {
    window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}))
}

// Browser notifications for visitors (news, registration opening…).
const base64EnOctets = (b64) => {
    const brut = atob((b64 + '='.repeat((4 - (b64.length % 4)) % 4)).replace(/-/g, '+').replace(/_/g, '/'))
    return Uint8Array.from(brut, (c) => c.charCodeAt(0))
}

document.addEventListener('alpine:init', () => {
    // Photo wheel (About page): the ring turns one step per wheel notch, swipe or key.
    window.Alpine.data('rouePhotos', (n) => ({
        i: 0,
        angle: 0,
        survol: false,
        cumul: 0,
        verrou: false,
        departX: null,
        init() {
            if (n < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
            setInterval(() => { if (!this.survol && !document.hidden) this.suivante() }, 4500)
        },
        tourner(sens) {
            this.angle -= sens * (360 / n)
            this.i = (this.i + sens + n) % n
        },
        suivante() { this.tourner(1) },
        precedente() { this.tourner(-1) },
        aller(k) {
            let ecart = (k - this.i + n) % n
            if (ecart > n / 2) ecart -= n
            this.angle -= ecart * (360 / n)
            this.i = k
        },
        molette(e) {
            e.preventDefault()
            this.cumul += Math.abs(e.deltaY) > Math.abs(e.deltaX) ? e.deltaY : e.deltaX
            if (this.verrou || Math.abs(this.cumul) < 40) return
            this.tourner(this.cumul > 0 ? 1 : -1)
            this.cumul = 0
            this.verrou = true
            setTimeout(() => (this.verrou = false), 350)
        },
        debutBalayage(e) { this.departX = e.changedTouches[0].clientX },
        finBalayage(e) {
            if (this.departX === null) return
            const dx = e.changedTouches[0].clientX - this.departX
            this.departX = null
            if (Math.abs(dx) > 40) this.tourner(dx < 0 ? 1 : -1)
        },
    }))

    window.Alpine.data('notificationsNavigateur', (cle) => ({
        // indisponible | iphone | proposer | actif | refuse
        etat: 'indisponible',
        occupe: false,
        visible: false,

        async init() {
            const iphone = /iphone|ipad|ipod/i.test(navigator.userAgent)
            const installe = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone
            if (!cle) return
            if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
                // On iPhone, notifications only work once the site is on the home screen.
                if (iphone && !installe) this.etat = 'iphone'
                return
            }
            if (Notification.permission === 'denied') { this.etat = 'refuse'; return }
            const enregistrement = await navigator.serviceWorker.ready
            const abonnement = await enregistrement.pushManager.getSubscription()
            this.etat = abonnement && Notification.permission === 'granted' ? 'actif' : 'proposer'
        },

        /** The small invitation: from the 2nd page seen, after a few seconds, not again for 30 days if closed. */
        inviter() {
            const vues = Number(localStorage.getItem('pages-vues') || 0) + 1
            localStorage.setItem('pages-vues', vues)
            const ferme = Number(localStorage.getItem('notifications-plus-tard') || 0)
            if (vues < 2 || Date.now() - ferme < 30 * 864e5) return
            setTimeout(() => { if (this.etat === 'proposer' || this.etat === 'iphone') this.visible = true }, 8000)
        },

        plusTard() {
            localStorage.setItem('notifications-plus-tard', Date.now())
            this.visible = false
        },

        async activer() {
            this.occupe = true
            try {
                const permission = await Notification.requestPermission()
                if (permission !== 'granted') { this.etat = permission === 'denied' ? 'refuse' : 'proposer'; return }
                const enregistrement = await navigator.serviceWorker.ready
                const abonnement = (await enregistrement.pushManager.getSubscription())
                    || await enregistrement.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: base64EnOctets(cle) })
                await this.envoyer('POST', abonnement.toJSON())
                this.etat = 'actif'
                setTimeout(() => { this.visible = false }, 2500)
            } catch (e) {
                console.error(e)
            } finally {
                this.occupe = false
            }
        },

        async desactiver() {
            this.occupe = true
            try {
                const enregistrement = await navigator.serviceWorker.ready
                const abonnement = await enregistrement.pushManager.getSubscription()
                if (abonnement) {
                    await this.envoyer('DELETE', { endpoint: abonnement.endpoint })
                    await abonnement.unsubscribe()
                }
                this.etat = 'proposer'
            } finally {
                this.occupe = false
            }
        },

        envoyer(methode, corps) {
            return fetch('/notifications/abonnement', {
                method: methode,
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify(corps),
            }).then((r) => { if (!r.ok) throw new Error('abonnement ' + r.status) })
        },
    }))
})
