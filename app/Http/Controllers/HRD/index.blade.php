@extends('layouts.app')
@section('title','Kelola Lowongan')
@section('page-title','Kelola Lowongan Kerja')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-briefcase me-2 text-primary"></i>Daftar Lowongan</span>
                <button class="btn btn-primary btn-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalTambahLowongan">
                    <i class="bi bi-plus me-1"></i>Buat Lowongan
                </button>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Posisi</th><th>Departemen</th><th>Tipe</th><th>Kuota</th><th>Pelamar</th><th>Batas</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($jobs ?? [] as $job)
                        <tr>
                            <td>
                                <div style="font-size:13.5px;font-weight:600;">{{ $job->title }}</div>
                                <div style="display:flex;align-items:center;gap:6px;margin-top:3px;">
                                    <span style="font-size:11px;color:#64748B;">{{ $job->code }}</span>
                                    @include('hrd.nonstaff._company-badge', ['company' => $job->company ?? null])
                                </div>
                            </td>
                            <td style="font-size:13px;">{{ $job->department->name??'-' }}</td>
                            <td><span style="background:#EFF6FF;color:#1D4ED8;font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ ucwords(str_replace('_',' ',$job->employment_type)) }}</span></td>
                            <td style="font-size:13px;text-align:center;">{{ $job->quota }}</td>
                            <td style="font-size:13px;text-align:center;font-weight:600;color:#2563EB;">{{ $job->applications_count }}</td>
                            <td style="font-size:13px;color:#64748B;">{{ $job->close_date?->format('d M Y')??'-' }}</td>
                            <td>
                                @php $sc=['active'=>['#D1FAE5','#065F46'],'draft'=>['#F1F5F9','#475569'],'closed'=>['#FEE2E2','#991B1B'],'paused'=>['#FEF3C7','#92400E']]; $c=$sc[$job->status]??['#F1F5F9','#475569']; @endphp
                                <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ ucfirst($job->status) }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    {{-- Tombol Edit → buka modal --}}
                                    <button class="btn btn-sm btn-outline-primary" style="font-size:11px;border-radius:6px;padding:3px 10px;"
                                        onclick="bukaModalEdit(
                                            {{ $job->id }},
                                            '{{ addslashes($job->title) }}',
                                            '{{ $job->code }}',
                                            {{ $job->department_id }},
                                            {{ $job->category_id }},
                                            '{{ $job->employment_type }}',
                                            '{{ $job->work_type }}',
                                            {{ $job->quota }},
                                            '{{ $job->location }}',
                                            '{{ $job->salary_min }}',
                                            '{{ $job->salary_max }}',
                                            '{{ $job->open_date?->format("Y-m-d") }}',
                                            '{{ $job->close_date?->format("Y-m-d") }}',
                                            '{{ $job->status }}',
                                            `{{ addslashes($job->description) }}`
                                        )">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </button>
                                    <form method="POST" action="{{ route('hrd.jobs.destroy',$job) }}" class="d-inline" onsubmit="return confirm('Hapus lowongan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:11px;border-radius:6px;padding:3px 10px;"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center py-5">
                            <i class="bi bi-briefcase" style="font-size:36px;color:#CBD5E1;"></i>
                            <div style="color:#64748B;margin-top:8px;">Belum ada lowongan</div>
                            <button class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalTambahLowongan">Buat Lowongan Pertama</button>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ======================================================== --}}
{{-- MODAL TAMBAH LOWONGAN --}}
{{-- ======================================================== --}}
<div class="modal fade" id="modalTambahLowongan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#2563EB,#7C3AED);border-radius:16px 16px 0 0;padding:20px 24px;">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-plus-circle me-2"></i>Buat Lowongan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hrd.jobs.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Judul Posisi <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="cth: Senior Laravel Developer">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Posisi <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" required placeholder="IT-001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Departemen <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select" required>
                                <option value="">Pilih departemen</option>
                                @foreach($departments ?? [] as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categories ?? [] as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipe Pekerjaan</label>
                            <select name="employment_type" class="form-select">
                                <option value="full_time">Full Time</option>
                                <option value="part_time">Part Time</option>
                                <option value="contract">Kontrak</option>
                                <option value="internship">Magang</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipe Kerja</label>
                            <select name="work_type" class="form-select">
                                <option value="onsite">Onsite</option>
                                <option value="remote">Remote</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kuota</label>
                            <input type="number" name="quota" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Lokasi</label>
                            <input type="text" name="location" class="form-control" placeholder="Jakarta / Remote / Hybrid">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gaji Minimum (Rp)</label>
                            <input type="number" name="salary_min" class="form-control" placeholder="5000000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gaji Maksimum (Rp)</label>
                            <input type="number" name="salary_max" class="form-control" placeholder="10000000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Buka</label>
                            <input type="date" name="open_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Tutup</label>
                            <input type="date" name="close_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required placeholder="Tulis deskripsi pekerjaan secara detail..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft">Draft</option>
                                <option value="active">Aktif (Publish)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-2"></i>Simpan Lowongan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ======================================================== --}}
{{-- MODAL EDIT LOWONGAN --}}
{{-- ======================================================== --}}
<div class="modal fade" id="modalEditLowongan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0" style="border-radius:16px;">
            <div class="modal-header border-0" style="background:linear-gradient(135deg,#0F172A,#1E40AF);border-radius:16px 16px 0 0;padding:20px 24px;">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square me-2"></i>Edit Lowongan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formEditLowongan" action="">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Judul Posisi <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Posisi <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit_code" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Departemen <span class="text-danger">*</span></label>
                            <select name="department_id" id="edit_department_id" class="form-select" required>
                                <option value="">Pilih departemen</option>
                                @foreach($departments ?? [] as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" id="edit_category_id" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categories ?? [] as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipe Pekerjaan</label>
                            <select name="employment_type" id="edit_employment_type" class="form-select">
                                <option value="full_time">Full Time</option>
                                <option value="part_time">Part Time</option>
                                <option value="contract">Kontrak</option>
                                <option value="internship">Magang</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipe Kerja</label>
                            <select name="work_type" id="edit_work_type" class="form-select">
                                <option value="onsite">Onsite</option>
                                <option value="remote">Remote</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kuota</label>
                            <input type="number" name="quota" id="edit_quota" class="form-control" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Lokasi</label>
                            <input type="text" name="location" id="edit_location" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gaji Minimum (Rp)</label>
                            <input type="number" name="salary_min" id="edit_salary_min" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gaji Maksimum (Rp)</label>
                            <input type="number" name="salary_max" id="edit_salary_max" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Buka</label>
                            <input type="date" name="open_date" id="edit_open_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Tutup</label>
                            <input type="date" name="close_date" id="edit_close_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                            <textarea name="description" id="edit_description" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="draft">Draft</option>
                                <option value="active">Aktif</option>
                                <option value="closed">Ditutup</option>
                                <option value="paused">Dijeda</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-2"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bukaModalEdit(id, title, code, deptId, catId, empType, workType, quota, location, salMin, salMax, openDate, closeDate, status, description) {
    // Set action form
    document.getElementById('formEditLowongan').action = '/hrd/jobs/' + id;

    // Isi semua field
    document.getElementById('edit_title').value           = title;
    document.getElementById('edit_code').value            = code;
    document.getElementById('edit_department_id').value   = deptId;
    document.getElementById('edit_category_id').value     = catId;
    document.getElementById('edit_employment_type').value = empType;
    document.getElementById('edit_work_type').value       = workType;
    document.getElementById('edit_quota').value           = quota;
    document.getElementById('edit_location').value        = location;
    document.getElementById('edit_salary_min').value      = salMin;
    document.getElementById('edit_salary_max').value      = salMax;
    document.getElementById('edit_open_date').value       = openDate;
    document.getElementById('edit_close_date').value      = closeDate;
    document.getElementById('edit_status').value          = status;
    document.getElementById('edit_description').value     = description;

    // Buka modal
    new bootstrap.Modal(document.getElementById('modalEditLowongan')).show();
}
</script>
@endpush

@endsection
