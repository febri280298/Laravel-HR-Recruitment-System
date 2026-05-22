<?php

namespace App\Http\Middleware;

use App\Services\LicenseService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cek trial 30 hari. Setelah expired DAN belum diaktivasi, redirect semua
 * halaman aplikasi ke /license-expired (kecuali halaman license itu sendiri,
 * route login/logout supaya admin tetap bisa masuk untuk input key, plus
 * asset publik).
 */
class CheckLicense
{
    public function handle(Request $request, Closure $next): Response
    {
        // Whitelist path yang tetap boleh diakses walaupun expired
        $allowedPaths = [
            'license',
            'license/*',
            'login',
            'logout',
            'forgot-password',
            'reset-password',
            'reset-password/*',
            // Storage & asset paths (image, css, js)
            'storage/*',
            'build/*',
            'icons/*',
            'img/*',
            'favicon.ico',
            'manifest.json',
            'sw.js',
            'offline.html',
            // PWA & robots
            'robots.txt',
        ];

        foreach ($allowedPaths as $p) {
            if ($request->is($p)) {
                return $next($request);
            }
        }

        $license = app(LicenseService::class);
        if ($license->isExpired()) {
            return redirect()->route('license.expired');
        }

        return $next($request);
    }
}
