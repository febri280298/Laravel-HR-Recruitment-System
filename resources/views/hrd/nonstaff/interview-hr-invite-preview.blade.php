@extends('layouts.app')
@section('title','Preview Undangan Interview HR')
@section('page-title','Undangan Interview HR')

@section('content')
@php
    $app  = $interview->application;
    $user = $app->user;
    $job  = $app->job;
    $loc  = $interview->location ?? '-';
    $isOnline = (bool)preg_match('/https?:\/\//i', $loc);
    $isTeams  = str_contains(strtolower($loc), 'teams');
    $isZoom   = str_contains(strtolower($loc), 'zoom');
@endphp

<div class="row justify-content-center">
<div class="col-xl-10">

{{-- Back button --}}
<div class="mb-3">
    <a href="{{ route('hrd.nonstaff.interview') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#64748B;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Kembali ke Interview HR
    </a>
</div>

<div class="row g-4">

{{-- ── KIRI: Form Edit ── --}}
<div class="col-lg-5">
    <div class="card" style="border-radius:16px;border:1.5px solid #E2E8F0;position:sticky;top:80px;">
        <div class="card-header" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:14px 14px 0 0;padding:16px 20px;">
            @if($logoUrl)
            <div style="margin-bottom:10px;">
                <img src="{{ $logoUrl }}" alt="{{ $company['name'] ?? '' }}"
                     style="max-height:36px;max-width:120px;object-fit:contain;border-radius:6px;background:rgba(255,255,255,.15);padding:4px 8px;">
            </div>
            @endif
            <div style="color:rgba(255,255,255,.6);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Dikirim Kepada</div>
            <div style="display:flex;flex-direction:column;gap:6px;">
                <input type="text" id="editNama" value="{{ $user->name }}"
                    oninput="updatePreviewNama(this.value)"
                    style="background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.3);border-radius:8px;padding:7px 12px;color:#fff;font-size:14px;font-weight:700;width:100%;outline:none;"
                    onfocus="this.style.borderColor='rgba(255,255,255,.8)'" onblur="this.style.borderColor='rgba(255,255,255,.3)'"
                    placeholder="Nama kandidat">
                <input type="text" id="editEmail" value="{{ $user->email }}"
                    oninput="updatePreviewEmail(this.value)"
                    style="background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.2);border-radius:8px;padding:6px 12px;color:rgba(255,255,255,.8);font-size:12px;width:100%;outline:none;"
                    onfocus="this.style.borderColor='rgba(255,255,255,.7)'" onblur="this.style.borderColor='rgba(255,255,255,.2)'"
                    placeholder="Email kandidat">
                <div style="font-size:10.5px;color:rgba(255,255,255,.45);margin-top:2px;">
                    <i class="bi bi-pencil me-1"></i>Edit nama/email jika perlu disesuaikan
                </div>
            </div>
        </div>
        <div class="card-body" style="padding:20px;">

            {{-- Info jadwal --}}
            <div style="background:#F5F3FF;border-radius:12px;padding:14px 16px;margin-bottom:16px;">
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="font-size:18px;">💼</span>
                        <div>
                            <div style="font-size:11px;color:#7C3AED;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Posisi</div>
                            <div style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $job->title ?? '-' }}</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="font-size:18px;">📅</span>
                        <div>
                            <div style="font-size:11px;color:#7C3AED;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Jadwal</div>
                            <div style="font-size:13px;font-weight:600;color:#1E293B;">
                                {{ \Carbon\Carbon::parse($interview->scheduled_at)->locale('id')->isoFormat('dddd, D MMMM Y · HH:mm') }} WIB
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="font-size:18px;">📍</span>
                        <div>
                            <div style="font-size:11px;color:#7C3AED;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Lokasi</div>
                            <div style="font-size:13px;font-weight:600;color:#1E293B;">
                                @if($isOnline)
                                    <span style="color:#2563EB;">{{ $isTeams ? '🔵 MS Teams' : ($isZoom ? '🟣 Zoom' : '🔗 Online') }}</span>
                                @else
                                    {{ $loc }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Logo info --}}
            @if(isset($logoUrl) && $logoUrl)
            <div style="margin-bottom:14px;padding:10px 14px;background:#F0FDF4;border-radius:10px;border:1px solid #BBF7D0;display:flex;align-items:center;gap:10px;">
                <img src="{{ $logoUrl }}" alt="Logo" style="max-height:36px;max-width:100px;object-fit:contain;">
                <div style="font-size:12px;color:#065F46;font-weight:600;">Logo perusahaan akan muncul di email</div>
            </div>
            @else
            <div style="margin-bottom:14px;padding:10px 14px;background:#FEF3C7;border-radius:10px;border:1px solid #FDE68A;font-size:12px;color:#92400E;">
                <i class="bi bi-info-circle me-1"></i>Logo perusahaan belum diatur di pengaturan sistem.
            </div>
            @endif

            {{-- Form custom notes --}}
            <form method="POST" action="{{ route('hrd.nonstaff.interview.send-invite', $interview) }}" id="sendForm">
                @csrf
                <input type="hidden" name="recipient_name"  id="formNama"  value="{{ $user->name }}">
                <input type="hidden" name="recipient_email" id="formEmail" value="{{ $user->email }}">
                <div style="margin-bottom:16px;">
                    <label style="font-size:12px;font-weight:700;color:#374151;display:block;margin-bottom:6px;">
                        <i class="bi bi-pencil-square me-1 text-primary"></i>Pesan Tambahan (opsional)
                    </label>
                    <textarea name="custom_notes" id="customNotes" rows="5"
                        placeholder="Tambahkan catatan khusus untuk kandidat, misal: dokumen yang perlu dibawa, dress code, dll."
                        style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 12px;font-size:13px;outline:none;resize:vertical;font-family:inherit;"
                        onfocus="this.style.borderColor='#7C3AED'" onblur="this.style.borderColor='#E2E8F0'"
                        oninput="updatePreviewNotes(this.value)">{{ $defaultNotes }}</textarea>
                    <div style="font-size:11px;color:#94A3B8;margin-top:4px;">Pesan ini akan muncul di bagian catatan email undangan.</div>
                </div>

                <div style="display:flex;gap:8px;">
                    <a href="{{ route('hrd.nonstaff.interview') }}"
                       style="flex:1;padding:11px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;text-decoration:none;text-align:center;">
                        Batal
                    </a>
                    <button type="submit" id="sendBtn"
                        style="flex:2;padding:11px;border-radius:10px;border:none;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;font-size:13px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;">
                        <i class="bi bi-send-fill"></i> Kirim Undangan
                    </button>
                </div>

                @if($interview->invitation_sent_at)
                <div style="margin-top:10px;padding:8px 12px;background:#FEF3C7;border-radius:8px;font-size:12px;color:#92400E;text-align:center;">
                    <i class="bi bi-info-circle me-1"></i>
                    Terakhir dikirim: {{ \Carbon\Carbon::parse($interview->invitation_sent_at)->locale('id')->isoFormat('D MMM Y · HH:mm') }}
                </div>
                @endif
            </form>
        </div>
    </div>
</div>

{{-- ── KANAN: Preview Email ── --}}
<div class="col-lg-7">
    <div style="margin-bottom:10px;display:flex;align-items:center;gap:8px;">
        <div style="width:8px;height:8px;border-radius:50%;background:#059669;"></div>
        <span style="font-size:12px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.8px;">Preview Email</span>
    </div>

    <div style="border:1.5px solid #E2E8F0;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.06);">
        {{-- Email client header bar --}}
        <div style="background:#F1F5F9;padding:10px 16px;display:flex;align-items:center;gap:8px;border-bottom:1px solid #E2E8F0;">
            <div style="width:12px;height:12px;border-radius:50%;background:#EF4444;"></div>
            <div style="width:12px;height:12px;border-radius:50%;background:#F59E0B;"></div>
            <div style="width:12px;height:12px;border-radius:50%;background:#10B981;"></div>
            <div style="flex:1;background:#fff;border-radius:6px;padding:4px 12px;font-size:11.5px;color:#94A3B8;margin-left:8px;">
                🔒 Undangan Interview HR — {{ $job->title ?? '-' }}
            </div>
        </div>

        {{-- Email meta --}}
        <div style="background:#FAFAFA;padding:12px 20px;border-bottom:1px solid #F1F5F9;font-size:12px;color:#64748B;">
            <div><strong style="color:#374151;">Dari:</strong> {{ config('mail.from.name', 'RecruitSys') }} &lt;{{ config('mail.from.address', 'hr@company.com') }}&gt;</div>
            <div style="margin-top:3px;"><strong style="color:#374151;">Kepada:</strong> <span id="previewKepada">{{ $user->name }}</span> &lt;<span id="previewEmailMeta">{{ $user->email }}</span>&gt;</div>
            <div style="margin-top:3px;"><strong style="color:#374151;">Subjek:</strong> 🎙️ Undangan Interview HR — {{ $job->title ?? '-' }}</div>
        </div>

        {{-- Email body preview --}}
        <div style="background:#F0F4F8;padding:20px;">
            <div style="max-width:100%;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08);">
                {{-- Header --}}
                <div style="background:linear-gradient(135deg,#4C1D95,#7C3AED);padding:28px 32px;text-align:center;">
                    @if(isset($logoUrl) && $logoUrl)
                    <div style="margin-bottom:14px;">
                        <img src="{{ $logoUrl }}" alt="Logo"
                             style="max-height:52px;max-width:160px;object-fit:contain;filter:brightness(0) invert(1);opacity:.9;">
                    </div>
                    @else
                    <div style="font-size:42px;margin-bottom:10px;">🎙️</div>
                    @endif
                    <div style="color:#fff;font-size:20px;font-weight:800;">Undangan Interview HR</div>
                    <div style="color:rgba(255,255,255,.7);font-size:13px;margin-top:4px;">Selamat! Anda berhasil lolos ke tahap Interview HR</div>
                </div>
                {{-- Body --}}
                <div style="padding:28px 32px;">
                    <div style="font-size:15px;font-weight:600;color:#1E293B;margin-bottom:14px;">Yth. <span id="previewNama">{{ $user->name }}</span>,</div>
                    <p style="font-size:13.5px;color:#475569;line-height:1.75;margin-bottom:18px;">
                        Kami dengan senang hati mengundang Anda untuk mengikuti sesi <strong>Interview HR</strong>
                        dalam proses rekrutmen <strong>{{ $job->title ?? '-' }}</strong>
                        di <strong>{{ $job->company->name ?? 'Perusahaan Kami' }}</strong>.
                    </p>

                    {{-- Info card --}}
                    <div style="background:#F5F3FF;border:1.5px solid #DDD6FE;border-radius:12px;padding:18px 22px;margin-bottom:18px;">
                        <div style="display:flex;align-items:flex-start;gap:12px;padding:8px 0;border-bottom:1px solid #EDE9FE;">
                            <span style="font-size:18px;">💼</span>
                            <div>
                                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#7C3AED;">Posisi</div>
                                <div style="font-size:13.5px;font-weight:600;color:#1E293B;">{{ $job->title ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:flex-start;gap:12px;padding:8px 0;border-bottom:1px solid #EDE9FE;">
                            <span style="font-size:18px;">📅</span>
                            <div>
                                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#7C3AED;">Tanggal & Waktu</div>
                                <div style="font-size:13.5px;font-weight:600;color:#1E293B;">
                                    {{ \Carbon\Carbon::parse($interview->scheduled_at)->locale('id')->isoFormat('dddd, D MMMM Y · HH:mm') }} WIB
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:flex-start;gap:12px;padding:8px 0;">
                            <span style="font-size:18px;">📍</span>
                            <div>
                                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#7C3AED;">Lokasi</div>
                                @if($isOnline)
                                    <div style="font-size:13px;font-weight:600;color:#1E293B;">{{ $isTeams ? 'Microsoft Teams' : ($isZoom ? 'Zoom Meeting' : 'Online Meeting') }}</div>
                                    <a href="{{ $loc }}" style="display:inline-flex;align-items:center;gap:5px;margin-top:6px;padding:6px 14px;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">
                                        {{ $isTeams ? '🔵 Buka MS Teams' : ($isZoom ? '🟣 Buka Zoom' : '🔗 Buka Link') }}
                                    </a>
                                @else
                                    <div style="font-size:13.5px;font-weight:600;color:#1E293B;">{{ $loc }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Catatan tambahan (live preview) --}}
                    <div id="previewNotesWrap" style="{{ $defaultNotes ? '' : 'display:none;' }}">
                        <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:14px 18px;margin-bottom:18px;">
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#D97706;margin-bottom:6px;">📝 Catatan</div>
                            <div id="previewNotesText" style="font-size:13.5px;color:#92400E;line-height:1.65;white-space:pre-wrap;">{{ $defaultNotes }}</div>
                        </div>
                    </div>

                    <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:14px 18px;margin-bottom:18px;">
                        <div style="font-size:13px;color:#92400E;line-height:1.7;">
                            <strong>📌 Persiapan Interview:</strong><br>
                            Pastikan Anda hadir tepat waktu. Siapkan dokumen identitas dan portofolio yang relevan. Jika ada kendala, segera hubungi tim HRD kami.
                        </div>
                    </div>

                    <p style="font-size:13px;color:#475569;">Kami berharap dapat bertemu dengan Anda. Semoga sukses! 🍀</p>
                </div>
                {{-- Footer --}}
                <div style="background:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 32px;text-align:center;font-size:11.5px;color:#94A3B8;">
                    Email ini dikirim otomatis oleh sistem rekrutmen<br>
                    <strong style="color:#7C3AED;">{{ config('app.name', 'RecruitSys') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

</div>{{-- end row --}}
</div>
</div>

@push('scripts')
<script>
function updatePreviewNama(val) {
    const nama = val.trim() || '(Nama Kandidat)';
    const el1 = document.getElementById('previewNama');
    const el2 = document.getElementById('previewKepada');
    const form = document.getElementById('formNama');
    if (el1) el1.textContent = nama;
    if (el2) el2.textContent = nama;
    if (form) form.value = val;
}

function updatePreviewEmail(val) {
    const el = document.getElementById('previewEmailMeta');
    const form = document.getElementById('formEmail');
    if (el) el.textContent = val.trim() || '(email@kandidat.com)';
    if (form) form.value = val;
}

function updatePreviewNotes(val) {
    const wrap = document.getElementById('previewNotesWrap');
    const text = document.getElementById('previewNotesText');
    if (val.trim()) {
        wrap.style.display = 'block';
        text.textContent = val;
    } else {
        wrap.style.display = 'none';
    }
}

document.getElementById('sendBtn').addEventListener('click', function() {
    this.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
    this.disabled = true;
});
</script>
@endpush
@endsection