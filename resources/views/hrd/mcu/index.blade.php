@extends('layouts.app')
@section('title','Medical Check Up')
@section('page-title','Medical Check Up')

@section('content')

@if(session('success'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;">
    <i class="bi bi-check-circle-fill" style="font-size:18px;"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;">
    <i class="bi bi-x-circle-fill" style="font-size:18px;"></i> {{ session('error') }}
</div>
@endif

{{-- ═══ FLOW BANNER ═══ --}}
<div class="card mb-4" style="border:none;background:linear-gradient(135deg,#134E4A,#0F766E);border-radius:16px;">
    <div class="card-body py-4">
        <div class="d-flex align-items-center justify-content-center gap-0" style="flex-wrap:wrap;">
            @foreach([
                ['📋','Screening','Lolos seleksi','rgba(255,255,255,.15)','rgba(255,255,255,.4)','#fff'],
                ['🧑‍💼','HR Interview','Tahap 1','rgba(255,255,255,.1)','rgba(255,255,255,.3)','rgba(255,255,255,.7)'],
                ['👥','User Interview','Tahap 2','rgba(255,255,255,.1)','rgba(255,255,255,.3)','rgba(255,255,255,.7)'],
                ['🏥','Medical Check Up','Sedang di sini','rgba(20,184,166,.4)','#2DD4BF','#fff'],
                ['📊','Assessment','Setelah MCU lulus','rgba(255,255,255,.1)','rgba(255,255,255,.3)','rgba(255,255,255,.7)'],
            ] as $i => $s)
            @if($i > 0)<div style="color:rgba(255,255,255,.3);font-size:20px;padding:0 6px;margin-bottom:20px;">›</div>@endif
            <div class="text-center" style="min-width:110px;">
                <div style="width:48px;height:48px;border-radius:50%;background:{{ $s[3] }};border:2px solid {{ $s[4] }};display:flex;align-items:center;justify-content:center;margin:0 auto 8px;font-size:20px;">{{ $s[0] }}</div>
                <div style="color:{{ $s[5] }};font-size:13px;font-weight:700;">{{ $s[1] }}</div>
                <div style="color:rgba(255,255,255,.5);font-size:11px;">{{ $s[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ═══ STATISTIK ═══ --}}
<div class="row g-3 mb-4">
    @foreach([
        ['Terjadwal','bi-calendar-check','#EFF6FF','#2563EB',$stats['scheduled']],
        ['Sedang Proses','bi-hourglass-split','#FEF3C7','#D97706',$stats['in_progress']],
        ['Selesai','bi-check-circle','#D1FAE5','#059669',$stats['completed']],
        ['Hasil Fit','bi-heart-pulse','#ECFDF5','#065F46',$stats['fit']],
        ['Hasil Unfit','bi-x-circle','#FEE2E2','#DC2626',$stats['unfit']],
    ] as $s)
    <div class="col">
        <div class="card text-center" style="border:none;border-radius:12px;">
            <div class="card-body py-3">
                <i class="bi {{ $s[1] }}" style="font-size:22px;color:{{ $s[3] }};"></i>
                <div style="font-size:26px;font-weight:800;color:{{ $s[3] }};margin:4px 0;">{{ $s[4] }}</div>
                <div style="font-size:12px;color:#64748B;font-weight:500;">{{ $s[0] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">

    {{-- ═══ PANEL KIRI: KANDIDAT SIAP MCU ═══ --}}
    <div class="col-lg-5">
        <div class="card h-100" style="border:2px solid #99F6E4;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#F0FDFA;border-color:#99F6E4;">
                <div class="d-flex align-items-center gap-2">
                    <span style="width:32px;height:32px;border-radius:8px;background:#0F766E;display:flex;align-items:center;justify-content:center;font-size:16px;">🏥</span>
                    <div>
                        <div style="font-size:14px;font-weight:700;color:#134E4A;">Siap Jadwal MCU</div>
                        <div style="font-size:11px;color:#0F766E;">Sudah lulus semua tahap interview</div>
                    </div>
                </div>
                <span style="background:#0F766E;color:#fff;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">
                    {{ $readyForMCU->count() }} Kandidat
                </span>
            </div>
            <div class="card-body p-0">
                @forelse($readyForMCU as $app)
                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#0F766E,#0891B2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:17px;flex-shrink:0;">
                            {{ substr($app->user->name??'?',0,1) }}
                        </div>
                        <div>
                            <div style="font-size:14px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:12px;color:#0F766E;font-weight:500;">{{ $app->job->title??'-' }}</div>
                            <div style="font-size:11px;color:#94A3B8;"><i class="bi bi-envelope me-1"></i>{{ $app->user->email??'Tidak ada email' }}</div>
                        </div>
                    </div>
                    <button class="btn btn-sm fw-bold" style="background:#0F766E;color:#fff;border-radius:8px;font-size:12px;padding:6px 14px;white-space:nowrap;"
                        onclick="bukaModal({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ $app->user->email }}', '{{ addslashes($app->job->title??'-') }}')">
                        <i class="bi bi-calendar-plus me-1"></i>Jadwalkan
                    </button>
                </div>
                @empty
                <div class="text-center py-5">
                    <div style="font-size:36px;margin-bottom:8px;">⏳</div>
                    <div style="font-size:13px;color:#64748B;">Belum ada kandidat yang siap MCU</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:4px;">Selesaikan tahap interview terlebih dahulu</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══ PANEL KANAN: DAFTAR MCU ═══ --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-clipboard2-pulse me-2 text-teal-600" style="color:#0F766E;"></i>Daftar Jadwal MCU</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Kandidat</th>
                                <th>Klinik</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Hasil</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mcuList as $mcu)
                            <tr>
                                <td>
                                    <div style="font-size:13.5px;font-weight:600;">{{ $mcu->application->user->name??'-' }}</div>
                                    <div style="font-size:11px;color:#6366F1;">{{ $mcu->application->job->title??'-' }}</div>
                                </td>
                                <td>
                                    <div style="font-size:13px;font-weight:500;">{{ $mcu->clinic_name??'-' }}</div>
                                    @if($mcu->clinic_phone)<div style="font-size:11px;color:#64748B;">{{ $mcu->clinic_phone }}</div>@endif
                                </td>
                                <td>
                                    <div style="font-size:13.5px;font-weight:600;color:#0F766E;">{{ $mcu->scheduled_date->format('d M Y') }}</div>
                                    @if($mcu->email_sent)
                                    <div style="font-size:10px;color:#059669;"><i class="bi bi-envelope-check me-1"></i>Email terkirim</div>
                                    @else
                                    <div style="font-size:10px;color:#94A3B8;"><i class="bi bi-envelope-x me-1"></i>Belum dikirim</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                    $sc=['scheduled'=>['#FEF3C7','#92400E'],'in_progress'=>['#DBEAFE','#1D4ED8'],'completed'=>['#D1FAE5','#065F46'],'cancelled'=>['#FEE2E2','#991B1B']];
                                    $c=$sc[$mcu->status]??['#F1F5F9','#475569'];
                                    @endphp
                                    <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">
                                        {{ $mcu->status_label }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                    $rc=['fit'=>['#D1FAE5','#065F46'],'fit_with_notes'=>['#FEF3C7','#92400E'],'unfit'=>['#FEE2E2','#991B1B'],'pending'=>['#F1F5F9','#475569']];
                                    $r=$rc[$mcu->result]??['#F1F5F9','#475569'];
                                    @endphp
                                    <span style="background:{{ $r[0] }};color:{{ $r[1] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">
                                        {{ $mcu->result_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if($mcu->status !== 'completed')
                                        <button class="btn btn-sm btn-outline-primary" style="font-size:11px;border-radius:6px;padding:3px 10px;"
                                            data-bs-toggle="modal" data-bs-target="#modalHasil{{ $mcu->id }}">
                                            <i class="bi bi-pencil"></i> Hasil
                                        </button>
                                        @endif
                                        @if($mcu->application->user->email && !$mcu->email_sent)
                                        <form method="POST" action="{{ route('hrd.mcu.resend-email', $mcu) }}">@csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" style="font-size:11px;border-radius:6px;padding:3px 10px;" title="Kirim Email">
                                                <i class="bi bi-envelope"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div style="font-size:32px;margin-bottom:8px;">🏥</div>
                                    <div style="font-size:13px;color:#64748B;">Belum ada jadwal MCU</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($mcuList->hasPages())
            <div class="card-footer">{{ $mcuList->links() }}</div>
            @endif
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- MODAL JADWALKAN MCU --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="modalJadwalMCU" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#134E4A,#0F766E);border-radius:16px 16px 0 0;padding:20px 24px;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0">🏥 Jadwalkan Medical Check Up</h5>
                    <div style="color:rgba(255,255,255,.7);font-size:13px;margin-top:4px;">Kandidat lulus interview — siap tahap MCU</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hrd.mcu.schedule') }}">
                @csrf
                <input type="hidden" name="application_id" id="mcu_app_id">
                <div class="modal-body p-4">

                    {{-- Info kandidat --}}
                    <div class="p-3 rounded-3 mb-4 d-flex align-items-center gap-3" style="background:#F0FDFA;border:1px solid #99F6E4;">
                        <div id="mcu_avatar" style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#0F766E,#0891B2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:20px;flex-shrink:0;"></div>
                        <div>
                            <div style="font-weight:700;font-size:15px;" id="mcu_name">-</div>
                            <div style="font-size:13px;color:#0F766E;" id="mcu_job">-</div>
                            <div style="font-size:12px;color:#64748B;"><i class="bi bi-envelope me-1"></i><span id="mcu_email">-</span></div>
                        </div>
                        <div class="ms-auto">
                            <span style="background:#CCFBF1;color:#134E4A;font-size:12px;font-weight:700;padding:6px 14px;border-radius:20px;">🏥 MCU</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal MCU <span class="text-danger">*</span></label>
                            <input type="date" name="scheduled_date" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Klinik / RS <span class="text-danger">*</span></label>
                            <input type="text" name="clinic_name" class="form-control" required placeholder="cth: RS Medistra / Klinik Prodia">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat Klinik</label>
                            <textarea name="clinic_address" class="form-control" rows="2" placeholder="Jl. Gatot Subroto No. 59, Jakarta Selatan..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telpon Klinik</label>
                            <input type="text" name="clinic_phone" class="form-control" placeholder="021-5299-5000">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan untuk Kandidat</label>
                            <textarea name="candidate_notes" class="form-control" rows="2" placeholder="Informasi persiapan MCU: puasa 8 jam, bawa KTP, dll..."></textarea>
                        </div>

                        {{-- EMAIL NOTIFIKASI --}}
                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;border:2px dashed #E2E8F0;">
                                <div class="form-check d-flex align-items-start gap-2">
                                    <input type="checkbox" name="send_email" id="mcu_send_email" class="form-check-input mt-1" value="1" checked style="width:18px;height:18px;">
                                    <label for="mcu_send_email" style="cursor:pointer;">
                                        <div style="font-size:14px;font-weight:700;"><i class="bi bi-envelope-fill text-primary me-2"></i>Kirim Email Notifikasi ke Kandidat</div>
                                        <div style="font-size:12.5px;color:#64748B;margin-top:2px;">Kandidat menerima email berisi jadwal & lokasi MCU</div>
                                    </label>
                                </div>
                                <div id="mcu_email_preview" class="mt-3 p-2 rounded-2" style="background:#F0FDFA;border:1px solid #99F6E4;">
                                    <div style="font-size:12px;color:#065F46;"><strong>Kepada:</strong> <span id="mcu_email_to">-</span> &nbsp;|&nbsp; <strong>Subject:</strong> 🏥 Jadwal Medical Check Up</div>
                                </div>
                                <div id="mcu_no_email" class="mt-3 p-2 rounded-2" style="background:#FEF3C7;border:1px solid #FDE68A;display:none;">
                                    <span style="font-size:12.5px;color:#92400E;"><i class="bi bi-exclamation-triangle me-1"></i>Kandidat tidak punya email — notifikasi tidak dapat dikirim</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#0F766E;color:#fff;border-radius:10px;">
                        <i class="bi bi-calendar-check me-2"></i>Jadwalkan MCU
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- MODAL INPUT HASIL MCU (per baris) --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
@foreach($mcuList as $mcu)
@if($mcu->status !== 'completed')
<div class="modal fade" id="modalHasil{{ $mcu->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:#F8FAFC;border-radius:16px 16px 0 0;">
                <div>
                    <h5 class="modal-title fw-bold">🏥 Input Hasil MCU</h5>
                    <div style="font-size:12px;color:#64748B;">{{ $mcu->application->user->name??'' }} — {{ $mcu->clinic_name }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hrd.mcu.result', $mcu) }}">
                @csrf @method('PATCH')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Status MCU</label>
                            <select name="status" class="form-select">
                                <option value="in_progress" @selected($mcu->status==='in_progress')>Sedang Proses</option>
                                <option value="completed" @selected($mcu->status==='completed')>Selesai</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Hasil MCU <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach([
                                    ['fit','✅ Fit','Sehat, lolos MCU','#D1FAE5','#065F46','#059669'],
                                    ['fit_with_notes','⚠️ Fit dgn Catatan','Ada catatan medis','#FEF3C7','#92400E','#D97706'],
                                    ['unfit','❌ Unfit','Tidak lolos MCU','#FEE2E2','#991B1B','#DC2626'],
                                ] as $r)
                                <div class="col-4">
                                    <label class="d-block p-3 text-center rounded-3" style="border:2px solid {{ $mcu->result===$r[0]?$r[5]:'#E5E7EB' }};background:{{ $mcu->result===$r[0]?$r[3]:'#fff' }};cursor:pointer;"
                                        id="hasilOpt{{ $mcu->id }}_{{ $r[0] }}"
                                        onclick="pilihHasil('{{ $mcu->id }}','{{ $r[0] }}','{{ $r[5] }}','{{ $r[3] }}')">
                                        <input type="radio" name="result" value="{{ $r[0] }}" {{ $mcu->result===$r[0]?'checked':'' }} style="display:none;">
                                        <div style="font-size:18px;">{{ explode(' ',$r[1])[0] }}</div>
                                        <div style="font-size:12px;font-weight:700;color:{{ $r[4] }};margin-top:4px;">{{ explode(' ',$r[1],2)[1]??'' }}</div>
                                        <div style="font-size:10.5px;color:#64748B;">{{ $r[2] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan Hasil</label>
                            <textarea name="result_notes" class="form-control" rows="3" placeholder="Catatan hasil medis, rekomendasi dokter, dll...">{{ $mcu->result_notes }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#0F766E;color:#fff;border-radius:10px;">
                        <i class="bi bi-check2 me-2"></i>Simpan Hasil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

@push('scripts')
<script>
function bukaModal(appId, name, email, job) {
    document.getElementById('mcu_app_id').value    = appId;
    document.getElementById('mcu_avatar').textContent = name.charAt(0).toUpperCase();
    document.getElementById('mcu_name').textContent   = name;
    document.getElementById('mcu_job').textContent    = job;
    document.getElementById('mcu_email').textContent  = email || 'Tidak ada email';
    document.getElementById('mcu_email_to').textContent = email || '-';

    const hasEmail = email && email.includes('@');
    document.getElementById('mcu_send_email').disabled = !hasEmail;
    document.getElementById('mcu_send_email').checked  = hasEmail;
    document.getElementById('mcu_email_preview').style.display = hasEmail ? 'block' : 'none';
    document.getElementById('mcu_no_email').style.display      = hasEmail ? 'none' : 'block';

    new bootstrap.Modal(document.getElementById('modalJadwalMCU')).show();
}

function pilihHasil(mcuId, val, borderColor, bgColor) {
    ['fit','fit_with_notes','unfit'].forEach(v => {
        const el = document.getElementById('hasilOpt' + mcuId + '_' + v);
        if (el) { el.style.borderColor = '#E5E7EB'; el.style.background = '#fff'; }
    });
    const sel = document.getElementById('hasilOpt' + mcuId + '_' + val);
    if (sel) {
        sel.style.borderColor = borderColor;
        sel.style.background  = bgColor;
        sel.querySelector('input').checked = true;
    }
}
</script>
@endpush
@endsection
