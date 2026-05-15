@extends('layouts.app')
@section('title','Screening Data')
@section('page-title','Non-Staff — Tahap 1: Screening Data')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-grid.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-theme-quartz.css">
<style>
/* ═══ AG GRID — Soft Modern Theme ═══ */
.ag-theme-quartz{
    --ag-font-family:'Inter','Plus Jakarta Sans',system-ui,sans-serif;
    --ag-font-size:13px;
    --ag-grid-size:6px;
    --ag-border-radius:10px;
    --ag-wrapper-border-radius:14px;

    /* Subtle borders & no harsh lines */
    --ag-borders:solid 1px;
    --ag-border-color:transparent;
    --ag-row-border-style:solid;
    --ag-row-border-width:1px;
    --ag-row-border-color:#F1F5F9;

    /* Header — bersih, no transform */
    --ag-header-background-color:#FAFBFC;
    --ag-header-foreground-color:#64748B;
    --ag-header-cell-hover-background-color:#F1F5F9;
    --ag-header-column-separator-display:none;
    --ag-header-column-resize-handle-display:none;
    --ag-header-height:44px;

    /* Rows */
    --ag-background-color:#fff;
    --ag-odd-row-background-color:#fff;
    --ag-row-hover-color:#F8FAFC;
    --ag-selected-row-background-color:#EFF6FF;
    --ag-row-height:62px;
    --ag-cell-horizontal-padding:16px;

    /* Floating filter row */
    --ag-control-panel-background-color:#FFFFFF;
    --ag-input-border-color:#E2E8F0;
    --ag-input-focus-border-color:#93C5FD;
    --ag-input-focus-box-shadow:0 0 0 3px rgba(147,197,253,.18);

    --ag-checkbox-checked-color:#2563EB;
    --ag-checkbox-unchecked-color:#CBD5E1;
}

/* Hapus outer border supaya grid menyatu dengan card */
.ag-theme-quartz .ag-root-wrapper{border:none;border-radius:0;}

/* Vertical centering — semua cell content tepat di tengah baris */
.ag-theme-quartz .ag-cell{
    display:flex !important;
    align-items:center;
    border-right:none;
}

/* Header text — bersih, no uppercase */
.ag-theme-quartz .ag-header{
    border-bottom:1px solid #E2E8F0;
    background:linear-gradient(180deg,#FBFCFD,#F8FAFC);
}
.ag-theme-quartz .ag-header-cell-text{
    font-weight:600;font-size:11.5px;color:#64748B;
    text-transform:uppercase;letter-spacing:.5px;
}
.ag-theme-quartz .ag-pinned-left-header,
.ag-theme-quartz .ag-pinned-left-cols-container{border-right:1px solid #F1F5F9;}

/* Floating filter row — soft input */
.ag-theme-quartz .ag-floating-filter{
    background:#FFFFFF;
    border-bottom:1px solid #F1F5F9;
}
.ag-theme-quartz .ag-floating-filter-input input{
    background:#F8FAFC;border:1px solid transparent;border-radius:8px;
    font-size:12px;padding:5px 10px;color:#1E293B;
    transition:all .15s;
}
.ag-theme-quartz .ag-floating-filter-input input:hover{background:#F1F5F9;}
.ag-theme-quartz .ag-floating-filter-input input:focus{
    background:#fff;border-color:#93C5FD;
    box-shadow:0 0 0 3px rgba(147,197,253,.18);outline:none;
}
.ag-theme-quartz .ag-floating-filter-input input::placeholder{color:#CBD5E1;font-size:11.5px;}
.ag-theme-quartz .ag-floating-filter-button{margin-left:4px;}
.ag-theme-quartz .ag-floating-filter-button-button{
    color:#94A3B8;border-radius:6px;padding:2px;
}
.ag-theme-quartz .ag-floating-filter-button-button:hover{background:#F1F5F9;color:#475569;}

/* Rows — soft hover, subtle selected */
.ag-theme-quartz .ag-row{transition:background .12s;}
.ag-theme-quartz .ag-row-selected,
.ag-theme-quartz .ag-row-selected.ag-row-hover{background-color:#EFF6FF !important;}
.ag-theme-quartz .ag-row-hover{background-color:#F8FAFC !important;}

/* Cell — no harsh borders, rounded selection */
.ag-theme-quartz .ag-cell{border-right:none;}
.ag-theme-quartz .ag-cell-focus,
.ag-theme-quartz .ag-cell-focus:focus{border:none !important;outline:none;}

/* Checkbox — softer look */
.ag-theme-quartz .ag-checkbox-input-wrapper{
    border-radius:5px;border:1.5px solid #CBD5E1;
    box-shadow:none;width:16px;height:16px;
    transition:all .15s;
}
.ag-theme-quartz .ag-checkbox-input-wrapper.ag-checked{
    background:#2563EB;border-color:#2563EB;
}
.ag-theme-quartz .ag-checkbox-input-wrapper:focus-within{
    box-shadow:0 0 0 3px rgba(37,99,235,.18);
}

/* Pagination — soft */
.ag-theme-quartz .ag-paging-panel{
    border-top:1px solid #E2E8F0;
    color:#64748B;font-size:12px;
    padding:8px 16px;
}

/* ═══ CELL RENDERERS ═══ */
.cell-candidate{display:flex;align-items:center;gap:11px;width:100%;}
.cell-candidate .avatar{
    width:36px;height:36px;border-radius:50%;flex-shrink:0;
    background-size:cover;background-position:center;
    border:1.5px solid #E2E8F0;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:13.5px;color:#fff;
    box-shadow:0 1px 2px rgba(15,23,42,.04);
}
.cell-candidate .avatar.initial{background:linear-gradient(135deg,#3B82F6,#1D4ED8);}
.cell-candidate .meta{line-height:1.35;min-width:0;flex:1;}
.cell-candidate .nm{font-size:13.5px;font-weight:600;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.cell-candidate .nik{font-size:11.5px;color:#94A3B8;font-variant-numeric:tabular-nums;}

.cell-position{line-height:1.35;display:flex;flex-direction:column;justify-content:center;gap:4px;}
.cell-position .title{font-size:13px;color:#1E293B;font-weight:500;}
.cell-position .badge-co{
    font-size:9.5px;font-weight:800;padding:3px 9px;border-radius:20px;
    letter-spacing:.5px;white-space:nowrap;display:inline-block;width:fit-content;
}

.cell-docs .badge{
    font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;
    display:inline-flex;align-items:center;gap:5px;
}
.cell-docs .badge.ok{background:#ECFDF5;color:#059669;}
.cell-docs .badge.ok::before{content:'';width:6px;height:6px;border-radius:50%;background:#10B981;}
.cell-docs .badge.empty{background:#FEF2F2;color:#DC2626;}
.cell-docs .badge.empty::before{content:'';width:6px;height:6px;border-radius:50%;background:#F87171;}

.cell-applied{font-size:13px;color:#475569;font-variant-numeric:tabular-nums;display:flex;align-items:center;height:100%;}

.cell-dept{font-size:13px;color:#475569;display:flex;align-items:center;height:100%;}

.cell-actions{display:flex;gap:6px;justify-content:center;align-items:center;height:100%;flex-wrap:wrap;}
.cell-actions .btn{
    border:none;border-radius:8px;font-size:11.5px;padding:5px 11px;
    font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:4px;
    transition:all .15s;
}
.cell-actions .btn-review{background:#fff;color:#2563EB;border:1px solid #BFDBFE;}
.cell-actions .btn-review:hover{background:#EFF6FF;border-color:#93C5FD;}
.cell-actions .btn-input{background:#10B981;color:#fff;box-shadow:0 1px 2px rgba(16,185,129,.25);}
.cell-actions .btn-input:hover{background:#059669;transform:translateY(-1px);box-shadow:0 3px 8px rgba(16,185,129,.3);}
.cell-actions .btn-skip{background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;}
.cell-actions .btn-skip:hover{background:#FDE68A;}
</style>
@endpush

@section('content')
@php $currentStep = 0; @endphp
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')

{{-- Hidden review data --}}
<script>window._reviewData = @json($reviewData);</script>

@include('hrd.nonstaff._company-filter')

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:12px 16px;">
        <div>
            <i class="bi bi-file-earmark-text-fill me-2 text-primary"></i>
            <span style="font-weight:600;font-size:14px;">Lamaran Masuk — Menunggu Screening Dokumen</span>
            <span style="background:#DBEAFE;color:#1D4ED8;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;margin-left:8px;">{{ $applications->count() }} lamaran</span>
        </div>
    </div>

    {{-- ══ BULK ACTION BAR (muncul saat ada checklist) ══ --}}
    <div id="bulkBar" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px;background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-bottom:1.5px solid #BFDBFE;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="background:#2563EB;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="bulkCount">0</span> dipilih</span>
            <button type="button" onclick="bulkClear()" style="background:transparent;border:none;color:#1E40AF;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">Batalkan pilihan</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="bulkPass()" class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(5,150,105,.25);">
                <i class="bi bi-check2-square"></i> Lolosin Review
            </button>
            <button type="button" onclick="bulkSkip()" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#D97706,#F59E0B);color:#fff;border-radius:9px;font-size:12px;padding:7px 14px;border:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(217,119,6,.25);">
                <i class="bi bi-skip-forward"></i> Lewati Tahap
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        {{-- ═══ AG GRID — Toolbar (search global + hint) ═══ --}}
        <div style="padding:14px 18px 12px;display:flex;gap:12px;align-items:center;flex-wrap:wrap;background:#fff;border-bottom:1px solid #F1F5F9;">
            <div style="position:relative;flex:1;min-width:220px;max-width:380px;">
                <svg style="position:absolute;left:13px;top:50%;transform:translateY(-50%);" width="14" height="14" viewBox="0 0 16 16" fill="none">
                    <circle cx="7" cy="7" r="5" stroke="#94A3B8" stroke-width="1.5"/>
                    <path d="M11 11l3 3" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input id="agQuickFilter" type="text" placeholder="Cari di semua kolom..." style="width:100%;padding:9px 14px 9px 36px;border:1px solid #E2E8F0;border-radius:10px;font-size:13px;background:#F8FAFC;outline:none;transition:all .15s;color:#1E293B;" onfocus="this.style.borderColor='#93C5FD';this.style.background='#fff';this.style.boxShadow='0 0 0 3px rgba(147,197,253,.18)'" onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFC';this.style.boxShadow='none'">
            </div>
            <div style="font-size:11.5px;color:#94A3B8;display:flex;align-items:center;gap:6px;">
                <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.2"/><path d="M8 7.5v3M8 5v.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <span>Setiap kolom punya filter sendiri di bawah header</span>
            </div>
        </div>
        <div id="agGridDocScreening" class="ag-theme-quartz" style="width:100%;height:600px;"></div>
    </div>
</div>

{{-- Hidden grid data --}}
<script>window._gridData = @json($gridData);</script>

{{-- Foto zoom overlay --}}
<div id="rvPhotoZoom" onclick="this.style.display='none'" style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.92);align-items:center;justify-content:center;cursor:zoom-out;padding:20px;">
    <img id="rvPhotoZoomImg" src="" alt="Foto kandidat" style="max-width:95vw;max-height:95vh;border-radius:14px;box-shadow:0 32px 80px rgba(0,0,0,.5);">
</div>

{{-- Review modal (inline) --}}
<div id="rv-backdrop" onclick="closeReview()" style="display:none;position:fixed;inset:0;z-index:9980;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s ease;"></div>
<div id="rv-panel" style="display:none;position:fixed;z-index:9985;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(860px,96vw);max-height:90vh;background:#F8FAFC;border-radius:24px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;">
    <div id="rv-header" style="padding:20px 28px 16px;background:linear-gradient(135deg,#1E40AF,#2563EB,#0891B2);flex-shrink:0;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-30px;right:-20px;width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.07);"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:16px;">
            <div style="display:flex;align-items:center;gap:14px;">
                <div id="rv-avatar" style="width:64px;height:64px;border-radius:16px;flex-shrink:0;background:rgba(255,255,255,.2);color:#fff;font-weight:800;font-size:26px;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.35);overflow:hidden;background-size:cover;background-position:center;cursor:zoom-in;" onclick="rvOpenPhotoZoom()"></div>
                <div>
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);margin-bottom:3px;">Non-Staff · Review Kandidat</div>
                    <h4 id="rv-name" style="font-size:19px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;"></h4>
                    <div id="rv-meta" style="font-size:12.5px;color:rgba(255,255,255,.7);margin-top:3px;"></div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                <button id="rv-skip-btn" onclick="openSkipFromReview()" style="padding:8px 14px;border-radius:11px;border:none;background:rgba(255,255,255,.12);color:rgba(255,255,255,.85);font-size:12.5px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,.2)'" onmouseout="this.style.background='rgba(255,255,255,.12)'">
                    <i class="bi bi-skip-forward"></i> Lewati
                </button>
                <button id="rv-input-btn" onclick="openFromReview()" style="padding:9px 18px;border-radius:12px;border:none;background:rgba(255,255,255,.18);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,.28)'" onmouseout="this.style.background='rgba(255,255,255,.18)'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Input Hasil
                </button>
                <button onclick="closeReview()" style="width:34px;height:34px;border-radius:50%;border:none;background:rgba(255,255,255,.15);color:#fff;font-size:16px;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='rgba(255,255,255,.25)';this.style.transform='rotate(90deg)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform=''">✕</button>
            </div>
        </div>
    </div>
    <div style="overflow-y:auto;flex:1;padding:24px 28px;display:flex;flex-direction:column;gap:20px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div style="background:#fff;border-radius:16px;padding:18px;border:1.5px solid #E2E8F0;">
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:12px;">👤 Data Pribadi</div>
                <div id="rv-info-rows" style="display:flex;flex-direction:column;gap:8px;"></div>
            </div>
            <div style="background:#fff;border-radius:16px;padding:18px;border:1.5px solid #E2E8F0;">
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:12px;">💼 Posisi Dilamar</div>
                <div id="rv-job-info"></div>
                <div id="rv-cover" style="margin-top:12px;padding:12px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;font-size:12.5px;color:#475569;line-height:1.65;display:none;"></div>
            </div>
        </div>
        <div style="background:#fff;border-radius:16px;padding:18px;border:1.5px solid #E2E8F0;">
            <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:12px;">🎓 Riwayat Pendidikan</div>
            <div id="rv-edu"></div>
        </div>
        <div style="background:#fff;border-radius:16px;padding:18px;border:1.5px solid #E2E8F0;">
            <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:12px;">🏢 Pengalaman Kerja</div>
            <div id="rv-exp"></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div style="background:#fff;border-radius:16px;padding:18px;border:1.5px solid #E2E8F0;">
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:12px;">⚡ Skill</div>
                <div id="rv-skills" style="display:flex;flex-wrap:wrap;gap:7px;"></div>
            </div>
            <div style="background:#fff;border-radius:16px;padding:18px;border:1.5px solid #E2E8F0;">
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:12px;">📎 Dokumen</div>
                <div id="rv-docs"></div>
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;padding-bottom:4px;">
            <button onclick="closeReview()" style="padding:10px 22px;border-radius:12px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:600;color:#64748B;cursor:pointer;">Tutup</button>
            <button onclick="openSkipFromReview()" style="padding:10px 20px;border-radius:12px;border:none;background:#FEF3C7;color:#D97706;font-size:13.5px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;border:1.5px solid #FDE68A;">
                <i class="bi bi-skip-forward"></i> Lewati Tahap
            </button>
            <button onclick="openFromReview()" style="padding:10px 24px;border-radius:12px;border:none;background:linear-gradient(135deg,#1E40AF,#2563EB);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 14px rgba(37,99,235,.35);transition:all .2s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform=''">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Input Hasil Screening
            </button>
        </div>
    </div>
</div>

{{-- ══ HISTORY & GAGAL ══ --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Screening Dokumen
    </div>
    @include('hrd.nonstaff._history-panel', [
        'stageLabel' => 'Screening Dokumen',
        'stageType'  => 'screening',
    ])
</div>

@push('scripts')
<script>
let _rvCurrentId = null;
function openReview(appId) {
    const d = window._reviewData[appId]; if (!d) return;
    _rvCurrentId = appId;

    // Avatar — pakai foto kalau ada, fallback inisial
    const av = document.getElementById('rv-avatar');
    if (d.photo) {
        av.style.backgroundImage = `url("${d.photo}")`;
        av.textContent = '';
        av.dataset.photoUrl = d.photo;
    } else {
        av.style.backgroundImage = 'none';
        av.textContent = d.name.charAt(0).toUpperCase();
        av.dataset.photoUrl = '';
        av.style.cursor = 'default';
    }
    document.getElementById('rv-name').textContent   = d.name;
    document.getElementById('rv-meta').textContent   = d.nik + ' · ' + d.email;
    document.getElementById('rv-info-rows').innerHTML = [['📱','Telepon',d.phone],['🏙️','TTL',(d.birth_place?d.birth_place+', ':'')+d.birth_date],['⚧','Kelamin',d.gender==='male'?'Laki-laki':d.gender==='female'?'Perempuan':d.gender],['📅','Lamar',d.applied]].map(([i,l,v])=>`<div style="display:flex;align-items:center;gap:10px;"><span style="font-size:14px;width:20px;">${i}</span><span style="font-size:12px;color:#94A3B8;width:90px;">${l}</span><span style="font-size:13px;font-weight:600;color:#1E293B;">${v}</span></div>`).join('');
    document.getElementById('rv-job-info').innerHTML = `<div style="font-size:16px;font-weight:800;color:#0F172A;margin-bottom:4px;">${d.job}</div><div style="font-size:12.5px;color:#64748B;margin-bottom:4px;">${d.dept} · ${d.location}</div><div style="font-size:12.5px;color:#059669;font-weight:600;">Rp ${d.salary_min} – ${d.salary_max}</div>`;
    const cv = document.getElementById('rv-cover'); if(d.cover){cv.style.display='block';cv.innerHTML='<span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:5px;">Cover Letter</span>'+d.cover;}else{cv.style.display='none';}
    document.getElementById('rv-edu').innerHTML = d.education.length ? d.education.map(e=>`<div style="display:flex;justify-content:space-between;align-items:start;padding:10px 0;border-bottom:1px solid #F1F5F9;"><div><div style="font-size:13.5px;font-weight:700;">${e.school}</div><div style="font-size:12px;color:#64748B;">${e.level} — ${e.major}</div></div><div style="text-align:right;"><div style="font-size:12px;color:#64748B;">Lulus ${e.year}</div>${e.gpa?`<div style="font-size:12px;font-weight:700;color:#059669;">IPK ${e.gpa}</div>`:''}</div></div>`).join('') : '<div style="color:#94A3B8;font-size:13px;">Belum ada data</div>';
    document.getElementById('rv-exp').innerHTML = d.experience.length ? d.experience.map(e=>`<div style="padding:10px 0;border-bottom:1px solid #F1F5F9;"><div style="display:flex;justify-content:space-between;"><div><div style="font-size:13.5px;font-weight:700;">${e.position}</div><div style="font-size:12.5px;color:#2563EB;font-weight:600;">${e.company}</div></div><div style="font-size:11.5px;color:#94A3B8;">${e.start} — ${e.end}</div></div>${e.desc?`<div style="font-size:12.5px;color:#64748B;margin-top:5px;">${e.desc}</div>`:''}</div>`).join('') : '<div style="color:#94A3B8;font-size:13px;">Fresh graduate</div>';
    document.getElementById('rv-skills').innerHTML = d.skills.length ? d.skills.map(s=>`<span style="background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;padding:5px 12px;border-radius:20px;font-size:12.5px;">${s}</span>`).join('') : '<span style="color:#94A3B8;font-size:13px;">Belum ada skill</span>';
    document.getElementById('rv-docs').innerHTML = d.docs.length ? d.docs.map(doc=>`<div style="display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F1F5F9;"><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:16px;">📄</span><span style="font-size:13px;font-weight:500;">${doc.name}</span></div>${doc.url?`<a href="${doc.url}" target="_blank" rel="noopener" style="font-size:11px;color:#2563EB;font-weight:600;text-decoration:none;">Lihat →</a>`:''}</div>`).join('') : '<div style="color:#94A3B8;font-size:13px;">Belum ada dokumen</div>';
    const bd=document.getElementById('rv-backdrop'),pn=document.getElementById('rv-panel');
    bd.style.display='block'; pn.style.display='flex'; pn.style.flexDirection='column'; pn.style.maxHeight='90vh';
    requestAnimationFrame(()=>requestAnimationFrame(()=>{bd.style.opacity='1';pn.style.opacity='1';pn.style.transform='translate(-50%,-50%) scale(1)';pn.style.transition='opacity .35s ease, transform .4s cubic-bezier(.16,1,.3,1)';}));
    document.body.style.overflow='hidden';
}
function closeReview(){
    const bd=document.getElementById('rv-backdrop'),pn=document.getElementById('rv-panel');
    bd.style.opacity='0'; pn.style.opacity='0'; pn.style.transform='translate(-50%,-56%) scale(.93)';
    setTimeout(()=>{bd.style.display='none';pn.style.display='none';pn.style.transition='';document.body.style.overflow='';},300);
}
function openFromReview(){
    if(!_rvCurrentId)return;
    const d=window._reviewData[_rvCurrentId];
    closeReview(); setTimeout(()=>openScr(_rvCurrentId,d.name,d.job),220);
}
function openSkipFromReview(){
    if(!_rvCurrentId)return;
    const d=window._reviewData[_rvCurrentId];
    closeReview(); setTimeout(()=>openSkip(_rvCurrentId,d.name,'doc_screening','Screening Dokumen'),220);
}
function rvOpenPhotoZoom(){
    const url = document.getElementById('rv-avatar')?.dataset?.photoUrl;
    if (!url) return;
    document.getElementById('rvPhotoZoomImg').src = url;
    document.getElementById('rvPhotoZoom').style.display = 'flex';
}
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeReview();document.getElementById('rvPhotoZoom').style.display='none';}});

// ══════════════════════════════════════════════════════════════
// BULK ACTION — Lolosin & Lewati massal (AG Grid backed)
// ══════════════════════════════════════════════════════════════
let _agGridApi = null; // di-set saat grid ready

function bulkUpdate() {
    if (!_agGridApi) return;
    const rows  = _agGridApi.getSelectedRows();
    const bar   = document.getElementById('bulkBar');
    const count = document.getElementById('bulkCount');
    count.textContent = rows.length;
    bar.style.display = rows.length > 0 ? 'flex' : 'none';
}

function bulkClear() {
    if (_agGridApi) _agGridApi.deselectAll();
    bulkUpdate();
}

function _bulkSelectedIds() {
    if (!_agGridApi) return [];
    return _agGridApi.getSelectedRows().map(r => String(r.id));
}

function _bulkSubmit(action, ids, extraField, extraValue) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = action;
    form.style.display = 'none';

    const csrf = document.createElement('input');
    csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
    form.appendChild(csrf);

    ids.forEach(id => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = 'application_ids[]'; i.value = id;
        form.appendChild(i);
    });

    if (extraField && extraValue !== undefined && extraValue !== null) {
        const e = document.createElement('input');
        e.type = 'hidden'; e.name = extraField; e.value = extraValue;
        form.appendChild(e);
    }

    document.body.appendChild(form);
    form.submit();
}

function bulkPass() {
    const ids = _bulkSelectedIds();
    if (ids.length === 0) return;
    appConfirm({
        title: `Loloskan ${ids.length} kandidat?`,
        body: `Tindakan ini akan menyimpan hasil screening <strong>"passed"</strong> untuk <strong>${ids.length} kandidat</strong> terpilih dan langsung melanjutkan ke <strong>Psikotest</strong>.`,
        confirmStyle: 'success',
        confirmText: 'Ya, Loloskan',
        confirmIcon: 'bi-check2-square',
        icon: 'bi-check-circle-fill',
        tag: 'Lolosin Review (Bulk)',
        onConfirm: () => _bulkSubmit('{{ route("hrd.nonstaff.doc-screening.bulk-pass") }}', ids, 'notes', 'Bulk pass — review massal'),
    }).catch(()=>{});
}

function bulkSkip() {
    const ids = _bulkSelectedIds();
    if (ids.length === 0) return;
    appPrompt({
        title: `Lewati Screening Dokumen — ${ids.length} kandidat`,
        body: `Alasan akan dicatat di history kandidat. Mereka akan langsung lanjut ke <strong>Psikotest</strong>.`,
        label: 'Alasan melewati (min. 5 karakter)',
        placeholder: 'Contoh: dokumen sudah lengkap & valid, posisi mendesak, dll.',
        minLength: 5,
        minLengthMessage: 'Alasan harus minimal 5 karakter.',
        confirmStyle: 'warning',
        confirmText: 'Lewati Tahap',
        confirmIcon: 'bi-skip-forward',
        icon: 'bi-skip-forward-fill',
        tag: 'Lewati Tahap (Bulk)',
        onConfirm: (reason) => _bulkSubmit('{{ route("hrd.nonstaff.doc-screening.bulk-skip") }}', ids, 'reason', reason),
    }).catch(()=>{});
}
</script>

{{-- ═══ AG GRID INIT ═══ --}}
<script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/dist/ag-grid-community.min.js"></script>
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── Cell renderers ──
    const candidateRenderer = (params) => {
        const r = params.data;
        const av = r.photo
            ? `<div class="avatar" style="background-image:url('${escAttr(r.photo)}');"></div>`
            : `<div class="avatar initial">${esc(r.initial)}</div>`;
        return `<div class="cell-candidate">${av}<div class="meta"><div class="nm">${esc(r.name)}</div><div class="nik">${esc(r.nik)}</div></div></div>`;
    };

    const positionRenderer = (params) => {
        const r = params.data;
        const badge = r.company_code
            ? `<span class="badge-co" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};">${esc(r.company_code)}</span>`
            : '';
        return `<div class="cell-position"><div class="title">${esc(r.job_title)}</div>${badge}</div>`;
    };

    const deptRenderer = (params) => `<span class="cell-dept">${esc(params.value)}</span>`;
    const appliedRenderer = (params) => `<span class="cell-applied">${esc(params.data.applied_date)}</span>`;

    const docsRenderer = (params) => {
        const c = params.value;
        return c
            ? `<span class="badge ok">${c} file</span>`
            : `<span class="badge empty">Belum ada</span>`;
    };

    const actionsRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        const safeJob  = escAttr(r.job_title).replace(/'/g, "\\'");
        return `<div class="cell-actions">
            <button class="btn btn-review" onclick="openReview(${r.id})"><i class="bi bi-eye"></i> Review</button>
            <button class="btn btn-input" onclick="openScr(${r.id},'${safeName}','${safeJob}')"><i class="bi bi-check2"></i> Input</button>
            <button class="btn btn-skip" onclick="openSkip(${r.id},'${safeName}','doc_screening','Screening Dokumen')"><i class="bi bi-skip-forward"></i> Lewati</button>
        </div>`;
    };

    // ── Column definitions (floating filter per kolom) ──
    const columnDefs = [
        {
            headerCheckboxSelection: true, checkboxSelection: true,
            width: 60, minWidth: 60, maxWidth: 60, pinned: 'left',
            sortable: false, filter: false, resizable: false, suppressMenu: true,
            floatingFilter: false,
            headerName: '',
            cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' },
        },
        {
            headerName: 'Kandidat', field: 'name',
            minWidth: 260, flex: 1.6,
            cellRenderer: candidateRenderer,
            filter: 'agTextColumnFilter',
            filterParams: { buttons: ['clear'], debounceMs: 200 },
            getQuickFilterText: p => `${p.data.name} ${p.data.nik}`,
            valueGetter: p => `${p.data.name} ${p.data.nik}`,
        },
        {
            headerName: 'Posisi', field: 'job_title',
            minWidth: 200, flex: 1.3,
            cellRenderer: positionRenderer,
            filter: 'agTextColumnFilter',
            filterParams: { buttons: ['clear'], debounceMs: 200 },
            getQuickFilterText: p => `${p.data.job_title} ${p.data.company_code||''}`,
        },
        {
            headerName: 'Departemen', field: 'dept_name',
            minWidth: 150, flex: 1,
            cellRenderer: deptRenderer,
            filter: 'agTextColumnFilter',
            filterParams: { buttons: ['clear'], debounceMs: 200 },
        },
        {
            headerName: 'Tgl Lamar', field: 'applied_date',
            minWidth: 130,
            cellRenderer: appliedRenderer,
            filter: 'agTextColumnFilter',
            filterParams: { buttons: ['clear'], debounceMs: 200 },
            comparator: (a, b, nodeA, nodeB) => new Date(nodeA.data.applied_iso) - new Date(nodeB.data.applied_iso),
        },
        {
            headerName: 'Dokumen', field: 'doc_count',
            minWidth: 130,
            cellRenderer: docsRenderer,
            filter: 'agNumberColumnFilter',
            filterParams: { buttons: ['clear'] },
        },
        {
            headerName: 'Aksi',
            minWidth: 260,
            sortable: false, filter: false, resizable: false, suppressMenu: true,
            floatingFilter: false,
            cellRenderer: actionsRenderer,
            cellStyle: { textAlign: 'center' },
        },
    ];

    const gridOptions = {
        columnDefs: columnDefs,
        rowData: window._gridData || [],
        defaultColDef: {
            sortable: true,
            filter: true,
            floatingFilter: true,           // ← filter input di bawah header
            resizable: true,
            suppressMovable: false,
            suppressMenu: true,             // hide hamburger menu (cleaner look)
            suppressHeaderMenuButton: true,
        },
        rowSelection: 'multiple',
        suppressRowClickSelection: true,
        animateRows: true,
        pagination: true,
        paginationPageSize: 25,
        paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62,
        headerHeight: 44,
        floatingFiltersHeight: 40,
        domLayout: 'normal',
        getRowId: p => String(p.data.id),
        onSelectionChanged: () => bulkUpdate(),
        onGridReady: (params) => {
            _agGridApi = params.api;
            params.api.sizeColumnsToFit();
            const qf = document.getElementById('agQuickFilter');
            if (qf) qf.addEventListener('input', e => params.api.setGridOption('quickFilterText', e.target.value));
        },
        overlayNoRowsTemplate: '<div style="padding:60px 20px;text-align:center;color:#94A3B8;font-size:13.5px;"><svg width="42" height="42" viewBox="0 0 24 24" fill="none" style="margin-bottom:10px;opacity:.5;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 9h18" stroke="currentColor" stroke-width="1.5"/></svg><div style="font-weight:600;color:#64748B;margin-bottom:3px;">Tidak ada lamaran menunggu screening</div><div style="font-size:12px;color:#94A3B8;">Semua lamaran sudah diproses</div></div>',
    };

    document.addEventListener('DOMContentLoaded', () => {
        const gridDiv = document.getElementById('agGridDocScreening');
        if (gridDiv && window.agGrid) agGrid.createGrid(gridDiv, gridOptions);
    });
})();
</script>
@endpush
@endsection