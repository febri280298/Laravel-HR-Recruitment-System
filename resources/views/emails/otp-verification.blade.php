<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kode Verifikasi {{ $brandText ?? config('app.name','Bonecom Career') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Inter',Arial,sans-serif;background:#F0F4F8;color:#1A202C;}
  .outer{max-width:520px;margin:40px auto;padding:0 16px 48px;}
  .topbar{background:#1E3A5F;border-radius:16px 16px 0 0;overflow:hidden;}
  .accent{height:4px;background:linear-gradient(90deg,#F97316,#FB923C,#0891B2);}
  .topbar-inner{padding:22px 32px;display:flex;align-items:center;gap:12px;}
  .logo-box{width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:18px;}
  .brand{font-size:16px;font-weight:800;color:#fff;}
  .brand span{color:#67E8F9;}
  .hero{background:#fff;padding:40px 32px 32px;text-align:center;border-bottom:1px solid #EDF2F7;}
  .shield{width:72px;height:72px;border-radius:20px;background:linear-gradient(135deg,#EEF2FF,#DBEAFE);margin:0 auto 18px;display:flex;align-items:center;justify-content:center;font-size:32px;}
  .hero-title{font-size:22px;font-weight:800;color:#0F172A;margin-bottom:8px;}
  .hero-sub{font-size:14px;color:#64748B;line-height:1.65;}
  .body{background:#fff;padding:28px 32px;}
  .greeting{font-size:15px;color:#1A202C;margin-bottom:16px;}
  .otp-box{background:linear-gradient(135deg,#F0F7FF,#EEF2FF);border:2px solid #BFDBFE;border-radius:16px;padding:28px;text-align:center;margin:20px 0;}
  .otp-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#64748B;margin-bottom:12px;}
  .otp-code{font-size:42px;font-weight:900;color:#1E3A5F;letter-spacing:12px;font-family:'Courier New',monospace;}
  .otp-expire{font-size:12px;color:#94A3B8;margin-top:10px;}
  .warning{background:#FFF7ED;border:1px solid #FED7AA;border-radius:10px;padding:14px 18px;font-size:13px;color:#7C2D12;line-height:1.65;margin-top:16px;}
  .footer{background:#F8FAFC;border-radius:0 0 16px 16px;padding:20px 32px;text-align:center;border-top:1px solid #EDF2F7;}
  .footer-text{font-size:12px;color:#94A3B8;line-height:1.7;}
  .footer-copy{font-size:11px;color:#CBD5E1;margin-top:6px;}
</style>
</head>
<body>
<div class="outer">
  <div class="topbar">
    <div class="accent"></div>
    <div class="topbar-inner">
      <div class="logo-box">📋</div>
      <div class="brand">{{ $brandPart1 ?? 'Bonecom' }}@if(!empty($brandPart2))<span> {{ $brandPart2 }}</span>@endif</div>
    </div>
  </div>
  <div class="hero">
    <div class="shield">🔐</div>
    <h1 class="hero-title">Verifikasi Email Anda</h1>
    <p class="hero-sub">Masukkan kode berikut untuk melanjutkan pendaftaran akun {{ $brandText ?? config('app.name','Bonecom Career') }}.</p>
  </div>
  <div class="body">
    <p class="greeting">Halo{{ $name ? ', <strong>'.$name.'</strong>' : '' }},</p>
    <p style="font-size:14px;color:#4A5568;line-height:1.75;margin-bottom:4px;">Kami menerima permintaan pembuatan akun baru. Gunakan kode OTP berikut:</p>
    <div class="otp-box">
      <div class="otp-label">Kode Verifikasi OTP</div>
      <div class="otp-code">{{ $otp }}</div>
      <div class="otp-expire">⏰ Berlaku selama <strong>10 menit</strong></div>
    </div>
    <div class="warning">
      ⚠️ <strong>Jangan bagikan kode ini</strong> kepada siapapun, termasuk tim {{ $brandText ?? config('app.name','Bonecom Career') }}. Jika Anda tidak melakukan pendaftaran, abaikan email ini.
    </div>
  </div>
  <div class="footer">
    <div class="footer-text">Email ini dikirim otomatis oleh sistem {{ $brandText ?? config('app.name','Bonecom Career') }}.<br>Jika ada pertanyaan, hubungi tim HRD kami.</div>
    <div class="footer-copy">© IT Department By A Febri H · {{ $brandText ?? config('app.name','Bonecom Career') }} {{ date('Y') }}</div>
  </div>
</div>
</body>
</html>
