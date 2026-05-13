@extends('layouts.app')
@section('title','Pemanggilan Kontrak Staff')
@section('page-title','Staff — Tahap 6: Pemanggilan Kontrak')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $ctReadyData = $ready->map(function($app) use ($companyColors) {
        $h = $app->hiring;
        $coCode = $app->job?->company?->code;
        $coCol = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'       => $app->id,
            'name'         => $app->user->name,
            'initial'      => mb_substr($app->user->name, 0, 1),
            'email'        => $app->user->email ?? '',
            'position'     => $h?->position ?? $app->job?->title ?? '-',
            'company_name' => $app->job?->company?->name ?? '-',
            'company_code' => $coCode,
            'company_fg'   => $coCol[0],
            'company_bg'   => $coCol[1],
            'salary'       => $h?->offered_salary ?? 0,
            'salary_fmt'   => 'Rp '.number_format($h?->offered_salary ?? 0),
        ];
    })->values();
@endphp

@section('content')
@php $currentStep=5; @endphp
@include('hrd.staff._flow')
@include('hrd.staff._review-modal')
@include('hrd.staff._skip')
<script>window._reviewData = @json($reviewData);</script>
@include('hrd.nonstaff._company-filter')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;font-size:13px;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;font-size:13px;"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>@endif

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

{{-- ═══ SIAP TANDA TANGAN ═══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div><i class="bi bi-file-earmark-check-fill me-2" style="color:#DC2626;"></i><span style="font-weight:600;font-size:14px;">Siap Tanda Tangan Kontrak</span></div>
        <span style="background:#FEE2E2;color:#DC2626;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $ready->count() }} Kandidat</span>
    </div>
    <div class="card-body" style="padding:14px 18px 18px;">
        <div id="agCtReadyGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._ctReadyData = @json($ctReadyData);</script>
    </div>
</div>

@if(false)
        <table>
            <tbody>
            @forelse($ready as $app)
            @php $h=$app->hiring; @endphp
            <tr>
                <td style="padding:12px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#DC2626,#7F1D1D);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        <div>
                            <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px;"><div>{{ $h?->position??$app->job->title??'-' }}</div>@include('hrd.nonstaff._company-badge',['company'=>$app->job->company??null])</td>
                <td style="font-size:13px;font-weight:700;color:#059669;">Rp {{ number_format($h?->offered_salary??0) }}</td>
                <td style="font-size:12.5px;">{{ $app->job->company?->name??'-' }}</td>
                <td style="text-align:center;">
                    <div class="d-flex gap-1 justify-content-center flex-wrap">
                        <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:12px;"
                            onclick="openStaffReview({{ $app->id }},'','Kontrak','openCTModal')">
                            <i class="bi bi-eye me-1"></i>Review
                        </button>
                        <button class="btn btn-sm fw-bold" style="background:#DC2626;color:#fff;border-radius:8px;font-size:12px;"
                            onclick="openCTModal({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($h?->position??$app->job->title??'') }}')">
                            <i class="bi bi-pen me-1"></i>Proses Kontrak
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            @endforelse
            </tbody>
        </table>
@endif {{-- close ct-ready legacy --}}

{{-- ═══ DAFTAR KONTRAK TERBIT (search, perpage, tab) ═══ --}}
@php
$ctData = $processed->map(function($app) {
    $h = $app->hiring;
    return [
        'app_id'        => $app->id,
        'hiring_id'     => $h?->id,
        'name'          => $app->user->name ?? '-',
        'email'         => $app->user->email ?? '-',
        'job'           => $h?->position ?? $app->job->title ?? '-',
        'company'       => $app->job->company?->name ?? '-',
        'salary'        => $h?->offered_salary ?? 0,
        'contract_type' => $h?->contract_type ?? '-',
        'start_date'    => $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->format('d M Y') : '-',
        'notes'         => $h?->notes ?? '',
        'signed'        => !empty($h?->signed_at),
        'signed_at'     => $h?->signed_at ? \Carbon\Carbon::parse($h->signed_at)->format('d M H:i') : null,
        'contract_sent' => (bool)($h?->contract_sent ?? false),
        'status'        => $app->status,
        'send_sign_url' => $h ? route('hrd.staff.contract.send-sign', $h->id) : null,
        'candidate_name'=> $app->user->name ?? '-',
        'candidate_email'=> $app->user->email ?? '',
        'position'      => $h?->position ?? $app->job->title ?? '-',
        'company_name'  => $app->job->company?->name ?? '-',
        'company_code'  => $app->job->company?->code ?? '',
        'company_logo'  => $app->job->company?->logo ? asset('storage/'.$app->job->company->logo) : null,
        'salary_fmt'    => 'Rp '.number_format($h?->offered_salary ?? 0),
        'start_date_fmt'=> $h?->start_date ? \Carbon\Carbon::parse($h->start_date)->locale('id')->isoFormat('D MMMM Y') : '-',
    ];
})->values();
@endphp
<script>window._ctData = @json($ctData);</script>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:12px 16px;">
        <div>
            <i class="bi bi-list-check me-2" style="color:#DC2626;"></i>
            <span style="font-weight:600;font-size:14px;">Daftar Kontrak Terbit</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div style="position:relative;">
                <i class="bi bi-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:13px;pointer-events:none;"></i>
                <input type="text" id="ct-search" oninput="renderCT()" placeholder="Cari nama / posisi..."
                    style="padding:7px 12px 7px 32px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;outline:none;width:190px;transition:border .2s;"
                    onfocus="this.style.borderColor='#DC2626'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <select id="ct-perpage" onchange="renderCT()"
                style="padding:7px 28px 7px 10px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;outline:none;background:#fff;cursor:pointer;appearance:auto;">
                <option value="10">10 / hal</option>
                <option value="20">20 / hal</option>
                <option value="30">30 / hal</option>
            </select>
            {{-- Tombol Kirim Massal --}}
            <button onclick="openBulkDrawer()"
                style="display:flex;align-items:center;gap:6px;padding:7px 14px;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;border:none;border-radius:8px;font-size:12.5px;font-weight:600;cursor:pointer;white-space:nowrap;transition:opacity .2s;"
                onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <i class="bi bi-send-fill" style="font-size:12px;"></i> Kirim TTD
                <span id="ct-bulk-badge" style="background:rgba(255,255,255,.25);padding:1px 7px;border-radius:20px;font-size:11px;font-weight:700;">0</span>
            </button>
        </div>
    </div>

    {{-- Tab TTD --}}
    <div style="padding:10px 16px;border-bottom:1px solid #F1F5F9;display:flex;gap:8px;">
        <button onclick="switchCTTab('all')" id="ct-tab-all"
            style="padding:6px 16px;border-radius:10px;border:1.5px solid #DC2626;background:#DC2626;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
            Semua <span id="ct-count-all" style="background:rgba(255,255,255,.25);padding:1px 7px;border-radius:20px;font-size:10px;">0</span>
        </button>
        <button onclick="switchCTTab('signed')" id="ct-tab-signed"
            style="padding:6px 16px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F1F5F9;color:#64748B;font-size:12px;font-weight:700;cursor:pointer;">
            ✅ Sudah TTD <span id="ct-count-signed" style="background:#E2E8F0;padding:1px 7px;border-radius:20px;font-size:10px;">0</span>
        </button>
        <button onclick="switchCTTab('unsigned')" id="ct-tab-unsigned"
            style="padding:6px 16px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F1F5F9;color:#64748B;font-size:12px;font-weight:700;cursor:pointer;">
            ⏳ Belum TTD <span id="ct-count-unsigned" style="background:#E2E8F0;padding:1px 7px;border-radius:20px;font-size:10px;">0</span>
        </button>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="padding:10px 14px;width:36px;">
                            <input type="checkbox" id="ct-check-all" onchange="toggleAllCT(this)"
                                style="width:15px;height:15px;cursor:pointer;accent-color:#DC2626;">
                        </th>
                        <th style="padding:10px 14px;">Karyawan</th>
                        <th>Posisi</th>
                        <th>Gaji</th>
                        <th>Mulai Kerja</th>
                        <th>Tipe Kontrak</th>
                        <th>TTD</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ct-tbody"></tbody>
            </table>
        </div>
        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-top flex-wrap gap-2" style="background:#F8FAFC;">
            <div style="font-size:12px;color:#94A3B8;" id="ct-info">—</div>
            <div class="d-flex gap-1" id="ct-pagination"></div>
        </div>
    </div>
</div>

{{-- ═══ HISTORY ═══ --}}
<div class="mt-2">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-clock-history"></i> Rekap Pemanggilan Kontrak Staff
    </div>
    @include('hrd.staff._history', [
        'stageLabel'  => 'Kontrak',
        'stageType'   => 'hired',
        'history'     => $history,
        'historyFail' => $historyFail,
        'dateFrom'    => $dateFrom,
        'dateTo'      => $dateTo,
    ])
</div>


{{-- ═══ DRAWER BULK KIRIM TTD ═══ --}}
<div id="ct-bulk-overlay" onclick="closeBulkDrawer()"
    style="display:none;position:fixed;inset:0;z-index:9975;background:rgba(8,12,30,.5);opacity:0;transition:opacity .3s;"></div>

<div id="ct-bulk-drawer"
    style="display:none;position:fixed;top:0;right:0;height:100vh;width:min(520px,96vw);z-index:9978;
           background:#fff;box-shadow:-8px 0 40px rgba(0,0,0,.15);
           transform:translateX(100%);transition:transform .35s cubic-bezier(.16,1,.3,1);
           flex-direction:column;">

    {{-- Header --}}
    <div style="padding:18px 20px 14px;background:linear-gradient(135deg,#7F1D1D,#DC2626);flex-shrink:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Kirim Email TTD Massal</div>
                <div style="font-size:15px;font-weight:800;color:#fff;margin-top:2px;display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-send-fill"></i> Kirim Undangan TTD
                    <span id="ct-bulk-drawer-count" style="background:rgba(255,255,255,.2);padding:2px 10px;border-radius:20px;font-size:11px;"></span>
                </div>
            </div>
            <button onclick="closeBulkDrawer()" style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;font-size:15px;">✕</button>
        </div>
    </div>

    {{-- Info bar --}}
    <div style="padding:10px 20px;background:#F0FDF4;border-bottom:1px solid #86EFAC;flex-shrink:0;">
        <div style="font-size:12px;color:#065F46;display:flex;align-items:center;gap:6px;">
            <i class="bi bi-info-circle-fill" style="color:#059669;"></i>
            Email berisi link TTD unik untuk masing-masing kandidat. Kamu bisa ubah email sebelum mengirim.
        </div>
    </div>

    {{-- Body scrollable --}}
    <form id="ct-bulk-form" method="POST" action="{{ route('hrd.staff.contract.bulk-sign') }}"
        style="flex:1;display:flex;flex-direction:column;min-height:0;overflow:hidden;">
        @csrf

        <div style="flex:1;overflow-y:auto;padding:14px 20px;min-height:0;">

            {{-- Daftar penerima --}}
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin-bottom:10px;">
                <i class="bi bi-people-fill me-1"></i> Daftar Penerima
            </div>
            <div id="ct-bulk-list"></div>

            {{-- Preview Email --}}
            <div style="margin-top:14px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin-bottom:8px;">
                    <i class="bi bi-eye me-1"></i> Preview Email yang Akan Dikirim
                </div>
                <div style="border:1.5px solid #E2E8F0;border-radius:12px;overflow:hidden;">
                    <div style="padding:8px 14px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
                        <span style="font-size:10px;color:#94A3B8;font-weight:700;text-transform:uppercase;">Subjek: </span>
                        <span style="font-size:12.5px;font-weight:600;color:#1E293B;">✍️ Tanda Tangan Kontrak Kerja — [Posisi]</span>
                    </div>
                    <div style="background:linear-gradient(135deg,#7F1D1D,#DC2626);padding:14px;text-align:center;">
                        <div style="font-size:22px;margin-bottom:4px;">✍️</div>
                        <div style="font-size:13px;font-weight:800;color:#fff;">Tanda Tangan Kontrak Kerja</div>
                        <div id="ct-bulk-prev-company" style="font-size:11px;color:rgba(255,255,255,.7);margin-top:2px;"></div>
                    </div>
                    <div style="background:#fff;padding:14px;">
                        <p style="font-size:12px;color:#374151;margin-bottom:8px;">Yth. <strong>[Nama Kandidat]</strong>,</p>
                        <p style="font-size:12px;color:#475569;line-height:1.7;margin-bottom:10px;">Selamat! Anda telah diterima dan kontrak kerja Anda sudah siap untuk ditandatangani secara online.</p>
                        <div style="background:#FFF5F5;border:1px solid #FECACA;border-radius:8px;padding:10px;margin-bottom:10px;font-size:12px;">
                            <div style="font-weight:700;color:#DC2626;margin-bottom:6px;">📋 Detail Kontrak</div>
                            <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #FEE2E2;"><span style="color:#64748B;font-weight:600;">Posisi</span><span style="font-weight:700;color:#1E293B;">[Posisi masing-masing]</span></div>
                            <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #FEE2E2;"><span style="color:#64748B;font-weight:600;">Tipe Kontrak</span><span style="font-weight:700;color:#1E293B;">[Tipe masing-masing]</span></div>
                            <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #FEE2E2;"><span style="color:#64748B;font-weight:600;">Mulai Kerja</span><span style="font-weight:700;color:#1E293B;">[Tanggal masing-masing]</span></div>
                            <div style="display:flex;justify-content:space-between;padding:4px 0;"><span style="color:#64748B;font-weight:600;">Gaji</span><span style="font-weight:700;color:#059669;">[Gaji masing-masing]</span></div>
                        </div>
                        <div style="text-align:center;margin:10px 0;">
                            <div style="display:inline-block;padding:10px 22px;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;border-radius:8px;font-size:13px;font-weight:700;">✍️ Tanda Tangani Kontrak Sekarang</div>
                        </div>
                        <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:8px;padding:8px 10px;font-size:11px;color:#92400E;margin-bottom:10px;">⚠️ Link TTD bersifat unik dan rahasia untuk masing-masing kandidat.</div>
                        <div style="background:#F8FAFC;border-radius:6px;padding:8px;text-align:center;font-size:10px;color:#94A3B8;">© {{ date('Y') }} <span id="ct-bulk-prev-footer"></span> — Email ini bersifat rahasia</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Footer FIXED --}}
        <div style="padding:14px 20px;border-top:2px solid #F1F5F9;display:flex;gap:8px;flex-shrink:0;background:#fff;">
            <button type="button" onclick="closeBulkDrawer()"
                style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" id="ct-bulk-send-btn"
                style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="bi bi-send-fill" style="font-size:12px;"></i> Kirim Semua
            </button>
        </div>

    </form>
</div>
    </form>
</div>

{{-- ═══ DRAWER PREVIEW KIRIM TTD ═══ --}}
{{-- Overlay --}}
<div id="ct-drawer-overlay" onclick="closeContractDrawer()"
    style="display:none;position:fixed;inset:0;z-index:9980;background:rgba(8,12,30,.5);opacity:0;transition:opacity .3s;"></div>

{{-- Drawer --}}
<div id="ct-drawer"
    style="display:none;position:fixed;top:0;right:0;height:100vh;width:min(500px,96vw);z-index:9985;
           background:#fff;box-shadow:-8px 0 40px rgba(0,0,0,.15);
           transform:translateX(100%);transition:transform .35s cubic-bezier(.16,1,.3,1);
           flex-direction:column;">

    {{-- Header --}}
    <div style="padding:16px 20px 12px;background:linear-gradient(135deg,#7F1D1D,#DC2626);flex-shrink:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Preview Email TTD</div>
                <div id="ct-drawer-title" style="font-size:15px;font-weight:800;color:#fff;margin-top:2px;"></div>
            </div>
            <button onclick="closeContractDrawer()" style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;font-size:15px;flex-shrink:0;">✕</button>
        </div>
    </div>

    {{-- Body scrollable --}}
    <div style="flex:1;overflow-y:auto;padding:16px 20px;min-height:0;">

        {{-- Info kandidat --}}
        <div style="display:flex;align-items:center;gap:10px;padding:12px;background:#FFF5F5;border-radius:10px;border:1.5px solid #FECACA;margin-bottom:14px;">
            <div id="ct-drawer-avatar" style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#DC2626,#7F1D1D);color:#fff;font-weight:700;font-size:15px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"></div>
            <div>
                <div id="ct-drawer-name" style="font-size:13.5px;font-weight:700;color:#1E293B;"></div>
                <div id="ct-drawer-job" style="font-size:11.5px;color:#DC2626;"></div>
            </div>
        </div>

        {{-- Email penerima --}}
        <div style="margin-bottom:14px;">
            <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">
                <i class="bi bi-envelope me-1"></i>Alamat Email Penerima *
            </label>
            <input type="email" id="ct-drawer-email" required
                style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;transition:border .2s;"
                onfocus="this.style.borderColor='#DC2626'" onblur="this.style.borderColor='#E2E8F0'">
            <div style="font-size:11px;color:#94A3B8;margin-top:4px;"><i class="bi bi-info-circle me-1"></i>Bisa diubah sebelum dikirim</div>
        </div>

        {{-- Subjek --}}
        <div style="padding:8px 12px;background:#F8FAFC;border-radius:8px;border:1px solid #E2E8F0;margin-bottom:14px;">
            <span style="font-size:10px;color:#94A3B8;font-weight:700;text-transform:uppercase;">Subjek: </span>
            <span id="ct-drawer-subjek" style="font-size:12.5px;font-weight:600;color:#1E293B;"></span>
        </div>

        {{-- Preview Email --}}
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin-bottom:8px;">
            <i class="bi bi-eye me-1"></i> Preview Email
        </div>
        <div style="border:1.5px solid #E2E8F0;border-radius:12px;overflow:hidden;margin-bottom:4px;">
            {{-- Header email --}}
            <div style="background:linear-gradient(135deg,#7F1D1D,#DC2626);padding:16px;text-align:center;">
                <div id="ct-drawer-prev-logo-wrap" style="margin-bottom:6px;display:none;">
                    <img id="ct-drawer-prev-logo" src="" style="height:36px;object-fit:contain;border-radius:6px;background:rgba(255,255,255,.9);padding:3px 8px;">
                </div>
                <div style="font-size:22px;margin-bottom:4px;" id="ct-drawer-prev-icon">✍️</div>
                <div style="font-size:13px;font-weight:800;color:#fff;">Tanda Tangan Kontrak Kerja</div>
                <div id="ct-drawer-prev-company" style="font-size:11px;color:rgba(255,255,255,.7);margin-top:2px;"></div>
            </div>
            {{-- Body email --}}
            <div style="background:#fff;padding:14px;">
                <p style="font-size:12px;color:#374151;margin-bottom:8px;">Yth. <strong id="ct-drawer-prev-name2"></strong>,</p>
                <p style="font-size:12px;color:#475569;line-height:1.7;margin-bottom:10px;">
                    Selamat! Anda telah diterima dan kontrak kerja Anda sudah siap untuk ditandatangani secara online.
                </p>
                <div style="background:#FFF5F5;border:1px solid #FECACA;border-radius:8px;padding:10px;margin-bottom:10px;font-size:12px;">
                    <div style="font-weight:700;color:#DC2626;margin-bottom:6px;">📋 Detail Kontrak</div>
                    <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #FEE2E2;">
                        <span style="color:#64748B;font-weight:600;">Posisi</span>
                        <span id="ct-drawer-prev-pos2" style="font-weight:700;color:#1E293B;"></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #FEE2E2;">
                        <span style="color:#64748B;font-weight:600;">Tipe Kontrak</span>
                        <span id="ct-drawer-prev-type2" style="font-weight:700;color:#1E293B;"></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #FEE2E2;">
                        <span style="color:#64748B;font-weight:600;">Mulai Kerja</span>
                        <span id="ct-drawer-prev-start2" style="font-weight:700;color:#1E293B;"></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:4px 0;">
                        <span style="color:#64748B;font-weight:600;">Gaji</span>
                        <span id="ct-drawer-prev-salary2" style="font-weight:700;color:#059669;"></span>
                    </div>
                </div>
                <div style="text-align:center;margin:12px 0;">
                    <div style="display:inline-block;padding:10px 22px;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;border-radius:8px;font-size:13px;font-weight:700;">
                        ✍️ Tanda Tangani Kontrak Sekarang
                    </div>
                </div>
                <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:8px;padding:8px 10px;font-size:11px;color:#92400E;margin-bottom:10px;">
                    ⚠️ Link TTD bersifat unik dan rahasia. Jangan bagikan kepada siapapun.
                </div>
                <div style="background:#F8FAFC;border-radius:6px;padding:8px 10px;text-align:center;font-size:10px;color:#94A3B8;">
                    © {{ date('Y') }} <span id="ct-drawer-prev-footer-company"></span> — Email ini bersifat rahasia
                </div>
            </div>
        </div>

    </div>

    {{-- Footer FIXED di bawah --}}
    <div style="padding:14px 20px;border-top:2px solid #F1F5F9;display:flex;gap:8px;flex-shrink:0;background:#fff;z-index:2;">
        <button type="button" onclick="closeContractDrawer()"
            style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">
            Batal
        </button>
        <button type="button" id="ct-drawer-send-btn" onclick="submitContractDrawer()"
            style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
            <i class="bi bi-send-fill" style="font-size:12px;"></i> Kirim Email TTD
        </button>
    </div>

    {{-- Hidden form --}}
    <form id="ct-drawer-form" method="POST" action="" style="display:none;">
        @csrf
        <input type="hidden" name="email" id="ct-drawer-email-hidden">
    </form>
</div>

{{-- Modal Kontrak --}}
<div id="ct-bd" onclick="_hideStaffPanel('ct-bd','ct-panel')" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="ct-panel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(440px,94vw);background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.2);opacity:0;overflow:hidden;">
    <div style="padding:16px 22px 12px;background:linear-gradient(135deg,#7F1D1D,#DC2626);border-radius:20px 20px 0 0;position:relative;">
        <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Proses Kontrak — Staff</div>
        <h4 id="ct-title" style="font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;"></h4>
        <button onclick="_hideStaffPanel('ct-bd','ct-panel')" style="position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('hrd.staff.contract.issue') }}">
        @csrf
        <input type="hidden" name="application_id" id="ct-app-id">
        <div style="padding:14px 22px;display:flex;flex-direction:column;gap:12px;">
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Tanggal Mulai Kerja *</label>
                <input type="date" name="start_date" required style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;" onfocus="this.style.borderColor='#DC2626'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Tipe Kontrak *</label>
                <select name="contract_type" required style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;background:#fff;">
                    <option value="">-- Pilih --</option>
                    <option>PKWT 3 Bulan (Percobaan)</option>
                    <option>PKWT 6 Bulan</option>
                    <option>PKWT 1 Tahun</option>
                    <option>PKWTT (Tetap)</option>
                </select>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:#94A3B8;display:block;margin-bottom:5px;">Catatan Tambahan</label>
                <textarea name="notes" rows="2" style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-size:13px;outline:none;resize:none;" onfocus="this.style.borderColor='#DC2626'" onblur="this.style.borderColor='#E2E8F0'"></textarea>
            </div>
            <div style="background:#D1FAE5;border:1.5px solid #86EFAC;border-radius:10px;padding:11px 14px;font-size:12.5px;color:#065F46;">
                <i class="bi bi-envelope-fill me-1"></i>
                Setelah disimpan, email TTD online akan otomatis dikirim ke kandidat.
            </div>
        </div>
        <div style="padding:0 22px 18px;display:flex;gap:8px;">
            <button type="button" onclick="_hideStaffPanel('ct-bd','ct-panel')" style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-file-earmark-check me-1"></i>Proses & Kirim TTD
            </button>
        </div>
    </form>
</div>

{{-- Form kirim ulang TTD --}}
<form id="send-sign-form" method="POST" action="" style="display:none;">@csrf</form>

@push('scripts')
<script>
(function(){
    const all = window._ctData || [];
    let page = 1, activeTab = 'all';

    function getFiltered() {
        const q = (document.getElementById('ct-search').value || '').toLowerCase();
        return all.filter(d => {
            if (activeTab === 'signed'   && !d.signed)  return false;
            if (activeTab === 'unsigned' &&  d.signed)  return false;
            return d.name.toLowerCase().includes(q) || d.job.toLowerCase().includes(q);
        });
    }

    function updateCounts() {
        document.getElementById('ct-count-all').textContent     = all.length;
        document.getElementById('ct-count-signed').textContent   = all.filter(d=>d.signed).length;
        document.getElementById('ct-count-unsigned').textContent = all.filter(d=>!d.signed).length;
    }

    window.renderCT = function() { page = 1; draw(); };
    window.ctPage   = function(p) { page = p; draw(); };

    // ── Checkbox tracking ─────────────────────────────────────────
    let selectedIdxs = new Set();

    window.toggleAllCT = function(cb) {
        document.querySelectorAll('.ct-cb').forEach(el => {
            el.checked = cb.checked;
            const i = parseInt(el.dataset.idx);
            cb.checked ? selectedIdxs.add(i) : selectedIdxs.delete(i);
        });
        updateBulkBadge();
    };

    window.toggleCTRow = function(cb) {
        const i = parseInt(cb.dataset.idx);
        cb.checked ? selectedIdxs.add(i) : selectedIdxs.delete(i);
        updateBulkBadge();
        const all_cb = document.querySelectorAll('.ct-cb');
        document.getElementById('ct-check-all').checked = all_cb.length > 0 && [...all_cb].every(el => el.checked);
    };

    function updateBulkBadge() {
        document.getElementById('ct-bulk-badge').textContent = selectedIdxs.size;
    }

    window.switchCTTab = function(tab) {
        activeTab = tab; page = 1;
        ['all','signed','unsigned'].forEach(t => {
            const btn = document.getElementById('ct-tab-'+t);
            if (t === tab) {
                btn.style.background = '#DC2626'; btn.style.color = '#fff'; btn.style.borderColor = '#DC2626';
            } else {
                btn.style.background = '#F1F5F9'; btn.style.color = '#64748B'; btn.style.borderColor = '#E2E8F0';
            }
        });
        draw();
    };

    function draw() {
        const perPage = parseInt(document.getElementById('ct-perpage').value) || 10;
        // Simpan allIdx bersamaan dengan filtered
        const filtered = getFiltered().map(d => ({ ...d, _allIdx: all.indexOf(d) }));
        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        if (page > totalPages) page = 1;
        const slice = filtered.slice((page-1)*perPage, page*perPage);

        const tbody = document.getElementById('ct-tbody');
        if (slice.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5" style="color:#94A3B8;font-size:13px;">
                <div style="font-size:32px;">📋</div><div class="mt-2">Belum ada data</div></td></tr>`;
        } else {
            tbody.innerHTML = slice.map(d => {
                const gaji = 'Rp ' + new Intl.NumberFormat('id').format(d.salary);
                const signBadge = d.signed
                    ? `<span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">✅ Ditandatangani</span>
                       <div style="font-size:10px;color:#059669;margin-top:2px;"><i class="bi bi-clock" style="font-size:9px;"></i> ${d.signed_at}</div>`
                    : `<span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">⏳ Menunggu TTD</span>
                       ${d.contract_sent ? '<div style="font-size:10px;color:#059669;margin-top:2px;"><i class="bi bi-envelope-check" style="font-size:9px;"></i> Email terkirim</div>' : '<div style="font-size:10px;color:#94A3B8;margin-top:2px;"><i class="bi bi-envelope-x" style="font-size:9px;"></i> Belum dikirim</div>'}`;

                const idx = d._allIdx;
                const btnResend = (!d.signed && d.send_sign_url) ? `
                    <button class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;border-radius:7px;font-size:11px;padding:4px 10px;"
                        onclick="openContractDrawerByIdx(${idx})">
                        <i class="bi bi-send" style="font-size:10px;"></i> ${d.contract_sent ? 'Kirim Ulang' : 'Kirim TTD'}
                    </button>` : '';

                const chk = (!d.signed && d.send_sign_url)
                    ? `<input type="checkbox" class="ct-cb" data-idx="${idx}"
                        onchange="toggleCTRow(this)"
                        style="width:15px;height:15px;cursor:pointer;accent-color:#DC2626;">`
                    : '';
                return `<tr style="border-bottom:1px solid #F1F5F9;transition:background .1s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                    <td style="padding:10px 14px;">${chk}</td>
                    <td style="padding:10px 14px;">
                        <div style="font-size:13.5px;font-weight:600;">${d.name}</div>
                        <div style="font-size:11px;color:#94A3B8;">${d.email}</div>
                    </td>
                    <td style="font-size:13px;font-weight:500;">${d.job}<div style="font-size:11px;color:#64748B;">${d.company}</div></td>
                    <td style="font-size:13px;font-weight:700;color:#059669;">${gaji}</td>
                    <td style="font-size:12px;color:#64748B;">${d.start_date}</td>
                    <td><span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:600;padding:2px 10px;border-radius:20px;">${d.contract_type}</span></td>
                    <td>${signBadge}</td>
                    <td style="text-align:center;">${btnResend}</td>
                </tr>`;
            }).join('');
        }

        const total = filtered.length;
        const f = (page-1)*perPage+1, t2 = Math.min(page*perPage, total);
        document.getElementById('ct-info').textContent = total === 0 ? 'Tidak ada data' : `Menampilkan ${f}–${t2} dari ${total} data`;

        const pg = document.getElementById('ct-pagination');
        if (totalPages <= 1) { pg.innerHTML=''; return; }
        pg.innerHTML = Array.from({length: totalPages}, (_,i) => {
            const p=i+1, act=p===page;
            return `<button onclick="ctPage(${p})" style="width:28px;height:28px;border-radius:8px;border:1.5px solid ${act?'#DC2626':'#E2E8F0'};background:${act?'#DC2626':'#fff'};color:${act?'#fff':'#64748B'};font-size:11px;font-weight:700;cursor:pointer;">${p}</button>`;
        }).join('');
    }

    window.sendSign = function(url) {
        document.getElementById('send-sign-form').action = url;
        document.getElementById('send-sign-form').submit();
    };

    // ── Bulk Drawer ───────────────────────────────────────────────
    window.openBulkDrawer = function() {
        const idxs = [...selectedIdxs];
        if (idxs.length === 0) { alert('Pilih minimal 1 kandidat terlebih dahulu!'); return; }

        const selected = idxs.map(i => all[i]).filter(d => d && !d.signed && d.send_sign_url);
        if (selected.length === 0) { alert('Kandidat yang dipilih sudah bertanda tangan semua.'); return; }

        document.getElementById('ct-bulk-drawer-count').textContent = selected.length + ' kandidat';

        const listHtml = selected.map((d, i) => `
            <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:10px;margin-bottom:8px;">
                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#DC2626,#7F1D1D);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">${d.name.charAt(0).toUpperCase()}</div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:#1E293B;">${d.name}</div>
                    <div style="font-size:11px;color:#64748B;">${d.job} · ${d.contract_type}</div>
                </div>
                <div>
                    <input type="text" name="emails[${d.hiring_id}]" value="${d.candidate_email}"
                        placeholder="email@example.com"
                        style="padding:6px 10px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:12px;outline:none;width:190px;transition:border .2s;"
                        onfocus="this.style.borderColor='#DC2626'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <input type="hidden" name="hiring_ids[]" value="${d.hiring_id}">
            </div>`).join('');

        document.getElementById('ct-bulk-list').innerHTML = listHtml;

        // Isi company di preview bulk (ambil dari kandidat pertama)
        if (selected.length > 0) {
            const first = selected[0];
            document.getElementById('ct-bulk-prev-company').textContent = first.company_name.toUpperCase();
            document.getElementById('ct-bulk-prev-footer').textContent  = first.company_name;
        }

        const overlay = document.getElementById('ct-bulk-overlay');
        const drawer  = document.getElementById('ct-bulk-drawer');
        overlay.style.display  = 'block';
        drawer.style.display   = 'flex';
        overlay.style.opacity  = '0';
        drawer.style.transform = 'translateX(100%)';
        requestAnimationFrame(() => requestAnimationFrame(() => {
            overlay.style.opacity  = '1';
            drawer.style.transform = 'translateX(0)';
        }));
        document.body.style.overflow = 'hidden';
    };

    window.closeBulkDrawer = function() {
        const overlay = document.getElementById('ct-bulk-overlay');
        const drawer  = document.getElementById('ct-bulk-drawer');
        overlay.style.opacity  = '0';
        drawer.style.transform = 'translateX(100%)';
        setTimeout(() => {
            overlay.style.display = 'none';
            drawer.style.display  = 'none';
            document.body.style.overflow = '';
        }, 350);
    };

    updateCounts();
    draw();
})();

function openCTModal(appId,name,job){
    document.getElementById('ct-app-id').value=appId;
    document.getElementById('ct-title').textContent=name+' — '+job;
    _showStaffPanel('ct-bd','ct-panel');
}
function _showStaffPanel(bdId,pnId){
    const bd=document.getElementById(bdId),pn=document.getElementById(pnId);
    bd.style.display='block';pn.style.display='block';
    requestAnimationFrame(()=>requestAnimationFrame(()=>{bd.style.opacity='1';pn.style.opacity='1';pn.style.transform='translate(-50%,-50%) scale(1)';pn.style.transition='opacity .35s ease,transform .4s cubic-bezier(.16,1,.3,1)';}));
    document.body.style.overflow='hidden';
}
function _hideStaffPanel(bdId,pnId){
    const bd=document.getElementById(bdId),pn=document.getElementById(pnId);
    bd.style.opacity='0';pn.style.opacity='0';pn.style.transform='translate(-50%,-56%) scale(.93)';
    setTimeout(()=>{bd.style.display='none';pn.style.display='none';pn.style.transition='';document.body.style.overflow='';},300);
}
document.addEventListener('keydown',e=>{if(e.key==='Escape'){_hideStaffPanel('ct-bd','ct-panel');closeContractDrawer();closeBulkDrawer();closeStaffReview();closeStaffSkip();}});

// ── CONTRACT DRAWER ──────────────────────────────────────────
let _ctDrawerSendUrl  = '';
let _ctDrawerHiringId = null;

window.openContractDrawerByIdx = function(idx) {
    const d = (window._ctData || [])[idx];
    if (!d) { console.error('Data tidak ditemukan, idx:', idx); return; }
    openContractDrawer(d);
};

window.openContractDrawer = function(d) {
    _ctDrawerSendUrl  = d.send_sign_url;
    _ctDrawerHiringId = d.hiring_id;

    const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    const setVal  = (id, val) => { const el = document.getElementById(id); if (el) el.value = val; };

    // Isi data
    setText('ct-drawer-title',  d.name + ' — ' + d.job);
    setText('ct-drawer-avatar', d.name.charAt(0).toUpperCase());
    setText('ct-drawer-name',   d.name);
    setText('ct-drawer-job',    d.job + ' · ' + d.company_name);
    setVal ('ct-drawer-email',  d.candidate_email || '');
    const code = d.company_code ? '['+d.company_code+'] ' : '';
    setText('ct-drawer-subjek', '✍️ ' + code + 'Tanda Tangan Kontrak Kerja — ' + d.position);
    setText('ct-prev-company',  (d.company_name || '').toUpperCase());
    setText('ct-prev-name',     d.name);
    setText('ct-prev-pos',      d.position);
    setText('ct-prev-type',     d.contract_type);
    setText('ct-prev-start',    d.start_date_fmt);
    setText('ct-prev-salary',   d.salary_fmt);

    // Preview email bawah
    const code2 = d.company_code ? '['+d.company_code+'] ' : '';
    setText('ct-drawer-prev-subjek',         '✍️ ' + code2 + 'Tanda Tangan Kontrak Kerja — ' + d.position);
    setText('ct-drawer-prev-company',        (d.company_name || '').toUpperCase());
    setText('ct-drawer-prev-name2',          d.name);
    setText('ct-drawer-prev-pos2',           d.position);
    setText('ct-drawer-prev-type2',          d.contract_type);
    setText('ct-drawer-prev-start2',         d.start_date_fmt);
    setText('ct-drawer-prev-salary2',        d.salary_fmt);
    setText('ct-drawer-prev-footer-company', d.company_name);
    // Logo
    const logoWrap = document.getElementById('ct-drawer-prev-logo-wrap');
    const logoImg  = document.getElementById('ct-drawer-prev-logo');
    const icon     = document.getElementById('ct-drawer-prev-icon');
    if (logoWrap && logoImg && icon) {
        if (d.company_logo) {
            logoImg.src = d.company_logo;
            logoWrap.style.display = 'block';
            icon.style.display = 'none';
        } else {
            logoWrap.style.display = 'none';
            icon.style.display = 'block';
        }
    }

    // Reset tombol
    const btn = document.getElementById('ct-drawer-send-btn');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill" style="font-size:12px;"></i> Kirim Email TTD';
    }

    // Buka
    const overlay = document.getElementById('ct-drawer-overlay');
    const drawer  = document.getElementById('ct-drawer');
    overlay.style.display  = 'block';
    drawer.style.display   = 'flex';
    overlay.style.opacity  = '0';
    drawer.style.transform = 'translateX(100%)';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        overlay.style.opacity  = '1';
        drawer.style.transform = 'translateX(0)';
    }));
    document.body.style.overflow = 'hidden';
};

window.closeContractDrawer = function() {
    const overlay = document.getElementById('ct-drawer-overlay');
    const drawer  = document.getElementById('ct-drawer');
    overlay.style.opacity  = '0';
    drawer.style.transform = 'translateX(100%)';
    setTimeout(() => {
        overlay.style.display  = 'none';
        drawer.style.display   = 'none';
        document.body.style.overflow = '';
    }, 350);
};

window.submitContractDrawer = function() {
    const email = document.getElementById('ct-drawer-email').value;
    if (!email || !email.includes('@')) { alert('Masukkan alamat email yang valid!'); return; }

    const btn = document.getElementById('ct-drawer-send-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split" style="font-size:12px;"></i> Mengirim...';

    document.getElementById('ct-drawer-email-hidden').value = email;
    document.getElementById('ct-drawer-form').action = _ctDrawerSendUrl;
    document.getElementById('ct-drawer-form').submit();
};
</script>

{{-- ═══ AG GRID INIT — Siap Tanda Tangan Kontrak ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#DC2626,#7F1D1D);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        const badge = r.company_code ? `<span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;margin-left:6px;">${esc(r.company_code)}</span>` : '';
        return `<span style="display:inline-flex;align-items:center;gap:6px;font-size:13px;">${esc(params.value)}${badge}</span>`;
    };
    const salaryRenderer = (params) => `<span style="font-size:13px;font-weight:700;color:#059669;">${esc(params.value)}</span>`;
    const companyRenderer = (params) => `<span class="hp-text" style="font-size:12.5px;">${esc(params.value)}</span>`;
    const actionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safePos  = escAttr(r.position).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:11px;padding:5px 10px;" onclick="openStaffReview(${r.app_id},'','Kontrak','openCTModal')"><i class="bi bi-eye me-1"></i>Review</button>
            <button class="btn btn-sm fw-bold" style="background:#DC2626;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 12px;cursor:pointer;" onclick="openCTModal(${r.app_id},'${safeName}','${safePos}')"><i class="bi bi-pen me-1"></i>Proses Kontrak</button>
        </div>`;
    };

    const columnDefs = [
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.3, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'position', minWidth: 200, flex: 1.2, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Gaji', field: 'salary_fmt', minWidth: 140, cellRenderer: salaryRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator:(a,b,nA,nB)=> (nA.data.salary||0) - (nB.data.salary||0) },
        { headerName: 'Perusahaan', field: 'company_name', minWidth: 140, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Aksi', minWidth: 220, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs, rowData: window._ctReadyData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'sst-ct-' + p.data.app_id,
        onGridReady: (p) => p.api.sizeColumnsToFit(),
        overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada kandidat siap kontrak</div></div>',
    };

    function go() {
        const div = document.getElementById('agCtReadyGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection