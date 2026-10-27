// WEBSEA Service Worker
// Version 2 — push notifications open the URL sent in the payload

const CACHE_NAME = 'websea-v3';
const PRECACHE_URLS = [
    '/home',
    '/manifest.json',
    '/brand/websea-logo.jpg',
];

// Install event — cache core assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

// Activate event — clean old caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((names) => {
            return Promise.all(
                names.filter((name) => name !== CACHE_NAME)
                     .map((name) => caches.delete(name))
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch event — network first, cache fallback
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                if (response.ok && event.request.url.startsWith(self.location.origin)) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, clone);
                    });
                }
                return response;
            })
            .catch(() => caches.match(event.request))
    );
});

// Push event — show the notification and remember where it should open
self.addEventListener('push', (event) => {
    if (!event.data) return;

    let data = {};
    try {
        data = event.data.json();
    } catch (e) {
        data = { body: event.data.text() };
    }

    const options = {
        body: data.body || '',
        icon: '/brand/websea-logo.jpg',
        badge: '/brand/websea-logo.jpg',
        tag: data.tag || 'websea-thought',
        data: { url: data.url || '/home' },
    };

    event.waitUntil(
        self.registration.showNotification(data.title || 'WEBSEA', options)
    );
});

// Notification click — open the notification's URL, falling back to /home
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const requested = (event.notification.data && event.notification.data.url) || '/home';
    const target = new URL(requested, self.location.origin).href;

    event.waitUntil((async () => {
        const windows = await clients.matchAll({ type: 'window', includeUncontrolled: true });

        for (const client of windows) {
            try {
                const navigated = 'navigate' in client ? await client.navigate(target) : client;
                await (navigated || client).focus();
                return;
            } catch (e) {
                // Try the next window, then fall back to opening a new one.
            }
        }

        if (clients.openWindow) {
            await clients.openWindow(target);
        }
    })());
});
