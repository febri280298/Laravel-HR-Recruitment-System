@extends('layouts.app')
@section('title','Pemanggilan Kontrak')
@section('page-title','Non-Staff — Tahap 6: Pemanggilan Kontrak')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $coCells = function($code) use ($companyColors) {
        $coCol = $companyColors[$code] ?? ['#64748B','#F1F5F9'];
        return [$code, $coCol[0], $coCol[1]];
    };

    // Table 1: Ready to Offer
    $readyOfferData = $readyToOffer->map(function($app) use ($coCells) {
        [$code, $fg, $bg] = $coCells($app->job?->company?->code);
        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'email'        => $app->user->email ?? '',
            'job_title'    => $app->job?->title ?? '-',
            'dept_name'    => $app->job?->department?->name ?? '-',
            'salary_min'   => $app->job?->salary_min ?? 0,
            'salary_max'   => $app->job?->salary_max ?? 0,
            'company_code' => $code,
            'company_fg'   => $fg,
            'company_bg'   => $bg,
        ];
    })->values();

    // Table 2: Pending Response
    $pendingRespData = $pendingResponse->map(function($app) use ($coCells) {
        $h = $app->hiring;
        [$code, $fg, $bg] = $coCells($app->job?->company?->code);
        return [
            'app_id'             => $app->id,
            'hiring_id'          => $h?->id,
            'name'               => $app->user->name,
            'initial'            => mb_substr($app->user->name, 0, 1),
            'email'              => $app->user->email ?? '',
            'job_title'          => $app->job?->title ?? '-',
            'job_company'        => $app->job?->company?->name ?? '',
            'company_code'       => $code,
            'company_fg'         => $fg,
            'company_bg'         => $bg,
            'offered_salary'     => $h?->offered_salary,
            'offered_salary_fmt' => $h?->offered_salary ? 'Rp '.number_format($h->offered_salary, 0, ',', '.') : '-',
            'offering_expires'   => $h?->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('d M Y') : '-',
            'offering_exp_sub'   => $h?->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('Y-m-d 23:59:59') : '',
            'start_date'         => $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('d M Y') : '-',
            'email_sent'         => (bool) $h?->email_sent,
            'invitation_sent_at' => $h?->invitation_sent_at ? \Carbon\Carbon::parse($h->invitation_sent_at)->format('d M Y H:i') : null,
            'invitation_sent_to' => $h?->invitation_sent_to,
            'letter_url'         => route('hrd.nonstaff.offering.letter', $app->id),
            'response_url'       => $h ? route('hrd.nonstaff.offering.response', $h->id) : '',
            'app_url'            => url('/applicant/applications/'.$app->id),
        ];
    })->values();

    // Table 3: Ready for Contract
    $readyContractData = $readyForContract->map(function($app) use ($coCells) {
        $h = $app->hiring;
        [$code, $fg, $bg] = $coCells($app->job?->company?->code);
        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'email'        => $app->user->email ?? '',
            'position'     => $h?->position ?? $app->job?->title ?? '-',
            'dept_name'    => $app->job?->department?->name ?? '-',
            'company_code' => $code,
            'company_fg'   => $fg,
            'company_bg'   => $bg,
            'phone'        => $app->user->profile?->phone ?? '',
        ];
    })->values();

    // Table 4: Hired (history)
    $hiredData = $history->map(function($app) use ($coCells) {
        $h = $app->hiring;
        [$code, $fg, $bg] = $coCells($app->job?->company?->code);
        return [
            'app_id'         => $app->id,
            'hiring_id'      => $h?->id,
            'name'           => $app->user->name,
            'initial'        => mb_substr($app->user->name, 0, 1),
            'email'          => $app->user->email ?? '',
            'nik'            => $app->user->nik ?? '',
            'position'       => $h?->position ?? $app->job?->title ?? '-',
            'company_code'   => $code,
            'company_fg'     => $fg,
            'company_bg'     => $bg,
            'job_company'    => $app->job?->company?->name ?? '',
            'company_addr'   => $app->job?->company?->address ?? ($app->job?->location ?? ''),
            'start_date'     => $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('d M Y') : '-',
            'start_date_sub' => $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('Y-m-d 09:00:00') : '',
            'salary'         => $h?->salary,
            'salary_fmt'     => $h?->salary ? 'Rp '.number_format($h->salary, 0, ',', '.') : '-',
            'welcome_sent_at'=> $h?->welcome_email_sent_at ? \Carbon\Carbon::parse($h->welcome_email_sent_at)->format('d M Y H:i') : null,
            'welcome_sent_to'=> $h?->welcome_email_sent_to,
        ];
    })->values();

    // Table 5: Withdrawn (failed)
    $withdrawnData = $failed->map(function($app) use ($coCells) {
        $withdrawLog = $app->statusLogs->where('to_status','withdrawn')->first();
        [$code, $fg, $bg] = $coCells($app->job?->company?->code);
        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'nik'          => $app->user->nik ?? '',
            'job_title'    => $app->job?->title ?? '-',
            'company_code' => $code,
            'company_fg'   => $fg,
            'company_bg'   => $bg,
            'reason'       => \Str::limit($withdrawLog?->notes ?? '-', 70),
            'updated_at'   => $app->updated_at->format('d M Y'),
            'updated_iso'  => $app->updated_at->toIso8601String(),
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 5; @endphp
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')

@include('hrd.nonstaff._company-filter')

@if(session('success'))
<div class="alert mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;border:none;border-radius:10px;padding:11px 16px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;border:none;border-radius:10px;padding:11px 16px;">
    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
</div>
@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<style>
.kb-bulk-bar { display:none; align-items:center; justify-content:space-between; gap:10px; padding:10px 16px; }
.kb-bulk-bar.amber  { background:linear-gradient(135deg,#FFFBEB,#FEF3C7); border-bottom:1.5px solid #FDE68A; }
.kb-bulk-bar.purple { background:linear-gradient(135deg,#F5F3FF,#EDE9FE); border-bottom:1.5px solid #DDD6FE; }
.kb-bulk-pill { color:#fff; font-size:11px; font-weight:800; padding:3px 11px; border-radius:20px; }
.kb-bulk-btn { border:none; cursor:pointer; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; gap:6px; color:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08); }
.kb-bulk-btn:hover { transform:translateY(-1px); }
.kb-bulk-btn.amber  { background:linear-gradient(135deg,#92400E,#D97706); }
.kb-bulk-btn.purple { background:linear-gradient(135deg,#581C87,#9333EA); }
.kb-cb { width:16px; height:16px; cursor:pointer; }
.kb-cb.amber  { accent-color:#D97706; }
.kb-cb.purple { accent-color:#9333EA; }

.kb-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.kb-overlay.show { display:block; opacity:1; }
.kb-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(640px,96vw); max-height:92vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.kb-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.kb-header { padding:18px 22px 16px; position:relative; overflow:hidden; }
.kb-header::before { content:''; position:absolute; top:-25px; right:-25px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.08); }
.kb-body { padding:18px 22px; overflow-y:auto; flex:1; }
.kb-footer { padding:14px 22px 20px; display:flex; gap:10px; border-top:1px solid #F1F5F9; }
.kb-input { width:100%; padding:10px 12px; border-radius:11px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; box-sizing:border-box; font-family:inherit; }
.kb-input:focus { border-color:#D97706; box-shadow:0 0 0 3px rgba(217,119,6,.12); }
.kb-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:6px; }
.kb-name-list { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; max-height:160px; overflow-y:auto; margin-bottom:14px; }
.kb-chip { display:inline-flex; align-items:center; gap:7px; padding:5px 11px; background:#fff; border:1.5px solid #E2E8F0; border-radius:20px; font-size:12px; font-weight:600; color:#1E293B; }
.kb-chip-av { width:20px; height:20px; border-radius:50%; background:linear-gradient(135deg,#92400E,#D97706); color:#fff; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; }
.kb-chip-job { font-size:10px; color:#94A3B8; }
.kb-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px; }
.kb-mode-row { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-bottom:12px; }
.kb-mode { cursor:pointer; padding:11px 10px; border-radius:11px; border:2px solid #E5E7EB; background:#FAFAFA; text-align:center; transition:all .15s; user-select:none; }
.kb-mode:hover { border-color:#D97706; }
.kb-mode.active { border-color:#D97706; background:#FFFBEB; }
</style>

{{-- ══ 1. SIAP DITAWARI ══════════════════════════════════ --}}
<div class="card mb-4" style="border:2px solid #FDE68A;">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#FFFBEB;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#D97706;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-envelope-paper-fill text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#78350F;">Siap Ditawari</div>
                <div style="font-size:11px;color:#D97706;">Lulus MCU — belum dikirim tawaran</div>
            </div>
        </div>
        <span style="background:#D97706;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyToOffer->count() }} kandidat</span>
    </div>

    {{-- ══ BULK BAR — Tawaran Kumpulan ══ --}}
    <div id="readyBulkBar" class="kb-bulk-bar amber">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="kb-bulk-pill" style="background:#92400E;"><span id="readyBulkCount">0</span> dipilih</span>
            <button type="button" onclick="readyBulkClear()" style="background:transparent;border:none;color:#78350F;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
        </div>
        <button type="button" class="kb-bulk-btn amber" onclick="openOfferingBulk()">
            <i class="bi bi-envelope-paper-fill"></i> Buat Tawaran Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agReadyOfferGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._readyOfferData = @json($readyOfferData);</script>
    </div>

@if(false)
        <table>
            <tbody>
            @foreach($readyToOffer as $app)
            <tr style="border-bottom:1px solid #FEF3C7;">
                <td style="padding:12px 12px;">
                    <input type="checkbox" class="kb-cb amber ready-cb" value="{{ $app->id }}"
                           data-display-name="{{ $app->user->name }}"
                           data-job="{{ $app->job->title ?? '' }}"
                           data-salary-min="{{ $app->job->salary_min ?? 0 }}"
                           data-salary-max="{{ $app->job->salary_max ?? 0 }}"
                           onclick="readyBulkUpdate()">
                </td>
                <td style="padding:12px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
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
                <td style="padding:12px 16px;text-align:center;">
                    <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;"
                        onclick="openOffering({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}','{{ $app->job->salary_min??0 }}','{{ $app->job->salary_max??0 }}')">
                        <i class="bi bi-envelope-paper me-1"></i>Kirim Tawaran
                    </button>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
@endif {{-- close ready-offer legacy --}}
</div>

{{-- ══ 2. MENUNGGU RESPON ════════════════════════════════ --}}
@php
    $prTotal    = $pendingResponse->count();
    $prSent     = $pendingResponse->filter(fn($a) => $a->hiring?->email_sent)->count();
    $prNotSent  = $prTotal - $prSent;
@endphp
<div class="card mb-4" style="border:2px solid #BFDBFE;">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#EFF6FF;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#2563EB;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-hourglass-split text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#1E3A8A;">Menunggu Respon</div>
                <div style="font-size:11px;color:#2563EB;">Tawaran sudah dikirim — tunggu jawaban kandidat</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if($prSent > 0)
            <span title="Email sudah terkirim ke kandidat" style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;border:1px solid #6EE7B7;white-space:nowrap;">
                <i class="bi bi-envelope-check-fill me-1"></i>{{ $prSent }} terkirim
            </span>
            @endif
            @if($prNotSent > 0)
            <span title="Belum dikirim email — harap segera kirim" style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;border:1px solid #FDE68A;white-space:nowrap;">
                <i class="bi bi-envelope-exclamation-fill me-1"></i>{{ $prNotSent }} belum
            </span>
            @endif
            <span style="background:#2563EB;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;white-space:nowrap;">{{ $prTotal }} total</span>
        </div>
    </div>

    {{-- ══ BULK BAR — Email Offering Kumpulan ══ --}}
    <div id="prBulkBar" class="kb-bulk-bar purple">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="kb-bulk-pill" style="background:#581C87;"><span id="prBulkCount">0</span> dipilih</span>
            <button type="button" onclick="prBulkClear()" style="background:transparent;border:none;color:#581C87;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
        </div>
        <button type="button" class="kb-bulk-btn purple" onclick="openInviteEmailBulk_of()">
            <i class="bi bi-envelope-paper-fill"></i> Kirim Email Offering Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agPendingRespGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._pendingRespData = @json($pendingRespData);</script>
    </div>

@if(false)
        <table>
            <tbody>
            @foreach($pendingResponse as $app)
            @php
                $h = $app->hiring;
                $olData = [
                    'hiring_id'         => $h?->id,
                    'send_url'          => $h ? route('hrd.nonstaff.offering.send-email', $h) : '',
                    'letter_url'        => route('hrd.nonstaff.offering.letter', $app),
                    'applicant_name'    => $app->user->name,
                    'applicant_email'   => $app->user->email,
                    'position'          => $h?->position ?? ($app->job?->title),
                    'company_name'      => $app->job?->company?->name ?? 'Perusahaan',
                    'company_email'     => $app->job?->company?->email ?? '-',
                    'company_hrd_name'  => $app->job?->company?->hrd_name ?? 'HRD',
                    'company_hrd_title' => $app->job?->company?->hrd_title ?? 'Human Resources Department',
                    'salary'            => $h?->offered_salary,
                    'offering_date'     => $h?->offering_date ? \Carbon\Carbon::parse($h->offering_date)->locale('id')->isoFormat('D MMMM Y') : '-',
                    'offering_expires'  => $h?->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->locale('id')->isoFormat('D MMMM Y') : '-',
                    'expires_short'     => $h?->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('d M Y') : '-',
                    'offering_notes'    => $h?->offering_notes,
                    'email_sent'        => (bool)($h?->email_sent),
                    'sent_to'           => $h?->invitation_sent_to,
                    'sent_at'           => $h?->invitation_sent_at ? \Carbon\Carbon::parse($h->invitation_sent_at)->format('d M Y H:i') : null,
                ];
            @endphp
            <tr style="border-bottom:1px solid #DBEAFE;{{ $h?->email_sent ? 'background:#F0FDF4;' : '' }}">
                <td style="padding:12px 12px;">
                    @if($h)
                    <input type="checkbox" class="kb-cb purple sched-cb" value="{{ $h->id }}"
                           data-app-id="{{ $app->id }}"
                           data-display-name="{{ $app->user->name }}"
                           data-email="{{ $app->user->email ?? '' }}"
                           data-job="{{ $app->job->title ?? '' }}"
                           data-company="{{ $app->job->company->name ?? '' }}"
                           data-deadline="{{ $h->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('Y-m-d 23:59:59') : '' }}"
                           data-link="{{ url('/applicant/applications/'.$app->id) }}"
                           onclick="prBulkUpdate()">
                    @endif
                </td>
                <td style="padding:12px 16px;border-left:{{ $h?->email_sent ? '3px solid #10B981' : '3px solid transparent' }};">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1E3A8A,#2563EB);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        <div>
                            <div style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding:12px 16px;">
                    <div style="font-size:13px;font-weight:600;color:#374151;">{{ $app->job->title ?? '-' }}</div>
                    @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
                </td>
                <td style="padding:12px 16px;font-size:12.5px;font-weight:700;color:#059669;">
                    {{ $h?->offered_salary ? 'Rp '.number_format($h->offered_salary,0,',','.') : '-' }}
                </td>
                <td style="padding:12px 16px;font-size:12px;color:#64748B;">
                    {{ $h?->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('d M Y') : '-' }}
                </td>
                <td style="padding:12px 16px;font-size:12px;color:#64748B;">
                    {{ $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('d M Y') : '-' }}
                </td>
                {{-- Status Email --}}
                <td style="padding:12px 16px;" data-search="{{ $h?->email_sent ? 'terkirim sent '.($h?->invitation_sent_to ?? '') : 'belum dikirim pending' }}">
                    @if($h?->email_sent)
                        <div style="display:inline-flex;align-items:center;gap:5px;background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;border:1px solid #6EE7B7;white-space:nowrap;">
                            <i class="bi bi-check-circle-fill" style="font-size:11px;"></i>
                            Email Terkirim
                        </div>
                        @if($h?->invitation_sent_at)
                        <div style="font-size:10.5px;color:#059669;margin-top:4px;display:flex;align-items:center;gap:4px;">
                            <i class="bi bi-clock-history" style="font-size:10px;"></i>
                            {{ \Carbon\Carbon::parse($h->invitation_sent_at)->locale('id')->isoFormat('D MMM YYYY · HH:mm') }}
                        </div>
                        @endif
                        @if($h?->invitation_sent_to && $h->invitation_sent_to !== $app->user->email)
                        <div style="font-size:10.5px;color:#64748B;margin-top:2px;" title="{{ $h->invitation_sent_to }}">
                            <i class="bi bi-envelope-at" style="font-size:10px;"></i>
                            {{ Str::limit($h->invitation_sent_to, 24) }}
                        </div>
                        @endif
                    @else
                        <div style="display:inline-flex;align-items:center;gap:5px;background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;border:1px solid #FDE68A;white-space:nowrap;">
                            <i class="bi bi-envelope-exclamation-fill" style="font-size:11px;"></i>
                            Belum Dikirim
                        </div>
                        <div style="font-size:10.5px;color:#D97706;margin-top:4px;font-weight:600;">
                            Klik "Kirim Email" →
                        </div>
                    @endif
                </td>
                <td style="padding:12px 16px;text-align:center;">
                    <div class="d-flex gap-1 justify-content-center flex-wrap">
                        <a href="{{ route('hrd.nonstaff.offering.letter', $app) }}" target="_blank"
                            class="btn btn-sm" title="Download PDF offering letter"
                            style="background:#DBEAFE;color:#1D4ED8;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;text-decoration:none;">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                        @if($h)
                        <button type="button" class="btn btn-sm fw-bold" title="{{ $h?->email_sent ? 'Kirim ulang email ke kandidat' : 'Kirim email offering ke kandidat' }}"
                            style="background:{{ $h?->email_sent ? '#F8FAFC' : '#F5F3FF' }};color:{{ $h?->email_sent ? '#64748B' : '#7C3AED' }};border:1.5px solid {{ $h?->email_sent ? '#E2E8F0' : '#DDD6FE' }};border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;"
                            onclick="openInviteEmailSingle_of({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($h->position ?? $app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}', '{{ $h->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('Y-m-d 23:59:59') : '' }}', '{{ url('/applicant/applications/'.$app->id) }}')">
                            <i class="bi bi-envelope{{ $h->email_sent ? '-arrow-up' : '-fill' }} me-1"></i>
                            {{ $h->email_sent ? 'Kirim Ulang' : 'Kirim Email' }}
                        </button>
                        @endif
                        <form method="POST" action="{{ route('hrd.nonstaff.offering.response', $h) }}" class="d-inline"
                              onsubmit="return confirm('Konfirmasi: kandidat {{ addslashes($app->user->name) }} MENERIMA tawaran?');">
                            @csrf
                            <input type="hidden" name="response" value="accepted">
                            <button type="submit" class="btn btn-sm fw-bold" title="Kandidat menerima"
                                style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 10px;">
                                <i class="bi bi-check2"></i> Terima
                            </button>
                        </form>
                        <form method="POST" action="{{ route('hrd.nonstaff.offering.response', $h) }}" class="d-inline"
                              onsubmit="return confirm('Konfirmasi: kandidat {{ addslashes($app->user->name) }} MENOLAK tawaran?\n\nKandidat akan keluar dari pipeline.');">
                            @csrf
                            <input type="hidden" name="response" value="rejected">
                            <button type="submit" class="btn btn-sm" title="Kandidat menolak"
                                style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 9px;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
@endif {{-- close pending-response legacy --}}
</div>

{{-- ══ 3. SIAP TERBIT KONTRAK ════════════════════════════ --}}
<div class="card mb-4" style="border:2px solid #FECACA;">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#FEF2F2;padding:12px 16px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:30px;height:30px;border-radius:8px;background:#DC2626;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-file-earmark-check-fill text-white" style="font-size:13px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#7F1D1D;">Siap Terbit Kontrak</div>
                <div style="font-size:11px;color:#DC2626;">Kandidat sudah menerima tawaran</div>
            </div>
        </div>
        <span style="background:#DC2626;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyForContract->count() }} kandidat</span>
    </div>
    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agReadyContractGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._readyContractData = @json($readyContractData);</script>
    </div>

@if(false)
        <table>
            <tbody>
            @foreach($readyForContract as $app)
            @php $h = $app->hiring; @endphp
            <tr style="border-bottom:1px solid #FEE2E2;">
                <td style="padding:12px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#B91C1C,#DC2626);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        <div>
                            <div style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding:12px 16px;">
                    <div style="font-size:13px;font-weight:600;color:#374151;">{{ $h?->position ?? $app->job->title ?? '-' }}</div>
                    <div style="font-size:11px;color:#94A3B8;">{{ $app->job->department->name ?? '-' }}</div>
                </td>
                <td style="padding:12px 16px;">
                    @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
                </td>
                <td style="padding:12px 16px;font-size:12px;color:#64748B;">
                    @if($app->user->profile?->phone)
                        <i class="bi bi-phone me-1"></i>{{ $app->user->profile->phone }}
                    @else — @endif
                </td>
                <td style="padding:12px 16px;text-align:center;">
                    <a href="#kontrak-{{ $app->id }}" class="btn btn-sm fw-bold" style="background:#DC2626;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
                        <i class="bi bi-file-earmark-plus"></i>Terbitkan Kontrak
                    </a>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
@endif {{-- close ready-contract legacy --}}
</div>

{{-- ══ SLIDE-IN PANELS: TERBITKAN KONTRAK (pure CSS, tanpa JS) ══ --}}
@push('styles')
<style>
/* Panel wrapper */
.ktr-slide {
    position: fixed; inset: 0; z-index: 9990;
    visibility: hidden; pointer-events: none;
    transition: visibility 0s linear .35s;
}
.ktr-slide:target {
    visibility: visible; pointer-events: auto;
    transition-delay: 0s;
}
/* Backdrop */
.ktr-slide .ktr-bd {
    position: absolute; inset: 0;
    background: rgba(8,12,30,.55);
    -webkit-backdrop-filter: blur(4px);
    backdrop-filter: blur(4px);
    opacity: 0;
    transition: opacity .3s;
    display: block;
}
.ktr-slide:target .ktr-bd { opacity: 1 }
/* Inner panel slide from right */
.ktr-slide .ktr-inner {
    position: absolute; top: 0; right: 0; bottom: 0;
    width: min(560px, 100vw);
    background: #fff;
    box-shadow: -20px 0 60px rgba(0,0,0,.3);
    transform: translateX(100%);
    transition: transform .38s cubic-bezier(.22,1,.36,1);
    display: flex; flex-direction: column;
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
}
.ktr-slide:target .ktr-inner { transform: translateX(0) }
/* Header */
.ktr-hdr {
    background: linear-gradient(135deg,#7F1D1D,#B91C1C,#DC2626);
    color:#fff; padding:22px 26px; position:relative; overflow:hidden;
    flex-shrink:0;
}
.ktr-hdr::before {
    content:''; position:absolute; top:-30px; right:-30px;
    width:130px; height:130px; border-radius:50%;
    background:rgba(255,255,255,.08);
}
.ktr-hdr-inner { position:relative; z-index:1; display:flex; align-items:flex-start; justify-content:space-between; gap:10px }
.ktr-tag {
    font-size:9.5px; font-weight:800; text-transform:uppercase; letter-spacing:1.5px;
    color:rgba(255,255,255,.65); margin-bottom:5px;
}
.ktr-title { font-size:18px; font-weight:800; margin:0; line-height:1.25 }
.ktr-sub { font-size:12.5px; color:rgba(255,255,255,.7); margin-top:5px }
.ktr-close {
    width:32px; height:32px; border-radius:50%;
    background:rgba(255,255,255,.18); color:#fff;
    display:flex; align-items:center; justify-content:center;
    text-decoration:none; font-size:16px; flex-shrink:0;
    transition:background .2s, transform .25s;
}
.ktr-close:hover { background:rgba(255,255,255,.3); color:#fff; transform:rotate(90deg) }
/* Body scrollable */
.ktr-body { padding:18px 24px 6px; flex:1; overflow-y:auto }
/* Chip kandidat */
.ktr-chip {
    display:flex; align-items:center; gap:11px;
    padding:11px 14px; border-radius:12px;
    border:1.5px solid #FECACA; background:#FFF5F5;
    margin-bottom:14px;
}
.ktr-chip-av {
    width:42px; height:42px; border-radius:50%;
    background:linear-gradient(135deg,#7F1D1D,#DC2626);
    color:#fff; display:flex; align-items:center; justify-content:center;
    font-weight:700; font-size:15px; flex-shrink:0;
}
.ktr-chip-nm { font-size:14px; font-weight:700; color:#1E293B }
.ktr-chip-role { font-size:11.5px; color:#DC2626; font-weight:600; margin-top:1px }
.ktr-chip-badge {
    margin-left:auto;
    background:#D1FAE5; color:#065F46;
    font-size:10px; font-weight:800;
    padding:4px 10px; border-radius:20px;
    flex-shrink:0; white-space:nowrap;
}
/* Summary offering */
.ktr-summary {
    background:linear-gradient(135deg,#F0FDF4,#ECFDF5);
    border:1.5px solid #86EFAC; border-radius:12px;
    padding:12px 14px; margin-bottom:14px;
}
.ktr-summary-title {
    font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:.8px;
    color:#065F46; margin-bottom:8px;
    display:flex; align-items:center; gap:6px;
}
.ktr-summary table { width:100%; font-size:12px; border-collapse:collapse }
.ktr-summary td { padding:3px 0 }
.ktr-summary .l { color:#059669; font-weight:600; width:115px }
.ktr-summary .c { color:#64748B; width:10px }
.ktr-summary .v { color:#064E3B; font-weight:700; padding-left:6px }
/* Section title */
.ktr-section-title {
    font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:.8px;
    color:#7F1D1D; margin-bottom:8px;
    display:flex; align-items:center; gap:6px;
}
/* Labels + inputs (reuse nsm look) */
.ktr-label {
    font-size:11.5px; font-weight:700; color:#475569;
    margin-bottom:5px; display:block;
}
.ktr-input, .ktr-textarea {
    width:100%; padding:10px 13px;
    border:1.5px solid #E2E8F0; border-radius:11px;
    font-size:13px; font-family:inherit; color:#1E293B;
    background:#FAFAFA; outline:none;
    transition:border-color .15s, box-shadow .15s, background .15s;
}
.ktr-input:focus, .ktr-textarea:focus {
    border-color:#DC2626; background:#fff;
    box-shadow:0 0 0 3px rgba(220,38,38,.12);
}
.ktr-input[readonly] { background:#F1F5F9; cursor:not-allowed; color:#475569 }
.ktr-textarea { resize:vertical; min-height:70px }
.ktr-hint {
    font-size:10.5px; color:#94A3B8; margin-top:4px;
    display:flex; align-items:center; gap:4px;
}
.ktr-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:13px; margin-bottom:14px }
/* Footer */
.ktr-footer {
    padding:14px 24px 22px; display:flex; gap:9px;
    border-top:1px solid #F1F5F9; flex-shrink:0;
    background:#fff;
}
.ktr-btn-cancel, .ktr-btn-submit {
    padding:11px 0; border-radius:11px; font-size:13.5px;
    font-weight:700; cursor:pointer; font-family:inherit;
    text-align:center; text-decoration:none;
    display:flex; align-items:center; justify-content:center; gap:7px;
}
.ktr-btn-cancel {
    flex:1; border:1.5px solid #E2E8F0; background:#fff; color:#64748B;
    transition:background .18s, border-color .18s;
}
.ktr-btn-cancel:hover { background:#F8FAFC; border-color:#CBD5E1; color:#475569 }
.ktr-btn-submit {
    flex:2; border:none; color:#fff;
    background:linear-gradient(135deg,#B91C1C,#DC2626);
    box-shadow:0 4px 16px rgba(185,28,28,.4);
    transition:filter .18s, transform .1s;
}
.ktr-btn-submit:hover { filter:brightness(1.08) }
.ktr-btn-submit:active { transform:translateY(1px) }
@media (max-width:600px) {
    .ktr-grid-2 { grid-template-columns:1fr }
}
</style>
@endpush

@foreach($readyForContract as $app)
@php $h = $app->hiring; @endphp
<div class="ktr-slide" id="kontrak-{{ $app->id }}" role="dialog" aria-labelledby="ktr-title-{{ $app->id }}">
    <a href="#_" class="ktr-bd" aria-label="Tutup panel kontrak" tabindex="-1"></a>
    <div class="ktr-inner">
        <div class="ktr-hdr">
            <div class="ktr-hdr-inner">
                <div>
                    <div class="ktr-tag">Non-Staff · Tahap 7 · Final</div>
                    <h4 class="ktr-title" id="ktr-title-{{ $app->id }}">🎉 Terbitkan Surat Kontrak</h4>
                    <div class="ktr-sub">Kandidat resmi diterima bekerja</div>
                </div>
                <a href="#_" class="ktr-close" aria-label="Tutup">✕</a>
            </div>
        </div>

        <form method="POST" action="{{ route('hrd.nonstaff.contract.issue') }}"
              onsubmit="return confirm('Terbitkan surat kontrak untuk {{ addslashes($app->user->name) }}?\n\nKandidat akan resmi diterima sebagai pegawai.');">
            @csrf
            <input type="hidden" name="application_id" value="{{ $app->id }}">

            <div class="ktr-body">
                {{-- Chip kandidat --}}
                <div class="ktr-chip">
                    <div class="ktr-chip-av">{{ substr($app->user->name, 0, 1) }}</div>
                    <div style="min-width:0;">
                        <div class="ktr-chip-nm">{{ $app->user->name }}</div>
                        <div class="ktr-chip-role">{{ $h?->position ?? $app->job?->title ?? '-' }}</div>
                    </div>
                    <div class="ktr-chip-badge">✅ Tawaran Diterima</div>
                </div>

                {{-- Summary offering yang disetujui --}}
                <div class="ktr-summary">
                    <div class="ktr-summary-title"><i class="bi bi-check-circle-fill"></i> Data Offering Disetujui Kandidat</div>
                    <table>
                        <tr>
                            <td class="l">Disetujui pada</td><td class="c">:</td>
                            <td class="v">{{ $h?->updated_at ? \Carbon\Carbon::parse($h->updated_at)->locale('id')->isoFormat('D MMM Y, HH:mm') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="l">Tgl Offering</td><td class="c">:</td>
                            <td class="v">{{ $h?->offering_date ? \Carbon\Carbon::parse($h->offering_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="l">Gaji Offering</td><td class="c">:</td>
                            <td class="v" style="color:#059669;">{{ $h?->offered_salary ? 'Rp '.number_format($h->offered_salary,0,',','.') : '-' }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Section detail kontrak --}}
                <div class="ktr-section-title"><i class="bi bi-pencil-square"></i> Detail Kontrak (auto-isi dari offering)</div>

                <div style="margin-bottom:12px;">
                    <label class="ktr-label">Posisi <span style="color:#EF4444">*</span></label>
                    <input type="text" name="position" class="ktr-input" required readonly
                           value="{{ $h?->position ?? $app->job?->title ?? '' }}"
                           title="Diambil dari offering yang disetujui">
                </div>

                <div class="ktr-grid-2">
                    <div>
                        <label class="ktr-label">Tanggal Mulai Kerja <span style="color:#EF4444">*</span></label>
                        <input type="date" name="start_date" class="ktr-input" required
                               value="{{ $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('Y-m-d') : '' }}">
                        @if($h?->start_date)
                        <div class="ktr-hint"><i class="bi bi-info-circle"></i> Dari offering: {{ \Carbon\Carbon::parse($h->start_date)->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
                        @endif
                    </div>
                    <div>
                        <label class="ktr-label">Gaji (Rp) <span style="color:#EF4444">*</span></label>
                        <input type="number" name="salary" class="ktr-input" required min="0"
                               value="{{ $h?->offered_salary ?? $h?->salary ?? '' }}">
                        <div class="ktr-hint"><i class="bi bi-info-circle"></i> Nilai gaji dari offering</div>
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="ktr-label">Catatan Kontrak</label>
                    <textarea name="notes" class="ktr-textarea" rows="2" placeholder="Benefit, catatan khusus...">{{ $h?->offering_notes }}</textarea>
                </div>
            </div>

            <div class="ktr-footer">
                <a href="#_" class="ktr-btn-cancel">Batal</a>
                <button type="submit" class="ktr-btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Terbitkan Kontrak & Terima
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach

{{-- ══ MODAL: BULK OFFERING ══ --}}
<div id="kbOfferOverlay" class="kb-overlay" onclick="closeOfferingBulk()"></div>
<div id="kbOfferPanel" class="kb-panel">
    <div class="kb-header" style="background:linear-gradient(135deg,#78350F,#D97706,#F59E0B);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Non-Staff · Tahap 7 · Bulk</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">📨 Buat Tawaran Kumpulan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Tawaran kerja untuk <strong id="kbOfferCount">0</strong> kandidat</div>
            </div>
            <button onclick="closeOfferingBulk()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.offering.bulk-issue') }}" id="kbOfferForm">
        @csrf
        <div id="kbOfferIds"></div>
        <div class="kb-body">
            <label class="kb-label">Daftar Kandidat (<span id="kbOfferCountText">0</span>)</label>
            <div id="kbOfferNames" class="kb-name-list"></div>

            <label class="kb-label">Mode Gaji *</label>
            <div class="kb-mode-row">
                <label class="kb-mode active" data-mode="fixed" onclick="kbPickSalaryMode('fixed')">
                    <div style="font-size:18px;margin-bottom:3px;">💰</div>
                    <div style="font-size:12px;font-weight:800;color:#92400E;">Sama Semua</div>
                    <div style="font-size:10px;color:#94A3B8;">Set 1 nilai fixed</div>
                </label>
                <label class="kb-mode" data-mode="job_min" onclick="kbPickSalaryMode('job_min')">
                    <div style="font-size:18px;margin-bottom:3px;">📊</div>
                    <div style="font-size:12px;font-weight:800;color:#92400E;">Min. Posisi</div>
                    <div style="font-size:10px;color:#94A3B8;">Ikuti salary_min</div>
                </label>
                <label class="kb-mode" data-mode="job_max" onclick="kbPickSalaryMode('job_max')">
                    <div style="font-size:18px;margin-bottom:3px;">📈</div>
                    <div style="font-size:12px;font-weight:800;color:#92400E;">Max. Posisi</div>
                    <div style="font-size:10px;color:#94A3B8;">Ikuti salary_max</div>
                </label>
            </div>
            <input type="hidden" name="salary_mode" id="kbSalaryMode" value="fixed">

            <div id="kbFixedSalaryWrap">
                <label class="kb-label">Gaji Ditawarkan (Rp) *</label>
                <input type="number" name="offered_salary" id="kbOfferedSalary" class="kb-input" required min="0" step="1000" placeholder="5000000" style="margin-bottom:12px;">
            </div>

            <div class="kb-grid-2">
                <div>
                    <label class="kb-label">Tanggal Mulai Kerja *</label>
                    <input type="date" name="start_date" class="kb-input" required min="{{ now()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="kb-label">Tawaran Berlaku Sampai *</label>
                    <input type="date" name="offering_expires" class="kb-input" required min="{{ now()->addDay()->format('Y-m-d') }}">
                </div>
            </div>

            <label class="kb-label">Catatan / Benefit (untuk semua)</label>
            <textarea name="offering_notes" rows="2" class="kb-input" style="resize:vertical;" placeholder="Tunjangan, benefit, masa probation..."></textarea>

            <div style="margin-top:10px;padding:10px 13px;background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;font-size:11.5px;color:#78350F;">
                💡 <strong>Tip:</strong> Setelah tawaran dibuat, kandidat akan masuk ke "Menunggu Respon". Lalu kirim email offering letter (single atau kumpulan).
            </div>
        </div>
        <div class="kb-footer">
            <button type="button" class="kb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closeOfferingBulk()">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(217,119,6,.35);">
                <i class="bi bi-envelope-paper-fill"></i> Buat Tawaran ke Semua
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: KIRIM EMAIL OFFERING (single + bulk) ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'of',
    'stageKey'  => 'offering_invite',
    'stageName' => 'Offering Letter',
    'eventKey'  => 'ns_offering_sent',
])

{{-- ══ MODAL: WELCOME EMAIL (kandidat hired) — single + bulk ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'hw',
    'stageKey'  => 'hired_welcome',
    'stageName' => 'Welcome On Board',
    'eventKey'  => 'ns_contract_issued',
])

{{-- ══ HISTORY & REKAP KONTRAK ══ --}}
<div class="mt-4" x-data="{ tabK: 'hired' }">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Offering & Kontrak
    </div>

    {{-- Tab Headers --}}
    <div style="display:flex;gap:0;border-bottom:2px solid #E2E8F0;margin-bottom:0;">
        <button
            @click="tabK='hired'"
            :style="tabK==='hired'
                ? 'border-bottom:2.5px solid #059669;color:#059669;background:#F0FDF4;'
                : 'color:#64748B;background:#F8FAFC;'"
            style="padding:10px 20px;border:none;border-radius:10px 10px 0 0;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;transition:all .15s;">
            <i class="bi bi-check-circle-fill"></i>
            Lolos (Diterima)
            <span style="background:#D1FAE5;color:#059669;font-size:11px;font-weight:700;padding:1px 8px;border-radius:20px;">
                {{ $history->count() }}
            </span>
        </button>
        <button
            @click="tabK='withdrawn'"
            :style="tabK==='withdrawn'
                ? 'border-bottom:2.5px solid #DC2626;color:#DC2626;background:#FEF2F2;'
                : 'color:#64748B;background:#F8FAFC;'"
            style="padding:10px 20px;border:none;border-radius:10px 10px 0 0;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;transition:all .15s;">
            <i class="bi bi-x-circle-fill"></i>
            Tidak Lolos / Batal
            <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:1px 8px;border-radius:20px;">
                {{ $failed->count() }}
            </span>
        </button>
    </div>

    {{-- TAB: Lolos (Diterima) --}}
    <div x-show="tabK==='hired'" class="card" style="border-radius:0 12px 12px 12px;border-top:none;">

        {{-- ══ BULK BAR — Welcome Email Kumpulan ══ --}}
        <div id="hiredBulkBar" class="kb-bulk-bar" style="display:none;background:linear-gradient(135deg,#D1FAE5,#A7F3D0);border-bottom:1.5px solid #6EE7B7;align-items:center;justify-content:space-between;padding:10px 16px;">
            <div style="display:flex;align-items:center;gap:8px;">
                <span class="kb-bulk-pill" style="background:#047857;"><span id="hiredBulkCount">0</span> dipilih</span>
                <button type="button" onclick="hiredBulkClear()" style="background:transparent;border:none;color:#065F46;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
            </div>
            <button type="button" class="kb-bulk-btn" style="background:linear-gradient(135deg,#047857,#10B981);color:#fff;box-shadow:0 2px 8px rgba(5,150,105,.3);" onclick="openInviteEmailBulk_hw()">
                <i class="bi bi-emoji-heart-eyes-fill"></i> Kirim Welcome Email Kumpulan
            </button>
        </div>

        <div class="card-body" style="padding:14px 18px 18px;">
            <div id="agHiredGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
            <script>window._hiredData = @json($hiredData);</script>
        </div>

@if(false)
            <table>
                <tbody>
                @foreach($history as $app)
                @php
                    $h = $app->hiring;
                    $welcomeSentAt = $h?->welcome_email_sent_at;
                    $welcomeSentTo = $h?->welcome_email_sent_to;
                @endphp
                <tr>
                    <td style="padding:12px 12px;">
                        @if($h)
                        <input type="checkbox" class="kb-cb hired-cb sched-cb" value="{{ $app->id }}"
                               style="accent-color:#059669;"
                               data-app-id="{{ $app->id }}"
                               data-display-name="{{ $app->user->name }}"
                               data-email="{{ $app->user->email ?? '' }}"
                               data-job="{{ $h->position ?? $app->job->title ?? '' }}"
                               data-company="{{ $app->job->company->name ?? '' }}"
                               data-scheduled-at="{{ $h->start_date ? \Carbon\Carbon::parse($h->start_date)->format('Y-m-d 09:00:00') : '' }}"
                               data-location="{{ $app->job->company->address ?? ($app->job->location ?? '') }}"
                               onclick="hiredBulkUpdate()">
                        @endif
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#059669,#10B981);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                            <div>
                                <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email ?? $app->user->nik }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:12.5px;">{{ $h?->position ?? $app->job->title ?? '-' }}</td>
                    <td>
                        @if($app->job->company ?? null)
                            <span style="background:#F1F5F9;color:#374151;font-size:11px;font-weight:700;padding:2px 8px;border-radius:8px;">{{ $app->job->company->code }}</span>
                        @else -
                        @endif
                    </td>
                    <td style="font-size:12.5px;color:#064E3B;font-weight:600;">
                        {{ $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('d M Y') : '-' }}
                    </td>
                    <td style="font-size:12.5px;color:#059669;font-weight:600;">
                        {{ $h?->salary ? 'Rp '.number_format($h->salary,0,',','.') : '-' }}
                    </td>
                    <td>
                        @if($welcomeSentAt)
                            <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">
                                <i class="bi bi-check-circle-fill"></i> Dikirim
                            </span>
                            <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($welcomeSentAt)->format('d M Y H:i') }}</div>
                            @if($welcomeSentTo)<div style="font-size:10.5px;color:#94A3B8;">{{ $welcomeSentTo }}</div>@endif
                        @else
                            <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Belum dikirim</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if($h && $app->user->email)
                        <button type="button"
                            style="background:{{ $welcomeSentAt ? '#F8FAFC' : '#D1FAE5' }};color:{{ $welcomeSentAt ? '#64748B' : '#047857' }};border:1.5px solid {{ $welcomeSentAt ? '#E2E8F0' : '#86EFAC' }};border-radius:8px;font-size:11px;font-weight:700;padding:5px 11px;cursor:pointer;"
                            onclick="openInviteEmailSingle_hw({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email) }}', '{{ addslashes($h->position ?? $app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}', '{{ $h->start_date ? \Carbon\Carbon::parse($h->start_date)->format('Y-m-d 09:00:00') : '' }}', '{{ addslashes($app->job->company->address ?? ($app->job->location ?? '')) }}')">
                            <i class="bi bi-{{ $welcomeSentAt ? 'envelope-arrow-up' : 'emoji-heart-eyes' }}"></i>
                            {{ $welcomeSentAt ? 'Resend' : 'Welcome' }}
                        </button>
                        @else
                        <span style="color:#CBD5E1;font-size:11px;">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
@endif {{-- close hired legacy --}}
    </div>

    {{-- TAB: Tidak Lolos / Batal --}}
    <div x-show="tabK==='withdrawn'" class="card" style="border-radius:0 12px 12px 12px;border-top:none;">
        <div style="padding:12px 16px;background:#FEF2F2;border-radius:0 12px 0 0;border-bottom:1px solid #FECACA;">
            <div style="font-size:12px;font-weight:700;color:#DC2626;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-exclamation-circle-fill"></i>
                Kandidat yang tidak lolos / batal setelah offering — {{ $failed->count() }} orang
            </div>
        </div>
        <div class="card-body" style="padding:14px 18px 18px;">
            <div id="agWithdrawnGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
            <script>window._withdrawnData = @json($withdrawnData);</script>
        </div>

@if(false)
            <table>
                <tbody>
                @foreach($failed as $app)
                @php
                    $withdrawLog = $app->statusLogs->where('to_status','withdrawn')->first();
                @endphp
                <tr style="background:#FFFBFB;">
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#EF4444,#DC2626);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                            <div>
                                <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $app->user->nik }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:12.5px;">{{ $app->job->title ?? '-' }}</td>
                    <td>
                        @if($app->job->company ?? null)
                            <span style="background:#F1F5F9;color:#374151;font-size:11px;font-weight:700;padding:2px 8px;border-radius:8px;">{{ $app->job->company->code }}</span>
                        @else -
                        @endif
                    </td>
                    <td style="font-size:12px;color:#64748B;max-width:200px;">{{ Str::limit($withdrawLog?->notes ?? '-', 70) }}</td>
                    <td style="font-size:11.5px;color:#94A3B8;">{{ $app->updated_at->format('d M Y') }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
@endif {{-- close withdrawn legacy --}}
    </div>
</div>

@once
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-grid.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-theme-quartz.css">
<style>
/* ═══ AG Grid — Soft theme untuk 7-contract (sama dgn _history-panel) ═══ */
.hp-grid.ag-theme-quartz{
    --ag-font-family:'Inter','Plus Jakarta Sans',system-ui,sans-serif;
    --ag-font-size:13px;
    --ag-grid-size:6px;
    --ag-border-radius:8px;
    --ag-borders:solid 1px;
    --ag-border-color:transparent;
    --ag-row-border-width:1px;
    --ag-row-border-color:#F1F5F9;
    --ag-header-background-color:#FAFBFC;
    --ag-header-foreground-color:#64748B;
    --ag-header-cell-hover-background-color:#F1F5F9;
    --ag-header-column-separator-display:none;
    --ag-header-column-resize-handle-display:none;
    --ag-header-height:42px;
    --ag-background-color:#fff;
    --ag-odd-row-background-color:#fff;
    --ag-row-hover-color:#F8FAFC;
    --ag-selected-row-background-color:#EFF6FF;
    --ag-row-height:58px;
    --ag-cell-horizontal-padding:14px;
    --ag-input-border-color:#E2E8F0;
    --ag-input-focus-border-color:#93C5FD;
    --ag-input-focus-box-shadow:0 0 0 3px rgba(147,197,253,.18);
    --ag-checkbox-checked-color:#2563EB;
    --ag-checkbox-unchecked-color:#CBD5E1;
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
.hp-grid .ag-row-selected,
.hp-grid .ag-row-selected.ag-row-hover{background-color:#EFF6FF !important;}
.hp-grid .ag-row-hover{background-color:#F8FAFC !important;}
.hp-grid .ag-cell{display:flex !important;align-items:center;border-right:none;}
.hp-grid .ag-cell-focus,
.hp-grid .ag-cell-focus:focus{border:none !important;outline:none;}
.hp-grid .ag-checkbox-input-wrapper{border-radius:5px;border:1.5px solid #CBD5E1;box-shadow:none;width:17px;height:17px;}
.hp-grid .ag-checkbox-input-wrapper.ag-checked{background:#2563EB;border-color:#2563EB;}
.hp-grid .ag-pinned-left-header,
.hp-grid .ag-pinned-left-cols-container{border-right:1px solid #F1F5F9;}
.hp-grid .ag-paging-panel{border-top:1px solid #E2E8F0;color:#64748B;font-size:12px;padding:8px 14px;}

/* Shared cell renderer styles */
.hp-cand{display:flex;align-items:center;gap:10px;width:100%;}
.hp-cand .av{width:34px;height:34px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff;box-shadow:0 1px 2px rgba(15,23,42,.06);}
.hp-cand .meta{line-height:1.3;min-width:0;flex:1;}
.hp-cand .nm{font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.hp-cand .em{font-size:11px;color:#94A3B8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.hp-co .b{font-size:10.5px;font-weight:800;padding:3px 10px;border-radius:20px;letter-spacing:.5px;white-space:nowrap;display:inline-block;}
.hp-text{font-size:12px;color:#374151;}
.hp-muted{font-size:11.5px;color:#94A3B8;font-variant-numeric:tabular-nums;}
.hp-email{display:flex;flex-direction:column;justify-content:center;gap:2px;line-height:1.3;}
.hp-email .b{font-size:11px;font-weight:700;padding:3px 10px;border-radius:6px;display:inline-block;width:fit-content;}
.hp-email .b.sent{background:#D1FAE5;color:#065F46;}
.hp-email .b.unsent{background:#FEF3C7;color:#92400E;}
.hp-email .t{font-size:10.5px;color:#94A3B8;}
.hp-result .b{font-size:11px;font-weight:700;padding:4px 11px;border-radius:20px;display:inline-block;white-space:nowrap;}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/dist/ag-grid-community.min.js"></script>
@endpush

@push('scripts')
<script>
if (typeof Alpine === 'undefined') {
    const s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js';
    s.defer = true;
    document.head.appendChild(s);
}
</script>
@endpush
@endonce

{{-- Modal Offering/Kontrak dihandle oleh shared NSM (_modals.blade.php) --}}
{{-- Modal Kirim Email Offering pakai _email-invite-modal partial (lihat di atas) --}}

@push('scripts')
<script>
// ══════════════════════════════════════════════════════════════
// BULK 1 — Buat Tawaran Kumpulan — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agReadyOfferApi = null;
function readyBulkUpdate() {
    const rows = _agReadyOfferApi ? _agReadyOfferApi.getSelectedRows() : [];
    document.getElementById('readyBulkCount').textContent = rows.length;
    document.getElementById('readyBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyBulkClear() {
    if (_agReadyOfferApi) _agReadyOfferApi.deselectAll();
    readyBulkUpdate();
}

function kbPickSalaryMode(mode) {
    document.querySelectorAll('#kbOfferPanel .kb-mode').forEach(m => {
        m.classList.toggle('active', m.dataset.mode === mode);
    });
    document.getElementById('kbSalaryMode').value = mode;
    // Sembunyikan input fixed kalau pilih mode ikut posisi
    const wrap = document.getElementById('kbFixedSalaryWrap');
    const inp  = document.getElementById('kbOfferedSalary');
    if (mode === 'fixed') {
        wrap.style.display = 'block';
        inp.required = true;
    } else {
        wrap.style.display = 'none';
        inp.required = false;
        // Set value sehingga validasi server tidak gagal
        if (!inp.value) inp.value = 1;
    }
}

function openOfferingBulk() {
    const rows = _agReadyOfferApi ? _agReadyOfferApi.getSelectedRows() : [];
    if (rows.length === 0) return;

    const namesEl = document.getElementById('kbOfferNames');
    const idsEl   = document.getElementById('kbOfferIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const sMin = parseFloat(r.salary_min || 0);
        const sMax = parseFloat(r.salary_max || 0);
        const initial = name.charAt(0).toUpperCase();
        const range = (sMin || sMax) ? ` (${sMin?fmtRpShort(sMin):''}${sMax?'–'+fmtRpShort(sMax):''})` : '';
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="kb-chip" title="${job}${range}"><span class="kb-chip-av">${initial}</span>${name}<span class="kb-chip-job">${job}</span></span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${r.app_id}">`);
    });

    document.getElementById('kbOfferCount').textContent     = rows.length;
    document.getElementById('kbOfferCountText').textContent = rows.length;

    // Reset form
    kbPickSalaryMode('fixed');
    document.getElementById('kbOfferedSalary').value = '';

    const bd = document.getElementById('kbOfferOverlay');
    const pn = document.getElementById('kbOfferPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
    if (window.fpRebind) setTimeout(() => window.fpRebind(pn), 50);
}
function closeOfferingBulk() {
    const bd = document.getElementById('kbOfferOverlay');
    const pn = document.getElementById('kbOfferPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

function fmtRpShort(n) {
    if (n >= 1000000) return (n/1000000).toFixed(1).replace(/\.0$/,'') + 'jt';
    if (n >= 1000) return (n/1000).toFixed(0) + 'rb';
    return n.toString();
}

// ══════════════════════════════════════════════════════════════
// BULK 2 — Email Offering Kumpulan — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agPendingRespApi = null;
function _pendingRespSelectableRows() {
    if (!_agPendingRespApi) return [];
    return _agPendingRespApi.getSelectedRows().filter(r => r.hiring_id);
}
function prBulkUpdate() {
    const rows = _pendingRespSelectableRows();
    document.getElementById('prBulkCount').textContent = rows.length;
    document.getElementById('prBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function prBulkClear() {
    if (_agPendingRespApi) _agPendingRespApi.deselectAll();
    prBulkUpdate();
}
window._invBulkProvider_of = function() {
    return _pendingRespSelectableRows().map(r => ({
        id:       String(r.app_id),
        name:     r.name || '',
        email:    r.email || '',
        job:      r.job_title || '',
        company:  r.job_company || '',
        deadline: r.offering_exp_sub || '',
        link:     r.app_url || '',
    }));
};

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeOfferingBulk();
});

// ══════════════════════════════════════════════════════════════
// BULK 3 — Welcome Email Kumpulan — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agHiredApi = null;
function _hiredSelectableRows() {
    if (!_agHiredApi) return [];
    return _agHiredApi.getSelectedRows().filter(r => r.hiring_id && r.email);
}
function hiredBulkUpdate() {
    const rows = _hiredSelectableRows();
    document.getElementById('hiredBulkCount').textContent = rows.length;
    document.getElementById('hiredBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function hiredBulkClear() {
    if (_agHiredApi) _agHiredApi.deselectAll();
    hiredBulkUpdate();
}
window._invBulkProvider_hw = function() {
    return _hiredSelectableRows().map(r => ({
        id:          String(r.app_id),
        name:        r.name || '',
        email:       r.email || '',
        job:         r.position || '',
        company:     r.job_company || '',
        scheduledAt: r.start_date_sub || '',
        location:    r.company_addr || '',
    }));
};
</script>

{{-- ═══ AG GRID INIT — 5 tabel di flow Kontrak ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── Common renderers ──
    const candidateRenderer = (gradient) => (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,${gradient});">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email || r.nik || '')}</div></div></div>`;
    };
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '';
        return `<span class="hp-co"><span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};">${esc(r.company_code)}</span></span>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        const dept = r.dept_name ? `<div style="font-size:11px;color:#94A3B8;">${esc(r.dept_name)}</div>` : '';
        return `<div style="line-height:1.4;"><div style="font-size:13px;color:#374151;">${esc(params.value)}</div>${dept}</div>`;
    };
    const textRenderer = (params) => `<span class="hp-text">${esc(params.value || '-')}</span>`;
    const mutedRenderer = (params) => `<span class="hp-muted">${esc(params.value || '-')}</span>`;
    const moneyRenderer = (color) => (params) => `<span style="font-size:12.5px;font-weight:700;color:${color};">${esc(params.value || '-')}</span>`;

    const invitationRenderer = (params) => {
        const r = params.data;
        if (r.invitation_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.invitation_sent_at)}</div>${r.invitation_sent_to ? `<div class="t">${esc(r.invitation_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const welcomeRenderer = (params) => {
        const r = params.data;
        if (r.welcome_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.welcome_sent_at)}</div>${r.welcome_sent_to ? `<div class="t">${esc(r.welcome_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const emailStatusRenderer = (params) => {
        const r = params.data;
        if (r.email_sent) {
            const sub = r.invitation_sent_at ? `<div style="font-size:10.5px;color:#059669;margin-top:3px;">${esc(r.invitation_sent_at)}</div>` : '';
            return `<div><span class="b" style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;display:inline-block;">✓ Email Terkirim</span>${sub}</div>`;
        }
        return `<span class="b" style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;display:inline-block;">Belum Dikirim</span>`;
    };

    // ── TABLE 1 actions ──
    const readyOfferActionRenderer = (params) => {
        const r = params.data;
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        return `<button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;white-space:nowrap;" onclick="openOffering(${r.app_id},'${safeName}','${safeJob}','${r.salary_min}','${r.salary_max}')"><i class="bi bi-envelope-paper me-1"></i>Kirim Tawaran</button>`;
    };

    const readyOfferCols = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding:'0', display:'flex', alignItems:'center', justifyContent:'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 230, flex: 1.3, cellRenderer: candidateRenderer('#92400E,#D97706'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 170, cellRenderer: readyOfferActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── TABLE 2 actions ──
    const pendingRespActionRenderer = (params) => {
        const r = params.data;
        if (!r.hiring_id) return '';
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const invIc    = r.email_sent ? 'envelope-arrow-up' : 'envelope-fill';
        const invLb    = r.email_sent ? 'Kirim Ulang' : 'Kirim Email';
        const invStyle = r.email_sent
            ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
            : 'background:#F5F3FF;color:#7C3AED;border:1.5px solid #DDD6FE;';
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <a href="${escAttr(r.letter_url)}" target="_blank" class="btn btn-sm" title="Download PDF" style="background:#DBEAFE;color:#1D4ED8;border:none;border-radius:8px;font-size:11px;padding:5px 10px;text-decoration:none;"><i class="bi bi-file-earmark-pdf"></i></a>
            <button class="btn btn-sm fw-bold" style="${invStyle}border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;white-space:nowrap;" onclick="openInviteEmailSingle_of(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.offering_exp_sub}','${escAttr(r.app_url)}')"><i class="bi bi-${invIc} me-1"></i>${invLb}</button>
            <form method="POST" action="${escAttr(r.response_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Konfirmasi: kandidat ${safeName} MENERIMA tawaran?');">
                <input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="response" value="accepted">
                <button type="submit" class="btn btn-sm fw-bold" title="Menerima" style="background:#059669;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;"><i class="bi bi-check2"></i> Terima</button>
            </form>
            <form method="POST" action="${escAttr(r.response_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Konfirmasi: kandidat ${safeName} MENOLAK tawaran?\\n\\nKandidat akan keluar dari pipeline.');">
                <input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="response" value="rejected">
                <button type="submit" class="btn btn-sm" title="Menolak" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:5px 9px;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
            </form>
        </div>`;
    };

    const pendingRespCols = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.hiring_id, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding:'0', display:'flex', alignItems:'center', justifyContent:'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.2, cellRenderer: candidateRenderer('#1E3A8A,#2563EB'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200} },
        { headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Gaji Ditawarkan', field: 'offered_salary_fmt', minWidth: 150, cellRenderer: moneyRenderer('#059669'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> (nA.data.offered_salary||0) - (nB.data.offered_salary||0) },
        { headerName: 'Exp Tawaran', field: 'offering_expires', minWidth: 120, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Mulai Kerja', field: 'start_date', minWidth: 120, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Status Email', field: 'email_sent', minWidth: 150, cellRenderer: emailStatusRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 280, cellRenderer: pendingRespActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── TABLE 3 actions ──
    const contactRenderer = (params) => {
        const r = params.data;
        if (!r.phone) return '<span style="color:#94A3B8;">—</span>';
        return `<span style="font-size:12px;color:#64748B;"><i class="bi bi-phone me-1"></i>${esc(r.phone)}</span>`;
    };
    const readyContractActionRenderer = (params) => {
        const r = params.data;
        return `<a href="#kontrak-${r.app_id}" class="btn btn-sm fw-bold" style="background:#DC2626;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;text-decoration:none;display:inline-flex;align-items:center;gap:4px;"><i class="bi bi-file-earmark-plus"></i>Terbitkan Kontrak</a>`;
    };

    const readyContractCols = [
        { headerName: 'Kandidat', field: 'name', minWidth: 230, flex: 1.3, cellRenderer: candidateRenderer('#B91C1C,#DC2626'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'position', minWidth: 180, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Kontak', field: 'phone', minWidth: 140, cellRenderer: contactRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 180, cellRenderer: readyContractActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── TABLE 4 actions ──
    const hiredActionRenderer = (params) => {
        const r = params.data;
        if (!r.hiring_id || !r.email) return '<span style="color:#CBD5E1;font-size:11px;">—</span>';
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.position).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const safeAddr    = escAttr(r.company_addr).replace(/'/g, "\\'");
        const ic = r.welcome_sent_at ? 'envelope-arrow-up' : 'emoji-heart-eyes';
        const lb = r.welcome_sent_at ? 'Resend' : 'Welcome';
        const style = r.welcome_sent_at
            ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
            : 'background:#D1FAE5;color:#047857;border:1.5px solid #86EFAC;';
        return `<button class="btn btn-sm fw-bold" style="${style}border-radius:8px;font-size:11px;padding:5px 11px;cursor:pointer;" onclick="openInviteEmailSingle_hw(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.start_date_sub}','${safeAddr}')"><i class="bi bi-${ic}"></i> ${lb}</button>`;
    };

    const hiredCols = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.hiring_id && !!p.data.email, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding:'0', display:'flex', alignItems:'center', justifyContent:'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.2, cellRenderer: candidateRenderer('#059669,#10B981'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200} },
        { headerName: 'Posisi', field: 'position', minWidth: 160, flex: 1, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Tanggal Mulai', field: 'start_date', minWidth: 130, cellRenderer: moneyRenderer('#064E3B'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Gaji', field: 'salary_fmt', minWidth: 130, cellRenderer: moneyRenderer('#059669'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> (nA.data.salary||0) - (nB.data.salary||0) },
        { headerName: 'Welcome Email', field: 'welcome_sent_at', minWidth: 160, cellRenderer: welcomeRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 130, cellRenderer: hiredActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── TABLE 5 ──
    const withdrawnCols = [
        { headerName: 'Kandidat', field: 'name', minWidth: 230, flex: 1.3, cellRenderer: candidateRenderer('#EF4444,#DC2626'), filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.nik}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Alasan', field: 'reason', minWidth: 220, flex: 1.5, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200} },
        { headerName: 'Tanggal', field: 'updated_at', minWidth: 110, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.updated_iso) - new Date(nB.data.updated_iso) },
    ];

    const defaultColDef = { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true };
    const commonOpts = {
        defaultColDef,
        suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
    };
    const noRows = (label) => `<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>${label}</div></div>`;

    function init(id, opts) {
        const div = document.getElementById(id);
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }

    function go() {
        init('agReadyOfferGrid', Object.assign({}, commonOpts, {
            columnDefs: readyOfferCols, rowData: window._readyOfferData || [],
            rowSelection: 'multiple',
            getRowId: p => 'ro-' + p.data.app_id,
            onSelectionChanged: () => readyBulkUpdate(),
            onGridReady: (p) => { _agReadyOfferApi = p.api; p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: noRows('Tidak ada kandidat siap ditawari'),
        }));
        init('agPendingRespGrid', Object.assign({}, commonOpts, {
            columnDefs: pendingRespCols, rowData: window._pendingRespData || [],
            rowSelection: 'multiple',
            getRowId: p => 'pr-' + p.data.app_id,
            onSelectionChanged: () => prBulkUpdate(),
            onGridReady: (p) => { _agPendingRespApi = p.api; p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: noRows('Tidak ada offering menunggu respon'),
        }));
        init('agReadyContractGrid', Object.assign({}, commonOpts, {
            columnDefs: readyContractCols, rowData: window._readyContractData || [],
            getRowId: p => 'rc-' + p.data.app_id,
            onGridReady: (p) => { p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: noRows('Tidak ada kandidat siap kontrak'),
        }));
        init('agHiredGrid', Object.assign({}, commonOpts, {
            columnDefs: hiredCols, rowData: window._hiredData || [],
            rowSelection: 'multiple',
            getRowId: p => 'hd-' + p.data.app_id,
            onSelectionChanged: () => hiredBulkUpdate(),
            onGridReady: (p) => { _agHiredApi = p.api; p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: noRows('Belum ada kandidat yang hired'),
        }));
        init('agWithdrawnGrid', Object.assign({}, commonOpts, {
            columnDefs: withdrawnCols, rowData: window._withdrawnData || [],
            getRowId: p => 'wd-' + p.data.app_id,
            onGridReady: (p) => { p.api.sizeColumnsToFit(); },
            overlayNoRowsTemplate: noRows('Tidak ada kandidat withdrawn'),
        }));
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection
