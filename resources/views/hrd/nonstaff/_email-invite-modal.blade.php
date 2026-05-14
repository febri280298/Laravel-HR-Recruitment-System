{{-- ═══════════════════════════════════════════════════════════════
     _email-invite-modal.blade.php — Modal Kirim Email Undangan
     Reusable untuk semua flow (Non-Staff & Staff)

     Param wajib:
        $idx        unique id suffix (mis: 'pi', 'iu', 'sst')
        $stageKey   'pre_interview_invite' | 'interview_user_invite' | 'screening_passed' | ...
        $stageName  'Pre Interview HR'      | 'Interview User'        | 'Pre Screening Staff' | ...
        $eventKey   'ns_pre_interview_scheduled' | 'ns_interview_user_scheduled' | 'st_screening_passed' | ...
     Param opsional (untuk flow staff):
        $bulkRouteName   nama route bulk send  (default: 'hrd.nonstaff.pass-email.bulk')
        $singleUrlPrefix prefix URL single send (default: '/hrd/nonstaff/pass-email/')
═══════════════════════════════════════════════════════════════ --}}
@php
    $tpl = \App\Models\WaNotificationTemplate::where('event', $eventKey)->first();
    $tplName     = $tpl?->name ?? '';
    $defaultSubject = match($stageKey) {
        'pre_interview_invite'  => '📅 Undangan Pre Interview HR — {perusahaan}',
        'interview_user_invite' => '📅 Undangan Interview User — {perusahaan}',
        'psikotest_invite'      => '📋 Undangan Psikotest CBT — {perusahaan}',
        'interview_hr_invite'   => '📅 Undangan Interview HR Final — {perusahaan}',
        'mcu_invite'            => '🏥 Undangan Medical Check Up — {perusahaan}',
        'offering_invite'       => '📄 Offering Letter — {perusahaan}',
        'hired_welcome'         => '🎉 Selamat Bergabung di {perusahaan}',
        'screening_passed'      => '🎉 Selamat — Anda Lolos Pre Screening Staff',
        'assessment_invite'     => '📋 Undangan Assessment Staff — {perusahaan}',
        default                 => 'Pemberitahuan Status Lamaran',
    };
    // Fallback body hardcoded per-stage. Dipakai kalau template DB kosong
    // atau belum di-seed di production. Konten sama dengan WaNotificationTemplateSeeder.
    $fallbackBodies = [
        'pre_interview_invite'  => "Halo {nama} 👋\n\nAnda diundang untuk *Pre-Interview* bersama tim HRD *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nMohon hadir tepat waktu. Jika ada halangan, segera hubungi kami.\n\nSampai jumpa! 🤝",
        'interview_user_invite' => "Halo {nama} 👋\n\nSelamat, Anda lolos Pre-Interview! Anda diundang untuk *Interview User* posisi *{posisi}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nSemangat! 💪",
        'psikotest_invite'      => "Halo {nama} 👋\n\nAnda dijadwalkan mengikuti *Psikotest* untuk posisi *{posisi}* di *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nKerjakan dengan tenang dan jujur. Semangat! 💪",
        'interview_hr_invite'   => "Halo {nama} 👋\n\nAnda diundang untuk *Interview HR Final* posisi *{posisi}* di *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nIni tahap akhir sebelum keputusan. Semangat! 🌟",
        'mcu_invite'            => "Halo {nama} 👋\n\nSelamat! Anda lanjut ke tahap *Medical Check-Up (MCU)* untuk posisi *{posisi}*.\n\n📅 Tanggal : {tanggal}\n📍 Lokasi  : {lokasi}\n\nHarap datang dalam kondisi puasa minimal 8 jam dan bawa KTP asli.\n\nSemangat! 💪",
        'offering_invite'       => "Halo {nama} 👋\n\nKami dengan senang hati menyampaikan *Offering Letter* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSilakan konfirmasi paling lambat *{tanggal}*.\n\nJika ada pertanyaan, hubungi kami. Salam 🙏",
        'hired_welcome'         => "Halo {nama} 👋\n\nSelamat resmi bergabung bersama *{perusahaan}*! 🎉\n\nKami sangat senang memiliki Anda di tim kami. Informasi onboarding akan segera disampaikan.\n\nSampai jumpa! 🤝",
        'screening_passed'      => "Halo {nama} 👋\n\nSelamat! Anda lolos *Pre Screening Staff* untuk posisi *{posisi}* di *{perusahaan}*.\n\nTim HRD kami akan menghubungi Anda terkait jadwal Interview HR.\n\nSemangat! 💪",
        'assessment_invite'     => "Halo {nama} 👋\n\nAnda dijadwalkan mengikuti *Assessment* untuk posisi *{posisi}* di *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nKerjakan dengan tenang. Semangat! 💪",
    ];
    // Prioritas: 1) body dari DB (kalau ada & tidak kosong) → 2) fallback hardcoded → 3) generic
    $defaultBody = ($tpl?->body && trim($tpl->body) !== '')
        ? $tpl->body
        : ($fallbackBodies[$stageKey] ?? "Halo {nama} 👋\n\nKami menghubungi Anda terkait posisi *{posisi}* di *{perusahaan}*.\n\nTerima kasih 🙏");
    $bulkRouteName   = $bulkRouteName   ?? 'hrd.nonstaff.pass-email.bulk';
    $singleUrlPrefix = $singleUrlPrefix ?? '/hrd/nonstaff/pass-email/';
    // jsIdx — varian aman untuk identifier JS (hyphen → underscore).
    // $idx tetap dipakai untuk DOM id (boleh berhyphen).
    $jsIdx = str_replace('-', '_', $idx);
@endphp

<div id="invModalBd-{{ $idx }}" onclick="closeInviteModal_{{ $jsIdx }}()"
     style="display:none;position:fixed;inset:0;z-index:10100;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
<div id="invModalPn-{{ $idx }}"
     style="display:none;position:fixed;z-index:10110;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(720px,96vw);max-height:92vh;background:#fff;border-radius:22px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;overflow:hidden;flex-direction:column;">

    <div style="padding:18px 22px 16px;background:linear-gradient(135deg,#0E7490,#0891B2,#06B6D4);position:relative;overflow:hidden;flex-shrink:0;">
        <div style="position:absolute;top:-25px;right:-25px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Undangan · {{ $stageName }}</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;" id="invModalTitle-{{ $idx }}">📧 Kirim Email Undangan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;" id="invModalSub-{{ $idx }}"></div>
            </div>
            <button onclick="closeInviteModal_{{ $jsIdx }}()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
    </div>

    <form id="invForm-{{ $idx }}" method="POST">
        @csrf
        <div id="invHiddenIds-{{ $idx }}"></div>

        <div style="padding:18px 22px;overflow-y:auto;flex:1;max-height:calc(92vh - 200px);">
            {{-- Template info --}}
            @if($tplName && $tpl?->body && trim($tpl->body) !== '')
                <div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:#F0F9FF;border:1.5px solid #BAE6FD;border-radius:9px;font-size:11.5px;color:#0369A1;margin-bottom:12px;">
                    <i class="bi bi-collection-fill" style="font-size:14px;"></i>
                    <div>
                        <strong>Template aktif:</strong> {{ $tplName }}
                        <span style="color:#0EA5E9;">— sumber: WA Blast (event <code style="background:#E0F2FE;padding:1px 6px;border-radius:4px;font-size:10.5px;">{{ $eventKey }}</code>). Edit di <a href="{{ route('admin.wa-blast.templates') }}" target="_blank" style="color:#0E7490;text-decoration:underline;">Admin → WA Blast</a>.</span>
                    </div>
                </div>
            @else
                <div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:#FEF3C7;border:1.5px solid #FDE68A;border-radius:9px;font-size:11.5px;color:#92400E;margin-bottom:12px;">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size:14px;"></i>
                    <div>
                        <strong>Pakai template default</strong> — template WA untuk event <code style="background:#FEF3C7;padding:1px 6px;border-radius:4px;font-size:10.5px;">{{ $eventKey }}</code> belum dibuat / kosong. Buat di <a href="{{ route('admin.wa-blast.templates') }}" target="_blank" style="color:#B45309;text-decoration:underline;font-weight:700;">Admin → WA Blast</a> agar bisa di-edit kapan saja.
                    </div>
                </div>
            @endif

            {{-- Daftar penerima --}}
            <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;">Penerima (<span id="invCountText-{{ $idx }}">0</span>)</div>
            <div id="invChips-{{ $idx }}" style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:140px;overflow-y:auto;margin-bottom:14px;"></div>

            {{-- Subject --}}
            <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Subject *</label>
            <input type="text" name="subject" id="invSubject-{{ $idx }}" required
                value="{{ $defaultSubject }}"
                oninput="invRefreshPreview_{{ $jsIdx }}()"
                style="width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #E2E8F0;font-size:13px;font-family:inherit;outline:none;margin-bottom:14px;box-sizing:border-box;">

            {{-- Body --}}
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin:0;">Isi Pesan *</label>
                <div style="display:flex;gap:5px;flex-wrap:wrap;">
                    <span style="font-size:10.5px;color:#94A3B8;">Placeholder:</span>
                    @foreach(['{nama}','{posisi}','{perusahaan}','{tanggal}','{waktu}','{lokasi}'] as $ph)
                    <button type="button" onclick="invInsertPlaceholder_{{ $jsIdx }}('{{ $ph }}')"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;padding:1px 7px;border-radius:5px;font-size:10.5px;font-family:'Courier New',monospace;cursor:pointer;font-weight:600;">{{ $ph }}</button>
                    @endforeach
                </div>
            </div>
            <textarea name="body" id="invBody-{{ $idx }}" required rows="9" oninput="invRefreshPreview_{{ $jsIdx }}()"
                style="width:100%;padding:11px 13px;border-radius:11px;border:1.5px solid #E2E8F0;font-size:13px;font-family:inherit;line-height:1.6;outline:none;resize:vertical;box-sizing:border-box;">{{ $defaultBody }}</textarea>
            <div style="font-size:11px;color:#94A3B8;margin-top:5px;line-height:1.5;">
                💡 Placeholder otomatis diganti per kandidat (termasuk tanggal & lokasi dari jadwal masing-masing).
            </div>

            {{-- Preview --}}
            <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin:14px 0 6px;display:flex;align-items:center;gap:6px;"><i class="bi bi-eye"></i> Preview Email (kandidat pertama)</div>
            <div style="border:1.5px solid #E2E8F0;border-radius:12px;background:#F8FAFC;overflow:hidden;">
                <div style="padding:14px 18px;background:linear-gradient(135deg,#0E7490,#0891B2,#06B6D4);">
                    <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.7);margin-bottom:4px;" id="invPrevCo-{{ $idx }}">Tim Rekrutmen</div>
                    <div style="font-size:15px;font-weight:800;color:#fff;" id="invPrevSubject-{{ $idx }}"></div>
                </div>
                <div style="padding:16px 18px;font-size:13px;background:#fff;">
                    <div style="margin-bottom:10px;color:#374151;">Yth. <strong id="invPrevName-{{ $idx }}">[Nama]</strong>,</div>
                    <div style="background:#F0F9FF;border:1.5px solid #BAE6FD;border-radius:8px;padding:10px 12px;margin-bottom:12px;">
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#0369A1;margin-bottom:2px;">Undangan</div>
                        <div style="font-size:13px;font-weight:700;color:#0E7490;">📅 {{ $stageName }}</div>
                    </div>
                    <div id="invPrevBody-{{ $idx }}" style="white-space:pre-line;line-height:1.65;color:#374151;font-size:12.5px;"></div>
                </div>
            </div>
        </div>

        <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" onclick="closeInviteModal_{{ $jsIdx }}()" style="flex:1;padding:11px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" id="invSubmit-{{ $idx }}" style="flex:2;padding:11px;border-radius:11px;border:none;color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;background:linear-gradient(135deg,#0E7490,#0891B2);box-shadow:0 4px 14px rgba(8,145,178,.35);">
                <i class="bi bi-send-fill"></i> Kirim Email
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function(){
    const IDX   = '{{ $idx }}';     // untuk DOM id (boleh ada hyphen)
    const JSIDX = '{{ $jsIdx }}';   // untuk window.fn suffix (alphanumeric+_)
    const STAGE = '{{ $stageKey }}';
    const STAGE_NAME = '{{ $stageName }}';
    const URL_BULK   = '{{ route($bulkRouteName, ['stage' => $stageKey]) }}';
    const URL_SINGLE = '{{ rtrim($singleUrlPrefix, "/") }}/' + STAGE + '/';

    function $(id) { return document.getElementById(id + '-' + IDX); }

    let _ctx = { name: '[Nama]', job: '[Posisi]', company: '[Perusahaan]', tanggal: '[tanggal]', waktu: '[waktu]', lokasi: '[lokasi]', link: '[link]', deadline: '[deadline]' };

    function _resolve(text) {
        return text
            .replaceAll('{nama}',       _ctx.name)
            .replaceAll('{posisi}',     _ctx.job)
            .replaceAll('{perusahaan}', _ctx.company)
            .replaceAll('{tanggal}',    _ctx.tanggal)
            .replaceAll('{waktu}',      _ctx.waktu)
            .replaceAll('{lokasi}',     _ctx.lokasi)
            .replaceAll('{deadline}',   _ctx.deadline)
            .replaceAll('{link}',       _ctx.link);
    }

    function refreshPreview() {
        $('invPrevSubject').textContent = _resolve($('invSubject').value);
        $('invPrevBody').textContent    = _resolve($('invBody').value);
    }

    window['invRefreshPreview_' + JSIDX]    = refreshPreview;
    window['invInsertPlaceholder_' + JSIDX] = function(ph) {
        const ta = $('invBody');
        const start = ta.selectionStart, end = ta.selectionEnd;
        ta.value = ta.value.substring(0, start) + ph + ta.value.substring(end);
        ta.focus(); ta.setSelectionRange(start + ph.length, start + ph.length);
        refreshPreview();
    };

    function buildChips(items) {
        const chips = items.map(it => {
            const initial = (it.name || '?').charAt(0).toUpperCase();
            const noEmail = !it.email || it.email.trim() === '';
            const bg = noEmail ? '#FEF2F2' : '#fff';
            const bd = noEmail ? '#FECACA' : '#E2E8F0';
            const warn = noEmail ? `<span title="Tidak ada email" style="color:#DC2626;font-size:10px;">⚠</span>` : '';
            return `<span style="display:inline-flex;align-items:center;gap:7px;padding:5px 11px;background:${bg};border:1.5px solid ${bd};border-radius:20px;font-size:12px;font-weight:600;color:#1E293B;" title="${it.email || 'no email'}">
                <span style="width:20px;height:20px;border-radius:50%;background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;">${initial}</span>
                ${it.name}${warn}
            </span>`;
        }).join('');
        $('invChips').innerHTML = chips || '<span style="color:#94A3B8;font-size:12px;">Tidak ada penerima</span>';
        $('invCountText').textContent = items.length;
    }

    function openModal() {
        $('invModalBd').style.display = 'block';
        $('invModalPn').style.display = 'flex';
        requestAnimationFrame(() => requestAnimationFrame(() => {
            $('invModalBd').style.opacity = '1';
            $('invModalPn').style.opacity = '1';
            $('invModalPn').style.transform = 'translate(-50%,-50%) scale(1)';
            $('invModalPn').style.transition = 'opacity .35s, transform .4s cubic-bezier(.16,1,.3,1)';
        }));
        document.body.style.overflow = 'hidden';
        refreshPreview();
    }
    function closeModal() {
        $('invModalBd').style.opacity = '0';
        $('invModalPn').style.opacity = '0';
        $('invModalPn').style.transform = 'translate(-50%,-56%) scale(.93)';
        setTimeout(() => {
            $('invModalBd').style.display = 'none';
            $('invModalPn').style.display = 'none';
            $('invModalPn').style.transition = '';
            document.body.style.overflow = '';
        }, 300);
    }
    window['closeInviteModal_' + JSIDX] = closeModal;

    function fmtDate(iso) {
        if (!iso) return '[tanggal]';
        const d = new Date(iso.replace(' ', 'T'));
        if (isNaN(d)) return '[tanggal]';
        const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
    }
    function fmtTime(iso) {
        if (!iso) return '[waktu]';
        const d = new Date(iso.replace(' ', 'T'));
        if (isNaN(d)) return '[waktu]';
        return String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0');
    }

    // dataset.link & dataset.deadline juga didukung untuk stage psikotest_invite
    function _ctxFrom(item) {
        const dt = item.scheduledAt || item.deadline || '';
        return {
            name:     item.name    || '[Nama]',
            job:      item.job     || '[Posisi]',
            company:  item.company || '[Perusahaan]',
            tanggal:  fmtDate(dt),
            waktu:    fmtTime(dt),
            lokasi:   item.location || item.link || '[lokasi]',
            link:     item.link    || item.location || '[link]',
            deadline: dt ? (fmtDate(dt) + ' ' + fmtTime(dt)) : '[deadline]',
        };
    }

    // ── Bulk Open ──
    window['openInviteEmailBulk_' + JSIDX] = function() {
        // Custom provider (untuk stage yang sudah pakai AG Grid)
        const provider = window['_invBulkProvider_' + JSIDX];
        let items;
        if (typeof provider === 'function') {
            items = provider();
            if (!items || items.length === 0) {
                alert('Centang minimal 1 kandidat di tabel.');
                return;
            }
        } else {
            // Fallback DOM .sched-cb (untuk stage yang masih DataTables)
            const checked = Array.from(document.querySelectorAll('.sched-cb:checked'));
            if (checked.length === 0) {
                alert('Centang minimal 1 kandidat di tabel.');
                return;
            }
            items = checked.map(cb => ({
                id:           cb.dataset.appId || cb.value,
                name:         cb.dataset.displayName || '',
                email:        cb.dataset.email       || '',
                job:          cb.dataset.job         || '',
                company:      cb.dataset.company     || '',
                scheduledAt:  cb.dataset.scheduledAt || '',
                location:     cb.dataset.location    || '',
                deadline:     cb.dataset.deadline    || '',
                link:         cb.dataset.link        || '',
            }));
        }
        buildChips(items);

        $('invHiddenIds').innerHTML = items.map(i => `<input type="hidden" name="application_ids[]" value="${i.id}">`).join('');
        $('invForm').action = URL_BULK;

        $('invModalTitle').textContent = '📧 Kirim Email Undangan — Kumpulan';
        $('invModalSub').textContent   = `${items.length} kandidat akan menerima undangan ${STAGE_NAME}`;

        _ctx = _ctxFrom(items[0] || {});
        $('invPrevName').textContent = _ctx.name;
        $('invPrevCo').textContent   = _ctx.company || 'Tim Rekrutmen';

        $('invSubmit').innerHTML = `<i class="bi bi-send-fill"></i> Kirim ke ${items.length} Kandidat`;
        openModal();
    };

    // ── Single Open ──
    // Argumen 6 = scheduled_at ATAU deadline (datetime)
    // Argumen 7 = location ATAU link (string)
    window['openInviteEmailSingle_' + JSIDX] = function(appId, name, email, job, company, scheduledAtOrDeadline, locationOrLink) {
        buildChips([{ id: appId, name, email, job, company }]);
        $('invHiddenIds').innerHTML = '';
        $('invForm').action = URL_SINGLE + appId;

        $('invModalTitle').textContent = '📧 Kirim Email Undangan';
        $('invModalSub').textContent   = `Pemberitahuan untuk: ${name}`;

        _ctx = _ctxFrom({
            name, job, company,
            scheduledAt: scheduledAtOrDeadline,
            deadline:    scheduledAtOrDeadline,
            location:    locationOrLink,
            link:        locationOrLink,
        });
        $('invPrevName').textContent = _ctx.name;
        $('invPrevCo').textContent   = _ctx.company || 'Tim Rekrutmen';

        $('invSubmit').innerHTML = `<i class="bi bi-send-fill"></i> Kirim Email`;
        openModal();
    };

    document.addEventListener('DOMContentLoaded', function() {
        const form = $('invForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!$('invSubject').value.trim() || !$('invBody').value.trim()) {
                    e.preventDefault();
                    alert('Subject dan isi pesan wajib diisi.');
                    return;
                }
                $('invSubmit').disabled = true;
                $('invSubmit').innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
            });
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && $('invModalPn')?.style.display === 'flex') closeModal();
    });
})();
</script>
@endpush
