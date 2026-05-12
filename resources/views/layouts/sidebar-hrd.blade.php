{{-- ── HRD MENU ── --}}
<div class="sidebar-section">HRD Menu</div>
<nav class="sidebar-nav">
    <a href="{{ route('hrd.dashboard') }}" class="{{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('hrd.jobs') }}" class="{{ request()->routeIs('hrd.jobs*') ? 'active' : '' }}">
        <i class="bi bi-briefcase-fill"></i> Kelola Lowongan
    </a>
</nav>

{{-- ── ALUR NON-STAFF ── --}}
<div class="sidebar-section">Non-Staff Flow</div>
<nav class="sidebar-nav">
    <a href="{{ route('hrd.nonstaff.doc-screening') }}" class="{{ request()->routeIs('hrd.nonstaff.doc-screening*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text-fill"></i>
        <span>1. Screening Data</span>
    </a>
    <a href="{{ route('hrd.nonstaff.psikotest') }}" class="{{ request()->routeIs('hrd.nonstaff.psikotest*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i>
        <span>2. Psikotes <small style="font-size:9px;background:#FEF3C7;color:#92400E;padding:1px 5px;border-radius:8px;font-weight:700;">OPS</small></span>
    </a>
    <a href="{{ route('hrd.nonstaff.interview-user') }}" class="{{ request()->routeIs('hrd.nonstaff.interview-user*') || request()->routeIs('hrd.nonstaff.pre-interview*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i>
        <span>3. Interview User</span>
    </a>
    <a href="{{ route('hrd.nonstaff.interview') }}" class="{{ request()->routeIs('hrd.nonstaff.interview') ? 'active' : '' }}">
        <i class="bi bi-camera-video-fill"></i>
        <span>4. Interview HR</span>
    </a>
    <a href="{{ route('hrd.nonstaff.medical') }}" class="{{ request()->routeIs('hrd.nonstaff.medical*') ? 'active' : '' }}">
        <i class="bi bi-heart-pulse-fill"></i>
        <span>5. Medical Check Up</span>
    </a>
    <a href="{{ route('hrd.nonstaff.contract') }}" class="{{ request()->routeIs('hrd.nonstaff.contract*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-check-fill"></i>
        <span>6. Pemanggilan Kontrak</span>
    </a>
</nav>

{{-- ── ALUR STAFF ── --}}
<div class="sidebar-section">Staff Flow</div>
<nav class="sidebar-nav">
    <a href="{{ route('hrd.staff.screening-new') }}" class="{{ request()->routeIs('hrd.staff.screening-new*') ? 'active' : '' }}">
        <i class="bi bi-funnel-fill"></i> 1. Pre Screening
    </a>
    <a href="{{ route('hrd.staff.interview-new') }}" class="{{ request()->routeIs('hrd.staff.interview-new*') ? 'active' : '' }}">
        <i class="bi bi-camera-video-fill"></i> 2. Interview HR & User
    </a>
    <a href="{{ route('hrd.staff.assessment') }}" class="{{ request()->routeIs('hrd.staff.assessment*') ? 'active' : '' }}">
        <i class="bi bi-clipboard2-check-fill"></i> 3. Assessment
    </a>
    <a href="{{ route('hrd.staff.medical') }}" class="{{ request()->routeIs('hrd.staff.medical*') ? 'active' : '' }}">
        <i class="bi bi-heart-pulse-fill"></i> 4. MCU
    </a>
    <a href="{{ route('hrd.staff.offering') }}" class="{{ request()->routeIs('hrd.staff.offering*') ? 'active' : '' }}">
        <i class="bi bi-envelope-open-fill"></i> 5. Offering Letter
    </a>
    <a href="{{ route('hrd.staff.contract') }}" class="{{ request()->routeIs('hrd.staff.contract*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-check-fill"></i> 6. Pemanggilan Kontrak
    </a>
</nav>

{{-- ── EVALUASI ── --}}
<div class="sidebar-section">Evaluasi</div>
<nav class="sidebar-nav">
    <a href="{{ route('hrd.ranking') }}" class="{{ request()->routeIs('hrd.ranking*') ? 'active' : '' }}">
        <i class="bi bi-trophy-fill"></i> Ranking Kandidat
    </a>
    <a href="{{ route('hrd.psikotest') }}" class="{{ request()->routeIs('hrd.psikotest') || request()->routeIs('hrd.psikotest.show') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Psikotest CBT
    </a>
    <a href="{{ route('hrd.psikotest.monitor') }}" class="{{ request()->routeIs('hrd.psikotest.monitor*') ? 'active' : '' }}">
        <i class="bi bi-camera-video"></i> Monitor Psikotest
    </a>
</nav>

{{-- ── NOTIFIKASI WA ── --}}
<div class="sidebar-section">Notifikasi</div>
<nav class="sidebar-nav">
    <a href="{{ route('hrd.devices') }}" class="{{ request()->routeIs('hrd.devices*') ? 'active' : '' }}">
        <i class="bi bi-phone-fill"></i> Status WA Blast
        @php
            try {
                $waOn     = \App\Models\WaSetting::isEnabled();
                $deviceOk = \App\Models\Device::where('status', 'connected')->exists();
            } catch (\Exception $e) {
                $waOn = false; $deviceOk = false;
            }
        @endphp
        @if($waOn && $deviceOk)
            <span class="badge bg-success ms-auto" style="font-size:9px;padding:2px 6px">ON</span>
        @elseif($waOn && !$deviceOk)
            <span class="badge bg-warning ms-auto" style="font-size:9px;padding:2px 6px">!</span>
        @else
            <span class="badge bg-secondary ms-auto" style="font-size:9px;padding:2px 6px">OFF</span>
        @endif
    </a>
</nav>