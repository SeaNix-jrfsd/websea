// WEBSEA Service Worker
// Version 4 — validated registration + push handling

const CACHE_NAME = 'websea-v4';

self.addEventListener('install', (event) => {
    // Skip waiting so the new worker activates immediately
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    // Take control of all open pages immediately
    event.waitUntil(self.clients.claim());
});

// Let the browser handle fetch normally (no custom caching for now)
self.addEventListener('fetch', (event) => {
    // Intentionally empty. Let the browser fetch resources normally.
});

// Push event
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

// Notification click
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
            } catch (e) {}
        }

        if (clients.openWindow) {
            await clients.openWindow(target);
        }
    })());
});
