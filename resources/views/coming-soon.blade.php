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
    --navy:#1E3A5F;--navy-dark:#0F172A;
    --blue:#2563EB;--blue-light:#3B82F6;
    --orange:#F97316;--orange-light:#FB923C;--orange-pale:#FED7AA;
    --cyan:#06B6D4;--cyan-light:#22D3EE;--cyan-pale:#CFFAFE;
    --yellow:#FBBF24;--yellow-pale:#FEF3C7;
    --pink:#EC4899;--pink-pale:#FCE7F3;
    --mint:#10B981;--mint-pale:#D1FAE5;
    --ink:#1E293B;--muted:#64748B;--soft:#F8FAFC;
}
*{margin:0;padding:0;box-sizing:border-box;}
html,body{height:100%;}
body{
    font-family:'Inter',system-ui,sans-serif;color:var(--ink);
    background:
        radial-gradient(circle at 20% 10%, rgba(251,191,36,.22), transparent 40%),
        radial-gradient(circle at 85% 15%, rgba(6,182,212,.18), transparent 45%),
        radial-gradient(circle at 50% 90%, rgba(249,115,22,.18), transparent 50%),
        radial-gradient(circle at 10% 80%, rgba(236,72,153,.13), transparent 40%),
        linear-gradient(135deg, #FFF7ED 0%, #FEF3C7 25%, #ECFEFF 50%, #DBEAFE 75%, #FCE7F3 100%);
    min-height:100vh;overflow-x:hidden;position:relative;
    padding:24px;
}

/* ── Background floating shapes ── */
.bg-shape{position:fixed;border-radius:50%;pointer-events:none;z-index:0;opacity:.55;}
.bg-orb-1{width:520px;height:520px;background:radial-gradient(circle,#FBBF24,transparent 70%);top:-180px;right:-100px;filter:blur(20px);}
.bg-orb-2{width:460px;height:460px;background:radial-gradient(circle,#06B6D4,transparent 70%);bottom:-150px;left:-100px;filter:blur(20px);}
.bg-orb-3{width:380px;height:380px;background:radial-gradient(circle,#F97316,transparent 70%);top:45%;left:48%;transform:translate(-50%,-50%);filter:blur(20px);opacity:.3;}
.bg-orb-4{width:280px;height:280px;background:radial-gradient(circle,#EC4899,transparent 70%);bottom:30%;right:10%;filter:blur(20px);opacity:.25;}

/* ── Decorative shapes (geometric) ── */
.deco{position:fixed;pointer-events:none;z-index:1;}
.deco-circle{width:24px;height:24px;border-radius:50%;}
.deco-1{top:12%;left:8%;background:linear-gradient(135deg,#F97316,#FBBF24);box-shadow:0 8px 20px rgba(249,115,22,.35);animation:bob 6s ease-in-out infinite;}
.deco-2{top:22%;right:14%;background:linear-gradient(135deg,#06B6D4,#22D3EE);box-shadow:0 8px 20px rgba(6,182,212,.35);width:18px;height:18px;animation:bob 8s ease-in-out infinite reverse;}
.deco-3{bottom:24%;left:12%;background:linear-gradient(135deg,#2563EB,#3B82F6);box-shadow:0 8px 20px rgba(37,99,235,.35);width:14px;height:14px;animation:bob 7s ease-in-out infinite;}
.deco-4{top:48%;left:6%;background:linear-gradient(135deg,#EC4899,#F472B6);box-shadow:0 8px 20px rgba(236,72,153,.3);width:20px;height:20px;animation:bob 9s ease-in-out infinite;}
.deco-5{bottom:18%;right:10%;background:linear-gradient(135deg,#10B981,#34D399);box-shadow:0 8px 20px rgba(16,185,129,.3);width:16px;height:16px;animation:bob 7.5s ease-in-out infinite reverse;}
@keyframes bob{0%,100%{transform:translateY(0);}50%{transform:translateY(-20px);}}

/* ── Floating sparkles ── */
.sparkle{position:absolute;border-radius:50%;animation:float linear infinite;pointer-events:none;z-index:1;}
@keyframes float{
    0%{transform:translateY(110vh) rotate(0deg);opacity:0;}
    10%{opacity:.8;}90%{opacity:.4;}
    100%{transform:translateY(-80px) rotate(360deg);opacity:0;}
}

/* ── Grid pattern subtle ── */
.bg-grid{
    position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.5;
    background-image:linear-gradient(rgba(30,58,95,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(30,58,95,.04) 1px,transparent 1px);
    background-size:48px 48px;
}

/* ── Page wrapper with padding top untuk logo ── */
.page{
    position:relative;z-index:10;
    min-height:calc(100vh - 48px);
    display:flex;flex-direction:column;align-items:center;
    padding:80px 0 40px;
}

/* ── Brand di top (logo) ── */
.brand{
    display:inline-flex;align-items:center;gap:14px;margin-bottom:48px;
    padding:10px 22px 10px 10px;
    background:#fff;
    border:1.5px solid rgba(30,58,95,.08);
    border-radius:60px;
    box-shadow:0 10px 30px rgba(30,58,95,.08),0 2px 4px rgba(30,58,95,.04);
    animation:slideDown .7s cubic-bezier(.16,1,.3,1) both;
}
@keyframes slideDown{from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);}}
.brand-mark{width:46px;height:46px;border-radius:13px;background:linear-gradient(135deg,#FFF7ED,#FEF3C7);display:flex;align-items:center;justify-content:center;overflow:hidden;border:1.5px solid rgba(249,115,22,.15);}
.brand-mark img{width:34px;height:auto;object-fit:contain;}
.brand-mark.fallback{background:linear-gradient(135deg,var(--orange),var(--orange-light));color:#fff;font-family:'Poppins';font-weight:900;font-size:18px;border-color:transparent;}
.brand-txt{text-align:left;}
.brand-name{font-family:'Poppins',sans-serif;font-weight:800;font-size:19px;color:var(--navy);letter-spacing:.3px;line-height:1;}
.brand-name span{
    background:linear-gradient(135deg,var(--orange),var(--cyan));
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.brand-sub{font-size:10.5px;color:var(--muted);letter-spacing:1.5px;text-transform:uppercase;margin-top:3px;}

/* ── Main content card ── */
.content{
    max-width:960px;width:calc(100% - 16px);
    background:rgba(255,255,255,.65);
    backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
    border:1.5px solid rgba(255,255,255,.8);
    border-radius:32px;
    padding:48px 40px;
    box-shadow:
        0 30px 80px rgba(30,58,95,.08),
        0 8px 20px rgba(30,58,95,.04),
        inset 0 1px 0 rgba(255,255,255,.9);
    text-align:center;
    animation:slideUp .9s cubic-bezier(.16,1,.3,1) .15s both;
}
@keyframes slideUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}

/* ── Eyebrow chip ── */
.eyebrow{
    display:inline-flex;align-items:center;gap:9px;
    background:linear-gradient(135deg,#FED7AA,#FEF3C7);
    border:1.5px solid rgba(249,115,22,.25);
    color:#B45309;font-size:11.5px;font-weight:800;letter-spacing:1.6px;
    padding:8px 18px;border-radius:30px;text-transform:uppercase;margin-bottom:28px;
    box-shadow:0 4px 14px rgba(249,115,22,.18);
}
.eyebrow-dot{width:8px;height:8px;border-radius:50%;background:#F97316;animation:pulse 2s infinite;box-shadow:0 0 12px #F97316;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1);}50%{opacity:.5;transform:scale(.85);}}

/* ── Headline ── */
.headline{
    font-family:'Poppins',sans-serif;font-weight:900;
    font-size:clamp(40px,7vw,72px);line-height:1.02;letter-spacing:-2px;
    color:var(--navy);margin-bottom:20px;
}
.headline .acc{
    background:linear-gradient(135deg,#F97316 0%,#FBBF24 50%,#06B6D4 100%);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    position:relative;display:inline-block;
}
.headline .acc::after{
    content:'';position:absolute;left:0;bottom:-6px;height:6px;width:100%;
    background:linear-gradient(90deg,#F97316,#FBBF24,#06B6D4);
    border-radius:3px;opacity:.35;
}
.tagline{
    font-size:clamp(15px,1.8vw,17.5px);color:var(--muted);
    max-width:600px;margin:0 auto 44px;line-height:1.7;
}

/* ── Release date display ── */
.release-info{
    display:inline-flex;align-items:center;gap:12px;
    background:#fff;
    border:1.5px solid rgba(6,182,212,.25);
    border-radius:14px;padding:13px 22px;color:var(--cyan);
    font-size:13.5px;font-weight:600;margin-bottom:36px;
    box-shadow:0 4px 16px rgba(6,182,212,.12);
}
.release-info svg{flex-shrink:0;color:var(--cyan);}
.release-info strong{color:var(--navy);font-weight:800;}

/* ── Countdown grid ── */
.countdown{
    display:grid;grid-template-columns:repeat(4,1fr);gap:16px;
    max-width:700px;margin:0 auto 40px;
}
.count-box{
    background:#fff;
    border:1.5px solid rgba(30,58,95,.08);
    border-radius:20px;
    padding:26px 12px 20px;
    position:relative;overflow:hidden;
    box-shadow:0 10px 28px rgba(30,58,95,.08),inset 0 1px 0 rgba(255,255,255,.9);
    transition:transform .3s cubic-bezier(.16,1,.3,1);
}
.count-box:hover{transform:translateY(-4px);}
.count-box::before{
    content:'';position:absolute;top:0;left:0;right:0;height:4px;
}
.count-box:nth-child(1)::before{background:linear-gradient(90deg,#F97316,#FB923C);}
.count-box:nth-child(2)::before{background:linear-gradient(90deg,#FBBF24,#F59E0B);}
.count-box:nth-child(3)::before{background:linear-gradient(90deg,#06B6D4,#22D3EE);}
.count-box:nth-child(4)::before{background:linear-gradient(90deg,#EC4899,#F472B6);}

.count-num{
    font-family:'Poppins',sans-serif;font-weight:900;
    font-size:clamp(42px,6.5vw,68px);line-height:1;
    font-variant-numeric:tabular-nums;letter-spacing:-2px;
}
.count-box:nth-child(1) .count-num{background:linear-gradient(135deg,#F97316,#FB923C);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.count-box:nth-child(2) .count-num{background:linear-gradient(135deg,#F59E0B,#FBBF24);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.count-box:nth-child(3) .count-num{background:linear-gradient(135deg,#06B6D4,#22D3EE);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.count-box:nth-child(4) .count-num{background:linear-gradient(135deg,#EC4899,#F472B6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}

.count-lbl{
    font-size:11px;font-weight:800;color:var(--muted);
    text-transform:uppercase;letter-spacing:1.8px;margin-top:12px;
}

/* ── Features preview ── */
.features{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
    gap:16px;max-width:700px;margin:0 auto 36px;
}
.feat{
    background:#fff;
    border:1.5px solid rgba(30,58,95,.06);
    border-radius:16px;padding:20px 14px;
    transition:transform .25s,box-shadow .25s;
    box-shadow:0 4px 14px rgba(30,58,95,.04);
}
.feat:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(30,58,95,.08);}
.feat-icon{
    font-size:28px;margin-bottom:8px;
    display:inline-flex;width:48px;height:48px;align-items:center;justify-content:center;
    border-radius:14px;
}
.feat:nth-child(1) .feat-icon{background:linear-gradient(135deg,#FED7AA,#FEF3C7);}
.feat:nth-child(2) .feat-icon{background:linear-gradient(135deg,#CFFAFE,#DBEAFE);}
.feat:nth-child(3) .feat-icon{background:linear-gradient(135deg,#FCE7F3,#FED7AA);}
.feat:nth-child(4) .feat-icon{background:linear-gradient(135deg,#D1FAE5,#CFFAFE);}
.feat-title{font-size:13.5px;font-weight:700;color:var(--navy);margin-bottom:4px;}
.feat-sub{font-size:11.5px;color:var(--muted);line-height:1.5;}

/* ── Footer ── */
.footer{
    display:flex;align-items:center;justify-content:space-between;gap:14px;
    padding-top:28px;border-top:1.5px solid rgba(30,58,95,.06);
    flex-wrap:wrap;font-size:12px;color:var(--muted);
}
.footer-right{display:inline-flex;align-items:center;gap:7px;}
.footer-dot{width:7px;height:7px;border-radius:50%;background:#10B981;box-shadow:0 0 10px #10B981;animation:pulse 2s infinite;}

/* ── Responsive ── */
@media (max-width:640px){
    body{padding:16px;}
    .page{padding:40px 0 24px;}
    .brand{padding:8px 18px 8px 8px;margin-bottom:32px;}
    .brand-mark{width:40px;height:40px;}
    .brand-name{font-size:17px;}
    .content{padding:36px 22px;border-radius:24px;}
    .countdown{grid-template-columns:repeat(2,1fr);gap:12px;}
    .count-box{padding:20px 10px 16px;border-radius:16px;}
    .features{grid-template-columns:repeat(2,1fr);}
    .footer{flex-direction:column;gap:10px;text-align:center;}
    .release-info{padding:11px 16px;font-size:12.5px;}
}
</style>
</head>
<body>

<!-- Background -->
<div class="bg-grid" aria-hidden="true"></div>
<div class="bg-shape bg-orb-1" aria-hidden="true"></div>
<div class="bg-shape bg-orb-2" aria-hidden="true"></div>
<div class="bg-shape bg-orb-3" aria-hidden="true"></div>
<div class="bg-shape bg-orb-4" aria-hidden="true"></div>

<!-- Decorative floating circles -->
<div class="deco deco-circle deco-1" aria-hidden="true"></div>
<div class="deco deco-circle deco-2" aria-hidden="true"></div>
<div class="deco deco-circle deco-3" aria-hidden="true"></div>
<div class="deco deco-circle deco-4" aria-hidden="true"></div>
<div class="deco deco-circle deco-5" aria-hidden="true"></div>

<!-- Sparkles -->
<div class="sparkle" style="width:4px;height:4px;background:rgba(249,115,22,.7);left:14%;animation-duration:14s;animation-delay:0s;"></div>
<div class="sparkle" style="width:3px;height:3px;background:rgba(6,182,212,.65);left:36%;animation-duration:16s;animation-delay:3s;"></div>
<div class="sparkle" style="width:5px;height:5px;background:rgba(251,191,36,.6);left:58%;animation-duration:13s;animation-delay:1.5s;"></div>
<div class="sparkle" style="width:3px;height:3px;background:rgba(236,72,153,.7);left:78%;animation-duration:15s;animation-delay:5s;"></div>
<div class="sparkle" style="width:2px;height:2px;background:rgba(37,99,235,.65);left:90%;animation-duration:12s;animation-delay:2s;"></div>

<div class="page">

    <!-- Brand (logo top) with padding -->
    <div class="brand">
        <div class="brand-mark">
            <img src="{{ asset('img/logo-btc-draft.png') }}" alt="Bonecom Tricom" onerror="this.parentElement.classList.add('fallback');this.outerHTML='RS'">
        </div>
        <div class="brand-txt">
            <div class="brand-name">Recruit<span>Sys</span></div>
            <div class="brand-sub">Bonecom Tricom Group</div>
        </div>
    </div>

    <div class="content">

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
            <svg width="18" height="18" viewBox="0 0 16 16" fill="none">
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
                <div class="feat-title">Data-Driven</div>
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
