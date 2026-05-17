/**
 * Service Worker — Bonecom Career PWA (Applicant scope only).
 *
 * Strategy:
 * - Static assets (CSS/JS/font/img) → cache-first dengan stale-while-revalidate
 * - Navigation (HTML) → network-first dengan offline fallback
 * - API/POST → bypass cache (jangan ganggu CSRF, mutation)
 * - Scope: /applicant/ (manifest.json scope), tapi SW file di root /sw.js
 *   supaya bisa control halaman applicant. Browser akan tetap scope ke
 *   path register-nya (lihat layouts/app.blade.php).
 *
 * Update flow: bump CACHE_VERSION agar SW lama di-evict. Browser auto
 * trigger update saat user navigate page baru.
 */

const CACHE_VERSION = 'bc-v2';
const STATIC_CACHE  = `${CACHE_VERSION}-static`;
const PAGE_CACHE    = `${CACHE_VERSION}-pages`;

// Asset penting yang di-precache saat install — minimum supaya offline page bisa load.
const PRECACHE_URLS = [
    '/manifest.json',
    '/icons/icon.svg',
    '/offline.html',
];

// ── INSTALL ──
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) =>
            cache.addAll(PRECACHE_URLS).catch((err) => {
                // Kalau offline.html belum ada, jangan blokir install
                console.warn('SW precache partial fail:', err);
            })
        ).then(() => self.skipWaiting())
    );
});

// ── ACTIVATE — bersihkan cache lama versi sebelumnya ──
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((k) => !k.startsWith(CACHE_VERSION)).map((k) => caches.delete(k))
            )
        ).then(() => self.clients.claim())
    );
});

// ── FETCH ──
self.addEventListener('fetch', (event) => {
    const req = event.request;

    // Bypass non-GET (POST/PUT/DELETE — jangan ganggu mutasi & CSRF)
    if (req.method !== 'GET') return;

    const url = new URL(req.url);

    // Bypass cross-origin (CDN biarkan browser handle dengan HTTP cache normal)
    if (url.origin !== self.location.origin) return;

    // Bypass route auth / logout / OTP / dokumen download (selalu butuh fresh data)
    if (url.pathname.match(/\/(login|logout|password|verify-otp|ocr|sw\.js)/i)) return;
    if (url.pathname.includes('/document/') && url.pathname.endsWith('/download')) return;

    // Navigation request (HTML page) → network-first
    if (req.mode === 'navigate' || req.headers.get('accept')?.includes('text/html')) {
        event.respondWith(networkFirstPage(req));
        return;
    }

    // Static assets → cache-first with stale-while-revalidate
    if (url.pathname.match(/\.(css|js|woff2?|ttf|eot|svg|png|jpe?g|webp|gif|ico)$/i)) {
        event.respondWith(cacheFirstSWR(req));
        return;
    }

    // Default: just network
});

async function networkFirstPage(req) {
    try {
        const fresh = await fetch(req);
        // Cache only successful HTML responses
        if (fresh.ok && fresh.headers.get('content-type')?.includes('text/html')) {
            const cache = await caches.open(PAGE_CACHE);
            cache.put(req, fresh.clone());
        }
        return fresh;
    } catch (err) {
        // Offline → try cached version, then offline fallback
        const cached = await caches.match(req);
        if (cached) return cached;
        const fallback = await caches.match('/offline.html');
        if (fallback) return fallback;
        return new Response('Offline — halaman tidak tersedia.', {
            status: 503,
            headers: { 'Content-Type': 'text/plain; charset=utf-8' },
        });
    }
}

async function cacheFirstSWR(req) {
    const cache  = await caches.open(STATIC_CACHE);
    const cached = await cache.match(req);
    const fetchAndUpdate = fetch(req).then((res) => {
        if (res.ok) cache.put(req, res.clone());
        return res;
    }).catch(() => cached);
    return cached || fetchAndUpdate;
}

// ── Message handler — untuk SKIP_WAITING dari client kalau perlu force update
self.addEventListener('message', (event) => {
    if (event.data === 'SKIP_WAITING') self.skipWaiting();
});
