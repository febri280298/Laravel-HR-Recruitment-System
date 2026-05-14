@extends('layouts.app')
@section('title','Kelola Lowongan')
@section('page-title','Kelola Lowongan Kerja')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-grid.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-theme-quartz.css">
<style>
.ag-theme-quartz{
    --ag-font-family:'Inter','Plus Jakarta Sans',system-ui,sans-serif;
    --ag-font-size:13px;
    --ag-grid-size:6px;
    --ag-border-radius:10px;
    --ag-borders:solid 1px;
    --ag-border-color:transparent;
    --ag-row-border-style:solid;
    --ag-row-border-width:1px;
    --ag-row-border-color:#F1F5F9;
    --ag-header-background-color:#FAFBFC;
    --ag-header-foreground-color:#64748B;
    --ag-header-cell-hover-background-color:#F1F5F9;
    --ag-header-column-separator-display:none;
    --ag-header-column-resize-handle-display:none;
    --ag-header-height:44px;
    --ag-background-color:#fff;
    --ag-row-hover-color:#F8FAFC;
    --ag-selected-row-background-color:#EEF2FF;
    --ag-cell-horizontal-padding:16px;
    --ag-input-border-color:#E2E8F0;
    --ag-input-focus-border-color:#93C5FD;
    --ag-checkbox-checked-color:#6366F1;
    --ag-checkbox-unchecked-color:#CBD5E1;
}
.ag-theme-quartz .ag-root-wrapper{border:none;border-radius:0;}
.ag-theme-quartz .ag-cell{display:flex !important;align-items:center;border-right:none;}
.ag-theme-quartz .ag-header{border-bottom:1px solid #E2E8F0;background:linear-gradient(180deg,#FBFCFD,#F8FAFC);}
.ag-theme-quartz .ag-header-cell-text{font-weight:700;font-size:11px;color:#6366F1;text-transform:uppercase;letter-spacing:.6px;}
.ag-theme-quartz .ag-pinned-right-header,
.ag-theme-quartz .ag-pinned-right-cols-container{border-left:1px solid #F1F5F9;}
.ag-theme-quartz .ag-floating-filter{background:#fff;border-bottom:1px solid #F1F5F9;}
.ag-theme-quartz .ag-floating-filter-input input{background:#F8FAFC;border:1px solid transparent;border-radius:8px;font-size:12px;padding:5px 10px;color:#1E293B;}
.ag-theme-quartz .ag-floating-filter-input input:focus{background:#fff;border-color:#93C5FD;box-shadow:0 0 0 3px rgba(147,197,253,.18);outline:none;}
.ag-theme-quartz .ag-floating-filter-input input::placeholder{color:#CBD5E1;font-size:11.5px;}
.ag-theme-quartz .ag-paging-panel{border-top:1px solid #F1F5F9;background:#FAFBFF;font-size:12.5px;color:#64748B;padding:8px 16px;}
.ag-theme-quartz .ag-row-selected{background:#EEF2FF !important;}
</style>
@endpush

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $jobsGridData = $jobs->map(function($job) use ($companyColors) {
        $coCode = $job->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        $daysLeft = $job->close_date ? (int) now()->diffInDays($job->close_date, false) : null;
        $empLabels = ['full_time'=>'Full Time','part_time'=>'Part Time','contract'=>'Kontrak','internship'=>'Magang'];
        return [
            'id'              => $job->id,
            'title'           => $job->title,
            'code'            => $job->code,
            'department_id'   => $job->department_id,
            'department_name' => $job->department->name ?? '-',
            'category_id'     => $job->category_id,
            'company_id'      => $job->company_id,
            'company_code'    => $coCode,
            'company_fg'      => $coCol[0],
            'company_bg'      => $coCol[1],
            'company_name'    => $job->company?->name ?? '',
            'position_type'   => $job->position_type ?? 'non_staff',
            'employment_type' => $job->employment_type,
            'emp_label'       => $empLabels[$job->employment_type] ?? ucfirst((string) $job->employment_type),
            'work_type'       => $job->work_type,
            'quota'           => (int) ($job->quota ?? 0),
            'location'        => $job->location ?? '',
            'salary_min'      => $job->salary_min,
            'salary_max'      => $job->salary_max,
            'applications'    => (int) ($job->applications_count ?? 0),
            'close_date_iso'  => $job->close_date?->format('Y-m-d'),
            'close_date_fmt'  => $job->close_date?->format('d M Y'),
            'open_date'       => $job->open_date?->format('Y-m-d'),
            'days_left'       => $daysLeft,
            'status'          => $job->status,
            'description'     => $job->description ?? '',
            // Gabungkan semua requirements jadi 1 string multiline (1 baris = 1 requirement)
            // untuk di-fill ke textarea edit modal.
            'requirements'    => $job->requirements
                                    ? $job->requirements->pluck('description')->implode("\n")
                                    : '',
        ];
    })->values();
@endphp

@section('content')

<style>
.stat-card { background:#fff;border-radius:16px;padding:20px 22px;border:1px solid #E8ECEF;display:flex;align-items:center;gap:16px;transition:box-shadow .2s,transform .2s; }
.stat-card:hover { box-shadow:0 8px 28px rgba(0,0,0,.09);transform:translateY(-2px); }
.stat-icon { width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0; }

/* Filter bar */
.filter-bar { background:#fff;border-radius:16px;border:1px solid #E8ECEF;padding:16px 20px;margin-bottom:20px; }
.filter-select { border:1.5px solid #E5E7EB;border-radius:10px;padding:8px 12px;font-size:13px;color:#374151;background:#fff;cursor:pointer;transition:border-color .15s; }
.filter-select:focus { border-color:#6366F1;outline:none;box-shadow:0 0 0 3px rgba(99,102,241,.1); }
.search-input { border:1.5px solid #E5E7EB;border-radius:10px;padding:8px 14px 8px 38px;font-size:13px;color:#374151;width:100%;transition:border-color .15s; }
.search-input:focus { border-color:#6366F1;outline:none;box-shadow:0 0 0 3px rgba(99,102,241,.1); }
.filter-active-badge { background:#EEF2FF;color:#4F46E5;font-size:11.5px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:5px; }

/* Table */
.jobs-table { width:100%;border-collapse:collapse; }
.jobs-table thead tr { background:linear-gradient(135deg,#F0F4FF,#F5F0FF);border-bottom:2px solid #E0E7FF; }
.jobs-table thead th { padding:13px 16px;font-size:11px;font-weight:700;color:#6366F1;letter-spacing:.7px;text-transform:uppercase;white-space:nowrap; }
.jobs-table thead th.sortable { cursor:pointer;user-select:none; }
.jobs-table thead th.sortable:hover { color:#4F46E5;background:rgba(99,102,241,.06); }
.jobs-table tbody tr { border-bottom:1px solid #F3F4F6;transition:background .15s; }
.jobs-table tbody tr:hover { background:#FAFBFF; }
.jobs-table tbody td { padding:14px 16px;vertical-align:middle; }
.sort-icon { font-size:10px;margin-left:4px;opacity:.5; }
.sort-icon.active { opacity:1;color:#4F46E5; }

/* Badges */
.badge-type { display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700; }
.badge-status { display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11.5px;font-weight:700; }

/* Buttons */
.btn-act { padding:5px 13px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:5px;transition:all .15s; }
.btn-toggle { width:34px;height:34px;border-radius:8px;border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:14px;transition:all .15s; }

/* Custom Modal */
.cmodal-backdrop { display:none;position:fixed;inset:0;z-index:9990;background:rgba(10,15,30,.55);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:16px; }
.cmodal-box { background:#fff;border-radius:24px;width:100%;box-shadow:0 32px 80px rgba(0,0,0,.18);opacity:0;transform:scale(.94) translateY(20px);transition:all .25s cubic-bezier(.34,1.56,.64,1);overflow:hidden; }
.cmodal-backdrop.open { display:flex; }
.cmodal-backdrop.open .cmodal-box { opacity:1;transform:scale(1) translateY(0); }
.cmodal-header { padding:22px 26px 18px;display:flex;align-items:center;gap:14px;border-bottom:1px solid #F0F0F0; }
.cmodal-header-icon { width:44px;height:44px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:21px;color:#fff;flex-shrink:0; }
.cmodal-body { padding:22px 26px;max-height:68vh;overflow-y:auto; }
.cmodal-footer { padding:16px 26px;border-top:1px solid #F0F0F0;display:flex;gap:10px;justify-content:flex-end;background:#FAFBFF; }
.cmodal-body .form-label { font-size:12.5px;font-weight:700;color:#374151;margin-bottom:5px; }
.cmodal-body .form-control,.cmodal-body .form-select { border-radius:10px;border:1.5px solid #E5E7EB;font-size:13.5px;padding:9px 13px;transition:border-color .15s,box-shadow .15s; }
.cmodal-body .form-control:focus,.cmodal-body .form-select:focus { border-color:#6366F1;box-shadow:0 0 0 3px rgba(99,102,241,.12);outline:none; }
.section-divider { font-size:11px;font-weight:800;color:#A5B4FC;letter-spacing:.8px;text-transform:uppercase;padding:6px 0 10px;border-bottom:1.5px solid #EEF2FF;margin-bottom:16px; }

/* Toast */
#toast { position:fixed;bottom:24px;right:24px;z-index:99999;background:#1E293B;color:#fff;padding:12px 20px;border-radius:12px;font-size:13.5px;font-weight:600;box-shadow:0 8px 28px rgba(0,0,0,.2);transform:translateY(80px);opacity:0;transition:all .3s cubic-bezier(.34,1.56,.64,1);display:flex;align-items:center;gap:10px; }
#toast.show { transform:translateY(0);opacity:1; }
</style>

{{-- ── Stats Row ── --}}
<div class="row g-3 mb-4">
    @php $statsData = $stats ?? ['total'=>0,'active'=>0,'draft'=>0,'pelamar'=>0]; @endphp
    @foreach([
        ['total',   'bi-briefcase-fill',  '#6366F1','#8B5CF6', 'Total Lowongan', $statsData['total']],
        ['active',  'bi-check-circle-fill','#10B981','#059669', 'Aktif',          $statsData['active']],
        ['draft',   'bi-clock-fill',       '#F59E0B','#D97706', 'Draft',          $statsData['draft']],
        ['pelamar', 'bi-people-fill',      '#3B82F6','#2563EB', 'Total Pelamar',  $statsData['pelamar']],
    ] as [$key,$icon,$c1,$c2,$label,$val])
    <div class="col-6 col-md-3">
        <div class="stat-card" style="cursor:pointer;" onclick="@if($key!='pelamar') jobsFilterStatus('{{ $key=='total'?'':$key }}') @endif">
            <div class="stat-icon" style="background:linear-gradient(135deg,{{ $c1 }},{{ $c2 }});">
                <i class="bi {{ $icon }}" style="color:#fff;"></i>
            </div>
            <div>
                <div style="font-size:24px;font-weight:800;color:#111827;line-height:1;">{{ $val }}</div>
                <div style="font-size:12px;color:#6B7280;margin-top:2px;">{{ $label }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Quick search & toolbar (replaces server-side filter form) ── --}}
<div class="filter-bar" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
    <div style="position:relative;flex:1;min-width:240px;">
        <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:13px;"></i>
        <input id="jobsQuickSearch" type="text" class="search-input" placeholder="Cari posisi, kode, departemen, lokasi..." autocomplete="off">
    </div>
    <button type="button" id="jobsClearFilters"
        style="padding:7px 14px;border-radius:9px;border:1.5px solid #E5E7EB;background:#fff;color:#6B7280;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;">
        <i class="bi bi-x-circle"></i> Reset Filter
    </button>
    <button type="button" id="jobsExportCsv"
        style="padding:7px 14px;border-radius:9px;border:1.5px solid #10B981;color:#10B981;background:#F0FDF4;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;"
        onmouseover="this.style.background='#DCFCE7'" onmouseout="this.style.background='#F0FDF4'">
        <i class="bi bi-download"></i> Export CSV
    </button>
</div>

{{-- ── Main Card ── --}}
<div class="card" style="border-radius:20px;overflow:hidden;border:1px solid #E8ECEF;box-shadow:0 4px 24px rgba(0,0,0,.06);">
    <div style="padding:18px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #F0F4FF;background:#fff;flex-wrap:wrap;gap:10px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,#6366F1,#8B5CF6);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-briefcase-fill" style="color:#fff;font-size:17px;"></i>
            </div>
            <div>
                <div style="font-size:15px;font-weight:800;color:#111827;">Daftar Lowongan</div>
                <div style="font-size:12px;color:#9CA3AF;"><span id="jobsCountTotal">{{ $jobs->count() }}</span> posisi total · <span id="jobsCountVisible">{{ $jobs->count() }}</span> tampil</div>
            </div>
        </div>
        <button onclick="openCModal('modalTambah')"
            style="padding:9px 20px;border-radius:11px;border:none;background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;box-shadow:0 4px 14px rgba(99,102,241,.35);"
            onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
            <i class="bi bi-plus-lg"></i> Buat Lowongan
        </button>
    </div>

    {{-- Bulk action bar --}}
    <div id="jobsBulkBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 24px;background:linear-gradient(135deg,#EEF2FF,#E0E7FF);border-bottom:1.5px solid #C7D2FE;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#4F46E5;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="jobsBulkCount">0</span> dipilih</span>
            <button type="button" onclick="jobsBulkClear()" style="background:transparent;border:none;color:#4338CA;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="jobsBulkAction('paused')" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#F59E0B,#D97706);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-pause-circle-fill"></i> Pause
            </button>
            <button type="button" onclick="jobsBulkAction('closed')" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#6B7280,#4B5563);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-x-circle-fill"></i> Close
            </button>
            <button type="button" onclick="jobsBulkAction('active')" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#059669,#10B981);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-check-circle-fill"></i> Activate
            </button>
        </div>
    </div>

    <div style="padding:14px 24px 18px;">
        <div id="agJobsGrid" class="ag-theme-quartz hp-grid" style="width:100%;min-height:180px;"></div>
        <script>window._jobsData = @json($jobsGridData);</script>
    </div>
</div>

{{-- ════ MODAL TAMBAH ════ --}}
<div class="cmodal-backdrop" id="modalTambah">
    <div class="cmodal-box" style="max-width:640px;">
        <div class="cmodal-header" style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF);">
            <div class="cmodal-header-icon" style="background:linear-gradient(135deg,#6366F1,#8B5CF6);box-shadow:0 4px 14px rgba(99,102,241,.4);"><i class="bi bi-plus-circle-fill"></i></div>
            <div>
                <div style="font-size:16px;font-weight:800;color:#111827;">Buat Lowongan Baru</div>
                <div style="font-size:12px;color:#6B7280;">Isi detail posisi yang ingin dibuka</div>
            </div>
            <button onclick="closeCModal('modalTambah')" style="margin-left:auto;background:none;border:none;font-size:20px;color:#9CA3AF;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" action="{{ route('hrd.jobs.store') }}">
            @csrf
            <div class="cmodal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="section-divider"><i class="bi bi-building me-1"></i>Perusahaan</div>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($companies ?? [] as $c)
                            @php $cmap=['BTC'=>['#1D4ED8','#EFF6FF','#BFDBFE'],'BTP'=>['#059669','#F0FDF4','#BBF7D0'],'RIM'=>['#7C3AED','#F5F3FF','#DDD6FE']]; $col=$cmap[$c->code]??['#64748B','#F8FAFC','#E2E8F0']; @endphp
                            <label style="cursor:pointer;">
                                <input type="radio" name="company_id" value="{{ $c->id }}" required style="display:none;" class="add-company-radio" onchange="updateAddCompanyCard()">
                                <div class="add-company-card" data-id="{{ $c->id }}" data-active="{{ $col[0] }}" data-light="{{ $col[1] }}" data-border="{{ $col[2] }}"
                                    style="padding:9px 18px;border-radius:12px;border:2px solid {{ $col[2] }};background:{{ $col[1] }};color:{{ $col[0] }};font-weight:700;font-size:13px;transition:all .2s;user-select:none;display:flex;align-items:center;gap:7px;">
                                    <span style="font-size:10.5px;font-weight:800;background:{{ $col[0] }};color:#fff;padding:2px 7px;border-radius:20px;">{{ $c->code }}</span>
                                    {{ $c->short_name ?? $c->name }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12"><div class="section-divider"><i class="bi bi-card-text me-1"></i>Info Posisi</div></div>
                    <div class="col-md-8"><label class="form-label">Judul Posisi <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" required placeholder="cth: Senior Laravel Developer"></div>
                    <div class="col-md-4"><label class="form-label">Kode Posisi <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" required placeholder="IT-001"></div>
                    <div class="col-md-6"><label class="form-label">Departemen <span class="text-danger">*</span></label><select name="department_id" class="form-select" required><option value="">Pilih departemen</option>@foreach($departments??[] as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Kategori <span class="text-danger">*</span></label><select name="category_id" class="form-select" required><option value="">Pilih kategori</option>@foreach($categories??[] as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-12"><div class="section-divider"><i class="bi bi-sliders me-1"></i>Detail Pekerjaan</div></div>
                    <div class="col-md-4"><label class="form-label">Tipe Pekerjaan</label><select name="employment_type" class="form-select"><option value="full_time">Full Time</option><option value="part_time">Part Time</option><option value="contract">Kontrak</option><option value="internship">Magang</option></select></div>
                    <div class="col-md-4"><label class="form-label">Tipe Kerja</label><select name="work_type" class="form-select"><option value="onsite">Onsite</option><option value="remote">Remote</option><option value="hybrid">Hybrid</option></select></div>
                    <div class="col-md-4"><label class="form-label">Kuota</label><input type="number" name="quota" class="form-control" value="1" min="1"></div>
                    <div class="col-12"><label class="form-label">Lokasi</label><input type="text" name="location" class="form-control" placeholder="Jakarta / Remote"></div>
                    <div class="col-md-6"><label class="form-label">Gaji Minimum (Rp)</label><input type="number" name="salary_min" class="form-control" placeholder="5000000"></div>
                    <div class="col-md-6"><label class="form-label">Gaji Maksimum (Rp)</label><input type="number" name="salary_max" class="form-control" placeholder="10000000"></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Buka</label><input type="date" name="open_date" class="form-control" value="{{ date('Y-m-d') }}"></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Tutup</label><input type="date" name="close_date" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label><textarea name="description" class="form-control" rows="4" required placeholder="Tulis deskripsi pekerjaan secara detail..."></textarea></div>
                    <div class="col-12">
                        <label class="form-label d-flex align-items-center justify-content-between">
                            <span>Kualifikasi / Persyaratan</span>
                            <span style="font-size:11px;color:#94A3B8;font-weight:500;">Satu kualifikasi per baris</span>
                        </label>
                        <textarea name="requirements" class="form-control" rows="6" placeholder="Pendidikan minimal S1 Teknik Informatika&#10;Pengalaman 2+ tahun di Laravel&#10;Mahir MySQL & Redis&#10;Bisa bekerja dalam tim&#10;Bersedia ditempatkan di Jakarta"></textarea>
                        <div style="font-size:11px;color:#94A3B8;margin-top:4px;line-height:1.5;">
                            💡 Tulis tiap kualifikasi di baris baru — akan tampil sebagai daftar bullet di halaman detail lowongan pelamar.
                        </div>
                    </div>
                    <div class="col-12"><div class="section-divider"><i class="bi bi-toggles me-1"></i>Pengaturan</div></div>
                    <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="draft">Draft</option><option value="active">Aktif (Publish)</option></select></div>
                    <div class="col-md-6">
                        <label class="form-label">Tipe Posisi <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2 mt-1">
                            <label style="cursor:pointer;flex:1;"><input type="radio" name="position_type" value="non_staff" checked style="display:none;" class="postype-radio-add" onchange="updatePostypeAdd()"><div class="postype-card-add" data-val="non_staff" style="padding:10px 8px;border-radius:11px;border:2.5px solid #1D4ED8;background:#1D4ED8;color:#fff;font-weight:700;font-size:12px;text-align:center;transition:all .2s;">👷 Non-Staff</div></label>
                            <label style="cursor:pointer;flex:1;"><input type="radio" name="position_type" value="staff" style="display:none;" class="postype-radio-add" onchange="updatePostypeAdd()"><div class="postype-card-add" data-val="staff" style="padding:10px 8px;border-radius:11px;border:2px solid #DDD6FE;background:#F5F3FF;color:#7C3AED;font-weight:700;font-size:12px;text-align:center;transition:all .2s;">💼 Staff</div></label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cmodal-footer">
                <button type="button" onclick="closeCModal('modalTambah')" style="padding:9px 20px;border-radius:10px;border:1.5px solid #E5E7EB;background:#fff;color:#374151;font-size:13.5px;font-weight:700;cursor:pointer;">Batal</button>
                <button type="submit" style="padding:9px 24px;border-radius:10px;border:none;background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(99,102,241,.35);"><i class="bi bi-check2-circle me-1"></i> Simpan Lowongan</button>
            </div>
        </form>
    </div>
</div>

{{-- ════ MODAL EDIT ════ --}}
<div class="cmodal-backdrop" id="modalEdit">
    <div class="cmodal-box" style="max-width:640px;">
        <div class="cmodal-header" style="background:linear-gradient(135deg,#EEF2FF,#F0F4FF);">
            <div class="cmodal-header-icon" style="background:linear-gradient(135deg,#3B82F6,#2563EB);box-shadow:0 4px 14px rgba(59,130,246,.4);"><i class="bi bi-pencil-square"></i></div>
            <div>
                <div style="font-size:16px;font-weight:800;color:#111827;">Edit Lowongan</div>
                <div id="editModalSubtitle" style="font-size:12px;color:#6B7280;"></div>
            </div>
            <button onclick="closeCModal('modalEdit')" style="margin-left:auto;background:none;border:none;font-size:20px;color:#9CA3AF;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" id="formEditLowongan" action="">
            @csrf @method('PUT')
            <div class="cmodal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="section-divider"><i class="bi bi-building me-1"></i>Perusahaan</div>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach(App\Models\Company::where('is_active',true)->orderBy('code')->get() as $c)
                            @php $cmap=['BTC'=>['#1D4ED8','#EFF6FF','#BFDBFE'],'BTP'=>['#059669','#F0FDF4','#BBF7D0'],'RIM'=>['#7C3AED','#F5F3FF','#DDD6FE']]; $col=$cmap[$c->code]??['#64748B','#F8FAFC','#E2E8F0']; @endphp
                            <label style="cursor:pointer;">
                                <input type="radio" name="company_id" value="{{ $c->id }}" required style="display:none;" class="edit-company-radio" onchange="updateEditCompanyCard()">
                                <div class="edit-company-card" data-id="{{ $c->id }}" data-active="{{ $col[0] }}" data-light="{{ $col[1] }}" data-border="{{ $col[2] }}"
                                    style="padding:9px 18px;border-radius:12px;border:2px solid {{ $col[2] }};background:{{ $col[1] }};color:{{ $col[0] }};font-weight:700;font-size:13px;transition:all .2s;user-select:none;display:flex;align-items:center;gap:7px;">
                                    <span style="font-size:10.5px;font-weight:800;background:{{ $col[0] }};color:#fff;padding:2px 7px;border-radius:20px;">{{ $c->code }}</span>
                                    {{ $c->short_name ?? $c->name }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12"><div class="section-divider"><i class="bi bi-card-text me-1"></i>Info Posisi</div></div>
                    <div class="col-md-8"><label class="form-label">Judul Posisi <span class="text-danger">*</span></label><input type="text" name="title" id="edit_title" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Kode Posisi <span class="text-danger">*</span></label><input type="text" name="code" id="edit_code" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Departemen <span class="text-danger">*</span></label><select name="department_id" id="edit_department_id" class="form-select" required><option value="">Pilih departemen</option>@foreach($departments??[] as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Kategori <span class="text-danger">*</span></label><select name="category_id" id="edit_category_id" class="form-select" required><option value="">Pilih kategori</option>@foreach($categories??[] as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-12"><div class="section-divider"><i class="bi bi-sliders me-1"></i>Detail Pekerjaan</div></div>
                    <div class="col-md-4"><label class="form-label">Tipe Pekerjaan</label><select name="employment_type" id="edit_employment_type" class="form-select"><option value="full_time">Full Time</option><option value="part_time">Part Time</option><option value="contract">Kontrak</option><option value="internship">Magang</option></select></div>
                    <div class="col-md-4"><label class="form-label">Tipe Kerja</label><select name="work_type" id="edit_work_type" class="form-select"><option value="onsite">Onsite</option><option value="remote">Remote</option><option value="hybrid">Hybrid</option></select></div>
                    <div class="col-md-4"><label class="form-label">Kuota</label><input type="number" name="quota" id="edit_quota" class="form-control" min="1"></div>
                    <div class="col-12"><label class="form-label">Lokasi</label><input type="text" name="location" id="edit_location" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Gaji Minimum (Rp)</label><input type="number" name="salary_min" id="edit_salary_min" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Gaji Maksimum (Rp)</label><input type="number" name="salary_max" id="edit_salary_max" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Buka</label><input type="date" name="open_date" id="edit_open_date" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Tutup</label><input type="date" name="close_date" id="edit_close_date" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label><textarea name="description" id="edit_description" class="form-control" rows="4" required></textarea></div>
                    <div class="col-12">
                        <label class="form-label d-flex align-items-center justify-content-between">
                            <span>Kualifikasi / Persyaratan</span>
                            <span style="font-size:11px;color:#94A3B8;font-weight:500;">Satu kualifikasi per baris</span>
                        </label>
                        <textarea name="requirements" id="edit_requirements" class="form-control" rows="6" placeholder="Pendidikan minimal S1 Teknik Informatika&#10;Pengalaman 2+ tahun di Laravel&#10;Mahir MySQL & Redis"></textarea>
                        <div style="font-size:11px;color:#94A3B8;margin-top:4px;line-height:1.5;">
                            💡 Tulis tiap kualifikasi di baris baru. Existing data akan terisi otomatis.
                        </div>
                    </div>
                    <div class="col-12"><div class="section-divider"><i class="bi bi-toggles me-1"></i>Pengaturan</div></div>
                    <div class="col-md-6"><label class="form-label">Status</label><select name="status" id="edit_status" class="form-select"><option value="draft">Draft</option><option value="active">Aktif</option><option value="closed">Ditutup</option><option value="paused">Dijeda</option></select></div>
                    <div class="col-md-6">
                        <label class="form-label">Tipe Posisi <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2 mt-1">
                            <label style="cursor:pointer;flex:1;"><input type="radio" name="position_type" value="non_staff" style="display:none;" class="postype-radio-edit" onchange="updatePostypeEdit()"><div class="postype-card-edit" data-val="non_staff" style="padding:10px 8px;border-radius:11px;border:2px solid #BFDBFE;background:#EFF6FF;color:#1D4ED8;font-weight:700;font-size:12px;text-align:center;transition:all .2s;">👷 Non-Staff</div></label>
                            <label style="cursor:pointer;flex:1;"><input type="radio" name="position_type" value="staff" style="display:none;" class="postype-radio-edit" onchange="updatePostypeEdit()"><div class="postype-card-edit" data-val="staff" style="padding:10px 8px;border-radius:11px;border:2px solid #DDD6FE;background:#F5F3FF;color:#7C3AED;font-weight:700;font-size:12px;text-align:center;transition:all .2s;">💼 Staff</div></label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cmodal-footer">
                <button type="button" onclick="closeCModal('modalEdit')" style="padding:9px 20px;border-radius:10px;border:1.5px solid #E5E7EB;background:#fff;color:#374151;font-size:13.5px;font-weight:700;cursor:pointer;">Batal</button>
                <button type="submit" style="padding:9px 24px;border-radius:10px;border:none;background:linear-gradient(135deg,#3B82F6,#2563EB);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(59,130,246,.35);"><i class="bi bi-check2-circle me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- ════ MODAL HAPUS ════ --}}
<div class="cmodal-backdrop" id="modalHapus">
    <div class="cmodal-box" style="max-width:400px;">
        <div style="background:linear-gradient(135deg,#FEF2F2,#FFF1F2);padding:30px 28px 22px;text-align:center;border-bottom:1px solid #FECACA;">
            <div style="width:60px;height:60px;border-radius:18px;background:linear-gradient(135deg,#EF4444,#DC2626);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 6px 20px rgba(239,68,68,.35);"><i class="bi bi-trash3-fill" style="font-size:26px;color:#fff;"></i></div>
            <div style="font-size:18px;font-weight:800;color:#111827;margin-bottom:8px;">Hapus Lowongan?</div>
            <div style="font-size:13px;color:#6B7280;line-height:1.6;">Anda akan menghapus lowongan<br><strong id="hapusNamaLowongan" style="color:#DC2626;"></strong></div>
        </div>
        <div style="padding:20px 24px;">
            <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px 14px;font-size:12.5px;color:#991B1B;display:flex;gap:8px;align-items:flex-start;margin-bottom:18px;">
                <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                <span>Data pelamar yang terhubung juga akan terpengaruh. Tindakan ini tidak dapat dibatalkan.</span>
            </div>
            <div style="display:flex;gap:10px;">
                <button onclick="closeCModal('modalHapus')" style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E5E7EB;background:#fff;color:#374151;font-size:13.5px;font-weight:700;cursor:pointer;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='#fff'"><i class="bi bi-x-lg me-1"></i> Batal</button>
                <form id="formHapusLowongan" method="POST" style="flex:1;margin:0;">
                    @csrf @method('DELETE')
                    <button type="submit" style="width:100%;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#EF4444,#DC2626);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(239,68,68,.3);" onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'"><i class="bi bi-trash3 me-1"></i> Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast"><i class="bi bi-check-circle-fill" style="color:#10B981;"></i> <span id="toastMsg"></span></div>

@endsection

@push('scripts')
<script>
// ── Modal ──
function openCModal(id) { const el=document.getElementById(id);el.style.display='flex';setTimeout(()=>el.classList.add('open'),10); }
function closeCModal(id) { const el=document.getElementById(id);el.classList.remove('open');setTimeout(()=>el.style.display='none',260); }
document.addEventListener('DOMContentLoaded',()=>{
    ['modalTambah','modalEdit','modalHapus'].forEach(id=>{
        document.getElementById(id).addEventListener('click',function(e){ if(e.target===this)closeCModal(id); });
    });
});
document.addEventListener('keydown',e=>{ if(e.key==='Escape')['modalTambah','modalEdit','modalHapus'].forEach(closeCModal); });

// ── Toast ──
function showToast(msg, success=true) {
    const t=document.getElementById('toast');
    t.querySelector('i').className='bi '+(success?'bi-check-circle-fill':'bi-x-circle-fill');
    t.querySelector('i').style.color=success?'#10B981':'#EF4444';
    document.getElementById('toastMsg').textContent=msg;
    t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'),3000);
}

// ── Toggle Status (AJAX) — update AG Grid row data ──
function toggleStatus(id, currentStatus) {
    fetch('{{ url("hrd/jobs") }}/'+id+'/toggle-status', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({})
    })
    .then(r=>r.json())
    .then(data=>{
        if (window._agJobsApi) {
            const node = window._agJobsApi.getRowNode('job-'+id);
            if (node) {
                node.setDataValue('status', data.status);
            }
        }
        showToast(data.message);
    })
    .catch(()=>showToast('Gagal mengubah status', false));
}

// ── AG Grid filter helpers ──
function jobsFilterStatus(status) {
    if (!window._agJobsApi) return;
    const inst = window._agJobsApi.getFilterInstance('status');
    if (!inst) return;
    if (status === '') {
        window._agJobsApi.setFilterModel(null);
    } else {
        inst.setModel({ type: 'equals', filter: status });
    }
    window._agJobsApi.onFilterChanged();
}

// ── Bulk action: ubah status massal via per-row toggle ──
function jobsBulkClear() {
    if (window._agJobsApi) window._agJobsApi.deselectAll();
    jobsUpdateBulkBar();
}
function jobsUpdateBulkBar() {
    if (!window._agJobsApi) return;
    const rows = window._agJobsApi.getSelectedRows();
    const el = document.getElementById('jobsBulkCount');
    if (el) el.textContent = rows.length;
    document.getElementById('jobsBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
async function jobsBulkAction(targetStatus) {
    if (!window._agJobsApi) return;
    const rows = window._agJobsApi.getSelectedRows();
    if (rows.length === 0) return;
    const verb = {active:'Aktifkan',paused:'Pause',closed:'Tutup'}[targetStatus] || targetStatus;
    if (!confirm(`${verb} ${rows.length} lowongan ke status "${targetStatus}"?`)) return;
    const targets = rows.filter(r => r.status !== targetStatus);
    if (targets.length === 0) { showToast('Semua sudah berstatus ' + targetStatus); return; }
    let okCount = 0, failCount = 0;
    for (const row of targets) {
        // Loop toggle sampai status sama dengan target (max 3x karena hanya 4 status)
        for (let i = 0; i < 4 && row.status !== targetStatus; i++) {
            try {
                const res = await fetch('{{ url("hrd/jobs") }}/'+row.id+'/toggle-status', {
                    method: 'POST',
                    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    body: JSON.stringify({})
                });
                const data = await res.json();
                row.status = data.status;
            } catch (e) { failCount++; break; }
        }
        if (row.status === targetStatus) {
            okCount++;
            const node = window._agJobsApi.getRowNode('job-'+row.id);
            if (node) node.setDataValue('status', targetStatus);
        } else failCount++;
    }
    window._agJobsApi.deselectAll();
    jobsUpdateBulkBar();
    showToast(`${okCount} berhasil${failCount?', '+failCount+' gagal':''}`, failCount === 0);
}

// ── Hapus ──
function openHapusModal(id, nama) {
    document.getElementById('hapusNamaLowongan').textContent = '"'+nama+'"';
    document.getElementById('formHapusLowongan').action = '{{ url("hrd/jobs") }}/'+id;
    openCModal('modalHapus');
}

// ── Edit ──
// Helper baru: lookup data dari window._jobsData biar tidak perlu pass
// argumen panjang (apalagi requirements multiline yang susah di-escape ke
// attribute HTML). Dipakai oleh AG Grid actionRenderer.
function bukaModalEditById(id) {
    const row = (window._jobsData || []).find(r => Number(r.id) === Number(id));
    if (!row) { console.error('bukaModalEditById: row not found', id); return; }
    bukaModalEdit({
        id:           row.id,
        title:        row.title,
        code:         row.code,
        deptId:       row.department_id,
        catId:        row.category_id,
        empType:      row.employment_type,
        workType:     row.work_type,
        quota:        row.quota,
        location:     row.location,
        salMin:       row.salary_min ?? '',
        salMax:       row.salary_max ?? '',
        openDate:     row.open_date || '',
        closeDate:    row.close_date_iso || '',
        status:       row.status,
        description:  row.description || '',
        requirements: row.requirements || '',
        companyId:    row.company_id,
        positionType: row.position_type,
    });
}

// Argumen positional terlalu banyak — refactor pakai object agar mudah extend.
function bukaModalEdit(opts) {
    const o = (typeof opts === 'object' && opts !== null) ? opts : null;
    if (!o) { console.error('bukaModalEdit: argumen harus object'); return; }
    document.getElementById('formEditLowongan').action = '{{ url("hrd/jobs") }}/'+o.id;
    document.getElementById('editModalSubtitle').textContent = o.title;
    document.getElementById('edit_title').value           = o.title;
    document.getElementById('edit_code').value            = o.code;
    document.getElementById('edit_department_id').value   = o.deptId;
    document.getElementById('edit_category_id').value     = o.catId;
    document.getElementById('edit_employment_type').value = o.empType;
    document.getElementById('edit_work_type').value       = o.workType;
    document.getElementById('edit_quota').value           = o.quota;
    document.getElementById('edit_location').value        = o.location;
    document.getElementById('edit_salary_min').value      = o.salMin!='null'?o.salMin:'';
    document.getElementById('edit_salary_max').value      = o.salMax!='null'?o.salMax:'';
    document.getElementById('edit_open_date').value       = o.openDate;
    document.getElementById('edit_close_date').value      = o.closeDate;
    document.getElementById('edit_status').value          = o.status;
    document.getElementById('edit_description').value     = o.description;
    document.getElementById('edit_requirements').value    = o.requirements || '';
    document.querySelectorAll('.edit-company-radio').forEach(r=>r.checked=(r.value==o.companyId));
    updateEditCompanyCard();
    document.querySelectorAll('.postype-radio-edit').forEach(r=>r.checked=(r.value===o.positionType));
    updatePostypeEdit();
    openCModal('modalEdit');
}

// ── Company cards ──
function _updateCards(sel, radioSel) {
    const checked = document.querySelector(radioSel+':checked');
    document.querySelectorAll(sel).forEach(card=>{
        const a=card.dataset.active,l=card.dataset.light,b=card.dataset.border;
        if(checked&&checked.value==card.dataset.id){card.style.border='2.5px solid '+a;card.style.background=a;card.style.color='#fff';card.style.boxShadow='0 4px 14px rgba(0,0,0,.18)';card.style.transform='translateY(-2px)';card.querySelector('span').style.background='rgba(255,255,255,.25)';}
        else{card.style.border='2px solid '+b;card.style.background=l;card.style.color=a;card.style.boxShadow='none';card.style.transform='';card.querySelector('span').style.background=a;}
    });
}
function updateAddCompanyCard() { _updateCards('.add-company-card','.add-company-radio'); }
function updateEditCompanyCard() { _updateCards('.edit-company-card','.edit-company-radio'); }

// ── Position type cards ──
function _updatePostype(cardSel, radioSel) {
    const checked=document.querySelector(radioSel+':checked');
    document.querySelectorAll(cardSel).forEach(card=>{
        const isNS=card.dataset.val==='non_staff';
        const a=isNS?'#1D4ED8':'#7C3AED',l=isNS?'#EFF6FF':'#F5F3FF',b=isNS?'#BFDBFE':'#DDD6FE';
        if(checked&&checked.value===card.dataset.val){card.style.background=a;card.style.border='2.5px solid '+a;card.style.color='#fff';}
        else{card.style.background=l;card.style.border='2px solid '+b;card.style.color=a;}
    });
}
function updatePostypeAdd() { _updatePostype('.postype-card-add','.postype-radio-add'); }
function updatePostypeEdit() { _updatePostype('.postype-card-edit','.postype-radio-edit'); }

</script>

{{-- ═══ AG GRID LIBRARY + INIT — Jobs/Lowongan ═══ --}}
<script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/dist/ag-grid-community.min.js"></script>
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escJs   = s => String(s ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/\n/g, '\\n').replace(/`/g, '\\`');

    const positionRenderer = (params) => {
        const r = params.data;
        const companyBadge = r.company_code
            ? `<span style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;">${esc(r.company_code)}</span>`
            : '';
        const staffBadge = r.position_type === 'staff'
            ? `<span style="background:#F5F3FF;color:#7C3AED;font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;">💼 Staff</span>`
            : '';
        const codeBadge = `<span style="font-size:11px;color:#9CA3AF;font-family:monospace;background:#F3F4F6;padding:1px 7px;border-radius:5px;">${esc(r.code)}</span>`;
        return `<div style="line-height:1.4;">
            <div style="font-size:13.5px;font-weight:700;color:#111827;">${esc(r.title)}</div>
            <div style="display:flex;align-items:center;gap:6px;margin-top:4px;flex-wrap:wrap;">${codeBadge}${companyBadge}${staffBadge}</div>
        </div>`;
    };

    const empTypeRenderer = (params) => {
        return `<span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;background:#EEF2FF;color:#4F46E5;"><i class="bi bi-clock" style="font-size:10px;"></i> ${esc(params.value)}</span>`;
    };

    const pelamarRenderer = (params) => {
        const v = params.value;
        if (v > 0) return `<span style="font-size:14px;font-weight:800;color:#2563EB;background:#EFF6FF;padding:3px 10px;border-radius:20px;">${v}</span>`;
        return `<span style="font-size:13px;color:#D1D5DB;font-weight:600;">0</span>`;
    };

    const deadlineRenderer = (params) => {
        const r = params.data;
        if (!r.close_date_fmt) return '<span style="font-size:12px;color:#D1D5DB;">–</span>';
        const dl = r.days_left;
        let badge = '';
        if (dl !== null && dl !== undefined) {
            if (dl < 0) badge = `<div style="font-size:11px;color:#9CA3AF;margin-top:2px;">Sudah tutup</div>`;
            else if (dl <= 7) badge = `<div style="font-size:11px;color:#EF4444;font-weight:700;margin-top:2px;">⚡ ${dl}h lagi</div>`;
        }
        return `<div style="line-height:1.3;"><div style="font-size:13px;color:#374151;font-weight:500;">${esc(r.close_date_fmt)}</div>${badge}</div>`;
    };

    const statusRenderer = (params) => {
        const r = params.data;
        const sc = {
            active: {bg:'#D1FAE5',color:'#065F46',dot:'#10B981',label:'Active'},
            draft:  {bg:'#F1F5F9',color:'#475569',dot:'#94A3B8',label:'Draft'},
            closed: {bg:'#FEE2E2',color:'#991B1B',dot:'#EF4444',label:'Closed'},
            paused: {bg:'#FEF3C7',color:'#92400E',dot:'#F59E0B',label:'Paused'},
        };
        const s = sc[r.status] || sc.draft;
        return `<span class="status-badge-${r.id}" style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11.5px;font-weight:700;background:${s.bg};color:${s.color};cursor:pointer;" title="Klik untuk toggle status" onclick="toggleStatus(${r.id},'${r.status}')"><span style="width:6px;height:6px;border-radius:50%;background:${s.dot};display:inline-block;"></span>${s.label}</span>`;
    };

    const actionRenderer = (params) => {
        const r = params.data;
        const safeTitle = escJs(r.title);
        const viewUrl = '{{ url("/jobs") }}/' + r.id;
        return `<div style="display:flex;gap:6px;align-items:center;justify-content:flex-start;">
            <a class="btn-act" style="background:#ECFEFF;color:#0E7490;text-decoration:none;" onmouseover="this.style.background='#CFFAFE'" onmouseout="this.style.background='#ECFEFF'"
                href="${escAttr(viewUrl)}" target="_blank" rel="noopener" title="Lihat halaman publik lowongan (preview seperti pelamar lihat)">
                <i class="bi bi-eye-fill" style="font-size:11px;"></i> View
            </a>
            <button class="btn-act" style="background:#EEF2FF;color:#4F46E5;" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'"
                onclick="bukaModalEditById(${r.id})" title="Edit lowongan">
                <i class="bi bi-pencil-fill" style="font-size:11px;"></i> Edit
            </button>
            <button class="btn-act" style="background:#FEF2F2;color:#EF4444;" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'"
                onclick="openHapusModal(${r.id},'${safeTitle}')" title="Hapus lowongan">
                <i class="bi bi-trash3-fill" style="font-size:11px;"></i>
            </button>
        </div>`;
    };

    const columnDefs = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 50, minWidth: 50, maxWidth: 50, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Posisi', field: 'title', minWidth: 280, flex: 2, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs: 200 }, valueGetter: p => `${p.data.title} ${p.data.code} ${p.data.company_name} ${p.data.position_type}` },
        { headerName: 'Departemen', field: 'department_name', minWidth: 140, flex: 1, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, cellStyle: { fontSize: '13px', color: '#374151', fontWeight: '500' } },
        { headerName: 'Tipe', field: 'emp_label', minWidth: 130, cellRenderer: empTypeRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } },
        { headerName: 'Pelamar', field: 'applications', minWidth: 100, cellRenderer: pelamarRenderer, filter: 'agNumberColumnFilter', filterParams: { buttons:['clear'] }, cellStyle: { textAlign: 'center' }, headerClass: 'text-center' },
        { headerName: 'Kuota', field: 'quota', minWidth: 80, filter: 'agNumberColumnFilter', filterParams: { buttons:['clear'] }, cellStyle: { textAlign: 'center', fontSize: '13px', fontWeight: '700', color: '#374151' }, headerClass: 'text-center' },
        { headerName: 'Deadline', field: 'close_date_iso', minWidth: 140, cellRenderer: deadlineRenderer, filter: 'agDateColumnFilter', filterParams: { buttons:['clear'], comparator: (filterDate, cellValue) => { if (!cellValue) return -1; const d = new Date(cellValue); if (d < filterDate) return -1; if (d > filterDate) return 1; return 0; }} },
        { headerName: 'Status', field: 'status', minWidth: 110, cellRenderer: statusRenderer, filter: 'agSetColumnFilter', filterParams: { buttons:['clear'], values: ['active','draft','paused','closed'] } },
        { headerName: 'Aksi', minWidth: 190, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, pinned: 'right' },
    ];

    const opts = {
        columnDefs, rowData: window._jobsData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple', suppressRowClickSelection: true, animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 64, headerHeight: 42, floatingFiltersHeight: 38,
        domLayout: 'autoHeight',
        getRowId: p => 'job-' + p.data.id,
        onSelectionChanged: () => jobsUpdateBulkBar(),
        onFilterChanged: () => {
            const visible = window._agJobsApi.getDisplayedRowCount();
            const el = document.getElementById('jobsCountVisible');
            if (el) el.textContent = visible;
        },
        onGridReady: (p) => {
            window._agJobsApi = p.api;
            p.api.sizeColumnsToFit();
        },
        overlayNoRowsTemplate: '<div style="padding:60px 20px;text-align:center;color:#94A3B8;"><div style="width:64px;height:64px;border-radius:20px;background:#F0F4FF;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><i class="bi bi-briefcase" style="font-size:28px;color:#A5B4FC;"></i></div><div style="font-size:15px;font-weight:700;color:#374151;margin-bottom:6px;">Belum ada lowongan</div><div style="font-size:13px;color:#9CA3AF;">Mulai buat lowongan pertama Anda</div></div>',
    };

    function go() {
        const div = document.getElementById('agJobsGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);

        // Quick search → AG Grid quick filter (instant)
        const search = document.getElementById('jobsQuickSearch');
        if (search) {
            search.addEventListener('input', (e) => {
                if (window._agJobsApi) window._agJobsApi.setGridOption('quickFilterText', e.target.value);
            });
        }
        // Reset filters button
        const clearBtn = document.getElementById('jobsClearFilters');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (search) search.value = '';
                if (window._agJobsApi) {
                    window._agJobsApi.setGridOption('quickFilterText', '');
                    window._agJobsApi.setFilterModel(null);
                }
            });
        }
        // Export CSV — pakai AG Grid built-in (respect filter + sort current)
        const exportBtn = document.getElementById('jobsExportCsv');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => {
                if (window._agJobsApi) {
                    window._agJobsApi.exportDataAsCsv({
                        fileName: 'lowongan-' + new Date().toISOString().slice(0,10) + '.csv',
                        columnKeys: ['title','code','department_name','emp_label','applications','quota','close_date_iso','status'],
                        processCellCallback: (params) => {
                            // Untuk kolom Posisi, ambil cuma title (bukan render HTML)
                            if (params.column.getColId() === 'title') return params.node.data.title;
                            return params.value;
                        }
                    });
                }
            });
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
