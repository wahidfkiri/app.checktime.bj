/*
 * Service worker de Presencia.
 *
 * Règle de confidentialité : aucune page ni donnée (HTML, JSON, PDF) n'est
 * conservée sur l'appareil. Seuls les fichiers techniques (styles, scripts,
 * polices, icônes) et la page « hors connexion » sont mis en cache.
 *
 * Changer VERSION à chaque modification de ce fichier ou de offline.html.
 */
const VERSION = 'v1';
const CACHE = `presencia-${VERSION}`;
const OFFLINE_URL = '/offline.html';
const PRECACHE = [OFFLINE_URL, '/pwa/icons/icon-192.png'];

// Fichiers locaux pouvant être mis en cache. /storage (documents) en est exclu.
const LOCAL_ASSETS = /^\/(assets|pwa|build)\/.+\.(css|js|woff2?|ttf|png|jpe?g|svg|webp|ico)$/i;
const CDN_HOSTS = [
    'cdn.jsdelivr.net',
    'cdnjs.cloudflare.com',
    'cdn.datatables.net',
    'code.jquery.com',
    'fonts.googleapis.com',
    'fonts.gstatic.com',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE)
            .then((cache) => cache.addAll(PRECACHE.map((url) => new Request(url, { cache: 'reload' }))))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys.filter((key) => key.startsWith('presencia-') && key !== CACHE).map((key) => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match(OFFLINE_URL)));
        return;
    }

    const url = new URL(request.url);
    const isLocalAsset = url.origin === self.location.origin && LOCAL_ASSETS.test(url.pathname);
    if (isLocalAsset || CDN_HOSTS.includes(url.hostname)) {
        event.respondWith(staleWhileRevalidate(event, isLocalAsset));
    }
    // Tout le reste (données de l'application) passe directement par le réseau.
});

/** Répond depuis le cache si possible, et le rafraîchit en arrière-plan. */
async function staleWhileRevalidate(event, isLocal) {
    const { request } = event;
    const cache = await caches.open(CACHE);
    const cached = await cache.match(request.url);

    // Les CDN sont lus en CORS pour pouvoir vérifier que la réponse est valide.
    const refresh = (isLocal ? fetch(request) : fetch(request.url, { mode: 'cors', credentials: 'omit' }))
        .then(async (response) => {
            if (response.status === 200) await cache.put(request.url, response.clone());
            return response;
        });

    if (cached) {
        event.waitUntil(refresh.catch(() => {}));
        return cached;
    }
    return refresh.catch(() => fetch(request));
}
