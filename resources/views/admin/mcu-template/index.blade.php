@extends('layouts.app')

@section('title', 'Template Surat MCU')

@section('content')
<div class="container-fluid py-4">

    {{-- ══ PAGE HEADER ══ --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-medical-fill me-2 text-primary"></i>Template Surat MCU</h4>
            <small class="text-muted">Kelola format / template surat pengantar Medical Check Up</small>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUpload">
            <i class="bi bi-upload me-1"></i> Upload Template
        </button>
    </div>

    {{-- ══ ALERT ══ --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ══ TABEL TEMPLATE ══ --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width:40px">#</th>
                            <th>Nama Template</th>
                            <th>Perusahaan</th>
                            <th>File</th>
                            <th>Ukuran</th>
                            <th>Diupload</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width:160px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $i => $tpl)
                        <tr>
                            <td class="ps-3 text-muted">{{ $templates->firstItem() + $i }}</td>
                            <td>
                                <div class="fw-semibold">{{ $tpl->name }}</div>
                                @if($tpl->description)
                                    <small class="text-muted">{{ Str::limit($tpl->description, 60) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $tpl->company->code ?? '-' }}</span>
                                <span class="ms-1 small">{{ $tpl->company->short_name ?? $tpl->company->name ?? '-' }}</span>
                            </td>
                            <td>
                                @php
                                    $ext = strtolower(pathinfo($tpl->original_name, PATHINFO_EXTENSION));
                                    $fileIcon = match($ext) {
                                        'pdf'         => 'bi-file-earmark-pdf-fill text-danger',
                                        'doc','docx'  => 'bi-file-earmark-word-fill text-primary',
                                        default       => 'bi-file-earmark-fill text-secondary',
                                    };
                                @endphp
                                <i class="bi {{ $fileIcon }} me-1"></i>
                                <span class="small text-muted">{{ $tpl->original_name }}</span>
                            </td>
                            <td><small class="text-muted">{{ $tpl->file_size_human }}</small></td>
                            <td>
                                <small class="text-muted">
                                    {{ $tpl->uploader->name ?? 'System' }}<br>
                                    {{ $tpl->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.mcu-template.toggle', $tpl) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="badge border-0 {{ $tpl->is_active ? 'bg-success' : 'bg-secondary' }}"
                                        title="Klik untuk toggle status">
                                        {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                {{-- Preview (PDF only) --}}
                                @if($ext === 'pdf')
                                    <button type="button"
                                        class="btn btn-sm btn-outline-info me-1"
                                        title="Preview PDF"
                                        onclick="openPreview('{{ route('admin.mcu-template.preview', $tpl) }}', '{{ addslashes($tpl->name) }}')">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                @endif

                                {{-- Download --}}
                                <a href="{{ route('admin.mcu-template.download', $tpl) }}"
                                   class="btn btn-sm btn-outline-success me-1"
                                   title="Download">
                                    <i class="bi bi-download"></i>
                                </a>

                                {{-- Edit --}}
                                <button class="btn btn-sm btn-outline-warning me-1"
                                        title="Edit"
                                        onclick="openEdit({{ $tpl->toJson() }})">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.mcu-template.destroy', $tpl) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus template ini? File juga akan dihapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-folder2-open mb-2 d-block"></i>
                                Belum ada template. Klik <strong>Upload Template</strong> untuk menambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($templates->hasPages())
        <div class="card-footer bg-transparent">
            {{ $templates->links() }}
        </div>
        @endif
    </div>

</div>

{{-- ══════════════════════════════════════════════
     MODAL — UPLOAD TEMPLATE BARU
══════════════════════════════════════════════ --}}
<div class="modal fade" id="modalUpload" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.mcu-template.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-upload me-2"></i>Upload Template Surat MCU</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">

                        {{-- Perusahaan --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Perusahaan <span class="text-danger">*</span></label>
                            <select name="company_id" class="form-select" required>
                                <option value="">— Pilih Perusahaan —</option>
                                @foreach($companies as $c)
                                    <option value="{{ $c->id }}">
                                        [{{ $c->code }}] {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nama Template --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="cth. Template MCU BTC 2025" required maxlength="150">
                        </div>

                        {{-- Deskripsi --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi <small class="text-muted">(opsional)</small></label>
                            <textarea name="description" class="form-control" rows="2"
                                      placeholder="Catatan singkat tentang template ini..." maxlength="500"></textarea>
                        </div>

                        {{-- Upload File --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">File Template <span class="text-danger">*</span></label>
                            <input type="file" name="file" id="fileUpload"
                                   class="form-control" accept=".pdf,.doc,.docx" required
                                   onchange="showFileInfo(this, 'uploadInfo')">
                            <div class="form-text">Format: PDF, DOC, DOCX. Maks. 5 MB.</div>
                            <div id="uploadInfo" class="mt-2"></div>
                        </div>

                        {{-- Status --}}
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="isActiveUpload" value="1" checked>
                                <label class="form-check-label" for="isActiveUpload">
                                    Langsung aktifkan template ini
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i> Upload Template
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     MODAL — EDIT TEMPLATE
══════════════════════════════════════════════ --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Perusahaan <span class="text-danger">*</span></label>
                            <select name="company_id" id="editCompanyId" class="form-select" required>
                                @foreach($companies as $c)
                                    <option value="{{ $c->id }}">[{{ $c->code }}] {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editName" class="form-control" required maxlength="150">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" id="editDescription" class="form-control" rows="2" maxlength="500"></textarea>
                        </div>

                        {{-- File saat ini --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">File Saat Ini</label>
                            <div class="p-2 bg-light rounded small" id="editCurrentFile">—</div>
                        </div>

                        {{-- Ganti File (opsional) --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Ganti File <small class="text-muted">(kosongkan jika tidak ingin mengganti)</small>
                            </label>
                            <input type="file" name="file" class="form-control"
                                   accept=".pdf,.doc,.docx"
                                   onchange="showFileInfo(this, 'editFileInfo')">
                            <div class="form-text">Format: PDF, DOC, DOCX. Maks. 5 MB.</div>
                            <div id="editFileInfo" class="mt-2"></div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="editIsActive" value="1">
                                <label class="form-check-label" for="editIsActive">Template aktif</label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-save-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ══════════════════════════════════════════════
     MODAL — PREVIEW PDF
══════════════════════════════════════════════ --}}
<div class="modal fade" id="modalPreview" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="height:90vh;">
            <div class="modal-header py-2">
                <h6 class="modal-title mb-0" id="previewTitle">
                    <i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>Preview Template
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="clearPreview()"></button>
            </div>
            <div class="modal-body p-0" style="flex:1;overflow:hidden;">
                <iframe id="previewFrame" src="" style="width:100%;height:100%;border:none;"></iframe>
            </div>
            <div class="modal-footer py-2">
                <a id="previewDownloadBtn" href="#" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-download me-1"></i>Download
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" onclick="clearPreview()">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
/**
 * Buka modal edit dan isi data template yang dipilih
 */
/**
 * Buka modal preview PDF
 */
function openPreview(url, name) {
    document.getElementById('previewTitle').innerHTML =
        '<i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>' + name;
    document.getElementById('previewFrame').src = url;
    new bootstrap.Modal(document.getElementById('modalPreview')).show();
}

function clearPreview() {
    document.getElementById('previewFrame').src = '';
}

/**
 * Buka modal edit dan isi data template yang dipilih
 */
function openEdit(tpl) {
    document.getElementById('formEdit').action =
        '{{ url("admin/mcu-template") }}/' + tpl.id;

    document.getElementById('editName').value        = tpl.name        ?? '';
    document.getElementById('editDescription').value = tpl.description ?? '';
    document.getElementById('editIsActive').checked  = tpl.is_active   == 1;

    // Set perusahaan
    const sel = document.getElementById('editCompanyId');
    for (let opt of sel.options) {
        opt.selected = (opt.value == tpl.company_id);
    }

    // Tampilkan info file saat ini
    document.getElementById('editCurrentFile').innerHTML =
        '<i class="bi bi-paperclip me-1"></i>' + (tpl.original_name ?? '-');

    // Reset info file baru
    document.getElementById('editFileInfo').innerHTML = '';

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

/**
 * Preview info file yang dipilih sebelum diupload
 */
function showFileInfo(input, targetId) {
    const el = document.getElementById(targetId);
    if (!input.files || !input.files[0]) { el.innerHTML = ''; return; }
    const f    = input.files[0];
    const size = f.size >= 1_048_576
        ? (f.size / 1_048_576).toFixed(2) + ' MB'
        : (f.size / 1_024).toFixed(1)     + ' KB';
    el.innerHTML = `
        <span class="badge bg-light text-dark border">
            <i class="bi bi-paperclip me-1"></i>${f.name}
            <span class="ms-2 text-muted">${size}</span>
        </span>`;
}
</script>
@endpush
