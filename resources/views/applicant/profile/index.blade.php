@extends('layouts.app')
@section('title','Profil Saya')
@section('page-title','Profil Saya')

@push('styles')
<style>
    .pp-card { background:#fff;border-radius:14px;border:1px solid #E5E7EB;margin-bottom:16px;overflow:hidden; }
    .pp-head { padding:14px 18px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;gap:8px; }
    .pp-head-title { font-size:13.5px;font-weight:700;color:#0F172A;display:flex;align-items:center;gap:8px; }
    .pp-body { padding:16px 18px; }
    .pp-body-flush { padding:0; }
    .pp-form { background:#F8FAFC;border-bottom:1px solid #E2E8F0;padding:16px 18px;display:none; }
    .pp-form.open { display:block; animation:slideDown .25s cubic-bezier(.16,1,.3,1); }
    @keyframes slideDown { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
    .pp-add-btn { background:#1F2937;color:#fff;border:none;border-radius:8px;padding:6px 12px;font-size:11.5px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px; }
    .pp-add-btn:hover { background:#0F172A; }
    .pp-add-btn.is-open { background:#DC2626; }
    .pp-add-btn.is-open:hover { background:#991B1B; }
    .pp-input, .pp-select, .pp-textarea {
        width:100%;border:1.5px solid #E5E7EB;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;transition:border .15s,box-shadow .15s;background:#fff;font-family:inherit;
    }
    .pp-input:focus, .pp-select:focus, .pp-textarea:focus { border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,.08); }
    .pp-input[readonly] { background:#F8FAFC;color:#64748B;cursor:not-allowed; }
    .pp-label { font-size:11px;font-weight:700;color:#475569;letter-spacing:.5px;margin-bottom:5px;display:block;text-transform:uppercase; }
    .pp-label .req { color:#DC2626;margin-left:2px; }
    .pp-row { display:grid;grid-template-columns:repeat(2,1fr);gap:12px; }
    .pp-row-3 { display:grid;grid-template-columns:repeat(3,1fr);gap:12px; }
    @media (max-width:640px) { .pp-row, .pp-row-3 { grid-template-columns:1fr; } }
    .pp-btn-primary { background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:12.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px; }
    .pp-btn-primary:hover { box-shadow:0 4px 14px rgba(37,99,235,.3); }
    .pp-btn-ghost { background:#F1F5F9;color:#64748B;border:none;border-radius:8px;padding:9px 16px;font-size:12.5px;font-weight:600;cursor:pointer; }
    .pp-row-item { padding:14px 18px;border-bottom:1px solid #F1F5F9;display:flex;align-items:flex-start;justify-content:space-between;gap:10px; }
    .pp-row-item:last-child { border-bottom:none; }
    .pp-empty { text-align:center;padding:24px 16px;color:#94A3B8;font-size:13px; }
    .pp-progress { background:#F1F5F9;height:6px;border-radius:3px;overflow:hidden;margin-top:10px; }
    .pp-progress-bar { height:100%;background:linear-gradient(90deg,#F59E0B,#10B981);transition:width .5s; }
    .pp-skill-chip { display:inline-flex;align-items:center;gap:6px;background:#EFF6FF;border:1px solid #BFDBFE;border-radius:20px;padding:5px 10px 5px 14px;font-size:12.5px;font-weight:600;color:#1D4ED8; }
    .pp-skill-chip .lvl { font-size:10px;color:#64748B;background:#fff;padding:2px 7px;border-radius:10px;font-weight:600; }
    .pp-skill-chip button { background:transparent;border:none;color:#94A3B8;cursor:pointer;padding:0;line-height:1; }
    .pp-skill-chip button:hover { color:#DC2626; }
    .pp-photo-wrap { position:relative;width:110px;height:110px;margin:0 auto; }
    .pp-photo { width:110px;height:110px;border-radius:50%;background:linear-gradient(135deg,#1F2937,#0F172A);color:#fff;font-size:42px;font-weight:700;display:flex;align-items:center;justify-content:center;overflow:hidden; }
    .pp-photo img { width:100%;height:100%;object-fit:cover; }
    .pp-photo-edit { position:absolute;bottom:2px;right:2px;width:30px;height:30px;border-radius:50%;background:#2563EB;color:#fff;border:3px solid #fff;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px; }

    /* Toast notification */
    .pp-toast {
        position:fixed;top:24px;right:24px;z-index:9999;
        background:#fff;border-radius:12px;padding:14px 18px;
        box-shadow:0 12px 30px rgba(0,0,0,.18);
        border-left:4px solid #10B981;
        display:flex;align-items:center;gap:12px;
        max-width:340px;font-size:13px;color:#1E293B;
        transform:translateX(420px);transition:transform .35s cubic-bezier(.16,1,.3,1);
    }
    .pp-toast.show { transform:translateX(0); }
    .pp-toast.error { border-left-color:#DC2626; }
    .pp-toast i { font-size:20px;flex-shrink:0; }
    .pp-toast.success i { color:#10B981; }
    .pp-toast.error i   { color:#DC2626; }

    /* Section heading di dalam form */
    .pp-section-h { font-size:11px;font-weight:800;color:#64748B;letter-spacing:1px;text-transform:uppercase;margin:6px 0 8px;padding-bottom:6px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;gap:6px; }
    .pp-section-h i { color:#94A3B8; }
    .pp-section-h:first-child { margin-top:0; }

    /* Hint text di bawah input */
    .pp-hint { font-size:10.5px;color:#94A3B8;margin-top:3px; }

    /* ─── Hero header ─── */
    .pp-hero {
        position:relative;overflow:hidden;
        background:linear-gradient(135deg,#0F172A 0%,#1E3A8A 40%,#5B21B6 100%);
        border-radius:20px;padding:28px 28px 24px;margin-bottom:22px;
        color:#fff;
    }
    .pp-hero::before {
        content:'';position:absolute;inset:0;
        background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events:none;
    }
    .pp-hero-blob1 { position:absolute;top:-100px;right:-50px;width:300px;height:300px;background:radial-gradient(circle,rgba(124,58,237,.35) 0%,transparent 70%);pointer-events:none; }
    .pp-hero-blob2 { position:absolute;bottom:-80px;left:25%;width:240px;height:240px;background:radial-gradient(circle,rgba(37,99,235,.3) 0%,transparent 70%);pointer-events:none; }
    .pp-hero-row { position:relative;z-index:1;display:flex;align-items:center;gap:20px;flex-wrap:wrap; }
    .pp-hero-photo-wrap { position:relative;width:96px;height:96px;flex-shrink:0; }
    .pp-hero-photo { width:96px;height:96px;border-radius:24px;background:linear-gradient(135deg,#7C3AED,#2563EB);color:#fff;font-size:38px;font-weight:800;display:flex;align-items:center;justify-content:center;overflow:hidden;border:3px solid rgba(255,255,255,.15);box-shadow:0 12px 36px rgba(0,0,0,.3); }
    .pp-hero-photo img { width:100%;height:100%;object-fit:cover; }
    .pp-hero-edit { position:absolute;bottom:-2px;right:-2px;width:32px;height:32px;border-radius:50%;background:#fff;color:#0F172A;border:2px solid #fff;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;box-shadow:0 4px 12px rgba(0,0,0,.2); }
    .pp-hero-tag { font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.55);margin-bottom:4px; }
    .pp-hero-name { font-size:24px;font-weight:800;letter-spacing:-.4px;line-height:1.15;margin:0; }
    .pp-hero-meta { display:flex;flex-wrap:wrap;gap:14px;font-size:12.5px;color:rgba(255,255,255,.65);margin-top:6px; }
    .pp-hero-meta span { display:inline-flex;align-items:center;gap:5px; }

    /* Ring completion */
    .pp-ring-wrap { position:relative;width:86px;height:86px;flex-shrink:0;display:flex;flex-direction:column;align-items:center; }
    .pp-ring-wrap svg { transform:rotate(-90deg); }
    .pp-ring-track { fill:none;stroke:rgba(255,255,255,.15);stroke-width:6; }
    .pp-ring-fill  { fill:none;stroke-width:6;stroke-linecap:round;stroke-dasharray:213;stroke-dashoffset:213;transition:stroke-dashoffset 1.4s cubic-bezier(.16,1,.3,1); }
    .pp-ring-label { position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:18px;font-weight:800;color:#fff; }
    .pp-ring-cap { font-size:9px;font-weight:700;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:1.5px;margin-top:4px; }

    /* Quick stats */
    .pp-quick { display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px; }
    @media (max-width:680px) { .pp-quick { grid-template-columns:repeat(2,1fr); } }
    .pp-quick-item {
        background:#fff;border-radius:14px;padding:14px 16px;border:1px solid #E5E7EB;
        display:flex;align-items:center;gap:11px;transition:all .2s;
    }
    .pp-quick-item:hover { transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,.05); }
    .pp-quick-icon { width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0; }
    .pp-quick-n { font-size:18px;font-weight:800;line-height:1;color:#0F172A;font-family:'Sora',sans-serif; }
    .pp-quick-l { font-size:11px;color:#64748B;margin-top:2px;font-weight:600; }
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $profile = $user->profile;
    $completion = $user->profileCompletion();
@endphp

{{-- ═══ HERO HEADER ═══ --}}
<div class="pp-hero">
    <div class="pp-hero-blob1"></div>
    <div class="pp-hero-blob2"></div>

    <div class="pp-hero-row">
        <form method="POST" action="{{ route('applicant.profile.basic') }}" enctype="multipart/form-data" id="photo-form">
            @csrf
            <input type="hidden" name="name" value="{{ $user->name }}">
            <input type="hidden" name="email" value="{{ $user->email }}">
            <div class="pp-hero-photo-wrap">
                <div class="pp-hero-photo">
                    @if($profile?->photo)
                        <img src="{{ asset('storage/'.$profile->photo) }}" alt="">
                    @else
                        {{ strtoupper(substr($user->name,0,1)) }}
                    @endif
                </div>
                <label class="pp-hero-edit" title="Ganti foto profil">
                    <i class="bi bi-camera-fill"></i>
                    <input type="file" name="photo" accept="image/jpeg,image/png" style="display:none;" onchange="document.getElementById('photo-form').submit()">
                </label>
            </div>
        </form>

        <div style="flex:1;min-width:200px;">
            <div class="pp-hero-tag">Profil Kandidat</div>
            <h2 class="pp-hero-name">{{ $user->name }}</h2>
            <div class="pp-hero-meta">
                <span><i class="bi bi-card-text"></i>NIK: {{ $user->nik }}</span>
                @if($user->email)<span><i class="bi bi-envelope"></i>{{ $user->email }}</span>@endif
                @if($profile?->phone)<span><i class="bi bi-phone"></i>{{ $profile->phone }}</span>@endif
            </div>
        </div>

        {{-- Completion ring --}}
        <div class="pp-ring-wrap">
            <svg width="86" height="86" viewBox="0 0 86 86">
                <circle class="pp-ring-track" cx="43" cy="43" r="34"/>
                <circle class="pp-ring-fill" id="ppRingFill" cx="43" cy="43" r="34"
                    style="stroke:{{ $completion>=80?'#34D399':($completion>=50?'#FBBF24':'#F87171') }};"/>
            </svg>
            <div class="pp-ring-label">{{ $completion }}%</div>
            <div class="pp-ring-cap">Kelengkapan</div>
        </div>
    </div>

    @if($completion < 50)
    <div style="position:relative;z-index:1;margin-top:16px;padding:10px 14px;background:rgba(220,38,38,.18);border:1px solid rgba(254,202,202,.3);border-radius:12px;font-size:12px;color:#FECACA;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-exclamation-triangle-fill" style="color:#FCA5A5;"></i>
        Lengkapi profil minimal <strong>50%</strong> untuk bisa melamar lowongan
    </div>
    @endif
</div>

{{-- ═══ QUICK STATS ═══ --}}
<div class="pp-quick">
    <div class="pp-quick-item">
        <div class="pp-quick-icon" style="background:#DBEAFE;color:#1D4ED8;"><i class="bi bi-mortarboard-fill"></i></div>
        <div><div class="pp-quick-n">{{ $user->education->count() }}</div><div class="pp-quick-l">Pendidikan</div></div>
    </div>
    <div class="pp-quick-item">
        <div class="pp-quick-icon" style="background:#FEF3C7;color:#92400E;"><i class="bi bi-briefcase-fill"></i></div>
        <div><div class="pp-quick-n">{{ $user->experiences->count() }}</div><div class="pp-quick-l">Pengalaman</div></div>
    </div>
    <div class="pp-quick-item">
        <div class="pp-quick-icon" style="background:#EDE9FE;color:#6D28D9;"><i class="bi bi-stars"></i></div>
        <div><div class="pp-quick-n">{{ $user->skills->count() }}</div><div class="pp-quick-l">Skill</div></div>
    </div>
    <div class="pp-quick-item">
        <div class="pp-quick-icon" style="background:#D1FAE5;color:#065F46;"><i class="bi bi-file-earmark-text-fill"></i></div>
        <div><div class="pp-quick-n">{{ $user->documents->count() }}</div><div class="pp-quick-l">Dokumen</div></div>
    </div>
</div>

<div class="row g-4">
    {{-- ═══ KIRI: KTP + CV ═══ --}}
    <div class="col-lg-4">


        {{-- KTP Scan --}}
        @if($profile?->ktp_scan_path)
        <div class="pp-card">
            <div class="pp-head"><div class="pp-head-title"><i class="bi bi-id-card text-primary"></i>Scan KTP</div></div>
            <div class="pp-body" style="padding:8px;">
                <img src="{{ asset('storage/'.$profile->ktp_scan_path) }}" class="img-fluid rounded-3" alt="KTP" style="width:100%;">
            </div>
        </div>
        @endif

        {{-- Documents --}}
        <div class="pp-card">
            <div class="pp-head"><div class="pp-head-title"><i class="bi bi-file-earmark-person text-primary"></i>Dokumen CV & Pendukung</div></div>
            <div class="pp-body">
                @forelse($user->documents ?? [] as $doc)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:#F8FAFC;border-radius:8px;margin-bottom:8px;">
                    <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                        <i class="bi bi-file-earmark-pdf-fill" style="font-size:22px;color:#DC2626;flex-shrink:0;"></i>
                        <div style="min-width:0;">
                            <div style="font-size:12.5px;font-weight:600;color:#1E293B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $doc->document_name }}</div>
                            <div style="font-size:10px;color:#64748B;text-transform:uppercase;font-weight:600;letter-spacing:.5px;">{{ $doc->document_type }} · {{ number_format(($doc->file_size ?? 0)/1024, 0) }} KB</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:4px;">
                        <a href="{{ route('applicant.profile.document.download', $doc) }}" target="_blank" class="btn btn-sm btn-outline-primary" style="font-size:10.5px;border-radius:6px;padding:3px 8px;"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="{{ route('applicant.profile.document.delete', $doc) }}" onsubmit="return confirm('Hapus dokumen ini?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:10.5px;border-radius:6px;padding:3px 8px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="pp-empty" style="padding:14px 0;">Belum ada dokumen</div>
                @endforelse

                <form method="POST" action="{{ route('applicant.profile.document.upload') }}" enctype="multipart/form-data" style="margin-top:10px;">
                    @csrf
                    <select name="document_type" class="pp-select" style="margin-bottom:8px;font-size:12.5px;" required>
                        <option value="cv">CV / Resume</option>
                        <option value="portfolio">Portfolio</option>
                        <option value="sertifikat">Sertifikat</option>
                        <option value="ijazah">Ijazah</option>
                        <option value="transkrip">Transkrip Nilai</option>
                        <option value="ktp">KTP</option>
                        <option value="other">Lainnya</option>
                    </select>
                    <input type="text" name="document_name" class="pp-input" placeholder="Nama dokumen" style="margin-bottom:8px;font-size:12.5px;" required>
                    <input type="file" name="document" class="pp-input" accept=".pdf,.doc,.docx" style="font-size:11.5px;padding:6px;" required onchange="checkDocSize(this)">
                    <div style="font-size:11px;color:#94A3B8;margin:6px 0 8px;"><i class="bi bi-info-circle"></i> PDF, DOC, DOCX · Maks 1MB</div>
                    <button type="submit" class="pp-btn-primary" style="width:100%;justify-content:center;"><i class="bi bi-upload"></i> Upload</button>
                </form>
            </div>
        </div>
    </div>

    {{-- ═══ KANAN: Form-form ═══ --}}
    <div class="col-lg-8">

        {{-- ─── DATA PRIBADI ─── --}}
        <div class="pp-card">
            <div class="pp-head"><div class="pp-head-title"><i class="bi bi-person-vcard text-primary"></i>Data Pribadi</div></div>
            <div class="pp-body">
                <form method="POST" action="{{ route('applicant.profile.basic') }}">
                    @csrf

                    <div class="pp-section-h"><i class="bi bi-person-badge"></i>Identitas</div>
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">Nama Lengkap<span class="req">*</span></label>
                            <input type="text" name="name" class="pp-input js-titlecase" value="{{ old('name', $user->name) }}" required autocomplete="name">
                            <div class="pp-hint">Otomatis huruf kapital di awal kata</div>
                        </div>
                        <div>
                            <label class="pp-label">NIK</label>
                            <input type="text" class="pp-input" value="{{ $user->nik }}" readonly>
                            <div class="pp-hint">NIK tidak bisa diubah setelah register</div>
                        </div>
                        <div>
                            <label class="pp-label">Email</label>
                            <input type="email" name="email" class="pp-input js-lowercase" value="{{ old('email', $user->email) }}" autocomplete="email">
                        </div>
                        <div>
                            <label class="pp-label">No. Telepon</label>
                            <input type="tel" name="phone" class="pp-input js-phone" value="{{ old('phone', $profile?->phone) }}" placeholder="08xxxxxxxxxx" autocomplete="tel">
                        </div>
                    </div>

                    <div class="pp-section-h" style="margin-top:18px;"><i class="bi bi-cake2"></i>Tempat & Tanggal Lahir</div>
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">Tempat Lahir</label>
                            <input type="text" name="birth_place" class="pp-input js-titlecase" value="{{ old('birth_place', $profile?->birth_place) }}" placeholder="Jakarta">
                        </div>
                        <div>
                            <label class="pp-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="pp-input" value="{{ old('birth_date', $profile?->birth_date?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="pp-section-h" style="margin-top:18px;"><i class="bi bi-people"></i>Demografi</div>
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">Jenis Kelamin</label>
                            <select name="gender" class="pp-select">
                                <option value="">— Pilih —</option>
                                <option value="male" @selected(old('gender', $profile?->gender)==='male')>Laki-laki</option>
                                <option value="female" @selected(old('gender', $profile?->gender)==='female')>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="pp-label">Agama</label>
                            <select name="religion" class="pp-select">
                                <option value="">— Pilih —</option>
                                @foreach(['islam'=>'Islam','kristen'=>'Kristen Protestan','katolik'=>'Katolik','hindu'=>'Hindu','buddha'=>'Buddha','konghucu'=>'Konghucu'] as $k=>$v)
                                    <option value="{{ $k }}" @selected(old('religion', $profile?->religion)===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="pp-label">Status Perkawinan</label>
                            <select name="marital_status" class="pp-select">
                                <option value="">— Pilih —</option>
                                @foreach(['single'=>'Belum Menikah','married'=>'Menikah','divorced'=>'Cerai','widowed'=>'Janda/Duda'] as $k=>$v)
                                    <option value="{{ $k }}" @selected(old('marital_status', $profile?->marital_status)===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="pp-label">Kewarganegaraan</label>
                            <input type="text" name="nationality" class="pp-input js-titlecase" value="{{ old('nationality', $profile?->nationality ?? 'Indonesia') }}">
                        </div>
                    </div>

                    <div class="pp-section-h" style="margin-top:18px;"><i class="bi bi-droplet"></i>Data Fisik</div>
                    <div class="pp-row-3">
                        <div>
                            <label class="pp-label">Golongan Darah</label>
                            <select name="blood_type" class="pp-select">
                                <option value="">— Pilih —</option>
                                @foreach(['A','B','AB','O','A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                    <option value="{{ $bt }}" @selected(old('blood_type', $profile?->blood_type)===$bt)>{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="pp-label">Tinggi (cm)</label>
                            <input type="number" name="height_cm" class="pp-input" value="{{ old('height_cm', $profile?->height_cm) }}" min="50" max="250" placeholder="170">
                        </div>
                        <div>
                            <label class="pp-label">Berat (kg)</label>
                            <input type="number" name="weight_kg" class="pp-input" value="{{ old('weight_kg', $profile?->weight_kg) }}" min="20" max="200" placeholder="65">
                        </div>
                    </div>

                    <div class="pp-section-h" style="margin-top:18px;"><i class="bi bi-link-45deg"></i>Tautan & Profil Online</div>
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">LinkedIn URL</label>
                            <input type="url" name="linkedin_url" class="pp-input" value="{{ old('linkedin_url', $profile?->linkedin_url) }}" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div>
                            <label class="pp-label">Website / Portfolio</label>
                            <input type="url" name="website_url" class="pp-input" value="{{ old('website_url', $profile?->website_url) }}" placeholder="https://...">
                        </div>
                    </div>

                    <div class="pp-section-h" style="margin-top:18px;"><i class="bi bi-chat-text"></i>Bio Singkat</div>
                    <textarea name="bio" class="pp-textarea js-counter" rows="3" maxlength="500" data-counter="bio-counter" placeholder="Ceritakan secara singkat tentang dirimu, pengalaman utama, atau keahlian yang menonjol...">{{ old('bio', $profile?->bio) }}</textarea>
                    <div class="pp-hint" style="display:flex;justify-content:space-between;">
                        <span>Bio akan dilihat HRD saat review lamaranmu</span>
                        <span><span id="bio-counter">0</span>/500</span>
                    </div>

                    <div style="margin-top:18px;display:flex;justify-content:flex-end;">
                        <button type="submit" class="pp-btn-primary"><i class="bi bi-check2-circle"></i> Simpan Data Pribadi</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ─── ALAMAT ─── --}}
        <div class="pp-card">
            <div class="pp-head">
                <div class="pp-head-title"><i class="bi bi-geo-alt text-primary"></i>Alamat</div>
                <button type="button" class="pp-add-btn" data-toggle="addr-form"><i class="bi bi-plus-lg"></i> Tambah</button>
            </div>
            <div class="pp-form" id="addr-form">
                <form method="POST" action="{{ route('applicant.profile.address.store') }}">
                    @csrf
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">Tipe Alamat<span class="req">*</span></label>
                            <select name="address_type" class="pp-select" required>
                                <option value="ktp">Sesuai KTP</option>
                                <option value="domicile">Domisili</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="pp-label">Kota</label>
                            <input type="text" name="city" class="pp-input js-titlecase" placeholder="Bandung">
                        </div>
                        <div>
                            <label class="pp-label">Provinsi</label>
                            <input type="text" name="province" class="pp-input js-titlecase" placeholder="Jawa Barat">
                        </div>
                        <div>
                            <label class="pp-label">Kode Pos</label>
                            <input type="text" name="postal_code" class="pp-input" placeholder="40123">
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <label class="pp-label">Alamat Lengkap<span class="req">*</span></label>
                        <textarea name="address" class="pp-textarea" rows="2" required placeholder="Jl. Sudirman No. 123 RT 005/008..."></textarea>
                    </div>
                    <div style="margin-top:10px;">
                        <label style="font-size:13px;display:flex;align-items:center;gap:6px;cursor:pointer;">
                            <input type="checkbox" name="is_primary" value="1" checked>
                            <span>Jadikan alamat utama</span>
                        </label>
                    </div>
                    <div style="margin-top:14px;">
                        <button type="submit" class="pp-btn-primary"><i class="bi bi-check2"></i> Simpan</button>
                    </div>
                </form>
            </div>
            <div class="pp-body-flush">
                @forelse($user->addresses as $addr)
                <div class="pp-row-item">
                    <div>
                        <div style="font-size:11px;color:#64748B;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">
                            {{ ['ktp'=>'Alamat KTP','domicile'=>'Domisili','other'=>'Lainnya'][$addr->address_type] ?? $addr->address_type }}
                            @if($addr->is_primary)<span style="background:#DCFCE7;color:#15803D;padding:1px 7px;border-radius:8px;font-size:9.5px;margin-left:6px;">Utama</span>@endif
                        </div>
                        <div style="font-size:13px;color:#1E293B;">{{ $addr->address }}</div>
                        @if($addr->city || $addr->province || $addr->postal_code)
                        <div style="font-size:12px;color:#64748B;margin-top:2px;">
                            {{ $addr->city }}@if($addr->city && $addr->province), @endif{{ $addr->province }}@if($addr->postal_code) ({{ $addr->postal_code }})@endif
                        </div>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('applicant.profile.address.delete', $addr) }}" onsubmit="return confirm('Hapus alamat ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;font-size:11px;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @empty
                <div class="pp-empty">Belum ada alamat — klik "Tambah" untuk menambahkan</div>
                @endforelse
            </div>
        </div>

        {{-- ─── PENDIDIKAN ─── --}}
        <div class="pp-card">
            <div class="pp-head">
                <div class="pp-head-title"><i class="bi bi-mortarboard text-primary"></i>Pendidikan</div>
                <button type="button" class="pp-add-btn" data-toggle="edu-form"><i class="bi bi-plus-lg"></i> Tambah</button>
            </div>
            <div class="pp-form" id="edu-form">
                <form method="POST" action="{{ route('applicant.profile.education.store') }}">
                    @csrf
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">Jenjang<span class="req">*</span></label>
                            <select name="education_level" class="pp-select" required>
                                <option value="">— Pilih jenjang —</option>
                                @foreach(['sd'=>'SD','smp'=>'SMP','sma'=>'SMA','smk'=>'SMK','d1'=>'D1','d2'=>'D2','d3'=>'D3','d4'=>'D4','s1'=>'S1','s2'=>'S2','s3'=>'S3'] as $k=>$v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="pp-label">Nama Institusi<span class="req">*</span></label>
                            <input type="text" name="institution_name" class="pp-input js-titlecase" placeholder="Universitas / Sekolah" required>
                        </div>
                        <div>
                            <label class="pp-label">Jurusan / Bidang Studi</label>
                            <input type="text" name="field_of_study" class="pp-input js-titlecase" placeholder="Teknik Informatika">
                        </div>
                        <div>
                            <label class="pp-label">Tahun Lulus</label>
                            <input type="number" name="graduation_year" class="pp-input" min="1950" max="{{ date('Y')+10 }}" placeholder="{{ date('Y') }}">
                        </div>
                        <div>
                            <label class="pp-label">IPK / Nilai Akhir</label>
                            <input type="number" name="gpa" class="pp-input" step="0.01" min="0" max="100" placeholder="3.50">
                            <small style="display:block;margin-top:4px;font-size:11.5px;color:#64748B;line-height:1.45;">
                                Universitas/D3 isi IPK (skala 0&ndash;4). SMA/SMK isi nilai rata-rata (skala 0&ndash;100).
                            </small>
                        </div>
                    </div>
                    <div style="margin-top:14px;">
                        <button type="submit" class="pp-btn-primary"><i class="bi bi-check2"></i> Simpan Pendidikan</button>
                    </div>
                </form>
            </div>
            <div class="pp-body-flush">
                @forelse($user->education->sortByDesc('graduation_year') as $edu)
                <div class="pp-row-item">
                    <div>
                        <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $edu->institution_name }}</div>
                        <div style="font-size:12.5px;color:#2563EB;font-weight:600;text-transform:uppercase;letter-spacing:.4px;">{{ strtoupper($edu->education_level) }} @if($edu->field_of_study)— {{ $edu->field_of_study }}@endif</div>
                        <div style="font-size:11.5px;color:#94A3B8;margin-top:2px;">Lulus {{ $edu->graduation_year ?? '-' }} @if($edu->gpa) · IPK {{ number_format($edu->gpa, 2) }}@endif</div>
                    </div>
                    <form method="POST" action="{{ route('applicant.profile.education.delete',$edu) }}" onsubmit="return confirm('Hapus data pendidikan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;font-size:11px;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @empty
                <div class="pp-empty">Belum ada data pendidikan</div>
                @endforelse
            </div>
        </div>

        {{-- ─── PENGALAMAN ─── --}}
        <div class="pp-card">
            <div class="pp-head">
                <div class="pp-head-title"><i class="bi bi-briefcase text-primary"></i>Pengalaman Kerja</div>
                <button type="button" class="pp-add-btn" data-toggle="exp-form"><i class="bi bi-plus-lg"></i> Tambah</button>
            </div>
            <div class="pp-form" id="exp-form">
                <form method="POST" action="{{ route('applicant.profile.experience.store') }}">
                    @csrf
                    <div class="pp-row">
                        <div>
                            <label class="pp-label">Nama Perusahaan<span class="req">*</span></label>
                            <input type="text" name="company_name" class="pp-input js-titlecase" required>
                        </div>
                        <div>
                            <label class="pp-label">Posisi / Jabatan<span class="req">*</span></label>
                            <input type="text" name="position_title" class="pp-input js-titlecase" required>
                        </div>
                        <div>
                            <label class="pp-label">Mulai<span class="req">*</span></label>
                            <input type="date" name="start_date" class="pp-input" required>
                        </div>
                        <div id="exp-end-wrap">
                            <label class="pp-label">Selesai</label>
                            <input type="date" name="end_date" class="pp-input">
                        </div>
                    </div>
                    <div style="margin-top:10px;">
                        <label style="font-size:13px;display:flex;align-items:center;gap:6px;cursor:pointer;">
                            <input type="checkbox" name="is_current" value="1" id="is-current-chk" onchange="document.getElementById('exp-end-wrap').style.display=this.checked?'none':'block'">
                            <span>Masih bekerja di sini</span>
                        </label>
                    </div>
                    <div style="margin-top:12px;">
                        <label class="pp-label">Deskripsi Pekerjaan</label>
                        <textarea name="description" class="pp-textarea" rows="3" maxlength="1000" placeholder="Tugas, project, dan pencapaian utama..."></textarea>
                    </div>
                    <div style="margin-top:14px;">
                        <button type="submit" class="pp-btn-primary"><i class="bi bi-check2"></i> Simpan Pengalaman</button>
                    </div>
                </form>
            </div>
            <div class="pp-body-flush">
                @forelse($user->experiences->sortByDesc('start_date') as $exp)
                <div class="pp-row-item">
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $exp->position_title }}</div>
                        <div style="font-size:13px;color:#2563EB;font-weight:600;">{{ $exp->company_name }}</div>
                        <div style="font-size:11.5px;color:#94A3B8;margin-top:2px;">{{ $exp->start_date?->translatedFormat('M Y') }} — {{ $exp->is_current ? 'Sekarang' : ($exp->end_date?->translatedFormat('M Y') ?? '-') }}</div>
                        @if($exp->description)<div style="font-size:12.5px;color:#475569;margin-top:6px;line-height:1.5;">{{ Str::limit($exp->description,180) }}</div>@endif
                    </div>
                    <form method="POST" action="{{ route('applicant.profile.experience.delete',$exp) }}" onsubmit="return confirm('Hapus pengalaman ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;font-size:11px;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @empty
                <div class="pp-empty">Belum ada pengalaman kerja — fresh graduate? Tambahkan skill saja</div>
                @endforelse
            </div>
        </div>

        {{-- ─── SKILL ─── --}}
        <div class="pp-card">
            <div class="pp-head"><div class="pp-head-title"><i class="bi bi-stars text-primary"></i>Skill</div></div>
            <div class="pp-body">
                <form method="POST" action="{{ route('applicant.profile.skill.store') }}" style="display:grid;grid-template-columns:2fr 1.2fr auto;gap:8px;margin-bottom:14px;">
                    @csrf
                    <input type="text" name="skill_name" class="pp-input" placeholder="Skill (cth: Laravel, Excel, Public Speaking)" required>
                    <select name="skill_level" class="pp-select">
                        <option value="basic">Basic</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                    <button type="submit" class="pp-btn-primary"><i class="bi bi-plus"></i> Tambah</button>
                </form>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @forelse($user->skills as $skill)
                    <div class="pp-skill-chip">
                        <span>{{ $skill->skill_name }}</span>
                        <span class="lvl">{{ ucfirst($skill->skill_level) }}</span>
                        <form method="POST" action="{{ route('applicant.profile.skill.delete',$skill) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" title="Hapus"><i class="bi bi-x-circle-fill"></i></button>
                        </form>
                    </div>
                    @empty
                    <div class="pp-empty" style="width:100%;padding:14px 0;">Belum ada skill ditambahkan</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
// ── Vanilla collapse toggle (tidak depend bootstrap) ──────────
document.querySelectorAll('[data-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-toggle');
        const target = document.getElementById(targetId);
        if (!target) return;
        const isOpen = target.classList.toggle('open');
        btn.classList.toggle('is-open', isOpen);
        const icon = btn.querySelector('i');
        if (icon) icon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-plus-lg';
    });
});

// ── Auto Title Case untuk input dengan class js-titlecase ─────
// Capitalize first letter setiap kata. Tetap pertahankan kata pendek (di, ke, dll) lowercase.
function toTitleCase(s) {
    if (!s) return s;
    const small = ['di','ke','dari','dan','atau','yang','untuk','pada','bin','binti'];
    return s.toLowerCase().split(' ').map((w, i) => {
        if (i > 0 && small.includes(w)) return w;
        return w.charAt(0).toUpperCase() + w.slice(1);
    }).join(' ');
}
document.querySelectorAll('.js-titlecase').forEach(input => {
    // Apply on blur (saat user pindah field) — supaya tidak ganggu cursor saat ketik
    input.addEventListener('blur', () => {
        const cleaned = input.value.replace(/\s+/g, ' ').trim();
        const titled = toTitleCase(cleaned);
        if (titled !== input.value) input.value = titled;
    });
});

// ── Email lowercase otomatis ──────────────────────────────────
document.querySelectorAll('.js-lowercase').forEach(input => {
    input.addEventListener('blur', () => { input.value = input.value.toLowerCase().trim(); });
});

// ── Phone formatter: hanya angka, max 16 digit ────────────────
document.querySelectorAll('.js-phone').forEach(input => {
    input.addEventListener('input', () => {
        let v = input.value.replace(/\D/g, '');
        if (v.length > 16) v = v.slice(0, 16);
        input.value = v;
    });
});

// ── Bio character counter ─────────────────────────────────────
document.querySelectorAll('.js-counter').forEach(textarea => {
    const counterId = textarea.dataset.counter;
    const counter = document.getElementById(counterId);
    if (!counter) return;
    const update = () => { counter.textContent = textarea.value.length; };
    textarea.addEventListener('input', update);
    update();
});

// ── Photo preview live (sebelum submit) ───────────────────────
const photoInput = document.querySelector('input[type=file][name=photo]');
if (photoInput) {
    photoInput.addEventListener('change', (e) => {
        const f = e.target.files[0];
        if (!f) return;
        if (f.size > 1 * 1024 * 1024) {
            showToast('Ukuran foto maksimal 1MB', 'error');
            e.target.value = '';
            return;
        }
        // Tampilkan preview sebentar sebelum auto-submit
        const reader = new FileReader();
        reader.onload = (ev) => {
            const photo = document.querySelector('.pp-photo');
            if (photo) photo.innerHTML = `<img src="${ev.target.result}" alt="">`;
        };
        reader.readAsDataURL(f);
        // Auto submit (sudah di-handle inline, tapi backup)
    });
}

// ── File size check untuk upload dokumen ──────────────────────
function checkDocSize(input) {
    const f = input.files[0]; if (!f) return;
    if (f.size > 1 * 1024 * 1024) {
        showToast('Ukuran file maksimal 1MB. File Anda: ' + (f.size/1024/1024).toFixed(2) + 'MB', 'error');
        input.value = '';
    }
}

// ── Toast helper ─────────────────────────────────────────────
function showToast(message, type = 'success') {
    const t = document.createElement('div');
    t.className = `pp-toast ${type}`;
    t.innerHTML = `<i class="bi ${type==='success'?'bi-check-circle-fill':'bi-exclamation-triangle-fill'}"></i><span>${message}</span>`;
    document.body.appendChild(t);
    requestAnimationFrame(() => t.classList.add('show'));
    setTimeout(() => {
        t.classList.remove('show');
        setTimeout(() => t.remove(), 400);
    }, 3500);
}

// ── Animate completion ring on load ───────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const pct = {{ $completion }};
    const r = 34;
    const circ = 2 * Math.PI * r;
    const offset = circ - (pct / 100) * circ;
    setTimeout(() => {
        const ring = document.getElementById('ppRingFill');
        if (ring) ring.style.strokeDashoffset = offset;
    }, 200);
});

// ── Auto-trigger toast dari flash session ─────────────────────
@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));
@endif
@if(session('error'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('error')), 'error'));
@endif
@if($errors->any())
    document.addEventListener('DOMContentLoaded', () => showToast(@json($errors->first()), 'error'));
@endif

// ── Auto-open form kalau ada validation error dari server ─────
@if($errors->has('education_level') || $errors->has('institution_name'))
    document.getElementById('edu-form').classList.add('open');
@endif
@if($errors->has('company_name') || $errors->has('position_title') || $errors->has('start_date'))
    document.getElementById('exp-form').classList.add('open');
@endif
@if($errors->has('address') || $errors->has('address_type'))
    document.getElementById('addr-form').classList.add('open');
@endif
</script>
@endpush
@endsection
