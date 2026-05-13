{{--
  Staff History Panel (AG Grid Quartz)
  Props: stageLabel, history, historyFail, dateFrom, dateTo, stageType
         emailIdx (optional), emailStage (optional)
--}}
@php
    $nextStageMap = [
        'screening'      => 'Interview HR & User',
        'interview_hr'   => 'Interview User',
        'interview_user' => 'Assessment',
        'assessment'     => 'MCU',
        'staff_medical'  => 'Offering Letter',
        'offering'       => 'Pemanggilan Kontrak',
    ];
    $nextStage = $nextStageMap[$stageType ?? 'screening'] ?? '-';
    $activeTab = request('history_tab', 'lulus');

    // Konfigurasi shared
    $emailIdxId    = isset($emailIdx) ? $emailIdx : 'sstmail';
    $emailJsId     = str_replace('-', '_', $emailIdxId);
    $hasEmailStage = !empty($emailStage ?? null);
    $showStageInfo = in_array($stageType ?? '', ['interview_hr','interview_user']);
    $initialTab    = $activeTab ?? 'lulus';

    // ═══ Build flat data untuk AG Grid ═══
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];

    $buildRow = function($app, $isPassed) use ($stageType, $hasEmailStage, $showStageInfo, $companyColors, $nextStage) {
        $assessmentSrc = null;
        $scr = null; $scrScore = null; $scrNotes = null; $scrDate = null;

        if (($stageType ?? '') === 'assessment') {
            $scr = $app->psikotestSessions?->sortByDesc('updated_at')->first();
            $scrScore = $scr?->score;
            $scrNotes = $scr?->notes;
            $scrDate  = $scr?->result_released_at ?? $scr?->updated_at ?? $app->updated_at;
            $log = $app->statusLogs?->whereIn('to_status', ['assessment_passed','rejected'])->sortByDesc('created_at')->first();
            $logNotes = strtolower($log?->notes ?? '');
            if (str_contains($logNotes, 'dilewati')) $assessmentSrc = 'skip';
            elseif (str_contains($logNotes, 'override') || str_contains($logNotes, 'bulk manual')) $assessmentSrc = 'override';
            else $assessmentSrc = 'normal';
        } elseif ($showStageInfo) {
            $scr = $app->interviews?->filter(fn($i) => $i->status === 'completed' && $i->results?->count())->sortByDesc('updated_at')->first()
                  ?? $app->interviews?->last();
            $scrNotes = $scr?->notes ?? ($scr?->results?->last()?->notes ?? null);
            $scrDate  = $scr?->updated_at ?? $scr?->created_at ?? $app->updated_at;
            $scrScore = $scr?->score ?? null;
        } else {
            $scr = $app->screenings?->last() ?? $app->interviews?->last();
            $scrNotes = $scr?->notes ?? ($scr?->results?->last()?->notes ?? null);
            $scrDate  = $scr?->updated_at ?? $scr?->created_at ?? $app->updated_at;
            $scrScore = $scr?->score ?? null;
        }

        $emailSentAt = ($hasEmailStage && $isPassed && $scr) ? ($scr->pass_email_sent_at ?? null) : null;

        $stageBadge = null;
        if ($showStageInfo && $scr && property_exists($scr, 'interview_type')) {
            $type = $scr->interview_type ?? null;
            if ($type === 'hr')   $stageBadge = ['Interview HR', '#7C3AED', '#EDE9FE'];
            if ($type === 'user') $stageBadge = ['Interview User', '#059669', '#D1FAE5'];
        }

        $nextLabel = $nextStage;
        if ($showStageInfo && $scr && property_exists($scr, 'interview_type')) {
            $nextLabel = ($scr->interview_type === 'hr') ? 'Interview User' : 'Assessment';
        }

        $coCode = $app->job?->company?->code;
        $coCol = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];

        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'email'        => $app->user->email ?? '',
            'job_title'    => $app->job?->title ?? '-',
            'job_company'  => $app->job?->company?->name ?? '',
            'company_code' => $coCode,
            'company_fg'   => $coCol[0],
            'company_bg'   => $coCol[1],
            'is_passed'    => $isPassed,
            'score'        => $scrScore,
            'notes'        => $scrNotes ? \Str::limit($scrNotes, 60) : '—',
            'processed_date' => $scrDate ? \Carbon\Carbon::parse($scrDate)->format('d M Y') : '—',
            'processed_iso'  => $scrDate ? \Carbon\Carbon::parse($scrDate)->toIso8601String() : null,
            'assessment_src' => $assessmentSrc,
            'stage_badge'    => $stageBadge,
            'next_label'     => $nextLabel,
            'email_sent_at'  => $emailSentAt ? \Carbon\Carbon::parse($emailSentAt)->format('d M Y H:i') : null,
        ];
    };

    $historyData     = $history->sortByDesc(fn($a)=>$a->updated_at)->map(fn($a)=>$buildRow($a, true))->values();
    $historyFailData = $historyFail->sortByDesc(fn($a)=>$a->updated_at)->map(fn($a)=>$buildRow($a, false))->values();
@endphp

<div class="card mt-4" style="border-radius:16px;overflow:hidden;border:1.5px solid #E5E9F0;">

    {{-- ── Header: Label + Filter + Counter ── --}}
    <div style="background:#F8FAFC;border-bottom:1.5px solid #E5E9F0;padding:12px 18px;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-clock-history"></i> Rekap {{ $stageLabel }}
                &nbsp;·&nbsp;
                <span style="color:#374151;font-size:12px;font-weight:600;text-transform:none;letter-spacing:0;">
                    {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
                    @if($dateFrom !== $dateTo) — {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }} @endif
                </span>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span style="background:#EFF6FF;color:#2563EB;border:1.5px solid #BFDBFE;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-check-circle-fill" style="font-size:11px;"></i>
                    {{ $history->count() }} history
                </span>
                <span style="background:#FEF2F2;color:#DC2626;border:1.5px solid #FECACA;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-x-circle-fill" style="font-size:11px;"></i>
                    {{ $historyFail->count() }} tidak lulus
                </span>

                <form method="GET" class="d-flex align-items-center gap-2" style="margin:0;">
                    @foreach(request()->except(['date_from','date_to','page','history_tab']) as $k=>$v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <input type="hidden" name="history_tab" value="{{ $activeTab }}">

                    <button type="button"
                        onclick="toggleHistFilter('hf-{{ $stageType ?? 'scr' }}')"
                        id="hf-btn-{{ $stageType ?? 'scr' }}"
                        style="background:#fff;border:1.5px solid #E2E8F0;border-radius:9px;padding:6px 13px;font-size:12px;font-weight:600;color:#374151;cursor:pointer;display:flex;align-items:center;gap:6px;transition:all .2s;">
                        <i class="bi bi-calendar3" style="color:#2563EB;font-size:13px;"></i>
                        Filter Tanggal
                    </button>

                    <div id="hf-{{ $stageType ?? 'scr' }}" style="display:none;align-items:center;gap:6px;">
                        <div style="display:flex;align-items:center;gap:5px;background:#fff;border:1.5px solid #2563EB;border-radius:9px;padding:5px 10px;box-shadow:0 0 0 3px rgba(37,99,235,.08);">
                            <i class="bi bi-calendar3" style="color:#94A3B8;font-size:12px;"></i>
                            <input type="date" name="date_from" value="{{ $dateFrom }}"
                                style="border:none;outline:none;font-size:12.5px;color:#374151;background:transparent;width:108px;">
                            <span style="color:#CBD5E1;font-size:12px;">—→</span>
                            <input type="date" name="date_to" value="{{ $dateTo }}"
                                style="border:none;outline:none;font-size:12.5px;color:#374151;background:transparent;width:108px;">
                        </div>

                        <button type="submit"
                            style="background:#2563EB;color:#fff;border:none;border-radius:9px;padding:7px 14px;font-size:12px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:5px;">
                            <i class="bi bi-funnel-fill" style="font-size:10px;"></i> Terapkan
                        </button>

                        <a href="{{ request()->fullUrlWithQuery(['date_from'=>now()->format('Y-m-d'),'date_to'=>now()->format('Y-m-d'),'history_tab'=>$activeTab]) }}"
                            style="background:#F0FDF4;color:#059669;border:1.5px solid #BBF7D0;border-radius:9px;padding:7px 13px;font-size:12px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:5px;">
                            <i class="bi bi-calendar-check" style="font-size:10px;"></i> Hari Ini
                        </a>

                        <button type="button" onclick="toggleHistFilter('hf-{{ $stageType ?? 'scr' }}')"
                            style="background:transparent;border:none;color:#94A3B8;font-size:16px;cursor:pointer;padding:4px;line-height:1;">✕</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Tabs Lulus / Tidak Lulus — JS toggle ── --}}
    <div style="display:flex;border-bottom:1.5px solid #E5E9F0;background:#fff;padding:0 4px;">
        <button type="button" id="histTabBtn-lulus-{{ $emailIdxId }}"
            onclick="histSwitchTab_{{ $emailJsId }}('lulus')"
            style="display:flex;align-items:center;gap:6px;padding:11px 20px;font-size:13px;font-weight:700;background:transparent;border:none;border-bottom:3px solid {{ $initialTab==='lulus' ? '#059669' : 'transparent' }};color:{{ $initialTab==='lulus' ? '#059669' : '#94A3B8' }};cursor:pointer;transition:all .2s;">
            <i class="bi bi-check-circle-fill" style="font-size:12px;"></i> Lulus
            <span style="background:{{ $initialTab==='lulus' ? '#D1FAE5' : '#F1F5F9' }};color:{{ $initialTab==='lulus' ? '#065F46' : '#94A3B8' }};font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $history->count() }}</span>
        </button>
        <button type="button" id="histTabBtn-tidakLulus-{{ $emailIdxId }}"
            onclick="histSwitchTab_{{ $emailJsId }}('tidak_lulus')"
            style="display:flex;align-items:center;gap:6px;padding:11px 20px;font-size:13px;font-weight:700;background:transparent;border:none;border-bottom:3px solid {{ $initialTab==='tidak_lulus' ? '#DC2626' : 'transparent' }};color:{{ $initialTab==='tidak_lulus' ? '#DC2626' : '#94A3B8' }};cursor:pointer;transition:all .2s;">
            <i class="bi bi-x-circle-fill" style="font-size:12px;"></i> Tidak Lulus
            <span style="background:{{ $initialTab==='tidak_lulus' ? '#FEE2E2' : '#F1F5F9' }};color:{{ $initialTab==='tidak_lulus' ? '#DC2626' : '#94A3B8' }};font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $historyFail->count() }}</span>
        </button>
    </div>

    {{-- Bulk Email bar — muncul saat ada checklist (hanya untuk tab Lulus) --}}
    @if($hasEmailStage && $history->count() > 0)
    <div id="histBulkBar-{{ $emailIdxId }}" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFEFF,#CFFAFE);border-bottom:1.5px solid #A5F3FC;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0E7490;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="histBulkCount-{{ $emailIdxId }}">0</span> dipilih</span>
            <button type="button" onclick="histBulkClear_{{ $emailJsId }}()" style="background:transparent;border:none;color:#0E7490;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan pilihan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="openInviteEmailBulk_{{ $emailJsId }}()" class="btn btn-sm fw-bold"
                style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(8,145,178,.3);">
                <i class="bi bi-envelope-fill"></i> Kirim Email Kumpulan
            </button>
        </div>
    </div>
    @endif

    {{-- ══ TABEL AG GRID (2 panel, JS toggle) ══ --}}
    <div id="histPanel-lulus-{{ $emailIdxId }}" class="hist-panel" style="display:{{ $initialTab !== 'tidak_lulus' ? 'block' : 'none' }};">
        <div class="card-body" style="padding:14px 18px 18px;">
            <div id="histGrid-lulus-{{ $emailIdxId }}" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        </div>
    </div>
    <div id="histPanel-tidak_lulus-{{ $emailIdxId }}" class="hist-panel" style="display:{{ $initialTab === 'tidak_lulus' ? 'block' : 'none' }};">
        <div class="card-body" style="padding:14px 18px 18px;">
            <div id="histGrid-tidak_lulus-{{ $emailIdxId }}" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        </div>
    </div>

    <script>
        window['_histData_lulus_{{ $emailJsId }}'] = @json($historyData);
        window['_histData_tidak_lulus_{{ $emailJsId }}'] = @json($historyFailData);
    </script>
</div>

{{-- ══ AG GRID INIT + Tab switcher + Bulk handlers ══ --}}
<script>
(function() {
    const DOMID = '{{ $emailIdxId }}';
    const FNID  = '{{ $emailJsId }}';
    const HAS_EMAIL = {{ $hasEmailStage ? 'true' : 'false' }};
    const SHOW_STAGE = {{ $showStageInfo ? 'true' : 'false' }};

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── Registry global per emailIdx ──
    window._histGridApi = window._histGridApi || {};
    window._histGridApi[DOMID] = window._histGridApi[DOMID] || {};

    // ── Renderers ──
    const candidateRenderer = (params) => {
        const r = params.data;
        const grad = r.is_passed ? '#059669,#065F46' : '#DC2626,#7F1D1D';
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,${grad});">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => `<span class="hp-text" style="color:#374151;">${esc(params.value)}</span>`;
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '';
        return `<span class="hp-co"><span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};">${esc(r.company_code)}</span></span>`;
    };
    const resultRenderer = (params) => {
        const r = params.data;
        const lbl = r.is_passed ? '✅ Lulus' : '❌ Tidak Lulus';
        const bg = r.is_passed ? '#D1FAE5' : '#FEE2E2';
        const fg = r.is_passed ? '#065F46' : '#DC2626';
        let src = '';
        if (r.assessment_src) {
            const map = {
                'normal':   ['📊 Skor', '#EFF6FF', '#1D4ED8', '#BFDBFE'],
                'override': ['✏️ Override', '#FEF3C7', '#92400E', '#FCD34D'],
                'skip':     ['↪️ Dilewati', '#F1F5F9', '#475569', '#CBD5E1'],
            };
            const m = map[r.assessment_src];
            if (m) src = `<span style="background:${m[1]};color:${m[2]};border:1px solid ${m[3]};font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;margin-top:3px;display:inline-block;">${m[0]}</span>`;
        }
        return `<div style="display:flex;flex-direction:column;gap:3px;align-items:flex-start;"><span class="b" style="background:${bg};color:${fg};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">${lbl}</span>${src}</div>`;
    };
    const stageBadgeRenderer = (params) => {
        const r = params.data;
        if (!r.stage_badge) return '<span style="color:#CBD5E1;font-size:12px;">—</span>';
        const [label, fg, bg] = r.stage_badge;
        return `<span style="background:${bg};color:${fg};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-camera-video-fill" style="font-size:10px;"></i> ${esc(label)}</span>`;
    };
    const scoreRenderer = (params) => {
        const s = params.value;
        if (s === null || s === undefined) return '<span style="color:#CBD5E1;">—</span>';
        const color = s >= 70 ? '#059669' : (s >= 50 ? '#D97706' : '#DC2626');
        return `<span style="font-size:13px;font-weight:700;color:${color};">${s}</span>`;
    };
    const notesRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const nextStatusRenderer = (params) => {
        const r = params.data;
        if (r.is_passed) {
            return `<span style="background:#EFF6FF;color:#2563EB;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-arrow-right-circle-fill" style="font-size:10px;"></i> ${esc(r.next_label)}</span>`;
        }
        return `<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">✕ Proses Dihentikan</span>`;
    };
    const dateRenderer = (params) => `<span class="hp-muted">${esc(params.value || '—')}</span>`;
    const emailRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");

        const sentBadge = r.email_sent_at
            ? `<span title="Terkirim ${esc(r.email_sent_at)}" style="display:inline-flex;align-items:center;gap:4px;background:#D1FAE5;color:#065F46;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;"><i class="bi bi-check-circle-fill" style="font-size:10px;"></i> Terkirim</span>`
            : `<span style="display:inline-flex;align-items:center;gap:4px;background:#FEF3C7;color:#92400E;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;"><i class="bi bi-clock" style="font-size:10px;"></i> Belum</span>`;

        const btnLabel = r.email_sent_at ? 'Kirim Ulang' : 'Kirim';

        return `<div style="display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;">
            ${sentBadge}
            <button type="button"
                onclick="openInviteEmailSingle_${FNID}(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','','')"
                title="Kirim email${r.email_sent_at ? ' lagi' : ''}"
                style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border:none;padding:4px 10px;border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;box-shadow:0 2px 6px rgba(8,145,178,.25);">
                <i class="bi bi-send" style="font-size:10px;"></i> ${btnLabel}
            </button>
        </div>`;
    };

    // ── Column builder (dinamis: tab Lulus dapat email column, showStageInfo dapat stage badge) ──
    function buildColumns(isLulus) {
        const cols = [];
        if (isLulus && HAS_EMAIL) {
            cols.push({
                headerCheckboxSelection: true, checkboxSelection: true,
                width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '',
                sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true,
                cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' },
            });
        }
        cols.push({ headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.3, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` });
        cols.push({ headerName: 'Posisi', field: 'job_title', minWidth: 160, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        cols.push({ headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        cols.push({ headerName: 'Hasil', field: 'is_passed', minWidth: 130, cellRenderer: resultRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, valueGetter: p => p.data.is_passed ? 'Lulus' : 'Tidak Lulus' });
        if (SHOW_STAGE) {
            cols.push({ headerName: 'Stage Terakhir', field: 'stage_badge', minWidth: 140, cellRenderer: stageBadgeRenderer, filter: false, valueGetter: p => p.data.stage_badge ? p.data.stage_badge[0] : '' });
        }
        cols.push({ headerName: 'Skor', field: 'score', minWidth: 80, cellRenderer: scoreRenderer, filter: 'agNumberColumnFilter', filterParams: { buttons:['clear'] } });
        cols.push({ headerName: 'Catatan', field: 'notes', minWidth: 180, flex: 1, cellRenderer: notesRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        cols.push({ headerName: 'Status Lanjut', field: 'next_label', minWidth: 150, cellRenderer: nextStatusRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        if (isLulus && HAS_EMAIL) {
            cols.push({ headerName: 'Email', field: 'email_sent_at', minWidth: 180, cellRenderer: emailRenderer, sortable: false, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        }
        cols.push({ headerName: 'Diproses', field: 'processed_date', minWidth: 110, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.processed_iso||0) - new Date(nB.data.processed_iso||0) });
        return cols;
    }

    const defaultColDef = { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true };
    const commonOpts = {
        defaultColDef,
        suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
    };
    const noRows = (label) => `<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>${label}</div></div>`;

    function initGrid(divId, isLulus) {
        const div = document.getElementById(divId);
        if (!div || !window.agGrid) return;
        const dataKey = isLulus ? '_histData_lulus_' + FNID : '_histData_tidak_lulus_' + FNID;
        const data = window[dataKey] || [];
        const opts = Object.assign({}, commonOpts, {
            columnDefs: buildColumns(isLulus),
            rowData: data,
            rowSelection: (isLulus && HAS_EMAIL) ? 'multiple' : null,
            getRowId: p => 'hist-' + (isLulus ? 'l' : 'f') + '-' + p.data.app_id,
            onSelectionChanged: isLulus && HAS_EMAIL ? () => bulkUpdate() : undefined,
            onGridReady: (params) => {
                window._histGridApi[DOMID][isLulus ? 'lulus' : 'tidak_lulus'] = params.api;
                params.api.sizeColumnsToFit();
            },
            overlayNoRowsTemplate: noRows(isLulus ? 'Tidak ada data lulus di periode ini' : 'Tidak ada data tidak lulus'),
        });
        agGrid.createGrid(div, opts);
    }

    // ── Tab toggle ──
    window['histSwitchTab_' + FNID] = function(tab) {
        const isLulus = tab === 'lulus';
        const pL = document.getElementById('histPanel-lulus-' + DOMID);
        const pT = document.getElementById('histPanel-tidak_lulus-' + DOMID);
        if (pL) pL.style.display = isLulus ? 'block' : 'none';
        if (pT) pT.style.display = isLulus ? 'none' : 'block';

        const btnL = document.getElementById('histTabBtn-lulus-' + DOMID);
        const btnT = document.getElementById('histTabBtn-tidakLulus-' + DOMID);
        if (btnL) {
            btnL.style.borderBottomColor = isLulus ? '#059669' : 'transparent';
            btnL.style.color = isLulus ? '#059669' : '#94A3B8';
            const b = btnL.querySelector('span');
            if (b) { b.style.background = isLulus ? '#D1FAE5' : '#F1F5F9'; b.style.color = isLulus ? '#065F46' : '#94A3B8'; }
        }
        if (btnT) {
            btnT.style.borderBottomColor = isLulus ? 'transparent' : '#DC2626';
            btnT.style.color = isLulus ? '#94A3B8' : '#DC2626';
            const b = btnT.querySelector('span');
            if (b) { b.style.background = isLulus ? '#F1F5F9' : '#FEE2E2'; b.style.color = isLulus ? '#94A3B8' : '#DC2626'; }
        }

        // Hide bulk bar saat tab Tidak Lulus
        const bulkBar = document.getElementById('histBulkBar-' + DOMID);
        if (bulkBar && !isLulus) bulkBar.style.display = 'none';

        // Resize grid agar kolom width benar setelah panel di-show
        setTimeout(() => {
            const api = (window._histGridApi[DOMID] || {})[isLulus ? 'lulus' : 'tidak_lulus'];
            if (api) try { api.sizeColumnsToFit(); } catch(e){}
        }, 50);
    };

    // ── Bulk handlers (AG Grid backed, hanya tab Lulus) ──
    function bulkUpdate() {
        const api = (window._histGridApi[DOMID] || {}).lulus;
        const rows = api ? api.getSelectedRows() : [];
        const bar = document.getElementById('histBulkBar-' + DOMID);
        const cnt = document.getElementById('histBulkCount-' + DOMID);
        if (cnt) cnt.textContent = rows.length;
        if (bar) bar.style.display = rows.length > 0 ? 'flex' : 'none';
    }
    window['histBulkClear_' + FNID] = function() {
        const api = (window._histGridApi[DOMID] || {}).lulus;
        if (api) api.deselectAll();
        bulkUpdate();
    };
    window['histBulkUpdate_' + FNID] = bulkUpdate;

    // ── Provider untuk _email-invite-modal (sched-cb compat) ──
    window['_invBulkProvider_' + FNID] = function() {
        const api = (window._histGridApi[DOMID] || {}).lulus;
        const rows = api ? api.getSelectedRows() : [];
        return rows.map(r => ({
            id:      String(r.app_id),
            name:    r.name || '',
            email:   r.email || '',
            job:     r.job_title || '',
            company: r.job_company || '',
        }));
    };

    // ── Init kedua grid saat DOM ready ──
    function go() {
        initGrid('histGrid-lulus-' + DOMID, true);
        initGrid('histGrid-tidak_lulus-' + DOMID, false);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>

@once
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-grid.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-theme-quartz.css">
<style>
.hp-grid.ag-theme-quartz{
    --ag-font-family:'Inter','Plus Jakarta Sans',system-ui,sans-serif;
    --ag-font-size:13px;--ag-grid-size:6px;--ag-border-radius:8px;
    --ag-borders:solid 1px;--ag-border-color:transparent;
    --ag-row-border-width:1px;--ag-row-border-color:#F1F5F9;
    --ag-header-background-color:#FAFBFC;--ag-header-foreground-color:#64748B;
    --ag-header-cell-hover-background-color:#F1F5F9;
    --ag-header-column-separator-display:none;--ag-header-column-resize-handle-display:none;
    --ag-header-height:42px;--ag-background-color:#fff;--ag-odd-row-background-color:#fff;
    --ag-row-hover-color:#F8FAFC;--ag-selected-row-background-color:#EFF6FF;
    --ag-row-height:62px;--ag-cell-horizontal-padding:14px;
    --ag-input-border-color:#E2E8F0;--ag-input-focus-border-color:#93C5FD;
    --ag-input-focus-box-shadow:0 0 0 3px rgba(147,197,253,.18);
    --ag-checkbox-checked-color:#2563EB;--ag-checkbox-unchecked-color:#CBD5E1;
}
.hp-grid .ag-root-wrapper{border:none;}
.hp-grid .ag-header{border-bottom:1px solid #E2E8F0;background:linear-gradient(180deg,#FBFCFD,#F8FAFC);}
.hp-grid .ag-header-cell-text{font-weight:600;font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:.5px;}
.hp-grid .ag-floating-filter{background:#FFFFFF;border-bottom:1px solid #F1F5F9;}
.hp-grid .ag-floating-filter-input input{background:#F8FAFC;border:1px solid transparent;border-radius:7px;font-size:11.5px;padding:5px 9px;}
.hp-grid .ag-floating-filter-input input:hover{background:#F1F5F9;}
.hp-grid .ag-floating-filter-input input:focus{background:#fff;border-color:#93C5FD;box-shadow:0 0 0 3px rgba(147,197,253,.18);outline:none;}
.hp-grid .ag-floating-filter-input input::placeholder{color:#CBD5E1;font-size:11px;}
.hp-grid .ag-row{transition:background .12s;}
.hp-grid .ag-row-selected,.hp-grid .ag-row-selected.ag-row-hover{background-color:#EFF6FF !important;}
.hp-grid .ag-row-hover{background-color:#F8FAFC !important;}
.hp-grid .ag-cell{display:flex !important;align-items:center;border-right:none;}
.hp-grid .ag-cell-focus,.hp-grid .ag-cell-focus:focus{border:none !important;outline:none;}
.hp-grid .ag-checkbox-input-wrapper{border-radius:5px;border:1.5px solid #CBD5E1;box-shadow:none;width:17px;height:17px;}
.hp-grid .ag-checkbox-input-wrapper.ag-checked{background:#2563EB;border-color:#2563EB;}
.hp-grid .ag-pinned-left-header,.hp-grid .ag-pinned-left-cols-container{border-right:1px solid #F1F5F9;}
.hp-grid .ag-paging-panel{border-top:1px solid #E2E8F0;color:#64748B;font-size:12px;padding:8px 14px;}

.hp-cand{display:flex;align-items:center;gap:10px;width:100%;}
.hp-cand .av{width:34px;height:34px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff;box-shadow:0 1px 2px rgba(15,23,42,.06);}
.hp-cand .meta{line-height:1.3;min-width:0;flex:1;}
.hp-cand .nm{font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.hp-cand .em{font-size:11px;color:#94A3B8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.hp-co .b{font-size:10.5px;font-weight:800;padding:3px 10px;border-radius:20px;letter-spacing:.5px;white-space:nowrap;display:inline-block;}
.hp-text{font-size:12px;color:#64748B;}
.hp-muted{font-size:11.5px;color:#94A3B8;font-variant-numeric:tabular-nums;}
</style>
<script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/dist/ag-grid-community.min.js"></script>
@endpush
@endonce

@once
@push('scripts')
<script>
function toggleHistFilter(id) {
    const el  = document.getElementById(id);
    const btn = document.getElementById(id.replace('hf-','hf-btn-'));
    const isOpen = el.style.display === 'flex';
    el.style.display = isOpen ? 'none' : 'flex';
    if (btn) {
        btn.style.background  = isOpen ? '#fff' : '#EFF6FF';
        btn.style.borderColor = isOpen ? '#E2E8F0' : '#93C5FD';
        btn.style.color       = isOpen ? '#374151' : '#2563EB';
    }
}
</script>
@endpush
@endonce
