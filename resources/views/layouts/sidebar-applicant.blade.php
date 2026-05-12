<div class="sidebar-section">Menu</div>
<nav class="sidebar-nav">
    <a href="{{ route('applicant.dashboard') }}" class="{{ request()->routeIs('applicant.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('applicant.profile') }}" class="{{ request()->routeIs('applicant.profile*') ? 'active' : '' }}"><i class="bi bi-person"></i> Profil Saya</a>
    <a href="{{ route('applicant.jobs') }}" class="{{ request()->routeIs('applicant.jobs*') ? 'active' : '' }}"><i class="bi bi-briefcase"></i> Lowongan</a>
    <a href="{{ route('applicant.applications') }}" class="{{ request()->routeIs('applicant.applications*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i> Lamaran Saya</a>
</nav>
