<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Undangan Assessment</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Inter',Arial,sans-serif;background:#F0F4F8;color:#1A202C;}
  .outer{max-width:620px;margin:40px auto;padding:0 16px 48px;}
  .topbar{background:#1E3A5F;border-radius:16px 16px 0 0;overflow:hidden;}
  .topbar-accent{height:4px;background:linear-gradient(90deg,#D97706,#F59E0B,#FCD34D);}
  .topbar-inner{padding:24px 32px;display:flex;align-items:center;justify-content:space-between;}
  .logo-area{display:flex;align-items:center;gap:12px;}
  .logo-circle{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:20px;}
  .company-name{color:#fff;font-size:16px;font-weight:700;}
  .company-sub{color:rgba(255,255,255,.55);font-size:12px;margin-top:1px;}
  .topbar-badge{background:rgba(217,119,6,.25);border:1px solid rgba(217,119,6,.4);color:#FCD34D;font-size:11px;font-weight:600;padding:5px 12px;border-radius:20px;}
  .hero{background:#fff;padding:36px 32px 28px;text-align:center;border-bottom:1px solid #EDF2F7;}
  .hero-icon-wrap{width:72px;height:72px;border-radius:20px;background:linear-gradient(135deg,#FFFBEB,#FEF3C7);margin:0 auto 18px;display:flex;align-items:center;justify-content:center;font-size:32px;}
  .hero-tag{display:inline-block;background:#F0FDF4;color:#16A34A;font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;border:1px solid #BBF7D0;margin-bottom:14px;letter-spacing:.5px;}
  .hero-title{font-size:26px;font-weight:800;color:#0F172A;letter-spacing:-.5px;margin-bottom:10px;}
  .hero-sub{font-size:14px;color:#64748B;line-height:1.6;max-width:400px;margin:0 auto;}
  .body{background:#fff;padding:28px 32px;}
  .greeting{font-size:15px;color:#1A202C;margin-bottom:6px;}
  .intro{font-size:14px;color:#4A5568;line-height:1.8;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid #EDF2F7;}
  .card{background:#F8FAFC;border:1px solid #E2E8F0;border-radius:16px;padding:8px;margin-bottom:24px;overflow:hidden;}
  .card-header{background:linear-gradient(135deg,#92400E,#D97706);padding:13px 18px;border-radius:10px 10px 0 0;display:flex;align-items:center;gap:10px;}
  .card-header-icon{width:28px;height:28px;background:rgba(255,255,255,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;}
  .card-header-title{font-size:13px;font-weight:700;color:#fff;}
  .info-row{display:flex;align-items:center;gap:14px;padding:14px 18px;border-bottom:1px solid #F1F5F9;background:#fff;}
  .info-row:last-child{border-bottom:none;}
  .ic{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;}
  .info-label{font-size:10px;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.8px;margin-bottom:3px;}
  .info-value{font-size:14px;font-weight:600;color:#1A202C;line-height:1.4;}
  .badge{display:inline-block;font-size:11px;font-weight:700;padding:2px 9px;border-radius:20px;margin-top:2px;}
  .badge-amber{background:#FEF3C7;color:#92400E;}
  .badge-blue{background:#DBEAFE;color:#1D4ED8;}
  .cta-wrap{text-align:center;margin-bottom:24px;}
  .cta{display:inline-block;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;text-decoration:none;padding:14px 38px;border-radius:12px;font-size:15px;font-weight:700;}
  .prep{background:linear-gradient(135deg,#FFFBEB,#FEF9C3);border:1px solid #FDE68A;border-radius:14px;padding:20px 22px;margin-bottom:22px;}
  .prep-title{font-size:12px;font-weight:700;color:#92400E;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
  .prep-item{display:flex;align-items:flex-start;gap:12px;margin-bottom:10px;}
  .prep-check{width:20px;height:20px;border-radius:6px;background:#D97706;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;}
  .prep-text{font-size:13.5px;color:#451A03;line-height:1.5;}
  .note{background:#FFF7ED;border:1px solid #FED7AA;border-radius:12px;padding:16px 20px;font-size:13.5px;color:#7C2D12;line-height:1.7;}
  .footer{background:#F8FAFC;border-radius:0 0 16px 16px;padding:22px 32px;text-align:center;border-top:1px solid #EDF2F7;}
  .footer-logo{font-size:13px;font-weight:700;color:#1E3A5F;}
  .footer-divider{width:40px;height:2px;background:linear-gradient(90deg,#D97706,#F59E0B);border-radius:2px;margin:10px auto;}
  .footer-text{font-size:12px;color:#94A3B8;line-height:1.7;}
  .footer-copy{font-size:11px;color:#CBD5E1;margin-top:8px;}
  @media(max-width:600px){.topbar-inner,.hero,.body,.footer{padding-left:20px;padding-right:20px;}.hero-title{font-size:22px;}}
</style>
</head>
<body>
<div class="outer">

  <div class="topbar">
    <div class="topbar-accent"></div>
    <div class="topbar-inner">
      <div class="logo-area">
        @php
          $coSlug = strtolower($assessment->application->job->company->slug ?? $assessment->application->job->company->name ?? '');
          $logoFile = str_contains($coSlug,'btc')||str_contains($coSlug,'tricom') ? 'logo-btc-draft.png' : (str_contains($coSlug,'btp')||str_contains($coSlug,'paint') ? 'logo-btp-draft.png' : null);
          $logoUrl = $logoFile ? url('/img/'.$logoFile) : null;
        @endphp
        <div style="width:44px;height:44px;border-radius:10px;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;padding:4px;">
          @if($logoUrl)
          <img src="{{ $logoUrl }}" alt="Logo" style="width:100%;height:100%;object-fit:contain;">
          @else
          <span style="font-size:20px;">🏢</span>
          @endif
        </div>
        <div>
          <div class="company-name">{{ $assessment->application->job->company->name ?? ($brandText ?? config('app.name','Bonecom Career')) }}</div>
          <div class="company-sub">Tim Rekrutmen & SDM</div>
        </div>
      </div>
      <div class="topbar-badge">Official Communication</div>
    </div>
  </div>

  <div class="hero">
    <div class="hero-icon-wrap">📋</div>
    <div class="hero-tag">✓ Selamat — Anda lolos tahap Assessment</div>
    <h1 class="hero-title">Undangan Assessment</h1>
    <p class="hero-sub">Kami mengundang Anda untuk mengikuti sesi assessment sebagai tahap selanjutnya dalam proses seleksi.</p>
  </div>

  <div class="body">
    <p class="greeting">Yth. <strong>{{ $assessment->application->user->name ?? 'Pelamar' }}</strong>,</p>
    <p class="intro">
      Selamat! Anda telah berhasil melewati tahap interview bersama <strong>{{ $assessment->application->job->company->name ?? 'kami' }}</strong>.
      Kami mengundang Anda untuk mengikuti <strong>{{ $assessment->title ?? 'Assessment' }}</strong>
      sebagai bagian dari proses seleksi posisi yang Anda lamar.
    </p>

    <div class="card">
      <div class="card-header">
        <div class="card-header-icon">📋</div>
        <div class="card-header-title">Detail Jadwal Assessment</div>
      </div>
      <div style="border-radius:0 0 10px 10px;overflow:hidden;">
        <div class="info-row">
          <div class="ic" style="background:#EFF6FF;">💼</div>
          <div>
            <div class="info-label">Posisi yang Dilamar</div>
            <div class="info-value">{{ $assessment->application->job->title ?? '-' }}</div>
          </div>
        </div>
        <div class="info-row">
          <div class="ic" style="background:#FFFBEB;">📝</div>
          <div>
            <div class="info-label">Nama Assessment</div>
            <div class="info-value">{{ $assessment->title ?? '-' }}</div>
            <span class="badge badge-amber">{{ $assessment->assessment_type ?? '-' }}</span>
          </div>
        </div>
        <div class="info-row">
          <div class="ic" style="background:#F5F3FF;">🗓️</div>
          <div>
            <div class="info-label">Tanggal & Waktu</div>
            <div class="info-value">{{ $assessment->scheduled_at ? \Carbon\Carbon::parse($assessment->scheduled_at)->translatedFormat('l, d F Y') : '-' }}</div>
            <div style="font-size:13px;color:#D97706;font-weight:600;margin-top:2px;">Pukul {{ $assessment->scheduled_at ? \Carbon\Carbon::parse($assessment->scheduled_at)->format('H:i') : '-' }} WIB</div>
          </div>
        </div>
        <div class="info-row">
          <div class="ic" style="background:#F0FDFA;">📍</div>
          <div>
            <div class="info-label">Lokasi / Platform</div>
            <div class="info-value">{{ $assessment->location ?? 'Akan dikonfirmasi' }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="prep">
      <div class="prep-title"><span style="font-size:15px;">🎒</span> Persiapan yang Perlu Dibawa</div>
      @foreach(['KTP / Kartu identitas asli','Alat tulis (pensil & pulpen)','CV terbaru','Hadir 15 menit sebelum waktu mulai','Kondisi fisik & mental yang prima'] as $item)
      <div class="prep-item">
        <div class="prep-check">
          <svg width="11" height="11" viewBox="0 0 12 12" fill="none"><polyline points="2,6 5,9 10,3" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="prep-text">{{ $item }}</div>
      </div>
      @endforeach
    </div>

    <div class="note">
      <strong style="color:#92400E;">⏰ Harap hadir tepat waktu.</strong>
      Keterlambatan atau ketidakhadiran tanpa konfirmasi dapat mempengaruhi proses seleksi Anda.
    </div>
  </div>

  <div class="footer">
    <div class="footer-logo">{{ $assessment->application->job->company->name ?? ($brandText ?? config('app.name','Bonecom Career')) }}</div>
    <div class="footer-divider"></div>
    <div class="footer-text">Jika ada pertanyaan, silakan hubungi tim HRD kami.<br>Email ini dikirim secara otomatis oleh sistem rekrutmen.</div>
    <div class="footer-copy">© IT Department By A Febri H &nbsp;·&nbsp; {{ $brandText ?? config('app.name','Bonecom Career') }}</div>
  </div>

</div>
</body>
</html>