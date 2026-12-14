const cache = 'avenzia-offline-v1';
const fallback = '/studio/offline.html';
self.addEventListener('install', event => {
  event.waitUntil(caches.open(cache).then(store => store.add(fallback)));
});
self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(
    keys.filter(key => key.startsWith('avenzia-offline-') && key !== cache).map(key => caches.delete(key)),
  )));
});
self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);
  if (event.request.mode === 'navigate' && url.origin === self.location.origin && url.pathname === '/') {
    event.respondWith(fetch(event.request).catch(() => caches.match(fallback)));
  }
});
