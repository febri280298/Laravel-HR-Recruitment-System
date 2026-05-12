{{--
╔══════════════════════════════════════════════════════════════╗
║  ANIMATED MODALS — Non-Staff Recruitment Flow                ║
║  Covers: Screening Dok, Pre Interview, Psikotest,            ║
║          Interview HR/User, Medical, Kontrak                 ║
╚══════════════════════════════════════════════════════════════╝
--}}

@push('styles')
{{-- flatpickr CSS di-bundle via Vite di app.css --}}
<style>
/* ── Google Font ── */
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

/* ══ MCU DATEPICKER — custom styled flatpickr (tema medical hijau) ══ */
.nsm-dp-wrap { position: relative; }
.nsm-dp-wrap .nsm-dp-icon {
    position: absolute; top: 50%; left: 12px; transform: translateY(-50%);
    color: #059669; font-size: 14px; pointer-events: none; z-index: 2;
}
.nsm-dp-wrap .nsm-dp-chevron {
    position: absolute; top: 50%; right: 12px; transform: translateY(-50%);
    color: #94A3B8; font-size: 12px; pointer-events: none; transition: transform .2s;
}
.nsm-dp-wrap input.nsm-dp {
    width: 100%; padding: 10px 34px 10px 34px;
    border: 1.5px solid #D1FAE5; border-radius: 11px;
    background: #F0FDF4; font-size: 13.5px; font-weight: 600; color: #064E3B;
    font-family: inherit; outline: none; cursor: pointer;
    transition: border-color .15s, box-shadow .15s, background .15s;
}
.nsm-dp-wrap input.nsm-dp::placeholder { color: #6EE7B7; font-weight: 500 }
.nsm-dp-wrap input.nsm-dp:hover { background: #ECFDF5; border-color: #6EE7B7 }
.nsm-dp-wrap input.nsm-dp.active,
.nsm-dp-wrap input.nsm-dp:focus {
    border-color: #059669; background: #fff;
    box-shadow: 0 0 0 3px rgba(5,150,105,.15);
}
.nsm-dp-wrap input.nsm-dp.active + .nsm-dp-chevron { transform: translateY(-50%) rotate(180deg) }

/* Flatpickr calendar — tema Medical */
.flatpickr-calendar.nsm-cal {
    border-radius: 14px; border: 1px solid #D1FAE5;
    box-shadow: 0 10px 40px rgba(5,150,105,.18), 0 2px 8px rgba(0,0,0,.06);
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    padding: 6px; width: 300px;
}
.flatpickr-calendar.nsm-cal.arrowTop:before { border-bottom-color: #D1FAE5 }
.flatpickr-calendar.nsm-cal.arrowTop:after  { border-bottom-color: #fff }
.flatpickr-calendar.nsm-cal .flatpickr-months {
    padding: 6px 4px 10px; border-bottom: 1px solid #F0FDF4; margin-bottom: 6px;
}
.flatpickr-calendar.nsm-cal .flatpickr-month {
    color: #064E3B; background: transparent; border-radius: 10px; height: 38px;
}
.flatpickr-calendar.nsm-cal .flatpickr-current-month {
    padding: 4px 0; font-size: 14px; font-weight: 700; color: #064E3B;
}
.flatpickr-calendar.nsm-cal .flatpickr-current-month .flatpickr-monthDropdown-months {
    font-weight: 700; color: #064E3B;
}
.flatpickr-calendar.nsm-cal .flatpickr-current-month input.cur-year {
    color: #059669; font-weight: 700;
}
.flatpickr-calendar.nsm-cal .flatpickr-prev-month,
.flatpickr-calendar.nsm-cal .flatpickr-next-month {
    fill: #059669; color: #059669; padding: 8px 10px; top: 4px;
    border-radius: 8px; transition: background .12s;
}
.flatpickr-calendar.nsm-cal .flatpickr-prev-month:hover,
.flatpickr-calendar.nsm-cal .flatpickr-next-month:hover { background: #F0FDF4 }
.flatpickr-calendar.nsm-cal .flatpickr-weekdays { background: transparent; height: 30px }
.flatpickr-calendar.nsm-cal span.flatpickr-weekday {
    color: #94A3B8; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: .5px;
}
.flatpickr-calendar.nsm-cal .flatpickr-day {
    border-radius: 9px; font-size: 12.5px; font-weight: 500; color: #374151;
    max-width: 39px; height: 36px; line-height: 36px; margin: 1px 0;
    border: 1.5px solid transparent;
}
.flatpickr-calendar.nsm-cal .flatpickr-day:hover { background: #F0FDF4; color: #065F46 }
.flatpickr-calendar.nsm-cal .flatpickr-day.today {
    background: #F0FDF4; border-color: #86EFAC; color: #065F46; font-weight: 700;
}
.flatpickr-calendar.nsm-cal .flatpickr-day.selected,
.flatpickr-calendar.nsm-cal .flatpickr-day.selected:hover {
    background: linear-gradient(135deg,#059669,#10B981); color: #fff;
    border-color: #059669; font-weight: 700;
    box-shadow: 0 3px 10px rgba(5,150,105,.35);
}
.flatpickr-calendar.nsm-cal .flatpickr-day.flatpickr-disabled,
.flatpickr-calendar.nsm-cal .flatpickr-day.flatpickr-disabled:hover {
    color: #CBD5E1; background: transparent; cursor: not-allowed;
}
.flatpickr-calendar.nsm-cal .flatpickr-day.prevMonthDay,
.flatpickr-calendar.nsm-cal .flatpickr-day.nextMonthDay { color: #CBD5E1 }

/* ══ CORE MODAL SYSTEM ══════════════════════════════════════ */
.nsm-backdrop {
    display: none;
    position: fixed; inset: 0; z-index: 9990;
    background: rgba(8, 12, 30, 0.65);
    backdrop-filter: blur(6px) saturate(1.4);
    -webkit-backdrop-filter: blur(6px) saturate(1.4);
    opacity: 0;
    transition: opacity .32s ease;
}
.nsm-panel {
    display: none;
    position: fixed; z-index: 9995;
    top: 50%; left: 50%;
    transform: translate(-50%, -54%) scale(.93);
    width: min(510px, 95vw);
    max-height: 92vh;
    background: #fff;
    border-radius: 24px;
    box-shadow:
        0 4px 6px rgba(0,0,0,.04),
        0 12px 32px rgba(0,0,0,.12),
        0 40px 80px rgba(0,0,0,.14),
        inset 0 1px 0 rgba(255,255,255,.6);
    opacity: 0;
    overflow: hidden;
    /* Konten panjang → scroll di dalam modal, tombol footer tetap terjangkau */
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
}
.nsm-panel::-webkit-scrollbar { width: 8px }
.nsm-panel::-webkit-scrollbar-track { background: transparent }
.nsm-panel::-webkit-scrollbar-thumb {
    background: rgba(148,163,184,.35); border-radius: 4px;
}
.nsm-panel::-webkit-scrollbar-thumb:hover { background: rgba(100,116,139,.55) }

/* ── Entrance / Exit ── */
@keyframes nsmIn  {
    0%   { transform: translate(-50%, -58%) scale(.90); opacity: 0 }
    55%  { transform: translate(-50%, -50%) scale(1.018) }
    100% { transform: translate(-50%, -50%) scale(1); opacity: 1 }
}
@keyframes nsmOut {
    0%   { transform: translate(-50%, -50%) scale(1); opacity: 1 }
    100% { transform: translate(-50%, -57%) scale(.91); opacity: 0 }
}
.nsm-entering { animation: nsmIn  .38s cubic-bezier(.16, 1, .3, 1) forwards }
.nsm-leaving  { animation: nsmOut .24s ease forwards }

/* ── Header ── */
.nsm-header {
    padding: 22px 26px 18px;
    position: relative;
    overflow: hidden;
}
.nsm-header::before {
    content: '';
    position: absolute; top: -40px; right: -30px;
    width: 140px; height: 140px; border-radius: 50%;
    background: rgba(255,255,255,.09);
}
.nsm-header::after {
    content: '';
    position: absolute; bottom: -50px; left: 30px;
    width: 100px; height: 100px; border-radius: 50%;
    background: rgba(255,255,255,.07);
}
.nsm-header-inner { position: relative; z-index: 1 }
.nsm-step-tag {
    display: inline-block;
    font-size: 9.5px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 1.6px;
    color: rgba(255,255,255,.6);
    margin-bottom: 6px;
}
.nsm-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 18px; font-weight: 800;
    color: #fff; margin: 0; line-height: 1.25;
}
.nsm-subtitle {
    font-size: 12.5px;
    color: rgba(255,255,255,.68);
    margin-top: 4px;
}
.nsm-close {
    width: 30px; height: 30px; border-radius: 50%;
    background: rgba(255,255,255,.18); border: none; cursor: pointer;
    color: rgba(255,255,255,.9); font-size: 15px; font-weight: 600;
    display: flex; align-items: center; justify-content: center;
    transition: background .18s, transform .18s;
    flex-shrink: 0;
}
.nsm-close:hover { background: rgba(255,255,255,.28); transform: rotate(90deg) }

/* ── Body ── */
.nsm-body { padding: 20px 24px 6px }

/* ── Candidate chip ── */
.nsm-chip {
    display: flex; align-items: center; gap: 11px;
    padding: 11px 14px; border-radius: 12px;
    border: 1.5px solid #E2E8F0;
    background: #F8FAFC;
    margin-bottom: 18px;
}
.nsm-chip-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    color: #fff; font-weight: 800; font-size: 14px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.nsm-chip-name  { font-size: 13.5px; font-weight: 700; color: #0F172A }
.nsm-chip-role  { font-size: 11.5px; color: #64748B; margin-top: 1px }

/* ── Section label ── */
.nsm-label {
    font-size: 10.5px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 1.2px;
    color: #94A3B8; margin-bottom: 9px;
}

/* ── Choice options grid ── */
.nsm-options { display: grid; gap: 9px; margin-bottom: 18px }
.nsm-options.cols-2 { grid-template-columns: 1fr 1fr }
.nsm-options.cols-3 { grid-template-columns: 1fr 1fr 1fr }

.nsm-option {
    display: flex; flex-direction: column; align-items: center;
    padding: 14px 10px; border-radius: 14px;
    border: 2px solid #E5E7EB; cursor: pointer;
    background: #FAFAFA;
    transition: border-color .18s, background .18s, transform .22s cubic-bezier(.16,1,.3,1), box-shadow .22s;
    user-select: none;
}
.nsm-option:hover:not(.picked) {
    border-color: #CBD5E1;
    background: #F1F5F9;
    transform: translateY(-2px);
}
.nsm-option.picked {
    transform: translateY(-3px) scale(1.04);
    box-shadow: 0 8px 24px rgba(0,0,0,.11);
}
@keyframes optPop {
    0%   { transform: translateY(-3px) scale(1.04) }
    40%  { transform: translateY(-3px) scale(1.07) }
    100% { transform: translateY(-3px) scale(1.04) }
}
.nsm-option.picking { animation: optPop .3s ease }

.nsm-option-emoji { font-size: 26px; line-height: 1; margin-bottom: 8px }
.nsm-option-label { font-size: 13px; font-weight: 700 }
.nsm-option-hint  { font-size: 10px; color: #94A3B8; text-align: center; margin-top: 3px; line-height: 1.4 }

/* ── Textarea ── */
.nsm-textarea {
    width: 100%; border: 1.5px solid #E2E8F0; border-radius: 12px;
    padding: 11px 14px; font-size: 13.5px; font-family: inherit;
    resize: none; transition: border-color .2s, box-shadow .2s;
    outline: none; color: #1E293B; background: #fff;
    line-height: 1.55;
}
.nsm-textarea:focus {
    border-color: #2563EB;
    box-shadow: 0 0 0 3.5px rgba(37,99,235,.1);
}

/* ── Input ── */
.nsm-input {
    width: 100%; border: 1.5px solid #E2E8F0; border-radius: 10px;
    padding: 10px 13px; font-size: 13.5px; font-family: inherit;
    outline: none; color: #1E293B;
    transition: border-color .2s, box-shadow .2s;
}
.nsm-input:focus {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

/* DateTime/Date inputs — semua pakai native input + class nsm-input (konsisten) */
.nsm-time-sep { font-size: 20px; font-weight: 800; color: #7C3AED; line-height: 1; margin-top: 4px; }
.nsm-dt-confirm { width: 100%; margin-top: 10px; padding: 8px; background: linear-gradient(135deg,#5B21B6,#7C3AED);
    color: #fff; border: none; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer;
    transition: opacity .2s; }
.nsm-dt-confirm:hover { opacity: .9; }

/* ── Footer ── */
.nsm-footer {
    padding: 14px 24px 22px;
    display: flex; gap: 9px;
    border-top: 1px solid #F1F5F9;
    margin-top: 18px;
}
.nsm-btn-cancel {
    flex: 1; padding: 10px 0; border-radius: 11px;
    border: 1.5px solid #E2E8F0; background: #fff;
    font-size: 13.5px; font-weight: 600; color: #64748B; cursor: pointer;
    transition: background .18s, border-color .18s;
    font-family: inherit;
}
.nsm-btn-cancel:hover { background: #F8FAFC; border-color: #CBD5E1 }
.nsm-btn-submit {
    flex: 2; padding: 10px 0; border-radius: 11px;
    border: none;
    font-size: 13.5px; font-weight: 700; color: #fff; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 7px;
    transition: transform .2s, box-shadow .2s, filter .2s;
    font-family: inherit;
}
.nsm-btn-submit:hover { transform: translateY(-1.5px); filter: brightness(1.07) }
.nsm-btn-submit:active { transform: translateY(0); filter: brightness(.96) }

/* Loading spinner */
@keyframes nsmSpin { to { transform: rotate(360deg) } }
.nsm-spinner {
    width: 15px; height: 15px; border-radius: 50%;
    border: 2px solid rgba(255,255,255,.35);
    border-top-color: #fff;
    animation: nsmSpin .7s linear infinite;
    flex-shrink: 0;
}

/* ── Shake on empty submit ── */
@keyframes nsmShake {
    0%,100% { transform: translateX(0) }
    20%,60% { transform: translateX(-7px) }
    40%,80% { transform: translateX(7px) }
}
.nsm-shake { animation: nsmShake .35s ease }

/* ── Grid layout helper ── */
.nsm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 13px }
.nsm-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 13px }
</style>
@endpush

@push('scripts')
{{-- flatpickr di-bundle via Vite di app.js — exposed sebagai window.flatpickr --}}
<script>
/* ══ MCU DATEPICKER — init flatpickr (tema medical) ══════════ */
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('nsm-mcu-date');
    if (!el || typeof flatpickr === 'undefined') return;

    const fp = flatpickr(el, {
        locale: (flatpickr.l10ns && flatpickr.l10ns.id) ? 'id' : 'default',
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'l, d F Y',
        minDate: el.dataset.mindate || 'today',
        disableMobile: true,
        position: 'auto center',
        monthSelectorType: 'static',
        onOpen: (_, __, inst) => {
            inst.calendarContainer.classList.add('nsm-cal');
            inst.altInput && inst.altInput.classList.add('active');
        },
        onClose: (_, __, inst) => { inst.altInput && inst.altInput.classList.remove('active') },
        onReady:  (_, __, inst) => {
            inst.calendarContainer.classList.add('nsm-cal');
            // Pindahkan icon + chevron ke altInput yang visible
            if (inst.altInput) {
                const wrap = el.closest('.nsm-dp-wrap');
                if (wrap) {
                    inst.altInput.classList.add('nsm-dp');
                    inst.altInput.setAttribute('placeholder', el.placeholder);
                }
            }
        },
    });
});
</script>
<script>
/* ══ MODAL ENGINE ══════════════════════════════════════════ */
const NSM = {
    current: null,
    state: {},

    open(id) {
        this.close(this.current, true); // close others silently
        this.current = id;

        const bd = document.getElementById('nsm-bd-' + id);
        const pn = document.getElementById('nsm-pn-' + id);
        if (!bd || !pn) return;

        bd.style.display = 'block';
        pn.style.display = 'block';
        pn.classList.remove('nsm-leaving');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                bd.style.opacity = '1';
                pn.classList.add('nsm-entering');
            });
        });
        document.body.style.overflow = 'hidden';
    },

    close(id, silent = false) {
        if (!id) return;
        const bd = document.getElementById('nsm-bd-' + id);
        const pn = document.getElementById('nsm-pn-' + id);
        if (!pn || pn.style.display === 'none') return;

        bd.style.opacity = '0';
        pn.classList.remove('nsm-entering');
        pn.classList.add('nsm-leaving');

        setTimeout(() => {
            bd.style.display = 'none';
            pn.style.display = 'none';
            pn.classList.remove('nsm-leaving');
            if (!silent) document.body.style.overflow = '';
        }, 250);

        if (this.current === id) this.current = null;
    },

    pick(modalId, val, optionDef) {
        const state = this.state[modalId] || {};
        const options = state.options || [];

        // reset all
        options.forEach(o => {
            const el = document.getElementById(`nsm-opt-${modalId}-${o.val}`);
            if (el) {
                el.classList.remove('picked', 'picking');
                el.style.borderColor = '#E5E7EB';
                el.style.background  = '#FAFAFA';
                el.querySelector('input').checked = false;
            }
        });

        // pick selected
        const el = document.getElementById(`nsm-opt-${modalId}-${val}`);
        if (el) {
            el.classList.add('picked', 'picking');
            el.style.borderColor = optionDef.border;
            el.style.background  = optionDef.bg;
            el.querySelector('input').checked = true;
            setTimeout(() => el.classList.remove('picking'), 320);
        }

        // update button gradient
        const btn = document.getElementById(`nsm-submit-${modalId}`);
        if (btn && optionDef.grad) {
            btn.style.background  = optionDef.grad;
            btn.style.boxShadow   = optionDef.shadow || '0 4px 14px rgba(0,0,0,.2)';
        }

        state.picked = val;
        this.state[modalId] = state;
    },

    resetOptions(modalId) {
        const state = this.state[modalId];
        if (!state) return;
        state.picked = null;
        (state.options || []).forEach(o => {
            const el = document.getElementById(`nsm-opt-${modalId}-${o.val}`);
            if (el) {
                el.classList.remove('picked', 'picking');
                el.style.borderColor = '#E5E7EB';
                el.style.background  = '#FAFAFA';
                el.querySelector('input').checked = false;
            }
        });
    },

    setLoading(submitId) {
        const btn = document.getElementById(submitId);
        if (btn) {
            btn._orig = btn.innerHTML;
            btn.innerHTML = '<div class="nsm-spinner"></div> Menyimpan...';
            btn.disabled = true;
        }
    },

    shakeOptions(modalId) {
        const wrap = document.getElementById(`nsm-opts-${modalId}`);
        if (wrap) {
            wrap.classList.remove('nsm-shake');
            void wrap.offsetWidth;
            wrap.classList.add('nsm-shake');
        }
    }
};

// ESC closes
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && NSM.current) NSM.close(NSM.current);
});
</script>
@endpush

{{-- ════════════════════════════════════════════════════════
     BACKDROP HELPERS MACRO
     ════════════════════════════════════════════════════════ --}}
@php
function nsmBd($id) {
    return '<div id="nsm-bd-'.$id.'" class="nsm-backdrop" onclick="NSM.close(\''.addslashes($id).'\')"></div>';
}
@endphp

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 1 — SCREENING DOKUMEN                        │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-screening" class="nsm-backdrop" onclick="NSM.close('screening')"></div>
<div id="nsm-pn-screening" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#1E40AF 0%,#2563EB 55%,#7C3AED 100%)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 1 / 6</div>
                <h4 class="nsm-title">📄 Screening Dokumen</h4>
                <div class="nsm-subtitle" id="nsm-scr-name"></div>
            </div>
            <button class="nsm-close" onclick="NSM.close('screening')">✕</button>
        </div>
        {{-- mini stepper --}}
        <div style="display:flex;align-items:center;gap:4px;margin-top:14px;position:relative;z-index:1;">
            @foreach(['Dok','Pre Int','Psiko','Interview','MCU','Kontrak'] as $si => $sl)
            <div style="padding:3px 9px;border-radius:20px;font-size:9.5px;font-weight:700;white-space:nowrap;
                background:{{ $si===0 ? 'rgba(255,255,255,.92)' : 'rgba(255,255,255,.14)' }};
                color:{{ $si===0 ? '#1D4ED8' : 'rgba(255,255,255,.55)' }};">
                {{ $si===0 ? '● ' : '' }}{{ $sl }}
            </div>
            @if($si<5)<div style="flex:1;height:1px;background:rgba(255,255,255,.2);min-width:3px;"></div>@endif
            @endforeach
        </div>
    </div>

    <form method="POST" id="nsm-form-screening" onsubmit="nsmSubmit(event,'screening')">
        @csrf
        <div class="nsm-body">
            <div id="nsm-scr-chip" class="nsm-chip" style="display:none">
                <div class="nsm-chip-avatar" id="nsm-scr-av" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-scr-nm"></div>
                    <div class="nsm-chip-role" id="nsm-scr-job"></div>
                </div>
            </div>

            <div class="nsm-label">Hasil Review Dokumen</div>
            <div class="nsm-options cols-3" id="nsm-opts-screening">
                @foreach([
                    ['passed',  '✅','Lulus',  'Lanjut Pre Interview', '#059669','#D1FAE5','#86EFAC','linear-gradient(135deg,#059669,#10B981)','0 4px 16px rgba(5,150,105,.35)'],
                    ['on_hold', '⏸️','Hold',   'Dokumen perlu dilengkapi','#D97706','#FEF3C7','#FCD34D','linear-gradient(135deg,#D97706,#F59E0B)','0 4px 16px rgba(217,119,6,.35)'],
                    ['failed',  '❌','Ditolak','Tidak memenuhi syarat','#DC2626','#FEE2E2','#FCA5A5','linear-gradient(135deg,#DC2626,#EF4444)','0 4px 16px rgba(220,38,38,.35)'],
                ] as [$val,$em,$lb,$ht,$col,$bg,$bor,$gr,$sh])
                <label id="nsm-opt-screening-{{ $val }}" class="nsm-option"
                    onclick="NSM.pick('screening','{{ $val }}',{border:'{{ $bor }}',bg:'{{ $bg }}',grad:'{{ $gr }}',shadow:'{{ $sh }}'})">
                    <input type="radio" name="result" value="{{ $val }}" style="display:none">
                    <span class="nsm-option-emoji">{{ $em }}</span>
                    <span class="nsm-option-label" style="color:{{ $col }}">{{ $lb }}</span>
                    <span class="nsm-option-hint">{{ $ht }}</span>
                </label>
                @endforeach
            </div>

            <div class="nsm-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;">(0–100, opsional)</span></div>
            <input type="number" name="score" class="nsm-input" min="0" max="100" step="1" placeholder="Contoh: 85" style="margin-bottom:10px;">

            <div class="nsm-label">Catatan</div>
            <textarea name="notes" class="nsm-textarea" rows="3"
                placeholder="Tuliskan catatan hasil review dokumen kandidat (opsional)..."></textarea>
        </div>

        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('screening')">Batal</button>
            <button type="submit" id="nsm-submit-screening" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);box-shadow:0 4px 16px rgba(37,99,235,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil Screening
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 2 — JADWAL PRE INTERVIEW                     │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-pi-jadwal" class="nsm-backdrop" onclick="NSM.close('pi-jadwal')"></div>
<div id="nsm-pn-pi-jadwal" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 2 / 6</div>
                <h4 class="nsm-title">🗓️ Jadwal Pre Interview</h4>
                <div class="nsm-subtitle">Wawancara awal oleh Tim HR</div>
            </div>
            <button class="nsm-close" onclick="NSM.close('pi-jadwal')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.pre-interview.schedule') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-pi-app-id">
        <div class="nsm-body">
            <div class="nsm-chip" id="nsm-pi-chip">
                <div class="nsm-chip-avatar" id="nsm-pi-av" style="background:linear-gradient(135deg,#4C1D95,#7C3AED)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-pi-nm"></div>
                    <div class="nsm-chip-role">Pre Interview HR</div>
                </div>
            </div>
            <div style="margin-bottom:14px">
                <div class="nsm-label">Tanggal & Waktu <span style="color:#EF4444">*</span></div>
                <input type="datetime-local" name="scheduled_at" class="nsm-input" required>
            </div>
            @include('hrd.nonstaff._location-picker', ['idx' => 'pi-jadwal'])
            <div class="nsm-label" style="margin-top:14px;">Catatan untuk Kandidat</div>
            <textarea name="notes" class="nsm-textarea" rows="2" placeholder="Persiapan, dokumen yang dibawa..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('pi-jadwal')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#4C1D95,#7C3AED);box-shadow:0 4px 16px rgba(124,58,237,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Simpan Jadwal
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 2B — HASIL PRE INTERVIEW                     │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-pi-hasil" class="nsm-backdrop" onclick="NSM.close('pi-hasil')"></div>
<div id="nsm-pn-pi-hasil" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 2 / 6</div>
                <h4 class="nsm-title">📝 Hasil Pre Interview HR</h4>
            </div>
            <button class="nsm-close" onclick="NSM.close('pi-hasil')">✕</button>
        </div>
    </div>
    <form method="POST" id="nsm-form-pi-hasil" onsubmit="nsmSubmit(event,'pi-hasil')">
        @csrf
        <div class="nsm-body">
            <div class="nsm-label">Rekomendasi</div>
            <div class="nsm-options cols-2" id="nsm-opts-pi-hasil">
                @foreach([
                    ['pass','✅','Lulus','Lanjut ke Psikotest / Interview HR','#059669','#D1FAE5','#86EFAC','linear-gradient(135deg,#059669,#10B981)','0 4px 16px rgba(5,150,105,.35)'],
                    ['fail','❌','Tidak Lulus','Proses rekrutmen dihentikan','#DC2626','#FEE2E2','#FCA5A5','linear-gradient(135deg,#DC2626,#EF4444)','0 4px 16px rgba(220,38,38,.35)'],
                ] as [$val,$em,$lb,$ht,$col,$bg,$bor,$gr,$sh])
                <label id="nsm-opt-pi-hasil-{{ $val }}" class="nsm-option"
                    onclick="NSM.pick('pi-hasil','{{ $val }}',{border:'{{ $bor }}',bg:'{{ $bg }}',grad:'{{ $gr }}',shadow:'{{ $sh }}'})">
                    <input type="radio" name="recommendation" value="{{ $val }}" style="display:none">
                    <span class="nsm-option-emoji">{{ $em }}</span>
                    <span class="nsm-option-label" style="color:{{ $col }}">{{ $lb }}</span>
                    <span class="nsm-option-hint">{{ $ht }}</span>
                </label>
                @endforeach
            </div>
            <div class="nsm-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;">(0–100, opsional)</span></div>
            <input type="number" name="total_score" class="nsm-input" min="0" max="100" step="1" placeholder="Contoh: 78" style="margin-bottom:10px;">

            <div class="nsm-label">Catatan Pewawancara</div>
            <textarea name="notes" class="nsm-textarea" rows="2" placeholder="Catatan hasil wawancara..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('pi-hasil')">Batal</button>
            <button type="submit" id="nsm-submit-pi-hasil" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);box-shadow:0 4px 16px rgba(37,99,235,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 3 — ASSIGN PSIKOTEST                         │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-psiko" class="nsm-backdrop" onclick="NSM.close('psiko')"></div>
<div id="nsm-pn-psiko" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#78350F,#D97706,#F59E0B)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 3 / 6 · Opsional</div>
                <h4 class="nsm-title">📋 Assign Psikotest</h4>
                <div class="nsm-subtitle" id="nsm-psiko-sub"></div>
            </div>
            <button class="nsm-close" onclick="NSM.close('psiko')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.psikotest.assign') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-psiko-app-id">
        <div class="nsm-body">
            <div class="nsm-chip">
                <div class="nsm-chip-avatar" id="nsm-psiko-av" style="background:linear-gradient(135deg,#78350F,#D97706)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-psiko-nm"></div>
                    <div class="nsm-chip-role">Psikotest CBT — Opsional</div>
                </div>
            </div>
            <div class="nsm-grid-2" style="margin-bottom:14px">
                <div style="grid-column:1/-1">
                    <div class="nsm-label">Paket Psikotest <span style="color:#EF4444">*</span></div>
                    <select name="package_id" class="nsm-input" required style="cursor:pointer">
                        <option value="">— Pilih paket —</option>
                        @isset($packages)
                        @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->duration_minutes }} mnt)</option>
                        @endforeach
                        @endisset
                    </select>
                </div>
                <div style="grid-column:1/-1">
                    <div class="nsm-label">Batas Pengerjaan <span style="color:#EF4444">*</span></div>
                    <input type="datetime-local" name="expires_at" class="nsm-input" required
                        min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                </div>
            </div>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('psiko')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#78350F,#D97706);box-shadow:0 4px 16px rgba(217,119,6,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Assign Psikotest
            </button>
        </div>
    </form>
</div>

{{-- MODAL 3B — LEWATI PSIKOTEST --}}
<div id="nsm-bd-psiko-skip" class="nsm-backdrop" onclick="NSM.close('psiko-skip')"></div>
<div id="nsm-pn-psiko-skip" class="nsm-panel" style="width:min(380px,94vw)">
    <div class="nsm-header" style="background:linear-gradient(135deg,#064E3B,#059669)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 3 / 6</div>
                <h4 class="nsm-title">⏭️ Lewati Psikotest</h4>
            </div>
            <button class="nsm-close" onclick="NSM.close('psiko-skip')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.psikotest.skip') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-skip-app-id">
        <div class="nsm-body" style="text-align:center;padding:24px">
            <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#D1FAE5,#A7F3D0);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:30px;">⏭️</div>
            <div style="font-size:15px;font-weight:700;color:#0F172A;margin-bottom:6px;" id="nsm-skip-nm"></div>
            <p style="font-size:13px;color:#64748B;line-height:1.65;margin:0">
                Kandidat akan <strong style="color:#059669">langsung dilanjutkan ke Interview HR</strong> tanpa mengikuti sesi psikotest.
            </p>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('psiko-skip')">Kembali</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#059669,#10B981);box-shadow:0 4px 16px rgba(5,150,105,.35)">
                Ya, Lewati Psikotest
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 4 — JADWAL INTERVIEW HR                      │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-iv-hr" class="nsm-backdrop" onclick="NSM.close('iv-hr')"></div>
<div id="nsm-pn-iv-hr" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#1E3A8A,#2563EB)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 4 / 6</div>
                <h4 class="nsm-title">🧑‍💼 Jadwal Interview HR</h4>
            </div>
            <button class="nsm-close" onclick="NSM.close('iv-hr')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.interview.schedule-hr') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-ivhr-app-id">
        <div class="nsm-body">
            <div class="nsm-chip">
                <div class="nsm-chip-avatar" id="nsm-ivhr-av" style="background:linear-gradient(135deg,#1E3A8A,#2563EB)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-ivhr-nm"></div>
                    <div class="nsm-chip-role" id="nsm-ivhr-job"></div>
                </div>
            </div>
            <div style="margin-bottom:14px">
                <div class="nsm-label">Tanggal & Waktu <span style="color:#EF4444">*</span></div>
                <input type="datetime-local" name="scheduled_at" class="nsm-input" required>
            </div>
            @include('hrd.nonstaff._location-picker', ['idx' => 'iv-hr'])
            <div class="nsm-label" style="margin-top:14px;">Catatan</div>
            <textarea name="notes" class="nsm-textarea" rows="2" placeholder="Materi yang akan dibahas..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('iv-hr')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#1E3A8A,#2563EB);box-shadow:0 4px 16px rgba(37,99,235,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Simpan Jadwal
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 4B — JADWAL INTERVIEW USER                    │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-iv-user" class="nsm-backdrop" onclick="NSM.close('iv-user')"></div>
<div id="nsm-pn-iv-user" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#065F46,#059669)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 3 / 7</div>
                <h4 class="nsm-title">👥 Jadwal Interview User</h4>
            </div>
            <button class="nsm-close" onclick="NSM.close('iv-user')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.interview-user.schedule') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-ivuser-app-id">
        <div class="nsm-body">
            <div class="nsm-chip">
                <div class="nsm-chip-avatar" id="nsm-ivuser-av" style="background:linear-gradient(135deg,#065F46,#059669)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-ivuser-nm"></div>
                    <div class="nsm-chip-role" id="nsm-ivuser-job"></div>
                </div>
            </div>
            <div style="margin-bottom:14px">
                <div class="nsm-label">Tanggal & Waktu <span style="color:#EF4444">*</span></div>
                <input type="datetime-local" name="scheduled_at" class="nsm-input" required>
            </div>
            @include('hrd.nonstaff._location-picker', ['idx' => 'iv-user'])
            <div class="nsm-label" style="margin-top:14px;">Catatan</div>
            <textarea name="notes" class="nsm-textarea" rows="2" placeholder="Materi interview, hal yang perlu disiapkan..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('iv-user')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#065F46,#059669);box-shadow:0 4px 16px rgba(5,150,105,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Simpan Jadwal
            </button>
        </div>
    </form>
</div>

{{-- MODAL 4C — HASIL INTERVIEW --}}
<div id="nsm-bd-iv-hasil" class="nsm-backdrop" onclick="NSM.close('iv-hasil')"></div>
<div id="nsm-pn-iv-hasil" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#1E3A8A,#059669)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 4 / 6</div>
                <h4 class="nsm-title">📊 Hasil Interview</h4>
                <div class="nsm-subtitle" id="nsm-ivh-type"></div>
            </div>
            <button class="nsm-close" onclick="NSM.close('iv-hasil')">✕</button>
        </div>
    </div>
    <form method="POST" id="nsm-form-iv-hasil" onsubmit="nsmSubmit(event,'iv-hasil')">
        @csrf
        <div class="nsm-body">
            <div class="nsm-label">Hasil</div>
            <div class="nsm-options cols-2" id="nsm-opts-iv-hasil">
                @foreach([
                    ['pass','✅','Lulus','Lanjut ke tahap berikutnya','#059669','#D1FAE5','#86EFAC','linear-gradient(135deg,#059669,#10B981)','0 4px 16px rgba(5,150,105,.35)'],
                    ['fail','❌','Tidak Lulus','Proses dihentikan','#DC2626','#FEE2E2','#FCA5A5','linear-gradient(135deg,#DC2626,#EF4444)','0 4px 16px rgba(220,38,38,.35)'],
                ] as [$val,$em,$lb,$ht,$col,$bg,$bor,$gr,$sh])
                <label id="nsm-opt-iv-hasil-{{ $val }}" class="nsm-option"
                    onclick="NSM.pick('iv-hasil','{{ $val }}',{border:'{{ $bor }}',bg:'{{ $bg }}',grad:'{{ $gr }}',shadow:'{{ $sh }}'})">
                    <input type="radio" name="recommendation" value="{{ $val }}" style="display:none">
                    <span class="nsm-option-emoji">{{ $em }}</span>
                    <span class="nsm-option-label" style="color:{{ $col }}">{{ $lb }}</span>
                    <span class="nsm-option-hint">{{ $ht }}</span>
                </label>
                @endforeach
            </div>
            <div class="nsm-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;">(0–100, opsional)</span></div>
            <input type="number" name="total_score" class="nsm-input" min="0" max="100" step="1" placeholder="Contoh: 80" style="margin-bottom:10px;">

            <div class="nsm-label">Catatan Pewawancara</div>
            <textarea name="notes" class="nsm-textarea" rows="2" placeholder="Kesan, penilaian, catatan..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('iv-hasil')">Batal</button>
            <button type="submit" id="nsm-submit-iv-hasil" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#1E3A8A,#059669);box-shadow:0 4px 16px rgba(37,99,235,.3)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 5 — JADWAL MEDICAL                           │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-mcu" class="nsm-backdrop" onclick="NSM.close('mcu')"></div>
<div id="nsm-pn-mcu" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#022C22,#059669,#34D399)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 5 / 6</div>
                <h4 class="nsm-title">🏥 Jadwal Medical Check Up</h4>
                <div class="nsm-subtitle">Jadwalkan & terbitkan surat pengantar</div>
            </div>
            <button class="nsm-close" onclick="NSM.close('mcu')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.medical.schedule') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-mcu-app-id">
        <div class="nsm-body">
            <div class="nsm-chip">
                <div class="nsm-chip-avatar" id="nsm-mcu-av" style="background:linear-gradient(135deg,#059669,#34D399)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-mcu-nm"></div>
                    <div class="nsm-chip-role">Medical Check Up</div>
                </div>
            </div>
            <div style="margin-bottom:14px">
                <div class="nsm-label">Pilih Klinik / RS <span style="color:#EF4444">*</span></div>
                <select name="clinic_id" id="nsm-mcu-clinic" class="nsm-input" onchange="nsmFillMcuClinic()" required>
                    <option value="">— Pilih dari master klinik —</option>
                    @foreach(\App\Models\Clinic::active()->orderBy('name')->get() as $cl)
                    <option value="{{ $cl->id }}"
                            data-name="{{ $cl->name }}"
                            data-address="{{ $cl->address }}"
                            data-phone="{{ $cl->phone }}">
                        {{ $cl->code }} · {{ $cl->name }}{{ $cl->city ? ' — '.$cl->city : '' }}
                    </option>
                    @endforeach
                </select>
                <div style="font-size:11px;color:#94A3B8;margin-top:5px;">
                    💡 Daftar dikelola di <a href="{{ route('admin.clinics.index') }}" target="_blank" style="color:#059669;font-weight:700;text-decoration:none;">Admin → Master Klinik / RS</a>
                </div>
            </div>

            <div id="nsm-mcu-clinic-preview" style="display:none;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:11px;padding:11px 14px;margin-bottom:14px;">
                <div style="font-size:13px;font-weight:700;color:#065F46;" id="nsm-mcu-clinic-name"></div>
                <div style="font-size:11.5px;color:#047857;margin-top:3px;" id="nsm-mcu-clinic-addr"></div>
                <div style="font-size:11.5px;color:#047857;" id="nsm-mcu-clinic-phone"></div>
            </div>

            <input type="hidden" name="clinic_name" id="nsm-mcu-clinic-name-hidden">
            <input type="hidden" name="clinic_address" id="nsm-mcu-clinic-addr-hidden">
            <input type="hidden" name="clinic_phone" id="nsm-mcu-clinic-phone-hidden">

            <div class="nsm-label">Tanggal MCU <span style="color:#EF4444">*</span></div>
            <div class="nsm-dp-wrap">
                <i class="bi bi-calendar-heart-fill nsm-dp-icon"></i>
                <input type="text" name="scheduled_date" id="nsm-mcu-date" class="nsm-dp" required
                       placeholder="Pilih tanggal MCU" autocomplete="off"
                       data-mindate="{{ now()->addDay()->format('Y-m-d') }}">
                <i class="bi bi-chevron-down nsm-dp-chevron"></i>
            </div>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('mcu')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#059669,#10B981);box-shadow:0 4px 16px rgba(5,150,105,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                Simpan & Terbitkan Surat
            </button>
        </div>
    </form>
</div>

{{-- MODAL 5B — HASIL MCU --}}
<div id="nsm-bd-mcu-hasil" class="nsm-backdrop" onclick="NSM.close('mcu-hasil')"></div>
<div id="nsm-pn-mcu-hasil" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#059669,#0891B2)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 5 / 6</div>
                <h4 class="nsm-title">🔬 Input Hasil MCU</h4>
            </div>
            <button class="nsm-close" onclick="NSM.close('mcu-hasil')">✕</button>
        </div>
    </div>
    <form method="POST" id="nsm-form-mcu-hasil" onsubmit="nsmSubmit(event,'mcu-hasil')">
        @csrf
        <div class="nsm-body">
            <div class="nsm-label">Hasil Pemeriksaan</div>
            <div class="nsm-options cols-3" id="nsm-opts-mcu-hasil">
                @foreach([
                    ['fit',           '💚','Fit',          'Sehat, lanjut kontrak','#059669','#D1FAE5','#86EFAC','linear-gradient(135deg,#059669,#10B981)','0 4px 16px rgba(5,150,105,.35)'],
                    ['fit_with_notes', '📋','Fit + Catatan','Ada catatan medis',     '#D97706','#FEF3C7','#FCD34D','linear-gradient(135deg,#D97706,#F59E0B)','0 4px 16px rgba(217,119,6,.35)'],
                    ['unfit',         '❌','Unfit',        'Tidak memenuhi syarat', '#DC2626','#FEE2E2','#FCA5A5','linear-gradient(135deg,#DC2626,#EF4444)','0 4px 16px rgba(220,38,38,.35)'],
                ] as [$val,$em,$lb,$ht,$col,$bg,$bor,$gr,$sh])
                <label id="nsm-opt-mcu-hasil-{{ $val }}" class="nsm-option"
                    onclick="NSM.pick('mcu-hasil','{{ $val }}',{border:'{{ $bor }}',bg:'{{ $bg }}',grad:'{{ $gr }}',shadow:'{{ $sh }}'})">
                    <input type="radio" name="result" value="{{ $val }}" style="display:none">
                    <span class="nsm-option-emoji">{{ $em }}</span>
                    <span class="nsm-option-label" style="color:{{ $col }}">{{ $lb }}</span>
                    <span class="nsm-option-hint">{{ $ht }}</span>
                </label>
                @endforeach
            </div>
            <div class="nsm-label">Catatan Hasil / Keterangan Dokter</div>
            <textarea name="result_notes" class="nsm-textarea" rows="2" placeholder="Catatan dokter, hasil lab..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('mcu-hasil')">Batal</button>
            <button type="submit" id="nsm-submit-mcu-hasil" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#059669,#0891B2);box-shadow:0 4px 16px rgba(5,150,105,.3)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil MCU
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 6 — TERBITKAN KONTRAK                        │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-kontrak" class="nsm-backdrop" onclick="NSM.close('kontrak')"></div>
<div id="nsm-pn-kontrak" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#7F1D1D,#B91C1C,#DC2626)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 6 / 6 · Final</div>
                <h4 class="nsm-title">🎉 Terbitkan Surat Kontrak</h4>
                <div class="nsm-subtitle">Kandidat resmi diterima bekerja</div>
            </div>
            <button class="nsm-close" onclick="NSM.close('kontrak')">✕</button>
        </div>
        {{-- Confetti dots decoration --}}
        <div style="display:flex;gap:5px;margin-top:13px;position:relative;z-index:1;">
            @foreach(['#FEF08A','#FCA5A5','#86EFAC','#93C5FD','#F9A8D4','#C4B5FD'] as $c)
            <div style="width:7px;height:7px;border-radius:50%;background:{{ $c }};opacity:.8;"></div>
            @endforeach
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.contract.issue') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-kontrak-app-id">
        <div class="nsm-body">
            <div class="nsm-chip" style="background:#FFF5F5;border-color:#FECACA;">
                <div class="nsm-chip-avatar" id="nsm-kontrak-av" style="background:linear-gradient(135deg,#7F1D1D,#DC2626)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-kontrak-nm"></div>
                    <div class="nsm-chip-role" id="nsm-kontrak-job" style="color:#DC2626"></div>
                </div>
                <div style="margin-left:auto;background:#D1FAE5;color:#065F46;font-size:10px;font-weight:800;padding:3px 9px;border-radius:20px;flex-shrink:0;">✅ Tawaran Diterima</div>
            </div>

            {{-- ══ SUMMARY OFFERING YANG DISETUJUI ══ --}}
            <div style="background:linear-gradient(135deg,#F0FDF4,#ECFDF5);border:1.5px solid #86EFAC;border-radius:12px;padding:12px 14px;margin-bottom:14px;">
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:#065F46;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                    <i class="bi bi-check-circle-fill"></i>Data Offering Disetujui Kandidat
                </div>
                <table style="width:100%;font-size:12px;border-collapse:collapse;">
                    <tr><td style="color:#059669;padding:3px 0;width:110px;font-weight:600;">Disetujui pada</td><td style="color:#64748B;">:</td><td style="font-weight:700;color:#064E3B;padding:3px 0 3px 6px;" id="nsm-kontrak-accepted"></td></tr>
                    <tr><td style="color:#059669;padding:3px 0;font-weight:600;">Tgl Offering</td><td style="color:#64748B;">:</td><td style="color:#1E293B;padding:3px 0 3px 6px;" id="nsm-kontrak-offering-date"></td></tr>
                </table>
            </div>

            <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:#7F1D1D;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-pencil-square"></i>Detail Kontrak (auto-isi dari offering)
            </div>
            <div class="nsm-grid-2" style="margin-bottom:14px">
                <div style="grid-column:1/-1">
                    <div class="nsm-label">Posisi <span style="color:#EF4444">*</span></div>
                    <input type="text" name="position" id="nsm-kontrak-position" class="nsm-input" required readonly
                        style="background:#F8FAFC;cursor:not-allowed;" title="Diambil dari offering yang disetujui">
                </div>
                <div>
                    <div class="nsm-label">Tanggal Mulai Kerja <span style="color:#EF4444">*</span></div>
                    <input type="date" name="start_date" id="nsm-kontrak-start-date" class="nsm-input" required>
                    <div style="font-size:10.5px;color:#94A3B8;margin-top:3px;" id="nsm-kontrak-start-hint"></div>
                </div>
                <div>
                    <div class="nsm-label">Gaji (Rp) <span style="color:#EF4444">*</span></div>
                    <input type="number" name="salary" id="nsm-kontrak-salary" class="nsm-input" required min="0" placeholder="0">
                    <div style="font-size:10.5px;color:#94A3B8;margin-top:3px;">Ambil dari gaji offering yang disetujui</div>
                </div>
                <div style="grid-column:1/-1">
                    <div class="nsm-label">Catatan Kontrak</div>
                    <textarea name="notes" id="nsm-kontrak-notes" class="nsm-textarea" rows="2" placeholder="Benefit, catatan khusus..."></textarea>
                </div>
            </div>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('kontrak')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#B91C1C,#DC2626);box-shadow:0 4px 16px rgba(185,28,28,.4)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                Terbitkan Kontrak & Terima
            </button>
        </div>
    </form>
</div>

{{-- ┌──────────────────────────────────────────────────────┐ --}}
{{-- │  MODAL 7 — OFFERING / TAWARAN KERJA                  │ --}}
{{-- └──────────────────────────────────────────────────────┘ --}}
<div id="nsm-bd-offering" class="nsm-backdrop" onclick="NSM.close('offering')"></div>
<div id="nsm-pn-offering" class="nsm-panel">
    <div class="nsm-header" style="background:linear-gradient(135deg,#92400E,#D97706)">
        <div class="nsm-header-inner d-flex align-items-start justify-content-between gap-2">
            <div>
                <div class="nsm-step-tag">Non-Staff · Tahap 7 · Offering</div>
                <h4 class="nsm-title">📨 Kirim Tawaran Kerja</h4>
                <div class="nsm-subtitle" id="nsm-off-sub">Kandidat lulus MCU — siap ditawari</div>
            </div>
            <button class="nsm-close" onclick="NSM.close('offering')">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.offering.issue') }}">
        @csrf
        <input type="hidden" name="application_id" id="nsm-off-app-id">
        <div class="nsm-body">
            <div class="nsm-chip" style="background:#FFFBEB;border-color:#FDE68A;">
                <div class="nsm-chip-avatar" id="nsm-off-av" style="background:linear-gradient(135deg,#92400E,#D97706)"></div>
                <div>
                    <div class="nsm-chip-name" id="nsm-off-nm"></div>
                    <div class="nsm-chip-role" id="nsm-off-job" style="color:#D97706"></div>
                </div>
                <div style="margin-left:auto;background:#D1FAE5;color:#065F46;font-size:10px;font-weight:800;padding:3px 9px;border-radius:20px;flex-shrink:0;">MCU Fit ✅</div>
            </div>
            <div class="nsm-grid-2" style="margin-bottom:14px">
                <div>
                    <div class="nsm-label">Gaji Ditawarkan (Rp) <span style="color:#EF4444">*</span></div>
                    <input type="number" name="offered_salary" id="nsm-off-salary" class="nsm-input" required min="0" step="1000" placeholder="5000000">
                    <div id="nsm-off-range" style="font-size:11px;color:#94A3B8;margin-top:4px;"></div>
                </div>
                <div>
                    <div class="nsm-label">Tanggal Mulai Kerja <span style="color:#EF4444">*</span></div>
                    <input type="date" name="start_date" class="nsm-input" required>
                </div>
            </div>
            <div class="nsm-label">Tawaran Berlaku Sampai <span style="color:#EF4444">*</span></div>
            <input type="date" name="offering_expires" class="nsm-input" required style="margin-bottom:10px;">
            <div style="font-size:11px;color:#94A3B8;margin:-6px 0 10px;">Deadline kandidat memberikan jawaban</div>
            <div class="nsm-label">Catatan Tambahan</div>
            <textarea name="offering_notes" class="nsm-textarea" rows="2" placeholder="Tunjangan, benefit, masa probation..."></textarea>
        </div>
        <div class="nsm-footer">
            <button type="button" class="nsm-btn-cancel" onclick="NSM.close('offering')">Batal</button>
            <button type="submit" class="nsm-btn-submit"
                style="background:linear-gradient(135deg,#92400E,#D97706);box-shadow:0 4px 16px rgba(217,119,6,.35)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Buat Tawaran
            </button>
        </div>
    </form>
</div>

{{-- ══ GLOBAL JS ══════════════════════════════════════════ --}}
@push('scripts')
<script>
/* Register option state for modals with choices */
NSM.state = {
    'screening'  : { options: ['passed','on_hold','failed'].map(v=>({val:v})), picked:null },
    'pi-hasil'   : { options: ['pass','fail'].map(v=>({val:v})), picked:null },
    'iv-hasil'   : { options: ['pass','fail'].map(v=>({val:v})), picked:null },
    'mcu-hasil'  : { options: ['fit','fit_with_notes','unfit'].map(v=>({val:v})), picked:null },
};

/* ── Opener functions ─────────────────────────────── */
function openScr(appId, name, jobTitle) {
    document.getElementById('nsm-form-screening').action = '/hrd/nonstaff/doc-screening/'+appId+'/submit';
    document.getElementById('nsm-scr-name').textContent = name;
    document.getElementById('nsm-scr-av').textContent   = name.charAt(0);
    document.getElementById('nsm-scr-nm').textContent   = name;
    document.getElementById('nsm-scr-job').textContent  = jobTitle;
    document.getElementById('nsm-scr-chip').style.display = 'flex';
    NSM.resetOptions('screening');
    document.querySelector('#nsm-form-screening textarea').value = '';
    NSM.state['screening'].picked = null;
    NSM.open('screening');
}

function openPIJadwal(appId, name) {
    document.getElementById('nsm-pi-app-id').value     = appId;
    document.getElementById('nsm-pi-av').textContent   = name.charAt(0);
    document.getElementById('nsm-pi-nm').textContent   = name;
    NSM.open('pi-jadwal');
}

function openPIHasil(ivId) {
    document.getElementById('nsm-form-pi-hasil').action = '/hrd/nonstaff/pre-interview/'+ivId+'/result';
    NSM.resetOptions('pi-hasil');
    NSM.state['pi-hasil'].picked = null;
    NSM.open('pi-hasil');
}

function openPsiko(appId, name) {
    document.getElementById('nsm-psiko-app-id').value    = appId;
    document.getElementById('nsm-psiko-av').textContent  = name.charAt(0);
    document.getElementById('nsm-psiko-nm').textContent  = name;
    document.getElementById('nsm-psiko-sub').textContent = 'Kandidat: ' + name;
    NSM.open('psiko');
}

function openPsikoSkip(appId, name) {
    document.getElementById('nsm-skip-app-id').value   = appId;
    document.getElementById('nsm-skip-nm').textContent = name;
    NSM.open('psiko-skip');
}

function openIVHR(appId, name, job) {
    document.getElementById('nsm-ivhr-app-id').value   = appId;
    document.getElementById('nsm-ivhr-av').textContent = name.charAt(0);
    document.getElementById('nsm-ivhr-nm').textContent = name;
    document.getElementById('nsm-ivhr-job').textContent = job||'';
    NSM.open('iv-hr');
}

function openIVUser(appId, name, job) {
    document.getElementById('nsm-ivuser-app-id').value   = appId;
    document.getElementById('nsm-ivuser-av').textContent = name.charAt(0);
    document.getElementById('nsm-ivuser-nm').textContent = name;
    document.getElementById('nsm-ivuser-job').textContent = job||'';
    NSM.open('iv-user');
}

function openIVHasil(ivId, type) {
    // Route disesuaikan dengan tipe interview
    var base = type === 'hr'
        ? '/hrd/nonstaff/interview-hr/'
        : '/hrd/nonstaff/interview-user/';
    document.getElementById('nsm-form-iv-hasil').action = base + ivId + '/result';
    document.getElementById('nsm-ivh-type').textContent = type === 'hr' ? 'Interview HR' : 'Interview User';
    NSM.resetOptions('iv-hasil');
    NSM.state['iv-hasil'].picked = null;
    NSM.open('iv-hasil');
}

function openMCU(appId, name) {
    document.getElementById('nsm-mcu-app-id').value   = appId;
    document.getElementById('nsm-mcu-av').textContent = name.charAt(0);
    document.getElementById('nsm-mcu-nm').textContent = name;
    // Reset clinic selection
    const sel = document.getElementById('nsm-mcu-clinic');
    if (sel) sel.value = '';
    document.getElementById('nsm-mcu-clinic-preview').style.display = 'none';
    nsmFillMcuClinic();
    NSM.open('mcu');
}

// Auto-fill data klinik dari master saat pilih dropdown (single MCU schedule)
function nsmFillMcuClinic() {
    const sel = document.getElementById('nsm-mcu-clinic');
    if (!sel) return;
    const opt = sel.options[sel.selectedIndex];
    const name    = opt?.dataset.name    || '';
    const address = opt?.dataset.address || '';
    const phone   = opt?.dataset.phone   || '';

    document.getElementById('nsm-mcu-clinic-name-hidden').value  = name;
    document.getElementById('nsm-mcu-clinic-addr-hidden').value  = address;
    document.getElementById('nsm-mcu-clinic-phone-hidden').value = phone;

    if (sel.value) {
        document.getElementById('nsm-mcu-clinic-name').textContent  = '🏥 ' + name;
        document.getElementById('nsm-mcu-clinic-addr').textContent  = address ? '📍 ' + address : '';
        document.getElementById('nsm-mcu-clinic-phone').textContent = phone   ? '📞 ' + phone   : '';
        document.getElementById('nsm-mcu-clinic-preview').style.display = 'block';
    } else {
        document.getElementById('nsm-mcu-clinic-preview').style.display = 'none';
    }
}

function openMCUHasil(mcuId) {
    document.getElementById('nsm-form-mcu-hasil').action = '/hrd/nonstaff/medical/'+mcuId+'/result';
    NSM.resetOptions('mcu-hasil');
    NSM.state['mcu-hasil'].picked = null;
    NSM.open('mcu-hasil');
}

function openKontrak(data) {
    // DEPRECATED: modal kontrak digantikan slide-in CSS-only di 7-contract.blade.php.
    // Fungsi ini dibiarkan kosong agar referensi lama tidak error.
}

function openOffering(appId, name, jobTitle, salaryMin, salaryMax) {
    document.getElementById('nsm-off-app-id').value   = appId;
    document.getElementById('nsm-off-av').textContent = (name||'?').charAt(0);
    document.getElementById('nsm-off-nm').textContent = name||'';
    document.getElementById('nsm-off-job').textContent = jobTitle||'';

    // Pre-fill gaji dari salary_min & tampilkan rentang gaji posisi
    var minN = parseFloat(salaryMin) || 0;
    var maxN = parseFloat(salaryMax) || 0;
    var fmt  = function(n){ return 'Rp ' + n.toLocaleString('id-ID'); };
    var rangeEl = document.getElementById('nsm-off-range');
    if (minN || maxN) {
        rangeEl.textContent = 'Rentang gaji posisi: ' + fmt(minN) + (maxN ? ' – ' + fmt(maxN) : '');
    } else {
        rangeEl.textContent = '';
    }
    if (minN) document.getElementById('nsm-off-salary').value = minN;

    NSM.open('offering');
}

/* ── Submit handler with validation ──────────────── */
function nsmSubmit(e, modalId) {
    const state = NSM.state[modalId];
    if (state && !state.picked) {
        e.preventDefault();
        NSM.shakeOptions(modalId);
        // flash red border on options grid
        const opts = document.getElementById('nsm-opts-'+modalId);
        if (opts) {
            opts.style.filter = 'drop-shadow(0 0 4px rgba(239,68,68,.5))';
            setTimeout(() => opts.style.filter = '', 700);
        }
        return;
    }
    // Set loading
    NSM.setLoading('nsm-submit-'+modalId);
}

NSM.resetOptions = function(modalId) {
    const state = this.state[modalId];
    if (!state) return;
    state.picked = null;
    state.options.forEach(o => {
        const el = document.getElementById(`nsm-opt-${modalId}-${o.val}`);
        if (el) {
            el.classList.remove('picked','picking');
            el.style.borderColor = '#E5E7EB';
            el.style.background  = '#FAFAFA';
            const inp = el.querySelector('input');
            if (inp) inp.checked = false;
        }
    });
};

// Wire up validation forms
['pi-hasil','iv-hasil','mcu-hasil'].forEach(id => {
    const form = document.getElementById('nsm-form-'+id);
    if (form) form.addEventListener('submit', e => nsmSubmit(e, id));
});



</script>
@endpush