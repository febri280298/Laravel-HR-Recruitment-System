<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi OTP — {{ $brandText }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #FEFCE8 0%, #FFF7ED 50%, #F0F9FF 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 24px;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,.10), 0 4px 16px rgba(0,0,0,.06);
            overflow: hidden;
        }

        /* ── Header ── */
        .card-header {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            padding: 32px 32px 28px;
            text-align: center;
            position: relative;
        }
        .shield-icon {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 30px; color: #fff;
            backdrop-filter: blur(8px);
            border: 2px solid rgba(255,255,255,.25);
        }
        .card-header h1 { color: #fff; font-size: 20px; font-weight: 800; margin-bottom: 6px; }
        .card-header p  { color: rgba(255,255,255,.75); font-size: 13px; line-height: 1.5; }

        /* ── Body ── */
        .card-body { padding: 32px; }

        /* Info box email */
        .info-box {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex; align-items: flex-start; gap: 10px;
            margin-bottom: 24px;
            font-size: 13px; color: #1E40AF; line-height: 1.5;
        }
        .info-box i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

        /* Alert */
        .alert {
            border-radius: 10px; padding: 12px 14px; font-size: 13px;
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }
        .alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; }
        .alert-success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #16A34A; }

        /* OTP Input */
        .otp-label {
            font-size: 12px; font-weight: 700; color: #6B7280;
            text-transform: uppercase; letter-spacing: .6px;
            margin-bottom: 12px; display: block;
        }
        .otp-inputs {
            display: flex; gap: 10px; justify-content: center;
            margin-bottom: 8px;
        }
        .otp-inputs input {
            width: 52px; height: 60px;
            border: 2px solid #E5E7EB;
            border-radius: 14px;
            text-align: center;
            font-size: 24px; font-weight: 800; color: #1E293B;
            outline: none;
            transition: border-color .2s, box-shadow .2s, transform .1s;
            background: #F9FAFB;
            caret-color: transparent;
        }
        .otp-inputs input:focus {
            border-color: #6366F1;
            box-shadow: 0 0 0 4px rgba(99,102,241,.15);
            background: #fff;
            transform: scale(1.05);
        }
        .otp-inputs input.filled {
            border-color: #4F46E5;
            background: #EEF2FF;
            color: #4338CA;
        }
        .otp-inputs input.error {
            border-color: #EF4444;
            background: #FEF2F2;
            animation: shake .3s ease;
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%      { transform: translateX(-4px); }
            75%      { transform: translateX(4px); }
        }

        /* Timer */
        .timer-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 12px; font-size: 12.5px; color: #6B7280;
        }
        .timer-count { font-weight: 700; }
        .timer-count.urgent { color: #EF4444; }
        .timer-count.ok     { color: #4F46E5; }

        /* Submit btn */
        .btn-verify {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: opacity .2s, transform .1s;
            margin-top: 24px;
            box-shadow: 0 4px 16px rgba(79,70,229,.35);
        }
        .btn-verify:hover    { opacity: .9; }
        .btn-verify:active   { transform: scale(.98); }
        .btn-verify:disabled { opacity: .5; cursor: not-allowed; }

        /* Resend */
        .resend-row {
            text-align: center; margin-top: 18px; font-size: 13px; color: #6B7280;
        }
        .btn-resend {
            background: none; border: none; cursor: pointer;
            color: #4F46E5; font-weight: 700; font-size: 13px;
            padding: 0; transition: opacity .15s;
        }
        .btn-resend:hover    { opacity: .75; }
        .btn-resend:disabled { color: #9CA3AF; cursor: not-allowed; }

        /* Back link */
        .back-link {
            display: flex; align-items: center; gap: 6px;
            justify-content: center; margin-top: 20px;
            font-size: 13px; color: #9CA3AF; text-decoration: none;
            transition: color .15s;
        }
        .back-link:hover { color: #4F46E5; }

        /* Pulse dot */
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.4;} }
        .pulse { animation: pulse 1.5s ease-in-out infinite; }
    </style>
</head>
<body>

<div class="card">

    {{-- Header --}}
    <div class="card-header">
        <div class="shield-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h1>Verifikasi Dua Langkah</h1>
        <p>Masukkan kode OTP yang dikirim ke email Anda untuk melanjutkan login.</p>
    </div>

    {{-- Body --}}
    <div class="card-body">

        {{-- Info email --}}
        <div class="info-box">
            <i class="bi bi-envelope-check-fill"></i>
            <div>
                Kode OTP telah dikirim ke
                <strong>{{ session('otp_mask', 'email Anda') }}</strong>.
                Periksa juga folder <em>Spam / Junk</em>.
                @if(session('otp_info'))
                    <br><span style="color:#6B7280;font-size:12px;">{{ session('otp_info') }}</span>
                @endif
            </div>
        </div>

        {{-- Error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Success resend --}}
        @if (session('resend_success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('resend_success') }}
            </div>
        @endif

        {{-- Form OTP --}}
        <form id="otpForm" method="POST" action="{{ route('otp.verify') }}">
            @csrf

            <label class="otp-label">
                <i class="bi bi-key-fill me-1"></i>Kode OTP (6 digit)
            </label>

            <div class="otp-inputs" id="otpInputs">
                @for($i = 0; $i < 6; $i++)
                    <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                           data-index="{{ $i }}" autocomplete="off">
                @endfor
            </div>

            {{-- Input hidden untuk submit --}}
            <input type="hidden" name="otp" id="otpHidden">

            {{-- Timer --}}
            <div class="timer-row">
                <span>
                    <i class="bi bi-clock pulse me-1"></i>
                    Kode berlaku:
                    <span class="timer-count ok" id="timerDisplay">05:00</span>
                </span>
                <span id="attemptsInfo" style="font-size:12px;color:#EF4444;display:none;"></span>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-verify" id="btnVerify" disabled>
                <i class="bi bi-shield-check"></i>
                Verifikasi & Masuk
            </button>
        </form>

        {{-- Resend --}}
        <div class="resend-row">
            Tidak menerima kode?
            <button type="button" class="btn-resend" id="btnResend" disabled onclick="resendOtp()">
                Kirim ulang OTP
            </button>
            <span id="resendCooldown" style="font-size:12px;color:#9CA3AF;"></span>
        </div>

        {{-- Back --}}
        <a href="{{ route('login') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Login
        </a>
    </div>
</div>

<script>
// ═══════════════════════════════════════════
// OTP Input — auto focus, auto submit, paste
// ═══════════════════════════════════════════
const inputs = document.querySelectorAll('#otpInputs input');
const hidden  = document.getElementById('otpHidden');
const btnVerify = document.getElementById('btnVerify');

inputs.forEach((inp, idx) => {
    inp.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(-1);
        if (this.value) {
            this.classList.add('filled');
            this.classList.remove('error');
            if (idx < 5) inputs[idx + 1].focus();
        } else {
            this.classList.remove('filled');
        }
        syncHidden();
    });

    inp.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && idx > 0) {
            inputs[idx - 1].focus();
            inputs[idx - 1].value = '';
            inputs[idx - 1].classList.remove('filled');
            syncHidden();
        }
    });

    inp.addEventListener('paste', function(e) {
        e.preventDefault();
        const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g,'');
        paste.split('').forEach((ch, i) => {
            if (inputs[i]) {
                inputs[i].value = ch;
                inputs[i].classList.add('filled');
            }
        });
        syncHidden();
        inputs[Math.min(paste.length, 5)].focus();
    });
});

function syncHidden() {
    const val = Array.from(inputs).map(i => i.value).join('');
    hidden.value = val;
    btnVerify.disabled = val.length < 6;
}

// Focus input pertama
inputs[0].focus();

// ═══════════════════════════════════════════
// Countdown Timer 5 menit
// ═══════════════════════════════════════════
let timeLeft = 5 * 60;
const timerEl = document.getElementById('timerDisplay');

const timer = setInterval(() => {
    timeLeft--;
    const m = String(Math.floor(timeLeft / 60)).padStart(2, '0');
    const s = String(timeLeft % 60).padStart(2, '0');
    timerEl.textContent = `${m}:${s}`;

    if (timeLeft <= 60) {
        timerEl.classList.remove('ok');
        timerEl.classList.add('urgent');
    }
    if (timeLeft <= 0) {
        clearInterval(timer);
        timerEl.textContent = 'Kadaluarsa';
        timerEl.style.color = '#EF4444';
        btnVerify.disabled = true;
        inputs.forEach(i => { i.disabled = true; i.classList.add('error'); });
    }
}, 1000);

// ═══════════════════════════════════════════
// Resend Cooldown
// ═══════════════════════════════════════════
const btnResend   = document.getElementById('btnResend');
const resendCdEl  = document.getElementById('resendCooldown');
let resendLeft = 60;

const resendTimer = setInterval(() => {
    resendLeft--;
    if (resendLeft <= 0) {
        clearInterval(resendTimer);
        btnResend.disabled = false;
        resendCdEl.textContent = '';
    } else {
        resendCdEl.textContent = `(${resendLeft}s)`;
    }
}, 1000);

function resendOtp() {
    btnResend.disabled = true;
    btnResend.textContent = 'Mengirim...';

    fetch('{{ route("otp.resend") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({})
    })
    .then(r => r.json())
    .then(data => {
        btnResend.textContent = 'Kirim ulang OTP';

        if (data.success) {
            // Reset timer countdown
            timeLeft = 5 * 60;
            timerEl.classList.remove('urgent');
            timerEl.classList.add('ok');
            inputs.forEach(i => { i.disabled = false; i.classList.remove('error'); });

            // Cooldown 60 detik lagi
            let cd = 60;
            btnResend.disabled = true;
            const cd2 = setInterval(() => {
                cd--;
                resendCdEl.textContent = cd > 0 ? `(${cd}s)` : '';
                if (cd <= 0) { clearInterval(cd2); btnResend.disabled = false; }
            }, 1000);

            // Tampilkan notif
            showToast('✅ ' + data.message, '#16A34A');
        } else {
            showToast('⚠️ ' + data.message, '#DC2626');
            if (!data.cooldown) btnResend.disabled = false;
        }
    })
    .catch(() => {
        btnResend.textContent = 'Kirim ulang OTP';
        btnResend.disabled = false;
        showToast('⚠️ Gagal mengirim OTP, coba lagi.', '#DC2626');
    });
}

function showToast(msg, color) {
    const t = document.createElement('div');
    t.textContent = msg;
    Object.assign(t.style, {
        position:'fixed', bottom:'24px', left:'50%', transform:'translateX(-50%) translateY(20px)',
        background: color, color:'#fff', padding:'12px 24px',
        borderRadius:'12px', fontSize:'13.5px', fontWeight:'600',
        boxShadow:'0 8px 24px rgba(0,0,0,.2)', zIndex:'9999',
        opacity:'0', transition:'all .3s ease',
    });
    document.body.appendChild(t);
    requestAnimationFrame(() => { t.style.opacity='1'; t.style.transform='translateX(-50%) translateY(0)'; });
    setTimeout(() => {
        t.style.opacity='0';
        t.style.transform='translateX(-50%) translateY(20px)';
        setTimeout(() => t.remove(), 300);
    }, 3500);
}

// Error shake animation saat ada validasi error dari server
@if($errors->any())
    inputs.forEach(i => i.classList.add('error'));
    setTimeout(() => inputs.forEach(i => i.classList.remove('error')), 500);
@endif
</script>

</body>
</html>
