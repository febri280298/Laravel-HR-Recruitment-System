@extends('layouts.app')
@section('title','Psikotest CBT')
@section('page-title','Psikotest CBT')

@section('content')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

{{-- ═══ STATS ═══ --}}
<div class="row g-3 mb-4">
    @php
    $total    = $sessions->total();
    $pending  = $sessions->getCollection()->where('status','pending')->count();
    $inProg   = $sessions->getCollection()->where('status','in_progress')->count();
    $done     = $sessions->getCollection()->where('status','completed')->count();
    $passed   = $sessions->getCollection()->where('result','pass')->count();
    @endphp
    @foreach([['Total','bi-list-check',$total,'#DBEAFE','#2563EB'],['Menunggu','bi-hourglass',$pending,'#FEF3C7','#D97706'],['Dikerjakan','bi-activity',$inProg,'#EDE9FE','#7C3AED'],['Selesai','bi-check-circle',$done,'#D1FAE5','#059669']] as $s)
    <div class="col-6 col-md-3">
        <div class="card text-center p-3" style="border-radius:12px;">
            <i class="bi {{ $s[1] }}" style="font-size:22px;color:{{ $s[4] }};"></i>
            <div style="font-size:26px;font-weight:800;color:{{ $s[4] }};margin:4px 0;">{{ $s[2] }}</div>
            <div style="font-size:12px;color:#64748B;">{{ $s[0] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- ═══ PANEL ASSIGN ═══ --}}
    <div class="col-lg-4">
        <div class="card h-100" style="border:2px solid #DDD6FE;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#F5F3FF;border-color:#DDD6FE;">
                <div class="d-flex align-items-center gap-2">
                    <span style="width:30px;height:30px;border-radius:8px;background:#7C3AED;display:flex;align-items:center;justify-content:center;font-size:14px;">🧠</span>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#4C1D95;">Assign Psikotest</div>
                        <div style="font-size:11px;color:#7C3AED;">Kandidat siap dites</div>
                    </div>
                </div>
                <span style="background:#7C3AED;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyApps->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($readyApps as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#2563EB);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;flex-shrink:0;">{{ substr($app->user->name??'?',0,1) }}</div>
                        <div>
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#7C3AED;">{{ $app->job->title??'-' }}</div>
                        </div>
                    </div>
                    <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                        onclick="bukaAssign({{ $app->id }},'{{ addslashes($app->user->name) }}','{{ addslashes($app->job->title??'-') }}')">
                        <i class="bi bi-send me-1"></i>Assign
                    </button>
                </div>
                @empty
                <div class="text-center py-4"><div style="font-size:28px;">⏳</div><div style="font-size:12px;color:#64748B;margin-top:6px;">Belum ada kandidat siap psikotest</div></div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══ TABEL SESI ═══ --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-table me-2 text-primary"></i>Daftar Sesi Psikotest</div>
            <div class="card-body p-0">
                <table class="table mb-0 align-middle">
                    <thead><tr><th style="padding:12px 16px;">Kandidat</th><th>Paket</th><th>Status</th><th>Skor</th><th style="text-align:center;">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($sessions as $s)
                        @php
                            $stMap=['pending'=>['⏳ Menunggu','#FEF3C7','#92400E'],'in_progress'=>['🔄 Berlangsung','#DBEAFE','#1D4ED8'],'completed'=>['✅ Selesai','#D1FAE5','#065F46'],'expired'=>['❌ Kadaluarsa','#FEE2E2','#991B1B']];
                            $st=$stMap[$s->status]??['—','#F1F5F9','#475569'];
                            $resMap=['pass'=>['Lulus','#D1FAE5','#065F46'],'fail'=>['Tidak Lulus','#FEE2E2','#991B1B'],'pending'=>['—','#F1F5F9','#94A3B8']];
                            $res=$resMap[$s->result]??['—','#F1F5F9','#94A3B8'];
                        @endphp
                        <tr>
                            <td style="padding:12px 16px;">
                                <div style="font-size:13.5px;font-weight:600;">{{ $s->application->user->name??'-' }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $s->application->job->title??'-' }}</div>
                            </td>
                            <td>
                                <div style="font-size:13px;font-weight:500;">{{ $s->package->title??'-' }}</div>
                                <div style="font-size:11px;color:#64748B;">{{ $s->package->duration_minutes??'-' }} menit · Lulus {{ $s->package->passing_score??'-' }}%</div>
                            </td>
                            <td><span style="background:{{ $st[1] }};color:{{ $st[2] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ $st[0] }}</span></td>
                            <td>
                                @if($s->score !== null)
                                    <div style="font-size:14px;font-weight:700;color:{{ $s->score>=$s->package->passing_score?'#059669':'#DC2626' }};">{{ $s->score }}%</div>
                                    <span style="background:{{ $res[1] }};color:{{ $res[2] }};font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $res[0] }}</span>
                                @else
                                    <span style="color:#CBD5E1;font-size:12px;">—</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('hrd.psikotest.show',$s) }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:11px;"><i class="bi bi-eye"></i></a>
                                    @if($s->status === 'completed' && $s->result === 'pending')
                                    <button class="btn btn-sm btn-outline-success" style="border-radius:8px;font-size:11px;" onclick="inputHasil({{ $s->id }},{{ $s->score??0 }})"><i class="bi bi-pencil"></i></button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-5"><div style="font-size:28px;">📊</div><div style="font-size:13px;color:#64748B;margin-top:8px;">Belum ada sesi psikotest</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sessions->hasPages())<div class="card-footer">{{ $sessions->links() }}</div>@endif
        </div>
    </div>
</div>

{{-- Modal Assign --}}
<div class="modal fade" id="modalAssign" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:16px 16px 0 0;padding:18px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0">🧠 Assign Psikotest</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hrd.psikotest.assign') }}">@csrf
                <input type="hidden" name="application_id" id="assign_app_id">
                <div class="modal-body p-4">
                    <div class="p-3 rounded-3 mb-3" style="background:#F5F3FF;border:1px solid #DDD6FE;">
                        <div style="font-size:14px;font-weight:700;" id="assign_name"></div>
                        <div style="font-size:12.5px;color:#7C3AED;" id="assign_job"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Paket Psikotest <span class="text-danger">*</span></label>
                        <select name="package_id" class="form-select" required>
                            <option value="">-- Pilih Paket --</option>
                            @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->title }} ({{ $pkg->category_label }} · {{ $pkg->duration_minutes }}min · Lulus {{ $pkg->passing_score }}%)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Batas Waktu Pengerjaan <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="expires_at" class="form-control" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                        <div style="font-size:11.5px;color:#64748B;margin-top:4px;">Kandidat harus menyelesaikan test sebelum waktu ini</div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#7C3AED;color:#fff;border-radius:10px;"><i class="bi bi-send me-2"></i>Assign Test</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Input Hasil --}}
<div class="modal fade" id="modalHasil" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#064E3B,#059669);border-radius:16px 16px 0 0;padding:18px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0">📝 Input Hasil Psikotest</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formHasil">@csrf @method('PATCH')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Skor Total (0-100)</label><input type="number" name="score" id="hasil_score" class="form-control" min="0" max="100" required></div>
                        <div class="col-12"><label class="form-label fw-semibold">Hasil Akhir</label>
                            <div class="row g-2">
                                <div class="col-6"><label class="d-block text-center p-3 rounded-3" style="border:2px solid #E5E7EB;cursor:pointer;" id="res_pass" onclick="pilihHasil('pass')"><input type="radio" name="result" value="pass" style="display:none;"><div style="font-size:22px;">✅</div><div style="font-size:12.5px;font-weight:700;color:#059669;">Lulus</div></label></div>
                                <div class="col-6"><label class="d-block text-center p-3 rounded-3" style="border:2px solid #E5E7EB;cursor:pointer;" id="res_fail" onclick="pilihHasil('fail')"><input type="radio" name="result" value="fail" style="display:none;"><div style="font-size:22px;">❌</div><div style="font-size:12.5px;font-weight:700;color:#DC2626;">Tidak Lulus</div></label></div>
                            </div>
                        </div>
                        <div class="col-12"><label class="form-label fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2" placeholder="Catatan evaluasi..."></textarea></div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#059669;color:#fff;border-radius:10px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bukaAssign(id, name, job) {
    document.getElementById('assign_app_id').value = id;
    document.getElementById('assign_name').textContent = name;
    document.getElementById('assign_job').textContent  = job;
    new bootstrap.Modal(document.getElementById('modalAssign')).show();
}
function inputHasil(id, score) {
    document.getElementById('formHasil').action = '/hrd/psikotest/' + id + '/result';
    document.getElementById('hasil_score').value = score;
    new bootstrap.Modal(document.getElementById('modalHasil')).show();
}
function pilihHasil(val) {
    ['pass','fail'].forEach(v => {
        const el = document.getElementById('res_' + v);
        el.style.borderColor = v===val ? (v==='pass'?'#059669':'#DC2626') : '#E5E7EB';
        el.style.background  = v===val ? (v==='pass'?'#D1FAE5':'#FEE2E2') : '#fff';
        el.querySelector('input').checked = v===val;
    });
}
</script>
@endpush
@endsection
