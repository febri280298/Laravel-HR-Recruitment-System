@extends('layouts.app')
@section('title','Manajemen Psikotest')
@section('page-title','Paket Psikotest CBT')

@section('content')
@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div style="font-size:14px;color:#64748B;">Kelola paket soal psikotest yang dapat di-assign ke kandidat oleh HRD.</div>
    </div>
    <button class="btn fw-bold" style="background:#7C3AED;color:#fff;border-radius:10px;padding:10px 20px;" data-bs-toggle="modal" data-bs-target="#modalBuatPaket">
        <i class="bi bi-plus-lg me-2"></i>Buat Paket Baru
    </button>
</div>

<div class="row g-4">
    @forelse($packages as $pkg)
    @php
    $catColor = ['intelligence'=>['#EDE9FE','#6D28D9','🧠'],'personality'=>['#FCE7F3','#9D174D','🎭'],'logic'=>['#DBEAFE','#1D4ED8','🔣'],'verbal'=>['#D1FAE5','#065F46','📝'],'numerical'=>['#FEF3C7','#92400E','🔢'],'spatial'=>['#E0F2FE','#0369A1','📐']][$pkg->category] ?? ['#F1F5F9','#475569','📋'];
    // Position type → warna + icon — staff pakai oranye, non-staff biru
    $posColor = ['staff'=>['#FED7AA','#9A3412','💼','Staff'],'non_staff'=>['#BFDBFE','#1E40AF','👤','Non-Staff'],'both'=>['#E0E7FF','#3730A3','🔄','Semua']][$pkg->position_type ?? 'both'] ?? ['#F1F5F9','#475569','📋','—'];
    @endphp
    <div class="col-md-6 col-lg-4">
        <div class="card h-100" style="border-radius:14px;border:2px solid {{ $catColor[0] }};">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div style="width:48px;height:48px;border-radius:12px;background:{{ $catColor[0] }};display:flex;align-items:center;justify-content:center;font-size:22px;">{{ $catColor[2] }}</div>
                    <div class="d-flex gap-1 flex-wrap" style="justify-content:flex-end;">
                        <span title="Untuk posisi: {{ $posColor[3] }}" style="background:{{ $posColor[0] }};color:{{ $posColor[1] }};font-size:10.5px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                            {{ $posColor[2] }} {{ $posColor[3] }}
                        </span>
                        @if($pkg->is_active)<span style="background:#D1FAE5;color:#065F46;font-size:10.5px;font-weight:700;padding:3px 10px;border-radius:20px;">Aktif</span>
                        @else<span style="background:#FEE2E2;color:#991B1B;font-size:10.5px;font-weight:700;padding:3px 10px;border-radius:20px;">Nonaktif</span>@endif
                    </div>
                </div>
                <div style="font-size:15px;font-weight:700;margin-bottom:4px;">{{ $pkg->title }}</div>
                <div style="font-size:12px;color:#64748B;margin-bottom:12px;">{{ $pkg->description ?? '-' }}</div>
                <div class="d-flex gap-3 mb-3" style="font-size:12px;color:#64748B;">
                    <span><i class="bi bi-tag me-1"></i>{{ $pkg->category_label }}</span>
                    <span><i class="bi bi-clock me-1"></i>{{ $pkg->duration_minutes }} menit</span>
                    <span><i class="bi bi-check2-circle me-1"></i>Min. {{ $pkg->passing_score }}%</span>
                </div>
                <div class="d-flex gap-2 align-items-center" style="font-size:13px;margin-bottom:14px;">
                    <span style="background:#EDE9FE;color:#6D28D9;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $pkg->questions_count }} Soal</span>
                    @if($pkg->randomize_questions)<span style="background:#FEF3C7;color:#92400E;font-size:11px;padding:3px 8px;border-radius:20px;">🔀 Acak</span>@endif
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.psikotest.questions', $pkg) }}" class="btn btn-sm fw-bold flex-fill" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:12px;">
                        <i class="bi bi-list-ol me-1"></i>Kelola Soal
                    </a>
                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;" onclick="editPaket({{ $pkg->id }},'{{ addslashes($pkg->title) }}','{{ $pkg->description }}','{{ $pkg->category }}','{{ $pkg->position_type ?? 'both' }}',{{ $pkg->duration_minutes }},{{ $pkg->passing_score }},{{ $pkg->randomize_questions?1:0 }},{{ $pkg->is_active?1:0 }})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.psikotest.destroy',$pkg) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="text-center py-5"><div style="font-size:48px;">📋</div><div style="font-size:15px;color:#64748B;margin-top:12px;">Belum ada paket psikotest.</div></div></div>
    @endforelse
</div>

{{-- Modal Buat --}}
<div class="modal fade" id="modalBuatPaket" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:16px 16px 0 0;padding:20px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-plus-circle me-2"></i>Buat Paket Psikotest Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.psikotest.store') }}">@csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Judul Paket <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" required placeholder="Contoh: Tes Inteligensi Umum"></div>
                        <div class="col-12"><label class="form-label fw-semibold">Deskripsi</label><textarea name="description" class="form-control" rows="2" placeholder="Deskripsi singkat paket tes..."></textarea></div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="intelligence">🧠 Inteligensi</option>
                                <option value="personality">🎭 Kepribadian</option>
                                <option value="logic">🔣 Logika</option>
                                <option value="verbal">📝 Verbal</option>
                                <option value="numerical">🔢 Numerik</option>
                                <option value="spatial">📐 Spasial</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Untuk Posisi <span class="text-danger">*</span></label>
                            <select name="position_type" class="form-select" required>
                                <option value="both">🔄 Semua (Staff & Non-Staff)</option>
                                <option value="staff">💼 Staff (Manager / Supervisor)</option>
                                <option value="non_staff">👤 Non-Staff (Operator)</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Durasi (menit) <span class="text-danger">*</span></label><input type="number" name="duration_minutes" class="form-control" value="60" min="5" max="300" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Nilai Lulus (%) <span class="text-danger">*</span></label><input type="number" name="passing_score" class="form-control" value="60" min="0" max="100" required></div>
                        <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="randomize_questions" value="1" checked><label class="form-check-label fw-semibold">🔀 Acak Urutan Soal</label></div></div>
                        <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label fw-semibold">✅ Aktif</label></div></div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold px-4" style="background:#7C3AED;color:#fff;border-radius:10px;"><i class="bi bi-check2 me-2"></i>Buat Paket</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEditPaket" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-radius:16px 16px 0 0;padding:20px 24px;">
                <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-pencil me-2"></i>Edit Paket Psikotest</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formEdit">@csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Judul Paket</label><input type="text" name="title" id="edit_title" class="form-control" required></div>
                        <div class="col-12"><label class="form-label fw-semibold">Deskripsi</label><textarea name="description" id="edit_desc" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category" id="edit_cat" class="form-select">
                                <option value="intelligence">🧠 Inteligensi</option><option value="personality">🎭 Kepribadian</option><option value="logic">🔣 Logika</option><option value="verbal">📝 Verbal</option><option value="numerical">🔢 Numerik</option><option value="spatial">📐 Spasial</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Untuk Posisi</label>
                            <select name="position_type" id="edit_pos" class="form-select">
                                <option value="both">🔄 Semua (Staff & Non-Staff)</option>
                                <option value="staff">💼 Staff (Manager / Supervisor)</option>
                                <option value="non_staff">👤 Non-Staff (Operator)</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Durasi (menit)</label><input type="number" name="duration_minutes" id="edit_dur" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Nilai Lulus (%)</label><input type="number" name="passing_score" id="edit_pass" class="form-control" required></div>
                        <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="randomize_questions" id="edit_rand" value="1"><label class="form-check-label fw-semibold">🔀 Acak Urutan Soal</label></div></div>
                        <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="edit_active" value="1"><label class="form-check-label fw-semibold">✅ Aktif</label></div></div>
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
function editPaket(id,title,desc,cat,pos,dur,pass,rand,active) {
    document.getElementById('formEdit').action = '/admin/psikotest/' + id;
    document.getElementById('edit_title').value  = title;
    document.getElementById('edit_desc').value   = desc;
    document.getElementById('edit_cat').value    = cat;
    document.getElementById('edit_pos').value    = pos;
    document.getElementById('edit_dur').value    = dur;
    document.getElementById('edit_pass').value   = pass;
    document.getElementById('edit_rand').checked   = rand==1;
    document.getElementById('edit_active').checked = active==1;
    new bootstrap.Modal(document.getElementById('modalEditPaket')).show();
}
</script>
@endpush
@endsection
