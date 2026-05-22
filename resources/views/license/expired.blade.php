<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $is_expired ? 'Trial Berakhir' : 'Aktivasi License' }} — {{ config('app.name', 'RecruitSys') }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
  font-family:'Inter',Arial,sans-serif;
  background:linear-gradient(160deg,#F0F7FF 0%,#E8F4FD 40%,#FFF7F0 100%);
  min-height:100vh;display:flex;align-items:center;justify-content:center;
  padding:24px;color:#1E3A5F;
}
.card{
  background:#fff;border-radius:24px;padding:36px 32px;
  box-shadow:0 24px 60px rgba(30,58,95,.12);
  max-width:560px;width:100%;
}
.icon-wrap{
  width:88px;height:88px;border-radius:24px;
  background:linear-gradient(135deg,{{ $is_expired ? '#FEE2E2,#FECACA' : '#DBEAFE,#BFDBFE' }});
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 22px;font-size:42px;color:{{ $is_expired ? '#B91C1C' : '#1E40AF' }};
}
h1{font-size:24px;font-weight:800;text-align:center;margin-bottom:8px;letter-spacing:-.4px;}
.subtitle{font-size:14px;color:#64748B;text-align:center;line-height:1.6;margin-bottom:26px;}
.box{
  background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:14px;
  padding:16px 18px;margin-bottom:18px;
}
.box-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748B;margin-bottom:6px;}
.box-value{font-size:15px;font-weight:700;color:#0F172A;font-family:'JetBrains Mono','Courier New',monospace;word-break:break-all;}
.box-value.fingerprint{font-size:18px;letter-spacing:1.5px;color:#1E40AF;}
.btn-wa{
  display:flex;align-items:center;justify-content:center;gap:10px;
  width:100%;padding:14px 18px;background:linear-gradient(135deg,#25D366,#128C7E);
  color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;
  text-decoration:none;box-shadow:0 8px 24px rgba(37,211,102,.3);
  transition:transform .15s,box-shadow .15s;margin-bottom:14px;
}
.btn-wa:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(37,211,102,.4);color:#fff;}
.btn-wa i{font-size:20px;}
.divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:#94A3B8;font-size:12px;font-weight:600;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:#E2E8F0;}
.form-input{
  width:100%;padding:13px 14px;
  border:1.5px solid rgba(203,213,225,.7);border-radius:11px;
  font-family:'JetBrains Mono','Courier New',monospace;font-size:15px;
  color:#0F172A;background:#fff;outline:none;
  transition:border-color .2s,box-shadow .2s;letter-spacing:1px;text-transform:uppercase;
}
.form-input::placeholder{font-family:'Inter',sans-serif;text-transform:none;letter-spacing:normal;color:#94A3B8;}
.form-input:focus{border-color:#1E40AF;box-shadow:0 0 0 4px rgba(30,64,175,.12);}
.btn-submit{
  width:100%;padding:13px 18px;background:#0F172A;color:#fff;
  border:none;border-radius:11px;font-size:14px;font-weight:700;
  cursor:pointer;margin-top:12px;transition:background .15s;
}
.btn-submit:hover{background:#1E293B;}
.alert{padding:12px 14px;border-radius:10px;margin-bottom:14px;font-size:13px;line-height:1.55;}
.alert-error{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;}
.alert-success{background:#F0FDF4;border:1px solid #BBF7D0;color:#065F46;}
.help-text{font-size:11.5px;color:#94A3B8;text-align:center;line-height:1.55;margin-top:16px;}
.footer-brand{text-align:center;font-size:11px;color:#CBD5E1;margin-top:24px;letter-spacing:.5px;}
.contact-row{display:flex;align-items:center;justify-content:center;gap:8px;font-size:13px;color:#475569;margin-bottom:18px;font-weight:600;}
.contact-row i{color:#25D366;}
@media (max-width:480px){
  .card{padding:28px 22px;}
  h1{font-size:20px;}
}
</style>
</head>
<body>
<div class="card">

  @if($is_expired)
    <div class="icon-wrap"><i class="bi bi-clock-history"></i></div>
    <h1>Masa Trial Sudah Berakhir</h1>
    <p class="subtitle">
      Anda sudah menggunakan {{ config('app.name', 'RecruitSys') }} selama {{ $trial_days }} hari trial gratis.
      Untuk melanjutkan, silakan hubungi pembuat aplikasi untuk mendapatkan <strong>activation key</strong>.
    </p>
  @else
    <div class="icon-wrap"><i class="bi bi-key"></i></div>
    <h1>Aktivasi License</h1>
    <p class="subtitle">
      Sisa masa trial: <strong>{{ $days_remaining }} hari</strong>.
      Anda bisa aktivasi sekarang untuk akses tanpa batas waktu.
    </p>
  @endif

  @if(session('error'))
    <div class="alert alert-error">⚠ {{ session('error') }}</div>
  @endif
  @if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-error">
      @foreach($errors->all() as $err){{ $err }}<br>@endforeach
    </div>
  @endif

  {{-- ── INFO INSTALL & KONTAK ── --}}
  <div class="box">
    <div class="box-label">Install ID Anda</div>
    <div class="box-value fingerprint">{{ $fingerprint }}</div>
  </div>

  <div class="contact-row">
    <i class="bi bi-whatsapp"></i>
    <span>Hubungi developer: <strong>{{ $contact_display }}</strong></span>
  </div>

  <a href="{{ $whatsapp_url }}" target="_blank" rel="noopener" class="btn-wa">
    <i class="bi bi-whatsapp"></i>
    <span>Chat WhatsApp untuk Minta Activation Key</span>
  </a>

  <p class="help-text">
    Tombol di atas akan membuka WhatsApp dengan pesan otomatis berisi Install ID Anda.
    Developer akan mengirim balik <strong>activation key</strong> untuk install ini.
  </p>

  <div class="divider">SUDAH PUNYA KEY?</div>

  {{-- ── FORM AKTIVASI ── --}}
  <form method="POST" action="{{ route('license.activate') }}">
    @csrf
    <input
      type="text"
      name="activation_key"
      class="form-input"
      placeholder="Tempel activation key di sini"
      value="{{ old('activation_key') }}"
      required
      autocomplete="off"
    >
    <button type="submit" class="btn-submit">
      <i class="bi bi-unlock-fill"></i> Aktifkan License
    </button>
  </form>

  <p class="footer-brand">{{ config('app.name', 'RecruitSys') }} · Trial license system</p>
</div>
</body>
</html>
