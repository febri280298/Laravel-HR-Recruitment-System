<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password — {{ $brandText }}</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--navy:#1E3A5F;--navy2:#2563EB;--orange:#F97316;--orange2:#FB923C;--cyan:#0891B2;--light:#F0F7FF;}
body{font-family:'Inter',sans-serif;min-height:100vh;background:linear-gradient(160deg,#F0F7FF 0%,#E8F4FD 40%,#FFF7F0 100%);display:flex;align-items:center;justify-content:center;padding:32px 20px;position:relative;overflow:hidden;}
body::before{content:'';position:absolute;width:500px;height:500px;border-radius:50%;background:rgba(8,145,178,.06);top:-150px;right:-100px;filter:blur(80px);}
body::after{content:'';position:absolute;width:400px;height:400px;border-radius:50%;background:rgba(249,115,22,.05);bottom:-100px;left:-80px;filter:blur(70px);}
.card{width:100%;max-width:460px;background:#fff;border-radius:20px;padding:36px 36px 28px;box-shadow:0 24px 80px rgba(30,58,95,.15),0 8px 30px rgba(30,58,95,.08);position:relative;overflow:hidden;z-index:1;}
.wave-top{position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--cyan),var(--orange));}
.brand{font-family:'Poppins',sans-serif;font-weight:800;font-size:18px;color:var(--navy);margin-bottom:4px;}
.brand span{color:var(--cyan);}
.f-badge{display:inline-flex;align-items:center;gap:5px;background:rgba(8,145,178,.08);border:1px solid rgba(8,145,178,.2);color:var(--cyan);font-size:10px;font-weight:700;padding:4px 12px;border-radius:20px;letter-spacing:.5px;margin:14px 0 10px;}
.f-title{font-family:'Poppins',sans-serif;font-size:24px;font-weight:800;color:var(--navy);letter-spacing:-.5px;line-height:1.15;}
.f-sub{font-size:13px;color:#5A7A9B;margin-top:6px;line-height:1.5;}
.f-line{height:2px;background:linear-gradient(90deg,var(--navy),var(--cyan),rgba(8,145,178,.08));border-radius:1px;margin:18px 0 22px;}
.f{margin-bottom:14px;}
.fl{margin-bottom:6px;}
.fl label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:#4A6A8A;}
.iw{position:relative;}
.ii{position:absolute;left:12px;top:50%;transform:translateY(-50%);pointer-events:none;opacity:.35;}
.inp{width:100%;border:1.5px solid #CBD5E1;border-radius:10px;font-size:13.5px;padding:11px 13px 11px 38px;outline:none;font-family:'Inter',sans-serif;color:var(--navy);background:#F8FAFC;transition:all .25s;}
.inp:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(8,145,178,.08);background:#fff;}
.btn-submit{width:100%;background:linear-gradient(135deg,var(--orange),var(--orange2));color:#fff;border:none;border-radius:10px;font-weight:800;font-size:15px;padding:13px;cursor:pointer;font-family:'Poppins',sans-serif;letter-spacing:.3px;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .25s;box-shadow:0 6px 20px rgba(249,115,22,.3);}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(249,115,22,.45);}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;}
.alert{border-radius:10px;padding:10px 14px;font-size:12.5px;margin-bottom:16px;display:flex;align-items:start;gap:8px;}
.alert i{flex-shrink:0;margin-top:1px;}
.alert-err{background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;}
.alert-ok{background:#F0FDF4;color:#166534;border:1px solid #BBF7D0;}
.back-link{display:flex;align-items:center;justify-content:center;gap:6px;font-size:12.5px;color:var(--navy2);font-weight:600;text-decoration:none;margin-top:18px;padding:10px;border-radius:8px;transition:all .2s;}
.back-link:hover{background:rgba(37,99,235,.06);}
.note{font-size:11.5px;color:#94A3B8;text-align:center;margin-top:14px;line-height:1.5;}
</style>
</head>
<body>
<div class="card">
    <div class="wave-top"></div>
    <div class="brand">{{ $brandPart1 }}@if($brandPart2)<span> {{ $brandPart2 }}</span>@endif</div>
    <div class="f-badge"><i class="bi bi-shield-lock"></i> Reset Password</div>
    <div class="f-title">Lupa Password?</div>
    <div class="f-sub">Masukkan email akun Anda. Kami akan kirim kode OTP 6-digit untuk reset password.</div>
    <div class="f-line"></div>

    @error('email')
    <div class="alert alert-err"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $message }}</span></div>
    @enderror
    <div id="alert-box"></div>

    <form id="forgot-form" method="POST" action="{{ route('password.send-otp') }}">
        @csrf
        <div class="f">
            <div class="fl"><label>Email Akun</label></div>
            <div class="iw">
                <i class="bi bi-envelope ii" style="font-size:15px;color:var(--cyan);"></i>
                <input class="inp" type="email" name="email" id="email-input" placeholder="email@contoh.com" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <button type="submit" class="btn-submit" id="submit-btn">
            <i class="bi bi-send" style="font-size:15px;"></i>
            <span id="btn-text">Kirim Kode OTP</span>
        </button>
    </form>

    <div class="note">Kode OTP berlaku <b>10 menit</b> dan hanya bisa digunakan sekali.</div>

    <a href="{{ route('login') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali ke halaman login
    </a>
</div>

<script>
document.getElementById('forgot-form').addEventListener('submit', async function(e){
    e.preventDefault();
    const btn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const alertBox = document.getElementById('alert-box');
    const email = document.getElementById('email-input').value.trim();

    btn.disabled = true;
    btnText.textContent = 'Mengirim...';
    alertBox.innerHTML = '';

    try {
        const res = await fetch(this.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || this.querySelector('[name="_token"]').value,
            },
            body: JSON.stringify({ email })
        });
        const data = await res.json();

        if (res.ok && data.success) {
            alertBox.innerHTML = `<div class="alert alert-ok"><i class="bi bi-check-circle-fill"></i><span>${data.message}</span></div>`;
            btnText.textContent = 'Mengarahkan...';
            setTimeout(() => { window.location.href = '{{ route("password.reset") }}'; }, 1200);
        } else {
            alertBox.innerHTML = `<div class="alert alert-err"><i class="bi bi-exclamation-circle-fill"></i><span>${data.message || 'Gagal mengirim OTP. Coba lagi.'}</span></div>`;
            btn.disabled = false;
            btnText.textContent = 'Kirim Kode OTP';
        }
    } catch (err) {
        alertBox.innerHTML = `<div class="alert alert-err"><i class="bi bi-exclamation-circle-fill"></i><span>Terjadi kesalahan jaringan. Coba lagi.</span></div>`;
        btn.disabled = false;
        btnText.textContent = 'Kirim Kode OTP';
    }
});
</script>
</body>
</html>
