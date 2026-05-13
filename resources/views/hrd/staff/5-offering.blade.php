@extends('layouts.app')
@section('title','Offering Letter Staff')
@section('page-title','Staff — Tahap 5: Offering Letter')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $olReadyData = $ready->map(function($app) use ($companyColors) {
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
            'company_name'  => $app->job?->company?->name ?? '',
            'company_code'  => $coCode,
            'company_fg'    => $coCol[0],
            'company_bg'    => $coCol[1],
            'salary_min'    => $app->job?->salary_min ?? 0,
            'salary_max'    => $app->job?->salary_max ?? 0,
            'applied_date'  => $app->created_at->format('d M Y'),
            'applied_iso'   => $app->created_at->toIso8601String(),
        ];
    })->values();
@endphp

@section('content')
@php $currentStep=4; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._skip')
<script>window._reviewData = @json($reviewData);</script>
@include('hrd.nonstaff._company-filter')

@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;font-size:13px;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;font-size:13px;"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

{{-- ═══ SIAP OFFERING — table + bulk issue ═══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:12px 16px;">
        <div><i class="bi bi-envelope-paper-fill me-2" style="color:#9333EA;"></i><span style="font-weight:600;font-size:14px;">Siap Offering Letter</span></div>
        <span style="background:#F3E8FF;color:#9333EA;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $ready->count() }} Kandidat</span>
    </div>

    {{-- Bulk bar siap offering --}}
    <div id="readyOlBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#FAF5FF,#F3E8FF);border-bottom:1.5px solid #DDD6FE;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#9333EA;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="readyOlCount">0</span> dipilih</span>
            <button type="button" onclick="readyOlClear()" style="background:transparent;border:none;color:#581C87;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <button type="button" onclick="openBulkIssueOl()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#581C87,#9333EA);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(147,51,234,.3);">
            <i class="bi bi-envelope-paper-fill"></i> Terbitkan Offering Kumpulan
        </button>
    </div>

    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agOlReadyGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._olReadyData = @json($olReadyData);</script>
    </div>
</div>

@if(false)
    <table>
        <tbody>
        @foreach($ready as $app)
        <tr style="border-bottom:1px solid #F1F5F9;">
            <td style="padding:11px 12px;">
                <input type="checkbox" class="ready-ol-cb" value="{{ $app->id }}"
                    data-display-name="{{ $app->user->name }}" data-job="{{ $app->job->title ?? '-' }}"
                    data-email="{{ $app->user->email ?? '' }}" data-company="{{ $app->job->company->name ?? '' }}"
                    data-salary-min="{{ $app->job->salary_min ?? 0 }}" data-salary-max="{{ $app->job->salary_max ?? 0 }}"
                    onclick="readyOlUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#9333EA;">
            </td>
            <td style="padding:11px 16px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    @php $photoUrl = $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null; @endphp
                    @if($photoUrl)
                    <div style="width:32px;height:32px;border-radius:50%;background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;flex-shrink:0;border:1.5px solid #E2E8F0;"></div>
                    @else
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#9333EA,#581C87);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                    @endif
                    <div>
                        <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                    </div>
                </div>
            </td>
            <td style="font-size:13px;">
                <div>{{ $app->job->title??'-' }}</div>
                @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
            </td>
            <td style="font-size:13px;color:#64748B;">{{ $app->job->department->name??'-' }}</td>
            <td style="font-size:12.5px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
            <td style="text-align:center;">
                <div class="d-flex gap-1 justify-content-center flex-wrap">
                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;" onclick="openStaffReview({{ $app->id }},'offering','Offering Letter','openOLModal')"><i class="bi bi-eye me-1"></i>Review</button>
                    <button class="btn btn-sm fw-bold" style="background:#9333EA;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;" onclick="openOLModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'') }}',{{ $app->job->salary_min??0 }},{{ $app->job->salary_max??0 }})"><i class="bi bi-envelope-paper me-1"></i>Terbitkan</button>
                    <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','offering','Offering Letter')" title="Lewati"><i class="bi bi-skip-forward"></i></button>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endif {{-- close ol-ready legacy --}}

{{-- ═══ OFFERING LETTER TERBIT (dengan search, perpage, filter, kirim email) ═══ --}}
@php
$olData = $processed->map(function($app) {
    $h = $app->hiring;
    $expired = $h && $h->offering_expires && now()->gt(\Carbon\Carbon::parse($h->offering_expires)) && $h->status === 'pending';
    return [
        'app_id'      => $app->id,
        'hiring_id'   => $h?->id,
        'name'        => $app->user->name ?? '-',
        'email'       => $app->user->email ?? '-',
        'job'         => $h?->position ?? $app->job->title ?? '-',
        'company'     => $app->job->company?->name ?? '-',
        'salary'      => $h?->offered_salary ?? 0,
        'tgl_ol'      => $h?->offering_date ? \Carbon\Carbon::parse($h->offering_date)->format('d M Y') : '-',
        'expires'     => $h?->offering_expires ? \Carbon\Carbon::parse($h->offering_expires)->format('d M Y') : '-',
        'expires_raw' => $h?->offering_expires ?? null,
        'status'      => $h?->status ?? 'pending',
        'expired'     => $expired,
        'email_sent'  => $h ? (bool)$h->email_sent : false,
        'sent_at'     => $h && $h->invitation_sent_at ? \Carbon\Carbon::parse($h->invitation_sent_at)->format('d M H:i') : null,
        'sent_to'     => $h?->invitation_sent_to ?? null,
        'letter_url'  => route('hrd.staff.offering.letter', $app->id),
        'undangan_url' => $h ? route('hrd.staff.offering.undangan', $h->id) : null,
        'update_url'   => $h ? route('hrd.staff.offering.update', $h->id) : null,
        'position'     => $h?->position ?? $app->job->title ?? '',
        'salary'       => $h?->offered_salary ?? 0,
        'tgl_ol_raw'   => $h?->offering_date ?? '',
        'expires_raw2' => $h?->offering_expires ?? '',
        'notes'        => $h?->offering_notes ?? '',
        'resp_acc_url'=> $h ? '/hrd/staff/offering/'.$h->id.'/response' : null,
        'resp_rej_url'=> $h ? '/hrd/staff/offering/'.$h->id.'/response' : null,
    ];
})->values();
@endphp
<script>
window._olData = @json($olData);
window._olNotes = {};
@foreach($processed as $app)
@if($app->hiring)
window._olNotes[{{ $app->hiring->id }}] = {!! json_encode($app->hiring->offering_notes ?? '') !!};
@endif
@endforeach
</script>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:12px 16px;">
        <div>
            <i class="bi bi-list-check me-2" style="color:#9333EA;"></i>
            <span style="font-weight:600;font-size:14px;">Offering Letter Terbit</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            {{-- Search --}}
            <div style="position:relative;">
                <i class="bi bi-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:13px;pointer-events:none;"></i>
                <input type="text" id="ol-search" oninput="renderOL()"
                    placeholder="Cari nama / posisi..."
                    style="padding:7px 12px 7px 32px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;outline:none;width:190px;transition:border .2s;"
                    onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            {{-- Per page --}}
            <select id="ol-perpage" onchange="renderOL()"
                style="padding:7px 28px 7px 10px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;outline:none;background:#fff;cursor:pointer;appearance:auto;">
                <option value="10">10 / hal</option>
                <option value="20">20 / hal</option>
                <option value="30">30 / hal</option>
            </select>
            {{-- Filter status --}}
            <select id="ol-status-filter" onchange="renderOL()"
                style="padding:7px 28px 7px 10px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;outline:none;background:#fff;cursor:pointer;appearance:auto;">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu</option>
                <option value="accepted">Diterima</option>
                <option value="rejected">Ditolak</option>
                <option value="expired">Kadaluarsa</option>
            </select>
        </div>
    </div>

    {{-- Bulk bar processed offerings --}}
    <div id="processedOlBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#ECFEFF,#CFFAFE);border-bottom:1.5px solid #A5F3FC;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#0E7490;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="processedOlCount">0</span> dipilih</span>
            <button type="button" onclick="processedOlClear()" style="background:transparent;border:none;color:#0E7490;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <button type="button" onclick="openInviteEmailBulk_ofs()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(8,145,178,.3);">
            <i class="bi bi-envelope-fill"></i> Kirim Email Kumpulan
        </button>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr style="background:#F8FAFC;">
                        <th style="padding:10px 12px;width:34px;"><input type="checkbox" id="processedOlAll" onclick="processedOlToggleAll(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;"></th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Kandidat</th>
                        <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Posisi</th>
                        <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Gaji</th>
                        <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Tgl Terbit</th>
                        <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Berlaku s/d</th>
                        <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;">Status</th>
                        <th style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.6px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ol-tbody"></tbody>
            </table>
        </div>
        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-top flex-wrap gap-2" style="background:#F8FAFC;">
            <div style="font-size:12px;color:#94A3B8;" id="ol-info">—</div>
            <div class="d-flex gap-1" id="ol-pagination"></div>
        </div>
    </div>
</div>

{{-- ═══ HISTORY OFFERING ═══ --}}
<div class="mt-2">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-clock-history"></i> Rekap Offering Letter Staff
    </div>
    @include('hrd.staff._history', [
        'stageLabel'  => 'Offering Letter',
        'stageType'   => 'offering',
        'history'     => $history,
        'historyFail' => $historyFail,
        'dateFrom'    => $dateFrom,
        'dateTo'      => $dateTo,
    ])
</div>

{{-- ═══ MODAL TERBITKAN OFFERING ═══ --}}
<div id="ol-bd" onclick="_hideStaffPanel('ol-bd','ol-panel')" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="ol-panel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(480px,94vw);background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.2);opacity:0;overflow:hidden;">
    <div style="padding:16px 22px 12px;background:linear-gradient(135deg,#581C87,#9333EA);border-radius:20px 20px 0 0;position:relative;">
        <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Terbitkan Offering Letter Staff</div>
        <h4 id="ol-title" style="font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;"></h4>
        <button onclick="_hideStaffPanel('ol-bd','ol-panel')" style="position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.offering.issue') }}">
        @csrf
        <input type="hidden" name="application_id" id="ol-app-id">
        <div style="padding:14px 22px;display:flex;flex-direction:column;gap:12px;">
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Posisi / Jabatan *</label>
                <input type="text" name="position" id="ol-pos" required style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;" onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Gaji Ditawarkan (Rp) *</label>
                <input type="number" name="offered_salary" id="ol-salary" required placeholder="cth: 8000000" style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;" onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Tgl Offering *</label>
                    <input type="date" name="offering_date" id="ol-date" required style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;">
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Berlaku Sampai *</label>
                    <input type="date" name="offering_expires" id="ol-exp" required style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;">
                </div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Catatan / Benefit</label>
                <textarea name="offering_notes" rows="3" placeholder="Fasilitas, tunjangan, asuransi..." style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;resize:none;" onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'"></textarea>
            </div>
        </div>
        <div style="padding:0 22px 18px;display:flex;gap:8px;">
            <button type="button" onclick="_hideStaffPanel('ol-bd','ol-panel')" style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#581C87,#9333EA);color:#fff;font-size:13px;font-weight:700;cursor:pointer;"><i class="bi bi-send me-1"></i>Terbitkan</button>
        </div>
    </form>
</div>

{{-- Hidden form respond --}}
<form id="respond-form" method="POST" action="" style="display:none;">@csrf<input type="hidden" name="response" id="respond-val"></form>

{{-- ═══ MODAL UPDATE OFFERING ═══ --}}
<div id="olu-bd" onclick="_hideStaffPanel('olu-bd','olu-panel')" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="olu-panel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(480px,94vw);background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.2);opacity:0;overflow:hidden;">
    <div style="padding:16px 22px 12px;background:linear-gradient(135deg,#1E3A8A,#2563EB);border-radius:20px 20px 0 0;position:relative;">
        <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Update Offering Letter</div>
        <h4 id="olu-title" style="font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;"></h4>
        <button onclick="_hideStaffPanel('olu-bd','olu-panel')" style="position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;">✕</button>
    </div>
    <form id="olu-form" method="POST" action="">
        @csrf
        <div style="padding:14px 22px;display:flex;flex-direction:column;gap:12px;">
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Posisi / Jabatan *</label>
                <input type="text" name="position" id="olu-pos" required
                    style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;"
                    onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Gaji Ditawarkan (Rp) *</label>
                <input type="number" name="offered_salary" id="olu-salary" required placeholder="cth: 8000000"
                    style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;"
                    onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Tgl Offering *</label>
                    <input type="date" name="offering_date" id="olu-date" required
                        style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;">
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Berlaku Sampai *</label>
                    <input type="date" name="offering_expires" id="olu-exp" required
                        style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;">
                </div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Catatan / Benefit</label>
                <textarea name="offering_notes" id="olu-notes" rows="3" placeholder="Fasilitas, tunjangan, asuransi..."
                    style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;resize:none;"
                    onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'"></textarea>
            </div>
            <div style="background:#FEF3C7;border:1.5px solid #FDE68A;border-radius:10px;padding:10px 14px;font-size:12px;color:#92400E;">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Jika offering sudah dikirim ke kandidat, pastikan mengirim ulang email setelah update.
            </div>
        </div>
        <div style="padding:0 22px 18px;display:flex;gap:8px;">
            <button type="button" onclick="_hideStaffPanel('olu-bd','olu-panel')"
                style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="button" id="olu-submit-btn" onclick="submitOLUpdate()"
                style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#1E3A8A,#2563EB);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function(){
    const all  = window._olData || [];
    let page   = 1;

    const statusLabel = {
        pending:  ['#FEF3C7','#92400E','⏳ Menunggu'],
        accepted: ['#D1FAE5','#065F46','✅ Diterima'],
        rejected: ['#FEE2E2','#991B1B','❌ Ditolak'],
        expired:  ['#F1F5F9','#64748B','⏰ Kadaluarsa'],
    };

    window.renderOL = function() { page = 1; draw(); };
    window.olPage   = function(p) { page = p; draw(); };

    function draw() {
        const q       = (document.getElementById('ol-search').value || '').toLowerCase();
        const perPage = parseInt(document.getElementById('ol-perpage').value) || 10;
        const stFilter= document.getElementById('ol-status-filter').value;

        const filtered = all.filter(d => {
            const st = d.expired ? 'expired' : d.status;
            if (stFilter && st !== stFilter) return false;
            return d.name.toLowerCase().includes(q) ||
                   d.job.toLowerCase().includes(q)  ||
                   d.company.toLowerCase().includes(q);
        });

        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        if (page > totalPages) page = 1;
        const slice = filtered.slice((page-1)*perPage, page*perPage);

        const tbody = document.getElementById('ol-tbody');
        if (slice.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5" style="color:#94A3B8;font-size:13px;"><div style="font-size:32px;">📭</div><div class="mt-2">Belum ada offering letter${q ? ' yang sesuai' : ''}</div></td></tr>`;
        } else {
            tbody.innerHTML = slice.map(d => {
                const stKey = d.expired ? 'expired' : d.status;
                const sl    = statusLabel[stKey] || statusLabel['pending'];
                const gaji  = 'Rp ' + new Intl.NumberFormat('id').format(d.salary);

                // Tombol aksi
                const editUrl = d.hiring_id ? '/hrd/staff/offering/'+d.hiring_id+'/edit' : null;
                const btnEdit = (editUrl && d.status === 'pending' && !d.expired) ? `
                    <a href="${editUrl}" class="btn btn-sm"
                        style="background:#EFF6FF;color:#2563EB;border-radius:7px;font-size:11px;font-weight:600;padding:4px 9px;"
                        title="Edit Offering">
                        <i class="bi bi-pencil-fill" style="font-size:10px;"></i>
                    </a>` : '';

                const btnResp = d.status === 'pending' && !d.expired ? `
                    <button class="btn btn-sm" style="background:#D1FAE5;color:#059669;border-radius:7px;font-size:11px;font-weight:600;padding:4px 8px;" onclick="respondOL('${d.resp_acc_url}','accepted')">✓ Terima</button>
                    <button class="btn btn-sm" style="background:#FEE2E2;color:#DC2626;border-radius:7px;font-size:11px;font-weight:600;padding:4px 8px;" onclick="respondOL('${d.resp_rej_url}','rejected')">✕ Tolak</button>` : '';

                const btnPDF = d.letter_url ? `
                    <a href="${d.letter_url}" target="_blank" class="btn btn-sm" style="background:#F3E8FF;color:#9333EA;border-radius:7px;font-size:11px;padding:4px 9px;" title="Download PDF OL"><i class="bi bi-file-earmark-pdf"></i></a>` : '';

                const btnEmail = d.undangan_url ? `
                    <div style="display:flex;flex-direction:column;align-items:center;gap:2px;">
                        <a href="${d.undangan_url}" class="btn btn-sm fw-bold"
                            style="background:${d.email_sent ? '#059669' : '#0D9488'};color:#fff;border-radius:7px;font-size:11px;padding:4px 10px;white-space:nowrap;"
                            title="${d.email_sent ? 'Terakhir: '+(d.sent_to||'')+' - '+(d.sent_at||'') : 'Belum ada email dikirim'}">
                            <i class="bi bi-${d.email_sent ? 'check2-circle' : 'send'} me-1"></i>${d.email_sent ? 'Kirim Ulang' : 'Kirim Email'}
                        </a>
                        ${d.email_sent && d.sent_at ? `<div style="font-size:10px;color:#059669;"><i class="bi bi-clock" style="font-size:9px;"></i> ${d.sent_at}</div>` : ''}
                    </div>` : '';

                const expiresStyle = d.expired
                    ? `style="font-size:12px;color:#DC2626;font-weight:600;"` : `style="font-size:12px;color:#64748B;"`;

                const cbCell = (d.status === 'pending' && !d.expired)
                    ? `<input type="checkbox" class="processed-ol-cb sched-cb" value="${d.app_id}"
                          data-app-id="${d.app_id}" data-display-name="${d.name}"
                          data-email="${d.email}" data-job="${d.job}"
                          data-company="${d.company}"
                          data-deadline="${d.expires_raw || ''}"
                          onclick="processedOlUpdate()" style="width:16px;height:16px;cursor:pointer;accent-color:#0E7490;">`
                    : '';

                return `<tr style="border-bottom:1px solid #F1F5F9;transition:background .1s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                    <td style="padding:11px 12px;">${cbCell}</td>
                    <td style="padding:10px 14px;">
                        <div style="font-size:13.5px;font-weight:600;color:#1E293B;">${d.name}</div>
                        <div style="font-size:11px;color:#94A3B8;">${d.email}</div>
                    </td>
                    <td style="font-size:13px;">
                        <div style="font-weight:500;">${d.job}</div>
                        <div style="font-size:11px;color:#64748B;">${d.company}</div>
                    </td>
                    <td style="font-size:13px;font-weight:700;color:#059669;">${gaji}</td>
                    <td style="font-size:12px;color:#64748B;">${d.tgl_ol}</td>
                    <td ${expiresStyle}>
                        ${d.expires}
                        ${d.expired ? '<div style="font-size:10px;color:#DC2626;font-weight:600;">⚠️ Kadaluarsa</div>' : ''}
                    </td>
                    <td><span style="background:${sl[0]};color:${sl[1]};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">${sl[2]}</span></td>
                    <td style="text-align:center;">
                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                            ${btnEdit}${btnResp}${btnPDF}${btnEmail}
                        </div>
                    </td>
                </tr>`;
            }).join('');
        }

        // Info
        const total = filtered.length;
        const f = (page-1)*perPage+1, t2 = Math.min(page*perPage, total);
        document.getElementById('ol-info').textContent = total === 0 ? 'Tidak ada data' : `Menampilkan ${f}–${t2} dari ${total} data`;

        // Pagination
        const pg = document.getElementById('ol-pagination');
        if (totalPages <= 1) { pg.innerHTML=''; return; }
        pg.innerHTML = Array.from({length: totalPages}, (_,i) => {
            const p=i+1, act=p===page;
            return `<button onclick="olPage(${p})" style="width:28px;height:28px;border-radius:8px;border:1.5px solid ${act?'#9333EA':'#E2E8F0'};background:${act?'#9333EA':'#fff'};color:${act?'#fff':'#64748B'};font-size:11px;font-weight:700;cursor:pointer;transition:all .15s;">${p}</button>`;
        }).join('');
    }

    draw();
})();

function openOLModal(appId, name, job, salMin, salMax) {
    document.getElementById('ol-app-id').value = appId;
    document.getElementById('ol-title').textContent = name + ' — ' + job;
    document.getElementById('ol-pos').value = job;
    document.getElementById('ol-salary').value = salMax || salMin || '';
    const t = new Date().toISOString().split('T')[0];
    const e = new Date(Date.now() + 7*864e5).toISOString().split('T')[0];
    document.getElementById('ol-date').value = t;
    document.getElementById('ol-exp').value = e;
    _showStaffPanel('ol-bd','ol-panel');
}

function respondOL(url, response) {
    if (!confirm(response==='accepted' ? 'Kandidat MENERIMA offering ini?' : 'Kandidat MENOLAK offering ini?')) return;
    const f = document.getElementById('respond-form');
    f.action = url;
    document.getElementById('respond-val').value = response;
    f.submit();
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
    if(e.key==='Escape'){_hideStaffPanel('ol-bd','ol-panel');_hideStaffPanel('olu-bd','olu-panel');closeStaffReview();closeStaffSkip();}
});

let _currentOLUpdateUrl = '';

function openOLUpdateFromBtn(btn) {
    const hid   = btn.dataset.hid;
    _currentOLUpdateUrl = btn.dataset.url;
    const notes = (window._olNotes && window._olNotes[hid]) ? window._olNotes[hid] : '';
    document.getElementById('olu-title').textContent = btn.dataset.name || '';
    document.getElementById('olu-pos').value         = btn.dataset.pos || '';
    document.getElementById('olu-salary').value      = btn.dataset.salary || '';
    document.getElementById('olu-date').value        = btn.dataset.tgl || '';
    document.getElementById('olu-exp').value         = btn.dataset.exp || '';
    document.getElementById('olu-notes').value       = notes;
    _showStaffPanel('olu-bd','olu-panel');
}

function submitOLUpdate() {
    if (!_currentOLUpdateUrl) { alert('URL tidak ditemukan!'); return; }
    const btn = document.getElementById('olu-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
              || document.querySelector('input[name="_token"]')?.value || '';

    const body = new URLSearchParams({
        _token:          csrf,
        position:        document.getElementById('olu-pos').value,
        offered_salary:  document.getElementById('olu-salary').value,
        offering_date:   document.getElementById('olu-date').value,
        offering_expires:document.getElementById('olu-exp').value,
        offering_notes:  document.getElementById('olu-notes').value,
    });

    fetch(_currentOLUpdateUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': csrf },
        body: body.toString()
    })
    .then(res => {
        if (res.ok || res.redirected) {
            window.location.reload();
        } else {
            return res.text().then(t => { throw new Error(t); });
        }
    })
    .catch(err => {
        console.error(err);
        alert('Gagal menyimpan. Silakan coba lagi.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';
    });
}

// ══════════════════════════════════════════════════════════════
// BULK SELECT — Siap Offering & Offering Terbit
// ══════════════════════════════════════════════════════════════
function _olBar(barId, countId, sel, headId) {
    const checked = document.querySelectorAll(sel + ':checked');
    const all     = document.querySelectorAll(sel);
    const c = document.getElementById(countId); if (c) c.textContent = checked.length;
    const b = document.getElementById(barId); if (b) b.style.display = checked.length > 0 ? 'flex' : 'none';
    const head = document.getElementById(headId);
    if (head) {
        head.checked = checked.length > 0 && checked.length === all.length;
        head.indeterminate = checked.length > 0 && checked.length < all.length;
    }
}
let _agOlReadyApi = null;
function readyOlUpdate() {
    const rows = _agOlReadyApi ? _agOlReadyApi.getSelectedRows() : [];
    const c = document.getElementById('readyOlCount'); if (c) c.textContent = rows.length;
    const b = document.getElementById('readyOlBar'); if (b) b.style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyOlClear() { if (_agOlReadyApi) _agOlReadyApi.deselectAll(); readyOlUpdate(); }
function processedOlUpdate(){ _olBar('processedOlBar','processedOlCount','.processed-ol-cb','processedOlAll'); }
function processedOlToggleAll(c){ document.querySelectorAll('.processed-ol-cb').forEach(x=>x.checked=c.checked); processedOlUpdate(); }
function processedOlClear() { document.querySelectorAll('.processed-ol-cb').forEach(x=>x.checked=false); const h=document.getElementById('processedOlAll'); if(h){h.checked=false;h.indeterminate=false;} processedOlUpdate(); }

// ══════════════════════════════════════════════════════════════
// BULK ISSUE OFFERING — populate + open modal
// ══════════════════════════════════════════════════════════════
function openBulkIssueOl() {
    const rows = _agOlReadyApi ? _agOlReadyApi.getSelectedRows() : [];
    if (rows.length === 0) return;
    const namesEl = document.getElementById('olbNames');
    const idsEl   = document.getElementById('olbIds');
    namesEl.innerHTML = ''; idsEl.innerHTML = '';

    let missingSalary = 0;
    const fmt = n => 'Rp ' + new Intl.NumberFormat('id').format(n);
    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '-';
        const sMin = parseInt(r.salary_min || 0, 10);
        const sMax = parseInt(r.salary_max || 0, 10);
        const salary = sMax > 0 ? sMax : (sMin > 0 ? sMin : 0);
        const salaryHtml = salary > 0
            ? `<span style="color:#059669;font-weight:700;">${fmt(salary)}</span>`
            : `<span style="color:#DC2626;font-weight:700;" title="Posisi belum set salary range — kandidat ini akan di-skip">⚠️ Belum set</span>`;
        if (salary <= 0) missingSalary++;
        namesEl.insertAdjacentHTML('beforeend',
            `<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;background:#fff;border:1.5px solid #E2E8F0;border-radius:10px;font-size:12.5px;">
                <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                    <span class="olb-chip-av">${name.charAt(0).toUpperCase()}</span>
                    <div style="min-width:0;">
                        <div style="font-weight:700;color:#1E293B;">${name}</div>
                        <div style="font-size:11px;color:#64748B;">${job}</div>
                    </div>
                </div>
                <div style="font-size:12px;white-space:nowrap;">${salaryHtml}</div>
            </div>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${r.app_id}">`);
    });
    document.getElementById('olbCount').textContent = rows.length;
    document.getElementById('olbSalaryHint').innerHTML = missingSalary > 0
        ? `⚠️ ${missingSalary} dari ${rows.length} kandidat akan di-skip karena posisi belum punya salary range.`
        : `Gaji diambil otomatis dari <strong>salary_max</strong> tiap posisi (fallback ke <strong>salary_min</strong>).`;

    _showStaffPanel('olbBd','olbPn');
}
</script>

{{-- ════════════════════════════════════════════════════════════════
     BULK ISSUE Modal — gaji + tanggal sama untuk banyak kandidat
════════════════════════════════════════════════════════════════ --}}
<style>
.olb-chip { display:inline-flex;align-items:center;gap:7px;padding:5px 11px;background:#fff;border:1.5px solid #E2E8F0;border-radius:20px;font-size:12px;font-weight:600;color:#1E293B; }
.olb-chip-av { width:20px;height:20px;border-radius:50%;color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#581C87,#9333EA); }
.olb-input { width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 12px;font-size:13px;outline:none;box-sizing:border-box;font-family:inherit;color:#1E293B;background:#fff;transition:border-color .2s,box-shadow .2s; }
.olb-input:focus { border-color:#9333EA;box-shadow:0 0 0 3px rgba(147,51,234,.12); }
</style>

<div id="olbBd" onclick="_hideStaffPanel('olbBd','olbPn')" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="olbPn" style="display:none;position:fixed;z-index:10010;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(560px,95vw);max-height:92vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:visible;">
    <div style="padding:18px 22px 16px;color:#fff;background:linear-gradient(135deg,#4C1D95,#7C3AED,#9333EA);position:relative;flex-shrink:0;border-radius:20px 20px 0 0;">
        <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Staff · Tahap 5 · Bulk</div>
        <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;">📄 Terbitkan Offering Letter Kumpulan</h4>
        <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Gaji per posisi · masa berlaku sama untuk <strong id="olbCount">0</strong> kandidat</div>
        <button onclick="_hideStaffPanel('olbBd','olbPn')" style="position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.offering.bulk-issue') }}">
        @csrf
        <div id="olbIds"></div>
        <div style="padding:18px 22px;overflow-y:auto;flex:1;">
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Daftar Kandidat & Gaji per Posisi</label>
            <div id="olbNames" style="display:flex;flex-direction:column;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:240px;overflow-y:auto;margin-bottom:8px;"></div>
            <div id="olbSalaryHint" style="font-size:11.5px;color:#9333EA;margin-bottom:14px;font-weight:600;"></div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                <div>
                    <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Tanggal Terbit *</label>
                    <input type="date" name="offering_date" required class="olb-input" value="{{ now()->format('Y-m-d') }}">
                </div>
                <div>
                    <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Berlaku s/d *</label>
                    <input type="date" name="offering_expires" required class="olb-input" value="{{ now()->addDays(7)->format('Y-m-d') }}">
                </div>
            </div>

            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan Tambahan</label>
            <textarea name="offering_notes" rows="2" class="olb-input" style="resize:vertical;" placeholder="Tunjangan, fasilitas khusus, dll..."></textarea>

            <div style="margin-top:10px;padding:10px 13px;background:#FAF5FF;border:1.5px solid #DDD6FE;border-radius:10px;font-size:11.5px;color:#581C87;line-height:1.5;">
                💡 <strong>Gaji per kandidat diambil otomatis dari posisi (salary_max, fallback salary_min).</strong>
                Tanggal & catatan sama untuk semua. Posisi yang belum punya salary range akan di-skip — set dulu di menu <strong>Job Positions</strong>.
                Email undangan offering bisa dikirim setelah ini dari tabel <strong>Offering Letter Terbit</strong>.
            </div>
        </div>
        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" class="olb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="_hideStaffPanel('olbBd','olbPn')">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#581C87,#9333EA);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(147,51,234,.35);">
                <i class="bi bi-envelope-paper-fill"></i> Terbitkan ke Semua Terpilih
            </button>
        </div>
    </form>
</div>
@endpush

{{-- Email modal — di luar @push agar partial-nya bisa register window functions sendiri --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'             => 'ofs',
    'stageKey'        => 'offering_invite',
    'stageName'       => 'Offering Letter Staff',
    'eventKey'        => 'st_offering_sent',
    'bulkRouteName'   => 'hrd.staff.pass-email.bulk',
    'singleUrlPrefix' => '/hrd/staff/pass-email/',
])

@push('scripts')
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        const av = r.photo
            ? `<div class="av" style="background-image:url('${escAttr(r.photo)}');background-size:cover;background-position:center;"></div>`
            : `<div class="av" style="background:linear-gradient(135deg,#9333EA,#581C87);">${esc(r.initial)}</div>`;
        return `<div class="hp-cand">${av}<div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        const badge = r.company_code ? `<span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;margin-left:6px;">${esc(r.company_code)}</span>` : '';
        return `<span style="display:inline-flex;align-items:center;gap:6px;font-size:13px;">${esc(params.value)}${badge}</span>`;
    };
    const deptRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const dateRenderer = (params) => `<span class="hp-muted">${esc(params.value)}</span>`;
    const actionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffReview(${r.app_id},'offering','Offering Letter','openOLModal')"><i class="bi bi-eye me-1"></i>Review</button>
            <button class="btn btn-sm fw-bold" style="background:#9333EA;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;" onclick="openOLModal(${r.app_id},'${safeName}','${safeJob}',${r.salary_min},${r.salary_max})"><i class="bi bi-envelope-paper me-1"></i>Terbitkan</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;" title="Lewati" onclick="openStaffSkip(${r.app_id},'${safeName}','offering','Offering Letter')"><i class="bi bi-skip-forward"></i></button>
        </div>`;
    };

    const columnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.3, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 200, flex: 1.2, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Departemen', field: 'dept_name', minWidth: 130, cellRenderer: deptRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Tgl Lamar', field: 'applied_date', minWidth: 120, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> new Date(nA.data.applied_iso) - new Date(nB.data.applied_iso) },
        { headerName: 'Aksi', minWidth: 240, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs, rowData: window._olReadyData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-ol-' + p.data.app_id,
        onSelectionChanged: () => readyOlUpdate(),
        onGridReady: (p) => { _agOlReadyApi = p.api; p.api.sizeColumnsToFit(); },
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada kandidat siap offering letter</div></div>',
    };

    function go() {
        const div = document.getElementById('agOlReadyGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection