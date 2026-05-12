{{--
   Shared confirm/prompt modals — replace browser-default confirm()/prompt().
   Usage (JS, anywhere):
     window.appConfirm({ title, body, confirmText, confirmStyle: 'primary'|'danger'|'warning'|'success', icon, onConfirm })
     window.appPrompt ({ title, body, label, placeholder, minLength, confirmText, confirmStyle, icon, onConfirm })
   Both functions return a Promise that resolves when user confirms (also fires onConfirm if provided),
   or rejects (silent) on cancel.
--}}
@once
<style>
#appMd-bd {
    display:none;position:fixed;inset:0;z-index:99990;
    background:rgba(8,12,30,.65);backdrop-filter:blur(6px);
    opacity:0;transition:opacity .25s ease;
}
#appMd-pn {
    display:none;position:fixed;z-index:99995;
    top:50%;left:50%;
    transform:translate(-50%,-54%) scale(.93);
    width:min(440px,94vw);background:#fff;
    border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.22);
    opacity:0;overflow:hidden;
    font-family:'Inter','Plus Jakarta Sans',sans-serif;
}
.appMd-head {
    padding:18px 22px 14px;color:#fff;position:relative;
    background:linear-gradient(135deg,#1E40AF,#2563EB);
}
.appMd-head.danger  { background:linear-gradient(135deg,#991B1B,#DC2626); }
.appMd-head.warning { background:linear-gradient(135deg,#B45309,#D97706); }
.appMd-head.success { background:linear-gradient(135deg,#065F46,#059669); }

.appMd-head-tag   { font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.65); }
.appMd-head-title { font-size:16px;font-weight:800;color:#fff;margin:3px 0 0;letter-spacing:-.2px;line-height:1.3; }
.appMd-head-icon  { position:absolute;top:14px;right:54px;font-size:22px;opacity:.35; }
.appMd-head-x {
    position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;
    background:rgba(255,255,255,.18);border:none;color:#fff;cursor:pointer;font-size:14px;
    display:flex;align-items:center;justify-content:center;transition:all .2s;
}
.appMd-head-x:hover { background:rgba(255,255,255,.28);transform:rotate(90deg); }

.appMd-body { padding:18px 22px 6px;font-size:13.5px;color:#374151;line-height:1.6; }
.appMd-body strong { color:#0F172A; }

.appMd-input-wrap { padding:6px 22px 4px; }
.appMd-input-label { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#94A3B8;display:block;margin-bottom:6px; }
.appMd-input {
    width:100%;border:1.5px solid #E2E8F0;border-radius:10px;
    padding:10px 12px;font-size:13.5px;color:#1E293B;
    outline:none;resize:vertical;min-height:80px;
    font-family:'Inter','Plus Jakarta Sans',sans-serif;
    transition:border-color .2s,box-shadow .2s;
}
.appMd-input:focus { border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,.12); }
.appMd-input.error { border-color:#DC2626;box-shadow:0 0 0 3px rgba(220,38,38,.1); }
.appMd-error-msg { font-size:11.5px;color:#DC2626;margin-top:6px;display:none;font-weight:600; }

.appMd-foot { padding:14px 22px 18px;display:flex;gap:8px; }
.appMd-btn {
    padding:10px 16px;border-radius:10px;font-size:13px;font-weight:700;
    cursor:pointer;border:none;transition:all .2s;font-family:inherit;
    display:inline-flex;align-items:center;justify-content:center;gap:6px;
}
.appMd-btn-cancel { flex:1;background:#fff;color:#64748B;border:1.5px solid #E2E8F0; }
.appMd-btn-cancel:hover { background:#F8FAFC;color:#374151;border-color:#CBD5E1; }
.appMd-btn-confirm { flex:2;color:#fff; }
.appMd-btn-confirm.primary { background:linear-gradient(135deg,#1E40AF,#2563EB);box-shadow:0 4px 12px rgba(37,99,235,.3); }
.appMd-btn-confirm.danger  { background:linear-gradient(135deg,#991B1B,#DC2626);box-shadow:0 4px 12px rgba(220,38,38,.3); }
.appMd-btn-confirm.warning { background:linear-gradient(135deg,#B45309,#D97706);box-shadow:0 4px 12px rgba(217,119,6,.3); }
.appMd-btn-confirm.success { background:linear-gradient(135deg,#065F46,#059669);box-shadow:0 4px 12px rgba(5,150,105,.3); }
.appMd-btn-confirm:hover { transform:translateY(-1px);filter:brightness(1.05); }
.appMd-btn-confirm:active { transform:translateY(0); }
</style>

<div id="appMd-bd" onclick="window._appMdCancel()"></div>
<div id="appMd-pn" role="dialog" aria-modal="true">
    <div id="appMd-head" class="appMd-head">
        <div class="appMd-head-tag" id="appMd-tag">Konfirmasi</div>
        <h4 class="appMd-head-title" id="appMd-title">—</h4>
        <i class="bi appMd-head-icon" id="appMd-icon"></i>
        <button type="button" class="appMd-head-x" onclick="window._appMdCancel()">✕</button>
    </div>
    <div class="appMd-body" id="appMd-body"></div>
    <div class="appMd-input-wrap" id="appMd-input-wrap" style="display:none;">
        <label class="appMd-input-label" id="appMd-input-label">Catatan</label>
        <textarea class="appMd-input" id="appMd-input" rows="3"></textarea>
        <div class="appMd-error-msg" id="appMd-error">Wajib diisi.</div>
    </div>
    <div class="appMd-foot">
        <button type="button" class="appMd-btn appMd-btn-cancel" onclick="window._appMdCancel()">Batal</button>
        <button type="button" id="appMd-btn-ok" class="appMd-btn appMd-btn-confirm primary" onclick="window._appMdConfirm()">OK</button>
    </div>
</div>

<script>
(function(){
    let _onResolve = null, _onReject = null, _opts = {};

    function show(opts){
        _opts = opts || {};
        const bd = document.getElementById('appMd-bd');
        const pn = document.getElementById('appMd-pn');
        const head = document.getElementById('appMd-head');
        const tag  = document.getElementById('appMd-tag');
        const ttl  = document.getElementById('appMd-title');
        const ico  = document.getElementById('appMd-icon');
        const body = document.getElementById('appMd-body');
        const wrap = document.getElementById('appMd-input-wrap');
        const lbl  = document.getElementById('appMd-input-label');
        const inp  = document.getElementById('appMd-input');
        const err  = document.getElementById('appMd-error');
        const btn  = document.getElementById('appMd-btn-ok');

        const style = (opts.confirmStyle || 'primary').toLowerCase();
        head.className = 'appMd-head ' + (style === 'primary' ? '' : style);
        btn.className  = 'appMd-btn appMd-btn-confirm ' + style;

        tag.textContent  = opts.tag   || (opts.kind === 'prompt' ? 'Input Diperlukan' : 'Konfirmasi');
        ttl.textContent  = opts.title || 'Konfirmasi tindakan';
        body.innerHTML   = opts.body  || '';

        if (opts.icon) { ico.style.display='inline-block'; ico.className = 'bi appMd-head-icon ' + opts.icon; }
        else           { ico.style.display='none'; }

        if (opts.kind === 'prompt') {
            wrap.style.display = 'block';
            lbl.textContent = opts.label || 'Catatan';
            inp.value = opts.defaultValue || '';
            inp.placeholder = opts.placeholder || '';
            err.style.display = 'none';
            inp.classList.remove('error');
            setTimeout(()=>inp.focus(), 80);
        } else {
            wrap.style.display = 'none';
        }

        btn.textContent = '';
        const okIcon = opts.confirmIcon || (opts.kind==='prompt'?'bi-check2':'bi-check2-circle');
        const i = document.createElement('i'); i.className = 'bi ' + okIcon;
        btn.appendChild(i);
        btn.appendChild(document.createTextNode(' ' + (opts.confirmText || 'Konfirmasi')));

        bd.style.display = 'block'; pn.style.display = 'block';
        requestAnimationFrame(()=>requestAnimationFrame(()=>{
            bd.style.opacity = '1';
            pn.style.opacity = '1';
            pn.style.transform = 'translate(-50%,-50%) scale(1)';
            pn.style.transition = 'opacity .28s ease, transform .32s cubic-bezier(.16,1,.3,1)';
        }));
        document.body.style.overflow = 'hidden';
    }

    function hide(){
        const bd = document.getElementById('appMd-bd');
        const pn = document.getElementById('appMd-pn');
        bd.style.opacity = '0'; pn.style.opacity = '0';
        pn.style.transform = 'translate(-50%,-56%) scale(.93)';
        setTimeout(()=>{
            bd.style.display = 'none'; pn.style.display = 'none';
            pn.style.transition = '';
            document.body.style.overflow = '';
        }, 230);
    }

    window._appMdConfirm = function(){
        if (_opts.kind === 'prompt') {
            const inp = document.getElementById('appMd-input');
            const err = document.getElementById('appMd-error');
            const v = (inp.value || '').trim();
            const min = _opts.minLength || 0;
            if (v.length < min) {
                inp.classList.add('error');
                err.textContent = (_opts.minLengthMessage) || ('Minimal ' + min + ' karakter.');
                err.style.display = 'block';
                inp.focus();
                return;
            }
            const r = _onResolve; hide();
            try { _opts.onConfirm && _opts.onConfirm(v); } catch(e){}
            r && r(v);
        } else {
            const r = _onResolve; hide();
            try { _opts.onConfirm && _opts.onConfirm(true); } catch(e){}
            r && r(true);
        }
    };
    window._appMdCancel = function(){
        const r = _onReject; hide();
        r && r();
    };

    window.appConfirm = function(opts){
        return new Promise((resolve, reject)=>{
            _onResolve = resolve; _onReject = reject;
            show(Object.assign({ kind:'confirm' }, opts));
        });
    };
    window.appPrompt = function(opts){
        return new Promise((resolve, reject)=>{
            _onResolve = resolve; _onReject = reject;
            show(Object.assign({ kind:'prompt' }, opts));
        });
    };

    document.addEventListener('keydown', function(e){
        const pn = document.getElementById('appMd-pn');
        if (!pn || pn.style.display !== 'block') return;
        if (e.key === 'Escape') { window._appMdCancel(); }
        else if (e.key === 'Enter' && !(e.target && e.target.tagName === 'TEXTAREA')) {
            window._appMdConfirm();
        }
    });
})();
</script>
@endonce
