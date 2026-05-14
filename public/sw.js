const CACHE = 'clinicOS-v1';
const ASSETS = '/build/assets/';
const OFFLINE_URL = '/offline';

// Install: cache core assets
self.addEventListener('install', (e) => {
    e.waitUntil(
        caches.open(CACHE).then((cache) => {
            return cache.addAll([
                OFFLINE_URL,
            ]);
        })
    );
    self.skipWaiting();
});

// Activate: clean old caches
self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// Fetch: strategy per request type
self.addEventListener('fetch', (e) => {
    const { request } = e;
    const url = new URL(request.url);

    // Only handle same-origin requests
    if (url.origin !== self.location.origin) return;

    // Built assets (CSS/JS with hashes): cache-first, immutable
    if (url.pathname.startsWith(ASSETS)) {
        e.respondWith(cacheFirst(request));
        return;
    }

    // Navigation requests: network-first, fallback to cache
    if (request.mode === 'navigate') {
        e.respondWith(networkFirst(request));
        return;
    }

    // Everything else: network-first
    e.respondWith(networkFirst(request));
});

async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) return cached;
    try {
        const res = await fetch(request);
        if (res.ok) {
            const cache = await caches.open(CACHE);
            cache.put(request, res.clone());
        }
        return res;
    } catch {
        return new Response('', { status: 408 });
    }
}

async function networkFirst(request) {
    try {
        const res = await fetch(request);
        if (res.ok && res.type === 'basic') {
            const cache = await caches.open(CACHE);
            cache.put(request, res.clone());
        }
        return res;
    } catch {
        const cached = await caches.match(request);
        if (cached) return cached;
        if (request.mode === 'navigate') {
            return caches.match(OFFLINE_URL);
        }
        return new Response('Offline', { status: 503 });
    }
}
