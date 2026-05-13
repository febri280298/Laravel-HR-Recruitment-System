@extends('layouts.app')
@section('title','Pre Screening Staff')
@section('page-title','Staff — Tahap 1: Pre Screening')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $screeningGridData = $pending->map(function($app) use ($companyColors) {
        $coCode = $app->job?->company?->code;
        $coCol = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'        => $app->id,
            'name'          => $app->user->name,
            'initial'       => mb_substr($app->user->name, 0, 1),
            'email'         => $app->user->email ?? '',
            'photo'         => $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null,
            'job_title'     => $app->job?->title ?? '-',
            'dept_name'     => $app->job?->department?->name ?? '-',
            'company_code'  => $coCode,
            'company_fg'    => $coCol[0],
            'company_bg'    => $coCol[1],
            'applied_date'  => $app->created_at->format('d M Y'),
            'applied_iso'   => $app->created_at->toIso8601String(),
            'doc_count'     => $app->user->documents?->count() ?? 0,
        ];
    })->values();
@endphp

@section('content')
@php $currentStep=0; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._input-screening-modal')
@include('hrd.staff._skip')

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

@include('hrd.partials._stage-stats', ['stats' => $stats])

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div><i class="bi bi-funnel-fill me-2" style="color:#2563EB;"></i>Lamaran Staff — Menunggu Pre Screening</div>
        <span style="background:#DBEAFE;color:#1D4ED8;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $pending->count() }} lamaran</span>
    </div>

    {{-- ══ BULK ACTION BAR ══ --}}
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

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffScreeningGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffScreeningData = @json($screeningGridData);</script>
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
// ══════════════════════════════════════════════════════════════
// BULK ACTION — Lolosin & Lewati massal — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agStaffScreeningApi = null;

function bulkUpdate() {
    if (!_agStaffScreeningApi) return;
    const rows = _agStaffScreeningApi.getSelectedRows();
    document.getElementById('bulkCount').textContent = rows.length;
    document.getElementById('bulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function bulkClear() {
    if (_agStaffScreeningApi) _agStaffScreeningApi.deselectAll();
    bulkUpdate();
}
function _bulkSelectedIds() {
    if (!_agStaffScreeningApi) return [];
    return _agStaffScreeningApi.getSelectedRows().map(r => String(r.app_id));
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
        confirmStyle: 'success', confirmText: 'Ya, Loloskan', confirmIcon: 'bi-check2-square',
        icon: 'bi-check-circle-fill', tag: 'Lolosin Review (Bulk)',
        onConfirm: () => _bulkSubmit('{{ route("hrd.staff.screening.bulk-pass") }}', ids, 'notes', 'Bulk pass — review massal'),
    }).catch(()=>{});
}
function bulkSkip() {
    const ids = _bulkSelectedIds();
    if (ids.length === 0) return;
    appPrompt({
        title: `Lewati Pre Screening — ${ids.length} kandidat`,
        body: `Alasan akan dicatat di history kandidat. Mereka akan langsung lanjut ke <strong>Interview HR</strong>.`,
        label: 'Alasan melewati (min. 5 karakter)', placeholder: 'Contoh: dokumen sudah lengkap & valid, posisi mendesak, dll.',
        minLength: 5, minLengthMessage: 'Alasan harus minimal 5 karakter.',
        confirmStyle: 'warning', confirmText: 'Lewati Tahap', confirmIcon: 'bi-skip-forward',
        icon: 'bi-skip-forward-fill', tag: 'Lewati Tahap (Bulk)',
        onConfirm: (reason) => _bulkSubmit('{{ route("hrd.staff.screening.bulk-skip") }}', ids, 'reason', reason),
    }).catch(()=>{});
}
</script>

{{-- ═══ AG GRID INIT ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        const av = r.photo
            ? `<div class="av" style="background-image:url('${escAttr(r.photo)}');background-size:cover;background-position:center;"></div>`
            : `<div class="av" style="background:linear-gradient(135deg,#2563EB,#1D4ED8);">${esc(r.initial)}</div>`;
        return `<div class="hp-cand">${av}<div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        const badge = r.company_code ? `<span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;margin-left:6px;">${esc(r.company_code)}</span>` : '';
        return `<div style="display:flex;align-items:center;gap:6px;"><span style="font-size:13px;">${esc(r.job_title)}</span>${badge}</div>`;
    };
    const deptRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const dateRenderer = (params) => `<span class="hp-muted">${esc(params.value)}</span>`;
    const docsRenderer = (params) => {
        const c = params.value;
        return c
            ? `<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">${c} file</span>`
            : `<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">Belum ada</span>`;
    };
    const actionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffReview(${r.app_id},'screening','Pre Screening','openScrModal')"><i class="bi bi-eye me-1"></i>Review</button>
            <button class="btn btn-sm fw-bold" style="background:#2563EB;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;" onclick="openScrModal(${r.app_id},'${safeName}','${safeJob}')"><i class="bi bi-check2 me-1"></i>Input</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openStaffSkip(${r.app_id},'${safeName}','screening','Pre Screening')"><i class="bi bi-skip-forward me-1"></i>Lewati</button>
        </div>`;
    };

    const columnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.5, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 200, flex: 1.3, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Departemen', field: 'dept_name', minWidth: 140, flex: 1, cellRenderer: deptRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Tgl Lamar', field: 'applied_date', minWidth: 120, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.applied_iso) - new Date(nB.data.applied_iso) },
        { headerName: 'Dokumen', field: 'doc_count', minWidth: 110, cellRenderer: docsRenderer, filter: 'agNumberColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Aksi', minWidth: 240, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs, rowData: window._staffScreeningData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-scr-' + p.data.app_id,
        onSelectionChanged: () => bulkUpdate(),
        onGridReady: (p) => { _agStaffScreeningApi = p.api; p.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Tidak ada lamaran menunggu screening</div></div>',
    };

    function go() {
        const div = document.getElementById('agStaffScreeningGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection
