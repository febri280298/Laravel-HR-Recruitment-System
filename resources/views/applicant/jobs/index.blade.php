@extends('layouts.app')
@section('title','Cari Lowongan')
@section('page-title','')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

* { font-family: 'Plus Jakarta Sans', sans-serif; }

:root {
    --ink: #111827;
    --muted: #6B7280;
    --line: #F0F2F5;
    --btc: #2563EB;
    --btp: #059669;
    --rim: #7C3AED;
    --gold: #F59E0B;
}

/* ── HERO ── */
.jh {
    background: #0D1117;
    border-radius: 22px;
    padding: 44px 40px 36px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}
.jh-orb1 { position:absolute;top:-80px;right:-40px;width:320px;height:320px;background:radial-gradient(circle,rgba(37,99,235,.22) 0%,transparent 65%);pointer-events:none; }
.jh-orb2 { position:absolute;bottom:-60px;left:15%;width:260px;height:260px;background:radial-gradient(circle,rgba(245,158,11,.12) 0%,transparent 65%);pointer-events:none; }
.jh-orb3 { position:absolute;top:20%;right:30%;width:180px;height:180px;background:radial-gradient(circle,rgba(124,58,237,.15) 0%,transparent 65%);pointer-events:none; }
.jh-tag { font-size:10.5px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#F59E0B;margin-bottom:14px;display:flex;align-items:center;gap:8px; }
.jh-tag::before { content:'';width:20px;height:2px;background:#F59E0B;border-radius:2px; }
.jh h1 { font-size:36px;font-weight:800;color:#fff;line-height:1.18;margin-bottom:10px;letter-spacing:-1px; }
.jh h1 em { font-style:normal;background:linear-gradient(90deg,#F59E0B,#FCD34D);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text; }
.jh p { font-size:14px;color:rgba(255,255,255,.45);line-height:1.7;max-width:520px; }
.jh-stats { display:flex;gap:32px;margin-top:28px;flex-wrap:wrap; }
.jh-stat-n { font-size:26px;font-weight:800;color:#fff;line-height:1; }
.jh-stat-l { font-size:11.5px;color:rgba(255,255,255,.38);margin-top:3px;font-weight:500; }

/* ── FILTER ── */
.fb { background:#fff;border-radius:16px;padding:18px 20px;margin-bottom:18px;border:1px solid #E5E9F0;box-shadow:0 1px 4px rgba(0,0,0,.04); }
.fb-label { font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:#9CA3AF;margin-bottom:7px;display:block; }
.fb-input { width:100%;border:1.5px solid #E5E9F0;border-radius:10px;padding:9px 13px;font-size:13.5px;color:var(--ink);outline:none;transition:all .2s;background:#FAFBFD;font-family:'Plus Jakarta Sans',sans-serif; }
.fb-input:focus { border-color:#2563EB;background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,.08); }
.fb-select { appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:34px; }
.btn-cari { background:#111827;color:#fff;border:none;border-radius:10px;padding:10px 0;font-size:13.5px;font-weight:700;cursor:pointer;width:100%;display:flex;align-items:center;justify-content:center;gap:7px;transition:all .25s;letter-spacing:.3px; }
.btn-cari:hover { background:#1F2937;transform:translateY(-1px);box-shadow:0 6px 20px rgba(17,24,39,.22); }
.btn-reset { background:#F3F4F6;color:#6B7280;border:1.5px solid #E5E9F0;border-radius:10px;padding:10px 14px;font-size:13px;cursor:pointer;transition:all .2s;text-decoration:none;display:flex;align-items:center;justify-content:center; }
.btn-reset:hover { background:#E5E7EB;color:#374151; }

/* ── COMPANY TABS ── */
.ctabs { display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px; }
.ctab { display:flex;align-items:center;gap:7px;padding:6px 15px;border-radius:40px;border:1.5px solid #E5E9F0;background:#fff;font-size:12.5px;font-weight:600;color:#6B7280;cursor:pointer;text-decoration:none;transition:all .22s; }
.ctab:hover { background:#F9FAFB;border-color:#D1D5DB;color:#374151; }
.ctab.t-all { background:#111827;color:#fff;border-color:#111827; }
.ctab.t-btc { background:#2563EB;color:#fff;border-color:#2563EB; }
.ctab.t-btp { background:#059669;color:#fff;border-color:#059669; }
.ctab.t-rim { background:#7C3AED;color:#fff;border-color:#7C3AED; }
.cdot { width:7px;height:7px;border-radius:50%;flex-shrink:0; }

/* ── JOB CARDS ── */
.jcard {
    background:#fff;
    border-radius:18px;
    border:1.5px solid #EEF0F4;
    overflow:hidden;
    transition:all .3s cubic-bezier(.34,1.56,.64,1);
    height:100%;
    display:flex;
    flex-direction:column;
    cursor:pointer;
    animation: fadeUp .5s ease both;
}
.jcard:hover {
    border-color:#D1D9E6;
    transform:translateY(-6px) scale(1.005);
    box-shadow:0 20px 50px rgba(17,24,39,.09);
}
@keyframes fadeUp {
    from { opacity:0; transform:translateY(22px); }
    to   { opacity:1; transform:translateY(0); }
}
.jcard:nth-child(1){animation-delay:.05s}
.jcard:nth-child(2){animation-delay:.10s}
.jcard:nth-child(3){animation-delay:.15s}
.jcard:nth-child(4){animation-delay:.20s}
.jcard:nth-child(5){animation-delay:.25s}
.jcard:nth-child(6){animation-delay:.30s}

.jcard-stripe { height:3.5px; }
.jcard-body { padding:20px 22px 18px;flex:1;display:flex;flex-direction:column; }

.jlogo { width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:800;flex-shrink:0;overflow:hidden;background:#fff;border:1.5px solid #EEF0F4;box-shadow:0 2px 8px rgba(0,0,0,.06); }
.jlogo img { width:100%;height:100%;object-fit:contain;padding:4px; }

.jtitle { font-size:15px;font-weight:700;color:var(--ink);margin:0 0 2px;line-height:1.3;letter-spacing:-.2px; }
.jcompany { font-size:12px;color:#9CA3AF;font-weight:500; }

.bp { display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:600;padding:3px 9px;border-radius:20px; }
.bp-loc { background:#EFF6FF;color:#2563EB; }
.bp-emp { background:#ECFDF5;color:#059669; }
.bp-rem { background:#FFFBEB;color:#D97706; }
.bp-hyb { background:#F5F3FF;color:#7C3AED; }
.bp-ns  { background:#FFF7ED;color:#C2410C;border:1px solid #FFEDD5; }
.bp-st  { background:#EFF6FF;color:#1D4ED8;border:1px solid #DBEAFE; }

.jsalary { font-size:14px;font-weight:700;color:#059669;margin:10px 0 8px; }
.jdesc { font-size:13px;color:#6B7280;line-height:1.7;flex:1;margin-bottom:16px; }

.jfoot { display:flex;align-items:center;justify-content:space-between;padding-top:13px;border-top:1px solid #F3F4F6;margin-top:auto; }
.jtime { font-size:11px;color:#9CA3AF;display:flex;align-items:center;gap:4px; }
.btn-see {
    background:linear-gradient(135deg,#2563EB,#3B82F6);
    color:#fff;border:none;border-radius:9px;
    padding:8px 18px;font-size:12.5px;font-weight:700;
    cursor:pointer;display:flex;align-items:center;gap:6px;
    transition:all .22s;box-shadow:0 4px 14px rgba(37,99,235,.35);
    font-family:'Plus Jakarta Sans',sans-serif;
}
.btn-see:hover { transform:scale(1.05);box-shadow:0 6px 20px rgba(37,99,235,.45); }

/* ── MODAL ── */
.jm-bd {
    display:none;position:fixed;inset:0;z-index:9000;
    background:rgba(8,12,24,.7);backdrop-filter:blur(8px);
    opacity:0;transition:opacity .3s;
}
.jm-bd.open { opacity:1; }

.jm-panel {
    position:fixed;z-index:9005;
    top:50%;left:50%;transform:translate(-50%,-52%) scale(.94);
    width:min(700px,94vw);max-height:88vh;
    background:#fff;border-radius:24px;overflow:hidden;
    box-shadow:0 32px 80px rgba(0,0,0,.22);
    opacity:0;transition:opacity .35s ease,transform .4s cubic-bezier(.16,1,.3,1);
    flex-direction:column;
    display:none;
}
.jm-panel.open { opacity:1;transform:translate(-50%,-50%) scale(1);display:flex; }

.jm-header { padding:28px 30px 20px;border-bottom:1px solid #F3F4F6;flex-shrink:0;position:relative; }
.jm-header-top { display:flex;align-items:flex-start;gap:16px; }
.jm-logo { width:56px;height:56px;border-radius:16px;border:1.5px solid #EEF0F4;display:flex;align-items:center;justify-content:center;overflow:hidden;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.06);flex-shrink:0; }
.jm-logo img { width:100%;height:100%;object-fit:contain;padding:5px; }
.jm-logo-txt { font-size:20px;font-weight:800;color:#fff; }
.jm-title { font-size:20px;font-weight:800;color:#111827;letter-spacing:-.4px;margin:0 0 4px; }
.jm-company { font-size:13px;color:#6B7280;font-weight:500; }
.jm-close { position:absolute;top:20px;right:20px;width:34px;height:34px;border-radius:50%;background:#F3F4F6;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#6B7280;transition:all .2s;font-size:16px; }
.jm-close:hover { background:#E5E7EB;color:#374151;transform:rotate(90deg); }

.jm-body { padding:24px 30px;overflow-y:auto;flex:1; }
.jm-section-title { font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#9CA3AF;margin-bottom:12px;display:flex;align-items:center;gap:8px; }
.jm-section-title::after { content:'';flex:1;height:1px;background:#F0F2F5; }
.jm-desc { font-size:14px;color:#374151;line-height:1.8;margin-bottom:20px; }
.jm-req-item { display:flex;gap:10px;align-items:flex-start;margin-bottom:8px;font-size:13.5px;color:#374151; }

.jm-footer { padding:18px 30px;border-top:1px solid #F3F4F6;background:#FAFBFD;flex-shrink:0;display:flex;align-items:center;justify-content:space-between;gap:12px; }
.btn-apply {
    background:linear-gradient(135deg,#111827,#1F2937);
    color:#fff;border:none;border-radius:12px;
    padding:13px 32px;font-size:14px;font-weight:700;
    cursor:pointer;display:flex;align-items:center;gap:8px;
    transition:all .25s;box-shadow:0 6px 20px rgba(17,24,39,.25);
    font-family:'Plus Jakarta Sans',sans-serif;
    text-decoration:none;
}
.btn-apply:hover { transform:translateY(-2px);box-shadow:0 10px 28px rgba(17,24,39,.32);color:#fff; }
.btn-apply.applied { background:linear-gradient(135deg,#059669,#10B981); }
.salary-box { background:#ECFDF5;border:1px solid #A7F3D0;border-radius:12px;padding:12px 18px; }
.salary-box-n { font-size:17px;font-weight:800;color:#059669;line-height:1; }
.salary-box-l { font-size:11px;color:#065F46;margin-top:2px; }

.empty-state { text-align:center;padding:80px 20px; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<div class="jh">
    <div class="jh-orb1"></div>
    <div class="jh-orb2"></div>
    <div class="jh-orb3"></div>
    <div style="position:relative;z-index:1;">
        <div class="jh-tag">Karir & Peluang</div>
        <h1>Temukan Posisi <em>Terbaik</em><br>untuk Anda</h1>
        <p>Bergabung bersama PT Bonecom Tricom, PT Bonecom Tricom Paint Tech, dan PT Ravalia Inti Mandiri — raih karir impian di 3 perusahaan terpercaya.</p>
        <div class="jh-stats">
            <div>
                <div class="jh-stat-n">{{ \App\Models\JobPosition::where('status','active')->count() }}</div>
                <div class="jh-stat-l">Lowongan Aktif</div>
            </div>
            <div style="width:1px;background:rgba(255,255,255,.08);"></div>
            <div>
                <div class="jh-stat-n">3</div>
                <div class="jh-stat-l">Perusahaan</div>
            </div>
            <div style="width:1px;background:rgba(255,255,255,.08);"></div>
            <div>
                <div class="jh-stat-n">{{ \App\Models\JobPosition::where('status','active')->where('position_type','non_staff')->count() }}</div>
                <div class="jh-stat-l">Posisi Non-Staff</div>
            </div>
            <div style="width:1px;background:rgba(255,255,255,.08);"></div>
            <div>
                <div class="jh-stat-n">{{ \App\Models\JobPosition::where('status','active')->where('position_type','staff')->count() }}</div>
                <div class="jh-stat-l">Posisi Staff</div>
            </div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="fb">
    <form method="GET">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="fb-label">Cari Posisi / Skill</label>
                <input type="text" name="search" class="fb-input" placeholder="Operator, Admin, Supervisor..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="fb-label">Tipe Kerja</label>
                <select name="work_type" class="fb-input fb-select">
                    <option value="">Semua</option>
                    <option value="onsite" @selected(request('work_type')=='onsite')>Onsite</option>
                    <option value="remote" @selected(request('work_type')=='remote')>Remote</option>
                    <option value="hybrid" @selected(request('work_type')=='hybrid')>Hybrid</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="fb-label">Jenis Posisi</label>
                <select name="position_type" class="fb-input fb-select">
                    <option value="">Semua</option>
                    <option value="non_staff" @selected(request('position_type')=='non_staff')>Non-Staff</option>
                    <option value="staff" @selected(request('position_type')=='staff')>Staff</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="fb-label">Perusahaan</label>
                <select name="company_id" class="fb-input fb-select">
                    <option value="">Semua</option>
                    @foreach($companies as $c)
                    <option value="{{ $c->id }}" @selected(request('company_id')==$c->id)>{{ $c->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn-cari flex-fill">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Cari
                </button>
                @if(request()->hasAny(['search','work_type','position_type','company_id']))
                <a href="{{ route('applicant.jobs') }}" class="btn-reset" title="Reset">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- COMPANY TABS --}}
<div class="ctabs">
    <a href="{{ route('applicant.jobs', request()->except('company_id')) }}"
        class="ctab {{ !request('company_id') ? 't-all' : '' }}">
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Semua
    </a>
    @foreach($companies as $c)
    @php
        $dots=['BTC'=>'#2563EB','BTP'=>'#059669','RIM'=>'#7C3AED'];
        $acts=['BTC'=>'t-btc','BTP'=>'t-btp','RIM'=>'t-rim'];
    @endphp
    <a href="{{ route('applicant.jobs', array_merge(request()->except('company_id'),['company_id'=>$c->id])) }}"
        class="ctab {{ request('company_id')==$c->id ? ($acts[$c->code]??'') : '' }}">
        <span class="cdot" style="background:{{ $dots[$c->code]??'#6B7280' }};"></span>
        <strong>{{ $c->code }}</strong>
        <span style="font-weight:400;opacity:.65;font-size:11px;">{{ Str::limit($c->name,20) }}</span>
    </a>
    @endforeach
</div>

{{-- COUNT --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <p style="font-size:13px;color:#6B7280;margin:0;">
        <strong style="color:#111827;">{{ $jobs->total() }}</strong> lowongan ditemukan
        @if(request('search'))— "<em>{{ request('search') }}</em>"@endif
    </p>
    <span style="font-size:11.5px;color:#9CA3AF;">Hal. {{ $jobs->currentPage() }}/{{ $jobs->lastPage() }}</span>
</div>

{{-- CARDS --}}
<div class="row g-4">
@forelse($jobs as $job)
@php
    $company = $job->company;
    $code = $company?->code ?? 'BTC';
    $accents=['BTC'=>'#2563EB','BTP'=>'#059669','RIM'=>'#7C3AED'];
    $logoBgs=['BTC'=>'linear-gradient(135deg,#1E3A8A,#2563EB)','BTP'=>'linear-gradient(135deg,#064E3B,#059669)','RIM'=>'linear-gradient(135deg,#4C1D95,#7C3AED)'];
    $accent = $accents[$code] ?? '#2563EB';
    $logoBg = $logoBgs[$code] ?? '';
    $isStaff = $job->position_type === 'staff';
@endphp
<div class="col-md-6 col-lg-4">
    <div class="jcard" onclick="openJobModal({{ $job->id }})">
        <div class="jcard-stripe" style="background:{{ $accent }};"></div>
        <div class="jcard-body">
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="jlogo">
                    @if($company?->logo)
                        <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:{{ $logoBg }};font-size:16px;font-weight:800;color:#fff;">{{ substr($code,0,1) }}</div>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <h3 class="jtitle">{{ $job->title }}</h3>
                    <div class="jcompany">{{ $company?->name ?? '-' }}</div>
                </div>
                <span class="bp {{ $isStaff ? 'bp-st' : 'bp-ns' }}" style="flex-shrink:0;">
                    {{ $isStaff ? '🎯 Staff' : '⚙️ Non-Staff' }}
                </span>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-1">
                @if($job->location)<span class="bp bp-loc"><svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>{{ $job->location }}</span>@endif
                @if($job->employment_type)<span class="bp bp-emp">{{ ucwords(str_replace('_',' ',$job->employment_type)) }}</span>@endif
                @if($job->work_type==='remote')<span class="bp bp-rem">Remote</span>@elseif($job->work_type==='hybrid')<span class="bp bp-hyb">Hybrid</span>@endif
            </div>

            @if($job->salary_min)
            <div class="jsalary">Rp {{ number_format($job->salary_min/1000000,1) }}M — {{ number_format(($job->salary_max??$job->salary_min)/1000000,1) }}M</div>
            @else<div style="height:14px;"></div>@endif

            <p class="jdesc">{{ Str::limit(strip_tags($job->description),90) }}</p>

            <div class="jfoot">
                <div class="jtime">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    {{ $job->created_at->diffForHumans() }}
                </div>
                <button class="btn-see" onclick="event.stopPropagation();openJobModal({{ $job->id }})">
                    Selengkapnya
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12">
    <div class="empty-state">
        <div style="font-size:56px;opacity:.18;margin-bottom:16px;">🔍</div>
        <h5 style="font-size:20px;font-weight:700;color:#111827;">Tidak ada lowongan</h5>
        <p style="color:#9CA3AF;font-size:14px;margin-top:6px;">Coba ubah filter atau hapus pencarian.</p>
        <a href="{{ route('applicant.jobs') }}" style="display:inline-flex;align-items:center;gap:8px;margin-top:18px;background:#111827;color:#fff;border-radius:11px;padding:11px 26px;font-size:13.5px;font-weight:700;text-decoration:none;">Lihat Semua</a>
    </div>
</div>
@endforelse
</div>

@if($jobs->hasPages())
<div class="d-flex justify-content-center mt-4">{{ $jobs->withQueryString()->links() }}</div>
@endif

{{-- ══ MODAL ══ --}}
<div id="jm-bd" class="jm-bd" onclick="closeJobModal()"></div>
<div id="jm-panel" class="jm-panel">
    <div class="jm-header">
        <div class="jm-header-top">
            <div class="jm-logo" id="jm-logo">
                <div id="jm-logo-txt" class="jm-logo-txt" style="display:none;width:100%;height:100%;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:#fff;"></div>
                <img id="jm-logo-img" src="" alt="" style="display:none;">
            </div>
            <div style="flex:1;min-width:0;">
                <h2 class="jm-title" id="jm-title">—</h2>
                <div class="jm-company" id="jm-company">—</div>
                <div class="d-flex flex-wrap gap-2 mt-10px" id="jm-tags" style="margin-top:10px;"></div>
            </div>
        </div>
        <button class="jm-close" onclick="closeJobModal()">✕</button>
    </div>

    <div class="jm-body" id="jm-body">
        <div style="text-align:center;padding:40px 0;color:#9CA3AF;">
            <div style="font-size:28px;animation:spin 1s linear infinite;display:inline-block;">⟳</div>
            <div style="margin-top:10px;font-size:13px;">Memuat detail...</div>
        </div>
    </div>

    <div class="jm-footer">
        <div>
            <div id="jm-salary-box" style="display:none;" class="salary-box">
                <div class="salary-box-n" id="jm-salary">—</div>
                <div class="salary-box-l">per bulan</div>
            </div>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <div id="jm-time" style="font-size:12px;color:#9CA3AF;"></div>
            <div id="jm-apply-wrap"></div>
        </div>
    </div>
</div>

@push('scripts')
<style>
@keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
</style>
<script>
// Profile completion percentage (server-side, untuk gate apply)
const USER_PROFILE_COMPLETION = {{ $profileCompletion ?? 0 }};
const PROFILE_URL = @json(route('applicant.profile'));

// Pre-load job data from blade into JS
const jobsData = {
    @foreach($jobs as $job)
    @php
        $company = $job->company;
        $code = $company?->code ?? 'BTC';
        $accents=['BTC'=>'#2563EB','BTP'=>'#059669','RIM'=>'#7C3AED'];
        $logoBgs=['BTC'=>'linear-gradient(135deg,#1E3A8A,#2563EB)','BTP'=>'linear-gradient(135deg,#064E3B,#059669)','RIM'=>'linear-gradient(135deg,#4C1D95,#7C3AED)'];
        $accent = $accents[$code] ?? '#2563EB';
        $logoBg = $logoBgs[$code] ?? '';
        $isStaff = $job->position_type === 'staff';
    @endphp
    {{ $job->id }}: {
        title: @json($job->title),
        company: @json($company?->name ?? '-'),
        code: @json($code),
        accent: @json($accent),
        logoBg: @json($logoBg),
        logo: @json($company?->logo ? Storage::url($company->logo) : null),
        isStaff: {{ $isStaff ? 'true' : 'false' }},
        location: @json($job->location ?? ''),
        employment: @json(ucwords(str_replace('_',' ',$job->employment_type ?? ''))),
        workType: @json($job->work_type ?? ''),
        salaryMin: {{ $job->salary_min ?? 0 }},
        salaryMax: {{ $job->salary_max ?? 0 }},
        description: @json(nl2br(e($job->description ?? ''))),
        requirements: @json($job->requirements->pluck('description')->toArray()),
        skills: @json($job->skills->map(fn($s)=>['name'=>$s->skill_name,'mandatory'=>$s->is_mandatory])->toArray()),
        quota: {{ $job->quota ?? 0 }},
        openDate: @json($job->open_date?->format('d M Y') ?? '-'),
        closeDate: @json($job->close_date?->format('d M Y') ?? 'Tidak terbatas'),
        timeAgo: @json($job->created_at->diffForHumans()),
        detailUrl: @json(route('applicant.jobs.show', $job)),
        applyUrl: @json(route('applicant.jobs.apply', $job)),
        alreadyApplied: {{ (auth()->check() && \App\Models\Application::where('user_id',auth()->id())->where('job_position_id',$job->id)->exists()) ? 'true' : 'false' }},
        isClosed: {{ ($job->close_date && now()->gt($job->close_date)) ? 'true' : 'false' }},
    },
    @endforeach
};

function openJobModal(jobId) {
    const job = jobsData[jobId];
    if (!job) return;

    const panel = document.getElementById('jm-panel');
    const bd    = document.getElementById('jm-bd');

    // Fill header
    document.getElementById('jm-title').textContent = job.title;
    document.getElementById('jm-company').textContent = job.company;

    // Logo
    const logoWrap = document.getElementById('jm-logo');
    const logoImg  = document.getElementById('jm-logo-img');
    const logoTxt  = document.getElementById('jm-logo-txt');
    logoWrap.style.background = '#fff';
    if (job.logo) {
        logoImg.src = job.logo;
        logoImg.style.display = 'block';
        logoTxt.style.display = 'none';
    } else {
        logoImg.style.display = 'none';
        logoTxt.textContent = job.code.charAt(0);
        logoTxt.style.background = job.logoBg;
        logoTxt.style.display = 'flex';
    }

    // Tags
    const tagsEl = document.getElementById('jm-tags');
    const posTag = `<span class="bp ${job.isStaff ? 'bp-st' : 'bp-ns'}">${job.isStaff ? '🎯 Staff' : '⚙️ Non-Staff'}</span>`;
    const locTag = job.location ? `<span class="bp bp-loc">📍 ${job.location}</span>` : '';
    const empTag = job.employment ? `<span class="bp bp-emp">${job.employment}</span>` : '';
    const wkTag  = job.workType === 'remote' ? `<span class="bp bp-rem">Remote</span>` : job.workType === 'hybrid' ? `<span class="bp bp-hyb">Hybrid</span>` : '';
    tagsEl.innerHTML = posTag + locTag + empTag + wkTag;

    // Salary
    const salBox = document.getElementById('jm-salary-box');
    const salTxt = document.getElementById('jm-salary');
    if (job.salaryMin) {
        salBox.style.display = 'block';
        const fmt = v => 'Rp ' + (v/1000000).toFixed(1) + 'M';
        salTxt.textContent = fmt(job.salaryMin) + (job.salaryMax ? ' — ' + fmt(job.salaryMax) : '');
    } else {
        salBox.style.display = 'none';
    }

    // Time
    document.getElementById('jm-time').textContent = job.timeAgo;

    // Apply button
    const applyWrap = document.getElementById('jm-apply-wrap');
    if (job.alreadyApplied) {
        applyWrap.innerHTML = `<span class="btn-apply applied" style="cursor:default;">✅ Sudah Melamar</span>`;
    } else if (job.isClosed) {
        applyWrap.innerHTML = `<span style="font-size:13px;color:#9CA3AF;background:#F3F4F6;padding:10px 18px;border-radius:10px;">Lowongan Ditutup</span>`;
    } else {
        applyWrap.innerHTML = `
            <form id="apply-form-${jobId}" method="POST" action="${job.applyUrl}" onsubmit="return handleApplyClick(event, ${jobId})">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <button type="submit" class="btn-apply">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Lamar Sekarang
                </button>
            </form>`;
    }

    // Body content
    const body = document.getElementById('jm-body');
    let html = '';

    // Description
    if (job.description) {
        html += `<div class="jm-section-title">Deskripsi Pekerjaan</div>
                 <div class="jm-desc">${job.description}</div>`;
    }

    // Requirements
    if (job.requirements && job.requirements.length) {
        html += `<div class="jm-section-title">Persyaratan</div><div style="margin-bottom:20px;">`;
        job.requirements.forEach(r => {
            html += `<div class="jm-req-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" style="flex-shrink:0;margin-top:2px;"><polyline points="20 6 9 17 4 12"/></svg>
                <span>${r}</span></div>`;
        });
        html += `</div>`;
    }

    // Skills
    if (job.skills && job.skills.length) {
        html += `<div class="jm-section-title">Skill Dibutuhkan</div><div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px;">`;
        job.skills.forEach(s => {
            const bg = s.mandatory ? '#EFF6FF' : '#F9FAFB';
            const co = s.mandatory ? '#2563EB' : '#6B7280';
            const br = s.mandatory ? '#BFDBFE' : '#E5E7EB';
            html += `<span style="background:${bg};color:${co};border:1px solid ${br};padding:5px 13px;border-radius:20px;font-size:12.5px;font-weight:600;">${s.name}${s.mandatory ? ' <span style="font-size:9px;">★</span>' : ''}</span>`;
        });
        html += `</div>`;
    }

    // Info grid
    html += `<div class="jm-section-title">Info Lowongan</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:4px;">
        ${[['📅 Dibuka', job.openDate],['📅 Ditutup', job.closeDate],['👥 Kuota', job.quota + ' Posisi'],['🏢 Perusahaan', job.code]].map(([l,v])=>
        `<div style="background:#F9FAFB;border:1px solid #F0F2F5;border-radius:11px;padding:12px 16px;">
            <div style="font-size:11px;color:#9CA3AF;margin-bottom:4px;">${l}</div>
            <div style="font-size:13.5px;font-weight:700;color:#111827;">${v}</div>
        </div>`).join('')}
    </div>`;

    body.innerHTML = html;

    // Show modal
    bd.style.display = 'block';
    panel.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('open');
        panel.classList.add('open');
    }));
    document.body.style.overflow = 'hidden';

    // Stripe accent
    document.querySelector('.jm-header').style.borderTop = `4px solid ${job.accent}`;
}

function closeJobModal() {
    const panel = document.getElementById('jm-panel');
    const bd    = document.getElementById('jm-bd');
    bd.classList.remove('open');
    panel.classList.remove('open');
    setTimeout(() => {
        bd.style.display = 'none';
        panel.style.display = 'none';
        document.body.style.overflow = '';
    }, 380);
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeJobModal(); });

// ═══════════════════════════════════════════════════════════════
// APPLY GATE: cek kelengkapan profil sebelum submit
// ═══════════════════════════════════════════════════════════════
function handleApplyClick(event, jobId) {
    event.stopPropagation();
    if (USER_PROFILE_COMPLETION < 50) {
        event.preventDefault();
        showCvIncompleteModal(USER_PROFILE_COMPLETION);
        return false;
    }
    // Disable button supaya tidak double submit
    const btn = event.target.querySelector('button[type=submit]') || event.target;
    if (btn && btn.disabled !== undefined) {
        btn.disabled = true;
        btn.innerHTML = '<span style="display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin 0.6s linear infinite;"></span> Mengirim...';
    }
    return true; // submit form
}

function showCvIncompleteModal(percentage) {
    document.getElementById('cv-pct').textContent = percentage + '%';
    document.getElementById('cv-bar').style.width = percentage + '%';
    document.getElementById('cv-modal').style.display = 'flex';
    requestAnimationFrame(() => {
        document.getElementById('cv-modal').style.opacity = '1';
        document.getElementById('cv-modal-card').style.transform = 'scale(1) translateY(0)';
    });
    document.body.style.overflow = 'hidden';
}
function closeCvModal() {
    const m = document.getElementById('cv-modal');
    m.style.opacity = '0';
    document.getElementById('cv-modal-card').style.transform = 'scale(.92) translateY(20px)';
    setTimeout(() => { m.style.display = 'none'; document.body.style.overflow = ''; }, 250);
}

function showSuccessApplyModal() {
    document.getElementById('apply-success-modal').style.display = 'flex';
    requestAnimationFrame(() => {
        document.getElementById('apply-success-modal').style.opacity = '1';
        document.getElementById('apply-success-card').style.transform = 'scale(1) translateY(0)';
    });
    document.body.style.overflow = 'hidden';
}
function closeSuccessApplyModal() {
    const m = document.getElementById('apply-success-modal');
    m.style.opacity = '0';
    document.getElementById('apply-success-card').style.transform = 'scale(.92) translateY(20px)';
    setTimeout(() => { m.style.display = 'none'; document.body.style.overflow = ''; }, 250);
}

// ── Auto-trigger modal dari flash session ─────────────────────
@if(session('cv_incomplete') !== null)
    document.addEventListener('DOMContentLoaded', () => showCvIncompleteModal({{ (int) session('cv_incomplete') }}));
@elseif(session('success'))
    @if(str_contains(session('success'), 'Lamaran berhasil'))
        document.addEventListener('DOMContentLoaded', () => showSuccessApplyModal());
    @endif
@endif
</script>

{{-- ═══ MODAL: CV BELUM LENGKAP ═══ --}}
<div id="cv-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.5);backdrop-filter:blur(6px);align-items:center;justify-content:center;opacity:0;transition:opacity .25s;padding:20px;">
    <div id="cv-modal-card" style="background:#fff;border-radius:20px;max-width:440px;width:100%;padding:32px 28px;text-align:center;box-shadow:0 30px 80px rgba(0,0,0,.25);transform:scale(.92) translateY(20px);transition:transform .3s cubic-bezier(.16,1,.3,1);">
        <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#FEF3C7,#FDE68A);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:36px;">📋</div>
        <h2 style="font-size:20px;font-weight:800;color:#0F172A;margin-bottom:8px;">Lengkapi Profil Dulu</h2>
        <p style="font-size:13.5px;color:#64748B;line-height:1.6;margin-bottom:20px;">
            Anda hanya bisa melamar pekerjaan setelah profil terisi <strong style="color:#DC2626;">minimal 50%</strong>.
            Lengkapi data pribadi, pendidikan, pengalaman, skill, dan unggah CV Anda.
        </p>
        <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:14px;margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#64748B;">Progress Profil</span>
                <span id="cv-pct" style="font-size:18px;font-weight:800;color:#DC2626;">0%</span>
            </div>
            <div style="height:8px;background:#E2E8F0;border-radius:4px;overflow:hidden;">
                <div id="cv-bar" style="height:100%;background:linear-gradient(90deg,#F59E0B,#DC2626);border-radius:4px;width:0%;transition:width .5s cubic-bezier(.16,1,.3,1);"></div>
            </div>
        </div>
        <div style="display:flex;gap:10px;">
            <button onclick="closeCvModal()" style="flex:1;padding:11px;background:#F1F5F9;color:#64748B;border:none;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;">Nanti Saja</button>
            <a href="{{ route('applicant.profile') }}" style="flex:2;padding:11px;background:linear-gradient(135deg,#1F2937,#0F172A);color:#fff;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="bi bi-pencil-square"></i> Lengkapi Profil
            </a>
        </div>
    </div>
</div>

{{-- ═══ MODAL: APPLY BERHASIL ═══ --}}
<div id="apply-success-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.5);backdrop-filter:blur(6px);align-items:center;justify-content:center;opacity:0;transition:opacity .25s;padding:20px;">
    <div id="apply-success-card" style="background:#fff;border-radius:20px;max-width:440px;width:100%;padding:32px 28px;text-align:center;box-shadow:0 30px 80px rgba(0,0,0,.25);transform:scale(.92) translateY(20px);transition:transform .3s cubic-bezier(.16,1,.3,1);">
        <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#D1FAE5,#86EFAC);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:42px;animation:popIn .5s cubic-bezier(.16,1.6,.3,1);">🎉</div>
        <h2 style="font-size:22px;font-weight:800;color:#0F172A;margin-bottom:8px;">Lamaran Terkirim!</h2>
        <p style="font-size:13.5px;color:#64748B;line-height:1.6;margin-bottom:22px;">
            Lamaran Anda sudah masuk ke sistem rekrutmen. Tim HRD akan meninjau dan menghubungi Anda jika lolos seleksi awal.
            Pantau progress di menu <strong>Aplikasi Saya</strong>.
        </p>
        <div style="display:flex;gap:10px;">
            <button onclick="closeSuccessApplyModal()" style="flex:1;padding:11px;background:#F1F5F9;color:#64748B;border:none;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;">Tutup</button>
            <a href="{{ route('applicant.applications') }}" style="flex:2;padding:11px;background:linear-gradient(135deg,#059669,#10B981);color:#fff;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="bi bi-list-check"></i> Lihat Aplikasi Saya
            </a>
        </div>
    </div>
</div>

<style>
@keyframes popIn { 0%{transform:scale(0);opacity:0} 70%{transform:scale(1.15)} 100%{transform:scale(1);opacity:1} }
</style>
@endpush
@endsection
