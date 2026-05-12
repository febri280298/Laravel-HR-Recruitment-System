{{--
  Staff History Panel
  Props: stageLabel, history, historyFail, dateFrom, dateTo, stageType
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
@endphp

<div class="card mt-4" style="border-radius:16px;overflow:hidden;border:1.5px solid #E5E9F0;">

    {{-- ── Header: Label + Filter + Counter ── --}}
    <div style="background:#F8FAFC;border-bottom:1.5px solid #E5E9F0;padding:12px 18px;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

            {{-- Judul kiri --}}
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-clock-history"></i> Rekap {{ $stageLabel }}
                &nbsp;·&nbsp;
                <span style="color:#374151;font-size:12px;font-weight:600;text-transform:none;letter-spacing:0;">
                    {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
                    @if($dateFrom !== $dateTo) — {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }} @endif
                </span>
            </div>

            {{-- Filter + counter kanan --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">

                {{-- Counter badges --}}
                <span style="background:#EFF6FF;color:#2563EB;border:1.5px solid #BFDBFE;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-check-circle-fill" style="font-size:11px;"></i>
                    {{ $history->count() }} history
                </span>
                <span style="background:#FEF2F2;color:#DC2626;border:1.5px solid #FECACA;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-x-circle-fill" style="font-size:11px;"></i>
                    {{ $historyFail->count() }} tidak lulus
                </span>

                {{-- Form filter --}}
                <form method="GET" class="d-flex align-items-center gap-2" style="margin:0;">
                    @foreach(request()->except(['date_from','date_to','page','history_tab']) as $k=>$v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <input type="hidden" name="history_tab" value="{{ $activeTab }}">

                    {{-- Tombol Filter Tanggal (buka/tutup inline) --}}
                    <button type="button"
                        onclick="toggleHistFilter('hf-{{ $stageType ?? 'scr' }}')"
                        id="hf-btn-{{ $stageType ?? 'scr' }}"
                        style="background:#fff;border:1.5px solid #E2E8F0;border-radius:9px;padding:6px 13px;font-size:12px;font-weight:600;color:#374151;cursor:pointer;display:flex;align-items:center;gap:6px;transition:all .2s;">
                        <i class="bi bi-calendar3" style="color:#2563EB;font-size:13px;"></i>
                        Filter Tanggal
                    </button>

                    {{-- Input tanggal (tersembunyi, muncul saat klik filter) --}}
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

    @php
        // Konfigurasi shared (dipakai kedua tab)
        $emailIdxId    = isset($emailIdx) ? $emailIdx : 'sstmail';        // DOM id (boleh hyphen)
        $emailJsId     = str_replace('-', '_', $emailIdxId);              // JS function suffix
        $hasEmailStage = !empty($emailStage ?? null);                     // apakah caller bawa $emailStage
        $showStageInfo = in_array($stageType ?? '', ['interview_hr','interview_user']);
        $initialTab    = $activeTab ?? 'lulus';                            // tab default
    @endphp

    {{-- ── Tabs Lulus / Tidak Lulus — JS toggle, tanpa reload ── --}}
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

    {{-- ══ TABEL: render KEDUA tab sekaligus, JS toggle saat klik ══ --}}
    @foreach([['lulus', $history, true], ['tidak_lulus', $historyFail, false]] as [$tabKey, $rows, $isPassed])
    @php
        // Email column hanya tampil di tab Lulus & saat caller bawa emailStage
        $showEmail = $isPassed && $hasEmailStage;
    @endphp
    <div id="histPanel-{{ $tabKey }}-{{ $emailIdxId }}" class="hist-panel" style="display:{{ $initialTab === ($tabKey === 'tidak_lulus' ? 'tidak_lulus' : 'lulus') ? 'block' : 'none' }};">
    <div class="card-body p-0">
        <table data-datatable @if($showEmail) data-no-sort="0,8" @endif data-empty-message="Tidak ada data untuk periode ini" class="table mb-0 align-middle w-100">
            <thead>
                <tr style="background:#F8FAFC;">
                    @if($showEmail)
                    <th style="padding:10px 12px 10px 16px;width:34px;">
                        <input type="checkbox" id="histSelAll-{{ $emailIdxId }}" onclick="histBulkToggleAll_{{ $emailJsId }}(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;">
                    </th>
                    @endif
                    <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Kandidat</th>
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Posisi</th>
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Perusahaan</th>
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Hasil</th>
                    @if($showStageInfo)
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Stage Terakhir</th>
                    @endif
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Skor</th>
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Catatan</th>
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Status Lanjut</th>
                    @if($showEmail)
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;text-align:center;">Email</th>
                    @endif
                    <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Diproses</th>
                </tr>
            </thead>
            <tbody>
            @foreach($rows->sortByDesc(fn($a)=>$a->updated_at) as $app)
            @php
                $assessmentSrc = null; // 'normal' | 'override' | 'skip' (hanya utk stageType=assessment)

                if (($stageType ?? '') === 'assessment') {
                    // Pakai psikotest session terbaru
                    $scr = $app->psikotestSessions?->sortByDesc('updated_at')->first();
                    $scrScore = $scr?->score;
                    $scrNotes = $scr?->notes;
                    $scrDate  = $scr?->result_released_at ?? $scr?->updated_at ?? $app->updated_at;

                    // Deteksi sumber dari statusLog terakhir yang transisi ke assessment_passed/rejected
                    $log = $app->statusLogs?->whereIn('to_status', ['assessment_passed','rejected'])
                                            ->sortByDesc('created_at')->first();
                    $logNotes = strtolower($log?->notes ?? '');
                    if (str_contains($logNotes, 'dilewati')) {
                        $assessmentSrc = 'skip';
                    } elseif (str_contains($logNotes, 'override') || str_contains($logNotes, 'bulk manual')) {
                        $assessmentSrc = 'override';
                    } else {
                        $assessmentSrc = 'normal';
                    }
                } elseif ($showStageInfo) {
                    $scr = $app->interviews?->filter(fn($i) => $i->status === 'completed' && $i->results?->count())
                                            ->sortByDesc('updated_at')->first()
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
                // $isPassed sudah di-set di outer foreach
                $emailSent = $showEmail ? ($scr?->pass_email_sent_at) : null;

                // Label stage terakhir untuk interview history
                $stageBadge = null;
                if ($showStageInfo && $scr && method_exists($scr, 'getAttribute')) {
                    $type = $scr->interview_type ?? null;
                    if ($type === 'hr')   $stageBadge = ['Interview HR',   '#7C3AED', '#EDE9FE'];
                    if ($type === 'user') $stageBadge = ['Interview User', '#059669', '#D1FAE5'];
                }
            @endphp
            <tr style="border-bottom:1px solid #F1F5F9;" data-app-id="{{ $app->id }}">
                @if($showEmail)
                <td style="padding:11px 12px 11px 16px;">
                    <input type="checkbox" class="hist-cb-{{ $emailIdxId }} sched-cb"
                        value="{{ $app->id }}"
                        data-app-id="{{ $app->id }}"
                        data-display-name="{{ $app->user->name }}"
                        data-email="{{ $app->user->email }}"
                        data-job="{{ $app->job->title ?? '-' }}"
                        data-company="{{ $app->job->company->name ?? '-' }}"
                        onclick="histBulkUpdate_{{ $emailJsId }}()"
                        style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;">
                </td>
                @endif
                <td style="padding:11px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,{{ $isPassed ? '#059669,#065F46' : '#DC2626,#7F1D1D' }});color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#111827;">{{ $app->user->name }}</div>
                            <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:12.5px;color:#374151;">{{ $app->job->title??'-' }}</td>
                <td>@include('hrd.nonstaff._company-badge',['company'=>$app->job->company??null])</td>
                <td>
                    <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-start;">
                        <span style="background:{{ $isPassed?'#D1FAE5':'#FEE2E2' }};color:{{ $isPassed?'#065F46':'#DC2626' }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">
                            {{ $isPassed ? '✅ Lulus' : '❌ Tidak Lulus' }}
                        </span>
                        @if($assessmentSrc)
                            @php
                                $srcMap = [
                                    'normal'   => ['📊 Skor',       '#EFF6FF', '#1D4ED8', '#BFDBFE'],
                                    'override' => ['✏️ Override',   '#FEF3C7', '#92400E', '#FCD34D'],
                                    'skip'     => ['↪️ Dilewati',   '#F1F5F9', '#475569', '#CBD5E1'],
                                ];
                                $sb = $srcMap[$assessmentSrc];
                            @endphp
                            <span title="Sumber hasil: {{ $assessmentSrc }}" style="background:{{ $sb[1] }};color:{{ $sb[2] }};border:1px solid {{ $sb[3] }};font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;">
                                {{ $sb[0] }}
                            </span>
                        @endif
                    </div>
                </td>
                @if($showStageInfo)
                <td>
                    @if($stageBadge)
                    <span style="background:{{ $stageBadge[2] }};color:{{ $stageBadge[1] }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                        <i class="bi bi-camera-video-fill" style="font-size:10px;"></i> {{ $stageBadge[0] }}
                    </span>
                    @else
                    <span style="color:#CBD5E1;font-size:12px;">—</span>
                    @endif
                </td>
                @endif
                <td>
                    @if($scrScore)
                        <span style="font-size:13px;font-weight:700;color:{{ $scr->score>=70?'#059669':($scr->score>=50?'#D97706':'#DC2626') }};">{{ $scr->score }}</span>
                    @else
                        <span style="color:#CBD5E1;">—</span>
                    @endif
                </td>
                <td style="font-size:12px;color:#64748B;max-width:180px;">{{ $scrNotes ? Str::limit($scrNotes,60) : '—' }}</td>
                <td>
                    @if($isPassed)
                    @php
                        // Next stage tergantung interview type yang baru lulus
                        $nextLabel = $nextStage;
                        if ($showStageInfo && isset($scr->interview_type)) {
                            $nextLabel = $scr->interview_type === 'hr' ? 'Interview User' : 'Assessment';
                        }
                    @endphp
                    <span style="background:#EFF6FF;color:#2563EB;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                        <i class="bi bi-arrow-right-circle-fill" style="font-size:10px;"></i> {{ $nextLabel }}
                    </span>
                    @else
                    <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">
                        ✕ Proses Dihentikan
                    </span>
                    @endif
                </td>
                @if($showEmail)
                <td style="text-align:center;">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;">
                        @if($emailSent)
                        <span title="Terkirim {{ \Carbon\Carbon::parse($emailSent)->translatedFormat('d M Y H:i') }}"
                            style="display:inline-flex;align-items:center;gap:4px;background:#D1FAE5;color:#065F46;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;">
                            <i class="bi bi-check-circle-fill" style="font-size:10px;"></i> Terkirim
                        </span>
                        @else
                        <span style="display:inline-flex;align-items:center;gap:4px;background:#FEF3C7;color:#92400E;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;">
                            <i class="bi bi-clock" style="font-size:10px;"></i> Belum
                        </span>
                        @endif
                        <button type="button"
                            onclick="openInviteEmailSingle_{{ $emailJsId }}({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->user->email ?? '') }}','{{ addslashes($app->job->title ?? '-') }}','{{ addslashes($app->job->company->name ?? '-') }}','','')"
                            title="Kirim email{{ $emailSent ? ' lagi' : '' }}"
                            style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border:none;padding:4px 10px;border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;box-shadow:0 2px 6px rgba(8,145,178,.25);">
                            <i class="bi bi-send" style="font-size:10px;"></i> {{ $emailSent ? 'Kirim Ulang' : 'Kirim' }}
                        </button>
                    </div>
                </td>
                @endif
                <td style="font-size:11.5px;color:#94A3B8;">
                    {{ $scrDate ? \Carbon\Carbon::parse($scrDate)->format('d M Y') : '—' }}
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    </div>
    @endforeach
</div>

{{-- ── Tab switcher (client-side) + bulk-select script ── --}}
<script>
(function(){
    const DOMID = '{{ $emailIdxId }}';
    const FNID  = '{{ $emailJsId }}';

    // ── Tab toggle Lulus / Tidak Lulus — TANPA reload halaman ──
    window['histSwitchTab_' + FNID] = function(tab) {
        const isLulus = tab === 'lulus';
        const lulusKey  = 'lulus';
        const tlKey     = 'tidak_lulus';

        // Toggle panel visibility
        const pLulus = document.getElementById('histPanel-' + lulusKey + '-' + DOMID);
        const pTl    = document.getElementById('histPanel-' + tlKey   + '-' + DOMID);
        if (pLulus) pLulus.style.display = isLulus ? 'block' : 'none';
        if (pTl)    pTl.style.display    = isLulus ? 'none'  : 'block';

        // Toggle button styling
        const btnLulus = document.getElementById('histTabBtn-lulus-' + DOMID);
        const btnTl    = document.getElementById('histTabBtn-tidakLulus-' + DOMID);
        if (btnLulus) {
            btnLulus.style.borderBottomColor = isLulus ? '#059669' : 'transparent';
            btnLulus.style.color = isLulus ? '#059669' : '#94A3B8';
            const badge = btnLulus.querySelector('span');
            if (badge) {
                badge.style.background = isLulus ? '#D1FAE5' : '#F1F5F9';
                badge.style.color      = isLulus ? '#065F46' : '#94A3B8';
            }
        }
        if (btnTl) {
            btnTl.style.borderBottomColor = isLulus ? 'transparent' : '#DC2626';
            btnTl.style.color = isLulus ? '#94A3B8' : '#DC2626';
            const badge = btnTl.querySelector('span');
            if (badge) {
                badge.style.background = isLulus ? '#F1F5F9' : '#FEE2E2';
                badge.style.color      = isLulus ? '#94A3B8' : '#DC2626';
            }
        }

        // Sembunyikan bulk bar saat tab Tidak Lulus (bulk email hanya untuk Lulus)
        const bulkBar = document.getElementById('histBulkBar-' + DOMID);
        if (bulkBar && !isLulus) bulkBar.style.display = 'none';

        // DataTables column adjust setelah show (kolom width bisa kacau saat tabel tadinya hidden)
        if (window.jQuery && jQuery.fn.DataTable) {
            const visiblePanel = isLulus ? pLulus : pTl;
            if (visiblePanel) {
                const $tbl = jQuery(visiblePanel).find('table[data-datatable]');
                if ($tbl.length && jQuery.fn.DataTable.isDataTable($tbl)) {
                    $tbl.DataTable().columns.adjust();
                }
            }
        }
    };

    // ── Bulk-select handlers (hanya tab Lulus yg punya checkbox email) ──
    function bar()  { return document.getElementById('histBulkBar-' + DOMID); }
    function count(){ return document.getElementById('histBulkCount-' + DOMID); }
    function head() { return document.getElementById('histSelAll-' + DOMID); }
    function cbs()  { return document.querySelectorAll('.hist-cb-' + DOMID); }

    window['histBulkUpdate_' + FNID] = function() {
        const b = bar(); if (!b) return;
        const checked = Array.from(cbs()).filter(cb => cb.checked);
        const c = count(); if (c) c.textContent = checked.length;
        b.style.display = checked.length > 0 ? 'flex' : 'none';
        const all = cbs();
        const h = head();
        if (h) {
            h.checked = checked.length > 0 && checked.length === all.length;
            h.indeterminate = checked.length > 0 && checked.length < all.length;
        }
    };
    window['histBulkToggleAll_' + FNID] = function(headerCb) {
        cbs().forEach(cb => cb.checked = headerCb.checked);
        window['histBulkUpdate_' + FNID]();
    };
    window['histBulkClear_' + FNID] = function() {
        cbs().forEach(cb => cb.checked = false);
        const h = head();
        if (h) { h.checked = false; h.indeterminate = false; }
        window['histBulkUpdate_' + FNID]();
    };
})();
</script>

@once
@push('scripts')
<script>
function toggleHistFilter(id) {
    const el  = document.getElementById(id);
    const btn = document.getElementById(id.replace('hf-','hf-btn-'));
    const isOpen = el.style.display === 'flex';
    el.style.display  = isOpen ? 'none' : 'flex';
    if (btn) {
        btn.style.background    = isOpen ? '#fff' : '#EFF6FF';
        btn.style.borderColor   = isOpen ? '#E2E8F0' : '#93C5FD';
        btn.style.color         = isOpen ? '#374151' : '#2563EB';
    }
}
</script>
@endpush
@endonce
