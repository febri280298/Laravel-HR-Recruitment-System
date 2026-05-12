@extends('layouts.app')
@section('title','Departemen')
@section('page-title','Manajemen Departemen')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card" style="border-radius:16px;overflow:hidden;">
            <div class="card-header d-flex align-items-center justify-content-between" style="padding:16px 20px;">
                <span style="font-size:14px;font-weight:700;color:#1E293B;">
                    <i class="bi bi-building me-2 text-primary"></i>Daftar Departemen ({{ $departments->total() }})
                </span>
                <button type="button" onclick="openCreateModal()"
                    style="padding:7px 16px;border-radius:9px;font-size:13px;font-weight:600;border:none;background:linear-gradient(135deg,#4F46E5,#6D28D9);color:#fff;display:inline-flex;align-items:center;gap:6px;box-shadow:0 3px 10px rgba(79,70,229,.3);cursor:pointer;"
                    onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                    <i class="bi bi-plus-lg"></i> Tambah Departemen
                </button>
            </div>

            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <th style="font-size:12px;color:#64748B;font-weight:600;padding:12px 16px;border-bottom:1px solid #E2E8F0;">NAMA DEPARTEMEN</th>
                            <th style="font-size:12px;color:#64748B;font-weight:600;padding:12px 16px;border-bottom:1px solid #E2E8F0;">KODE</th>
                            <th style="font-size:12px;color:#64748B;font-weight:600;padding:12px 16px;border-bottom:1px solid #E2E8F0;">DESKRIPSI</th>
                            <th style="font-size:12px;color:#64748B;font-weight:600;padding:12px 16px;border-bottom:1px solid #E2E8F0;text-align:center;">LOWONGAN</th>
                            <th style="font-size:12px;color:#64748B;font-weight:600;padding:12px 16px;border-bottom:1px solid #E2E8F0;">STATUS</th>
                            <th style="font-size:12px;color:#64748B;font-weight:600;padding:12px 16px;border-bottom:1px solid #E2E8F0;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                        <tr style="border-bottom:1px solid #F1F5F9;transition:background .15s;"
                            onmouseover="this.style.background='#FAFBFF'" onmouseout="this.style.background=''">
                            <td style="font-size:14px;font-weight:600;color:#1E293B;padding:14px 16px;">{{ $dept->name }}</td>
                            <td style="padding:14px 16px;">
                                <span style="font-family:monospace;font-size:12.5px;background:#EEF2FF;color:#4F46E5;padding:3px 10px;border-radius:6px;font-weight:700;">{{ $dept->code }}</span>
                            </td>
                            <td style="font-size:13px;color:#64748B;padding:14px 16px;">{{ Str::limit($dept->description??'-',50) }}</td>
                            <td style="text-align:center;font-size:13px;font-weight:700;color:#2563EB;padding:14px 16px;">{{ $dept->job_positions_count }}</td>
                            <td style="padding:14px 16px;">
                                <span style="background:{{ $dept->status==='active'?'#D1FAE5':'#FEE2E2' }};color:{{ $dept->status==='active'?'#065F46':'#991B1B' }};font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">
                                    {{ $dept->status==='active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td style="padding:14px 16px;">
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        onclick="openEditModal({{ $dept->id }},'{{ addslashes($dept->name) }}','{{ addslashes($dept->code) }}','{{ addslashes($dept->description??'') }}','{{ $dept->status }}')"
                                        style="padding:4px 12px;border-radius:7px;font-size:12px;font-weight:600;border:1.5px solid #4F46E5;color:#4F46E5;background:#fff;cursor:pointer;display:inline-flex;align-items:center;gap:4px;"
                                        onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='#fff'">
                                        <i class="bi bi-pencil-fill" style="font-size:11px;"></i> Edit
                                    </button>
                                    <button type="button"
                                        onclick="openDeleteModal({{ $dept->id }},'{{ addslashes($dept->name) }}')"
                                        style="padding:4px 12px;border-radius:7px;font-size:12px;font-weight:600;border:1.5px solid #EF4444;color:#EF4444;background:#fff;cursor:pointer;display:inline-flex;align-items:center;gap:4px;"
                                        onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='#fff'">
                                        <i class="bi bi-trash3-fill" style="font-size:11px;"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5" style="color:#94A3B8;">
                                <i class="bi bi-building" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                                Belum ada departemen
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer" style="background:#F8FAFC;border-top:1px solid #E2E8F0;padding:12px 16px;">
                {{ $departments->links() }}
            </div>
        </div>
    </div>
</div>

{{-- ══ MODAL TAMBAH ══ --}}
<div id="modalCreate" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
    <div id="modalCreateBox" style="background:#fff;border-radius:20px;width:100%;max-width:480px;box-shadow:0 24px 60px rgba(0,0,0,.15);overflow:hidden;opacity:0;transform:scale(.95) translateY(16px);transition:all .22s cubic-bezier(.34,1.56,.64,1);">
        <div style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF);padding:22px 24px 18px;border-bottom:1px solid #E0E7FF;display:flex;align-items:center;gap:14px;">
            <div style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#4F46E5,#6D28D9);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 14px rgba(79,70,229,.35);">
                <i class="bi bi-building-add" style="font-size:20px;color:#fff;"></i>
            </div>
            <div>
                <div style="font-size:15px;font-weight:800;color:#1E293B;">Tambah Departemen</div>
                <div style="font-size:12px;color:#64748B;">Isi form untuk menambah departemen baru</div>
            </div>
            <button onclick="closeModal('modalCreate','modalCreateBox')" style="margin-left:auto;background:none;border:none;font-size:18px;color:#94A3B8;cursor:pointer;line-height:1;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.departments.store') }}" style="padding:24px;">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:13px;">Nama Departemen <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Human Resource">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:13px;">Kode <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="IT, HRD, FIN..."
                        style="font-family:monospace;text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:13px;">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat departemen...">{{ old('description') }}</textarea>
                </div>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #F1F5F9;">
                <button type="button" onclick="closeModal('modalCreate','modalCreateBox')"
                    style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F8FAFC;color:#475569;font-size:13.5px;font-weight:700;cursor:pointer;"
                    onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="submit"
                    style="flex:1;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#4F46E5,#6D28D9);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(79,70,229,.3);"
                    onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                    <i class="bi bi-check2-circle me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══ MODAL EDIT ══ --}}
<div id="modalEdit" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
    <div id="modalEditBox" style="background:#fff;border-radius:20px;width:100%;max-width:480px;box-shadow:0 24px 60px rgba(0,0,0,.15);overflow:hidden;opacity:0;transform:scale(.95) translateY(16px);transition:all .22s cubic-bezier(.34,1.56,.64,1);">
        <div style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF);padding:22px 24px 18px;border-bottom:1px solid #E0E7FF;display:flex;align-items:center;gap:14px;">
            <div style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#4F46E5,#6D28D9);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 14px rgba(79,70,229,.35);">
                <i class="bi bi-building-gear" style="font-size:20px;color:#fff;"></i>
            </div>
            <div>
                <div style="font-size:15px;font-weight:800;color:#1E293B;">Edit Departemen</div>
                <div id="editSubtitle" style="font-size:12px;color:#64748B;"></div>
            </div>
            <button onclick="closeModal('modalEdit','modalEditBox')" style="margin-left:auto;background:none;border:none;font-size:18px;color:#94A3B8;cursor:pointer;line-height:1;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form id="formEdit" method="POST" style="padding:24px;">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:13px;">Nama Departemen <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:13px;">Kode <span class="text-danger">*</span></label>
                    <input type="text" name="code" id="editCode" class="form-control" required
                        style="font-family:monospace;text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:13px;">Status</label>
                    <select name="status" id="editStatus" class="form-select">
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:13px;">Deskripsi</label>
                    <textarea name="description" id="editDescription" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #F1F5F9;">
                <button type="button" onclick="closeModal('modalEdit','modalEditBox')"
                    style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F8FAFC;color:#475569;font-size:13.5px;font-weight:700;cursor:pointer;"
                    onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="submit"
                    style="flex:1;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#4F46E5,#6D28D9);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(79,70,229,.3);"
                    onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══ MODAL HAPUS ══ --}}
<div id="modalHapus" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
    <div id="modalHapusBox" style="background:#fff;border-radius:20px;width:100%;max-width:400px;box-shadow:0 24px 60px rgba(0,0,0,.15);overflow:hidden;opacity:0;transform:scale(.95) translateY(16px);transition:all .22s cubic-bezier(.34,1.56,.64,1);">
        <div style="background:linear-gradient(135deg,#FEF2F2,#FFF1F2);padding:28px 28px 20px;text-align:center;border-bottom:1px solid #FECACA;">
            <div style="width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,#EF4444,#DC2626);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 6px 20px rgba(239,68,68,.35);">
                <i class="bi bi-trash3-fill" style="font-size:24px;color:#fff;"></i>
            </div>
            <div style="font-size:17px;font-weight:800;color:#1E293B;margin-bottom:6px;">Hapus Departemen?</div>
            <div style="font-size:13px;color:#64748B;line-height:1.6;">
                Anda akan menghapus <strong id="hapusNama" style="color:#DC2626;"></strong>.<br>Tindakan ini tidak dapat dibatalkan.
            </div>
        </div>
        <div style="padding:20px 24px;">
            <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px 14px;font-size:12.5px;color:#991B1B;display:flex;gap:8px;align-items:flex-start;margin-bottom:18px;">
                <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                <span>Jika departemen terhubung dengan lowongan, penghapusan mungkin akan gagal.</span>
            </div>
            <div style="display:flex;gap:10px;">
                <button onclick="closeModal('modalHapus','modalHapusBox')"
                    style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F8FAFC;color:#475569;font-size:13.5px;font-weight:700;cursor:pointer;"
                    onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <form id="formHapus" method="POST" style="flex:1;margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="width:100%;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#EF4444,#DC2626);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(239,68,68,.3);"
                        onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                        <i class="bi bi-trash3 me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ── Generic open/close ──
function openModal(id, boxId) {
    document.getElementById(id).style.display = 'flex';
    setTimeout(() => {
        document.getElementById(boxId).style.opacity   = '1';
        document.getElementById(boxId).style.transform = 'scale(1) translateY(0)';
    }, 10);
}
function closeModal(id, boxId) {
    const box = document.getElementById(boxId);
    box.style.opacity   = '0';
    box.style.transform = 'scale(.95) translateY(16px)';
    setTimeout(() => { document.getElementById(id).style.display = 'none'; }, 220);
}

// ── Tambah ──
function openCreateModal() {
    openModal('modalCreate', 'modalCreateBox');
}

// ── Edit ──
function openEditModal(id, name, code, description, status) {
    document.getElementById('formEdit').action   = '{{ url("admin/departments") }}/' + id;
    document.getElementById('editName').value        = name;
    document.getElementById('editCode').value        = code;
    document.getElementById('editDescription').value = description;
    document.getElementById('editStatus').value      = status;
    document.getElementById('editSubtitle').textContent = name;
    openModal('modalEdit', 'modalEditBox');
}

// ── Hapus ──
function openDeleteModal(id, nama) {
    document.getElementById('hapusNama').textContent = nama;
    document.getElementById('formHapus').action = '{{ url("admin/departments") }}/' + id;
    openModal('modalHapus', 'modalHapusBox');
}

// ── Tutup klik backdrop ──
document.addEventListener('DOMContentLoaded', () => {
    ['modalCreate','modalEdit','modalHapus'].forEach(id => {
        document.getElementById(id).addEventListener('click', function(e) {
            if (e.target === this) {
                const boxId = id + 'Box';
                closeModal(id, boxId);
            }
        });
    });

    // Buka modal create jika ada validation error dari store
    @if($errors->any() && old('_method') !== 'PUT')
    openCreateModal();
    @endif
});
</script>
@endpush
