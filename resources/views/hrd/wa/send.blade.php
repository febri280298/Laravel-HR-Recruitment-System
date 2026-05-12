{{-- resources/views/hrd/wa/send.blade.php --}}
@extends('layouts.app')

@section('title', 'Kirim WA Manual')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('hrd.wa.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 fw-semibold">Kirim WA Manual</h4>
            <p class="text-muted small mb-0">Template pesan otomatis dipilih sesuai tahap seleksi pelamar</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Data pelamar & template di-embed sebagai JSON untuk JS --}}
    <script>
    const applicantData = {!! $applicantJson !!};

    const statusTemplateMap = {
        'applied'               : 'application_received',
        'doc_screening'         : 'ns_doc_screening_passed',
        'doc_screening_passed'  : 'ns_pre_interview_scheduled',
        'pre_interview_passed'  : 'ns_interview_user_scheduled',
        'interview_user_passed' : 'ns_psikotest_assigned',
        'psikotest_passed'      : 'ns_interview_hr_scheduled',
        'interview_passed'      : 'ns_medical_scheduled',
        'medical_passed'        : 'ns_contract_issued',
        'screening_passed'      : 'st_interview_hr_scheduled',
        'interview_hr_passed'   : 'st_interview_user_scheduled',
        'assessment_passed'     : 'st_medical_scheduled',
        'staff_medical_passed'  : 'st_offering_sent',
        'offering_accepted'     : 'st_contract_sign_request',
        'hired'                 : 'st_hired',
        'rejected'              : 'ns_doc_screening_rejected',
    };

    const templateData = {!! $templateJson !!};
    </script>

    <div class="row g-4">

        {{-- FORM KIRIM --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">Pesan WA</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('hrd.wa.send.submit') }}" method="POST" id="sendForm">
                        @csrf

                        {{-- Pilih Pelamar --}}
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Pelamar <span class="text-danger">*</span></label>
                            <select name="application_id" id="applicationSelect" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Pelamar --</option>
                                @foreach($applications as $app)
                                <option value="{{ $app->id }}" {{ request('application_id') == $app->id ? 'selected' : '' }}>
                                    {{ $app->user->name }} — {{ $app->job?->title ?? '-' }}
                                </option>
                                @endforeach
                            </select>
                            <div id="applicantInfo" class="mt-2 p-2 rounded d-none"
                                 style="background:#F8FAFC;border:1px solid #E2E8F0;font-size:12px;">
                                <div class="d-flex gap-3 flex-wrap">
                                    <span><i class="bi bi-phone text-muted me-1"></i><span id="infoPhone">-</span></span>
                                    <span><i class="bi bi-briefcase text-muted me-1"></i><span id="infoPosisi">-</span></span>
                                    <span><i class="bi bi-tag text-muted me-1"></i>
                                        <span id="infoStatus" class="badge bg-light text-dark border" style="font-size:10px;"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Template otomatis --}}
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Template Pesan</label>
                            <div id="templateInfo" class="p-2 rounded d-none"
                                 style="background:#ECFDF5;border:1px solid #A7F3D0;font-size:12px;color:#065F46;">
                                <i class="bi bi-lightning-fill me-1"></i>
                                Otomatis: <strong id="templateName">-</strong>
                                <button type="button" class="btn btn-link btn-sm py-0 px-1 ms-1 text-muted"
                                        onclick="gantiTemplate()" style="font-size:11px;">Ganti</button>
                            </div>
                            <div id="noTemplateInfo" class="p-2 rounded d-none"
                                 style="background:#FEF3C7;border:1px solid #FDE68A;font-size:12px;color:#92400E;">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Tidak ada template untuk status ini. Tulis pesan manual.
                            </div>
                            <select id="templateSelect" class="form-select form-select-sm mt-2 d-none">
                                <option value="">-- Pilih template lain --</option>
                                @foreach($templates as $tpl)
                                <option value="{{ $tpl->event }}" data-body="{{ $tpl->body }}" data-name="{{ $tpl->name }}">
                                    {{ $tpl->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Isi Pesan --}}
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Isi Pesan <span class="text-danger">*</span></label>
                            <textarea name="message" id="messageBody" class="form-control form-control-sm"
                                      rows="9" required
                                      placeholder="Pilih pelamar — pesan otomatis terisi sesuai tahap seleksi..."></textarea>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted" style="font-size:11px">Bisa diedit sebelum dikirim</span>
                                <span id="charCount" class="text-muted" style="font-size:11px">0 / 4096</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-send-fill me-1"></i> Kirim WA Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- DAFTAR PELAMAR --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-semibold">Pilih dari Daftar Pelamar</h6>
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Cari nama..." value="{{ request('search') }}" style="width:160px">
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
                    </form>
                </div>
                <div class="card-body p-0">
                    @forelse($applications as $app)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}"
                         id="row-{{ $app->id }}" style="transition:background .2s;">
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-medium small">{{ $app->user->name }}</p>
                            <p class="mb-0 text-muted" style="font-size:11px">
                                {{ $app->job?->title ?? '-' }}
                                &mdash; {{ $app->user->profile?->phone ?? 'No HP tidak ada' }}
                            </p>
                        </div>
                        <span class="badge bg-light text-dark border" style="font-size:10px">{{ $app->status }}</span>
                        <button type="button" class="btn btn-outline-primary btn-sm"
                                onclick="pilihPelamar('{{ $app->id }}')">
                            Pilih
                        </button>
                    </div>
                    @empty
                    <div class="px-4 py-5 text-center text-muted">
                        <p class="small mb-0">Tidak ada pelamar ditemukan.</p>
                    </div>
                    @endforelse
                </div>
                @if($applications->hasPages())
                <div class="card-footer bg-transparent py-2">{{ $applications->links() }}</div>
                @endif
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function pilihPelamar(id) {
    const app = applicantData[id];
    if (!app) return;

    document.getElementById('applicationSelect').value = id;
    document.getElementById('infoPhone').textContent   = app.phone !== '-' ? app.phone : 'Tidak ada HP';
    document.getElementById('infoPosisi').textContent  = app.posisi;
    document.getElementById('infoStatus').textContent  = app.status;
    document.getElementById('applicantInfo').classList.remove('d-none');

    const eventKey = statusTemplateMap[app.status];
    const template = eventKey ? templateData[eventKey] : null;

    document.getElementById('templateInfo').classList.add('d-none');
    document.getElementById('noTemplateInfo').classList.add('d-none');
    document.getElementById('templateSelect').classList.add('d-none');

    if (template) {
        document.getElementById('templateName').textContent = template.name;
        document.getElementById('templateInfo').classList.remove('d-none');
        document.getElementById('messageBody').value = resolveTemplate(template.body, app);
    } else {
        document.getElementById('noTemplateInfo').classList.remove('d-none');
        document.getElementById('messageBody').value = '';
    }

    updateCharCount();

    document.querySelectorAll('[id^="row-"]').forEach(r => r.style.background = '');
    const row = document.getElementById('row-' + id);
    if (row) row.style.background = '#F0FDF4';

    document.getElementById('applicationSelect').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function resolveTemplate(body, app) {
    return body
        .replace(/\{nama\}/g, app.nama)
        .replace(/\{posisi\}/g, app.posisi)
        .replace(/\{perusahaan\}/g, app.perusahaan)
        .replace(/\{phone\}/g, app.phone);
}

document.getElementById('applicationSelect').addEventListener('change', function() {
    if (this.value) pilihPelamar(this.value);
});

function gantiTemplate() {
    document.getElementById('templateSelect').classList.toggle('d-none');
}

document.getElementById('templateSelect').addEventListener('change', function() {
    const opt   = this.options[this.selectedIndex];
    const body  = opt.dataset.body;
    const name  = opt.dataset.name;
    const appId = document.getElementById('applicationSelect').value;
    if (!body) return;

    document.getElementById('templateName').textContent = name;
    document.getElementById('templateInfo').classList.remove('d-none');

    const app = appId ? applicantData[appId] : null;
    document.getElementById('messageBody').value = app ? resolveTemplate(body, app) : body;
    updateCharCount();
    this.classList.add('d-none');
});

function updateCharCount() {
    const len = document.getElementById('messageBody').value.length;
    document.getElementById('charCount').textContent = len + ' / 4096';
    document.getElementById('charCount').style.color = len > 4000 ? '#EF4444' : '';
}
document.getElementById('messageBody').addEventListener('input', updateCharCount);

document.getElementById('sendForm').addEventListener('submit', function(e) {
    const appId = document.getElementById('applicationSelect').value;
    const msg   = document.getElementById('messageBody').value.trim();
    if (!appId || !msg) { e.preventDefault(); return; }
    if (!confirm('Yakin ingin mengirim WA ke pelamar ini?')) e.preventDefault();
});

window.addEventListener('DOMContentLoaded', function() {
    const preSelected = document.getElementById('applicationSelect').value;
    if (preSelected) pilihPelamar(preSelected);
});
</script>
@endpush
@endsection