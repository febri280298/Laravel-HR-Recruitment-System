@extends('layouts.app')
@section('title','Interview User')
@section('page-title','Non-Staff — Tahap 3: Interview User')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $iuGridData = $scheduled->map(function($app) use ($companyColors) {
        $iv = $app->interviews->first();
        $phone = $app->user->phone ?? '';
        $waPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($waPhone, '0')) $waPhone = '62' . substr($waPhone, 1);
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        $company = $app->job?->company;
        return [
            'app_id'             => $app->id,
            'iv_id'              => $iv?->id,
            'iv_status'          => $iv?->status ?? 'scheduled',
            'name'               => $app->user->name,
            'initial'            => mb_substr($app->user->name, 0, 1),
            'email'              => $app->user->email ?? '',
            'phone'              => $phone,
            'wa_phone'           => $waPhone,
            'job_title'          => $app->job?->title ?? '-',
            'job_company'        => $company?->name ?? 'Perusahaan',
            'company_addr'       => $company?->address ?? 'Kantor Pusat',
            'company_code'       => $coCode,
            'company_fg'         => $coCol[0],
            'company_bg'         => $coCol[1],
            'scheduled_fmt'      => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-',
            'scheduled_at_iso'   => $iv?->scheduled_at?->toIso8601String(),
            'scheduled_at_sub'   => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '',
            'scheduled_wa_fmt'   => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->translatedFormat('l, d F Y \p\u\k\u\l H:i') : '-',
            'location'           => $iv?->location ? \Str::limit($iv->location, 22) : '-',
            'location_full'      => $iv?->location ?? '',
            'invitation_sent_at' => $iv?->invitation_sent_at ? \Carbon\Carbon::parse($iv->invitation_sent_at)->format('d M Y H:i') : null,
            'invitation_sent_to' => $iv?->invitation_sent_to,
            'cancel_url'         => $iv ? route('hrd.nonstaff.interview.cancel', $iv->id) : '',
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 2; @endphp
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')
@include('hrd.nonstaff._company-filter')

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<style>
.iu-bulk-bar { display:none; align-items:center; justify-content:space-between; gap:10px; padding:10px 16px; }
.iu-bulk-bar.green { background:linear-gradient(135deg,#D1FAE5,#A7F3D0); border-bottom:1.5px solid #6EE7B7; }
.iu-bulk-bar.blue  { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); border-bottom:1.5px solid #93C5FD; }
.iu-bulk-pill { color:#fff; font-size:11px; font-weight:800; padding:3px 11px; border-radius:20px; }
.iu-bulk-btn { border:none; cursor:pointer; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; gap:6px; color:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08); transition:transform .15s; }
.iu-bulk-btn:hover { transform:translateY(-1px); }
.iu-bulk-btn.green { background:linear-gradient(135deg,#047857,#10B981); box-shadow:0 2px 8px rgba(5,150,105,.3); }
.iu-bulk-btn.blue  { background:linear-gradient(135deg,#1D4ED8,#3B82F6); box-shadow:0 2px 8px rgba(37,99,235,.3); }
.iu-cb { width:16px; height:16px; cursor:pointer; accent-color:#059669; }
.iu-cb.blue { accent-color:#1D4ED8; }

/* Modal bulk */
.iub-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.iub-overlay.show { display:block; opacity:1; }
.iub-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(560px,96vw); max-height:90vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.iub-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.iub-header { padding:18px 22px 16px; position:relative; overflow:hidden; }
.iub-header::before { content:''; position:absolute; top:-25px; right:-25px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.08); }
.iub-step-tag { font-size:9.5px; font-weight:800; text-transform:uppercase; letter-spacing:1.6px; color:rgba(255,255,255,.6); margin-bottom:4px; }
.iub-title { font-size:17px; font-weight:800; color:#fff; margin:0; font-family:'Plus Jakarta Sans',sans-serif; }
.iub-subtitle { font-size:12.5px; color:rgba(255,255,255,.75); margin-top:3px; }
.iub-close { width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,.18); border:none; color:#fff; font-size:15px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s; }
.iub-close:hover { background:rgba(255,255,255,.28); transform:rotate(90deg); }
.iub-body { padding:18px 22px; overflow-y:auto; flex:1; }
.iub-section-label { font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:1.2px; color:#94A3B8; margin-bottom:8px; }
.iub-name-list { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; max-height:160px; overflow-y:auto; }
.iub-chip { display:inline-flex; align-items:center; gap:7px; padding:5px 11px; background:#fff; border:1.5px solid #E2E8F0; border-radius:20px; font-size:12px; font-weight:600; color:#1E293B; }
.iub-chip-av { width:20px; height:20px; border-radius:50%; color:#fff; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; }
.iub-input { width:100%; padding:10px 12px; border-radius:11px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; transition:border-color .2s, box-shadow .2s; font-family:inherit; box-sizing:border-box; }
.iub-input:focus { border-color:#059669; box-shadow:0 0 0 3px rgba(5,150,105,.12); }
.iub-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px; }
.iub-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:6px; }
.iub-options { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
.iub-option { cursor:pointer; padding:14px 12px; border-radius:14px; border:2px solid #E5E7EB; background:#FAFAFA; display:flex; flex-direction:column; align-items:center; transition:all .15s; }
.iub-option:hover { border-color:#1D4ED8; background:#EFF6FF; }
.iub-option.picked-pass { border-color:#86EFAC; background:#D1FAE5; box-shadow:0 4px 14px rgba(5,150,105,.25); }
.iub-option.picked-fail { border-color:#FCA5A5; background:#FEE2E2; box-shadow:0 4px 14px rgba(220,38,38,.25); }
.iub-footer { padding:14px 22px 20px; display:flex; gap:10px; border-top:1px solid #F1F5F9; }
.iub-btn-cancel { flex:1; padding:11px; border-radius:11px; border:1.5px solid #E2E8F0; background:#fff; font-size:13.5px; font-weight:700; color:#64748B; cursor:pointer; font-family:inherit; }
.iub-btn-submit { flex:2; padding:11px; border-radius:11px; border:none; color:#fff; font-size:13.5px; font-weight:800; cursor:pointer; font-family:inherit; display:flex; align-items:center; justify-content:center; gap:7px; }
</style>

<div class="row g-4">
    {{-- Siap Dijadwalkan --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:10px 14px;">
                <div><i class="bi bi-people-fill me-2" style="color:#059669;"></i><span style="font-weight:600;">Siap Interview User</span>
                <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;margin-left:6px;">{{ $readyToSchedule->count() }}</span></div>
                <div style="position:relative;">
                    <i class="bi bi-search" style="position:absolute;left:8px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:12px;pointer-events:none;"></i>
                    <input type="text" id="search-ready" placeholder="Cari nama..."
                        style="padding:5px 10px 5px 26px;border:1.5px solid #D1FAE5;border-radius:8px;font-size:12px;outline:none;width:140px;transition:border .2s;"
                        onfocus="this.style.borderColor='#059669'" onblur="this.style.borderColor='#D1FAE5'">
                </div>
            </div>
            {{-- ══ BULK ACTION BAR — Jadwal Kumpulan ══ --}}
            <div id="readyBulkBar" class="iu-bulk-bar green">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="iu-bulk-pill" style="background:#047857;"><span id="readyBulkCount">0</span> dipilih</span>
                    <button type="button" onclick="readyBulkClear()" style="background:transparent;border:none;color:#065F46;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
                </div>
                <button type="button" class="iu-bulk-btn green" onclick="openIVUserJadwalKumpulan()">
                    <i class="bi bi-calendar-plus"></i> Jadwal Kumpulan
                </button>
            </div>

            @if($readyToSchedule->count() > 0)
            <div style="padding:8px 16px;border-bottom:1px solid #F1F5F9;background:#FAFAFA;display:flex;align-items:center;gap:9px;">
                <input type="checkbox" id="readyCheckAll" class="iu-cb" onclick="readyToggleAll(this)">
                <label for="readyCheckAll" style="font-size:11.5px;font-weight:600;color:#64748B;cursor:pointer;margin:0;">Pilih semua untuk jadwal kumpulan</label>
            </div>
            @endif

            <div class="card-body p-0" id="ready-list" style="max-height:480px;overflow-y:auto;">
                @forelse($readyToSchedule as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2 ready-item"
                     data-name="{{ strtolower($app->user->name) }}"
                     data-job-lc="{{ strtolower($app->job->title ?? '') }}"
                     data-company-lc="{{ strtolower($app->job->company->name ?? '') }}"
                     data-display-name="{{ $app->user->name }}"
                     data-app-id="{{ $app->id }}"
                     data-job="{{ $app->job->title ?? '' }}">
                    <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
                        <input type="checkbox" class="iu-cb ready-cb" value="{{ $app->id }}" onclick="readyBulkUpdate()">
                        <div style="min-width:0;">
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#059669;">{{ $app->job->title ?? '-' }}</div>
                            @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                            onclick="openIVUser({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}')">
                            <i class="bi bi-calendar-plus me-1"></i>Jadwalkan
                        </button>
                        <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;"
                            onclick="openSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','interview_user','Interview User')" title="Lewati tahap ini">
                            <i class="bi bi-skip-forward"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center py-5" style="color:#94A3B8;font-size:13px;">
                    <div style="font-size:28px;">✅</div>
                    <div class="mt-2">Tidak ada kandidat menunggu</div>
                </div>
                @endforelse
                <div id="ready-empty-search" style="display:none;text-align:center;padding:24px 12px;color:#94A3B8;font-size:13px;">
                    <div style="font-size:28px;">🔍</div>
                    <div class="mt-2">Tidak ada kandidat yang cocok dengan pencarian.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sudah Dijadwalkan --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:10px 14px;">
                <div><i class="bi bi-calendar-check me-2 text-primary"></i><span style="font-weight:600;">Jadwal Interview User Berjalan</span>
                <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;margin-left:6px;">{{ $scheduled->count() }}</span></div>
            </div>
            {{-- ══ BULK ACTION BAR — Email + Hasil Kumpulan ══ --}}
            <div id="schedBulkBar" class="iu-bulk-bar blue">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="iu-bulk-pill" style="background:#1D4ED8;"><span id="schedBulkCount">0</span> dipilih</span>
                    <button type="button" onclick="schedBulkClear()" style="background:transparent;border:none;color:#1E40AF;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" class="iu-bulk-btn" style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;box-shadow:0 2px 8px rgba(8,145,178,.3);" onclick="openInviteEmailBulk_iu()">
                        <i class="bi bi-envelope-paper-fill"></i> Kirim Email Undangan
                    </button>
                    <button type="button" class="iu-bulk-btn blue" onclick="openIVUserHasilKumpulan()">
                        <i class="bi bi-check2-square"></i> Input Hasil Kumpulan
                    </button>
                </div>
            </div>

            <div class="card-body p-0">
                <div id="agIuGrid" class="ag-theme-quartz hp-grid" style="width:100%;height:520px;"></div>
                <script>window._iuGridData = @json($iuGridData);</script>
            </div>
        </div>
    </div>
</div>

@if(false)
                <table>
                    <tbody>
                    @foreach($scheduled as $app)
                    @php
                        $iv = $app->interviews->first();
                        $phone = $app->user->phone ?? '';
                        $waPhone = preg_replace('/[^0-9]/', '', $phone);
                        if (str_starts_with($waPhone, '0')) $waPhone = '62' . substr($waPhone, 1);
                        $jadwalFmt = $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->translatedFormat('l, d F Y \p\u\k\u\l H:i') : '-';
                        $company = $app->job->company;
                        $companyName = $company?->name ?? 'Perusahaan';
                        $companyAddr = $company?->address ?? 'Kantor Pusat';
                        $invSentAt = $iv?->invitation_sent_at;
                        $invSentTo = $iv?->invitation_sent_to;
                    @endphp
                    <tr>
                        <td style="padding:10px 14px;">
                            @if($iv && $iv->status !== 'completed')
                                <input type="checkbox" class="iu-cb blue sched-cb" value="{{ $iv->id }}"
                                       data-app-id="{{ $app->id }}"
                                       data-display-name="{{ $app->user->name }}"
                                       data-email="{{ $app->user->email ?? '' }}"
                                       data-job="{{ $app->job->title ?? '' }}"
                                       data-company="{{ $companyName }}"
                                       data-scheduled-at="{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}"
                                       data-location="{{ $iv->location ?? '' }}"
                                       onclick="schedBulkUpdate()">
                            @endif
                        </td>
                        <td>
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#64748B;">{{ $app->job->title??'-' }}</div>
                            @if($phone)
                            <div style="font-size:11px;color:#94A3B8;"><i class="bi bi-telephone me-1"></i>{{ $phone }}</div>
                            @endif
                        </td>
                        <td style="font-size:12.5px;">{{ $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y H:i') : '-' }}</td>
                        <td style="font-size:12.5px;color:#64748B;">{{ Str::limit($iv?->location ?? '-', 22) }}</td>
                        <td>
                            @if($invSentAt)
                                <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Sudah dikirim</span>
                                <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }}</div>
                                @if($invSentTo)<div style="font-size:10.5px;color:#94A3B8;">{{ $invSentTo }}</div>@endif
                            @else
                                <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Belum dikirim</span>
                            @endif
                        </td>
                        <td>
                            @php $s = $iv?->status ?? 'scheduled'; $sc=['scheduled'=>['#1D4ED8','#DBEAFE'],'completed'=>['#059669','#D1FAE5'],'cancelled'=>['#DC2626','#FEE2E2']]; $c=$sc[$s]??$sc['scheduled']; @endphp
                            <span style="background:{{ $c[1] }};color:{{ $c[0] }};font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;">{{ ucfirst($s) }}</span>
                        </td>
                        <td style="text-align:center;">
                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                @if($iv && $iv->status !== 'completed')
                                <button type="button" class="btn btn-sm fw-bold"
                                    style="background:{{ $invSentAt ? '#F8FAFC' : '#E0F2FE' }};color:{{ $invSentAt ? '#64748B' : '#0369A1' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#7DD3FC' }};border-radius:8px;font-size:11px;padding:5px 10px;"
                                    onclick="openInviteEmailSingle_iu({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($app->job->title ?? '') }}', '{{ addslashes($companyName) }}', '{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}', '{{ addslashes($iv->location ?? '') }}')">
                                    <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                                </button>
                                <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                                    onclick="openIVHasil({{ $iv->id }},'user')">
                                    <i class="bi bi-check2 me-1"></i>Hasil
                                </button>
                                @endif
                                {{-- Tombol WA --}}
                                <button class="btn btn-sm fw-bold" style="background:#25D366;color:#fff;border-radius:8px;font-size:11px;padding:5px 10px;"
                                    onclick="openWAPreview(
                                        '{{ addslashes($app->user->name) }}',
                                        '{{ addslashes($app->job->title??'') }}',
                                        '{{ $jadwalFmt }}',
                                        '{{ addslashes($iv?->location ?? 'Kantor '.$companyName) }}',
                                        '{{ addslashes($companyName) }}',
                                        '{{ addslashes($companyAddr) }}',
                                        '{{ $waPhone }}'
                                    )" title="Kirim undangan via WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </button>
                                @if($iv && $iv->status !== 'completed')
                                <form method="POST" action="{{ route('hrd.nonstaff.interview.cancel', $iv) }}" class="d-inline"
                                      onsubmit="return confirm('Batalkan jadwal Interview User untuk {{ addslashes($app->user->name) }}?\n\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" title="Batalkan jadwal"
                                        style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 8px;">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                                @endif
                                @if($iv && $iv->status === 'completed')
                                <span style="font-size:11px;color:#94A3B8;">Selesai</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
@endif {{-- close @if(false) legacy --}}

{{-- Modal Jadwal Interview User & Input Hasil: pakai shared NSM (_modals.blade.php) --}}

{{-- ══ MODAL: KIRIM EMAIL UNDANGAN INTERVIEW USER (single + bulk) ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'iu',
    'stageKey'  => 'interview_user_invite',
    'stageName' => 'Interview User',
    'eventKey'  => 'ns_interview_user_scheduled',
])

{{-- ══ MODAL: JADWAL KUMPULAN INTERVIEW USER ══ --}}
<div id="iubJadwalOverlay" class="iub-overlay" onclick="closeIVUserJadwalKumpulan()"></div>
<div id="iubJadwalPanel" class="iub-panel">
    <div class="iub-header" style="background:linear-gradient(135deg,#047857,#10B981,#34D399);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div class="iub-step-tag">Non-Staff · Tahap 3 · Bulk</div>
                <h4 class="iub-title">🗓️ Jadwal Interview User Kumpulan</h4>
                <div class="iub-subtitle">Tanggal & lokasi yang sama untuk <strong id="iubJadwalCount">0</strong> kandidat</div>
            </div>
            <button class="iub-close" onclick="closeIVUserJadwalKumpulan()">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.interview-user.bulk-schedule') }}" id="iubJadwalForm">
        @csrf
        <div id="iubJadwalIds"></div>
        <div class="iub-body">
            <div class="iub-section-label">Daftar Kandidat (<span id="iubJadwalCountText">0</span>)</div>
            <div id="iubJadwalNames" class="iub-name-list" style="margin-bottom:14px;"></div>

            <div style="margin-bottom:12px;">
                <label class="iub-label">Tanggal & Waktu *</label>
                <input type="datetime-local" name="scheduled_at" class="iub-input" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
            </div>
            @include('hrd.nonstaff._location-picker', ['idx' => 'iu-bulk'])
            <label class="iub-label" style="margin-top:14px;">Catatan untuk Semua Kandidat</label>
            <textarea name="notes" rows="2" class="iub-input" style="resize:vertical;" placeholder="Persiapan, dokumen yang dibawa..."></textarea>
        </div>
        <div class="iub-footer">
            <button type="button" class="iub-btn-cancel" onclick="closeIVUserJadwalKumpulan()">Batal</button>
            <button type="submit" class="iub-btn-submit" style="background:linear-gradient(135deg,#047857,#10B981);box-shadow:0 4px 14px rgba(5,150,105,.35);">
                <i class="bi bi-calendar-plus"></i> Simpan Jadwal Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: HASIL KUMPULAN INTERVIEW USER ══ --}}
<div id="iubHasilOverlay" class="iub-overlay" onclick="closeIVUserHasilKumpulan()"></div>
<div id="iubHasilPanel" class="iub-panel">
    <div class="iub-header" style="background:linear-gradient(135deg,#1D4ED8,#3B82F6);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div class="iub-step-tag">Non-Staff · Tahap 3 · Bulk</div>
                <h4 class="iub-title">📝 Input Hasil Kumpulan</h4>
                <div class="iub-subtitle">Hasil sama untuk <strong id="iubHasilCount">0</strong> kandidat</div>
            </div>
            <button class="iub-close" onclick="closeIVUserHasilKumpulan()">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.interview-user.bulk-result') }}" id="iubHasilForm">
        @csrf
        <div id="iubHasilIds"></div>
        <div class="iub-body">
            <div class="iub-section-label">Daftar Kandidat (<span id="iubHasilCountText">0</span>)</div>
            <div id="iubHasilNames" class="iub-name-list" style="margin-bottom:14px;"></div>

            <label class="iub-label">Rekomendasi *</label>
            <div class="iub-options">
                <label class="iub-option" id="iubOptPass" onclick="iubPickResult('pass')">
                    <input type="radio" name="recommendation" value="pass" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">✅</span>
                    <span style="font-size:13.5px;font-weight:800;color:#059669;">Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Lanjut ke Psikotest</span>
                </label>
                <label class="iub-option" id="iubOptFail" onclick="iubPickResult('fail')">
                    <input type="radio" name="recommendation" value="fail" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">❌</span>
                    <span style="font-size:13.5px;font-weight:800;color:#DC2626;">Tidak Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Proses dihentikan</span>
                </label>
            </div>

            <label class="iub-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;text-transform:none;letter-spacing:0;">(0–100, opsional, sama untuk semua)</span></label>
            <input type="number" name="total_score" class="iub-input" min="0" max="100" step="1" placeholder="Contoh: 80" style="margin-bottom:12px;">

            <label class="iub-label">Catatan (sama untuk semua)</label>
            <textarea name="notes" rows="2" class="iub-input" style="resize:vertical;" placeholder="Catatan hasil wawancara..."></textarea>
        </div>
        <div class="iub-footer">
            <button type="button" class="iub-btn-cancel" onclick="closeIVUserHasilKumpulan()">Batal</button>
            <button type="submit" id="iubHasilSubmit" class="iub-btn-submit" style="background:linear-gradient(135deg,#1D4ED8,#3B82F6);box-shadow:0 4px 14px rgba(37,99,235,.35);">
                <i class="bi bi-check2-square"></i> Simpan Hasil Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- ══ Modal Preview WA ══ --}}
<div id="wa-bd" onclick="closeWA()" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.7);backdrop-filter:blur(8px);opacity:0;transition:opacity .3s;"></div>
<div id="wa-panel" style="display:none;position:fixed;z-index:9996;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(680px,95vw);max-height:88vh;background:#fff;border-radius:20px;box-shadow:0 28px 70px rgba(0,0,0,.22);opacity:0;overflow:hidden;flex-direction:column;">

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,#075E54,#128C7E);padding:14px 20px;position:relative;flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:16px;">💬</div>
            <div>
                <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.55);">Kirim Via</div>
                <div style="font-size:15px;font-weight:800;color:#fff;line-height:1.2;">WhatsApp</div>
            </div>
        </div>
        <button onclick="closeWA()" style="position:absolute;top:12px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;font-size:13px;">✕</button>
    </div>

    {{-- Body 2 kolom --}}
    <div style="display:flex;flex:1;overflow:hidden;min-height:0;">

        {{-- Kiri: Preview bubble --}}
        <div style="flex:1;background:#ECE5DD;padding:14px 16px;overflow-y:auto;min-width:0;">
            <div style="font-size:9px;font-weight:700;color:#128C7E;margin-bottom:8px;text-transform:uppercase;letter-spacing:.8px;">Preview Pesan</div>
            <div style="background:#fff;border-radius:0 12px 12px 12px;padding:12px 14px;box-shadow:0 1px 3px rgba(0,0,0,.12);">
                <pre id="wa-preview" style="font-family:inherit;font-size:12.5px;color:#111;white-space:pre-wrap;word-break:break-word;margin:0;line-height:1.65;"></pre>
                <div style="text-align:right;margin-top:5px;font-size:11px;color:#94A3B8;">✓✓</div>
            </div>
        </div>

        {{-- Kanan: Edit --}}
        <div style="width:280px;flex-shrink:0;display:flex;flex-direction:column;border-left:1px solid #F0F2F5;">
            <div style="padding:12px 14px 8px;border-bottom:1px solid #F0F2F5;">
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;">Edit Pesan</div>
            </div>
            <textarea id="wa-msg" style="flex:1;width:100%;border:none;padding:12px 14px;font-size:12.5px;outline:none;resize:none;line-height:1.65;font-family:inherit;color:#374151;" oninput="updateWAPreview()"></textarea>
            {{-- Footer kanan --}}
            <div style="padding:10px 14px;border-top:1px solid #F0F2F5;display:flex;flex-direction:column;gap:8px;">
                <div id="wa-no-phone" style="display:none;background:#FEF2F2;border:1px solid #FECACA;border-radius:8px;padding:7px 10px;font-size:11px;color:#DC2626;">
                    ⚠️ Nomor HP tidak tersedia
                </div>
                <button type="button" onclick="copyWAMsg()" style="width:100%;padding:9px;border-radius:9px;border:1.5px solid #E2E8F0;background:#fff;font-size:12.5px;font-weight:600;color:#64748B;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='#fff'">
                    <i class="bi bi-clipboard"></i> Salin Pesan
                </button>
                <button id="wa-send-btn" type="button" onclick="sendWA()" style="width:100%;padding:10px;border-radius:9px;border:none;background:linear-gradient(135deg,#075E54,#25D366);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 12px rgba(37,211,102,.3);transition:all .2s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                    <i class="bi bi-whatsapp" style="font-size:14px;"></i> Kirim WA
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══ HISTORY & GAGAL ══ --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Interview User
    </div>
    @include('hrd.nonstaff._history-panel', [
        'stageLabel' => 'Interview User',
        'stageType'  => 'interview_user',
    ])
</div>

@push('scripts')
<script>
let _waPhone = '';

function openWAPreview(name, job, jadwal, lokasi, company, address, phone) {
    _waPhone = phone;

    const msg = `Assalamu'alaikum Wr. Wb.

Kepada Yth.
*${name}*

Dengan hormat,

Kami dari Tim Rekrutmen *${company}* mengundang Anda untuk hadir dalam sesi *Interview User* sebagai bagian dari proses seleksi posisi:

🎯 *Posisi:* ${job}
🏢 *Perusahaan:* ${company}
📅 *Hari/Tanggal:* ${jadwal}
📍 *Lokasi:* ${lokasi}
${address ? '🗺️ *Alamat:* ' + address : ''}

*Hal yang perlu dipersiapkan:*
• KTP / Identitas diri asli
• Ijazah & transkrip nilai asli
• CV terbaru
• Berpakaian rapi & sopan

Mohon hadir tepat waktu. Jika ada kendala, segera hubungi kami.

Terima kasih atas antusiasme Anda bergabung bersama kami.

Wassalamu'alaikum Wr. Wb.

_Tim Rekrutmen ${company}_`;

    document.getElementById('wa-msg').value = msg;
    updateWAPreview();

    // Tampilkan/sembunyikan warning no phone
    document.getElementById('wa-no-phone').style.display = phone ? 'none' : 'flex';
    document.getElementById('wa-send-btn').style.opacity = phone ? '1' : '.5';

    _showPanel('wa-bd', 'wa-panel');
}

function updateWAPreview() {
    document.getElementById('wa-preview').textContent = document.getElementById('wa-msg').value;
}

function sendWA() {
    if (!_waPhone) { alert('Nomor HP kandidat tidak tersedia. Salin pesan manual.'); return; }
    const msg = encodeURIComponent(document.getElementById('wa-msg').value);
    window.open(`https://wa.me/${_waPhone}?text=${msg}`, '_blank');
    closeWA();
}

function copyWAMsg() {
    const msg = document.getElementById('wa-msg').value;
    navigator.clipboard.writeText(msg).then(() => {
        const btn = event.target.closest('button');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
        btn.style.background = '#D1FAE5';
        btn.style.color = '#059669';
        setTimeout(() => { btn.innerHTML = orig; btn.style.background = '#fff'; btn.style.color = '#64748B'; }, 2000);
    });
}

function closeWA() { _hidePanel('wa-bd', 'wa-panel'); }

// openIVUser & openIVHasil(id,'user') sekarang dihandle oleh shared NSM di _modals.blade.php

function _showPanel(bdId, pnId) {
    const bd = document.getElementById(bdId), pn = document.getElementById(pnId);
    bd.style.display = 'block';
    pn.style.display = pnId === 'wa-panel' ? 'flex' : 'block';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.style.opacity = '1'; pn.style.opacity = '1';
        pn.style.transform = 'translate(-50%,-50%) scale(1)';
        pn.style.transition = 'opacity .35s ease, transform .4s cubic-bezier(.16,1,.3,1)';
    }));
    document.body.style.overflow = 'hidden';
}
function _hidePanel(bdId, pnId) {
    const bd = document.getElementById(bdId), pn = document.getElementById(pnId);
    bd.style.opacity = '0'; pn.style.opacity = '0';
    pn.style.transform = 'translate(-50%,-56%) scale(.93)';
    setTimeout(() => { bd.style.display='none'; pn.style.display='none'; pn.style.transition=''; document.body.style.overflow=''; }, 300);
}

// Client-side filter untuk panel "ready" (card list) — match nama, posisi, company
function _filterReady() {
    const inp = document.getElementById('search-ready');
    if (!inp) return;
    const q = inp.value.toLowerCase().trim();
    let shown = 0;
    document.querySelectorAll('#ready-list .ready-item').forEach(el => {
        const name = (el.dataset.name || '').toLowerCase();
        const job  = (el.dataset.jobLc || '').toLowerCase();
        const co   = (el.dataset.companyLc || '').toLowerCase();
        const match = !q || name.includes(q) || job.includes(q) || co.includes(q);
        el.style.display = match ? 'flex' : 'none';
        if (match) shown++;
    });
    // Update empty state
    const empty = document.getElementById('ready-empty-search');
    if (empty) empty.style.display = (shown === 0 && q) ? 'block' : 'none';
}
document.getElementById('search-ready')?.addEventListener('input', _filterReady);


document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeWA(); closeSkip && closeSkip(); closeIVUserJadwalKumpulan(); closeIVUserHasilKumpulan(); }
});

// ══════════════════════════════════════════════════════════════
// BULK 1 — JADWAL KUMPULAN (kandidat siap dijadwalkan)
// ══════════════════════════════════════════════════════════════
function readyBulkUpdate() {
    const checked = document.querySelectorAll('.ready-cb:checked');
    const all     = document.querySelectorAll('.ready-cb');
    document.getElementById('readyBulkCount').textContent = checked.length;
    document.getElementById('readyBulkBar').style.display = checked.length > 0 ? 'flex' : 'none';

    const head = document.getElementById('readyCheckAll');
    if (head) {
        head.checked = (checked.length > 0 && checked.length === all.length);
        head.indeterminate = (checked.length > 0 && checked.length < all.length);
    }
}
function readyToggleAll(cb) {
    document.querySelectorAll('.ready-cb').forEach(c => {
        const row = c.closest('.ready-item');
        if (row && row.style.display !== 'none') c.checked = cb.checked;
    });
    readyBulkUpdate();
}
function readyBulkClear() {
    document.querySelectorAll('.ready-cb').forEach(c => c.checked = false);
    const head = document.getElementById('readyCheckAll');
    if (head) { head.checked = false; head.indeterminate = false; }
    readyBulkUpdate();
}

function openIVUserJadwalKumpulan() {
    const checked = Array.from(document.querySelectorAll('.ready-cb:checked'));
    if (checked.length === 0) return;

    const namesEl = document.getElementById('iubJadwalNames');
    const idsEl   = document.getElementById('iubJadwalIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    checked.forEach(cb => {
        const row  = cb.closest('.ready-item');
        const name = row?.dataset.displayName || '?';
        const job  = row?.dataset.job || '';
        const initial = name.charAt(0).toUpperCase();

        namesEl.insertAdjacentHTML('beforeend',
            `<span class="iub-chip" title="${job}"><span class="iub-chip-av" style="background:linear-gradient(135deg,#047857,#10B981);">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${cb.value}">`);
    });

    document.getElementById('iubJadwalCount').textContent     = checked.length;
    document.getElementById('iubJadwalCountText').textContent = checked.length;

    const bd = document.getElementById('iubJadwalOverlay');
    const pn = document.getElementById('iubJadwalPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
    if (window.fpRebind) setTimeout(() => window.fpRebind(pn), 50);
}
function closeIVUserJadwalKumpulan() {
    const bd = document.getElementById('iubJadwalOverlay');
    const pn = document.getElementById('iubJadwalPanel');
    if (!bd || !pn) return;
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

// ══════════════════════════════════════════════════════════════
// BULK 2 — INPUT HASIL KUMPULAN (interview yg sudah dijadwal) — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agIuApi = null;

function _iuSelectableRows() {
    if (!_agIuApi) return [];
    return _agIuApi.getSelectedRows().filter(r => r.iv_id && r.iv_status !== 'completed');
}
function schedBulkUpdate() {
    const rows = _iuSelectableRows();
    document.getElementById('schedBulkCount').textContent = rows.length;
    document.getElementById('schedBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function schedBulkClear() {
    if (_agIuApi) _agIuApi.deselectAll();
    schedBulkUpdate();
}

window._invBulkProvider_iu = function() {
    return _iuSelectableRows().map(r => ({
        id:          String(r.app_id),
        name:        r.name || '',
        email:       r.email || '',
        job:         r.job_title || '',
        company:     r.job_company || '',
        scheduledAt: r.scheduled_at_sub || '',
        location:    r.location_full || '',
    }));
};

let _iubPickedResult = null;
function iubPickResult(val) {
    _iubPickedResult = val;
    const optPass = document.getElementById('iubOptPass');
    const optFail = document.getElementById('iubOptFail');
    optPass.classList.remove('picked-pass','picked-fail');
    optFail.classList.remove('picked-pass','picked-fail');
    if (val === 'pass') optPass.classList.add('picked-pass');
    else                optFail.classList.add('picked-fail');
    optPass.querySelector('input').checked = (val === 'pass');
    optFail.querySelector('input').checked = (val === 'fail');
}

function openIVUserHasilKumpulan() {
    const rows = _iuSelectableRows();
    if (rows.length === 0) return;

    const namesEl = document.getElementById('iubHasilNames');
    const idsEl   = document.getElementById('iubHasilIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();

        namesEl.insertAdjacentHTML('beforeend',
            `<span class="iub-chip" title="${job}"><span class="iub-chip-av" style="background:linear-gradient(135deg,#1D4ED8,#3B82F6);">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="interview_ids[]" value="${r.iv_id}">`);
    });

    document.getElementById('iubHasilCount').textContent     = rows.length;
    document.getElementById('iubHasilCountText').textContent = rows.length;

    _iubPickedResult = null;
    document.getElementById('iubOptPass').classList.remove('picked-pass','picked-fail');
    document.getElementById('iubOptFail').classList.remove('picked-pass','picked-fail');
    document.querySelectorAll('#iubHasilForm input[name="recommendation"]').forEach(r => r.checked = false);
    const sc = document.querySelector('#iubHasilForm input[name="total_score"]'); if (sc) sc.value = '';
    const nt = document.querySelector('#iubHasilForm textarea[name="notes"]');     if (nt) nt.value = '';

    const bd = document.getElementById('iubHasilOverlay');
    const pn = document.getElementById('iubHasilPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
}
function closeIVUserHasilKumpulan() {
    const bd = document.getElementById('iubHasilOverlay');
    const pn = document.getElementById('iubHasilPanel');
    if (!bd || !pn) return;
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

document.getElementById('iubHasilForm')?.addEventListener('submit', function(e) {
    if (!_iubPickedResult) {
        e.preventDefault();
        alert('Pilih rekomendasi: Lulus atau Tidak Lulus.');
        return;
    }
});
</script>

{{-- ═══ AG GRID INIT — Tabel jadwal Interview User ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        const co = r.company_code ? `<span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;letter-spacing:.5px;margin-left:6px;">${esc(r.company_code)}</span>` : '';
        const phoneLine = r.phone ? `<div style="font-size:10.5px;color:#94A3B8;"><i class="bi bi-telephone me-1"></i>${esc(r.phone)}</div>` : '';
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#1D4ED8,#3B82F6);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.job_title)}${co}</div>${phoneLine}</div></div>`;
    };
    const scheduleRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const locationRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const invitationRenderer = (params) => {
        const r = params.data;
        if (r.invitation_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.invitation_sent_at)}</div>${r.invitation_sent_to ? `<div class="t">${esc(r.invitation_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const statusRenderer = (params) => {
        const s = params.value || 'scheduled';
        const sc = {'scheduled':['#1D4ED8','#DBEAFE'],'completed':['#059669','#D1FAE5'],'cancelled':['#DC2626','#FEE2E2']};
        const c = sc[s] || sc['scheduled'];
        const label = s.charAt(0).toUpperCase() + s.slice(1);
        return `<span class="hp-result"><span class="b" style="background:${c[1]};color:${c[0]};">${label}</span></span>`;
    };
    const actionRenderer = (params) => {
        const r = params.data;
        const isCompleted = r.iv_status === 'completed';
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const safeAddr    = escAttr(r.company_addr).replace(/'/g, "\\'");
        const safeLoc     = escAttr(r.location_full || ('Kantor ' + r.job_company)).replace(/'/g, "\\'");
        const waBtn = `<button class="btn btn-sm fw-bold" style="background:#25D366;color:#fff;border:none;border-radius:8px;font-size:11px;padding:4px 9px;cursor:pointer;" title="Kirim undangan via WhatsApp" onclick="openWAPreview('${safeName}','${safeJob}','${esc(r.scheduled_wa_fmt)}','${safeLoc}','${safeCompany}','${safeAddr}','${r.wa_phone}')"><i class="bi bi-whatsapp"></i></button>`;
        if (isCompleted) {
            return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">${waBtn}<span style="font-size:11px;color:#94A3B8;">Selesai</span></div>`;
        }
        if (!r.iv_id) return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;">${waBtn}</div>`;
        const invIc    = r.invitation_sent_at ? 'envelope-arrow-up' : 'envelope';
        const invLb    = r.invitation_sent_at ? 'Resend' : 'Email';
        const invStyle = r.invitation_sent_at
            ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
            : 'background:#E0F2FE;color:#0369A1;border:1.5px solid #7DD3FC;';
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm fw-bold" style="${invStyle}border-radius:8px;font-size:11px;padding:4px 10px;cursor:pointer;" onclick="openInviteEmailSingle_iu(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.scheduled_at_sub}','${safeLoc}')"><i class="bi bi-${invIc}"></i> ${invLb}</button>
            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border:none;border-radius:8px;font-size:11px;padding:4px 10px;cursor:pointer;" onclick="openIVHasil(${r.iv_id},'user')"><i class="bi bi-check2"></i> Hasil</button>
            ${waBtn}
            <form method="POST" action="${escAttr(r.cancel_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Batalkan jadwal Interview User untuk ${safeName}?\\n\\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                <input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-sm" title="Batalkan jadwal" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:4px 8px;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
            </form>
        </div>`;
    };

    const columnDefs = [
        {
            headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.iv_id && p.data.iv_status !== 'completed',
            width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '',
            sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true,
            cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' },
        },
        { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.4, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.job_title} ${p.data.phone||''}` },
        { headerName: 'Jadwal', field: 'scheduled_fmt', minWidth: 150, cellRenderer: scheduleRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.scheduled_at_iso) - new Date(nB.data.scheduled_at_iso) },
        { headerName: 'Lokasi', field: 'location', minWidth: 140, cellRenderer: locationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Email Undangan', field: 'invitation_sent_at', minWidth: 160, cellRenderer: invitationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Status', field: 'iv_status', minWidth: 110, cellRenderer: statusRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 280, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs,
        rowData: window._iuGridData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple',
        suppressRowClickSelection: true,
        animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 68, headerHeight: 42, floatingFiltersHeight: 38,
        getRowId: p => 'iu-' + p.data.app_id,
        onSelectionChanged: () => schedBulkUpdate(),
        onGridReady: (params) => { _agIuApi = params.api; params.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:50px;text-align:center;color:#94A3B8;font-size:13px;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 9h18" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada jadwal interview user</div></div>',
    };

    function go() {
        const div = document.getElementById('agIuGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection