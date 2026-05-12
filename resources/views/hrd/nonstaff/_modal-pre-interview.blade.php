@include('hrd.nonstaff._modal-base')

{{-- Overlay --}}
<div id="am-overlay-pi" class="am-overlay" onclick="amClose('pi')"></div>
<div id="am-overlay-pi-hasil" class="am-overlay" onclick="amClose('pi-hasil')"></div>

{{-- MODAL: Jadwal Pre Interview --}}
<div id="am-panel-pi" class="am-panel">
    <div style="padding:22px 26px 18px;background:linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6);position:relative;overflow:hidden;">
        <div style="position:absolute;top:-25px;right:-25px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;">
            <div>
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.55);margin-bottom:5px;">Non-Staff · Tahap 2</div>
                <h4 style="font-family:'Sora',sans-serif;font-size:17px;font-weight:800;color:#fff;margin:0;">🗓️ Jadwal Pre Interview</h4>
                <div id="pi-name-label" style="font-size:13px;color:rgba(255,255,255,.7);margin-top:4px;"></div>
            </div>
            <button onclick="amClose('pi')" class="am-btn-cancel" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;font-size:15px;padding:0;flex:none;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.pre-interview.schedule') }}">
        @csrf
        <input type="hidden" name="application_id" id="pi-app-id">
        <div style="padding:22px 26px;">
            <div id="pi-candidate-chip" style="display:flex;align-items:center;gap:10px;padding:11px 14px;border-radius:12px;background:#F5F3FF;border:1px solid #DDD6FE;margin-bottom:18px;">
                <div id="pi-chip-avatar" style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#4C1D95);color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"></div>
                <div><div id="pi-chip-name" style="font-size:13px;font-weight:700;color:#4C1D95;"></div><div style="font-size:11px;color:#7C3AED;">Pre Interview oleh Tim HR</div></div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Tanggal & Waktu *</label>
                <input type="datetime-local" name="scheduled_at" class="form-control" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" style="border-radius:10px;border:1.5px solid #E2E8F0;font-size:13px;">
            </div>
            <div style="margin-bottom:14px;">
                @include('hrd.nonstaff._location-picker', ['idx' => 'pi-modal'])
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan</label>
                <textarea name="notes" class="am-textarea" rows="2" placeholder="Materi / info tambahan..."></textarea>
            </div>
        </div>
        <div style="padding:14px 26px 22px;display:flex;gap:10px;border-top:1px solid #F1F5F9;">
            <button type="button" onclick="amClose('pi')" class="am-btn-cancel">Batal</button>
            <button type="submit" class="am-btn-submit" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);box-shadow:0 4px 14px rgba(124,58,237,.35);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Simpan Jadwal
            </button>
        </div>
    </form>
</div>

{{-- MODAL: Input Hasil Pre Interview --}}
<div id="am-panel-pi-hasil" class="am-panel">
    <div style="padding:22px 26px 18px;background:linear-gradient(135deg,#1D4ED8,#7C3AED);position:relative;overflow:hidden;">
        <div style="position:absolute;top:-25px;right:-25px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;">
            <div>
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.55);margin-bottom:5px;">Non-Staff · Tahap 2</div>
                <h4 style="font-family:'Sora',sans-serif;font-size:17px;font-weight:800;color:#fff;margin:0;">📝 Hasil Pre Interview</h4>
            </div>
            <button onclick="amClose('pi-hasil')" class="am-btn-cancel" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;font-size:15px;padding:0;flex:none;">✕</button>
        </div>
    </div>
    <form method="POST" id="pi-hasil-form">
        @csrf
        <div style="padding:22px 26px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px;">
                @foreach([
                    ['pass','✅','Lulus','Lanjut ke Psikotest / Interview HR','#059669','#D1FAE5','#A7F3D0','linear-gradient(135deg,#059669,#10B981)','0 4px 14px rgba(5,150,105,.35)'],
                    ['fail','❌','Tidak Lulus','Proses rekrutmen dihentikan','#DC2626','#FEE2E2','#FECACA','linear-gradient(135deg,#DC2626,#EF4444)','0 4px 14px rgba(220,38,38,.35)'],
                ] as [$val,$emoji,$label,$hint,$color,$bg,$border,$grad,$shadow])
                <label id="am-opt-pi-hasil-{{ $val }}" class="am-option" onclick="amPickOption('pi-hasil','{{ $val }}')">
                    <input type="radio" name="recommendation" value="{{ $val }}" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">{{ $emoji }}</span>
                    <span style="font-size:13.5px;font-weight:700;color:{{ $color }};">{{ $label }}</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">{{ $hint }}</span>
                </label>
                @endforeach
            </div>
            <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan</label>
            <textarea name="notes" class="am-textarea" rows="2" placeholder="Catatan hasil wawancara..."></textarea>
        </div>
        <div style="padding:14px 26px 22px;display:flex;gap:10px;border-top:1px solid #F1F5F9;">
            <button type="button" onclick="amClose('pi-hasil')" class="am-btn-cancel">Batal</button>
            <button type="submit" id="am-submit-pi-hasil" class="am-btn-submit" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);box-shadow:0 4px 14px rgba(37,99,235,.35);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Hasil
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
window._AM['pi-hasil'] = {
    picked: null,
    options: [
        { val:'pass', bg:'#D1FAE5', border:'#A7F3D0', gradient:'linear-gradient(135deg,#059669,#10B981)', shadow:'0 4px 14px rgba(5,150,105,.35)' },
        { val:'fail', bg:'#FEE2E2', border:'#FECACA', gradient:'linear-gradient(135deg,#DC2626,#EF4444)', shadow:'0 4px 14px rgba(220,38,38,.35)' },
    ]
};

function openJadwalPI(appId, name) {
    document.getElementById('pi-app-id').value = appId;
    document.getElementById('pi-name-label').textContent = name;
    document.getElementById('pi-chip-avatar').textContent = name.charAt(0);
    document.getElementById('pi-chip-name').textContent = name;
    amOpen('pi');
}

function openHasilPI(ivId) {
    document.getElementById('pi-hasil-form').action = '/hrd/nonstaff/pre-interview/' + ivId + '/result';
    window._AM['pi-hasil'].picked = null;
    // reset options
    ['pass','fail'].forEach(v => {
        const el = document.getElementById('am-opt-pi-hasil-' + v);
        if(el){ el.classList.remove('picked'); el.style.borderColor='#E5E7EB'; el.style.background='#FAFAFA'; el.querySelector('input').checked=false; }
    });
    amOpen('pi-hasil');
}
</script>
@endpush
