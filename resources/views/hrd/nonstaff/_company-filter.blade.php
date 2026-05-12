{{-- Filter elegan dengan dropdown trigger + menu floating.
     Active filter ditampilkan langsung di trigger button.
     $categoryCounts (opsional) di-pass dari controller utk count akurat per tahap. --}}
@if((isset($companies) && $companies->count() > 0) || (isset($categories) && $categories->count() > 0))
@php
    $activeCompany  = request('company_id');
    $activeCategory = request('category_id');
    $activeC = isset($companies) ? $companies->firstWhere('id', $activeCompany) : null;
    $activeCat = isset($categories) ? $categories->firstWhere('id', $activeCategory) : null;
    $activeCount = ($activeCompany ? 1 : 0) + ($activeCategory ? 1 : 0);

    $catIcons = [
        'engineering-it'        => '💻',
        'finance-accounting'    => '💰',
        'marketing-creative'    => '📣',
        'operations-logistics'  => '⚙️',
        'human-resources'       => '👥',
        'legal-compliance'      => '⚖️',
    ];
    $catCounts = collect();
    $totalAll  = 0;
    if (isset($categories) && $categories->count() > 0) {
        if (isset($categoryCounts)) {
            $catCounts = collect($categoryCounts);
        } else {
            $posType = request()->routeIs('hrd.staff.*') ? 'staff' : 'non_staff';
            $catCounts = \App\Models\Application::query()
                ->join('job_positions','applications.job_position_id','=','job_positions.id')
                ->where('applications.status','applied')
                ->where('job_positions.position_type',$posType)
                ->whereNull('job_positions.deleted_at')
                ->when($activeCompany, fn($q) => $q->where('job_positions.company_id', $activeCompany))
                ->selectRaw('job_positions.category_id, COUNT(*) as total')
                ->groupBy('job_positions.category_id')
                ->pluck('total','job_positions.category_id');
        }
        $totalAll = $catCounts->sum();
    }
@endphp

<style>
.flt-bar { display:flex; align-items:center; gap:8px; margin-bottom:16px; flex-wrap:wrap; }
.flt-dropdown { position:relative; }

.flt-trigger {
    display:inline-flex; align-items:center; gap:8px; padding:7px 12px 7px 11px;
    background:#fff; border:1.5px solid #E2E8F0; border-radius:11px;
    font-size:12.5px; font-weight:600; color:#475569; cursor:pointer;
    transition:all .15s ease; font-family:inherit; line-height:1.2;
}
.flt-trigger:hover { border-color:#CBD5E1; background:#F8FAFC; color:#1E293B; }
.flt-trigger.is-active {
    background:#EFF6FF; border-color:#93C5FD; color:#1D4ED8;
    box-shadow:0 0 0 3px rgba(59,130,246,.08);
}
.flt-trigger .flt-icon { font-size:13px; line-height:1; }
.flt-trigger .flt-chev { font-size:10px; opacity:.55; transition:transform .2s ease; margin-left:2px; }
.flt-trigger[aria-expanded="true"] .flt-chev { transform:rotate(180deg); opacity:.85; }
.flt-trigger .flt-pill {
    background:#DBEAFE; color:#1D4ED8; padding:1px 7px; border-radius:8px;
    font-size:10px; font-weight:800; margin-left:2px;
}

.flt-menu {
    position:absolute; top:calc(100% + 6px); left:0; min-width:230px; max-width:320px;
    background:#fff; border:1.5px solid #E2E8F0; border-radius:14px; padding:5px;
    box-shadow:0 12px 36px rgba(15,23,42,.10), 0 2px 8px rgba(15,23,42,.04);
    z-index:60; display:none; max-height:380px; overflow-y:auto;
}
.flt-menu.show { display:block; animation:fltFade .16s ease; }
@keyframes fltFade { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:none} }

.flt-section { padding:9px 12px 5px; font-size:9.5px; font-weight:800;
    text-transform:uppercase; letter-spacing:1.2px; color:#94A3B8; }

.flt-option {
    display:flex; align-items:center; justify-content:space-between; gap:10px;
    padding:8px 11px; border-radius:9px; text-decoration:none; color:#334155;
    font-size:13px; font-weight:500; transition:background .12s;
}
.flt-option:hover { background:#F1F5F9; color:#0F172A; }
.flt-option.is-active { background:#EFF6FF; color:#1D4ED8; font-weight:700; }
.flt-option .flt-opt-left { display:flex; align-items:center; gap:9px; min-width:0; }
.flt-option .flt-opt-emoji { font-size:14px; flex-shrink:0; }
.flt-option .flt-opt-name { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.flt-option .flt-opt-count {
    background:#F1F5F9; color:#64748B; padding:1px 8px; border-radius:10px;
    font-size:10.5px; font-weight:700; flex-shrink:0;
}
.flt-option.is-active .flt-opt-count { background:#DBEAFE; color:#1D4ED8; }
.flt-option .flt-check { color:#2563EB; font-size:14px; flex-shrink:0; }
.flt-option.is-dim { opacity:.5; }

.flt-divider { height:1px; background:#F1F5F9; margin:5px 4px; }

.flt-reset {
    display:inline-flex; align-items:center; gap:5px; padding:7px 10px;
    background:transparent; color:#94A3B8; font-size:12px; font-weight:600;
    text-decoration:none; border-radius:8px; border:1.5px dashed transparent;
    transition:all .15s;
}
.flt-reset:hover { color:#DC2626; background:#FEF2F2; border-color:#FECACA; }

.flt-summary {
    font-size:11.5px; color:#94A3B8; font-weight:500; padding:0 4px;
}
.flt-summary strong { color:#475569; font-weight:700; }
</style>

<div class="flt-bar">

    {{-- ── Trigger: Perusahaan ── --}}
    @if(isset($companies) && $companies->count() > 0)
    <div class="flt-dropdown">
        <button type="button" class="flt-trigger {{ $activeCompany ? 'is-active' : '' }}"
                onclick="fltToggle(this, event)" aria-expanded="false" aria-haspopup="true">
            <span class="flt-icon">🏢</span>
            <span>{{ $activeC?->short_name ?? $activeC?->name ?? 'Perusahaan' }}</span>
            <i class="bi bi-chevron-down flt-chev"></i>
        </button>
        <div class="flt-menu">
            <div class="flt-section">Filter Perusahaan</div>
            <a href="{{ request()->fullUrlWithoutQuery(['company_id','page']) }}"
               class="flt-option {{ !$activeCompany ? 'is-active' : '' }}">
                <div class="flt-opt-left">
                    <span class="flt-opt-emoji">🏢</span>
                    <span class="flt-opt-name">Semua Perusahaan</span>
                </div>
                @if(!$activeCompany)<i class="bi bi-check2 flt-check"></i>@endif
            </a>
            @foreach($companies as $c)
            @php $isActive = $activeCompany == $c->id; @endphp
            <a href="{{ request()->fullUrlWithQuery(['company_id' => $c->id, 'page' => 1]) }}"
               class="flt-option {{ $isActive ? 'is-active' : '' }}">
                <div class="flt-opt-left">
                    <span class="flt-opt-emoji">{{ $c->code === 'BTC' ? '🔵' : ($c->code === 'BTP' ? '🟢' : ($c->code === 'RIM' ? '🟣' : '⚪')) }}</span>
                    <span class="flt-opt-name">{{ $c->name }}</span>
                </div>
                @if($isActive)<i class="bi bi-check2 flt-check"></i>@endif
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Trigger: Kategori ── --}}
    @if(isset($categories) && $categories->count() > 0)
    <div class="flt-dropdown">
        <button type="button" class="flt-trigger {{ $activeCategory ? 'is-active' : '' }}"
                onclick="fltToggle(this, event)" aria-expanded="false" aria-haspopup="true">
            <span class="flt-icon">{{ $activeCat ? ($catIcons[$activeCat->slug] ?? '📁') : '📋' }}</span>
            <span>{{ $activeCat?->name ?? 'Kategori' }}</span>
            @if($activeCat)
                <span class="flt-pill">{{ $catCounts[$activeCat->id] ?? 0 }}</span>
            @endif
            <i class="bi bi-chevron-down flt-chev"></i>
        </button>
        <div class="flt-menu">
            <div class="flt-section">Filter Kategori Lowongan</div>
            <a href="{{ request()->fullUrlWithoutQuery(['category_id','page']) }}"
               class="flt-option {{ !$activeCategory ? 'is-active' : '' }}">
                <div class="flt-opt-left">
                    <span class="flt-opt-emoji">📋</span>
                    <span class="flt-opt-name">Semua Kategori</span>
                </div>
                <span class="flt-opt-count">{{ $totalAll }}</span>
                @if(!$activeCategory)<i class="bi bi-check2 flt-check"></i>@endif
            </a>
            <div class="flt-divider"></div>
            @foreach($categories as $cat)
            @php
                $isActive = $activeCategory == $cat->id;
                $count = $catCounts[$cat->id] ?? 0;
                $icon = $catIcons[$cat->slug] ?? '📁';
            @endphp
            <a href="{{ request()->fullUrlWithQuery(['category_id' => $cat->id, 'page' => 1]) }}"
               class="flt-option {{ $isActive ? 'is-active' : '' }} {{ $count == 0 && !$isActive ? 'is-dim' : '' }}">
                <div class="flt-opt-left">
                    <span class="flt-opt-emoji">{{ $icon }}</span>
                    <span class="flt-opt-name">{{ $cat->name }}</span>
                </div>
                <span class="flt-opt-count">{{ $count }}</span>
                @if($isActive)<i class="bi bi-check2 flt-check"></i>@endif
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Reset (hanya muncul kalau ada filter aktif) ── --}}
    @if($activeCount > 0)
    <a href="{{ request()->fullUrlWithoutQuery(['company_id','category_id','page']) }}" class="flt-reset" title="Hapus semua filter">
        <i class="bi bi-x-lg"></i> Hapus filter
    </a>
    <span class="flt-summary"><strong>{{ $activeCount }}</strong> filter aktif</span>
    @endif

</div>

@once
<script>
function fltToggle(btn, evt) {
    if (evt) evt.stopPropagation();
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('show');
    document.querySelectorAll('.flt-menu.show').forEach(m => {
        m.classList.remove('show');
        const t = m.previousElementSibling;
        if (t && t.classList.contains('flt-trigger')) t.setAttribute('aria-expanded','false');
    });
    if (!isOpen) {
        menu.classList.add('show');
        btn.setAttribute('aria-expanded','true');
    }
}
document.addEventListener('click', function(e) {
    if (e.target.closest('.flt-dropdown')) return;
    document.querySelectorAll('.flt-menu.show').forEach(m => {
        m.classList.remove('show');
        const t = m.previousElementSibling;
        if (t && t.classList.contains('flt-trigger')) t.setAttribute('aria-expanded','false');
    });
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.flt-menu.show').forEach(m => {
            m.classList.remove('show');
            const t = m.previousElementSibling;
            if (t && t.classList.contains('flt-trigger')) t.setAttribute('aria-expanded','false');
        });
    }
});
</script>
@endonce
@endif
