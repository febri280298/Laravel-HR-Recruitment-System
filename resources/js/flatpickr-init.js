// ══════════════════════════════════════════════════════════════
// Flatpickr — global date/datetime/time picker untuk RecruitSys
// Auto-bind ke semua <input type="date|datetime-local|time">
// + selector custom: .flatpickr, [data-flatpickr]
// ══════════════════════════════════════════════════════════════

import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';

// ── Global theme: tema biru senada dengan UI RecruitSys ──
const ACCENT = '#2563EB';

// Locale default → Indonesia
flatpickr.localize(Indonesian);

// Default config global
const BASE_CFG = {
    allowInput: true,
    altInput: false,
    disableMobile: true, // pakai picker fp di mobile, jangan native
    monthSelectorType: 'static',
};

function bindAll(root = document) {
    // ── 1. <input type="date"> ──
    root.querySelectorAll('input[type="date"]:not([data-fp-init])').forEach(el => {
        el.dataset.fpInit = '1';
        const cfg = {
            ...BASE_CFG,
            dateFormat: 'Y-m-d',
            allowInput: true,
            altInput: true,
            altFormat: 'd M Y',
        };
        // Baca min/max dari atribut HTML native + dataset
        const min = el.getAttribute('min') || el.dataset.minDate || el.dataset.mindate;
        const max = el.getAttribute('max') || el.dataset.maxDate || el.dataset.maxdate;
        if (min) cfg.minDate = min;
        if (max) cfg.maxDate = max;
        // Convert ke text agar tidak bentrok dengan native picker
        el.type = 'text';
        el.placeholder = el.placeholder || 'Pilih tanggal';
        flatpickr(el, cfg);
    });

    // ── 2. <input type="datetime-local"> ──
    root.querySelectorAll('input[type="datetime-local"]:not([data-fp-init])').forEach(el => {
        el.dataset.fpInit = '1';
        const cfg = {
            ...BASE_CFG,
            enableTime: true,
            time_24hr: true,
            dateFormat: 'Y-m-d\\TH:i',
            altInput: true,
            altFormat: 'd M Y, H:i',
        };
        const min = el.getAttribute('min') || el.dataset.minDate || el.dataset.mindate;
        const max = el.getAttribute('max') || el.dataset.maxDate || el.dataset.maxdate;
        if (min) cfg.minDate = min;
        if (max) cfg.maxDate = max;
        el.type = 'text';
        el.placeholder = el.placeholder || 'Pilih tanggal & waktu';
        flatpickr(el, cfg);
    });

    // ── 3. <input type="time"> ──
    root.querySelectorAll('input[type="time"]:not([data-fp-init])').forEach(el => {
        el.dataset.fpInit = '1';
        el.type = 'text';
        el.placeholder = el.placeholder || 'hh:mm';
        flatpickr(el, {
            ...BASE_CFG,
            enableTime: true,
            noCalendar: true,
            dateFormat: 'H:i',
            time_24hr: true,
        });
    });

    // ── 4. Custom: .flatpickr / [data-flatpickr] (untuk override khusus) ──
    root.querySelectorAll('.flatpickr:not([data-fp-init]), [data-flatpickr]:not([data-fp-init])').forEach(el => {
        el.dataset.fpInit = '1';
        let opts = {};
        if (el.dataset.flatpickr) {
            try { opts = JSON.parse(el.dataset.flatpickr); } catch(e) {}
        }
        flatpickr(el, { ...BASE_CFG, ...opts });
    });
}

// ── Tema biru (override warna accent) ──
const STYLE_ID = 'flatpickr-recruitsys-theme';
if (!document.getElementById(STYLE_ID)) {
    const s = document.createElement('style');
    s.id = STYLE_ID;
    s.textContent = `
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected.inRange,
        .flatpickr-day.startRange.inRange,
        .flatpickr-day.endRange.inRange,
        .flatpickr-day.selected:focus,
        .flatpickr-day.startRange:focus,
        .flatpickr-day.endRange:focus,
        .flatpickr-day.selected:hover,
        .flatpickr-day.startRange:hover,
        .flatpickr-day.endRange:hover {
            background: ${ACCENT};
            border-color: ${ACCENT};
            color: #fff;
        }
        .flatpickr-day.today { border-color: ${ACCENT}; color: ${ACCENT}; font-weight: 700; }
        .flatpickr-day.today:hover { background: ${ACCENT}; color: #fff; }
        .flatpickr-months .flatpickr-month,
        .flatpickr-current-month input.cur-year,
        .flatpickr-monthDropdown-months,
        .flatpickr-weekdays,
        span.flatpickr-weekday {
            color: #1E293B;
        }
        .flatpickr-calendar {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
            border-radius: 12px !important;
            border: 1.5px solid #E2E8F0 !important;
            box-shadow: 0 8px 32px rgba(15,23,42,.12) !important;
        }
        .flatpickr-input[readonly], .flatpickr-input {
            background: #fff !important;
        }
    `;
    document.head.appendChild(s);
}

// ── Init on ready + observer untuk konten dinamis (modal/AJAX) ──
function init() { bindAll(document); }

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

// MutationObserver agar input baru (yang muncul dari modal/AJAX) ikut ke-bind
const mo = new MutationObserver(muts => {
    for (const m of muts) {
        for (const node of m.addedNodes) {
            if (node.nodeType === 1) bindAll(node);
        }
    }
});
mo.observe(document.documentElement, { childList: true, subtree: true });

// Expose untuk dipakai manual: window.fpRebind()
window.fpRebind = (root) => bindAll(root || document);
window.flatpickr = flatpickr;
