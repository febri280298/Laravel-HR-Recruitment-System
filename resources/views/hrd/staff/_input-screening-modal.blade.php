{{-- ───────────────────────────────────────────────────────────
    MODAL INPUT HASIL — Pre Screening Staff
    Visual language identik dengan modal screening Non-Staff (NSM-*).
    Self-contained — CSS + JS lokal, tidak tergantung partial non-staff.
─────────────────────────────────────────────────────────── --}}
@push('styles')
<style>
.sst-backdrop { display:none;position:fixed;inset:0;z-index:9990;background:rgba(8,12,30,.65);backdrop-filter:blur(6px) saturate(1.4);-webkit-backdrop-filter:blur(6px) saturate(1.4);opacity:0;transition:opacity .32s ease; }
.sst-panel    { display:none;position:fixed;z-index:9995;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(510px,95vw);max-height:92vh;background:#fff;border-radius:24px;box-shadow:0 4px 6px rgba(0,0,0,.04),0 12px 32px rgba(0,0,0,.12),0 40px 80px rgba(0,0,0,.14),inset 0 1px 0 rgba(255,255,255,.6);opacity:0;overflow:hidden;overflow-y:auto;-webkit-overflow-scrolling:touch;scrollbar-width:thin; }
.sst-panel::-webkit-scrollbar { width:8px; }
.sst-panel::-webkit-scrollbar-track { background:transparent; }
.sst-panel::-webkit-scrollbar-thumb { background:rgba(148,163,184,.35);border-radius:4px; }

@keyframes sstIn  { 0%{transform:translate(-50%,-58%) scale(.90);opacity:0} 55%{transform:translate(-50%,-50%) scale(1.018)} 100%{transform:translate(-50%,-50%) scale(1);opacity:1} }
@keyframes sstOut { 0%{transform:translate(-50%,-50%) scale(1);opacity:1} 100%{transform:translate(-50%,-57%) scale(.91);opacity:0} }
.sst-entering { animation:sstIn  .38s cubic-bezier(.16,1,.3,1) forwards; }
.sst-leaving  { animation:sstOut .24s ease forwards; }

.sst-header { padding:22px 26px 18px;position:relative;overflow:hidden;background:linear-gradient(135deg,#1E40AF 0%,#2563EB 55%,#7C3AED 100%); }
.sst-header::before { content:'';position:absolute;top:-40px;right:-30px;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,.09); }
.sst-header::after  { content:'';position:absolute;bottom:-50px;left:30px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.07); }
.sst-header-inner { position:relative;z-index:1; }
.sst-step-tag { display:inline-block;font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:6px; }
.sst-title    { font-family:'Plus Jakarta Sans',sans-serif;font-size:18px;font-weight:800;color:#fff;margin:0;line-height:1.25; }
.sst-subtitle { font-size:12.5px;color:rgba(255,255,255,.68);margin-top:4px; }
.sst-close    { width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.18);border:none;cursor:pointer;color:rgba(255,255,255,.9);font-size:15px;font-weight:600;display:flex;align-items:center;justify-content:center;transition:background .18s,transform .18s;flex-shrink:0; }
.sst-close:hover { background:rgba(255,255,255,.28);transform:rotate(90deg); }

.sst-body { padding:20px 24px 6px; }

.sst-chip { display:flex;align-items:center;gap:11px;padding:11px 14px;border-radius:12px;border:1.5px solid #E2E8F0;background:#F8FAFC;margin-bottom:18px; }
.sst-chip-avatar { width:36px;height:36px;border-radius:50%;color:#fff;font-weight:800;font-size:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background-size:cover;background-position:center; }
.sst-chip-name   { font-size:13.5px;font-weight:700;color:#0F172A; }
.sst-chip-role   { font-size:11.5px;color:#64748B;margin-top:1px; }

.sst-label   { font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:9px; }
.sst-options { display:grid;gap:9px;margin-bottom:18px;grid-template-columns:1fr 1fr 1fr; }
.sst-option  { display:flex;flex-direction:column;align-items:center;padding:14px 10px;border-radius:14px;border:2px solid #E5E7EB;cursor:pointer;background:#FAFAFA;transition:border-color .18s,background .18s,transform .22s cubic-bezier(.16,1,.3,1),box-shadow .22s;user-select:none; }
.sst-option:hover:not(.picked) { border-color:#CBD5E1;background:#F1F5F9;transform:translateY(-2px); }
.sst-option.picked { transform:translateY(-3px) scale(1.04);box-shadow:0 8px 24px rgba(0,0,0,.11); }
@keyframes sstOptPop { 0%{transform:translateY(-3px) scale(1.04)} 40%{transform:translateY(-3px) scale(1.07)} 100%{transform:translateY(-3px) scale(1.04)} }
.sst-option.picking { animation:sstOptPop .3s ease; }
.sst-option-emoji { font-size:26px;line-height:1;margin-bottom:8px; }
.sst-option-label { font-size:13px;font-weight:700; }
.sst-option-hint  { font-size:10px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4; }

.sst-input    { width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:10px 13px;font-size:13.5px;font-family:inherit;outline:none;color:#1E293B;transition:border-color .2s,box-shadow .2s;margin-bottom:12px; }
.sst-input:focus    { border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.sst-textarea { width:100%;border:1.5px solid #E2E8F0;border-radius:12px;padding:11px 14px;font-size:13.5px;font-family:inherit;resize:none;transition:border-color .2s,box-shadow .2s;outline:none;color:#1E293B;background:#fff;line-height:1.55; }
.sst-textarea:focus { border-color:#2563EB;box-shadow:0 0 0 3.5px rgba(37,99,235,.1); }

.sst-footer { padding:14px 24px 22px;display:flex;gap:9px;border-top:1px solid #F1F5F9;margin-top:18px; }
.sst-btn-cancel { flex:1;padding:10px 0;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:600;color:#64748B;cursor:pointer;transition:background .18s,border-color .18s;font-family:inherit; }
.sst-btn-cancel:hover { background:#F8FAFC;border-color:#CBD5E1; }
.sst-btn-submit { flex:2;padding:10px 0;border-radius:11px;border:none;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;transition:transform .2s,box-shadow .2s,filter .2s;font-family:inherit;background:linear-gradient(135deg,#1D4ED8,#7C3AED);box-shadow:0 4px 16px rgba(37,99,235,.35); }
.sst-btn-submit:hover { transform:translateY(-1.5px);filter:brightness(1.07); }
.sst-btn-submit:active { transform:translateY(0);filter:brightness(.96); }

@keyframes sstShake { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-7px)} 40%,80%{transform:translateX(7px)} }
.sst-shake { animation:sstShake .35s ease; }
</style>
@endpush

{{-- ── Modal markup ── --}}
<div id="sst-bd" class="sst-backdrop" onclick="sstClose()"></div>
<div id="sst-pn" class="sst-panel">
    <div class="sst-header">
        <div class="sst-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="sst-step-tag">Staff · Tahap 1 / 6</div>
                <h4 class="sst-title">📋 Pre Screening Staff</h4>
                <div class="sst-subtitle" id="sst-name"></div>
            </div>
            <button type="button" class="sst-close" onclick="sstClose()">✕</button>
        </div>
        {{-- mini stepper --}}
        <div style="display:flex;align-items:center;gap:4px;margin-top:14px;position:relative;z-index:1;">
            @foreach(['Pre Screen','Interview','Assess','MCU','Offering','Kontrak'] as $si => $sl)
            <div style="padding:3px 9px;border-radius:20px;font-size:9.5px;font-weight:700;white-space:nowrap;
                background:{{ $si===0 ? 'rgba(255,255,255,.92)' : 'rgba(255,255,255,.14)' }};
                color:{{ $si===0 ? '#1D4ED8' : 'rgba(255,255,255,.55)' }};">
                {{ $si===0 ? '● ' : '' }}{{ $sl }}
            </div>
            @if($si<5)<div style="flex:1;height:1px;background:rgba(255,255,255,.2);min-width:3px;"></div>@endif
            @endforeach
        </div>
    </div>

    <form method="POST" id="sst-form" onsubmit="sstSubmit(event)">
        @csrf
        <div class="sst-body">
            <div id="sst-chip" class="sst-chip" style="display:none;">
                <div class="sst-chip-avatar" id="sst-av" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);"></div>
                <div>
                    <div class="sst-chip-name" id="sst-nm"></div>
                    <div class="sst-chip-role" id="sst-job"></div>
                </div>
            </div>

            <div class="sst-label">Hasil Review Dokumen</div>
            <div class="sst-options" id="sst-opts">
                @foreach([
                    ['passed',  '✅','Lulus',  'Lanjut Interview HR',     '#059669','#D1FAE5','#86EFAC','linear-gradient(135deg,#059669,#10B981)','0 4px 16px rgba(5,150,105,.35)'],
                    ['on_hold', '⏸️','Hold',   'Dokumen perlu dilengkapi','#D97706','#FEF3C7','#FCD34D','linear-gradient(135deg,#D97706,#F59E0B)','0 4px 16px rgba(217,119,6,.35)'],
                    ['failed',  '❌','Ditolak','Tidak memenuhi syarat',   '#DC2626','#FEE2E2','#FCA5A5','linear-gradient(135deg,#DC2626,#EF4444)','0 4px 16px rgba(220,38,38,.35)'],
                ] as [$val,$em,$lb,$ht,$col,$bg,$bor,$gr,$sh])
                <label id="sst-opt-{{ $val }}" class="sst-option"
                    onclick="sstPick('{{ $val }}',{border:'{{ $bor }}',bg:'{{ $bg }}',grad:'{{ $gr }}',shadow:'{{ $sh }}'})">
                    <input type="radio" name="result" value="{{ $val }}" style="display:none;">
                    <span class="sst-option-emoji">{{ $em }}</span>
                    <span class="sst-option-label" style="color:{{ $col }};">{{ $lb }}</span>
                    <span class="sst-option-hint">{{ $ht }}</span>
                </label>
                @endforeach
            </div>

            <div class="sst-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;">(0–100, opsional)</span></div>
            <input type="number" name="score" class="sst-input" min="0" max="100" step="1" placeholder="Contoh: 85">

            <div class="sst-label">Catatan</div>
            <textarea name="notes" class="sst-textarea" rows="3" placeholder="Tuliskan catatan hasil review dokumen kandidat (opsional)..."></textarea>
        </div>

        <div class="sst-footer">
            <button type="button" class="sst-btn-cancel" onclick="sstClose()">Batal</button>
            <button type="submit" id="sst-submit" class="sst-btn-submit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil Pre Screening
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
let _sstPicked = null;

window.openScrModal = function(appId, name, jobTitle) {
    const d = (window._reviewData || {})[appId] || {};
    document.getElementById('sst-form').action = '/hrd/staff/screening/' + appId + '/submit-new';
    document.getElementById('sst-name').textContent = name;
    document.getElementById('sst-nm').textContent   = name;
    document.getElementById('sst-job').textContent  = jobTitle || '';

    // Avatar — pakai foto kalau ada, fallback inisial
    const av = document.getElementById('sst-av');
    if (d.photo) {
        av.style.backgroundImage = 'url("' + d.photo + '")';
        av.textContent = '';
    } else {
        av.style.backgroundImage = '';
        av.textContent = (name || '?').charAt(0).toUpperCase();
    }
    document.getElementById('sst-chip').style.display = 'flex';

    // reset pilihan & form
    _sstPicked = null;
    document.querySelectorAll('#sst-opts .sst-option').forEach(el => {
        el.classList.remove('picked','picking');
        el.style.borderColor=''; el.style.background=''; el.style.boxShadow='';
    });
    document.querySelectorAll('#sst-opts input[name="result"]').forEach(i => i.checked = false);
    const f = document.getElementById('sst-form');
    if (f.querySelector('textarea[name="notes"]')) f.querySelector('textarea[name="notes"]').value = '';
    if (f.querySelector('input[name="score"]'))    f.querySelector('input[name="score"]').value    = '';

    sstShow();
};

window.sstShow = function() {
    const bd = document.getElementById('sst-bd');
    const pn = document.getElementById('sst-pn');
    bd.style.display='block'; pn.style.display='block';
    pn.classList.remove('sst-leaving');
    requestAnimationFrame(()=>requestAnimationFrame(()=>{
        bd.style.opacity='1'; pn.classList.add('sst-entering');
    }));
    document.body.style.overflow='hidden';
};

window.sstClose = function() {
    const bd = document.getElementById('sst-bd');
    const pn = document.getElementById('sst-pn');
    if (!pn || pn.style.display === 'none') return;
    bd.style.opacity='0';
    pn.classList.remove('sst-entering');
    pn.classList.add('sst-leaving');
    setTimeout(()=>{
        bd.style.display='none'; pn.style.display='none';
        pn.classList.remove('sst-leaving');
        document.body.style.overflow='';
    }, 230);
};
// kompatibel dengan tombol lama yang panggil closeScrModal()
window.closeScrModal = window.sstClose;

window.sstPick = function(val, style) {
    _sstPicked = val;
    const opts = document.querySelectorAll('#sst-opts .sst-option');
    opts.forEach(el => {
        el.classList.remove('picked','picking');
        el.style.borderColor=''; el.style.background=''; el.style.boxShadow='';
    });
    const me = document.getElementById('sst-opt-' + val);
    if (!me) return;
    me.classList.add('picked','picking');
    me.style.borderColor = style.border;
    me.style.background  = style.bg;
    me.style.boxShadow   = style.shadow;
    const radio = me.querySelector('input[name="result"]');
    if (radio) radio.checked = true;
    setTimeout(()=>me.classList.remove('picking'), 320);
};

window.sstSubmit = function(e) {
    if (!_sstPicked) {
        e.preventDefault();
        const wrap = document.getElementById('sst-opts');
        wrap.classList.remove('sst-shake');
        void wrap.offsetWidth;
        wrap.classList.add('sst-shake');
        return false;
    }
    // notes wajib (HTML5 required juga, ini fallback)
    const notes = document.querySelector('#sst-form textarea[name="notes"]');
    if (notes && !notes.value.trim()) {
        e.preventDefault();
        notes.focus();
        notes.classList.remove('sst-shake');
        void notes.offsetWidth;
        notes.classList.add('sst-shake');
        return false;
    }
    // submit normal — biarkan native form post jalan
    const btn = document.getElementById('sst-submit');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:14px;height:14px;border-radius:50%;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;animation:sstSpin .7s linear infinite;display:inline-block;"></span> Menyimpan...';
    return true;
};

// keyframes spinner
(function(){
    const s = document.createElement('style');
    s.textContent = '@keyframes sstSpin { to { transform:rotate(360deg) } }';
    document.head.appendChild(s);
})();

document.addEventListener('keydown', e => { if (e.key === 'Escape') window.sstClose(); });
</script>
@endpush
