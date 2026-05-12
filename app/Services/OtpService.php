<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OtpService
{
    const OTP_LENGTH    = 6;
    const OTP_EXPIRES   = 5;   // menit
    const MAX_ATTEMPTS  = 5;   // max salah sebelum OTP diinvalidate
    const RESEND_COOLDOWN = 60; // detik sebelum boleh resend

    /**
     * Generate OTP baru, simpan ke DB, kirim ke email user
     */
    public function generate(User $user): array
    {
        // Cek cooldown resend
        $cooldownKey = "otp_cooldown_{$user->id}";
        if (Cache::has($cooldownKey)) {
            $remaining = Cache::get($cooldownKey);
            return [
                'success' => false,
                'message' => "Tunggu {$remaining} detik sebelum kirim ulang OTP.",
                'cooldown' => true,
            ];
        }

        $otp = str_pad(random_int(0, 999999), self::OTP_LENGTH, '0', STR_PAD_LEFT);

        $user->update([
            'otp_code'       => bcrypt($otp),
            'otp_expires_at' => Carbon::now()->addMinutes(self::OTP_EXPIRES),
            'otp_attempts'   => 0,
        ]);

        // Set cooldown cache
        Cache::put($cooldownKey, self::RESEND_COOLDOWN, self::RESEND_COOLDOWN);

        // Kirim OTP
        $sent = $this->send($user, $otp);

        return [
            'success' => $sent,
            'message' => $sent
                ? "OTP berhasil dikirim ke " . $this->maskEmail($user->email)
                : "Gagal mengirim OTP, coba lagi.",
            'expires_in' => self::OTP_EXPIRES * 60,
            'cooldown'   => false,
        ];
    }

    /**
     * Verifikasi OTP yang dimasukkan user
     */
    public function verify(User $user, string $inputOtp): array
    {
        // OTP sudah expire
        if (!$user->otp_expires_at || Carbon::now()->gt($user->otp_expires_at)) {
            $user->update(['otp_code' => null, 'otp_expires_at' => null, 'otp_attempts' => 0]);
            return ['success' => false, 'message' => 'OTP sudah kadaluarsa. Minta OTP baru.', 'expired' => true];
        }

        // Terlalu banyak percobaan
        if ($user->otp_attempts >= self::MAX_ATTEMPTS) {
            $user->update(['otp_code' => null, 'otp_expires_at' => null, 'otp_attempts' => 0]);
            return ['success' => false, 'message' => 'Terlalu banyak percobaan. Minta OTP baru.', 'locked' => true];
        }

        // Cek OTP
        if (!\Hash::check($inputOtp, $user->otp_code)) {
            $user->increment('otp_attempts');
            $remaining = self::MAX_ATTEMPTS - $user->fresh()->otp_attempts;
            return [
                'success'   => false,
                'message'   => "OTP salah. Sisa percobaan: {$remaining}x",
                'remaining' => $remaining,
            ];
        }

        // Berhasil — hapus OTP
        $user->update([
            'otp_code'       => null,
            'otp_expires_at' => null,
            'otp_attempts'   => 0,
        ]);

        return ['success' => true, 'message' => 'OTP valid.'];
    }

    /**
     * Kirim OTP via email
     */
    private function send(User $user, string $otp): bool
    {
        try {
            Mail::send([], [], function ($mail) use ($user, $otp) {
                $expires = self::OTP_EXPIRES;
                $html = <<<HTML
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>
  body{font-family:'Segoe UI',Arial,sans-serif;background:#F8FAFC;margin:0;padding:20px;}
  .container{max-width:480px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);}
  .header{background:linear-gradient(135deg,#4F46E5,#7C3AED);padding:32px 24px;text-align:center;}
  .header h1{color:#fff;margin:0;font-size:22px;font-weight:700;}
  .header p{color:rgba(255,255,255,.8);margin:6px 0 0;font-size:13px;}
  .body{padding:32px 28px;}
  .greeting{font-size:15px;color:#374151;margin-bottom:6px;}
  .desc{font-size:13.5px;color:#6B7280;margin-bottom:24px;line-height:1.6;}
  .otp-box{background:linear-gradient(135deg,#EFF6FF,#F0F9FF);border:2px dashed #BFDBFE;border-radius:14px;padding:20px;text-align:center;margin-bottom:20px;}
  .otp-label{font-size:11px;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;}
  .otp-code{font-size:42px;font-weight:900;letter-spacing:10px;color:#1D4ED8;font-family:monospace;}
  .otp-timer{font-size:12px;color:#EF4444;font-weight:600;margin-top:10px;}
  .warning{background:#FEF3C7;border-left:4px solid #F59E0B;border-radius:8px;padding:12px 16px;font-size:12.5px;color:#92400E;margin-bottom:20px;line-height:1.5;}
  .footer{background:#F8FAFC;padding:20px 28px;text-align:center;border-top:1px solid #E5E7EB;}
  .footer p{font-size:11.5px;color:#9CA3AF;margin:0;line-height:1.6;}
  .brand{font-weight:700;color:#4F46E5;}
</style></head>
<body>
<div class="container">
  <div class="header">
    <h1>🔐 Verifikasi Keamanan</h1>
    <p>RecruitSys — Two Factor Authentication</p>
  </div>
  <div class="body">
    <p class="greeting">Halo, <strong>{$user->name}</strong></p>
    <p class="desc">Kami menerima permintaan login ke akun Anda. Masukkan kode OTP berikut untuk melanjutkan:</p>
    <div class="otp-box">
      <div class="otp-label">Kode OTP Anda</div>
      <div class="otp-code">{$otp}</div>
      <div class="otp-timer">⏱ Berlaku selama {$expires} menit</div>
    </div>
    <div class="warning">
      ⚠️ <strong>Jangan bagikan kode ini kepada siapapun.</strong> Tim RecruitSys tidak akan pernah meminta kode OTP Anda. Jika Anda tidak melakukan login, abaikan email ini.
    </div>
  </div>
  <div class="footer">
    <p>Email ini dikirim otomatis oleh <span class="brand">RecruitSys</span><br>© 2026 RecruitSys. All rights reserved.</p>
  </div>
</div>
</body>
</html>
HTML;
                $mail->to($user->email, $user->name)
                     ->subject('🔐 Kode OTP Login RecruitSys')
                     ->html($html);
            });
            return true;
        } catch (\Exception $e) {
            Log::error('OTP Mail failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mask email untuk tampilan: j***@gmail.com
     */
    public function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email);
        $masked = substr($local, 0, 1) . str_repeat('*', max(strlen($local) - 2, 2)) . substr($local, -1);
        return $masked . '@' . $domain;
    }

    /**
     * Sisa waktu cooldown resend (detik)
     */
    public function resendCooldown(User $user): int
    {
        $key = "otp_cooldown_{$user->id}";
        return Cache::has($key) ? (int) Cache::get($key) : 0;
    }
}
