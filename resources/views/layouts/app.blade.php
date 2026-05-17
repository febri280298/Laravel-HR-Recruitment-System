<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $brandText }}</title>

    {{-- ═══ PWA — hanya aktif di halaman applicant ═══
         Path /applicant/* atau user role applicant → register service worker
         + manifest. HRD/admin tidak butuh PWA. --}}
    @php
        $isApplicantPage = request()->is('applicant/*')
            || (auth()->check() && (auth()->user()->role->slug ?? '') === 'applicant');
    @endphp
    @if($isApplicantPage)
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#1E3A5F">
        {{-- Modern standard (Chrome/Edge) + iOS legacy fallback --}}
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Bonecom Career">
        <link rel="apple-touch-icon" href="{{ asset('icons/icon.svg') }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('icons/icon.svg') }}">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap5.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        // Branding settings — read sekali di top, fallback ke default kalau kosong
        try {
            $brand = \App\Models\SystemSetting::whereIn('key', [
                'branding_logo','branding_brand_text','branding_show_text',
                'branding_primary_color','branding_accent_color',
                'branding_topnav_bg','branding_topnav_text',
            ])->pluck('value','key')->toArray();
        } catch (\Throwable $e) {
            $brand = []; // fallback kalau DB belum ready (saat install/migrate)
        }
        $brandLogo    = $brand['branding_logo']           ?? null;
        $brandText    = $brand['branding_brand_text']     ?? 'RecruitSys';
        $brandShow    = ($brand['branding_show_text']     ?? '1') === '1';
        $brandPrimary = $brand['branding_primary_color']  ?? '#2563EB';
        $brandAccent  = $brand['branding_accent_color']   ?? '#8B5CF6';
        $brandBg      = $brand['branding_topnav_bg']      ?? '#FFFFFF';
        $brandTextCol = $brand['branding_topnav_text']    ?? '#0F172A';
    @endphp
    <style>
        :root {
            --primary: {{ $brandPrimary }};
            --primary-dark: color-mix(in srgb, {{ $brandPrimary }} 85%, black);
            --brand-accent: {{ $brandAccent }};
            --topnav-bg: {{ $brandBg }};
            --topnav-text: {{ $brandTextCol }};
            --sidebar-width:260px; --sidebar-bg:#0F172A; --topbar-height:64px;
        }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#F1F5F9; color:#1E293B; min-height:100vh; }

        /* ══ SHARED CARD / TABLE STYLES ══ */
        .card { border:1px solid #E2E8F0; border-radius:12px; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.05); }
        .card-header { background:transparent; border-bottom:1px solid #F1F5F9; padding:16px 20px; font-weight:600; font-size:14px; }
        .stat-card { background:#fff; border:1px solid #E2E8F0; border-radius:14px; padding:20px; transition:transform .2s,box-shadow .2s; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,.08); }
        .stat-card .icon-box { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:12px; }
        .stat-card .value { font-family:'Sora',sans-serif; font-size:28px; font-weight:700; line-height:1; margin-bottom:4px; }
        .stat-card .label { font-size:12px; color:#64748B; font-weight:500; }
        .table thead th { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:#64748B; background:#F8FAFC; border-bottom:1px solid #E2E8F0; padding:12px 16px; }
        .table tbody td { padding:12px 16px; font-size:13.5px; border-bottom:1px solid #F1F5F9; vertical-align:middle; }

        /* DataTables padding — HARUS di <head> agar override BS5 CDN */
        div.dt-container.dt-bootstrap5,
        .dataTables_wrapper { padding: 16px 20px 14px !important; }
        div.dt-container.dt-bootstrap5 .dt-length select,
        div.dt-container.dt-bootstrap5 .dt-search input { padding:7px 12px !important;border:1.5px solid #E2E8F0 !important;border-radius:8px !important;font-size:12.5px !important; }
        div.dt-container.dt-bootstrap5 .dt-info { font-size:12px;color:#94A3B8; }
        div.dt-container.dt-bootstrap5 .dt-paging .page-link { padding:6px 12px !important;border-radius:8px !important;font-size:12.5px !important;font-weight:600 !important; }
        div.dt-container.dt-bootstrap5 .page-item.active .page-link { background:#2563EB !important;color:#fff !important;border-color:#2563EB !important; }
        div.dt-container.dt-bootstrap5 .page-item.disabled .page-link { color:#CBD5E1 !important; }
        .table tbody tr:last-child td { border-bottom:none; }
        .table tbody tr:hover { background:#F8FAFC; }
        .notif-dot { position:absolute; top:4px; right:4px; width:8px; height:8px; background:#EF4444; border-radius:50%; border:2px solid #fff; }
        .avatar { width:36px; height:36px; border-radius:50%; background:#DBEAFE; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; color:var(--primary); flex-shrink:0; }
        .form-control,.form-select { border:1.5px solid #E2E8F0; border-radius:8px; font-size:14px; padding:9px 14px; }
        .form-control:focus,.form-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
        .form-label { font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
        .btn { border-radius:8px; font-weight:500; font-size:13.5px; }
        .btn-primary { background:var(--primary); border-color:var(--primary); }
        .btn-primary:hover { background:var(--primary-dark); border-color:var(--primary-dark); }
        .alert { border-radius:10px; border:none; font-size:14px; }
        .score-bar { height:8px; border-radius:4px; background:#E2E8F0; overflow:hidden; }
        .score-fill { height:100%; border-radius:4px; background:linear-gradient(90deg,var(--primary),#8B5CF6); transition:width .5s ease; }
        .rank-badge { width:32px; height:32px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; }
        .rank-1 { background:#FEF3C7; color:#92400E; border:2px solid #F59E0B; }
        .rank-2 { background:#F1F5F9; color:#475569; border:2px solid #94A3B8; }
        .rank-3 { background:#FEF2F2; color:#991B1B; border:2px solid #EF4444; }
        .rank-n { background:#EFF6FF; color:#1D4ED8; border:2px solid #BFDBFE; }

        /* ══ ADMIN SIDEBAR LAYOUT (unchanged) ══ */
        .sidebar { position:fixed; top:0; left:0; height:100vh; width:var(--sidebar-width); background:var(--sidebar-bg); z-index:1000; overflow-y:auto; display:flex; flex-direction:column; transition:transform .3s; }
        .sidebar-brand { padding:20px 20px 16px; border-bottom:1px solid rgba(255,255,255,.08); }
        .brand-name { font-family:'Sora',sans-serif; font-size:18px; font-weight:700; color:#fff; }
        .brand-sub { font-size:11px; color:#64748B; }
        .sidebar-section { padding:16px 12px 8px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; color:#475569; }
        .sidebar-nav { padding:0 8px; }
        .sidebar-nav a { display:flex; align-items:center; gap:10px; padding:9px 12px; border-radius:8px; text-decoration:none; color:#94A3B8; font-size:13.5px; font-weight:500; transition:all .15s; margin-bottom:2px; }
        .sidebar-nav a:hover { background:rgba(255,255,255,.06); color:#E2E8F0; }
        .sidebar-nav a.active { background:var(--primary); color:#fff; }
        .sidebar-nav a i { font-size:16px; width:20px; text-align:center; }
        .main-wrapper { margin-left:var(--sidebar-width); min-height:100vh; display:flex; flex-direction:column; }
        .topbar { position:sticky; top:0; z-index:999; height:var(--topbar-height); background:#fff; border-bottom:1px solid #E2E8F0; display:flex; align-items:center; padding:0 24px; gap:16px; }
        .topbar-title { font-family:'Sora',sans-serif; font-size:17px; font-weight:700; color:#0F172A; }
        .topbar-right { margin-left:auto; display:flex; align-items:center; gap:12px; }
        .page-content { padding:24px; flex:1; }
        @media(max-width:768px) { .sidebar { transform:translateX(-100%); } .sidebar.open { transform:translateX(0); } .main-wrapper { margin-left:0; } }

        /* ══ TOPBAR-ONLY LAYOUT (Pelamar & HRD) ══ */
        .topnav-layout { min-height:100vh; display:flex; flex-direction:column; }
        .topnav-bar {
            position:sticky; top:0; z-index:1000;
            height:60px;
            background:#fff;
            border-bottom:1px solid #E5E7EB;
            display:flex; align-items:center;
            padding:0 20px; gap:0;
            box-shadow:0 1px 8px rgba(0,0,0,.05);
        }
        .topnav-brand {
            font-family:'Sora',sans-serif; font-weight:800; font-size:17px; color:#0F172A;
            text-decoration:none; margin-right:8px; flex-shrink:0;
        }
        .topnav-brand span { color:var(--primary); }
        .topnav-sep { width:1px; height:28px; background:#E5E7EB; margin:0 16px; flex-shrink:0; }
        .topnav-links { display:flex; align-items:center; gap:2px; flex:1; overflow-x:auto; }
        .topnav-links::-webkit-scrollbar { display:none; }
        .topnav-link {
            display:inline-flex; align-items:center; gap:7px;
            padding:7px 14px; border-radius:8px;
            text-decoration:none; font-size:13.5px; font-weight:500; color:#64748B;
            transition:all .15s; white-space:nowrap;
        }
        .topnav-link i { font-size:15px; }
        .topnav-link:hover { background:#F1F5F9; color:#0F172A; }
        .topnav-link.active { background:#EFF6FF; color:var(--primary); font-weight:600; }
        /* HRD group badge */
        .topnav-group {
            display:inline-flex; align-items:center; gap:2px;
            padding:5px 6px; border-radius:10px;
            margin:0 4px;
        }
        .topnav-group-label {
            font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1px;
            color:#94A3B8; padding:0 6px 0 2px; white-space:nowrap;
        }
        .topnav-right { margin-left:auto; display:flex; align-items:center; gap:10px; flex-shrink:0; padding-left:16px; }
        .topnav-content { padding:24px; flex:1; }
        .topnav-page-title {
            font-family:'Sora',sans-serif; font-size:20px; font-weight:700; color:#0F172A;
            margin-bottom:20px;
        }
        /* Role badge chip */
        .role-chip {
            font-size:10.5px; font-weight:700; padding:3px 10px; border-radius:20px;
            text-transform:uppercase; letter-spacing:.5px;
        }
        .role-chip.pelamar { background:#D1FAE5; color:#065F46; }
        .role-chip.hrd     { background:#DBEAFE; color:#1D4ED8; }

        /* ══ RECRUITMENT DROPDOWN MEGA MENU ══ */
        .topnav-dropdown-wrap { position:relative; }
        .topnav-dropdown-btn { border:none; background:none; cursor:pointer; font-family:inherit; }
        .topnav-chevron {}

        .topnav-mega {
            position:fixed; top:61px; left:auto;
            width:700px;
            background:#fff;
            border:1px solid #E5E7EB;
            border-radius:18px;
            box-shadow:0 20px 60px rgba(0,0,0,.14), 0 4px 16px rgba(0,0,0,.07);
            opacity:0; pointer-events:none;
            transform:translateY(-8px);
            transition:opacity .22s ease, transform .22s cubic-bezier(.16,1,.3,1);
            z-index:9999;
            overflow:visible;
        }
        .topnav-mega.open {
            opacity:1; pointer-events:auto;
            transform:translateY(0);
        }
        .topnav-mega::before {
            content:'';
            position:absolute; top:-7px; left:50px;
            width:13px; height:13px;
            background:#fff;
            border-left:1px solid #E5E7EB;
            border-top:1px solid #E5E7EB;
            transform:rotate(45deg);
            z-index:1;
        }

        .topnav-mega-inner { padding:8px; }

        .topnav-mega-header {
            padding:12px 14px 10px;
            border-bottom:1px solid #F1F5F9;
            margin-bottom:6px;
        }

        .topnav-mega-steps { display:flex; flex-direction:column; gap:2px; }

        .mega-step-line {
            position:absolute; left:27px; top:52px;
            width:2px; height:calc(100% - 20px);
            background:linear-gradient(to bottom,#E5E7EB,#F1F5F9);
            z-index:0;
        }

        .topnav-mega-step {
            position:relative;
            display:flex; align-items:center; gap:12px;
            padding:10px 12px;
            border-radius:12px;
            text-decoration:none;
            transition:all .15s;
            overflow:visible;
        }
        .topnav-mega-step:hover {
            background:#F8FAFC;
        }
        .topnav-mega-step:hover .mega-step-arrow { opacity:1; transform:translateX(0); }
        .mega-step-active { background:#F8FAFC; }
        .mega-step-active .mega-step-label { font-weight:700; }

        .mega-step-icon {
            width:38px; height:38px; border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            font-size:16px; flex-shrink:0; position:relative; z-index:1;
            transition:transform .2s;
        }
        .topnav-mega-step:hover .mega-step-icon { transform:scale(1.1); }

        .mega-step-text { flex:1; min-width:0; }
        .mega-step-num { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; margin-bottom:1px; }
        .mega-step-label { font-size:13.5px; font-weight:600; color:#111827; line-height:1.2; }
        .mega-step-desc { font-size:11.5px; color:#94A3B8; margin-top:1px; }

        .mega-step-arrow {
            font-size:12px; opacity:0;
            transform:translateX(-6px);
            transition:all .2s;
            flex-shrink:0;
        }

        @media(max-width:900px){ .topnav-dropdown-wrap { display:none; } }
        .topnav-mobile-btn { display:none; background:none; border:none; font-size:20px; color:#64748B; cursor:pointer; padding:6px; }
        .topnav-mobile-menu {
            display:none; flex-direction:column; gap:2px;
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:12px 16px;
        }
        .topnav-mobile-menu.open { display:flex; }
        .topnav-mobile-link {
            display:flex; align-items:center; gap:10px;
            padding:10px 12px; border-radius:10px;
            text-decoration:none; font-size:14px; font-weight:500; color:#374151;
            transition:background .15s;
        }
        .topnav-mobile-link:hover { background:#F1F5F9; }
        .topnav-mobile-link.active { background:#EFF6FF; color:var(--primary); font-weight:600; }
        .topnav-mobile-link i { font-size:18px; width:22px; text-align:center; }
        .topnav-mobile-sep { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1.2px; color:#CBD5E1; padding:12px 12px 4px; }
        @media(max-width:900px) { .topnav-links,.topnav-sep { display:none; } .topnav-mobile-btn { display:block; } }

        /* Badge pending pulse animation untuk Proses Rekrutmen */
        @keyframes pulseBadge {
            0%,100% { box-shadow: 0 0 0 2px rgba(239,68,68,.15); }
            50%     { box-shadow: 0 0 0 5px rgba(239,68,68,.25); }
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
{{-- ══════════════════════════════════════
     ADMIN → SIDEBAR LAYOUT
══════════════════════════════════════ --}}
@if(auth()->user()->isAdmin())

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-people-fill text-white" style="font-size:16px;"></i></div>
            <div><div class="brand-name">{{ $brandText }}</div><div class="brand-sub">{{ $brandSubtitle }}</div></div>
        </div>
    </div>
    @include('layouts.sidebar-admin')
    <div class="mt-auto p-3" style="border-top:1px solid rgba(255,255,255,.08);">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar">{{ substr(auth()->user()->name,0,1) }}</div>
            <div style="flex:1;min-width:0;"><div class="text-white" style="font-size:12px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div><div style="font-size:11px;color:#64748B;">Super Admin</div></div>
            <form action="{{ route('auth.logout') }}" method="POST" class="mb-0">@csrf<button type="submit" class="btn btn-sm p-1" style="color:#64748B;background:none;border:none;"><i class="bi bi-box-arrow-right"></i></button></form>
        </div>
    </div>
</aside>

<div class="main-wrapper">
    <div class="topbar">
        <button class="btn btn-sm d-md-none" id="sidebarToggle" style="background:none;border:none;font-size:20px;"><i class="bi bi-list"></i></button>
        <div class="topbar-title d-none d-md-block">@yield('page-title','Dashboard')</div>
        <div class="topbar-right">
            @include('layouts.topbar-notif')
        </div>
    </div>
    <div class="px-4 pt-3">@include('layouts.flash-alerts')</div>
    <div class="page-content">@yield('content')</div>
</div>

@else
{{-- ══════════════════════════════════════
     PELAMAR & HRD → TOPNAV LAYOUT
══════════════════════════════════════ --}}
@php $isHrd = auth()->user()->isHrd(); @endphp

<div class="topnav-layout">

    {{-- ── Top Navigation Bar ── --}}
    <nav class="topnav-bar">
        {{-- Brand: logo (kalau ada) + text (kalau di-enable) --}}
        <a href="{{ route('dashboard') }}" class="topnav-brand">
            @if($brandLogo)
                <img src="{{ asset('storage/'.$brandLogo) }}" alt="{{ $brandText }}"
                     width="140" height="32"
                     style="height:32px;width:auto;max-width:140px;object-fit:contain;flex-shrink:0;display:block;"
                     onerror="this.style.display='none'">
            @endif
            @if($brandShow)
                <span class="topnav-brand-text">{{ $brandText }}</span>
            @endif
        </a>

        {{-- Hamburger (mobile) --}}
        <button class="topnav-mobile-btn ms-auto d-block d-lg-none" onclick="toggleMobileMenu()">
            <i class="bi bi-list" id="hamburger-icon"></i>
        </button>

        {{-- Sep --}}
        <div class="topnav-sep"></div>

        {{-- Desktop nav links --}}
        <div class="topnav-links">
            @if($isHrd)
                {{-- HRD nav --}}
                <a href="{{ route('hrd.dashboard') }}" class="topnav-link {{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('hrd.jobs') }}" class="topnav-link {{ request()->routeIs('hrd.jobs*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase-fill"></i> Lowongan
                </a>
                {{-- Divider --}}
                <div style="width:1px;height:20px;background:#E5E7EB;margin:0 6px;"></div>

                {{-- Dropdown: Proses Rekrutmen --}}
                @php
                $recruitActive = request()->routeIs('hrd.screening*','hrd.interview*','hrd.mcu*','hrd.psikotest*','hrd.ranking*');
                $waActive      = request()->routeIs('hrd.wa*');
                $stageCount    = \App\Services\RecruitStageCounter::counts();
                @endphp
                <div class="topnav-dropdown-wrap" id="recruitDropdown">
                    <button class="topnav-link topnav-dropdown-btn {{ $recruitActive ? 'active' : '' }}"
                        onclick="toggleRecruitMenu(event)">
                        <i class="bi bi-diagram-3-fill"></i>
                        Proses Rekrutmen
                        @if($stageCount['total'] > 0)
                            <span title="{{ $stageCount['total'] }} kandidat menunggu diproses"
                                  style="background:#EF4444;color:#fff;font-size:9.5px;font-weight:800;padding:1px 7px;border-radius:20px;margin-left:2px;min-width:18px;display:inline-flex;align-items:center;justify-content:center;line-height:1.4;box-shadow:0 0 0 2px rgba(239,68,68,.15);animation:pulseBadge 2s ease-in-out infinite;">
                                {{ $stageCount['total'] > 99 ? '99+' : $stageCount['total'] }}
                            </span>
                        @endif
                        <i class="bi bi-chevron-down topnav-chevron" id="recruitChevron" style="font-size:10px;margin-left:2px;transition:transform .25s;"></i>
                    </button>

                    <div class="topnav-mega" id="recruitMenu" style="width:700px;left:0;transform:translateX(0) translateY(-8px);">
                        <div class="topnav-mega-inner" style="padding:12px;">

                            {{-- 2-column layout --}}
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">

                                {{-- ── NON-STAFF COLUMN ── --}}
                                <div>
                                    <div style="display:flex;align-items:center;gap:8px;padding:8px 10px 10px;border-bottom:2px solid #EFF6FF;margin-bottom:6px;">
                                        <span style="background:#DBEAFE;color:#2563EB;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.5px;">👤 Non-Staff</span>
                                        <span style="font-size:11px;color:#94A3B8;flex:1;">User, Operator, dll</span>
                                        @if($stageCount['total_nonstaff'] > 0)
                                            <span title="Total kandidat non-staff dalam proses"
                                                  style="background:#FEE2E2;color:#991B1B;font-size:10px;font-weight:800;padding:2px 8px;border-radius:20px;">
                                                {{ $stageCount['total_nonstaff'] }} pending
                                            </span>
                                        @endif
                                    </div>
                                    @php $nonStaffSteps = [
                                        ['hrd.nonstaff.doc-screening',  'bi-file-earmark-text-fill', '#DBEAFE','#2563EB', 'Screening Data',     'Verifikasi data, dokumen & CV',    false],
                                        ['hrd.nonstaff.psikotest',      'bi-journal-check',          '#FEF3C7','#D97706', 'Psikotes CBT',       'Tes psikologi (tidak wajib)',      true],
                                        ['hrd.nonstaff.interview-user', 'bi-people-fill',            '#D1FAE5','#059669', 'Interview User',     'Wawancara dengan calon atasan',    false],
                                        ['hrd.nonstaff.interview',      'bi-camera-video-fill',      '#CFFAFE','#0891B2', 'Interview HR',       'Wawancara final dengan HR',        false],
                                        ['hrd.nonstaff.medical',        'bi-heart-pulse-fill',       '#FEE2E2','#DC2626', 'Medical Check Up',   'Pemeriksaan kesehatan',            false],
                                        ['hrd.nonstaff.contract',       'bi-file-earmark-check-fill','#F1F5F9','#0F172A', 'Pemanggilan Kontrak','Offering & penandatanganan',       false],
                                    ]; @endphp
                                    @foreach($nonStaffSteps as $i => [$route, $icon, $bg, $color, $label, $desc, $optional])
                                    @php $stagePending = $stageCount[$route] ?? 0; @endphp
                                    <a href="{{ route($route) }}" class="topnav-mega-step {{ request()->routeIs($route.'*') ? 'mega-step-active' : '' }}" style="padding:8px 10px;position:relative;">
                                        @if($i < count($nonStaffSteps)-1)<div class="mega-step-line" style="left:23px;top:46px;"></div>@endif
                                        <div class="mega-step-icon" style="background:{{ $bg }};color:{{ $color }};width:32px;height:32px;font-size:13px;border-radius:9px;flex-shrink:0;position:relative;z-index:1;">
                                            <i class="bi {{ $icon }}"></i>
                                            @if($stagePending > 0)
                                                <span title="{{ $stagePending }} kandidat menunggu diproses"
                                                      style="position:absolute;top:-6px;right:-7px;background:#EF4444;color:#fff;font-size:9px;font-weight:800;padding:1px 5px;border-radius:10px;min-width:16px;text-align:center;line-height:1.3;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.15);">
                                                    {{ $stagePending > 99 ? '99+' : $stagePending }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="mega-step-text" style="flex:1;min-width:0;">
                                            <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                                                <div class="mega-step-label" style="font-size:12.5px;">{{ $label }}</div>
                                                @if($optional)<span style="background:#FEF3C7;color:#92400E;font-size:9px;font-weight:700;padding:1px 6px;border-radius:10px;">Opsional</span>@endif
                                                @if($stagePending > 0)
                                                    <span style="background:#FEE2E2;color:#991B1B;font-size:9.5px;font-weight:800;padding:1px 7px;border-radius:10px;">
                                                        {{ $stagePending }} belum diproses
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="mega-step-desc" style="font-size:10.5px;">{{ $desc }}</div>
                                        </div>
                                        <i class="bi bi-arrow-right mega-step-arrow" style="color:{{ $color }};font-size:11px;"></i>
                                    </a>
                                    @endforeach
                                </div>

                                {{-- ── STAFF COLUMN ── --}}
                                <div style="border-left:1px solid #F1F5F9;padding-left:8px;">
                                    <div style="display:flex;align-items:center;gap:8px;padding:8px 10px 10px;border-bottom:2px solid #F0FDF4;margin-bottom:6px;">
                                        <span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.5px;">🏢 Staff</span>
                                        <span style="font-size:11px;color:#94A3B8;flex:1;">Staf, Supervisor, dll</span>
                                        @if($stageCount['total_staff'] > 0)
                                            <span title="Total kandidat staff dalam proses"
                                                  style="background:#FEE2E2;color:#991B1B;font-size:10px;font-weight:800;padding:2px 8px;border-radius:20px;">
                                                {{ $stageCount['total_staff'] }} pending
                                            </span>
                                        @endif
                                    </div>
                                    @php $staffSteps = [
                                        ['hrd.staff.screening-new','bi-funnel-fill',           '#DBEAFE','#2563EB', 'Pre Screening',       'Filter awal dokumen & CV',        false],
                                        ['hrd.staff.interview',  'bi-camera-video-fill',      '#EDE9FE','#7C3AED', 'Interview HR & User', 'Wawancara panel lengkap',         false],
                                        ['hrd.staff.assessment', 'bi-journal-check',          '#FEF3C7','#D97706', 'Assessment',          'Psikotest & uji kompetensi',      false],
                                        ['hrd.staff.medical',    'bi-heart-pulse-fill',       '#D1FAE5','#059669', 'Medical Check Up',    'Pemeriksaan kesehatan',           false],
                                        ['hrd.staff.offering',   'bi-envelope-paper-fill',    '#FDF4FF','#9333EA', 'Offering Letter',     'Penawaran gaji & benefit',        false],
                                        ['hrd.staff.contract',   'bi-file-earmark-check-fill','#FEE2E2','#DC2626', 'Pemanggilan Kontrak', 'Penandatanganan & onboarding',   false],
                                    ]; @endphp
                                    @foreach($staffSteps as $i => [$route, $icon, $bg, $color, $label, $desc, $optional])
                                    @php $stagePending = $stageCount[$route] ?? 0; @endphp
                                    <a href="{{ route($route) }}" class="topnav-mega-step {{ request()->routeIs($route.'*') && in_array($i,[0,1,2,3]) ? 'mega-step-active' : '' }}" style="padding:8px 10px;position:relative;">
                                        @if($i < count($staffSteps)-1)<div class="mega-step-line" style="left:23px;top:46px;"></div>@endif
                                        <div class="mega-step-icon" style="background:{{ $bg }};color:{{ $color }};width:32px;height:32px;font-size:13px;border-radius:9px;flex-shrink:0;position:relative;z-index:1;">
                                            <i class="bi {{ $icon }}"></i>
                                            @if($stagePending > 0)
                                                <span title="{{ $stagePending }} kandidat menunggu diproses"
                                                      style="position:absolute;top:-6px;right:-7px;background:#EF4444;color:#fff;font-size:9px;font-weight:800;padding:1px 5px;border-radius:10px;min-width:16px;text-align:center;line-height:1.3;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.15);">
                                                    {{ $stagePending > 99 ? '99+' : $stagePending }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="mega-step-text" style="flex:1;min-width:0;">
                                            <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                                                <div class="mega-step-label" style="font-size:12.5px;">{{ $label }}</div>
                                                @if($stagePending > 0)
                                                    <span style="background:#FEE2E2;color:#991B1B;font-size:9.5px;font-weight:800;padding:1px 7px;border-radius:10px;">
                                                        {{ $stagePending }} belum diproses
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="mega-step-desc" style="font-size:10.5px;">{{ $desc }}</div>
                                        </div>
                                        <i class="bi bi-arrow-right mega-step-arrow" style="color:{{ $color }};font-size:11px;"></i>
                                    </a>
                                    @endforeach
                                </div>

                            </div>{{-- /grid --}}

                            {{-- Footer — quick links --}}
                            <div style="margin-top:10px;padding:8px 12px;background:#F8FAFC;border-radius:10px;display:flex;align-items:center;justify-content:space-between;gap:8px;border:1px solid #E5E7EB;flex-wrap:wrap;">
                                <span style="display:flex;align-items:center;gap:6px;font-size:11px;color:#94A3B8;">
                                    <i class="bi bi-info-circle" style="font-size:13px;flex-shrink:0;"></i>
                                    Klik tahap untuk langsung membuka modul tersebut.
                                </span>
                                <a href="{{ route('hrd.psikotest.monitor') }}" style="display:flex;align-items:center;gap:5px;font-size:11px;font-weight:700;color:#2563EB;text-decoration:none;padding:4px 10px;background:#EFF6FF;border-radius:8px;border:1px solid #BFDBFE;white-space:nowrap;"
                                   onmouseover="this.style.background='#DBEAFE'" onmouseout="this.style.background='#EFF6FF'">
                                    <i class="bi bi-camera-video" style="font-size:12px;"></i> Monitor Psikotest
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ── Laporan ── --}}
                <div style="width:1px;height:20px;background:#E5E7EB;margin:0 6px;"></div>
                <a href="{{ route('hrd.reports') }}" class="topnav-link {{ request()->routeIs('hrd.reports*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i> Laporan
                </a>

                {{-- ── WA Blast ── --}}
                <div style="width:1px;height:20px;background:#E5E7EB;margin:0 6px;"></div>
                <div class="topnav-dropdown-wrap" id="waDropdown">
                    <button class="topnav-link topnav-dropdown-btn {{ $waActive ? 'active' : '' }}"
                        onclick="toggleWaMenu(event)">
                        <i class="bi bi-whatsapp"></i>
                        WA Blast
                        @php
                            try {
                                $waOn       = \App\Models\WaSetting::isEnabled();
                                $waDeviceOk = \App\Models\Device::where('status','connected')->exists();
                            } catch(\Exception $e) { $waOn = false; $waDeviceOk = false; }
                        @endphp
                        @if($waOn && $waDeviceOk)
                            <span style="background:#D1FAE5;color:#065F46;font-size:9px;font-weight:700;padding:1px 6px;border-radius:20px;margin-left:2px;">ON</span>
                        @elseif($waOn && !$waDeviceOk)
                            <span style="background:#FEF3C7;color:#92400E;font-size:9px;font-weight:700;padding:1px 6px;border-radius:20px;margin-left:2px;">SIAP</span>
                        @else
                            <span style="background:#F1F5F9;color:#94A3B8;font-size:9px;font-weight:700;padding:1px 6px;border-radius:20px;margin-left:2px;">OFF</span>
                        @endif
                        <i class="bi bi-chevron-down" id="waChevron" style="font-size:10px;margin-left:2px;transition:transform .25s;"></i>
                    </button>

                    <div class="topnav-mega" id="waMenu" style="width:260px;">
                        <div class="topnav-mega-inner" style="padding:8px;">
                            <a href="{{ route('hrd.wa.index') }}"
                               class="topnav-mega-step {{ request()->routeIs('hrd.wa.index') ? 'mega-step-active' : '' }}">
                                <div class="mega-step-icon" style="background:#D1FAE5;color:#059669;width:32px;height:32px;font-size:13px;border-radius:9px;">
                                    <i class="bi bi-phone-fill"></i>
                                </div>
                                <div class="mega-step-text">
                                    <div class="mega-step-label" style="font-size:12.5px;">Dashboard WA</div>
                                    <div class="mega-step-desc" style="font-size:10.5px;">Statistik & status device</div>
                                </div>
                            </a>
                            <a href="{{ route('hrd.wa.send') }}"
                               class="topnav-mega-step {{ request()->routeIs('hrd.wa.send*') ? 'mega-step-active' : '' }}">
                                <div class="mega-step-icon" style="background:#DBEAFE;color:#2563EB;width:32px;height:32px;font-size:13px;border-radius:9px;">
                                    <i class="bi bi-send-fill"></i>
                                </div>
                                <div class="mega-step-text">
                                    <div class="mega-step-label" style="font-size:12.5px;">Kirim WA Manual</div>
                                    <div class="mega-step-desc" style="font-size:10.5px;">Pesan langsung ke pelamar</div>
                                </div>
                            </a>
                            <a href="{{ route('hrd.wa.logs') }}"
                               class="topnav-mega-step {{ request()->routeIs('hrd.wa.logs*') ? 'mega-step-active' : '' }}">
                                <div class="mega-step-icon" style="background:#EDE9FE;color:#7C3AED;width:32px;height:32px;font-size:13px;border-radius:9px;">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div class="mega-step-text">
                                    <div class="mega-step-label" style="font-size:12.5px;">Log Notifikasi</div>
                                    <div class="mega-step-desc" style="font-size:10.5px;">Riwayat & resend gagal</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                {{-- Pelamar nav --}}
                <a href="{{ route('applicant.dashboard') }}" class="topnav-link {{ request()->routeIs('applicant.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-fill"></i> Beranda
                </a>
                <a href="{{ route('applicant.jobs') }}" class="topnav-link {{ request()->routeIs('applicant.jobs*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase-fill"></i> Lowongan
                </a>
                <a href="{{ route('applicant.applications') }}" class="topnav-link {{ request()->routeIs('applicant.applications*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text-fill"></i> Lamaran Saya
                </a>
                <a href="{{ route('applicant.profile') }}" class="topnav-link {{ request()->routeIs('applicant.profile*') ? 'active' : '' }}">
                    <i class="bi bi-person-fill"></i> Profil Saya
                </a>
            @endif
        </div>

        {{-- Right: notif + user --}}
        <div class="topnav-right">
            {{-- Notification bell --}}
            <div class="dropdown">
                <button class="btn btn-sm position-relative" style="background:none;border:none;font-size:18px;color:#64748B;" data-bs-toggle="dropdown">
                    <i class="bi bi-bell"></i>
                    @if(auth()->user()->unreadNotifications()->count()>0)<span class="notif-dot"></span>@endif
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="width:300px;border-radius:12px;">
                    <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between">
                        <strong style="font-size:13px;">Notifikasi</strong>
                        <span class="badge bg-primary" style="font-size:10px;">{{ auth()->user()->unreadNotifications()->count() }}</span>
                    </div>
                    @forelse(auth()->user()->notifications()->take(5)->get() as $notif)
                    <a href="{{ $notif->action_url??'#' }}" class="dropdown-item py-2 px-3 {{ $notif->is_read?'':'bg-light' }}">
                        <div style="font-size:12.5px;font-weight:{{ $notif->is_read?'400':'600' }};">{{ $notif->title }}</div>
                        <div style="font-size:11px;color:#64748B;">{{ $notif->created_at->diffForHumans() }}</div>
                    </a>
                    @empty
                    <div class="px-3 py-3 text-center" style="font-size:13px;color:#64748B;">Tidak ada notifikasi</div>
                    @endforelse
                </div>
            </div>

            {{-- User dropdown --}}
            <div class="dropdown">
                <button class="btn btn-sm d-flex align-items-center gap-2" style="background:#F8FAFC;border:1.5px solid #E5E7EB;border-radius:20px;padding:5px 12px 5px 7px;" data-bs-toggle="dropdown">
                    <div class="avatar" style="width:28px;height:28px;font-size:11px;background:{{ $isHrd ? '#DBEAFE' : '#D1FAE5' }};color:{{ $isHrd ? '#1D4ED8' : '#065F46' }};">{{ substr(auth()->user()->name,0,1) }}</div>
                    <div class="text-start d-none d-sm-block">
                        <div style="font-size:12.5px;font-weight:700;color:#0F172A;line-height:1.2;">{{ Str::limit(auth()->user()->name,18) }}</div>
                        <div class="role-chip {{ $isHrd ? 'hrd' : 'pelamar' }}" style="padding:1px 6px;font-size:9px;">{{ $isHrd ? 'HRD' : 'Pelamar' }}</div>
                    </div>
                    <i class="bi bi-chevron-down" style="font-size:10px;color:#94A3B8;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius:12px;min-width:180px;">
                    <li class="px-3 py-2 border-bottom">
                        <div style="font-size:12px;font-weight:700;color:#0F172A;">{{ auth()->user()->name }}</div>
                        <div style="font-size:11px;color:#94A3B8;">{{ auth()->user()->email }}</div>
                    </li>
                    @if(!$isHrd)
                    <li><a class="dropdown-item" href="{{ route('applicant.profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                    @endif
                    <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('auth.logout') }}" method="POST">@csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ── Mobile dropdown menu ── --}}
    <div class="topnav-mobile-menu" id="mobileMenu">
        @if($isHrd)
            <div class="topnav-mobile-sep">Menu Utama</div>
            <a href="{{ route('hrd.dashboard') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('hrd.jobs') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.jobs*') ? 'active' : '' }}"><i class="bi bi-briefcase-fill"></i> Kelola Lowongan</a>

            <div class="topnav-mobile-sep">👤 Non-Staff</div>
            <a href="{{ route('hrd.nonstaff.doc-screening') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.nonstaff.doc-screening*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text-fill"></i> 1. Screening Data</a>
            <a href="{{ route('hrd.nonstaff.psikotest') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.nonstaff.psikotest*') ? 'active' : '' }}"><i class="bi bi-journal-check"></i> 2. Psikotes <span style="font-size:10px;background:#FEF3C7;color:#92400E;padding:1px 6px;border-radius:8px;margin-left:4px;">Opsional</span></a>
            <a href="{{ route('hrd.nonstaff.interview-user') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.nonstaff.interview-user*') || request()->routeIs('hrd.nonstaff.pre-interview*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> 3. Interview User</a>
            <a href="{{ route('hrd.psikotest.monitor') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.psikotest.monitor*') ? 'active' : '' }}"><i class="bi bi-camera-video"></i> Monitor Psikotest</a>
            <a href="{{ route('hrd.nonstaff.interview') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.nonstaff.interview*') ? 'active' : '' }}"><i class="bi bi-camera-video-fill"></i> 4. Interview HR</a>
            <a href="{{ route('hrd.nonstaff.medical') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.nonstaff.medical*') ? 'active' : '' }}"><i class="bi bi-heart-pulse-fill"></i> 5. Medical Check Up</a>
            <a href="{{ route('hrd.nonstaff.contract') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.nonstaff.contract*') ? 'active' : '' }}"><i class="bi bi-file-earmark-check-fill"></i> 6. Pemanggilan Kontrak</a>

            <div class="topnav-mobile-sep">🏢 Staff</div>
            <a href="{{ route('hrd.staff.screening-new') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.staff.screening-new*') ? 'active' : '' }}"><i class="bi bi-funnel-fill"></i> Pre Screening</a>
            <a href="{{ route('hrd.staff.interview') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.staff.interview*') ? 'active' : '' }}"><i class="bi bi-camera-video-fill"></i> Interview HR & User</a>
            <a href="{{ route('hrd.staff.assessment') }}" class="topnav-mobile-link"><i class="bi bi-journal-check"></i> Assessment</a>
            <a href="{{ route('hrd.staff.medical') }}" class="topnav-mobile-link"><i class="bi bi-heart-pulse-fill"></i> Medical Check Up</a>
            <a href="{{ route('hrd.staff.offering') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.staff.offering*') ? 'active' : '' }}"><i class="bi bi-envelope-paper-fill"></i> Offering Letter</a>
            <a href="{{ route('hrd.staff.contract') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.staff.contract*') ? 'active' : '' }}"><i class="bi bi-file-earmark-check-fill"></i> Pemanggilan Kontrak</a>

            <div class="topnav-mobile-sep">📊 Laporan</div>
            <a href="{{ route('hrd.reports') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.reports*') ? 'active' : '' }}"><i class="bi bi-bar-chart-line-fill"></i> Laporan & Analytics</a>

            <div class="topnav-mobile-sep">💬 WA Blast</div>
            <a href="{{ route('hrd.wa.index') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.wa.index') ? 'active' : '' }}"><i class="bi bi-phone-fill"></i> Dashboard WA</a>
            <a href="{{ route('hrd.wa.send') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.wa.send*') ? 'active' : '' }}"><i class="bi bi-send-fill"></i> Kirim WA Manual</a>
            <a href="{{ route('hrd.wa.logs') }}" class="topnav-mobile-link {{ request()->routeIs('hrd.wa.logs*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Log Notifikasi</a>
        @else
            <a href="{{ route('applicant.dashboard') }}" class="topnav-mobile-link {{ request()->routeIs('applicant.dashboard') ? 'active' : '' }}"><i class="bi bi-house-fill"></i> Beranda</a>
            <a href="{{ route('applicant.jobs') }}" class="topnav-mobile-link {{ request()->routeIs('applicant.jobs*') ? 'active' : '' }}"><i class="bi bi-briefcase-fill"></i> Lowongan</a>
            <a href="{{ route('applicant.applications') }}" class="topnav-mobile-link {{ request()->routeIs('applicant.applications*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text-fill"></i> Lamaran Saya</a>
            <a href="{{ route('applicant.profile') }}" class="topnav-mobile-link {{ request()->routeIs('applicant.profile*') ? 'active' : '' }}"><i class="bi bi-person-fill"></i> Profil Saya</a>
        @endif
        <div class="topnav-mobile-sep">Akun</div>
        <form action="{{ route('auth.logout') }}" method="POST">@csrf
            <button type="submit" class="topnav-mobile-link w-100 text-danger border-0 bg-transparent text-start"><i class="bi bi-box-arrow-right"></i> Logout</button>
        </form>
    </div>

    {{-- ── Page header strip ── --}}
    <div style="background:#fff;border-bottom:1px solid #E5E7EB;padding:14px 24px;display:flex;align-items:center;gap:10px;">
        <div>
            <div style="font-family:'Sora',sans-serif;font-size:17px;font-weight:700;color:#0F172A;line-height:1.2;">@yield('page-title','Dashboard')</div>
        </div>
    </div>

    {{-- Flash alerts --}}
    <div class="px-4 pt-3 pb-0">@include('layouts.flash-alerts')</div>

    {{-- Content --}}
    <div class="topnav-content">@yield('content')</div>

</div>{{-- /topnav-layout --}}

@endif
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.bootstrap5.min.js"></script>
<style>
/* ══ DataTables — match RecruitSys card style ══════════════════════ */

/* Wrapper: beri ruang nafas dari tepi card (DT 1.x dan 2.x) */
.dataTables_wrapper,
div.dt-container {
    padding: 16px 20px 14px !important;
}

/* Top toolbar (length + search): jarak ke tabel */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
div.dt-container div.dt-length,
div.dt-container div.dt-search {
    margin-bottom: 14px;
}

/* Form controls — search & length dropdown */
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input,
div.dt-container div.dt-length select,
div.dt-container div.dt-search input {
    padding: 7px 12px !important;
    border: 1.5px solid #E2E8F0 !important;
    border-radius: 8px !important;
    font-size: 12.5px !important;
    outline: none !important;
    background: #fff !important;
    transition: border-color .15s;
}
.dataTables_wrapper .dataTables_length select { padding-right: 28px !important; }
div.dt-container div.dt-length select        { padding-right: 28px !important; }

.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus,
div.dt-container div.dt-search input:focus,
div.dt-container div.dt-length select:focus {
    border-color: #2563EB !important;
    box-shadow: 0 0 0 3px rgba(37,99,235,.12) !important;
}

.dataTables_wrapper .dataTables_filter label,
.dataTables_wrapper .dataTables_length label,
div.dt-container div.dt-search label,
div.dt-container div.dt-length label {
    font-size: 12.5px;
    color: #64748B;
    font-weight: 500;
    margin-bottom: 0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

/* Tabel: hilangkan double-border dengan card */
.dataTables_wrapper table.dataTable,
div.dt-container table.dataTable {
    margin: 0 !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
}

/* Bottom toolbar (info + pagination): spacing dari tabel + tepi */
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
div.dt-container div.dt-info,
div.dt-container div.dt-paging {
    margin-top: 16px !important;
    padding-top: 0 !important;
}
.dataTables_wrapper .dataTables_info,
div.dt-container div.dt-info {
    font-size: 12px;
    color: #94A3B8;
    padding-left: 2px !important;
}

/* Pagination buttons */
.dataTables_wrapper .dataTables_paginate .paginate_button,
div.dt-container div.dt-paging .dt-paging-button,
div.dt-container div.dt-paging .page-link {
    padding: 6px 12px !important;
    border-radius: 8px !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    border: 1px solid #E2E8F0 !important;
    color: #475569 !important;
    background: #fff !important;
    margin: 0 3px !important;
    min-width: 34px;
    text-align: center;
    transition: all .15s;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover,
div.dt-container div.dt-paging .dt-paging-button:hover,
div.dt-container div.dt-paging .page-link:hover {
    background: #F1F5F9 !important;
    border-color: #CBD5E1 !important;
    color: #1E293B !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover,
div.dt-container div.dt-paging .dt-paging-button.current,
div.dt-container div.dt-paging .page-item.active .page-link {
    background: #2563EB !important;
    color: #fff !important;
    border-color: #2563EB !important;
    box-shadow: 0 2px 8px rgba(37,99,235,.25);
}
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover,
div.dt-container div.dt-paging .dt-paging-button.disabled,
div.dt-container div.dt-paging .page-item.disabled .page-link {
    background: #fff !important;
    color: #CBD5E1 !important;
    border-color: #F1F5F9 !important;
    cursor: not-allowed !important;
    box-shadow: none !important;
}

/* Pagination & info baris — pakai bootstrap row, beri jarak dari tepi */
div.dt-container .row + .row { margin-top: 4px; }
div.dt-container div.dt-paging { padding-right: 2px; }
div.dt-container div.dt-paging ul.pagination { margin: 0; justify-content: flex-end; }

/* Sort indicator visibility */
table.dataTable thead .sorting:after,
table.dataTable thead .sorting_asc:after,
table.dataTable thead .sorting_desc:after { opacity: .45; }
table.dataTable thead th { white-space: nowrap; }

/* Card body p-0 + DataTables: pastikan padding dari wrapper */
.card-body.p-0 > .dataTables_wrapper,
.card-body.p-0 > div.dt-container { padding: 16px 20px 14px !important; }
.card-body.p-0 .dataTables_wrapper,
.card-body.p-0 div.dt-container { padding: 16px 20px 14px !important; }

/* ══════════════════════════════════════════════════════════════════
   GLOBAL POLISH — visual upgrade tanpa break backend integration
   ══════════════════════════════════════════════════════════════════ */

/* Smooth page content fade-in */
/* Page-in animation — pakai opacity-only supaya transform tidak persisted
   di end state. Transform yang persisted bikin descendant position:fixed
   (modal, dropdown) positioned relatif ke parent, bukan viewport
   → modal muncul di pojok bukan center. */
@keyframes rs-page-in { from { opacity:0; } to { opacity:1; } }
.page-content > * { animation: rs-page-in .35s ease both; }

/* Card lift on hover (subtle, doesn't interfere with click) */
.card { transition: box-shadow .25s ease, border-color .25s ease, transform .25s cubic-bezier(.16,1,.3,1); }
.card:hover { box-shadow: 0 8px 24px -8px rgba(15, 23, 42, .12), 0 2px 6px -2px rgba(15, 23, 42, .06); border-color:#CBD5E1; }

/* Card header polish */
.card-header { letter-spacing:.1px; }
.card-header > div:first-child i { transition:transform .25s; }
.card:hover .card-header > div:first-child i { transform:scale(1.06); }

/* DataTables row hover — subtle left accent */
table.dataTable tbody tr { transition: background .15s ease, box-shadow .15s ease; position:relative; }
table.dataTable tbody tr:hover { background:#F8FAFC !important; box-shadow: inset 3px 0 0 #2563EB; }

/* Buttons — hover lift (won't affect btn-primary that already has transition) */
.btn { transition: transform .15s ease, box-shadow .2s ease, background-color .2s, border-color .2s, color .2s; }
.btn:not(:disabled):not(.disabled):hover { transform: translateY(-1px); }
.btn:not(:disabled):not(.disabled):active { transform: translateY(0); }
.btn-outline-secondary:hover { background:#F1F5F9; color:#1E293B; border-color:#CBD5E1; }

/* Form focus — softer ring */
.form-control:focus, .form-select:focus { box-shadow: 0 0 0 3.5px rgba(37,99,235,.12); border-color: var(--primary); }

/* ── Sidebar (admin only) ── */
.sidebar-nav a { position:relative; transition: all .2s cubic-bezier(.16,1,.3,1); }
.sidebar-nav a::before {
    content:''; position:absolute; left:-8px; top:50%; transform:translateY(-50%) scaleY(0);
    width:3px; height:60%; border-radius:0 3px 3px 0; background:#fff;
    transition: transform .2s cubic-bezier(.16,1,.3,1);
}
.sidebar-nav a.active::before { transform:translateY(-50%) scaleY(1); }
.sidebar-nav a.active { background:linear-gradient(135deg,var(--primary),#3B82F6); box-shadow:0 4px 14px -4px rgba(37,99,235,.45); }
.sidebar-nav a:hover:not(.active) { background:rgba(255,255,255,.08); transform:translateX(2px); }
.sidebar-section { position:relative; color:#64748B !important; margin-top:6px; }
.sidebar-section::after {
    content:''; display:block; height:1px;
    background:linear-gradient(90deg, rgba(255,255,255,.08), transparent);
    margin-top:6px;
}

/* ── Topnav (HRD & Pelamar) — pakai branding settings ── */
.topnav-bar {
    box-shadow: 0 1px 0 rgba(15, 23, 42, .04), 0 4px 12px -8px rgba(15, 23, 42, .06);
    backdrop-filter: saturate(180%) blur(8px);
    -webkit-backdrop-filter: saturate(180%) blur(8px);
    background: var(--topnav-bg) !important;
    color: var(--topnav-text);
}
.topbar {
    box-shadow: 0 1px 0 rgba(15, 23, 42, .04), 0 4px 12px -8px rgba(15, 23, 42, .06);
}

/* topnav brand: logo + text */
.topnav-brand {
    transition: opacity .2s; position:relative;
    display:inline-flex; align-items:center; gap:10px;
    color: var(--topnav-text) !important;
}
.topnav-brand:hover { opacity:.85; }
.topnav-brand img { height:32px; max-width:140px; object-fit:contain; flex-shrink:0; }
.topnav-brand-text {
    background: linear-gradient(135deg, var(--primary), var(--brand-accent));
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent;
    font-family:'Sora',sans-serif; font-weight:800; font-size:17px;
}
/* Backward compat: <span> di dalam topnav-brand juga jadi gradient */
.topnav-brand span:not(.topnav-brand-text) {
    background: linear-gradient(135deg, var(--primary), var(--brand-accent));
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* topnav-link: smoother + better active state */
.topnav-link { position:relative; transition: all .2s cubic-bezier(.16,1,.3,1) !important; }
.topnav-link::after {
    content:''; position:absolute; bottom:-3px; left:50%; transform:translateX(-50%) scaleX(0);
    width:60%; height:2.5px; border-radius:2px;
    background: linear-gradient(90deg, var(--primary), #8B5CF6);
    transition: transform .25s cubic-bezier(.16,1,.3,1);
}
.topnav-link.active::after { transform:translateX(-50%) scaleX(1); }
.topnav-link.active {
    background: linear-gradient(180deg, rgba(37,99,235,.06), rgba(37,99,235,.10)) !important;
    color: var(--primary) !important;
    font-weight:600;
}
.topnav-link:hover:not(.active) { background:#F1F5F9 !important; color:#0F172A !important; transform: translateY(-1px); }
.topnav-link i { transition: transform .2s; }
.topnav-link:hover i { transform: scale(1.1); }

/* topnav group label */
.topnav-group { transition: background .2s; border-radius:10px; }
.topnav-group:hover { background:#F8FAFC; }

/* topnav-sep — subtle dotted instead of solid */
.topnav-sep { background:linear-gradient(to bottom, transparent, #E5E7EB, transparent) !important; }

/* mega menu — better entry animation */
.topnav-mega.open { animation: rs-mega-in .28s cubic-bezier(.16,1,.3,1) both; }
@keyframes rs-mega-in {
    from { opacity:0; transform:translateY(-12px) scale(.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}
.topnav-mega-step { transition: all .2s cubic-bezier(.16,1,.3,1); }
.topnav-mega-step:hover { background:#F0F9FF !important; transform: translateX(3px); }
.topnav-mega-step.mega-step-active {
    background:linear-gradient(135deg, #EFF6FF, #DBEAFE) !important;
}
.mega-step-icon { box-shadow: inset 0 0 0 1px rgba(255,255,255,.5); }

/* role-chip hover accent */
.role-chip { transition: transform .2s, box-shadow .2s; }
.role-chip:hover { transform: scale(1.05); box-shadow: 0 2px 8px rgba(0,0,0,.08); }

/* topnav-page-title — gradient underline */
.topnav-page-title { position:relative; padding-bottom:8px; }
.topnav-page-title::after {
    content:''; position:absolute; bottom:0; left:0;
    width:38px; height:3px; border-radius:2px;
    background: linear-gradient(90deg, var(--primary), #8B5CF6);
}

/* mobile menu link */
.topnav-mobile-link { transition: all .15s; }
.topnav-mobile-link:hover { background:#F1F5F9; transform: translateX(3px); }
.topnav-mobile-link.active {
    background: linear-gradient(135deg, rgba(37,99,235,.08), rgba(139,92,246,.08)) !important;
    color: var(--primary) !important;
    box-shadow: inset 3px 0 0 var(--primary);
}

/* Alert refinement */
.alert { box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }

/* Modal backdrop — slight blur */
.modal-backdrop.show { backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); }

/* Scrollbar — subtle modern look (Chrome/Safari) */
.sidebar::-webkit-scrollbar, .page-content::-webkit-scrollbar { width:8px; height:8px; }
.sidebar::-webkit-scrollbar-thumb { background:rgba(255,255,255,.08); border-radius:4px; }
.sidebar::-webkit-scrollbar-thumb:hover { background:rgba(255,255,255,.15); }
.page-content::-webkit-scrollbar-thumb { background:#CBD5E1; border-radius:4px; }
.page-content::-webkit-scrollbar-thumb:hover { background:#94A3B8; }

/* Avatar gradient subtly nicer */
.avatar { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); box-shadow:inset 0 0 0 1px rgba(255,255,255,.6); }

/* Badges within card-header — pill polish */
.card-header span[style*="border-radius:20px"] { transition: transform .2s; }
.card:hover .card-header span[style*="border-radius:20px"] { transform: scale(1.04); }

/* Print-friendly: disable shadows when printing */
@media print {
    .card, .stat-card, .stage-stat-card { box-shadow:none !important; border:1px solid #ddd !important; }
    .sidebar, .topbar { display:none !important; }
    .main-wrapper, .topnav-layout { margin-left:0 !important; }
}
</style>
<script>
// Global DataTables defaults + auto-init for [data-datatable] tables
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    jQuery.extend(true, jQuery.fn.dataTable.defaults, {
        language: {
            search: '', searchPlaceholder: 'Cari...',
            lengthMenu: '_MENU_ / hal',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(difilter dari _MAX_)',
            zeroRecords: 'Tidak ada data yang cocok',
            emptyTable: 'Belum ada data',
            paginate: { previous: '‹', next: '›', first: '«', last: '»' }
        },
        pageLength: 10,
        lengthMenu: [[10,20,30,50,-1],[10,20,30,50,'Semua']],
        responsive: true,
        autoWidth: false,
        order: []
    });
    jQuery('table[data-datatable]').each(function () {
        if (jQuery.fn.DataTable.isDataTable(this)) return;
        var $t = jQuery(this);
        var opts = {};
        if ($t.data('order-col') !== undefined) {
            opts.order = [[ parseInt($t.data('order-col'),10), $t.data('order-dir') || 'desc' ]];
        }
        if ($t.data('no-sort')) {
            var cols = String($t.data('no-sort')).split(',').map(function(s){return parseInt(s,10);});
            opts.columnDefs = [{ orderable:false, targets: cols }];
        }
        // Empty-state message per-table via data-empty-message
        var emptyMsg = $t.data('empty-message');
        if (emptyMsg) {
            opts.language = { emptyTable: emptyMsg, zeroRecords: emptyMsg };
        }
        $t.DataTable(opts);
    });
    // Force padding pada SEMUA dt-container via inline style (bypass CSS cascade issues)
    jQuery('div.dt-container').each(function () {
        this.style.padding = '16px 20px 14px';
    });
});
</script>
<script>
// Recruitment dropdown
function toggleRecruitMenu(e) {
    e.stopPropagation();
    const menu    = document.getElementById('recruitMenu');
    const chevron = document.getElementById('recruitChevron');
    const btn     = e.currentTarget;
    const isOpen  = menu.classList.toggle('open');

    if (isOpen) {
        // Position dropdown relative to button
        const rect = btn.getBoundingClientRect();
        menu.style.left = Math.min(rect.left, window.innerWidth - 710) + 'px';
        chevron.style.transform = 'rotate(180deg)';
        // Tutup WA dropdown jika terbuka
        document.getElementById('waMenu')?.classList.remove('open');
        const waCh = document.getElementById('waChevron');
        if (waCh) waCh.style.transform = 'rotate(0deg)';
    } else {
        chevron.style.transform = 'rotate(0deg)';
    }
}

// WA Blast dropdown
function toggleWaMenu(e) {
    e.stopPropagation();
    const menu    = document.getElementById('waMenu');
    const chevron = document.getElementById('waChevron');
    const btn     = e.currentTarget;
    const isOpen  = menu.classList.toggle('open');

    if (isOpen) {
        const rect = btn.getBoundingClientRect();
        menu.style.left = Math.min(rect.left, window.innerWidth - 270) + 'px';
        chevron.style.transform = 'rotate(180deg)';
        // Tutup Recruit dropdown jika terbuka
        document.getElementById('recruitMenu')?.classList.remove('open');
        const rCh = document.getElementById('recruitChevron');
        if (rCh) rCh.style.transform = 'rotate(0deg)';
    } else {
        chevron.style.transform = 'rotate(0deg)';
    }
}

document.addEventListener('click', function(e) {
    // Tutup recruit dropdown
    const wrap = document.getElementById('recruitDropdown');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('recruitMenu')?.classList.remove('open');
        const ch = document.getElementById('recruitChevron');
        if (ch) ch.style.transform = 'rotate(0deg)';
    }
    // Tutup WA dropdown
    const waWrap = document.getElementById('waDropdown');
    if (waWrap && !waWrap.contains(e.target)) {
        document.getElementById('waMenu')?.classList.remove('open');
        const waCh = document.getElementById('waChevron');
        if (waCh) waCh.style.transform = 'rotate(0deg)';
    }
});

// Admin sidebar toggle
document.getElementById('sidebarToggle')?.addEventListener('click',function(){
    document.getElementById('sidebar').classList.toggle('open');
});

// Topnav mobile menu
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    const icon = document.getElementById('hamburger-icon');
    const isOpen = menu.classList.toggle('open');
    icon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
}

// Close alerts after 5s
setTimeout(()=>{
    document.querySelectorAll('.alert').forEach(a=>{
        try{bootstrap.Alert.getOrCreateInstance(a).close();}catch(e){}
    });
},5000);
</script>
@stack('scripts')
@include('components._app-modals')

{{-- ═══ PWA SERVICE WORKER REGISTRATION + INSTALL PROMPT ═══
     Aktif hanya di halaman applicant. Scope SW = /applicant/ supaya tidak
     ganggu HRD/admin yang share layout. --}}
@if($isApplicantPage ?? false)
<!-- ═══ BOTTOM NAV BAR (mobile only, halaman applicant) ═══
     Tampil di mobile (<= 768px) ATAU saat PWA standalone mode.
     Sembunyi di desktop karena sudah ada sidebar. Safe area inset
     untuk iPhone notch via env(safe-area-inset-bottom). --}}
<style>
/* Bottom nav — SELALU visible di applicant. Pakai !important + z-index
   sangat tinggi + background opaque supaya tidak ke-override CSS lain.
   Sementara debug: background ungu mencolok biar mudah spot kalau muncul. */
.bn-bar { display:block !important; visibility:visible !important; opacity:1 !important;
    position:fixed !important; left:0 !important; right:0 !important; bottom:0 !important;
    width:100% !important; min-height:64px !important;
    z-index:2147483647 !important;
    background:#7C3AED !important;
    border-top:3px solid #fff !important;
    padding:6px 4px calc(6px + env(safe-area-inset-bottom)) !important;
    box-shadow:0 -8px 24px rgba(30,58,95,.18) !important; }
.bn-bar * { color:#fff !important; }
body { padding-bottom:74px !important; }
.bn-item { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center;
    padding:6px 4px; gap:3px; color:#94A3B8; text-decoration:none;
    border-radius:10px; transition:color .2s,background .2s; position:relative; min-height:48px; }
.bn-item:hover { color:#475569; }
.bn-item.active { color:var(--primary,#2563EB); }
.bn-item.active .bn-ic { background:var(--primary,#2563EB); color:#fff; transform:translateY(-1px); }
.bn-ic { width:34px; height:28px; border-radius:14px; display:flex; align-items:center; justify-content:center;
    font-size:17px; transition:all .2s; }
.bn-lb { font-size:10.5px; font-weight:700; letter-spacing:.2px; }
.bn-row { display:flex; max-width:560px; margin:0 auto; gap:2px; }
.bn-badge { position:absolute; top:2px; right:calc(50% - 22px); min-width:16px; height:16px; padding:0 4px;
    background:#EF4444; color:#fff; border-radius:8px; font-size:9.5px; font-weight:800;
    display:flex; align-items:center; justify-content:center; border:2px solid #fff; }
</style>

<script>
// DEBUG: log status bn-bar ke console saat DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const bn = document.querySelector('.bn-bar');
        if (!bn) { console.warn('[BN-BAR] ❌ TIDAK ditemukan di DOM'); return; }
        const cs = getComputedStyle(bn);
        const rect = bn.getBoundingClientRect();
        console.log('[BN-BAR] ✓ Ditemukan. Position:', cs.position,
            '| display:', cs.display,
            '| visibility:', cs.visibility,
            '| opacity:', cs.opacity,
            '| z-index:', cs.zIndex,
            '| width:', rect.width + 'px',
            '| height:', rect.height + 'px',
            '| top:', rect.top + 'px',
            '| bottom-from-viewport:', (window.innerHeight - rect.bottom) + 'px',
            '| viewport h:', window.innerHeight + 'px');
        // Walk up ancestors for containing-block-creating properties
        let parent = bn.parentElement, level = 1;
        while (parent && level < 10) {
            const ps = getComputedStyle(parent);
            const issues = [];
            if (ps.transform && ps.transform !== 'none') issues.push('transform=' + ps.transform);
            if (ps.filter && ps.filter !== 'none')       issues.push('filter=' + ps.filter);
            if (ps.perspective && ps.perspective !== 'none') issues.push('perspective=' + ps.perspective);
            if (ps.willChange && /transform|filter|perspective/.test(ps.willChange)) issues.push('will-change=' + ps.willChange);
            if (ps.contain && /layout|paint|strict/.test(ps.contain)) issues.push('contain=' + ps.contain);
            if (issues.length) console.warn('[BN-BAR] ⚠ Ancestor L' + level + ' (' + parent.tagName + (parent.id ? '#' + parent.id : '') + (parent.className && typeof parent.className === 'string' ? '.' + parent.className.split(' ')[0] : '') + ') punya:', issues.join(', '));
            parent = parent.parentElement; level++;
        }
    }, 300);
});
</script>
<nav class="bn-bar" aria-label="Menu utama">
    <div class="bn-row">
        @php
            $bnItems = [
                ['route'=>'applicant.dashboard',    'icon'=>'bi-house-door-fill',  'label'=>'Beranda',  'match'=>'applicant.dashboard'],
                ['route'=>'applicant.jobs',         'icon'=>'bi-briefcase-fill',   'label'=>'Lowongan', 'match'=>'applicant.jobs*'],
                ['route'=>'applicant.applications', 'icon'=>'bi-file-earmark-text-fill', 'label'=>'Lamaran',  'match'=>'applicant.applications*'],
                ['route'=>'applicant.profile',      'icon'=>'bi-person-circle',    'label'=>'Profil',   'match'=>'applicant.profile*'],
            ];
        @endphp
        @foreach($bnItems as $it)
            @php $active = request()->routeIs($it['match']); @endphp
            <a href="{{ route($it['route']) }}" class="bn-item {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                <span class="bn-ic"><i class="bi {{ $it['icon'] }}"></i></span>
                <span class="bn-lb">{{ $it['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>

<!-- Banner auto-install — selalu shift naik 90px di applicant pages
     supaya tidak ke-tutup bottom nav bar. -->
<style>
#pwa-install-banner { bottom:90px !important; }
</style>
<div id="pwa-install-banner" style="display:none;position:fixed;bottom:16px;left:16px;right:16px;z-index:9999;max-width:480px;margin:0 auto;background:#fff;border:1.5px solid #BAE6FD;border-radius:16px;padding:14px 16px;box-shadow:0 14px 40px rgba(30,58,95,.18);">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#1E3A5F,#0891B2);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;font-weight:800;font-size:15px;">BC</div>
        <div style="flex:1;min-width:0;">
            <div style="font-size:13.5px;font-weight:800;color:#0F172A;line-height:1.2;">Install Bonecom Career</div>
            <div style="font-size:11.5px;color:#64748B;margin-top:2px;">Akses cepat dari home screen — <a href="javascript:void(0)" onclick="openPwaInstallModal()" style="color:#0891B2;font-weight:700;text-decoration:underline;">cara install manual</a></div>
        </div>
        <button id="pwa-install-btn" style="background:linear-gradient(135deg,#F97316,#FB923C);color:#fff;border:none;border-radius:10px;font-size:12.5px;font-weight:700;padding:8px 16px;cursor:pointer;flex-shrink:0;box-shadow:0 4px 12px rgba(249,115,22,.3);">Install</button>
        <button id="pwa-install-close" style="background:transparent;border:none;color:#94A3B8;font-size:18px;cursor:pointer;padding:0 4px;flex-shrink:0;" aria-label="Tutup">×</button>
    </div>
</div>

<!-- ═══ MODAL: TUTORIAL INSTALL PER PLATFORM ═══ -->
<div id="pwa-modal-bd" onclick="closePwaInstallModal()" style="display:none;position:fixed;inset:0;z-index:10100;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .25s;"></div>
<div id="pwa-modal-pn" style="display:none;position:fixed;z-index:10110;top:50%;left:50%;transform:translate(-50%,-54%) scale(.95);width:min(540px,95vw);max-height:90vh;background:#fff;border-radius:22px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;flex-direction:column;overflow:hidden;transition:opacity .3s,transform .35s cubic-bezier(.16,1,.3,1);">
    <!-- Header -->
    <div style="padding:18px 22px 14px;background:linear-gradient(135deg,#1E3A5F,#2563EB,#0891B2);position:relative;flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:22px;">📲</div>
            <div style="flex:1;">
                <div style="font-size:10px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:rgba(255,255,255,.6);">Install Aplikasi</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:2px 0 0;">Bonecom Career di HP / Desktop</h4>
            </div>
            <button onclick="closePwaInstallModal()" style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:14px;cursor:pointer;">✕</button>
        </div>
    </div>

    <!-- Tab nav -->
    <div id="pwa-tabs" style="display:flex;gap:4px;padding:12px 22px 0;border-bottom:1.5px solid #F1F5F9;flex-shrink:0;background:#FAFBFC;">
        <button class="pwa-tab" data-tab="android" onclick="pwaSwitchTab('android')" style="flex:1;padding:10px 8px;background:transparent;border:none;border-bottom:2.5px solid transparent;font-size:13px;font-weight:700;color:#64748B;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
            🤖 <span>Android</span>
        </button>
        <button class="pwa-tab" data-tab="ios" onclick="pwaSwitchTab('ios')" style="flex:1;padding:10px 8px;background:transparent;border:none;border-bottom:2.5px solid transparent;font-size:13px;font-weight:700;color:#64748B;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
            🍎 <span>iPhone / iPad</span>
        </button>
        <button class="pwa-tab" data-tab="desktop" onclick="pwaSwitchTab('desktop')" style="flex:1;padding:10px 8px;background:transparent;border:none;border-bottom:2.5px solid transparent;font-size:13px;font-weight:700;color:#64748B;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
            💻 <span>Desktop</span>
        </button>
    </div>

    <!-- Tab body -->
    <div style="padding:20px 24px;overflow-y:auto;flex:1;">
        <!-- ANDROID -->
        <div class="pwa-tab-body" data-body="android">
            <div style="background:linear-gradient(135deg,#F0FDF4,#D1FAE5);border:1.5px solid #86EFAC;border-radius:12px;padding:12px 14px;margin-bottom:14px;font-size:12.5px;color:#065F46;display:flex;align-items:center;gap:8px;">
                <span style="font-size:18px;">✨</span>
                <span>Chrome atau Edge HP Android biasanya tampilkan banner <strong>Install</strong> otomatis di bawah halaman.</span>
            </div>
            <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:8px;">Langkah Manual:</div>
            <ol style="padding-left:22px;margin:0;font-size:13.5px;line-height:1.85;color:#374151;">
                <li>Buka <strong>recruitment.bonecomtricom.net</strong> di <strong>Chrome</strong> atau <strong>Edge</strong> Android (browser bawaan Samsung juga bisa)</li>
                <li>Tap menu titik tiga <strong>⋮</strong> di pojok kanan atas browser</li>
                <li>Pilih <strong>"Install app"</strong> atau <strong>"Add to Home screen"</strong></li>
                <li>Konfirmasi nama <strong>"Bonecom Career"</strong> → tap <strong>Install</strong></li>
                <li>Icon <strong>BC</strong> akan muncul di home screen HP — tap untuk buka fullscreen tanpa address bar</li>
            </ol>
        </div>

        <!-- IOS -->
        <div class="pwa-tab-body" data-body="ios" style="display:none;">
            <div style="background:linear-gradient(135deg,#FEF3C7,#FDE68A);border:1.5px solid #FCD34D;border-radius:12px;padding:12px 14px;margin-bottom:14px;font-size:12.5px;color:#92400E;display:flex;align-items:start;gap:8px;">
                <span style="font-size:18px;line-height:1;">⚠️</span>
                <span>iOS <strong>HARUS pakai Safari</strong> (bawaan iPhone). Chrome iOS tidak support PWA install.</span>
            </div>
            <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:8px;">Langkah:</div>
            <ol style="padding-left:22px;margin:0;font-size:13.5px;line-height:1.85;color:#374151;">
                <li>Buka <strong>recruitment.bonecomtricom.net</strong> di <strong>Safari</strong></li>
                <li>Tap tombol <strong>Share</strong> (kotak dengan panah ke atas) di toolbar bawah</li>
                <li>Scroll ke bawah, pilih <strong>"Add to Home Screen"</strong> (Tambahkan ke Layar Awal)</li>
                <li>Edit nama jika perlu → tap <strong>"Add"</strong> di pojok kanan atas</li>
                <li>Icon <strong>BC</strong> muncul di home screen iPhone — tap untuk buka seperti app native</li>
            </ol>
            <div style="background:#F0F9FF;border:1.5px solid #BAE6FD;border-radius:10px;padding:10px 12px;margin-top:14px;font-size:12px;color:#0369A1;line-height:1.6;">
                💡 <strong>Tips:</strong> Pastikan iOS 16.4+ untuk dukungan push notification dari PWA.
            </div>
        </div>

        <!-- DESKTOP -->
        <div class="pwa-tab-body" data-body="desktop" style="display:none;">
            <div style="background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border:1.5px solid #93C5FD;border-radius:12px;padding:12px 14px;margin-bottom:14px;font-size:12.5px;color:#1E3A8A;display:flex;align-items:start;gap:8px;">
                <span style="font-size:18px;line-height:1;">💻</span>
                <span>Desktop install bikin Bonecom Career muncul di <strong>Start Menu / Applications</strong> dan buka di window terpisah tanpa tab browser.</span>
            </div>
            <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:8px;">Chrome / Edge (Windows / Mac / Linux):</div>
            <ol style="padding-left:22px;margin:0;font-size:13.5px;line-height:1.85;color:#374151;">
                <li>Buka <strong>recruitment.bonecomtricom.net</strong> di Chrome atau Edge</li>
                <li>Lihat icon <strong>⊕ Install</strong> di kanan address bar (sebelum tombol bookmark ★)</li>
                <li>Klik icon → konfirmasi <strong>Install</strong></li>
                <li>Alternatif: Menu Chrome (⋮) → <strong>"Install Bonecom Career"</strong> atau <strong>"Cast, save, and share → Install page as app"</strong></li>
            </ol>
            <div style="background:#FFFBEB;border:1.5px solid #FCD34D;border-radius:10px;padding:10px 12px;margin-top:14px;font-size:12px;color:#92400E;line-height:1.6;">
                ❌ <strong>Browser tidak support:</strong> Firefox & Safari desktop belum support PWA install. Pakai Chrome/Edge.
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div style="padding:12px 22px 16px;border-top:1px solid #F1F5F9;flex-shrink:0;display:flex;justify-content:flex-end;gap:8px;background:#FAFBFC;">
        <button onclick="closePwaInstallModal()" style="padding:9px 22px;background:#fff;border:1.5px solid #E2E8F0;color:#475569;font-weight:700;font-size:13px;border-radius:10px;cursor:pointer;">Tutup</button>
    </div>
</div>

<style>
.pwa-tab.active { color:#1E3A5F !important; border-bottom-color:#F97316 !important; background:#fff !important; }
</style>
<script>
(function() {
    if (!('serviceWorker' in navigator)) return;

    // Register SW dengan scope /applicant/ (file di /sw.js)
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js', { scope: '/applicant/' })
            .then(function(reg) {
                console.log('[PWA] SW registered, scope:', reg.scope);
                // Auto-reload sekali kalau ada SW baru aktif
                reg.addEventListener('updatefound', function() {
                    const nw = reg.installing;
                    if (!nw) return;
                    nw.addEventListener('statechange', function() {
                        if (nw.state === 'activated' && navigator.serviceWorker.controller) {
                            console.log('[PWA] SW updated — refresh untuk versi baru');
                        }
                    });
                });
            })
            .catch(function(err) { console.warn('[PWA] SW register fail:', err); });
    });

    // Install prompt — tangkap event 'beforeinstallprompt' (Android Chrome/Edge)
    let deferredPrompt = null;
    const banner   = document.getElementById('pwa-install-banner');
    const btn      = document.getElementById('pwa-install-btn');
    const closeBtn = document.getElementById('pwa-install-close');
    const DISMISS_KEY = 'pwa_install_dismissed_at';
    const DISMISS_TTL = 7 * 24 * 60 * 60 * 1000; // 7 hari

    function isDismissed() {
        try {
            const ts = parseInt(localStorage.getItem(DISMISS_KEY) || '0', 10);
            return ts && (Date.now() - ts) < DISMISS_TTL;
        } catch(e) { return false; }
    }

    window.addEventListener('beforeinstallprompt', function(e) {
        e.preventDefault();
        deferredPrompt = e;
        // Tampilkan banner kalau belum di-dismiss & belum installed
        if (!isDismissed() && !window.matchMedia('(display-mode: standalone)').matches) {
            setTimeout(function() { if (banner) banner.style.display = 'block'; }, 1500);
        }
    });

    if (btn) btn.addEventListener('click', async function() {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        console.log('[PWA] Install outcome:', outcome);
        deferredPrompt = null;
        if (banner) banner.style.display = 'none';
    });

    if (closeBtn) closeBtn.addEventListener('click', function() {
        if (banner) banner.style.display = 'none';
        try { localStorage.setItem(DISMISS_KEY, String(Date.now())); } catch(e) {}
    });

    window.addEventListener('appinstalled', function() {
        console.log('[PWA] App installed');
        if (banner) banner.style.display = 'none';
        try { localStorage.removeItem(DISMISS_KEY); } catch(e) {}
    });

    // ── Modal "Cara Install" — tutorial per platform ──
    function detectPlatform() {
        const ua = navigator.userAgent.toLowerCase();
        if (/iphone|ipad|ipod/.test(ua)) return 'ios';
        if (/android/.test(ua)) return 'android';
        return 'desktop';
    }
    window.openPwaInstallModal = function() {
        const bd = document.getElementById('pwa-modal-bd');
        const pn = document.getElementById('pwa-modal-pn');
        if (!bd || !pn) return;
        bd.style.display = 'block'; pn.style.display = 'flex';
        // Auto-select tab sesuai platform user
        pwaSwitchTab(detectPlatform());
        requestAnimationFrame(() => requestAnimationFrame(() => {
            bd.style.opacity = '1'; pn.style.opacity = '1';
            pn.style.transform = 'translate(-50%,-50%) scale(1)';
        }));
        document.body.style.overflow = 'hidden';
    };
    window.closePwaInstallModal = function() {
        const bd = document.getElementById('pwa-modal-bd');
        const pn = document.getElementById('pwa-modal-pn');
        if (!bd || !pn) return;
        bd.style.opacity = '0'; pn.style.opacity = '0';
        pn.style.transform = 'translate(-50%,-54%) scale(.95)';
        setTimeout(() => {
            bd.style.display = 'none'; pn.style.display = 'none';
            document.body.style.overflow = '';
        }, 280);
    };
    window.pwaSwitchTab = function(tab) {
        document.querySelectorAll('.pwa-tab').forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
        document.querySelectorAll('.pwa-tab-body').forEach(b => b.style.display = b.dataset.body === tab ? 'block' : 'none');
    };
    // Escape close
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') window.closePwaInstallModal && window.closePwaInstallModal(); });

    // Kalau app sudah installed (standalone mode), sembunyikan menu "Install App" di sidebar
    if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone) {
        const sidebarInstall = document.getElementById('sidebar-install-app');
        if (sidebarInstall) sidebarInstall.style.display = 'none';
    }
})();
</script>
@endif
</body>
</html>