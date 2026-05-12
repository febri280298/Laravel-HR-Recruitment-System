@extends('layouts.app')
@section('title','Pre Screening Staff')
@section('page-title','Staff — Tahap 1: Pre Screening')
@section('content')
@php $currentStep=0; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._input-screening-modal')
@include('hrd.staff._skip')

{{-- Modal kirim email "Lulus Pre Screening Staff" — reuse partial non-staff dengan route staff --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'             => 'sst-mail',
    'stageKey'        => 'screening_passed',
    'stageName'       => 'Pre Screening Staff',
    'eventKey'        => 'st_screening_passed',
    'bulkRouteName'   => 'hrd.staff.pass-email.bulk',
    'singleUrlPrefix' => '/hrd/staff/pass-email/',
])

<script>window._reviewData = @json($reviewData);</script>

@include('hrd.nonstaff._company-filter')

@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div><i class="bi bi-funnel-fill me-2" style="color:#2563EB;"></i>Lamaran Staff — Menunggu Pre Screening</div>
        <span style="background:#DBEAFE;color:#1D4ED8;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $pending->count() }} lamaran</span>
    </div>

    {{-- ══ BULK ACTION BAR (muncul saat ada checklist) ══ --}}
    <div id="bulkBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-bottom:1.5px solid #BFDBFE;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#2563EB;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="bulkCount">0</span> dipilih</span>
            <button type="button" onclick="bulkClear()" style="background:transparent;border:none;color:#1E40AF;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan pilihan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="bulkPass()" class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.25);">
                <i class="bi bi-check2-square"></i> Lolosin Review
            </button>
            <button type="button" onclick="bulkSkip()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#D97706,#F59E0B);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(217,119,6,.25);">
                <i class="bi bi-skip-forward"></i> Lewati Tahap
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <table id="dt-staff-screening" data-datatable data-no-sort="0,6" class="table mb-0 align-middle w-100">
            <thead><tr>
                <th style="padding:12px 12px 12px 16px;width:36px;">
                    <input type="checkbox" id="bulkSelectAll" onclick="bulkToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#2563EB;">
                </th>
                <th>Kandidat</th>
                <th>Posisi</th>
                <th>Departemen</th>
                <th>Tanggal Lamar</th>
                <th>Dokumen</th>
                <th style="text-align:center;">Aksi</th>
            </tr></thead>
            <tbody>
            @foreach($pending as $app)
            <tr data-app-id="{{ $app->id }}">
                <td style="padding:12px 12px 12px 16px;">
                    <input type="checkbox" class="bulk-cb" value="{{ $app->id }}" onclick="bulkUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#2563EB;">
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        @php $photoUrl = $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null; @endphp
                        @if($photoUrl)
                        <div style="width:36px;height:36px;border-radius:50%;background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;flex-shrink:0;border:1.5px solid #E2E8F0;"></div>
                        @else
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        @endif
                        <div>
                            <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px;">
                    <div>{{ $app->job->title ?? '-' }}</div>
                    @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
                </td>
                <td style="font-size:13px;color:#64748B;">{{ $app->job->department->name ?? '-' }}</td>
                <td style="font-size:12.5px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
                <td>
                    @php $docCount = $app->user->documents?->count() ?? 0; @endphp
                    @if($docCount)
                        <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $docCount }} file</span>
                    @else
                        <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">Belum ada</span>
                    @endif
                </td>
                <td style="text-align:center;">
                    <div class="d-flex gap-1 justify-content-center flex-wrap">
                        <button class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:12px;"
                            onclick="openStaffReview({{ $app->id }},'screening','Pre Screening','openScrModal')">
                            <i class="bi bi-eye me-1"></i>Review
                        </button>
                        <button class="btn btn-sm fw-bold" style="background:#2563EB;color:#fff;border-radius:8px;font-size:12px;"
                            onclick="openScrModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}')">
                            <i class="bi bi-check2 me-1"></i>Input
                        </button>
                        <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:12px;"
                            onclick="openStaffSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','screening','Pre Screening')">
                            <i class="bi bi-skip-forward me-1"></i>Lewati
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- HISTORY --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-clock-history"></i> Rekap Pre Screening Staff
    </div>
    @include('hrd.staff._history', [
        'stageLabel'  => 'Pre Screening',
        'history'     => $history,
        'historyFail' => $historyFail,
        'dateFrom'    => $dateFrom,
        'dateTo'      => $dateTo,
        'stageType'   => 'screening',
        'emailStage'  => 'screening_passed',
        'emailIdx'    => 'sst-mail',
    ])
</div>

@push('scripts')
<script>
// Esc — modal input/skip/review masing-masing sudah handle Escape sendiri.

// ══════════════════════════════════════════════════════════════
// BULK ACTION — Lolosin & Lewati massal (Pre Screening Staff)
// ══════════════════════════════════════════════════════════════
function bulkUpdate() {
    const checked = document.querySelectorAll('.bulk-cb:checked');
    const bar     = document.getElementById('bulkBar');
    const count   = document.getElementById('bulkCount');
    const all     = document.querySelectorAll('.bulk-cb');
    count.textContent = checked.length;
    bar.style.display = checked.length > 0 ? 'flex' : 'none';
    const headerCb = document.getElementById('bulkSelectAll');
    if (headerCb) {
        headerCb.checked = (checked.length > 0 && checked.length === all.length);
        headerCb.indeterminate = (checked.length > 0 && checked.length < all.length);
    }
}
function bulkToggleAll(headerCb) {
    document.querySelectorAll('.bulk-cb').forEach(cb => cb.checked = headerCb.checked);
    bulkUpdate();
}
function bulkClear() {
    document.querySelectorAll('.bulk-cb').forEach(cb => cb.checked = false);
    const headerCb = document.getElementById('bulkSelectAll');
    if (headerCb) { headerCb.checked = false; headerCb.indeterminate = false; }
    bulkUpdate();
}
function _bulkSelectedIds() {
    return Array.from(document.querySelectorAll('.bulk-cb:checked')).map(cb => cb.value);
}
function _bulkSubmit(action, ids, extraField, extraValue) {
    const form = document.createElement('form');
    form.method = 'POST'; form.action = action; form.style.display = 'none';
    const csrf = document.createElement('input');
    csrf.type='hidden'; csrf.name='_token'; csrf.value='{{ csrf_token() }}';
    form.appendChild(csrf);
    ids.forEach(id => {
        const i = document.createElement('input');
        i.type='hidden'; i.name='application_ids[]'; i.value=id;
        form.appendChild(i);
    });
    if (extraField && extraValue !== undefined && extraValue !== null) {
        const e = document.createElement('input');
        e.type='hidden'; e.name=extraField; e.value=extraValue;
        form.appendChild(e);
    }
    document.body.appendChild(form); form.submit();
}
function bulkPass() {
    const ids = _bulkSelectedIds();
    if (ids.length === 0) return;
    appConfirm({
        title: `Loloskan ${ids.length} kandidat staff?`,
        body: `Tindakan ini akan menyimpan hasil screening <strong>"passed"</strong> untuk <strong>${ids.length} kandidat</strong> terpilih dan langsung melanjutkan ke <strong>Interview HR</strong>.`,
        confirmStyle: 'success',
        confirmText: 'Ya, Loloskan',
        confirmIcon: 'bi-check2-square',
        icon: 'bi-check-circle-fill',
        tag: 'Lolosin Review (Bulk)',
        onConfirm: () => _bulkSubmit('{{ route("hrd.staff.screening.bulk-pass") }}', ids, 'notes', 'Bulk pass — review massal'),
    }).catch(()=>{});
}
function bulkSkip() {
    const ids = _bulkSelectedIds();
    if (ids.length === 0) return;
    appPrompt({
        title: `Lewati Pre Screening — ${ids.length} kandidat`,
        body: `Alasan akan dicatat di history kandidat. Mereka akan langsung lanjut ke <strong>Interview HR</strong>.`,
        label: 'Alasan melewati (min. 5 karakter)',
        placeholder: 'Contoh: dokumen sudah lengkap & valid, posisi mendesak, dll.',
        minLength: 5,
        minLengthMessage: 'Alasan harus minimal 5 karakter.',
        confirmStyle: 'warning',
        confirmText: 'Lewati Tahap',
        confirmIcon: 'bi-skip-forward',
        icon: 'bi-skip-forward-fill',
        tag: 'Lewati Tahap (Bulk)',
        onConfirm: (reason) => _bulkSubmit('{{ route("hrd.staff.screening.bulk-skip") }}', ids, 'reason', reason),
    }).catch(()=>{});
}
</script>
@endpush
@endsection
