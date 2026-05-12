@extends('layouts.app')
@section('title','Jadwal Interview')
@section('page-title','Jadwal Interview')

@section('content')

@if(session('success'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;">
    <i class="bi bi-check-circle-fill" style="font-size:18px;"></i> {{ session('success') }}
</div>
@endif

{{-- ═══ FLOW BANNER ═══ --}}
<div class="card mb-4" style="border:none;background:linear-gradient(135deg,#0F172A,#1E3A8A);border-radius:16px;">
    <div class="card-body py-4">
        <div class="d-flex align-items-center justify-content-center gap-0" style="flex-wrap:wrap;">
            @foreach([
                ['📋','Screening','Lolos tahap seleksi','rgba(255,255,255,.15)','rgba(255,255,255,.5)','#fff','rgba(255,255,255,.6)'],
                ['🧑‍💼','HR Interview','Wajib dilakukan pertama','rgba(99,102,241,.4)','#818CF8','#A5B4FC','rgba(255,255,255,.5)'],
                ['👥','User Interview','Setelah HR lulus','rgba(16,185,129,.2)','#34D399','#6EE7B7','rgba(255,255,255,.5)'],
                ['🏥','Medical Check Up','Setelah interview lulus','rgba(20,184,166,.15)','rgba(45,212,191,.5)','rgba(153,246,228,.9)','rgba(255,255,255,.5)'],
                ['📊','Assessment','Setelah MCU lulus','rgba(245,158,11,.2)','#FCD34D','#FCD34D','rgba(255,255,255,.5)'],
            ] as $i => $s)
            @if($i > 0)<div style="color:rgba(255,255,255,.3);font-size:20px;padding:0 4px;margin-bottom:22px;">›</div>@endif
            <div class="text-center" style="min-width:110px;">
                <div style="width:48px;height:48px;border-radius:50%;background:{{ $s[3] }};border:2px solid {{ $s[4] }};display:flex;align-items:center;justify-content:center;margin:0 auto 8px;font-size:20px;">{{ $s[0] }}</div>
                <div style="color:{{ $s[5] }};font-size:13px;font-weight:700;">{{ $s[1] }}</div>
                <div style="color:{{ $s[6] }};font-size:11px;">{{ $s[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ═══ 2 PANEL JADWALKAN ═══ --}}
<div class="row g-4 mb-4">

    {{-- PANEL KIRI: HR Interview --}}
    <div class="col-lg-6">
        <div class="card h-100" style="border:2px solid #C7D2FE;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#EEF2FF;border-color:#C7D2FE;">
                <div class="d-flex align-items-center gap-2">
                    <span style="width:30px;height:30px;border-radius:8px;background:#4F46E5;display:flex;align-items:center;justify-content:center;font-size:14px;">🧑‍💼</span>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#312E81;">Siap HR Interview</div>
                        <div style="font-size:11px;color:#6366F1;">Lolos screening, belum dijadwalkan</div>
                    </div>
                </div>
                <span style="background:#4F46E5;color:#fff;font-size:12px;font-weight:700;padding:3px 12px;border-radius:20px;">{{ $readyForHR->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($readyForHR as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#4F46E5,#7C3AED);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;flex-shrink:0;">{{ substr($app->user->name??'?',0,1) }}</div>
                        <div>
                            <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#6366F1;">{{ $app->job->title??'-' }}</div>
                            <div style="font-size:11px;color:#94A3B8;"><i class="bi bi-envelope me-1"></i>{{ $app->user->email??'-' }}</div>
                        </div>
                    </div>
                    <button class="btn btn-sm fw-bold flex-shrink-0" style="background:#4F46E5;color:#fff;border-radius:8px;font-size:11px;padding:5px 14px;"
                        onclick="bukaModalHR({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ $app->user->email }}','{{ addslashes($app->job->title??'-') }}')">
                        <i class="bi bi-calendar-plus me-1"></i>Jadwalkan
                    </button>
                </div>
                @empty
                <div class="text-center py-4">
                    <div style="font-size:28px;">✅</div>
                    <div style="font-size:12px;color:#64748B;margin-top:6px;">Semua kandidat sudah dijadwalkan HR Interview</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- PANEL KANAN: User Interview --}}
    <div class="col-lg-6">
        <div class="card h-100" style="border:2px solid #A7F3D0;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#ECFDF5;border-color:#A7F3D0;">
                <div class="d-flex align-items-center gap-2">
                    <span style="width:30px;height:30px;border-radius:8px;background:#059669;display:flex;align-items:center;justify-content:center;font-size:14px;">👥</span>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#064E3B;">Siap User Interview</div>
                        <div style="font-size:11px;color:#059669;">Sudah lulus HR Interview, belum dijadwalkan</div>
                    </div>
                </div>
                <span style="background:#059669;color:#fff;font-size:12px;font-weight:700;padding:3px 12px;border-radius:20px;">{{ $readyForUser->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($readyForUser as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#059669,#0D9488);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;flex-shrink:0;">{{ substr($app->user->name??'?',0,1) }}</div>
                        <div>
                            <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#059669;">{{ $app->job->title??'-' }}</div>
                            <div style="font-size:11px;"><span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:700;padding:2px 8px;border-radius:10px;">✅ Lulus HR</span></div>
                        </div>
                    </div>
                    <button class="btn btn-sm fw-bold flex-shrink-0" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 14px;"
                        onclick="bukaModalUser({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ $app->user->email }}','{{ addslashes($app->job->title??'-') }}')">
                        <i class="bi bi-calendar-plus me-1"></i>Jadwalkan
                    </button>
                </div>
                @empty
                <div class="text-center py-4">
                    <div style="font-size:28px;">⏳</div>
                    <div style="font-size:12px;color:#64748B;margin-top:6px;">Belum ada kandidat yang lulus HR Interview</div>
                    <div style="font-size:11px;color:#94A3B8;">Selesaikan HR Interview terlebih dahulu</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ═══ TABEL SEMUA JADWAL — 1 BARIS PER KANDIDAT, 2 BUTTON ═══ --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-people me-2 text-primary"></i>Semua Jadwal Interview</span>
        <div class="d-flex gap-2 align-items-center">
            <span style="font-size:11.5px;color:#64748B;">Input hasil:</span>
            <span style="background:#EDE9FE;color:#6D28D9;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">🧑‍💼 HR</span>
            <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">👥 User</span>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="padding:14px 16px;">Kandidat</th>
                    <th>Posisi</th>
                    <th>HR Interview</th>
                    <th>User Interview</th>
                    <th style="text-align:center;">Input Hasil</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activeApplications as $app)
                @php
                    $hrIv    = $app->interviews->where('interview_type','hr')->first();
                    $userIv  = $app->interviews->where('interview_type','user')->first();
                    $hrRes   = $hrIv?->results->first();
                    $userRes = $userIv?->results->first();

                    // Status HR
                    $hrLabel = !$hrIv ? ['—','#F1F5F9','#94A3B8']
                        : ($hrIv->status==='scheduled'     ? ['⏳ Terjadwal','#FEF3C7','#92400E']
                        : ($hrRes?->recommendation==='pass'? ['✅ Lulus ('.$hrRes->total_score.')','#D1FAE5','#065F46']
                        : ($hrRes?->recommendation==='fail'? ['❌ Tidak Lulus','#FEE2E2','#991B1B']
                        : ['⏸ Hold','#FEF3C7','#92400E'])));

                    // Status User
                    $userLabel = !$userIv ? ['—','#F1F5F9','#94A3B8']
                        : ($userIv->status==='scheduled'     ? ['⏳ Terjadwal','#FEF3C7','#92400E']
                        : ($userRes?->recommendation==='pass'? ['✅ Lulus ('.$userRes->total_score.')','#D1FAE5','#065F46']
                        : ($userRes?->recommendation==='fail'? ['❌ Tidak Lulus','#FEE2E2','#991B1B']
                        : ['⏸ Hold','#FEF3C7','#92400E'])));

                    $canInputHR   = $hrIv && $hrIv->status === 'scheduled';
                    $canInputUser = $userIv && $userIv->status === 'scheduled';
                @endphp
                <tr>
                    {{-- Kandidat --}}
                    <td style="padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#7C3AED);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;flex-shrink:0;">{{ substr($app->user->name??'?',0,1) }}</div>
                            <div>
                                <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email??'' }}</div>
                            </div>
                        </div>
                    </td>
                    {{-- Posisi --}}
                    <td>
                        <div style="font-size:13px;font-weight:500;">{{ $app->job->title??'-' }}</div>
                        <div style="font-size:11px;color:#64748B;">{{ $app->job->department->name??'' }}</div>
                    </td>
                    {{-- Status HR --}}
                    <td>
                        <div>
                            <span style="background:{{ $hrLabel[1] }};color:{{ $hrLabel[2] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ $hrLabel[0] }}</span>
                            @if($hrIv)
                            <div style="font-size:10.5px;color:#94A3B8;margin-top:3px;"><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($hrIv->scheduled_at)->format('d M Y, H:i') }}</div>
                            @endif
                        </div>
                    </td>
                    {{-- Status User --}}
                    <td>
                        <div>
                            <span style="background:{{ $userLabel[1] }};color:{{ $userLabel[2] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ $userLabel[0] }}</span>
                            @if($userIv)
                            <div style="font-size:10.5px;color:#94A3B8;margin-top:3px;"><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($userIv->scheduled_at)->format('d M Y, H:i') }}</div>
                            @endif
                        </div>
                    </td>
                    {{-- 2 TOMBOL INPUT HASIL --}}
                    <td style="text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            {{-- Tombol HR --}}
                            @if($canInputHR)
                                <button class="btn btn-sm fw-bold" style="background:#4F46E5;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;"
                                    data-bs-toggle="modal" data-bs-target="#modalHasil{{ $hrIv->id }}">
                                    🧑‍💼 Hasil HR
                                </button>
                            @else
                                <span class="btn btn-sm disabled" style="background:#F1F5F9;color:#CBD5E1;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;cursor:default;">
                                    🧑‍💼 HR {{ $hrRes ? ($hrRes->recommendation==='pass'?'✓':'✗') : '—' }}
                                </span>
                            @endif

                            {{-- Tombol User --}}
                            @if($canInputUser)
                                <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;"
                                    data-bs-toggle="modal" data-bs-target="#modalHasil{{ $userIv->id }}">
                                    👥 Hasil User
                                </button>
                            @else
                                <span class="btn btn-sm disabled" style="background:#F1F5F9;color:#CBD5E1;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;cursor:default;">
                                    👥 User {{ $userRes ? ($userRes->recommendation==='pass'?'✓':'✗') : '—' }}
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div style="font-size:32px;">📅</div>
                        <div style="font-size:13px;color:#64748B;margin-top:8px;">Belum ada kandidat dalam proses interview</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($activeApplications,'hasPages') && $activeApplications->hasPages())
    <div class="card-footer">{{ $activeApplications->links() }}</div>
    @endif
</div>

{{-- ═══ MODAL JADWALKAN HR ═══ --}}
<div class="modal fade" id="modalJadwalHR" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#312E81,#4F46E5);border-radius:16px 16px 0 0;padding:20px 24px;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-calendar-plus me-2"></i>Jadwalkan HR Interview</h5>
                    <div style="color:rgba(255,255,255,.7);font-size:13px;margin-top:4px;">Tahap 1 — Wajib dilakukan sebelum User Interview</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hrd.interview.schedule') }}">
                @csrf
                <input type="hidden" name="interview_type" value="hr">
                <input type="hidden" name="application_id" id="hr_app_id">
                <div class="modal-body p-4">
                    <div class="p-3 rounded-3 mb-4 d-flex align-items-center gap-3" style="background:#EEF2FF;border:1px solid #C7D2FE;">
                        <div id="hr_avatar" style="width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,#4F46E5,#7C3AED);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;flex-shrink:0;"></div>
                        <div>
                            <div style="font-weight:700;font-size:15px;" id="hr_name"></div>
                            <div style="font-size:13px;color:#6366F1;" id="hr_job"></div>
                            <div style="font-size:12px;color:#64748B;"><i class="bi bi-envelope me-1"></i><span id="hr_email"></span></div>
                        </div>
                        <div class="ms-auto"><span style="background:#EDE9FE;color:#6D28D9;font-size:12px;font-weight:700;padding:5px 14px;border-radius:20px;">🧑‍💼 HR Interview</span></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Tanggal & Waktu <span class="text-danger">*</span></label><input type="datetime-local" name="scheduled_at" class="form-control" required min="{{ now()->format('Y-m-d\TH:i') }}"></div>
                        <div class="col-12">@include('hrd.nonstaff._location-picker', ['idx' => 'legacy-iv-hr'])</div>
                        <div class="col-12"><label class="form-label fw-semibold">Catatan untuk Kandidat</label><textarea name="notes" class="form-control" rows="2" placeholder="Dokumen yang perlu dibawa, dress code, dll..."></textarea></div>
                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;border:2px dashed #E2E8F0;">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input type="checkbox" name="send_email" id="hr_email_chk" class="form-check-input" value="1" checked style="width:18px;height:18px;">
                                    <label for="hr_email_chk" style="cursor:pointer;font-size:13.5px;font-weight:700;"><i class="bi bi-envelope-fill text-primary me-2"></i>Kirim Email Notifikasi ke Kandidat</label>
                                </div>
                                <div class="mt-2 p-2 rounded-2" style="background:#EFF6FF;border:1px solid #BFDBFE;font-size:12px;color:#1E40AF;">
                                    <strong>Kepada:</strong> <span id="hr_email_to">-</span> &nbsp;|&nbsp; <strong>Subject:</strong> 📅 Undangan HR Interview
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#4F46E5;color:#fff;border-radius:10px;"><i class="bi bi-calendar-check me-2"></i>Jadwalkan HR Interview</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══ MODAL JADWALKAN USER ═══ --}}
<div class="modal fade" id="modalJadwalUser" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#064E3B,#059669);border-radius:16px 16px 0 0;padding:20px 24px;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-calendar-plus me-2"></i>Jadwalkan User Interview</h5>
                    <div style="color:rgba(255,255,255,.7);font-size:13px;margin-top:4px;">Tahap 2 — Kandidat sudah lulus HR Interview ✅</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hrd.interview.schedule-user') }}">
                @csrf
                <input type="hidden" name="application_id" id="user_app_id">
                <div class="modal-body p-4">
                    <div class="p-3 rounded-3 mb-4 d-flex align-items-center gap-3" style="background:#ECFDF5;border:1px solid #A7F3D0;">
                        <div id="user_avatar" style="width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,#059669,#0D9488);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;flex-shrink:0;"></div>
                        <div>
                            <div style="font-weight:700;font-size:15px;" id="user_name"></div>
                            <div style="font-size:13px;color:#059669;" id="user_job"></div>
                            <div style="font-size:12px;color:#64748B;"><i class="bi bi-envelope me-1"></i><span id="user_email"></span></div>
                        </div>
                        <div class="ms-auto"><span style="background:#D1FAE5;color:#065F46;font-size:12px;font-weight:700;padding:5px 14px;border-radius:20px;">✅ Lulus HR</span></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Tanggal & Waktu <span class="text-danger">*</span></label><input type="datetime-local" name="scheduled_at" class="form-control" required min="{{ now()->format('Y-m-d\TH:i') }}"></div>
                        <div class="col-12">@include('hrd.nonstaff._location-picker', ['idx' => 'legacy-iv-user'])</div>
                        <div class="col-12"><label class="form-label fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;border:2px dashed #E2E8F0;">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input type="checkbox" name="send_email" id="user_email_chk" class="form-check-input" value="1" checked style="width:18px;height:18px;">
                                    <label for="user_email_chk" style="cursor:pointer;font-size:13.5px;font-weight:700;"><i class="bi bi-envelope-fill text-success me-2"></i>Kirim Email Notifikasi ke Kandidat</label>
                                </div>
                                <div class="mt-2 p-2 rounded-2" style="background:#ECFDF5;border:1px solid #A7F3D0;font-size:12px;color:#065F46;">
                                    <strong>Kepada:</strong> <span id="user_email_to">-</span> &nbsp;|&nbsp; <strong>Subject:</strong> 📅 Undangan User Interview
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#059669;color:#fff;border-radius:10px;"><i class="bi bi-calendar-check me-2"></i>Jadwalkan User Interview</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══ MODAL INPUT HASIL (per interview) ═══ --}}
@foreach($activeApplications as $app)
    @foreach($app->interviews as $iv)
    @if($iv->status === 'scheduled')
    @php $isHR = $iv->interview_type === 'hr'; @endphp
    <div class="modal fade" id="modalHasil{{ $iv->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0" style="border-radius:16px;">
                <div class="modal-header border-0" style="background:{{ $isHR ? 'linear-gradient(135deg,#312E81,#4F46E5)' : 'linear-gradient(135deg,#064E3B,#059669)' }};border-radius:16px 16px 0 0;padding:16px 22px;">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0">📝 Hasil {{ $isHR ? '🧑‍💼 HR' : '👥 User' }} Interview</h5>
                        <div style="color:rgba(255,255,255,.7);font-size:12px;margin-top:2px;">
                            {{ $app->user->name }} — {{ \Carbon\Carbon::parse($iv->scheduled_at)->format('d M Y, H:i') }} WIB
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('hrd.interview.result', $iv) }}">@csrf
                    <div class="modal-body p-4">
                        {{-- Rekomendasi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rekomendasi <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach(['pass'=>['✅','Lulus','#059669','#D1FAE5'],'hold'=>['⏸','Hold','#D97706','#FEF3C7'],'fail'=>['❌','Tidak Lulus','#DC2626','#FEE2E2']] as $val=>$r)
                                <div class="col-4">
                                    <label class="d-block text-center p-3 rounded-3" style="border:2px solid #E5E7EB;cursor:pointer;" id="rec_{{ $iv->id }}_{{ $val }}"
                                        onclick="pilihRec('{{ $iv->id }}','{{ $val }}','{{ $r[2] }}','{{ $r[3] }}')">
                                        <input type="radio" name="recommendation" value="{{ $val }}" style="display:none;" required>
                                        <div style="font-size:20px;">{{ $r[0] }}</div>
                                        <div style="font-size:12px;font-weight:700;color:{{ $r[2] }};margin-top:4px;">{{ $r[1] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        {{-- Skor --}}
                        <div class="row g-2 mb-3">
                            <div class="col-4"><label class="form-label fw-semibold" style="font-size:12px;">Komunikasi</label><input type="number" name="communication_score" class="form-control form-control-sm" min="0" max="100" placeholder="0–100"></div>
                            <div class="col-4"><label class="form-label fw-semibold" style="font-size:12px;">Teknikal</label><input type="number" name="technical_score" class="form-control form-control-sm" min="0" max="100" placeholder="0–100"></div>
                            <div class="col-4"><label class="form-label fw-semibold" style="font-size:12px;">Attitude</label><input type="number" name="attitude_score" class="form-control form-control-sm" min="0" max="100" placeholder="0–100"></div>
                        </div>
                        <div class="mb-3"><label class="form-label fw-semibold">Total Skor <span class="text-danger">*</span></label><input type="number" name="total_score" class="form-control" min="0" max="100" required placeholder="0–100"></div>
                        <div><label class="form-label fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="3" placeholder="Ringkasan hasil interview (opsional)..."></textarea></div>
                        {{-- Info lanjutan --}}
                        <div class="mt-3 p-3 rounded-3" style="background:{{ $isHR ? '#EEF2FF' : '#ECFDF5' }};border:1px solid {{ $isHR ? '#C7D2FE' : '#A7F3D0' }};font-size:12px;color:{{ $isHR ? '#4338CA' : '#065F46' }};">
                            <i class="bi bi-info-circle me-2"></i>
                            @if($isHR)
                                Jika <strong>Lulus</strong> → kandidat akan pindah ke panel <strong>User Interview</strong> untuk dijadwalkan.
                            @else
                                Jika <strong>Lulus</strong> → kandidat akan diarahkan ke tahap <strong>Medical Check Up (MCU)</strong>.
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn fw-bold px-4" style="background:{{ $isHR ? '#4F46E5' : '#059669' }};color:#fff;border-radius:10px;">
                            <i class="bi bi-check2 me-2"></i>Simpan Hasil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @endforeach
@endforeach

@push('scripts')
<script>
function bukaModalHR(appId, name, email, job) {
    document.getElementById('hr_app_id').value    = appId;
    document.getElementById('hr_avatar').textContent = name.charAt(0).toUpperCase();
    document.getElementById('hr_name').textContent   = name;
    document.getElementById('hr_job').textContent    = job;
    document.getElementById('hr_email').textContent  = email || '-';
    document.getElementById('hr_email_to').textContent = email || '-';
    const ok = email && email.includes('@');
    document.getElementById('hr_email_chk').disabled = !ok;
    document.getElementById('hr_email_chk').checked  = ok;
    new bootstrap.Modal(document.getElementById('modalJadwalHR')).show();
}

function bukaModalUser(appId, name, email, job) {
    document.getElementById('user_app_id').value    = appId;
    document.getElementById('user_avatar').textContent = name.charAt(0).toUpperCase();
    document.getElementById('user_name').textContent   = name;
    document.getElementById('user_job').textContent    = job;
    document.getElementById('user_email').textContent  = email || '-';
    document.getElementById('user_email_to').textContent = email || '-';
    const ok = email && email.includes('@');
    document.getElementById('user_email_chk').disabled = !ok;
    document.getElementById('user_email_chk').checked  = ok;
    new bootstrap.Modal(document.getElementById('modalJadwalUser')).show();
}

function pilihRec(ivId, val, color, bg) {
    ['pass','hold','fail'].forEach(v => {
        const el = document.getElementById('rec_' + ivId + '_' + v);
        if (el) { el.style.borderColor = '#E5E7EB'; el.style.background = '#fff'; }
    });
    const sel = document.getElementById('rec_' + ivId + '_' + val);
    if (sel) {
        sel.style.borderColor = color;
        sel.style.background  = bg;
        sel.querySelector('input').checked = true;
    }
}
</script>
@endpush
@endsection
