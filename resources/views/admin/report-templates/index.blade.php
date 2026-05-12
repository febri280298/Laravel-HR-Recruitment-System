@extends('layouts.app')

@section('title','Template Laporan PDF')

@section('content')
<div class="container-fluid py-4">

    {{-- ══ HEADER ══ --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold">
                <i class="bi bi-file-earmark-richtext-fill me-2 text-primary"></i>Template Laporan PDF
            </h4>
            <small class="text-muted">
                Custom format laporan PDF Anda dengan editor visual drag-and-drop.
            </small>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width:200px;">
                    <option value="">— Semua Tipe —</option>
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}" {{ $filterType === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('admin.report-templates.candidate-progress') }}" class="btn btn-success btn-sm">
                <i class="bi bi-clipboard-data-fill me-1"></i> Candidate Progress Report
            </a>
            <a href="{{ route('admin.report-templates.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Template Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ══ INFO CARD ══ --}}
    <div class="alert alert-info border-0 shadow-sm mb-4" style="background:#EFF6FF;">
        <div class="d-flex">
            <i class="bi bi-info-circle-fill me-3" style="font-size:20px;color:#2563EB;"></i>
            <div>
                <strong>Cara Kerja:</strong>
                Buat template untuk tipe surat/laporan tertentu (Offering Letter, MCU, dll.).
                Desain dengan drag-and-drop, sisipkan token seperti <code>@{{user.name}}</code>,
                lalu set sebagai <em>default</em>. Sistem akan otomatis pakai template Anda saat generate PDF.
            </div>
        </div>
    </div>

    {{-- ══ TABEL ══ --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width:40px">#</th>
                            <th>Nama Template</th>
                            <th>Tipe</th>
                            <th>Perusahaan</th>
                            <th class="text-center">Kertas</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width:220px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $i => $tpl)
                        <tr>
                            <td class="ps-3 text-muted">{{ $templates->firstItem() + $i }}</td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $tpl->name }}
                                    @if($tpl->is_default)
                                        <span class="badge bg-warning text-dark ms-1" title="Template default untuk tipe ini">
                                            <i class="bi bi-star-fill"></i> Default
                                        </span>
                                    @endif
                                </div>
                                @if($tpl->description)
                                    <small class="text-muted">{{ Str::limit($tpl->description, 80) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $types[$tpl->type] ?? $tpl->type }}</span>
                            </td>
                            <td>
                                @if($tpl->company)
                                    <small><strong>[{{ $tpl->company->code }}]</strong> {{ $tpl->company->short_name ?? $tpl->company->name }}</small>
                                @else
                                    <small class="text-muted">— Global —</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <small>{{ $tpl->paper_size }}<br><span class="text-muted">{{ ucfirst($tpl->orientation) }}</span></small>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.report-templates.toggle', $tpl) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="badge border-0 {{ $tpl->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.report-templates.preview-pdf', $tpl) }}" target="_blank"
                                   class="btn btn-sm btn-outline-info me-1" title="Preview PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="{{ route('admin.report-templates.edit', $tpl) }}"
                                   class="btn btn-sm btn-outline-primary me-1" title="Edit Template">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('admin.report-templates.duplicate', $tpl) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary me-1" title="Duplikasi">
                                        <i class="bi bi-files"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.report-templates.destroy', $tpl) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus template ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder2-open d-block mb-2" style="font-size:32px;"></i>
                                Belum ada template. Klik <strong>Template Baru</strong> untuk mulai mendesain.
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
@endsection
