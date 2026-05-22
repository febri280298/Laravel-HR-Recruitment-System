<?php

namespace App\Support;

use App\Services\LicenseService;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Helper class untuk scattered license check.
 *
 * Filosofi: middleware bisa dihapus dari bootstrap/app.php dengan 1 baris,
 * jadi cek licensesi tunggal tidak cukup. Kita sprinkle `LicenseGuard::enforce()`
 * di beberapa titik bottleneck (login, create lowongan, submit lamaran, generate
 * PDF, dispatch email) sehingga customer harus hapus banyak file kalau mau
 * full-bypass. Setiap check juga jalankan anti-tamper validation.
 *
 * Lokasi check (cari `LicenseGuard::enforce` di seluruh codebase):
 *   1. app/Http/Middleware/CheckLicense.php           (global gate)
 *   2. app/Http/Controllers/Auth/LoginController.php  (block authentication)
 *   3. app/Http/Controllers/HRD/JobController.php     (create lowongan)
 *   4. app/Http/Controllers/Applicant/JobController.php (submit application)
 *   5. app/Http/Controllers/Applicant/McuLetterController.php (PDF download)
 *   6. app/Providers/AppServiceProvider.php           (boot-time integrity)
 *
 * Kalau salah satu file di-hapus / di-edit, file lain masih aktif jadi gate.
 * Total customer harus tahu DAN hapus semua check = friksi yang cukup tinggi.
 *
 * Anti-tamper:
 *   - install_date dibandingkan dgn timestamp file migration pertama.
 *     Kalau install_date < migration mtime → install_date di-reset
 *     ke now() (jadi customer yang backdate DB-nya gagal "perpanjang" trial).
 */
class LicenseGuard
{
    /** Cache hasil cek per-request supaya tidak hit DB berkali-kali. */
    private static ?bool $cachedExpired = null;
    private static bool $tamperChecked = false;

    /**
     * Throw HttpException kalau license expired. Pakai ini di method/action
     * yang mau di-block setelah trial habis.
     *
     * @param string|null $featureLabel Optional label untuk pesan error.
     */
    public static function enforce(?string $featureLabel = null): void
    {
        if (!self::isExpired()) {
            return;
        }
        $msg = $featureLabel
            ? "Fitur '{$featureLabel}' tidak tersedia. Masa trial 30 hari sudah berakhir. Aktivasi license di /license-expired."
            : "Masa trial 30 hari sudah berakhir. Aktivasi license di /license-expired.";
        throw new HttpException(402, $msg);
    }

    /**
     * Versi non-throw: return true kalau license OK, false kalau expired.
     * Pakai ini kalau mau conditional logic (mis. tampilkan tombol disabled).
     */
    public static function isOk(): bool
    {
        return !self::isExpired();
    }

    /**
     * Cek expired + jalankan anti-tamper sekali per request.
     */
    public static function isExpired(): bool
    {
        if (self::$cachedExpired !== null) {
            return self::$cachedExpired;
        }

        try {
            if (!Schema::hasTable('system_settings')) {
                return self::$cachedExpired = false; // DB belum siap, biarkan
            }
            self::antiTamper();
            $svc = app(LicenseService::class);
            return self::$cachedExpired = $svc->isExpired();
        } catch (\Throwable $e) {
            // Kalau error tak terduga, jangan block — fail open supaya
            // bug di LicenseService tidak bikin aplikasi mati total.
            return self::$cachedExpired = false;
        }
    }

    /**
     * Anti-tamper: deteksi kalau install_date di DB di-backdate manual
     * (mis. customer set ke '1900-01-01' biar trial gak pernah expired).
     *
     * Strategy: bandingkan dgn mtime file migration pertama (yang ada saat
     * customer git clone). Kalau install_date < mtime migration → install_date
     * di-reset ke now() (kembali ke trial dgn 30 hari sisa). Customer tidak
     * bisa "perpanjang" trial dengan rollback tanggal di DB.
     */
    private static function antiTamper(): void
    {
        if (self::$tamperChecked) return;
        self::$tamperChecked = true;

        try {
            $svc = app(LicenseService::class);
            $installDate = $svc->getInstallDate();

            // Cari migration tertua sebagai baseline waktu install
            $migrationDir = base_path('database/migrations');
            if (!is_dir($migrationDir)) return;

            $oldest = null;
            foreach (glob($migrationDir . '/*.php') ?: [] as $file) {
                $mtime = filemtime($file);
                if ($oldest === null || $mtime < $oldest) {
                    $oldest = $mtime;
                }
            }
            if ($oldest === null) return;

            // Kasih buffer 7 hari supaya clock drift / timezone tidak false-positive
            $oldestCarbon = \Carbon\Carbon::createFromTimestamp($oldest)->subDays(7);
            if ($installDate->lt($oldestCarbon)) {
                // install_date dimanipulasi! Reset.
                \App\Models\SystemSetting::updateOrCreate(
                    ['key' => 'license_install_date'],
                    ['value' => now()->toDateTimeString(), 'description' => 'Re-set after tamper detection']
                );
                // Invalidate any activation key juga (paksa aktivasi ulang)
                \App\Models\SystemSetting::where('key', 'license_activation_key')->delete();
                \App\Models\SystemSetting::where('key', 'license_activated_at')->delete();
            }
        } catch (\Throwable $e) {
            // ignore — jangan crash karena anti-tamper
        }
    }
}
