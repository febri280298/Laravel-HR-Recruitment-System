@extends('layouts.app')
@section('title','Kelola Soal')
@section('page-title','Kelola Soal Psikotest')

@section('content')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

{{-- Breadcrumb --}}
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.psikotest') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <div>
        <div style="font-size:15px;font-weight:700;">{{ $package->title }}</div>
        <div style="font-size:12px;color:#64748B;">{{ $package->category_label }} · {{ $package->duration_minutes }} menit · Min. {{ $package->passing_score }}%</div>
    </div>
    <div class="ms-auto d-flex gap-2 align-items-center">
        <span style="background:#EDE9FE;color:#6D28D9;font-size:12px;font-weight:700;padding:5px 14px;border-radius:20px;">{{ $questions->count() }} Soal</span>
        <button class="btn fw-bold" style="background:#7C3AED;color:#fff;border-radius:10px;padding:9px 18px;" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
            <i class="bi bi-plus-lg me-2"></i>Tambah Soal
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @forelse($questions as $i => $q)
        <div class="px-4 py-4 border-bottom">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div class="d-flex gap-3 flex-fill">
                    {{-- Nomor --}}
                    <div style="width:34px;height:34px;border-radius:50%;background:#EDE9FE;color:#6D28D9;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;">{{ $i+1 }}</div>
                    <div class="flex-fill">
                        <div style="font-size:14px;font-weight:600;margin-bottom:8px;">{{ $q->question }}</div>
                        {{-- Tipe badge --}}
                        @php $typeMap = ['multiple_choice'=>['Pilihan Ganda','#DBEAFE','#1D4ED8'],'true_false'=>['Benar/Salah','#D1FAE5','#065F46'],'essay'=>['Essay','#FEF3C7','#92400E']]; $t=$typeMap[$q->type]??['—','#F1F5F9','#475569']; @endphp
                        <div class="d-flex gap-2 mb-2 align-items-center flex-wrap">
                            <span style="background:{{ $t[1] }};color:{{ $t[2] }};font-size:11px;font-weight:600;padding:2px 10px;border-radius:20px;">{{ $t[0] }}</span>
                            <span style="font-size:11.5px;color:#64748B;"><i class="bi bi-star me-1"></i>{{ $q->points }} poin</span>
                            @if($q->correct_answer)<span style="font-size:11.5px;color:#059669;"><i class="bi bi-check2 me-1"></i>Jawaban: <strong>{{ $q->correct_answer }}</strong></span>@endif
                        </div>
                        {{-- Opsi pilihan ganda --}}
                        @if($q->type === 'multiple_choice' && $q->options)
                        <div class="row g-1 mt-1">
                            @foreach($q->options as $key => $val)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 p-2 rounded-2" style="background:{{ $q->correct_answer==($key??$val) ? '#D1FAE5' : '#F8FAFC' }};border:1px solid {{ $q->correct_answer==($key??$val) ? '#A7F3D0' : '#E2E8F0' }};">
                                    <span style="font-size:12px;font-weight:700;color:#374151;">{{ is_string($key) ? $key : chr(65+$loop->index) }}.</span>
                                    <span style="font-size:12.5px;">{{ $val }}</span>
                                    @if($q->correct_answer==($key??$val))<i class="bi bi-check2-circle text-success ms-auto"></i>@endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                {{-- Aksi --}}
                <div class="d-flex gap-1 flex-shrink-0">
                    <button class="btn btn-sm btn-outline-primary" style="border-radius:8px;" onclick="editSoal({{ $q->id }},'{{ addslashes($q->question) }}','{{ $q->type }}',{{ json_encode($q->options) }},'{{ $q->correct_answer }}',{{ $q->points }})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.psikotest.questions.destroy',$q) }}" onsubmit="return confirm('Hapus soal ini?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <div style="font-size:48px;">📝</div>
            <div style="font-size:15px;color:#64748B;margin-top:12px;">Belum ada soal. Klik "Tambah Soal" untuk mulai.</div>
        </div>
        @endforelse
    </div>
</div>

{{-- Modal Tambah Soal --}}
<div class="modal fade" id="modalTambahSoal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:16px 16px 0 0;padding:20px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Soal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.psikotest.questions.store',$package) }}" id="formTambah">@csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Tipe Soal <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach(['multiple_choice'=>['Pilihan Ganda','📝','#DBEAFE','#1D4ED8'],'true_false'=>['Benar / Salah','✅','#D1FAE5','#065F46'],'essay'=>['Essay','✍️','#FEF3C7','#92400E']] as $val=>$r)
                                <div class="col-4">
                                    <label class="d-block text-center p-3 rounded-3" style="border:2px solid #E5E7EB;cursor:pointer;" id="tipe_{{ $val }}" onclick="pilihTipe_tambah('{{ $val }}')">
                                        <input type="radio" name="type" value="{{ $val }}" style="display:none;" {{ $val==='multiple_choice'?'checked':'' }}>
                                        <div style="font-size:22px;">{{ $r[1] }}</div>
                                        <div style="font-size:12.5px;font-weight:700;color:{{ $r[3] }};margin-top:4px;">{{ $r[0] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12"><label class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label><textarea name="question" class="form-control" rows="3" required placeholder="Tulis pertanyaan di sini..."></textarea></div>

                        {{-- Opsi Pilihan Ganda --}}
                        <div class="col-12" id="div_options">
                            <label class="form-label fw-semibold">Pilihan Jawaban</label>
                            <div class="row g-2" id="options_container">
                                @foreach(['A','B','C','D'] as $opt)
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text fw-bold" style="background:#EDE9FE;color:#6D28D9;border-color:#C4B5FD;">{{ $opt }}</span>
                                        <input type="text" name="options[{{ $opt }}]" class="form-control" placeholder="Pilihan {{ $opt }}">
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="tambahOpsi()"><i class="bi bi-plus me-1"></i>Tambah Opsi</button>
                        </div>

                        {{-- Jawaban Benar --}}
                        <div class="col-md-6" id="div_correct">
                            <label class="form-label fw-semibold">Jawaban Benar <span class="text-danger">*</span></label>
                            <input type="text" name="correct_answer" class="form-control" placeholder="Contoh: A atau Benar">
                            <div style="font-size:11.5px;color:#64748B;margin-top:4px;">Masukkan kunci jawaban yang sesuai pilihan</div>
                        </div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Poin <span class="text-danger">*</span></label><input type="number" name="points" class="form-control" value="1" min="1" required></div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#7C3AED;color:#fff;border-radius:10px;"><i class="bi bi-check2 me-2"></i>Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Soal --}}
<div class="modal fade" id="modalEditSoal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:16px 16px 0 0;padding:20px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-pencil me-2"></i>Edit Soal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formEditSoal">@csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Tipe Soal</label>
                            <select name="type" id="edit_s_type" class="form-select"><option value="multiple_choice">Pilihan Ganda</option><option value="true_false">Benar/Salah</option><option value="essay">Essay</option></select>
                        </div>
                        <div class="col-12"><label class="form-label fw-semibold">Pertanyaan</label><textarea name="question" id="edit_s_q" class="form-control" rows="3" required></textarea></div>
                        <div class="col-12"><label class="form-label fw-semibold">Pilihan (JSON, pisah koma A:Opsi A, B:Opsi B)</label>
                            <input type="text" name="_options_raw" id="edit_s_opts" class="form-control" placeholder='{"A":"Opsi A","B":"Opsi B"}'>
                            <input type="hidden" name="options" id="edit_s_opts_hidden">
                        </div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Jawaban Benar</label><input type="text" name="correct_answer" id="edit_s_correct" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Poin</label><input type="number" name="points" id="edit_s_pts" class="form-control" required></div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#7C3AED;color:#fff;border-radius:10px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
var opsiCount = 4;
var tipeMap = {
    multiple_choice: { border:'#1D4ED8', bg:'#DBEAFE' },
    true_false:      { border:'#065F46', bg:'#D1FAE5' },
    essay:           { border:'#92400E', bg:'#FEF3C7' },
};

function pilihTipe_tambah(val) {
    ['multiple_choice','true_false','essay'].forEach(v => {
        const el = document.getElementById('tipe_' + v);
        el.style.borderColor = v===val ? tipeMap[v].border : '#E5E7EB';
        el.style.background  = v===val ? tipeMap[v].bg      : '#fff';
        el.querySelector('input').checked = v===val;
    });
    document.getElementById('div_options').style.display = val==='multiple_choice'?'':'none';
    document.getElementById('div_correct').style.display = val==='essay'?'none':'';
}

function tambahOpsi() {
    opsiCount++;
    const letter = String.fromCharCode(64 + opsiCount);
    const c = document.getElementById('options_container');
    c.insertAdjacentHTML('beforeend', `<div class="col-md-6"><div class="input-group"><span class="input-group-text fw-bold" style="background:#EDE9FE;color:#6D28D9;border-color:#C4B5FD;">${letter}</span><input type="text" name="options[${letter}]" class="form-control" placeholder="Pilihan ${letter}"></div></div>`);
}

function editSoal(id, q, type, opts, correct, pts) {
    document.getElementById('formEditSoal').action = '/admin/psikotest/questions/' + id;
    document.getElementById('edit_s_q').value       = q;
    document.getElementById('edit_s_type').value    = type;
    document.getElementById('edit_s_opts').value    = opts ? JSON.stringify(opts) : '';
    document.getElementById('edit_s_correct').value = correct || '';
    document.getElementById('edit_s_pts').value     = pts;
    new bootstrap.Modal(document.getElementById('modalEditSoal')).show();
}

// Init tipe soal
pilihTipe_tambah('multiple_choice');
</script>
@endpush
@endsection
