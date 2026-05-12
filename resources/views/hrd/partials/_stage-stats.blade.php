{{-- Reusable stage statistics cards (5 metric).
     Usage:
       @include('hrd.partials._stage-stats', ['stats' => [
           ['Label', 'bi-icon-class', '#BG', '#FG', $count],
           ...
       ]])
--}}
<style>
.stage-stats-row { display:grid; grid-template-columns:repeat(5, 1fr); gap:14px; margin-bottom:24px; }
@media(max-width:1100px){ .stage-stats-row { grid-template-columns:repeat(3, 1fr); } }
@media(max-width:640px){  .stage-stats-row { grid-template-columns:repeat(2, 1fr); } }

.stage-stat-card {
    position:relative;
    background:#fff;
    border:1px solid #E2E8F0;
    border-radius:14px;
    padding:18px 18px 16px;
    overflow:hidden;
    transition:transform .25s cubic-bezier(.16,1,.3,1), box-shadow .25s ease, border-color .25s;
    will-change:transform;
}
.stage-stat-card::before {
    content:'';
    position:absolute; top:0; left:0; right:0; height:3px;
    background:var(--ssc-color,#94A3B8);
    opacity:.85;
}
.stage-stat-card::after {
    content:'';
    position:absolute; top:0; right:0; width:120px; height:120px;
    border-radius:50%;
    background:var(--ssc-bg, #F1F5F9);
    opacity:.55;
    transform:translate(35%, -35%);
    transition:transform .35s cubic-bezier(.16,1,.3,1), opacity .25s;
    pointer-events:none;
}
.stage-stat-card:hover {
    transform:translateY(-3px);
    box-shadow:0 12px 28px -10px rgba(15, 23, 42, .15), 0 4px 10px -2px rgba(15, 23, 42, .08);
    border-color:#CBD5E1;
}
.stage-stat-card:hover::after { transform:translate(28%, -28%) scale(1.08); opacity:.7; }

.stage-stat-icon {
    position:relative; z-index:1;
    width:38px; height:38px; border-radius:11px;
    display:inline-flex; align-items:center; justify-content:center;
    background:var(--ssc-bg, #F1F5F9);
    color:var(--ssc-color, #64748B);
    font-size:18px;
    margin-bottom:10px;
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.5);
}
.stage-stat-value {
    position:relative; z-index:1;
    font-family:'Sora','Plus Jakarta Sans',sans-serif;
    font-size:28px; font-weight:800;
    line-height:1.05;
    color:var(--ssc-color, #1E293B);
    letter-spacing:-.5px;
    margin:0 0 2px;
}
.stage-stat-label {
    position:relative; z-index:1;
    font-size:11.5px; font-weight:600;
    color:#64748B;
    letter-spacing:.2px;
    text-transform:uppercase;
}

@keyframes ssc-pop { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
.stage-stat-card { animation:ssc-pop .35s cubic-bezier(.16,1,.3,1) both; }
.stage-stat-card:nth-child(1) { animation-delay:.02s; }
.stage-stat-card:nth-child(2) { animation-delay:.06s; }
.stage-stat-card:nth-child(3) { animation-delay:.10s; }
.stage-stat-card:nth-child(4) { animation-delay:.14s; }
.stage-stat-card:nth-child(5) { animation-delay:.18s; }
</style>

<div class="stage-stats-row">
    @foreach($stats as $s)
    <div class="stage-stat-card" style="--ssc-bg:{{ $s[2] }};--ssc-color:{{ $s[3] }};">
        <span class="stage-stat-icon"><i class="bi {{ $s[1] }}"></i></span>
        <div class="stage-stat-value">{{ $s[4] }}</div>
        <div class="stage-stat-label">{{ $s[0] }}</div>
    </div>
    @endforeach
</div>
