@extends('layouts.app')
@section('title','Interview HR & User — Staff')
@section('page-title','Staff — Tahap 2: Interview HR & User')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $mapReadyIv = function($app, $coCol) use ($companyColors) {
        $coCode = $app->job?->company?->code;
        $colors = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'email'        => $app->user->email ?? '',
            'photo'        => $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null,
            'job_title'    => $app->job?->title ?? '-',
            'company_code' => $coCode,
            'company_fg'   => $colors[0],
            'company_bg'   => $colors[1],
            'company_name' => $app->job?->company?->name ?? '',
            'av_gradient'  => $coCol,
        ];
    };
    $readyHrData = $readyHR->map(fn($a) => $mapReadyIv($a, 'linear-gradient(135deg,#7C3AED,#6D28D9)'))->values();
    $readyUsData = $readyUser->map(fn($a) => $mapReadyIv($a, 'linear-gradient(135deg,#059669,#047857)'))->values();

    $mapSchedIv = function($app) use ($companyColors) {
        $iv = $app->interviews->first();
        $res = $iv?->results?->first();
        $isOnline = $iv && preg_match('/https?:\/\//i', $iv->location ?? '');
        $invSentAt = $iv?->invitation_sent_at;
        $coCode = $app->job?->company?->code;
        $colors = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'         => $app->id,
            'interview_id'   => $iv?->id,
            'name'           => $app->user->name,
            'email'          => $app->user->email ?? '',
            'job_title'      => $app->job?->title ?? '-',
            'company_code'   => $coCode,
            'company_fg'     => $colors[0],
            'company_bg'     => $colors[1],
            'company_name'   => $app->job?->company?->name ?? '',
            'sched_at'       => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-',
            'sched_iso'      => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->toIso8601String() : null,
            'sched_raw'      => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '',
            'location'       => $iv?->location ?? '',
            'is_online'      => (bool) $isOnline,
            'inv_sent_at'    => $invSentAt ? \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') : null,
            'has_result'     => (bool) $res,
            'result'         => $res?->recommendation,
            'iv_status'      => $iv?->status,
            'can_select'     => $iv && !$res && $iv->status !== 'completed',
            'can_action'     => $iv && !$res,
        ];
    };
    $schedHrData = $scheduledHR->map($mapSchedIv)->values();
    $schedUsData = $scheduledUser->map($mapSchedIv)->values();
@endphp

@section('content')
@php $currentStep=1; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._skip')
<script>window._reviewData = @json($reviewData);</script>
@include('hrd.nonstaff._company-filter')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;font-size:13px;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

{{-- ══ BAGIAN 1: HR INTERVIEW ══ --}}
<div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;margin-bottom:10px;display:flex;align-items:center;gap:8px;">
    <span style="width:18px;height:18px;border-radius:50%;background:#7C3AED;color:#fff;display:flex;align-items:center;justify-content:center;font-size:9px;flex-shrink:0;">1</span>
    Interview HR
</div>

{{-- ── Siap HR Interview — table + bulk schedule ── --}}
<div class="card mb-3" style="border:1.5px solid #DDD6FE;">
    <div class="card-header d-flex align-items-center justify-content-between" style="background:#F5F3FF;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#7C3AED;display:flex;align-items:center;justify-content:center;"><i class="bi bi-calendar-plus text-white" style="font-size:13px;"></i></div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#4C1D95;">Siap Dijadwalkan — Interview HR</div>
                <div style="font-size:11px;color:#7C3AED;">Lulus Pre Screening Staff</div>
            </div>
        </div>
        <span style="background:#7C3AED;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyHR->count() }}</span>
    </div>

    {{-- Bulk bar --}}
    <div id="readyHrBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#F5F3FF,#EDE9FE);border-bottom:1.5px solid #DDD6FE;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#7C3AED;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="readyHrCount">0</span> dipilih</span>
            <button type="button" onclick="readyHrClear()" style="background:transparent;border:none;color:#5B21B6;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <button type="button" onclick="openBulkScheduleHR()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#5B21B6,#7C3AED);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(124,58,237,.3);">
            <i class="bi bi-calendar-plus"></i> Jadwalkan Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffReadyHrGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffReadyHrData = @json($readyHrData);</script>
    </div>
    @if(false)
    <table id="dt-ready-hr" data-datatable data-no-sort="0,4" data-empty-message="Semua kandidat sudah dijadwalkan" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="readyHrAll" onclick="readyHrToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#7C3AED;"></th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Posisi</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Perusahaan</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($readyHR as $app)
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                <input type="checkbox" class="ready-hr-cb" value="{{ $app->id }}"
                    data-display-name="{{ $app->user->name }}" data-job="{{ $app->job->title ?? '-' }}"
                    data-email="{{ $app->user->email ?? '' }}" data-company="{{ $app->job->company->name ?? '' }}"
                    onclick="readyHrUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#7C3AED;">
            </td>
            <td style="padding:11px 16px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    @php $photoUrl = $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null; @endphp
                    @if($photoUrl)
                    <div style="width:32px;height:32px;border-radius:50%;background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;flex-shrink:0;border:1.5px solid #E2E8F0;"></div>
                    @else
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#6D28D9);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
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
                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;" onclick="openStaffReview({{ $app->id }},'interview_hr','Interview HR','openIVModal')"><i class="bi bi-eye me-1"></i>Review</button>
                    <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;" onclick="openIVModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}','hr')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
                    <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','interview_hr','Interview HR')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>

{{-- ── Jadwal HR berjalan — table + bulk email + bulk hasil ── --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#0E7490;display:flex;align-items:center;justify-content:center;"><i class="bi bi-calendar-check text-white" style="font-size:13px;"></i></div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#0F172A;">Jadwal Interview HR Berjalan</div>
                <div style="font-size:11px;color:#64748B;">Interview yang sudah dijadwalkan</div>
            </div>
        </div>
        <span style="background:#CFFAFE;color:#0E7490;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $scheduledHR->count() }}</span>
    </div>

    {{-- Bulk bar --}}
    <div id="schedHrBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFEFF,#CFFAFE);border-bottom:1.5px solid #A5F3FC;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0E7490;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="schedHrCount">0</span> dipilih</span>
            <button type="button" onclick="schedHrClear()" style="background:transparent;border:none;color:#0E7490;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="openInviteEmailBulk_ihr()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(8,145,178,.3);"><i class="bi bi-envelope-fill"></i> Kirim Email Kumpulan</button>
            <button type="button" onclick="openBulkResultHR()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#047857,#059669);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.3);"><i class="bi bi-check2-square"></i> Input Hasil Kumpulan</button>
        </div>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffSchedHrGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffSchedHrData = @json($schedHrData);</script>
    </div>
    @if(false)
    <table id="dt-sched-hr" data-datatable data-no-sort="0,5" data-empty-message="Belum ada jadwal HR Interview" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="schedHrAll" onclick="schedHrToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;"></th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Jadwal</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Lokasi</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Status / Email</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($scheduledHR as $app)
        @php
            $iv  = $app->interviews->first();
            $res = $iv?->results?->first();
            $isOnline = $iv && preg_match('/https?:\/\//i', $iv->location ?? '');
            $invSentAt = $iv?->invitation_sent_at;
        @endphp
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                @if($iv && !$res && $iv->status !== 'completed')
                <input type="checkbox" class="sched-hr-cb sched-cb" value="{{ $iv->id }}"
                    data-app-id="{{ $app->id }}" data-display-name="{{ $app->user->name }}"
                    data-email="{{ $app->user->email ?? '' }}" data-job="{{ $app->job->title ?? '' }}"
                    data-company="{{ $app->job->company->name ?? '' }}"
                    data-scheduled-at="{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}"
                    data-location="{{ $iv->location ?? '' }}"
                    onclick="schedHrUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;">
                @endif
            </td>
            <td style="padding:11px 16px;">
                <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                <div style="font-size:11px;color:#94A3B8;">{{ $app->job->title??'-' }}</div>
            </td>
            <td style="font-size:12.5px;color:#1E293B;font-weight:600;">
                {{ $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-' }}
            </td>
            <td style="font-size:12px;color:#64748B;">
                @if($isOnline)
                    <a href="{{ $iv->location }}" target="_blank" style="display:inline-flex;align-items:center;gap:4px;padding:3px 9px;background:#EDE9FE;color:#6D28D9;border-radius:18px;font-size:11px;font-weight:700;text-decoration:none;">🔗 Online</a>
                @else
                    {{ Str::limit($iv?->location??'-',22) }}
                @endif
            </td>
            <td>
                @if($res)
                    @if($res->recommendation==='pass')<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✓ Lulus</span>
                    @else<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✗ Gagal</span>@endif
                @elseif($iv)
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-clock" style="font-size:9px;"></i> Dijadwal</span>
                        @if($invSentAt)
                        <span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;" title="Dikirim {{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }}"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Email Terkirim</span>
                        @else
                        <span style="background:#FEE2E2;color:#DC2626;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum Diundang</span>
                        @endif
                    </div>
                @endif
            </td>
            <td style="text-align:center;">
                @if($iv && !$res)
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    <button type="button" class="btn btn-sm fw-bold"
                        style="background:{{ $invSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $invSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                        onclick="openInviteEmailSingle_ihr({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->user->email ?? '') }}','{{ addslashes($app->job->title ?? '') }}','{{ addslashes($app->job->company->name ?? '') }}','{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}','{{ addslashes($iv->location ?? '') }}')">
                        <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                    </button>
                    <button type="button" class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:7px;font-size:11px;border:none;cursor:pointer;"
                        onclick="openIVResultModal({{ $iv->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title ?? '') }}','hr')">
                        <i class="bi bi-check2 me-1"></i>Hasil
                    </button>
                </div>
                @else
                <span style="font-size:11px;color:#94A3B8;">Selesai</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>

{{-- ══ BAGIAN 2: USER INTERVIEW ══ --}}
<div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;margin-bottom:10px;display:flex;align-items:center;gap:8px;">
    <span style="width:18px;height:18px;border-radius:50%;background:#059669;color:#fff;display:flex;align-items:center;justify-content:center;font-size:9px;flex-shrink:0;">2</span>
    Interview User
</div>

{{-- ── Siap User Interview — table + bulk schedule ── --}}
<div class="card mb-3" style="border:1.5px solid #D1FAE5;">
    <div class="card-header d-flex align-items-center justify-content-between" style="background:#ECFDF5;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#059669;display:flex;align-items:center;justify-content:center;"><i class="bi bi-person-check text-white" style="font-size:13px;"></i></div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#065F46;">Siap Dijadwalkan — Interview User</div>
                <div style="font-size:11px;color:#059669;">Lulus Interview HR</div>
            </div>
        </div>
        <span style="background:#059669;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyUser->count() }}</span>
    </div>

    {{-- Bulk bar --}}
    <div id="readyUsBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFDF5,#D1FAE5);border-bottom:1.5px solid #BBF7D0;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#059669;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="readyUsCount">0</span> dipilih</span>
            <button type="button" onclick="readyUsClear()" style="background:transparent;border:none;color:#047857;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <button type="button" onclick="openBulkScheduleUser()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#047857,#059669);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.3);">
            <i class="bi bi-calendar-plus"></i> Jadwalkan Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffReadyUsGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffReadyUsData = @json($readyUsData);</script>
    </div>
    @if(false)
    <table id="dt-ready-us" data-datatable data-no-sort="0,4" data-empty-message="Belum ada kandidat" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="readyUsAll" onclick="readyUsToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#059669;"></th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Posisi</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Perusahaan</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($readyUser as $app)
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                <input type="checkbox" class="ready-us-cb" value="{{ $app->id }}"
                    data-display-name="{{ $app->user->name }}" data-job="{{ $app->job->title ?? '-' }}"
                    data-email="{{ $app->user->email ?? '' }}" data-company="{{ $app->job->company->name ?? '' }}"
                    onclick="readyUsUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#059669;">
            </td>
            <td style="padding:11px 16px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    @php $photoUrl = $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null; @endphp
                    @if($photoUrl)
                    <div style="width:32px;height:32px;border-radius:50%;background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;flex-shrink:0;border:1.5px solid #E2E8F0;"></div>
                    @else
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#059669,#047857);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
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
                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;" onclick="openStaffReview({{ $app->id }},'interview_user','Interview User','openIVModal_user')"><i class="bi bi-eye me-1"></i>Review</button>
                    <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;" onclick="openIVModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}','user')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
                    <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','interview_user','Interview User')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>

{{-- ── Jadwal User berjalan — table + bulk email + bulk hasil ── --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#0E7490;display:flex;align-items:center;justify-content:center;"><i class="bi bi-calendar-check text-white" style="font-size:13px;"></i></div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#0F172A;">Jadwal Interview User Berjalan</div>
                <div style="font-size:11px;color:#64748B;">Interview yang sudah dijadwalkan</div>
            </div>
        </div>
        <span style="background:#CFFAFE;color:#0E7490;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $scheduledUser->count() }}</span>
    </div>

    <div id="schedUsBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFEFF,#CFFAFE);border-bottom:1.5px solid #A5F3FC;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0E7490;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="schedUsCount">0</span> dipilih</span>
            <button type="button" onclick="schedUsClear()" style="background:transparent;border:none;color:#0E7490;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="openInviteEmailBulk_ius()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(8,145,178,.3);"><i class="bi bi-envelope-fill"></i> Kirim Email Kumpulan</button>
            <button type="button" onclick="openBulkResultUser()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#047857,#059669);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.3);"><i class="bi bi-check2-square"></i> Input Hasil Kumpulan</button>
        </div>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffSchedUsGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffSchedUsData = @json($schedUsData);</script>
    </div>
    @if(false)
    <table id="dt-sched-us" data-datatable data-no-sort="0,5" data-empty-message="Belum ada jadwal User Interview" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="schedUsAll" onclick="schedUsToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;"></th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Jadwal</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Lokasi</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Status / Email</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($scheduledUser as $app)
        @php
            $iv  = $app->interviews->first();
            $res = $iv?->results?->first();
            $isOnline = $iv && preg_match('/https?:\/\//i', $iv->location ?? '');
            $invSentAt = $iv?->invitation_sent_at;
        @endphp
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                @if($iv && !$res && $iv->status !== 'completed')
                <input type="checkbox" class="sched-us-cb sched-cb" value="{{ $iv->id }}"
                    data-app-id="{{ $app->id }}" data-display-name="{{ $app->user->name }}"
                    data-email="{{ $app->user->email ?? '' }}" data-job="{{ $app->job->title ?? '' }}"
                    data-company="{{ $app->job->company->name ?? '' }}"
                    data-scheduled-at="{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}"
                    data-location="{{ $iv->location ?? '' }}"
                    onclick="schedUsUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;">
                @endif
            </td>
            <td style="padding:11px 16px;">
                <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                <div style="font-size:11px;color:#94A3B8;">{{ $app->job->title??'-' }}</div>
            </td>
            <td style="font-size:12.5px;color:#1E293B;font-weight:600;">
                {{ $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-' }}
            </td>
            <td style="font-size:12px;color:#64748B;">
                @if($isOnline)
                    <a href="{{ $iv->location }}" target="_blank" style="display:inline-flex;align-items:center;gap:4px;padding:3px 9px;background:#EDE9FE;color:#6D28D9;border-radius:18px;font-size:11px;font-weight:700;text-decoration:none;">🔗 Online</a>
                @else
                    {{ Str::limit($iv?->location??'-',22) }}
                @endif
            </td>
            <td>
                @if($res)
                    @if($res->recommendation==='pass')<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✓ Lulus</span>
                    @else<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✗ Gagal</span>@endif
                @elseif($iv)
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-clock" style="font-size:9px;"></i> Dijadwal</span>
                        @if($invSentAt)
                        <span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;" title="Dikirim {{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }}"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Email Terkirim</span>
                        @else
                        <span style="background:#FEE2E2;color:#DC2626;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum Diundang</span>
                        @endif
                    </div>
                @endif
            </td>
            <td style="text-align:center;">
                @if($iv && !$res)
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    <button type="button" class="btn btn-sm fw-bold"
                        style="background:{{ $invSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $invSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                        onclick="openInviteEmailSingle_ius({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->user->email ?? '') }}','{{ addslashes($app->job->title ?? '') }}','{{ addslashes($app->job->company->name ?? '') }}','{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}','{{ addslashes($iv->location ?? '') }}')">
                        <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                    </button>
                    <button type="button" class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:7px;font-size:11px;border:none;cursor:pointer;"
                        onclick="openIVResultModal({{ $iv->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title ?? '') }}','user')">
                        <i class="bi bi-check2 me-1"></i>Hasil
                    </button>
                </div>
                @else
                <span style="font-size:11px;color:#94A3B8;">Selesai</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>

{{-- ══ HISTORY ══ --}}
<div class="mt-2">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-clock-history"></i> Rekap Interview HR & User Staff
    </div>
    @include('hrd.staff._history', [
        'stageLabel'  => 'Interview HR & User',
        'stageType'   => 'interview_hr',
        'history'     => $history,
        'historyFail' => $historyFail,
        'dateFrom'    => $dateFrom,
        'dateTo'      => $dateTo,
    ])
</div>

{{-- ══ MODAL JADWAL PREMIUM ══ --}}
<style>
@keyframes ivModalIn {
    0%   { opacity:0; transform:translate(-50%,-52%) scale(.88); }
    60%  { transform:translate(-50%,-50%) scale(1.02); }
    100% { opacity:1; transform:translate(-50%,-50%) scale(1); }
}
@keyframes ivModalOut {
    0%   { opacity:1; transform:translate(-50%,-50%) scale(1); }
    100% { opacity:0; transform:translate(-50%,-54%) scale(.90); }
}
.iv-modal-entering { animation: ivModalIn .42s cubic-bezier(.16,1,.3,1) forwards; }
.iv-modal-leaving  { animation: ivModalOut .22s ease forwards; }

#iv-panel {
    font-family:'Plus Jakarta Sans',sans-serif;
}

/* Header orbs */
.iv-hdr-orb1 { position:absolute;top:-40px;right:-20px;width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.08);pointer-events:none; }
.iv-hdr-orb2 { position:absolute;bottom:-30px;left:-10px;width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.06);pointer-events:none; }

/* Custom datetime picker */
.iv-dt-wrap { position:relative; }
.iv-dt-input {
    width:100%;border:2px solid #E5E7EB;border-radius:12px;padding:11px 14px 11px 42px;
    font-size:13.5px;font-family:'Plus Jakarta Sans',sans-serif;
    color:#1F2937;background:#FAFAFA;outline:none;
    transition:all .25s;cursor:pointer;
}
.iv-dt-input:focus, .iv-dt-input:hover {
    border-color:#7C3AED;background:#fff;
    box-shadow:0 0 0 4px rgba(124,58,237,.1);
}
.iv-dt-icon {
    position:absolute;left:13px;top:50%;transform:translateY(-50%);
    color:#7C3AED;font-size:16px;pointer-events:none;
}

/* Custom date picker popup */
.iv-cal-popup {
    position:absolute;top:calc(100%+8px);left:0;z-index:10010;
    background:#fff;border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,.15),0 4px 12px rgba(0,0,0,.06);
    border:1px solid #E5E7EB;padding:16px;width:280px;
    opacity:0;transform:translateY(-8px) scale(.96);
    transition:opacity .25s ease,transform .28s cubic-bezier(.16,1,.3,1);
    pointer-events:none;
}
.iv-cal-popup.open { opacity:1;transform:translateY(0) scale(1);pointer-events:all; }

.iv-cal-nav { display:flex;align-items:center;justify-content:space-between;margin-bottom:12px; }
.iv-cal-nav-btn {
    width:28px;height:28px;border-radius:8px;border:1.5px solid #E5E7EB;
    background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;
    color:#64748B;font-size:13px;transition:all .15s;
}
.iv-cal-nav-btn:hover { background:#F5F3FF;border-color:#DDD6FE;color:#7C3AED; }
.iv-cal-title { font-size:13.5px;font-weight:700;color:#111827; }

.iv-cal-grid { display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-bottom:12px; }
.iv-cal-dow  { text-align:center;font-size:10px;font-weight:700;color:#9CA3AF;padding:3px 0 6px;text-transform:uppercase; }
.iv-cal-day  {
    text-align:center;padding:6px 2px;font-size:12.5px;border-radius:8px;cursor:pointer;
    color:#374151;transition:all .15s;position:relative;font-weight:500;
}
.iv-cal-day:hover:not(.iv-other):not(.iv-selected) {
    background:#F5F3FF;color:#7C3AED;transform:scale(1.08);
}
.iv-cal-day.iv-other   { color:#D1D5DB;pointer-events:none; }
.iv-cal-day.iv-today   { color:#7C3AED;font-weight:700; }
.iv-cal-day.iv-today::after {
    content:'';position:absolute;bottom:2px;left:50%;transform:translateX(-50%);
    width:4px;height:4px;border-radius:50%;background:#7C3AED;
}
.iv-cal-day.iv-selected {
    background:linear-gradient(135deg,#6D28D9,#7C3AED)!important;
    color:#fff!important;font-weight:700;
    box-shadow:0 4px 12px rgba(124,58,237,.4);transform:scale(1.1);
}

/* Time picker */
.iv-time-wrap {
    display:flex;align-items:center;gap:8px;padding:10px 12px;
    background:#F9FAFB;border-radius:10px;border:1.5px solid #E5E7EB;
    margin-top:4px;
}
.iv-time-label { font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.8px;flex:1; }
.iv-time-slot {
    display:flex;align-items:center;gap:4px;
}
.iv-time-btn {
    width:22px;height:22px;border-radius:6px;border:none;background:#E5E7EB;
    cursor:pointer;display:flex;align-items:center;justify-content:center;
    font-size:11px;color:#64748B;transition:all .15s;
}
.iv-time-btn:hover { background:#7C3AED;color:#fff;transform:scale(1.1); }
.iv-time-val {
    font-size:14px;font-weight:700;color:#111827;min-width:28px;text-align:center;
    padding:2px 6px;border-radius:6px;border:1.5px solid #E5E7EB;background:#fff;cursor:pointer;
    transition:border-color .2s;
}
.iv-time-val:hover { border-color:#7C3AED; }
.iv-time-sep { font-size:16px;font-weight:800;color:#7C3AED;margin:0 2px; }

/* Input fields */
.iv-field { position:relative; }
.iv-field-icon { position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#7C3AED;font-size:14px;pointer-events:none; }
.iv-input {
    width:100%;border:2px solid #E5E7EB;border-radius:12px;
    padding:10px 14px 10px 40px;font-size:13.5px;
    font-family:'Plus Jakarta Sans',sans-serif;color:#1F2937;
    background:#FAFAFA;outline:none;transition:all .25s;
}
.iv-input:focus {
    border-color:#7C3AED;background:#fff;
    box-shadow:0 0 0 4px rgba(124,58,237,.1);
}
.iv-input::placeholder { color:#C4C9D4; }
.iv-textarea { resize:none;min-height:72px;padding-top:12px; }

/* Location chips */
.iv-chip {
    display:inline-flex;align-items:center;gap:4px;
    padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:600;
    background:#F3F4F6;color:#374151;cursor:pointer;border:1.5px solid transparent;
    transition:all .15s;
}
.iv-chip:hover { background:#F5F3FF;color:#7C3AED;border-color:#DDD6FE; }
.iv-chip.active { background:#7C3AED;color:#fff;border-color:#7C3AED; }

/* Buttons */
.iv-btn-cancel {
    flex:1;padding:11px;border-radius:12px;border:2px solid #E5E7EB;
    background:#fff;font-size:13.5px;font-weight:600;color:#6B7280;
    cursor:pointer;transition:all .25s;font-family:'Plus Jakarta Sans',sans-serif;
}
.iv-btn-cancel:hover { background:#F9FAFB;border-color:#D1D5DB;color:#374151; }

.iv-btn-submit {
    flex:2;padding:11px;border-radius:12px;border:none;
    background:linear-gradient(135deg,#6D28D9,#7C3AED);
    color:#fff;font-size:13.5px;font-weight:700;
    cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;
    box-shadow:0 4px 14px rgba(109,40,217,.35);
    transition:all .3s;font-family:'Plus Jakarta Sans',sans-serif;
}
.iv-btn-submit:hover {
    background:linear-gradient(135deg,#5B21B6,#6D28D9);
    box-shadow:0 6px 24px rgba(109,40,217,.5);
    transform:translateY(-1px);
}
.iv-btn-submit:active { transform:translateY(0);box-shadow:0 2px 8px rgba(109,40,217,.3); }
</style>

{{-- Modal Jadwal Individu — layout identik dengan modal bulk (sib-panel) --}}
<style>
.iv-input,
.iv-input.flatpickr-input,
.iv-input ~ input.form-control.input.flatpickr-input,
.iv-input + input.form-control.input.flatpickr-input {
    width:100%;border:1.5px solid #E2E8F0;border-radius:10px;
    padding:10px 12px;font-size:13px;outline:none;
    box-sizing:border-box;font-family:inherit;color:#1E293B;background:#fff;
    transition:border-color .2s,box-shadow .2s;
}
.iv-input:focus,
.iv-input ~ input.form-control.input.flatpickr-input:focus,
.iv-input + input.form-control.input.flatpickr-input:focus {
    border-color:#7C3AED;box-shadow:0 0 0 3px rgba(124,58,237,.12);
}
.iv-input.iv-textarea { resize:vertical;min-height:60px; }
</style>

<div id="iv-bd" onclick="ivClose()" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="iv-panel" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(560px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;pointer-events:none;">
    <div id="iv-hdr" style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;" id="iv-type-label">Staff · Tahap 2 · Individu</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">🗓️ Jadwalkan Interview</h4>
        <div id="iv-title" style="font-size:12.5px;color:rgba(255,255,255,.8);margin-top:3px;"></div>
        <button onclick="ivClose()" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.interview.schedule-new') }}">
        @csrf
        <input type="hidden" name="application_id" id="iv-app-id">
        <input type="hidden" name="type" id="iv-type">
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Tanggal & Waktu *</label>
            <input type="datetime-local" name="scheduled_at" class="iv-input" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" style="margin-bottom:14px;">

            {{-- Lokasi: offline (alamat + map) atau online (link Zoom/Teams/Meet) --}}
            @include('hrd.nonstaff._location-picker', ['idx' => 'iv-single', 'modeLabel' => 'Mode Interview'])

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;margin-top:14px;">Catatan</label>
            <textarea name="notes" rows="2" class="iv-input iv-textarea" placeholder="Persiapan yang perlu dibawa, dress code, dll..."></textarea>
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" style="flex:1;padding:11px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;" onclick="ivClose()">Batal</button>
            <button type="submit" id="iv-submit-btn" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(124,58,237,.35);">
                <i class="bi bi-calendar-check"></i> Simpan Jadwal
            </button>
        </div>
    </form>
</div>

<script>
function openIVModal(appId,name,job,type){
    document.getElementById('iv-app-id').value=appId;
    document.getElementById('iv-type').value=type;
    document.getElementById('iv-title').textContent=name+(job?' — '+job:'');
    document.getElementById('iv-type-label').textContent =
        (type==='hr' ? 'Staff · Tahap 2 · Interview HR' : 'Staff · Tahap 2 · Interview User');
    document.getElementById('iv-hdr').style.background = (type==='user'
        ? 'linear-gradient(135deg,#047857,#059669,#10B981)'
        : 'linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6)');
    document.getElementById('iv-submit-btn').style.background = (type==='user'
        ? 'linear-gradient(135deg,#047857,#059669)'
        : 'linear-gradient(135deg,#4C1D95,#7C3AED)');
    var bd=document.getElementById('iv-bd'),pn=document.getElementById('iv-panel');
    bd.style.display='block';pn.style.display='block';pn.style.pointerEvents='auto';
    requestAnimationFrame(function(){requestAnimationFrame(function(){
        bd.style.opacity='1';pn.style.opacity='1';
        pn.style.transform='translate(-50%,-50%) scale(1)';
        pn.style.transition='opacity .35s ease,transform .4s cubic-bezier(.16,1,.3,1)';
    });});
    document.body.style.overflow='hidden';
}
function openIVModal_user(a,b,c){openIVModal(a,b,c,'user');}
function ivClose(){
    var bd=document.getElementById('iv-bd'),pn=document.getElementById('iv-panel');
    bd.style.opacity='0';pn.style.opacity='0';pn.style.pointerEvents='none';
    pn.style.transform='translate(-50%,-56%) scale(.93)';
    setTimeout(function(){bd.style.display='none';pn.style.display='none';pn.style.transition='';document.body.style.overflow='';},300);
}
</script>

{{-- ════════════════════════════════════════════════════════════════
     BULK MODALS — Schedule & Result (untuk HR & User)
════════════════════════════════════════════════════════════════ --}}
<style>
.sib-overlay { display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s; }
.sib-overlay.show { opacity:1; }
.sib-panel { display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(560px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible; }
.sib-header { border-radius:20px 20px 0 0; }
.sib-panel.show { opacity:1;transform:translate(-50%,-50%) scale(1);transition:opacity .35s,transform .4s cubic-bezier(.16,1,.3,1); }
.sib-header { padding:18px 22px 16px;color:#fff;position:relative;flex-shrink:0; }
.sib-header::before { content:'';position:absolute;top:-25px;right:-25px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.08); }
.sib-body { padding:18px 22px;overflow-y:auto;flex:1; }
.sib-footer { padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0; }
.sib-label { font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px; }
.sib-input { width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 12px;font-size:13px;font-family:inherit;color:#1E293B;outline:none;transition:border-color .2s,box-shadow .2s;box-sizing:border-box; }
.sib-input:focus { border-color:#7C3AED;box-shadow:0 0 0 3px rgba(124,58,237,.1); }
.sib-namelist { display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:120px;overflow-y:auto;margin-bottom:14px; }
.sib-chip { display:inline-flex;align-items:center;gap:7px;padding:5px 11px;background:#fff;border:1.5px solid #E2E8F0;border-radius:20px;font-size:12px;font-weight:600;color:#1E293B; }
.sib-chip-av { width:20px;height:20px;border-radius:50%;color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center; }
.sib-options { display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-bottom:14px; }
.sib-option { display:flex;flex-direction:column;align-items:center;padding:14px 10px;border-radius:14px;border:2px solid #E5E7EB;cursor:pointer;background:#FAFAFA;transition:all .2s;user-select:none; }
.sib-option:hover { border-color:#CBD5E1;background:#F1F5F9;transform:translateY(-2px); }
.sib-option.picked-pass { border-color:#10B981;background:#D1FAE5;transform:translateY(-3px) scale(1.03);box-shadow:0 6px 18px rgba(16,185,129,.2); }
.sib-option.picked-fail { border-color:#EF4444;background:#FEE2E2;transform:translateY(-3px) scale(1.03);box-shadow:0 6px 18px rgba(239,68,68,.2); }
</style>

@foreach([
    ['idx' => 'sch-hr',  'type'=>'hr',   'title'=>'Jadwal Interview HR Kumpulan',     'grad'=>'linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6)', 'tag'=>'Tahap 2 · Bulk · HR'],
    ['idx' => 'sch-us',  'type'=>'user', 'title'=>'Jadwal Interview User Kumpulan',   'grad'=>'linear-gradient(135deg,#047857,#059669,#10B981)', 'tag'=>'Tahap 2 · Bulk · User'],
] as $b)
@php $jsId = str_replace('-','_',$b['idx']); @endphp
<div id="sibBd-{{ $b['idx'] }}" class="sib-overlay" onclick="closeBulkSchedule_{{ $jsId }}()"></div>
<div id="sibPn-{{ $b['idx'] }}" class="sib-panel">
    <div class="sib-header" style="background:{{ $b['grad'] }};">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · {{ $b['tag'] }}</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">🗓️ {{ $b['title'] }}</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Tanggal & lokasi sama untuk <strong id="sibCount-{{ $b['idx'] }}">0</strong> kandidat</div>
            </div>
            <button onclick="closeBulkSchedule_{{ $jsId }}()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.staff.interview.bulk-schedule', ['type' => $b['type']]) }}" id="sibForm-{{ $b['idx'] }}">
        @csrf
        <div id="sibIds-{{ $b['idx'] }}"></div>
        <div class="sib-body">
            <label class="sib-label">Daftar Kandidat (<span id="sibNamesCount-{{ $b['idx'] }}">0</span>)</label>
            <div id="sibNames-{{ $b['idx'] }}" class="sib-namelist"></div>

            <label class="sib-label">Tanggal & Waktu *</label>
            <input type="datetime-local" name="scheduled_at" class="sib-input" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" style="margin-bottom:14px;">

            {{-- Lokasi: offline (alamat + map) atau online (link Zoom/Teams/Meet) --}}
            @include('hrd.nonstaff._location-picker', ['idx' => 'iv-bulk-'.$b['type'], 'modeLabel' => 'Mode Interview'])

            <label class="sib-label" style="margin-top:14px;">Catatan untuk Semua Kandidat</label>
            <textarea name="notes" rows="2" class="sib-input" style="resize:vertical;" placeholder="Persiapan, dokumen yang dibawa..."></textarea>
        </div>
        <div class="sib-footer">
            <button type="button" class="sib-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeBulkSchedule_{{ $jsId }}()">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:{{ $b['grad'] }};color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(124,58,237,.35);">
                <i class="bi bi-calendar-plus"></i> Simpan Jadwal Kumpulan
            </button>
        </div>
    </form>
</div>
@endforeach

@foreach([
    ['idx' => 'res-hr',  'type'=>'hr',   'title'=>'Input Hasil Interview HR Kumpulan',   'grad'=>'linear-gradient(135deg,#047857,#10B981,#34D399)', 'tag'=>'Tahap 2 · Bulk · HR'],
    ['idx' => 'res-us',  'type'=>'user', 'title'=>'Input Hasil Interview User Kumpulan', 'grad'=>'linear-gradient(135deg,#047857,#10B981,#34D399)', 'tag'=>'Tahap 2 · Bulk · User'],
] as $b)
@php $jsId = str_replace('-','_',$b['idx']); @endphp
<div id="sibBd-{{ $b['idx'] }}" class="sib-overlay" onclick="closeBulkResult_{{ $jsId }}()"></div>
<div id="sibPn-{{ $b['idx'] }}" class="sib-panel">
    <div class="sib-header" style="background:{{ $b['grad'] }};">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · {{ $b['tag'] }}</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">📝 {{ $b['title'] }}</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Hasil sama untuk <strong id="sibCount-{{ $b['idx'] }}">0</strong> kandidat</div>
            </div>
            <button onclick="closeBulkResult_{{ $jsId }}()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.staff.interview.bulk-result', ['type' => $b['type']]) }}" id="sibForm-{{ $b['idx'] }}" onsubmit="return validateBulkResult_{{ $jsId }}(event)">
        @csrf
        <div id="sibIds-{{ $b['idx'] }}"></div>
        <div class="sib-body">
            <label class="sib-label">Daftar Kandidat (<span id="sibNamesCount-{{ $b['idx'] }}">0</span>)</label>
            <div id="sibNames-{{ $b['idx'] }}" class="sib-namelist"></div>

            <label class="sib-label">Rekomendasi *</label>
            <div class="sib-options">
                <label class="sib-option" id="sibOptPass-{{ $b['idx'] }}" onclick="pickBulkResult_{{ $jsId }}('pass')">
                    <input type="radio" name="recommendation" value="pass" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">✅</span>
                    <span style="font-size:13.5px;font-weight:800;color:#059669;">Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Lanjut tahap berikutnya</span>
                </label>
                <label class="sib-option" id="sibOptFail-{{ $b['idx'] }}" onclick="pickBulkResult_{{ $jsId }}('fail')">
                    <input type="radio" name="recommendation" value="fail" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">❌</span>
                    <span style="font-size:13.5px;font-weight:800;color:#DC2626;">Tidak Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Proses dihentikan</span>
                </label>
            </div>

            <label class="sib-label">Catatan</label>
            <textarea name="notes" rows="2" class="sib-input" style="resize:vertical;" placeholder="Catatan hasil interview kumpulan..."></textarea>
        </div>
        <div class="sib-footer">
            <button type="button" class="sib-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeBulkResult_{{ $jsId }}()">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:{{ $b['grad'] }};color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(5,150,105,.35);">
                <i class="bi bi-check2-square"></i> Simpan Hasil Kumpulan
            </button>
        </div>
    </form>
</div>
@endforeach

{{-- ════════════════════════════════════════════════════════════════
     SINGLE RESULT MODAL — Input Hasil per kandidat (HR / User)
     Reuse class .sib-* dari bulk modal supaya konsisten visual.
════════════════════════════════════════════════════════════════ --}}
<div id="ivResBd" class="sib-overlay" onclick="closeIVResult()"></div>
<div id="ivResPn" class="sib-panel">
    <div id="ivResHdr" class="sib-header" style="background:linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div id="ivResTag" style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 2 · Interview HR</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">📝 Input Hasil Interview</h4>
                <div id="ivResTitle" style="font-size:12.5px;color:rgba(255,255,255,.78);margin-top:3px;"></div>
            </div>
            <button type="button" onclick="closeIVResult()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✕</button>
        </div>
    </div>
    <form id="ivResForm" method="POST" action="" onsubmit="return validateIVResult(event)">
        @csrf
        <div class="sib-body">
            <label class="sib-label">Rekomendasi <span style="color:#EF4444;">*</span></label>
            <div class="sib-options">
                <label class="sib-option" id="ivResOptPass" onclick="pickIVResult('pass')">
                    <input type="radio" name="recommendation" value="pass" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">✅</span>
                    <span style="font-size:13.5px;font-weight:800;color:#059669;">Lulus</span>
                    <span id="ivResPassHint" style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Lanjut ke Interview User</span>
                </label>
                <label class="sib-option" id="ivResOptFail" onclick="pickIVResult('fail')">
                    <input type="radio" name="recommendation" value="fail" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">❌</span>
                    <span style="font-size:13.5px;font-weight:800;color:#DC2626;">Tidak Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Proses dihentikan</span>
                </label>
            </div>

            <label class="sib-label">Catatan Interviewer</label>
            <textarea name="notes" rows="3" class="sib-input" style="resize:vertical;" placeholder="Kesan, penilaian, catatan hasil interview..."></textarea>
        </div>
        <div class="sib-footer">
            <button type="button" class="sib-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeIVResult()">Batal</button>
            <button type="submit" id="ivResSubmit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(124,58,237,.35);">
                <i class="bi bi-check2-square"></i> Simpan Hasil
            </button>
        </div>
    </form>
</div>

<script>
let _ivResPicked = null;
function openIVResultModal(interviewId, candidateName, jobTitle, type) {
    const form = document.getElementById('ivResForm');
    form.action = '/hrd/staff/interview-new/' + interviewId + '/result';

    document.getElementById('ivResTitle').textContent = candidateName + (jobTitle ? ' — ' + jobTitle : '');
    document.getElementById('ivResTag').textContent =
        'Staff · Tahap 2 · Interview ' + (type === 'hr' ? 'HR' : 'User');
    document.getElementById('ivResPassHint').textContent =
        type === 'hr' ? 'Lanjut ke Interview User' : 'Lanjut ke Assessment';

    const grad = type === 'user'
        ? 'linear-gradient(135deg,#047857,#059669,#10B981)'
        : 'linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6)';
    const btnGrad = type === 'user'
        ? 'linear-gradient(135deg,#047857,#059669)'
        : 'linear-gradient(135deg,#4C1D95,#7C3AED)';
    const btnShadow = type === 'user' ? 'rgba(5,150,105,.35)' : 'rgba(124,58,237,.35)';
    document.getElementById('ivResHdr').style.background = grad;
    const submitBtn = document.getElementById('ivResSubmit');
    submitBtn.style.background = btnGrad;
    submitBtn.style.boxShadow  = '0 4px 14px ' + btnShadow;

    // Reset state
    _ivResPicked = null;
    document.getElementById('ivResOptPass').classList.remove('picked-pass','picked-fail');
    document.getElementById('ivResOptFail').classList.remove('picked-pass','picked-fail');
    form.querySelectorAll('input[name="recommendation"]').forEach(r => r.checked = false);
    form.querySelector('textarea[name="notes"]').value = '';

    const bd = document.getElementById('ivResBd');
    const pn = document.getElementById('ivResPn');
    bd.style.display = 'block'; pn.style.display = 'block';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
}

function closeIVResult() {
    const bd = document.getElementById('ivResBd');
    const pn = document.getElementById('ivResPn');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => {
        bd.style.display = 'none'; pn.style.display = 'none';
        document.body.style.overflow = '';
    }, 320);
}

function pickIVResult(val) {
    _ivResPicked = val;
    document.getElementById('ivResOptPass').classList.remove('picked-pass','picked-fail');
    document.getElementById('ivResOptFail').classList.remove('picked-pass','picked-fail');
    const sel = document.getElementById(val === 'pass' ? 'ivResOptPass' : 'ivResOptFail');
    sel.classList.add('picked-' + val);
    document.querySelector('#ivResForm input[name="recommendation"][value="' + val + '"]').checked = true;
}

function validateIVResult(e) {
    if (!_ivResPicked) {
        e.preventDefault();
        alert('Pilih dulu rekomendasi: Lulus atau Tidak Lulus.');
        return false;
    }
    return true;
}

// Esc untuk close (digabung dgn handler Esc lain di file ini)
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeIVResult();
});
</script>

{{-- ── Email modals (HR & User) — reuse partial non-staff ── --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'             => 'ihr',
    'stageKey'        => 'interview_hr_invite',
    'stageName'       => 'Interview HR Staff',
    'eventKey'        => 'st_interview_hr_scheduled',
    'bulkRouteName'   => 'hrd.staff.pass-email.bulk',
    'singleUrlPrefix' => '/hrd/staff/pass-email/',
])
@include('hrd.nonstaff._email-invite-modal', [
    'idx'             => 'ius',
    'stageKey'        => 'interview_user_invite',
    'stageName'       => 'Interview User Staff',
    'eventKey'        => 'st_interview_user_scheduled',
    'bulkRouteName'   => 'hrd.staff.pass-email.bulk',
    'singleUrlPrefix' => '/hrd/staff/pass-email/',
])

<script>
// ══════════════════════════════════════════════════════════════
// BULK SELECT — Ready & Sched HR / User — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agReadyHrApi = null, _agSchedHrApi = null, _agReadyUsApi = null, _agSchedUsApi = null;

function _ivBar(api, countId, barId) {
    const rows = api ? api.getSelectedRows() : [];
    const el = document.getElementById(countId); if (el) el.textContent = rows.length;
    const bar = document.getElementById(barId); if (bar) bar.style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyHrUpdate() { _ivBar(_agReadyHrApi, 'readyHrCount', 'readyHrBar'); }
function readyHrClear()  { if (_agReadyHrApi) _agReadyHrApi.deselectAll(); readyHrUpdate(); }

function readyUsUpdate() { _ivBar(_agReadyUsApi, 'readyUsCount', 'readyUsBar'); }
function readyUsClear()  { if (_agReadyUsApi) _agReadyUsApi.deselectAll(); readyUsUpdate(); }

function schedHrUpdate() { _ivBar(_agSchedHrApi, 'schedHrCount', 'schedHrBar'); }
function schedHrClear()  { if (_agSchedHrApi) _agSchedHrApi.deselectAll(); schedHrUpdate(); }

function schedUsUpdate() { _ivBar(_agSchedUsApi, 'schedUsCount', 'schedUsBar'); }
function schedUsClear()  { if (_agSchedUsApi) _agSchedUsApi.deselectAll(); schedUsUpdate(); }

// ══════════════════════════════════════════════════════════════
// BULK SCHEDULE MODALS (HR / User) — AG Grid backed
// ══════════════════════════════════════════════════════════════
function _showSibPanel(idx) {
    const bd = document.getElementById('sibBd-' + idx);
    const pn = document.getElementById('sibPn-' + idx);
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => { bd.classList.add('show'); pn.classList.add('show'); }));
    document.body.style.overflow = 'hidden';
}
function _hideSibPanel(idx) {
    const bd = document.getElementById('sibBd-' + idx);
    const pn = document.getElementById('sibPn-' + idx);
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

function _populateBulkScheduleFromRows(idx, rows, gradAv) {
    if (!rows.length) return false;
    const namesEl = document.getElementById('sibNames-' + idx);
    const idsEl   = document.getElementById('sibIds-' + idx);
    namesEl.innerHTML = ''; idsEl.innerHTML = '';
    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="sib-chip" title="${job}"><span class="sib-chip-av" style="background:${gradAv};">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${r.app_id}">`);
    });
    document.getElementById('sibCount-' + idx).textContent      = rows.length;
    document.getElementById('sibNamesCount-' + idx).textContent = rows.length;
    return true;
}

function openBulkScheduleHR() {
    const rows = _agReadyHrApi ? _agReadyHrApi.getSelectedRows() : [];
    if (_populateBulkScheduleFromRows('sch-hr', rows, 'linear-gradient(135deg,#5B21B6,#7C3AED)')) _showSibPanel('sch-hr');
}
function closeBulkSchedule_sch_hr() { _hideSibPanel('sch-hr'); }
function openBulkScheduleUser() {
    const rows = _agReadyUsApi ? _agReadyUsApi.getSelectedRows() : [];
    if (_populateBulkScheduleFromRows('sch-us', rows, 'linear-gradient(135deg,#047857,#059669)')) _showSibPanel('sch-us');
}
function closeBulkSchedule_sch_us() { _hideSibPanel('sch-us'); }

// Provider for email invite modals (used by _email-invite-modal partial)
function _mapSchedRowsForInvite(rows) {
    return rows.filter(r => r.interview_id && r.can_action).map(r => ({
        id: r.interview_id,
        app_id: r.app_id,
        displayName: r.name,
        email: r.email,
        job: r.job_title,
        company: r.company_name,
        scheduledAt: r.sched_raw,
        location: r.location,
    }));
}
window._invBulkProvider_ihr = function() {
    const rows = _agSchedHrApi ? _agSchedHrApi.getSelectedRows() : [];
    return _mapSchedRowsForInvite(rows);
};
window._invBulkProvider_ius = function() {
    const rows = _agSchedUsApi ? _agSchedUsApi.getSelectedRows() : [];
    return _mapSchedRowsForInvite(rows);
};

// ══════════════════════════════════════════════════════════════
// BULK RESULT MODALS (HR / User)
// ══════════════════════════════════════════════════════════════
const _bulkResultPicked = { 'res-hr': null, 'res-us': null };

function pickBulkResult_res_hr(v) { _setBulkResult('res-hr', v); }
function pickBulkResult_res_us(v) { _setBulkResult('res-us', v); }
function _setBulkResult(idx, v) {
    _bulkResultPicked[idx] = v;
    const passEl = document.getElementById('sibOptPass-' + idx);
    const failEl = document.getElementById('sibOptFail-' + idx);
    passEl.classList.remove('picked-pass','picked-fail');
    failEl.classList.remove('picked-pass','picked-fail');
    if (v === 'pass') passEl.classList.add('picked-pass');
    else              failEl.classList.add('picked-fail');
    passEl.querySelector('input').checked = (v === 'pass');
    failEl.querySelector('input').checked = (v === 'fail');
}
function validateBulkResult_res_hr(e) { if (!_bulkResultPicked['res-hr']) { e.preventDefault(); alert('Pilih rekomendasi: Lulus atau Tidak Lulus.'); return false; } return true; }
function validateBulkResult_res_us(e) { if (!_bulkResultPicked['res-us']) { e.preventDefault(); alert('Pilih rekomendasi: Lulus atau Tidak Lulus.'); return false; } return true; }

function _populateBulkResultFromRows(idx, rows, gradAv) {
    if (!rows.length) return false;
    const namesEl = document.getElementById('sibNames-' + idx);
    const idsEl   = document.getElementById('sibIds-' + idx);
    namesEl.innerHTML = ''; idsEl.innerHTML = '';
    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="sib-chip" title="${job}"><span class="sib-chip-av" style="background:${gradAv};">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="interview_ids[]" value="${r.interview_id}">`);
    });
    document.getElementById('sibCount-' + idx).textContent      = rows.length;
    document.getElementById('sibNamesCount-' + idx).textContent = rows.length;
    _bulkResultPicked[idx] = null;
    document.getElementById('sibOptPass-' + idx).classList.remove('picked-pass','picked-fail');
    document.getElementById('sibOptFail-' + idx).classList.remove('picked-pass','picked-fail');
    return true;
}

function openBulkResultHR() {
    const rows = _agSchedHrApi ? _agSchedHrApi.getSelectedRows().filter(r => r.interview_id && r.can_action) : [];
    if (_populateBulkResultFromRows('res-hr', rows, 'linear-gradient(135deg,#047857,#10B981)')) _showSibPanel('res-hr');
}
function closeBulkResult_res_hr() { _hideSibPanel('res-hr'); }
function openBulkResultUser() {
    const rows = _agSchedUsApi ? _agSchedUsApi.getSelectedRows().filter(r => r.interview_id && r.can_action) : [];
    if (_populateBulkResultFromRows('res-us', rows, 'linear-gradient(135deg,#047857,#10B981)')) _showSibPanel('res-us');
}
function closeBulkResult_res_us() { _hideSibPanel('res-us'); }

document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    closeBulkSchedule_sch_hr(); closeBulkSchedule_sch_us();
    closeBulkResult_res_hr();   closeBulkResult_res_us();
    if (window.closeInviteModal_ihr) window.closeInviteModal_ihr();
    if (window.closeInviteModal_ius) window.closeInviteModal_ius();
});
</script>

{{-- ═══ AG GRID INIT — 4 Interview Grids ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ============ SHARED RENDERERS ============
    const candidateRenderer = (params) => {
        const r = params.data;
        const av = r.photo
            ? `<div class="av" style="background-image:url('${escAttr(r.photo)}');background-size:cover;background-position:center;"></div>`
            : `<div class="av" style="background:${escAttr(r.av_gradient)};">${esc(r.initial)}</div>`;
        return `<div class="hp-cand">${av}<div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => `<span style="font-size:13px;color:#374151;">${esc(params.value)}</span>`;
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '<span class="hp-muted">-</span>';
        return `<span style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:11px;font-weight:800;padding:3px 9px;border-radius:20px;">${esc(r.company_code)}</span>`;
    };
    const schedCandidateRenderer = (params) => {
        const r = params.data;
        const initial = (r.name||'?').charAt(0).toUpperCase();
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#0E7490,#0891B2);">${esc(initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.job_title)}</div></div></div>`;
    };
    const dateRenderer = (params) => `<span style="font-size:12.5px;color:#1E293B;font-weight:600;">${esc(params.value)}</span>`;
    const locationRenderer = (params) => {
        const r = params.data;
        if (r.is_online) {
            return `<a href="${escAttr(r.location)}" target="_blank" style="display:inline-flex;align-items:center;gap:4px;padding:3px 9px;background:#EDE9FE;color:#6D28D9;border-radius:18px;font-size:11px;font-weight:700;text-decoration:none;">🔗 Online</a>`;
        }
        const loc = r.location || '-';
        const truncated = loc.length > 22 ? loc.substring(0, 22) + '…' : loc;
        return `<span style="font-size:12px;color:#64748B;">${esc(truncated)}</span>`;
    };
    const statusEmailRenderer = (params) => {
        const r = params.data;
        if (r.has_result) {
            if (r.result === 'pass') return `<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✓ Lulus</span>`;
            return `<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✗ Gagal</span>`;
        }
        if (r.interview_id) {
            const emailBadge = r.inv_sent_at
                ? `<span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;" title="Dikirim ${escAttr(r.inv_sent_at)}"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Email Terkirim</span>`
                : `<span style="background:#FEE2E2;color:#DC2626;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum Diundang</span>`;
            return `<div style="display:flex;flex-direction:column;gap:4px;"><span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-clock" style="font-size:9px;"></i> Dijadwal</span>${emailBadge}</div>`;
        }
        return '<span class="hp-muted">-</span>';
    };

    function makeReadyActionRenderer(stageType, stageLabel, ivType) {
        return (params) => {
            const r = params.data;
            const safeName = escAttr(r.name).replace(/'/g, "\\'");
            const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
            const bgColor = ivType === 'hr' ? '#7C3AED' : '#059669';
            return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
                <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffReview(${r.app_id},'${stageType}','${stageLabel}','openIVModal${ivType==='user'?'_user':''}')"><i class="bi bi-eye me-1"></i>Review</button>
                <button class="btn btn-sm fw-bold" style="background:${bgColor};color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;" onclick="openIVModal(${r.app_id},'${safeName}','${safeJob}','${ivType}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
                <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openStaffSkip(${r.app_id},'${safeName}','${stageType}','${stageLabel}')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
            </div>`;
        };
    }

    function makeSchedActionRenderer(ivType) {
        const inviteFn = ivType === 'hr' ? 'openInviteEmailSingle_ihr' : 'openInviteEmailSingle_ius';
        const hasilBg = ivType === 'hr' ? '#7C3AED' : '#059669';
        return (params) => {
            const r = params.data;
            if (!r.interview_id || r.has_result) return '<span style="font-size:11px;color:#94A3B8;">Selesai</span>';
            const safeName = escAttr(r.name).replace(/'/g, "\\'");
            const safeEmail = escAttr(r.email||'').replace(/'/g, "\\'");
            const safeJob = escAttr(r.job_title||'').replace(/'/g, "\\'");
            const safeCompany = escAttr(r.company_name||'').replace(/'/g, "\\'");
            const safeLoc = escAttr(r.location||'').replace(/'/g, "\\'");
            const isResend = !!r.inv_sent_at;
            const btnBg = isResend ? '#F8FAFC' : '#CFFAFE';
            const btnFg = isResend ? '#64748B' : '#0E7490';
            const btnBd = isResend ? '#E2E8F0' : '#67E8F9';
            const icon = isResend ? 'bi-envelope-arrow-up' : 'bi-envelope';
            const txt  = isResend ? 'Resend' : 'Email';
            return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
                <button type="button" class="btn btn-sm fw-bold" style="background:${btnBg};color:${btnFg};border:1.5px solid ${btnBd};border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="${inviteFn}(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${escAttr(r.sched_raw||'')}','${safeLoc}')"><i class="bi ${icon}"></i> ${txt}</button>
                <button type="button" class="btn btn-sm fw-bold" style="background:${hasilBg};color:#fff;border:none;border-radius:7px;font-size:11px;cursor:pointer;" onclick="openIVResultModal(${r.interview_id},'${safeName}','${safeJob}','${ivType}')"><i class="bi bi-check2 me-1"></i>Hasil</button>
            </div>`;
        };
    }

    function makeReadyOpts(rowData, actionRenderer, getRowIdPrefix, onSel, apiRef) {
        return {
            columnDefs: [
                { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
                { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.5, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` },
                { headerName: 'Posisi', field: 'job_title', minWidth: 200, flex: 1.3, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
                { headerName: 'Perusahaan', field: 'company_code', minWidth: 130, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
                { headerName: 'Aksi', minWidth: 280, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
            ],
            rowData,
            defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
            rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
            pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
            rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
            domLayout: 'autoHeight',
            getRowId: p => getRowIdPrefix + p.data.app_id,
            onSelectionChanged: onSel,
            onGridReady: (p) => { apiRef(p.api); p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><div>Semua kandidat sudah dijadwalkan</div></div>',
        };
    }

    function makeSchedOpts(rowData, actionRenderer, getRowIdPrefix, onSel, apiRef) {
        return {
            columnDefs: [
                { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.can_select, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
                { headerName: 'Kandidat', field: 'name', minWidth: 200, flex: 1.3, cellRenderer: schedCandidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.job_title}` },
                { headerName: 'Jadwal', field: 'sched_at', minWidth: 150, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.sched_iso||0) - new Date(nB.data.sched_iso||0) },
                { headerName: 'Lokasi', field: 'location', minWidth: 140, cellRenderer: locationRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
                { headerName: 'Status / Email', field: 'result', minWidth: 150, cellRenderer: statusEmailRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
                { headerName: 'Aksi', minWidth: 220, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
            ],
            rowData,
            defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
            rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
            pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
            rowHeight: 66, headerHeight: 42, floatingFiltersHeight: 38,
            domLayout: 'autoHeight',
            getRowId: p => getRowIdPrefix + p.data.app_id,
            isRowSelectable: (rowNode) => !!rowNode.data?.can_select,
            onSelectionChanged: onSel,
            onGridReady: (p) => { apiRef(p.api); p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><div>Belum ada jadwal interview berjalan</div></div>',
        };
    }

    function go() {
        if (!window.agGrid) return;
        const rh = document.getElementById('agStaffReadyHrGrid');
        if (rh) agGrid.createGrid(rh, makeReadyOpts(
            window._staffReadyHrData || [],
            makeReadyActionRenderer('interview_hr', 'Interview HR', 'hr'),
            'sst-iv-rhr-',
            () => readyHrUpdate(),
            (api) => { _agReadyHrApi = api; }
        ));
        const sh = document.getElementById('agStaffSchedHrGrid');
        if (sh) agGrid.createGrid(sh, makeSchedOpts(
            window._staffSchedHrData || [],
            makeSchedActionRenderer('hr'),
            'sst-iv-shr-',
            () => schedHrUpdate(),
            (api) => { _agSchedHrApi = api; }
        ));
        const ru = document.getElementById('agStaffReadyUsGrid');
        if (ru) agGrid.createGrid(ru, makeReadyOpts(
            window._staffReadyUsData || [],
            makeReadyActionRenderer('interview_user', 'Interview User', 'user'),
            'sst-iv-rus-',
            () => readyUsUpdate(),
            (api) => { _agReadyUsApi = api; }
        ));
        const su = document.getElementById('agStaffSchedUsGrid');
        if (su) agGrid.createGrid(su, makeSchedOpts(
            window._staffSchedUsData || [],
            makeSchedActionRenderer('user'),
            'sst-iv-sus-',
            () => schedUsUpdate(),
            (api) => { _agSchedUsApi = api; }
        ));
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endsection