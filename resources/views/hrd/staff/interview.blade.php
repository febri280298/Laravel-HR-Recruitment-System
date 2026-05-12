@extends('layouts.app')
@section('title','Interview Staff')
@section('page-title','Interview HR & User — Staff')

@section('content')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

{{-- Flow banner --}}
<div class="d-flex align-items-center gap-0 mb-4 p-3 rounded-3 overflow-auto" style="background:#F8FAFC;border:1.5px solid #E2E8F0;white-space:nowrap;">
    @foreach([
        ['Pre Screening','bi-funnel-fill','#2563EB','#DBEAFE',false],
        ['Interview HR & User','bi-camera-video-fill','#7C3AED','#EDE9FE',true],
        ['Assessment','bi-journal-check','#D97706','#FEF3C7',false],
        ['MCU','bi-heart-pulse-fill','#059669','#D1FAE5',false],
        ['Offering Letter','bi-envelope-paper-fill','#9333EA','#FDF4FF',false],
        ['Kontrak','bi-file-earmark-check-fill','#DC2626','#FEE2E2',false],
    ] as $i => [$label,$icon,$color,$bg,$active])
    <div class="d-flex align-items-center">
        <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-2" style="background:{{ $active ? $bg : 'transparent' }};{{ $active ? 'border:1.5px solid '.$color.';' : '' }}">
            <i class="bi {{ $icon }}" style="font-size:14px;color:{{ $active ? $color : '#94A3B8' }};"></i>
            <span style="font-size:12.5px;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? $color : '#94A3B8' }};">{{ $label }}</span>
        </div>
        @if($i < 5)<i class="bi bi-chevron-right" style="color:#CBD5E1;font-size:11px;margin:0 2px;"></i>@endif
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    {{-- Panel Siap HR Interview --}}
    <div class="col-lg-5">
        <div class="card h-100" style="border:2px solid #DDD6FE;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#F5F3FF;border-color:#DDD6FE;">
                <div class="d-flex align-items-center gap-2">
                    <span style="width:30px;height:30px;border-radius:8px;background:#7C3AED;display:flex;align-items:center;justify-content:center;font-size:13px;">🧑‍💼</span>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#4C1D95;">Siap HR Interview</div>
                        <div style="font-size:11px;color:#7C3AED;">Lulus pre screening</div>
                    </div>
                </div>
                <span style="background:#7C3AED;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyForHR->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($readyForHR as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#4C1D95);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        <div>
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#7C3AED;">{{ $app->job->title ?? '-' }}</div>
                        </div>
                    </div>
                    <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                        onclick="jadwalHR({{ $app->id }},'{{ addslashes($app->user->name) }}')">
                        <i class="bi bi-calendar-plus me-1"></i>Jadwal
                    </button>
                </div>
                @empty
                <div class="text-center py-4"><div style="font-size:28px;">⏳</div><div style="font-size:12px;color:#64748B;margin-top:6px;">Belum ada kandidat</div></div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Panel Siap User Interview --}}
    <div class="col-lg-7">
        <div class="card h-100" style="border:2px solid #BBF7D0;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#F0FDF4;border-color:#BBF7D0;">
                <div class="d-flex align-items-center gap-2">
                    <span style="width:30px;height:30px;border-radius:8px;background:#059669;display:flex;align-items:center;justify-content:center;font-size:13px;">👥</span>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#064E3B;">Siap User Interview</div>
                        <div style="font-size:11px;color:#059669;">Lulus HR Interview</div>
                    </div>
                </div>
                <span style="background:#059669;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyForUser->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($readyForUser as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#059669,#064E3B);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                        <div>
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#059669;">{{ $app->job->title ?? '-' }}</div>
                        </div>
                    </div>
                    <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                        onclick="jadwalUser({{ $app->id }},'{{ addslashes($app->user->name) }}')">
                        <i class="bi bi-calendar-plus me-1"></i>Jadwal User
                    </button>
                </div>
                @empty
                <div class="text-center py-4"><div style="font-size:28px;">⏳</div><div style="font-size:12px;color:#64748B;margin-top:6px;">Belum ada kandidat</div></div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Tabel Semua Interview Staff --}}
<div class="card">
    <div class="card-header"><i class="bi bi-table me-2 text-primary"></i>Semua Interview Staff Aktif</div>
    <div class="card-body p-0">
        <table id="dt-staff-iv-all" data-datatable data-no-sort="4" class="table mb-0 align-middle w-100">
            <thead><tr>
                <th style="padding:12px 16px;">Kandidat</th>
                <th>Posisi</th>
                <th>HR Interview</th>
                <th>User Interview</th>
                <th style="text-align:center;">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($activeApplications as $app)
                @php
                    $hrInt   = $app->interviews->where('interview_type','hr')->first();
                    $userInt = $app->interviews->where('interview_type','user')->first();
                    $hrRes   = $hrInt?->results?->first();
                    $userRes = $userInt?->results?->first();
                    $stMap   = ['scheduled'=>['#FEF3C7','#D97706','Dijadwal'],'completed'=>['#D1FAE5','#065F46','Selesai']];
                    $rrMap   = ['pass'=>['#D1FAE5','#065F46','✓ Lulus'],'fail'=>['#FEE2E2','#DC2626','✗ Gagal']];
                @endphp
                <tr>
                    <td style="padding:12px 16px;">
                        <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-size:13px;">{{ $app->job->title ?? '-' }}</div>
                        <span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px;">Staff</span>
                    </td>
                    <td>
                        @if($hrInt)
                            <div style="font-size:12px;color:#64748B;margin-bottom:3px;">{{ $hrInt->scheduled_at?->format('d M H:i') }}</div>
                            @if($hrRes)
                                <span style="background:{{ $rrMap[$hrRes->recommendation][0] }};color:{{ $rrMap[$hrRes->recommendation][1] }};font-size:11px;font-weight:700;padding:2px 9px;border-radius:20px;">{{ $rrMap[$hrRes->recommendation][2] }}</span>
                            @else
                                <button class="btn btn-sm" style="background:#EDE9FE;color:#7C3AED;border-radius:8px;font-size:11px;padding:3px 10px;" onclick="inputHasil({{ $hrInt->id }})">Input Hasil</button>
                            @endif
                        @else<span style="color:#CBD5E1;font-size:12px;">—</span>@endif
                    </td>
                    <td>
                        @if($userInt)
                            <div style="font-size:12px;color:#64748B;margin-bottom:3px;">{{ $userInt->scheduled_at?->format('d M H:i') }}</div>
                            @if($userRes)
                                <span style="background:{{ $rrMap[$userRes->recommendation][0] }};color:{{ $rrMap[$userRes->recommendation][1] }};font-size:11px;font-weight:700;padding:2px 9px;border-radius:20px;">{{ $rrMap[$userRes->recommendation][2] }}</span>
                            @else
                                <button class="btn btn-sm" style="background:#D1FAE5;color:#059669;border-radius:8px;font-size:11px;padding:3px 10px;" onclick="inputHasil({{ $userInt->id }})">Input Hasil</button>
                            @endif
                        @else<span style="color:#CBD5E1;font-size:12px;">—</span>@endif
                    </td>
                    <td style="text-align:center;"></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5"><div style="font-size:13px;color:#94A3B8;">Belum ada interview staff aktif</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Jadwal HR --}}
<div class="modal fade" id="modalJadwalHR" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0" style="border-radius:16px;">
        <div class="modal-header border-0" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:16px 16px 0 0;padding:18px 24px;">
            <h5 class="modal-title fw-bold text-white mb-0">🧑‍💼 Jadwal HR Interview Staff</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('hrd.staff.interview.schedule') }}">@csrf
            <input type="hidden" name="application_id" id="hr_app_id">
            <div class="modal-body p-4">
                <div class="p-3 rounded-3 mb-3" style="background:#F5F3FF;border:1px solid #DDD6FE;">
                    <div style="font-size:14px;font-weight:700;" id="hr_name"></div>
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Tanggal & Waktu</label><input type="datetime-local" name="scheduled_at" class="form-control" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"></div>
                <div class="mb-3">@include('hrd.nonstaff._location-picker', ['idx' => 'staff-legacy-hr'])</div>
                <div><label class="form-label fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn fw-bold px-4" style="background:#7C3AED;color:#fff;border-radius:10px;">Simpan Jadwal</button>
            </div>
        </form>
    </div></div>
</div>

{{-- Modal Jadwal User --}}
<div class="modal fade" id="modalJadwalUser" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0" style="border-radius:16px;">
        <div class="modal-header border-0" style="background:linear-gradient(135deg,#064E3B,#059669);border-radius:16px 16px 0 0;padding:18px 24px;">
            <h5 class="modal-title fw-bold text-white mb-0">👥 Jadwal User Interview Staff</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('hrd.staff.interview.schedule-user') }}">@csrf
            <input type="hidden" name="application_id" id="user_app_id">
            <div class="modal-body p-4">
                <div class="p-3 rounded-3 mb-3" style="background:#F0FDF4;border:1px solid #BBF7D0;">
                    <div style="font-size:14px;font-weight:700;" id="user_name"></div>
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Tanggal & Waktu</label><input type="datetime-local" name="scheduled_at" class="form-control" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"></div>
                <div>@include('hrd.nonstaff._location-picker', ['idx' => 'staff-legacy-user'])</div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn fw-bold px-4" style="background:#059669;color:#fff;border-radius:10px;">Simpan Jadwal</button>
            </div>
        </form>
    </div></div>
</div>

{{-- Modal Input Hasil --}}
<div class="modal fade" id="modalHasil" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0" style="border-radius:16px;">
        <div class="modal-header border-0" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);border-radius:16px 16px 0 0;padding:18px 24px;">
            <h5 class="modal-title fw-bold text-white mb-0">📝 Input Hasil Interview</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" id="formHasil">@csrf
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-12"><label class="form-label fw-semibold">Hasil</label>
                        <div class="row g-2">
                            @foreach([['pass','Lulus','✅','#D1FAE5','#059669'],['fail','Tidak Lulus','❌','#FEE2E2','#DC2626']] as [$v,$l,$e,$bg,$c])
                            <div class="col-6">
                                <label class="d-block text-center p-3 rounded-3" style="border:2px solid #E5E7EB;cursor:pointer;" id="r_{{ $v }}" onclick="pilihRes('{{ $v }}','{{ $bg }}','{{ $c }}')">
                                    <input type="radio" name="recommendation" value="{{ $v }}" style="display:none;">
                                    <div style="font-size:22px;">{{ $e }}</div>
                                    <div style="font-size:12.5px;font-weight:700;color:{{ $c }};margin-top:4px;">{{ $l }}</div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12"><label class="form-label fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn fw-bold px-4" style="background:#2563EB;color:#fff;border-radius:10px;">Simpan</button>
            </div>
        </form>
    </div></div>
</div>

@push('scripts')
<script>
function jadwalHR(id, name) {
    document.getElementById('hr_app_id').value = id;
    document.getElementById('hr_name').textContent = name;
    new bootstrap.Modal(document.getElementById('modalJadwalHR')).show();
}
function jadwalUser(id, name) {
    document.getElementById('user_app_id').value = id;
    document.getElementById('user_name').textContent = name;
    new bootstrap.Modal(document.getElementById('modalJadwalUser')).show();
}
function inputHasil(id) {
    document.getElementById('formHasil').action = '/hrd/staff/interview/' + id + '/result';
    new bootstrap.Modal(document.getElementById('modalHasil')).show();
}
function pilihRes(v, bg, c) {
    ['pass','fail'].forEach(x => {
        const el = document.getElementById('r_' + x);
        el.style.borderColor = '#E5E7EB'; el.style.background = '#fff';
        el.querySelector('input').checked = false;
    });
    const sel = document.getElementById('r_' + v);
    sel.style.borderColor = c; sel.style.background = bg;
    sel.querySelector('input').checked = true;
}
</script>
@endpush
@endsection
