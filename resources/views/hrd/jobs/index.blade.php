@extends('layouts.app')
@section('title','Kelola Lowongan')
@section('page-title','Kelola Lowongan Kerja')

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
        <div class="stat-card" style="cursor:pointer;" onclick="@if($key!='pelamar') setFilter('status','{{ $key=='total'?'':$key }}') @endif">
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

{{-- ── Filter Bar ── --}}
<form method="GET" action="{{ route('hrd.jobs') }}" id="filterForm">
<div class="filter-bar">
    <div class="row g-2 align-items-center">

        {{-- Search --}}
        <div class="col-md-4">
            <div style="position:relative;">
                <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:13px;"></i>
                <input type="text" name="search" class="search-input" placeholder="Cari posisi, kode, lokasi..."
                    value="{{ request('search') }}" autocomplete="off">
            </div>
        </div>

        {{-- Filter Status --}}
        <div class="col-md-2">
            <select name="status" class="filter-select w-100" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['active'=>'Active','draft'=>'Draft','closed'=>'Closed','paused'=>'Paused'] as $val=>$lbl)
                <option value="{{ $val }}" @selected(request('status')===$val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>

        {{-- Filter Departemen --}}
        <div class="col-md-2">
            <select name="department_id" class="filter-select w-100" onchange="this.form.submit()">
                <option value="">Semua Dept.</option>
                @foreach($departments as $d)
                <option value="{{ $d->id }}" @selected(request('department_id')==$d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Filter Tipe Posisi --}}
        <div class="col-md-2">
            <select name="position_type" class="filter-select w-100" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="non_staff" @selected(request('position_type')==='non_staff')>👷 Non-Staff</option>
                <option value="staff"     @selected(request('position_type')==='staff')>💼 Staff</option>
            </select>
        </div>

        {{-- Sort --}}
        <div class="col-md-2">
            <select name="sort" class="filter-select w-100" onchange="this.form.submit()">
                <option value="latest"      @selected(request('sort','latest')==='latest')>Terbaru</option>
                <option value="title_asc"   @selected(request('sort')==='title_asc')>Judul A-Z</option>
                <option value="title_desc"  @selected(request('sort')==='title_desc')>Judul Z-A</option>
                <option value="pelamar_desc"@selected(request('sort')==='pelamar_desc')>Pelamar ↓</option>
                <option value="pelamar_asc" @selected(request('sort')==='pelamar_asc')>Pelamar ↑</option>
                <option value="deadline_asc"@selected(request('sort')==='deadline_asc')>Deadline Terdekat</option>
            </select>
        </div>

        {{-- Tombol Search + Reset + Export --}}
        <div class="col-12">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="submit"
                    style="padding:7px 18px;border-radius:9px;border:none;background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <i class="bi bi-search"></i> Cari
                </button>

                @if(request()->hasAny(['search','status','department_id','position_type','sort']))
                <a href="{{ route('hrd.jobs') }}"
                    style="padding:7px 16px;border-radius:9px;border:1.5px solid #E5E7EB;background:#fff;color:#6B7280;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-x-circle"></i> Reset
                </a>

                {{-- Active filter badges --}}
                @if(request('search'))
                    <span class="filter-active-badge"><i class="bi bi-search"></i> "{{ request('search') }}"</span>
                @endif
                @if(request('status'))
                    <span class="filter-active-badge"><i class="bi bi-circle-fill" style="font-size:7px;"></i> {{ ucfirst(request('status')) }}</span>
                @endif
                @if(request('department_id'))
                    @php $dName = $departments->firstWhere('id',request('department_id'))?->name; @endphp
                    @if($dName)<span class="filter-active-badge"><i class="bi bi-building"></i> {{ $dName }}</span>@endif
                @endif
                @if(request('position_type'))
                    <span class="filter-active-badge">{{ request('position_type')==='staff'?'💼 Staff':'👷 Non-Staff' }}</span>
                @endif
                @endif

                {{-- Export CSV --}}
                <a href="{{ route('hrd.jobs.export') }}?{{ http_build_query(request()->only(['search','status','department_id','position_type'])) }}"
                    style="margin-left:auto;padding:7px 16px;border-radius:9px;border:1.5px solid #10B981;color:#10B981;background:#F0FDF4;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;"
                    onmouseover="this.style.background='#DCFCE7'" onmouseout="this.style.background='#F0FDF4'">
                    <i class="bi bi-download"></i> Export CSV
                </a>
            </div>
        </div>
    </div>
</div>
</form>

{{-- ── Main Card ── --}}
<div class="card" style="border-radius:20px;overflow:hidden;border:1px solid #E8ECEF;box-shadow:0 4px 24px rgba(0,0,0,.06);">
    <div style="padding:18px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #F0F4FF;background:#fff;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,#6366F1,#8B5CF6);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-briefcase-fill" style="color:#fff;font-size:17px;"></i>
            </div>
            <div>
                <div style="font-size:15px;font-weight:800;color:#111827;">Daftar Lowongan</div>
                <div style="font-size:12px;color:#9CA3AF;">
                    {{ $jobs->total() }} posisi ditemukan
                    @if(request()->hasAny(['search','status','department_id','position_type']))
                    <span style="color:#6366F1;font-weight:600;">(difilter)</span>
                    @endif
                </div>
            </div>
        </div>
        <button onclick="openCModal('modalTambah')"
            style="padding:9px 20px;border-radius:11px;border:none;background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;box-shadow:0 4px 14px rgba(99,102,241,.35);"
            onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
            <i class="bi bi-plus-lg"></i> Buat Lowongan
        </button>
    </div>

    <div style="overflow-x:auto;">
        <table class="jobs-table">
            <thead>
                <tr>
                    <th>Posisi</th>
                    <th>Departemen</th>
                    <th>Tipe</th>
                    <th style="text-align:center;" class="sortable" onclick="setSort('pelamar_desc','pelamar_asc')">
                        Pelamar <i class="bi bi-arrow-down-up sort-icon {{ in_array(request('sort'),['pelamar_desc','pelamar_asc'])?'active':'' }}"></i>
                    </th>
                    <th style="text-align:center;">Kuota</th>
                    <th class="sortable" onclick="setSort('deadline_asc','deadline_desc')">
                        Deadline <i class="bi bi-arrow-down-up sort-icon {{ in_array(request('sort'),['deadline_asc','deadline_desc'])?'active':'' }}"></i>
                    </th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                @php
                    $sc = [
                        'active' =>['bg'=>'#D1FAE5','color'=>'#065F46','dot'=>'#10B981','label'=>'Active'],
                        'draft'  =>['bg'=>'#F1F5F9','color'=>'#475569','dot'=>'#94A3B8','label'=>'Draft'],
                        'closed' =>['bg'=>'#FEE2E2','color'=>'#991B1B','dot'=>'#EF4444','label'=>'Closed'],
                        'paused' =>['bg'=>'#FEF3C7','color'=>'#92400E','dot'=>'#F59E0B','label'=>'Paused'],
                    ];
                    $st = $sc[$job->status] ?? $sc['draft'];
                    $empLabels = ['full_time'=>'Full Time','part_time'=>'Part Time','contract'=>'Kontrak','internship'=>'Magang'];
                    $daysLeft = $job->close_date ? now()->diffInDays($job->close_date, false) : null;
                @endphp
                <tr id="row-{{ $job->id }}">
                    <td>
                        <div style="font-size:13.5px;font-weight:700;color:#111827;">{{ $job->title }}</div>
                        <div style="display:flex;align-items:center;gap:6px;margin-top:4px;">
                            <span style="font-size:11px;color:#9CA3AF;font-family:monospace;background:#F3F4F6;padding:1px 7px;border-radius:5px;">{{ $job->code }}</span>
                            @include('hrd.nonstaff._company-badge', ['company' => $job->company ?? null])
                            @if(($job->position_type??'')=='staff')
                                <span style="font-size:10px;background:#F5F3FF;color:#7C3AED;padding:1px 7px;border-radius:20px;font-weight:700;">💼 Staff</span>
                            @endif
                        </div>
                    </td>
                    <td style="font-size:13px;color:#374151;font-weight:500;">{{ $job->department->name ?? '-' }}</td>
                    <td>
                        <span class="badge-type" style="background:#EEF2FF;color:#4F46E5;">
                            <i class="bi bi-clock" style="font-size:10px;"></i>
                            {{ $empLabels[$job->employment_type] ?? ucfirst($job->employment_type) }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        @if($job->applications_count > 0)
                            <span style="font-size:14px;font-weight:800;color:#2563EB;background:#EFF6FF;padding:3px 10px;border-radius:20px;">{{ $job->applications_count }}</span>
                        @else
                            <span style="font-size:13px;color:#D1D5DB;font-weight:600;">0</span>
                        @endif
                    </td>
                    <td style="text-align:center;font-size:13px;font-weight:700;color:#374151;">{{ $job->quota }}</td>
                    <td>
                        @if($job->close_date)
                            <div style="font-size:13px;color:#374151;font-weight:500;">{{ $job->close_date->format('d M Y') }}</div>
                            @if($daysLeft !== null && $daysLeft >= 0 && $daysLeft <= 7)
                                <div style="font-size:11px;color:#EF4444;font-weight:700;margin-top:2px;">⚡ {{ $daysLeft }}h lagi</div>
                            @elseif($daysLeft !== null && $daysLeft < 0)
                                <div style="font-size:11px;color:#9CA3AF;margin-top:2px;">Sudah tutup</div>
                            @endif
                        @else
                            <span style="font-size:12px;color:#D1D5DB;">–</span>
                        @endif
                    </td>
                    <td>
                        {{-- Toggle Status --}}
                        <div style="display:flex;align-items:center;gap:6px;">
                            <span class="badge-status status-badge-{{ $job->id }}"
                                style="background:{{ $st['bg'] }};color:{{ $st['color'] }};cursor:pointer;"
                                title="Klik untuk toggle status"
                                onclick="toggleStatus({{ $job->id }}, '{{ $job->status }}')">
                                <span style="width:6px;height:6px;border-radius:50%;background:{{ $st['dot'] }};display:inline-block;"></span>
                                <span class="status-label-{{ $job->id }}">{{ $st['label'] }}</span>
                            </span>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button class="btn-act" style="background:#EEF2FF;color:#4F46E5;"
                                onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'"
                                onclick="bukaModalEdit({{ $job->id }},'{{ addslashes($job->title) }}','{{ $job->code }}',{{ $job->department_id }},{{ $job->category_id }},'{{ $job->employment_type }}','{{ $job->work_type }}',{{ $job->quota }},'{{ addslashes($job->location ?? '') }}','{{ $job->salary_min }}','{{ $job->salary_max }}','{{ $job->open_date?->format('Y-m-d') }}','{{ $job->close_date?->format('Y-m-d') }}','{{ $job->status }}',`{{ addslashes($job->description) }}`,{{ $job->company_id ?? 'null' }},'{{ $job->position_type ?? 'non_staff' }}')">
                                <i class="bi bi-pencil-fill" style="font-size:11px;"></i> Edit
                            </button>
                            <button class="btn-act" style="background:#FEF2F2;color:#EF4444;"
                                onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'"
                                onclick="openHapusModal({{ $job->id }},'{{ addslashes($job->title) }}')">
                                <i class="bi bi-trash3-fill" style="font-size:11px;"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:60px 20px;">
                        <div style="width:64px;height:64px;border-radius:20px;background:#F0F4FF;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                            <i class="bi bi-briefcase" style="font-size:28px;color:#A5B4FC;"></i>
                        </div>
                        <div style="font-size:15px;font-weight:700;color:#374151;margin-bottom:6px;">
                            @if(request()->hasAny(['search','status','department_id','position_type']))
                                Tidak ada lowongan yang cocok
                            @else
                                Belum ada lowongan
                            @endif
                        </div>
                        <div style="font-size:13px;color:#9CA3AF;margin-bottom:16px;">
                            @if(request()->hasAny(['search','status','department_id','position_type']))
                                Coba ubah filter atau kata pencarian
                            @else
                                Mulai buat lowongan pertama Anda
                            @endif
                        </div>
                        @if(request()->hasAny(['search','status','department_id','position_type']))
                            <a href="{{ route('hrd.jobs') }}" style="padding:9px 22px;border-radius:10px;border:1.5px solid #E5E7EB;background:#fff;color:#374151;font-size:13px;font-weight:700;text-decoration:none;">
                                <i class="bi bi-x-circle me-1"></i> Reset Filter
                            </a>
                        @else
                            <button onclick="openCModal('modalTambah')" style="padding:9px 22px;border-radius:10px;border:none;background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                                <i class="bi bi-plus-lg me-1"></i> Buat Lowongan
                            </button>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jobs->hasPages())
    <div style="padding:14px 24px;border-top:1px solid #F0F4FF;background:#FAFBFF;">
        {{ $jobs->links() }}
    </div>
    @endif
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

// ── Toggle Status (AJAX) ──
function toggleStatus(id, currentStatus) {
    const map = {active:'paused',paused:'active',draft:'active',closed:'active'};
    const newStatus = map[currentStatus] || 'active';
    const labels = {active:{bg:'#D1FAE5',color:'#065F46',dot:'#10B981',label:'Active'},draft:{bg:'#F1F5F9',color:'#475569',dot:'#94A3B8',label:'Draft'},closed:{bg:'#FEE2E2',color:'#991B1B',dot:'#EF4444',label:'Closed'},paused:{bg:'#FEF3C7',color:'#92400E',dot:'#F59E0B',label:'Paused'}};

    fetch('{{ url("hrd/jobs") }}/'+id+'/toggle-status', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({})
    })
    .then(r=>r.json())
    .then(data=>{
        const s = labels[data.status] || labels.draft;
        const badge = document.querySelector('.status-badge-'+id);
        const label = document.querySelector('.status-label-'+id);
        if (badge) {
            badge.style.background = s.bg;
            badge.style.color = s.color;
            badge.setAttribute('onclick', "toggleStatus("+id+", '"+data.status+"')");
            badge.querySelector('span:first-child').style.background = s.dot;
        }
        if (label) label.textContent = s.label;
        showToast(data.message);
    })
    .catch(()=>showToast('Gagal mengubah status', false));
}

// ── Filter helpers ──
function setFilter(name, value) {
    const form = document.getElementById('filterForm');
    form.querySelector('[name="'+name+'"]').value = value;
    form.submit();
}
function setSort(asc, desc) {
    const current = new URLSearchParams(window.location.search).get('sort');
    const next = current === asc ? desc : asc;
    document.querySelector('[name="sort"]').value = next;
    document.getElementById('filterForm').submit();
}

// ── Hapus ──
function openHapusModal(id, nama) {
    document.getElementById('hapusNamaLowongan').textContent = '"'+nama+'"';
    document.getElementById('formHapusLowongan').action = '{{ url("hrd/jobs") }}/'+id;
    openCModal('modalHapus');
}

// ── Edit ──
function bukaModalEdit(id,title,code,deptId,catId,empType,workType,quota,location,salMin,salMax,openDate,closeDate,status,description,companyId,positionType) {
    document.getElementById('formEditLowongan').action = '{{ url("hrd/jobs") }}/'+id;
    document.getElementById('editModalSubtitle').textContent = title;
    document.getElementById('edit_title').value           = title;
    document.getElementById('edit_code').value            = code;
    document.getElementById('edit_department_id').value   = deptId;
    document.getElementById('edit_category_id').value     = catId;
    document.getElementById('edit_employment_type').value = empType;
    document.getElementById('edit_work_type').value       = workType;
    document.getElementById('edit_quota').value           = quota;
    document.getElementById('edit_location').value        = location;
    document.getElementById('edit_salary_min').value      = salMin!='null'?salMin:'';
    document.getElementById('edit_salary_max').value      = salMax!='null'?salMax:'';
    document.getElementById('edit_open_date').value       = openDate;
    document.getElementById('edit_close_date').value      = closeDate;
    document.getElementById('edit_status').value          = status;
    document.getElementById('edit_description').value     = description;
    document.querySelectorAll('.edit-company-radio').forEach(r=>r.checked=(r.value==companyId));
    updateEditCompanyCard();
    document.querySelectorAll('.postype-radio-edit').forEach(r=>r.checked=(r.value===positionType));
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

// Search on enter
document.querySelector('.search-input')?.addEventListener('keydown', e => { if(e.key==='Enter') document.getElementById('filterForm').submit(); });
</script>
@endpush
