<?php

namespace App\Services;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * Trial license service.
 *
 * Aplikasi gratis dipakai selama 30 hari setelah install pertama. Setelah
 * trial habis, user harus minta activation key ke developer untuk membuka
 * akses lagi (lihat resources/views/license/expired.blade.php).
 *
 * Catatan: ini gentle gate untuk portfolio piece — bukan DRM keras. Anyone
 * yang baca source bisa cari tau cara generate key. Tujuan: kasih reminder
 * + jalan kontak resmi ke developer.
 */
class LicenseService
{
    public const TRIAL_DAYS = 30;

    /** Ganti SECRET ini kalau Anda fork — supaya key tidak berlaku universal. */
    private const SECRET = 'RecruitSys-Portfolio-2026-Stable-License-Secret';

    private const KEY_INSTALL_DATE     = 'license_install_date';
    private const KEY_LICENSE_KEY      = 'license_activation_key';
    private const KEY_LICENSE_ACTIVATED = 'license_activated_at';

    /** Nomor & nama developer yang ditampilkan di halaman expired. */
    public const CONTACT_WA_NUMBER = '6285888779385'; // format international (Indonesia +62)
    public const CONTACT_DISPLAY   = '0858-8877-9385';

    /**
     * Ambil install date dari DB. Set otomatis ke now() pertama kali dipanggil
     * (= saat pertama kali user buka aplikasi setelah install).
     */
    public function getInstallDate(): Carbon
    {
        if (!Schema::hasTable('system_settings')) {
            return now();
        }

        $stored = SystemSetting::get(self::KEY_INSTALL_DATE);
        if ($stored) {
            return Carbon::parse($stored);
        }

        $now = now();
        SystemSetting::updateOrCreate(
            ['key' => self::KEY_INSTALL_DATE],
            ['value' => $now->toDateTimeString(), 'description' => 'Tanggal install pertama (auto, untuk trial 30 hari)']
        );
        return $now;
    }

    /** Sisa hari trial. Negatif kalau sudah lewat. */
    public function daysRemaining(): int
    {
        $expiresAt = $this->getInstallDate()->copy()->addDays(self::TRIAL_DAYS);
        return (int) ceil(now()->diffInDays($expiresAt, false));
    }

    /** True kalau trial habis DAN belum ada activation key valid. */
    public function isExpired(): bool
    {
        if ($this->isActivated()) {
            return false;
        }
        return $this->daysRemaining() < 0;
    }

    /** Apakah sudah aktivasi dgn key valid? */
    public function isActivated(): bool
    {
        if (!Schema::hasTable('system_settings')) {
            return false;
        }
        $key = SystemSetting::get(self::KEY_LICENSE_KEY);
        return $key && $this->validateKey($key);
    }

    /**
     * Install fingerprint — unique per instalasi, ditampilkan ke user supaya
     * developer bisa generate activation key spesifik untuk install ini.
     */
    public function fingerprint(): string
    {
        $installDate = $this->getInstallDate()->toDateString();
        $hash = hash_hmac('sha256', $installDate, self::SECRET);
        // Format jadi xxxx-xxxx-xxxx-xxxx supaya gampang dibaca/diketik
        return strtoupper(implode('-', str_split(substr($hash, 0, 16), 4)));
    }

    /** Validate user-entered activation key terhadap fingerprint. */
    public function validateKey(string $userKey): bool
    {
        $expected = $this->generateActivationKey();
        return hash_equals($expected, strtoupper(trim($userKey)));
    }

    /**
     * Activation key yang seharusnya untuk install ini.
     * Developer pakai algoritma ini untuk generate key buat user yang minta.
     */
    public function generateActivationKey(): string
    {
        return self::keyForFingerprint($this->fingerprint());
    }

    /**
     * Generate activation key untuk fingerprint apapun (dipakai CLI developer
     * untuk generate key tanpa harus install di local — terima fingerprint dari
     * customer lewat WhatsApp).
     */
    public static function keyForFingerprint(string $fingerprint): string
    {
        $fp = strtoupper(trim($fingerprint));
        $hash = hash_hmac('sha256', $fp . ':ACTIVATE', self::SECRET);
        return strtoupper(implode('-', str_split(substr($hash, 0, 16), 4)));
    }

    /** Coba aktivasi dengan key. Return true kalau sukses. */
    public function activate(string $userKey): bool
    {
        if (!$this->validateKey($userKey)) {
            return false;
        }
        SystemSetting::updateOrCreate(
            ['key' => self::KEY_LICENSE_KEY],
            ['value' => strtoupper(trim($userKey)), 'description' => 'Activation key yang sudah valid']
        );
        SystemSetting::updateOrCreate(
            ['key' => self::KEY_LICENSE_ACTIVATED],
            ['value' => now()->toDateTimeString(), 'description' => 'Timestamp aktivasi']
        );
        return true;
    }

    /** URL WhatsApp deep-link ke developer dgn pesan pre-fill berisi fingerprint. */
    public function whatsappContactUrl(): string
    {
        $msg = "Halo, saya butuh activation key untuk RecruitSys.\n\n"
             . "Install ID saya: " . $this->fingerprint() . "\n"
             . "Tanggal install: " . $this->getInstallDate()->toDateString() . "\n\n"
             . "Terima kasih.";
        return 'https://wa.me/' . self::CONTACT_WA_NUMBER . '?text=' . rawurlencode($msg);
    }
}
