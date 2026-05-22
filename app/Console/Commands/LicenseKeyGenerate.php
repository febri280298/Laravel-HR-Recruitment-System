<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Generate activation key dari fingerprint customer.
 *
 * Flow:
 *   1. Customer install RecruitSys, trial 30 hari.
 *   2. Setelah expired, customer kirim "Install ID" lewat WhatsApp ke developer.
 *   3. Developer run command ini: php artisan license:keygen XXXX-XXXX-XXXX-XXXX
 *   4. Output → kirim ke customer → customer paste ke form aktivasi.
 *
 * Command ini cuma untuk developer (tidak perlu dijalankan di server customer).
 */
class LicenseKeyGenerate extends Command
{
    protected $signature = 'license:keygen {fingerprint : Install ID customer (format XXXX-XXXX-XXXX-XXXX)}';
    protected $description = 'Generate activation key untuk install fingerprint tertentu (developer use only).';

    public function handle(): int
    {
        $fp = strtoupper(trim($this->argument('fingerprint')));

        if (!preg_match('/^[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $fp)) {
            $this->error('Format Install ID salah. Harus 16 hex digit dgn strip tiap 4 karakter.');
            $this->line('Contoh valid: A3F2-B891-C04D-7E2A');
            return self::FAILURE;
        }

        // Generate langsung dari static method — tidak butuh DB.
        $key = \App\Services\LicenseService::keyForFingerprint($fp);

        $this->newLine();
        $this->info('═══════════════════════════════════════════════');
        $this->info('  ACTIVATION KEY untuk Install ID: ' . $fp);
        $this->info('═══════════════════════════════════════════════');
        $this->line('');
        $this->line('  <fg=yellow;options=bold>' . $key . '</>');
        $this->line('');
        $this->info('Kirim key di atas ke customer. Mereka paste di halaman:');
        $this->info('   /license-expired');
        $this->newLine();

        return self::SUCCESS;
    }
}
