@extends('layouts.app')
@section('title','Kirim Undangan Interview')
@section('page-title','Staff — Kirim Undangan Interview')
@section('content')
@php $currentStep=1; @endphp
@include('hrd.staff._flow')

<div class="row justify-content-center">
<div class="col-lg-7">

{{-- Info Kandidat --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,{{ $interview->interview_type==='hr' ? '#7C3AED,#4C1D95' : '#059669,#065F46' }});color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;flex-shrink:0;">
                {{ substr($interview->application->user->name,0,1) }}
            </div>
            <div>
                <div style="font-size:16px;font-weight:700;">{{ $interview->application->user->name }}</div>
                <div style="font-size:13px;color:#64748B;">{{ $interview->application->job->title ?? '-' }}</div>
                <div style="font-size:12px;color:#94A3B8;margin-top:2px;">
                    Interview {{ strtoupper($interview->interview_type) }} ·
                    {{ $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->translatedFormat('l, d F Y') : '-' }}
                    · {{ $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->format('H:i') : '' }} WIB
                    @if($interview->location) · {{ $interview->location }} @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabs --}}
<ul class="nav nav-tabs mb-0" id="udTabs" style="border-bottom:none;">
    <li class="nav-item">
        <a class="nav-link active fw-bold" href="#tab-wa" data-bs-toggle="tab"
           style="color:#25D366;border-radius:10px 10px 0 0;">
            <i class="bi bi-whatsapp me-1"></i>WhatsApp
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link fw-bold" href="#tab-email" data-bs-toggle="tab"
           style="color:#2563EB;border-radius:10px 10px 0 0;">
            <i class="bi bi-envelope-fill me-1"></i>Email
        </a>
    </li>
</ul>

<div class="tab-content">

{{-- ── TAB WHATSAPP ── --}}
<div class="tab-pane fade show active" id="tab-wa">
<div class="card" style="border-radius:0 10px 10px 10px;border-top:none;">
    <div class="card-body">

        @php
            $nama    = $interview->application->user->name;
            $posisi  = $interview->application->job->title ?? '-';
            $tipe    = strtoupper($interview->interview_type);
            $tgl     = $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->translatedFormat('l, d F Y') : '-';
            $jam     = $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->format('H:i') : '-';
            $lokasi  = $interview->location ?? ($interview->application->job->company->name ?? 'Kantor');
            $perusahaan = $interview->application->job->company->name ?? 'Perusahaan';
            $phone   = $interview->application->user->profile?->phone ?? '';
            $waNum   = preg_replace('/[^0-9]/','', $phone);
            if (str_starts_with($waNum,'0')) $waNum = '62'.substr($waNum,1);
            $waDefault = "Assalamualaikum Wr. Wb.\n\nKepada Yth. {$nama}\n\nKami dari Tim Rekrutmen {$perusahaan} mengundang Anda untuk mengikuti sesi Interview {$tipe}:\n\n- Posisi  : {$posisi}\n- Tanggal : {$tgl}\n- Waktu   : {$jam} WIB\n- Lokasi  : {$lokasi}\n\nPersiapan:\n- KTP/identitas asli\n- CV terbaru\n- Berpakaian rapi\n\nMohon konfirmasi kehadiran dengan membalas pesan ini.\n\nTerima kasih,\n{$perusahaan}";
        @endphp

        {{-- Preview bubble WA --}}
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:8px;">Preview Pesan</div>
        <div style="background:#ECE5DD;border-radius:12px;padding:14px;margin-bottom:16px;">
            <div style="background:#fff;border-radius:0 12px 12px 12px;padding:12px 14px;box-shadow:0 1px 2px rgba(0,0,0,.08);">
                <pre id="wa-preview-text" style="font-family:inherit;font-size:13px;white-space:pre-wrap;word-break:break-word;margin:0;line-height:1.7;color:#111;">{{ $waDefault }}</pre>
                <div style="text-align:right;font-size:11px;color:#94A3B8;margin-top:6px;">✓✓</div>
            </div>
        </div>

        {{-- Edit pesan --}}
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:6px;">Edit Pesan</div>
        <textarea id="wa-msg" rows="10"
            style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 14px;font-size:13px;font-family:inherit;resize:vertical;line-height:1.7;outline:none;box-sizing:border-box;"
            oninput="document.getElementById('wa-preview-text').textContent=this.value"
            onfocus="this.style.borderColor='#25D366'" onblur="this.style.borderColor='#E2E8F0'">{{ $waDefault }}</textarea>

        @if(!$waNum)
        <div class="mt-3 p-3 rounded-3" style="background:#FEF2F2;border:1.5px solid #FECACA;">
            <div style="font-size:13px;color:#DC2626;"><i class="bi bi-exclamation-triangle me-2"></i>Nomor HP kandidat tidak tersedia. Gunakan tombol <strong>Salin Pesan</strong>.</div>
        </div>
        @endif

        <div class="d-flex gap-2 mt-3">
            <button type="button" onclick="salinWA()" class="btn btn-outline-secondary" style="border-radius:9px;">
                <i class="bi bi-clipboard me-1"></i>Salin Pesan
            </button>
            @if($waNum)
            <a id="wa-send-btn" href="https://wa.me/{{ $waNum }}?text={{ urlencode($waDefault) }}"
               target="_blank" onclick="updateWALink(this)"
               class="btn fw-bold flex-fill" style="background:#25D366;color:#fff;border-radius:9px;">
                <i class="bi bi-whatsapp me-1"></i>Buka WhatsApp
            </a>
            @endif
            <a href="{{ route('hrd.staff.interview-new') }}" class="btn btn-outline-secondary ms-auto" style="border-radius:9px;">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>
</div>

{{-- ── TAB EMAIL ── --}}
<div class="tab-pane fade" id="tab-email">
<div class="card" style="border-radius:0 10px 10px 10px;border-top:none;">
    <div class="card-body">
        @php
            $emailTo   = $interview->application->user->email ?? '';
            $emailSubj = "[{$perusahaan}] Undangan Interview {$tipe} - {$posisi}";
            $emailBody = "Yth. {$nama},\n\nDengan hormat,\n\nKami dari Tim Rekrutmen {$perusahaan} mengundang Anda untuk mengikuti Interview {$tipe}:\n\nPosisi  : {$posisi}\nTanggal : {$tgl}\nWaktu   : {$jam} WIB\nLokasi  : {$lokasi}\n\nMohon hadir tepat waktu dan membawa:\n- KTP/identitas asli\n- CV terbaru\n\nKonfirmasi kehadiran dengan membalas email ini.\n\nHormat kami,\n{$perusahaan}";
        @endphp

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;">Kepada</label>
                <input type="email" id="email-to" value="{{ $emailTo }}" class="form-control"
                    style="border-radius:9px;" placeholder="email@kandidat.com">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;">Subjek</label>
                <input type="text" id="email-subj" value="{{ $emailSubj }}" class="form-control" style="border-radius:9px;">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;">Isi Email</label>
                <textarea id="email-body" name="body" rows="10" class="form-control" style="border-radius:9px;font-size:13px;line-height:1.7;">{{ $emailBody }}</textarea>
            </div>
            <form id="form-kirim-email" method="POST" action="{{ route('hrd.staff.interview.kirim-undangan', $interview) }}">
                @csrf
                <input type="hidden" name="email_to" id="hidden-email-to" value="{{ $emailTo }}">
                <input type="hidden" name="email_subject" id="hidden-email-subj" value="{{ $emailSubj }}">
                <input type="hidden" name="email_body" id="hidden-email-body" value="{{ $emailBody }}">
            </form>
            <div class="col-12 d-flex gap-2">
                <button type="button" onclick="salinEmail()" class="btn btn-outline-secondary" style="border-radius:9px;">
                    <i class="bi bi-clipboard me-1"></i>Salin Isi
                </button>
                <button type="submit" form="form-kirim-email" class="btn fw-bold flex-fill" style="background:#2563EB;color:#fff;border-radius:9px;">
                    <i class="bi bi-send me-1"></i>Kirim Email Sekarang
                </button>
                <a href="{{ route('hrd.staff.interview-new') }}" class="btn btn-outline-secondary ms-auto" style="border-radius:9px;">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
</div>

</div>{{-- end tab-content --}}
</div>
</div>

@push('scripts')
<script>
function salinWA() {
    var txt = document.getElementById('wa-msg').value;
    navigator.clipboard.writeText(txt).then(function() {
        var btn = event.target.closest('button');
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
        btn.style.color = '#059669';
        setTimeout(function(){ btn.innerHTML = orig; btn.style.color = ''; }, 2000);
    });
}
function updateWALink(el) {
    var msg = document.getElementById('wa-msg').value;
    el.href = el.href.split('?')[0] + '?text=' + encodeURIComponent(msg);
}
function salinEmail() {
    var txt = document.getElementById('email-body').value;
    navigator.clipboard.writeText(txt).then(function() {
        var btn = event.target.closest('button');
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
        btn.style.color = '#059669';
        setTimeout(function(){ btn.innerHTML = orig; btn.style.color = ''; }, 2000);
    });
}
document.getElementById('form-kirim-email').addEventListener('submit', function() {
    document.getElementById('hidden-email-to').value   = document.getElementById('email-to').value;
    document.getElementById('hidden-email-subj').value = document.getElementById('email-subj').value;
    document.getElementById('hidden-email-body').value = document.getElementById('email-body').value;
});
</script>
@endpush
@endsection
