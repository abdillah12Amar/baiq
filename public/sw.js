const CACHE_NAME = 'gamekit-cache-v5';
const CORE = ['/', '/manifest.json', '/offline.html'];
const CROSS_ORIGIN_FONTS = 'gamekit-fonts-v1';
const PRECACHE_PAGES = [
  '/dashboard',
  '/games'
];
async function assetsFromVite() {
  try {
    const res = await fetch('/build/manifest.json', { cache: 'no-store' });
    if (!res.ok) return [];
    const man = await res.json();
    const urls = new Set();
    Object.values(man).forEach((entry) => {
      if (entry.file) urls.add('/build/' + entry.file);
      if (entry.css) entry.css.forEach((c) => urls.add('/build/' + c));
      if (entry.assets) entry.assets.forEach((a) => urls.add('/build/' + a));
    });
    return Array.from(urls);
  } catch (_) {
    return [];
  }
}
self.addEventListener('install', (e) => {
  e.waitUntil((async () => {
    const cache = await caches.open(CACHE_NAME);
    await cache.addAll(CORE);
    const viteAssets = await assetsFromVite();
    if (viteAssets.length) await cache.addAll(viteAssets);
    // Precache halaman publik/sering diakses (butuh login ketika online)
    for (const url of PRECACHE_PAGES) {
      try {
        const res = await fetch(url, { credentials: 'include' });
        if (res && (res.ok || res.type === 'opaque')) {
          await cache.put(url, res.clone());
        }
      } catch (_) { /* abaikan kegagalan saat install */ }
    }
  })());
  self.skipWaiting();
});
self.addEventListener('activate', (e) => {
  e.waitUntil((async () => {
    const keys = await caches.keys();
    await Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)));
  })());
  self.clients.claim();
});
self.addEventListener('fetch', (e) => {
  const req = e.request;
  const url = new URL(req.url);
  if (req.method !== 'GET') return;

  // Cache-first untuk font eksternal (Bunny Fonts)
  if (url.hostname.includes('fonts.bunny.net')) {
    e.respondWith((async () => {
      const cached = await caches.match(req);
      if (cached) return cached;
      try {
        const net = await fetch(req, { mode: 'no-cors' });
        const clone = net.clone();
        const cache = await caches.open(CROSS_ORIGIN_FONTS);
        cache.put(req, clone);
        return net;
      } catch (_) {
        return cached || Response.error();
      }
    })());
    return;
  }

  if (url.origin !== self.location.origin) return;

  // Navigations: network-first, fallback offline.html
  if (req.mode === 'navigate' || req.headers.get('accept')?.includes('text/html')) {
    e.respondWith((async () => {
      try {
        const net = await fetch(req);
        const cache = await caches.open(CACHE_NAME);
        cache.put(req, net.clone());
        return net;
      } catch (_) {
        const cached = await caches.match(req);
        return cached || caches.match('/offline.html');
      }
    })());
    return;
  }

  // Images: cache-first
  if (req.destination === 'image') {
    e.respondWith((async () => {
      const cached = await caches.match(req);
      if (cached) return cached;
      try {
        const net = await fetch(req);
        const clone = net.clone();
        const cache = await caches.open(CACHE_NAME);
        cache.put(req, clone);
        return net;
      } catch (_) {
        return cached || Response.error();
      }
    })());
    return;
  }

  // Other assets/API GET same-origin: stale-while-revalidate
  e.respondWith((async () => {
    const cached = await caches.match(req);
    try {
      const net = await fetch(req);
      const clone = net.clone();
      const cache = await caches.open(CACHE_NAME);
      cache.put(req, clone);
      return cached || net;
    } catch (_) {
      return cached || Response.error();
    }
  })());
});
