@extends('layouts.app')
@section('title','Laporan Rekrutmen')
@section('page-title','Laporan & Analytics')

@push('styles')
<style>
    /* ── Hero ── */
    .rep-hero {
        background:linear-gradient(135deg,#1E3A8A 0%,#2563EB 50%,#7C3AED 100%);
        border-radius:16px; padding:24px 28px; color:#fff; position:relative; overflow:hidden;
    }
    .rep-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,.06); }
    .rep-hero::after  { content:''; position:absolute; bottom:-80px; left:30%; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.04); }
    .rep-hero-inner { position:relative; z-index:1; display:flex; align-items:center; gap:18px; flex-wrap:wrap; }
    .rep-hero .icon-xl { width:56px; height:56px; border-radius:14px; background:rgba(255,255,255,.18); backdrop-filter:blur(8px); display:flex; align-items:center; justify-content:center; font-size:26px; flex-shrink:0; }
    .rep-hero h4 { font-family:'Sora',sans-serif; font-weight:800; margin:0 0 4px; font-size:20px; letter-spacing:.3px; }
    .rep-hero p { font-size:13.5px; margin:0; opacity:.88; line-height:1.5; }
    .rep-period { background:rgba(255,255,255,.16); padding:10px 16px; border-radius:11px; backdrop-filter:blur(8px); }
    .rep-period .lbl { font-size:10.5px; font-weight:700; opacity:.75; text-transform:uppercase; letter-spacing:1.2px; }
    .rep-period .val { font-family:'Sora',sans-serif; font-weight:700; font-size:14.5px; margin-top:2px; }

    /* ── Filter Card ── */
    .filter-card { background:#fff; border:1.5px solid #E2E8F0; border-radius:14px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,.04); }
    .filter-card .form-label { font-size:11.5px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:.5px; margin-bottom:5px; }
    .filter-card .form-control, .filter-card .form-select { font-size:13px; padding:8px 12px; border:1.5px solid #E2E8F0; border-radius:9px; background:#FAFAFA; transition:border .15s; }
    .filter-card .form-control:focus, .filter-card .form-select:focus { border-color:#2563EB; background:#fff; box-shadow:0 0 0 3px rgba(37,99,235,.12); }

    /* ── KPI Grid ── */
    .kpi-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:14px; }
    .kpi-tile { background:#fff; border:1.5px solid #E2E8F0; border-radius:13px; padding:16px 18px; transition:all .15s; }
    .kpi-tile:hover { border-color:#CBD5E1; box-shadow:0 2px 10px rgba(0,0,0,.05); transform:translateY(-1px); }
    .kpi-tile .top { display:flex; align-items:center; gap:10px; margin-bottom:10px; }
    .kpi-tile .ic { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
    .kpi-tile .lbl { font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:.4px; }
    .kpi-tile .val { font-family:'Sora',sans-serif; font-size:26px; font-weight:800; line-height:1; }
    .kpi-tile .hint { font-size:11px; color:#94A3B8; margin-top:6px; }

    /* ── Section Title ── */
    .rep-section-title { font-size:13px; font-weight:800; color:#0F172A; text-transform:uppercase; letter-spacing:.8px; display:flex; align-items:center; gap:8px; margin-bottom:12px; padding-bottom:8px; border-bottom:2px solid #E2E8F0; }
    .rep-section-title i { color:#2563EB; font-size:16px; }

    /* ── Cards ── */
    .rep-card { background:#fff; border:1.5px solid #E2E8F0; border-radius:14px; overflow:hidden; height:100%; }
    .rep-card-header { padding:14px 18px; border-bottom:1px solid #F1F5F9; display:flex; align-items:center; justify-content:space-between; gap:8px; }
    .rep-card-header .title { font-size:13.5px; font-weight:800; color:#0F172A; display:flex; align-items:center; gap:8px; }
    .rep-card-body { padding:16px 18px; }

    /* ── Funnel Bar ── */
    .funnel-row { display:grid; grid-template-columns:130px 1fr 60px; align-items:center; gap:12px; margin-bottom:10px; }
    .funnel-row .lbl { font-size:12.5px; font-weight:700; color:#334155; text-align:right; }
    .funnel-row .bar-wrap { height:28px; background:#F1F5F9; border-radius:8px; overflow:hidden; position:relative; }
    .funnel-row .bar { height:100%; display:flex; align-items:center; justify-content:flex-end; padding:0 11px; color:#fff; font-weight:700; font-size:12px; border-radius:8px; transition:width .6s ease; }
    .funnel-row .pct { font-size:11.5px; color:#64748B; text-align:left; font-weight:700; }
    .funnel-color-applied    { background:linear-gradient(90deg,#3B82F6,#60A5FA); }
    .funnel-color-screening  { background:linear-gradient(90deg,#8B5CF6,#A78BFA); }
    .funnel-color-interview  { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
    .funnel-color-assessment { background:linear-gradient(90deg,#EC4899,#F472B6); }
    .funnel-color-mcu        { background:linear-gradient(90deg,#14B8A6,#2DD4BF); }
    .funnel-color-offered    { background:linear-gradient(90deg,#10B981,#34D399); }
    .funnel-color-hired      { background:linear-gradient(90deg,#059669,#10B981); }
    .funnel-color-rejected   { background:linear-gradient(90deg,#EF4444,#F87171); }

    /* ── Mini Stat ── */
    .mini-stat { display:flex; justify-content:space-between; align-items:center; padding:9px 0; border-bottom:1px dashed #F1F5F9; font-size:13px; }
    .mini-stat:last-child { border-bottom:none; }
    .mini-stat .lbl { color:#475569; font-size:12.5px; }
    .mini-stat .val { font-weight:700; font-size:13.5px; }

    /* ── Trend Table ── */
    .trend-wrap { overflow-x:auto; padding:8px 18px 14px; }
    .trend-table { min-width:760px; width:100%; }
    .trend-table th, .trend-table td { font-size:12px; padding:9px 11px; text-align:center; }
    .trend-table th { font-weight:800; color:#64748B; text-transform:uppercase; letter-spacing:.4px; background:#F8FAFC; border-bottom:2px solid #E2E8F0; }
    .trend-table td { border-bottom:1px solid #F1F5F9; }
    .trend-table td.row-label { text-align:left; font-weight:700; min-width:140px; }

    /* ── Top Posisi Table ── */
    .topjob-table { width:100%; border-collapse:separate; border-spacing:0; }
    .topjob-table th { font-size:11px; font-weight:800; color:#64748B; text-transform:uppercase; letter-spacing:.5px; padding:11px 14px; background:#F8FAFC; border-bottom:1.5px solid #E2E8F0; }
    .topjob-table td { font-size:12.5px; padding:11px 14px; border-bottom:1px solid #F1F5F9; }
    .topjob-rank { width:28px; height:28px; border-radius:50%; background:#F1F5F9; color:#475569; font-weight:800; font-size:12px; display:inline-flex; align-items:center; justify-content:center; }
    .topjob-rank.gold   { background:#FEF3C7; color:#92400E; }
    .topjob-rank.silver { background:#F1F5F9; color:#475569; }
    .topjob-rank.bronze { background:#FED7AA; color:#9A3412; }

    /* ── Export Section ── */
    .export-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:14px; }
    .export-card { background:#fff; border:1.5px solid #E2E8F0; border-radius:13px; padding:16px 18px; transition:all .15s; display:flex; flex-direction:column; gap:12px; }
    .export-card:hover { border-color:#2563EB; box-shadow:0 4px 14px rgba(37,99,235,.08); transform:translateY(-1px); }
    .export-card.hired-special { border-color:#86EFAC; background:linear-gradient(135deg,#FFFFFF,#F0FDF4); }
    .export-card.hired-special:hover { border-color:#10B981; box-shadow:0 4px 14px rgba(16,185,129,.18); }
    .export-card .ic { width:42px; height:42px; border-radius:11px; display:flex; align-items:center; justify-content:center; font-size:19px; flex-shrink:0; }
    .export-card h6 { font-weight:800; font-size:14px; margin:0; color:#0F172A; line-height:1.3; }
    .export-card p { font-size:12px; color:#64748B; margin:0; line-height:1.55; }
    .export-card .badge-detail { background:#D1FAE5; color:#065F46; font-size:9.5px; font-weight:800; padding:2px 8px; border-radius:20px; text-transform:uppercase; letter-spacing:.5px; }
    .export-btn { font-size:11.5px; font-weight:700; padding:6px 11px; border-radius:7px; text-decoration:none; display:inline-flex; align-items:center; gap:5px; transition:all .15s; }
    .export-btn.csv   { background:#FEF3C7; color:#92400E; border:1.5px solid #FDE68A; }
    .export-btn.csv:hover { background:#FDE68A; }
    .export-btn.excel { background:#D1FAE5; color:#065F46; border:1.5px solid #A7F3D0; }
    .export-btn.excel:hover { background:#A7F3D0; }
    .export-btn.pdf   { background:#FEE2E2; color:#991B1B; border:1.5px solid #FECACA; }
    .export-btn.pdf:hover { background:#FECACA; }

    .status-pill { display:inline-flex; align-items:center; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }

    /* ── Quick Actions (Top Bar) ── */
    .quick-actions { display:grid; grid-template-columns:1fr; gap:12px; }
    .qa-btn { width:100%; background:#fff; border:2px solid #E2E8F0; border-radius:14px; padding:16px 20px;
              display:flex; align-items:center; gap:16px; text-align:left; cursor:pointer; transition:all .18s;
              font-family:inherit; }
    .qa-btn:hover { border-color:#10B981; box-shadow:0 6px 20px rgba(16,185,129,.15); transform:translateY(-1px); }
    .qa-btn.qa-primary { background:linear-gradient(135deg,#FFFFFF 0%,#F0FDF4 100%); border-color:#86EFAC; }
    .qa-btn.qa-primary:hover { border-color:#10B981; }
    .qa-ic { width:54px; height:54px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0; }
    .qa-text { flex:1; min-width:0; }
    .qa-title { font-family:'Sora',sans-serif; font-weight:800; font-size:15.5px; color:#0F172A; line-height:1.2; margin-bottom:4px; }
    .qa-desc { font-size:12.5px; color:#475569; line-height:1.5; }
    .qa-arrow { font-size:24px; color:#10B981; flex-shrink:0; }

    /* Modal Candidate Progress */
    #modalCandidateProgress .modal-content { border-radius:16px; border:none; box-shadow:0 20px 40px rgba(0,0,0,.18); }
    #modalCandidateProgress .modal-header { background:linear-gradient(135deg,#10B981,#059669); color:#fff; border-radius:16px 16px 0 0; border:none; }
    #modalCandidateProgress .modal-header .btn-close { filter:invert(1) brightness(2); }
    #modalCandidateProgress label.form-label { font-size:11.5px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:.5px; margin-bottom:5px; }
    #modalCandidateProgress .form-control, #modalCandidateProgress .form-select { font-size:13px; padding:8px 12px; border-radius:9px; border:1.5px solid #E2E8F0; }
    #modalCandidateProgress .form-control:focus, #modalCandidateProgress .form-select:focus { border-color:#10B981; box-shadow:0 0 0 3px rgba(16,185,129,.12); }
    #modalCandidateProgress .signers-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; }
    #modalCandidateProgress .info-tip { background:#ECFDF5; border-left:3px solid #10B981; padding:10px 14px; font-size:12px; color:#065F46; border-radius:6px; margin-bottom:14px; }
</style>
@endpush

@section('content')

{{-- ── HERO ── --}}
<div class="rep-hero mb-4">
    <div class="rep-hero-inner">
        <div class="icon-xl"><i class="bi bi-bar-chart-line-fill"></i></div>
        <div style="flex:1;min-width:200px;">
            <h4>Laporan & Analytics Rekrutmen</h4>
            <p>Pantau funnel rekrutmen, hasil interview, MCU, psikotest, dan hiring. Export laporan detail dalam format CSV/Excel/PDF.</p>
        </div>
        <div class="rep-period">
            <div class="lbl">📅 Periode</div>
            <div class="val">
                {{ \Carbon\Carbon::parse($filters['date_from'])->translatedFormat('d M Y') }}
                <span style="opacity:.7;margin:0 4px;">→</span>
                {{ \Carbon\Carbon::parse($filters['date_to'])->translatedFormat('d M Y') }}
            </div>
        </div>
    </div>
</div>

{{-- ── TOP BAR: QUICK ACTIONS ── --}}
<div class="quick-actions mb-4">
    <button type="button" class="qa-btn qa-primary"
            data-bs-toggle="modal" data-bs-target="#modalCandidateProgress">
        <div class="qa-ic" style="background:#D1FAE5;color:#065F46;">
            <i class="bi bi-clipboard-data-fill"></i>
        </div>
        <div class="qa-text">
            <div class="qa-title">Candidates List Progress Report</div>
            <div class="qa-desc">Rekap progress kandidat per posisi & periode (Excel / PDF) — pre-screening, interview, psikotest, MCU dalam satu tabel.</div>
        </div>
        <div class="qa-arrow"><i class="bi bi-arrow-right-circle-fill"></i></div>
    </button>
</div>

{{-- ── FILTER ── --}}
<div class="filter-card mb-4">
    <div style="font-size:13px;font-weight:800;color:#0F172A;margin-bottom:14px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-funnel-fill" style="color:#2563EB;"></i> Filter Laporan
    </div>
    <form method="GET" action="{{ route('hrd.reports') }}" class="row g-3">
        <div class="col-md-2">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Departemen</label>
            <select name="department_id" class="form-select">
                <option value="">Semua</option>
                @foreach($departments as $d)
                <option value="{{ $d->id }}" @selected($filters['department_id']==$d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Perusahaan</label>
            <select name="company_id" class="form-select">
                <option value="">Semua</option>
                @foreach($companies as $c)
                <option value="{{ $c->id }}" @selected($filters['company_id']==$c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tipe Posisi</label>
            <select name="position_type" class="form-select">
                <option value="">Semua</option>
                <option value="staff"     @selected($filters['position_type']=='staff')>Staff</option>
                <option value="non_staff" @selected($filters['position_type']=='non_staff')>Non-Staff</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(['applied','screening','interview','assessment','offered','offering','offering_accepted','staff_medical','staff_contract','hired','rejected','withdrawn'] as $s)
                <option value="{{ $s }}" @selected($filters['status']==$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Posisi / Lowongan</label>
            <select name="job_id" class="form-select">
                <option value="">Semua Posisi</option>
                @foreach($jobs as $j)
                <option value="{{ $j->id }}" @selected($filters['job_id']==$j->id)>{{ $j->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-9 d-flex gap-2 align-items-end justify-content-end">
            <a href="{{ route('hrd.reports') }}" class="btn btn-outline-secondary" style="font-size:13px;font-weight:600;">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
            </a>
            <button type="submit" class="btn" style="background:linear-gradient(135deg,#2563EB,#7C3AED);color:#fff;border:none;font-size:13px;font-weight:700;padding:8px 22px;border-radius:9px;box-shadow:0 4px 14px rgba(37,99,235,.3);">
                <i class="bi bi-funnel-fill me-1"></i>Terapkan Filter
            </button>
        </div>
    </form>
</div>

{{-- ── KPI CARDS ── --}}
<div class="rep-section-title"><i class="bi bi-speedometer2"></i> Ringkasan Utama</div>

@php $kpis = [
    ['Total Lamaran',    $stats['total_applications'], '#DBEAFE','#2563EB','bi-send-fill',         'Lamaran masuk pada periode'],
    ['Pelamar Unik',     $stats['new_applicants'],     '#EDE9FE','#7C3AED','bi-people-fill',       'Kandidat berbeda'],
    ['Sedang Proses',    $stats['in_process'],         '#FEF3C7','#D97706','bi-arrow-repeat',      'Belum selesai'],
    ['✅ Diterima',       $stats['total_hired'],        '#D1FAE5','#059669','bi-check-circle-fill', 'Hired/diterima'],
    ['❌ Ditolak',        $stats['total_rejected'],     '#FEE2E2','#DC2626','bi-x-circle-fill',     'Tidak lolos'],
    ['Mundur',           $stats['total_withdrawn'],    '#F3F4F6','#6B7280','bi-box-arrow-left',    'Withdrawn'],
    ['Conversion',       $stats['conversion_rate'].'%','#FCE7F3','#BE185D','bi-graph-up-arrow',    'Hired/Total'],
]; @endphp

<div class="kpi-grid mb-4">
    @foreach($kpis as $k)
    <div class="kpi-tile">
        <div class="top">
            <div class="ic" style="background:{{ $k[2] }};color:{{ $k[3] }};"><i class="bi {{ $k[4] }}"></i></div>
            <div class="lbl">{{ $k[0] }}</div>
        </div>
        <div class="val" style="color:{{ $k[3] }};">{{ $k[1] }}</div>
        <div class="hint">{{ $k[5] }}</div>
    </div>
    @endforeach
</div>

{{-- ── FUNNEL & STATUS BREAKDOWN ── --}}
<div class="rep-section-title"><i class="bi bi-diagram-3-fill"></i> Funnel Rekrutmen & Distribusi</div>

<div class="row g-3 mb-4">
    {{-- Funnel --}}
    <div class="col-lg-7">
        <div class="rep-card">
            <div class="rep-card-header">
                <div class="title"><i class="bi bi-funnel-fill" style="color:#2563EB;"></i> Funnel Tahapan</div>
                <span style="font-size:11px;color:#94A3B8;">Persentase dari Applied</span>
            </div>
            <div class="rep-card-body">
                @php $max = max(array_values($funnel)) ?: 1; @endphp
                @foreach($funnel as $stage => $count)
                @php $pct = round(($count/$max)*100); $appliedPct = $funnel['applied']>0 ? round(($count/$funnel['applied'])*100,1) : 0; @endphp
                <div class="funnel-row">
                    <div class="lbl">{{ ucfirst(str_replace('_',' ',$stage)) }}</div>
                    <div class="bar-wrap">
                        <div class="bar funnel-color-{{ $stage }}" style="width:{{ max($pct,5) }}%;">{{ $count }}</div>
                    </div>
                    <div class="pct">{{ $appliedPct }}%</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Status & Department --}}
    <div class="col-lg-5">
        <div class="rep-card mb-3">
            <div class="rep-card-header">
                <div class="title"><i class="bi bi-pie-chart-fill" style="color:#2563EB;"></i> Lamaran per Status</div>
            </div>
            <div class="rep-card-body" style="padding:14px 18px;">
                @php $colors=['applied'=>'#3B82F6','screening'=>'#8B5CF6','doc_screening'=>'#8B5CF6','doc_screening_passed'=>'#10B981','interview'=>'#F59E0B','pre_interview'=>'#F59E0B','pre_interview_passed'=>'#10B981','interview_user'=>'#F59E0B','interview_user_passed'=>'#10B981','psikotest'=>'#F59E0B','psikotest_passed'=>'#10B981','interview_hr'=>'#F59E0B','interview_passed'=>'#10B981','medical'=>'#14B8A6','medical_passed'=>'#10B981','assessment'=>'#EC4899','offered'=>'#10B981','offering'=>'#10B981','offering_accepted'=>'#059669','staff_medical'=>'#14B8A6','staff_contract'=>'#6366F1','hired'=>'#059669','rejected'=>'#EF4444','withdrawn'=>'#94A3B8']; @endphp
                @forelse($byStatus as $status => $count)
                <div class="d-flex align-items-center justify-content-between" style="padding:7px 0;border-bottom:1px dashed #F1F5F9;">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:10px;height:10px;border-radius:50%;background:{{ $colors[$status]??'#94A3B8' }};"></div>
                        <span style="font-size:12.5px;color:#374151;">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
                    </div>
                    <span style="font-size:13px;font-weight:800;color:{{ $colors[$status]??'#94A3B8' }};">{{ $count }}</span>
                </div>
                @empty
                <div style="text-align:center;padding:20px;color:#94A3B8;font-size:13px;">Tidak ada data</div>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- ── TREND BULANAN ── --}}
<div class="rep-section-title"><i class="bi bi-graph-up-arrow"></i> Trend 12 Bulan Terakhir</div>

<div class="rep-card mb-4">
    <div class="trend-wrap">
        <table class="trend-table">
            <thead>
                <tr>
                    <th class="row-label" style="text-align:left;">Metrik</th>
                    @foreach($monthlyTrend as $t)
                    <th>{{ $t['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="row-label" style="color:#1E293B;">📥 Lamaran Masuk</td>
                    @foreach($monthlyTrend as $t)
                    <td style="font-weight:700;color:#2563EB;">{{ $t['applied'] }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="row-label" style="color:#059669;">✅ Diterima</td>
                    @foreach($monthlyTrend as $t)
                    <td style="font-weight:700;color:#059669;">{{ $t['hired'] }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="row-label" style="color:#DC2626;">❌ Ditolak</td>
                    @foreach($monthlyTrend as $t)
                    <td style="font-weight:700;color:#DC2626;">{{ $t['rejected'] }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- ── DETAIL TAHAPAN ── --}}
<div class="rep-section-title"><i class="bi bi-list-check"></i> Detail per Tahapan</div>

<div class="row g-3 mb-4">
    {{-- Interview --}}
    <div class="col-md-6 col-xl-3">
        <div class="rep-card">
            <div class="rep-card-header" style="background:linear-gradient(135deg,#EFF6FF,#DBEAFE);">
                <div class="title"><i class="bi bi-camera-video-fill" style="color:#2563EB;"></i> Interview</div>
            </div>
            <div class="rep-card-body">
                <div class="mini-stat"><span class="lbl">Total Interview</span><span class="val">{{ $interviewStats['total'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Terjadwal</span><span class="val" style="color:#2563EB;">{{ $interviewStats['scheduled'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Selesai</span><span class="val" style="color:#059669;">{{ $interviewStats['completed'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Dibatalkan</span><span class="val" style="color:#DC2626;">{{ $interviewStats['cancelled'] }}</span></div>
                @if(count($interviewStats['by_type']))
                <div style="margin-top:10px;padding-top:10px;border-top:1px solid #E2E8F0;">
                    <div style="font-size:10.5px;font-weight:800;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Per Tipe</div>
                    @foreach($interviewStats['by_type'] as $type => $c)
                    <div class="mini-stat"><span class="lbl">{{ ucfirst(str_replace('_',' ',$type)) }}</span><span class="val">{{ $c }}</span></div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MCU --}}
    <div class="col-md-6 col-xl-3">
        <div class="rep-card">
            <div class="rep-card-header" style="background:linear-gradient(135deg,#FEE2E2,#FECACA);">
                <div class="title"><i class="bi bi-heart-pulse-fill" style="color:#DC2626;"></i> Medical Check Up</div>
            </div>
            <div class="rep-card-body">
                <div class="mini-stat"><span class="lbl">Total MCU</span><span class="val">{{ $mcuStats['total'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Terjadwal</span><span class="val" style="color:#2563EB;">{{ $mcuStats['scheduled'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Selesai</span><span class="val" style="color:#059669;">{{ $mcuStats['completed'] }}</span></div>
                <div class="mini-stat"><span class="lbl">✅ Fit</span><span class="val" style="color:#059669;">{{ $mcuStats['fit'] }}</span></div>
                <div class="mini-stat"><span class="lbl">⚠️ Fit + Catatan</span><span class="val" style="color:#D97706;">{{ $mcuStats['fit_notes'] }}</span></div>
                <div class="mini-stat"><span class="lbl">❌ Unfit</span><span class="val" style="color:#DC2626;">{{ $mcuStats['unfit'] }}</span></div>
            </div>
        </div>
    </div>

    {{-- Psikotest --}}
    <div class="col-md-6 col-xl-3">
        <div class="rep-card">
            <div class="rep-card-header" style="background:linear-gradient(135deg,#FEF3C7,#FDE68A);">
                <div class="title"><i class="bi bi-journal-check" style="color:#D97706;"></i> Psikotest CBT</div>
            </div>
            <div class="rep-card-body">
                <div class="mini-stat"><span class="lbl">Total Sesi</span><span class="val">{{ $psikoStats['total'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Menunggu</span><span class="val" style="color:#64748B;">{{ $psikoStats['pending'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Dikerjakan</span><span class="val" style="color:#2563EB;">{{ $psikoStats['in_progress'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Selesai</span><span class="val" style="color:#059669;">{{ $psikoStats['completed'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Kadaluarsa</span><span class="val" style="color:#DC2626;">{{ $psikoStats['expired'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Avg. Skor</span><span class="val">{{ $psikoStats['avg_score'] }}</span></div>
                <div class="mini-stat"><span class="lbl">⚠️ Pelanggaran</span><span class="val" style="color:#DC2626;">{{ $psikoStats['violations'] }}</span></div>
            </div>
        </div>
    </div>

    {{-- Hiring --}}
    <div class="col-md-6 col-xl-3">
        <div class="rep-card">
            <div class="rep-card-header" style="background:linear-gradient(135deg,#D1FAE5,#A7F3D0);">
                <div class="title"><i class="bi bi-file-earmark-check-fill" style="color:#059669;"></i> Offering & Kontrak</div>
            </div>
            <div class="rep-card-body">
                <div class="mini-stat"><span class="lbl">Total Hiring</span><span class="val">{{ $hiringStats['total'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Offering Pending</span><span class="val" style="color:#2563EB;">{{ $hiringStats['offering'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Offering Diterima</span><span class="val" style="color:#059669;">{{ $hiringStats['offering_accepted'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Offering Ditolak</span><span class="val" style="color:#DC2626;">{{ $hiringStats['offering_rejected'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Kontrak Terbit</span><span class="val" style="color:#7C3AED;">{{ $hiringStats['contract'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Sudah TTD</span><span class="val" style="color:#059669;">{{ $hiringStats['signed'] }}</span></div>
                <div class="mini-stat"><span class="lbl">Avg Gaji</span><span class="val" style="font-size:12.5px;">Rp {{ number_format($hiringStats['avg_salary'] ?? 0,0,',','.') }}</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ── TOP POSISI ── --}}
<div class="rep-section-title"><i class="bi bi-trophy-fill"></i> Top 15 Posisi Paling Dilamar</div>

<div class="rep-card mb-4">
    <div style="overflow-x:auto;">
        <table class="topjob-table">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Posisi</th>
                    <th style="width:110px;">Tipe</th>
                    <th style="text-align:center;width:130px;">Total Lamaran</th>
                    <th style="text-align:center;width:110px;">Diterima</th>
                    <th style="text-align:center;width:130px;">Conversion</th>
                </tr>
            </thead>
            <tbody>
                @forelse($byJob as $i => $j)
                <tr>
                    <td>
                        <span class="topjob-rank @if($i===0) gold @elseif($i===1) silver @elseif($i===2) bronze @endif">{{ $i+1 }}</span>
                    </td>
                    <td><strong style="color:#0F172A;">{{ $j->title }}</strong></td>
                    <td>
                        @if($j->ptype === 'staff')
                            <span class="status-pill" style="background:#EDE9FE;color:#5B21B6;">🏢 Staff</span>
                        @else
                            <span class="status-pill" style="background:#DBEAFE;color:#1D4ED8;">👤 Non-Staff</span>
                        @endif
                    </td>
                    <td style="text-align:center;font-weight:700;color:#2563EB;">{{ $j->total }}</td>
                    <td style="text-align:center;color:#059669;font-weight:700;">{{ $j->hired_count }}</td>
                    <td style="text-align:center;">
                        @php $rate = $j->total > 0 ? round(($j->hired_count/$j->total)*100,1) : 0; @endphp
                        <span class="status-pill" style="background:{{ $rate >= 20 ? '#D1FAE5' : ($rate >= 10 ? '#FEF3C7' : '#FEE2E2') }};color:{{ $rate >= 20 ? '#065F46' : ($rate >= 10 ? '#92400E' : '#991B1B') }};">{{ $rate }}%</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:30px;color:#94A3B8;">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── EXPORT SECTION ── --}}
<div class="rep-section-title"><i class="bi bi-cloud-download-fill"></i> Export Laporan</div>

<div class="rep-card mb-4" style="padding:20px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap;">
        <i class="bi bi-info-circle-fill" style="color:#2563EB;font-size:16px;"></i>
        <span style="font-size:12.5px;color:#475569;">Filter di atas akan diterapkan pada export. Format <strong>Excel</strong> direkomendasikan untuk pemisahan kolom yang rapi.</span>
    </div>

    @php $exports = [
        ['applications', 'Data Lamaran',         'Semua lamaran lengkap status, posisi, skor',     'bi-send-fill',          '#DBEAFE','#2563EB', false],
        ['applicants',   'Data Pelamar',         'Profil pelamar unik dengan jumlah lamaran',       'bi-people-fill',        '#EDE9FE','#7C3AED', false],
        ['interviews',   'Jadwal & Hasil Interview','Seluruh jadwal interview & hasilnya',          'bi-camera-video-fill',  '#FEF3C7','#D97706', false],
        ['mcu',          'Laporan MCU',          'Jadwal & hasil Medical Check Up',                 'bi-heart-pulse-fill',   '#FEE2E2','#DC2626', false],
        ['psikotest',    'Hasil Psikotest',      'Skor & pelanggaran tiap sesi psikotest',          'bi-journal-check',      '#FEF3C7','#92400E', false],
        ['hired',        'Kandidat Diterima ⭐',  'DETAIL LENGKAP: identitas, pendidikan, pengalaman, skill, dokumen, hasil tiap tahap, gaji, kontrak — 47 kolom', 'bi-check-circle-fill', '#D1FAE5','#059669', true],
        ['by_department','Rekap per Departemen', 'Breakdown lamaran & hiring per departemen',       'bi-building',           '#E0F2FE','#0369A1', false],
        ['by_job',       'Rekap per Posisi',     'Total lamaran per posisi/lowongan',                'bi-briefcase-fill',     '#F3E8FF','#7E22CE', false],
        ['funnel',       'Funnel Konversi',      'Persentase di tiap tahap rekrutmen',              'bi-funnel-fill',        '#FCE7F3','#BE185D', false],
    ]; @endphp

    <div class="export-grid">
        {{-- Card khusus: Candidates List Progress Report (open modal) --}}
        <div class="export-card hired-special" style="border-color:#86EFAC;">
            <div class="d-flex align-items-start gap-3">
                <div class="ic" style="background:#D1FAE5;color:#065F46;">
                    <i class="bi bi-clipboard-data-fill"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="d-flex align-items-center gap-2" style="margin-bottom:3px;">
                        <h6>Candidates List Progress Report ⭐</h6>
                        <span class="badge-detail">Custom</span>
                    </div>
                    <p>Rekap progress kandidat per posisi dalam 1 tabel: pre-screening, interview, psikotest, MCU, judgement.</p>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap" style="margin-top:auto;">
                <button type="button" class="export-btn excel" data-bs-toggle="modal" data-bs-target="#modalCandidateProgress">
                    <i class="bi bi-file-earmark-excel-fill"></i> Excel
                </button>
                <button type="button" class="export-btn pdf" data-bs-toggle="modal" data-bs-target="#modalCandidateProgress">
                    <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                </button>
                <button type="button" class="export-btn" style="background:#EFF6FF;color:#1D4ED8;border:1.5px solid #BFDBFE;" data-bs-toggle="modal" data-bs-target="#modalCandidateProgress">
                    <i class="bi bi-eye-fill"></i> Preview
                </button>
            </div>
        </div>

        @foreach($exports as $e)
        @php $params = array_filter(array_merge($filters, ['type'=>$e[0]])); @endphp
        <div class="export-card{{ $e[6] ? ' hired-special' : '' }}">
            <div class="d-flex align-items-start gap-3">
                <div class="ic" style="background:{{ $e[4] }};color:{{ $e[5] }};">
                    <i class="bi {{ $e[3] }}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="d-flex align-items-center gap-2" style="margin-bottom:3px;">
                        <h6>{{ $e[1] }}</h6>
                        @if($e[6])<span class="badge-detail">Detail</span>@endif
                    </div>
                    <p>{{ $e[2] }}</p>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap" style="margin-top:auto;">
                <a href="{{ route('hrd.reports.export', array_merge($params,['format'=>'csv'])) }}" class="export-btn csv">
                    <i class="bi bi-filetype-csv"></i> CSV
                </a>
                <a href="{{ route('hrd.reports.export', array_merge($params,['format'=>'excel'])) }}" class="export-btn excel">
                    <i class="bi bi-file-earmark-excel-fill"></i> Excel
                </a>
                <a href="{{ route('hrd.reports.export', array_merge($params,['format'=>'pdf'])) }}" class="export-btn pdf">
                    <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- ══════════════════════════════════════════════
     MODAL — Candidate Progress Report
══════════════════════════════════════════════ --}}
<div class="modal fade" id="modalCandidateProgress" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('hrd.reports.candidate-progress') }}" method="POST" target="_blank">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-clipboard-data-fill me-2"></i>Candidates List Progress Report
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <div class="info-tip">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Filter periode & posisi dari halaman ini sudah pre-fill di form bawah. Tinggal isi
                        <strong>User PIC</strong> + <strong>Penandatangan</strong>, lalu pilih format output.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Periode <span class="text-danger">*</span></label>
                            <input type="month" name="period" class="form-control" required
                                   value="{{ \Carbon\Carbon::parse($filters['date_from'])->format('Y-m') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Posisi</label>
                            <select name="position_id" class="form-select">
                                <option value="">— Semua Posisi —</option>
                                @foreach($jobs as $j)
                                    <option value="{{ $j->id }}" @selected($filters['job_id']==$j->id)>
                                        {{ $j->title }}
                                        @if($j->position_type) — {{ ucfirst(str_replace('_',' ',$j->position_type)) }}@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">User PIC</label>
                            <input type="text" name="user_pic" class="form-control"
                                   placeholder="cth. Mr. Yayan Nuryana">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Qualification (multi-line)</label>
                            <textarea name="qualification" class="form-control" rows="3"
                                      placeholder="1. Tidak berkacamata&#10;2. Dapat bekerja dalam team&#10;3. Nilai MTK min 7.0"></textarea>
                            <small class="text-muted">Kosongkan untuk auto-extract dari deskripsi posisi.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label" style="margin-bottom:8px;">Penandatangan</label>
                            <div class="signers-grid">
                                <input type="text" name="approved" class="form-control" placeholder="Approved (cth. M. INDRA S)">
                                <input type="text" name="checked"  class="form-control" placeholder="Checked (cth. Intan)">
                                <input type="text" name="prepared" class="form-control" placeholder="Prepared (cth. Maharani)">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="background:#F8FAFC;border-radius:0 0 16px 16px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="mode" value="html" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye me-1"></i> Preview HTML
                    </button>
                    <button type="submit" name="mode" value="excel" class="btn btn-success btn-sm" style="background:linear-gradient(135deg,#10B981,#059669);border:none;">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Generate Excel
                    </button>
                    <button type="submit" name="mode" value="pdf" class="btn btn-danger btn-sm" style="background:linear-gradient(135deg,#DC2626,#B91C1C);border:none;">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generate PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
