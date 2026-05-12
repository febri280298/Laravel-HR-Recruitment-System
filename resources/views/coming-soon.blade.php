<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Segera Hadir — RecruitSys</title>
<meta name="description" content="RecruitSys segera hadir — sistem rekrutmen digital Bonecom Tricom Group.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --navy:#1E3A5F;--navy2:#2563EB;--orange:#F97316;--orange2:#FB923C;
    --cyan:#0891B2;--light:#F0F7FF;--ink:#1E3A5F;--muted:#5A7A9B;
}
*{margin:0;padding:0;box-sizing:border-box;}
html,body{height:100%;}
body{
    font-family:'Inter',system-ui,sans-serif;color:var(--ink);
    background:linear-gradient(160deg,#0F172A 0%,#1E3A5F 45%,#0891B2 100%);
    min-height:100vh;overflow-x:hidden;position:relative;
    display:flex;align-items:center;justify-content:center;padding:24px;
}

/* ── Background orbs ── */
.bg-orb{position:fixed;border-radius:50%;filter:blur(100px);pointer-events:none;z-index:0;}
.bg-orb-1{width:560px;height:560px;background:rgba(8,145,178,.25);top:-180px;right:-120px;}
.bg-orb-2{width:480px;height:480px;background:rgba(249,115,22,.18);bottom:-150px;left:-100px;}
.bg-orb-3{width:380px;height:380px;background:rgba(37,99,235,.15);top:45%;left:48%;transform:translate(-50%,-50%);}

/* ── Floating particles ── */
.particle{position:absolute;border-radius:50%;animation:float linear infinite;pointer-events:none;z-index:1;}
@keyframes float{
    0%{transform:translateY(110vh) rotate(0deg);opacity:0;}
    10%{opacity:1;}90%{opacity:.5;}
    100%{transform:translateY(-80px) rotate(360deg);opacity:0;}
}

/* ── Grid pattern subtle ── */
.bg-grid{
    position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.3;
    background-image:linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);
    background-size:48px 48px;
}

/* ── Main container ── */
.container{
    position:relative;z-index:10;max-width:920px;width:100%;
    background:rgba(255,255,255,.06);
    backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:28px;
    padding:48px 40px;
    box-shadow:0 32px 80px rgba(0,0,0,.4);
    text-align:center;
    animation:slideUp .8s cubic-bezier(.16,1,.3,1) both;
}
@keyframes slideUp{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}

/* ── Brand ── */
.brand{
    display:inline-flex;align-items:center;gap:14px;margin-bottom:32px;
    padding:8px 18px 8px 8px;background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);border-radius:60px;
}
.brand-mark{width:42px;height:42px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;}
.brand-mark img{width:30px;height:auto;object-fit:contain;}
.brand-mark.fallback{background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;font-family:'Poppins';font-weight:900;font-size:16px;}
.brand-txt{text-align:left;}
.brand-name{font-family:'Poppins',sans-serif;font-weight:800;font-size:18px;color:#fff;letter-spacing:.5px;}
.brand-name span{color:#67E8F9;}
.brand-sub{font-size:10.5px;color:rgba(255,255,255,.5);letter-spacing:1.2px;text-transform:uppercase;margin-top:2px;}

/* ── Eyebrow chip ── */
.eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(249,115,22,.18);border:1px solid rgba(249,115,22,.35);
    color:#FED7AA;font-size:11px;font-weight:800;letter-spacing:1.5px;
    padding:7px 16px;border-radius:30px;text-transform:uppercase;margin-bottom:24px;
}
.eyebrow-dot{width:7px;height:7px;border-radius:50%;background:#FB923C;animation:pulse 2s infinite;box-shadow:0 0 12px #FB923C;}
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.3;}}

/* ── Headline ── */
.headline{
    font-family:'Poppins',sans-serif;font-weight:900;
    font-size:clamp(40px,7vw,72px);line-height:1;letter-spacing:-2px;
    color:#fff;margin-bottom:18px;
}
.headline .acc{
    background:linear-gradient(135deg,#FB923C,#F97316,#FBBF24);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.tagline{
    font-size:clamp(15px,2vw,18px);color:rgba(255,255,255,.7);
    max-width:560px;margin:0 auto 40px;line-height:1.7;
}

/* ── Countdown grid ── */
.countdown{
    display:grid;grid-template-columns:repeat(4,1fr);gap:14px;
    max-width:680px;margin:0 auto 36px;
}
.count-box{
    background:rgba(255,255,255,.08);backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.12);border-radius:18px;
    padding:24px 12px 18px;position:relative;overflow:hidden;
}
.count-box::before{
    content:'';position:absolute;top:0;left:0;right:0;height:3px;
    background:linear-gradient(90deg,#F97316,#FBBF24,#67E8F9);
}
.count-num{
    font-family:'Poppins',sans-serif;font-weight:900;
    font-size:clamp(40px,6vw,64px);line-height:1;color:#fff;
    font-variant-numeric:tabular-nums;letter-spacing:-2px;
    text-shadow:0 4px 24px rgba(0,0,0,.3);
}
.count-lbl{
    font-size:10.5px;font-weight:700;color:rgba(255,255,255,.6);
    text-transform:uppercase;letter-spacing:1.8px;margin-top:10px;
}

/* ── Release date display ── */
.release-info{
    display:inline-flex;align-items:center;gap:10px;
    background:rgba(8,145,178,.18);border:1px solid rgba(103,232,249,.35);
    border-radius:14px;padding:12px 20px;color:#A5F3FC;
    font-size:13.5px;font-weight:600;margin-bottom:32px;
}
.release-info svg{flex-shrink:0;}

/* ── Features preview ── */
.features{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:14px;max-width:680px;margin:0 auto 32px;
}
.feat{
    background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
    border-radius:14px;padding:16px 12px;
}
.feat-icon{font-size:24px;margin-bottom:6px;}
.feat-title{font-size:13px;font-weight:700;color:#fff;margin-bottom:3px;}
.feat-sub{font-size:11px;color:rgba(255,255,255,.55);line-height:1.4;}

/* ── Footer ── */
.footer{
    display:flex;align-items:center;justify-content:space-between;gap:14px;
    padding-top:24px;border-top:1px solid rgba(255,255,255,.08);
    flex-wrap:wrap;font-size:12px;color:rgba(255,255,255,.45);
}
.footer-right{display:flex;align-items:center;gap:6px;}
.footer-dot{width:6px;height:6px;border-radius:50%;background:#10B981;box-shadow:0 0 8px #10B981;animation:pulse 2s infinite;}

/* ── Admin login link (subtle) ── */
.admin-link{
    position:absolute;top:24px;right:24px;z-index:20;
    background:rgba(255,255,255,.08);backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.12);border-radius:30px;
    padding:9px 18px;color:rgba(255,255,255,.7);
    font-size:12.5px;font-weight:600;text-decoration:none;
    display:inline-flex;align-items:center;gap:7px;
    transition:all .2s;
}
.admin-link:hover{background:rgba(255,255,255,.14);color:#fff;border-color:rgba(255,255,255,.2);}

/* ── Responsive ── */
@media (max-width:640px){
    .container{padding:32px 22px;}
    .countdown{grid-template-columns:repeat(2,1fr);gap:10px;}
    .count-box{padding:18px 10px 14px;}
    .features{grid-template-columns:repeat(2,1fr);}
    .admin-link{top:14px;right:14px;padding:7px 14px;font-size:11.5px;}
    .footer{flex-direction:column;gap:8px;text-align:center;}
}
</style>
</head>
<body>

<!-- Background decorations -->
<div class="bg-grid" aria-hidden="true"></div>
<div class="bg-orb bg-orb-1" aria-hidden="true"></div>
<div class="bg-orb bg-orb-2" aria-hidden="true"></div>
<div class="bg-orb bg-orb-3" aria-hidden="true"></div>
<div class="particle" style="width:4px;height:4px;background:rgba(249,115,22,.45);left:14%;animation-duration:14s;animation-delay:0s;"></div>
<div class="particle" style="width:3px;height:3px;background:rgba(103,232,249,.5);left:36%;animation-duration:16s;animation-delay:3s;"></div>
<div class="particle" style="width:5px;height:5px;background:rgba(251,191,36,.35);left:58%;animation-duration:13s;animation-delay:1.5s;"></div>
<div class="particle" style="width:3px;height:3px;background:rgba(103,232,249,.55);left:78%;animation-duration:15s;animation-delay:5s;"></div>
<div class="particle" style="width:2px;height:2px;background:rgba(255,255,255,.5);left:90%;animation-duration:12s;animation-delay:2s;"></div>

<!-- Admin login link (subtle, top-right) -->
<a href="{{ route('login') }}" class="admin-link" title="Admin & HRD login">
    <svg width="13" height="13" viewBox="0 0 16 16" fill="none">
        <rect x="3" y="7" width="10" height="8" rx="2" stroke="currentColor" stroke-width="1.5"/>
        <path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
    </svg>
    Admin Login
</a>

<div class="container">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-mark">
            <img src="{{ asset('img/logo-btc-draft.png') }}" alt="Bonecom Tricom" onerror="this.parentElement.classList.add('fallback');this.outerHTML='RS'">
        </div>
        <div class="brand-txt">
            <div class="brand-name">Recruit<span>Sys</span></div>
            <div class="brand-sub">Bonecom Tricom Group</div>
        </div>
    </div>

    <!-- Eyebrow -->
    <div class="eyebrow">
        <span class="eyebrow-dot"></span>
        Segera Hadir
    </div>

    <!-- Headline -->
    <h1 class="headline">
        Sistem Rekrutmen<br>
        <span class="acc">Digital Modern</span>
    </h1>

    <p class="tagline">
        Platform rekrutmen terintegrasi untuk Bonecom Tricom Group dengan OCR otomatis,
        pipeline screening cerdas, dan keputusan berbasis data — dirancang untuk industri Indonesia.
    </p>

    <!-- Release date info -->
    <div class="release-info">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
            <path d="M2 6h12M5 2v2M11 2v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <span>Rilis: <strong id="releaseDateLabel">—</strong></span>
    </div>

    <!-- Countdown -->
    <div class="countdown">
        <div class="count-box">
            <div class="count-num" id="cnt-d">00</div>
            <div class="count-lbl">Hari</div>
        </div>
        <div class="count-box">
            <div class="count-num" id="cnt-h">00</div>
            <div class="count-lbl">Jam</div>
        </div>
        <div class="count-box">
            <div class="count-num" id="cnt-m">00</div>
            <div class="count-lbl">Menit</div>
        </div>
        <div class="count-box">
            <div class="count-num" id="cnt-s">00</div>
            <div class="count-lbl">Detik</div>
        </div>
    </div>

    <!-- Features preview -->
    <div class="features">
        <div class="feat">
            <div class="feat-icon">📄</div>
            <div class="feat-title">OCR KTP & Ijazah</div>
            <div class="feat-sub">Ekstrak data otomatis dari dokumen</div>
        </div>
        <div class="feat">
            <div class="feat-icon">🔄</div>
            <div class="feat-title">Pipeline Cerdas</div>
            <div class="feat-sub">Tracking realtime per kandidat</div>
        </div>
        <div class="feat">
            <div class="feat-icon">📊</div>
            <div class="feat-title">Keputusan Data-Driven</div>
            <div class="feat-sub">Score ranking & analytics</div>
        </div>
        <div class="feat">
            <div class="feat-icon">⚡</div>
            <div class="feat-title">Notifikasi Otomatis</div>
            <div class="feat-sub">Email & WhatsApp kandidat</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <span>© {{ date('Y') }} Bonecom Tricom Group · All rights reserved</span>
        <span class="footer-right">
            <span class="footer-dot"></span>
            <span>Sistem dalam tahap finalisasi</span>
        </span>
    </div>

</div>

<script>
(function() {
    // Target release timestamp (ISO 8601 with timezone)
    const target = new Date('{{ $releaseAt->toIso8601String() }}').getTime();

    // Format release date label di top
    const opts = { weekday:'long', day:'numeric', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit' };
    const fmt = new Intl.DateTimeFormat('id-ID', { ...opts, timeZone:'Asia/Jakarta' });
    document.getElementById('releaseDateLabel').textContent = fmt.format(new Date(target)) + ' WIB';

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function tick() {
        const now = Date.now();
        const diff = target - now;

        if (diff <= 0) {
            // Release time tiba — auto reload, sistem terbuka
            document.getElementById('cnt-d').textContent = '00';
            document.getElementById('cnt-h').textContent = '00';
            document.getElementById('cnt-m').textContent = '00';
            document.getElementById('cnt-s').textContent = '00';
            setTimeout(() => window.location.reload(), 1000);
            return;
        }

        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);

        document.getElementById('cnt-d').textContent = pad(d);
        document.getElementById('cnt-h').textContent = pad(h);
        document.getElementById('cnt-m').textContent = pad(m);
        document.getElementById('cnt-s').textContent = pad(s);
    }

    tick();
    setInterval(tick, 1000);
})();
</script>
</body>
</html>
