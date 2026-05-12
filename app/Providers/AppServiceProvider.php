<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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
        $this->configureRateLimiters();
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
