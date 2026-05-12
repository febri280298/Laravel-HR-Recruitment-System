{{-- ═══════════════════════════════════════════════════════
     BASE ANIMATED MODAL ENGINE
     Params: id, title, emoji, gradient (CSS), step (0-5)
═══════════════════════════════════════════════════════ --}}
@once
@push('styles')
<style>
/* ── Shared modal animations ── */
@keyframes amBounceIn {
    0%   { transform:translate(-50%,-60%) scale(.88); opacity:0 }
    60%  { transform:translate(-50%,-50%) scale(1.025) }
    100% { transform:translate(-50%,-50%) scale(1); opacity:1 }
}
@keyframes amSlideOut {
    0%   { transform:translate(-50%,-50%) scale(1); opacity:1 }
    100% { transform:translate(-50%,-58%) scale(.93); opacity:0 }
}
@keyframes amSpin { to { transform:rotate(360deg) } }
@keyframes amPulse {
    0%   { box-shadow: 0 0 0 0 rgba(37,99,235,.4) }
    70%  { box-shadow: 0 0 0 9px rgba(37,99,235,0) }
    100% { box-shadow: 0 0 0 0 rgba(37,99,235,0) }
}
@keyframes amShake {
    0%,100% { transform:translateX(0) }
    20%,60% { transform:translateX(-6px) }
    40%,80% { transform:translateX(6px) }
}
.am-panel        { display:none; position:fixed; z-index:9999; top:50%; left:50%; transform:translate(-50%,-60%) scale(.94); width:min(500px,95vw); background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.18); opacity:0; transition:opacity .3s ease, transform .35s cubic-bezier(.16,1,.3,1); overflow:hidden; }
.am-overlay      { display:none; position:fixed; inset:0; z-index:9998; background:rgba(15,23,42,.55); backdrop-filter:blur(5px); opacity:0; transition:opacity .3s ease; }
.am-open         { animation:amBounceIn .38s cubic-bezier(.16,1,.3,1) forwards !important; }
.am-closing      { animation:amSlideOut .25s ease forwards !important; }
.am-option       { display:flex;flex-direction:column;align-items:center;padding:13px 8px;border-radius:14px;border:2px solid #E5E7EB;cursor:pointer;transition:all .2s cubic-bezier(.16,1,.3,1);background:#FAFAFA;user-select:none; }
.am-option:hover { border-color:#CBD5E1; }
.am-option.picked { transform:scale(1.05); box-shadow:0 6px 20px rgba(0,0,0,.1); animation:amPulse .55s ease; }
.am-option.shake  { animation:amShake .35s ease; }
.am-textarea     { width:100%;border:1.5px solid #E2E8F0;border-radius:12px;padding:12px 14px;font-size:13.5px;font-family:inherit;resize:none;transition:border-color .2s,box-shadow .2s;outline:none;color:#1E293B; }
.am-textarea:focus { border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.am-btn-cancel   { flex:1;padding:11px;border-radius:12px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:600;color:#64748B;cursor:pointer;transition:background .2s; }
.am-btn-cancel:hover { background:#F8FAFC; }
.am-btn-submit   { flex:2;padding:11px;border-radius:12px;border:none;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px; }
.am-btn-submit:hover { transform:translateY(-1px); }
</style>
@endpush
@push('scripts')
<script>
window._AM = {};

function amOpen(id) {
    const cfg = window._AM[id];
    if (!cfg) return;
    const overlay = document.getElementById('am-overlay-'+id);
    const panel   = document.getElementById('am-panel-'+id);
    overlay.style.display = 'block';
    panel.style.display   = 'block';
    panel.classList.remove('am-closing');
    requestAnimationFrame(() => {
        overlay.style.opacity = '1';
        panel.classList.add('am-open');
    });
    document.body.style.overflow = 'hidden';
}

function amClose(id) {
    const overlay = document.getElementById('am-overlay-'+id);
    const panel   = document.getElementById('am-panel-'+id);
    if (!panel) return;
    overlay.style.opacity = '0';
    panel.classList.remove('am-open');
    panel.classList.add('am-closing');
    setTimeout(() => {
        overlay.style.display = 'none';
        panel.style.display   = 'none';
        panel.classList.remove('am-closing');
        document.body.style.overflow = '';
    }, 260);
}

function amPickOption(modalId, val) {
    const cfg = window._AM[modalId];
    if (!cfg) return;
    // reset all
    cfg.options.forEach(o => {
        const el = document.getElementById('am-opt-'+modalId+'-'+o.val);
        if (el) {
            el.classList.remove('picked');
            el.style.borderColor = '#E5E7EB';
            el.style.background  = '#FAFAFA';
            el.querySelector('input').checked = false;
        }
    });
    // pick selected
    const sel = cfg.options.find(o => o.val === val);
    const el  = document.getElementById('am-opt-'+modalId+'-'+val);
    if (el && sel) {
        el.classList.add('picked');
        el.style.borderColor = sel.border;
        el.style.background  = sel.bg;
        el.querySelector('input').checked = true;
        cfg.picked = val;
        // Update button gradient
        const btn = document.getElementById('am-submit-'+modalId);
        if (btn && sel.gradient) {
            btn.style.background  = sel.gradient;
            btn.style.boxShadow   = sel.shadow || '0 4px 14px rgba(0,0,0,.2)';
        }
    }
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        Object.keys(window._AM).forEach(id => {
            const panel = document.getElementById('am-panel-'+id);
            if (panel && panel.style.display !== 'none') amClose(id);
        });
    }
});
</script>
@endpush
@endonce
