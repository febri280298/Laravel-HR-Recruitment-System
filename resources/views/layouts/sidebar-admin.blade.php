{{-- ── ADMIN MENU ── --}}
<div class="sidebar-section">Admin Menu</div>
<nav class="sidebar-nav">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
</nav>

{{-- ── MANAJEMEN USER & ORGANISASI ── --}}
<div class="sidebar-section">Manajemen</div>
<nav class="sidebar-nav">
    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Kelola User
    </a>
    <a href="{{ route('admin.departments.index') }}" class="{{ request()->routeIs('admin.departments*') ? 'active' : '' }}">
        <i class="bi bi-diagram-3-fill"></i> Departemen
    </a>
    <a href="{{ route('admin.companies.index') }}" class="{{ request()->routeIs('admin.companies*') ? 'active' : '' }}">
        <i class="bi bi-buildings-fill"></i> Perusahaan
    </a>
</nav>

{{-- ── KONTEN WEBSITE ── --}}
<div class="sidebar-section">Website</div>
<nav class="sidebar-nav">
    <a href="{{ route('admin.cms') }}" class="{{ request()->routeIs('admin.cms*') ? 'active' : '' }}">
        <i class="bi bi-pencil-square"></i> Konten Website (CMS)
    </a>
</nav>

{{-- ── MODUL TES ── --}}
<div class="sidebar-section">Modul Seleksi</div>
<nav class="sidebar-nav">
    <a href="{{ route('admin.psikotest') }}" class="{{ request()->routeIs('admin.psikotest*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Psikotest CBT
    </a>
    <a href="{{ route('admin.mcu-template.index') }}" class="{{ request()->routeIs('admin.mcu-template*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-medical-fill"></i> Template Surat MCU
    </a>
    <a href="{{ route('admin.clinics.index') }}" class="{{ request()->routeIs('admin.clinics*') ? 'active' : '' }}">
        <i class="bi bi-hospital-fill"></i> Master Klinik / RS
    </a>
</nav>

{{-- ── WA BLAST — hanya super_admin ── --}}
@if(auth()->user()->isAdmin())
<div class="sidebar-section">WA Blast</div>
<nav class="sidebar-nav">

    {{-- Indikator status aktif/nonaktif langsung di sidebar --}}
    @php
        $waEnabled = \App\Models\WaSetting::get('wa_enabled', '0') === '1';
    @endphp

    <a href="{{ route('admin.wa-blast.index') }}"
       class="{{ request()->routeIs('admin.wa-blast.index') ? 'active' : '' }}">
        <i class="bi bi-toggles"></i> Pengaturan WA Blast
        @if($waEnabled)
            <span class="badge bg-success ms-auto" style="font-size:9px;padding:2px 6px">ON</span>
        @else
            <span class="badge bg-secondary ms-auto" style="font-size:9px;padding:2px 6px">OFF</span>
        @endif
    </a>

    <a href="{{ route('admin.wa-blast.devices') }}"
       class="{{ request()->routeIs('admin.wa-blast.devices*') ? 'active' : '' }}">
        <i class="bi bi-phone-fill"></i> Device WhatsApp
    </a>

    <a href="{{ route('admin.wa-blast.driver') }}"
       class="{{ request()->routeIs('admin.wa-blast.driver*') ? 'active' : '' }}">
        <i class="bi bi-plug-fill"></i> Driver / Koneksi
    </a>

    <a href="{{ route('admin.wa-blast.templates') }}"
       class="{{ request()->routeIs('admin.wa-blast.templates*') ? 'active' : '' }}">
        <i class="bi bi-chat-left-text-fill"></i> Template Pesan
    </a>

    <a href="{{ route('admin.wa-blast.logs') }}"
       class="{{ request()->routeIs('admin.wa-blast.logs*') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Log Notifikasi
    </a>

</nav>
@endif

{{-- ── LAPORAN & SISTEM ── --}}
<div class="sidebar-section">Sistem</div>
<nav class="sidebar-nav">
    <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line-fill"></i> Laporan
    </a>
    <a href="{{ route('admin.report-templates.index') }}" class="{{ request()->routeIs('admin.report-templates*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-richtext-fill"></i> Template Laporan PDF
    </a>
    <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
        <i class="bi bi-gear-fill"></i> Pengaturan
    </a>
</nav>