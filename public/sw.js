/* Service worker PWA rental.
   Aman: hanya aset statis dan halaman publik yang di-cache.
   Halaman admin, booking, pembayaran, notifikasi, login, driver, dan API
   tidak pernah di-cache agar data pribadi tidak basi dan tidak tersimpan. */
const CACHE_VERSION = 'rental-pwa-v2';
const STATIC_CACHE = CACHE_VERSION + '-static';
const PAGE_CACHE = CACHE_VERSION + '-pages';

const PRECACHE = [
  '/offline',
  '/manifest.webmanifest',
  '/css/rental-ui.css',
  '/js/pwa.js',
  '/pwa/icons/icon-192.png',
  '/pwa/icons/icon-512.png',
  '/pwa/icons/icon-maskable-512.png',
  '/pwa/icons/apple-touch-icon.png',
];

const SENSITIVE_PREFIXES = [
  '/admin',
  '/booking',
  '/booking-saya',
  '/notifications',
  '/login',
  '/register',
  '/password',
  '/driver',
  '/api',
  '/midtrans',
  '/health',
  '/logout',
];

function isSensitive(url) {
  return SENSITIVE_PREFIXES.some(
    (prefix) => url.pathname === prefix || url.pathname.startsWith(prefix + '/')
  );
}

function isStaticAsset(url) {
  return /\.(?:css|js|png|jpe?g|webp|svg|ico|woff2?|ttf)$/i.test(url.pathname);
}

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then((cache) => cache.addAll(PRECACHE))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(
        keys.filter((key) => !key.startsWith(CACHE_VERSION)).map((key) => caches.delete(key))
      ))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const { request } = event;
  if (request.method !== 'GET') return;

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;
  if (isSensitive(url)) return; // selalu jaringan, tidak pernah cache

  // Navigasi halaman publik: network-first, cadangan cache, terakhir halaman offline.
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request)
        .then((response) => {
          const copy = response.clone();
          caches.open(PAGE_CACHE).then((cache) => cache.put(request, copy));
          return response;
        })
        .catch(() => caches.match(request).then((cached) => cached || caches.match('/offline')))
    );
    return;
  }

  // Aset statis: stale-while-revalidate.
  if (isStaticAsset(url)) {
    event.respondWith(
      caches.match(request).then((cached) => {
        const network = fetch(request)
          .then((response) => {
            const copy = response.clone();
            caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
            return response;
          })
          .catch(() => cached);
        return cached || network;
      })
    );
  }
});
