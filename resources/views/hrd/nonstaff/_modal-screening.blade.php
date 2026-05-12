{{-- ═══════════════════════════════════════════════════════════
     ANIMATED MODAL — Hasil Screening Dokumen
     Digunakan di: 1-doc-screening.blade.php
═══════════════════════════════════════════════════════════ --}}

{{-- Overlay backdrop custom --}}
<div id="msOverlay" onclick="closeMS()" style="
    display:none; position:fixed; inset:0; z-index:9998;
    background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);
    opacity:0; transition:opacity .3s ease;
"></div>

{{-- Modal Panel --}}
<div id="msPanel" style="
    display:none; position:fixed; z-index:9999;
    top:50%; left:50%; transform:translate(-50%,-60%) scale(.94);
    width:min(520px, 95vw);
    background:#fff; border-radius:24px;
    box-shadow:0 32px 80px rgba(0,0,0,.18), 0 0 0 1px rgba(255,255,255,.1);
    opacity:0; transition:opacity .3s ease, transform .35s cubic-bezier(.16,1,.3,1);
    overflow:hidden;
">
    {{-- Header gradient --}}
    <div id="msHeader" style="
        padding:24px 28px 20px;
        background:linear-gradient(135deg,#1D4ED8 0%,#2563EB 50%,#7C3AED 100%);
        position:relative; overflow:hidden;
    ">
        {{-- Decorative circles --}}
        <div style="position:absolute;top:-30px;right:-20px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
        <div style="position:absolute;bottom:-40px;left:60px;width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.06);"></div>

        <div class="d-flex align-items-start justify-content-between" style="position:relative;z-index:1;">
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.6);margin-bottom:6px;">Proses Rekrutmen Non-Staff</div>
                <h4 id="msTitle" style="font-family:'Sora',sans-serif;font-size:18px;font-weight:800;color:#fff;margin:0;line-height:1.3;">📄 Hasil Screening Dokumen</h4>
                <div id="msCandidateName" style="font-size:13px;color:rgba(255,255,255,.75);margin-top:5px;"></div>
            </div>
            <button onclick="closeMS()" style="
                width:32px;height:32px;border-radius:50%;
                background:rgba(255,255,255,.15); border:none; cursor:pointer;
                display:flex;align-items:center;justify-content:center;
                color:#fff; font-size:16px; transition:background .2s;
                flex-shrink:0; margin-left:12px;
            " onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">✕</button>
        </div>

        {{-- Step indicator --}}
        <div style="display:flex;align-items:center;gap:6px;margin-top:16px;position:relative;z-index:1;">
            @foreach(['Dok.','Pre Int.','Psiko','Interview','MCU','Kontrak'] as $i => $s)
            <div style="
                padding:3px 10px; border-radius:20px; font-size:10px; font-weight:700;
                background:{{ $i===0 ? 'rgba(255,255,255,.9)' : 'rgba(255,255,255,.15)' }};
                color:{{ $i===0 ? '#1D4ED8' : 'rgba(255,255,255,.6)' }};
                white-space:nowrap;
            ">{{ $i===0 ? '● ' : '' }}{{ $s }}</div>
            @if($i<5)<div style="flex:1;height:1px;background:rgba(255,255,255,.2);"></div>@endif
            @endforeach
        </div>
    </div>

    {{-- Body --}}
    <form method="POST" id="msForm">
        @csrf
        <div style="padding:24px 28px;">

            {{-- Pilihan Hasil --}}
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin-bottom:12px;">Hasil Review Dokumen</div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px;">
                @foreach([
                    ['passed',  '✅', 'Lulus',      'Lolos ke Pre Interview', '#059669','#D1FAE5','#A7F3D0'],
                    ['on_hold', '⏸️', 'Hold',       'Dokumen perlu dilengkapi','#D97706','#FEF3C7','#FDE68A'],
                    ['failed',  '❌', 'Ditolak',    'Tidak memenuhi syarat',   '#DC2626','#FEE2E2','#FECACA'],
                ] as [$val,$emoji,$label,$hint,$color,$bg,$border])
                <label id="ms_{{ $val }}" onclick="msPickResult('{{ $val }}','{{ $bg }}','{{ $color }}','{{ $border }}')"
                    style="
                        display:flex;flex-direction:column;align-items:center;
                        padding:14px 10px; border-radius:14px;
                        border:2px solid #E5E7EB; cursor:pointer;
                        transition:all .2s cubic-bezier(.16,1,.3,1);
                        background:#FAFAFA;
                    "
                    onmouseover="if(!this.classList.contains('ms-selected'))this.style.borderColor='#CBD5E1'"
                    onmouseout="if(!this.classList.contains('ms-selected'))this.style.borderColor='#E5E7EB'"
                >
                    <input type="radio" name="result" value="{{ $val }}" style="display:none;">
                    <span style="font-size:26px;line-height:1;margin-bottom:8px;">{{ $emoji }}</span>
                    <span style="font-size:13px;font-weight:700;color:{{ $color }};">{{ $label }}</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">{{ $hint }}</span>
                </label>
                @endforeach
            </div>

            {{-- Kandidat info chip (will be filled by JS) --}}
            <div id="msCandidateInfo" style="
                display:none; align-items:center; gap:10px;
                padding:12px 14px; border-radius:12px;
                background:#F8FAFC; border:1px solid #E2E8F0; margin-bottom:16px;
            ">
                <div id="msAvatar" style="
                    width:36px;height:36px;border-radius:50%;
                    background:linear-gradient(135deg,#2563EB,#7C3AED);
                    color:#fff;font-weight:700;font-size:14px;
                    display:flex;align-items:center;justify-content:center;flex-shrink:0;
                "></div>
                <div>
                    <div id="msInfoName" style="font-size:13.5px;font-weight:700;color:#0F172A;"></div>
                    <div id="msInfoJob" style="font-size:12px;color:#64748B;"></div>
                </div>
            </div>

            {{-- Catatan --}}
            <div>
                <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:8px;">Catatan</label>
                <textarea name="notes" id="msNotes" rows="3"
                    style="
                        width:100%; border:1.5px solid #E2E8F0; border-radius:12px;
                        padding:12px 14px; font-size:13.5px; font-family:inherit;
                        resize:none; transition:border-color .2s;
                        outline:none; color:#1E293B;
                    "
                    placeholder="Tuliskan catatan hasil review dokumen kandidat..."
                    onfocus="this.style.borderColor='#2563EB';this.style.boxShadow='0 0 0 3px rgba(37,99,235,.1)'"
                    onblur="this.style.borderColor='#E2E8F0';this.style.boxShadow='none'"
                ></textarea>
            </div>
        </div>

        {{-- Footer --}}
        <div style="
            padding:16px 28px 24px; display:flex; gap:10px;
            border-top:1px solid #F1F5F9;
        ">
            <button type="button" onclick="closeMS()" style="
                flex:1; padding:11px; border-radius:12px;
                border:1.5px solid #E2E8F0; background:#fff;
                font-size:13.5px; font-weight:600; color:#64748B;
                cursor:pointer; transition:all .2s;
            " onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='#fff'">
                Batal
            </button>
            <button type="submit" id="msSubmitBtn" style="
                flex:2; padding:11px; border-radius:12px;
                border:none;
                background:linear-gradient(135deg,#1D4ED8,#2563EB);
                font-size:13.5px; font-weight:700; color:#fff;
                cursor:pointer; transition:all .2s;
                display:flex; align-items:center; justify-content:center; gap:8px;
                box-shadow:0 4px 14px rgba(37,99,235,.35);
            "
            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(37,99,235,.4)'"
            onmouseout="this.style.transform='';this.style.boxShadow='0 4px 14px rgba(37,99,235,.35)'"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil Screening
            </button>
        </div>
    </form>
</div>

@once
@push('styles')
<style>
@keyframes msShimmer {
    0%,100%{opacity:1} 50%{opacity:.6}
}
@keyframes msBounceIn {
    0%{transform:translate(-50%,-60%) scale(.88);opacity:0}
    60%{transform:translate(-50%,-50%) scale(1.02)}
    100%{transform:translate(-50%,-50%) scale(1);opacity:1}
}
@keyframes msSlideOut {
    0%{transform:translate(-50%,-50%) scale(1);opacity:1}
    100%{transform:translate(-50%,-58%) scale(.94);opacity:0}
}
.ms-open  { animation: msBounceIn .38s cubic-bezier(.16,1,.3,1) forwards !important; }
.ms-close { animation: msSlideOut .25s ease forwards !important; }

.ms-selected { transform:scale(1.04) !important; box-shadow:0 6px 20px rgba(0,0,0,.1) !important; }

/* pulse ring on selected */
@keyframes msPulse {
    0%{box-shadow:0 0 0 0 rgba(37,99,235,.3)}
    70%{box-shadow:0 0 0 8px rgba(37,99,235,0)}
    100%{box-shadow:0 0 0 0 rgba(37,99,235,0)}
}
.ms-pulse { animation: msPulse .6s ease; }
</style>
@endpush
@push('scripts')
<script>
let _msResultSelected = false;

function openMS(appId, name, jobTitle) {
    // Set form action
    document.getElementById('msForm').action = '/hrd/nonstaff/doc-screening/' + appId + '/submit';

    // Fill candidate info
    document.getElementById('msCandidateName').textContent = name;
    document.getElementById('msAvatar').textContent = name.charAt(0).toUpperCase();
    document.getElementById('msInfoName').textContent = name;
    document.getElementById('msInfoJob').textContent = jobTitle;
    document.getElementById('msCandidateInfo').style.display = 'flex';

    // Reset state
    msResetResult();
    document.getElementById('msNotes').value = '';

    // Show
    const overlay = document.getElementById('msOverlay');
    const panel   = document.getElementById('msPanel');
    overlay.style.display = 'block';
    panel.style.display   = 'block';
    panel.classList.remove('ms-close');

    requestAnimationFrame(() => {
        overlay.style.opacity = '1';
        panel.classList.add('ms-open');
    });

    document.body.style.overflow = 'hidden';
}

function closeMS() {
    const overlay = document.getElementById('msOverlay');
    const panel   = document.getElementById('msPanel');

    overlay.style.opacity = '0';
    panel.classList.remove('ms-open');
    panel.classList.add('ms-close');

    setTimeout(() => {
        overlay.style.display = 'none';
        panel.style.display   = 'none';
        panel.classList.remove('ms-close');
        document.body.style.overflow = '';
    }, 260);
}

function msPickResult(val, bg, color, border) {
    msResetResult();
    const el = document.getElementById('ms_' + val);
    if (!el) return;
    el.style.borderColor = border;
    el.style.background  = bg;
    el.style.transform   = 'scale(1.04)';
    el.style.boxShadow   = '0 6px 20px rgba(0,0,0,.1)';
    el.classList.add('ms-pulse');
    el.querySelector('input').checked = true;

    // Update submit button color based on result
    const btn = document.getElementById('msSubmitBtn');
    const gradMap = {
        passed:  'linear-gradient(135deg,#059669,#10B981)',
        on_hold: 'linear-gradient(135deg,#D97706,#F59E0B)',
        failed:  'linear-gradient(135deg,#DC2626,#EF4444)',
    };
    const shadowMap = {
        passed:  '0 4px 14px rgba(5,150,105,.35)',
        on_hold: '0 4px 14px rgba(217,119,6,.35)',
        failed:  '0 4px 14px rgba(220,38,38,.35)',
    };
    btn.style.background  = gradMap[val] || gradMap.passed;
    btn.style.boxShadow   = shadowMap[val] || shadowMap.passed;
    _msResultSelected = true;

    setTimeout(() => el.classList.remove('ms-pulse'), 700);
}

function msResetResult() {
    ['passed','on_hold','failed'].forEach(x => {
        const el = document.getElementById('ms_' + x);
        if (el) {
            el.style.borderColor = '#E5E7EB';
            el.style.background  = '#FAFAFA';
            el.style.transform   = '';
            el.style.boxShadow   = '';
            el.querySelector('input').checked = false;
        }
    });
}

// Close on ESC
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMS(); });

// Validate before submit
document.getElementById('msForm')?.addEventListener('submit', function(e) {
    if (!_msResultSelected) {
        e.preventDefault();
        // shake the options
        const grid = document.querySelector('#msPanel .ms-grid');
        ['passed','on_hold','failed'].forEach(x => {
            const el = document.getElementById('ms_' + x);
            if (el) {
                el.style.animation = 'none';
                el.style.borderColor = '#FECACA';
                setTimeout(() => el.style.borderColor = '#E5E7EB', 800);
            }
        });
        return false;
    }
    // Loading state on button
    const btn = document.getElementById('msSubmitBtn');
    btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Menyimpan...';
    btn.disabled = true;
});
</script>
<style>
@keyframes spin { to { transform:rotate(360deg); } }
</style>
@endpush
@endonce
