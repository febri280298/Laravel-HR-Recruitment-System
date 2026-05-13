<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $brandText }} — {{ $brandSubtitle }}</title>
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

/* Jobs Card (replaces pipeline dashboard) */
.dash-card{background:#fff;border:1.5px solid #E2EAF4;border-radius:24px;padding:24px;box-shadow:0 24px 60px rgba(30,58,95,.1);animation:card-in .8s ease both .3s;opacity:0;}
@keyframes card-in{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
.jobs-card-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
.jobs-card-title{font-family:'Poppins',sans-serif;font-size:16px;font-weight:800;color:var(--navy);letter-spacing:-.2px;}
.jobs-card-link{font-size:12.5px;font-weight:600;color:var(--cyan);text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:gap .2s;}
.jobs-card-link:hover{gap:7px;color:var(--cyan);}

.job-item{display:flex;align-items:center;gap:13px;padding:13px 14px;border-radius:14px;background:#F8FAFC;transition:all .25s;text-decoration:none;border:1px solid transparent;}
.job-item + .job-item{margin-top:8px;}
.job-item:hover{background:#fff;border-color:#E2EAF4;box-shadow:0 6px 18px rgba(30,58,95,.06);transform:translateX(2px);}
.job-icon{width:44px;height:44px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.ji-1{background:#FEE2E2;color:#DC2626;}
.ji-2{background:#D1FAE5;color:#059669;}
.ji-3{background:#EDE9FE;color:#7C3AED;}
.ji-4{background:#FED7AA;color:#EA580C;}
.ji-5{background:#DBEAFE;color:#2563EB;}
.ji-6{background:#CFFAFE;color:#0891B2;}
.job-info{flex:1;min-width:0;}
.job-title{font-size:14px;font-weight:700;color:var(--navy);line-height:1.3;}
.job-sub{font-size:11.5px;color:#94A3B8;margin-top:3px;display:flex;align-items:center;gap:5px;flex-wrap:wrap;}
.job-sub .dot{width:3px;height:3px;border-radius:50%;background:#CBD5E1;display:inline-block;}
.job-badge{font-size:10.5px;font-weight:700;padding:4px 11px;border-radius:20px;flex-shrink:0;}
.jb-ft{background:#FEE2E2;color:#DC2626;}
.jb-pt{background:#D1FAE5;color:#059669;}
.jb-ct{background:#EDE9FE;color:#7C3AED;}
.jb-mg{background:#FED7AA;color:#EA580C;}
.job-arrow{color:#CBD5E1;font-size:14px;flex-shrink:0;}

.mini-stats{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:18px;}
.mini-s{background:#F8FAFC;border:1px solid #E2EAF4;border-radius:14px;padding:16px;display:flex;align-items:center;gap:12px;}
.mini-s-ic{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.mini-s-ic.blue{background:#DBEAFE;color:#2563EB;}
.mini-s-ic.green{background:#D1FAE5;color:#059669;}
.ms-num{font-family:'Poppins',sans-serif;font-size:24px;font-weight:800;color:var(--navy);line-height:1;}
.ms-lbl{font-size:11px;color:#94A3B8;margin-top:4px;font-weight:500;}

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

/* Language toggle (ID ↔ EN) — class-based, no reload.
   Body pakai class lang-mode-en (BUKAN lang-en) untuk hindari
   collision dengan rule .lang-en{display:none} yang apply ke
   semua element termasuk body. */
.lang-en{display:none;}
body.lang-mode-en .lang-id{display:none;}
body.lang-mode-en .lang-en{display:inline;}
.lang-toggle{display:inline-flex;align-items:center;gap:6px;background:rgba(8,145,178,.08);border:1.5px solid rgba(8,145,178,.22);color:var(--cyan);border-radius:20px;padding:5px 12px;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;}
.lang-toggle:hover{background:rgba(8,145,178,.15);border-color:rgba(8,145,178,.4);}
.lang-toggle .lt-sep{opacity:.4;font-weight:400;}
body.lang-mode-en .lang-toggle .lt-id{color:var(--cyan);font-weight:700;}
body.lang-mode-en .lang-toggle .lt-en{color:var(--navy);font-weight:800;}
body:not(.lang-mode-en) .lang-toggle .lt-id{color:var(--navy);font-weight:800;}
body:not(.lang-mode-en) .lang-toggle .lt-en{color:var(--cyan);font-weight:700;}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
  <a class="navbar-brand" href="/">
    <span class="brand-logo">
      @if($brandLogo)
        <img src="{{ asset('storage/'.$brandLogo) }}?v={{ time() }}" alt="{{ $brandText }}">
      @else
        <img src="{{ asset('img/logo-btc-draft.png') }}" alt="{{ $brandText }}" onerror="this.parentElement.classList.add('fallback');this.outerHTML='{{ strtoupper(substr($brandPart1,0,1).substr($brandPart2,0,1)) }}'">
      @endif
    </span>
    <span class="brand-meta">
      <span class="nm">{{ $brandPart1 }}@if($brandPart2)<span> {{ $brandPart2 }}</span>@endif</span>
      <span class="sb">{{ $brandSubtitle }}</span>
    </span>
  </a>
  <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
    <i class="bi bi-list" style="font-size:22px;color:var(--navy);"></i>
  </button>
  <div class="collapse navbar-collapse" id="navMain">
    <ul class="navbar-nav mx-auto gap-1">
      <li class="nav-item"><a class="nav-link" href="#fitur"><span class="lang-id">Fitur</span><span class="lang-en">Features</span></a></li>
      <li class="nav-item"><a class="nav-link" href="#alur"><span class="lang-id">Alur Rekrutmen</span><span class="lang-en">Recruitment Flow</span></a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('public.jobs') }}"><span class="lang-id">Lowongan</span><span class="lang-en">Jobs</span></a></li>
    </ul>
    <div class="d-flex gap-2 align-items-center mt-2 mt-lg-0">
      <button type="button" id="langToggle" class="lang-toggle" title="Switch language / Ganti bahasa">
        <i class="bi bi-translate" style="font-size:12px;"></i>
        <span class="lt-id">ID</span><span class="lt-sep">/</span><span class="lt-en">EN</span>
      </button>
      <a href="{{ route('login') }}" class="btn-login"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span></a>
      <a href="{{ route('register') }}" class="btn-register"><span class="lang-id">Daftar Sekarang</span><span class="lang-en">Register Now</span></a>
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
        <div class="hero-tag"><span class="pdot"></span>Bonecom Career Portal</div>
        <h1 class="hero-title">
          <span class="lang-id">
            Membangun<br>
            <span class="ao">Tenaga Kerja</span><br>
            Generasi Baru
          </span>
          <span class="lang-en">
            Building the<br>
            <span class="ao">Next Generation</span><br>
            Workforce
          </span>
        </h1>
        <p class="hero-sub">
          <span class="lang-id">Kami menghubungkan talenta terbaik dengan perusahaan terkemuka, membangun masa depan yang lebih kuat melalui inovasi dan peluang.</span>
          <span class="lang-en">We connect great talent with great companies and build a stronger future together through innovation and opportunity.</span>
        </p>
        <div class="d-flex gap-3 flex-wrap mb-4">
          <a href="{{ route('register') }}" class="btn-primary-hero">
            <span class="lang-id">Awali Masa Depan Cerah</span><span class="lang-en">Bright Futures Start Here</span>
            <i class="bi bi-arrow-up-right"></i>
          </a>
          <a href="{{ route('public.jobs') }}" class="btn-secondary-hero">
            <i class="bi bi-search"></i>
            <span class="lang-id">Jelajahi Lowongan</span><span class="lang-en">Explore Jobs</span>
          </a>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="av-stack">
            @foreach([['B','linear-gradient(135deg,#2563EB,#7C3AED)'],['S','linear-gradient(135deg,#059669,#0D9488)'],['A','linear-gradient(135deg,#D97706,#F59E0B)'],['R','linear-gradient(135deg,#DC2626,#E11D48)']] as $i => $a)
            <div class="av" style="background:{{ $a[1] }};z-index:{{ 5-$i }};">{{ $a[0] }}</div>
            @endforeach
          </div>
          <div>
            <div style="font-size:13px;font-weight:700;color:var(--navy);">
              {{ number_format(max(\App\Models\Application::count(), 2400)) }}+
              <span class="lang-id">Talenta Aktif</span><span class="lang-en">Active Talents</span>
            </div>
            <div style="font-size:11px;color:#94A3B8;">
              <span class="lang-id">Siap membangun masa depan</span><span class="lang-en">Ready to build the future</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Open Jobs Card -->
      <div class="col-lg-6 fade-up" style="transition-delay:.18s;">
        <div class="dash-card">
          <div class="jobs-card-hdr">
            <div class="jobs-card-title">
              <span class="lang-id">Lowongan Kerja yang Lagi Open</span>
              <span class="lang-en">Currently Open Positions</span>
            </div>
            <a href="{{ route('public.jobs') }}" class="jobs-card-link">
              <span class="lang-id">Lihat Semua</span><span class="lang-en">View All Jobs</span>
              <i class="bi bi-arrow-up-right"></i>
            </a>
          </div>

          @php
            $iconMap  = ['bi-activity','bi-gear-fill','bi-code-slash','bi-graph-up-arrow','bi-people-fill','bi-clipboard-data-fill'];
            $colorMap = ['ji-1','ji-2','ji-3','ji-4','ji-5','ji-6'];
            $empBadgeMap = ['full_time'=>['Full-time','jb-ft'],'part_time'=>['Part-time','jb-pt'],'contract'=>['Contract','jb-ct'],'internship'=>['Internship','jb-mg']];
          @endphp

          @forelse($jobs as $i => $job)
            @php
              $iconClass = $iconMap[$i % count($iconMap)];
              $colorClass = $colorMap[$i % count($colorMap)];
              $badge = $empBadgeMap[$job->employment_type] ?? ['Full-time','jb-ft'];
              $location = $job->location ?: ($job->company?->city ?? '-');
            @endphp
            <a href="{{ route('public.job-detail', $job->id) }}" class="job-item">
              <div class="job-icon {{ $colorClass }}"><i class="bi {{ $iconClass }}"></i></div>
              <div class="job-info">
                <div class="job-title">{{ $job->title }}</div>
                <div class="job-sub">
                  <span>{{ $job->company?->name ?? '-' }}</span>
                  <span class="dot"></span>
                  <span>{{ $location }}</span>
                </div>
              </div>
              <span class="job-badge {{ $badge[1] }}">{{ $badge[0] }}</span>
              <i class="bi bi-chevron-right job-arrow"></i>
            </a>
          @empty
            <div style="text-align:center;padding:30px 16px;color:#94A3B8;font-size:13px;">
              <i class="bi bi-briefcase" style="font-size:28px;color:#CBD5E1;display:block;margin-bottom:8px;"></i>
              <span class="lang-id">Belum ada lowongan terbuka saat ini</span>
              <span class="lang-en">No open positions at the moment</span>
            </div>
          @endforelse

          <div class="mini-stats">
            <div class="mini-s">
              <div class="mini-s-ic blue"><i class="bi bi-briefcase-fill"></i></div>
              <div>
                <div class="ms-num">{{ \App\Models\JobPosition::where('status','active')->count() }}</div>
                <div class="ms-lbl">
                  <span class="lang-id">Posisi Terbuka</span><span class="lang-en">Open Positions</span>
                </div>
              </div>
            </div>
            <div class="mini-s">
              <div class="mini-s-ic green"><i class="bi bi-people-fill"></i></div>
              <div>
                <div class="ms-num">{{ \App\Models\Application::whereNotIn('status',['rejected','withdrawn'])->count() }}</div>
                <div class="ms-lbl">
                  <span class="lang-id">Pelamar Aktif</span><span class="lang-en">Active Applicants</span>
                </div>
              </div>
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
        [\App\Models\Application::count().'+', 'Pelamar Aktif',     'Active Applicants'],
        [$jobs->count(),                       'Lowongan Tersedia', 'Open Jobs'],
        [\App\Models\Company::where('is_active',true)->count(), 'Perusahaan Mitra', 'Partner Companies'],
        [\App\Models\Application::where('status','hired')->count(), 'Karyawan Diterima', 'Hired'],
      ] as $s)
      <div class="stat-item px-4">
        <div class="stat-num">{{ $s[0] }}</div>
        <div class="stat-lbl"><span class="lang-id">{{ $s[1] }}</span><span class="lang-en">{{ $s[2] }}</span></div>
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
      <div class="sec-tag mx-auto"><i class="bi bi-stars me-1"></i>
        <span class="lang-id">Fitur Platform</span><span class="lang-en">Platform Features</span>
      </div>
      <h2 class="sec-title mt-2">
        <span class="lang-id">Semua yang Anda Butuhkan<br>dalam Satu Platform</span>
        <span class="lang-en">Everything You Need<br>in One Platform</span>
      </h2>
      <p class="sec-sub mx-auto mt-2">
        <span class="lang-id">Kelola proses rekrutmen dari awal hingga akhir dengan fitur lengkap yang mudah digunakan.</span>
        <span class="lang-en">Manage your recruitment from start to finish with comprehensive, easy-to-use features.</span>
      </p>
    </div>
    <div class="row g-4">
      @foreach([
        ['fi-o','bi-trophy-fill',           'Ranking Kandidat',   'Candidate Ranking',    'Sistem penilaian otomatis membantu HR menemukan kandidat terbaik berdasarkan kriteria yang ditentukan perusahaan.', 'Automated scoring helps HR identify the best candidates based on company-defined criteria.'],
        ['fi-c','bi-credit-card-2-front-fill','OCR Dokumen',      'Document OCR',         'Ekstraksi data dari KTP dan dokumen kandidat secara otomatis untuk mempercepat proses administrasi.', 'Auto-extract data from ID cards and candidate documents to speed up administration.'],
        ['fi-b','bi-graph-up-arrow',        'Laporan & Analitik', 'Reports & Analytics',  'Pantau seluruh proses rekrutmen dengan laporan real-time yang mudah dipahami oleh tim HR.', 'Track the entire recruitment process with real-time reports built for HR teams.'],
        ['fi-p','bi-person-lines-fill',     'Manajemen Kandidat', 'Candidate Management', 'Kelola data seluruh pelamar dalam satu sistem terpusat dari lamaran hingga keputusan akhir.', 'Manage all applicant data in one centralized system from application to final decision.'],
        ['fi-o','bi-envelope-check-fill',   'Notifikasi Otomatis','Auto Notifications',   'Kirim undangan interview, jadwal assessment, dan pengumuman hasil via email & WhatsApp langsung.', 'Send interview invitations, assessment schedules, and result announcements via email & WhatsApp.'],
        ['fi-c','bi-building',              'Multi Perusahaan',   'Multi Company',        'Satu platform untuk mengelola rekrutmen di beberapa perusahaan atau divisi sekaligus dengan mudah.', 'One platform to manage recruitment across multiple companies or divisions seamlessly.'],
      ] as $i => $f)
      <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:{{ $i * 0.08 }}s;">
        <div class="feat-card">
          <div class="feat-icon {{ $f[0] }}">
            <i class="bi {{ $f[1] }}" style="color:{{ str_contains($f[0],'fi-o') ? '#D97706' : (str_contains($f[0],'fi-c') ? '#0891B2' : (str_contains($f[0],'fi-b') ? '#2563EB' : '#7C3AED')) }};font-size:22px;"></i>
          </div>
          <div class="feat-title"><span class="lang-id">{{ $f[2] }}</span><span class="lang-en">{{ $f[3] }}</span></div>
          <div class="feat-desc"><span class="lang-id">{{ $f[4] }}</span><span class="lang-en">{{ $f[5] }}</span></div>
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
      <div class="sec-tag mx-auto"><i class="bi bi-arrow-repeat me-1"></i>
        <span class="lang-id">Alur Rekrutmen</span><span class="lang-en">Recruitment Flow</span>
      </div>
      <h2 class="sec-title mt-2">
        <span class="lang-id">Proses Rekrutmen yang<br><span style="color:var(--orange);">Terstruktur & Efisien</span></span>
        <span class="lang-en">A Recruitment Process That's<br><span style="color:var(--orange);">Structured & Efficient</span></span>
      </h2>
      <p class="sec-sub mx-auto mt-2">
        <span class="lang-id">Ikuti alur rekrutmen yang jelas dan terstandarisasi untuk setiap posisi di perusahaan Anda.</span>
        <span class="lang-en">Follow a clear, standardized recruitment flow for every position in your company.</span>
      </p>
    </div>
    <div class="row g-4 mb-4">
      @foreach([
        ['fi-o','bi-megaphone-fill',        'Posting Lowongan', 'Post Jobs',          'Buat dan publikasikan lowongan kerja dengan mudah, lengkap dengan persyaratan dan deskripsi pekerjaan.', 'Create and publish job posts easily, complete with requirements and descriptions.'],
        ['fi-c','bi-funnel-fill',           'Seleksi Berkas',   'Document Screening', 'Tinjau dan saring lamaran masuk secara sistematis berdasarkan kriteria yang telah ditetapkan.', 'Review and filter incoming applications systematically based on defined criteria.'],
        ['fi-b','bi-chat-square-text-fill', 'Proses Interview', 'Interview Process',  'Jadwalkan dan kelola sesi wawancara HR maupun user dengan sistem notifikasi terintegrasi.', 'Schedule and manage HR and user interview sessions with integrated notifications.'],
        ['fi-p','bi-check-circle-fill',     'Penerimaan',       'Onboarding',         'Buat keputusan penerimaan dan kelola dokumen onboarding karyawan baru dengan mudah.', 'Make hiring decisions and manage onboarding documents for new employees effortlessly.'],
      ] as $i => $a)
      <div class="col-md-6 col-lg-3 fade-up" style="transition-delay:{{ $i * 0.1 }}s;">
        <div class="alur-card">
          <div class="alur-icon {{ $a[0] }}">
            <i class="bi {{ $a[1] }}" style="color:{{ str_contains($a[0],'fi-o') ? '#D97706' : (str_contains($a[0],'fi-c') ? '#0891B2' : (str_contains($a[0],'fi-b') ? '#2563EB' : '#7C3AED')) }};font-size:20px;"></i>
          </div>
          <div style="font-size:12px;font-weight:700;color:var(--orange);margin-bottom:6px;">
            <span class="lang-id">Tahap {{ $i + 1 }}</span><span class="lang-en">Step {{ $i + 1 }}</span>
          </div>
          <div class="alur-title"><span class="lang-id">{{ $a[2] }}</span><span class="lang-en">{{ $a[3] }}</span></div>
          <div class="alur-desc"><span class="lang-id">{{ $a[4] }}</span><span class="lang-en">{{ $a[5] }}</span></div>
        </div>
      </div>
      @endforeach
    </div>
    <!-- Workflow line -->
    <div class="wf-box fade-up">
      <div class="d-flex align-items-center justify-content-between">
        @foreach([['📋','Posting','Post'],['🔍','Seleksi','Screening'],['🎯','Interview','Interview'],['📝','Assessment','Assessment'],['✅','Diterima','Hired']] as $i => $w)
          @if($i > 0)<div class="wf-arrow">›</div>@endif
          <div class="wf-step">
            <div class="wf-icon">{{ $w[0] }}</div>
            <div class="wf-label"><span class="lang-id">{{ $w[1] }}</span><span class="lang-en">{{ $w[2] }}</span></div>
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
        <i class="bi bi-megaphone me-1"></i>
        <span class="lang-id">Mulai Sekarang</span><span class="lang-en">Start Now</span>
      </div>
      <h2 style="font-family:'Poppins',sans-serif;font-size:clamp(1.8rem,3vw,2.8rem);font-weight:900;color:#fff;letter-spacing:-.4px;margin-bottom:14px;">
        <span class="lang-id">Siap Memulai Proses<br>Rekrutmen <span style="color:var(--orange);">Lebih Baik?</span></span>
        <span class="lang-en">Ready to Start a<br>Better <span style="color:var(--orange);">Recruitment Process?</span></span>
      </h2>
      <p style="font-size:15px;color:rgba(255,255,255,.6);max-width:460px;margin:0 auto 32px;line-height:1.75;">
        <span class="lang-id">Bergabung dengan perusahaan yang telah mempercayakan proses rekrutmen mereka kepada {{ $brandText }}.</span>
        <span class="lang-en">Join the companies that trust {{ $brandText }} to power their recruitment.</span>
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="{{ route('register') }}" class="btn-cta">
          <i class="bi bi-rocket-takeoff-fill"></i>
          <span class="lang-id">Daftar Gratis Sekarang</span><span class="lang-en">Register Free Now</span>
        </a>
        <a href="{{ route('login') }}" class="btn-secondary-hero" style="padding:15px 28px;">
          <i class="bi bi-box-arrow-in-right"></i>
          <span class="lang-id">Masuk ke Dashboard</span><span class="lang-en">Sign In to Dashboard</span>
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
        <div class="footer-brand"><i class="bi bi-journal-text me-1" style="color:var(--cyan);"></i>{{ $brandPart1 }}@if($brandPart2)<span> {{ $brandPart2 }}</span>@endif</div>
        <p class="footer-desc">{{ $brandSubtitle }} — platform rekrutmen digital terintegrasi.</p>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Platform</div>
        <a href="#fitur" class="footer-link"><span class="lang-id">Fitur</span><span class="lang-en">Features</span></a>
        <a href="#alur" class="footer-link"><span class="lang-id">Alur Rekrutmen</span><span class="lang-en">Recruitment Flow</span></a>
        <a href="{{ route('public.jobs') }}" class="footer-link"><span class="lang-id">Lowongan</span><span class="lang-en">Jobs</span></a>
        <a href="{{ route('login') }}" class="footer-link"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span></a>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading"><span class="lang-id">Perusahaan</span><span class="lang-en">Company</span></div>
        <a href="#" class="footer-link"><span class="lang-id">Tentang Kami</span><span class="lang-en">About Us</span></a>
        <a href="#" class="footer-link"><span class="lang-id">Karir</span><span class="lang-en">Careers</span></a>
        <a href="#" class="footer-link">Blog</a>
        <a href="#" class="footer-link"><span class="lang-id">Kontak</span><span class="lang-en">Contact</span></a>
      </div>
      <div class="col-lg-4">
        <div class="footer-heading"><span class="lang-id">Kontak</span><span class="lang-en">Contact</span></div>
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
      <div class="footer-copy">© IT Department By A Febri H &nbsp;·&nbsp; {{ $brandText }} {{ date('Y') }}</div>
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

// ── Language toggle (ID ↔ EN) — class-based, persist via localStorage ──
// Pakai class body 'lang-mode-en' (bukan 'lang-en') supaya tidak collision
// dengan CSS rule .lang-en{display:none} yang apply ke semua element.
(function() {
  const setLang = (lang) => {
    document.body.classList.toggle('lang-mode-en', lang === 'en');
    document.documentElement.lang = lang;
    try { localStorage.setItem('bonecom_lang', lang); } catch(e){}
  };
  // Default: ID kalau belum ada preference
  let saved = 'id';
  try { saved = localStorage.getItem('bonecom_lang') || 'id'; } catch(e){}
  setLang(saved);
  const toggleBtn = document.getElementById('langToggle');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      setLang(document.body.classList.contains('lang-mode-en') ? 'id' : 'en');
    });
  }
})();
</script>
</body>
</html>