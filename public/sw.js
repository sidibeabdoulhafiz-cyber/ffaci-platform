// Service worker of the site: works offline for pages already visited, and
// shows the notifications sent from the admin.
const VERSION = 'coffaci-v1'
const HORS_LIGNE = '/hors-ligne'

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(VERSION).then((cache) => cache.addAll([HORS_LIGNE, '/icones/icone-192.png'])))
    self.skipWaiting()
})

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cles) => Promise.all(cles.filter((c) => c !== VERSION).map((c) => caches.delete(c))))
            .then(() => self.clients.claim()),
    )
})

self.addEventListener('fetch', (event) => {
    const requete = event.request
    if (requete.method !== 'GET') return
    const url = new URL(requete.url)
    if (url.origin !== self.location.origin) return
    // Never cache the admin, Livewire calls or private links.
    if (/^\/(admin|livewire|filament|inscription\/recu)/.test(url.pathname)) return

    // Pages: network first (always fresh), last copy or offline page when there is no network.
    if (requete.mode === 'navigate') {
        event.respondWith(
            fetch(requete)
                .then((reponse) => {
                    if (reponse.ok) {
                        const copie = reponse.clone()
                        caches.open(VERSION).then((cache) => cache.put(requete, copie))
                    }
                    return reponse
                })
                .catch(() => caches.match(requete).then((r) => r || caches.match(HORS_LIGNE))),
        )
        return
    }

    // Built assets, icons, fonts and photos: cache first (their names change when they change).
    if (/^\/(build|icones|fonts|storage)\//.test(url.pathname)) {
        event.respondWith(
            caches.match(requete).then((enCache) => enCache || fetch(requete).then((reponse) => {
                if (reponse.ok) {
                    const copie = reponse.clone()
                    caches.open(VERSION).then((cache) => cache.put(requete, copie))
                }
                return reponse
            })),
        )
    }
})

self.addEventListener('push', (event) => {
    let donnees = {}
    try { donnees = event.data ? event.data.json() : {} } catch { donnees = { message: event.data?.text() } }
    event.waitUntil(
        self.registration.showNotification(donnees.titre || 'COFFACI', {
            body: donnees.message || '',
            icon: '/icones/icone-192.png',
            badge: '/icones/icone-192.png',
            data: { lien: donnees.lien || '/' },
        }),
    )
})

self.addEventListener('notificationclick', (event) => {
    event.notification.close()
    const lien = event.notification.data?.lien || '/'
    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((fenetres) => {
            for (const f of fenetres) {
                if (f.url === lien && 'focus' in f) return f.focus()
            }
            return self.clients.openWindow(lien)
        }),
    )
})
