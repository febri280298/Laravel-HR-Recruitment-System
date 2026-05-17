<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Daftar Akun — {{ $brandText }}</title>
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
.bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(8,145,178,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(8,145,178,.05) 1px,transparent 1px);background-size:48px 48px;}
.bg-orb{position:absolute;border-radius:50%;filter:blur(80px);}
.bg-orb-1{width:560px;height:560px;background:rgba(8,145,178,.10);top:-180px;right:-120px;}
.bg-orb-2{width:480px;height:480px;background:rgba(249,115,22,.08);bottom:-150px;left:-100px;}
.bg-orb-3{width:380px;height:380px;background:rgba(37,99,235,.05);top:45%;left:48%;transform:translate(-50%,-50%);}
.bg-svg{position:absolute;inset:0;width:100%;height:100%;}
.particle{position:absolute;border-radius:50%;animation:float linear infinite;}
@keyframes float{0%{transform:translateY(110vh) rotate(0deg);opacity:0;}10%{opacity:1;}90%{opacity:.5;}100%{transform:translateY(-80px) rotate(360deg);opacity:0;}}

/* ── PAGE LAYOUT ── */
.shell{position:relative;z-index:1;min-height:100vh;display:grid;grid-template-columns:1fr 1.05fr;}
.hero,.form-wrap{padding:42px 56px;display:flex;flex-direction:column;}

/* ── HERO ── */
.hero{justify-content:space-between;}
.brand{display:inline-flex;align-items:center;gap:12px;align-self:flex-start;animation:slideUp .7s cubic-bezier(.16,1,.3,1) both;}
.brand-mark{width:44px;height:44px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(30,58,95,.12);border:1px solid rgba(30,58,95,.06);overflow:hidden;}
.brand-mark img{width:32px;height:auto;object-fit:contain;}
.brand-mark.fallback{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;font-family:'Poppins';font-weight:900;font-size:18px;}
.brand-txt .nm{font-family:'Poppins',sans-serif;font-weight:800;font-size:22px;color:var(--navy);line-height:1;}
.brand-txt .nm span{color:var(--cyan);}
.brand-txt .sb{font-size:11px;color:var(--muted);letter-spacing:.6px;margin-top:3px;}

.hero-mid{margin-top:-10px;}
.eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(8,145,178,.08);border:1px solid rgba(8,145,178,.22);color:var(--cyan);font-size:10px;font-weight:800;letter-spacing:1.2px;padding:6px 14px;border-radius:30px;text-transform:uppercase;margin-bottom:20px;animation:slideUp .8s cubic-bezier(.16,1,.3,1) .1s both;}
.eyebrow-dot{width:6px;height:6px;border-radius:50%;background:var(--cyan);animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.3;}}
.headline{font-family:'Poppins',sans-serif;font-weight:900;font-size:54px;line-height:1;letter-spacing:-1.5px;color:var(--navy);margin-bottom:18px;animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;}
.headline .acc{
    background:linear-gradient(135deg,var(--orange),var(--orange2));
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    position:relative;display:inline-block;
}
.headline .acc::after{content:'';position:absolute;left:0;bottom:-3px;height:4px;width:100%;background:linear-gradient(90deg,var(--orange),var(--orange2));border-radius:3px;transform-origin:left;transform:scaleX(0);animation:underline 1s cubic-bezier(.16,1,.3,1) .9s forwards;}
@keyframes underline{to{transform:scaleX(1);}}
@keyframes slideUp{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}
.lead{font-size:15px;color:var(--muted);line-height:1.7;max-width:480px;margin-bottom:28px;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .25s both;}

/* Step pills */
.step-list{display:flex;flex-direction:column;gap:10px;max-width:440px;animation:slideUp 1s cubic-bezier(.16,1,.3,1) .35s both;}
.step{display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:14px;background:rgba(255,255,255,.65);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);border:1px solid rgba(30,58,95,.08);transition:all .35s;}
.step.active{background:rgba(8,145,178,.1);border-color:rgba(8,145,178,.32);box-shadow:0 4px 18px rgba(8,145,178,.12);}
.step.done{background:rgba(249,115,22,.08);border-color:rgba(249,115,22,.25);}
.step-num{width:34px;height:34px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-size:13px;font-weight:800;background:rgba(30,58,95,.08);color:rgba(30,58,95,.5);transition:all .35s;}
.step.active .step-num{background:var(--cyan);color:#fff;box-shadow:0 4px 14px rgba(8,145,178,.4);}
.step.done .step-num{background:var(--orange);color:#fff;}
.step-body{flex:1;min-width:0;}
.step-lbl{font-size:13.5px;font-weight:700;color:var(--navy);transition:color .3s;}
.step:not(.active):not(.done) .step-lbl{color:rgba(30,58,95,.55);}
.step-desc{font-size:11.5px;color:var(--muted);margin-top:2px;}
.step-tick{margin-left:auto;opacity:0;transition:opacity .3s;color:var(--orange);flex-shrink:0;}
.step.done .step-tick{opacity:1;}

.kpi-row{display:flex;gap:24px;margin-top:24px;padding-top:20px;border-top:1px solid rgba(30,58,95,.08);animation:slideUp 1s cubic-bezier(.16,1,.3,1) .45s both;}
.kpi-item{display:flex;flex-direction:column;}
.kpi-num{font-family:'Poppins',sans-serif;font-size:22px;font-weight:800;color:var(--navy);line-height:1;}
.kpi-num em{color:var(--orange);font-style:normal;}
.kpi-lbl{font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-top:4px;font-weight:600;}

.hero-foot{display:flex;align-items:center;justify-content:space-between;gap:14px;color:var(--muted);font-size:12px;padding-top:18px;border-top:1px solid rgba(30,58,95,.06);}
.dot-line{display:inline-flex;gap:5px;}
.dot-line span{width:6px;height:6px;border-radius:50%;background:var(--cyan);}
.dot-line span:nth-child(1){opacity:.3;}
.dot-line span:nth-child(2){opacity:.55;}
.dot-line span:nth-child(3){opacity:.85;}

/* ── FORM ── */
.form-wrap{align-items:center;justify-content:center;}
.form-card{
    width:100%;max-width:560px;
    background:rgba(255,255,255,.82);
    backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
    border:1px solid rgba(255,255,255,.6);
    border-radius:24px;
    padding:36px 38px;
    box-shadow:0 30px 80px rgba(30,58,95,.15),0 8px 30px rgba(30,58,95,.08);
    animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;
    position:relative;overflow:hidden;
}
.form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--cyan),var(--orange));}

/* Progress bar */
.progress{display:flex;gap:5px;margin-bottom:22px;}
.prog-seg{flex:1;height:4px;border-radius:3px;background:rgba(30,58,95,.1);overflow:hidden;}
.prog-seg.done{background:var(--navy);}
.prog-seg.active{background:linear-gradient(90deg,var(--navy),var(--cyan));}
.prog-seg.active::after{content:'';display:block;height:100%;background:rgba(255,255,255,.4);animation:shimmer 1.6s linear infinite;width:30%;border-radius:3px;}
@keyframes shimmer{0%{transform:translateX(-100%);}100%{transform:translateX(400%);}}

/* Form header */
.fc-head{margin-bottom:22px;display:flex;justify-content:space-between;align-items:flex-start;gap:14px;}
.fc-step{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.4px;color:var(--cyan);margin-bottom:6px;display:flex;align-items:center;gap:6px;}
.fc-step::before{content:'';width:5px;height:5px;border-radius:50%;background:var(--cyan);}
.fc-title{font-family:'Poppins',sans-serif;font-size:24px;font-weight:800;color:var(--navy);letter-spacing:-.5px;line-height:1.15;}
.fc-sub{font-size:13px;color:var(--muted);margin-top:4px;}
.login-link{font-size:12px;color:var(--navy2);font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;flex-shrink:0;padding-top:4px;}
.login-link:hover{color:var(--orange);}

/* Field */
.field{margin-bottom:14px;}
.field-row{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:7px;}
.field-row label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#4A6A8A;}
.field-row .hint{font-size:10.5px;color:#94A3B8;font-weight:500;}
.req{color:var(--orange);}
.input-wrap{position:relative;}
.input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);pointer-events:none;color:var(--cyan);opacity:.55;}
.input-rt{position:absolute;right:11px;top:50%;transform:translateY(-50%);pointer-events:none;color:var(--cyan);opacity:.45;}
.pw-toggle{position:absolute;right:8px;top:50%;transform:translateY(-50%);background:transparent;border:0;padding:6px;cursor:pointer;color:#64748B;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;transition:background .15s,color .15s;}
.pw-toggle:hover{color:var(--cyan);background:rgba(8,145,178,.08);}
.pw-toggle:focus{outline:none;box-shadow:0 0 0 2px rgba(8,145,178,.25);}
.input{
    width:100%;padding:12px 14px 12px 40px;
    border:1.5px solid rgba(203,213,225,.7);border-radius:11px;
    font-size:13.5px;font-family:'Inter',sans-serif;color:var(--navy);
    background:rgba(255,255,255,.7);outline:none;transition:all .25s;
}
.input::placeholder{color:#94A3B8;}
.input:focus{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(8,145,178,.1);background:#fff;}
.input.has-rt{padding-right:36px;}
.input.ok{border-color:#059669;background:#f0fdf4;}
.input.er{border-color:#dc2626;background:#fff5f5;}
select.input{cursor:pointer;appearance:none;}
textarea.input{resize:none;line-height:1.6;padding-left:14px;}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:11px;}

/* NIK status */
.nb{font-size:11px;font-weight:600;margin-top:5px;display:none;align-items:center;gap:5px;}
.nb.on{display:flex;}
.spin{width:11px;height:11px;border:2px solid rgba(8,145,178,.2);border-top-color:var(--cyan);border-radius:50%;animation:rot .7s linear infinite;display:inline-block;}
@keyframes rot{to{transform:rotate(360deg);}}

/* KTP zone */
.kzone{
    border:2px dashed rgba(203,213,225,.8);border-radius:14px;
    padding:24px 20px;text-align:center;cursor:pointer;
    background:rgba(255,255,255,.5);margin-bottom:14px;
    transition:all .25s;position:relative;overflow:hidden;
}
.kzone::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(8,145,178,.04) 1px,transparent 1px);background-size:14px 14px;}
.kzone:hover, .kzone.dragging{border-color:var(--cyan);background:rgba(8,145,178,.04);}
.kz-in{position:relative;z-index:1;}
.kz-lbl{font-size:13px;font-weight:600;color:var(--navy);margin:8px 0 3px;}
.kz-sub{font-size:11px;color:#94A3B8;}
.kz-btn{display:inline-block;margin-top:8px;font-size:11px;font-weight:700;color:var(--cyan);text-transform:uppercase;letter-spacing:.5px;}
.ktp-preview{display:none;max-height:120px;border-radius:8px;max-width:100%;margin-top:8px;}
.ocr-ok{display:none;margin-top:8px;background:#DBEAFE;color:#1E40AF;border:1px solid #BFDBFE;border-radius:8px;padding:7px 12px;font-size:11.5px;font-weight:600;}

/* Email group */
.eg{display:flex;border-radius:11px;overflow:hidden;border:1.5px solid rgba(203,213,225,.7);background:rgba(255,255,255,.7);transition:all .25s;}
.eg:focus-within{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(8,145,178,.1);background:#fff;}
.eg-inner{position:relative;flex:1;}
.eg-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);opacity:.55;color:var(--cyan);pointer-events:none;}
.eg .input{border:none;border-radius:0;background:transparent;box-shadow:none;}
.eg .input:focus{box-shadow:none;}
.eg-btn{
    background:linear-gradient(135deg,var(--orange),var(--orange2));
    color:#fff;border:none;padding:0 16px;
    font-size:10.5px;font-weight:800;cursor:pointer;
    font-family:'Poppins',sans-serif;letter-spacing:.5px;
    text-transform:uppercase;white-space:nowrap;flex-shrink:0;transition:filter .15s;
}
.eg-btn:hover{filter:brightness(1.08);}
.eg-btn:disabled{opacity:.6;cursor:not-allowed;}
.email-hint{font-size:10.5px;color:var(--muted);margin-top:5px;display:flex;align-items:center;gap:4px;}
.email-hint svg{color:var(--cyan);opacity:.7;}

/* Info box */
.ibox{background:rgba(255,247,237,.85);border-left:3px solid var(--orange);border-radius:0 10px 10px 0;padding:10px 14px;margin-bottom:12px;}
.ibox-t{font-size:12px;font-weight:600;color:#C2410C;}
.ibox-s{font-size:11px;color:#EA580C;margin-top:2px;}
.vbox{background:rgba(240,253,244,.85);border-left:3px solid #059669;border-radius:0 10px 10px 0;padding:11px 14px;display:flex;align-items:center;gap:11px;}
.vt{font-size:12.5px;font-weight:700;color:#065f46;}
.vs{font-size:11px;color:#059669;margin-top:2px;}

/* OTP */
.otp-l{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#4A6A8A;display:block;text-align:center;margin-bottom:11px;margin-top:14px;}
.orow{display:flex;gap:8px;justify-content:center;margin-bottom:14px;}
.od{width:46px;height:54px;text-align:center;font-size:22px;font-weight:800;border:1.5px solid rgba(203,213,225,.7);border-radius:11px;outline:none;color:var(--navy);font-family:'Poppins',sans-serif;background:rgba(255,255,255,.7);transition:all .2s;}
.od:focus{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(8,145,178,.1);transform:scale(1.05);background:#fff;}
.od.fd{border-color:var(--cyan);background:#EFF6FF;}

/* Divider */
.dv{display:flex;align-items:center;gap:8px;margin:12px 0;}
.dl{flex:1;height:1px;background:linear-gradient(90deg,transparent,#CBD5E1,transparent);}
.dd{width:5px;height:5px;background:var(--cyan);transform:rotate(45deg);opacity:.5;}

/* Checkbox */
.ck{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;background:rgba(255,255,255,.6);border-radius:11px;border:1.5px solid rgba(203,213,225,.7);margin-bottom:18px;transition:border-color .2s;}
.ck:focus-within{border-color:var(--cyan);}
.ck input{width:16px;height:16px;margin-top:2px;flex-shrink:0;accent-color:var(--navy);cursor:pointer;}
.ck span{font-size:12px;color:var(--muted);line-height:1.55;}
.ck a{color:var(--navy2);font-weight:600;text-decoration:none;}
.ck a:hover{color:var(--orange);text-decoration:underline;}

/* Buttons */
.btn-pri{background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;border:none;border-radius:11px;font-weight:700;font-size:12.5px;padding:11px 22px;cursor:pointer;font-family:'Poppins',sans-serif;letter-spacing:.3px;display:inline-flex;align-items:center;gap:7px;transition:all .22s;box-shadow:0 6px 18px rgba(249,115,22,.3);}
.btn-pri:hover{transform:translateY(-2px);box-shadow:0 10px 26px rgba(249,115,22,.45);}
.btn-pri:disabled{opacity:.4;cursor:not-allowed;transform:none;box-shadow:none;}
.btn-out{background:rgba(255,255,255,.7);border:1.5px solid rgba(203,213,225,.8);color:var(--navy);border-radius:11px;font-weight:600;font-size:12px;padding:10px 16px;cursor:pointer;font-family:'Inter',sans-serif;transition:all .22s;display:inline-flex;align-items:center;gap:6px;}
.btn-out:hover{border-color:var(--navy);background:#fff;}
.btn-full{width:100%;background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;border:none;border-radius:12px;font-weight:800;font-size:15px;padding:15px;cursor:pointer;font-family:'Poppins',sans-serif;letter-spacing:.4px;display:flex;align-items:center;justify-content:center;gap:10px;transition:all .25s;box-shadow:0 8px 24px rgba(249,115,22,.32);position:relative;overflow:hidden;}
.btn-full::before{content:'';position:absolute;inset:0;left:-100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.25),transparent);transition:left .7s;}
.btn-full:hover{transform:translateY(-2px);box-shadow:0 14px 34px rgba(249,115,22,.45);}
.btn-full:hover::before{left:100%;}
.btn-verify{width:100%;background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;border:none;border-radius:11px;font-weight:700;font-size:13px;padding:12px;cursor:pointer;font-family:'Poppins',sans-serif;transition:all .22s;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 6px 18px rgba(30,58,95,.22);}
.btn-verify:hover{transform:translateY(-1px);box-shadow:0 10px 24px rgba(30,58,95,.32);}
.brow{display:flex;justify-content:space-between;align-items:center;margin-top:18px;}
.brow-note{font-size:11.5px;color:var(--muted);}
.brow-note a{color:var(--navy2);font-weight:600;text-decoration:none;}
.brow-note a:hover{color:var(--orange);}

/* Panel transitions */
.panel{display:none;}
.panel.on{display:block;animation:pIn .45s cubic-bezier(.16,1,.3,1) both;}
@keyframes pIn{from{opacity:0;transform:translateX(18px);}to{opacity:1;transform:translateX(0);}}

/* Alert */
.alert{display:flex;align-items:center;gap:10px;border-radius:11px;padding:11px 14px;font-size:12.5px;margin-bottom:16px;border:1px solid;}
.alert-err{background:#FEF2F2;color:#991B1B;border-color:#FECACA;}
.alert svg{flex-shrink:0;}

/* Stat trio for step 1 footer */
.stat-trio{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:14px;}
.stat-card{background:linear-gradient(135deg,var(--navy) 0%,#26466F 100%);border-radius:10px;padding:11px;text-align:center;position:relative;overflow:hidden;}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:var(--cyan);}
.stat-card.o::before{background:var(--orange);}
.stat-card.cg::before{background:linear-gradient(90deg,var(--cyan),var(--orange));}
.stat-card-num{font-family:'Poppins',sans-serif;font-size:19px;font-weight:800;color:#fff;}
.stat-card-lbl{font-size:9px;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.8px;margin-top:2px;}

/* RESPONSIVE */
@media (max-width:1024px){
    .shell{grid-template-columns:1fr;}
    .hero{padding:32px 28px 20px;}
    .form-wrap{padding:20px 24px 40px;}
    .headline{font-size:42px;}
    .hero-mid{margin-top:0;}
    .lead{margin-bottom:22px;}
    .step-list{max-width:100%;}
    .kpi-row{margin-top:18px;padding-top:14px;}
}
@media (max-width:640px){
    .hero,.form-wrap{padding:20px 16px;}
    .form-card{padding:24px 20px;}
    .headline{font-size:34px;letter-spacing:-1px;}
    .lead{font-size:13.5px;}
    .row2{grid-template-columns:1fr;}
    .od{width:38px;height:46px;font-size:18px;}
    .orow{gap:5px;}
    .fc-title{font-size:21px;}
    .step{padding:11px 12px;}
    .step-num{width:28px;height:28px;font-size:11px;}
    .step-lbl{font-size:12.5px;}
    .step-desc{font-size:10.5px;}
}

/* Language toggle (ID ↔ EN) — body pakai 'lang-mode-en' supaya tidak
   collision dengan rule .lang-en{display:none}. */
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
                <span class="lang-id">Pendaftaran Pelamar</span><span class="lang-en">Applicant Registration</span>
            </div>
            <h1 class="headline">
                <span class="lang-id">Bergabung<br>Bersama <span class="acc">Kami</span></span>
                <span class="lang-en">Join<br>Our <span class="acc">Team</span></span>
            </h1>
            <p class="lead">
                <span class="lang-id">Daftarkan diri dan temukan peluang karir terbaik di Bonecom Tricom Group. Proses pendaftaran terpandu, OCR KTP otomatis, dan verifikasi email sekali klik.</span>
                <span class="lang-en">Register and discover the best career opportunities at Bonecom Tricom Group. Guided sign-up, automatic ID OCR, and one-click email verification.</span>
            </p>

            <div class="step-list">
                <div class="step active" id="p1">
                    <div class="step-num">01</div>
                    <div class="step-body">
                        <div class="step-lbl"><span class="lang-id">Upload KTP</span><span class="lang-en">Upload ID</span></div>
                        <div class="step-desc"><span class="lang-id">Scan &amp; OCR otomatis</span><span class="lang-en">Auto scan &amp; OCR</span></div>
                    </div>
                    <svg class="step-tick" width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" fill="currentColor" opacity=".15"/><path d="M4.5 7l2 2 3-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="step" id="p2">
                    <div class="step-num">02</div>
                    <div class="step-body">
                        <div class="step-lbl"><span class="lang-id">Data Pribadi</span><span class="lang-en">Personal Info</span></div>
                        <div class="step-desc"><span class="lang-id">Lengkapi profil Anda</span><span class="lang-en">Complete your profile</span></div>
                    </div>
                    <svg class="step-tick" width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" fill="currentColor" opacity=".15"/><path d="M4.5 7l2 2 3-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="step" id="p3">
                    <div class="step-num">03</div>
                    <div class="step-body">
                        <div class="step-lbl"><span class="lang-id">Verifikasi Email</span><span class="lang-en">Email Verification</span></div>
                        <div class="step-desc"><span class="lang-id">Konfirmasi via OTP</span><span class="lang-en">Confirm via OTP</span></div>
                    </div>
                    <svg class="step-tick" width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" fill="currentColor" opacity=".15"/><path d="M4.5 7l2 2 3-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="step" id="p4">
                    <div class="step-num">04</div>
                    <div class="step-body">
                        <div class="step-lbl"><span class="lang-id">Buat Password</span><span class="lang-en">Create Password</span></div>
                        <div class="step-desc"><span class="lang-id">Keamanan akun Anda</span><span class="lang-en">Secure your account</span></div>
                    </div>
                    <svg class="step-tick" width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" fill="currentColor" opacity=".15"/><path d="M4.5 7l2 2 3-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>

            <div class="kpi-row">
                <div class="kpi-item">
                    <div class="kpi-num">{{ \App\Models\Company::count() }}</div>
                    <div class="kpi-lbl"><span class="lang-id">Perusahaan</span><span class="lang-en">Companies</span></div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-num">{{ \App\Models\Application::count() }}<em>+</em></div>
                    <div class="kpi-lbl"><span class="lang-id">Pelamar</span><span class="lang-en">Applicants</span></div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-num">{{ \App\Models\JobPosition::where('status','open')->count() }}</div>
                    <div class="kpi-lbl"><span class="lang-id">Lowongan</span><span class="lang-en">Jobs</span></div>
                </div>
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

            @if($errors->any())
            <div class="alert alert-err">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M8 5v4M8 10.5v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <div class="progress">
                <div class="prog-seg active" id="ps1"></div>
                <div class="prog-seg" id="ps2"></div>
                <div class="prog-seg" id="ps3"></div>
                <div class="prog-seg" id="ps4"></div>
            </div>

            <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data" id="regForm">
                @csrf

                {{-- ─── STEP 1: KTP ─── --}}
                <div class="panel on" id="s1">
                    <div class="fc-head">
                        <div>
                            <div class="fc-step">Step 01 / 04</div>
                            <div class="fc-title"><span class="lang-id">Upload KTP</span><span class="lang-en">Upload ID Card</span></div>
                            <div class="fc-sub"><span class="lang-id">OCR akan mengisi data otomatis</span><span class="lang-en">OCR will fill data automatically</span></div>
                        </div>
                        <a href="{{ route('login') }}" class="login-link"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span> <svg width="10" height="10" viewBox="0 0 12 12" fill="none"><path d="M5 3l4 3-4 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></a>
                    </div>

                    <div class="kzone" id="ktpZone" onclick="document.getElementById('ktpInput').click()">
                        <div class="kz-in">
                            <div id="ktp-ph">
                                <svg width="46" height="36" viewBox="0 0 46 36" fill="none"><rect x="2" y="2" width="42" height="32" rx="5" stroke="#CBD5E1" stroke-width="1.5"/><circle cx="14" cy="18" r="6" stroke="#0891B2" stroke-width="1.5" opacity=".6"/><circle cx="14" cy="18" r="2.5" fill="#0891B2" opacity=".2"/><path d="M24 12h17M24 18h13M24 24h9" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <div class="kz-lbl">Klik atau drag foto KTP di sini</div>
                                <div class="kz-sub">JPG, PNG · Maks 1MB</div>
                                <span class="kz-btn">+ Pilih File</span>
                            </div>
                            <img id="ktp-prev" class="ktp-preview" src="" alt="">
                            <div id="ocr-load" style="display:none;margin-top:8px;font-size:12px;color:var(--muted);"><span class="spin"></span> Membaca KTP...</div>
                            <div id="ocr-ok" class="ocr-ok">✓ Data KTP berhasil dibaca otomatis!</div>
                            <div id="ocr-err" style="display:none;margin-top:8px;padding:8px 12px;background:#FEF3C7;border:1px solid #FDE68A;border-radius:8px;font-size:12px;color:#92400E;line-height:1.4;">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                <span id="ocr-err-msg">OCR tidak bisa membaca KTP. Silakan isi data manual di bawah.</span>
                            </div>
                        </div>
                    </div>
                    <input type="file" id="ktpInput" name="ktp_image" accept="image/*" style="display:none;">

                    <div class="field">
                        <div class="field-row">
                            <label>NIK (16 Digit) <span class="req">*</span><span id="nsp" style="display:none;margin-left:4px;"><span class="spin"></span></span></label>
                            <span class="hint">Nomor Induk Kependudukan</span>
                        </div>
                        <div class="input-wrap">
                            <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="1" y="3" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.4"/><circle cx="5.5" cy="8" r="2" stroke="currentColor" stroke-width="1.4"/><path d="M9 6h4M9 9h3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                            <input class="input" type="text" name="nik" id="nik" placeholder="Masukkan 16 digit NIK" autocomplete="off" maxlength="16" value="{{ old('nik') }}" required>
                        </div>
                        <div class="nb" id="nok" style="color:#059669;"><svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" fill="#059669"/><path d="M4.5 7l2 2 3-3" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>NIK valid</div>
                        <div class="nb" id="ner" style="color:#dc2626;"><svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" fill="#dc2626"/><path d="M5 5l4 4M9 5l-4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg><span id="nerm"></span></div>
                    </div>

                    <div class="field">
                        <div class="field-row"><label>Nama Lengkap <span class="req">*</span></label><span class="hint">Sesuai KTP</span></div>
                        <div class="input-wrap">
                            <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="5.5" r="2.5" stroke="currentColor" stroke-width="1.4"/><path d="M3 13.5c0-2.8 2.2-5 5-5s5 2.2 5 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                            <input class="input" type="text" name="name" id="fname" placeholder="Nama sesuai KTP" autocomplete="off" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <div class="stat-trio">
                        <div class="stat-card"><div class="stat-card-num">{{ \App\Models\Company::count() }}</div><div class="stat-card-lbl">Perusahaan</div></div>
                        <div class="stat-card o"><div class="stat-card-num">{{ \App\Models\Application::count() }}</div><div class="stat-card-lbl">Pelamar</div></div>
                        <div class="stat-card cg"><div class="stat-card-num">{{ \App\Models\JobPosition::where('status','open')->count() }}</div><div class="stat-card-lbl">Lowongan</div></div>
                    </div>

                    <div class="brow">
                        <span class="brow-note">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
                        <button type="button" class="btn-pri" onclick="goStep(2)">Lanjut <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    </div>
                </div>

                {{-- ─── STEP 2: DATA PRIBADI ─── --}}
                <div class="panel" id="s2">
                    <div class="fc-head">
                        <div>
                            <div class="fc-step">Step 02 / 04</div>
                            <div class="fc-title"><span class="lang-id">Data Pribadi</span><span class="lang-en">Personal Information</span></div>
                            <div class="fc-sub"><span class="lang-id">Lengkapi informasi sesuai KTP</span><span class="lang-en">Fill in details matching your ID</span></div>
                        </div>
                        <a href="{{ route('login') }}" class="login-link"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span> <svg width="10" height="10" viewBox="0 0 12 12" fill="none"><path d="M5 3l4 3-4 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></a>
                    </div>
                    <div class="row2">
                        <div class="field">
                            <div class="field-row"><label>Tempat Lahir</label></div>
                            <div class="input-wrap">
                                <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 2C5.8 2 4 3.8 4 6c0 3.5 4 8 4 8s4-4.5 4-8c0-2.2-1.8-4-4-4z" stroke="currentColor" stroke-width="1.4"/><circle cx="8" cy="6" r="1.5" fill="currentColor" opacity=".4"/></svg>
                                <input class="input" type="text" name="birth_place" id="bplace" placeholder="Kota" value="{{ old('birth_place') }}">
                            </div>
                        </div>
                        <div class="field">
                            <div class="field-row"><label>Tanggal Lahir</label></div>
                            <div class="input-wrap">
                                <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="2" y="3" width="12" height="11" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M2 7h12" stroke="currentColor" stroke-width="1"/><path d="M5 2v2M11 2v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                                <input class="input" type="date" name="birth_date" id="bdate" value="{{ old('birth_date') }}">
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <div class="field-row"><label>Alamat</label><span class="hint">Sesuai KTP</span></div>
                        <textarea class="input" name="address" id="addr" rows="2" placeholder="Alamat sesuai KTP">{{ old('address') }}</textarea>
                    </div>
                    <div class="row2">
                        <div class="field">
                            <div class="field-row"><label>Jenis Kelamin</label></div>
                            <div class="input-wrap">
                                <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="6" r="3" stroke="currentColor" stroke-width="1.4"/><path d="M8 9v5M5.5 12h5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                                <select class="input has-rt" name="gender">
                                    <option value="">Pilih</option>
                                    <option value="male" @selected(old('gender')=='male')>Laki-laki</option>
                                    <option value="female" @selected(old('gender')=='female')>Perempuan</option>
                                </select>
                                <svg class="input-rt" width="12" height="12" viewBox="0 0 14 14" fill="none"><path d="M3 5l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </div>
                        <div class="field">
                            <div class="field-row"><label>No. Telepon</label></div>
                            <div class="input-wrap">
                                <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="4" y="1" width="8" height="14" rx="2" stroke="currentColor" stroke-width="1.4"/><circle cx="8" cy="12" r=".8" fill="currentColor" opacity=".5"/></svg>
                                <input class="input" type="tel" name="phone" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                            </div>
                        </div>
                    </div>
                    <div class="brow">
                        <button type="button" class="btn-out" onclick="goStep(1)"><svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4L3 7l3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Kembali</button>
                        <button type="button" class="btn-pri" onclick="goStep(3)">Lanjut <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    </div>
                </div>

                {{-- ─── STEP 3: EMAIL OTP ─── --}}
                <div class="panel" id="s3">
                    <div class="fc-head">
                        <div>
                            <div class="fc-step">Step 03 / 04</div>
                            <div class="fc-title"><span class="lang-id">Verifikasi Email</span><span class="lang-en">Email Verification</span></div>
                            <div class="fc-sub"><span class="lang-id">Konfirmasi identitas dengan OTP</span><span class="lang-en">Confirm identity via OTP</span></div>
                        </div>
                        <a href="{{ route('login') }}" class="login-link"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span> <svg width="10" height="10" viewBox="0 0 12 12" fill="none"><path d="M5 3l4 3-4 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></a>
                    </div>
                    <div class="field">
                        <div class="field-row"><label>Email <span class="req">*</span></label><span class="hint">Untuk kode OTP</span></div>
                        <div class="eg">
                            <div class="eg-inner">
                                <svg class="eg-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="1" y="3.5" width="14" height="9" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M1 6l7 4.5L15 6" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                                <input class="input" style="padding-left:36px;" type="email" name="email" id="einp" placeholder="email@contoh.com" value="{{ old('email') }}">
                            </div>
                            <button type="button" class="eg-btn" id="btn-otp" onclick="sendOTP()">Kirim OTP</button>
                        </div>
                        <div class="email-hint">
                            <svg width="11" height="11" viewBox="0 0 12 12" fill="none"><circle cx="6" cy="6" r="5" stroke="currentColor" stroke-width="1"/><path d="M6 4v3M6 8.5v.5" stroke="currentColor" stroke-width="1" stroke-linecap="round"/></svg>
                            Kode 6 digit dikirim ke email ini
                        </div>
                    </div>
                    <div id="oa" style="display:none;">
                        <div class="ibox">
                            <div class="ibox-t">OTP dikirim ke: <strong id="es"></strong></div>
                            <div class="ibox-s">Masukkan 6 digit kode. Berlaku 10 menit.</div>
                        </div>
                        <div class="otp-l">Masukkan Kode OTP</div>
                        <div class="orow">
                            <input class="od" type="text" maxlength="1" oninput="otpInput(this,0)">
                            <input class="od" type="text" maxlength="1" oninput="otpInput(this,1)">
                            <input class="od" type="text" maxlength="1" oninput="otpInput(this,2)">
                            <input class="od" type="text" maxlength="1" oninput="otpInput(this,3)">
                            <input class="od" type="text" maxlength="1" oninput="otpInput(this,4)">
                            <input class="od" type="text" maxlength="1" oninput="otpInput(this,5)">
                        </div>
                        <button type="button" class="btn-verify" id="btn-verify" onclick="verifyOTP()">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 1.5L2.5 4v5C2.5 12 5 14 8 14.5c3-.5 5.5-2.5 5.5-5.5V4L8 1.5z" stroke="#fff" stroke-width="1.4"/><path d="M5.5 8.5l2 2L11 6" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            VERIFIKASI OTP
                        </button>
                        <div style="text-align:center;margin-top:8px;">
                            <button type="button" onclick="sendOTP(true)" style="background:none;border:none;font-size:11.5px;color:var(--muted);cursor:pointer;font-family:'Inter',sans-serif;text-decoration:underline;">Kirim ulang kode</button>
                        </div>
                    </div>
                    <div id="vb" style="display:none;" class="vbox">
                        <div style="width:30px;height:30px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M5.5 8.5l2 2L11.5 6" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div><div class="vt">Email Terverifikasi!</div><div class="vs" id="ve"></div></div>
                    </div>
                    <div class="dv"><div class="dl"></div><div class="dd"></div><div class="dl"></div></div>
                    <div class="brow">
                        <button type="button" class="btn-out" onclick="goStep(2)"><svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4L3 7l3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Kembali</button>
                        <button type="button" class="btn-pri" id="btn-next3" onclick="goStep(4)" disabled>Lanjut <svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    </div>
                </div>

                {{-- ─── STEP 4: PASSWORD ─── --}}
                <div class="panel" id="s4">
                    <div class="fc-head">
                        <div>
                            <div class="fc-step">Step 04 / 04</div>
                            <div class="fc-title"><span class="lang-id">Keamanan Akun</span><span class="lang-en">Account Security</span></div>
                            <div class="fc-sub"><span class="lang-id">Buat password yang kuat</span><span class="lang-en">Create a strong password</span></div>
                        </div>
                        <a href="{{ route('login') }}" class="login-link"><span class="lang-id">Masuk</span><span class="lang-en">Sign In</span> <svg width="10" height="10" viewBox="0 0 12 12" fill="none"><path d="M5 3l4 3-4 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></a>
                    </div>
                    <div class="field">
                        <div class="field-row"><label>Password <span class="req">*</span></label><span class="hint">Min. 8 karakter</span></div>
                        <div class="input-wrap">
                            <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="3" y="7" width="10" height="8" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><circle cx="8" cy="11" r="1" fill="currentColor"/></svg>
                            <input class="input has-rt" type="password" name="password" id="reg-pw" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                            <button type="button" class="pw-toggle" onclick="regTogglePw('reg-pw','reg-pw-eye')" aria-label="Tampilkan/sembunyikan password">
                                <svg id="reg-pw-eye" width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" stroke="currentColor" stroke-width="1.6"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="field">
                        <div class="field-row"><label>Konfirmasi Password</label></div>
                        <div class="input-wrap">
                            <svg class="input-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="3" y="7" width="10" height="8" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M6.5 11.5l1.5 1.5 3-3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <input class="input has-rt" type="password" name="password_confirmation" id="reg-pwc" placeholder="Ulangi password" required autocomplete="new-password">
                            <button type="button" class="pw-toggle" onclick="regTogglePw('reg-pwc','reg-pwc-eye')" aria-label="Tampilkan/sembunyikan password">
                                <svg id="reg-pwc-eye" width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" stroke="currentColor" stroke-width="1.6"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="ck">
                        <input type="checkbox" id="agree" required>
                        <span>Saya menyetujui <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a></span>
                    </div>
                    <button type="submit" class="btn-full">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8l4 4 6-6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        DAFTAR SEKARANG
                    </button>
                    <div class="brow" style="margin-top:14px;">
                        <button type="button" class="btn-out" onclick="goStep(3)"><svg width="11" height="11" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4L3 7l3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Kembali</button>
                        <span class="brow-note">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
                    </div>
                </div>

            </form>
        </div>
    </section>

</div>

<script>
// ── Password show/hide toggle untuk Step 04 (account security) ──
function regTogglePw(inputId, eyeId) {
    const i = document.getElementById(inputId);
    const e = document.getElementById(eyeId);
    if (!i || !e) return;
    const showing = i.type === 'text';
    i.type = showing ? 'password' : 'text';
    e.innerHTML = showing
        ? '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>'
        : '<path d="M3 3l18 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M10.6 6.1A11 11 0 0 1 12 6c6.5 0 10 6 10 6a18 18 0 0 1-3.2 4M6.6 6.6A18.6 18.6 0 0 0 2 12s3.5 6 10 6c1.6 0 3-.3 4.3-.9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.6"/>';
}

// ── Language toggle (ID ↔ EN) — share key 'bonecom_lang' dengan landing/login ──
(function() {
  const inputs = document.querySelectorAll('[data-ph-id]');
  const setLang = (lang) => {
    document.body.classList.toggle('lang-mode-en', lang === 'en');
    document.documentElement.lang = lang;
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

const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let cur = 1, nikValid = false, otpVerified = false;

function goStep(n) {
    if (n === 2) {
        if (!document.getElementById('nik').value || !document.getElementById('fname').value) {
            alert('NIK dan Nama Lengkap wajib diisi!'); return;
        }
        if (!nikValid) { alert('NIK tidak valid. Periksa kembali.'); return; }
    }
    if (n === 4 && !otpVerified) {
        alert('Email belum diverifikasi! Lakukan verifikasi OTP terlebih dahulu.'); return;
    }
    document.getElementById('s' + cur).classList.remove('on');
    cur = n;
    const el = document.getElementById('s' + n);
    el.style.animation = 'none'; el.offsetHeight;
    el.style.animation = 'pIn .45s cubic-bezier(.16,1,.3,1) both';
    el.classList.add('on');
    [1,2,3,4].forEach(i => {
        const pi = document.getElementById('p' + i), ps = document.getElementById('ps' + i);
        pi.classList.remove('active','done'); ps.classList.remove('active','done');
        if (i < n) { pi.classList.add('done'); ps.classList.add('done'); }
        else if (i === n) { pi.classList.add('active'); ps.classList.add('active'); }
    });
}

// NIK real-time validation
let nikTimer;
document.getElementById('nik').addEventListener('input', function() {
    const nik = this.value.replace(/\D/g,''); this.value = nik;
    nikValid = false;
    document.getElementById('nok').classList.remove('on');
    document.getElementById('ner').classList.remove('on');
    this.classList.remove('ok','er');
    if (nik.length < 16) return;
    clearTimeout(nikTimer);
    document.getElementById('nsp').style.display = 'inline';
    nikTimer = setTimeout(() => {
        document.getElementById('nsp').style.display = 'none';
        fetch('{{ route("register.validate-nik") }}', {
            method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({nik})
        }).then(r => r.json()).then(d => {
            if (d.valid) { nikValid = true; this.classList.add('ok'); document.getElementById('nok').classList.add('on'); }
            else { nikValid = false; this.classList.add('er'); document.getElementById('nerm').textContent = d.message; document.getElementById('ner').classList.add('on'); }
        }).catch(() => { document.getElementById('nsp').style.display = 'none'; });
    }, 600);
});

// KTP Upload & OCR
document.getElementById('ktpInput').addEventListener('change', function() {
    const file = this.files[0]; if (!file) return;
    if (file.size > 1 * 1024 * 1024) {
        alert('Ukuran file KTP maksimal 1MB. File Anda: ' + (file.size/1024/1024).toFixed(2) + 'MB');
        this.value = ''; return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('ktp-ph').style.display = 'none';
        document.getElementById('ktp-prev').src = e.target.result;
        document.getElementById('ktp-prev').style.display = 'block';
    };
    reader.readAsDataURL(file);
    const fd = new FormData(); fd.append('ktp_image', file); fd.append('_token', CSRF);
    document.getElementById('ocr-load').style.display = 'block';
    document.getElementById('ocr-ok').style.display  = 'none';
    document.getElementById('ocr-err').style.display = 'none';
    fetch('/ocr/process', {method:'POST', body:fd}).then(r => r.json()).then(d => {
        document.getElementById('ocr-load').style.display = 'none';
        // OCR sukses → success flag true ATAU minimal NIK terbaca
        if (d.success === true || (d.success === undefined && d.nik)) {
            document.getElementById('nik').value    = d.nik || '';
            document.getElementById('fname').value  = d.name || '';
            document.getElementById('bplace').value = d.birth_place || '';
            document.getElementById('bdate').value  = d.birth_date || '';
            document.getElementById('addr').value   = d.address || '';
            document.getElementById('ocr-ok').style.display = 'block';
            document.getElementById('nik').dispatchEvent(new Event('input'));
        } else {
            // OCR gagal → tampilkan pesan, jangan auto-fill apa-apa
            const msg = d.error || 'OCR tidak bisa membaca KTP. Silakan isi data manual di bawah.';
            document.getElementById('ocr-err-msg').textContent = msg;
            document.getElementById('ocr-err').style.display = 'block';
        }
    }).catch(err => {
        document.getElementById('ocr-load').style.display = 'none';
        document.getElementById('ocr-err-msg').textContent = 'Gagal hubungi server OCR. Isi data manual di bawah.';
        document.getElementById('ocr-err').style.display = 'block';
    });
});

// Drag & drop
const kz = document.getElementById('ktpZone');
kz.addEventListener('dragover', e => { e.preventDefault(); kz.classList.add('dragging'); });
kz.addEventListener('dragleave', () => kz.classList.remove('dragging'));
kz.addEventListener('drop', e => {
    e.preventDefault(); kz.classList.remove('dragging');
    const f = e.dataTransfer.files[0];
    if (f) {
        const dt = new DataTransfer(); dt.items.add(f);
        document.getElementById('ktpInput').files = dt.files;
        document.getElementById('ktpInput').dispatchEvent(new Event('change'));
    }
});

// OTP
function sendOTP(resend = false) {
    const email = document.getElementById('einp').value;
    if (!email || !email.includes('@')) { alert('Masukkan email yang valid!'); return; }
    const btn = document.getElementById('btn-otp');
    btn.disabled = true; btn.textContent = 'Mengirim...';
    fetch('{{ route("register.send-otp") }}', {
        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({email, name: document.getElementById('fname').value})
    }).then(r => r.json()).then(d => {
        btn.disabled = false; btn.textContent = 'Kirim OTP';
        if (d.success) {
            document.getElementById('es').textContent = email;
            document.getElementById('oa').style.display = 'block';
            document.getElementById('vb').style.display = 'none';
            document.querySelectorAll('.od').forEach(x => { x.value = ''; x.classList.remove('fd'); });
            setTimeout(() => document.querySelectorAll('.od')[0].focus(), 50);
        } else { alert(d.message); }
    }).catch(() => { btn.disabled = false; btn.textContent = 'Kirim OTP'; });
}

function otpInput(el, i) {
    el.value = el.value.replace(/\D/g,'').slice(-1);
    if (el.value) {
        el.classList.add('fd');
        const a = document.querySelectorAll('.od');
        if (i < 5) a[i+1].focus();
    } else el.classList.remove('fd');
}

document.querySelectorAll('.od').forEach((el, i, all) => {
    el.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && i > 0) all[i-1].focus();
    });
    el.addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g,'');
        all.forEach((inp, idx) => { if (text[idx]) { inp.value = text[idx]; inp.classList.add('fd'); } });
        all[Math.min(text.length, all.length-1)].focus();
    });
});

function verifyOTP() {
    const otp = Array.from(document.querySelectorAll('.od')).map(x => x.value).join('');
    const email = document.getElementById('einp').value;
    if (otp.length < 6) { alert('Masukkan 6 digit kode OTP!'); return; }
    const btn = document.getElementById('btn-verify');
    btn.disabled = true; btn.innerHTML = '<span class="spin"></span> Memverifikasi...';
    fetch('{{ route("register.verify-otp") }}', {
        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({email, otp})
    }).then(r => r.json()).then(d => {
        btn.disabled = false;
        btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 1.5L2.5 4v5C2.5 12 5 14 8 14.5c3-.5 5.5-2.5 5.5-5.5V4L8 1.5z" stroke="#fff" stroke-width="1.4"/><path d="M5.5 8.5l2 2L11 6" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> VERIFIKASI OTP';
        if (d.success) {
            otpVerified = true;
            document.getElementById('oa').style.display = 'none';
            document.getElementById('ve').textContent = email;
            document.getElementById('vb').style.display = 'flex';
            document.getElementById('einp').readOnly = true;
            document.getElementById('btn-next3').disabled = false;
        } else {
            alert(d.message);
            document.querySelectorAll('.od').forEach(x => { x.value = ''; x.classList.remove('fd'); });
            document.querySelectorAll('.od')[0].focus();
        }
    }).catch(() => { btn.disabled = false; });
}
</script>
</body>
</html>
