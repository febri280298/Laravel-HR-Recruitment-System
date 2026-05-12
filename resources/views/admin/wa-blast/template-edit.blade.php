{{-- resources/views/admin/wa-blast/template-edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Template — ' . $template->name)

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.wa-blast.templates') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 fw-semibold">Edit Template</h4>
            <p class="text-muted small mb-0">Event: <code>{{ $template->event }}</code></p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.wa-blast.templates.update', $template) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-medium">Nama Template</label>
                            <input type="text" name="name" class="form-control form-control-sm"
                                   value="{{ $template->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-medium">Isi Pesan</label>
                            <textarea name="body" class="form-control form-control-sm" rows="12" required>{{ $template->body }}</textarea>
                            <div class="mt-2 p-2 rounded" style="background:#F8FAFC;border:1px solid #E2E8F0;font-size:11px;">
                                <strong>Variabel yang tersedia:</strong><br>
                                <code>{nama}</code> — nama pelamar &nbsp;
                                <code>{posisi}</code> — posisi jabatan &nbsp;
                                <code>{perusahaan}</code> — nama perusahaan<br>
                                <code>{tanggal}</code> — tanggal jadwal &nbsp;
                                <code>{waktu}</code> — jam jadwal &nbsp;
                                <code>{lokasi}</code> — lokasi/link meet<br>
                                <code>{link}</code> — link dinamis (TTD/psikotest/offering) &nbsp;
                                <code>{deadline}</code> — batas waktu
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.wa-blast.templates') }}" class="btn btn-secondary btn-sm">Batal</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection