@extends('layouts.app')
@section('title','Kirim Undangan Assessment')
@section('page-title','Staff — Kirim Undangan Assessment')
@section('content')
@php $currentStep=2; @endphp
@include('hrd.staff._flow')

<div class="row justify-content-center">
<div class="col-lg-7">

{{-- Info Kandidat --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#D97706,#92400E);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;flex-shrink:0;">
                {{ substr($assessment->application->user->name,0,1) }}
            </div>
            <div>
                <div style="font-size:16px;font-weight:700;">{{ $assessment->application->user->name }}</div>
                <div style="font-size:13px;color:#64748B;">{{ $assessment->application->job->title ?? '-' }}</div>
                <div style="font-size:12px;color:#94A3B8;margin-top:2px;">
                    {{ $assessment->title ?? 'Assessment' }} · {{ $assessment->assessment_type ?? '' }}
                    @if($assessment->scheduled_at)
                    · {{ \Carbon\Carbon::parse($assessment->scheduled_at)->translatedFormat('l, d F Y') }}
                    · {{ \Carbon\Carbon::parse($assessment->scheduled_at)->format('H:i') }} WIB
                    @endif
                    @if($assessment->location) · {{ $assessment->location }} @endif
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $nama       = $assessment->application->user->name;
    $posisi     = $assessment->application->job->title ?? '-';
    $namaAs     = $assessment->title ?? 'Assessment';
    $jenisAs    = $assessment->assessment_type ?? '-';
    $tgl        = $assessment->scheduled_at ? \Carbon\Carbon::parse($assessment->scheduled_at)->translatedFormat('l, d F Y') : '-';
    $jam        = $assessment->scheduled_at ? \Carbon\Carbon::parse($assessment->scheduled_at)->format('H:i') : '-';
    $lokasi     = $assessment->location ?? ($assessment->application->job->company->name ?? 'Kantor');
    $perusahaan = $assessment->application->job->company->name ?? 'Perusahaan';
    $emailTo    = $assessment->application->user->email ?? '';
    $phone      = $assessment->application->user->profile?->phone ?? '';
    $waNum      = preg_replace('/[^0-9]/','', $phone);
    if(str_starts_with($waNum,'0')) $waNum = '62'.substr($waNum,1);
    $waDefault  = "Assalamualaikum Wr. Wb.\n\nKepada Yth. {$nama}\n\nKami dari Tim Rekrutmen {$perusahaan} mengundang Anda untuk Assessment:\n\n- Assessment : {$namaAs}\n- Jenis      : {$jenisAs}\n- Tanggal    : {$tgl}\n- Waktu      : {$jam} WIB\n- Lokasi     : {$lokasi}\n\nPersiapan:\n- KTP/identitas asli\n- Alat tulis\n- Hadir 15 menit lebih awal\n\nMohon konfirmasi kehadiran.\n\nTerima kasih,\n{$perusahaan}";
    $emailSubj  = "[{$perusahaan}] Undangan Assessment - {$posisi}";
    $emailBody  = "Yth. {$nama},\n\nKami mengundang Anda untuk mengikuti Assessment:\n\nAssessment : {$namaAs}\nJenis      : {$jenisAs}\nTanggal    : {$tgl}\nWaktu      : {$jam} WIB\nLokasi     : {$lokasi}\n\nMohon hadir tepat waktu.\n\nHormat kami,\n{$perusahaan}";
@endphp

<ul class="nav nav-tabs mb-0" id="udTabs">
    <li class="nav-item">
        <a class="nav-link active fw-bold" href="#tab-wa" data-bs-toggle="tab" style="color:#25D366;border-radius:10px 10px 0 0;">
            <i class="bi bi-whatsapp me-1"></i>WhatsApp
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link fw-bold" href="#tab-email" data-bs-toggle="tab" style="color:#D97706;border-radius:10px 10px 0 0;">
            <i class="bi bi-envelope-fill me-1"></i>Email
        </a>
    </li>
</ul>

<div class="tab-content">

{{-- WA Tab --}}
<div class="tab-pane fade show active" id="tab-wa">
<div class="card" style="border-radius:0 10px 10px 10px;border-top:none;">
    <div class="card-body">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:8px;">Preview Pesan</div>
        <div style="background:#ECE5DD;border-radius:12px;padding:14px;margin-bottom:16px;">
            <div style="background:#fff;border-radius:0 12px 12px 12px;padding:12px 14px;box-shadow:0 1px 2px rgba(0,0,0,.08);">
                <pre id="wa-preview-text" style="font-family:inherit;font-size:13px;white-space:pre-wrap;word-break:break-word;margin:0;line-height:1.7;color:#111;">{{ $waDefault }}</pre>
                <div style="text-align:right;font-size:11px;color:#94A3B8;margin-top:6px;">✓✓</div>
            </div>
        </div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:6px;">Edit Pesan</div>
        <textarea id="wa-msg" rows="10" style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 14px;font-size:13px;font-family:inherit;resize:vertical;line-height:1.7;outline:none;box-sizing:border-box;"
            oninput="document.getElementById('wa-preview-text').textContent=this.value"
            onfocus="this.style.borderColor='#25D366'" onblur="this.style.borderColor='#E2E8F0'">{{ $waDefault }}</textarea>
        @if(!$waNum)
        <div class="mt-3 p-3 rounded-3" style="background:#FEF2F2;border:1.5px solid #FECACA;">
            <div style="font-size:13px;color:#DC2626;"><i class="bi bi-exclamation-triangle me-2"></i>Nomor HP tidak tersedia. Gunakan tombol <strong>Salin Pesan</strong>.</div>
        </div>
        @endif
        <div class="d-flex gap-2 mt-3">
            <button type="button" onclick="salinWA()" class="btn btn-outline-secondary" style="border-radius:9px;">
                <i class="bi bi-clipboard me-1"></i>Salin Pesan
            </button>
            @if($waNum)
            <a id="wa-send-btn" href="https://wa.me/{{ $waNum }}?text={{ urlencode($waDefault) }}" target="_blank"
               onclick="updateWALink(this)" class="btn fw-bold flex-fill" style="background:#25D366;color:#fff;border-radius:9px;">
                <i class="bi bi-whatsapp me-1"></i>Buka WhatsApp
            </a>
            @endif
            <a href="{{ route('hrd.staff.assessment') }}" class="btn btn-outline-secondary ms-auto" style="border-radius:9px;">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>
</div>

{{-- Email Tab --}}
<div class="tab-pane fade" id="tab-email">
<div class="card" style="border-radius:0 10px 10px 10px;border-top:none;">
    <div class="card-body">
        <form id="form-kirim-email" method="POST" action="{{ route('hrd.staff.assessment.kirim-undangan', $assessment) }}">
            @csrf
            <input type="hidden" name="email_to" id="hidden-email-to" value="{{ $emailTo }}">
            <input type="hidden" name="email_subject" id="hidden-email-subj" value="{{ $emailSubj }}">
            <input type="hidden" name="email_body" id="hidden-email-body" value="{{ $emailBody }}">
        </form>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;">Kepada</label>
                <input type="email" id="email-to" value="{{ $emailTo }}" class="form-control" style="border-radius:9px;" placeholder="email@kandidat.com">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;">Subjek</label>
                <input type="text" id="email-subj" value="{{ $emailSubj }}" class="form-control" style="border-radius:9px;">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;">Isi Email</label>
                <textarea id="email-body" rows="8" class="form-control" style="border-radius:9px;font-size:13px;line-height:1.7;">{{ $emailBody }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="button" onclick="salinEmail()" class="btn btn-outline-secondary" style="border-radius:9px;">
                    <i class="bi bi-clipboard me-1"></i>Salin Isi
                </button>
                <button type="submit" form="form-kirim-email" class="btn fw-bold flex-fill" style="background:#D97706;color:#fff;border-radius:9px;">
                    <i class="bi bi-send me-1"></i>Kirim Email Sekarang
                </button>
                <a href="{{ route('hrd.staff.assessment') }}" class="btn btn-outline-secondary ms-auto" style="border-radius:9px;">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
</div>

</div>
</div>
</div>

@push('scripts')
<script>
function salinWA(){
    navigator.clipboard.writeText(document.getElementById('wa-msg').value).then(function(){
        var btn=event.target.closest('button'),orig=btn.innerHTML;
        btn.innerHTML='<i class="bi bi-check2 me-1"></i>Tersalin!';btn.style.color='#059669';
        setTimeout(function(){btn.innerHTML=orig;btn.style.color='';},2000);
    });
}
function updateWALink(el){
    el.href=el.href.split('?')[0]+'?text='+encodeURIComponent(document.getElementById('wa-msg').value);
}
function salinEmail(){
    navigator.clipboard.writeText(document.getElementById('email-body').value).then(function(){
        var btn=event.target.closest('button'),orig=btn.innerHTML;
        btn.innerHTML='<i class="bi bi-check2 me-1"></i>Tersalin!';btn.style.color='#059669';
        setTimeout(function(){btn.innerHTML=orig;btn.style.color='';},2000);
    });
}
document.getElementById('form-kirim-email').addEventListener('submit',function(){
    document.getElementById('hidden-email-to').value=document.getElementById('email-to').value;
    document.getElementById('hidden-email-subj').value=document.getElementById('email-subj').value;
    document.getElementById('hidden-email-body').value=document.getElementById('email-body').value;
});
</script>
@endpush
@endsection
