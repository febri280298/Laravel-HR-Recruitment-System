@extends('layouts.app')
@section('title','Medical Check Up')
@section('page-title','Non-Staff — Tahap 5: Medical Check Up')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $mcReadyData = $readyToSchedule->map(function($app) use ($companyColors) {
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'        => $app->id,
            'name'          => $app->user->name,
            'initial'       => mb_substr($app->user->name, 0, 1),
            'email'         => $app->user->email ?? '',
            'job_title'     => $app->job?->title ?? '-',
            'dept_name'     => $app->job?->department?->name ?? '-',
            'company_code'  => $coCode,
            'company_fg'    => $coCol[0],
            'company_bg'    => $coCol[1],
            'applied_date'  => $app->created_at->format('d M Y'),
            'applied_iso'   => $app->created_at->toIso8601String(),
        ];
    })->values();

    $mcScheduledData = $scheduled->map(function($app) use ($companyColors) {
        $mcu = $app->medicalCheckup;
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        $rMap = [
            'fit'            => ['#D1FAE5','#065F46','✅ Fit'],
            'fit_with_notes' => ['#FEF3C7','#D97706','⚠️ Fit+Catatan'],
            'unfit'          => ['#FEE2E2','#DC2626','❌ Unfit'],
            'pending'        => ['#FEF3C7','#D97706','⏳ Menunggu'],
        ];
        $hasResult = $mcu && $mcu->result && $mcu->result !== 'pending';
        $rKey = $mcu?->result ?? 'pending';
        $r = $rMap[$rKey] ?? ['#F1F5F9','#64748B', $rKey];
        return [
            'app_id'          => $app->id,
            'mcu_id'          => $mcu?->id,
            'has_result'      => $hasResult,
            'name'            => $app->user->name,
            'initial'         => mb_substr($app->user->name, 0, 1),
            'email'           => $app->user->email ?? '',
            'job_title'       => $app->job?->title ?? '-',
            'dept_name'       => $app->job?->department?->name ?? '-',
            'job_company'     => $app->job?->company?->name ?? '',
            'company_code'    => $coCode,
            'company_fg'      => $coCol[0],
            'company_bg'      => $coCol[1],
            'clinic_name'     => $mcu?->clinic_name ?? '-',
            'clinic_address'  => $mcu?->clinic_address ? \Str::limit($mcu->clinic_address, 30) : '',
            'clinic_full'     => ($mcu?->clinic_name ?? '') . ($mcu?->clinic_address ? ' — '.$mcu->clinic_address : ''),
            'scheduled_fmt'   => $mcu?->scheduled_date?->format('d M Y') ?? '-',
            'scheduled_iso'   => $mcu?->scheduled_date?->toIso8601String(),
            'scheduled_at_sub'=> $mcu?->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('Y-m-d 08:00:00') : '',
            'result_key'      => $rKey,
            'result_bg'       => $r[0],
            'result_fg'       => $r[1],
            'result_label'    => $r[2],
            'email_sent_at'   => $mcu?->email_sent_at ? \Carbon\Carbon::parse($mcu->email_sent_at)->format('d M Y H:i') : null,
            'email_sent_to'   => $mcu?->email_sent_to,
            'letter_url'      => route('hrd.nonstaff.medical.letter', $app->id),
            'cancel_url'      => $mcu ? route('hrd.nonstaff.medical.cancel', $mcu->id) : '',
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 4; @endphp
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')

@include('hrd.nonstaff._company-filter')

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<style>
.mcb-bulk-bar { display:none; align-items:center; justify-content:space-between; gap:10px; padding:10px 16px; }
.mcb-bulk-bar.green { background:linear-gradient(135deg,#D1FAE5,#A7F3D0); border-bottom:1.5px solid #6EE7B7; }
.mcb-bulk-bar.cyan  { background:linear-gradient(135deg,#CFFAFE,#A5F3FC); border-bottom:1.5px solid #67E8F9; }
.mcb-bulk-pill { color:#fff; font-size:11px; font-weight:800; padding:3px 11px; border-radius:20px; }
.mcb-bulk-btn { border:none; cursor:pointer; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; gap:6px; color:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08); }
.mcb-bulk-btn:hover { transform:translateY(-1px); }
.mcb-bulk-btn.green { background:linear-gradient(135deg,#047857,#10B981); }
.mcb-bulk-btn.cyan  { background:linear-gradient(135deg,#0E7490,#0891B2); }
.mcb-bulk-btn.amber { background:linear-gradient(135deg,#92400E,#D97706); }
.mcb-cb { width:16px; height:16px; cursor:pointer; }
.mcb-cb.green { accent-color:#059669; }
.mcb-cb.cyan  { accent-color:#0891B2; }

.mcb-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.mcb-overlay.show { display:block; opacity:1; }
.mcb-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(620px,96vw); max-height:92vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.mcb-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.mcb-header { padding:18px 22px 16px; position:relative; overflow:hidden; }
.mcb-header::before { content:''; position:absolute; top:-25px; right:-25px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.08); }
.mcb-body { padding:18px 22px; overflow-y:auto; flex:1; }
.mcb-footer { padding:14px 22px 20px; display:flex; gap:10px; border-top:1px solid #F1F5F9; }
.mcb-input { width:100%; padding:10px 12px; border-radius:11px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; box-sizing:border-box; font-family:inherit; }
.mcb-input:focus { border-color:#059669; box-shadow:0 0 0 3px rgba(5,150,105,.12); }
.mcb-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:6px; }
.mcb-name-list { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; max-height:160px; overflow-y:auto; margin-bottom:14px; }
.mcb-chip { display:inline-flex; align-items:center; gap:7px; padding:5px 11px; background:#fff; border:1.5px solid #E2E8F0; border-radius:20px; font-size:12px; font-weight:600; color:#1E293B; }
.mcb-chip-av { width:20px; height:20px; border-radius:50%; background:linear-gradient(135deg,#047857,#10B981); color:#fff; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; }
.mcb-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px; }
.mcb-options { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:14px; }
.mcb-option { cursor:pointer; padding:13px 10px; border-radius:14px; border:2px solid #E5E7EB; background:#FAFAFA; display:flex; flex-direction:column; align-items:center; transition:all .15s; }
.mcb-option:hover { border-color:#059669; background:#F0FDF4; }
.mcb-option.picked-fit  { border-color:#86EFAC; background:#D1FAE5; }
.mcb-option.picked-fitn { border-color:#FDE68A; background:#FEF3C7; }
.mcb-option.picked-unfit { border-color:#FCA5A5; background:#FEE2E2; }
</style>

{{-- ══ SIAP DIJADWALKAN MCU — Full Width Table ══ --}}
<div class="card mb-4" style="border:2px solid #BBF7D0;">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#F0FDF4;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#059669;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-heart-pulse-fill text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#064E3B;">Siap Dijadwalkan MCU</div>
                <div style="font-size:11px;color:#059669;">Lulus semua interview — menunggu jadwal medical check up</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span style="background:#059669;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">
                {{ $readyToSchedule->count() }} kandidat
            </span>
        </div>
    </div>

    {{-- ══ BULK ACTION BAR — Jadwal MCU Kumpulan ══ --}}
    <div id="readyBulkBar" class="mcb-bulk-bar green">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="mcb-bulk-pill" style="background:#047857;"><span id="readyBulkCount">0</span> dipilih</span>
            <button type="button" onclick="readyBulkClear()" style="background:transparent;border:none;color:#065F46;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
        </div>
        <button type="button" class="mcb-bulk-btn green" onclick="openMCUBulkSchedule()">
            <i class="bi bi-calendar-plus"></i> Jadwal MCU Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agMcReadyGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._mcReadyData = @json($mcReadyData);</script>
    </div>

@if(false)
        <table>
                <tbody>
                @foreach($readyToSchedule as $app)
                <tr style="border-bottom:1px solid #DCFCE7;transition:background .15s;" onmouseover="this.style.background='#F0FDF4'" onmouseout="this.style.background=''">
                    <td style="padding:12px 12px;">
                        <input type="checkbox" class="mcb-cb green ready-cb" value="{{ $app->id }}"
                               data-display-name="{{ $app->user->name }}"
                               data-job="{{ $app->job->title ?? '' }}"
                               onclick="readyBulkUpdate()">
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#059669,#064E3B);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                            <div>
                                <div style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $app->user->name }}</div>
                                <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="font-size:13px;font-weight:600;color:#374151;">{{ $app->job->title ?? '-' }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $app->job->department->name ?? '-' }}</div>
                    </td>
                    <td style="padding:12px 16px;">
                        @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
                    </td>
                    <td style="padding:12px 16px;font-size:12px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
                    <td style="padding:12px 16px;text-align:center;">
                        <div class="d-flex gap-1 justify-content-center">
                            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;"
                                onclick="openMCU({{ $app->id }},'{{ addslashes($app->user->name) }}')">
                                <i class="bi bi-calendar-plus me-1"></i>Jadwalkan MCU
                            </button>
                            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;"
                                onclick="openSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','medical','Medical Check Up')" title="Lewati MCU">
                                <i class="bi bi-skip-forward me-1"></i>Lewati
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
@endif {{-- close ready legacy --}}
</div>

{{-- ══ JADWAL MCU BERJALAN — Full Width ══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#0891B2;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-hospital text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#1E293B;">Jadwal MCU Berjalan</div>
                <div style="font-size:11px;color:#64748B;">Kandidat yang sudah memiliki jadwal MCU</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span style="background:#CFFAFE;color:#0E7490;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">
                {{ $scheduled->count() }} jadwal
            </span>
        </div>
    </div>

    {{-- ══ BULK ACTION BAR — Email + Hasil ══ --}}
    <div id="schedBulkBar" class="mcb-bulk-bar cyan">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="mcb-bulk-pill" style="background:#0E7490;"><span id="schedBulkCount">0</span> dipilih</span>
            <button type="button" onclick="schedBulkClear()" style="background:transparent;border:none;color:#0E7490;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="mcb-bulk-btn cyan" onclick="openInviteEmailBulk_mc()">
                <i class="bi bi-envelope-paper-fill"></i> Kirim Email Undangan
            </button>
            <button type="button" class="mcb-bulk-btn amber" onclick="openMCUBulkResult()">
                <i class="bi bi-clipboard-check"></i> Input Hasil Kumpulan
            </button>
        </div>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agMcSchedGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._mcSchedData = @json($mcScheduledData);</script>
    </div>

@if(false)
        <table>
                <tbody>
                @foreach($scheduled as $app)
                @php
                    $mcu = $app->medicalCheckup;
                    $rMap = [
                        'fit'            => ['#D1FAE5','#065F46','✅ Fit'],
                        'fit_with_notes' => ['#FEF3C7','#D97706','⚠️ Fit+Catatan'],
                        'unfit'          => ['#FEE2E2','#DC2626','❌ Unfit'],
                        'pending'        => ['#FEF3C7','#D97706','⏳ Menunggu'],
                    ];
                    $hasResult = $mcu && $mcu->result && $mcu->result !== 'pending';
                    $rKey = $mcu?->result ?? 'pending';
                    $r = $rMap[$rKey] ?? ['#F1F5F9','#64748B',$rKey];
                    $emailSentAt = $mcu?->email_sent_at;
                    $emailSentTo = $mcu?->email_sent_to;
                @endphp
                <tr style="border-bottom:1px solid #F1F5F9;transition:background .15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                    <td style="padding:12px 12px;">
                        @if($mcu && !$hasResult)
                            <input type="checkbox" class="mcb-cb cyan sched-cb" value="{{ $mcu->id }}"
                                   data-app-id="{{ $app->id }}"
                                   data-display-name="{{ $app->user->name }}"
                                   data-email="{{ $app->user->email ?? '' }}"
                                   data-job="{{ $app->job->title ?? '' }}"
                                   data-company="{{ $app->job->company->name ?? '' }}"
                                   data-scheduled-at="{{ $mcu->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('Y-m-d 08:00:00') : '' }}"
                                   data-location="{{ ($mcu->clinic_name ?? '') . ($mcu->clinic_address ? ' — '.$mcu->clinic_address : '') }}"
                                   onclick="schedBulkUpdate()">
                        @endif
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0891B2,#0E7490);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#1E293B;">{{ $app->user->name }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="font-size:13px;font-weight:500;color:#374151;">{{ $app->job->title ?? '-' }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $app->job->department->name ?? '-' }}</div>
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="font-size:13px;font-weight:600;color:#1E293B;">{{ $mcu?->clinic_name ?? '-' }}</div>
                        @if($mcu?->clinic_address)
                        <div style="font-size:11px;color:#94A3B8;">{{ Str::limit($mcu->clinic_address, 30) }}</div>
                        @endif
                    </td>
                    <td style="padding:12px 16px;font-size:12.5px;font-weight:600;color:#1E293B;">
                        {{ $mcu?->scheduled_date?->format('d M Y') ?? '-' }}
                    </td>
                    <td style="padding:12px 16px;">
                        <span style="background:{{ $r[0] }};color:{{ $r[1] }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $r[2] }}</span>
                    </td>
                    <td style="padding:12px 16px;">
                        @if($emailSentAt)
                            <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Sudah dikirim</span>
                            <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($emailSentAt)->format('d M Y H:i') }}</div>
                            @if($emailSentTo)<div style="font-size:10.5px;color:#94A3B8;">{{ $emailSentTo }}</div>@endif
                        @else
                            <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Belum dikirim</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;text-align:center;">
                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                            <a href="{{ route('hrd.nonstaff.medical.letter', $app) }}" target="_blank"
                                class="btn btn-sm" style="background:#DBEAFE;color:#2563EB;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;">
                                <i class="bi bi-file-earmark-pdf me-1"></i>Surat
                            </a>
                            @if($mcu && !$hasResult)
                            <button type="button" class="btn btn-sm fw-bold"
                                style="background:{{ $emailSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $emailSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $emailSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                                onclick="openInviteEmailSingle_mc({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}', '{{ $mcu->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('Y-m-d 08:00:00') : '' }}', '{{ addslashes(($mcu->clinic_name ?? '') . ($mcu->clinic_address ? ' — '.$mcu->clinic_address : '')) }}')">
                                <i class="bi bi-envelope{{ $emailSentAt ? '-arrow-up' : '' }}"></i> {{ $emailSentAt ? 'Resend' : 'Email' }}
                            </button>
                            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;"
                                onclick="openMCUHasil({{ $mcu->id }})">
                                <i class="bi bi-clipboard-check me-1"></i>Hasil
                            </button>
                            <form method="POST" action="{{ route('hrd.nonstaff.medical.cancel', $mcu) }}" class="d-inline"
                                  onsubmit="return confirm('Batalkan jadwal MCU untuk {{ addslashes($app->user->name) }}?\n\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" title="Batalkan jadwal MCU"
                                    style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 9px;">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
@endif {{-- close sched legacy --}}
</div>

{{-- ══ MODAL: BULK SCHEDULE MCU ══ --}}
<div id="mcbSchedOverlay" class="mcb-overlay" onclick="closeMCUBulkSchedule()"></div>
<div id="mcbSchedPanel" class="mcb-panel">
    <div class="mcb-header" style="background:linear-gradient(135deg,#064E3B,#059669,#10B981);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Non-Staff · Tahap 6 · Bulk</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">🏥 Jadwal MCU Kumpulan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Klinik & tanggal yang sama untuk <strong id="mcbCount">0</strong> kandidat</div>
            </div>
            <button onclick="closeMCUBulkSchedule()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.medical.bulk-schedule') }}" id="mcbSchedForm">
        @csrf
        <div id="mcbSchedIds"></div>
        <div class="mcb-body">
            <label class="mcb-label">Daftar Kandidat (<span id="mcbCountText">0</span>)</label>
            <div id="mcbNames" class="mcb-name-list"></div>

            <label class="mcb-label">Pilih Klinik / RS dari Master Data *</label>
            <select name="clinic_id" id="mcbClinicSelect" class="mcb-input" onchange="mcbFillClinic()" required style="margin-bottom:12px;">
                <option value="">— Pilih klinik / RS —</option>
                @foreach($clinics ?? [] as $cl)
                <option value="{{ $cl->id }}"
                        data-name="{{ $cl->name }}"
                        data-address="{{ $cl->address }}"
                        data-phone="{{ $cl->phone }}">
                    {{ $cl->code }} · {{ $cl->name }}{{ $cl->city ? ' — '.$cl->city : '' }}
                </option>
                @endforeach
            </select>
            <div style="font-size:11px;color:#94A3B8;margin-bottom:12px;">
                💡 Daftar klinik dikelola di <a href="{{ route('admin.clinics.index') }}" target="_blank" style="color:#0891B2;font-weight:700;text-decoration:none;">Admin → Master Klinik / RS</a>.
                Hubungi Super Admin kalau klinik yang dipakai belum ada.
            </div>

            {{-- Snapshot data klinik (read-only setelah pilih) --}}
            <div id="mcbClinicPreview" style="display:none;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:11px;padding:12px 14px;margin-bottom:12px;">
                <div style="font-size:13.5px;font-weight:700;color:#065F46;" id="mcbClinicName"></div>
                <div style="font-size:11.5px;color:#047857;margin-top:3px;" id="mcbClinicAddr"></div>
                <div style="font-size:11.5px;color:#047857;" id="mcbClinicPhone"></div>
            </div>

            {{-- Hidden snapshot fields untuk fallback --}}
            <input type="hidden" name="clinic_name" id="mcbClinicNameHidden">
            <input type="hidden" name="clinic_address" id="mcbClinicAddressHidden">
            <input type="hidden" name="clinic_phone" id="mcbClinicPhoneHidden">

            <label class="mcb-label">Tanggal MCU *</label>
            <input type="date" name="scheduled_date" class="mcb-input" required min="{{ now()->addDay()->format('Y-m-d') }}" style="margin-bottom:12px;">

            <div style="margin-top:10px;padding:10px 13px;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:10px;font-size:11.5px;color:#065F46;">
                💡 Surat pengantar MCU otomatis ter-generate dengan nomor surat untuk setiap kandidat. Bisa di-download per kandidat dari kolom <strong>Surat</strong>.
            </div>
        </div>
        <div class="mcb-footer">
            <button type="button" class="mcb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeMCUBulkSchedule()">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#047857,#10B981);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(5,150,105,.35);">
                <i class="bi bi-calendar-plus"></i> Simpan Jadwal MCU
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: BULK INPUT HASIL MCU ══ --}}
<div id="mcbResultOverlay" class="mcb-overlay" onclick="closeMCUBulkResult()"></div>
<div id="mcbResultPanel" class="mcb-panel">
    <div class="mcb-header" style="background:linear-gradient(135deg,#92400E,#D97706,#F59E0B);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Non-Staff · Tahap 6 · Bulk</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">📝 Input Hasil MCU Kumpulan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Hasil sama untuk <strong id="mcbResultCount">0</strong> kandidat</div>
            </div>
            <button onclick="closeMCUBulkResult()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.medical.bulk-result') }}" id="mcbResultForm">
        @csrf
        <div id="mcbResultIds"></div>
        <div class="mcb-body">
            <label class="mcb-label">Daftar Kandidat (<span id="mcbResultCountText">0</span>)</label>
            <div id="mcbResultNames" class="mcb-name-list"></div>

            <label class="mcb-label">Hasil MCU *</label>
            <div class="mcb-options">
                <label class="mcb-option" id="mcbOptFit" onclick="mcbPickResult('fit')">
                    <input type="radio" name="result" value="fit" style="display:none;">
                    <span style="font-size:26px;margin-bottom:4px;">✅</span>
                    <span style="font-size:12.5px;font-weight:800;color:#059669;">Fit</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;">Sehat sepenuhnya</span>
                </label>
                <label class="mcb-option" id="mcbOptFitN" onclick="mcbPickResult('fit_with_notes')">
                    <input type="radio" name="result" value="fit_with_notes" style="display:none;">
                    <span style="font-size:26px;margin-bottom:4px;">⚠️</span>
                    <span style="font-size:12.5px;font-weight:800;color:#D97706;">Fit + Catatan</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;">Lulus dengan catatan</span>
                </label>
                <label class="mcb-option" id="mcbOptUnfit" onclick="mcbPickResult('unfit')">
                    <input type="radio" name="result" value="unfit" style="display:none;">
                    <span style="font-size:26px;margin-bottom:4px;">❌</span>
                    <span style="font-size:12.5px;font-weight:800;color:#DC2626;">Unfit</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;">Tidak fit</span>
                </label>
            </div>

            <label class="mcb-label">Catatan Medis</label>
            <textarea name="result_notes" rows="3" class="mcb-input" style="resize:vertical;" placeholder="Catatan dari dokter klinik (riwayat penyakit, anjuran, dll)..."></textarea>
        </div>
        <div class="mcb-footer">
            <button type="button" class="mcb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeMCUBulkResult()">Batal</button>
            <button type="submit" id="mcbResultSubmit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(217,119,6,.35);">
                <i class="bi bi-clipboard-check"></i> Simpan Hasil MCU
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: KIRIM EMAIL UNDANGAN MCU ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'mc',
    'stageKey'  => 'mcu_invite',
    'stageName' => 'Medical Check Up',
    'eventKey'  => 'ns_medical_scheduled',
])

{{-- ══ HISTORY & GAGAL ══ --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Medical Check Up
    </div>
    @include('hrd.nonstaff._history-panel', [
        'stageLabel' => 'Medical Check Up',
        'stageType'  => 'medical',
    ])
</div>

@push('scripts')
<script>
// ══════════════════════════════════════════════════════════════
// BULK 1 — Jadwal MCU Kumpulan
// ══════════════════════════════════════════════════════════════
let _agMcReadyApi = null;
function readyBulkUpdate() {
    const rows = _agMcReadyApi ? _agMcReadyApi.getSelectedRows() : [];
    document.getElementById('readyBulkCount').textContent = rows.length;
    document.getElementById('readyBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyBulkClear() {
    if (_agMcReadyApi) _agMcReadyApi.deselectAll();
    readyBulkUpdate();
}

// Auto-fill data klinik dari master saat pilih dropdown
function mcbFillClinic() {
    const sel = document.getElementById('mcbClinicSelect');
    const opt = sel.options[sel.selectedIndex];
    const name    = opt?.dataset.name    || '';
    const address = opt?.dataset.address || '';
    const phone   = opt?.dataset.phone   || '';

    document.getElementById('mcbClinicNameHidden').value    = name;
    document.getElementById('mcbClinicAddressHidden').value = address;
    document.getElementById('mcbClinicPhoneHidden').value   = phone;

    if (sel.value) {
        document.getElementById('mcbClinicName').textContent  = '🏥 ' + name;
        document.getElementById('mcbClinicAddr').textContent  = address ? '📍 ' + address : '';
        document.getElementById('mcbClinicPhone').textContent = phone   ? '📞 ' + phone   : '';
        document.getElementById('mcbClinicPreview').style.display = 'block';
    } else {
        document.getElementById('mcbClinicPreview').style.display = 'none';
    }
}

function openMCUBulkSchedule() {
    const rows = _agMcReadyApi ? _agMcReadyApi.getSelectedRows() : [];
    if (rows.length === 0) return;

    const namesEl = document.getElementById('mcbNames');
    const idsEl   = document.getElementById('mcbSchedIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="mcb-chip" title="${job}"><span class="mcb-chip-av">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${r.app_id}">`);
    });

    document.getElementById('mcbCount').textContent     = rows.length;
    document.getElementById('mcbCountText').textContent = rows.length;

    const bd = document.getElementById('mcbSchedOverlay');
    const pn = document.getElementById('mcbSchedPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
    if (window.fpRebind) setTimeout(() => window.fpRebind(pn), 50);
}
function closeMCUBulkSchedule() {
    const bd = document.getElementById('mcbSchedOverlay');
    const pn = document.getElementById('mcbSchedPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

// ══════════════════════════════════════════════════════════════
// BULK 2 — Email + Hasil — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agMcSchedApi = null;

function _mcSchedSelectableRows() {
    if (!_agMcSchedApi) return [];
    return _agMcSchedApi.getSelectedRows().filter(r => r.mcu_id && !r.has_result);
}
function schedBulkUpdate() {
    const rows = _mcSchedSelectableRows();
    document.getElementById('schedBulkCount').textContent = rows.length;
    document.getElementById('schedBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function schedBulkClear() {
    if (_agMcSchedApi) _agMcSchedApi.deselectAll();
    schedBulkUpdate();
}
window._invBulkProvider_mc = function() {
    return _mcSchedSelectableRows().map(r => ({
        id:          String(r.app_id),
        name:        r.name || '',
        email:       r.email || '',
        job:         r.job_title || '',
        company:     r.job_company || '',
        scheduledAt: r.scheduled_at_sub || '',
        location:    r.clinic_full || '',
    }));
};

// ══════════════════════════════════════════════════════════════
// BULK 3 — Hasil MCU Kumpulan
// ══════════════════════════════════════════════════════════════
let _mcbPickedResult = null;
function mcbPickResult(val) {
    _mcbPickedResult = val;
    ['Fit','FitN','Unfit'].forEach(k => {
        const el = document.getElementById('mcbOpt'+k);
        if (el) el.classList.remove('picked-fit','picked-fitn','picked-unfit');
    });
    if (val === 'fit')             document.getElementById('mcbOptFit').classList.add('picked-fit');
    else if (val === 'fit_with_notes') document.getElementById('mcbOptFitN').classList.add('picked-fitn');
    else                           document.getElementById('mcbOptUnfit').classList.add('picked-unfit');

    document.querySelectorAll('#mcbResultForm input[name="result"]').forEach(r => r.checked = (r.value === val));
}

function openMCUBulkResult() {
    const rows = _mcSchedSelectableRows();
    if (rows.length === 0) return;

    const namesEl = document.getElementById('mcbResultNames');
    const idsEl   = document.getElementById('mcbResultIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="mcb-chip" title="${job}"><span class="mcb-chip-av" style="background:linear-gradient(135deg,#92400E,#D97706);">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="mcu_ids[]" value="${r.mcu_id}">`);
    });

    document.getElementById('mcbResultCount').textContent     = rows.length;
    document.getElementById('mcbResultCountText').textContent = rows.length;

    _mcbPickedResult = null;
    ['Fit','FitN','Unfit'].forEach(k => document.getElementById('mcbOpt'+k)?.classList.remove('picked-fit','picked-fitn','picked-unfit'));
    document.querySelectorAll('#mcbResultForm input[name="result"]').forEach(r => r.checked = false);
    document.querySelector('#mcbResultForm textarea[name="result_notes"]').value = '';

    const bd = document.getElementById('mcbResultOverlay');
    const pn = document.getElementById('mcbResultPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
}
function closeMCUBulkResult() {
    const bd = document.getElementById('mcbResultOverlay');
    const pn = document.getElementById('mcbResultPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

document.getElementById('mcbResultForm')?.addEventListener('submit', function(e) {
    if (!_mcbPickedResult) {
        e.preventDefault();
        alert('Pilih hasil MCU: Fit, Fit + Catatan, atau Unfit.');
        return;
    }
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeMCUBulkSchedule();
        closeMCUBulkResult();
        if (window.closeInviteModal_mc) window.closeInviteModal_mc();
    }
});
</script>

{{-- ═══ AG GRID INIT — Medical Ready & Scheduled ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── READY ──
    const readyCandidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#059669,#064E3B);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        return `<div style="line-height:1.4;"><div style="font-size:13px;color:#374151;">${esc(r.job_title)}</div><div style="font-size:11px;color:#94A3B8;">${esc(r.dept_name)}</div></div>`;
    };
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '';
        return `<span class="hp-co"><span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};">${esc(r.company_code)}</span></span>`;
    };
    const dateRenderer = (params) => `<span class="hp-muted">${esc(params.value)}</span>`;
    const readyActionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 11px;cursor:pointer;white-space:nowrap;" onclick="openMCU(${r.app_id},'${safeName}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan MCU</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;white-space:nowrap;" onclick="openSkip(${r.app_id},'${safeName}','medical','Medical Check Up')"><i class="bi bi-skip-forward me-1"></i>Lewati</button>
        </div>`;
    };

    const readyCols = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 230, flex: 1.3, cellRenderer: readyCandidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Tgl Lamar', field: 'applied_date', minWidth: 120, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.applied_iso) - new Date(nB.data.applied_iso) },
        { headerName: 'Aksi', minWidth: 240, cellRenderer: readyActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── SCHEDULED ──
    const schedCandidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#0891B2,#0E7490);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const clinicRenderer = (params) => {
        const r = params.data;
        const addr = r.clinic_address ? `<div style="font-size:11px;color:#94A3B8;">${esc(r.clinic_address)}</div>` : '';
        return `<div style="line-height:1.4;"><div style="font-size:13px;font-weight:600;color:#1E293B;">${esc(r.clinic_name)}</div>${addr}</div>`;
    };
    const mcuDateRenderer = (params) => `<span style="font-size:12.5px;font-weight:600;color:#1E293B;">${esc(params.value)}</span>`;
    const resultRenderer = (params) => {
        const r = params.data;
        return `<span class="hp-result"><span class="b" style="background:${escAttr(r.result_bg)};color:${escAttr(r.result_fg)};">${esc(r.result_label)}</span></span>`;
    };
    const invitationRenderer = (params) => {
        const r = params.data;
        if (r.email_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.email_sent_at)}</div>${r.email_sent_to ? `<div class="t">${esc(r.email_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const schedActionRenderer = (params) => {
        const r = params.data;
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const safeLoc     = escAttr(r.clinic_full).replace(/'/g, "\\'");
        const letterBtn = `<a href="${escAttr(r.letter_url)}" target="_blank" class="btn btn-sm" style="background:#DBEAFE;color:#2563EB;border:none;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-file-earmark-pdf"></i> Surat</a>`;
        if (!r.mcu_id || r.has_result) return `<div style="display:flex;gap:5px;justify-content:center;">${letterBtn}</div>`;
        const invIc    = r.email_sent_at ? 'envelope-arrow-up' : 'envelope';
        const invLb    = r.email_sent_at ? 'Resend' : 'Email';
        const invStyle = r.email_sent_at
            ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
            : 'background:#CFFAFE;color:#0E7490;border:1.5px solid #67E8F9;';
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            ${letterBtn}
            <button class="btn btn-sm fw-bold" style="${invStyle}border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openInviteEmailSingle_mc(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.scheduled_at_sub}','${safeLoc}')"><i class="bi bi-${invIc}"></i> ${invLb}</button>
            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;white-space:nowrap;" onclick="openMCUHasil(${r.mcu_id})"><i class="bi bi-clipboard-check me-1"></i>Hasil</button>
            <form method="POST" action="${escAttr(r.cancel_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Batalkan jadwal MCU untuk ${safeName}?\\n\\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                <input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-sm" title="Batalkan jadwal MCU" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 9px;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
            </form>
        </div>`;
    };

    const schedCols = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.mcu_id && !p.data.has_result, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.2, cellRenderer: schedCandidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200} },
        { headerName: 'Posisi', field: 'job_title', minWidth: 170, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Klinik', field: 'clinic_name', minWidth: 180, flex: 1, cellRenderer: clinicRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Tanggal MCU', field: 'scheduled_fmt', minWidth: 130, cellRenderer: mcuDateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.scheduled_iso) - new Date(nB.data.scheduled_iso) },
        { headerName: 'Hasil', field: 'result_key', minWidth: 130, cellRenderer: resultRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Email Undangan', field: 'email_sent_at', minWidth: 160, cellRenderer: invitationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 280, cellRenderer: schedActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const defaultColDef = { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true };
    const commonOpts = {
        defaultColDef,
        suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
    };

    function go() {
        const r = document.getElementById('agMcReadyGrid');
        if (r && window.agGrid) {
            agGrid.createGrid(r, Object.assign({}, commonOpts, {
                columnDefs: readyCols, rowData: window._mcReadyData || [],
                rowSelection: 'multiple',
                getRowId: p => 'mc-r-' + p.data.app_id,
                onSelectionChanged: () => readyBulkUpdate(),
                onGridReady: (p) => { _agMcReadyApi = p.api; p.api.sizeColumnsToFit(); },
                overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Tidak ada kandidat siap dijadwalkan MCU</div></div>',
            }));
        }
        const s = document.getElementById('agMcSchedGrid');
        if (s && window.agGrid) {
            agGrid.createGrid(s, Object.assign({}, commonOpts, {
                columnDefs: schedCols, rowData: window._mcSchedData || [],
                rowSelection: 'multiple',
                getRowId: p => 'mc-s-' + p.data.app_id,
                onSelectionChanged: () => schedBulkUpdate(),
                onGridReady: (p) => { _agMcSchedApi = p.api; p.api.sizeColumnsToFit(); },
                overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada jadwal MCU berjalan</div></div>',
            }));
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection
