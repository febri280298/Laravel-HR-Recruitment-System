{{-- Modal Skip Universal Staff Flow --}}
<div id="skip-bd" onclick="closeStaffSkip()" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s ease;"></div>
<div id="skip-panel" style="display:none;position:fixed;z-index:10005;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(440px,94vw);background:#fff;border-radius:22px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;overflow:hidden;pointer-events:none;">
    <div style="padding:20px 24px 16px;background:linear-gradient(135deg,#78350F,#D97706,#FBBF24);position:relative;overflow:hidden;">
        <div style="position:absolute;top:-25px;right:-20px;width:110px;height:110px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Lewati Tahap — Staff</div>
                <h4 id="skip-title" style="font-size:17px;font-weight:800;color:#fff;margin:0;"></h4>
                <div id="skip-candidate" style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;"></div>
            </div>
            <button onclick="closeStaffSkip()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;"
                onmouseover="this.style.background='rgba(255,255,255,.28)';this.style.transform='rotate(90deg)'"
                onmouseout="this.style.background='rgba(255,255,255,.18)';this.style.transform=''">✕</button>
        </div>
    </div>
    <div style="margin:18px 22px 0;padding:13px 15px;background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:12px;display:flex;gap:10px;align-items:flex-start;">
        <span style="font-size:18px;flex-shrink:0;">⚠️</span>
        <div>
            <div style="font-size:12.5px;font-weight:700;color:#78350F;margin-bottom:2px;">Konfirmasi Lewati Tahap</div>
            <div id="skip-info-text" style="font-size:12px;color:#92400E;line-height:1.6;"></div>
        </div>
    </div>
    <form id="skip-form" method="POST" action="">
        @csrf
        <input type="hidden" name="application_id" id="skip-app-id">
        <input type="hidden" name="stage" id="skip-stage-val">
        <input type="hidden" name="reason" id="skip-reason-hidden" value="Dilewati oleh HRD">
        <div style="padding:16px 22px 4px;">
            <label style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;display:block;margin-bottom:7px;">Alasan Melewati Tahap <span style="color:#EF4444;">*</span></label>
            <textarea id="skip-reason-txt" name="reason_text" required minlength="5" rows="3"
                style="width:100%;border:1.5px solid #E2E8F0;border-radius:12px;padding:11px 14px;font-size:13.5px;font-family:inherit;resize:none;outline:none;color:#1E293B;"
                placeholder="Contoh: Kandidat sudah dikenal baik, tidak diperlukan tahap ini..."
                onfocus="this.style.borderColor='#D97706';this.style.boxShadow='0 0 0 3px rgba(217,119,6,.12)'"
                onblur="this.style.borderColor='#E2E8F0';this.style.boxShadow='none'"
                oninput="document.getElementById('skip-reason-hidden').value=this.value"></textarea>
        </div>
        <div style="margin:12px 22px 0;padding:10px 14px;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:11px;display:flex;align-items:center;gap:10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            <div style="font-size:12px;color:#065F46;">Kandidat akan lanjut ke: <strong style="color:#059669;" id="skip-next-label"></strong></div>
        </div>
        <div style="padding:16px 22px 22px;display:flex;gap:9px;margin-top:14px;border-top:1px solid #F1F5F9;">
            <button type="button" onclick="closeStaffSkip()" style="flex:1;padding:10px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:600;color:#64748B;cursor:pointer;">Batal</button>
            <button type="button" onmousedown="event.preventDefault();submitStaffSkip()" style="flex:2;padding:10px;border-radius:11px;border:none;background:linear-gradient(135deg,#D97706,#F59E0B);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/><polyline points="15 18 21 12 15 6"/></svg>
                Ya, Lewati Tahap Ini
            </button>
        </div>
    </form>
</div>
@once
@push('scripts')
<script>
const _staffSkipNextMap = {
    'screening'    : 'Interview HR & User',
    'interview_hr' : 'Interview User',
    'interview_user': 'Assessment',
    'assessment'   : 'MCU',
    'staff_medical': 'Offering Letter',
    'offering'     : 'Pemanggilan Kontrak',
};
const _staffSkipRoutes = {
    'screening'    : '{{ route("hrd.staff.screening.submit-new","__ID__") }}'.replace('__ID__',''),
    'interview_hr' : '{{ route("hrd.staff.interview.result-new","__IV__") }}'.replace('__IV__',''),
    'interview_user':'{{ route("hrd.staff.interview.result-new","__IV__") }}'.replace('__IV__',''),
    'assessment'   : '{{ route("hrd.staff.assessment.result","__AS__") }}'.replace('__AS__',''),
    'staff_medical': '{{ route("hrd.staff.medical.result","__MC__") }}'.replace('__MC__',''),
};
let _staffSkipAppId = null;
let _staffSkipStage = null;

function openStaffSkip(appId, name, stage, stageLabel) {
    _staffSkipAppId = appId;
    _staffSkipStage = stage;
    document.getElementById('skip-app-id').value       = appId;
    document.getElementById('skip-stage-val').value    = stage;
    document.getElementById('skip-title').textContent  = '⏭️ Lewati: ' + stageLabel;
    document.getElementById('skip-candidate').textContent = 'Kandidat: ' + name;
    document.getElementById('skip-next-label').textContent = _staffSkipNextMap[stage] || '-';
    document.getElementById('skip-info-text').textContent  = 'Tahap "' + stageLabel + '" akan dilewati untuk ' + name + '. Tindakan ini tidak dapat dibatalkan.';
    document.getElementById('skip-reason-txt').value   = '';
    document.getElementById('skip-reason-hidden').value = 'Dilewati oleh HRD';
    document.getElementById('skip-form').action = '{{ route("hrd.staff.skip") }}';
    const bd=document.getElementById('skip-bd'),pn=document.getElementById('skip-panel');
    bd.style.display='block'; pn.style.display='block';
    pn.style.pointerEvents='auto'; bd.style.pointerEvents='auto';
    requestAnimationFrame(()=>requestAnimationFrame(()=>{
        bd.style.opacity='1'; pn.style.opacity='1';
        pn.style.transform='translate(-50%,-50%) scale(1)';
        pn.style.transition='opacity .35s ease, transform .4s cubic-bezier(.16,1,.3,1)';
    }));
    document.body.style.overflow='hidden';
    setTimeout(()=>document.getElementById('skip-reason-txt').focus(), 420);
}
function closeStaffSkip() {
    const bd=document.getElementById('skip-bd'),pn=document.getElementById('skip-panel');
    bd.style.opacity='0'; pn.style.opacity='0';
    pn.style.pointerEvents='none'; bd.style.pointerEvents='none';
    pn.style.transform='translate(-50%,-56%) scale(.93)';
    setTimeout(()=>{bd.style.display='none';pn.style.display='none';pn.style.transition='';document.body.style.overflow='';},300);
}
function submitStaffSkip() {
    const reason = document.getElementById('skip-reason-txt').value.trim();
    if (reason.length < 5) { alert('Alasan wajib diisi minimal 5 karakter'); return; }
    document.getElementById('skip-reason-hidden').value = reason;
    document.getElementById('skip-form').submit();
}
document.addEventListener('keydown', e => { if(e.key==='Escape') closeStaffSkip(); });
</script>
@endpush
@endonce
