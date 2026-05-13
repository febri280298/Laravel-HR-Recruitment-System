<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lowongan Kerja — {{ $brandText }}</title>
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

/* ── BACKGROUND (full viewport, fixed) ── */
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
.nav{
    position:sticky;top:0;z-index:50;
    background:rgba(255,255,255,.78);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
    border-bottom:1px solid rgba(30,58,95,.08);
}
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
.wrap{position:relative;z-index:1;max-width:1400px;margin:0 auto;padding:0 40px 60px;}

/* ── HERO ── */
.hero{padding:56px 0 28px;}
.eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(8,145,178,.08);border:1px solid rgba(8,145,178,.22);color:var(--cyan);font-size:10px;font-weight:800;letter-spacing:1.2px;padding:6px 14px;border-radius:30px;text-transform:uppercase;margin-bottom:18px;animation:slideUp .8s cubic-bezier(.16,1,.3,1) .1s both;}
.eyebrow-dot{width:6px;height:6px;border-radius:50%;background:var(--cyan);animation:pulse 2s infinite;}
.hero-title{font-family:'Poppins',sans-serif;font-weight:900;font-size:54px;line-height:1.02;letter-spacing:-1.5px;color:var(--navy);max-width:900px;animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;}
.hero-title .acc{
    background:linear-gradient(135deg,var(--orange),var(--orange2));
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    position:relative;display:inline-block;
}
.hero-title .acc::after{content:'';position:absolute;left:0;bottom:-4px;height:5px;width:100%;background:linear-gradient(90deg,var(--orange),var(--orange2));border-radius:3px;transform-origin:left;transform:scaleX(0);animation:underline 1s cubic-bezier(.16,1,.3,1) .9s forwards;}
@keyframes underline{to{transform:scaleX(1);}}
.hero-sub{font-size:16px;color:var(--muted);line-height:1.7;max-width:640px;margin-top:18px;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .25s both;}
.hero-stats{display:flex;flex-wrap:wrap;gap:32px;margin-top:28px;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .35s both;}
.hs{display:flex;align-items:baseline;gap:8px;}
.hs-num{font-family:'Poppins',sans-serif;font-size:30px;font-weight:800;color:var(--navy);line-height:1;}
.hs-num em{color:var(--orange);font-style:normal;font-size:22px;}
.hs-lbl{font-size:13px;color:var(--muted);font-weight:500;}

/* ── SEARCH BAR ── */
.search-card{
    margin-top:32px;
    background:rgba(255,255,255,.85);backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
    border:1px solid rgba(255,255,255,.7);border-radius:18px;
    box-shadow:0 14px 40px rgba(30,58,95,.1);
    padding:18px;display:grid;grid-template-columns:1.6fr 1fr 1fr auto;gap:10px;align-items:center;
    animation:slideUp 1s cubic-bezier(.16,1,.3,1) .45s both;
}
.search-card::before{content:'';position:absolute;}
.sf-wrap{position:relative;}
.sf-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--cyan);opacity:.6;pointer-events:none;}
.sf-input,.sf-select{
    width:100%;padding:13px 16px 13px 42px;
    border:1.5px solid rgba(203,213,225,.6);border-radius:12px;
    font-size:13.5px;font-family:'Inter',sans-serif;color:var(--navy);
    background:rgba(255,255,255,.7);outline:none;transition:all .25s;
}
.sf-input::placeholder{color:#94A3B8;}
.sf-input:focus,.sf-select:focus{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(8,145,178,.1);background:#fff;}
.sf-select{appearance:none;cursor:pointer;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 14 14' fill='none'><path d='M3 5l4 4 4-4' stroke='%230891B2' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/></svg>");background-repeat:no-repeat;background-position:right 14px center;padding-right:34px;}
.sf-btn{
    background:linear-gradient(135deg,var(--orange),var(--orange2));
    color:#fff;border:none;border-radius:12px;
    font-family:'Poppins',sans-serif;font-weight:700;font-size:13.5px;letter-spacing:.3px;
    padding:13px 24px;cursor:pointer;
    display:inline-flex;align-items:center;gap:8px;
    box-shadow:0 8px 22px rgba(249,115,22,.3);transition:all .22s;white-space:nowrap;
}
.sf-btn:hover{transform:translateY(-1px);box-shadow:0 12px 30px rgba(249,115,22,.42);}

/* Active filters strip */
.filters-active{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;align-items:center;animation:slideUp .8s cubic-bezier(.16,1,.3,1) .55s both;}
.fa-lbl{font-size:11.5px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.6px;}
.fa-chip{display:inline-flex;align-items:center;gap:6px;background:rgba(8,145,178,.1);border:1px solid rgba(8,145,178,.25);color:var(--cyan);font-size:12px;font-weight:600;padding:5px 11px 5px 13px;border-radius:20px;}
.fa-chip a{color:var(--cyan);opacity:.6;font-weight:700;line-height:1;display:inline-flex;}
.fa-chip a:hover{opacity:1;}
.fa-clear{font-size:12px;color:var(--orange);font-weight:600;text-decoration:underline;margin-left:auto;}

/* ── SECTION HEADER ── */
.sec{margin-top:56px;animation:slideUp .9s cubic-bezier(.16,1,.3,1) both;}
.sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:14px;margin-bottom:22px;}
.sec-title{font-family:'Poppins',sans-serif;font-weight:800;font-size:26px;color:var(--navy);letter-spacing:-.5px;line-height:1.15;}
.sec-title .acc-dot{display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--orange);margin-right:10px;vertical-align:middle;}
.sec-sub{font-size:13.5px;color:var(--muted);margin-top:4px;}
.sec-meta{font-size:12.5px;color:var(--muted);font-weight:500;}

/* ── COMPANIES SECTION ── */
.co-strip{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;}
.co-card{
    background:rgba(255,255,255,.82);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.7);border-radius:16px;
    padding:18px;display:flex;align-items:center;gap:14px;
    box-shadow:0 6px 20px rgba(30,58,95,.06);
    transition:all .25s;cursor:pointer;
    position:relative;overflow:hidden;
}
.co-card::before{content:'';position:absolute;top:0;left:0;width:0;height:3px;background:linear-gradient(90deg,var(--cyan),var(--orange));transition:width .35s;}
.co-card:hover{transform:translateY(-3px);border-color:rgba(8,145,178,.3);box-shadow:0 14px 32px rgba(30,58,95,.12);}
.co-card:hover::before{width:100%;}
.co-card.active{border-color:rgba(8,145,178,.5);background:rgba(255,255,255,.95);}
.co-card.active::before{width:100%;}
.co-logo{width:48px;height:48px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(30,58,95,.08);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.co-logo img{width:100%;height:100%;object-fit:contain;padding:6px;}
.co-logo.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:800;font-size:16px;letter-spacing:-.5px;}
.co-info{min-width:0;flex:1;}
.co-name{font-family:'Poppins',sans-serif;font-weight:700;font-size:14px;color:var(--navy);line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.co-meta{display:flex;align-items:center;gap:8px;margin-top:5px;}
.co-count{font-size:11px;font-weight:700;color:var(--orange);background:rgba(249,115,22,.1);padding:2px 8px;border-radius:20px;border:1px solid rgba(249,115,22,.2);}
.co-city{font-size:11px;color:var(--muted);display:inline-flex;align-items:center;gap:3px;}

/* ── JOBS GRID ── */
.jobs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(330px,1fr));gap:18px;margin-top:22px;}
.job-card{
    background:rgba(255,255,255,.85);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.7);border-radius:18px;
    padding:22px;display:flex;flex-direction:column;
    box-shadow:0 8px 24px rgba(30,58,95,.06);
    transition:all .3s;position:relative;overflow:hidden;
    animation:slideUp .7s cubic-bezier(.16,1,.3,1) both;
}
.job-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--cyan),var(--orange));opacity:0;transition:opacity .3s;}
.job-card:hover{transform:translateY(-4px);border-color:rgba(8,145,178,.25);box-shadow:0 18px 44px rgba(30,58,95,.14);}
.job-card:hover::before{opacity:1;}

.jc-top{display:flex;align-items:flex-start;gap:12px;margin-bottom:14px;}
.jc-logo{width:46px;height:46px;border-radius:11px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(30,58,95,.08);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.jc-logo img{width:100%;height:100%;object-fit:contain;padding:5px;}
.jc-logo.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:800;font-size:15px;}
.jc-co-info{min-width:0;flex:1;}
.jc-co{font-size:11.5px;font-weight:700;color:var(--navy2);text-transform:uppercase;letter-spacing:.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.jc-dept{font-size:11px;color:var(--muted);margin-top:2px;}
.jc-fresh{font-size:10px;font-weight:700;color:var(--orange);background:rgba(249,115,22,.1);padding:3px 9px;border-radius:20px;border:1px solid rgba(249,115,22,.2);text-transform:uppercase;letter-spacing:.5px;flex-shrink:0;}

.jc-title{font-family:'Poppins',sans-serif;font-weight:800;font-size:18px;color:var(--navy);line-height:1.25;letter-spacing:-.3px;margin-bottom:14px;}

.jc-tags{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px;}
.jc-tag{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;border:1px solid;}
.jc-tag.loc{background:rgba(37,99,235,.08);border-color:rgba(37,99,235,.2);color:var(--navy2);}
.jc-tag.emp{background:rgba(8,145,178,.08);border-color:rgba(8,145,178,.2);color:var(--cyan);}
.jc-tag.work{background:rgba(249,115,22,.08);border-color:rgba(249,115,22,.2);color:#C2410C;}

.jc-salary{font-family:'Poppins',sans-serif;font-size:14px;color:#059669;font-weight:700;margin-bottom:10px;display:flex;align-items:center;gap:6px;}
.jc-salary-lbl{font-size:10px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px;}

.jc-desc{font-size:13px;color:var(--muted);line-height:1.65;margin-bottom:16px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}

.jc-foot{margin-top:auto;display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:14px;border-top:1px solid rgba(30,58,95,.08);}
.jc-time{font-size:11.5px;color:var(--muted);display:inline-flex;align-items:center;gap:5px;}
.jc-cta{display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;border-radius:10px;font-family:'Poppins',sans-serif;font-weight:700;font-size:12.5px;padding:9px 16px;box-shadow:0 6px 16px rgba(249,115,22,.28);transition:all .22s;letter-spacing:.3px;}
.jc-cta:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(249,115,22,.4);}

/* ── EMPTY ── */
.empty{
    background:rgba(255,255,255,.7);backdrop-filter:blur(20px);
    border:1.5px dashed rgba(203,213,225,.8);border-radius:20px;
    padding:60px 30px;text-align:center;
}
.empty-ico{width:74px;height:74px;border-radius:18px;background:linear-gradient(135deg,rgba(8,145,178,.12),rgba(249,115,22,.12));display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;color:var(--cyan);}
.empty-title{font-family:'Poppins',sans-serif;font-weight:700;font-size:18px;color:var(--navy);margin-bottom:6px;}
.empty-sub{font-size:13.5px;color:var(--muted);margin-bottom:18px;}
.empty .sf-btn{display:inline-flex;}

/* ── PAGINATION ── */
.pg{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:36px;}
.pg-btn{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:11px;background:rgba(255,255,255,.85);backdrop-filter:blur(16px);border:1.5px solid rgba(203,213,225,.7);color:var(--navy);font-size:13.5px;font-weight:600;transition:all .2s;}
.pg-btn:hover{border-color:var(--navy2);color:var(--navy2);background:#fff;transform:translateY(-1px);}
.pg-btn.disabled{opacity:.4;pointer-events:none;}
.pg-info{font-size:13px;color:var(--muted);font-weight:500;}
.pg-info strong{font-family:'Poppins',sans-serif;color:var(--navy);font-weight:800;}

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
    .wrap{padding:0 24px 48px;}
    .hero{padding:42px 0 20px;}
    .hero-title{font-size:42px;}
    .search-card{grid-template-columns:1fr 1fr;gap:10px;}
    .sf-btn{grid-column:1/-1;}
}
@media (max-width:640px){
    .nav-inner{padding:10px 16px;gap:10px;}
    .nav-link, .nav-cta-pri{padding:8px 14px;font-size:12.5px;}
    .brand-txt .sb{display:none;}
    .wrap{padding:0 16px 36px;}
    .hero{padding:32px 0 18px;}
    .hero-title{font-size:32px;letter-spacing:-1px;}
    .hero-sub{font-size:14px;}
    .hero-stats{gap:18px;margin-top:20px;}
    .hs-num{font-size:24px;}
    .search-card{grid-template-columns:1fr;padding:14px;}
    .sec{margin-top:36px;}
    .sec-head{flex-direction:column;align-items:flex-start;gap:6px;}
    .sec-title{font-size:21px;}
    .co-strip{grid-template-columns:1fr 1fr;gap:8px;}
    .co-card{padding:14px;gap:10px;}
    .co-logo{width:40px;height:40px;}
    .co-name{font-size:13px;}
    .jobs-grid{grid-template-columns:1fr;gap:14px;}
    .job-card{padding:18px;}
    .jc-title{font-size:16px;}
    .pg-btn{padding:10px 14px;font-size:12.5px;}
    .pg-info{display:none;}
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

<div class="wrap">

    <!-- ── HERO ── -->
    <section class="hero">
        <div class="eyebrow"><span class="eyebrow-dot"></span>
            <span class="lang-id">Lowongan Aktif &amp; Terbaru</span>
            <span class="lang-en">Active &amp; Latest Openings</span>
        </div>
        <h1 class="hero-title">
            <span class="lang-id">Temukan <span class="acc">Karir Impian</span><br>di Perusahaan Terkemuka.</span>
            <span class="lang-en">Find Your <span class="acc">Dream Career</span><br>at Leading Companies.</span>
        </h1>
        <p class="hero-sub">
            <span class="lang-id">Jelajahi lowongan dari {{ $companies->count() }} perusahaan yang sedang mencari kandidat terbaik. Filter berdasarkan posisi, departemen, atau perusahaan favorit Anda.</span>
            <span class="lang-en">Explore openings from {{ $companies->count() }} companies seeking top candidates. Filter by position, department, or your favorite company.</span>
        </p>
        <div class="hero-stats">
            <div class="hs">
                <span class="hs-num">{{ $jobs->total() }}<em>+</em></span>
                <span class="hs-lbl"><span class="lang-id">Lowongan terbuka</span><span class="lang-en">Open positions</span></span>
            </div>
            <div class="hs">
                <span class="hs-num">{{ $companies->count() }}</span>
                <span class="hs-lbl"><span class="lang-id">Perusahaan mencari kandidat</span><span class="lang-en">Companies hiring</span></span>
            </div>
            <div class="hs">
                <span class="hs-num">{{ $departments->count() }}</span>
                <span class="hs-lbl"><span class="lang-id">Departemen</span><span class="lang-en">Departments</span></span>
            </div>
        </div>

        <!-- Search bar -->
        <form method="GET" class="search-card">
            <div class="sf-wrap">
                <svg class="sf-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M13 13l3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <input type="text" name="search" class="sf-input" placeholder="Cari posisi, role, atau kata kunci…" value="{{ request('search') }}"
                       data-ph-id="Cari posisi, role, atau kata kunci…" data-ph-en="Search position, role, or keyword…">
            </div>
            <select name="department" class="sf-select" data-opt-all-id="Semua Departemen" data-opt-all-en="All Departments">
                <option value="" class="opt-all">Semua Departemen</option>
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" @selected(request('department')==$d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
            <select name="company" class="sf-select" data-opt-all-id="Semua Perusahaan" data-opt-all-en="All Companies">
                <option value="" class="opt-all">Semua Perusahaan</option>
                @foreach($companies as $c)
                    <option value="{{ $c->id }}" @selected(request('company')==$c->id)>{{ $c->short_name ?? $c->name }} ({{ $c->active_jobs_count }})</option>
                @endforeach
            </select>
            <button type="submit" class="sf-btn">
                <svg width="16" height="16" viewBox="0 0 18 18" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.8"/><path d="M13 13l3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <span class="lang-id">Cari Lowongan</span><span class="lang-en">Search Jobs</span>
            </button>
        </form>

        @if(request('search') || request('department') || request('company'))
        <div class="filters-active">
            <span class="fa-lbl">Filter aktif:</span>
            @if(request('search'))
                <span class="fa-chip">"{{ request('search') }}"
                    <a href="{{ route('public.jobs', collect(request()->all())->except('search')->toArray()) }}" title="Hapus">×</a>
                </span>
            @endif
            @if(request('department'))
                @php $dep = $departments->firstWhere('id', request('department')); @endphp
                @if($dep)
                <span class="fa-chip">Dept: {{ $dep->name }}
                    <a href="{{ route('public.jobs', collect(request()->all())->except('department')->toArray()) }}" title="Hapus">×</a>
                </span>
                @endif
            @endif
            @if(request('company'))
                @php $coc = $companies->firstWhere('id', request('company')); @endphp
                @if($coc)
                <span class="fa-chip">Perusahaan: {{ $coc->short_name ?? $coc->name }}
                    <a href="{{ route('public.jobs', collect(request()->all())->except('company')->toArray()) }}" title="Hapus">×</a>
                </span>
                @endif
            @endif
            <a href="{{ route('public.jobs') }}" class="fa-clear">Reset semua</a>
        </div>
        @endif
    </section>

    <!-- ── COMPANIES SECTION ── -->
    @if($companies->isNotEmpty())
    <section class="sec">
        <div class="sec-head">
            <div>
                <h2 class="sec-title"><span class="acc-dot"></span>Perusahaan Sedang Mencari Kandidat</h2>
                <p class="sec-sub">Klik perusahaan untuk filter lowongan dari mereka.</p>
            </div>
            <span class="sec-meta">{{ $companies->count() }} perusahaan aktif</span>
        </div>

        <div class="co-strip">
            @foreach($companies as $co)
            <a href="{{ route('public.jobs', ['company' => $co->id] + collect(request()->all())->except('company','page')->toArray()) }}" class="co-card {{ request('company')==$co->id ? 'active' : '' }}">
                @if($co->logo)
                    <div class="co-logo">
                        <img src="{{ asset('storage/'.$co->logo) }}" alt="{{ $co->name }}" onerror="const w=this.parentElement;w.classList.add('fallback');w.textContent='{{ strtoupper(mb_substr($co->short_name ?? $co->name,0,2)) }}';">
                    </div>
                @else
                    <div class="co-logo fallback">{{ strtoupper(mb_substr($co->short_name ?? $co->name, 0, 2)) }}</div>
                @endif
                <div class="co-info">
                    <div class="co-name">{{ $co->short_name ?? $co->name }}</div>
                    <div class="co-meta">
                        <span class="co-count">{{ $co->active_jobs_count }} lowongan</span>
                        @if($co->city)
                        <span class="co-city">
                            <svg width="10" height="10" viewBox="0 0 14 14" fill="none"><path d="M7 1.5c-2 0-3.5 1.5-3.5 3.5C3.5 8 7 12 7 12s3.5-4 3.5-7c0-2-1.5-3.5-3.5-3.5z" stroke="currentColor" stroke-width="1.2"/><circle cx="7" cy="5" r="1.2" fill="currentColor" opacity=".5"/></svg>
                            {{ $co->city }}
                        </span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- ── JOBS GRID ── -->
    <section class="sec">
        <div class="sec-head">
            <div>
                <h2 class="sec-title"><span class="acc-dot" style="background:var(--cyan);"></span>{{ request('company') ? 'Lowongan dari '.($companies->firstWhere('id',request('company'))->short_name ?? 'Perusahaan') : 'Semua Lowongan' }}</h2>
                <p class="sec-sub">{{ $jobs->total() }} hasil ditemukan{{ request('search') ? ' untuk "'.request('search').'"' : '' }}.</p>
            </div>
            <span class="sec-meta">Halaman {{ $jobs->currentPage() }} / {{ max(1,$jobs->lastPage()) }}</span>
        </div>

        @if($jobs->isEmpty())
        <div class="empty">
            <div class="empty-ico">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.6"/><path d="M16.5 16.5L20 20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11h6M11 8v6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" opacity=".4"/></svg>
            </div>
            <div class="empty-title">Tidak ada lowongan ditemukan</div>
            <div class="empty-sub">Coba ubah kata kunci atau hapus filter untuk lihat semua lowongan tersedia.</div>
            <a href="{{ route('public.jobs') }}" class="sf-btn" style="display:inline-flex;">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Lihat Semua Lowongan
            </a>
        </div>
        @else
        <div class="jobs-grid">
            @foreach($jobs as $i => $job)
            @php
                $co = $job->company;
                $coName = $co?->short_name ?? $co?->name ?? 'Perusahaan';
                $isFresh = $job->created_at->diffInDays(now()) < 7;
            @endphp
            <article class="job-card" style="animation-delay:{{ $i * 0.04 }}s;">
                <div class="jc-top">
                    @if($co?->logo)
                        <div class="jc-logo">
                            <img src="{{ asset('storage/'.$co->logo) }}" alt="{{ $coName }}" onerror="const w=this.parentElement;w.classList.add('fallback');w.textContent='{{ strtoupper(mb_substr($coName,0,2)) }}';">
                        </div>
                    @else
                        <div class="jc-logo fallback">{{ strtoupper(mb_substr($coName, 0, 2)) }}</div>
                    @endif
                    <div class="jc-co-info">
                        <div class="jc-co">{{ $coName }}</div>
                        <div class="jc-dept">{{ $job->department->name ?? 'Umum' }}</div>
                    </div>
                    @if($isFresh)
                        <span class="jc-fresh">Baru</span>
                    @endif
                </div>

                <h3 class="jc-title">{{ $job->title }}</h3>

                <div class="jc-tags">
                    <span class="jc-tag loc">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M7 1.5c-2.2 0-4 1.8-4 4 0 3.5 4 7 4 7s4-3.5 4-7c0-2.2-1.8-4-4-4z" stroke="currentColor" stroke-width="1.2"/><circle cx="7" cy="5.5" r="1.4" stroke="currentColor" stroke-width="1.2"/></svg>
                        {{ $job->location ?? 'Remote' }}
                    </span>
                    <span class="jc-tag emp">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><rect x="2" y="4" width="10" height="8" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M5 4V3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1" stroke="currentColor" stroke-width="1.2"/></svg>
                        {{ ucwords(str_replace('_',' ', $job->employment_type)) }}
                    </span>
                    @if($job->work_type === 'remote')
                    <span class="jc-tag work">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5" stroke="currentColor" stroke-width="1.2"/><path d="M2 7h10M7 2c1.5 1.7 1.5 8.3 0 10M7 2c-1.5 1.7-1.5 8.3 0 10" stroke="currentColor" stroke-width="1"/></svg>
                        Remote
                    </span>
                    @elseif($job->work_type === 'hybrid')
                    <span class="jc-tag work">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><circle cx="5" cy="7" r="3" stroke="currentColor" stroke-width="1.2"/><circle cx="9" cy="7" r="3" stroke="currentColor" stroke-width="1.2"/></svg>
                        Hybrid
                    </span>
                    @endif
                </div>

                @if($job->salary_min)
                <div class="jc-salary">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 5h10M3 8h10M5 11h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.4"/></svg>
                    Rp {{ number_format($job->salary_min/1000000, 1) }}M – {{ number_format($job->salary_max/1000000, 1) }}M
                    <span class="jc-salary-lbl">/ bulan</span>
                </div>
                @endif

                @if($job->description)
                <p class="jc-desc">{{ Str::limit(strip_tags($job->description), 110) }}</p>
                @endif

                <div class="jc-foot">
                    <span class="jc-time">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5.5" stroke="currentColor" stroke-width="1.2"/><path d="M7 4v3l2 1.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
                        {{ $job->created_at->diffForHumans() }}
                    </span>
                    <a href="{{ route('public.job-detail', $job) }}" class="jc-cta">
                        Detail &amp; Lamar
                        <svg width="12" height="12" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        @if($jobs->lastPage() > 1)
        <div class="pg">
            @if($jobs->onFirstPage())
                <span class="pg-btn disabled">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4L3 7l3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Sebelumnya
                </span>
            @else
                <a href="{{ $jobs->previousPageUrl() }}" class="pg-btn">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4L3 7l3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Sebelumnya
                </a>
            @endif

            <span class="pg-info">Halaman <strong>{{ $jobs->currentPage() }}</strong> dari <strong>{{ $jobs->lastPage() }}</strong></span>

            @if($jobs->hasMorePages())
                <a href="{{ $jobs->nextPageUrl() }}" class="pg-btn">
                    Selanjutnya
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @else
                <span class="pg-btn disabled">
                    Selanjutnya
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            @endif
        </div>
        @endif
        @endif
    </section>

    <!-- ── FOOTER ── -->
    <footer class="foot">
        <span>© {{ date('Y') }} Bonecom Tricom Group · {{ $brandText }}</span>
        <span class="dot-line"><span></span><span></span><span></span></span>
    </footer>

</div>

<script>
// ── Language toggle (ID ↔ EN) — share key 'bonecom_lang' dengan landing/login/register ──
(function() {
  const inputs = document.querySelectorAll('[data-ph-id]');
  const selects = document.querySelectorAll('select[data-opt-all-id]');
  const setLang = (lang) => {
    document.body.classList.toggle('lang-mode-en', lang === 'en');
    document.documentElement.lang = lang;
    inputs.forEach(el => { el.placeholder = lang === 'en' ? el.dataset.phEn : el.dataset.phId; });
    selects.forEach(sel => {
      const opt = sel.querySelector('.opt-all');
      if (opt) opt.textContent = lang === 'en' ? sel.dataset.optAllEn : sel.dataset.optAllId;
    });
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
