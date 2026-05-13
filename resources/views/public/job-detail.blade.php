<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $job->title }} — {{ $brandText }}</title>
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
a{color:inherit;text-decoration:none;}

/* ── BACKGROUND ── */
.bg{position:fixed;inset:0;pointer-events:none;z-index:0;}
.bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(8,145,178,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(8,145,178,.05) 1px,transparent 1px);background-size:48px 48px;}
.bg-orb{position:absolute;border-radius:50%;filter:blur(80px);}
.bg-orb-1{width:560px;height:560px;background:rgba(8,145,178,.10);top:-180px;right:-120px;}
.bg-orb-2{width:480px;height:480px;background:rgba(249,115,22,.08);bottom:-150px;left:-100px;}
.bg-orb-3{width:380px;height:380px;background:rgba(37,99,235,.05);top:45%;left:48%;transform:translate(-50%,-50%);}
.bg-svg{position:absolute;inset:0;width:100%;height:100%;}
.particle{position:absolute;border-radius:50%;animation:float linear infinite;}
@keyframes float{0%{transform:translateY(110vh) rotate(0deg);opacity:0;}10%{opacity:1;}90%{opacity:.5;}100%{transform:translateY(-80px) rotate(360deg);opacity:0;}}
@keyframes slideUp{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.3;}}

/* ── NAVBAR ── */
.nav{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.78);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border-bottom:1px solid rgba(30,58,95,.08);}
.nav-inner{max-width:1400px;margin:0 auto;padding:14px 40px;display:flex;align-items:center;justify-content:space-between;gap:16px;}
.brand{display:inline-flex;align-items:center;gap:10px;}
.brand-mark{width:38px;height:38px;border-radius:10px;background:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(30,58,95,.12);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.brand-mark img{width:28px;height:auto;}
.brand-mark.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:900;font-size:14px;}
.brand-txt .nm{font-family:'Poppins',sans-serif;font-weight:800;font-size:18px;color:var(--navy);line-height:1;}
.brand-txt .nm span{color:var(--cyan);}
.brand-txt .sb{font-size:10px;color:var(--muted);letter-spacing:.5px;margin-top:2px;}
.nav-cta{display:flex;align-items:center;gap:10px;}
.nav-link{padding:9px 18px;border-radius:10px;font-size:13.5px;font-weight:600;border:1.5px solid rgba(203,213,225,.7);color:var(--navy);transition:all .2s;}
.nav-link:hover{border-color:var(--navy2);color:var(--navy2);background:rgba(37,99,235,.05);}
.nav-cta-pri{padding:9px 18px;border-radius:10px;font-size:13.5px;font-weight:700;background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;box-shadow:0 6px 18px rgba(249,115,22,.3);transition:all .2s;font-family:'Poppins',sans-serif;}
.nav-cta-pri:hover{transform:translateY(-1px);box-shadow:0 10px 26px rgba(249,115,22,.4);}

/* ── PAGE WRAP ── */
.wrap{position:relative;z-index:1;max-width:1400px;margin:0 auto;padding:32px 40px 60px;}

/* Breadcrumb */
.crumb{display:inline-flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);margin-bottom:22px;animation:slideUp .6s cubic-bezier(.16,1,.3,1) both;}
.crumb a{color:var(--muted);transition:color .15s;display:inline-flex;align-items:center;gap:6px;}
.crumb a:hover{color:var(--navy2);}
.crumb-sep{opacity:.4;}
.crumb .here{color:var(--navy);font-weight:600;max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

/* ── HERO CARD ── */
.hero-card{
    background:rgba(255,255,255,.85);backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
    border:1px solid rgba(255,255,255,.7);border-radius:24px;
    padding:36px 36px 30px;
    box-shadow:0 18px 50px rgba(30,58,95,.12);
    position:relative;overflow:hidden;
    animation:slideUp .8s cubic-bezier(.16,1,.3,1) .05s both;
}
.hero-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--navy),var(--cyan),var(--orange));}

.hc-top{display:flex;align-items:flex-start;gap:18px;flex-wrap:wrap;}
.hc-logo{width:72px;height:72px;border-radius:18px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 6px 18px rgba(30,58,95,.1);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.hc-logo img{width:100%;height:100%;object-fit:contain;padding:8px;}
.hc-logo.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:900;font-size:24px;letter-spacing:-1px;}
.hc-info{flex:1;min-width:0;}
.hc-co{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:var(--navy2);text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;}
.hc-co a{color:var(--navy2);transition:color .15s;}
.hc-co a:hover{color:var(--orange);text-decoration:underline;}
.hc-title{font-family:'Poppins',sans-serif;font-weight:900;font-size:38px;line-height:1.1;letter-spacing:-1px;color:var(--navy);margin-bottom:8px;}
.hc-meta{font-size:13.5px;color:var(--muted);}
.hc-meta strong{color:var(--navy);font-weight:600;}

.hc-tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px;}
.hc-tag{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;padding:5px 13px;border-radius:22px;border:1px solid;}
.hc-tag.loc{background:rgba(37,99,235,.08);border-color:rgba(37,99,235,.22);color:var(--navy2);}
.hc-tag.emp{background:rgba(8,145,178,.08);border-color:rgba(8,145,178,.22);color:var(--cyan);}
.hc-tag.work{background:rgba(249,115,22,.08);border-color:rgba(249,115,22,.22);color:#C2410C;}
.hc-tag.dept{background:rgba(30,58,95,.06);border-color:rgba(30,58,95,.16);color:var(--navy);}

/* Salary highlight */
.salary-row{
    margin-top:22px;padding:18px 20px;
    background:linear-gradient(135deg,rgba(5,150,105,.08),rgba(5,150,105,.03));
    border:1px solid rgba(5,150,105,.2);border-left:3px solid #059669;
    border-radius:0 14px 14px 0;display:flex;align-items:center;gap:14px;flex-wrap:wrap;
}
.salary-ico{width:42px;height:42px;border-radius:12px;background:rgba(5,150,105,.12);display:flex;align-items:center;justify-content:center;color:#059669;flex-shrink:0;}
.salary-info{flex:1;min-width:200px;}
.salary-lbl{font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;letter-spacing:1px;margin-bottom:3px;}
.salary-val{font-family:'Poppins',sans-serif;font-size:22px;font-weight:800;color:#059669;line-height:1.1;}
.salary-val em{font-size:13px;color:#047857;font-style:normal;font-weight:500;margin-left:4px;}

/* ── MAIN GRID ── */
.grid{display:grid;grid-template-columns:1.55fr 1fr;gap:24px;margin-top:24px;}
.col-main, .col-side{display:flex;flex-direction:column;gap:18px;}

.panel{
    background:rgba(255,255,255,.85);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);
    border:1px solid rgba(255,255,255,.7);border-radius:20px;
    padding:26px 28px;
    box-shadow:0 8px 26px rgba(30,58,95,.07);
    animation:slideUp .8s cubic-bezier(.16,1,.3,1) both;
}
.panel-h{display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.panel-h-ico{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.panel-h-ico.cy{background:rgba(8,145,178,.1);color:var(--cyan);}
.panel-h-ico.or{background:rgba(249,115,22,.1);color:var(--orange);}
.panel-h-ico.nv{background:rgba(30,58,95,.08);color:var(--navy);}
.panel-h-ico.gr{background:rgba(5,150,105,.1);color:#059669;}
.panel-title{font-family:'Poppins',sans-serif;font-weight:800;font-size:16px;color:var(--navy);letter-spacing:-.2px;}

.desc-body{font-size:14px;color:#374151;line-height:1.85;}
.desc-body p{margin-bottom:12px;}
.desc-body ul,.desc-body ol{margin-left:20px;margin-bottom:12px;}

.req-list{display:flex;flex-direction:column;gap:10px;}
.req-item{display:flex;align-items:flex-start;gap:11px;padding:10px 12px;background:rgba(255,255,255,.5);border:1px solid rgba(30,58,95,.06);border-radius:11px;transition:all .2s;}
.req-item:hover{border-color:rgba(8,145,178,.25);background:rgba(255,255,255,.85);}
.req-check{width:22px;height:22px;border-radius:7px;background:rgba(5,150,105,.12);color:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;}
.req-text{font-size:13.5px;color:#374151;line-height:1.6;}

.skills-grid{display:flex;flex-wrap:wrap;gap:8px;}
.skill-pill{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:22px;font-size:12.5px;font-weight:600;border:1px solid;}
.skill-pill.must{background:linear-gradient(135deg,rgba(37,99,235,.1),rgba(8,145,178,.06));border-color:rgba(37,99,235,.3);color:var(--navy2);}
.skill-pill.opt{background:rgba(241,245,249,.7);border-color:rgba(203,213,225,.7);color:#475569;}
.skill-pill.must::before{content:'';width:5px;height:5px;border-radius:50%;background:var(--orange);}

/* ── SIDEBAR — APPLY CARD ── */
.apply-card{
    background:linear-gradient(160deg,rgba(255,255,255,.92),rgba(255,255,255,.82));
    backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
    border:1px solid rgba(255,255,255,.7);border-radius:20px;
    padding:24px;
    box-shadow:0 14px 40px rgba(30,58,95,.12);
    position:sticky;top:90px;
    animation:slideUp .8s cubic-bezier(.16,1,.3,1) .15s both;
}
.apply-eyebrow{display:inline-flex;align-items:center;gap:6px;background:rgba(249,115,22,.1);color:var(--orange);font-size:10px;font-weight:800;padding:5px 12px;border-radius:20px;letter-spacing:1.2px;text-transform:uppercase;margin-bottom:12px;border:1px solid rgba(249,115,22,.22);}
.apply-eyebrow-dot{width:5px;height:5px;border-radius:50%;background:var(--orange);animation:pulse 2s infinite;}
.apply-title{font-family:'Poppins',sans-serif;font-weight:800;font-size:20px;color:var(--navy);letter-spacing:-.4px;line-height:1.2;}
.apply-sub{font-size:13px;color:var(--muted);margin-top:6px;margin-bottom:18px;}

.btn-pri{width:100%;background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;border:none;border-radius:12px;font-family:'Poppins',sans-serif;font-weight:700;font-size:14.5px;letter-spacing:.3px;padding:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:9px;box-shadow:0 8px 22px rgba(249,115,22,.32);transition:all .25s;position:relative;overflow:hidden;text-decoration:none;}
.btn-pri::before{content:'';position:absolute;inset:0;left:-100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.25),transparent);transition:left .7s;}
.btn-pri:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(249,115,22,.45);}
.btn-pri:hover::before{left:100%;}
.btn-out{width:100%;background:rgba(255,255,255,.7);border:1.5px solid rgba(203,213,225,.7);color:var(--navy);border-radius:12px;font-weight:600;font-size:13px;padding:11px;cursor:pointer;font-family:'Inter',sans-serif;display:flex;align-items:center;justify-content:center;gap:7px;text-decoration:none;transition:all .22s;margin-top:8px;}
.btn-out:hover{border-color:var(--navy2);background:#fff;color:var(--navy2);}

.divider{height:1px;background:linear-gradient(90deg,transparent,rgba(30,58,95,.15),transparent);margin:18px 0;}

.info-list{display:flex;flex-direction:column;gap:12px;}
.info-row{display:flex;align-items:center;gap:11px;}
.info-ico{width:32px;height:32px;border-radius:9px;background:rgba(8,145,178,.08);color:var(--cyan);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.info-text{flex:1;min-width:0;}
.info-lbl{font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;font-weight:600;line-height:1;}
.info-val{font-size:13.5px;color:var(--navy);font-weight:700;margin-top:3px;font-family:'Poppins',sans-serif;}

.deadline-banner{margin-top:14px;padding:11px 13px;background:linear-gradient(135deg,rgba(249,115,22,.08),rgba(249,115,22,.04));border-left:3px solid var(--orange);border-radius:0 10px 10px 0;font-size:12px;color:#9A3412;display:flex;align-items:center;gap:8px;}
.deadline-banner.warn{background:linear-gradient(135deg,rgba(220,38,38,.08),rgba(220,38,38,.04));border-left-color:#dc2626;color:#991B1B;}
.deadline-banner svg{flex-shrink:0;}

.share-row{display:flex;gap:8px;margin-top:14px;}
.share-btn{flex:1;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px;background:rgba(255,255,255,.7);border:1.5px solid rgba(203,213,225,.7);border-radius:10px;font-size:11.5px;font-weight:600;color:var(--navy);cursor:pointer;transition:all .2s;text-decoration:none;}
.share-btn:hover{border-color:var(--cyan);color:var(--cyan);background:#fff;}

/* About company panel */
.co-panel{padding:22px 24px;}
.co-panel-top{display:flex;align-items:center;gap:14px;margin-bottom:14px;}
.co-panel-logo{width:54px;height:54px;border-radius:14px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 14px rgba(30,58,95,.1);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.co-panel-logo img{width:100%;height:100%;object-fit:contain;padding:6px;}
.co-panel-logo.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:800;font-size:18px;}
.co-panel-name{font-family:'Poppins',sans-serif;font-weight:700;font-size:15px;color:var(--navy);line-height:1.2;}
.co-panel-city{font-size:12px;color:var(--muted);margin-top:3px;display:inline-flex;align-items:center;gap:4px;}
.co-about{font-size:13px;color:#475569;line-height:1.7;margin-bottom:14px;}

/* Related jobs section */
.related-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;margin-top:18px;}
.rj-card{
    background:rgba(255,255,255,.82);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);
    border:1px solid rgba(255,255,255,.7);border-radius:14px;
    padding:16px;display:flex;flex-direction:column;gap:8px;
    transition:all .25s;
}
.rj-card:hover{transform:translateY(-3px);border-color:rgba(8,145,178,.25);box-shadow:0 12px 28px rgba(30,58,95,.12);}
.rj-top{display:flex;align-items:center;gap:10px;}
.rj-logo{width:34px;height:34px;border-radius:9px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.rj-logo img{width:100%;height:100%;object-fit:contain;padding:4px;}
.rj-logo.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:800;font-size:11px;}
.rj-co{font-size:10.5px;font-weight:700;color:var(--navy2);text-transform:uppercase;letter-spacing:.5px;flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.rj-title{font-family:'Poppins',sans-serif;font-weight:700;font-size:14px;color:var(--navy);line-height:1.3;letter-spacing:-.2px;}
.rj-meta{display:flex;align-items:center;gap:8px;font-size:11px;color:var(--muted);}
.rj-meta-sep{opacity:.4;}

/* ── FOOTER ── */
.foot{margin-top:64px;padding:24px 0;border-top:1px solid rgba(30,58,95,.08);display:flex;align-items:center;justify-content:space-between;gap:14px;color:var(--muted);font-size:12px;}
.foot .dot-line{display:inline-flex;gap:5px;}
.foot .dot-line span{width:6px;height:6px;border-radius:50%;background:var(--cyan);}
.foot .dot-line span:nth-child(1){opacity:.3;}
.foot .dot-line span:nth-child(2){opacity:.55;}
.foot .dot-line span:nth-child(3){opacity:.85;}

/* ── RESPONSIVE ── */
@media (max-width:1024px){
    .nav-inner{padding:12px 24px;}
    .wrap{padding:24px 24px 48px;}
    .hero-card{padding:28px 24px;}
    .hc-title{font-size:30px;}
    .grid{grid-template-columns:1fr;gap:18px;}
    .apply-card{position:static;}
}
@media (max-width:640px){
    .nav-inner{padding:10px 16px;gap:10px;}
    .nav-link, .nav-cta-pri{padding:8px 14px;font-size:12.5px;}
    .brand-txt .sb{display:none;}
    .wrap{padding:20px 16px 36px;}
    .hero-card{padding:22px 18px;}
    .hc-top{gap:14px;}
    .hc-logo{width:56px;height:56px;}
    .hc-title{font-size:24px;letter-spacing:-.7px;}
    .salary-val{font-size:18px;}
    .panel{padding:20px 18px;}
    .related-grid{grid-template-columns:1fr;}
    .foot{flex-direction:column;gap:8px;text-align:center;}
}

/* Language toggle (ID ↔ EN) */
.lang-en{display:none;}
body.lang-mode-en .lang-id{display:none;}
body.lang-mode-en .lang-en{display:inline;}
.lang-toggle{position:fixed;top:18px;right:20px;z-index:1000;display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.92);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1.5px solid rgba(8,145,178,.25);color:var(--cyan);border-radius:24px;padding:7px 14px;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(30,58,95,.08);}
.lang-toggle:hover{background:#fff;border-color:rgba(8,145,178,.5);}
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

<!-- Background decorations -->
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
    </svg>
    <div class="particle" style="width:4px;height:4px;background:rgba(249,115,22,.35);left:14%;animation-duration:11s;animation-delay:0s;"></div>
    <div class="particle" style="width:3px;height:3px;background:rgba(8,145,178,.4);left:36%;animation-duration:14s;animation-delay:3s;"></div>
    <div class="particle" style="width:5px;height:5px;background:rgba(249,115,22,.28);left:58%;animation-duration:13s;animation-delay:1.5s;"></div>
    <div class="particle" style="width:3px;height:3px;background:rgba(8,145,178,.45);left:78%;animation-duration:15s;animation-delay:5s;"></div>
    <div class="particle" style="width:2px;height:2px;background:rgba(37,99,235,.4);left:90%;animation-duration:12s;animation-delay:2s;"></div>
</div>

<!-- ── NAVBAR ── -->
<nav class="nav">
    <div class="nav-inner">
        <a class="brand" href="{{ route('home') }}">
            <div class="brand-mark">
                @if($brandLogo)<img src="{{ asset('storage/'.$brandLogo) }}" alt="{{ $brandText }}">@else<img src="{{ asset('img/logo-btc-draft.png') }}" alt="{{ $brandText }}" onerror="this.parentElement.classList.add('fallback');this.outerHTML='{{ strtoupper(substr($brandPart1,0,1).substr($brandPart2,0,1)) }}'">@endif
            </div>
            <div class="brand-txt">
                <div class="nm">{{ $brandPart1 }}@if($brandPart2)<span> {{ $brandPart2 }}</span>@endif</div>
                <div class="sb">{{ $brandSubtitle }}</div>
            </div>
        </a>
        <div class="nav-cta">
            <a href="{{ route('login') }}" class="nav-link"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span></a>
            <a href="{{ route('register') }}" class="nav-cta-pri"><span class="lang-id">Daftar</span><span class="lang-en">Register</span></a>
        </div>
    </div>
</nav>

@php
    $co = $job->company;
    $coName = $co?->short_name ?? $co?->name ?? 'Perusahaan';
    $daysToClose = $job->close_date ? max(0, now()->startOfDay()->diffInDays($job->close_date->startOfDay(), false)) : null;
    $isClosingSoon = $daysToClose !== null && $daysToClose <= 7 && $daysToClose >= 0;
    $isClosed = $daysToClose !== null && $daysToClose < 0;
@endphp

<div class="wrap">

    <!-- Breadcrumb -->
    <nav class="crumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span class="crumb-sep">/</span>
        <a href="{{ route('public.jobs') }}">
            <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4L3 7l3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Lowongan
        </a>
        <span class="crumb-sep">/</span>
        <span class="here">{{ $job->title }}</span>
    </nav>

    <!-- ── HERO CARD ── -->
    <header class="hero-card">
        <div class="hc-top">
            @if($co?->logo)
                <div class="hc-logo">
                    <img src="{{ asset('storage/'.$co->logo) }}" alt="{{ $coName }}" onerror="const w=this.parentElement;w.classList.add('fallback');w.textContent='{{ strtoupper(mb_substr($coName,0,2)) }}';">
                </div>
            @else
                <div class="hc-logo fallback">{{ strtoupper(mb_substr($coName, 0, 2)) }}</div>
            @endif

            <div class="hc-info">
                <div class="hc-co">
                    <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><rect x="2" y="3" width="10" height="9" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M5 3V2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1" stroke="currentColor" stroke-width="1.4"/></svg>
                    @if($co)
                        <a href="{{ route('public.jobs', ['company' => $co->id]) }}">{{ $co->name }}</a>
                    @else
                        <span>{{ $coName }}</span>
                    @endif
                </div>
                <h1 class="hc-title">{{ $job->title }}</h1>
                <div class="hc-meta">
                    <strong>{{ $job->department->name ?? 'Umum' }}</strong>
                    @if($job->category) · {{ $job->category->name }} @endif
                    @if($job->code) · <span style="color:var(--muted);">Kode: {{ $job->code }}</span> @endif
                </div>

                <div class="hc-tags">
                    <span class="hc-tag loc">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M7 1.5c-2.2 0-4 1.8-4 4 0 3.5 4 7 4 7s4-3.5 4-7c0-2.2-1.8-4-4-4z" stroke="currentColor" stroke-width="1.2"/><circle cx="7" cy="5.5" r="1.4" stroke="currentColor" stroke-width="1.2"/></svg>
                        {{ $job->location ?? 'Lokasi belum ditentukan' }}
                    </span>
                    <span class="hc-tag emp">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><rect x="2" y="4" width="10" height="8" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M5 4V3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1" stroke="currentColor" stroke-width="1.2"/></svg>
                        {{ ucwords(str_replace('_',' ', $job->employment_type)) }}
                    </span>
                    @if($job->work_type)
                    <span class="hc-tag work">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5" stroke="currentColor" stroke-width="1.2"/><path d="M2 7h10M7 2c1.5 1.7 1.5 8.3 0 10M7 2c-1.5 1.7-1.5 8.3 0 10" stroke="currentColor" stroke-width="1"/></svg>
                        {{ ucfirst($job->work_type) }}
                    </span>
                    @endif
                    @if($job->position_type)
                    <span class="hc-tag dept">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="5" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M2 12c0-2.5 2-4 5-4s5 1.5 5 4" stroke="currentColor" stroke-width="1.2"/></svg>
                        {{ ucfirst($job->position_type) }}
                    </span>
                    @endif
                </div>
            </div>
        </div>

        @if($job->salary_min)
        <div class="salary-row">
            <div class="salary-ico">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="1.5"/><path d="M7 8h6M7 11h6M9 14h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M10 5v10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity=".5"/></svg>
            </div>
            <div class="salary-info">
                <div class="salary-lbl"><span class="lang-id">Kisaran Gaji</span><span class="lang-en">Salary Range</span></div>
                <div class="salary-val">Rp {{ number_format($job->salary_min) }} – Rp {{ number_format($job->salary_max) }}<em><span class="lang-id">/ bulan</span><span class="lang-en">/ month</span></em></div>
            </div>
        </div>
        @endif
    </header>

    <!-- ── MAIN GRID ── -->
    <div class="grid">

        <!-- LEFT COLUMN -->
        <div class="col-main">

            <!-- Description -->
            @if($job->description)
            <section class="panel" style="animation-delay:.1s;">
                <div class="panel-h">
                    <div class="panel-h-ico cy">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="2" y="2" width="12" height="12" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M5 6h6M5 9h6M5 12h4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </div>
                    <h2 class="panel-title"><span class="lang-id">Deskripsi Pekerjaan</span><span class="lang-en">Job Description</span></h2>
                </div>
                <div class="desc-body">{!! nl2br(e($job->description)) !!}</div>
            </section>
            @endif

            <!-- Requirements -->
            @if($job->requirements->count())
            <section class="panel" style="animation-delay:.18s;">
                <div class="panel-h">
                    <div class="panel-h-ico gr">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1.5L2.5 4v5C2.5 12 5 14 8 14.5c3-.5 5.5-2.5 5.5-5.5V4L8 1.5z" stroke="currentColor" stroke-width="1.4"/><path d="M5.5 8.5l2 2L11 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h2 class="panel-title"><span class="lang-id">Persyaratan</span><span class="lang-en">Requirements</span></h2>
                </div>
                <div class="req-list">
                    @foreach($job->requirements as $r)
                    <div class="req-item">
                        <div class="req-check">
                            <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M3 7l3 3 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <span class="req-text">{{ $r->description }}</span>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- Skills -->
            @if($job->skills->count())
            <section class="panel" style="animation-delay:.26s;">
                <div class="panel-h">
                    <div class="panel-h-ico or">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1.5l1.8 4 4.2.5-3 3 .8 4.5L8 11.5 4.2 13.5 5 9 2 6l4.2-.5L8 1.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                    </div>
                    <h2 class="panel-title">Skill Dibutuhkan</h2>
                </div>
                <div class="skills-grid">
                    @foreach($job->skills as $sk)
                        <span class="skill-pill {{ $sk->is_mandatory ? 'must' : 'opt' }}" title="{{ $sk->is_mandatory ? 'Wajib' : 'Disarankan' }}">
                            {{ $sk->skill_name }}
                        </span>
                    @endforeach
                </div>
                <div style="display:flex;gap:14px;margin-top:14px;font-size:11.5px;color:var(--muted);">
                    <span style="display:inline-flex;align-items:center;gap:5px;"><span style="width:7px;height:7px;border-radius:50%;background:var(--orange);"></span>Wajib</span>
                    <span style="display:inline-flex;align-items:center;gap:5px;"><span style="width:7px;height:7px;border-radius:50%;background:#94A3B8;"></span>Disarankan</span>
                </div>
            </section>
            @endif

            <!-- About company (if data available) -->
            @if($co && $co->about)
            <section class="panel co-panel" style="animation-delay:.34s;">
                <div class="panel-h">
                    <div class="panel-h-ico nv">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M5 7h6M5 10h4M5 3V2a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </div>
                    <h2 class="panel-title">Tentang {{ $coName }}</h2>
                </div>
                <div class="co-panel-top">
                    @if($co->logo)
                        <div class="co-panel-logo">
                            <img src="{{ asset('storage/'.$co->logo) }}" alt="{{ $co->name }}" onerror="const w=this.parentElement;w.classList.add('fallback');w.textContent='{{ strtoupper(mb_substr($coName,0,2)) }}';">
                        </div>
                    @else
                        <div class="co-panel-logo fallback">{{ strtoupper(mb_substr($coName, 0, 2)) }}</div>
                    @endif
                    <div>
                        <div class="co-panel-name">{{ $co->name }}</div>
                        @if($co->city)
                        <div class="co-panel-city">
                            <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M7 1.5c-2 0-3.5 1.5-3.5 3.5C3.5 8 7 12 7 12s3.5-4 3.5-7c0-2-1.5-3.5-3.5-3.5z" stroke="currentColor" stroke-width="1.2"/><circle cx="7" cy="5" r="1.2" fill="currentColor" opacity=".5"/></svg>
                            {{ $co->city }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="co-about">{{ $co->about }}</div>
                <a href="{{ route('public.jobs', ['company' => $co->id]) }}" class="btn-out" style="margin-top:0;">
                    Lihat semua lowongan dari {{ $coName }}
                    <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </section>
            @endif

        </div>

        <!-- RIGHT COLUMN — APPLY + INFO -->
        <div class="col-side">

            <aside class="apply-card">
                <div class="apply-eyebrow">
                    <span class="apply-eyebrow-dot"></span>
                    @if($isClosed)
                        <span class="lang-id">Lowongan Ditutup</span><span class="lang-en">Position Closed</span>
                    @else
                        <span class="lang-id">Sedang Mencari Kandidat</span><span class="lang-en">Now Hiring</span>
                    @endif
                </div>
                <div class="apply-title"><span class="lang-id">Lamar Pekerjaan Ini</span><span class="lang-en">Apply for This Job</span></div>
                <p class="apply-sub"><span class="lang-id">Daftar gratis, lengkapi profil, dan kirim lamaran dalam hitungan menit.</span><span class="lang-en">Register free, complete your profile, and submit your application in minutes.</span></p>

                @auth
                    <a href="{{ route('applicant.jobs.show', $job) }}" class="btn-pri">
                        <svg width="17" height="17" viewBox="0 0 18 18" fill="none"><path d="M3 9l4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span class="lang-id">Lamar Sekarang</span><span class="lang-en">Apply Now</span>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-pri">
                        <svg width="17" height="17" viewBox="0 0 18 18" fill="none"><circle cx="7.5" cy="6" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M2 16c0-3 2.5-5.5 5.5-5.5s5.5 2.5 5.5 5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M14 5v4M16 7h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <span class="lang-id">Daftar &amp; Lamar</span><span class="lang-en">Register &amp; Apply</span>
                    </a>
                    <a href="{{ route('login') }}" class="btn-out">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M6 4l-3 3 3 3M3 7h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 2h4a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <span class="lang-id">Sudah punya akun? Masuk</span><span class="lang-en">Already have an account? Sign In</span>
                    </a>
                @endauth

                @if($isClosingSoon && !$isClosed)
                <div class="deadline-banner warn">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 1.5L1 14h14L8 1.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M8 6v4M8 11.5v.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    <span>Segera ditutup! Sisa <strong>{{ (int)$daysToClose }} hari</strong> lagi.</span>
                </div>
                @elseif($isClosed)
                <div class="deadline-banner">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.4"/><path d="M5.5 5.5l5 5M10.5 5.5l-5 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    <span>Periode pendaftaran lowongan ini sudah berakhir.</span>
                </div>
                @endif

                <div class="divider"></div>

                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:var(--muted);margin-bottom:14px;">Informasi Lowongan</div>
                <div class="info-list">
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M2 7h12M5 2v2M11 2v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        </div>
                        <div class="info-text">
                            <div class="info-lbl">Dibuka</div>
                            <div class="info-val">{{ $job->open_date?->format('d M Y') ?? '–' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M5.5 9l2 2 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 2v2M11 2v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        </div>
                        <div class="info-text">
                            <div class="info-lbl">Ditutup</div>
                            <div class="info-val">{{ $job->close_date?->format('d M Y') ?? 'Tidak terbatas' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><circle cx="6" cy="5" r="2.5" stroke="currentColor" stroke-width="1.4"/><circle cx="11.5" cy="6" r="1.8" stroke="currentColor" stroke-width="1.4"/><path d="M2 13c0-2.2 1.8-4 4-4s4 1.8 4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M10 13c0-1.5 1-2.7 2.5-2.7s2.5 1.2 2.5 2.7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        </div>
                        <div class="info-text">
                            <div class="info-lbl">Kuota</div>
                            <div class="info-val">{{ $job->quota }} posisi</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.4"/><path d="M8 4v4l2.5 1.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        </div>
                        <div class="info-text">
                            <div class="info-lbl">Diposting</div>
                            <div class="info-val">{{ $job->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>

                <div class="share-row">
                    <button type="button" class="share-btn" onclick="copyLink(this)">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M9 7l-2 2a3 3 0 0 1-4-4l2-2M7 9l2-2a3 3 0 0 1 4 4l-2 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        <span class="share-lbl">Salin Link</span>
                    </button>
                    <a class="share-btn" href="https://wa.me/?text={{ urlencode($job->title.' - '.$coName.' '.url()->current()) }}" target="_blank" rel="noopener">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M8 1.5C4.4 1.5 1.5 4.4 1.5 8c0 1.2.3 2.3.9 3.3L1.5 14.5l3.3-.9c1 .5 2.1.9 3.2.9 3.6 0 6.5-2.9 6.5-6.5S11.6 1.5 8 1.5z" stroke="currentColor" stroke-width="1.3"/><path d="M5.5 6c.2-.5.5-.7.8-.7h.4c.1 0 .3.1.4.3l.5 1.1-.5.5c.4.7.8 1.1 1.5 1.5l.5-.5 1.1.5c.2.1.3.3.3.4v.4c0 .3-.2.6-.7.8-.5.2-1.5.3-2.4-.6S5.3 6.5 5.5 6z" fill="currentColor"/></svg>
                        WhatsApp
                    </a>
                </div>
            </aside>

            <!-- Quick stats panel -->
            <section class="panel" style="padding:18px 20px;animation-delay:.2s;">
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:var(--muted);margin-bottom:12px;">Cocok untuk Anda?</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:12.5px;">
                    <div style="display:flex;align-items:center;gap:7px;color:#374151;">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--cyan);"></span>
                        Pelamar baru
                    </div>
                    <div style="display:flex;align-items:center;gap:7px;color:#374151;">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--orange);"></span>
                        Berpengalaman
                    </div>
                    <div style="display:flex;align-items:center;gap:7px;color:#374151;">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--navy2);"></span>
                        Fresh graduate
                    </div>
                    <div style="display:flex;align-items:center;gap:7px;color:#374151;">
                        <span style="width:6px;height:6px;border-radius:50%;background:#059669;"></span>
                        Switch karir
                    </div>
                </div>
            </section>

        </div>

    </div>

    <!-- ── RELATED JOBS ── -->
    @if($relatedJobs->count())
    <section style="margin-top:48px;animation:slideUp .9s cubic-bezier(.16,1,.3,1) .4s both;">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px;margin-bottom:6px;">
            <div>
                <h2 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:24px;color:var(--navy);letter-spacing:-.4px;line-height:1.15;">
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--cyan);margin-right:10px;vertical-align:middle;"></span>
                    <span class="lang-id">Lowongan Serupa</span><span class="lang-en">Similar Jobs</span>
                </h2>
                <p style="font-size:13px;color:var(--muted);margin-top:4px;">
                    <span class="lang-id">Posisi sejenis dari {{ $coName }} atau {{ $job->department->name ?? 'departemen yang sama' }}.</span>
                    <span class="lang-en">Similar positions from {{ $coName }} or {{ $job->department->name ?? 'the same department' }}.</span>
                </p>
            </div>
            <a href="{{ route('public.jobs') }}" style="font-size:13px;color:var(--navy2);font-weight:600;display:inline-flex;align-items:center;gap:5px;">
                <span class="lang-id">Lihat semua</span><span class="lang-en">View all</span>
                <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="related-grid">
            @foreach($relatedJobs as $rj)
            @php
                $rco = $rj->company;
                $rcoName = $rco?->short_name ?? $rco?->name ?? 'Perusahaan';
            @endphp
            <a href="{{ route('public.job-detail', $rj) }}" class="rj-card">
                <div class="rj-top">
                    @if($rco?->logo)
                        <div class="rj-logo">
                            <img src="{{ asset('storage/'.$rco->logo) }}" alt="{{ $rcoName }}" onerror="const w=this.parentElement;w.classList.add('fallback');w.textContent='{{ strtoupper(mb_substr($rcoName,0,2)) }}';">
                        </div>
                    @else
                        <div class="rj-logo fallback">{{ strtoupper(mb_substr($rcoName, 0, 2)) }}</div>
                    @endif
                    <div class="rj-co">{{ $rcoName }}</div>
                </div>
                <div class="rj-title">{{ $rj->title }}</div>
                <div class="rj-meta">
                    <span>{{ $rj->location ?? 'Remote' }}</span>
                    <span class="rj-meta-sep">•</span>
                    <span>{{ ucwords(str_replace('_',' ',$rj->employment_type)) }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- ── FOOTER ── -->
    <footer class="foot">
        <span>© {{ date('Y') }} Bonecom Tricom Group · {{ $brandText }}</span>
        <span class="dot-line"><span></span><span></span><span></span></span>
    </footer>

</div>

<script>
function copyLink(btn) {
    const url = window.location.href;
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(() => {
            const lbl = btn.querySelector('.share-lbl');
            const old = lbl.textContent;
            lbl.textContent = '✓ Tersalin';
            btn.style.borderColor = '#059669';
            btn.style.color = '#059669';
            setTimeout(() => {
                lbl.textContent = old;
                btn.style.borderColor = '';
                btn.style.color = '';
            }, 1800);
        });
    } else {
        const ta = document.createElement('textarea');
        ta.value = url; document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
    }
}
</script>
<script>
// ── Language toggle (ID ↔ EN) — share key 'bonecom_lang' ──
(function() {
  const setLang = (lang) => {
    document.body.classList.toggle('lang-mode-en', lang === 'en');
    document.documentElement.lang = lang;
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
</script>
</body>
</html>
