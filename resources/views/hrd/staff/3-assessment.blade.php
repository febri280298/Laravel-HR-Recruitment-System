@extends('layouts.app')
@section('title','Assessment Staff')
@section('page-title','Staff — Tahap 3: Assessment')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $readyAsData = $ready->map(function($app) use ($companyColors) {
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'email'        => $app->user->email ?? '',
            'photo'        => $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null,
            'job_title'    => $app->job?->title ?? '-',
            'company_code' => $coCode,
            'company_fg'   => $coCol[0],
            'company_bg'   => $coCol[1],
            'company_name' => $app->job?->company?->name ?? '',
            'dept_name'    => $app->job?->department?->name ?? '-',
            'applied_date' => $app->created_at->format('d M Y'),
            'applied_iso'  => $app->created_at->toIso8601String(),
        ];
    })->values();

    $ongAsData = $ongoing->map(function($app) use ($companyColors) {
        $sess      = $app->psikotestSessions->first();
        $expiresAt = $sess?->expires_at;
        $invSentAt = $sess?->invitation_sent_at;
        $isExpired = $expiresAt && \Carbon\Carbon::parse($expiresAt)->isPast() && $sess?->status !== 'completed';
        $coCode    = $app->job?->company?->code;
        $coCol     = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        $passing   = $sess?->package?->passing_score ?? 60;
        return [
            'app_id'             => $app->id,
            'session_id'         => $sess?->id,
            'has_session'        => (bool) $sess,
            'name'               => $app->user->name,
            'email'              => $app->user->email ?? '',
            'job_title'          => $app->job?->title ?? '-',
            'company_code'       => $coCode,
            'company_fg'         => $coCol[0],
            'company_bg'         => $coCol[1],
            'company_name'       => $app->job?->company?->name ?? '',
            'package_title'      => $sess?->package?->title ?? '-',
            'package_category'   => $sess?->package?->category_label ?? '-',
            'package_duration'   => $sess?->package?->duration_minutes ?? '-',
            'passing_score'      => $passing,
            'deadline_iso'       => $expiresAt ? \Carbon\Carbon::parse($expiresAt)->toIso8601String() : null,
            'deadline_formatted' => $expiresAt ? \Carbon\Carbon::parse($expiresAt)->format('d M Y H:i') : null,
            'deadline_raw'       => $expiresAt ? \Carbon\Carbon::parse($expiresAt)->format('Y-m-d H:i:s') : '',
            'is_expired'         => $isExpired,
            'status'             => $sess?->status,
            'inv_sent_at'        => $invSentAt ? \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') : null,
            'inv_sent_to'        => $sess?->invitation_sent_to,
            'score'              => $sess?->score,
            'result'             => $sess?->result,
            'is_released'        => $sess?->result_released_at ? true : false,
            'release_url'        => $sess ? route('hrd.staff.assessment.release', $sess) : null,
            'csrf'               => csrf_token(),
        ];
    })->values();
@endphp

@section('content')
@php $currentStep=2; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._skip')
<script>window._reviewData = @json($reviewData);</script>
@include('hrd.nonstaff._company-filter')

@if(session('success'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert border-0 rounded-3 mb-3" style="background:#FEE2E2;color:#DC2626;padding:10px 16px;">
    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
</div>
@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

{{-- ══ SIAP ASSESSMENT ══ --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#D97706;display:flex;align-items:center;justify-content:center;"><i class="bi bi-journal-check text-white" style="font-size:13px;"></i></div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#92400E;">Siap Assessment Staff</div>
                <div style="font-size:11px;color:#D97706;">Lulus Interview User</div>
            </div>
        </div>
        <span style="background:#FEF3C7;color:#D97706;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $ready->count() }}</span>
    </div>

    {{-- Bulk bar --}}
    <div id="readyAsBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#FEF3C7,#FDE68A);border-bottom:1.5px solid #FCD34D;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#D97706;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="readyAsCount">0</span> dipilih</span>
            <button type="button" onclick="readyAsClear()" style="background:transparent;border:none;color:#92400E;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <button type="button" onclick="openBulkScheduleAs()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#92400E,#D97706);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(217,119,6,.3);">
            <i class="bi bi-calendar-plus"></i> Jadwalkan Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffReadyAsGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffReadyAsData = @json($readyAsData);</script>
    </div>
    @if(false)
    <table id="dt-ready-as" data-datatable data-no-sort="0,5" data-empty-message="Semua kandidat sudah dijadwalkan" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="readyAsAll" onclick="readyAsToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#D97706;"></th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Posisi</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Departemen</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Tanggal Lamar</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($ready as $app)
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                <input type="checkbox" class="ready-as-cb" value="{{ $app->id }}"
                    data-display-name="{{ $app->user->name }}" data-job="{{ $app->job->title ?? '-' }}"
                    data-email="{{ $app->user->email ?? '' }}" data-company="{{ $app->job->company->name ?? '' }}"
                    onclick="readyAsUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#D97706;">
            </td>
            <td style="padding:11px 16px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    @php $photoUrl = $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null; @endphp
                    @if($photoUrl)
                    <div style="width:32px;height:32px;border-radius:50%;background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;flex-shrink:0;border:1.5px solid #E2E8F0;"></div>
                    @else
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#D97706,#92400E);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                    @endif
                    <div>
                        <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                    </div>
                </div>
            </td>
            <td style="font-size:13px;">
                <div>{{ $app->job->title??"-" }}</div>
                @include('hrd.nonstaff._company-badge',['company'=>$app->job->company??null])
            </td>
            <td style="font-size:13px;color:#64748B;">{{ $app->job->department->name??"-" }}</td>
            <td style="font-size:12.5px;color:#64748B;">{{ $app->created_at->format("d M Y") }}</td>
            <td style="text-align:center;">
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;" onclick="openStaffReview({{ $app->id }},'assessment','Assessment','openAssmtModal')"><i class="bi bi-eye me-1"></i>Review</button>
                    <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;" onclick="openAssmtModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
                    <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','assessment','Assessment')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>

{{-- ══ ASSESSMENT BERJALAN ══ --}}
<div class="card mt-4">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#0E7490;display:flex;align-items:center;justify-content:center;"><i class="bi bi-list-check text-white" style="font-size:13px;"></i></div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#0F172A;">Assessment Berjalan</div>
                <div style="font-size:11px;color:#64748B;">Sedang/sudah dikerjakan — release hasil supaya pindah ke rekapan</div>
            </div>
        </div>
        <span style="background:#CFFAFE;color:#0E7490;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $ongoing->count() }}</span>
    </div>

    {{-- Bulk bar --}}
    <div id="ongAsBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFEFF,#CFFAFE);border-bottom:1.5px solid #A5F3FC;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0E7490;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="ongAsCount">0</span> dipilih</span>
            <button type="button" onclick="ongAsClear()" style="background:transparent;border:none;color:#0E7490;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="openInviteEmailBulk_asm()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(8,145,178,.3);" title="Kirim undangan email ke kandidat (untuk yg pending)"><i class="bi bi-envelope-fill"></i> Kirim Undangan</button>
            <button type="button" onclick="bulkReleaseAs()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#065F46,#059669);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.3);" title="Release hasil — pindah ke rekapan, kandidat lihat di portal"><i class="bi bi-send-check-fill"></i> Release Hasil</button>
            <button type="button" onclick="openBulkResultAs()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#92400E,#D97706);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(217,119,6,.3);" title="Override hasil manual (untuk yg belum completed)"><i class="bi bi-pencil-square"></i> Override</button>
        </div>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agStaffOngAsGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._staffOngAsData = @json($ongAsData);</script>
    </div>
    @if(false)
    <table id="dt-ong-as" data-datatable data-no-sort="0,7" data-empty-message="Belum ada assessment berjalan" class="table mb-0 align-middle w-100">
        <thead><tr style="background:#F8FAFC;">
            <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="ongAsAll" onclick="ongAsToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#D97706;"></th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kandidat</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Paket</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Deadline</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Progress</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Email</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Skor</th>
            <th style="padding:10px 16px;font-size:11.5px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($ongoing as $app)
        @php
            $sess  = $app->psikotestSessions->first();
            $invSentAt = $sess?->invitation_sent_at;
            $expiresAt = $sess?->expires_at;
            $isExpired = $expiresAt && \Carbon\Carbon::parse($expiresAt)->isPast() && $sess?->status !== 'completed';
        @endphp
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                @if($sess)
                <input type="checkbox" class="ong-as-cb sched-cb" value="{{ $sess->id }}"
                    data-app-id="{{ $app->id }}" data-display-name="{{ $app->user->name }}"
                    data-email="{{ $app->user->email ?? '' }}" data-job="{{ $app->job->title ?? '' }}"
                    data-company="{{ $app->job->company->name ?? '' }}"
                    data-scheduled-at="{{ $expiresAt ? \Carbon\Carbon::parse($expiresAt)->format('Y-m-d H:i:s') : '' }}"
                    data-deadline="{{ $expiresAt ? \Carbon\Carbon::parse($expiresAt)->format('Y-m-d H:i:s') : '' }}"
                    onclick="ongAsUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#D97706;">
                @endif
            </td>
            <td style="padding:11px 16px;">
                <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                <div style="font-size:11px;color:#94A3B8;">{{ $app->job->title??"-" }}</div>
            </td>
            <td>
                <div style="font-size:13px;font-weight:500;">{{ $sess?->package?->title ?? '-' }}</div>
                <div style="font-size:11px;color:#94A3B8;">{{ $sess?->package?->category_label ?? '-' }} · {{ $sess?->package?->duration_minutes ?? '-' }} mnt</div>
            </td>
            <td style="font-size:12.5px;font-weight:600;color:{{ $isExpired ? '#DC2626' : '#1E293B' }};">
                @if($expiresAt)
                    {{ \Carbon\Carbon::parse($expiresAt)->format('d M Y H:i') }}
                    @if($isExpired)<div style="font-size:10.5px;color:#DC2626;">⚠ Lewat batas</div>@endif
                @else - @endif
            </td>
            <td>
                @if($sess?->status === 'pending')
                    <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                        <i class="bi bi-hourglass" style="font-size:10px;"></i> Belum dimulai
                    </span>
                @elseif($sess?->status === 'in_progress')
                    <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                        <i class="bi bi-pencil-square" style="font-size:10px;"></i> Sedang dikerjakan
                    </span>
                @elseif($sess?->status === 'completed')
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-check2-circle" style="font-size:10px;"></i> Selesai dikerjakan</span>
                        @if(empty($sess->result_released_at))
                        <span style="background:#FEF3C7;color:#92400E;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-eye-slash-fill" style="font-size:9px;"></i> Belum di-release</span>
                        @else
                        <span style="background:#E0E7FF;color:#3730A3;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-eye-fill" style="font-size:9px;"></i> Released</span>
                        @endif
                    </div>
                @endif
            </td>
            <td>
                @if($invSentAt)
                <span title="Dikirim {{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }} ke {{ $sess->invitation_sent_to }}" style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Terkirim</span>
                @else
                <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum</span>
                @endif
            </td>
            <td>
                @if($sess?->score !== null && $sess?->status === 'completed')
                    <span style="font-size:14px;font-weight:700;color:{{ $sess->score >= ($sess->package->passing_score ?? 60) ? '#059669' : '#DC2626' }};">{{ $sess->score }}%</span>
                    <div style="font-size:9.5px;color:#94A3B8;margin-top:1px;">
                        {{ $sess->result === 'pass' ? '✓ Lulus' : '✗ Tidak lulus' }}
                    </div>
                @else
                    <span style="color:#94A3B8;font-size:12px;">-</span>
                @endif
            </td>
            <td style="text-align:center;">
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                @if($sess?->status === 'completed' && empty($sess->result_released_at))
                    {{-- Sudah selesai dikerjakan, HRD perlu release ke kandidat --}}
                    <form method="POST" action="{{ route('hrd.staff.assessment.release', $sess) }}" class="d-inline" onsubmit="return confirm('Release hasil ke {{ addslashes($app->user->name) }}?\nSkor: {{ $sess->score }}% — {{ $sess->result === 'pass' ? 'LULUS' : 'TIDAK LULUS' }}\n\nKandidat akan melihat hasilnya di portal.')">
                        @csrf
                        <button type="submit" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#065F46,#059669);color:#fff;border-radius:7px;font-size:11px;border:none;box-shadow:0 2px 6px rgba(5,150,105,.25);">
                            <i class="bi bi-send-check-fill me-1"></i>Release
                        </button>
                    </form>
                    <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border-radius:7px;font-size:11px;" onclick="openHasilAssmt({{ $sess->id }})" title="Override hasil sebelum release"><i class="bi bi-pencil"></i></button>
                @elseif($sess && $sess->status !== 'completed')
                    {{-- Masih in_progress / pending --}}
                    <button type="button" class="btn btn-sm fw-bold"
                        style="background:{{ $invSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $invSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                        onclick="openInviteEmailSingle_asm({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->user->email ?? '') }}','{{ addslashes($app->job->title ?? '') }}','{{ addslashes($app->job->company->name ?? '') }}','{{ $expiresAt ? \Carbon\Carbon::parse($expiresAt)->format('Y-m-d H:i:s') : '' }}','')">
                        <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                    </button>
                    <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border-radius:7px;font-size:11px;" onclick="openHasilAssmt({{ $sess->id }})" title="Override hasil manual"><i class="bi bi-check2 me-1"></i>Override</button>
                @else
                    <span style="font-size:11px;color:#94A3B8;">Released</span>
                @endif
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>

{{-- ══ HISTORY ══ --}}
<div class="mt-4">
    @include('hrd.staff._history',[
        'stageLabel'  => 'Assessment',
        'stageType'   => 'assessment',
        'history'     => $history,
        'historyFail' => $historyFail,
        'dateFrom'    => $dateFrom,
        'dateTo'      => $dateTo,
    ])
</div>

{{-- Modal Jadwal Individu — layout identik dengan modal bulk (asbPn-sch) --}}
<div id="assmt-bd" onclick="_hideStaffPanel('assmt-bd','assmt-panel')" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="assmt-panel" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(560px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;">
    <div style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#7C2D12,#92400E,#D97706);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 3 · Individu</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;">🗓️ Jadwal Assessment</h4>
        <div id="assmt-title" style="font-size:12.5px;color:rgba(255,255,255,.8);margin-top:3px;"></div>
        <button onclick="_hideStaffPanel('assmt-bd','assmt-panel')" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.assessment.schedule') }}">
        @csrf
        <input type="hidden" name="application_id" id="assmt-app-id">
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            @if($packages->isEmpty())
            <div style="background:#FEF2F2;border:1.5px solid #FECACA;border-radius:12px;padding:14px 16px;color:#991B1B;font-size:13px;line-height:1.5;">
                <strong>⚠️ Belum ada paket assessment untuk staff.</strong><br>
                Silakan buat paket di <a href="{{ route('admin.psikotest') }}" target="_blank" style="color:#7C3AED;font-weight:700;">Admin → Psikotest/Assessment</a> dengan kategori posisi <strong>Staff</strong> atau <strong>Semua</strong>.
            </div>
            @else
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Pilih Paket Assessment *</label>
            <select name="package_id" class="am-input" required style="margin-bottom:14px;">
                <option value="">-- Pilih paket --</option>
                @foreach($packages as $pkg)
                <option value="{{ $pkg->id }}">{{ $pkg->title }} · {{ $pkg->category_label }} · {{ $pkg->duration_minutes }} mnt · min. {{ $pkg->passing_score }}% · {{ $pkg->questions_count }} soal</option>
                @endforeach
            </select>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Deadline Pengerjaan *</label>
            <input type="datetime-local" name="expires_at" class="am-input" required min="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}" value="{{ now()->addDays(3)->format('Y-m-d\TH:i') }}" style="margin-bottom:14px;">
            <div style="font-size:11.5px;color:#64748B;margin-top:-10px;margin-bottom:14px;">💡 Kandidat harus selesai sebelum tanggal ini. Default: 3 hari dari sekarang.</div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan untuk Kandidat</label>
            <textarea name="notes" rows="2" class="am-input am-textarea" placeholder="Petunjuk tambahan, fokus area, dll..."></textarea>
            @endif
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" style="flex:1;padding:11px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;" onclick="_hideStaffPanel('assmt-bd','assmt-panel')">Batal</button>
            <button type="submit" {{ $packages->isEmpty() ? 'disabled' : '' }} style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(217,119,6,.35);{{ $packages->isEmpty() ? 'opacity:.5;cursor:not-allowed;' : '' }}">
                <i class="bi bi-send-check"></i> Assign Assessment
            </button>
        </div>
    </form>
</div>

{{-- Modal Override Hasil — manual override (skor sebenarnya auto-grade dari CBT) --}}
<div id="hsl-assmt-bd" onclick="_hideStaffPanel('hsl-assmt-bd','hsl-assmt-panel')" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="hsl-assmt-panel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(440px,94vw);background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.2);opacity:0;overflow:visible;">
    <div style="padding:16px 22px 12px;background:linear-gradient(135deg,#92400E,#D97706);position:relative;border-radius:20px 20px 0 0;">
        <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Override Hasil Manual</div>
        <h4 style="font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;">Assessment Staff</h4>
        <button onclick="_hideStaffPanel('hsl-assmt-bd','hsl-assmt-panel')" style="position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;">✕</button>
    </div>
    <form id="hsl-assmt-form" method="POST" action="" onsubmit="return submitAssmtHasil(event)">
        @csrf
        <div style="padding:18px 22px;display:flex;flex-direction:column;gap:14px;">
            <div style="background:#FEF3C7;border:1.5px solid #FCD34D;border-radius:10px;padding:10px 14px;color:#92400E;font-size:12px;line-height:1.5;">
                💡 Skor & hasil normalnya <strong>auto-grade</strong> saat kandidat submit jawaban CBT. Override hanya jika perlu paksa pass/fail.
            </div>
            <div style="display:flex;gap:10px;">
                <div id="ha-pass" onclick="setHaResult('passed')" style="flex:1;cursor:pointer;padding:14px 10px;border-radius:12px;border:2.5px solid #BBF7D0;background:#F0FDF4;text-align:center;transition:all .2s;">
                    <div style="font-size:22px;">✅</div><div id="ha-pass-lbl" style="font-size:13px;font-weight:800;color:#059669;margin-top:4px;">Lulus → MCU</div>
                </div>
                <div id="ha-fail" onclick="setHaResult('failed')" style="flex:1;cursor:pointer;padding:14px 10px;border-radius:12px;border:2.5px solid #FECACA;background:#FFF5F5;text-align:center;transition:all .2s;">
                    <div style="font-size:22px;">❌</div><div id="ha-fail-lbl" style="font-size:13px;font-weight:800;color:#DC2626;margin-top:4px;">Tidak Lulus → Reject</div>
                </div>
            </div>
            <input type="hidden" name="result" id="ha-val" value="">
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:6px;">Catatan / Alasan Override</label>
                <textarea name="notes" rows="2" class="am-input am-textarea" placeholder="Contoh: paket dibatalkan, technical issue, dll..."></textarea>
            </div>
        </div>
        <div style="padding:0 22px 18px;display:flex;gap:8px;">
            <button type="button" onclick="_hideStaffPanel('hsl-assmt-bd','hsl-assmt-panel')" style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-check2 me-1"></i>Simpan Override
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function openAssmtModal(appId,name,job){
    document.getElementById('assmt-app-id').value=appId;
    document.getElementById('assmt-title').textContent=name+' — '+job;
    _showStaffPanel('assmt-bd','assmt-panel');
}
function openHasilAssmt(sessionId){
    document.getElementById('hsl-assmt-form').action = '/hrd/staff/assessment/' + sessionId + '/result';
    document.getElementById('ha-val').value = '';
    document.getElementById('ha-pass').style.background='#F0FDF4';document.getElementById('ha-pass').style.borderColor='#BBF7D0';
    document.getElementById('ha-fail').style.background='#FFF5F5';document.getElementById('ha-fail').style.borderColor='#FECACA';
    document.getElementById('ha-pass-lbl').style.color='#059669';document.getElementById('ha-fail-lbl').style.color='#DC2626';
    _showStaffPanel('hsl-assmt-bd','hsl-assmt-panel');
}
function setHaResult(v){
    document.getElementById('ha-val').value = v;
    const passEl = document.getElementById('ha-pass'), failEl = document.getElementById('ha-fail');
    const passLbl = document.getElementById('ha-pass-lbl'), failLbl = document.getElementById('ha-fail-lbl');
    if (v === 'passed') {
        passEl.style.background='#059669'; passEl.style.borderColor='#059669'; passLbl.style.color='#fff';
        failEl.style.background='#FFF5F5'; failEl.style.borderColor='#FECACA'; failLbl.style.color='#DC2626';
    } else {
        passEl.style.background='#F0FDF4'; passEl.style.borderColor='#BBF7D0'; passLbl.style.color='#059669';
        failEl.style.background='#DC2626'; failEl.style.borderColor='#DC2626'; failLbl.style.color='#fff';
    }
}
function submitAssmtHasil(e){
    if(!document.getElementById('ha-val').value){
        e.preventDefault();
        alert('Pilih hasil: Lulus / Tidak Lulus.');
        return false;
    }
    return true;
}
function _showStaffPanel(bdId,pnId){
    const bd=document.getElementById(bdId),pn=document.getElementById(pnId);
    bd.style.display='block';pn.style.display='block';
    requestAnimationFrame(()=>requestAnimationFrame(()=>{
        bd.style.opacity='1';pn.style.opacity='1';
        pn.style.transform='translate(-50%,-50%) scale(1)';
        pn.style.transition='opacity .35s ease,transform .4s cubic-bezier(.16,1,.3,1)';
    }));
    document.body.style.overflow='hidden';
}
function _hideStaffPanel(bdId,pnId){
    const bd=document.getElementById(bdId),pn=document.getElementById(pnId);
    bd.style.opacity='0';pn.style.opacity='0';
    pn.style.transform='translate(-50%,-56%) scale(.93)';
    setTimeout(()=>{bd.style.display='none';pn.style.display='none';pn.style.transition='';document.body.style.overflow='';},300);
}
document.addEventListener('keydown',e=>{
    if(e.key==='Escape'){
        _hideStaffPanel('assmt-bd','assmt-panel');
        _hideStaffPanel('hsl-assmt-bd','hsl-assmt-panel');
        _hideStaffPanel('asbBd-sch','asbPn-sch');
        _hideStaffPanel('asbBd-res','asbPn-res');
        closeStaffReview();closeStaffSkip();
        if (window.closeInviteModal_asm) window.closeInviteModal_asm();
    }
});

// ══════════════════════════════════════════════════════════════
// BULK SELECT — Ready (Siap Assessment) & Ongoing — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agReadyAsApi = null;
let _agOngAsApi   = null;

function readyAsUpdate() {
    const rows = _agReadyAsApi ? _agReadyAsApi.getSelectedRows() : [];
    const el = document.getElementById('readyAsCount'); if (el) el.textContent = rows.length;
    const bar = document.getElementById('readyAsBar'); if (bar) bar.style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyAsClear() { if (_agReadyAsApi) _agReadyAsApi.deselectAll(); readyAsUpdate(); }

function ongAsUpdate() {
    const rows = _agOngAsApi ? _agOngAsApi.getSelectedRows() : [];
    const el = document.getElementById('ongAsCount'); if (el) el.textContent = rows.length;
    const bar = document.getElementById('ongAsBar'); if (bar) bar.style.display = rows.length > 0 ? 'flex' : 'none';
}
function ongAsClear() { if (_agOngAsApi) _agOngAsApi.deselectAll(); ongAsUpdate(); }


// ══════════════════════════════════════════════════════════════
// BULK MODALS — populate + open (AG Grid)
// ══════════════════════════════════════════════════════════════
function _populateAsBulkFromRows(prefix, rows, gradAv, idsName, idKey) {
    if (!rows.length) return false;
    const namesEl = document.getElementById('asbNames-' + prefix);
    const idsEl   = document.getElementById('asbIds-' + prefix);
    namesEl.innerHTML = ''; idsEl.innerHTML = '';
    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="sib-chip" title="${job}"><span class="sib-chip-av" style="background:${gradAv};">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="${idsName}[]" value="${r[idKey]}">`);
    });
    document.getElementById('asbCount-' + prefix).textContent      = rows.length;
    document.getElementById('asbNamesCount-' + prefix).textContent = rows.length;
    return true;
}

function openBulkScheduleAs() {
    const rows = _agReadyAsApi ? _agReadyAsApi.getSelectedRows() : [];
    if (_populateAsBulkFromRows('sch', rows, 'linear-gradient(135deg,#92400E,#D97706)', 'application_ids', 'app_id'))
        _showStaffPanel('asbBd-sch','asbPn-sch');
}

// Bulk release — submit langsung tanpa modal (cuma konfirmasi)
function bulkReleaseAs() {
    const rows = _agOngAsApi ? _agOngAsApi.getSelectedRows() : [];
    if (rows.length === 0) return;
    if (!confirm('Release hasil ' + rows.length + ' kandidat ke rekapan?\n\nHanya sesi yang sudah selesai dikerjakan & belum di-release yang akan diproses. Kandidat akan melihat hasilnya di portal.')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("hrd.staff.assessment.bulk-release") }}';
    form.style.display = 'none';
    const csrf = document.createElement('input');
    csrf.type='hidden'; csrf.name='_token'; csrf.value='{{ csrf_token() }}';
    form.appendChild(csrf);
    rows.forEach(r => {
        if (!r.session_id) return;
        const i = document.createElement('input');
        i.type='hidden'; i.name='session_ids[]'; i.value=r.session_id;
        form.appendChild(i);
    });
    document.body.appendChild(form);
    form.submit();
}

function openBulkResultAs() {
    const rows = _agOngAsApi ? _agOngAsApi.getSelectedRows().filter(r => r.session_id) : [];
    if (_populateAsBulkFromRows('res', rows, 'linear-gradient(135deg,#92400E,#D97706)', 'session_ids', 'session_id')) {
        _asbResPicked = null;
        ['asbOptPass','asbOptFail'].forEach(id => { const el = document.getElementById(id); el.style.background=''; el.style.borderColor=''; });
        _showStaffPanel('asbBd-res','asbPn-res');
    }
}

// Provider for email invite modal compatibility (used by _email-invite-modal partial)
window._invBulkProvider_asm = function() {
    const rows = _agOngAsApi ? _agOngAsApi.getSelectedRows() : [];
    return rows.filter(r => r.session_id).map(r => ({
        id: r.session_id,
        app_id: r.app_id,
        displayName: r.name,
        email: r.email,
        job: r.job_title,
        company: r.company_name,
        scheduledAt: r.deadline_raw,
        deadline: r.deadline_raw,
    }));
};
let _asbResPicked = null;
function asbPickResult(v) {
    _asbResPicked = v;
    const passEl = document.getElementById('asbOptPass'), failEl = document.getElementById('asbOptFail');
    passEl.style.background = v==='passed' ? '#059669' : '#F0FDF4';
    passEl.style.borderColor = v==='passed' ? '#059669' : '#BBF7D0';
    passEl.querySelector('.lbl').style.color = v==='passed' ? '#fff' : '#059669';
    failEl.style.background = v==='failed' ? '#DC2626' : '#FFF5F5';
    failEl.style.borderColor = v==='failed' ? '#DC2626' : '#FECACA';
    failEl.querySelector('.lbl').style.color = v==='failed' ? '#fff' : '#DC2626';
    passEl.querySelector('input').checked = (v==='passed');
    failEl.querySelector('input').checked = (v==='failed');
}
function asbValidateResult(e) {
    if (!_asbResPicked) { e.preventDefault(); alert('Pilih hasil: Lulus / Tidak Lulus.'); return false; }
    return true;
}
</script>

{{-- ════════════════════════════════════════════════════════════════
     BULK MODALS — Schedule & Result Assessment
════════════════════════════════════════════════════════════════ --}}
<style>
.sib-chip { display:inline-flex;align-items:center;gap:7px;padding:5px 11px;background:#fff;border:1.5px solid #E2E8F0;border-radius:20px;font-size:12px;font-weight:600;color:#1E293B; }
.sib-chip-av { width:20px;height:20px;border-radius:50%;color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center; }
/* Class-based styling supaya flatpickr altInput ikut inherit (inline style="" tidak diwariskan ke altInput) */
.am-input,
.am-input.flatpickr-input,
.am-input ~ .form-control.input.flatpickr-input,
.am-input + input.form-control.input.flatpickr-input {
    width:100%;border:1.5px solid #E2E8F0;border-radius:10px;
    padding:9px 12px;font-size:13px;outline:none;
    box-sizing:border-box;font-family:inherit;color:#1E293B;background:#fff;
    transition:border-color .2s,box-shadow .2s;
}
.am-input:focus,
.am-input ~ .form-control.input.flatpickr-input:focus,
.am-input + input.form-control.input.flatpickr-input:focus {
    border-color:#D97706;box-shadow:0 0 0 3px rgba(217,119,6,.12);
}
.am-input.am-score { font-size:22px;font-weight:700;text-align:center;padding:11px 14px; }
.am-textarea { resize:vertical;min-height:60px; }
</style>

{{-- BULK: Jadwal Kumpulan --}}
<div id="asbBd-sch" onclick="_hideStaffPanel('asbBd-sch','asbPn-sch')" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="asbPn-sch" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(560px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;">
    <div style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#7C2D12,#92400E,#D97706);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 3 · Bulk</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;">🗓️ Jadwal Assessment Kumpulan</h4>
        <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Konfigurasi sama untuk <strong id="asbCount-sch">0</strong> kandidat</div>
        <button onclick="_hideStaffPanel('asbBd-sch','asbPn-sch')" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.assessment.bulk-schedule') }}">
        @csrf
        <div id="asbIds-sch"></div>
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Daftar Kandidat (<span id="asbNamesCount-sch">0</span>)</label>
            <div id="asbNames-sch" style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:120px;overflow-y:auto;margin-bottom:14px;"></div>

            @if($packages->isEmpty())
            <div style="background:#FEF2F2;border:1.5px solid #FECACA;border-radius:12px;padding:14px 16px;color:#991B1B;font-size:13px;line-height:1.5;">
                <strong>⚠️ Belum ada paket assessment untuk staff.</strong><br>
                Buat dulu paket di <a href="{{ route('admin.psikotest') }}" target="_blank" style="color:#7C3AED;font-weight:700;">Admin → Psikotest/Assessment</a>.
            </div>
            @else
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Pilih Paket Assessment *</label>
            <select name="package_id" class="am-input" required style="margin-bottom:14px;">
                <option value="">-- Pilih paket --</option>
                @foreach($packages as $pkg)
                <option value="{{ $pkg->id }}">{{ $pkg->title }} · {{ $pkg->category_label }} · {{ $pkg->duration_minutes }} mnt · min. {{ $pkg->passing_score }}% · {{ $pkg->questions_count }} soal</option>
                @endforeach
            </select>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Deadline Pengerjaan (semua kandidat) *</label>
            <input type="datetime-local" name="expires_at" class="am-input" required min="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}" value="{{ now()->addDays(3)->format('Y-m-d\TH:i') }}" style="margin-bottom:14px;">

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan untuk Semua Kandidat</label>
            <textarea name="notes" rows="2" class="am-input am-textarea" placeholder="Petunjuk tambahan, fokus area, dll..."></textarea>
            @endif
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" style="flex:1;padding:11px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;" onclick="_hideStaffPanel('asbBd-sch','asbPn-sch')">Batal</button>
            <button type="submit" {{ $packages->isEmpty() ? 'disabled' : '' }} style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(217,119,6,.35);{{ $packages->isEmpty() ? 'opacity:.5;cursor:not-allowed;' : '' }}">
                <i class="bi bi-send-check"></i> Assign ke Semua Terpilih
            </button>
        </div>
    </form>
</div>

{{-- BULK: Input Hasil Kumpulan --}}
<div id="asbBd-res" onclick="_hideStaffPanel('asbBd-res','asbPn-res')" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="asbPn-res" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(520px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;">
    <div style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#7C2D12,#92400E,#D97706);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 3 · Bulk Override</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;">📝 Override Hasil Assessment Kumpulan</h4>
        <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Hasil manual sama untuk <strong id="asbCount-res">0</strong> kandidat (skor auto dari CBT)</div>
        <button onclick="_hideStaffPanel('asbBd-res','asbPn-res')" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.assessment.bulk-result') }}" onsubmit="return asbValidateResult(event)">
        @csrf
        <div id="asbIds-res"></div>
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Daftar Kandidat (<span id="asbNamesCount-res">0</span>)</label>
            <div id="asbNames-res" style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:120px;overflow-y:auto;margin-bottom:14px;"></div>

            <div style="background:#FEF3C7;border:1.5px solid #FCD34D;border-radius:10px;padding:10px 14px;color:#92400E;font-size:12px;line-height:1.5;margin-bottom:12px;">
                💡 <strong>Override manual</strong> — biasanya skor & hasil di-grade otomatis saat kandidat submit. Pakai ini hanya kalau perlu atur ulang (mis. paket dibatalkan, technical glitch).
            </div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Hasil *</label>
            <div style="display:flex;gap:10px;margin-bottom:12px;">
                <div id="asbOptPass" onclick="asbPickResult('passed')" style="flex:1;cursor:pointer;padding:14px 10px;border-radius:14px;border:2.5px solid #BBF7D0;background:#F0FDF4;text-align:center;transition:all .2s;">
                    <input type="radio" name="result" value="passed" style="display:none;">
                    <div style="font-size:22px;">✅</div><div class="lbl" style="font-size:13px;font-weight:800;color:#059669;margin-top:4px;">Lulus → Lanjut MCU</div>
                </div>
                <div id="asbOptFail" onclick="asbPickResult('failed')" style="flex:1;cursor:pointer;padding:14px 10px;border-radius:14px;border:2.5px solid #FECACA;background:#FFF5F5;text-align:center;transition:all .2s;">
                    <input type="radio" name="result" value="failed" style="display:none;">
                    <div style="font-size:22px;">❌</div><div class="lbl" style="font-size:13px;font-weight:800;color:#DC2626;margin-top:4px;">Tidak Lulus → Reject</div>
                </div>
            </div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan</label>
            <textarea name="notes" rows="2" class="am-input am-textarea" placeholder="Alasan override..."></textarea>
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" style="flex:1;padding:11px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;" onclick="_hideStaffPanel('asbBd-res','asbPn-res')">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(217,119,6,.35);">
                <i class="bi bi-check2-square"></i> Simpan Override
            </button>
        </div>
    </form>
</div>

{{-- Email modal — reuse partial non-staff dengan route staff --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'             => 'asm',
    'stageKey'        => 'assessment_invite',
    'stageName'       => 'Assessment Staff',
    'eventKey'        => 'st_assessment_assigned',
    'bulkRouteName'   => 'hrd.staff.pass-email.bulk',
    'singleUrlPrefix' => '/hrd/staff/pass-email/',
])

{{-- ═══ AG GRID INIT — Ready Assessment ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        const av = r.photo
            ? `<div class="av" style="background-image:url('${escAttr(r.photo)}');background-size:cover;background-position:center;"></div>`
            : `<div class="av" style="background:linear-gradient(135deg,#D97706,#92400E);">${esc(r.initial)}</div>`;
        return `<div class="hp-cand">${av}<div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        const badge = r.company_code
            ? `<span style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;margin-left:6px;">${esc(r.company_code)}</span>`
            : '';
        return `<div style="display:flex;align-items:center;gap:6px;"><span style="font-size:13px;">${esc(r.job_title)}</span>${badge}</div>`;
    };
    const deptRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const dateRenderer = (params) => `<span class="hp-muted">${esc(params.value)}</span>`;
    const actionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffReview(${r.app_id},'assessment','Assessment','openAssmtModal')"><i class="bi bi-eye me-1"></i>Review</button>
            <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;" onclick="openAssmtModal(${r.app_id},'${safeName}','${safeJob}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openStaffSkip(${r.app_id},'${safeName}','assessment','Assessment')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
        </div>`;
    };

    const columnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.5, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 200, flex: 1.3, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Departemen', field: 'dept_name', minWidth: 140, flex: 1, cellRenderer: deptRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Tgl Lamar', field: 'applied_date', minWidth: 120, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.applied_iso) - new Date(nB.data.applied_iso) },
        { headerName: 'Aksi', minWidth: 280, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs, rowData: window._staffReadyAsData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-as-ready-' + p.data.app_id,
        onSelectionChanged: () => readyAsUpdate(),
        onGridReady: (p) => { _agReadyAsApi = p.api; p.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><div>Semua kandidat sudah dijadwalkan</div></div>',
    };

    function go() {
        const div = document.getElementById('agStaffReadyAsGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>

{{-- ═══ AG GRID INIT — Ongoing Assessment ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        const initial = (r.name||'?').charAt(0).toUpperCase();
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#0E7490,#0891B2);">${esc(initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.job_title)}</div></div></div>`;
    };
    const packageRenderer = (params) => {
        const r = params.data;
        return `<div><div style="font-size:13px;font-weight:500;">${esc(r.package_title)}</div><div style="font-size:11px;color:#94A3B8;">${esc(r.package_category)} · ${esc(r.package_duration)} mnt</div></div>`;
    };
    const deadlineRenderer = (params) => {
        const r = params.data;
        if (!r.deadline_formatted) return '<span class="hp-muted">-</span>';
        const color = r.is_expired ? '#DC2626' : '#1E293B';
        const extra = r.is_expired ? `<div style="font-size:10.5px;color:#DC2626;">⚠ Lewat batas</div>` : '';
        return `<div style="font-size:12.5px;font-weight:600;color:${color};">${esc(r.deadline_formatted)}${extra}</div>`;
    };
    const progressRenderer = (params) => {
        const r = params.data;
        if (r.status === 'pending') {
            return `<span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-hourglass" style="font-size:10px;"></i> Belum dimulai</span>`;
        }
        if (r.status === 'in_progress') {
            return `<span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-pencil-square" style="font-size:10px;"></i> Sedang dikerjakan</span>`;
        }
        if (r.status === 'completed') {
            const releaseBadge = r.is_released
                ? `<span style="background:#E0E7FF;color:#3730A3;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-eye-fill" style="font-size:9px;"></i> Released</span>`
                : `<span style="background:#FEF3C7;color:#92400E;font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bi bi-eye-slash-fill" style="font-size:9px;"></i> Belum di-release</span>`;
            return `<div style="display:flex;flex-direction:column;gap:4px;"><span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-check2-circle" style="font-size:10px;"></i> Selesai</span>${releaseBadge}</div>`;
        }
        return '<span class="hp-muted">-</span>';
    };
    const emailRenderer = (params) => {
        const r = params.data;
        if (r.inv_sent_at) {
            return `<span title="Dikirim ${escAttr(r.inv_sent_at)} ke ${escAttr(r.inv_sent_to||'')}" style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-check-fill" style="font-size:9px;"></i> Terkirim</span>`;
        }
        return `<span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum</span>`;
    };
    const scoreRenderer = (params) => {
        const r = params.data;
        if (r.score === null || r.score === undefined || r.status !== 'completed') return '<span class="hp-muted">-</span>';
        const color = (r.score >= r.passing_score) ? '#059669' : '#DC2626';
        const label = r.result === 'pass' ? '✓ Lulus' : '✗ Tidak lulus';
        return `<div><span style="font-size:14px;font-weight:700;color:${color};">${esc(r.score)}%</span><div style="font-size:9.5px;color:#94A3B8;margin-top:1px;">${esc(label)}</div></div>`;
    };
    const actionRenderer = (params) => {
        const r = params.data;
        if (!r.has_session) return '<span style="font-size:11px;color:#94A3B8;">-</span>';
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail = escAttr(r.email||'').replace(/'/g, "\\'");
        const safeJob = escAttr(r.job_title||'').replace(/'/g, "\\'");
        const safeCompany = escAttr(r.company_name||'').replace(/'/g, "\\'");
        if (r.status === 'completed' && !r.is_released) {
            const confirmMsg = `Release hasil ke ${safeName}?\\nSkor: ${r.score}% — ${r.result === 'pass' ? 'LULUS' : 'TIDAK LULUS'}\\n\\nKandidat akan melihat hasilnya di portal.`;
            return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
                <form method="POST" action="${escAttr(r.release_url)}" style="display:inline;" onsubmit="return confirm('${confirmMsg}')">
                    <input type="hidden" name="_token" value="${escAttr(r.csrf)}">
                    <button type="submit" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#065F46,#059669);color:#fff;border-radius:7px;font-size:11px;border:none;box-shadow:0 2px 6px rgba(5,150,105,.25);"><i class="bi bi-send-check-fill me-1"></i>Release</button>
                </form>
                <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border:none;border-radius:7px;font-size:11px;cursor:pointer;" onclick="openHasilAssmt(${r.session_id})" title="Override hasil sebelum release"><i class="bi bi-pencil"></i></button>
            </div>`;
        }
        if (r.status !== 'completed') {
            const isResend = !!r.inv_sent_at;
            const btnBg = isResend ? '#F8FAFC' : '#CFFAFE';
            const btnFg = isResend ? '#64748B' : '#0E7490';
            const btnBd = isResend ? '#E2E8F0' : '#67E8F9';
            const icon = isResend ? 'bi-envelope-arrow-up' : 'bi-envelope';
            const txt  = isResend ? 'Resend' : 'Email';
            return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
                <button type="button" class="btn btn-sm fw-bold" style="background:${btnBg};color:${btnFg};border:1.5px solid ${btnBd};border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openInviteEmailSingle_asm(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${escAttr(r.deadline_raw||'')}','')"><i class="bi ${icon}"></i> ${txt}</button>
                <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border:none;border-radius:7px;font-size:11px;cursor:pointer;" onclick="openHasilAssmt(${r.session_id})" title="Override hasil manual"><i class="bi bi-check2 me-1"></i>Override</button>
            </div>`;
        }
        return '<span style="font-size:11px;color:#94A3B8;">Released</span>';
    };

    const columnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.has_session, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 200, flex: 1.3, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.job_title}` },
        { headerName: 'Paket', field: 'package_title', minWidth: 180, flex: 1.2, cellRenderer: packageRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Deadline', field: 'deadline_formatted', minWidth: 150, cellRenderer: deadlineRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.deadline_iso||0) - new Date(nB.data.deadline_iso||0) },
        { headerName: 'Progress', field: 'status', minWidth: 150, cellRenderer: progressRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Email', field: 'inv_sent_at', minWidth: 110, cellRenderer: emailRenderer, filter: false, sortable: true },
        { headerName: 'Skor', field: 'score', minWidth: 100, cellRenderer: scoreRenderer, filter: 'agNumberColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Aksi', minWidth: 220, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs, rowData: window._staffOngAsData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 72, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-as-ong-' + p.data.app_id,
        isRowSelectable: (rowNode) => !!rowNode.data?.has_session,
        onSelectionChanged: () => ongAsUpdate(),
        onGridReady: (p) => { _agOngAsApi = p.api; p.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><div>Belum ada assessment berjalan</div></div>',
    };

    function go() {
        const div = document.getElementById('agStaffOngAsGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection