@extends('layouts.app')
@section('title','Jadwalkan Interview')
@section('page-title','Jadwalkan Interview')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        @if($applications->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <div style="width:72px;height:72px;border-radius:50%;background:#FEF3C7;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="bi bi-people" style="font-size:30px;color:#92400E;"></i>
                </div>
                <h5 style="font-weight:700;margin-bottom:8px;">Belum Ada Kandidat</h5>
                <p style="color:#64748B;font-size:14px;">Belum ada kandidat yang lolos tahap screening.<br>Lakukan screening terlebih dahulu.</p>
                <a href="{{ route('hrd.screening') }}" class="btn btn-primary mt-2">Pergi ke Screening</a>
            </div>
        </div>
        @else

        <div class="card">
            <div class="card-header" style="background:linear-gradient(135deg,#2563EB,#7C3AED);border-radius:12px 12px 0 0;padding:20px 24px;">
                <h5 class="mb-0 text-white fw-bold"><i class="bi bi-calendar-plus me-2"></i>Form Jadwal Interview</h5>
                <div style="font-size:13px;color:rgba(255,255,255,.7);margin-top:4px;">Kandidat di bawah adalah yang sudah lolos tahap screening</div>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                <div class="alert border-0 rounded-3 mb-4" style="background:#D1FAE5;color:#065F46;font-size:14px;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('hrd.interview.schedule') }}">
                    @csrf
                    <div class="row g-3">

                        {{-- Kandidat --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Kandidat <span class="text-danger">*</span></label>
                            <select name="application_id" class="form-select" required onchange="updateCandidateInfo(this)">
                                <option value="">Pilih kandidat yang lolos screening...</option>
                                @foreach($applications as $app)
                                <option value="{{ $app->id }}"
                                    data-name="{{ $app->user->name }}"
                                    data-email="{{ $app->user->email ?? 'Tidak ada email' }}"
                                    data-job="{{ $app->job->title ?? '-' }}"
                                    data-has-email="{{ $app->user->email ? '1' : '0' }}">
                                    {{ $app->user->name }} — {{ $app->job->title ?? '-' }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Info Kandidat (muncul setelah pilih) --}}
                        <div class="col-12" id="candidateInfoBox" style="display:none;">
                            <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background:#EFF6FF;border:1px solid #BFDBFE;">
                                <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#7C3AED);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;font-weight:700;font-size:18px;" id="candidateAvatar">?</div>
                                <div>
                                    <div style="font-size:14px;font-weight:700;" id="candidateName">-</div>
                                    <div style="font-size:12.5px;color:#64748B;"><i class="bi bi-envelope me-1"></i><span id="candidateEmail">-</span></div>
                                    <div style="font-size:12.5px;color:#2563EB;font-weight:500;"><i class="bi bi-briefcase me-1"></i><span id="candidateJob">-</span></div>
                                </div>
                                <div class="ms-auto" id="emailBadge" style="display:none;">
                                    <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;"><i class="bi bi-envelope-check me-1"></i>Email tersedia</span>
                                </div>
                                <div class="ms-auto" id="noEmailBadge" style="display:none;">
                                    <span style="background:#FEE2E2;color:#991B1B;font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;"><i class="bi bi-envelope-x me-1"></i>Tidak ada email</span>
                                </div>
                            </div>
                        </div>

                        {{-- Tanggal & Tipe --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal & Waktu <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" required min="{{ now()->format('Y-m-d\TH:i') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tipe Interview <span class="text-danger">*</span></label>
                            <select name="interview_type" class="form-select" required>
                                <option value="">Pilih tipe</option>
                                <option value="hr">HR Interview</option>
                                <option value="technical">Technical Interview</option>
                                <option value="user">User Interview</option>
                                <option value="final">Final Interview</option>
                                <option value="panel">Panel Interview</option>
                            </select>
                        </div>

                        {{-- Lokasi: Offline / Online (Zoom / Teams / Meet) --}}
                        <div class="col-12">
                            @include('hrd.nonstaff._location-picker', ['idx' => 'legacy-iv-create'])
                        </div>

                        {{-- Catatan --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan untuk Kandidat</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Informasi tambahan yang akan dikirim ke kandidat (dokumen yang perlu dibawa, dress code, dll)..."></textarea>
                        </div>

                        {{-- EMAIL NOTIFIKASI --}}
                        <div class="col-12">
                            <div class="p-4 rounded-3" style="background:#F8FAFC;border:2px dashed #E2E8F0;" id="emailSection">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="form-check" style="margin-top:2px;">
                                        <input type="checkbox" name="send_email" id="sendEmailCheck" class="form-check-input" value="1" checked style="width:18px;height:18px;cursor:pointer;">
                                    </div>
                                    <div class="flex-grow-1">
                                        <label for="sendEmailCheck" style="font-size:14px;font-weight:700;cursor:pointer;color:#0F172A;">
                                            <i class="bi bi-envelope-fill text-primary me-2"></i>Kirim Email Notifikasi ke Kandidat
                                        </label>
                                        <p style="font-size:13px;color:#64748B;margin-top:4px;margin-bottom:0;line-height:1.6;">
                                            Kandidat akan menerima email berisi detail jadwal interview, lokasi/link meeting, dan catatan persiapan.
                                        </p>
                                        {{-- Preview email --}}
                                        <div id="emailPreview" class="mt-3 p-3 rounded-3" style="background:#EFF6FF;border:1px solid #BFDBFE;display:none;">
                                            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#1D4ED8;margin-bottom:8px;">Preview Email yang Akan Dikirim:</div>
                                            <div style="font-size:13px;color:#1E40AF;">
                                                <div><strong>Kepada:</strong> <span id="previewEmail">-</span></div>
                                                <div><strong>Subject:</strong> 📅 Undangan Interview — <span id="previewJob">-</span></div>
                                                <div style="margin-top:6px;color:#64748B;">Berisi: detail jadwal, lokasi, tipe interview, catatan HRD, dan tips persiapan.</div>
                                            </div>
                                        </div>
                                        <div id="noEmailWarning" class="mt-3 p-3 rounded-3" style="background:#FEF3C7;border:1px solid #FDE68A;display:none;">
                                            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                                            <span style="font-size:13px;color:#92400E;">Kandidat ini tidak memiliki email terdaftar. Email tidak dapat dikirim.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('hrd.interview') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary px-5" style="font-size:15px;font-weight:600;">
                            <i class="bi bi-calendar-check me-2"></i>Jadwalkan Interview
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function updateCandidateInfo(select) {
    const opt = select.options[select.selectedIndex];
    const box = document.getElementById('candidateInfoBox');

    if (!select.value) {
        box.style.display = 'none';
        document.getElementById('emailPreview').style.display = 'none';
        document.getElementById('noEmailWarning').style.display = 'none';
        return;
    }

    const name     = opt.dataset.name;
    const email    = opt.dataset.email;
    const job      = opt.dataset.job;
    const hasEmail = opt.dataset.hasEmail === '1';

    document.getElementById('candidateName').textContent   = name;
    document.getElementById('candidateEmail').textContent  = email;
    document.getElementById('candidateJob').textContent    = job;
    document.getElementById('candidateAvatar').textContent = name.charAt(0).toUpperCase();
    document.getElementById('previewEmail').textContent    = email;
    document.getElementById('previewJob').textContent      = job;

    document.getElementById('emailBadge').style.display    = hasEmail ? 'block' : 'none';
    document.getElementById('noEmailBadge').style.display  = hasEmail ? 'none' : 'block';
    document.getElementById('sendEmailCheck').disabled     = !hasEmail;

    if (hasEmail && document.getElementById('sendEmailCheck').checked) {
        document.getElementById('emailPreview').style.display   = 'block';
        document.getElementById('noEmailWarning').style.display = 'none';
    } else if (!hasEmail) {
        document.getElementById('emailPreview').style.display   = 'none';
        document.getElementById('noEmailWarning').style.display = 'block';
        document.getElementById('sendEmailCheck').checked       = false;
    }

    box.style.display = 'flex';
}

document.getElementById('sendEmailCheck').addEventListener('change', function() {
    const hasEmail = document.getElementById('emailBadge').style.display !== 'none';
    document.getElementById('emailPreview').style.display   = (this.checked && hasEmail) ? 'block' : 'none';
    document.getElementById('noEmailWarning').style.display = (!hasEmail) ? 'block' : 'none';
});
</script>
@endpush
@endsection
