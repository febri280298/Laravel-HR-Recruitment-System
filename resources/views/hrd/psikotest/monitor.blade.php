@extends('layouts.app')
@section('title','Monitor Psikotest')
@section('page-title','Monitor Pengawasan Psikotest')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
    <div>
        <div style="font-size:15px;font-weight:700;color:#1E293B;">
            <i class="bi bi-camera-video-fill me-2" style="color:#2563EB;"></i>Live Monitor — Pengawasan Psikotest & Assessment
        </div>
        <div style="font-size:12.5px;color:#64748B;margin-top:2px;">
            Hanya menampilkan sesi yang <strong>sedang berjalan</strong>. Foto auto setiap 30 detik. Pelanggaran tercatat real-time.
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div id="refreshIndicator" style="display:flex;align-items:center;gap:6px;padding:6px 12px;border-radius:8px;background:#F0FDF4;border:1px solid #BBF7D0;font-size:11px;font-weight:600;color:#059669;">
            <div style="width:6px;height:6px;border-radius:50%;background:#10B981;animation:proctorPulse 2s infinite;"></div>
            Auto-refresh 15 detik
        </div>
    </div>
</div>

{{-- Stats per kategori --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div style="background:linear-gradient(135deg,#1E40AF,#2563EB);border-radius:14px;padding:16px 20px;color:#fff;display:flex;align-items:center;gap:14px;box-shadow:0 4px 14px rgba(37,99,235,.2);">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:22px;">📡</div>
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:rgba(255,255,255,.7);">Sedang Berjalan</div>
                <div style="font-size:26px;font-weight:800;line-height:1.1;" id="activeCount">{{ $stats['total'] }}</div>
                <div style="font-size:11.5px;color:rgba(255,255,255,.75);">kandidat sedang mengerjakan</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div style="background:linear-gradient(135deg,#9A3412,#D97706);border-radius:14px;padding:16px 20px;color:#fff;display:flex;align-items:center;gap:14px;box-shadow:0 4px 14px rgba(217,119,6,.2);">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:22px;">💼</div>
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:rgba(255,255,255,.7);">Staff Assessment</div>
                <div style="font-size:26px;font-weight:800;line-height:1.1;" id="activeStaff">{{ $stats['staff'] }}</div>
                <div style="font-size:11.5px;color:rgba(255,255,255,.75);">posisi Manager / Supervisor</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div style="background:linear-gradient(135deg,#0E7490,#0891B2);border-radius:14px;padding:16px 20px;color:#fff;display:flex;align-items:center;gap:14px;box-shadow:0 4px 14px rgba(8,145,178,.2);">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:22px;">👤</div>
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:rgba(255,255,255,.7);">Non-Staff Psikotest</div>
                <div style="font-size:26px;font-weight:800;line-height:1.1;" id="activeNonStaff">{{ $stats['non_staff'] }}</div>
                <div style="font-size:11.5px;color:rgba(255,255,255,.75);">posisi Operator / Non-Staff</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter pills --}}
<div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <span style="font-size:11.5px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:1px;">Tampilkan:</span>
    <button type="button" class="filter-pill active" data-filter="all" onclick="filterMonitor('all',this)" style="padding:5px 14px;border-radius:20px;font-size:12.5px;font-weight:600;background:#0F172A;color:#fff;border:1.5px solid #0F172A;cursor:pointer;">Semua ({{ $stats['total'] }})</button>
    <button type="button" class="filter-pill" data-filter="staff" onclick="filterMonitor('staff',this)" style="padding:5px 14px;border-radius:20px;font-size:12.5px;font-weight:600;background:#FED7AA;color:#9A3412;border:1.5px solid #FB923C;cursor:pointer;">💼 Staff ({{ $stats['staff'] }})</button>
    <button type="button" class="filter-pill" data-filter="non_staff" onclick="filterMonitor('non_staff',this)" style="padding:5px 14px;border-radius:20px;font-size:12.5px;font-weight:600;background:#BFDBFE;color:#1E40AF;border:1.5px solid #60A5FA;cursor:pointer;">👤 Non-Staff ({{ $stats['non_staff'] }})</button>
</div>

<style>
@keyframes proctorPulse { 0%,100%{opacity:1;} 50%{opacity:.4;} }
.proctor-card { background:#fff; border:1.5px solid #E2E8F0; border-radius:14px; overflow:hidden; transition:all .2s; cursor:pointer; position:relative; }
.proctor-card:hover { box-shadow:0 8px 24px rgba(0,0,0,.1); transform:translateY(-2px); }

/* Type-specific border + accent */
.proctor-card.type-staff { border-color:#FED7AA; }
.proctor-card.type-staff:hover { border-color:#D97706; box-shadow:0 8px 24px rgba(217,119,6,.18); }
.proctor-card.type-non-staff { border-color:#BFDBFE; }
.proctor-card.type-non-staff:hover { border-color:#2563EB; box-shadow:0 8px 24px rgba(37,99,235,.18); }

/* Type stripe accent at top */
.proctor-card::before {
    content:''; position:absolute; top:0; left:0; right:0; height:3px;
    background:#CBD5E1; z-index:2;
}
.proctor-card.type-staff::before    { background:linear-gradient(90deg,#9A3412,#D97706,#FB923C); }
.proctor-card.type-non-staff::before{ background:linear-gradient(90deg,#1E40AF,#2563EB,#0891B2); }

.proctor-snap { width:100%; aspect-ratio:4/3; object-fit:cover; background:#F1F5F9; display:block; }
.proctor-snap-placeholder { width:100%; aspect-ratio:4/3; background:#F8FAFC; display:flex; align-items:center; justify-content:center; color:#CBD5E1; font-size:36px; }
.proctor-info { padding:12px 14px; }
.proctor-name { font-size:13.5px; font-weight:700; color:#0F172A; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.proctor-job  { font-size:11px; color:#64748B; margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.proctor-pkg  { font-size:10.5px; color:#7C3AED; font-weight:600; margin-top:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.proctor-stats { display:flex; gap:6px; margin-top:8px; flex-wrap:wrap; }
.proctor-stat { font-size:10px; font-weight:700; padding:2px 8px; border-radius:20px; white-space:nowrap; }
.violation-0 { background:#D1FAE5; color:#065F46; }
.violation-low { background:#FEF3C7; color:#92400E; }
.violation-high { background:#FEE2E2; color:#DC2626; }

/* Staff/Non-Staff type badge — overlay di pojok kiri-atas snapshot */
.type-badge-overlay {
    position:absolute; top:8px; left:8px; z-index:3;
    padding:4px 10px; border-radius:20px;
    font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:1px;
    backdrop-filter:blur(6px);
    box-shadow:0 2px 8px rgba(0,0,0,.18);
    display:inline-flex; align-items:center; gap:4px;
}
.type-badge-overlay.staff     { background:rgba(217,119,6,.95); color:#fff; }
.type-badge-overlay.non-staff { background:rgba(37,99,235,.95); color:#fff; }
</style>

@if($activeSessions->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <div style="font-size:48px;margin-bottom:12px;">📭</div>
        <div style="font-size:15px;font-weight:600;color:#64748B;">Tidak ada sesi yang sedang berjalan</div>
        <div style="font-size:12.5px;color:#94A3B8;margin-top:4px;">Kandidat yang aktif mengerjakan Psikotest atau Assessment akan muncul di sini secara real-time</div>
    </div>
</div>
@else
<div id="monitorGrid" class="row g-3">
    @foreach($activeSessions as $item)
    @php
        $typeClass = $item['is_staff'] ? 'type-staff' : 'type-non-staff';
        $badgeClass = $item['is_staff'] ? 'staff' : 'non-staff';
        $badgeIcon = $item['is_staff'] ? '💼' : '👤';
        $badgeText = $item['is_staff'] ? 'STAFF' : 'NON-STAFF';
    @endphp
    <div class="col-xl-3 col-lg-4 col-md-6 monitor-item" data-session="{{ $item['session']->id }}" data-type="{{ $item['is_staff'] ? 'staff' : 'non_staff' }}">
        <div class="proctor-card {{ $typeClass }}" onclick="openTimeline({{ $item['session']->id }})">
            <div style="position:relative;">
                {{-- Type badge overlay --}}
                <span class="type-badge-overlay {{ $badgeClass }}">{{ $badgeIcon }} {{ $badgeText }}</span>

                @if($item['latest_snapshot'])
                <img src="{{ $item['latest_snapshot'] }}" class="proctor-snap" alt="snapshot" loading="lazy">
                @else
                <div class="proctor-snap-placeholder">
                    @if($item['camera_consent'])
                        <i class="bi bi-hourglass-split"></i>
                    @else
                        <i class="bi bi-camera-video-off"></i>
                    @endif
                </div>
                @endif
            </div>
            <div class="proctor-info">
                <div class="proctor-name">{{ $item['user']->name }}</div>
                <div class="proctor-job">{{ $item['job']->title ?? '-' }} · {{ $item['job']->company->short_name ?? $item['job']->company->name ?? '-' }}</div>
                @if(!empty($item['package']?->title))
                <div class="proctor-pkg">📋 {{ $item['package']->title }}</div>
                @endif
                <div class="proctor-stats">
                    @php $vc = $item['violation_count']; @endphp
                    <span class="proctor-stat {{ $vc===0 ? 'violation-0' : ($vc<=3 ? 'violation-low' : 'violation-high') }}">
                        {{ $vc === 0 ? 'Bersih' : $vc . ' pelanggaran' }}
                    </span>
                    <span class="proctor-stat" style="background:#DBEAFE;color:#1D4ED8;">{{ $item['snapshot_count'] }} foto</span>
                    @if($item['started_at'])
                    <span class="proctor-stat" style="background:#F1F5F9;color:#475569;">Mulai {{ \Carbon\Carbon::parse($item['started_at'])->format('H:i') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Timeline Modal --}}
<div id="tlBackdrop" onclick="closeTimeline()" style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.7);backdrop-filter:blur(8px);opacity:0;transition:opacity .3s;"></div>
<div id="tlPanel" style="display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(900px,96vw);max-height:90vh;background:#fff;border-radius:20px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;overflow:hidden;flex-direction:column;">
    <div style="padding:18px 24px 14px;background:linear-gradient(135deg,#1E3A5F,#2563EB);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
        <div>
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);">Timeline Pengawasan</div>
            <h4 id="tlTitle" style="font-size:17px;font-weight:800;color:#fff;margin:3px 0 0;"></h4>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            <span id="tlViolationBadge" style="background:rgba(255,255,255,.2);color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;"></span>
            <button onclick="closeTimeline()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;font-size:15px;">✕</button>
        </div>
    </div>
    <div style="overflow-y:auto;flex:1;padding:20px 24px;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:10px;">Snapshot (klik untuk perbesar)</div>
        <div id="tlSnapshots" style="display:flex;gap:8px;overflow-x:auto;padding-bottom:10px;margin-bottom:16px;"></div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:10px;">Log Aktivitas</div>
        <div id="tlLogs" style="display:flex;flex-direction:column;gap:4px;"></div>
    </div>
</div>

{{-- Full-size image overlay --}}
<div id="imgOverlay" onclick="this.style.display='none'" style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.9);cursor:zoom-out;display:none;align-items:center;justify-content:center;">
    <img id="imgFull" src="" style="max-width:95vw;max-height:95vh;border-radius:8px;">
</div>

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// ── Auto-refresh grid ───────────────────────────────────
function refreshMonitor() {
    fetch('{{ route("hrd.psikotest.monitor.active") }}', {
        headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(r => r.json())
    .then(data => {
        // Update headers
        const totalEl = document.getElementById('activeCount');
        const staffEl = document.getElementById('activeStaff');
        const nsEl    = document.getElementById('activeNonStaff');
        if (totalEl) totalEl.textContent = data.length;
        if (staffEl) staffEl.textContent = data.filter(d => d.is_staff).length;
        if (nsEl)    nsEl.textContent    = data.filter(d => !d.is_staff).length;

        // Sembunyikan card yg sudah tidak active (status berubah / expired)
        const activeIds = new Set(data.map(d => String(d.session_id)));
        document.querySelectorAll('.monitor-item').forEach(card => {
            if (!activeIds.has(card.dataset.session)) {
                card.style.transition = 'opacity .3s';
                card.style.opacity = '0';
                setTimeout(() => card.remove(), 320);
            }
        });

        data.forEach(item => {
            const card = document.querySelector(`[data-session="${item.session_id}"]`);
            if (!card) return;

            // Update snapshot image
            const img = card.querySelector('.proctor-snap');
            if (img && item.snapshot_url) {
                img.src = item.snapshot_url + '?t=' + Date.now();
            }

            // Update violation badge
            const stats = card.querySelector('.proctor-stats');
            if (stats) {
                const vc = item.violation_count;
                const cls = vc === 0 ? 'violation-0' : (vc <= 3 ? 'violation-low' : 'violation-high');
                const statEl = stats.querySelector('.proctor-stat');
                if (statEl) {
                    statEl.className = 'proctor-stat ' + cls;
                    statEl.textContent = vc === 0 ? 'Bersih' : vc + ' pelanggaran';
                }
            }
        });
    })
    .catch(() => {});
}
setInterval(refreshMonitor, 15000);

// ── Filter pills (Semua / Staff / Non-Staff) ────────────
function filterMonitor(type, btn) {
    document.querySelectorAll('.filter-pill').forEach(p => {
        p.classList.remove('active');
        // Reset to default style
        const f = p.dataset.filter;
        if (f === 'all')           { p.style.background='#F1F5F9'; p.style.color='#475569'; p.style.borderColor='#E2E8F0'; }
        else if (f === 'staff')    { p.style.background='#FED7AA'; p.style.color='#9A3412'; p.style.borderColor='#FB923C'; }
        else                       { p.style.background='#BFDBFE'; p.style.color='#1E40AF'; p.style.borderColor='#60A5FA'; }
    });
    btn.classList.add('active');
    if (type === 'all')           { btn.style.background='#0F172A'; btn.style.color='#fff'; btn.style.borderColor='#0F172A'; }
    else if (type === 'staff')    { btn.style.background='#D97706'; btn.style.color='#fff'; btn.style.borderColor='#9A3412'; }
    else                          { btn.style.background='#2563EB'; btn.style.color='#fff'; btn.style.borderColor='#1E40AF'; }

    document.querySelectorAll('.monitor-item').forEach(card => {
        const t = card.dataset.type;
        card.style.display = (type === 'all' || type === t) ? '' : 'none';
    });
}

// ── Timeline modal ──────────────────────────────────────
function openTimeline(sessionId) {
    const card = document.querySelector(`[data-session="${sessionId}"]`);
    const name = card?.querySelector('.proctor-name')?.textContent || '';
    document.getElementById('tlTitle').textContent = name;
    document.getElementById('tlSnapshots').innerHTML = '<div style="color:#94A3B8;font-size:12px;">Memuat...</div>';
    document.getElementById('tlLogs').innerHTML = '';

    const bd = document.getElementById('tlBackdrop');
    const pn = document.getElementById('tlPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.style.opacity = '1'; pn.style.opacity = '1';
        pn.style.transform = 'translate(-50%,-50%) scale(1)';
        pn.style.transition = 'opacity .35s ease, transform .4s cubic-bezier(.16,1,.3,1)';
    }));
    document.body.style.overflow = 'hidden';

    fetch('/hrd/psikotest/monitor/' + sessionId + '/timeline', {
        headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('tlViolationBadge').textContent = data.violation_count + ' pelanggaran';

        // Snapshots filmstrip
        const snapHtml = data.snapshots.length
            ? data.snapshots.map(s => `
                <div style="flex-shrink:0;width:120px;">
                    <img src="${s.url}" style="width:120px;height:90px;object-fit:cover;border-radius:8px;border:1.5px solid #E2E8F0;cursor:zoom-in;"
                         onclick="event.stopPropagation();document.getElementById('imgFull').src=this.src;document.getElementById('imgOverlay').style.display='flex';">
                    <div style="font-size:10px;color:#94A3B8;text-align:center;margin-top:3px;">${s.time}</div>
                </div>
            `).join('')
            : '<div style="color:#94A3B8;font-size:12px;">Belum ada snapshot</div>';
        document.getElementById('tlSnapshots').innerHTML = snapHtml;

        // Activity logs
        const eventLabels = {
            'tab_hidden':'Pindah tab','tab_visible':'Kembali ke tab','window_blur':'Blur window',
            'window_focus':'Focus window','copy_attempt':'Copy attempt','paste_attempt':'Paste attempt',
            'devtools_open':'Buka DevTools','screenshot_attempt':'Screenshot','camera_denied':'Kamera ditolak',
            'camera_error':'Error kamera','exam_started':'Mulai ujian','exam_submitted':'Submit jawaban'
        };
        const logHtml = data.logs.length
            ? data.logs.map(l => {
                const isV = l.violation;
                return `<div style="display:flex;align-items:center;gap:10px;padding:6px 10px;border-radius:8px;background:${isV?'#FEF2F2':'#F8FAFC'};border:1px solid ${isV?'#FECACA':'#F1F5F9'};">
                    <span style="font-size:12px;font-weight:600;color:${isV?'#DC2626':'#059669'};">${isV?'⚠️':'✓'}</span>
                    <span style="flex:1;font-size:12px;color:#475569;">${eventLabels[l.event]||l.event}</span>
                    <span style="font-size:11px;color:#94A3B8;">${l.time}</span>
                </div>`;
            }).join('')
            : '<div style="color:#94A3B8;font-size:12px;">Belum ada aktivitas</div>';
        document.getElementById('tlLogs').innerHTML = logHtml;
    })
    .catch(() => {
        document.getElementById('tlSnapshots').innerHTML = '<div style="color:#DC2626;font-size:12px;">Gagal memuat data</div>';
    });
}

function closeTimeline() {
    const bd = document.getElementById('tlBackdrop');
    const pn = document.getElementById('tlPanel');
    bd.style.opacity = '0'; pn.style.opacity = '0';
    pn.style.transform = 'translate(-50%,-56%) scale(.93)';
    setTimeout(() => {
        bd.style.display = 'none'; pn.style.display = 'none';
        pn.style.transition = ''; document.body.style.overflow = '';
    }, 300);
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeTimeline(); });
</script>
@endpush
@endsection
