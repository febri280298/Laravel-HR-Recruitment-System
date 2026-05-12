@extends('layouts.app')

@section('title', 'Generate Candidate Progress Report')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold">
                <i class="bi bi-clipboard-data-fill me-2 text-primary"></i>Candidates List Progress Report
            </h4>
            <small class="text-muted">Generate PDF rekap progress kandidat per posisi & periode dari data DB.</small>
        </div>
        <a href="{{ route('admin.report-templates.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="alert alert-info border-0 shadow-sm mb-4" style="background:#EFF6FF;">
        <div class="d-flex">
            <i class="bi bi-info-circle-fill me-3" style="font-size:20px;color:#2563EB;"></i>
            <div>
                <strong>Cara kerja:</strong>
                Pilih periode + posisi, sistem akan tarik semua aplikasi pada bulan tsb. dan map setiap stage
                (Pre-Screening / Interview HRD / User / Management / Psikotest / MCU) ke tanda <strong>OK / X / -</strong>.
                Jika Anda sudah membuat template kustom tipe <em>"Laporan Progress Kandidat"</em> dan set sebagai default,
                template Anda yang dipakai. Kalau belum ada, sistem pakai layout bawaan yang persis seperti contoh.
            </div>
        </div>
    </div>

    <form action="{{ route('admin.report-templates.candidate-progress.generate') }}" method="POST" target="_blank">
        @csrf

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header fw-bold"><i class="bi bi-funnel me-1"></i> Filter Laporan</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Periode <span class="text-danger">*</span></label>
                        <input type="month" name="period" class="form-control" value="{{ $periode }}" required>
                        <small class="text-muted">Bulan & tahun (mis. 2025-01).</small>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Posisi</label>
                        <select name="position_id" class="form-select">
                            <option value="">— Semua Posisi —</option>
                            @foreach($positions as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->title }}
                                    @if($p->department) — {{ $p->department->name }} @endif
                                    @if($p->company) [{{ $p->company->code }}]@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">User PIC</label>
                        <input type="text" name="user_pic" class="form-control" placeholder="cth. Mr. Yayan Nuryana">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Qualification</label>
                        <textarea name="qualification" class="form-control" rows="3"
                                  placeholder="1. Tidak berkacamata&#10;2. Dapat bekerja dalam team&#10;3. Nilai MTK min 7.0"></textarea>
                        <small class="text-muted">Kosongkan untuk auto-extract dari deskripsi posisi.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header fw-bold"><i class="bi bi-pen me-1"></i> Penandatangan</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Approved</label>
                        <input type="text" name="approved" class="form-control" placeholder="cth. M. INDRA S">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Checked</label>
                        <input type="text" name="checked" class="form-control" placeholder="cth. Intan Puspita Sari">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Prepared</label>
                        <input type="text" name="prepared" class="form-control" placeholder="cth. Maharani Mutiara">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <button type="submit" name="mode" value="html" class="btn btn-outline-secondary">
                <i class="bi bi-eye me-1"></i> Preview HTML
            </button>
            <button type="submit" name="mode" value="excel" class="btn btn-success">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Generate Excel
            </button>
            <button type="submit" name="mode" value="pdf" class="btn btn-primary">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generate PDF
            </button>
        </div>
    </form>

</div>
@endsection
