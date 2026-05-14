<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Undangan Interview — {{ $interview->application->job->company->name ?? ($brandText ?? config('app.name','Bonecom Career')) }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Inter',Arial,sans-serif;background:#F0F4F8;color:#1A202C;-webkit-text-size-adjust:100%;}
  .outer{max-width:620px;margin:40px auto;padding:0 16px 48px;}

  /* ── TOP BAR ── */
  .topbar{background:#1E3A5F;border-radius:16px 16px 0 0;padding:0;overflow:hidden;}
  .topbar-accent{height:4px;background:linear-gradient(90deg,#3B82F6,#8B5CF6,#06B6D4);}
  .topbar-inner{padding:28px 36px 24px;display:flex;align-items:center;justify-content:space-between;}
  .logo-area{display:flex;align-items:center;gap:12px;}
  .logo-circle{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:20px;}
  .company-name{color:#fff;font-size:17px;font-weight:700;letter-spacing:-.3px;}
  .company-sub{color:rgba(255,255,255,.55);font-size:12px;margin-top:1px;}
  .topbar-badge{background:rgba(59,130,246,.25);border:1px solid rgba(59,130,246,.4);color:#93C5FD;font-size:11px;font-weight:600;padding:5px 12px;border-radius:20px;}

  /* ── HERO ── */
  .hero{background:#fff;padding:40px 36px 32px;text-align:center;border-bottom:1px solid #EDF2F7;}
  .hero-icon-wrap{width:72px;height:72px;border-radius:20px;background:linear-gradient(135deg,#EEF2FF,#E0E7FF);margin:0 auto 20px;display:flex;align-items:center;justify-content:center;}
  .hero-icon{font-size:32px;line-height:1;}
  .hero-tag{display:inline-block;background:#F0FDF4;color:#16A34A;font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;border:1px solid #BBF7D0;margin-bottom:16px;letter-spacing:.5px;text-transform:uppercase;}
  .hero-title{font-size:28px;font-weight:800;color:#0F172A;letter-spacing:-.5px;line-height:1.2;margin-bottom:10px;}
  .hero-sub{font-size:15px;color:#64748B;line-height:1.6;max-width:400px;margin:0 auto;}

  /* ── BODY ── */
  .body{background:#fff;padding:32px 36px;}
  .greeting{font-size:16px;color:#1A202C;margin-bottom:8px;}
  .greeting strong{color:#1E3A5F;}
  .intro{font-size:14px;color:#4A5568;line-height:1.8;margin-bottom:28px;padding-bottom:24px;border-bottom:1px solid #EDF2F7;}

  /* ── DETAIL CARD ── */
  .card{background:#F8FAFC;border:1px solid #E2E8F0;border-radius:16px;padding:8px;margin-bottom:28px;overflow:hidden;}
  .card-header{background:linear-gradient(135deg,#1E3A5F,#2563EB);padding:14px 20px;border-radius:10px 10px 0 0;display:flex;align-items:center;gap:10px;}
  .card-header-icon{width:28px;height:28px;background:rgba(255,255,255,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;}
  .card-header-title{font-size:13px;font-weight:700;color:#fff;letter-spacing:.3px;}
  .card-body{background:#fff;border-radius:0 0 10px 10px;padding:4px 0;}
  .info-row{display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #F1F5F9;}
  .info-row:last-child{border-bottom:none;}
  .info-icon-wrap{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;}
  .ic-blue{background:#EFF6FF;}
  .ic-purple{background:#F5F3FF;}
  .ic-green{background:#F0FDF4;}
  .ic-orange{background:#FFF7ED;}
  .ic-teal{background:#F0FDFA;}
  .info-text{}
  .info-label{font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.8px;margin-bottom:3px;}
  .info-value{font-size:14px;font-weight:600;color:#1A202C;line-height:1.4;}
  .info-badge{display:inline-block;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-top:2px;}
  .badge-blue{background:#DBEAFE;color:#1D4ED8;}
  .badge-purple{background:#EDE9FE;color:#6D28D9;}

  /* ── CTA ── */
  .cta-wrap{text-align:center;margin-bottom:28px;}
  .cta{display:inline-block;background:linear-gradient(135deg,#1E40AF,#2563EB);color:#fff;text-decoration:none;padding:15px 40px;border-radius:12px;font-size:15px;font-weight:700;letter-spacing:-.2px;border:none;}

  /* ── PREP SECTION ── */
  .prep{background:linear-gradient(135deg,#F0FDF4,#ECFDF5);border:1px solid #BBF7D0;border-radius:14px;padding:22px 24px;margin-bottom:28px;}
  .prep-title{font-size:13px;font-weight:700;color:#065F46;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
  .prep-item{display:flex;align-items:flex-start;gap:12px;margin-bottom:10px;}
  .prep-item:last-child{margin-bottom:0;}
  .prep-check{width:20px;height:20px;border-radius:6px;background:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;}
  .prep-check svg{width:11px;height:11px;}
  .prep-text{font-size:13.5px;color:#1A3A2E;line-height:1.5;}

  /* ── DIVIDER ── */
  .divider{height:1px;background:linear-gradient(90deg,transparent,#E2E8F0,transparent);margin:24px 0;}

  /* ── FOOTER ── */
  .footer{background:#F8FAFC;border-radius:0 0 16px 16px;padding:24px 36px;text-align:center;border-top:1px solid #EDF2F7;}
  .footer-logo{font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px;}
  .footer-text{font-size:12px;color:#94A3B8;line-height:1.7;}
  .footer-divider{width:40px;height:2px;background:linear-gradient(90deg,#3B82F6,#8B5CF6);border-radius:2px;margin:12px auto;}
  .footer-copy{font-size:11px;color:#CBD5E1;margin-top:8px;}

  @media(max-width:600px){
    .outer{padding:0 8px 32px;}
    .topbar-inner,.hero,.body,.footer{padding-left:20px;padding-right:20px;}
    .hero-title{font-size:22px;}
    .cta{padding:13px 28px;}
  }
</style>
</head>
<body>
<div class="outer">

  {{-- ── TOP BAR ── --}}
  <div class="topbar">
    <div class="topbar-accent"></div>
    <div class="topbar-inner">
      <div class="logo-area">
        @php
          $coSlug = strtolower($interview->application->job->company->slug ?? $interview->application->job->company->name ?? '');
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
          <div class="company-name">{{ $interview->application->job->company->name ?? ($brandText ?? config('app.name','Bonecom Career')) }}</div>
          <div class="company-sub">Tim Rekrutmen & SDM</div>
        </div>
      </div>
      <div class="topbar-badge">Official Communication</div>
    </div>
  </div>

  {{-- ── HERO ── --}}
  <div class="hero">
    <div class="hero-icon-wrap">
      <div class="hero-icon">📅</div>
    </div>
    <div class="hero-tag">✓ Selamat — Anda lolos tahap screening</div>
    <h1 class="hero-title">Undangan Interview</h1>
    <p class="hero-sub">Kami dengan senang hati mengundang Anda untuk mengikuti sesi interview bersama tim kami.</p>
  </div>

  {{-- ── BODY ── --}}
  <div class="body">
    <p class="greeting">Yth. <strong>{{ $interview->application->user->name ?? 'Pelamar' }}</strong>,</p>
    <p class="intro">
      Terima kasih atas antusiasme Anda bergabung bersama <strong>{{ $interview->application->job->company->name ?? 'kami' }}</strong>.
      Setelah melalui proses seleksi awal, kami dengan senang hati mengundang Anda untuk hadir
      pada sesi <strong>Interview {{ strtoupper($interview->interview_type ?? 'HR') }}</strong>.
      Berikut detail jadwal yang perlu Anda catat:
    </p>

    {{-- Detail Card --}}
    <div class="card">
      <div class="card-header">
        <div class="card-header-icon">📋</div>
        <div class="card-header-title">Detail Jadwal Interview</div>
      </div>
      <div class="card-body">
        <div class="info-row">
          <div class="info-icon-wrap ic-blue">💼</div>
          <div class="info-text">
            <div class="info-label">Posisi yang Dilamar</div>
            <div class="info-value">{{ $interview->application->job->title ?? '-' }}</div>
            <span class="info-badge badge-blue">{{ $interview->application->job->department->name ?? '' }}</span>
          </div>
        </div>
        <div class="info-row">
          <div class="info-icon-wrap ic-purple">🗓️</div>
          <div class="info-text">
            <div class="info-label">Tanggal & Waktu</div>
            <div class="info-value">
              {{ $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->translatedFormat('l, d F Y') : '-' }}
            </div>
            <div style="font-size:13px;color:#2563EB;font-weight:600;margin-top:2px;">
              Pukul {{ $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->format('H:i') : '-' }} WIB
            </div>
          </div>
        </div>
        <div class="info-row">
          <div class="info-icon-wrap ic-orange">🎯</div>
          <div class="info-text">
            <div class="info-label">Tipe Interview</div>
            <div class="info-value">Interview {{ strtoupper($interview->interview_type ?? 'HR') }}</div>
            <span class="info-badge badge-purple">
              {{ $interview->interview_type === 'hr' ? 'Wawancara dengan Tim HR' : 'Wawancara dengan User/Atasan' }}
            </span>
          </div>
        </div>
        <div class="info-row">
          <div class="info-icon-wrap ic-teal">📍</div>
          <div class="info-text">
            <div class="info-label">Lokasi / Platform</div>
            <div class="info-value">{{ $interview->location ?? 'Akan dikonfirmasi' }}</div>
            @if($interview->location && (str_contains(strtolower($interview->location),'meet') || str_contains(strtolower($interview->location),'zoom')))
            <div style="font-size:12px;color:#0891B2;margin-top:3px;">🔗 Interview dilakukan secara online</div>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- CTA Button --}}
    {{-- Preparation --}}
    <div class="prep">
      <div class="prep-title">
        <span style="font-size:16px;">🎒</span> Persiapan yang Perlu Dibawa
      </div>
      @foreach([
        'KTP / Kartu identitas asli',
        'CV terbaru (cetak & digital)',
        'Ijazah & transkrip nilai asli',
        'Portofolio / karya (jika relevan)',
        'Berpakaian rapi dan profesional',
      ] as $item)
      <div class="prep-item">
        <div class="prep-check">
          <svg viewBox="0 0 12 12" fill="none">
            <polyline points="2,6 5,9 10,3" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <div class="prep-text">{{ $item }}</div>
      </div>
      @endforeach
    </div>

    {{-- Note --}}
    <div style="background:#FFF7ED;border:1px solid #FED7AA;border-radius:12px;padding:16px 20px;font-size:13.5px;color:#7C2D12;line-height:1.7;">
      <strong style="color:#92400E;">⏰ Harap hadir tepat waktu.</strong>
      Jika Anda tidak dapat hadir atau membutuhkan penjadwalan ulang, segera hubungi tim HRD kami sebelum hari pelaksanaan.
    </div>
  </div>

  {{-- ── FOOTER ── --}}
  <div class="footer">
    <div class="footer-logo">{{ $interview->application->job->company->name ?? ($brandText ?? config('app.name','Bonecom Career')) }}</div>
    <div class="footer-divider"></div>
    <div class="footer-text">
      Jika ada pertanyaan, silakan hubungi tim HRD kami.<br>
      Email ini dikirim secara otomatis oleh sistem rekrutmen.
    </div>
    <div class="footer-copy">© IT Department By A Febri H &nbsp;·&nbsp; {{ $brandText ?? config('app.name','Bonecom Career') }}</div>
  </div>

</div>
</body>
</html>