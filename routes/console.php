<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cleanup OTP yang expired > 1 hari (jaga tabel tetap kecil)
Artisan::command('otp:cleanup', function () {
    $cutoff = Carbon::now()->subDay();
    $n = DB::table('otp_verifications')
        ->where('expires_at', '<', $cutoff)
        ->where(function ($q) use ($cutoff) {
            $q->whereNull('locked_until')->orWhere('locked_until', '<', $cutoff);
        })
        ->delete();
    $this->info("Deleted {$n} expired OTP record(s).");
})->purpose('Hapus OTP yang sudah expired > 24 jam');

// Schedule: cleanup OTP harian jam 3 pagi + prune session lama mingguan
Schedule::command('otp:cleanup')->dailyAt('03:00');
Schedule::command('queue:prune-failed --hours=168')->weekly();
Schedule::command('queue:prune-batches --hours=168')->weekly();

