@extends('layouts.app')
@section('title','Pengaturan Sistem')
@section('page-title','Pengaturan Sistem')

@section('content')

{{-- Tab Navigation --}}
<ul class="nav nav-pills mb-4 gap-2" id="settingsTabs">
    <li class="nav-item">
        <button class="nav-link active" data-tab="umum" onclick="switchTab('umum',this)" style="border-radius:10px;font-weight:600;font-size:14px;padding:10px 20px;">
            <i class="bi bi-gear me-2"></i>Pengaturan Umum
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-tab="branding" onclick="switchTab('branding',this)" style="border-radius:10px;font-weight:600;font-size:14px;padding:10px 20px;">
            <i class="bi bi-palette-fill me-2"></i>Tampilan & Logo
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-tab="email" onclick="switchTab('email',this)" style="border-radius:10px;font-weight:600;font-size:14px;padding:10px 20px;">
            <i class="bi bi-envelope me-2"></i>Konfigurasi Email
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-tab="sistem" onclick="switchTab('sistem',this)" style="border-radius:10px;font-weight:600;font-size:14px;padding:10px 20px;">
            <i class="bi bi-server me-2"></i>Info & Backup
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-tab="keamanan" onclick="switchTab('keamanan',this)" style="border-radius:10px;font-weight:600;font-size:14px;padding:10px 20px;">
            <i class="bi bi-shield-lock me-2"></i>Keamanan
        </button>
    </li>
</ul>

{{-- ============================================================ --}}
{{-- TAB: PENGATURAN UMUM --}}
{{-- ============================================================ --}}
<div id="tab-umum">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>Pengaturan Umum</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Perusahaan</label>
                                <input type="text" name="company_name" class="form-control" value="{{ $settings['company_name']??'' }}" placeholder="PT. Nama Perusahaan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Perusahaan</label>
                                <input type="email" name="company_email" class="form-control" value="{{ $settings['company_email']??'' }}" placeholder="hr@perusahaan.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">OCR Engine</label>
                                <select name="ocr_engine" class="form-select">
                                    <option value="tesseract" @selected(($settings['ocr_engine']??'tesseract')==='tesseract')>Tesseract OCR (Lokal)</option>
                                    <option value="google_vision" @selected(($settings['ocr_engine']??'')==='google_vision')>Google Vision API</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Google Vision API Key <span style="font-size:11px;color:#94A3B8;font-weight:normal;">(OCR KTP)</span></label>
                                <input type="text" name="google_vision_key" class="form-control" value="{{ $settings['google_vision_key']??'' }}" placeholder="AIzaSy... (untuk OCR KTP)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Google Maps API Key <span style="font-size:11px;color:#94A3B8;font-weight:normal;">(Autocomplete alamat)</span></label>
                                <input type="text" name="google_maps_api_key" class="form-control" value="{{ $settings['google_maps_api_key']??'' }}" placeholder="AIzaSy... (Places + Maps JS API)">
                                <div style="font-size:11px;color:#94A3B8;margin-top:4px;line-height:1.5;">
                                    💡 Enable <strong>Maps JavaScript API</strong> + <strong>Places API</strong> di Google Cloud Console. Bisa pakai API key yang sama dengan Vision (asal restriksi diizinkan).
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Maks. Ukuran File Upload (KB)</label>
                                <input type="number" name="max_file_size" class="form-control" value="{{ $settings['max_file_size']??5120 }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Format File Diizinkan</label>
                                <input type="text" name="allowed_file_types" class="form-control" value="{{ $settings['allowed_file_types']??'pdf,doc,docx,jpg,png' }}">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-2"></i>Simpan Pengaturan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- TAB: TAMPILAN & LOGO (BRANDING) --}}
{{-- ============================================================ --}}
<div id="tab-branding" style="display:none;">
    <div class="row g-4">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.settings.branding') }}" enctype="multipart/form-data">
                @csrf

                {{-- LOGO --}}
                <div class="card mb-4" style="border-radius:14px;overflow:hidden;">
                    <div class="card-header" style="background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-bottom:1px solid #BFDBFE;padding:16px 20px;">
                        <i class="bi bi-image-fill me-2" style="color:#2563EB;"></i>
                        <span style="font-weight:700;color:#1E3A8A;">Logo Perusahaan</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div style="background:#F8FAFC;border:2px dashed #CBD5E1;border-radius:12px;padding:24px;text-align:center;min-height:140px;display:flex;align-items:center;justify-content:center;">
                                    @if(!empty($settings['branding_logo']))
                                        <img src="{{ asset('storage/'.$settings['branding_logo']) }}?v={{ time() }}" alt="Logo" style="max-height:80px;max-width:100%;object-fit:contain;">
                                    @else
                                        <div style="color:#94A3B8;font-size:13px;">
                                            <i class="bi bi-image" style="font-size:32px;display:block;margin-bottom:6px;"></i>
                                            Belum ada logo
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Upload Logo Baru</label>
                                <input type="file" name="branding_logo" class="form-control" accept="image/png,image/jpeg,image/svg+xml,image/webp">
                                <div style="font-size:11.5px;color:#94A3B8;margin-top:6px;">
                                    Format: PNG / JPG / SVG / WebP. Maks. 1 MB. Disarankan PNG transparan, tinggi 60-80px.
                                </div>
                                @if(!empty($settings['branding_logo']))
                                <div class="form-check mt-3">
                                    <input type="checkbox" name="remove_logo" value="1" id="removeLogo" class="form-check-input">
                                    <label for="removeLogo" class="form-check-label" style="font-size:13px;color:#DC2626;">Hapus logo saat ini</label>
                                </div>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Nama Brand (di samping logo)</label>
                                <input type="text" name="branding_brand_text" class="form-control" value="{{ $settings['branding_brand_text'] ?? 'RecruitSys' }}" placeholder="RecruitSys" maxlength="50">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Tampilkan Nama Brand?</label>
                                <select name="branding_show_text" class="form-select">
                                    <option value="1" @selected(($settings['branding_show_text'] ?? '1') === '1')>Ya, tampilkan</option>
                                    <option value="0" @selected(($settings['branding_show_text'] ?? '1') === '0')>Sembunyikan (logo saja)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- WARNA --}}
                <div class="card" style="border-radius:14px;overflow:hidden;">
                    <div class="card-header" style="background:linear-gradient(135deg,#F5F3FF,#EDE9FE);border-bottom:1px solid #DDD6FE;padding:16px 20px;">
                        <i class="bi bi-droplet-fill me-2" style="color:#7C3AED;"></i>
                        <span style="font-weight:700;color:#5B21B6;">Warna Top Navigation Bar</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @php
                                $defaults = [
                                    'branding_primary_color' => '#2563EB',
                                    'branding_accent_color'  => '#8B5CF6',
                                    'branding_topnav_bg'     => '#FFFFFF',
                                    'branding_topnav_text'   => '#0F172A',
                                ];
                                $colorFields = [
                                    ['branding_primary_color', 'Warna Utama (Primary)',     'Untuk active link, button utama, accent gradient'],
                                    ['branding_accent_color',  'Warna Aksen (Secondary)',   'Gradient secondary, decoration'],
                                    ['branding_topnav_bg',     'Background Top Bar',         'Warna latar topnav'],
                                    ['branding_topnav_text',   'Warna Teks Navigasi',        'Warna teks link & icon'],
                                ];
                            @endphp
                            @foreach($colorFields as [$key, $label, $hint])
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ $label }}</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="color" name="{{ $key }}" value="{{ $settings[$key] ?? $defaults[$key] }}" style="width:48px;height:42px;padding:2px;border:1.5px solid #E2E8F0;border-radius:8px;cursor:pointer;background:#fff;" oninput="this.nextElementSibling.value=this.value">
                                    <input type="text" value="{{ $settings[$key] ?? $defaults[$key] }}" pattern="^#[A-Fa-f0-9]{6}$" maxlength="7" style="flex:1;padding:9px 12px;border:1.5px solid #E2E8F0;border-radius:8px;font-family:'Courier New',monospace;font-size:13px;text-transform:uppercase;" oninput="this.previousElementSibling.value=this.value;this.previousElementSibling.dispatchEvent(new Event('input'))">
                                </div>
                                <div style="font-size:11px;color:#94A3B8;margin-top:4px;">{{ $hint }}</div>
                            </div>
                            @endforeach
                        </div>

                        <hr class="my-4">

                        {{-- Preset themes --}}
                        <label class="form-label fw-semibold mb-2">🎨 Quick Theme Preset</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach([
                                ['Default Blue', '#2563EB', '#8B5CF6', '#FFFFFF', '#0F172A'],
                                ['Forest Green', '#059669', '#10B981', '#FFFFFF', '#0F172A'],
                                ['Royal Red',    '#DC2626', '#F59E0B', '#FFFFFF', '#0F172A'],
                                ['Deep Purple',  '#7C3AED', '#EC4899', '#FFFFFF', '#0F172A'],
                                ['Dark Mode',    '#3B82F6', '#A78BFA', '#0F172A', '#F1F5F9'],
                                ['Corporate',    '#1E40AF', '#0891B2', '#F8FAFC', '#1E293B'],
                            ] as [$name, $p, $a, $bg, $tx])
                            <button type="button" onclick="applyTheme('{{ $p }}','{{ $a }}','{{ $bg }}','{{ $tx }}')"
                                style="display:flex;align-items:center;gap:8px;padding:8px 14px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;font-size:12.5px;font-weight:600;color:#475569;transition:all .15s;"
                                onmouseover="this.style.borderColor='#2563EB';this.style.transform='translateY(-1px)'"
                                onmouseout="this.style.borderColor='#E2E8F0';this.style.transform='none'">
                                <span style="display:inline-flex;gap:2px;">
                                    <span style="width:14px;height:14px;border-radius:50%;background:{{ $p }};"></span>
                                    <span style="width:14px;height:14px;border-radius:50%;background:{{ $a }};margin-left:-6px;"></span>
                                </span>
                                {{ $name }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check2 me-2"></i>Simpan Branding
                    </button>
                    <button type="button" onclick="resetBranding()" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Reset ke Default
                    </button>
                </div>
            </form>
        </div>

        {{-- LIVE PREVIEW --}}
        <div class="col-lg-4">
            <div class="card" style="border-radius:14px;overflow:hidden;position:sticky;top:84px;">
                <div class="card-header" style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;padding:14px 18px;">
                    <i class="bi bi-eye-fill me-2 text-primary"></i>
                    <span style="font-weight:700;">Live Preview</span>
                </div>
                <div class="card-body p-0">
                    <div id="brandingPreview" style="background:{{ $settings['branding_topnav_bg'] ?? '#FFFFFF' }};color:{{ $settings['branding_topnav_text'] ?? '#0F172A' }};padding:14px 18px;display:flex;align-items:center;gap:14px;border-bottom:1px solid #E5E7EB;min-height:60px;">
                        <div id="prevLogo" style="display:flex;align-items:center;gap:10px;">
                            @if(!empty($settings['branding_logo']))
                                <img src="{{ asset('storage/'.$settings['branding_logo']) }}?v={{ time() }}" alt="Logo" style="height:32px;max-width:120px;object-fit:contain;">
                            @endif
                            <span id="prevText" style="font-family:'Sora',sans-serif;font-weight:800;font-size:17px;background:linear-gradient(135deg,{{ $settings['branding_primary_color'] ?? '#2563EB' }},{{ $settings['branding_accent_color'] ?? '#8B5CF6' }});-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;{{ ($settings['branding_show_text'] ?? '1') === '0' ? 'display:none;' : '' }}">{{ $settings['branding_brand_text'] ?? 'RecruitSys' }}</span>
                        </div>
                    </div>
                    <div style="padding:18px;font-size:12.5px;color:#64748B;background:#F8FAFC;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span id="prevDot1" style="width:14px;height:14px;border-radius:4px;background:{{ $settings['branding_primary_color'] ?? '#2563EB' }};"></span>
                            <span>Warna Utama</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span id="prevDot2" style="width:14px;height:14px;border-radius:4px;background:{{ $settings['branding_accent_color'] ?? '#8B5CF6' }};"></span>
                            <span>Aksen / Gradient</span>
                        </div>
                        <div style="font-size:11px;color:#94A3B8;margin-top:8px;font-style:italic;">
                            Preview ini hanya estimasi. Refresh halaman lain untuk lihat hasil real.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function applyTheme(p, a, bg, tx) {
    document.querySelector('input[name="branding_primary_color"]').value = p;
    document.querySelector('input[name="branding_primary_color"]').nextElementSibling.value = p;
    document.querySelector('input[name="branding_accent_color"]').value = a;
    document.querySelector('input[name="branding_accent_color"]').nextElementSibling.value = a;
    document.querySelector('input[name="branding_topnav_bg"]').value = bg;
    document.querySelector('input[name="branding_topnav_bg"]').nextElementSibling.value = bg;
    document.querySelector('input[name="branding_topnav_text"]').value = tx;
    document.querySelector('input[name="branding_topnav_text"]').nextElementSibling.value = tx;
    updatePreview();
}

function resetBranding() {
    if (!confirm('Reset semua branding ke default? Logo tidak akan dihapus.')) return;
    applyTheme('#2563EB','#8B5CF6','#FFFFFF','#0F172A');
    document.querySelector('input[name="branding_brand_text"]').value = 'RecruitSys';
    document.querySelector('select[name="branding_show_text"]').value = '1';
    updatePreview();
}

function updatePreview() {
    const p  = document.querySelector('input[name="branding_primary_color"]').value;
    const a  = document.querySelector('input[name="branding_accent_color"]').value;
    const bg = document.querySelector('input[name="branding_topnav_bg"]').value;
    const tx = document.querySelector('input[name="branding_topnav_text"]').value;
    const text = document.querySelector('input[name="branding_brand_text"]').value || 'RecruitSys';
    const showText = document.querySelector('select[name="branding_show_text"]').value === '1';
    const prev = document.getElementById('brandingPreview');
    if (prev) { prev.style.background = bg; prev.style.color = tx; }
    const prevText = document.getElementById('prevText');
    if (prevText) {
        prevText.textContent = text;
        prevText.style.background = `linear-gradient(135deg,${p},${a})`;
        prevText.style.webkitBackgroundClip = 'text';
        prevText.style.backgroundClip = 'text';
        prevText.style.webkitTextFillColor = 'transparent';
        prevText.style.display = showText ? '' : 'none';
    }
    const dot1 = document.getElementById('prevDot1'); if (dot1) dot1.style.background = p;
    const dot2 = document.getElementById('prevDot2'); if (dot2) dot2.style.background = a;
}

document.addEventListener('DOMContentLoaded', function() {
    ['branding_primary_color','branding_accent_color','branding_topnav_bg','branding_topnav_text','branding_brand_text'].forEach(name => {
        const el = document.querySelector(`[name="${name}"]`);
        if (el) el.addEventListener('input', updatePreview);
    });
    const sel = document.querySelector('select[name="branding_show_text"]');
    if (sel) sel.addEventListener('change', updatePreview);
});
</script>

{{-- ============================================================ --}}
{{-- TAB: KONFIGURASI EMAIL --}}
{{-- ============================================================ --}}
<div id="tab-email" style="display:none;">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-envelope-fill me-2 text-primary"></i>Konfigurasi SMTP Email</span>
                    <span style="font-size:12px;color:#94A3B8;">Digunakan untuk mengirim notifikasi ke kandidat</span>
                </div>
                <div class="card-body">

                    {{-- Panduan cepat --}}
                    <div class="p-3 rounded-3 mb-4" style="background:#EFF6FF;border:1px solid #BFDBFE;">
                        <div style="font-size:13px;font-weight:700;color:#1D4ED8;margin-bottom:8px;"><i class="bi bi-lightbulb me-2"></i>Panduan Konfigurasi</div>
                        <div class="row g-2">
                            @foreach([
                                ['Gmail','smtp.gmail.com','587','tls','App Password dari Google Account'],
                                ['Mailtrap','sandbox.smtp.mailtrap.io','2525','tls','Untuk testing/development'],
                                ['Yahoo','smtp.mail.yahoo.com','587','tls','App Password dari Yahoo'],
                                ['Outlook','smtp.office365.com','587','starttls','Email & password Office 365'],
                            ] as $p)
                            <div class="col-md-6">
                                <div class="p-2 rounded-2" style="background:#fff;border:1px solid #E2E8F0;cursor:pointer;"
                                    onclick="isiPreset('{{ $p[1] }}','{{ $p[2] }}','{{ $p[3] }}')"
                                    onmouseover="this.style.borderColor='#2563EB'" onmouseout="this.style.borderColor='#E2E8F0'">
                                    <div style="font-size:13px;font-weight:700;color:#0F172A;">{{ $p[0] }}</div>
                                    <div style="font-size:11.5px;color:#64748B;">{{ $p[4] }}</div>
                                    <div style="font-size:11px;color:#2563EB;margin-top:2px;">{{ $p[1] }} : {{ $p[2] }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div style="font-size:12px;color:#3B82F6;margin-top:8px;"><i class="bi bi-cursor me-1"></i>Klik salah satu untuk mengisi otomatis Host & Port</div>
                    </div>

                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mail Driver / Mailer</label>
                                <select name="mail_mailer" class="form-select">
                                    <option value="smtp" @selected(($settings['mail_mailer']??'smtp')==='smtp')>SMTP</option>
                                    <option value="sendmail" @selected(($settings['mail_mailer']??'')==='sendmail')>Sendmail</option>
                                    <option value="log" @selected(($settings['mail_mailer']??'')==='log')>Log (Testing)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Enkripsi</label>
                                <select name="mail_encryption" class="form-select">
                                    <option value="tls" @selected(($settings['mail_encryption']??'tls')==='tls')>TLS</option>
                                    <option value="ssl" @selected(($settings['mail_encryption']??'')==='ssl')>SSL</option>
                                    <option value="starttls" @selected(($settings['mail_encryption']??'')==='starttls')>STARTTLS</option>
                                    <option value="" @selected(($settings['mail_encryption']??'')==='')>None</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">SMTP Host <span class="text-danger">*</span></label>
                                <input type="text" name="mail_host" id="mail_host" class="form-control" value="{{ $settings['mail_host']??'' }}" placeholder="smtp.gmail.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Port <span class="text-danger">*</span></label>
                                <input type="number" name="mail_port" id="mail_port" class="form-control" value="{{ $settings['mail_port']??587 }}" placeholder="587">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Username / Email Pengirim</label>
                                <input type="text" name="mail_username" class="form-control" value="{{ $settings['mail_username']??'' }}" placeholder="noreply@perusahaan.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password / App Password</label>
                                <div class="input-group">
                                    <input type="password" name="mail_password" id="mail_password" class="form-control" value="{{ $settings['mail_password']??'' }}" placeholder="••••••••••••">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()" style="border-radius:0 8px 8px 0;">
                                        <i class="bi bi-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                                <div style="font-size:11.5px;color:#94A3B8;margin-top:4px;"><i class="bi bi-shield-lock me-1"></i>Untuk Gmail, gunakan App Password (bukan password biasa)</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Pengirim</label>
                                <input type="text" name="mail_from_name" class="form-control" value="{{ $settings['mail_from_name']??config('app.name') }}" placeholder="Tim HRD RecruitSys">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Pengirim (From)</label>
                                <input type="email" name="mail_from_address" class="form-control" value="{{ $settings['mail_from_address']??'' }}" placeholder="noreply@perusahaan.com">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-2"></i>Simpan Konfigurasi Email</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Test Email --}}
            <div class="card">
                <div class="card-header"><i class="bi bi-send me-2 text-primary"></i>Test Kirim Email</div>
                <div class="card-body">
                    <p style="font-size:14px;color:#64748B;margin-bottom:16px;">
                        Setelah menyimpan konfigurasi di atas, kirim email test untuk memastikan pengaturan sudah benar.
                    </p>
                    <form method="POST" action="{{ route('admin.settings.test-email') }}">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Kirim Test ke Email</label>
                                <input type="email" name="test_email" class="form-control" placeholder="email-anda@gmail.com" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-send me-2"></i>Kirim Test
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Panduan Gmail --}}
        <div class="col-lg-4">
            <div class="card mb-4" style="border:1px solid #BFDBFE;">
                <div class="card-header" style="background:#EFF6FF;border-color:#BFDBFE;">
                    <span style="color:#1D4ED8;font-weight:700;font-size:14px;"><i class="bi bi-google me-2"></i>Panduan Gmail</span>
                </div>
                <div class="card-body" style="font-size:13px;color:#374151;line-height:1.8;">
                    <div style="font-weight:700;margin-bottom:6px;color:#0F172A;">Langkah membuat App Password:</div>
                    <ol style="padding-left:18px;">
                        <li>Buka <a href="https://myaccount.google.com" target="_blank" style="color:#2563EB;">myaccount.google.com</a></li>
                        <li>Pilih <strong>Keamanan</strong></li>
                        <li>Aktifkan <strong>Verifikasi 2 Langkah</strong></li>
                        <li>Cari <strong>Sandi Aplikasi</strong></li>
                        <li>Buat sandi untuk <em>"Mail"</em></li>
                        <li>Copy 16 karakter kode → paste ke kolom Password</li>
                    </ol>
                    <div class="mt-3 p-2 rounded-2" style="background:#DBEAFE;font-size:12px;color:#1E40AF;">
                        <strong>Host:</strong> smtp.gmail.com<br>
                        <strong>Port:</strong> 587<br>
                        <strong>Enkripsi:</strong> TLS
                    </div>
                </div>
            </div>

            <div class="card" style="border:1px solid #A7F3D0;">
                <div class="card-header" style="background:#D1FAE5;border-color:#A7F3D0;">
                    <span style="color:#065F46;font-weight:700;font-size:14px;"><i class="bi bi-bug me-2"></i>Mailtrap (Testing)</span>
                </div>
                <div class="card-body" style="font-size:13px;color:#374151;line-height:1.8;">
                    <p>Gratis untuk testing. Email tidak benar-benar terkirim, hanya tertangkap di inbox Mailtrap.</p>
                    <ol style="padding-left:18px;">
                        <li>Daftar di <a href="https://mailtrap.io" target="_blank" style="color:#059669;">mailtrap.io</a></li>
                        <li>Masuk ke <strong>Email Testing → Inboxes</strong></li>
                        <li>Klik <strong>Show Credentials</strong></li>
                        <li>Copy Host, Port, User, Pass ke form ini</li>
                    </ol>
                    <div class="mt-2 p-2 rounded-2" style="background:#D1FAE5;font-size:12px;color:#065F46;">
                        <strong>Host:</strong> sandbox.smtp.mailtrap.io<br>
                        <strong>Port:</strong> 2525<br>
                        <strong>Enkripsi:</strong> TLS
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- TAB: INFO & BACKUP --}}
{{-- ============================================================ --}}
<div id="tab-sistem" style="display:none;">
    @php
        $releaseEnabled = ($settings['release_enabled'] ?? '1');
        $releaseEnabled = !in_array((string) $releaseEnabled, ['0','false','off',''], true);
        $releaseRaw     = config('app.release_date') ?: ($settings['release_date'] ?? null);
        $releaseAt      = null;
        if ($releaseRaw) {
            try { $releaseAt = \Carbon\Carbon::parse($releaseRaw, config('app.timezone','Asia/Jakarta')); }
            catch (\Throwable $e) { $releaseAt = null; }
        }
        $isPast = $releaseAt && now()->gte($releaseAt);
    @endphp

    {{-- Coming Soon Mode --}}
    <div class="card mb-4" style="border-radius:14px;overflow:hidden;border:1.5px solid {{ $releaseEnabled ? '#FECACA' : '#BBF7D0' }};">
        <div class="card-header" style="background:{{ $releaseEnabled ? 'linear-gradient(135deg,#FEF2F2,#FEE2E2)' : 'linear-gradient(135deg,#F0FDF4,#D1FAE5)' }};border-bottom:1px solid {{ $releaseEnabled ? '#FECACA' : '#BBF7D0' }};padding:16px 20px;">
            <i class="bi {{ $releaseEnabled ? 'bi-hourglass-split' : 'bi-check-circle-fill' }} me-2" style="color:{{ $releaseEnabled ? '#DC2626' : '#059669' }};font-size:16px;"></i>
            <span style="font-weight:700;color:{{ $releaseEnabled ? '#991B1B' : '#065F46' }};">Mode Coming Soon (Pra-Rilis)</span>
        </div>
        <div class="card-body" style="padding:20px;">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                <div>
                    <div style="font-size:13px;color:#64748B;margin-bottom:4px;">Status saat ini:</div>
                    @if($releaseEnabled)
                        @if($isPast)
                        <span style="background:#FEF3C7;color:#92400E;font-weight:700;padding:5px 14px;border-radius:20px;font-size:13px;">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Aktif tapi tanggal sudah lewat (tidak memblokir)
                        </span>
                        @else
                        <span style="background:#FEE2E2;color:#DC2626;font-weight:700;padding:5px 14px;border-radius:20px;font-size:13px;">
                            <i class="bi bi-lock-fill me-1"></i>AKTIF — pelamar diblokir
                        </span>
                        @endif
                    @else
                    <span style="background:#D1FAE5;color:#059669;font-weight:700;padding:5px 14px;border-radius:20px;font-size:13px;">
                        <i class="bi bi-unlock-fill me-1"></i>NONAKTIF — sistem terbuka untuk semua
                    </span>
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}" style="margin:0;">
                    @csrf
                    <input type="hidden" name="release_enabled" value="{{ $releaseEnabled ? '0' : '1' }}">
                    @if($releaseEnabled)
                    <button type="submit" class="btn fw-bold" style="background:linear-gradient(135deg,#059669,#10B981);color:#fff;border:none;border-radius:10px;padding:9px 18px;font-size:14px;box-shadow:0 2px 8px rgba(5,150,105,.3);" onclick="return confirm('Nonaktifkan Coming Soon?\n\nPelamar akan langsung bisa akses sistem, registrasi, dan apply lowongan.')">
                        <i class="bi bi-unlock me-1"></i> Nonaktifkan Coming Soon
                    </button>
                    @else
                    <button type="submit" class="btn fw-bold" style="background:linear-gradient(135deg,#DC2626,#EF4444);color:#fff;border:none;border-radius:10px;padding:9px 18px;font-size:14px;box-shadow:0 2px 8px rgba(220,38,38,.3);" onclick="return confirm('Aktifkan Coming Soon?\n\nPelamar akan diblokir dan dialihkan ke halaman countdown.\nAdmin & HRD tetap bisa login.')">
                        <i class="bi bi-lock me-1"></i> Aktifkan Coming Soon
                    </button>
                    @endif
                </form>
            </div>

            @if($releaseAt)
            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:12px 14px;font-size:13px;color:#475569;">
                <div><i class="bi bi-calendar-event me-1" style="color:#7C3AED;"></i> <strong>Tanggal rilis:</strong> {{ $releaseAt->translatedFormat('l, d F Y \p\u\k\u\l H:i') }} WIB</div>
                @if(!$isPast)
                <div style="margin-top:4px;color:#64748B;"><i class="bi bi-clock-history me-1"></i> Sisa waktu: <strong>{{ $releaseAt->diffForHumans(now(), ['parts' => 2, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}</strong></div>
                @endif
            </div>
            @else
            <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;padding:12px 14px;font-size:13px;color:#92400E;">
                <i class="bi bi-exclamation-triangle me-1"></i> Tanggal rilis belum di-set di <code>.env</code> (<code>RELEASE_DATE</code>) atau database. Coming Soon hanya aktif kalau ada tanggal rilis yang valid.
            </div>
            @endif

            <div style="font-size:12px;color:#94A3B8;margin-top:10px;line-height:1.5;">
                💡 Tombol ini hanya menyimpan flag <code>release_enabled</code> di database — tidak mengubah <code>.env</code>. Setelah testing, jangan lupa aktifkan kembali sebelum tanggal rilis.
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-database-fill-down me-2 text-primary"></i>Backup Database</div>
                <div class="card-body">
                    <p style="font-size:14px;color:#64748B;margin-bottom:20px;">Buat backup database sistem rekrutmen Anda. File backup akan disimpan di folder <code>storage/app/</code>.</p>
                    <form method="POST" action="{{ route('admin.settings.backup') }}">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 py-3" onclick="return confirm('Buat backup database sekarang?')" style="font-size:15px;font-weight:600;border-radius:12px;">
                            <i class="bi bi-database-fill-down me-2"></i>Backup Database Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Sistem</div>
                <div class="card-body p-0">
                    @foreach([
                        ['PHP Version', PHP_VERSION],
                        ['Laravel Version', app()->version()],
                        ['Environment', config('app.env')],
                        ['Debug Mode', config('app.debug') ? '⚠️ On' : '✅ Off'],
                        ['Database', config('database.default')],
                        ['Cache Driver', config('cache.default')],
                        ['Queue Driver', config('queue.default')],
                        ['Timezone', config('app.timezone')],
                    ] as $info)
                    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom" style="font-size:13.5px;">
                        <span style="color:#64748B;">{{ $info[0] }}</span>
                        <span style="font-weight:600;color:#0F172A;">{{ $info[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- TAB: KEAMANAN (2FA) --}}
{{-- ============================================================ --}}
<div id="tab-keamanan" style="display:none;">
    <div class="row g-4">
        <div class="col-lg-7">

            {{-- Card 2FA --}}
            <div class="card" style="border-radius:16px;overflow:hidden;">
                <div class="card-header d-flex align-items-center gap-3" style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF);border-bottom:1px solid #E0E7FF;padding:18px 20px;">
                    <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#4F46E5,#7C3AED);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:700;color:#1E293B;">Two Factor Authentication (2FA)</div>
                        <div style="font-size:12px;color:#64748B;">Keamanan tambahan saat login menggunakan OTP via email</div>
                    </div>
                </div>
                <div class="card-body" style="padding:24px;">

                    {{-- Status badge --}}
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                        <div>
                            @if(auth()->user()->two_factor_enabled)
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span style="width:9px;height:9px;border-radius:50%;background:#10B981;display:inline-block;box-shadow:0 0 0 3px rgba(16,185,129,.2);"></span>
                                    <span style="font-size:14px;font-weight:700;color:#065F46;">2FA Aktif</span>
                                </div>
                                <p style="font-size:12.5px;color:#64748B;margin:0;">Setiap login memerlukan kode OTP yang dikirim ke email Anda.</p>
                            @else
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span style="width:9px;height:9px;border-radius:50%;background:#94A3B8;display:inline-block;"></span>
                                    <span style="font-size:14px;font-weight:700;color:#374151;">2FA Tidak Aktif</span>
                                </div>
                                <p style="font-size:12.5px;color:#64748B;margin:0;">Aktifkan untuk perlindungan ekstra saat login.</p>
                            @endif
                        </div>

                        <button type="button" onclick="show2FAModal()"
                            style="padding:9px 22px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all .15s;display:flex;align-items:center;gap:6px;
                                {{ auth()->user()->two_factor_enabled
                                    ? 'background:#FEE2E2;color:#DC2626;border:1.5px solid #FECACA;'
                                    : 'background:linear-gradient(135deg,#4F46E5,#7C3AED);color:#fff;box-shadow:0 3px 10px rgba(79,70,229,.3);' }}"
                            onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                            <i class="bi bi-{{ auth()->user()->two_factor_enabled ? 'shield-slash' : 'shield-check' }}"></i>
                            {{ auth()->user()->two_factor_enabled ? 'Nonaktifkan 2FA' : 'Aktifkan 2FA' }}
                        </button>
                        <form id="form2faToggle" method="POST" action="{{ route('settings.2fa.toggle') }}" style="display:none;">
                            @csrf
                        </form>
                    </div>

                    {{-- Info box --}}
                    @if(auth()->user()->two_factor_enabled)
                        <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:10px;padding:14px 16px;font-size:13px;color:#166534;display:flex;align-items:flex-start;gap:10px;">
                            <i class="bi bi-check-circle-fill" style="margin-top:1px;flex-shrink:0;font-size:15px;"></i>
                            <span>OTP akan dikirim ke <strong>{{ auth()->user()->email }}</strong> setiap kali login. Pastikan email ini aktif dan dapat diakses.</span>
                        </div>
                    @else
                        <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;padding:14px 16px;font-size:13px;color:#92400E;display:flex;align-items:flex-start;gap:10px;">
                            <i class="bi bi-exclamation-triangle-fill" style="margin-top:1px;flex-shrink:0;font-size:15px;"></i>
                            <span>Pastikan email <strong>{{ auth()->user()->email }}</strong> aktif dan dapat menerima email sebelum mengaktifkan 2FA.</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Kolom kanan: penjelasan 2FA --}}
        <div class="col-lg-5">
            <div class="card" style="border:1px solid #E0E7FF;border-radius:16px;">
                <div class="card-header" style="background:#EEF2FF;border-color:#E0E7FF;padding:16px 20px;">
                    <span style="font-size:14px;font-weight:700;color:#3730A3;"><i class="bi bi-info-circle-fill me-2"></i>Tentang Two Factor Authentication</span>
                </div>
                <div class="card-body" style="font-size:13px;color:#374151;line-height:1.8;padding:20px;">
                    <p style="margin-bottom:12px;">2FA menambahkan lapisan keamanan kedua saat login. Selain password, sistem akan meminta <strong>kode OTP 6 digit</strong> yang dikirim ke email Anda.</p>
                    <div style="font-weight:700;color:#0F172A;margin-bottom:8px;">Alur login dengan 2FA:</div>
                    <div class="d-flex flex-column gap-2">
                        @foreach([
                            ['1', '#4F46E5', 'Masukkan NIK/Email & Password'],
                            ['2', '#7C3AED', 'Sistem kirim OTP 6 digit ke email'],
                            ['3', '#2563EB', 'Masukkan kode OTP (berlaku 5 menit)'],
                            ['4', '#059669', 'Login berhasil ✓'],
                        ] as $step)
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:24px;height:24px;border-radius:50%;background:{{ $step[1] }};color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $step[0] }}</div>
                            <span style="font-size:12.5px;">{{ $step[2] }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div style="margin-top:16px;padding:12px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;font-size:12px;color:#64748B;">
                        <i class="bi bi-shield-check text-primary me-1"></i>
                        OTP disimpan terenkripsi dan hanya berlaku <strong>5 menit</strong>. Maks. <strong>5x</strong> percobaan sebelum kode diinvalidasi.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function switchTab(tab, btn) {
    ['umum','email','sistem','keamanan'].forEach(t => {
        document.getElementById('tab-' + t).style.display = 'none';
    });
    document.querySelectorAll('#settingsTabs .nav-link').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tab).style.display = 'block';
    btn.classList.add('active');
}

function isiPreset(host, port, enc) {
    document.getElementById('mail_host').value = host;
    document.getElementById('mail_port').value = port;
    // Set encryption select
    const sel = document.querySelector('select[name="mail_encryption"]');
    for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value === enc) { sel.selectedIndex = i; break; }
    }
    document.getElementById('mail_host').focus();
}

function togglePassword() {
    const input = document.getElementById('mail_password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Buka tab email jika ada session error/success dari test email
@if(request()->has('tab') || str_contains(session('success',''),'email') || str_contains(session('error',''),'email'))
switchTab('email', document.querySelector('[data-tab="email"]'));
@endif

// Buka tab keamanan jika toggle 2FA
@if(str_contains(session('success',''),'Two Factor') || str_contains(session('success',''),'2FA'))
switchTab('keamanan', document.querySelector('[data-tab="keamanan"]'));
@endif

// ── Custom 2FA Modal ──
const is2faActive = {{ auth()->user()->two_factor_enabled ? 'true' : 'false' }};

function show2FAModal() {
    document.getElementById('modal2FA').style.display = 'flex';
    setTimeout(() => {
        document.getElementById('modal2FABox').style.opacity   = '1';
        document.getElementById('modal2FABox').style.transform = 'scale(1) translateY(0)';
    }, 10);
}

function close2FAModal() {
    const box = document.getElementById('modal2FABox');
    box.style.opacity   = '0';
    box.style.transform = 'scale(.95) translateY(16px)';
    setTimeout(() => { document.getElementById('modal2FA').style.display = 'none'; }, 220);
}

function confirm2FA() {
    document.getElementById('form2faToggle').submit();
}

// Tutup modal klik backdrop
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('modal2FA').addEventListener('click', function(e) {
        if (e.target === this) close2FAModal();
    });
});
</script>

{{-- ══ Custom 2FA Confirm Modal ══ --}}
<div id="modal2FA"
     style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
    <div id="modal2FABox"
         style="background:#fff;border-radius:24px;width:100%;max-width:420px;box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden;
                opacity:0;transform:scale(.95) translateY(16px);transition:all .22s cubic-bezier(.34,1.56,.64,1);">

        {{-- Header --}}
        @if(auth()->user()->two_factor_enabled)
        <div style="background:linear-gradient(135deg,#FEF2F2,#FFF1F2);padding:28px 28px 20px;text-align:center;border-bottom:1px solid #FECACA;">
            <div style="width:60px;height:60px;border-radius:18px;background:linear-gradient(135deg,#EF4444,#DC2626);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 6px 20px rgba(239,68,68,.35);">
                <i class="bi bi-shield-slash-fill" style="font-size:26px;color:#fff;"></i>
            </div>
            <div style="font-size:17px;font-weight:800;color:#1E293B;margin-bottom:6px;">Nonaktifkan 2FA?</div>
            <div style="font-size:13px;color:#64748B;line-height:1.5;">Anda akan menonaktifkan keamanan dua langkah. Login selanjutnya hanya menggunakan password.</div>
        </div>
        @else
        <div style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF);padding:28px 28px 20px;text-align:center;border-bottom:1px solid #E0E7FF;">
            <div style="width:60px;height:60px;border-radius:18px;background:linear-gradient(135deg,#4F46E5,#7C3AED);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 6px 20px rgba(79,70,229,.35);">
                <i class="bi bi-shield-lock-fill" style="font-size:26px;color:#fff;"></i>
            </div>
            <div style="font-size:17px;font-weight:800;color:#1E293B;margin-bottom:6px;">Aktifkan 2FA?</div>
            <div style="font-size:13px;color:#64748B;line-height:1.5;">Setiap login akan memerlukan kode OTP 6 digit yang dikirim ke email Anda.</div>
        </div>
        @endif

        {{-- Body --}}
        <div style="padding:20px 28px;">

            {{-- Detail info --}}
            @if(auth()->user()->two_factor_enabled)
            <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:14px 16px;font-size:13px;color:#991B1B;display:flex;gap:10px;align-items:flex-start;margin-bottom:20px;">
                <i class="bi bi-exclamation-triangle-fill" style="font-size:16px;flex-shrink:0;margin-top:1px;"></i>
                <span>Menonaktifkan 2FA akan membuat akun Anda kurang aman. Pastikan Anda memahami risikonya.</span>
            </div>
            @else
            <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:12px;padding:14px 16px;font-size:13px;color:#1E40AF;display:flex;gap:10px;align-items:flex-start;margin-bottom:20px;">
                <i class="bi bi-envelope-fill" style="font-size:16px;flex-shrink:0;margin-top:1px;"></i>
                <span>OTP akan dikirim ke <strong>{{ auth()->user()->email }}</strong>. Pastikan email ini aktif dan dapat diakses.</span>
            </div>
            @endif

            {{-- Steps (hanya saat aktifkan) --}}
            @if(!auth()->user()->two_factor_enabled)
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
                @foreach([
                    ['bi-lock-fill','#4F46E5','Masukkan password seperti biasa'],
                    ['bi-envelope-fill','#7C3AED','Sistem kirim OTP ke email Anda'],
                    ['bi-123','#2563EB','Masukkan 6 digit OTP'],
                    ['bi-check-circle-fill','#059669','Login berhasil & aman'],
                ] as $s)
                <div style="display:flex;align-items:center;gap:10px;font-size:12.5px;color:#374151;">
                    <div style="width:28px;height:28px;border-radius:8px;background:{{ $s[1] }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi {{ $s[0] }}" style="font-size:13px;color:{{ $s[1] }};"></i>
                    </div>
                    {{ $s[2] }}
                </div>
                @endforeach
            </div>
            @endif

            {{-- Action buttons --}}
            <div style="display:flex;gap:10px;">
                <button onclick="close2FAModal()"
                    style="flex:1;padding:11px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F8FAFC;color:#475569;font-size:13.5px;font-weight:700;cursor:pointer;transition:background .15s;"
                    onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button onclick="confirm2FA()"
                    style="flex:1;padding:11px;border-radius:10px;border:none;font-size:13.5px;font-weight:700;cursor:pointer;color:#fff;transition:opacity .15s;
                        {{ auth()->user()->two_factor_enabled
                            ? 'background:linear-gradient(135deg,#EF4444,#DC2626);box-shadow:0 4px 14px rgba(239,68,68,.35);'
                            : 'background:linear-gradient(135deg,#4F46E5,#7C3AED);box-shadow:0 4px 14px rgba(79,70,229,.35);' }}"
                    onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                    <i class="bi bi-{{ auth()->user()->two_factor_enabled ? 'shield-slash' : 'shield-check' }} me-1"></i>
                    {{ auth()->user()->two_factor_enabled ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}
                </button>
            </div>
        </div>
    </div>
</div>

@endpush

@endsection
