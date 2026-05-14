@extends('layouts.app')
@section('title','Interview HR')
@section('page-title','Non-Staff — Tahap 4: Interview HR')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $hrReadyData = $readyForHR->map(function($app) use ($companyColors) {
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
            'prev_status'   => $app->status === 'psikotest_passed' ? 'Lulus Psikotest' : 'Psikotest Dilewati',
        ];
    })->values();

    $hrActiveData = $active->map(function($app) use ($companyColors) {
        $iv = $app->interviews->where('interview_type','hr')->first();
        $s  = $iv?->status ?? 'scheduled';
        $sc = ['scheduled'=>['#1D4ED8','#DBEAFE','Dijadwalkan'],'completed'=>['#059669','#D1FAE5','Selesai'],'cancelled'=>['#DC2626','#FEE2E2','Dibatalkan']];
        $c  = $sc[$s] ?? $sc['scheduled'];
        $loc = $iv?->location ?? '-';
        $isOnline = (bool)preg_match('/https?:\/\//i', $loc);
        $isTeams  = str_contains(strtolower($loc), 'teams');
        $isZoom   = str_contains(strtolower($loc), 'zoom');
        return [
            'app_id'             => $app->id,
            'iv_id'              => $iv?->id,
            'iv_status'          => $s,
            'name'               => $app->user->name,
            'initial'            => mb_substr($app->user->name, 0, 1),
            'email'              => $app->user->email ?? '',
            'job_title'          => $app->job?->title ?? '-',
            'job_company'        => $app->job?->company?->name ?? '',
            'scheduled_fmt'      => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-',
            'scheduled_at_iso'   => $iv?->scheduled_at?->toIso8601String(),
            'scheduled_at_sub'   => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '',
            'location'           => $loc,
            'location_short'     => \Str::limit($loc, 22),
            'is_online'          => $isOnline,
            'online_kind'        => $isTeams ? 'teams' : ($isZoom ? 'zoom' : ($isOnline ? 'other' : '')),
            'status_bg'          => $c[1],
            'status_fg'          => $c[0],
            'status_label'       => $c[2],
            'invitation_sent_at' => $iv?->invitation_sent_at ? \Carbon\Carbon::parse($iv->invitation_sent_at)->format('d M Y H:i') : null,
            'invitation_sent_to' => $iv?->invitation_sent_to,
            'cancel_url'         => $iv ? route('hrd.nonstaff.interview.cancel', $iv->id) : '',
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 3; @endphp
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')

@include('hrd.nonstaff._company-filter')

@if(session('success'))
<div class="alert border-0 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;border-radius:10px;padding:12px 16px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert border-0 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;border-radius:10px;padding:12px 16px;">
    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
</div>
@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<style>
.ih-bulk-bar { display:none; align-items:center; justify-content:space-between; gap:10px; padding:10px 16px; }
.ih-bulk-bar.purple { background:linear-gradient(135deg,#F5F3FF,#EDE9FE); border-bottom:1.5px solid #DDD6FE; }
.ih-bulk-bar.cyan   { background:linear-gradient(135deg,#CFFAFE,#A5F3FC); border-bottom:1.5px solid #67E8F9; }
.ih-bulk-pill { color:#fff; font-size:11px; font-weight:800; padding:3px 11px; border-radius:20px; }
.ih-bulk-btn { border:none; cursor:pointer; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; gap:6px; color:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08); }
.ih-bulk-btn:hover { transform:translateY(-1px); }
.ih-bulk-btn.purple { background:linear-gradient(135deg,#4C1D95,#7C3AED); }
.ih-bulk-btn.cyan   { background:linear-gradient(135deg,#0E7490,#0891B2); }
.ih-bulk-btn.green  { background:linear-gradient(135deg,#047857,#10B981); }
.ih-cb { width:16px; height:16px; cursor:pointer; }
.ih-cb.purple { accent-color:#7C3AED; }
.ih-cb.cyan   { accent-color:#0891B2; }

/* Bulk Schedule Modal */
.ihb-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.ihb-overlay.show { display:block; opacity:1; }
.ihb-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(620px,96vw); max-height:92vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.ihb-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.ihb-header { padding:18px 22px 16px; position:relative; overflow:hidden; }
.ihb-header::before { content:''; position:absolute; top:-25px; right:-25px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.08); }
.ihb-body { padding:18px 22px; overflow-y:auto; flex:1; }
.ihb-footer { padding:14px 22px 20px; display:flex; gap:10px; border-top:1px solid #F1F5F9; }
.ihb-input { width:100%; padding:10px 12px; border-radius:11px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; box-sizing:border-box; font-family:inherit; }
.ihb-input:focus { border-color:#7C3AED; box-shadow:0 0 0 3px rgba(124,58,237,.12); }
.ihb-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:6px; }
.ihb-name-list { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; max-height:160px; overflow-y:auto; margin-bottom:14px; }
.ihb-chip { display:inline-flex; align-items:center; gap:7px; padding:5px 11px; background:#fff; border:1.5px solid #E2E8F0; border-radius:20px; font-size:12px; font-weight:600; color:#1E293B; }
.ihb-chip-av { width:20px; height:20px; border-radius:50%; background:linear-gradient(135deg,#4C1D95,#7C3AED); color:#fff; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; }
.ihb-options { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
.ihb-option { cursor:pointer; padding:14px 12px; border-radius:14px; border:2px solid #E5E7EB; background:#FAFAFA; display:flex; flex-direction:column; align-items:center; transition:all .15s; }
.ihb-option:hover { border-color:#1D4ED8; background:#EFF6FF; }
.ihb-option.picked-pass { border-color:#86EFAC; background:#D1FAE5; box-shadow:0 4px 14px rgba(5,150,105,.25); }
.ihb-option.picked-fail { border-color:#FCA5A5; background:#FEE2E2; box-shadow:0 4px 14px rgba(220,38,38,.25); }
</style>

{{-- ══ SIAP INTERVIEW HR — Full Width Table ══ --}}
<div class="card mb-4" style="border:1.5px solid #DDD6FE;">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#F5F3FF;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#7C3AED;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-person-badge text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#4C1D95;">Siap Interview HR</div>
                <div style="font-size:11px;color:#7C3AED;">Kandidat lulus psikotest — menunggu jadwal interview HR</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span style="background:#7C3AED;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">
                {{ $readyForHR->count() }} kandidat
            </span>
        </div>
    </div>

    {{-- ══ BULK ACTION BAR — Jadwal Kumpulan ══ --}}
    <div id="readyBulkBar" class="ih-bulk-bar purple">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="ih-bulk-pill" style="background:#4C1D95;"><span id="readyBulkCount">0</span> dipilih</span>
            <button type="button" onclick="readyBulkClear()" style="background:transparent;border:none;color:#4C1D95;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
        </div>
        <button type="button" class="ih-bulk-btn purple" onclick="openIHRJadwalKumpulan()">
            <i class="bi bi-calendar-plus"></i> Jadwal Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agHrReadyGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._hrReadyData = @json($hrReadyData);</script>
    </div>

@if(false)
                <table>
                    <tbody>
                @foreach($readyForHR as $app)
                <tr style="border-bottom:1px solid #EDE9FE;transition:background .15s;" onmouseover="this.style.background='#F5F3FF'" onmouseout="this.style.background=''">
                    <td style="padding:12px 12px;">
                        <input type="checkbox" class="ih-cb purple ready-cb" value="{{ $app->id }}"
                               data-display-name="{{ $app->user->name }}"
                               data-job="{{ $app->job->title ?? '' }}"
                               onclick="readyBulkUpdate()">
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#4C1D95);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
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
                    <td style="padding:12px 16px;">
                        @php $prev = $app->status === 'psikotest_passed' ? 'Lulus Psikotest' : 'Psikotest Dilewati'; @endphp
                        <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">✅ {{ $prev }}</span>
                    </td>
                    <td style="padding:12px 16px;text-align:center;">
                        <div class="d-flex gap-1 justify-content-center">
                            <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;"
                                onclick="openIVHR({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}')">
                                <i class="bi bi-calendar-plus me-1"></i>Jadwalkan
                            </button>
                            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;"
                                onclick="openSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','interview_hr','Interview HR')" title="Lewati tahap ini">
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

{{-- ══ JADWAL INTERVIEW HR BERJALAN — Full Width ══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#2563EB;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-calendar-check text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#1E293B;">Jadwal Interview HR Berjalan</div>
                <div style="font-size:11px;color:#64748B;">Interview yang sudah dijadwalkan</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span style="background:#DBEAFE;color:#1D4ED8;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">
                {{ $active->count() }} jadwal
            </span>
        </div>
    </div>

    {{-- ══ BULK ACTION BAR — Email + Hasil Kumpulan ══ --}}
    <div id="schedBulkBar" class="ih-bulk-bar cyan">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="ih-bulk-pill" style="background:#0E7490;"><span id="schedBulkCount">0</span> dipilih</span>
            <button type="button" onclick="schedBulkClear()" style="background:transparent;border:none;color:#0E7490;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="ih-bulk-btn cyan" onclick="openInviteEmailBulk_ih()">
                <i class="bi bi-envelope-paper-fill"></i> Kirim Email Undangan
            </button>
            <button type="button" class="ih-bulk-btn green" onclick="openIHRHasilKumpulan()">
                <i class="bi bi-check2-square"></i> Input Hasil Kumpulan
            </button>
        </div>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agHrActiveGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._hrActiveData = @json($hrActiveData);</script>
    </div>

@if(false)
            <table>
                <tbody>
                @foreach($active as $app)
                @php
                    $iv = $app->interviews->where('interview_type','hr')->first();
                    $s  = $iv?->status ?? 'scheduled';
                    $sc = ['scheduled'=>['#1D4ED8','#DBEAFE','Dijadwalkan'],'completed'=>['#059669','#D1FAE5','Selesai'],'cancelled'=>['#DC2626','#FEE2E2','Dibatalkan']];
                    $c  = $sc[$s] ?? $sc['scheduled'];
                    $loc = $iv?->location ?? '-';
                    $isOnline = (bool)preg_match('/https?:\/\//i', $loc);
                    $isTeams  = str_contains(strtolower($loc), 'teams');
                    $isZoom   = str_contains(strtolower($loc), 'zoom');
                    $invSentAt = $iv?->invitation_sent_at;
                    $invSentTo = $iv?->invitation_sent_to;
                @endphp
                <tr style="border-bottom:1px solid #F1F5F9;transition:background .15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                    <td style="padding:12px 12px;">
                        @if($iv && $iv->status !== 'completed')
                            <input type="checkbox" class="ih-cb cyan sched-cb" value="{{ $iv->id }}"
                                   data-app-id="{{ $app->id }}"
                                   data-display-name="{{ $app->user->name }}"
                                   data-email="{{ $app->user->email ?? '' }}"
                                   data-job="{{ $app->job->title ?? '' }}"
                                   data-company="{{ $app->job->company->name ?? '' }}"
                                   data-scheduled-at="{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}"
                                   data-location="{{ $iv->location ?? '' }}"
                                   onclick="schedBulkUpdate()">
                        @endif
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#1E293B;">{{ $app->user->name }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:12px 16px;font-size:13px;color:#374151;">{{ $app->job->title ?? '-' }}</td>
                    <td style="padding:12px 16px;font-size:12.5px;font-weight:600;color:#1E293B;">
                        {{ $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-' }}
                    </td>
                    <td style="padding:12px 16px;">
                        @if($isOnline)
                            <a href="{{ $loc }}" target="_blank"
                               style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;
                                      background:{{ $isTeams?'#EFF6FF':($isZoom?'#EDE9FE':'#F0FDF4') }};
                                      color:{{ $isTeams?'#1D4ED8':($isZoom?'#6D28D9':'#059669') }};
                                      border-radius:20px;font-size:11px;font-weight:700;text-decoration:none;">
                                {{ $isTeams?'🔵 MS Teams':($isZoom?'🟣 Zoom':'🔗 Online') }}
                            </a>
                        @else
                            <span style="font-size:12.5px;color:#64748B;">{{ Str::limit($loc, 22) }}</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;">
                        <span style="background:{{ $c[1] }};color:{{ $c[0] }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $c[2] }}</span>
                    </td>
                    <td style="padding:12px 16px;">
                        @if($invSentAt)
                            <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Sudah dikirim</span>
                            <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }}</div>
                            @if($invSentTo)<div style="font-size:10.5px;color:#94A3B8;">{{ $invSentTo }}</div>@endif
                        @else
                            <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Belum dikirim</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;text-align:center;">
                        @if($iv && $iv->status !== 'completed')
                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                            <button type="button" class="btn btn-sm fw-bold"
                                style="background:{{ $invSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $invSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                                onclick="openInviteEmailSingle_ih({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}', '{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}', '{{ addslashes($iv->location ?? '') }}')">
                                <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                            </button>
                            <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                                onclick="openIVHasil({{ $iv->id }},'hr')">
                                <i class="bi bi-check2 me-1"></i>Hasil
                            </button>
                            <form method="POST" action="{{ route('hrd.nonstaff.interview.cancel', $iv) }}" class="d-inline"
                                  onsubmit="return confirm('Batalkan jadwal Interview HR untuk {{ addslashes($app->user->name) }}?\n\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" title="Batalkan jadwal"
                                    style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 9px;">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <span style="font-size:11px;color:#94A3B8;">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
@endif {{-- close active legacy --}}
</div>

{{-- ══ MODAL: BULK SCHEDULE INTERVIEW HR ══ --}}
<div id="ihbJadwalOverlay" class="ihb-overlay" onclick="closeIHRJadwalKumpulan()"></div>
<div id="ihbJadwalPanel" class="ihb-panel">
    <div class="ihb-header" style="background:linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Non-Staff · Tahap 5 · Bulk</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">🗓️ Jadwal Interview HR Kumpulan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Tanggal & lokasi yang sama untuk <strong id="ihbCount">0</strong> kandidat</div>
            </div>
            <button onclick="closeIHRJadwalKumpulan()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.interview-hr.bulk-schedule') }}" id="ihbJadwalForm">
        @csrf
        <div id="ihbJadwalIds"></div>
        <div class="ihb-body">
            <label class="ihb-label">Daftar Kandidat (<span id="ihbCountText">0</span>)</label>
            <div id="ihbNames" class="ihb-name-list"></div>

            <label class="ihb-label">Tanggal & Waktu *</label>
            <input type="datetime-local" name="scheduled_at" class="ihb-input" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" style="margin-bottom:14px;">

            @include('hrd.nonstaff._location-picker', ['idx' => 'ih-bulk'])

            <label class="ihb-label" style="margin-top:14px;">Catatan untuk Semua Kandidat</label>
            <textarea name="notes" rows="2" class="ihb-input" style="resize:vertical;" placeholder="Persiapan, dokumen yang dibawa..."></textarea>
        </div>
        <div class="ihb-footer">
            <button type="button" class="ihb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeIHRJadwalKumpulan()">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(124,58,237,.35);">
                <i class="bi bi-calendar-plus"></i> Simpan Jadwal Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: BULK HASIL INTERVIEW HR ══ --}}
<div id="ihbHasilOverlay" class="ihb-overlay" onclick="closeIHRHasilKumpulan()"></div>
<div id="ihbHasilPanel" class="ihb-panel">
    <div class="ihb-header" style="background:linear-gradient(135deg,#047857,#10B981,#34D399);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Non-Staff · Tahap 5 · Bulk</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">📝 Input Hasil Kumpulan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Hasil sama untuk <strong id="ihbHasilCount">0</strong> kandidat</div>
            </div>
            <button onclick="closeIHRHasilKumpulan()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.interview-hr.bulk-result') }}" id="ihbHasilForm">
        @csrf
        <div id="ihbHasilIds"></div>
        <div class="ihb-body">
            <label class="ihb-label">Daftar Kandidat (<span id="ihbHasilCountText">0</span>)</label>
            <div id="ihbHasilNames" class="ihb-name-list"></div>

            <label class="ihb-label">Rekomendasi *</label>
            <div class="ihb-options">
                <label class="ihb-option" id="ihbOptPass" onclick="ihbPickResult('pass')">
                    <input type="radio" name="recommendation" value="pass" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">✅</span>
                    <span style="font-size:13.5px;font-weight:800;color:#059669;">Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Lanjut ke Medical Check Up</span>
                </label>
                <label class="ihb-option" id="ihbOptFail" onclick="ihbPickResult('fail')">
                    <input type="radio" name="recommendation" value="fail" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">❌</span>
                    <span style="font-size:13.5px;font-weight:800;color:#DC2626;">Tidak Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Proses dihentikan</span>
                </label>
            </div>

            <label class="ihb-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;text-transform:none;letter-spacing:0;">(0–100, opsional)</span></label>
            <input type="number" name="total_score" class="ihb-input" min="0" max="100" step="1" placeholder="Contoh: 80" style="margin-bottom:12px;">

            <label class="ihb-label">Catatan</label>
            <textarea name="notes" rows="2" class="ihb-input" style="resize:vertical;" placeholder="Catatan hasil interview..."></textarea>
        </div>
        <div class="ihb-footer">
            <button type="button" class="ihb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeIHRHasilKumpulan()">Batal</button>
            <button type="submit" id="ihbHasilSubmit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#047857,#10B981);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(5,150,105,.35);">
                <i class="bi bi-check2-square"></i> Simpan Hasil Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: KIRIM EMAIL UNDANGAN INTERVIEW HR ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'ih',
    'stageKey'  => 'interview_hr_invite',
    'stageName' => 'Interview HR Final',
    'eventKey'  => 'ns_interview_hr_scheduled',
])

{{-- ══ HISTORY & GAGAL ══ --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Interview HR
    </div>
    @include('hrd.nonstaff._history-panel', [
        'stageLabel' => 'Interview HR',
        'stageType'  => 'interview_hr',
    ])
</div>

@push('scripts')
<script>
// ══════════════════════════════════════════════════════════════
// BULK 1 — JADWAL KUMPULAN INTERVIEW HR
// ══════════════════════════════════════════════════════════════
let _agHrReadyApi = null;
function readyBulkUpdate() {
    const rows = _agHrReadyApi ? _agHrReadyApi.getSelectedRows() : [];
    document.getElementById('readyBulkCount').textContent = rows.length;
    document.getElementById('readyBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyBulkClear() {
    if (_agHrReadyApi) _agHrReadyApi.deselectAll();
    readyBulkUpdate();
}

function openIHRJadwalKumpulan() {
    const rows = _agHrReadyApi ? _agHrReadyApi.getSelectedRows() : [];
    if (rows.length === 0) return;

    const namesEl = document.getElementById('ihbNames');
    const idsEl   = document.getElementById('ihbJadwalIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="ihb-chip" title="${job}"><span class="ihb-chip-av">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${r.app_id}">`);
    });

    document.getElementById('ihbCount').textContent     = rows.length;
    document.getElementById('ihbCountText').textContent = rows.length;

    const bd = document.getElementById('ihbJadwalOverlay');
    const pn = document.getElementById('ihbJadwalPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
    if (window.fpRebind) setTimeout(() => window.fpRebind(pn), 50);
}
function closeIHRJadwalKumpulan() {
    const bd = document.getElementById('ihbJadwalOverlay');
    const pn = document.getElementById('ihbJadwalPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

// ══════════════════════════════════════════════════════════════
// BULK 2 — Email + Hasil select-all — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agHrActiveApi = null;

function _hrActiveSelectableRows() {
    if (!_agHrActiveApi) return [];
    return _agHrActiveApi.getSelectedRows().filter(r => r.iv_id && r.iv_status !== 'completed');
}
function schedBulkUpdate() {
    const rows = _hrActiveSelectableRows();
    document.getElementById('schedBulkCount').textContent = rows.length;
    document.getElementById('schedBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function schedBulkClear() {
    if (_agHrActiveApi) _agHrActiveApi.deselectAll();
    schedBulkUpdate();
}
window._invBulkProvider_ih = function() {
    return _hrActiveSelectableRows().map(r => ({
        id:          String(r.app_id),
        name:        r.name || '',
        email:       r.email || '',
        job:         r.job_title || '',
        company:     r.job_company || '',
        scheduledAt: r.scheduled_at_sub || '',
        location:    r.location || '',
    }));
};

// ══════════════════════════════════════════════════════════════
// BULK 3 — Hasil Kumpulan
// ══════════════════════════════════════════════════════════════
let _ihbPickedResult = null;
function ihbPickResult(val) {
    _ihbPickedResult = val;
    const optPass = document.getElementById('ihbOptPass');
    const optFail = document.getElementById('ihbOptFail');
    optPass.classList.remove('picked-pass','picked-fail');
    optFail.classList.remove('picked-pass','picked-fail');
    if (val === 'pass') optPass.classList.add('picked-pass');
    else                optFail.classList.add('picked-fail');
    optPass.querySelector('input').checked = (val === 'pass');
    optFail.querySelector('input').checked = (val === 'fail');
}

function openIHRHasilKumpulan() {
    const rows = _hrActiveSelectableRows();
    if (rows.length === 0) return;

    const namesEl = document.getElementById('ihbHasilNames');
    const idsEl   = document.getElementById('ihbHasilIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="ihb-chip" title="${job}"><span class="ihb-chip-av" style="background:linear-gradient(135deg,#047857,#10B981);">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="interview_ids[]" value="${r.iv_id}">`);
    });

    document.getElementById('ihbHasilCount').textContent     = rows.length;
    document.getElementById('ihbHasilCountText').textContent = rows.length;

    _ihbPickedResult = null;
    document.getElementById('ihbOptPass').classList.remove('picked-pass','picked-fail');
    document.getElementById('ihbOptFail').classList.remove('picked-pass','picked-fail');
    document.querySelectorAll('#ihbHasilForm input[name="recommendation"]').forEach(r => r.checked = false);

    const bd = document.getElementById('ihbHasilOverlay');
    const pn = document.getElementById('ihbHasilPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
}
function closeIHRHasilKumpulan() {
    const bd = document.getElementById('ihbHasilOverlay');
    const pn = document.getElementById('ihbHasilPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

document.getElementById('ihbHasilForm')?.addEventListener('submit', function(e) {
    if (!_ihbPickedResult) {
        e.preventDefault();
        alert('Pilih rekomendasi: Lulus atau Tidak Lulus.');
        return;
    }
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeIHRJadwalKumpulan();
        closeIHRHasilKumpulan();
        if (window.closeInviteModal_ih) window.closeInviteModal_ih();
    }
});
</script>

{{-- ═══ AG GRID INIT — Tabel Ready & Active Interview HR ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── READY ──
    const readyCandidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#7C3AED,#4C1D95);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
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
    const prevStatusRenderer = (params) => `<span class="hp-result"><span class="b" style="background:#D1FAE5;color:#065F46;">✅ ${esc(params.value)}</span></span>`;
    const readyActionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 11px;cursor:pointer;white-space:nowrap;" onclick="openIVHR(${r.app_id},'${safeName}','${safeJob}')"><i class="bi bi-calendar-plus me-1"></i>Jadwalkan</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;white-space:nowrap;" onclick="openSkip(${r.app_id},'${safeName}','interview_hr','Interview HR')"><i class="bi bi-skip-forward me-1"></i>Lewati</button>
        </div>`;
    };

    const readyCols = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 230, flex: 1.3, cellRenderer: readyCandidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Tgl Lamar', field: 'applied_date', minWidth: 120, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.applied_iso) - new Date(nB.data.applied_iso) },
        { headerName: 'Status', field: 'prev_status', minWidth: 160, cellRenderer: prevStatusRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 220, cellRenderer: readyActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── ACTIVE ──
    const activeCandidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#2563EB,#1D4ED8);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const jobRenderer = (params) => `<span class="hp-text" style="font-size:13px;color:#374151;">${esc(params.value)}</span>`;
    const scheduleRenderer = (params) => `<span style="font-size:12.5px;font-weight:600;color:#1E293B;">${esc(params.value)}</span>`;
    const locationRenderer = (params) => {
        const r = params.data;
        if (r.is_online) {
            const map = { 'teams':['EFF6FF','1D4ED8','🔵 MS Teams'], 'zoom':['EDE9FE','6D28D9','🟣 Zoom'], 'other':['F0FDF4','059669','🔗 Online'] };
            const [bg, fg, lbl] = map[r.online_kind] || map['other'];
            return `<a href="${escAttr(r.location)}" target="_blank" style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;background:#${bg};color:#${fg};border-radius:20px;font-size:11px;font-weight:700;text-decoration:none;">${lbl}</a>`;
        }
        return `<span style="font-size:12.5px;color:#64748B;">${esc(r.location_short)}</span>`;
    };
    const statusRenderer = (params) => {
        const r = params.data;
        return `<span class="hp-result"><span class="b" style="background:${escAttr(r.status_bg)};color:${escAttr(r.status_fg)};">${esc(r.status_label)}</span></span>`;
    };
    const invitationRenderer = (params) => {
        const r = params.data;
        if (r.invitation_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.invitation_sent_at)}</div>${r.invitation_sent_to ? `<div class="t">${esc(r.invitation_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const activeActionRenderer = (params) => {
        const r = params.data;
        if (!r.iv_id || r.iv_status === 'completed') return '<span style="font-size:11px;color:#94A3B8;">Selesai</span>';
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const safeLoc     = escAttr(r.location).replace(/'/g, "\\'");
        const invIc       = r.invitation_sent_at ? 'envelope-arrow-up' : 'envelope';
        const invLb       = r.invitation_sent_at ? 'Resend' : 'Email';
        const invStyle    = r.invitation_sent_at
            ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
            : 'background:#CFFAFE;color:#0E7490;border:1.5px solid #67E8F9;';
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm fw-bold" style="${invStyle}border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" onclick="openInviteEmailSingle_ih(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.scheduled_at_sub}','${safeLoc}')"><i class="bi bi-${invIc}"></i> ${invLb}</button>
            <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 11px;cursor:pointer;" onclick="openIVHasil(${r.iv_id},'hr')"><i class="bi bi-check2 me-1"></i>Hasil</button>
            <form method="POST" action="${escAttr(r.cancel_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Batalkan jadwal Interview HR untuk ${safeName}?\\n\\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                <input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-sm" title="Batalkan jadwal" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 9px;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
            </form>
        </div>`;
    };

    const activeCols = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.iv_id && p.data.iv_status !== 'completed', width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.2, cellRenderer: activeCandidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200} },
        { headerName: 'Posisi', field: 'job_title', minWidth: 170, flex: 1, cellRenderer: jobRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Jadwal', field: 'scheduled_fmt', minWidth: 140, cellRenderer: scheduleRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.scheduled_at_iso) - new Date(nB.data.scheduled_at_iso) },
        { headerName: 'Lokasi', field: 'location', minWidth: 140, cellRenderer: locationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Status', field: 'iv_status', minWidth: 130, cellRenderer: statusRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Email Undangan', field: 'invitation_sent_at', minWidth: 160, cellRenderer: invitationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 230, cellRenderer: activeActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const defaultColDef = { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true };
    const commonOpts = {
        defaultColDef,
        suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        // domLayout autoHeight: grid auto-size berdasarkan jumlah row.
        // Tanpa ini, container hanya min-height 180px tanpa explicit height →
        // AG Grid tidak bisa hitung height → row tidak ter-render (data ada
        // di pagination tapi area tabel kosong).
        domLayout: 'autoHeight',
    };

    function go() {
        const readyDiv = document.getElementById('agHrReadyGrid');
        if (readyDiv && window.agGrid) {
            agGrid.createGrid(readyDiv, Object.assign({}, commonOpts, {
                columnDefs: readyCols, rowData: window._hrReadyData || [],
                rowSelection: 'multiple',
                getRowId: p => 'hr-ready-' + p.data.app_id,
                onSelectionChanged: () => readyBulkUpdate(),
                onGridReady: (p) => { _agHrReadyApi = p.api; p.api.sizeColumnsToFit(); },
                overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Tidak ada kandidat siap dijadwalkan</div></div>',
            }));
        }
        const activeDiv = document.getElementById('agHrActiveGrid');
        if (activeDiv && window.agGrid) {
            agGrid.createGrid(activeDiv, Object.assign({}, commonOpts, {
                columnDefs: activeCols, rowData: window._hrActiveData || [],
                rowSelection: 'multiple',
                getRowId: p => 'hr-act-' + p.data.app_id,
                onSelectionChanged: () => schedBulkUpdate(),
                onGridReady: (p) => { _agHrActiveApi = p.api; p.api.sizeColumnsToFit(); },
                overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada jadwal interview HR berjalan</div></div>',
            }));
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection
