<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RecruitSys — Platform Rekrutmen Digital</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
:root{--navy:#1E3A5F;--orange:#F97316;--cyan:#0891B2;--light:#F0F7FF;}
*{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'Inter',sans-serif;background:#fff;overflow-x:hidden;}

/* NAVBAR */
.navbar{background:rgba(255,255,255,.97);backdrop-filter:blur(14px);border-bottom:1px solid #E2EAF4;padding:14px 0;position:sticky;top:0;z-index:1000;}
.navbar{padding:10px 0 !important;}
.navbar-brand{font-family:'Poppins',sans-serif;font-weight:800;font-size:22px;color:var(--navy) !important;letter-spacing:-.3px;display:inline-flex !important;align-items:center;gap:14px;}
.navbar-brand span{color:var(--cyan);}
.brand-logo{width:60px;height:60px;border-radius:14px;background:#fff;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(30,58,95,.14);border:1px solid rgba(30,58,95,.06);overflow:hidden;flex-shrink:0;transition:transform .25s;}
.navbar-brand:hover .brand-logo{transform:scale(1.04);}
.brand-logo img{width:46px;height:auto;object-fit:contain;}
.brand-logo.fallback{background:linear-gradient(135deg,var(--navy),#2563EB);color:#fff;font-weight:900;font-size:20px;letter-spacing:-.5px;}
.brand-meta{display:flex;flex-direction:column;line-height:1;}
.brand-meta .nm{font-size:22px;font-weight:800;color:var(--navy);line-height:1;letter-spacing:-.4px;}
.brand-meta .nm span{color:var(--cyan);}
.brand-meta .sb{font-size:11px;color:#64748B;letter-spacing:.6px;margin-top:5px;font-weight:500;}
@media (max-width:600px){
    .brand-logo{width:48px;height:48px;border-radius:12px;}
    .brand-logo img{width:36px;}
    .brand-meta .nm{font-size:18px;}
    .brand-meta .sb{display:none;}
}
.nav-link{font-size:13.5px;font-weight:500;color:#4A5568 !important;transition:color .2s;padding:6px 14px !important;}
.nav-link:hover{color:var(--navy) !important;}
.btn-login{background:transparent;border:1.5px solid #CBD5E1;color:var(--navy);border-radius:8px;font-size:13.5px;font-weight:600;padding:7px 18px;transition:all .2s;}
.btn-login:hover{background:#F8FAFC;border-color:#94A3B8;}
.btn-register{background:linear-gradient(135deg,var(--orange),#FB923C);border:none;color:#fff;border-radius:8px;font-size:13.5px;font-weight:700;padding:8px 20px;transition:all .25s;box-shadow:0 4px 14px rgba(249,115,22,.3);}
.btn-register:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(249,115,22,.45);color:#fff;}

/* HERO */
.hero{background:linear-gradient(160deg,#F0F7FF 0%,#E8F4FD 40%,#FFF7F0 100%);min-height:92vh;display:flex;align-items:center;position:relative;overflow:hidden;padding:80px 0;}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(8,145,178,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(8,145,178,.05) 1px,transparent 1px);background-size:44px 44px;}
.orb{position:absolute;border-radius:50%;filter:blur(80px);}
.orb-1{width:500px;height:500px;background:radial-gradient(circle,rgba(249,115,22,.1),transparent);top:-120px;right:-100px;}
.orb-2{width:400px;height:400px;background:radial-gradient(circle,rgba(8,145,178,.1),transparent);bottom:-100px;left:-80px;}
.hero-tag{display:inline-flex;align-items:center;gap:7px;background:rgba(8,145,178,.1);border:1px solid rgba(8,145,178,.22);color:var(--cyan);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;letter-spacing:.7px;text-transform:uppercase;margin-bottom:18px;}
.pdot{width:6px;height:6px;border-radius:50%;background:var(--cyan);animation:pd 2s infinite;}
@keyframes pd{0%,100%{opacity:1}50%{opacity:.3}}
.hero-title{font-family:'Poppins',sans-serif;font-size:clamp(2rem,4vw,3.4rem);font-weight:900;color:var(--navy);line-height:1.12;letter-spacing:-1px;margin-bottom:16px;}
.hero-title .ao{color:var(--orange);}
.hero-sub{font-size:1.05rem;color:#5A7A9B;line-height:1.8;max-width:500px;margin-bottom:32px;}
.btn-primary-hero{background:linear-gradient(135deg,var(--orange),#FB923C);border:none;color:#fff;font-weight:700;font-size:15px;padding:14px 30px;border-radius:10px;transition:all .3s;box-shadow:0 6px 20px rgba(249,115,22,.3);display:inline-flex;align-items:center;gap:8px;text-decoration:none;}
.btn-primary-hero:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(249,115,22,.45);color:#fff;}
.btn-secondary-hero{background:#fff;border:1.5px solid #CBD5E1;color:var(--navy);font-weight:600;font-size:15px;padding:13px 24px;border-radius:10px;transition:all .3s;display:inline-flex;align-items:center;gap:8px;text-decoration:none;}
.btn-secondary-hero:hover{border-color:var(--navy);background:#F8FAFC;color:var(--navy);}
.av-stack{display:flex;}
.av{width:36px;height:36px;border-radius:50%;border:2.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;margin-left:-10px;}
.av:first-child{margin-left:0;}

/* Dashboard card */
.dash-card{background:#fff;border:1.5px solid #E2EAF4;border-radius:20px;padding:22px;box-shadow:0 24px 60px rgba(30,58,95,.1);animation:card-in .8s ease both .3s;opacity:0;}
@keyframes card-in{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
.dash-hdr{background:linear-gradient(135deg,var(--navy),#2563EB);border-radius:12px;padding:16px 18px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;}
.live-b{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.15);color:#fff;font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;}
.ldot{width:5px;height:5px;border-radius:50%;background:#4ADE80;animation:pd 1.5s infinite;}
.pipe-item{display:flex;align-items:center;gap:10px;margin-bottom:11px;}
.pipe-label{font-size:12px;color:#4A5568;min-width:108px;}
.pipe-bar{flex:1;height:8px;background:#F1F5F9;border-radius:4px;overflow:hidden;}
.pipe-fill{height:100%;border-radius:4px;transition:width 1.5s ease;width:0;}
.pipe-count{font-size:12px;font-weight:700;color:var(--navy);min-width:28px;text-align:right;}
.mini-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px;}
.mini-s{background:#F8FAFC;border:1px solid #E2EAF4;border-radius:10px;padding:12px;text-align:center;}
.ms-num{font-family:'Poppins',sans-serif;font-size:20px;font-weight:800;color:var(--navy);}
.ms-lbl{font-size:10px;color:#94A3B8;text-transform:uppercase;letter-spacing:.6px;margin-top:2px;}

/* STATS STRIP */
.strip{background:var(--navy);padding:30px 0;}
.stat-item{text-align:center;}
.stat-num{font-family:'Poppins',sans-serif;font-size:1.9rem;font-weight:800;color:#fff;}
.stat-lbl{font-size:11px;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.8px;margin-top:3px;}
.stat-div{width:1px;background:rgba(255,255,255,.15);height:48px;}

/* FEATURES */
.features{padding:88px 0;background:#fff;}
.sec-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(249,115,22,.1);border:1px solid rgba(249,115,22,.2);color:var(--orange);font-size:10px;font-weight:700;padding:4px 12px;border-radius:20px;letter-spacing:.7px;text-transform:uppercase;}
.sec-title{font-family:'Poppins',sans-serif;font-size:clamp(1.7rem,2.8vw,2.4rem);font-weight:800;color:var(--navy);letter-spacing:-.4px;margin:10px 0 8px;}
.sec-sub{font-size:14px;color:#64748B;line-height:1.75;max-width:500px;}
.feat-card{background:#fff;border:1.5px solid #E8EFF8;border-radius:16px;padding:26px;transition:all .35s;height:100%;}
.feat-card:hover{border-color:var(--cyan);transform:translateY(-6px);box-shadow:0 20px 44px rgba(8,145,178,.08);}
.feat-icon{width:50px;height:50px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px;}
.fi-o{background:linear-gradient(135deg,#FEF3C7,#FED7AA);}
.fi-c{background:linear-gradient(135deg,#CFFAFE,#BAE6FD);}
.fi-b{background:linear-gradient(135deg,#DBEAFE,#BFDBFE);}
.fi-p{background:linear-gradient(135deg,#EDE9FE,#DDD6FE);}
.feat-title{font-size:15px;font-weight:700;color:var(--navy);margin-bottom:7px;}
.feat-desc{font-size:13px;color:#64748B;line-height:1.7;}

/* ALUR */
.alur{background:linear-gradient(160deg,#F0F7FF,#E8F4FD);padding:88px 0;}
.alur-card{background:#fff;border:1.5px solid #E2EAF4;border-radius:14px;padding:24px;transition:all .3s;height:100%;box-shadow:0 4px 16px rgba(30,58,95,.04);}
.alur-card:hover{border-color:var(--cyan);transform:translateY(-5px);box-shadow:0 14px 36px rgba(8,145,178,.1);}
.alur-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:14px;}
.alur-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:6px;}
.alur-desc{font-size:13px;color:#64748B;line-height:1.65;}
.wf-box{background:#fff;border:1.5px solid #E2EAF4;border-radius:14px;padding:20px 28px;box-shadow:0 4px 16px rgba(30,58,95,.04);}
.wf-step{text-align:center;}
.wf-icon{font-size:24px;margin-bottom:6px;}
.wf-label{font-size:12px;font-weight:600;color:#64748B;}
.wf-arrow{color:#CBD5E1;font-size:20px;padding-bottom:20px;}

/* CTA */
.cta-section{background:linear-gradient(135deg,var(--navy),#2563EB);padding:96px 0;position:relative;overflow:hidden;}
.cta-section::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);background-size:50px 50px;}
.btn-cta{background:linear-gradient(135deg,var(--orange),#FB923C);border:none;color:#fff;font-weight:800;font-size:16px;padding:16px 40px;border-radius:12px;transition:all .3s;animation:pulse-cta 3s infinite;text-decoration:none;display:inline-flex;align-items:center;gap:8px;}
@keyframes pulse-cta{0%,100%{box-shadow:0 8px 28px rgba(249,115,22,.45)}50%{box-shadow:0 8px 46px rgba(249,115,22,.7)}}
.btn-cta:hover{transform:translateY(-2px) scale(1.02);color:#fff;}

/* FOOTER */
.footer{background:#0D1B2A;padding:52px 0 28px;border-top:1px solid rgba(255,255,255,.07);}
.footer-brand{font-family:'Poppins',sans-serif;font-weight:800;font-size:20px;color:#fff;}
.footer-brand span{color:var(--cyan);}
.footer-desc{font-size:13px;color:rgba(255,255,255,.4);line-height:1.7;max-width:250px;margin-top:10px;}
.footer-heading{font-size:11px;font-weight:700;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;}
.footer-link{display:block;font-size:13px;color:rgba(255,255,255,.5);text-decoration:none;margin-bottom:10px;transition:color .2s;}
.footer-link:hover{color:#fff;}
.footer-divider{height:1px;background:rgba(255,255,255,.07);margin:32px 0 20px;}
.footer-copy{font-size:12px;color:rgba(255,255,255,.25);}

/* Fade-up */
.fade-up{opacity:0;transform:translateY(36px);transition:opacity .65s ease,transform .65s ease;}
.fade-up.visible{opacity:1;transform:translateY(0);}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
  <a class="navbar-brand" href="/">
    <span class="brand-logo">
      <img src="{{ asset('img/logo-btc-draft.png') }}" alt="Bonecom Tricom" onerror="this.parentElement.classList.add('fallback');this.outerHTML='RS'">
    </span>
    <span class="brand-meta">
      <span class="nm">Recruit<span>Sys</span></span>
      <span class="sb">Industrial Recruitment Platform</span>
    </span>
  </a>
  <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
    <i class="bi bi-list" style="font-size:22px;color:var(--navy);"></i>
  </button>
  <div class="collapse navbar-collapse" id="navMain">
    <ul class="navbar-nav mx-auto gap-1">
      <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
      <li class="nav-item"><a class="nav-link" href="#alur">Alur Rekrutmen</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('public.jobs') }}">Lowongan</a></li>
    </ul>
    <div class="d-flex gap-2 align-items-center mt-2 mt-lg-0">
      <a href="{{ route('login') }}" class="btn-login">Masuk</a>
      <a href="{{ route('register') }}" class="btn-register">Daftar Sekarang</a>
    </div>
  </div>
</div>
</nav>

<!-- HERO -->
<section class="hero py-0">
  <div class="hero-grid"></div>
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="container position-relative" style="z-index:2;">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 fade-up">
        @php $cms = \App\Models\CmsContent::section('hero') ?? null; @endphp
        <div class="hero-tag"><span class="pdot"></span>Platform Rekrutmen Digital</div>
        <h1 class="hero-title">
          Temukan Talenta Terbaik<br>untuk <span class="ao">Perusahaan Anda</span>
        </h1>
        <p class="hero-sub">Platform rekrutmen terintegrasi yang membantu HR mengelola seluruh proses — dari posting lowongan, seleksi kandidat, hingga penerimaan karyawan.</p>
        <div class="d-flex gap-3 flex-wrap mb-4">
          <a href="{{ route('register') }}" class="btn-primary-hero">
            <i class="bi bi-rocket-takeoff-fill"></i> Mulai Rekrut Sekarang
          </a>
          <a href="{{ route('public.jobs') }}" class="btn-secondary-hero">
            <i class="bi bi-briefcase-fill"></i> Lihat Lowongan
          </a>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="av-stack">
            @foreach([['B','linear-gradient(135deg,#2563EB,#7C3AED)'],['S','linear-gradient(135deg,#059669,#0D9488)'],['A','linear-gradient(135deg,#D97706,#F59E0B)'],['R','linear-gradient(135deg,#DC2626,#E11D48)'],['D','linear-gradient(135deg,#7C3AED,#6D28D9)']] as $i => $a)
            <div class="av" style="background:{{ $a[1] }};z-index:{{ 5-$i }};">{{ $a[0] }}</div>
            @endforeach
          </div>
          <div>
            <div style="font-size:13px;font-weight:700;color:var(--navy);">2,400+ Pelamar Terdaftar</div>
            <div style="font-size:11px;color:#94A3B8;">di 3 perusahaan mitra</div>
          </div>
        </div>
      </div>

      <!-- Dashboard Card -->
      <div class="col-lg-6 fade-up" style="transition-delay:.18s;">
        <div class="dash-card">
          <div class="dash-hdr">
            <div>
              <div style="font-size:10px;font-weight:700;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.8px;">Dashboard Rekrutmen</div>
              <div style="font-size:15px;font-weight:700;color:#fff;margin-top:2px;">Pipeline Kandidat Bulan Ini</div>
            </div>
            <div class="live-b"><span class="ldot"></span>LIVE</div>
          </div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;margin-bottom:14px;">Status Kandidat</div>
          @foreach([
            ['Pelamar Masuk','linear-gradient(90deg,#F97316,#FB923C)',\App\Models\Application::count()],
            ['Lolos Screening','linear-gradient(90deg,#0891B2,#06B6D4)',\App\Models\Application::whereIn('status',['screening_passed','interview_hr','interview_hr_passed','interview_user','assessment','staff_medical','offering','hired'])->count()],
            ['Interview','linear-gradient(90deg,#7C3AED,#8B5CF6)',\App\Models\Application::whereIn('status',['interview_hr','interview_hr_passed','interview_user'])->count()],
            ['Assessment','linear-gradient(90deg,#D97706,#F59E0B)',\App\Models\Application::whereIn('status',['assessment','assessment_passed'])->count()],
            ['Diterima','linear-gradient(90deg,#059669,#10B981)',\App\Models\Application::where('status','hired')->count()],
          ] as $i => $p)
          @php $total = max(\App\Models\Application::count(), 1); $pct = $i===0 ? 100 : round(($p[2]/$total)*100); @endphp
          <div class="pipe-item">
            <span class="pipe-label" style="font-size:12px;color:#4A5568;min-width:110px;">{{ $p[0] }}</span>
            <div class="pipe-bar"><div class="pipe-fill pipe-anim" style="background:{{ $p[1] }};--pct:{{ $pct }}%;"></div></div>
            <span class="pipe-count" style="font-size:12px;font-weight:700;color:var(--navy);min-width:28px;text-align:right;">{{ $p[2] }}</span>
          </div>
          @endforeach
          <div class="mini-stats">
            <div class="mini-s">
              <div class="ms-num">{{ $jobs->count() }}</div>
              <div class="ms-lbl">Lowongan</div>
            </div>
            <div class="mini-s">
              <div class="ms-num">{{ \App\Models\Application::count() }}</div>
              <div class="ms-lbl">Pelamar</div>
            </div>
            <div class="mini-s">
              <div class="ms-num">{{ \App\Models\Company::where('is_active',true)->count() }}</div>
              <div class="ms-lbl">Perusahaan</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS STRIP -->
<div class="strip">
  <div class="container">
    <div class="d-flex align-items-center justify-content-center flex-wrap gap-2">
      @foreach([
        [\App\Models\Application::count().'+','Pelamar Aktif'],
        [$jobs->count(),'Lowongan Tersedia'],
        [\App\Models\Company::where('is_active',true)->count(),'Perusahaan Mitra'],
        [\App\Models\Application::where('status','hired')->count(),'Karyawan Diterima'],
      ] as $s)
      <div class="stat-item px-4">
        <div class="stat-num">{{ $s[0] }}</div>
        <div class="stat-lbl">{{ $s[1] }}</div>
      </div>
      <div class="stat-div d-none d-md-block"></div>
      @endforeach
    </div>
  </div>
</div>

<!-- FEATURES -->
<section class="features" id="fitur">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="sec-tag mx-auto"><i class="bi bi-stars me-1"></i>Fitur Platform</div>
      <h2 class="sec-title mt-2">Semua yang Anda Butuhkan<br>dalam Satu Platform</h2>
      <p class="sec-sub mx-auto mt-2">Kelola proses rekrutmen dari awal hingga akhir dengan fitur lengkap yang mudah digunakan.</p>
    </div>
    <div class="row g-4">
      @foreach([
        ['fi-o','bi-trophy-fill','Ranking Kandidat','Sistem penilaian otomatis membantu HR menemukan kandidat terbaik berdasarkan kriteria yang ditentukan perusahaan.'],
        ['fi-c','bi-credit-card-2-front-fill','OCR Dokumen','Ekstraksi data dari KTP dan dokumen kandidat secara otomatis untuk mempercepat proses administrasi.'],
        ['fi-b','bi-graph-up-arrow','Laporan & Analitik','Pantau seluruh proses rekrutmen dengan laporan real-time yang mudah dipahami oleh tim HR.'],
        ['fi-p','bi-person-lines-fill','Manajemen Kandidat','Kelola data seluruh pelamar dalam satu sistem terpusat dari lamaran hingga keputusan akhir.'],
        ['fi-o','bi-envelope-check-fill','Notifikasi Otomatis','Kirim undangan interview, jadwal assessment, dan pengumuman hasil via email & WhatsApp langsung.'],
        ['fi-c','bi-building','Multi Perusahaan','Satu platform untuk mengelola rekrutmen di beberapa perusahaan atau divisi sekaligus dengan mudah.'],
      ] as $i => $f)
      <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:{{ $i * 0.08 }}s;">
        <div class="feat-card">
          <div class="feat-icon {{ $f[0] }}">
            <i class="bi {{ $f[1] }}" style="color:{{ str_contains($f[0],'fi-o') ? '#D97706' : (str_contains($f[0],'fi-c') ? '#0891B2' : (str_contains($f[0],'fi-b') ? '#2563EB' : '#7C3AED')) }};font-size:22px;"></i>
          </div>
          <div class="feat-title">{{ $f[2] }}</div>
          <div class="feat-desc">{{ $f[3] }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ALUR REKRUTMEN -->
<section class="alur" id="alur">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="sec-tag mx-auto"><i class="bi bi-arrow-repeat me-1"></i>Alur Rekrutmen</div>
      <h2 class="sec-title mt-2">Proses Rekrutmen yang<br><span style="color:var(--orange);">Terstruktur & Efisien</span></h2>
      <p class="sec-sub mx-auto mt-2">Ikuti alur rekrutmen yang jelas dan terstandarisasi untuk setiap posisi di perusahaan Anda.</p>
    </div>
    <div class="row g-4 mb-4">
      @foreach([
        ['fi-o','bi-megaphone-fill','Posting Lowongan','Buat dan publikasikan lowongan kerja dengan mudah, lengkap dengan persyaratan dan deskripsi pekerjaan.'],
        ['fi-c','bi-funnel-fill','Seleksi Berkas','Tinjau dan saring lamaran masuk secara sistematis berdasarkan kriteria yang telah ditetapkan.'],
        ['fi-b','bi-chat-square-text-fill','Proses Interview','Jadwalkan dan kelola sesi wawancara HR maupun user dengan sistem notifikasi terintegrasi.'],
        ['fi-p','bi-check-circle-fill','Penerimaan','Buat keputusan penerimaan dan kelola dokumen onboarding karyawan baru dengan mudah.'],
      ] as $i => $a)
      <div class="col-md-6 col-lg-3 fade-up" style="transition-delay:{{ $i * 0.1 }}s;">
        <div class="alur-card">
          <div class="alur-icon {{ $a[0] }}">
            <i class="bi {{ $a[1] }}" style="color:{{ str_contains($a[0],'fi-o') ? '#D97706' : (str_contains($a[0],'fi-c') ? '#0891B2' : (str_contains($a[0],'fi-b') ? '#2563EB' : '#7C3AED')) }};font-size:20px;"></i>
          </div>
          <div style="font-size:12px;font-weight:700;color:var(--orange);margin-bottom:6px;">Tahap {{ $i + 1 }}</div>
          <div class="alur-title">{{ $a[2] }}</div>
          <div class="alur-desc">{{ $a[3] }}</div>
        </div>
      </div>
      @endforeach
    </div>
    <!-- Workflow line -->
    <div class="wf-box fade-up">
      <div class="d-flex align-items-center justify-content-between">
        @foreach([['📋','Posting'],['🔍','Seleksi'],['🎯','Interview'],['📝','Assessment'],['✅','Diterima']] as $i => $w)
          @if($i > 0)<div class="wf-arrow">›</div>@endif
          <div class="wf-step">
            <div class="wf-icon">{{ $w[0] }}</div>
            <div class="wf-label">{{ $w[1] }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container position-relative" style="z-index:2;">
    <div class="text-center fade-up">
      <div class="sec-tag mx-auto" style="background:rgba(249,115,22,.15);border-color:rgba(249,115,22,.3);color:#FB923C;margin-bottom:18px;">
        <i class="bi bi-megaphone me-1"></i> Mulai Sekarang
      </div>
      <h2 style="font-family:'Poppins',sans-serif;font-size:clamp(1.8rem,3vw,2.8rem);font-weight:900;color:#fff;letter-spacing:-.4px;margin-bottom:14px;">
        Siap Memulai Proses<br>Rekrutmen <span style="color:var(--orange);">Lebih Baik?</span>
      </h2>
      <p style="font-size:15px;color:rgba(255,255,255,.6);max-width:460px;margin:0 auto 32px;line-height:1.75;">
        Bergabung dengan perusahaan yang telah mempercayakan proses rekrutmen mereka kepada RecruitSys.
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="{{ route('register') }}" class="btn-cta">
          <i class="bi bi-rocket-takeoff-fill"></i> Daftar Gratis Sekarang
        </a>
        <a href="{{ route('login') }}" class="btn-secondary-hero" style="padding:15px 28px;">
          <i class="bi bi-box-arrow-in-right"></i> Masuk ke Dashboard
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="footer-brand"><i class="bi bi-journal-text me-1" style="color:var(--cyan);"></i>Recruit<span>Sys</span></div>
        <p class="footer-desc">Platform rekrutmen digital terintegrasi untuk perusahaan modern Indonesia.</p>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Platform</div>
        <a href="#fitur" class="footer-link">Fitur</a>
        <a href="#alur" class="footer-link">Alur Rekrutmen</a>
        <a href="{{ route('public.jobs') }}" class="footer-link">Lowongan</a>
        <a href="{{ route('login') }}" class="footer-link">Masuk</a>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Perusahaan</div>
        <a href="#" class="footer-link">Tentang Kami</a>
        <a href="#" class="footer-link">Karir</a>
        <a href="#" class="footer-link">Blog</a>
        <a href="#" class="footer-link">Kontak</a>
      </div>
      <div class="col-lg-4">
        <div class="footer-heading">Kontak</div>
        <div class="d-flex align-items-start gap-2 mb-2">
          <i class="bi bi-geo-alt-fill" style="color:var(--cyan);font-size:13px;margin-top:2px;"></i>
          <span class="footer-link" style="display:inline;">Jakarta, Indonesia</span>
        </div>
        <div class="d-flex align-items-start gap-2 mb-2">
          <i class="bi bi-envelope-fill" style="color:var(--cyan);font-size:13px;margin-top:2px;"></i>
          <span class="footer-link" style="display:inline;">hrd@recruitsys.id</span>
        </div>
      </div>
    </div>
    <div class="footer-divider"></div>
    <div class="d-flex justify-content-between flex-wrap gap-2">
      <div class="footer-copy">© IT Department By A Febri H &nbsp;·&nbsp; RecruitSys 2026</div>
      <div class="footer-copy">Made with ❤️ for Indonesian Industry</div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fade-up on scroll
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
}, {threshold:0.1});
document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));

// Animate pipeline bars
setTimeout(() => {
  document.querySelectorAll('.pipe-anim').forEach(el => {
    const pct = el.style.getPropertyValue('--pct');
    el.style.width = pct;
  });
}, 600);
</script>
</body>
</html>