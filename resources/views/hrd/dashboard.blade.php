@extends('layouts.app')
@section('title','Dashboard HRD')
@section('page-title','Dashboard HRD')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
:root{--navy:#1E3A5F;--navy2:#2563EB;--orange:#F97316;--cyan:#0891B2;--green:#059669;}
*{box-sizing:border-box;}

/* Page entry animation */
@keyframes dash-in { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
@keyframes dash-shine {
    0%   { transform:translateX(-100%) skewX(-15deg); }
    100% { transform:translateX(220%) skewX(-15deg); }
}
@keyframes dash-pulse-soft { 0%,100% { box-shadow:0 0 0 0 rgba(255,255,255,.35);} 50% { box-shadow:0 0 0 6px rgba(255,255,255,0);} }

/* Welcome banner — pakai branding color via CSS var */
.welcome-banner{
    background:
        radial-gradient(1200px 200px at 90% -20%, rgba(255,255,255,.10), transparent 60%),
        linear-gradient(135deg, var(--primary,#2563EB) 0%, color-mix(in srgb, var(--primary,#2563EB) 60%, #0F172A) 55%, var(--brand-accent,#8B5CF6) 100%);
    border-radius:20px;padding:28px 32px;
    display:flex;justify-content:space-between;align-items:center;
    position:relative;overflow:hidden;margin-bottom:24px;
    box-shadow:0 12px 32px -12px rgba(15,23,42,.25);
    animation: dash-in .5s cubic-bezier(.16,1,.3,1) both;
}
.welcome-banner::before{content:'';position:absolute;width:340px;height:340px;border-radius:50%;background:rgba(255,255,255,.07);top:-100px;right:-80px;}
.welcome-banner::after{content:'';position:absolute;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.05);bottom:-80px;left:25%;}
.wb-left{position:relative;z-index:1;}
.wb-date{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.8px;color:rgba(255,255,255,.55);margin-bottom:6px;display:flex;align-items:center;gap:8px;}
.wb-date::before{content:'';width:18px;height:2px;background:rgba(255,255,255,.35);border-radius:1px;}
.wb-title{font-family:'Poppins',sans-serif;font-size:24px;font-weight:800;color:#fff;margin-bottom:4px;letter-spacing:-.4px;}
.wb-sub{font-size:13px;color:rgba(255,255,255,.7);display:flex;align-items:center;gap:6px;}
.wb-right{display:flex;gap:10px;position:relative;z-index:1;}
.wb-stat{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);border-radius:14px;padding:14px 20px;text-align:center;min-width:88px;backdrop-filter:blur(6px);transition:transform .2s, background .2s;}
.wb-stat:hover{background:rgba(255,255,255,.15);transform:translateY(-2px);}
.wb-stat-n{font-family:'Poppins',sans-serif;font-size:24px;font-weight:800;color:#fff;line-height:1;}
.wb-stat-l{font-size:10px;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.8px;margin-top:3px;font-weight:600;}

/* Quick actions row */
.qa-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px;}
.qa-card{
    background:#fff;border:1px solid #E5E7EB;border-radius:14px;padding:14px 16px;
    text-decoration:none;color:#1F2937;display:flex;align-items:center;gap:12px;
    transition:all .25s cubic-bezier(.16,1,.3,1);position:relative;overflow:hidden;
}
.qa-card::before{
    content:'';position:absolute;top:0;left:-100%;height:100%;width:60%;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.6), transparent);
    transition:left .6s;
}
.qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px -8px rgba(15,23,42,.15);border-color:#CBD5E1;color:#1F2937;}
.qa-card:hover::before{left:120%;}
.qa-icon{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;color:#fff;box-shadow:0 4px 10px -2px rgba(0,0,0,.15);}
.qa-text{flex:1;min-width:0;}
.qa-title{font-size:13.5px;font-weight:700;color:#1F2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.qa-sub{font-size:11px;color:#6B7280;margin-top:2px;}
.qa-badge{font-size:10.5px;font-weight:800;padding:2px 8px;border-radius:20px;background:#FEE2E2;color:#DC2626;flex-shrink:0;}

/* Metric cards */
.mc-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin-bottom:24px;}
.mc{
    background:#fff;border-radius:14px;padding:18px 20px;border:1px solid #E5E7EB;
    transition:all .3s cubic-bezier(.16,1,.3,1);
    position:relative;overflow:hidden;
    animation: dash-in .5s cubic-bezier(.16,1,.3,1) both;
}
.mc:nth-child(1){animation-delay:.04s;} .mc:nth-child(2){animation-delay:.08s;}
.mc:nth-child(3){animation-delay:.12s;} .mc:nth-child(4){animation-delay:.16s;}
.mc:nth-child(5){animation-delay:.20s;} .mc:nth-child(6){animation-delay:.24s;}
.mc:hover{box-shadow:0 12px 28px -8px rgba(15,23,42,.15);transform:translateY(-3px);border-color:#CBD5E1;}
.mc::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;}
.mc::before{
    content:'';position:absolute;top:0;left:-150%;width:50%;height:100%;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.5), transparent);
    transform:skewX(-15deg);transition:none;pointer-events:none;
}
.mc:hover::before{animation: dash-shine .9s ease;}
.mc.blue::after{background:linear-gradient(90deg,#2563EB,#0891B2);}
.mc.green::after{background:linear-gradient(90deg,#059669,#10B981);}
.mc.orange::after{background:linear-gradient(90deg,#F97316,#FB923C);}
.mc.purple::after{background:linear-gradient(90deg,#7C3AED,#A78BFA);}
.mc.teal::after{background:linear-gradient(90deg,#0891B2,#06B6D4);}
.mc.red::after{background:linear-gradient(90deg,#DC2626,#F87171);}
.mc-icon{
    width:42px;height:42px;border-radius:11px;
    display:flex;align-items:center;justify-content:center;
    font-size:19px;margin-bottom:14px;
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.6);
    transition:transform .3s cubic-bezier(.16,1,.3,1);
}
.mc:hover .mc-icon{transform:scale(1.08) rotate(-3deg);}
.mc-num{
    font-family:'Poppins',sans-serif;font-size:28px;font-weight:800;
    color:var(--navy);line-height:1;margin-bottom:3px;letter-spacing:-.5px;
}
.mc-label{font-size:11.5px;color:#6B7280;font-weight:600;text-transform:uppercase;letter-spacing:.4px;}
.mc-trend{font-size:10.5px;margin-top:7px;display:flex;align-items:center;gap:3px;font-weight:600;}
.trend-up{color:#059669;} .trend-dn{color:#DC2626;}

/* Section header */
.sec-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
.sec-title{font-family:'Poppins',sans-serif;font-size:14px;font-weight:700;color:var(--navy);display:flex;align-items:center;gap:8px;}
.sec-title i{font-size:16px;}
.sec-link{font-size:12px;color:var(--primary,#2563EB);font-weight:600;text-decoration:none;display:flex;align-items:center;gap:3px;padding:4px 10px;border-radius:7px;transition:background .2s;}
.sec-link:hover{background:#EFF6FF;}
.sec-link i{transition:transform .2s;}
.sec-link:hover i{transform:translateX(3px);}

/* Card base */
.dc{
    background:#fff;border-radius:14px;border:1px solid #E5E7EB;padding:22px;height:100%;
    transition:box-shadow .25s, border-color .25s, transform .25s cubic-bezier(.16,1,.3,1);
    animation: dash-in .5s cubic-bezier(.16,1,.3,1) both;
    animation-delay:.3s;
}
.dc:hover{box-shadow:0 12px 28px -10px rgba(15,23,42,.12);border-color:#CBD5E1;}

/* Layout grid */
.row-1{display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px;}
.row-2{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px;}
.row-3{display:grid;grid-template-columns:3fr 2fr;gap:16px;margin-bottom:16px;}

/* Chart */
.chart-wrap{position:relative;height:240px;}

/* Pipeline */
.pipe-item{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.pipe-item:last-child{margin-bottom:0;}
.pipe-label{font-size:12.5px;font-weight:600;color:#374151;width:80px;flex-shrink:0;}
.pipe-bar-wrap{flex:1;height:9px;background:#F1F5F9;border-radius:5px;overflow:hidden;position:relative;}
.pipe-bar{height:100%;border-radius:5px;transition:width .8s cubic-bezier(.16,1,.3,1);position:relative;overflow:hidden;}
.pipe-bar::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);animation:dash-shine 2.4s ease infinite;}
.pipe-count{font-size:13px;font-weight:800;color:var(--navy);min-width:26px;text-align:right;font-family:'Poppins',sans-serif;}
.pipe-pct{font-size:10.5px;color:#94A3B8;min-width:34px;text-align:right;font-weight:600;}

/* Today interviews */
.iv-item{display:flex;align-items:center;gap:11px;padding:11px 0;border-bottom:1px solid #F1F5F9;transition:background .15s, padding-left .15s;border-radius:8px;}
.iv-item:last-child{border-bottom:none;}
.iv-item:hover{background:linear-gradient(90deg,#F8FAFC,transparent);padding-left:6px;}
.iv-time{font-family:'Poppins',sans-serif;font-size:13px;font-weight:800;color:#fff;min-width:50px;background:linear-gradient(135deg,var(--primary,#2563EB),var(--brand-accent,#8B5CF6));padding:6px 8px;border-radius:8px;text-align:center;box-shadow:0 2px 6px -2px rgba(37,99,235,.3);}
.iv-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;box-shadow:inset 0 0 0 2px #fff, 0 2px 6px rgba(0,0,0,.1);}
.iv-name{font-size:13px;font-weight:600;color:#1F2937;}
.iv-pos{font-size:11px;color:#6B7280;}
.iv-badge{font-size:10.5px;font-weight:700;padding:3px 10px;border-radius:20px;}

/* Candidate ranking */
.cand-item{display:flex;align-items:center;gap:11px;padding:10px 0;border-bottom:1px solid #F1F5F9;transition:background .15s, padding-left .15s;border-radius:8px;}
.cand-item:last-child{border-bottom:none;}
.cand-item:hover{background:linear-gradient(90deg,#F8FAFC,transparent);padding-left:6px;}
.rank-no{width:26px;height:26px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex-shrink:0;font-family:'Poppins',sans-serif;}
.rank-1{background:linear-gradient(135deg,#FEF9C3,#FBBF24);color:#92400E;box-shadow:0 2px 6px -2px rgba(245,158,11,.4);}
.rank-2{background:linear-gradient(135deg,#F1F5F9,#CBD5E1);color:#475569;box-shadow:0 2px 6px -2px rgba(100,116,139,.3);}
.rank-3{background:linear-gradient(135deg,#FED7AA,#FB923C);color:#7C2D12;box-shadow:0 2px 6px -2px rgba(249,115,22,.3);}
.rank-n{background:#F8FAFC;color:#94A3B8;border:1px solid #E5E7EB;}
.cand-avatar{width:34px;height:34px;border-radius:50%;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;box-shadow:inset 0 0 0 2px #fff, 0 2px 6px rgba(0,0,0,.1);}
.cand-name{font-size:13px;font-weight:600;color:#1F2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.cand-pos{font-size:10.5px;color:#6B7280;}
.score-mini{display:flex;align-items:center;gap:6px;margin-left:auto;}
.score-bar-mini{width:54px;height:6px;background:#F1F5F9;border-radius:4px;overflow:hidden;}
.score-fill-mini{height:100%;background:linear-gradient(90deg,var(--primary,#2563EB),var(--brand-accent,#8B5CF6));border-radius:4px;}
.score-val{font-size:12px;font-weight:800;color:var(--primary,#2563EB);font-family:'Poppins',sans-serif;}

/* Deadline */
.dl-item{display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid #F1F5F9;}
.dl-item:last-child{border-bottom:none;}
.dl-title{font-size:13px;font-weight:600;color:#1F2937;}
.dl-co{font-size:11px;color:#6B7280;}
.dl-badge{font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;white-space:nowrap;}
.dl-urgent{background:#FEE2E2;color:#DC2626;}
.dl-warn{background:#FEF3C7;color:#D97706;}
.dl-ok{background:#D1FAE5;color:#059669;}

/* Activity timeline */
.act-item{display:flex;gap:11px;padding:9px 0;border-bottom:1px solid #F1F5F9;position:relative;}
.act-item:last-child{border-bottom:none;}
.act-icon{
    width:34px;height:34px;border-radius:10px;
    background:linear-gradient(135deg, #EFF6FF, #DBEAFE);
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.7);
}
.act-desc{font-size:12.5px;color:#374151;line-height:1.45;}
.act-time{font-size:10.5px;color:#94A3B8;margin-top:3px;display:flex;align-items:center;gap:4px;}
.act-time::before{content:'•';color:#CBD5E1;}

/* Company cards */
.co-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
.co-card{background:linear-gradient(135deg,#F8FAFC,#F1F5F9);border-radius:11px;padding:13px 14px;border:1px solid #E5E7EB;transition:all .2s;}
.co-card:hover{transform:translateY(-2px);box-shadow:0 6px 14px -4px rgba(15,23,42,.1);border-color:#CBD5E1;}
.co-name{font-size:13px;font-weight:700;color:var(--navy);margin-bottom:8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.co-row{display:flex;justify-content:space-between;font-size:11.5px;color:#6B7280;margin-top:5px;}
.co-val{font-weight:800;color:var(--navy);font-family:'Poppins',sans-serif;}

/* Sparkline */
.spark-wrap{display:flex;align-items:flex-end;gap:4px;height:36px;margin-top:8px;}
.spark-bar{flex:1;border-radius:3px 3px 0 0;background:linear-gradient(180deg, rgba(37,99,235,.6), rgba(37,99,235,.2));min-height:3px;transition:all .3s cubic-bezier(.16,1,.3,1);cursor:pointer;}
.spark-bar:hover{transform:scaleY(1.08);background:linear-gradient(180deg, var(--primary,#2563EB), var(--brand-accent,#8B5CF6));}
.spark-bar:last-child{background:linear-gradient(180deg, var(--primary,#2563EB), var(--brand-accent,#8B5CF6));}

/* Status badges */
.sb{font-size:11px;font-weight:600;padding:2px 9px;border-radius:20px;display:inline-block;}

/* Empty state */
.empty-state{text-align:center;padding:24px 16px;color:#94A3B8;}
.empty-state i{font-size:28px;display:block;margin-bottom:8px;}
.empty-state p{font-size:12.5px;margin:0;}

@media(max-width:1200px){.mc-grid{grid-template-columns:repeat(3,1fr);}.qa-row{grid-template-columns:repeat(2,1fr);}}
@media(max-width:992px){.row-1,.row-2,.row-3{grid-template-columns:1fr;}}
@media(max-width:640px){.mc-grid{grid-template-columns:repeat(2,1fr);}.qa-row{grid-template-columns:1fr;}.welcome-banner{flex-direction:column;align-items:flex-start;gap:18px;padding:20px;}.wb-right{width:100%;}}
</style>
@endpush

@section('content')

{{-- ══ WELCOME BANNER ══ --}}
<div class="welcome-banner">
    <div class="wb-left">
        <div class="wb-date">{{ strtoupper(now()->translatedFormat('l, d F Y')) }}</div>
        <div class="wb-title">Selamat datang, {{ auth()->user()->name }} 👋</div>
        <div class="wb-sub">
            @if($todayInterviews->count() > 0)
                <i class="bi bi-calendar-check me-1"></i>{{ $todayInterviews->count() }} interview dijadwalkan hari ini
            @else
                <i class="bi bi-calendar-x me-1"></i>Tidak ada interview hari ini · Gunakan waktu untuk review kandidat
            @endif
        </div>
    </div>
    <div class="wb-right">
        <div class="wb-stat">
            <div class="wb-stat-n">{{ $stats['active_jobs'] }}</div>
            <div class="wb-stat-l">Lowongan Aktif</div>
        </div>
        <div class="wb-stat">
            <div class="wb-stat-n" style="color:#FB923C;">{{ $stats['pending_screening'] }}</div>
            <div class="wb-stat-l">Pending</div>
        </div>
        <div class="wb-stat">
            <div class="wb-stat-n" style="color:#67E8F9;">{{ $todayInterviews->count() }}</div>
            <div class="wb-stat-l">Interview</div>
        </div>
    </div>
</div>

{{-- ══ QUICK ACTIONS ══ --}}
<div class="qa-row">
    <a href="{{ route('hrd.staff.screening-new') }}" class="qa-card">
        <div class="qa-icon" style="background:linear-gradient(135deg,#2563EB,#3B82F6);"><i class="bi bi-funnel-fill"></i></div>
        <div class="qa-text">
            <div class="qa-title">Pre-Screening</div>
            <div class="qa-sub">Review lamaran baru</div>
        </div>
        @if(($stats['pending_screening'] ?? 0) > 0)
        <span class="qa-badge">{{ $stats['pending_screening'] }}</span>
        @endif
    </a>
    <a href="{{ route('hrd.staff.interview-new') }}" class="qa-card">
        <div class="qa-icon" style="background:linear-gradient(135deg,#7C3AED,#A78BFA);"><i class="bi bi-calendar-check-fill"></i></div>
        <div class="qa-text">
            <div class="qa-title">Interview</div>
            <div class="qa-sub">Jadwal & hasil interview</div>
        </div>
        @if(($stats['scheduled_interviews'] ?? 0) > 0)
        <span class="qa-badge" style="background:#EDE9FE;color:#7C3AED;">{{ $stats['scheduled_interviews'] }}</span>
        @endif
    </a>
    <a href="{{ route('hrd.jobs') }}" class="qa-card">
        <div class="qa-icon" style="background:linear-gradient(135deg,#059669,#10B981);"><i class="bi bi-briefcase-fill"></i></div>
        <div class="qa-text">
            <div class="qa-title">Lowongan</div>
            <div class="qa-sub">Kelola posisi terbuka</div>
        </div>
        <span class="qa-badge" style="background:#D1FAE5;color:#059669;">{{ $stats['active_jobs'] ?? 0 }}</span>
    </a>
    <a href="{{ route('hrd.ranking') }}" class="qa-card">
        <div class="qa-icon" style="background:linear-gradient(135deg,#F59E0B,#FB923C);"><i class="bi bi-trophy-fill"></i></div>
        <div class="qa-text">
            <div class="qa-title">Ranking Kandidat</div>
            <div class="qa-sub">Top performer per posisi</div>
        </div>
    </a>
</div>

{{-- ══ METRIC CARDS ══ --}}
<div class="mc-grid">
    {{-- Total Pelamar --}}
    <div class="mc blue">
        <div class="mc-icon" style="background:#DBEAFE;"><i class="bi bi-people-fill" style="color:#2563EB;"></i></div>
        <div class="mc-num">{{ $stats['total_applicants'] }}</div>
        <div class="mc-label">Total Pelamar</div>
        <div class="mc-trend trend-up"><i class="bi bi-arrow-up-short"></i>{{ $stats['new_today'] }} baru hari ini</div>
    </div>
    {{-- Lowongan Aktif --}}
    <div class="mc green">
        <div class="mc-icon" style="background:#D1FAE5;"><i class="bi bi-briefcase-fill" style="color:#059669;"></i></div>
        <div class="mc-num">{{ $stats['active_jobs'] }}</div>
        <div class="mc-label">Lowongan Aktif</div>
        <div class="mc-trend" style="color:#6B7280;"><i class="bi bi-building me-1"></i>{{ $companyStats->count() }} perusahaan</div>
    </div>
    {{-- Perlu Screening --}}
    <div class="mc orange">
        <div class="mc-icon" style="background:#FEF3C7;"><i class="bi bi-hourglass-split" style="color:#D97706;"></i></div>
        <div class="mc-num">{{ $stats['pending_screening'] }}</div>
        <div class="mc-label">Perlu Screening</div>
        <div class="mc-trend trend-{{ $stats['pending_screening'] > 5 ? 'dn' : 'up' }}">
            <i class="bi bi-{{ $stats['pending_screening'] > 5 ? 'exclamation-triangle' : 'check-circle' }}"></i>
            {{ $stats['pending_screening'] > 5 ? 'Perlu perhatian' : 'Dalam batas normal' }}
        </div>
    </div>
    {{-- Interview Dijadwal --}}
    <div class="mc purple">
        <div class="mc-icon" style="background:#EDE9FE;"><i class="bi bi-calendar-check-fill" style="color:#7C3AED;"></i></div>
        <div class="mc-num">{{ $stats['scheduled_interviews'] }}</div>
        <div class="mc-label">Interview Dijadwal</div>
        <div class="mc-trend" style="color:#6B7280;"><i class="bi bi-clock me-1"></i>{{ $todayInterviews->count() }} hari ini</div>
    </div>
    {{-- Diterima Bulan Ini --}}
    <div class="mc teal">
        <div class="mc-icon" style="background:#CCFBF1;"><i class="bi bi-person-check-fill" style="color:#0891B2;"></i></div>
        <div class="mc-num">{{ $stats['hired_this_month'] }}</div>
        <div class="mc-label">Diterima Bulan Ini</div>
        <div class="mc-trend" style="color:#6B7280;"><i class="bi bi-trophy me-1"></i>{{ $stats['hired'] }} total hired</div>
    </div>
    {{-- Conversion Rate --}}
    <div class="mc red">
        <div class="mc-icon" style="background:#FEE2E2;"><i class="bi bi-graph-up-arrow" style="color:#DC2626;"></i></div>
        <div class="mc-num">{{ $stats['conversion_rate'] }}%</div>
        <div class="mc-label">Conversion Rate</div>
        <div class="mc-trend trend-{{ $stats['conversion_rate'] >= 20 ? 'up' : 'dn' }}">
            <i class="bi bi-{{ $stats['conversion_rate'] >= 20 ? 'arrow-up-short' : 'arrow-down-short' }}"></i>
            {{ $stats['conversion_rate'] >= 20 ? 'Performa baik' : 'Perlu ditingkatkan' }}
        </div>
    </div>
</div>

{{-- ══ ROW 1: Chart + Pipeline ══ --}}
<div class="row-1">
    {{-- Monthly Chart --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-bar-chart-fill" style="color:var(--navy2);"></i>Tren Rekrutmen {{ date('Y') }}</div>
            <div style="display:flex;align-items:center;gap:14px;">
                <span style="font-size:11px;color:#6B7280;display:flex;align-items:center;gap:5px;"><span style="width:10px;height:10px;border-radius:50%;background:#2563EB;display:inline-block;"></span>Pelamar Baru</span>
                <span style="font-size:11px;color:#6B7280;display:flex;align-items:center;gap:5px;"><span style="width:10px;height:10px;border-radius:50%;background:#059669;display:inline-block;"></span>Diterima</span>
            </div>
        </div>
        <div class="chart-wrap"><canvas id="monthlyChart"></canvas></div>
    </div>

    {{-- Pipeline --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-funnel-fill" style="color:var(--navy2);"></i>Pipeline Rekrutmen</div>
            <span style="font-size:11.5px;background:#EFF6FF;color:var(--navy2);padding:3px 10px;border-radius:20px;font-weight:600;">Total: {{ $stats['total_applicants'] }}</span>
        </div>
        @php
        $total = max($stats['total_applicants'],1);
        $pipeline = [
            ['Pendaftar', $stats['total_applicants'], '#2563EB'],
            ['Screening',  $stats['screened'],        '#7C3AED'],
            ['Interview',  $stats['interviewed'],     '#F59E0B'],
            ['Assessment', $stats['assessed'],        '#0891B2'],
            ['Offer',      $stats['offered'],         '#10B981'],
            ['Hired',      $stats['hired'],           '#059669'],
        ];
        @endphp
        @foreach($pipeline as [$lbl,$cnt,$clr])
        <div class="pipe-item">
            <span class="pipe-label">{{ $lbl }}</span>
            <div class="pipe-bar-wrap">
                <div class="pipe-bar" style="width:{{ round(($cnt/$total)*100) }}%;background:{{ $clr }};"></div>
            </div>
            <span class="pipe-count">{{ $cnt }}</span>
            <span class="pipe-pct">{{ $total > 0 ? round(($cnt/$total)*100) : 0 }}%</span>
        </div>
        @endforeach
    </div>
</div>

{{-- ══ ROW 2: Interviews + Candidates + Activity ══ --}}
<div class="row-2">

    {{-- Today Interviews --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-camera-video-fill" style="color:#7C3AED;"></i>Interview Hari Ini</div>
            <a href="{{ route('hrd.staff.interview-new') }}" class="sec-link">Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        @forelse($todayInterviews->take(5) as $iv)
        <div class="iv-item">
            <div class="iv-time">{{ \Carbon\Carbon::parse($iv->scheduled_at)->format('H:i') }}</div>
            <div class="iv-avatar">{{ substr($iv->application->user->name??'?',0,1) }}</div>
            <div style="flex:1;min-width:0;">
                <div class="iv-name">{{ $iv->application->user->name ?? '-' }}</div>
                <div class="iv-pos">{{ Str::limit($iv->application->job->title??'-',22) }}</div>
            </div>
            @php
            $ic = ['scheduled'=>['#EDE9FE','#7C3AED'],'completed'=>['#D1FAE5','#059669'],'cancelled'=>['#FEE2E2','#DC2626']];
            $c = $ic[$iv->status] ?? ['#F1F5F9','#6B7280'];
            @endphp
            <span class="iv-badge" style="background:{{ $c[0] }};color:{{ $c[1] }};">{{ ucfirst($iv->status) }}</span>
        </div>
        @empty
        <div class="empty-state"><i class="bi bi-calendar-x"></i><p>Tidak ada interview hari ini</p></div>
        @endforelse
    </div>

    {{-- Top Candidates --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-trophy-fill" style="color:#D97706;"></i>Top Kandidat</div>
            <a href="{{ route('hrd.ranking') }}" class="sec-link">Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        @php $avatarColors=['#2563EB','#7C3AED','#0891B2','#059669','#D97706','#DC2626']; @endphp
        @forelse($topCandidates->take(5) as $i => $app)
        <div class="cand-item">
            <div class="rank-no rank-{{ $i < 3 ? $i+1 : 'n' }}">{{ $i+1 }}</div>
            <div class="cand-avatar" style="background:{{ $avatarColors[$i%6] }};">{{ substr($app->user->name??'?',0,1) }}</div>
            <div style="flex:1;min-width:0;">
                <div class="cand-name">{{ $app->user->name }}</div>
                <div class="cand-pos">{{ Str::limit($app->job->title??'-',20) }}</div>
            </div>
            <div class="score-mini">
                <div class="score-bar-mini"><div class="score-fill-mini" style="width:{{ $app->ranking_score }}%;"></div></div>
                <span class="score-val">{{ $app->ranking_score }}</span>
            </div>
        </div>
        @empty
        <div class="empty-state"><i class="bi bi-people"></i><p>Belum ada kandidat dengan skor</p></div>
        @endforelse
    </div>

    {{-- Recent Activity --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-activity" style="color:var(--cyan);"></i>Aktivitas Terbaru</div>
        </div>
        @forelse($recentActivities as $act)
        <div class="act-item">
            <div class="act-icon"><i class="bi bi-{{ $act->icon ?? 'clock' }}" style="color:var(--navy2);font-size:14px;"></i></div>
            <div>
                <div class="act-desc">{{ $act->description }}</div>
                <div class="act-time">{{ $act->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @empty
        <div class="empty-state"><i class="bi bi-clock-history"></i><p>Belum ada aktivitas</p></div>
        @endforelse
    </div>

</div>

{{-- ══ ROW 3: Deadline + Company Stats ══ --}}
<div class="row-3">

    {{-- Deadline Jobs --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-alarm-fill" style="color:var(--orange);"></i>Lowongan Mendekati Deadline</div>
            <a href="{{ route('hrd.jobs') }}" class="sec-link">Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        @if($deadlineJobs->isEmpty())
        <div class="empty-state"><i class="bi bi-check-circle"></i><p>Tidak ada lowongan yang mendekati deadline</p></div>
        @else
        <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <th style="text-align:left;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#9CA3AF;padding:0 0 8px;">Posisi</th>
                    <th style="text-align:left;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#9CA3AF;padding:0 0 8px;">Perusahaan</th>
                    <th style="text-align:center;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#9CA3AF;padding:0 0 8px;">Pelamar</th>
                    <th style="text-align:right;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#9CA3AF;padding:0 0 8px;">Sisa</th>
                </tr>
            </thead>
            <tbody>
            @foreach($deadlineJobs as $job)
            @php
            $days = now()->diffInDays($job->close_date, false);
            $cls = $days <= 3 ? 'dl-urgent' : ($days <= 7 ? 'dl-warn' : 'dl-ok');
            $appCount = $job->applications()->count();
            @endphp
            <tr style="border-bottom:1px solid #F9FAFB;">
                <td style="padding:9px 0;">
                    <div style="font-size:13px;font-weight:600;color:#1F2937;">{{ Str::limit($job->title,28) }}</div>
                    <div style="font-size:10.5px;color:#6B7280;">{{ $job->employment_type ?? 'Full-time' }}</div>
                </td>
                <td style="padding:9px 0 9px 12px;">
                    <div style="font-size:12px;color:#374151;">{{ $job->company?->name ?? '-' }}</div>
                    <div style="font-size:10.5px;color:#6B7280;">{{ $job->department?->name ?? '-' }}</div>
                </td>
                <td style="padding:9px 12px;text-align:center;">
                    <span style="font-size:13px;font-weight:700;color:var(--navy);">{{ $appCount }}</span>
                    <div style="font-size:10.5px;color:#6B7280;">/ {{ $job->quota ?? '∞' }}</div>
                </td>
                <td style="padding:9px 0;text-align:right;">
                    <span class="dl-badge {{ $cls }}">{{ $days }}h lagi</span>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        @endif
    </div>

    {{-- Company & Sparkline --}}
    <div class="dc">
        <div class="sec-hdr">
            <div class="sec-title"><i class="bi bi-building" style="color:var(--navy2);"></i>Statistik Perusahaan</div>
        </div>
        <div class="co-grid">
            @foreach($companyStats as $co)
            <div class="co-card">
                <div class="co-name" title="{{ $co->name }}">{{ $co->name }}</div>
                <div class="co-row"><span>Lowongan Aktif</span><span class="co-val">{{ $co->active_jobs }}</span></div>
                <div class="co-row"><span>Total Pelamar</span><span class="co-val">{{ $co->applications_count }}</span></div>
            </div>
            @endforeach
        </div>
        {{-- 7-day sparkline --}}
        <div style="margin-top:18px;padding-top:14px;border-top:1px solid #F1F5F9;">
            <div style="font-size:11.5px;font-weight:600;color:#6B7280;margin-bottom:6px;display:flex;justify-content:space-between;">
                <span><i class="bi bi-graph-up me-1" style="color:var(--navy2);"></i>Pelamar 7 Hari Terakhir</span>
                <span style="color:var(--navy);font-weight:700;">{{ array_sum($last7) }} total</span>
            </div>
            <div class="spark-wrap">
                @php $maxS = max(max($last7),1); @endphp
                @foreach($last7 as $v)
                <div class="spark-bar" style="height:{{ max(round(($v/$maxS)*32),2) }}px;" title="{{ $v }}"></div>
                @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;font-size:9.5px;color:#94A3B8;margin-top:4px;">
                @for($i=6;$i>=0;$i--)<span>{{ now()->subDays($i)->format('d/m') }}</span>@endfor
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// Count-up animation untuk angka di metric cards & welcome banner
function animateCountUp(el, target, duration = 900) {
    const start = 0;
    const startTime = performance.now();
    const isFloat = String(target).includes('.');
    const isPercent = String(target).includes('%');
    const numTarget = parseFloat(String(target).replace('%','')) || 0;

    function tick(now) {
        const elapsed = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - elapsed, 3); // ease-out cubic
        const current = numTarget * eased;
        el.textContent = (isFloat ? current.toFixed(1) : Math.round(current)) + (isPercent ? '%' : '');
        if (elapsed < 1) requestAnimationFrame(tick);
        else el.textContent = target; // ensure exact final value
    }
    requestAnimationFrame(tick);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.mc-num, .wb-stat-n').forEach(el => {
        const original = el.textContent.trim();
        if (!/^\d/.test(original)) return; // skip kalau bukan angka
        el.textContent = '0';
        // Trigger after a tiny delay so user sees the count-up
        setTimeout(() => animateCountUp(el, original), 200);
    });
});

const ctx = document.getElementById('monthlyChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                label: 'Pelamar Baru',
                data: {!! json_encode($monthlyData ?? array_fill(0,12,0)) !!},
                backgroundColor: 'rgba(37,99,235,0.12)',
                borderColor: '#2563EB',
                borderWidth: 2,
                borderRadius: 6,
                type: 'bar',
            },{
                label: 'Diterima',
                data: {!! json_encode($monthlyHired ?? array_fill(0,12,0)) !!},
                backgroundColor: 'rgba(5,150,105,0.15)',
                borderColor: '#059669',
                borderWidth: 2,
                borderRadius: 6,
                type: 'bar',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1E3A5F',
                    padding: 10,
                    titleFont: { family: 'Poppins', size: 12 },
                    bodyFont: { family: 'Inter', size: 12 },
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#F8FAFC' },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#94A3B8', stepSize: 1 }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#94A3B8' }
                }
            }
        }
    });
}
</script>
@endpush