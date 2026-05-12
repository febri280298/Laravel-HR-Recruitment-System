@extends('layouts.app')
@section('title','Dashboard Pelamar')
@section('page-title','Dashboard')

@section('content')
@php
$user    = auth()->user();
$profile = $user->profile;

$statusMap = [
    'applied'               =>['Terkirim','#DBEAFE','#1D4ED8','📨'],
    'doc_screening'         =>['Screening Dok.','#EDE9FE','#6D28D9','📋'],
    'doc_screening_passed'  =>['Screening Lulus','#D1FAE5','#065F46','✅'],
    'pre_interview'         =>['Pre Interview','#FEF3C7','#92400E','🎙️'],
    'pre_interview_passed'  =>['Pre Interview Lulus','#D1FAE5','#065F46','✅'],
    'interview_user'        =>['Interview User','#FEF3C7','#92400E','👥'],
    'interview_user_passed' =>['Interview Lulus','#D1FAE5','#065F46','✅'],
    'psikotest'             =>['Psikotest','#F5F3FF','#7C3AED','🧠'],
    'psikotest_passed'      =>['Psikotest Lulus','#D1FAE5','#065F46','✅'],
    'interview_hr'          =>['Interview HR','#FEF3C7','#92400E','🧑‍💼'],
    'interview_hr_passed'   =>['Interview HR Lulus','#D1FAE5','#065F46','✅'],
    'interview_passed'      =>['Interview Lulus','#D1FAE5','#065F46','✅'],
    'medical'               =>['Medical Check Up','#CCFBF1','#0F766E','🏥'],
    'medical_passed'        =>['MCU Lulus','#D1FAE5','#065F46','✅'],
    'contract'              =>['Pemanggilan Kontrak','#FCE7F3','#9D174D','📝'],
    'screening'             =>['Screening','#EDE9FE','#6D28D9','🔍'],
    'screening_passed'      =>['Screening Lulus','#D1FAE5','#065F46','✅'],
    'assessment'            =>['Assessment','#FCE7F3','#9D174D','📊'],
    'assessment_passed'     =>['Assessment Lulus','#D1FAE5','#065F46','✅'],
    'staff_medical'         =>['MCU Staff','#CCFBF1','#0F766E','🏥'],
    'staff_medical_passed'  =>['MCU Lulus','#D1FAE5','#065F46','✅'],
    'offering'              =>['Offering Letter','#F5F3FF','#7C3AED','💼'],
    'offering_accepted'     =>['Offering Diterima','#D1FAE5','#065F46','🎉'],
    'staff_contract'        =>['Menunggu TTD','#FCE7F3','#9D174D','✍️'],
    'offered'               =>['Penawaran','#D1FAE5','#065F46','💼'],
    'hired'                 =>['Diterima ✓','#DCFCE7','#166534','🎉'],
    'rejected'              =>['Ditolak','#FEE2E2','#991B1B','❌'],
    'withdrawn'             =>['Ditarik','#F1F5F9','#475569','↩️'],
];

// Aksi mendesak
$urgentPsikotest = isset($psikotestSessions) ? $psikotestSessions->where('status','pending')->first() : null;
$urgentInterview = isset($upcomingInterviews) && $upcomingInterviews->count() > 0 ? $upcomingInterviews->first() : null;
$pendingOffering = ($applications ?? collect())->first(fn($a) => $a->status === 'offering');
$pendingContract = ($applications ?? collect())->first(fn($a) => $a->status === 'staff_contract');
@endphp

<style>
/* ── Animations ── */
@keyframes fadeUp   { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:none} }
@keyframes fadeIn   { from{opacity:0} to{opacity:1} }
@keyframes scaleIn  { from{opacity:0;transform:scale(.94)} to{opacity:1;transform:scale(1)} }
@keyframes slideRight { from{width:0} to{width:var(--w)} }
@keyframes pulse2   { 0%,100%{transform:scale(1)} 50%{transform:scale(1.06)} }
@keyframes shimmer  { 0%{background-position:-200% 0} 100%{background-position:200% 0} }
@keyframes float    { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
@keyframes countUp  { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:none} }
@keyframes ringPulse{ 0%{box-shadow:0 0 0 0 rgba(124,58,237,.4)} 70%{box-shadow:0 0 0 14px rgba(124,58,237,0)} 100%{box-shadow:0 0 0 0 rgba(124,58,237,0)} }
@keyframes borderGlow{ 0%,100%{border-color:#7C3AED} 50%{border-color:#2563EB} }

.anim-fade-up   { animation: fadeUp .55s cubic-bezier(.16,1,.3,1) both }
.anim-scale-in  { animation: scaleIn .45s cubic-bezier(.16,1,.3,1) both }
.anim-fade-in   { animation: fadeIn .5s ease both }

/* ── Hero banner ── */
.db-hero {
    position:relative; overflow:hidden;
    background:linear-gradient(135deg,#0F172A 0%,#1E3A8A 40%,#5B21B6 100%);
    border-radius:20px; padding:32px 28px; margin-bottom:24px;
    border:1px solid rgba(255,255,255,.08);
}
.db-hero::before {
    content:''; position:absolute; inset:0;
    background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.db-hero-blob {
    position:absolute; border-radius:50%;
    background:radial-gradient(circle,rgba(124,58,237,.35) 0%,transparent 70%);
    pointer-events:none;
}
.db-avatar {
    width:56px;height:56px;border-radius:16px;
    background:linear-gradient(135deg,#7C3AED,#2563EB);
    display:flex;align-items:center;justify-content:center;
    font-size:24px;font-weight:800;color:#fff;
    box-shadow:0 8px 24px rgba(124,58,237,.4);
    flex-shrink:0;
}

/* ── Urgent action banner ── */
.urgent-card {
    background:linear-gradient(135deg,#7C3AED,#5B21B6);
    border-radius:14px; padding:14px 18px;
    display:flex; align-items:center; gap:12px;
    margin-bottom:16px; animation:borderGlow 3s ease infinite;
    border:1px solid #7C3AED; cursor:pointer;
    transition:transform .2s,box-shadow .2s;
}
.urgent-card:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(124,58,237,.3); }
.urgent-badge { animation:ringPulse 2s ease infinite; border-radius:50%; }

/* ── Stats grid ── */
.stat-box {
    background:#fff; border-radius:16px; padding:20px;
    border:1.5px solid #F1F5F9;
    transition:transform .2s, box-shadow .2s, border-color .2s;
    position:relative; overflow:hidden;
}
.stat-box::after {
    content:''; position:absolute; bottom:0;left:0;right:0;
    height:3px; border-radius:0 0 16px 16px;
}
.stat-box:hover { transform:translateY(-3px); box-shadow:0 12px 32px rgba(0,0,0,.08); }
.stat-num {
    font-size:2.2rem; font-weight:900; line-height:1;
    font-family:'Sora',sans-serif;
}
.stat-icon-bg {
    width:40px;height:40px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;
    font-size:18px; margin-bottom:12px;
}

/* ── Progress ring ── */
.ring-wrap { position:relative; width:64px;height:64px;flex-shrink:0; }
.ring-wrap svg { transform:rotate(-90deg); }
.ring-track { fill:none;stroke:#E2E8F0;stroke-width:5; }
.ring-fill  { fill:none;stroke-width:5;stroke-linecap:round;
    stroke-dasharray:175;stroke-dashoffset:175;
    transition:stroke-dashoffset 1.2s cubic-bezier(.16,1,.3,1); }
.ring-label { position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
    font-size:12px;font-weight:800;color:#1E293B; }

/* ── Application card ── */
.app-row {
    padding:14px 16px; border-bottom:1px solid #F8FAFC;
    transition:background .15s; cursor:default;
    display:flex; align-items:center; gap:12px;
}
.app-row:hover { background:#FAFAFA; }
.app-row:last-child { border-bottom:none; }
.app-status-dot { width:8px;height:8px;border-radius:50%;flex-shrink:0; }

/* ── Timeline ── */
.tl-item { display:flex;gap:12px;padding-bottom:16px;position:relative; }
.tl-item:not(:last-child)::after {
    content:'';position:absolute;left:15px;top:32px;bottom:0;
    width:2px;background:linear-gradient(to bottom,#E2E8F0,transparent);
}
.tl-dot {
    width:32px;height:32px;border-radius:10px;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;font-size:14px;
    background:#F1F5F9;
}

/* ── Section cards ── */
.db-card {
    background:#fff; border-radius:16px;
    border:1.5px solid #F1F5F9;
    box-shadow:0 1px 8px rgba(0,0,0,.04);
    overflow:hidden; margin-bottom:20px;
}
.db-card-header {
    padding:14px 18px;
    border-bottom:1px solid #F8FAFC;
    display:flex;align-items:center;justify-content:space-between;
    font-size:13px;font-weight:700;color:#0F172A;
}

/* ── Profile item ── */
.prof-item {
    display:flex;align-items:center;justify-content:space-between;
    padding:8px 0; border-bottom:1px solid #F8FAFC;
}
.prof-item:last-child { border:none; }

/* ── Interview calendar dot ── */
.iv-cal {
    width:48px;height:52px;border-radius:12px;
    background:linear-gradient(135deg,#EFF6FF,#DBEAFE);
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    flex-shrink:0;
}

/* Stagger delays */
.d1{animation-delay:.05s}.d2{animation-delay:.1s}.d3{animation-delay:.15s}
.d4{animation-delay:.2s}.d5{animation-delay:.25s}.d6{animation-delay:.3s}
.d7{animation-delay:.35s}.d8{animation-delay:.4s}
</style>

{{-- ═══ URGENT ACTIONS ═══ --}}
@if($urgentPsikotest || $urgentInterview || $pendingOffering || $pendingContract)
<div class="anim-fade-up d1" style="margin-bottom:20px;">
    @if($urgentPsikotest)
    <a href="{{ route('applicant.psikotest.exam', $urgentPsikotest) }}" style="text-decoration:none;">
    <div class="urgent-card">
        <div class="urgent-badge" style="width:38px;height:38px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">🧠</div>
        <div style="flex:1;">
            <div style="color:#fff;font-weight:800;font-size:14px;">Psikotest Menunggu Dikerjakan!</div>
            <div style="color:rgba(255,255,255,.7);font-size:12px;">{{ $urgentPsikotest->package->title ?? 'Paket Psikotest' }} — batas {{ $urgentPsikotest->expires_at ? \Carbon\Carbon::parse($urgentPsikotest->expires_at)->locale('id')->isoFormat('D MMM, HH:mm') : '-' }} WIB</div>
        </div>
        <div style="background:rgba(255,255,255,.2);color:#fff;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;">Mulai Sekarang →</div>
    </div>
    </a>
    @endif

    @if($urgentInterview)
    @php
        $ivLoc   = $urgentInterview->location ?? '';
        $isOnline = preg_match('/https?:\/\//i', $ivLoc);
    @endphp
    @if($isOnline)
    <a href="{{ $ivLoc }}" target="_blank" rel="noopener noreferrer" style="text-decoration:none;">
    @endif
    <div class="urgent-card" style="background:linear-gradient(135deg,#065F46,#059669);border-color:#059669;">
        <div style="width:38px;height:38px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
            @if(str_contains(strtolower($ivLoc),'teams')) 🔵
            @elseif(str_contains(strtolower($ivLoc),'zoom')) 🟣
            @elseif($isOnline) 🔗
            @else 🎙️
            @endif
        </div>
        <div style="flex:1;min-width:0;">
            <div style="color:#fff;font-weight:800;font-size:14px;">Interview Mendatang</div>
            <div style="color:rgba(255,255,255,.7);font-size:12px;">
                {{ $urgentInterview->application->job->title ?? '-' }} —
                {{ \Carbon\Carbon::parse($urgentInterview->scheduled_at)->locale('id')->isoFormat('dddd, D MMM · HH:mm') }} WIB
            </div>
            @if($isOnline)
            <div style="color:rgba(255,255,255,.5);font-size:11px;margin-top:3px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                {{ Str::limit($ivLoc, 60) }}
            </div>
            @endif
        </div>
        @if($isOnline)
        <div style="background:rgba(255,255,255,.2);color:#fff;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;flex-shrink:0;">
            @if(str_contains(strtolower($ivLoc),'teams')) Buka Teams →
            @elseif(str_contains(strtolower($ivLoc),'zoom')) Buka Zoom →
            @else Buka Link →
            @endif
        </div>
        @else
        <div style="background:rgba(255,255,255,.2);color:#fff;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;flex-shrink:0;">
            {{ $ivLoc ?: 'Cek Detail' }}
        </div>
        @endif
    </div>
    @if($isOnline)
    </a>
    @endif
    @endif

    @if($pendingOffering)
    <a href="{{ route('applicant.applications.show', $pendingOffering) }}" style="text-decoration:none;">
    <div class="urgent-card" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);border-color:#7C3AED;">
        <div style="width:38px;height:38px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">💼</div>
        <div style="flex:1;">
            <div style="color:#fff;font-weight:800;font-size:14px;">Offering Letter Menunggu Konfirmasi!</div>
            <div style="color:rgba(255,255,255,.7);font-size:12px;">{{ $pendingOffering->job->title ?? '-' }} — Segera konfirmasi keputusan Anda</div>
        </div>
        <div style="background:rgba(255,255,255,.2);color:#fff;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;">Lihat Detail →</div>
    </div>
    </a>
    @endif

    @if($pendingContract)
    <a href="{{ route('applicant.applications.show', $pendingContract) }}" style="text-decoration:none;">
    <div class="urgent-card" style="background:linear-gradient(135deg,#7F1D1D,#DC2626);border-color:#DC2626;">
        <div style="width:38px;height:38px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">✍️</div>
        <div style="flex:1;">
            <div style="color:#fff;font-weight:800;font-size:14px;">Kontrak Menunggu Tanda Tangan!</div>
            <div style="color:rgba(255,255,255,.7);font-size:12px;">{{ $pendingContract->job->title ?? '-' }} — Segera tanda tangani kontrak kerja Anda</div>
        </div>
        <div style="background:rgba(255,255,255,.2);color:#fff;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;">Tanda Tangan →</div>
    </div>
    </a>
    @endif
</div>
@endif

{{-- ═══ HERO BANNER ═══ --}}
<div class="db-hero anim-fade-up d2">
    <div class="db-hero-blob" style="width:300px;height:300px;top:-100px;right:-60px;"></div>
    <div class="db-hero-blob" style="width:200px;height:200px;bottom:-80px;left:30%;opacity:.5;background:radial-gradient(circle,rgba(37,99,235,.4),transparent 70%);"></div>

    <div style="position:relative;z-index:1;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <div class="db-avatar">{{ substr($user->name,0,1) }}</div>
        <div style="flex:1;">
            <div style="color:rgba(255,255,255,.6);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1.2px;margin-bottom:3px;">Selamat datang kembali</div>
            <h3 style="color:#fff;font-weight:800;margin:0;font-size:clamp(18px,3vw,24px);">{{ $user->name }} 👋</h3>
            <div style="color:rgba(255,255,255,.6);font-size:13px;margin-top:4px;">
                {{ $user->email }}
                @if($profile?->phone) · {{ $profile->phone }} @endif
            </div>
        </div>

        {{-- Profile ring ── --}}
        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
            <div class="ring-wrap" id="ringWrap">
                <svg width="64" height="64" viewBox="0 0 64 64">
                    <circle class="ring-track" cx="32" cy="32" r="27.5"/>
                    <circle class="ring-fill" id="ringFill" cx="32" cy="32" r="27.5"
                        style="stroke:{{ ($profileCompletion??0)>=80?'#34D399':'#FBBF24' }};
                               --w:{{ ($profileCompletion??0) }}%"/>
                </svg>
                <div class="ring-label">{{ $profileCompletion??0 }}%</div>
            </div>
            <div style="color:rgba(255,255,255,.5);font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.8px;">Profil</div>
        </div>

        {{-- Quick actions --}}
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('applicant.jobs') }}"
               style="padding:9px 18px;background:rgba(255,255,255,.15);color:#fff;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.2);transition:all .2s;display:flex;align-items:center;gap:6px;"
               onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
               <i class="bi bi-search"></i> Cari Lowongan
            </a>
            <a href="{{ route('applicant.profile') }}"
               style="padding:9px 18px;background:#fff;color:#1E3A8A;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;transition:all .2s;display:flex;align-items:center;gap:6px;"
               onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform=''">
               <i class="bi bi-person-fill"></i> Edit Profil
            </a>
        </div>
    </div>
</div>

{{-- ═══ STATS ═══ --}}
<div class="row g-3 mb-4">
@foreach([
    ['Total Lamaran',  'total_applications','📨','#DBEAFE','#1D4ED8','#2563EB'],
    ['Diproses',       'pending',           '⏳','#FEF9C3','#854D0E','#D97706'],
    ['Tahap Interview','interview',         '🎙️','#F5F3FF','#5B21B6','#7C3AED'],
    ['Diterima',       'accepted',          '🎉','#DCFCE7','#14532D','#059669'],
] as $idx => $s)
<div class="col-6 col-lg-3 anim-fade-up d{{ $idx+3 }}">
    <div class="stat-box" style="border-color:{{ $s[3] }};--c:{{ $s[5] }};">
        <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:{{ $s[5] }};border-radius:0 0 16px 16px;"></div>
        <div class="stat-icon-bg" style="background:{{ $s[3] }};font-size:20px;">{{ $s[2] }}</div>
        <div class="stat-num" style="color:{{ $s[5] }};" data-target="{{ $stats[$s[1]]??0 }}">0</div>
        <div style="font-size:12.5px;color:#64748B;margin-top:4px;font-weight:600;">{{ $s[0] }}</div>
    </div>
</div>
@endforeach
</div>

{{-- ═══ MAIN CONTENT ═══ --}}
<div class="row g-4">

{{-- KIRI: Lamaran + Psikotest + MCU ─────────────────────────── --}}
<div class="col-lg-7">

    {{-- Lamaran Saya --}}
    <div class="db-card anim-fade-up d4">
        <div class="db-card-header">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:8px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;font-size:13px;">📋</div>
                Lamaran Saya
            </div>
            <a href="{{ route('applicant.jobs') }}" style="padding:5px 14px;background:linear-gradient(135deg,#2563EB,#7C3AED);color:#fff;border-radius:20px;font-size:11.5px;font-weight:700;text-decoration:none;">
                + Lamar Baru
            </a>
        </div>
        @forelse($applications ?? [] as $i => $app)
        @php $sm = $statusMap[$app->status] ?? [$app->status,'#F1F5F9','#475569','•']; @endphp
        <div class="app-row" style="animation:fadeUp .4s cubic-bezier(.16,1,.3,1) {{ $i*0.06 }}s both;">
            <div style="width:38px;height:38px;border-radius:10px;background:{{ $sm[1] }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">{{ $sm[3] }}</div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13.5px;font-weight:700;color:#0F172A;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $app->job->title ?? '-' }}</div>
                <div style="font-size:11.5px;color:#94A3B8;">{{ $app->job->department->name ?? '-' }} · {{ $app->created_at->format('d M Y') }}</div>
            </div>
            <span style="background:{{ $sm[1] }};color:{{ $sm[2] }};font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;white-space:nowrap;flex-shrink:0;">{{ $sm[0] }}</span>
        </div>
        @empty
        <div style="padding:48px;text-align:center;">
            <div style="font-size:48px;margin-bottom:12px;animation:float 3s ease infinite;">💼</div>
            <div style="font-size:14px;font-weight:600;color:#374151;">Belum ada lamaran</div>
            <div style="font-size:12.5px;color:#94A3B8;margin-top:4px;">Mulai lamar lowongan impian Anda</div>
            <a href="{{ route('applicant.jobs') }}" style="display:inline-block;margin-top:14px;padding:9px 22px;background:linear-gradient(135deg,#2563EB,#7C3AED);color:#fff;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;">Cari Lowongan</a>
        </div>
        @endforelse
    </div>

    {{-- Psikotest aktif --}}
    @if(isset($psikotestSessions) && $psikotestSessions->count() > 0)
    @foreach($psikotestSessions as $i => $sesi)
    <div class="db-card anim-fade-up d5" style="border:2px solid {{ $sesi->status==='pending'?'#7C3AED':'#E2E8F0' }};">
        <div style="background:linear-gradient(135deg,#4C1D95,#7C3AED);padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
            <div class="d-flex align-items-center gap-2">
                <span style="font-size:22px;">🧠</span>
                <div>
                    <div style="color:#fff;font-size:14px;font-weight:700;">Psikotest CBT</div>
                    <div style="color:rgba(255,255,255,.7);font-size:11px;">{{ $sesi->application->job->title ?? '-' }}</div>
                </div>
            </div>
            @php
                // Status badge: kalau sudah completed & sudah di-release oleh HRD, tampilkan hasil pass/fail
                if ($sesi->status === 'completed' && $sesi->result_released_at) {
                    $pc = $sesi->result === 'pass'
                        ? ['#D1FAE5','#065F46','✅ Lulus']
                        : ['#FEE2E2','#991B1B','❌ Tidak Lulus'];
                } else {
                    $ps = ['pending'=>['#FEF3C7','#92400E','⏳ Menunggu'],'in_progress'=>['#DBEAFE','#1D4ED8','🔄 Dikerjakan'],'completed'=>['#E0E7FF','#3730A3','📥 Selesai — menunggu hasil']];
                    $pc = $ps[$sesi->status] ?? ['#F1F5F9','#475569','—'];
                }
            @endphp
            <span style="background:{{ $pc[0] }};color:{{ $pc[1] }};font-size:11px;font-weight:700;padding:5px 12px;border-radius:20px;">{{ $pc[2] }}</span>
        </div>
        <div style="padding:14px 18px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <div>
                <div style="font-size:12px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.7px;">Paket</div>
                <div style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $sesi->package->title ?? '-' }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.7px;">Batas Waktu</div>
                <div style="font-size:13px;font-weight:600;color:#DC2626;">{{ $sesi->expires_at ? \Carbon\Carbon::parse($sesi->expires_at)->locale('id')->isoFormat('D MMM Y · HH:mm') : '-' }} WIB</div>
            </div>
            {{-- Skor hanya tampil setelah HRD release hasilnya --}}
            @if($sesi->score !== null && $sesi->result_released_at)
            <div>
                <div style="font-size:12px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.7px;">Skor</div>
                <div style="font-size:20px;font-weight:900;color:{{ $sesi->result === 'pass' ? '#059669' : '#DC2626' }};font-family:'Sora',sans-serif;">{{ $sesi->score }}</div>
            </div>
            @endif
            @if($sesi->status === 'pending' || $sesi->status === 'in_progress')
            <a href="{{ route('applicant.psikotest.exam', $sesi) }}"
               style="margin-left:auto;padding:10px 20px;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px;transition:all .2s;box-shadow:0 4px 14px rgba(124,58,237,.35);"
               onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform=''">
               <i class="bi bi-pencil-square"></i>
               {{ $sesi->status === 'pending' ? 'Mulai Sekarang' : 'Lanjutkan' }}
            </a>
            @endif
        </div>
    </div>
    @endforeach
    @endif

    {{-- MCU --}}
    @if(isset($mcuSchedules) && $mcuSchedules->count() > 0)
    @foreach($mcuSchedules as $mcu)
    <div class="db-card anim-fade-up d6" style="border:2px solid #99F6E4;">
        <div style="background:linear-gradient(135deg,#134E4A,#0F766E);padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
            <div class="d-flex align-items-center gap-2">
                <span style="font-size:22px;">🏥</span>
                <div>
                    <div style="color:#fff;font-size:14px;font-weight:700;">Medical Check Up</div>
                    <div style="color:rgba(255,255,255,.7);font-size:11px;">{{ $mcu->application->job->title ?? '-' }}</div>
                </div>
            </div>
            @php $sc=['scheduled'=>['#FEF3C7','#92400E','⏳ Terjadwal'],'in_progress'=>['#DBEAFE','#1D4ED8','🔄 Proses'],'completed'=>['#D1FAE5','#065F46','✅ Selesai']]; $c=$sc[$mcu->status]??['#F1F5F9','#475569','—']; @endphp
            <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:700;padding:5px 12px;border-radius:20px;">{{ $c[2] }}</span>
        </div>
        <div style="padding:14px 18px;display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <div>
                <div style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.7px;margin-bottom:3px;">Tanggal</div>
                <div style="font-size:13px;font-weight:700;color:#0F172A;">{{ \Carbon\Carbon::parse($mcu->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.7px;margin-bottom:3px;">Klinik</div>
                <div style="font-size:13px;font-weight:600;color:#0F172A;">{{ $mcu->clinic_name ?? '-' }}</div>
                @if($mcu->clinic_address)<div style="font-size:11.5px;color:#64748B;">{{ $mcu->clinic_address }}</div>@endif
            </div>
            @if($mcu->status==='completed' && $mcu->result!=='pending')
            @php $rc=['fit'=>['#D1FAE5','#065F46','✅ Fit / Sehat'],'fit_with_notes'=>['#FEF3C7','#92400E','⚠️ Fit dengan Catatan'],'unfit'=>['#FEE2E2','#991B1B','❌ Tidak Fit']]; $r=$rc[$mcu->result]??['#F1F5F9','#64748B','—']; @endphp
            <div style="grid-column:1/-1;padding:10px 12px;background:{{ $r[0] }};border-radius:10px;">
                <span style="font-size:13px;font-weight:700;color:{{ $r[1] }};">Hasil: {{ $r[2] }}</span>
                @if($mcu->result_notes)<span style="font-size:12px;color:{{ $r[1] }};"> — {{ $mcu->result_notes }}</span>@endif
            </div>
            @endif
        </div>
        @if($mcu->candidate_notes)
        <div style="margin:0 18px 14px;padding:10px;background:#FFFBEB;border-radius:10px;border:1px solid #FDE68A;font-size:12px;color:#92400E;">
            <i class="bi bi-info-circle me-1"></i>{{ $mcu->candidate_notes }}
        </div>
        @endif
        <div style="background:#F0FDFA;border-top:1px solid #99F6E4;padding:12px 18px;">
            <a href="{{ route('applicant.mcu.download', $mcu) }}"
               style="display:flex;align-items:center;justify-content:center;gap:8px;padding:10px;background:linear-gradient(135deg,#0F766E,#0891B2);color:#fff;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;"
               onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform=''">
               <i class="bi bi-file-earmark-arrow-down" style="font-size:15px;"></i>
               Download Surat Pengantar MCU
            </a>
        </div>
    </div>
    @endforeach
    @endif

</div>

{{-- KANAN: Profil + Interview + Timeline ─────────────────────── --}}
<div class="col-lg-5">

    {{-- Profile Completion --}}
    <div class="db-card anim-fade-up d3">
        <div class="db-card-header">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:8px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;">👤</div>
                Kelengkapan Profil
            </div>
            <span style="font-size:16px;font-weight:900;color:{{ ($profileCompletion??0)>=80?'#059669':'#D97706' }};font-family:'Sora',sans-serif;">{{ $profileCompletion??0 }}%</span>
        </div>
        <div style="padding:14px 18px;">
            {{-- Progress bar aniamted --}}
            <div style="height:10px;border-radius:20px;background:#F1F5F9;overflow:hidden;margin-bottom:16px;">
                <div id="profBar" style="height:100%;border-radius:20px;width:0;
                    background:linear-gradient(90deg,{{ ($profileCompletion??0)>=80?'#059669':'#D97706' }},{{ ($profileCompletion??0)>=80?'#34D399':'#FBBF24' }});
                    transition:width 1.2s cubic-bezier(.16,1,.3,1);"></div>
            </div>
            @php
            $profItems = [
                ['Data KTP',     (bool)$user->nik,                                        'bi-card-heading'],
                ['Foto Profil',  (bool)($profile->photo ?? false),                        'bi-camera'],
                ['Data Pribadi', (bool)($profile->phone ?? false),                        'bi-person'],
                ['Pendidikan',   $user->education->count() > 0,                           'bi-mortarboard'],
                ['Pengalaman',   $user->experiences->count() > 0,                         'bi-building'],
                ['Skill',        $user->skills->count() > 0,                              'bi-tools'],
                ['Upload CV',    $user->documents->where('document_type','cv')->count()>0,'bi-file-earmark-pdf'],
            ];
            @endphp
            @foreach($profItems as $idx => $item)
            <div class="prof-item" style="animation:fadeUp .3s {{ $idx*0.05 }}s both;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi {{ $item[2] }}" style="color:{{ $item[1]?'#059669':'#CBD5E1' }};font-size:14px;"></i>
                    <span style="font-size:13px;color:#374151;">{{ $item[0] }}</span>
                </div>
                <div style="width:22px;height:22px;border-radius:50%;background:{{ $item[1]?'#D1FAE5':'#F1F5F9' }};display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-{{ $item[1]?'check':'x' }}" style="color:{{ $item[1]?'#059669':'#CBD5E1' }};font-size:11px;font-weight:900;"></i>
                </div>
            </div>
            @endforeach
            <a href="{{ route('applicant.profile') }}"
               style="display:block;margin-top:14px;padding:10px;background:linear-gradient(135deg,#1E3A8A,#2563EB);color:#fff;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;text-align:center;transition:all .2s;"
               onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform=''">
               Lengkapi Profil →
            </a>
        </div>
    </div>

    {{-- Interview Mendatang --}}
    <div class="db-card anim-fade-up d5">
        <div class="db-card-header">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:8px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;">🎙️</div>
                Interview Mendatang
            </div>
            @if(isset($upcomingInterviews) && $upcomingInterviews->count()>0)
            <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:3px 8px;border-radius:20px;">{{ $upcomingInterviews->count() }}</span>
            @endif
        </div>
        <div style="padding:14px 18px;">
            @forelse($upcomingInterviews ?? [] as $i => $iv)
            @php
                $loc2     = $iv->location ?? '';
                $isOnline2 = (bool)preg_match('/https?:\/\//i', $loc2);
                $isTeams2  = str_contains(strtolower($loc2),'teams');
                $isZoom2   = str_contains(strtolower($loc2),'zoom');
            @endphp
            <div class="tl-item" style="animation:fadeUp .35s {{ $i*0.08 }}s both;">
                <div class="iv-cal">
                    <div style="font-size:10px;font-weight:700;color:#2563EB;text-transform:uppercase;">{{ \Carbon\Carbon::parse($iv->scheduled_at)->format('M') }}</div>
                    <div style="font-size:20px;font-weight:900;color:#0F172A;line-height:1;">{{ \Carbon\Carbon::parse($iv->scheduled_at)->format('d') }}</div>
                </div>
                <div style="flex:1;">
                    <div style="font-size:13.5px;font-weight:700;color:#0F172A;">{{ $iv->application->job->title ?? '-' }}</div>
                    <div style="font-size:12px;color:#64748B;margin-top:2px;">
                        {{ \Carbon\Carbon::parse($iv->scheduled_at)->format('H:i') }} WIB
                    </div>
                    <span style="background:#EDE9FE;color:#6D28D9;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:20px;margin-top:4px;display:inline-block;">
                        {{ str_replace(['_','-'],' ',ucwords($iv->interview_type,'_-')) }}
                    </span>
                    @if($isOnline2)
                    <div style="margin-top:6px;">
                        <a href="{{ $loc2 }}" target="_blank"
                           style="display:inline-flex;align-items:center;gap:5px;padding:5px 12px;
                                  background:{{ $isTeams2?'#2463EB':($isZoom2?'#2D8CFF':'#2563EB') }};
                                  color:#fff;border-radius:20px;font-size:11px;font-weight:700;text-decoration:none;transition:opacity .2s;"
                           onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                            {{ $isTeams2?'🔵 Buka MS Teams':($isZoom2?'🟣 Buka Zoom':'🔗 Buka Link') }}
                        </a>
                    </div>
                    @elseif($loc2)
                    <div style="font-size:11.5px;color:#64748B;margin-top:4px;">📍 {{ Str::limit($loc2,30) }}</div>
                    @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:24px 0;">
                <div style="font-size:32px;margin-bottom:8px;opacity:.4;">📅</div>
                <div style="font-size:13px;color:#94A3B8;">Tidak ada interview mendatang</div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Info Kontak HRD --}}
    <div class="db-card anim-fade-up d7" style="background:linear-gradient(135deg,#F8FAFC,#EFF6FF);">
        <div style="padding:16px 18px;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#2563EB,#7C3AED);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">💡</div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#1E293B;">Tips Melamar</div>
                <div style="font-size:12px;color:#64748B;margin-top:2px;">Lengkapi profil 100% untuk meningkatkan peluang diterima hingga <strong>3x lipat</strong></div>
            </div>
        </div>
    </div>

</div>
</div>

@push('scripts')
<script>
// ── Animated counter ──
document.querySelectorAll('[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target) || 0;
    if (target === 0) { el.textContent = '0'; return; }
    let start = 0;
    const step = Math.ceil(target / 30);
    const timer = setInterval(() => {
        start = Math.min(start + step, target);
        el.textContent = start;
        if (start >= target) clearInterval(timer);
    }, 35);
});

// ── Profile ring animation ──
document.addEventListener('DOMContentLoaded', () => {
    const pct = {{ $profileCompletion ?? 0 }};
    const circ = 2 * Math.PI * 27.5;
    const offset = circ - (pct / 100) * circ;
    setTimeout(() => {
        const ring = document.getElementById('ringFill');
        if (ring) ring.style.strokeDashoffset = offset;
        const bar  = document.getElementById('profBar');
        if (bar)  bar.style.width = pct + '%';
    }, 300);
});
</script>
@endpush
@endsection