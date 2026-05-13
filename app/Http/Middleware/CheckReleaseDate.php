<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Block public access ke sistem kalau release_date belum tiba.
 * Admin & HRD tetap bisa login + akses dashboard (untuk persiapan data).
 * Pelamar / public visitor → redirect ke /coming-soon (countdown page).
 *
 * Set RELEASE_DATE di .env atau system_settings (format: Y-m-d H:i:s, timezone Asia/Jakarta).
 * Kalau kosong → middleware no-op (sistem terbuka).
 */
class CheckReleaseDate
{
    /**
     * Path yang SELALU di-allow walau sebelum release date.
     * Termasuk: login, logout, reset password, health check, coming-soon itself,
     * dan asset/storage links yang dipakai page coming-soon.
     */
    protected array $alwaysAllow = [
        'coming-soon',
        'login',
        'login/*',
        'logout',
        'password/*',
        'password',
        'forgot-password',
        'reset-password/*',
        'verify-otp',
        'verify-otp/*',
        'up',          // health check
        'storage/*',   // public uploads (avatar dll yang mungkin tampil di login)
        'build/*',     // vite assets
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Admin bisa menonaktifkan Coming Soon dari UI tanpa edit .env.
        // System setting 'release_enabled' = '0' → middleware no-op.
        if (!$this->releaseEnabled()) {
            return $next($request);
        }

        $releaseAt = $this->releaseDate();

        // Kalau release_date kosong atau sudah lewat → no-op
        if (!$releaseAt || now()->gte($releaseAt)) {
            return $next($request);
        }

        // Path yang selalu di-allow (login flow, etc.)
        foreach ($this->alwaysAllow as $pattern) {
            if ($request->is($pattern)) {
                return $next($request);
            }
        }

        // Admin & HRD yang sudah login → akses penuh (setup data, dll)
        if (auth()->check()) {
            $role = auth()->user()->role?->slug ?? '';
            if (in_array($role, ['admin', 'hrd'])) {
                return $next($request);
            }
        }

        // Public visitor / pelamar → redirect ke /coming-soon
        return redirect('/coming-soon');
    }

    /**
     * Cek toggle aktif/nonaktif Coming Soon dari system_settings.
     * Default = aktif (true) supaya migrasi tanpa setting eksplisit tetap aman.
     */
    protected function releaseEnabled(): bool
    {
        static $cached = null;
        if ($cached !== null) return $cached;
        try {
            $val = \App\Models\SystemSetting::get('release_enabled', '1');
            $cached = !in_array((string) $val, ['0', 'false', 'off', ''], true);
        } catch (\Throwable $e) {
            $cached = true;
        }
        return $cached;
    }

    /**
     * Resolve release date dari .env atau system_settings DB.
     * Cache ke static var supaya tidak hit DB tiap request.
     */
    protected function releaseDate(): ?Carbon
    {
        static $cached = null;

        if ($cached !== null) {
            return $cached === false ? null : $cached;
        }

        // 1) cek env (paling cepat, no DB hit)
        $raw = config('app.release_date');

        // 2) cek system_settings DB (admin bisa update via UI nanti)
        if (!$raw) {
            try {
                $raw = \App\Models\SystemSetting::get('release_date');
            } catch (\Throwable $e) {
                $raw = null;
            }
        }

        if (!$raw) {
            $cached = false;
            return null;
        }

        try {
            $cached = Carbon::parse($raw, config('app.timezone', 'Asia/Jakarta'));
            return $cached;
        } catch (\Throwable $e) {
            $cached = false;
            return null;
        }
    }
}
