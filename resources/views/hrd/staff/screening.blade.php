@extends('layouts.app')
@section('title','Pre Screening Staff')
@section('page-title','Pre Screening — Staff')

@section('content')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

{{-- Flow banner Staff --}}
<div class="d-flex align-items-center gap-0 mb-4 p-3 rounded-3 overflow-auto" style="background:#F8FAFC;border:1.5px solid #E2E8F0;white-space:nowrap;">
    @foreach([
        ['Pre Screening','bi-funnel-fill','#2563EB','#DBEAFE',true],
        ['Interview HR & User','bi-camera-video-fill','#7C3AED','#EDE9FE',false],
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

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div><i class="bi bi-funnel-fill me-2 text-primary"></i>Lamaran Staff — Menunggu Pre Screening</div>
        <span style="background:#DBEAFE;color:#1D4ED8;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $applications->count() }} lamaran</span>
    </div>
    <div class="card-body p-0">
        <table id="dt-staff-screen-old" data-datatable data-no-sort="4" class="table mb-0 align-middle w-100">
            <thead><tr>
                <th style="padding:12px 16px;">Kandidat</th>
                <th>Posisi</th>
                <th>Departemen</th>
                <th>Tanggal Lamar</th>
                <th style="text-align:center;">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td style="padding:12px 16px;">
                        <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                        <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:500;">{{ $app->job->title ?? '-' }}</div>
                        <span style="background:#D1FAE5;color:#065F46;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:20px;">Staff</span>
                    </td>
                    <td style="font-size:13px;color:#64748B;">{{ $app->job->department->name ?? '-' }}</td>
                    <td style="font-size:13px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
                    <td style="text-align:center;">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('hrd.staff.screening.show', $app) }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:12px;">
                                <i class="bi bi-eye me-1"></i>Review
                            </a>
                            <button class="btn btn-sm btn-outline-success" style="border-radius:8px;font-size:12px;"
                                onclick="bukaHasil({{ $app->id }})"><i class="bi bi-check2-circle me-1"></i>Input</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5">
                    <div style="font-size:28px;">🎉</div>
                    <div style="font-size:13px;color:#64748B;margin-top:8px;">Semua lamaran staff sudah diproses</div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Pagination handled by DataTables --}}
</div>

{{-- Modal Input Hasil --}}
<div class="modal fade" id="modalHasil" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);border-radius:16px 16px 0 0;padding:18px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0">📋 Hasil Pre Screening Staff</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formHasil">@csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Rekomendasi</label>
                            <div class="row g-2">
                                @foreach([['pass','Lulus','✅','#D1FAE5','#059669'],['hold','Tunda','⏸️','#FEF3C7','#D97706'],['fail','Tidak Lulus','❌','#FEE2E2','#DC2626']] as [$v,$l,$e,$bg,$c])
                                <div class="col-4">
                                    <label class="d-block text-center p-3 rounded-3" style="border:2px solid #E5E7EB;cursor:pointer;" id="rec_{{ $v }}" onclick="pilihRec('{{ $v }}','{{ $bg }}','{{ $c }}')">
                                        <input type="radio" name="recommendation" value="{{ $v }}" style="display:none;">
                                        <div style="font-size:22px;">{{ $e }}</div>
                                        <div style="font-size:12px;font-weight:700;color:{{ $c }};margin-top:4px;">{{ $l }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12"><label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Catatan screening..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#2563EB;color:#fff;border-radius:10px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bukaHasil(id) {
    document.getElementById('formHasil').action = '/hrd/staff/screening/' + id;
    new bootstrap.Modal(document.getElementById('modalHasil')).show();
}
function pilihRec(v, bg, c) {
    ['pass','hold','fail'].forEach(x => {
        const el = document.getElementById('rec_' + x);
        el.style.borderColor = '#E5E7EB'; el.style.background = '#fff';
        el.querySelector('input').checked = false;
    });
    const sel = document.getElementById('rec_' + v);
    sel.style.borderColor = c; sel.style.background = bg;
    sel.querySelector('input').checked = true;
}
</script>
@endpush
@endsection
