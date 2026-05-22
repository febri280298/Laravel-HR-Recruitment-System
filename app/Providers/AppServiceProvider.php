<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->applyMailOverrideFromDb();
        $this->shareBrandingToViews();
        $this->shareTrialBanner();
        $this->configureRateLimiters();
        // License integrity check di boot — anti-tamper run lebih awal supaya
        // backdate install_date langsung di-reset sebelum middleware-pun jalan.
        // Hapus baris ini saja tidak cukup — masih ada LicenseGuard::enforce()
        // di Login/Apply/PDF/Job-create checkpoints.
        try { \App\Support\LicenseGuard::isExpired(); } catch (\Throwable $e) {}
    }

    /**
     * Bagikan info trial license ke semua view. Layout akan tampil banner
     * peringatan kalau sisa hari < 7 dan belum diaktivasi.
     */
    protected function shareTrialBanner(): void
    {
        try {
            if (!Schema::hasTable('system_settings')) {
                View::share('trialDaysRemaining', null);
                View::share('trialActivated', false);
                return;
            }
            $svc = app(\App\Services\LicenseService::class);
            View::share('trialDaysRemaining', $svc->daysRemaining());
            View::share('trialActivated', $svc->isActivated());
        } catch (\Throwable $e) {
            View::share('trialDaysRemaining', null);
            View::share('trialActivated', false);
        }
    }

    /**
     * Share branding vars ke SEMUA view secara global supaya navbar, header,
     * footer, title bisa pakai $brandText / $brandLogo / $brandSubtitle
     * tanpa harus @php block di tiap file.
     */
    protected function shareBrandingToViews(): void
    {
        try {
            if (!Schema::hasTable('system_settings')) {
                $this->shareDefaultBranding();
                return;
            }
            $brand = \App\Models\SystemSetting::whereIn('key', [
                'branding_logo','branding_brand_text','company_name',
            ])->pluck('value','key')->toArray();

            $brandText     = $brand['branding_brand_text'] ?? 'RecruitSys';
            $brandSubtitle = $brand['company_name']        ?? 'HR Recruitment Platform';
            $brandLogo     = $brand['branding_logo']       ?? null;

            // Split untuk efek 2-warna di navbar (Bonecom navy + Career cyan).
            $parts = explode(' ', trim($brandText), 2);
            View::share('brandText',     $brandText);
            View::share('brandSubtitle', $brandSubtitle);
            View::share('brandLogo',     $brandLogo);
            View::share('brandPart1',    $parts[0] ?? '');
            View::share('brandPart2',    $parts[1] ?? '');
        } catch (\Throwable $e) {
            $this->shareDefaultBranding();
        }
    }

    protected function shareDefaultBranding(): void
    {
        View::share('brandText',     'RecruitSys');
        View::share('brandSubtitle', 'HR Recruitment Platform');
        View::share('brandLogo',     null);
        View::share('brandPart1',    'Recruit');
        View::share('brandPart2',    'Sys');
    }

    /**
     * Override SMTP/mail config dari tabel system_settings (DB) supaya admin
     * bisa ubah konfigurasi tanpa edit .env. Berlaku untuk web request DAN
     * queue worker (boot dipanggil di kedua context).
     */
    protected function applyMailOverrideFromDb(): void
    {
        try {
            // Skip kalau DB belum siap (saat install / artisan migrate awal)
            if (!Schema::hasTable('system_settings')) return;

            $map = [
                'mail_mailer'       => 'mail.default',
                'mail_host'         => 'mail.mailers.smtp.host',
                'mail_port'         => 'mail.mailers.smtp.port',
                'mail_username'     => 'mail.mailers.smtp.username',
                'mail_password'     => 'mail.mailers.smtp.password',
                'mail_encryption'   => 'mail.mailers.smtp.encryption',
                'mail_from_address' => 'mail.from.address',
                'mail_from_name'    => 'mail.from.name',
            ];
            foreach ($map as $key => $cfg) {
                $val = \App\Models\SystemSetting::get($key);
                if ($val !== null && $val !== '') Config::set($cfg, $val);
            }
            // Prioritas: branding_brand_text → mail.from.name (kalau di-set & tidak kosong).
            // Tujuan: nama brand baru otomatis tercermin di "From" email tanpa perlu
            // edit mail_from_name terpisah. Kalau admin mau override khusus,
            // bisa edit mail_from_name dan set branding_brand_text kosong.
            $brand = \App\Models\SystemSetting::get('branding_brand_text');
            if ($brand !== null && trim($brand) !== '') {
                Config::set('mail.from.name', $brand);
                // app.name juga ikut sinkron biar config('app.name') konsisten
                Config::set('app.name', $brand);
            }
            // Fail-fast SMTP timeout (detik)
            Config::set('mail.mailers.smtp.timeout', 25);
        } catch (\Throwable $e) {
            // Diam — supaya artisan key:generate / migrate awal tidak crash
        }
    }

    /**
     * Rate limiter untuk endpoint auth public (login, register, OTP).
     * Pakai by(email) jika ada (lebih akurat), fallback by(ip).
     */
    protected function configureRateLimiters(): void
    {
        // Login: 5 attempt / menit per email+ip — cegah credential stuffing
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->input('email', '');
            return [
                Limit::perMinute(5)->by(mb_strtolower($email) . '|' . $request->ip())
                    ->response(fn() => response()->json([
                        'success' => false,
                        'message' => 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.',
                    ], 429)),
                Limit::perMinute(20)->by($request->ip()), // global per IP
            ];
        });

        // Send OTP: 3 / 5menit per email — cegah email bombing & quota abuse
        RateLimiter::for('send-otp', function (Request $request) {
            $email = mb_strtolower((string) $request->input('email', ''));
            return [
                Limit::perMinutes(5, 3)->by('otp-send:' . $email)
                    ->response(fn() => response()->json([
                        'success' => false,
                        'message' => 'OTP sudah dikirim. Tunggu 5 menit sebelum minta kode baru.',
                    ], 429)),
                Limit::perMinutes(5, 10)->by('otp-send-ip:' . $request->ip()),
            ];
        });

        // Verify OTP: 6 attempt / 10menit per email — cegah brute force 6-digit
        RateLimiter::for('verify-otp', function (Request $request) {
            $email = mb_strtolower((string) $request->input('email', ''));
            return Limit::perMinutes(10, 6)->by('otp-verify:' . $email)
                ->response(fn() => response()->json([
                    'success' => false,
                    'message' => 'Terlalu banyak percobaan OTP. Tunggu 10 menit dan minta kode baru.',
                ], 429));
        });

        // Register POST: 3 / 10menit per IP
        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinutes(10, 3)->by($request->ip());
        });

        // NIK validate: 30 / menit per IP (lookup ringan tapi tetap dibatasi)
        RateLimiter::for('nik-validate', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
