/*
 * Zumbalu service worker – offline-friendly app shell.
 *
 * - Pages (HTML) are always network-first: data is personal and must be fresh.
 *   If the network is gone, the cached offline page is shown.
 * - Built assets (/build/*, icons, fonts) are cache-first (they are hashed).
 * - POST/PUT/PATCH/DELETE requests are never touched.
 */
const VERSION = 'zumbalu-v1';
const SHELL = ['/offline.html', '/manifest.webmanifest', '/app-icons/icon-192.png', '/app-icons/favicon.svg'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(VERSION).then((cache) => cache.addAll(SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) => Promise.all(keys.filter((key) => key !== VERSION).map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match('/offline.html')));
        return;
    }

    if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/app-icons/')) {
        event.respondWith(
            caches.match(request).then(
                (cached) =>
                    cached ||
                    fetch(request).then((response) => {
                        if (response.ok) {
                            const copy = response.clone();
                            caches.open(VERSION).then((cache) => cache.put(request, copy));
                        }
                        return response;
                    }),
            ),
        );
    }
});
