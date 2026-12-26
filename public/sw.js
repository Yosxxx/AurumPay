// Shows the "No connection" page when a page cannot load. Nothing else is kept:
// a balance or a payment always comes from the server.
const CACHE = 'aurumpay-offline-1';

self.addEventListener('install', (event) => {
    event.waitUntil(save().then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((names) => Promise.all(names.filter((name) => name !== CACHE).map((name) => caches.delete(name))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.mode === 'navigate') {
        event.respondWith(fetch(event.request).catch(() => caches.match('/offline')));
    } else if (/\.(woff2|png)$/.test(new URL(event.request.url).pathname)) {
        event.respondWith(fetch(event.request).catch(() => caches.match(event.request)));
    }
});

// The page, and the font and grain that its styles ask for.
async function save() {
    const cache = await caches.open(CACHE);
    const page = await fetch('/offline');
    const files = (await page.clone().text()).match(/\/build\/assets\/[\w.-]*(latin-wght-normal|grain)[\w.-]*\.(woff2|png)/g) ?? [];

    await cache.put('/offline', page);
    await cache.addAll([...new Set(files)]);
}
