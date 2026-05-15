{{-- ═══════════════════════════════════════════════════════════
     MODAL REVIEW KANDIDAT — STAFF PREMIUM
     ═══════════════════════════════════════════════════════════ --}}

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

/* ── OVERLAY ── */
#rv-backdrop {
    display:none;position:fixed;inset:0;z-index:9980;
    background:rgba(8,10,26,.72);
    backdrop-filter:blur(10px) saturate(1.5);
    -webkit-backdrop-filter:blur(10px) saturate(1.5);
    opacity:0;transition:opacity .35s ease;
    pointer-events:none;
}

/* ── PANEL ── */
#rv-panel {
    display:none;position:fixed;z-index:9985;
    top:50%;left:50%;
    transform:translate(-50%,-52%) scale(.92);
    width:min(860px,96vw);max-height:90vh;
    background:#F0F2F8;border-radius:20px;
    box-shadow:0 40px 100px rgba(0,0,0,.22),0 0 0 1px rgba(255,255,255,.08);
    opacity:0;flex-direction:column;overflow:hidden;
    font-family:'Inter',sans-serif;
    pointer-events:none;
}

/* ── ANIMATIONS ── */
@keyframes rvIn {
    0%   { opacity:0; transform:translate(-50%,-54%) scale(.88); }
    55%  { transform:translate(-50%,-50%) scale(1.015); }
    100% { opacity:1; transform:translate(-50%,-50%) scale(1); }
}
@keyframes rvOut {
    0%   { opacity:1; transform:translate(-50%,-50%) scale(1); }
    100% { opacity:0; transform:translate(-50%,-54%) scale(.9); }
}
.rv-entering { animation:rvIn .44s cubic-bezier(.16,1,.3,1) forwards; }
.rv-leaving  { animation:rvOut .22s ease forwards; }

/* ── HEADER ── */
.rv-header {
    background:linear-gradient(135deg,#1E3A8A 0%,#2563EB 40%,#6D28D9 100%);
    padding:22px 28px 20px;
    flex-shrink:0;position:relative;overflow:hidden;
}
.rv-header-orb1 { position:absolute;top:-50px;right:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none; }
.rv-header-orb2 { position:absolute;bottom:-40px;left:20%;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.05);pointer-events:none; }
.rv-header-orb3 { position:absolute;top:30%;right:25%;width:80px;height:80px;border-radius:50%;background:rgba(109,40,217,.2);pointer-events:none; }

.rv-avatar {
    width:64px;height:64px;border-radius:16px;
    background:rgba(255,255,255,.22);
    color:#fff;font-weight:800;font-size:26px;
    display:flex;align-items:center;justify-content:center;
    border:2px solid rgba(255,255,255,.35);
    flex-shrink:0;letter-spacing:-.5px;
    background-size:cover;background-position:center;
    overflow:hidden;
}
.rv-avatar.has-photo { cursor:zoom-in; }

/* ── BODY ── */
.rv-body {
    overflow-y:auto;flex:1;padding:20px 24px;
    display:flex;flex-direction:column;gap:14px;
    background:#F0F2F8;
}
.rv-body::-webkit-scrollbar { width:4px; }
.rv-body::-webkit-scrollbar-track { background:transparent; }
.rv-body::-webkit-scrollbar-thumb { background:#CBD5E1;border-radius:4px; }

/* ── CARDS ── */
.rv-card {
    background:#fff;border-radius:14px;padding:16px 18px;
    border:1px solid rgba(0,0,0,.06);
    box-shadow:0 1px 4px rgba(0,0,0,.04);
    transition:transform .2s ease,box-shadow .2s ease;
}
.rv-card:hover {
    transform:translateY(-2px);
    box-shadow:0 6px 20px rgba(0,0,0,.08);
}

.rv-card-title {
    font-size:10px;font-weight:800;text-transform:uppercase;
    letter-spacing:1.4px;color:#94A3B8;
    margin-bottom:12px;display:flex;align-items:center;gap:7px;
}
.rv-card-title-dot {
    width:6px;height:6px;border-radius:50%;flex-shrink:0;
}

/* ── INFO ROWS ── */
.rv-info-row {
    display:flex;align-items:center;gap:12px;
    padding:6px 0;border-bottom:1px solid #F8FAFC;
}
.rv-info-row:last-child { border-bottom:none;padding-bottom:0; }
.rv-info-icon {
    width:28px;height:28px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;
}
.rv-info-label { font-size:11.5px;color:#94A3B8;width:80px;flex-shrink:0; }
.rv-info-val   { font-size:13px;font-weight:600;color:#1E293B; }

/* ── SALARY ── */
.rv-salary {
    background:linear-gradient(135deg,#ECFDF5,#D1FAE5);
    border:1px solid #A7F3D0;border-radius:10px;
    padding:10px 14px;margin-top:8px;
    display:flex;align-items:center;gap:8px;
}
.rv-salary-val { font-size:16px;font-weight:800;color:#059669;letter-spacing:-.3px; }
.rv-salary-lbl { font-size:10.5px;color:#065F46;font-weight:600;margin-top:1px; }

/* ── EDU / EXP ── */
.rv-timeline-item {
    display:flex;justify-content:space-between;align-items:start;
    padding:10px 0;border-bottom:1px solid #F8FAFC;
}
.rv-timeline-item:last-child { border-bottom:none;padding-bottom:0; }
.rv-tl-school { font-size:13.5px;font-weight:700;color:#1E293B; }
.rv-tl-sub    { font-size:12px;color:#64748B;margin-top:2px; }
.rv-tl-year   { font-size:11.5px;color:#94A3B8;white-space:nowrap;padding-top:2px; }
.rv-tl-gpa    { font-size:12px;font-weight:700;color:#059669;margin-top:2px; }

/* ── SKILL BADGES ── */
.rv-skill-badge {
    display:inline-flex;align-items:center;gap:4px;
    padding:5px 12px;border-radius:20px;
    background:#EFF6FF;color:#1D4ED8;
    border:1px solid #BFDBFE;font-size:12px;font-weight:600;
    cursor:default;transition:all .2s;
}
.rv-skill-badge:hover {
    background:#2563EB;color:#fff;border-color:#2563EB;
    transform:translateY(-2px) scale(1.05);
    box-shadow:0 4px 12px rgba(37,99,235,.25);
}

/* ── DOC ITEM ── */
.rv-doc-item {
    display:flex;align-items:center;justify-content:space-between;
    padding:8px 0;border-bottom:1px solid #F8FAFC;
}
.rv-doc-item:last-child { border-bottom:none; }
.rv-doc-link {
    font-size:11.5px;color:#2563EB;font-weight:600;text-decoration:none;
    padding:3px 10px;border-radius:6px;border:1px solid #BFDBFE;
    transition:all .2s;
}
.rv-doc-link:hover { background:#2563EB;color:#fff; }

/* ── FOOTER BUTTONS ── */
.rv-footer {
    padding:14px 24px;background:#fff;border-top:1px solid #E5E9F0;
    display:flex;align-items:center;justify-content:flex-end;gap:10px;
    flex-shrink:0;
}
.rv-btn-close {
    padding:10px 20px;border-radius:10px;border:1.5px solid #E2E8F0;
    background:#fff;font-size:13px;font-weight:600;color:#64748B;
    cursor:pointer;transition:all .2s;font-family:'Inter',sans-serif;
}
.rv-btn-close:hover { background:#F8FAFC;border-color:#CBD5E1;color:#374151; }

.rv-btn-skip {
    padding:10px 18px;border-radius:10px;border:1.5px solid #FDE68A;
    background:#FFFBEB;color:#D97706;
    font-size:13px;font-weight:700;cursor:pointer;
    display:flex;align-items:center;gap:6px;
    transition:all .25s;font-family:'Inter',sans-serif;
    position:relative;overflow:hidden;
}
.rv-btn-skip:hover {
    background:#FEF3C7;border-color:#D97706;
    box-shadow:0 4px 14px rgba(217,119,6,.2);transform:translateY(-1px);
}

.rv-btn-input {
    padding:10px 22px;border-radius:10px;border:none;
    background:linear-gradient(135deg,#1E3A8A,#2563EB,#6D28D9);
    background-size:200% 100%;background-position:0% 0%;
    color:#fff;font-size:13px;font-weight:700;
    cursor:pointer;display:flex;align-items:center;gap:7px;
    box-shadow:0 4px 16px rgba(37,99,235,.35);
    transition:all .3s ease;font-family:'Inter',sans-serif;
    position:relative;overflow:hidden;
}
.rv-btn-input:hover {
    background-position:100% 0%;
    box-shadow:0 6px 24px rgba(109,40,217,.45);
    transform:translateY(-1px);
}
.rv-btn-input:active { transform:translateY(0); }

/* Ripple */
.ripple {
    position:absolute;border-radius:50%;
    background:rgba(255,255,255,.35);
    transform:scale(0);animation:rippleAnim .5s linear;
    pointer-events:none;
}
@keyframes rippleAnim { to { transform:scale(4);opacity:0; } }

/* ── COVER LETTER ── */
.rv-cover {
    background:#F8FAFC;border-radius:10px;
    border:1px solid #E2E8F0;padding:12px 14px;
    font-size:12.5px;color:#475569;line-height:1.7;
    margin-top:10px;
}
.rv-cover-label {
    font-size:10px;font-weight:700;text-transform:uppercase;
    letter-spacing:1px;color:#94A3B8;margin-bottom:6px;display:block;
}
</style>
@endpush

{{-- OVERLAY --}}
<div id="rv-backdrop" onclick="closeStaffReview()"></div>

{{-- Foto zoom overlay --}}
<div id="rvStaffPhotoZoom" onclick="this.style.display='none'" style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.92);align-items:center;justify-content:center;cursor:zoom-out;padding:20px;">
    <img id="rvStaffPhotoZoomImg" src="" alt="Foto kandidat" style="max-width:95vw;max-height:95vh;border-radius:14px;box-shadow:0 32px 80px rgba(0,0,0,.5);">
</div>

{{-- PANEL --}}
<div id="rv-panel">
    {{-- ── HEADER ── --}}
    <div class="rv-header">
        <div class="rv-header-orb1"></div>
        <div class="rv-header-orb2"></div>
        <div class="rv-header-orb3"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:16px;">
            {{-- Left: avatar + info --}}
            <div style="display:flex;align-items:center;gap:14px;">
                <div class="rv-avatar" id="rv-avatar" onclick="rvStaffOpenPhotoZoom()"></div>
                <div>
                    <div id="rv-tag" style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:2px;color:rgba(255,255,255,.55);margin-bottom:4px;">Staff · Review Kandidat</div>
                    <h4 id="rv-name" style="font-size:20px;font-weight:800;color:#fff;margin:0;letter-spacing:-.4px;line-height:1.2;"></h4>
                    <div id="rv-meta" style="font-size:12.5px;color:rgba(255,255,255,.65);margin-top:4px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;"></div>
                </div>
            </div>
            {{-- Right: action buttons + close --}}
            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                <button id="rv-skip-btn" onclick="openSkipFromStaffReview()"
                    style="padding:8px 14px;border-radius:10px;border:none;background:rgba(255,255,255,.14);color:rgba(255,255,255,.9);font-size:12.5px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;transition:all .2s;font-family:'Inter',sans-serif;position:relative;overflow:hidden;"
                    onmouseover="this.style.background='rgba(255,255,255,.22)'"
                    onmouseout="this.style.background='rgba(255,255,255,.14)'">
                    <i class="bi bi-skip-forward" style="font-size:12px;"></i> Lewati
                </button>
                <button id="rv-input-btn" onclick="openInputFromStaffReview()"
                    style="padding:9px 18px;border-radius:10px;border:none;background:rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;transition:all .25s;font-family:'Inter',sans-serif;position:relative;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.15);"
                    onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.boxShadow='0 4px 16px rgba(0,0,0,.2)'"
                    onmouseout="this.style.background='rgba(255,255,255,.2)';this.style.boxShadow='0 2px 8px rgba(0,0,0,.15)'">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Input Hasil
                </button>
                <button onclick="closeStaffReview()"
                    style="width:34px;height:34px;border-radius:50%;border:none;background:rgba(255,255,255,.15);color:#fff;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .22s;flex-shrink:0;"
                    onmouseover="this.style.background='rgba(255,255,255,.28)';this.style.transform='rotate(90deg)'"
                    onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform=''">✕</button>
            </div>
        </div>
    </div>

    {{-- ── BODY ── --}}
    <div class="rv-body">
        {{-- Row 1: Data Pribadi + Posisi --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            {{-- Data Pribadi --}}
            <div class="rv-card">
                <div class="rv-card-title">
                    <span class="rv-card-title-dot" style="background:#3B82F6;"></span>
                    👤 Data Pribadi
                </div>
                <div id="rv-info-rows"></div>
            </div>
            {{-- Posisi + Cover Letter --}}
            <div class="rv-card">
                <div class="rv-card-title">
                    <span class="rv-card-title-dot" style="background:#8B5CF6;"></span>
                    💼 Posisi Dilamar
                </div>
                <div id="rv-job-info"></div>
                <div id="rv-cover" class="rv-cover" style="display:none;"></div>
            </div>
        </div>

        {{-- Row 2: Pendidikan --}}
        <div class="rv-card">
            <div class="rv-card-title">
                <span class="rv-card-title-dot" style="background:#F59E0B;"></span>
                🎓 Riwayat Pendidikan
            </div>
            <div id="rv-edu"></div>
        </div>

        {{-- Row 3: Pengalaman --}}
        <div class="rv-card">
            <div class="rv-card-title">
                <span class="rv-card-title-dot" style="background:#10B981;"></span>
                🏢 Pengalaman Kerja
            </div>
            <div id="rv-exp"></div>
        </div>

        {{-- Row 4: Skill + Dokumen --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div class="rv-card">
                <div class="rv-card-title">
                    <span class="rv-card-title-dot" style="background:#6366F1;"></span>
                    ⚡ Skill
                </div>
                <div id="rv-skills" style="display:flex;flex-wrap:wrap;gap:7px;"></div>
            </div>
            <div class="rv-card">
                <div class="rv-card-title">
                    <span class="rv-card-title-dot" style="background:#EC4899;"></span>
                    📎 Dokumen
                </div>
                <div id="rv-docs"></div>
            </div>
        </div>
    </div>

    {{-- ── FOOTER ── --}}
    <div class="rv-footer">
        <button onclick="closeStaffReview()" class="rv-btn-close">Tutup</button>
        <button onclick="openSkipFromStaffReview()" class="rv-btn-skip" id="rv-footer-skip">
            <i class="bi bi-skip-forward" style="font-size:12px;"></i> Lewati Tahap
        </button>
        <button onclick="openInputFromStaffReview()" class="rv-btn-input" id="rv-footer-input">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Input Hasil
        </button>
    </div>
</div>

@once
@push('scripts')
<script>
let _rvStaffCurrentId  = null;
let _rvStaffStage      = null;
let _rvStaffStageLabel = null;
let _rvStaffInputFn    = null;

// Ripple effect
function addRipple(btn, e) {
    const r = btn.getBoundingClientRect();
    const size = Math.max(r.width, r.height);
    const span = document.createElement('span');
    span.className = 'ripple';
    span.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-r.left-size/2}px;top:${e.clientY-r.top-size/2}px`;
    btn.appendChild(span);
    span.addEventListener('animationend', ()=>span.remove());
}

function openStaffReview(appId, stage, stageLabel, inputFnName) {
    const d = window._reviewData[appId];
    if (!d) return;
    _rvStaffCurrentId  = appId;
    _rvStaffStage      = stage;
    _rvStaffStageLabel = stageLabel;
    _rvStaffInputFn    = inputFnName;

    // Avatar — pakai foto kalau ada, fallback inisial
    const av = document.getElementById('rv-avatar');
    if (d.photo) {
        av.style.backgroundImage = `url("${d.photo}")`;
        av.textContent = '';
        av.dataset.photoUrl = d.photo;
        av.classList.add('has-photo');
    } else {
        av.style.backgroundImage = 'none';
        av.textContent = d.name.charAt(0).toUpperCase();
        av.dataset.photoUrl = '';
        av.classList.remove('has-photo');
    }

    // Name & meta
    document.getElementById('rv-name').textContent = d.name;
    document.getElementById('rv-tag').textContent  = 'Staff · ' + stageLabel;
    document.getElementById('rv-meta').innerHTML   =
        `<span style="display:flex;align-items:center;gap:4px;"><i class="bi bi-envelope" style="font-size:11px;"></i>${d.email}</span>` +
        (d.phone && d.phone!=='-' ? `<span style="opacity:.5;">·</span><span style="display:flex;align-items:center;gap:4px;"><i class="bi bi-phone" style="font-size:11px;"></i>${d.phone}</span>` : '');

    // Data pribadi
    document.getElementById('rv-info-rows').innerHTML = [
        ['bi-telephone','#3B82F6','Telepon', d.phone||'-'],
        ['bi-geo-alt','#10B981','TTL', (d.birth_place?d.birth_place+', ':'')+d.birth_date],
        ['bi-person','#8B5CF6','Kelamin', d.gender==='male'?'Laki-laki':d.gender==='female'?'Perempuan':d.gender||'-'],
        ['bi-calendar3','#F59E0B','Lamar', d.applied],
    ].map(([icon,color,label,val])=>`
        <div class="rv-info-row">
            <div class="rv-info-icon" style="background:${color}18;">
                <i class="bi ${icon}" style="color:${color};font-size:12px;"></i>
            </div>
            <span class="rv-info-label">${label}</span>
            <span class="rv-info-val">${val}</span>
        </div>`).join('');

    // Posisi
    document.getElementById('rv-job-info').innerHTML = `
        <div style="font-size:17px;font-weight:800;color:#0F172A;margin-bottom:4px;letter-spacing:-.3px;">${d.job}</div>
        <div style="font-size:12.5px;color:#64748B;">${d.dept}${d.location?' · '+d.location:''}</div>
        ${d.salary_min!=='0'?`<div class="rv-salary"><div><div class="rv-salary-val">Rp ${d.salary_min} – ${d.salary_max}</div><div class="rv-salary-lbl">per bulan</div></div></div>`:''}`;

    // Cover letter
    const cv = document.getElementById('rv-cover');
    if(d.cover){ cv.style.display='block'; cv.innerHTML=`<span class="rv-cover-label">Cover Letter</span>${d.cover}`; }
    else cv.style.display='none';

    // Pendidikan
    document.getElementById('rv-edu').innerHTML = d.education.length
        ? d.education.map(e=>`
            <div class="rv-timeline-item">
                <div>
                    <div class="rv-tl-school">${e.school}</div>
                    <div class="rv-tl-sub">${e.level} — ${e.major}</div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div class="rv-tl-year">Lulus ${e.year}</div>
                    ${e.gpa?`<div class="rv-tl-gpa">IPK ${e.gpa}</div>`:''}
                </div>
            </div>`).join('')
        : '<div style="color:#94A3B8;font-size:13px;text-align:center;padding:12px 0;">Belum ada data pendidikan</div>';

    // Pengalaman
    document.getElementById('rv-exp').innerHTML = d.experience.length
        ? d.experience.map(e=>`
            <div class="rv-timeline-item">
                <div>
                    <div class="rv-tl-school">${e.position}</div>
                    <div class="rv-tl-sub" style="color:#2563EB;font-weight:600;">${e.company}</div>
                    ${e.desc?`<div style="font-size:12px;color:#64748B;margin-top:4px;line-height:1.6;">${e.desc.substring(0,120)}${e.desc.length>120?'…':''}</div>`:''}
                </div>
                <div class="rv-tl-year">${e.start} — ${e.end}</div>
            </div>`).join('')
        : '<div style="color:#94A3B8;font-size:13px;text-align:center;padding:12px 0;">Fresh graduate</div>';

    // Skill
    document.getElementById('rv-skills').innerHTML = d.skills.length
        ? d.skills.map(s=>`<span class="rv-skill-badge"><i class="bi bi-lightning-charge-fill" style="font-size:10px;"></i>${s}</span>`).join('')
        : '<span style="color:#94A3B8;font-size:13px;">Belum ada skill tercatat</span>';

    // Dokumen
    document.getElementById('rv-docs').innerHTML = d.docs.length
        ? d.docs.map(doc=>`
            <div class="rv-doc-item">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:28px;height:28px;border-radius:7px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-file-earmark-text" style="color:#2563EB;font-size:13px;"></i>
                    </div>
                    <span style="font-size:13px;font-weight:500;color:#374151;">${doc.name}</span>
                </div>
                ${doc.url?`<a href="${doc.url}" target="_blank" rel="noopener" class="rv-doc-link">Lihat →</a>`:''}
            </div>`).join('')
        : '<div style="color:#94A3B8;font-size:13px;text-align:center;padding:12px 0;">Belum ada dokumen</div>';

    // Show modal with animation
    const bd = document.getElementById('rv-backdrop');
    const pn = document.getElementById('rv-panel');
    bd.style.display = 'block'; bd.style.pointerEvents = 'auto';
    pn.style.display = 'flex'; pn.style.flexDirection = 'column';
    pn.style.pointerEvents = 'auto';
    pn.classList.remove('rv-leaving');
    requestAnimationFrame(()=>requestAnimationFrame(()=>{
        bd.style.opacity = '1';
        pn.classList.add('rv-entering');
    }));
    document.body.style.overflow = 'hidden';
}

function closeStaffReview() {
    const bd = document.getElementById('rv-backdrop');
    const pn = document.getElementById('rv-panel');
    bd.style.opacity = '0'; bd.style.pointerEvents = 'none';
    pn.style.pointerEvents = 'none';
    pn.classList.remove('rv-entering');
    pn.classList.add('rv-leaving');
    setTimeout(()=>{
        bd.style.display = 'none';
        pn.style.display = 'none';
        pn.classList.remove('rv-leaving');
        document.body.style.overflow = '';
    }, 240);
}

function openInputFromStaffReview() {
    if(!_rvStaffCurrentId) return;
    const d = window._reviewData[_rvStaffCurrentId];
    closeStaffReview();
    setTimeout(()=>{
        if(_rvStaffInputFn && window[_rvStaffInputFn])
            window[_rvStaffInputFn](_rvStaffCurrentId, d.name, d.job);
    }, 260);
}

function openSkipFromStaffReview() {
    if(!_rvStaffCurrentId) return;
    const d = window._reviewData[_rvStaffCurrentId];
    closeStaffReview();
    setTimeout(()=>openStaffSkip(_rvStaffCurrentId, d.name, _rvStaffStage, _rvStaffStageLabel), 260);
}

// Ripple on footer buttons
document.addEventListener('DOMContentLoaded', ()=>{
    ['rv-footer-skip','rv-footer-input','rv-input-btn','rv-skip-btn'].forEach(id=>{
        const el = document.getElementById(id);
        if(el) el.addEventListener('click', e=>addRipple(el,e));
    });
});

function rvStaffOpenPhotoZoom() {
    const url = document.getElementById('rv-avatar')?.dataset?.photoUrl;
    if (!url) return;
    document.getElementById('rvStaffPhotoZoomImg').src = url;
    document.getElementById('rvStaffPhotoZoom').style.display = 'flex';
}

document.addEventListener('keydown', e=>{
    if(e.key==='Escape'){
        closeStaffReview();
        const z = document.getElementById('rvStaffPhotoZoom'); if(z) z.style.display='none';
    }
});
</script>
@endpush
@endonce
