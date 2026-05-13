@extends('layouts.app')
@section('title','MCU Staff')
@section('page-title','Staff — Tahap 4: Medical Check Up')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $readyMcData = $ready->map(function($app) use ($companyColors) {
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'        => $app->id,
            'name'          => $app->user->name,
            'initial'       => mb_substr($app->user->name, 0, 1),
            'email'         => $app->user->email ?? '',
            'photo'         => $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null,
            'job_title'     => $app->job?->title ?? '-',
            'company_code'  => $coCode,
            'company_fg'    => $coCol[0],
            'company_bg'    => $coCol[1],
            'company_name'  => $app->job?->company?->name ?? '',
            'mcu_clinic'    => $app->job?->company?->mcu_clinic_name ?? '',
            'mcu_addr'      => $app->job?->company?->mcu_clinic_address ?? '',
            'mcu_phone'     => $app->job?->company?->mcu_clinic_phone ?? '',
        ];
    })->values();

    $schedMcData = $scheduled->map(function($app) use ($companyColors) {
        $mcu = $app->medicalCheckup;
        $emailSentAt = $mcu?->email_sent_at;
        $isDone = $mcu && $mcu->status === 'completed';
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'         => $app->id,
            'mcu_id'         => $mcu?->id,
            'name'           => $app->user->name,
            'email'          => $app->user->email ?? '',
            'job_title'      => $app->job?->title ?? '-',
            'company_code'   => $coCode,
            'company_fg'     => $coCol[0],
            'company_bg'     => $coCol[1],
            'company_name'   => $app->job?->company?->name ?? '',
            'clinic_name'    => $mcu?->clinic_name ?? '-',
            'clinic_phone'   => $mcu?->clinic_phone ?? '',
            'clinic_address' => $mcu?->clinic_address ?? '',
            'sched_date'     => $mcu?->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('d M Y') : '-',
            'sched_iso'      => $mcu?->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->toIso8601String() : null,
            'sched_raw'      => $mcu?->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('Y-m-d H:i:s') : '',
            'email_sent_at'  => $emailSentAt ? \Carbon\Carbon::parse($emailSentAt)->format('d M Y H:i') : null,
            'email_sent_to'  => $mcu?->email_sent_to,
            'is_done'        => $isDone,
            'result'         => $mcu?->result,
            'letter_url'     => route('hrd.staff.medical.letter', $app->id),
            'can_select'     => $mcu && !$isDone,
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 3; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._skip')
<script>window._reviewData = @json($reviewData);</script>

@if(session('success'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;">
    <i class="bi bi-check-circle-fill" style="font-size:16px;"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;">
    <i class="bi bi-x-circle-fill" style="font-size:16px;"></i> {{ session('error') }}
</div>
@endif

{{-- ═══ FILTER PERUSAHAAN ═══ --}}
@include('hrd.nonstaff._company-filter')

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

{{-- ═══ SIAP JADWAL MCU — table + bulk schedule ═══ --}}
<div class="card mb-4" style="border:2px solid #99F6E4;">
    <div class="card-header d-flex align-items-center justify-content-between" style="background:#F0FDFA;border-color:#99F6E4;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <span style="width:32px;height:32px;border-radius:8px;background:#0F766E;display:flex;align-items:center;justify-content:center;font-size:16px;">🏥</span>
            <div>
                <div style="font-size:14px;font-weight:700;color:#134E4A;">Siap Jadwal MCU</div>
                <div style="font-size:11px;color:#0F766E;">Sudah lulus assessment</div>
            </div>
        </div>
        <span style="background:#0F766E;color:#fff;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $ready->count() }} Kandidat</span>
    </div>

    {{-- Bulk bar siap MCU --}}
    <div id="readyMcBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#F0FDFA,#CCFBF1);border-bottom:1.5px solid #99F6E4;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0F766E;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="readyMcCount">0</span> dipilih</span>
            <button type="button" onclick="readyMcClear()" style="background:transparent;border:none;color:#134E4A;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <button type="button" onclick="openBulkScheduleMc()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#134E4A,#0F766E);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(15,118,110,.3);">
            <i class="bi bi-calendar-plus"></i> Jadwalkan Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffReadyMcGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffReadyMcData = @json($readyMcData);</script>
    </div>
    @if(false)
    @if($ready->count() > 0)
    <table id="dt-ready-mc" data-datatable data-no-sort="0,4" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="readyMcAll" onclick="readyMcToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#0F766E;"></th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Posisi</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Perusahaan</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($ready as $app)
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                <input type="checkbox" class="ready-mc-cb" value="{{ $app->id }}"
                    data-display-name="{{ $app->user->name }}" data-job="{{ $app->job->title ?? '-' }}"
                    data-email="{{ $app->user->email ?? '' }}" data-company="{{ $app->job->company->name ?? '' }}"
                    onclick="readyMcUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#0F766E;">
            </td>
            <td style="padding:11px 16px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    @php $photoUrl = $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null; @endphp
                    @if($photoUrl)
                    <div style="width:32px;height:32px;border-radius:50%;background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;flex-shrink:0;border:1.5px solid #E2E8F0;"></div>
                    @else
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0F766E,#0891B2);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                    @endif
                    <div>
                        <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                    </div>
                </div>
            </td>
            <td style="font-size:13px;color:#374151;">{{ $app->job->title ?? '-' }}</td>
            <td>@include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])</td>
            <td style="text-align:center;">
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;" onclick="openStaffReview({{ $app->id }},'staff_medical','MCU','openMCUModal')"><i class="bi bi-eye me-1"></i>Review</button>
                    <button class="btn btn-sm fw-bold" style="background:#0F766E;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;" onclick="openMCUModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ $app->user->email }}','{{ addslashes($app->job->title??'') }}','{{ addslashes($app->job->company->mcu_clinic_name??'') }}','{{ addslashes($app->job->company->mcu_clinic_address??'') }}','{{ addslashes($app->job->company->mcu_clinic_phone??'') }}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
                    <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','staff_medical','MCU')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @else
    <div class="text-center py-4">
        <div style="font-size:28px;">⏳</div>
        <div style="font-size:12px;color:#64748B;margin-top:6px;">Belum ada kandidat yang siap MCU</div>
        <div style="font-size:11px;color:#94A3B8;margin-top:2px;">Selesaikan tahap assessment terlebih dahulu</div>
    </div>
    @endif
    </div>
    @endif
</div>

{{-- ═══ DAFTAR JADWAL MCU — table + bulk email + bulk hasil ═══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <span style="width:32px;height:32px;border-radius:8px;background:#0E7490;display:flex;align-items:center;justify-content:center;"><i class="bi bi-clipboard2-pulse text-white" style="font-size:13px;"></i></span>
            <div>
                <div style="font-size:13px;font-weight:700;color:#0F172A;">Jadwal MCU Berjalan</div>
                <div style="font-size:11px;color:#64748B;">MCU yang sudah dijadwalkan</div>
            </div>
        </div>
        <span style="background:#CFFAFE;color:#0E7490;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $scheduled->count() }}</span>
    </div>

    {{-- Bulk bar jadwal MCU --}}
    <div id="schedMcBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFEFF,#CFFAFE);border-bottom:1.5px solid #A5F3FC;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0E7490;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="schedMcCount">0</span> dipilih</span>
            <button type="button" onclick="schedMcClear()" style="background:transparent;border:none;color:#0E7490;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="openInviteEmailBulk_mcu()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(8,145,178,.3);"><i class="bi bi-envelope-fill"></i> Kirim Email Kumpulan</button>
            <button type="button" onclick="openBulkResultMc()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#065F46,#059669);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.3);"><i class="bi bi-clipboard2-check-fill"></i> Input Hasil Kumpulan</button>
        </div>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffSchedMcGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffSchedMcData = @json($schedMcData);</script>
    </div>
    @if(false)
    @if($scheduled->count() > 0)
    <table id="dt-sched-mc" data-datatable data-no-sort="0,6" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="schedMcAll" onclick="schedMcToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;"></th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Klinik</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Tanggal</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Email</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Status / Hasil</th>
            <th style="padding:10px 16px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($scheduled as $app)
        @php
            $mcu = $app->medicalCheckup;
            $emailSentAt = $mcu?->email_sent_at;
            $isDone = $mcu && $mcu->status === 'completed';
        @endphp
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                @if($mcu && !$isDone)
                <input type="checkbox" class="sched-mc-cb sched-cb" value="{{ $mcu->id }}"
                    data-app-id="{{ $app->id }}" data-display-name="{{ $app->user->name }}"
                    data-email="{{ $app->user->email ?? '' }}" data-job="{{ $app->job->title ?? '' }}"
                    data-company="{{ $app->job->company->name ?? '' }}"
                    data-scheduled-at="{{ $mcu->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('Y-m-d H:i:s') : '' }}"
                    data-location="{{ $mcu->clinic_name ?? '' }}{{ $mcu->clinic_address ? ' — '.$mcu->clinic_address : '' }}"
                    onclick="schedMcUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;">
                @endif
            </td>
            <td style="padding:11px 16px;">
                <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                <div style="font-size:11px;color:#94A3B8;">{{ $app->job->title ?? '-' }}</div>
            </td>
            <td>
                <div style="font-size:13px;font-weight:500;">{{ $mcu?->clinic_name ?? '-' }}</div>
                @if($mcu?->clinic_phone)<div style="font-size:11px;color:#64748B;"><i class="bi bi-telephone" style="font-size:10px;"></i> {{ $mcu->clinic_phone }}</div>@endif
            </td>
            <td style="font-size:13px;font-weight:600;color:#0F766E;">
                {{ $mcu?->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('d M Y') : '-' }}
            </td>
            <td>
                @if($emailSentAt)
                <span title="Dikirim {{ \Carbon\Carbon::parse($emailSentAt)->format('d M Y H:i') }} ke {{ $mcu->email_sent_to }}" style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Terkirim</span>
                @else
                <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum</span>
                @endif
            </td>
            <td>
                @if($isDone)
                    @php $r = $mcu->result; @endphp
                    @if($r === 'fit')<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✅ Fit</span>
                    @elseif($r === 'fit_with_notes')<span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">⚠️ Fit+Catatan</span>
                    @elseif($r === 'unfit')<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">❌ Unfit</span>
                    @else<span style="background:#F1F5F9;color:#64748B;font-size:11px;font-weight:600;padding:2px 8px;border-radius:20px;">Selesai</span>@endif
                @elseif($mcu)
                <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-clock" style="font-size:9px;"></i> Dijadwal</span>
                @endif
            </td>
            <td style="text-align:center;">
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    @if($mcu && !$isDone)
                    <button type="button" class="btn btn-sm fw-bold"
                        style="background:{{ $emailSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $emailSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $emailSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                        onclick="openInviteEmailSingle_mcu({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->user->email ?? '') }}','{{ addslashes($app->job->title ?? '') }}','{{ addslashes($app->job->company->name ?? '') }}','{{ $mcu->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->format('Y-m-d H:i:s') : '' }}','{{ addslashes($mcu->clinic_name ?? '') }}')">
                        <i class="bi bi-envelope{{ $emailSentAt ? '-arrow-up' : '' }}"></i> {{ $emailSentAt ? 'Resend' : 'Email' }}
                    </button>
                    <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:7px;font-size:11px;" onclick="openHasilMCU({{ $mcu->id }})"><i class="bi bi-clipboard-check me-1"></i>Hasil</button>
                    <a href="{{ route('hrd.staff.medical.letter', $app->id) }}" target="_blank" class="btn btn-sm" style="background:#DBEAFE;color:#2563EB;border-radius:7px;font-size:11px;padding:5px 10px;" title="Surat MCU"><i class="bi bi-file-earmark-pdf"></i></a>
                    @else
                    <span style="font-size:11px;color:#94A3B8;">Selesai</span>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @else
    <div class="text-center py-4" style="color:#94A3B8;font-size:13px;">Belum ada jadwal MCU berjalan</div>
    @endif
    </div>
    @endif
</div>


{{-- ═══ HISTORY MCU ═══ --}}
<div class="mt-2">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-clock-history"></i> Rekap MCU Staff
    </div>
    @include('hrd.staff._history', [
        'stageLabel'  => 'MCU',
        'stageType'   => 'staff_medical',
        'history'     => $history,
        'historyFail' => $historyFail,
        'dateFrom'    => $dateFrom,
        'dateTo'      => $dateTo,
    ])
</div>


{{-- ═══ MODAL JADWAL MCU ═══ --}}
<div id="mcu-bd" onclick="_hideStaffPanel('mcu-bd','mcu-panel')" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="mcu-panel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(480px,94vw);background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.2);opacity:0;overflow:hidden;">
    <div style="padding:18px 24px 14px;background:linear-gradient(135deg,#134E4A,#0F766E);border-radius:20px 20px 0 0;position:relative;">
        <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Jadwalkan MCU Staff</div>
        <h4 id="mcu-title" style="font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;"></h4>
        <button onclick="_hideStaffPanel('mcu-bd','mcu-panel')" style="position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;">✕</button>
    </div>
    {{-- Info kandidat --}}
    <div id="mcu-info" style="display:flex;align-items:center;gap:12px;padding:14px 24px;background:#F0FDFA;border-bottom:1px solid #99F6E4;">
        <div id="mcu-avatar" style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#0F766E,#0891B2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;flex-shrink:0;"></div>
        <div>
            <div id="mcu-name" style="font-size:14px;font-weight:700;color:#134E4A;"></div>
            <div id="mcu-job" style="font-size:12px;color:#0F766E;"></div>
            <div style="font-size:11px;color:#64748B;"><i class="bi bi-envelope me-1"></i><span id="mcu-email-disp"></span></div>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.staff.medical.schedule') }}">
        @csrf
        <input type="hidden" name="application_id" id="mcu-app-id">
        <div style="padding:16px 24px;display:flex;flex-direction:column;gap:12px;">

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Pilih Klinik / RS dari Master Data <span style="color:#EF4444;">*</span></label>
            <select name="clinic_id" id="mcu-clinic-select" onchange="mcuFillClinic()" required class="mcb-input" style="margin-bottom:6px;">
                <option value="">— Pilih klinik / RS —</option>
                @foreach($clinics ?? [] as $cl)
                <option value="{{ $cl->id }}"
                        data-name="{{ $cl->name }}"
                        data-address="{{ $cl->address }}"
                        data-phone="{{ $cl->phone }}">
                    {{ $cl->code ? $cl->code.' · ' : '' }}{{ $cl->name }}{{ $cl->city ? ' — '.$cl->city : '' }}
                </option>
                @endforeach
            </select>
            <div style="font-size:11px;color:#94A3B8;margin-bottom:8px;line-height:1.5;">
                💡 Daftar klinik dikelola di <a href="{{ route('admin.clinics.index') }}" target="_blank" style="color:#0F766E;font-weight:700;text-decoration:none;">Admin → Master Klinik / RS</a>.
                Hubungi Super Admin kalau klinik yang dipakai belum ada.
            </div>

            {{-- Snapshot data klinik (read-only setelah pilih) --}}
            <div id="mcu-clinic-preview" style="display:none;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:11px;padding:12px 14px;">
                <div style="font-size:13.5px;font-weight:700;color:#065F46;" id="mcu-clinic-prev-name"></div>
                <div style="font-size:11.5px;color:#047857;margin-top:3px;" id="mcu-clinic-prev-addr"></div>
                <div style="font-size:11.5px;color:#047857;" id="mcu-clinic-prev-phone"></div>
            </div>

            {{-- Hidden snapshot untuk fallback (server snapshot juga dari clinic_id) --}}
            <input type="hidden" name="clinic_name"    id="mcu-clinic">
            <input type="hidden" name="clinic_address" id="mcu-addr">
            <input type="hidden" name="clinic_phone"   id="mcu-phone">

            <div class="row g-3">
                <div class="col-md-6">
                    <label style="font-size:11px;font-weight:800;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Tanggal MCU *</label>
                    <input type="date" name="scheduled_date" required min="{{ now()->addDay()->format('Y-m-d') }}" class="mcb-input">
                </div>
                <div class="col-md-6">
                    <label style="font-size:11px;font-weight:800;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Catatan Kandidat</label>
                    <input type="text" name="candidate_notes" placeholder="Datang puasa min. 8 jam, bawa KTP..." class="mcb-input">
                </div>
            </div>

            <div style="margin-top:6px;padding:10px 13px;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:10px;font-size:11.5px;color:#065F46;line-height:1.5;">
                💡 Surat pengantar MCU otomatis ter-generate dengan nomor surat. Email undangan ke kandidat bisa dikirim manual setelah jadwal tersimpan dari kolom Email di tabel Jadwal MCU Berjalan.
            </div>
        </div>
        <div style="padding:0 24px 18px;display:flex;gap:8px;">
            <button type="button" onclick="_hideStaffPanel('mcu-bd','mcu-panel')" style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#134E4A,#0F766E);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-calendar-check me-1"></i>Jadwalkan MCU
            </button>
        </div>
    </form>
</div>

{{-- ═══ MODAL HASIL MCU ═══ --}}
<div id="hmcu-bd" onclick="_hideStaffPanel('hmcu-bd','hmcu-panel')" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="hmcu-panel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(440px,94vw);background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.2);opacity:0;overflow:hidden;">
    <div style="padding:16px 22px 12px;background:linear-gradient(135deg,#134E4A,#0F766E);border-radius:20px 20px 0 0;position:relative;">
        <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Input Hasil MCU Staff</div>
        <h4 style="font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;">Medical Check Up</h4>
        <button onclick="_hideStaffPanel('hmcu-bd','hmcu-panel')" style="position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;">✕</button>
    </div>
    <form id="hmcu-form" method="POST" action="">
        @csrf
        <div style="padding:18px 22px;display:flex;flex-direction:column;gap:14px;">
            {{-- Status MCU --}}
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:6px;">Status MCU</label>
                <select name="status" id="hmcu-status" style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;">
                    <option value="in_progress">Sedang Proses</option>
                    <option value="completed">Selesai</option>
                </select>
            </div>
            {{-- Hasil --}}
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:8px;">Hasil MCU</label>
                <div style="display:flex;gap:8px;">
                    @foreach([
                        ['fit',           'mcu-fit',      '✅','Fit',          '#BBF7D0','#F0FDF4','#059669'],
                        ['fit_with_notes','mcu-fitnotes', '⚠️','Fit+Catatan', '#FDE68A','#FFFBEB','#D97706'],
                        ['unfit',         'mcu-unfit',    '❌','Unfit',        '#FECACA','#FFF5F5','#DC2626'],
                    ] as $r)
                    <div id="{{ $r[1] }}" onmousedown="event.preventDefault();setMCUResult('{{ $r[0] }}')"
                        style="flex:1;cursor:pointer;padding:10px;border-radius:12px;border:2.5px solid {{ $r[4] }};background:{{ $r[5] }};text-align:center;transition:all .2s;">
                        <div style="font-size:18px;pointer-events:none;">{{ $r[2] }}</div>
                        <div id="{{ $r[1] }}-lbl" style="font-size:11.5px;font-weight:700;color:{{ $r[6] }};margin-top:3px;pointer-events:none;">{{ $r[3] }}</div>
                    </div>
                    @endforeach
                    <input type="hidden" name="result" id="hmcu-val" value="">
                </div>
            </div>
            {{-- Catatan --}}
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:6px;">Catatan Hasil</label>
                <textarea name="result_notes" rows="3" style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;resize:none;" placeholder="Catatan hasil medis, rekomendasi dokter, dll..."></textarea>
            </div>
        </div>
        <div style="padding:0 22px 18px;display:flex;gap:8px;">
            <button type="button" onclick="_hideStaffPanel('hmcu-bd','hmcu-panel')" style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="button" onmousedown="event.preventDefault();submitMCU()" style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#134E4A,#0F766E);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-check2 me-1"></i>Simpan Hasil
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function openMCUModal(appId, name, email, job, clinic, addr, phone) {
    document.getElementById('mcu-app-id').value = appId;
    document.getElementById('mcu-title').textContent = name + ' — ' + job;
    document.getElementById('mcu-avatar').textContent = name.charAt(0).toUpperCase();
    document.getElementById('mcu-name').textContent = name;
    document.getElementById('mcu-job').textContent = job;
    document.getElementById('mcu-email-disp').textContent = email || 'Tidak ada email';
    // Reset select & preview, hidden snapshot di-clear (HR pilih dari master)
    const sel = document.getElementById('mcu-clinic-select');
    if (sel) sel.value = '';
    document.getElementById('mcu-clinic').value = '';
    document.getElementById('mcu-addr').value   = '';
    document.getElementById('mcu-phone').value  = '';
    document.getElementById('mcu-clinic-preview').style.display = 'none';
    _showStaffPanel('mcu-bd','mcu-panel');
}

// Fill snapshot saat klinik dipilih (individual modal)
function mcuFillClinic() {
    const sel = document.getElementById('mcu-clinic-select');
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) {
        document.getElementById('mcu-clinic-preview').style.display = 'none';
        document.getElementById('mcu-clinic').value = '';
        document.getElementById('mcu-addr').value   = '';
        document.getElementById('mcu-phone').value  = '';
        return;
    }
    const name = opt.dataset.name || '';
    const addr = opt.dataset.address || '';
    const phone = opt.dataset.phone || '';
    document.getElementById('mcu-clinic').value = name;
    document.getElementById('mcu-addr').value   = addr;
    document.getElementById('mcu-phone').value  = phone;
    document.getElementById('mcu-clinic-prev-name').textContent = name;
    document.getElementById('mcu-clinic-prev-addr').textContent = addr || '(alamat tidak tersedia)';
    document.getElementById('mcu-clinic-prev-phone').textContent = phone ? '☎ ' + phone : '';
    document.getElementById('mcu-clinic-preview').style.display = 'block';
}

// Fill snapshot saat klinik dipilih (bulk modal)
function mcbFillClinicSchedule() {
    const sel = document.getElementById('mcb-clinic-select');
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) {
        document.getElementById('mcb-clinic-preview').style.display = 'none';
        document.getElementById('mcb-clinic-name').value = '';
        document.getElementById('mcb-clinic-addr').value = '';
        document.getElementById('mcb-clinic-phone').value = '';
        return;
    }
    const name  = opt.dataset.name || '';
    const addr  = opt.dataset.address || '';
    const phone = opt.dataset.phone || '';
    document.getElementById('mcb-clinic-name').value  = name;
    document.getElementById('mcb-clinic-addr').value  = addr;
    document.getElementById('mcb-clinic-phone').value = phone;
    document.getElementById('mcb-clinic-prev-name').textContent  = name;
    document.getElementById('mcb-clinic-prev-addr').textContent  = addr || '(alamat tidak tersedia)';
    document.getElementById('mcb-clinic-prev-phone').textContent = phone ? '☎ ' + phone : '';
    document.getElementById('mcb-clinic-preview').style.display = 'block';
}

function openHasilMCU(mcuId) {
    document.getElementById('hmcu-form').action = '/hrd/staff/medical/' + mcuId + '/result';
    document.getElementById('hmcu-val').value = '';
    document.getElementById('hmcu-status').value = 'in_progress';
    const defs = {
        fit:           {bg:'#F0FDF4', border:'#BBF7D0', lbl:'#059669'},
        fit_with_notes:{bg:'#FFFBEB', border:'#FDE68A', lbl:'#D97706'},
        unfit:         {bg:'#FFF5F5', border:'#FECACA', lbl:'#DC2626'},
    };
    const ids = {fit:'mcu-fit', fit_with_notes:'mcu-fitnotes', unfit:'mcu-unfit'};
    Object.keys(ids).forEach(k => {
        const el = document.getElementById(ids[k]);
        const lbl = document.getElementById(ids[k]+'-lbl');
        el.style.background = defs[k].bg;
        el.style.borderColor = defs[k].border;
        lbl.style.color = defs[k].lbl;
    });
    _showStaffPanel('hmcu-bd','hmcu-panel');
}

function setMCUResult(val) {
    document.getElementById('hmcu-val').value = val;
    if (val === 'completed' || val === 'fit' || val === 'fit_with_notes') {
        document.getElementById('hmcu-status').value = 'completed';
    }
    const active  = {fit:{bg:'#059669',border:'#059669',lbl:'#fff'}, fit_with_notes:{bg:'#D97706',border:'#D97706',lbl:'#fff'}, unfit:{bg:'#DC2626',border:'#DC2626',lbl:'#fff'}};
    const defs    = {fit:{bg:'#F0FDF4',border:'#BBF7D0',lbl:'#059669'}, fit_with_notes:{bg:'#FFFBEB',border:'#FDE68A',lbl:'#D97706'}, unfit:{bg:'#FFF5F5',border:'#FECACA',lbl:'#DC2626'}};
    const ids     = {fit:'mcu-fit', fit_with_notes:'mcu-fitnotes', unfit:'mcu-unfit'};
    Object.keys(ids).forEach(k => {
        const el = document.getElementById(ids[k]);
        const lbl = document.getElementById(ids[k]+'-lbl');
        const s = k === val ? active[k] : defs[k];
        el.style.background = s.bg; el.style.borderColor = s.border; lbl.style.color = s.lbl;
    });
}

function submitMCU() {
    if (!document.getElementById('hmcu-val').value) { alert('Pilih hasil MCU terlebih dahulu!'); return; }
    document.getElementById('hmcu-form').submit();
}

function kirimEmailMCU(mcuId) {
    if (!confirm('Kirim email notifikasi ke kandidat?')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/hrd/staff/medical/' + mcuId + '/send-email';
    const csrf = document.createElement('input');
    csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
    form.appendChild(csrf);
    document.body.appendChild(form);
    form.submit();
}

function _showStaffPanel(bdId, pnId) {
    const bd = document.getElementById(bdId), pn = document.getElementById(pnId);
    bd.style.display = 'block'; pn.style.display = 'block';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.style.opacity = '1'; pn.style.opacity = '1';
        pn.style.transform = 'translate(-50%,-50%) scale(1)';
        pn.style.transition = 'opacity .35s ease,transform .4s cubic-bezier(.16,1,.3,1)';
    }));
    document.body.style.overflow = 'hidden';
}

function _hideStaffPanel(bdId, pnId) {
    const bd = document.getElementById(bdId), pn = document.getElementById(pnId);
    bd.style.opacity = '0'; pn.style.opacity = '0'; pn.style.transform = 'translate(-50%,-56%) scale(.93)';
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; pn.style.transition = ''; document.body.style.overflow = ''; }, 300);
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        _hideStaffPanel('mcu-bd','mcu-panel');
        _hideStaffPanel('hmcu-bd','hmcu-panel');
        _hideStaffPanel('mcbBd-sch','mcbPn-sch');
        _hideStaffPanel('mcbBd-res','mcbPn-res');
        if (typeof closeStaffReview === 'function') closeStaffReview();
        if (typeof closeStaffSkip === 'function') closeStaffSkip();
        if (window.closeInviteModal_mcu) window.closeInviteModal_mcu();
    }
});

// ══════════════════════════════════════════════════════════════
// BULK SELECT — Ready (Siap MCU) & Sched (Jadwal MCU) — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agReadyMcApi = null;
let _agSchedMcApi = null;

function readyMcUpdate() {
    const rows = _agReadyMcApi ? _agReadyMcApi.getSelectedRows() : [];
    const el = document.getElementById('readyMcCount'); if (el) el.textContent = rows.length;
    const bar = document.getElementById('readyMcBar'); if (bar) bar.style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyMcClear() { if (_agReadyMcApi) _agReadyMcApi.deselectAll(); readyMcUpdate(); }

function schedMcUpdate() {
    const rows = _agSchedMcApi ? _agSchedMcApi.getSelectedRows() : [];
    const el = document.getElementById('schedMcCount'); if (el) el.textContent = rows.length;
    const bar = document.getElementById('schedMcBar'); if (bar) bar.style.display = rows.length > 0 ? 'flex' : 'none';
}
function schedMcClear() { if (_agSchedMcApi) _agSchedMcApi.deselectAll(); schedMcUpdate(); }

// ══════════════════════════════════════════════════════════════
// BULK MODALS — populate + open (AG Grid)
// ══════════════════════════════════════════════════════════════
function _populateMcBulkFromRows(prefix, rows, gradAv, idsName, idKey) {
    if (!rows.length) return false;
    const namesEl = document.getElementById('mcbNames-' + prefix);
    const idsEl   = document.getElementById('mcbIds-' + prefix);
    namesEl.innerHTML = ''; idsEl.innerHTML = '';
    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="mcb-chip" title="${job}"><span class="mcb-chip-av" style="background:${gradAv};">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="${idsName}[]" value="${r[idKey]}">`);
    });
    document.getElementById('mcbCount-' + prefix).textContent      = rows.length;
    document.getElementById('mcbNamesCount-' + prefix).textContent = rows.length;
    return true;
}

function openBulkScheduleMc() {
    const rows = _agReadyMcApi ? _agReadyMcApi.getSelectedRows() : [];
    if (_populateMcBulkFromRows('sch', rows, 'linear-gradient(135deg,#134E4A,#0F766E)', 'application_ids', 'app_id'))
        _showStaffPanel('mcbBd-sch','mcbPn-sch');
}
function openBulkResultMc() {
    const rows = _agSchedMcApi ? _agSchedMcApi.getSelectedRows().filter(r => r.mcu_id && !r.is_done) : [];
    if (_populateMcBulkFromRows('res', rows, 'linear-gradient(135deg,#065F46,#059669)', 'mcu_ids', 'mcu_id')) {
        _mcbResPicked = null;
        ['mcbOptFit','mcbOptFitNote','mcbOptUnfit'].forEach(id => {
            const el = document.getElementById(id);
            el.style.background=''; el.style.borderColor='';
        });
        _showStaffPanel('mcbBd-res','mcbPn-res');
    }
}

// Provider for email invite modal compatibility (used by _email-invite-modal partial)
window._invBulkProvider_mcu = function() {
    const rows = _agSchedMcApi ? _agSchedMcApi.getSelectedRows() : [];
    return rows.filter(r => r.mcu_id && !r.is_done).map(r => ({
        id: r.mcu_id,
        app_id: r.app_id,
        displayName: r.name,
        email: r.email,
        job: r.job_title,
        company: r.company_name,
        scheduledAt: r.sched_raw,
        location: (r.clinic_name || '') + (r.clinic_address ? ' — ' + r.clinic_address : ''),
    }));
};

let _mcbResPicked = null;
function mcbPickResult(v) {
    _mcbResPicked = v;
    const cfg = {
        fit:            { id:'mcbOptFit',     bg:'#059669', border:'#059669' },
        fit_with_notes: { id:'mcbOptFitNote', bg:'#D97706', border:'#D97706' },
        unfit:          { id:'mcbOptUnfit',   bg:'#DC2626', border:'#DC2626' },
    };
    Object.entries(cfg).forEach(([key, c]) => {
        const el = document.getElementById(c.id);
        const lbl = el.querySelector('.lbl');
        if (key === v) { el.style.background = c.bg; el.style.borderColor = c.border; lbl.style.color = '#fff'; }
        else           { el.style.background = ''; el.style.borderColor = ''; lbl.style.color = ''; }
        el.querySelector('input').checked = (key === v);
    });
}
function mcbValidateResult(e) {
    if (!_mcbResPicked) { e.preventDefault(); alert('Pilih hasil: Fit / Fit dengan Catatan / Unfit.'); return false; }
    return true;
}
</script>

{{-- ════════════════════════════════════════════════════════════════
     BULK MODALS — Schedule MCU & Result MCU
════════════════════════════════════════════════════════════════ --}}
<style>
.mcb-chip { display:inline-flex;align-items:center;gap:7px;padding:5px 11px;background:#fff;border:1.5px solid #E2E8F0;border-radius:20px;font-size:12px;font-weight:600;color:#1E293B; }
.mcb-chip-av { width:20px;height:20px;border-radius:50%;color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center; }
.mcb-input { width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 12px;font-size:13px;outline:none;box-sizing:border-box;font-family:inherit;color:#1E293B;background:#fff;transition:border-color .2s,box-shadow .2s; }
.mcb-input:focus { border-color:#0F766E;box-shadow:0 0 0 3px rgba(15,118,110,.12); }
</style>

{{-- BULK: Jadwal MCU Kumpulan --}}
<div id="mcbBd-sch" onclick="_hideStaffPanel('mcbBd-sch','mcbPn-sch')" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="mcbPn-sch" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(560px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;">
    <div style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#134E4A,#0F766E,#0891B2);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 4 · Bulk</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;">🏥 Jadwal MCU Kumpulan</h4>
        <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Klinik & tanggal sama untuk <strong id="mcbCount-sch">0</strong> kandidat</div>
        <button onclick="_hideStaffPanel('mcbBd-sch','mcbPn-sch')" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.medical.bulk-schedule') }}">
        @csrf
        <div id="mcbIds-sch"></div>
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Daftar Kandidat (<span id="mcbNamesCount-sch">0</span>)</label>
            <div id="mcbNames-sch" style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:120px;overflow-y:auto;margin-bottom:14px;"></div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Pilih Klinik / RS dari Master Data <span style="color:#EF4444;">*</span></label>
            <select name="clinic_id" id="mcb-clinic-select" required class="mcb-input" onchange="mcbFillClinicSchedule()" style="margin-bottom:6px;">
                <option value="">— Pilih klinik / RS —</option>
                @foreach($clinics ?? [] as $cl)
                <option value="{{ $cl->id }}"
                        data-name="{{ $cl->name }}"
                        data-address="{{ $cl->address }}"
                        data-phone="{{ $cl->phone }}">
                    {{ $cl->code ? $cl->code.' · ' : '' }}{{ $cl->name }}{{ $cl->city ? ' — '.$cl->city : '' }}
                </option>
                @endforeach
            </select>
            <div style="font-size:11px;color:#94A3B8;margin-bottom:10px;line-height:1.5;">
                💡 Daftar klinik dikelola di <a href="{{ route('admin.clinics.index') }}" target="_blank" style="color:#0F766E;font-weight:700;text-decoration:none;">Admin → Master Klinik / RS</a>.
                Hubungi Super Admin kalau klinik yang dipakai belum ada.
            </div>

            {{-- Snapshot data klinik (read-only setelah pilih) --}}
            <div id="mcb-clinic-preview" style="display:none;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:11px;padding:12px 14px;margin-bottom:14px;">
                <div style="font-size:13.5px;font-weight:700;color:#065F46;" id="mcb-clinic-prev-name"></div>
                <div style="font-size:11.5px;color:#047857;margin-top:3px;" id="mcb-clinic-prev-addr"></div>
                <div style="font-size:11.5px;color:#047857;" id="mcb-clinic-prev-phone"></div>
            </div>

            {{-- Hidden snapshot — di-fill dari select (server fallback ambil dari clinic_id) --}}
            <input type="hidden" name="clinic_name"    id="mcb-clinic-name">
            <input type="hidden" name="clinic_address" id="mcb-clinic-addr">
            <input type="hidden" name="clinic_phone"   id="mcb-clinic-phone">

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Tanggal MCU *</label>
            <input type="date" name="scheduled_date" required min="{{ now()->addDay()->format('Y-m-d') }}" class="mcb-input" style="margin-bottom:12px;">

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan untuk Kandidat</label>
            <textarea name="candidate_notes" rows="2" class="mcb-input" style="resize:vertical;" placeholder="Datang puasa min. 8 jam, bawa KTP..."></textarea>

            <div style="margin-top:10px;padding:10px 13px;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:10px;font-size:11.5px;color:#065F46;">
                💡 Surat pengantar MCU otomatis ter-generate dengan nomor surat untuk setiap kandidat.
            </div>
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" class="mcb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="_hideStaffPanel('mcbBd-sch','mcbPn-sch')">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#134E4A,#0F766E);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(15,118,110,.35);">
                <i class="bi bi-calendar-plus"></i> Simpan Jadwal Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- BULK: Input Hasil MCU Kumpulan --}}
<div id="mcbBd-res" onclick="_hideStaffPanel('mcbBd-res','mcbPn-res')" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="mcbPn-res" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(540px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;">
    <div style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#065F46,#059669,#10B981);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 4 · Bulk</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;">📝 Input Hasil MCU Kumpulan</h4>
        <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Hasil sama untuk <strong id="mcbCount-res">0</strong> kandidat</div>
        <button onclick="_hideStaffPanel('mcbBd-res','mcbPn-res')" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.medical.bulk-result') }}" onsubmit="return mcbValidateResult(event)">
        @csrf
        <div id="mcbIds-res"></div>
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Daftar Kandidat (<span id="mcbNamesCount-res">0</span>)</label>
            <div id="mcbNames-res" style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:120px;overflow-y:auto;margin-bottom:14px;"></div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Hasil *</label>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:14px;">
                <div id="mcbOptFit" onclick="mcbPickResult('fit')" style="cursor:pointer;padding:14px 8px;border-radius:14px;border:2.5px solid #BBF7D0;background:#F0FDF4;text-align:center;transition:all .2s;">
                    <input type="radio" name="result" value="fit" style="display:none;">
                    <div style="font-size:24px;">✅</div><div class="lbl" style="font-size:12.5px;font-weight:800;color:#059669;margin-top:4px;">Fit</div>
                </div>
                <div id="mcbOptFitNote" onclick="mcbPickResult('fit_with_notes')" style="cursor:pointer;padding:14px 8px;border-radius:14px;border:2.5px solid #FDE68A;background:#FFFBEB;text-align:center;transition:all .2s;">
                    <input type="radio" name="result" value="fit_with_notes" style="display:none;">
                    <div style="font-size:24px;">⚠️</div><div class="lbl" style="font-size:12px;font-weight:800;color:#D97706;margin-top:4px;">Fit + Catatan</div>
                </div>
                <div id="mcbOptUnfit" onclick="mcbPickResult('unfit')" style="cursor:pointer;padding:14px 8px;border-radius:14px;border:2.5px solid #FECACA;background:#FFF5F5;text-align:center;transition:all .2s;">
                    <input type="radio" name="result" value="unfit" style="display:none;">
                    <div style="font-size:24px;">❌</div><div class="lbl" style="font-size:12.5px;font-weight:800;color:#DC2626;margin-top:4px;">Unfit</div>
                </div>
            </div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan Hasil</label>
            <textarea name="result_notes" rows="2" class="mcb-input" style="resize:vertical;" placeholder="Catatan tambahan dari klinik..."></textarea>
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" class="mcb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="_hideStaffPanel('mcbBd-res','mcbPn-res')">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#065F46,#059669);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(5,150,105,.35);">
                <i class="bi bi-clipboard2-check-fill"></i> Simpan Hasil Kumpulan
            </button>
        </div>
    </form>
</div>

@endpush

{{-- Email modal — HARUS di luar @push agar partial-nya bisa render @push('scripts')-nya sendiri.
     Halaman lain (Pre Screening, Interview, Assessment) include email modal di body section,
     bukan di dalam scripts push — ini yang sebelumnya bikin tombol Email gagal di MCU. --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'             => 'mcu',
    'stageKey'        => 'mcu_invite',
    'stageName'       => 'Medical Check Up Staff',
    'eventKey'        => 'st_medical_scheduled',
    'bulkRouteName'   => 'hrd.staff.pass-email.bulk',
    'singleUrlPrefix' => '/hrd/staff/pass-email/',
])

{{-- ═══ AG GRID INIT — Ready MCU & Scheduled MCU ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ============ READY MCU GRID ============
    const candidateRenderer = (params) => {
        const r = params.data;
        const av = r.photo
            ? `<div class="av" style="background-image:url('${escAttr(r.photo)}');background-size:cover;background-position:center;"></div>`
            : `<div class="av" style="background:linear-gradient(135deg,#0F766E,#0891B2);">${esc(r.initial)}</div>`;
        return `<div class="hp-cand">${av}<div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => `<span style="font-size:13px;color:#374151;">${esc(params.value)}</span>`;
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '<span class="hp-muted">-</span>';
        return `<span style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:11px;font-weight:800;padding:3px 9px;border-radius:20px;">${esc(r.company_code)}</span>`;
    };
    const readyActionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCl   = escAttr(r.mcu_clinic||'').replace(/'/g, "\\'");
        const safeAddr = escAttr(r.mcu_addr||'').replace(/'/g, "\\'");
        const safePh   = escAttr(r.mcu_phone||'').replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffReview(${r.app_id},'staff_medical','MCU','openMCUModal')"><i class="bi bi-eye me-1"></i>Review</button>
            <button class="btn btn-sm fw-bold" style="background:#0F766E;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;" onclick="openMCUModal(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCl}','${safeAddr}','${safePh}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openStaffSkip(${r.app_id},'${safeName}','staff_medical','MCU')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
        </div>`;
    };

    const readyColumnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.5, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 200, flex: 1.3, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 130, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Aksi', minWidth: 280, cellRenderer: readyActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const readyOpts = {
        columnDefs: readyColumnDefs, rowData: window._staffReadyMcData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-mc-ready-' + p.data.app_id,
        onSelectionChanged: () => readyMcUpdate(),
        onGridReady: (p) => { _agReadyMcApi = p.api; p.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><div style="font-size:28px;">⏳</div><div style="font-size:12px;margin-top:6px;">Belum ada kandidat yang siap MCU</div><div style="font-size:11px;margin-top:2px;">Selesaikan tahap assessment terlebih dahulu</div></div>',
    };

    // ============ SCHEDULED MCU GRID ============
    const schedCandidateRenderer = (params) => {
        const r = params.data;
        const initial = (r.name||'?').charAt(0).toUpperCase();
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#0E7490,#0891B2);">${esc(initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.job_title)}</div></div></div>`;
    };
    const clinicRenderer = (params) => {
        const r = params.data;
        const phone = r.clinic_phone ? `<div style="font-size:11px;color:#64748B;"><i class="bi bi-telephone" style="font-size:10px;"></i> ${esc(r.clinic_phone)}</div>` : '';
        return `<div><div style="font-size:13px;font-weight:500;">${esc(r.clinic_name)}</div>${phone}</div>`;
    };
    const dateRenderer = (params) => `<span style="font-size:13px;font-weight:600;color:#0F766E;">${esc(params.value)}</span>`;
    const emailStatusRenderer = (params) => {
        const r = params.data;
        if (r.email_sent_at) {
            return `<span title="Dikirim ${escAttr(r.email_sent_at)} ke ${escAttr(r.email_sent_to||'')}" style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Terkirim</span>`;
        }
        return `<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum</span>`;
    };
    const statusResultRenderer = (params) => {
        const r = params.data;
        if (r.is_done) {
            if (r.result === 'fit') return `<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✅ Fit</span>`;
            if (r.result === 'fit_with_notes') return `<span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">⚠️ Fit+Catatan</span>`;
            if (r.result === 'unfit') return `<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">❌ Unfit</span>`;
            return `<span style="background:#F1F5F9;color:#64748B;font-size:11px;font-weight:600;padding:2px 8px;border-radius:20px;">Selesai</span>`;
        }
        if (r.mcu_id) return `<span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-clock" style="font-size:9px;"></i> Dijadwal</span>`;
        return '<span class="hp-muted">-</span>';
    };
    const schedActionRenderer = (params) => {
        const r = params.data;
        if (!r.mcu_id || r.is_done) return '<span style="font-size:11px;color:#94A3B8;">Selesai</span>';
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail = escAttr(r.email||'').replace(/'/g, "\\'");
        const safeJob = escAttr(r.job_title||'').replace(/'/g, "\\'");
        const safeCompany = escAttr(r.company_name||'').replace(/'/g, "\\'");
        const safeClinic = escAttr(r.clinic_name||'').replace(/'/g, "\\'");
        const isResend = !!r.email_sent_at;
        const btnBg = isResend ? '#F8FAFC' : '#CFFAFE';
        const btnFg = isResend ? '#64748B' : '#0E7490';
        const btnBd = isResend ? '#E2E8F0' : '#67E8F9';
        const icon = isResend ? 'bi-envelope-arrow-up' : 'bi-envelope';
        const txt  = isResend ? 'Resend' : 'Email';
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button type="button" class="btn btn-sm fw-bold" style="background:${btnBg};color:${btnFg};border:1.5px solid ${btnBd};border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openInviteEmailSingle_mcu(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${escAttr(r.sched_raw||'')}','${safeClinic}')"><i class="bi ${icon}"></i> ${txt}</button>
            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border:none;border-radius:7px;font-size:11px;cursor:pointer;" onclick="openHasilMCU(${r.mcu_id})"><i class="bi bi-clipboard-check me-1"></i>Hasil</button>
            <a href="${escAttr(r.letter_url)}" target="_blank" class="btn btn-sm" style="background:#DBEAFE;color:#2563EB;border-radius:7px;font-size:11px;padding:5px 10px;text-decoration:none;" title="Surat MCU"><i class="bi bi-file-earmark-pdf"></i></a>
        </div>`;
    };

    const schedColumnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.can_select, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 200, flex: 1.3, cellRenderer: schedCandidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.job_title}` },
        { headerName: 'Klinik', field: 'clinic_name', minWidth: 180, flex: 1.2, cellRenderer: clinicRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Tanggal', field: 'sched_date', minWidth: 130, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.sched_iso||0) - new Date(nB.data.sched_iso||0) },
        { headerName: 'Email', field: 'email_sent_at', minWidth: 110, cellRenderer: emailStatusRenderer, filter: false, sortable: true },
        { headerName: 'Status / Hasil', field: 'result', minWidth: 140, cellRenderer: statusResultRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Aksi', minWidth: 250, cellRenderer: schedActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const schedOpts = {
        columnDefs: schedColumnDefs, rowData: window._staffSchedMcData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-mc-sched-' + p.data.app_id,
        isRowSelectable: (rowNode) => !!rowNode.data?.can_select,
        onSelectionChanged: () => schedMcUpdate(),
        onGridReady: (p) => { _agSchedMcApi = p.api; p.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><div>Belum ada jadwal MCU berjalan</div></div>',
    };

    function go() {
        if (!window.agGrid) return;
        const r = document.getElementById('agStaffReadyMcGrid');
        if (r) agGrid.createGrid(r, readyOpts);
        const s = document.getElementById('agStaffSchedMcGrid');
        if (s) agGrid.createGrid(s, schedOpts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endsection