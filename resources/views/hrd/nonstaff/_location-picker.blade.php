{{-- ═══════════════════════════════════════════════════════════
     _location-picker.blade.php — Lokasi: Offline atau Online
     Param: $idx unique suffix
     Submit field: name="location"
═══════════════════════════════════════════════════════════ --}}

{{-- $idx dipakai untuk DOM id (boleh hyphen) tapi $jsIdx untuk JS function name (harus tanpa hyphen) --}}
{{-- $modeLabel — opsional, default "Mode Interview" — bisa override untuk konteks lain (Assessment, MCU dsb) --}}
@php
    $jsIdx       = str_replace('-', '_', $idx);
    $modeLabel   = $modeLabel ?? 'Mode Interview';
    // API key Google Maps (Places). Kalau kosong, autocomplete tidak aktif
    // dan fallback ke input manual seperti biasa.
    $lpMapsKey   = \App\Models\SystemSetting::get('google_maps_api_key', '');
@endphp

<style>
.lp-mode-row { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:12px; }
.lp-mode {
    cursor:pointer; padding:11px 12px; border-radius:11px; border:2px solid #E2E8F0;
    background:#FAFAFA; display:flex; align-items:center; gap:10px;
    transition:all .15s; user-select:none;
}
.lp-mode:hover { border-color:#94A3B8; }
.lp-mode[data-mode="offline"].active { border-color:#DC2626; background:#FEF2F2; }
.lp-mode[data-mode="online"].active  { border-color:#0EA5E9; background:#F0F9FF; }
.lp-input {
    width:100%; border:1.5px solid #E2E8F0; border-radius:10px;
    padding:10px 13px 10px 38px; font-size:13.5px; font-family:inherit;
    outline:none; color:#1E293B; transition:border-color .2s, box-shadow .2s;
    box-sizing:border-box; background:#fff;
}
.lp-input:focus { border-color:#2563EB; box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.lp-pf-btn {
    background:#2D8CFF; color:#fff; border:none; padding:5px 10px;
    border-radius:6px; font-size:10.5px; font-weight:700; cursor:pointer;
    transition:opacity .15s;
}
.lp-pf-btn:hover { opacity:.85; }
.lp-pf-btn.teams { background:#5059C9; }
.lp-pf-btn.meet  { background:#00897B; }

/* Google Places Autocomplete dropdown — z-index supaya di atas modal
   (modal backdrop kita pakai z-index 9990/10000/10100). */
.pac-container {
    z-index: 10500 !important;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,.15);
    border: 1px solid #E2E8F0;
    margin-top: 4px;
    font-family: 'Plus Jakarta Sans','Segoe UI',sans-serif;
}
.pac-item {
    padding: 8px 12px;
    font-size: 13px;
    cursor: pointer;
    border-top: 1px solid #F1F5F9;
}
.pac-item:first-child { border-top: 0; }
.pac-item:hover { background: #F8FAFC; }
.pac-item-query { font-weight: 700; color: #1E293B; }
.pac-icon { margin-right: 8px; }
</style>

<div class="lp-wrap" id="lp-wrap-{{ $idx }}">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:6px;">
        {{ $modeLabel }} <span style="color:#EF4444;">*</span>
    </div>

    {{-- Mode toggle — pakai <button> agar click handler-nya pasti jalan --}}
    <div class="lp-mode-row">
        <button type="button" class="lp-mode" data-mode="offline" id="lp-mode-offline-{{ $idx }}"
            onclick="lpPick_{{ $jsIdx }}('offline')">
            <span style="font-size:22px;">🏢</span>
            <div style="text-align:left;">
                <div style="font-size:12.5px;font-weight:800;color:#0F172A;">Offline</div>
                <div style="font-size:10.5px;color:#94A3B8;">Tatap muka di kantor</div>
            </div>
        </button>
        <button type="button" class="lp-mode" data-mode="online" id="lp-mode-online-{{ $idx }}"
            onclick="lpPick_{{ $jsIdx }}('online')">
            <span style="font-size:22px;">💻</span>
            <div style="text-align:left;">
                <div style="font-size:12.5px;font-weight:800;color:#0F172A;">Online</div>
                <div style="font-size:10.5px;color:#94A3B8;">Zoom / Teams / Meet</div>
            </div>
        </button>
    </div>

    {{-- Hidden actual location field --}}
    <input type="hidden" name="location" id="lp-final-{{ $idx }}">

    {{-- OFFLINE: address + map preview --}}
    <div id="lp-offline-{{ $idx }}" style="display:none;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:6px;">
            Alamat Lokasi <span style="color:#EF4444;">*</span>
        </div>
        <div style="position:relative;">
            <i class="bi bi-geo-alt-fill" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#DC2626;font-size:14px;pointer-events:none;z-index:1;"></i>
            <input type="text" id="lp-addr-{{ $idx }}" oninput="lpUpdate_{{ $jsIdx }}()"
                placeholder="{{ $lpMapsKey ? 'Ketik nama tempat/perusahaan, mis: Bonecom Tricom Cikarang' : 'Mis: Ruang Meeting Lt.3, Jl. Sudirman No. 1, Jakarta' }}"
                class="lp-input" autocomplete="off"
                @if($lpMapsKey) data-lp-autocomplete="true" @endif>
        </div>
        <div id="lp-map-preview-{{ $idx }}" style="display:none;margin-top:8px;border-radius:10px;overflow:hidden;border:1.5px solid #E2E8F0;">
            <iframe id="lp-map-iframe-{{ $idx }}" width="100%" height="180" frameborder="0"
                style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <a id="lp-map-link-{{ $idx }}" target="_blank" rel="noopener"
                style="display:flex;align-items:center;justify-content:center;gap:6px;padding:8px 12px;background:#F8FAFC;color:#1D4ED8;text-decoration:none;font-size:11.5px;font-weight:700;border-top:1px solid #E2E8F0;">
                <i class="bi bi-box-arrow-up-right"></i> Buka di Google Maps
            </a>
        </div>
        @if($lpMapsKey)
            <div style="font-size:11px;color:#0891B2;margin-top:5px;display:flex;align-items:center;gap:5px;">
                <i class="bi bi-search"></i> Autocomplete Google Maps aktif — pilih dari saran untuk akurasi.
            </div>
        @else
            <div style="font-size:11px;color:#94A3B8;margin-top:5px;">💡 Map preview muncul setelah 5+ karakter. <span style="color:#D97706;">(Autocomplete nonaktif — set Google Maps API Key di Admin Settings)</span></div>
        @endif
    </div>

    {{-- ONLINE: meeting URL --}}
    <div id="lp-online-{{ $idx }}" style="display:none;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:6px;">
            Link Meeting <span style="color:#EF4444;">*</span>
        </div>
        <div style="position:relative;">
            <i class="bi bi-link-45deg" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#0EA5E9;font-size:16px;pointer-events:none;z-index:1;"></i>
            <input type="url" id="lp-url-{{ $idx }}" oninput="lpUpdate_{{ $jsIdx }}()"
                placeholder="https://zoom.us/j/123456789  •  https://teams.microsoft.com/..."
                class="lp-input" autocomplete="off" inputmode="url">
        </div>
        <div style="display:flex;gap:6px;margin-top:8px;flex-wrap:wrap;">
            <button type="button" class="lp-pf-btn"       onclick="lpPlatform_{{ $jsIdx }}('zoom')">Zoom</button>
            <button type="button" class="lp-pf-btn teams" onclick="lpPlatform_{{ $jsIdx }}('teams')">MS Teams</button>
            <button type="button" class="lp-pf-btn meet"  onclick="lpPlatform_{{ $jsIdx }}('meet')">Google Meet</button>
        </div>
        <div id="lp-url-preview-{{ $idx }}" style="display:none;margin-top:10px;padding:10px 14px;background:#F0F9FF;border:1.5px solid #BAE6FD;border-radius:10px;">
            <div style="font-size:10.5px;font-weight:700;color:#0369A1;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Link valid</div>
            <a id="lp-url-link-{{ $idx }}" target="_blank" rel="noopener"
                style="font-size:12px;color:#1D4ED8;word-break:break-all;text-decoration:none;font-weight:600;"></a>
        </div>
    </div>
</div>

@push('scripts')
@if($lpMapsKey)
{{-- Load Google Maps + Places API sekali per page (dedup via window flag).
     Callback initLpGoogleAutocomplete() akan attach autocomplete ke semua
     input dengan data-lp-autocomplete. --}}
<script>
(function() {
    if (window._lpMapsLoading || window._lpMapsReady) return;
    window._lpMapsLoading = true;
    window._lpMapsAutocompleteInstances = window._lpMapsAutocompleteInstances || new WeakSet();
    window.initLpGoogleAutocomplete = function() {
        window._lpMapsReady = true;
        document.querySelectorAll('input[data-lp-autocomplete="true"]').forEach(function(input) {
            if (window._lpMapsAutocompleteInstances.has(input)) return;
            try {
                const ac = new google.maps.places.Autocomplete(input, {
                    componentRestrictions: { country: 'id' },
                    fields: ['formatted_address', 'name', 'geometry'],
                });
                ac.addListener('place_changed', function() {
                    const p = ac.getPlace();
                    if (!p || (!p.formatted_address && !p.name)) return;
                    // Format: "Nama Tempat — Alamat Lengkap" supaya kontekstual di email
                    input.value = p.name && p.formatted_address && p.name !== p.formatted_address
                        ? p.name + ' — ' + p.formatted_address
                        : (p.formatted_address || p.name);
                    // Trigger oninput supaya map preview ikut update
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                });
                window._lpMapsAutocompleteInstances.add(input);
            } catch (e) {
                console.warn('Google Places Autocomplete init failed:', e);
            }
        });
    };
    const s = document.createElement('script');
    s.src = 'https://maps.googleapis.com/maps/api/js?key={{ $lpMapsKey }}&libraries=places&callback=initLpGoogleAutocomplete&loading=async';
    s.async = true; s.defer = true;
    s.onerror = function() {
        console.warn('Google Maps API gagal load — autocomplete tidak aktif. Cek API key & restriction.');
        window._lpMapsLoading = false;
    };
    document.head.appendChild(s);
})();
</script>
@endif
<script>
(function(){
    const IDX     = '{{ $idx }}';     // untuk DOM id (boleh hyphen)
    const JS_IDX  = '{{ $jsIdx }}';   // untuk window function name (tanpa hyphen)
    let mode = null;
    function $(id) { return document.getElementById(id + '-' + IDX); }

    function pick(m) {
        mode = m;
        const off = $('lp-mode-offline'), on = $('lp-mode-online');
        if (!off || !on) return;

        off.classList.toggle('active', m==='offline');
        on.classList.toggle('active',  m==='online');

        // Toggle visibility section
        const offSec = $('lp-offline'), onSec = $('lp-online');
        if (offSec) offSec.style.display = m==='offline' ? 'block' : 'none';
        if (onSec)  onSec.style.display  = m==='online'  ? 'block' : 'none';

        // Focus visible input untuk UX (kecuali pada init pertama agar tidak agresif)
        if (mode && document.activeElement && document.activeElement.tagName !== 'BODY') {
            setTimeout(() => {
                const inp = m==='offline' ? $('lp-addr') : $('lp-url');
                if (inp) inp.focus();
            }, 80);
        }

        // Re-init Google Places autocomplete kalau API sudah loaded dan ada
        // input yang belum di-attach (kasus modal dibuka beberapa kali).
        if (m === 'offline' && window._lpMapsReady && window.initLpGoogleAutocomplete) {
            setTimeout(window.initLpGoogleAutocomplete, 100);
        }

        update();
    }

    function platform(p) {
        const url = $('lp-url');
        if (p === 'zoom')  url.value = 'https://zoom.us/j/';
        if (p === 'teams') url.value = 'https://teams.microsoft.com/l/meetup-join/';
        if (p === 'meet')  url.value = 'https://meet.google.com/';
        url.focus();
        // Cursor di akhir
        url.setSelectionRange(url.value.length, url.value.length);
        update();
    }

    function update() {
        const final = $('lp-final');
        if (mode === 'offline') {
            const addr = $('lp-addr').value.trim();
            final.value = addr;
            if (addr.length >= 5) {
                const q = encodeURIComponent(addr);
                const apiKey = @json($lpMapsKey ?? '');
                // Prioritas: Maps Embed API (resmi, butuh API key) → fallback endpoint lama
                $('lp-map-iframe').src = apiKey
                    ? 'https://www.google.com/maps/embed/v1/place?key=' + apiKey + '&q=' + q
                    : 'https://www.google.com/maps?q=' + q + '&output=embed';
                $('lp-map-link').href  = 'https://www.google.com/maps/search/?api=1&query=' + q;
                $('lp-map-preview').style.display = 'block';
            } else {
                $('lp-map-preview').style.display = 'none';
            }
        } else if (mode === 'online') {
            const url = $('lp-url').value.trim();
            final.value = url;
            const valid = /^https?:\/\/.+\..+/.test(url);
            if (valid) {
                $('lp-url-link').href = url;
                $('lp-url-link').textContent = url;
                $('lp-url-preview').style.display = 'block';
            } else {
                $('lp-url-preview').style.display = 'none';
            }
        } else {
            final.value = '';
        }
    }

    // Expose — pakai JS_IDX (tanpa hyphen) supaya bisa dipanggil dari onclick attribute
    window['lpPick_' + JS_IDX]     = pick;
    window['lpPlatform_' + JS_IDX] = platform;
    window['lpUpdate_' + JS_IDX]   = update;

    // Default ke offline saat partial dimuat
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => pick('offline'));
    } else {
        // Delay sedikit supaya DOM siap dalam modal yg di-include
        setTimeout(() => pick('offline'), 0);
    }
})();
</script>
@endpush
