<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OtpVerification extends Model
{
    public const MAX_ATTEMPTS    = 5;     // berapa kali boleh salah sebelum lock
    public const LOCK_MINUTES    = 15;    // durasi lockout
    public const EXPIRY_MINUTES  = 10;    // masa berlaku OTP
    public const RESEND_COOLDOWN = 60;    // detik antar resend

    protected $fillable = ['email','otp','expires_at','used','attempts','locked_until','request_ip'];
    protected $casts    = [
        'expires_at'   => 'datetime',
        'locked_until' => 'datetime',
        'used'         => 'boolean',
        'attempts'     => 'integer',
    ];

    /**
     * Generate OTP baru. Atomic — tidak ada race condition saat user spam Resend.
     * Mengembalikan kode 6-digit. Throws \RuntimeException kalau masih cooldown.
     *
     * @throws \RuntimeException kalau resend terlalu cepat
     */
    public static function generate(string $email, ?string $ip = null): string
    {
        $email = mb_strtolower(trim($email));
        $otp   = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($email, $otp, $ip) {
            // Cek cooldown — kalau ada record terbaru < RESEND_COOLDOWN detik, tolak
            $latest = static::where('email', $email)
                ->orderByDesc('created_at')
                ->lockForUpdate()
                ->first();

            if ($latest && $latest->created_at &&
                $latest->created_at->diffInSeconds(Carbon::now()) < self::RESEND_COOLDOWN) {
                throw new \RuntimeException('Tunggu beberapa detik sebelum minta OTP lagi.');
            }

            // Hapus semua OTP lama untuk email ini (idempotent)
            static::where('email', $email)->delete();

            static::create([
                'email'      => $email,
                'otp'        => $otp,
                'expires_at' => Carbon::now()->addMinutes(self::EXPIRY_MINUTES),
                'used'       => false,
                'attempts'   => 0,
                'request_ip' => $ip,
            ]);
        });

        return $otp;
    }

    /**
     * Verify OTP. Increments attempts dan lock kalau melebihi MAX_ATTEMPTS.
     * Atomic via row-level lock.
     */
    public static function verify(string $email, string $otp): bool
    {
        $email = mb_strtolower(trim($email));
        $otp   = trim($otp);

        return DB::transaction(function () use ($email, $otp) {
            $record = static::where('email', $email)
                ->where('used', false)
                ->where('expires_at', '>', Carbon::now())
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (!$record) return false;

            // Cek lock
            if ($record->locked_until && $record->locked_until->isFuture()) {
                return false;
            }

            // Match (timing-safe compare)
            if (!hash_equals((string) $record->otp, (string) $otp)) {
                $record->attempts++;
                if ($record->attempts >= self::MAX_ATTEMPTS) {
                    $record->locked_until = Carbon::now()->addMinutes(self::LOCK_MINUTES);
                }
                $record->save();
                return false;
            }

            // Sukses — mark used
            $record->used = true;
            $record->save();
            return true;
        });
    }

    /** True kalau email sedang lock karena terlalu banyak salah. */
    public static function isLocked(string $email): bool
    {
        $email = mb_strtolower(trim($email));
        return static::where('email', $email)
            ->where('locked_until', '>', Carbon::now())
            ->exists();
    }
}
