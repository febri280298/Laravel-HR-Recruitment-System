<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Segera Hadir — RecruitSys</title>
<meta name="description" content="RecruitSys segera hadir — sistem rekrutmen digital Bonecom Tricom Group.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ═══ SAMA PERSIS DENGAN LOGIN.BLADE.PHP & REGISTER ═══ */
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

/* ── BACKGROUND (sama dengan login) ── */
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

/* ── PAGE LAYOUT ── */
.shell{
    position:relative;z-index:1;min-height:100vh;
    display:flex;flex-direction:column;align-items:center;
    padding:80px 24px 40px;
}

/* ── BRAND (logo top — style sama dengan login) ── */
.brand{
    display:inline-flex;align-items:center;gap:12px;
    margin-bottom:48px;
    animation:slideUp .7s cubic-bezier(.16,1,.3,1) both;
}
.brand-mark{
    width:48px;height:48px;border-radius:12px;background:#fff;
    display:flex;align-items:center;justify-content:center;
    box-shadow:0 4px 14px rgba(30,58,95,.12);border:1px solid rgba(30,58,95,.06);
    overflow:hidden;
}
.brand-mark img{width:34px;height:auto;object-fit:contain;}
.brand-mark.fallback{
    background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;
    font-family:'Poppins';font-weight:900;font-size:18px;
}
.brand-txt .nm{font-family:'Poppins',sans-serif;font-weight:800;font-size:24px;color:var(--navy);line-height:1;}
.brand-txt .nm span{color:var(--cyan);}
.brand-txt .sb{font-size:11px;color:var(--muted);letter-spacing:.6px;margin-top:3px;}
@keyframes slideUp{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}

/* ── EYEBROW chip (sama dengan login) ── */
.eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(249,115,22,.08);border:1px solid rgba(249,115,22,.22);
    color:var(--orange);font-size:11px;font-weight:800;letter-spacing:1.4px;
    padding:7px 16px;border-radius:30px;text-transform:uppercase;
    margin-bottom:24px;
    animation:slideUp .8s cubic-bezier(.16,1,.3,1) .1s both;
}
.eyebrow-dot{width:7px;height:7px;border-radius:50%;background:var(--orange);animation:pulse 2s infinite;box-shadow:0 0 10px var(--orange);}
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.3;}}

/* ── HEADLINE (sama style dengan login) ── */
.headline{
    font-family:'Poppins',sans-serif;font-weight:900;
    font-size:clamp(40px,7vw,72px);line-height:.98;letter-spacing:-2px;
    color:var(--navy);margin-bottom:20px;text-align:center;
    animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;
}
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

.tagline{
    font-size:clamp(15px,1.6vw,17px);color:var(--muted);
    line-height:1.7;max-width:600px;text-align:center;
    margin:0 auto 40px;
    animation:slideUp 1s cubic-bezier(.16,1,.3,1) .25s both;
}

/* ── RELEASE DATE pill ── */
.release-info{
    display:inline-flex;align-items:center;gap:11px;
    background:rgba(8,145,178,.08);border:1px solid rgba(8,145,178,.22);
    color:var(--cyan);font-size:13.5px;font-weight:600;
    padding:11px 20px;border-radius:30px;
    margin-bottom:36px;
    animation:slideUp 1s cubic-bezier(.16,1,.3,1) .3s both;
}
.release-info svg{flex-shrink:0;}
.release-info strong{color:var(--navy);font-weight:800;}

/* ── COUNTDOWN grid (gaya KPI dari login dengan padding lega) ── */
.countdown{
    display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;
    width:100%;max-width:680px;margin:0 auto 40px;
    animation:slideUp 1s cubic-bezier(.16,1,.3,1) .35s both;
}
.count-box{
    background:rgba(255,255,255,.78);
    backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);
    border:1px solid rgba(30,58,95,.08);
    border-radius:16px;
    padding:24px 14px 18px;
    position:relative;overflow:hidden;
    transition:transform .3s,box-shadow .3s;
}
.count-box:hover{transform:translateY(-3px);box-shadow:0 12px 30px rgba(30,58,95,.1);}
.count-box::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--cyan),var(--orange));}

.count-num{
    font-family:'Poppins',sans-serif;font-weight:800;
    font-size:clamp(36px,5.5vw,54px);line-height:1;color:var(--navy);
    font-variant-numeric:tabular-nums;letter-spacing:-1px;
}
.count-num em{color:var(--orange);font-style:normal;}
.count-lbl{
    font-size:11px;font-weight:700;color:var(--muted);
    text-transform:uppercase;letter-spacing:1.4px;margin-top:10px;
}

/* ── FEATURES strip (sama dengan login feat-strip) ── */
.features{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:14px;width:100%;max-width:680px;margin:0 auto 36px;
    animation:slideUp 1s cubic-bezier(.16,1,.3,1) .45s both;
}
.feat{
    background:rgba(255,255,255,.78);
    backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);
    border:1px solid rgba(30,58,95,.08);
    border-radius:14px;padding:18px 14px;
    transition:transform .25s,box-shadow .25s;
}
.feat:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(30,58,95,.08);}
.feat-icon{
    display:inline-flex;align-items:center;justify-content:center;
    width:40px;height:40px;border-radius:11px;
    background:rgba(8,145,178,.08);color:var(--cyan);
    margin-bottom:10px;
}
.feat:nth-child(2) .feat-icon{background:rgba(249,115,22,.08);color:var(--orange);}
.feat:nth-child(3) .feat-icon{background:rgba(37,99,235,.06);color:var(--navy2);}
.feat:nth-child(4) .feat-icon{background:rgba(8,145,178,.08);color:var(--cyan);}
.feat-title{font-size:13px;font-weight:700;color:var(--navy);margin-bottom:3px;}
.feat-sub{font-size:11.5px;color:var(--muted);line-height:1.5;}

/* ── FOOTER (sama dengan hero-foot login) ── */
.footer{
    display:flex;align-items:center;justify-content:space-between;
    gap:14px;width:100%;max-width:680px;margin:0 auto;
    color:var(--muted);font-size:12px;
    padding-top:24px;border-top:1px solid rgba(30,58,95,.06);
    flex-wrap:wrap;
    animation:slideUp 1.1s cubic-bezier(.16,1,.3,1) .55s both;
}
.dot-line{display:inline-flex;gap:5px;align-items:center;}
.dot-line span{width:6px;height:6px;border-radius:50%;background:var(--cyan);}
.dot-line span:nth-child(1){opacity:.3;}
.dot-line span:nth-child(2){opacity:.55;}
.dot-line span:nth-child(3){opacity:.85;}

/* ── RESPONSIVE ── */
@media (max-width:768px){
    .shell{padding:48px 20px 32px;}
    .brand{margin-bottom:32px;}
    .countdown{grid-template-columns:repeat(2,1fr);gap:10px;}
    .count-box{padding:18px 10px 14px;}
    .features{grid-template-columns:repeat(2,1fr);}
    .footer{flex-direction:column;gap:10px;text-align:center;}
}
@media (max-width:480px){
    .shell{padding:32px 16px 24px;}
    .headline{font-size:38px;letter-spacing:-1.5px;}
    .tagline{font-size:14px;}
}
</style>
</head>
<body>

<!-- Background decorations (sama dengan login) -->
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

    <!-- Brand di top -->
    <div class="brand">
        <div class="brand-mark">
            <img src="{{ asset('img/logo-btc-draft.png') }}" alt="Bonecom Tricom" onerror="this.parentElement.classList.add('fallback');this.outerHTML='RS'">
        </div>
        <div class="brand-txt">
            <div class="nm">Recruit<span>Sys</span></div>
            <div class="sb">Industrial Recruitment Platform</div>
        </div>
    </div>

    <!-- Eyebrow chip -->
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
        Platform rekrutmen digital dengan OCR KTP otomatis, pipeline screening terintegrasi,
        dan keputusan berbasis data — dirancang untuk kebutuhan industri Indonesia.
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
            <div class="count-num"><span id="cnt-d">00</span><em>+</em></div>
            <div class="count-lbl">Hari</div>
        </div>
        <div class="count-box">
            <div class="count-num"><span id="cnt-h">00</span><em>+</em></div>
            <div class="count-lbl">Jam</div>
        </div>
        <div class="count-box">
            <div class="count-num"><span id="cnt-m">00</span><em>+</em></div>
            <div class="count-lbl">Menit</div>
        </div>
        <div class="count-box">
            <div class="count-num"><span id="cnt-s">00</span><em>+</em></div>
            <div class="count-lbl">Detik</div>
        </div>
    </div>

    <!-- Features (mirror login features dengan SVG icon) -->
    <div class="features">
        <div class="feat">
            <span class="feat-icon">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path d="M8 1.5L2.5 4v5C2.5 12 5 14 8 14.5c3-.5 5.5-2.5 5.5-5.5V4L8 1.5z" stroke="currentColor" stroke-width="1.5"/><path d="M5.5 8.5l2 2L11 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <div class="feat-title">Data Terenkripsi</div>
            <div class="feat-sub">Keamanan data kandidat tier-1</div>
        </div>
        <div class="feat">
            <span class="feat-icon">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path d="M8 1.5l1.8 4 4.2.5-3 3 .8 4.5L8 11.5 4.2 13.5 5 9 2 6l4.2-.5L8 1.5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
            </span>
            <div class="feat-title">OCR Otomatis</div>
            <div class="feat-sub">Ekstrak data KTP & ijazah</div>
        </div>
        <div class="feat">
            <span class="feat-icon">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 4v4l2.5 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </span>
            <div class="feat-title">Real-time Pipeline</div>
            <div class="feat-sub">Tracking kandidat tiap stage</div>
        </div>
        <div class="feat">
            <span class="feat-icon">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path d="M2 14V9c0-1 1-2 2-2h8c1 0 2 1 2 2v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M5 11v3M8 8v6M11 12v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </span>
            <div class="feat-title">Data-Driven Decision</div>
            <div class="feat-sub">Score ranking & analytics</div>
        </div>
    </div>

    <!-- Footer (style sama hero-foot login) -->
    <div class="footer">
        <span>© {{ date('Y') }} Bonecom Tricom Group</span>
        <span class="dot-line">
            <span></span><span></span><span></span>
        </span>
        <span>Sistem dalam tahap finalisasi</span>
    </div>

</div>

<script>
(function() {
    const target = new Date('{{ $releaseAt->toIso8601String() }}').getTime();

    const opts = { weekday:'long', day:'numeric', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit' };
    const fmt = new Intl.DateTimeFormat('id-ID', { ...opts, timeZone:'Asia/Jakarta' });
    document.getElementById('releaseDateLabel').textContent = fmt.format(new Date(target)) + ' WIB';

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function tick() {
        const now = Date.now();
        const diff = target - now;

        if (diff <= 0) {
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
