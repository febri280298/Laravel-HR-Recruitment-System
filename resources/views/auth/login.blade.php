<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — {{ $brandText }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --navy:#1E3A5F;--navy2:#2563EB;--orange:#F97316;--orange2:#FB923C;
    --cyan:#0891B2;--light:#F0F7FF;
    --ink:#1E3A5F;--muted:#5A7A9B;--line:#E5E7EB;
}
*{margin:0;padding:0;box-sizing:border-box;}
html,body{height:100%;}
body{
    font-family:'Inter',system-ui,sans-serif;color:var(--ink);
    background:linear-gradient(160deg,#F0F7FF 0%,#E8F4FD 40%,#FFF7F0 100%);
    min-height:100vh;overflow-x:hidden;
}

/* ── BACKGROUND (full viewport) ── */
.bg{position:fixed;inset:0;pointer-events:none;z-index:0;}
.bg-grid{
    position:absolute;inset:0;
    background-image:linear-gradient(rgba(8,145,178,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(8,145,178,.05) 1px,transparent 1px);
    background-size:48px 48px;
}
.bg-orb{position:absolute;border-radius:50%;filter:blur(80px);}
.bg-orb-1{width:560px;height:560px;background:rgba(8,145,178,.10);top:-180px;right:-120px;}
.bg-orb-2{width:480px;height:480px;background:rgba(249,115,22,.08);bottom:-150px;left:-100px;}
.bg-orb-3{width:380px;height:380px;background:rgba(37,99,235,.05);top:45%;left:48%;transform:translate(-50%,-50%);}
.bg-svg{position:absolute;inset:0;width:100%;height:100%;}

.particle{position:absolute;border-radius:50%;animation:float linear infinite;}
@keyframes float{
    0%{transform:translateY(110vh) rotate(0deg);opacity:0;}
    10%{opacity:1;}90%{opacity:.5;}
    100%{transform:translateY(-80px) rotate(360deg);opacity:0;}
}

/* ── PAGE LAYOUT — full width split ── */
.shell{position:relative;z-index:1;min-height:100vh;display:grid;grid-template-columns:1.15fr 1fr;}
.hero,.form-wrap{padding:48px 64px;display:flex;flex-direction:column;}

/* ── HERO ── */
.hero{justify-content:space-between;}
.brand{display:inline-flex;align-items:center;gap:12px;align-self:flex-start;animation:slideUp .7s cubic-bezier(.16,1,.3,1) both;}
.brand-mark{width:44px;height:44px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(30,58,95,.12);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.brand-mark img{width:32px;height:auto;object-fit:contain;}
.brand-mark.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:900;font-size:18px;}
.brand-txt .nm{font-family:'Poppins',sans-serif;font-weight:800;font-size:22px;color:var(--navy);line-height:1;}
.brand-txt .nm span{color:var(--cyan);}
.brand-txt .sb{font-size:11px;color:var(--muted);letter-spacing:.6px;margin-top:3px;}

.hero-mid{margin-top:-20px;}
.eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(8,145,178,.08);border:1px solid rgba(8,145,178,.22);color:var(--cyan);font-size:10px;font-weight:800;letter-spacing:1.2px;padding:6px 14px;border-radius:30px;text-transform:uppercase;margin-bottom:22px;animation:slideUp .8s cubic-bezier(.16,1,.3,1) .1s both;}
.eyebrow-dot{width:6px;height:6px;border-radius:50%;background:var(--cyan);animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.3;}}

.headline{font-family:'Poppins',sans-serif;font-weight:900;font-size:64px;line-height:.98;letter-spacing:-2px;color:var(--navy);margin-bottom:22px;animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;}
.headline .acc{
    background:linear-gradient(135deg,var(--orange),var(--orange2));
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    position:relative;display:inline-block;
}
.headline .acc::after{
    content:'';position:absolute;left:0;bottom:-4px;height:5px;width:100%;
    background:linear-gradient(90deg,var(--orange),var(--orange2));border-radius:3px;
    transform-origin:left;transform:scaleX(0);animation:underline 1s cubic-bezier(.16,1,.3,1) .9s forwards;
}
@keyframes underline{to{transform:scaleX(1);}}
@keyframes slideUp{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}

.lead{font-size:16px;color:var(--muted);line-height:1.7;max-width:520px;margin-bottom:40px;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .25s both;}

.kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;max-width:560px;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .35s both;}
.kpi{background:rgba(255,255,255,.78);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(30,58,95,.08);border-radius:16px;padding:20px 22px;transition:transform .3s,box-shadow .3s;}
.kpi:hover{transform:translateY(-3px);box-shadow:0 12px 30px rgba(30,58,95,.1);}
.kpi-num{font-family:'Poppins',sans-serif;font-size:30px;font-weight:800;color:var(--navy);line-height:1;display:flex;align-items:baseline;gap:2px;}
.kpi-num em{color:var(--orange);font-style:normal;font-size:22px;}
.kpi-lbl{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1.2px;margin-top:8px;font-weight:600;}

.feat-strip{display:flex;align-items:center;gap:24px;margin-top:32px;flex-wrap:wrap;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .45s both;}
.feat{display:inline-flex;align-items:center;gap:8px;font-size:12.5px;color:var(--muted);font-weight:500;}
.feat svg{flex-shrink:0;color:var(--cyan);}

.hero-foot{display:flex;align-items:center;justify-content:space-between;gap:14px;color:var(--muted);font-size:12px;padding-top:24px;border-top:1px solid rgba(30,58,95,.06);}
.dot-line{display:inline-flex;gap:5px;}
.dot-line span{width:6px;height:6px;border-radius:50%;background:var(--cyan);}
.dot-line span:nth-child(1){opacity:.3;}
.dot-line span:nth-child(2){opacity:.55;}
.dot-line span:nth-child(3){opacity:.85;}

/* ── FORM ── */
.form-wrap{align-items:center;justify-content:center;}
.form-card{
    width:100%;max-width:480px;
    background:rgba(255,255,255,.82);
    backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
    border:1px solid rgba(255,255,255,.6);
    border-radius:24px;
    padding:42px 40px;
    box-shadow:0 30px 80px rgba(30,58,95,.15),0 8px 30px rgba(30,58,95,.08);
    animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;
    position:relative;overflow:hidden;
}
.form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--cyan),var(--orange));}

.fc-head{margin-bottom:28px;}
.fc-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(249,115,22,.1);color:var(--orange);font-size:10px;font-weight:800;padding:5px 12px;border-radius:20px;letter-spacing:1.2px;text-transform:uppercase;margin-bottom:16px;border:1px solid rgba(249,115,22,.2);}
.fc-title{font-family:'Poppins',sans-serif;font-size:30px;font-weight:800;color:var(--navy);letter-spacing:-.6px;line-height:1.1;}
.fc-sub{font-size:14px;color:var(--muted);margin-top:6px;}

.field{margin-bottom:18px;}
.field-row{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:8px;}
.field-row label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.1px;color:#4A6A8A;}
.field-row .link{font-size:12px;color:var(--navy2);font-weight:600;text-decoration:none;transition:color .15s;}
.field-row .link:hover{color:var(--orange);text-decoration:underline;}
.input-wrap{position:relative;}
.input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);pointer-events:none;color:var(--cyan);opacity:.65;}
.input-rt{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:6px;border-radius:7px;transition:all .2s;display:flex;align-items:center;}
.input-rt:hover{color:var(--cyan);background:rgba(8,145,178,.08);}
.input{
    width:100%;padding:14px 16px 14px 44px;
    border:1.5px solid rgba(203,213,225,.7);border-radius:12px;
    font-size:14px;font-family:'Inter',sans-serif;color:var(--navy);
    background:rgba(255,255,255,.6);outline:none;transition:all .25s;
}
.input::placeholder{color:#94A3B8;}
.input:focus{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(8,145,178,.1);background:#fff;}
.input.has-rt{padding-right:48px;}

.remember{display:flex;align-items:center;gap:10px;margin-bottom:24px;cursor:pointer;user-select:none;}
.remember input{position:absolute;opacity:0;pointer-events:none;}
.remember .box{width:18px;height:18px;border:1.5px solid #CBD5E1;border-radius:5px;display:flex;align-items:center;justify-content:center;background:#fff;transition:all .2s;flex-shrink:0;}
.remember input:checked + .box{background:var(--navy);border-color:var(--navy);}
.remember .box svg{opacity:0;transition:opacity .15s;}
.remember input:checked + .box svg{opacity:1;}
.remember .lbl{font-size:13px;color:var(--muted);}

.btn-primary{
    width:100%;background:linear-gradient(135deg,var(--orange),var(--orange2));
    color:#fff;border:none;border-radius:12px;
    font-family:'Poppins',sans-serif;font-weight:700;font-size:15px;letter-spacing:.3px;
    padding:15px;cursor:pointer;
    display:flex;align-items:center;justify-content:center;gap:10px;
    box-shadow:0 8px 24px rgba(249,115,22,.32);
    position:relative;overflow:hidden;transition:all .25s;
}
.btn-primary::before{content:'';position:absolute;inset:0;left:-100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.25),transparent);transition:left .7s;}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 14px 34px rgba(249,115,22,.45);}
.btn-primary:hover::before{left:100%;}
.btn-primary:active{transform:translateY(0);}

.divider{display:flex;align-items:center;gap:12px;margin:24px 0;}
.divider .ln{flex:1;height:1px;background:linear-gradient(90deg,transparent,#CBD5E1,transparent);}
.divider .tx{font-size:11px;color:#94A3B8;font-weight:600;letter-spacing:.5px;text-transform:uppercase;}

.btn-ghost{
    width:100%;background:transparent;border:1.5px solid rgba(203,213,225,.7);
    color:var(--navy);border-radius:12px;font-weight:600;font-size:14px;
    padding:13px;cursor:pointer;font-family:'Inter',sans-serif;
    display:flex;align-items:center;justify-content:center;gap:8px;
    text-decoration:none;transition:all .22s;
}
.btn-ghost:hover{border-color:var(--navy2);background:rgba(37,99,235,.05);color:var(--navy2);}

.alert{display:flex;align-items:center;gap:10px;border-radius:12px;padding:12px 16px;font-size:13px;margin-bottom:18px;border:1px solid;}
.alert-err{background:#FEF2F2;color:#991B1B;border-color:#FECACA;}
.alert-ok{background:#F0FDF4;color:#166534;border-color:#BBF7D0;}
.alert svg{flex-shrink:0;}

/* ── DEMO LOGIN PANEL ── */
.demo-panel{
    margin-top:18px;
    background:linear-gradient(135deg,rgba(249,115,22,.06),rgba(8,145,178,.05));
    border:1px dashed rgba(249,115,22,.3);
    border-radius:14px;padding:14px 16px;
}
.demo-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.demo-title{font-size:11px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:var(--orange);display:inline-flex;align-items:center;gap:6px;}
.demo-hint{font-size:10.5px;color:var(--muted);font-style:italic;}
.demo-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
.demo-btn{
    background:rgba(255,255,255,.7);border:1px solid rgba(30,58,95,.1);
    border-radius:10px;padding:9px 8px;cursor:pointer;
    display:flex;flex-direction:column;align-items:center;gap:4px;
    transition:all .18s;font-family:'Inter',sans-serif;text-align:center;
}
.demo-btn:hover{background:#fff;border-color:var(--cyan);transform:translateY(-2px);box-shadow:0 6px 16px rgba(8,145,178,.12);}
.demo-icon{font-size:18px;line-height:1;}
.demo-role{font-size:11px;font-weight:700;color:var(--navy);letter-spacing:.3px;}
.demo-sub{font-size:9px;color:var(--muted);letter-spacing:.2px;}
.demo-toast{
    position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(80px);
    background:var(--navy);color:#fff;padding:10px 18px;border-radius:30px;
    font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(30,58,95,.25);
    opacity:0;transition:all .3s cubic-bezier(.16,1,.3,1);pointer-events:none;z-index:99;
    display:inline-flex;align-items:center;gap:8px;
}
.demo-toast.show{opacity:1;transform:translateX(-50%) translateY(0);}

/* ── RESPONSIVE ── */
@media (max-width:1024px){
    .shell{grid-template-columns:1fr;}
    .hero{padding:36px 32px 24px;}
    .form-wrap{padding:24px 24px 48px;}
    .headline{font-size:48px;}
    .hero-mid{margin-top:0;}
    .lead{margin-bottom:30px;}
    .feat-strip{margin-top:24px;}
}
@media (max-width:640px){
    .hero,.form-wrap{padding:24px 20px;}
    .form-card{padding:28px 22px;}
    .headline{font-size:38px;letter-spacing:-1.5px;}
    .lead{font-size:14px;}
    .kpi-grid{gap:8px;}
    .kpi{padding:14px 12px;}
    .kpi-num{font-size:22px;}
    .kpi-num em{font-size:16px;}
    .kpi-lbl{font-size:9.5px;}
    .feat-strip{gap:14px;}
    .feat{font-size:11.5px;}
    .hero-foot{padding-top:18px;font-size:11px;}
}

/* Language toggle (ID ↔ EN) — body pakai 'lang-mode-en' (bukan 'lang-en'!)
   supaya tidak collision dengan rule .lang-en{display:none}. */
.lang-en{display:none;}
body.lang-mode-en .lang-id{display:none;}
body.lang-mode-en .lang-en{display:inline;}
.lang-toggle{position:fixed;top:18px;right:20px;z-index:1000;display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.85);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1.5px solid rgba(8,145,178,.25);color:var(--cyan);border-radius:24px;padding:7px 14px;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(30,58,95,.08);}
.lang-toggle:hover{background:#fff;border-color:rgba(8,145,178,.5);box-shadow:0 6px 18px rgba(30,58,95,.12);}
.lang-toggle .lt-sep{opacity:.4;font-weight:400;}
body.lang-mode-en .lang-toggle .lt-id{color:var(--cyan);font-weight:700;}
body.lang-mode-en .lang-toggle .lt-en{color:var(--navy);font-weight:800;}
body:not(.lang-mode-en) .lang-toggle .lt-id{color:var(--navy);font-weight:800;}
body:not(.lang-mode-en) .lang-toggle .lt-en{color:var(--cyan);font-weight:700;}
</style>
</head>
<body>

<!-- Language toggle (fixed top-right) -->
<button type="button" id="langToggle" class="lang-toggle" title="Switch language / Ganti bahasa">
    <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M2 5h11M5 2v3M11 2v3M3 5L5 13h6l2-8M5.5 9.5h5M8 13l3-8" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span class="lt-id">ID</span><span class="lt-sep">/</span><span class="lt-en">EN</span>
</button>

<!-- Background decorations (full viewport) -->
<div class="bg" aria-hidden="true">
    <div class="bg-grid"></div>
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
    <svg class="bg-svg" viewBox="0 0 1920 1080" fill="none" preserveAspectRatio="xMidYMid slice">
        <line x1="0" y1="500" x2="1920" y2="700" stroke="rgba(8,145,178,.04)" stroke-width="80"/>
        <circle cx="1620" cy="180" r="320" stroke="rgba(8,145,178,.05)" stroke-width="1" fill="none"/>
        <circle cx="1620" cy="180" r="220" stroke="rgba(8,145,178,.07)" stroke-width="1" fill="none"/>
        <rect x="120" y="640" width="38" height="38" rx="6" stroke="rgba(249,115,22,.15)" stroke-width="1.5" transform="rotate(20 139 659)"/>
        <polygon points="0,0 220,0 0,220" fill="rgba(249,115,22,.04)"/>
        <polygon points="1920,1080 1700,1080 1920,860" fill="rgba(8,145,178,.05)"/>
        <line x1="1700" y1="900" x2="1750" y2="900" stroke="rgba(8,145,178,.18)" stroke-width="2"/>
        <line x1="1725" y1="875" x2="1725" y2="925" stroke="rgba(8,145,178,.18)" stroke-width="2"/>
        <circle cx="80" cy="380" r="3.5" fill="rgba(8,145,178,.18)"/>
        <circle cx="110" cy="380" r="3.5" fill="rgba(8,145,178,.15)"/>
        <circle cx="140" cy="380" r="3.5" fill="rgba(8,145,178,.12)"/>
        <circle cx="80" cy="410" r="3.5" fill="rgba(249,115,22,.14)"/>
        <circle cx="110" cy="410" r="3.5" fill="rgba(249,115,22,.1)"/>
    </svg>
    <div class="particle" style="width:4px;height:4px;background:rgba(249,115,22,.35);left:14%;animation-duration:11s;animation-delay:0s;"></div>
    <div class="particle" style="width:3px;height:3px;background:rgba(8,145,178,.4);left:36%;animation-duration:14s;animation-delay:3s;"></div>
    <div class="particle" style="width:5px;height:5px;background:rgba(249,115,22,.28);left:58%;animation-duration:13s;animation-delay:1.5s;"></div>
    <div class="particle" style="width:3px;height:3px;background:rgba(8,145,178,.45);left:78%;animation-duration:15s;animation-delay:5s;"></div>
    <div class="particle" style="width:2px;height:2px;background:rgba(37,99,235,.4);left:90%;animation-duration:12s;animation-delay:2s;"></div>
</div>

<div class="shell">

    <!-- ── HERO ── -->
    <section class="hero">
        <div class="brand">
            <div class="brand-mark">
                @if($brandLogo)<img src="{{ asset('storage/'.$brandLogo) }}" alt="{{ $brandText }}">@else<img src="{{ asset('img/logo-btc-draft.png') }}" alt="{{ $brandText }}" onerror="this.parentElement.classList.add('fallback');this.outerHTML='{{ strtoupper(substr($brandPart1,0,1).substr($brandPart2,0,1)) }}'">@endif
            </div>
            <div class="brand-txt">
                <div class="nm">{{ $brandPart1 }}@if($brandPart2)<span> {{ $brandPart2 }}</span>@endif</div>
                <div class="sb">{{ $brandSubtitle }}</div>
            </div>
        </div>

        <div class="hero-mid">
            <div class="eyebrow"><span class="eyebrow-dot"></span>
                <span class="lang-id">Sistem Aktif &amp; Siap Digunakan</span>
                <span class="lang-en">System Active &amp; Ready to Use</span>
            </div>
            <h1 class="headline">
                <span class="lang-id">
                    Rekrut Lebih<br>
                    <span class="acc">Cerdas.</span><br>
                    Lebih Cepat.
                </span>
                <span class="lang-en">
                    Recruit<br>
                    <span class="acc">Smarter.</span><br>
                    Faster.
                </span>
            </h1>
            <p class="lead">
                <span class="lang-id">Platform rekrutmen digital dengan OCR KTP otomatis, pipeline screening terintegrasi, dan keputusan berbasis data — dirancang untuk kebutuhan industri Indonesia.</span>
                <span class="lang-en">Digital recruitment platform with automatic ID OCR, integrated screening pipeline, and data-driven decisions — designed for Indonesian industry.</span>
            </p>

            <div class="kpi-grid">
                <div class="kpi">
                    <div class="kpi-num">{{ \App\Models\Application::count() }}<em>+</em></div>
                    <div class="kpi-lbl"><span class="lang-id">Pelamar</span><span class="lang-en">Applicants</span></div>
                </div>
                <div class="kpi">
                    <div class="kpi-num">{{ \App\Models\JobPosition::where('status','open')->count() }}<em>+</em></div>
                    <div class="kpi-lbl"><span class="lang-id">Lowongan</span><span class="lang-en">Jobs</span></div>
                </div>
                <div class="kpi">
                    <div class="kpi-num">{{ \App\Models\Company::count() }}</div>
                    <div class="kpi-lbl"><span class="lang-id">Perusahaan</span><span class="lang-en">Companies</span></div>
                </div>
            </div>

            <div class="feat-strip">
                <span class="feat">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1.5L2.5 4v5C2.5 12 5 14 8 14.5c3-.5 5.5-2.5 5.5-5.5V4L8 1.5z" stroke="currentColor" stroke-width="1.4"/><path d="M5.5 8.5l2 2L11 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span class="lang-id">Data Terenkripsi</span><span class="lang-en">Encrypted Data</span>
                </span>
                <span class="feat">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.4"/><path d="M8 4v4l2.5 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    <span class="lang-id">Real-time Pipeline</span><span class="lang-en">Real-time Pipeline</span>
                </span>
                <span class="feat">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1.5l1.8 4 4.2.5-3 3 .8 4.5L8 11.5 4.2 13.5 5 9 2 6l4.2-.5L8 1.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                    <span class="lang-id">OCR Otomatis</span><span class="lang-en">Auto OCR</span>
                </span>
            </div>
        </div>

        <div class="hero-foot">
            <span>© {{ date('Y') }} Bonecom Tricom Group</span>
            <span class="dot-line"><span></span><span></span><span></span></span>
        </div>
    </section>

    <!-- ── FORM ── -->
    <section class="form-wrap">
        <div class="form-card">
            <div class="fc-head">
                <div class="fc-tag">
                    <svg width="11" height="11" viewBox="0 0 12 12" fill="currentColor"><path d="M6 1l1.5 3.5L11 5l-2.5 2.5L9 11 6 9 3 11l.5-3.5L1 5l3.5-.5L6 1z"/></svg>
                    <span class="lang-id">Selamat Datang</span><span class="lang-en">Welcome Back</span>
                </div>
                <h2 class="fc-title"><span class="lang-id">Masuk ke Akun</span><span class="lang-en">Sign In to Your Account</span></h2>
                <p class="fc-sub"><span class="lang-id">Lanjutkan perjalanan rekrutmen Anda hari ini.</span><span class="lang-en">Continue your recruitment journey today.</span></p>
            </div>

            @if(session('error'))
            <div class="alert alert-err">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M8 5v4M8 10.5v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif
            @if(session('success'))
            <div class="alert alert-ok">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M5 8l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            @error('login')
            <div class="alert alert-err">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M8 5v4M8 10.5v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>{{ $message }}</span>
            </div>
            @enderror

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="field">
                    <div class="field-row"><label>NIK / Email</label></div>
                    <div class="input-wrap">
                        <svg class="input-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="5.5" r="2.5" stroke="currentColor" stroke-width="1.4"/><path d="M3 13.5c0-2.8 2.2-5 5-5s5 2.2 5 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        <input class="input lang-id-ph" type="text" name="login" placeholder="NIK 16 digit atau alamat email" value="{{ old('login') }}" required autofocus autocomplete="username"
                               data-ph-id="NIK 16 digit atau alamat email" data-ph-en="16-digit National ID or email address">
                    </div>
                </div>

                <div class="field">
                    <div class="field-row">
                        <label>Password</label>
                        <a href="{{ route('password.forgot') }}" class="link"><span class="lang-id">Lupa password?</span><span class="lang-en">Forgot password?</span></a>
                    </div>
                    <div class="input-wrap">
                        <svg class="input-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="3" y="7" width="10" height="8" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><circle cx="8" cy="11" r="1" fill="currentColor"/></svg>
                        <input class="input has-rt" type="password" name="password" id="pw" placeholder="Kata sandi Anda" required autocomplete="current-password"
                               data-ph-id="Kata sandi Anda" data-ph-en="Your password">
                        <button type="button" class="input-rt" onclick="togglePw()" aria-label="Toggle password visibility">
                            <svg id="pw-eye" width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" stroke="currentColor" stroke-width="1.6"/>
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <span class="box"><svg width="11" height="9" viewBox="0 0 12 9" fill="none"><path d="M1 5l3 3 7-7" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span class="lbl"><span class="lang-id">Ingat saya di perangkat ini</span><span class="lang-en">Remember me on this device</span></span>
                </label>

                <button type="submit" class="btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span class="lang-id">Masuk Sekarang</span><span class="lang-en">Sign In Now</span>
                </button>
            </form>

            <div class="divider"><span class="ln"></span><span class="tx"><span class="lang-id">atau</span><span class="lang-en">or</span></span><span class="ln"></span></div>

            <a href="{{ route('register') }}" class="btn-ghost">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="6.5" cy="5" r="2.5" stroke="currentColor" stroke-width="1.4"/><path d="M2 13.5c0-2.5 2-4.5 4.5-4.5s4.5 2 4.5 4.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M12 4v4M14 6h-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <span class="lang-id">Daftar sebagai Pelamar Baru</span><span class="lang-en">Register as New Applicant</span>
            </a>

            {{-- ═══ DEMO LOGIN PANEL ═══ --}}
            <div class="demo-panel">
                <div class="demo-head">
                    <span class="demo-title">
                        <svg width="12" height="12" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1l1.8 4.5 4.9.4-3.7 3.2 1.1 4.8L8 11.5 3.9 13.9 5 9.1 1.3 5.9l4.9-.4L8 1z"/></svg>
                        <span class="lang-id">Akun Demo</span><span class="lang-en">Demo Accounts</span>
                    </span>
                    <span class="demo-hint"><span class="lang-id">klik untuk isi otomatis</span><span class="lang-en">click to auto-fill</span></span>
                </div>
                <div class="demo-grid">
                    <button type="button" class="demo-btn" data-login="admin@recruitsys.com" data-pwd="password" data-role="Admin">
                        <div class="demo-icon">👨‍💼</div>
                        <div class="demo-role">Admin</div>
                        <div class="demo-sub">Super Admin</div>
                    </button>
                    <button type="button" class="demo-btn" data-login="hrd@recruitsys.com" data-pwd="password" data-role="HRD">
                        <div class="demo-icon">👥</div>
                        <div class="demo-role">HRD</div>
                        <div class="demo-sub"><span class="lang-id">Tim Rekrutmen</span><span class="lang-en">Recruitment Team</span></div>
                    </button>
                    <button type="button" class="demo-btn" data-login="pelamar@recruitsys.com" data-pwd="password" data-role="Pelamar">
                        <div class="demo-icon">🧑‍💻</div>
                        <div class="demo-role"><span class="lang-id">Pelamar</span><span class="lang-en">Applicant</span></div>
                        <div class="demo-sub"><span class="lang-id">Kandidat</span><span class="lang-en">Candidate</span></div>
                    </button>
                </div>
            </div>
        </div>

        {{-- toast notif untuk feedback klik demo --}}
        <div class="demo-toast" id="demoToast">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8l3 3 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span id="demoToastText">Kredensial terisi</span>
        </div>
    </section>

</div>

<script>
function togglePw(){
    const i=document.getElementById('pw'), e=document.getElementById('pw-eye');
    const showing = i.type==='text';
    i.type = showing ? 'password' : 'text';
    e.innerHTML = showing
        ? '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>'
        : '<path d="M3 3l18 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M10.6 6.1A11 11 0 0 1 12 6c6.5 0 10 6 10 6a18 18 0 0 1-3.2 4M6.6 6.6A18.6 18.6 0 0 0 2 12s3.5 6 10 6c1.6 0 3-.3 4.3-.9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.6"/>';
}

// ── Language toggle (ID ↔ EN) — share key 'bonecom_lang' dengan landing ──
(function() {
  const inputs = document.querySelectorAll('[data-ph-id]');
  const setLang = (lang) => {
    document.body.classList.toggle('lang-mode-en', lang === 'en');
    document.documentElement.lang = lang;
    // Update placeholder input fields (CSS span trick tidak bisa apply ke attr)
    inputs.forEach(el => { el.placeholder = lang === 'en' ? el.dataset.phEn : el.dataset.phId; });
    try { localStorage.setItem('bonecom_lang', lang); } catch(e){}
  };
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

// ── Demo Login auto-fill ──
(function(){
    const loginField = document.querySelector('input[name="login"]');
    const pwField    = document.querySelector('input[name="password"]');
    const toast      = document.getElementById('demoToast');
    const toastTxt   = document.getElementById('demoToastText');
    let toastTimer;

    document.querySelectorAll('.demo-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            loginField.value = btn.dataset.login;
            pwField.value    = btn.dataset.pwd;
            loginField.dispatchEvent(new Event('input',{bubbles:true}));
            pwField.dispatchEvent(new Event('input',{bubbles:true}));

            toastTxt.textContent = 'Akun ' + btn.dataset.role + ' terisi — klik "Masuk Sekarang"';
            toast.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2400);
        });
    });
})();
</script>
</body>
</html>
