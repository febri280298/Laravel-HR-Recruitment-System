<div class="dropdown">
    <button class="btn btn-sm position-relative" style="background:none;border:none;font-size:18px;color:#64748B;" data-bs-toggle="dropdown"><i class="bi bi-bell"></i>@if(auth()->user()->unreadNotifications()->count()>0)<span class="notif-dot"></span>@endif</button>
    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="width:300px;border-radius:12px;">
        <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between"><strong style="font-size:13px;">Notifikasi</strong><span class="badge bg-primary" style="font-size:10px;">{{ auth()->user()->unreadNotifications()->count() }}</span></div>
        @forelse(auth()->user()->notifications()->take(5)->get() as $notif)<a href="{{ $notif->action_url??'#' }}" class="dropdown-item py-2 px-3 {{ $notif->is_read?'':'bg-light' }}"><div style="font-size:12.5px;font-weight:{{ $notif->is_read?'400':'600' }};">{{ $notif->title }}</div><div style="font-size:11px;color:#64748B;">{{ $notif->created_at->diffForHumans() }}</div></a>@empty<div class="px-3 py-3 text-center" style="font-size:13px;color:#64748B;">Tidak ada notifikasi</div>@endforelse
    </div>
</div>
<div class="dropdown">
    <button class="btn btn-sm d-flex align-items-center gap-2" style="background:#F1F5F9;border:none;border-radius:20px;padding:6px 12px;" data-bs-toggle="dropdown">
        <div class="avatar" style="width:26px;height:26px;font-size:11px;">{{ substr(auth()->user()->name,0,1) }}</div>
        <span style="font-size:13px;font-weight:600;">{{ Str::limit(auth()->user()->name,20) }}</span>
        <i class="bi bi-chevron-down" style="font-size:10px;"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius:12px;">
        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><form action="{{ route('auth.logout') }}" method="POST">@csrf<button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form></li>
    </ul>
</div>
