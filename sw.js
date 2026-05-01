const CACHE_VERSION = 'edubasic-pwa-v1';
const STATIC_CACHE = `${CACHE_VERSION}-static`;

const scopeUrl = new URL(self.registration.scope);
const BASE_PATH = scopeUrl.pathname.endsWith('/') ? scopeUrl.pathname : `${scopeUrl.pathname}/`;

const asset = (path) => `${BASE_PATH}${path.replace(/^\/+/, '')}`;
const OFFLINE_URL = asset('offline.html');

const CORE_ASSETS = [
    '',
    'offline.html',
    'manifest.webmanifest',
    'css/tailwind.min.css',
    'assets/css/tailwind-public.css',
    'assets/css/site-fonts.css',
    'assets/css/dark-mode.css',
    'assets/css/auth-surfaces.css',
    'assets/responsive.css',
    'assets/style.css',
    'assets/js/theme-core.js',
    'assets/js/pwa-register.js',
    'assets/js/pwa-install.js',
    'assets/js/public-announcements.js',
    'assets/vendor/fontawesome/css/all.min.css',
    'assets/icons/icon-192.png',
    'assets/icons/icon-512.png',
    'assets/icons/maskable-512.png',
    'assets/icons/apple-touch-icon.png'
].map(asset);

const STATIC_EXTENSIONS = [
    '.css',
    '.js',
    '.mjs',
    '.png',
    '.jpg',
    '.jpeg',
    '.webp',
    '.svg',
    '.ico',
    '.woff',
    '.woff2',
    '.ttf',
    '.otf',
    '.webmanifest'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => Promise.allSettled(CORE_ASSETS.map((url) => cache.add(url))))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys
                .filter((key) => key.startsWith('edubasic-pwa-') && key !== STATIC_CACHE)
                .map((key) => caches.delete(key))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    if (url.origin !== self.location.origin || !url.pathname.startsWith(BASE_PATH)) {
        return;
    }

    if (url.pathname.includes('/api/') || url.pathname.includes('/auth/logout')) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .catch(() => caches.match(OFFLINE_URL, { ignoreSearch: true }))
        );
        return;
    }

    const isStaticAsset = STATIC_EXTENSIONS.some((extension) => url.pathname.endsWith(extension));
    if (!isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(request, { ignoreSearch: true })
            .then((cachedResponse) => {
                if (cachedResponse) {
                    return cachedResponse;
                }

                return fetch(request).then((networkResponse) => {
                    if (networkResponse && networkResponse.ok) {
                        const copy = networkResponse.clone();
                        caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
                    }
                    return networkResponse;
                });
            })
    );
});
