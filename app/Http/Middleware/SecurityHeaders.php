<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pasang security headers di setiap response.
 * - X-Frame-Options       : cegah clickjacking (embed di iframe)
 * - X-Content-Type-Options: cegah MIME sniffing
 * - Referrer-Policy       : batasi referrer leak
 * - Permissions-Policy    : matikan API browser yang tidak dipakai
 * - Strict-Transport-Sec  : HSTS, HANYA kalau koneksi sudah HTTPS (jangan paksa di dev/HTTP)
 * - Content-Security-Policy: minimal — boleh inline & CDN umum yang dipakai project
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(self), camera=(self), microphone=(self), payment=()');

        // HSTS hanya saat HTTPS (kalau dipasang di HTTP browser bisa cache & menolak HTTP next time)
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // CSP — diatur lunak supaya tidak break Bootstrap/jQuery/CDN yang sudah dipakai project.
        // Production sebaiknya dipersempit sesuai aset yang aktual digunakan.
        // Google Maps domains explicitly allowed untuk:
        //   - script: load Maps JS API (maps.googleapis.com)
        //   - style: dynamic CSS dari Maps (maps.gstatic.com, fonts.googleapis.com)
        //   - img: tile + marker assets (maps.gstatic.com, maps.googleapis.com, lh3.googleusercontent.com)
        //   - frame: iframe Maps Embed API (www.google.com)
        //   - connect: XHR ke Maps API endpoints
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdn.tailwindcss.com https://code.jquery.com https://cdnjs.cloudflare.com https://cdn.datatables.net https://maps.googleapis.com https://maps.gstatic.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdn.tailwindcss.com https://cdnjs.cloudflare.com https://cdn.datatables.net https://maps.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob: https:",
            "connect-src 'self' https://cdn.jsdelivr.net https://cdn.tailwindcss.com https://cdnjs.cloudflare.com https://maps.googleapis.com https://maps.gstatic.com",
            "frame-src 'self' https://www.google.com https://maps.google.com",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
        $response->headers->set('Content-Security-Policy', $csp);

        // X-XSS-Protection sudah deprecated di browser modern — skip.

        return $response;
    }
}
