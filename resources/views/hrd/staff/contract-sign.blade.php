<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Tangan Kontrak Kerja</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Caveat:wght@500;700&family=Dancing+Script:wght@500;700&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#F1F5F9; color:#0F172A; min-height:100vh; }
        .topbar { background:linear-gradient(135deg,#7F1D1D,#DC2626); padding:16px 24px; display:flex; align-items:center; gap:12px; }
        .topbar-title { color:#fff; font-size:16px; font-weight:800; }
        .topbar-sub { color:rgba(255,255,255,.7); font-size:12px; }
        .container { max-width:860px; margin:0 auto; padding:24px 16px; }
        .card { background:#fff; border-radius:16px; border:1px solid #E2E8F0; overflow:hidden; margin-bottom:16px; }
        .card-header { padding:14px 20px; border-bottom:1px solid #F1F5F9; font-size:13px; font-weight:700; display:flex; align-items:center; gap:8px; }
        .card-body { padding:20px; }
        .detail-row { display:flex; padding:8px 0; border-bottom:1px solid #F8FAFC; font-size:13px; }
        .detail-row:last-child { border-bottom:none; }
        .detail-lbl { color:#64748B; font-weight:600; width:140px; flex-shrink:0; }
        .detail-val { color:#1E293B; font-weight:600; flex:1; }

        /* Tabs mode TTD */
        .sig-tabs { display:flex; gap:6px; padding:6px; background:#F8FAFC; border-radius:12px; border:1px solid #E2E8F0; margin-bottom:14px; }
        .sig-tab { flex:1; padding:10px; border:none; background:transparent; font-size:12px; font-weight:700; color:#64748B; border-radius:8px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; transition:all .2s; }
        .sig-tab.active { background:#fff; color:#DC2626; box-shadow:0 2px 6px rgba(0,0,0,.06); }
        .sig-pane { display:none; }
        .sig-pane.active { display:block; }

        /* Canvas */
        .sig-canvas-wrap { position:relative; }
        canvas#sig-canvas {
            border:2.5px dashed #CBD5E1; border-radius:12px;
            width:100%; height:220px; background:#FAFAFA; display:block; touch-action:none;
        }
        canvas#sig-canvas:hover { border-color:#DC2626; }
        .sig-watermark { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); pointer-events:none; font-size:13px; color:#CBD5E1; font-weight:600; }

        /* Type signature */
        .type-sig-input { width:100%; border:1.5px solid #E2E8F0; border-radius:10px; padding:10px 14px; font-size:13px; outline:none; }
        .type-sig-input:focus { border-color:#DC2626; }
        .type-sig-preview { margin-top:14px; border:2.5px dashed #CBD5E1; border-radius:12px; height:160px; background:#FAFAFA; display:flex; align-items:center; justify-content:center; padding:12px; }
        .type-sig-preview span { font-size:46px; color:#1E293B; line-height:1; max-width:100%; word-break:break-word; text-align:center; }
        .font-options { display:flex; gap:8px; margin-top:10px; flex-wrap:wrap; }
        .font-opt { padding:6px 14px; border:1.5px solid #E2E8F0; border-radius:8px; cursor:pointer; font-size:12px; font-weight:600; color:#64748B; background:#fff; transition:all .15s; }
        .font-opt.active { border-color:#DC2626; color:#DC2626; background:#FFF5F5; }

        /* Upload */
        .upload-zone { border:2.5px dashed #CBD5E1; border-radius:12px; padding:30px 20px; text-align:center; cursor:pointer; background:#FAFAFA; transition:all .2s; }
        .upload-zone:hover { border-color:#DC2626; background:#FFF5F5; }
        .upload-zone.has-file { border-color:#059669; background:#F0FDF4; }
        .upload-preview { max-height:160px; max-width:100%; object-fit:contain; }

        .btn-red { padding:12px 28px; background:linear-gradient(135deg,#7F1D1D,#DC2626); color:#fff; border:none; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:8px; transition:opacity .2s; }
        .btn-red:disabled { opacity:.45; cursor:not-allowed; }
        .btn-outline { padding:10px 20px; background:#fff; color:#64748B; border:1.5px solid #E2E8F0; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; }

        .check-row { display:flex; align-items:flex-start; gap:10px; padding:12px; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; margin-bottom:10px; cursor:pointer; }
        .check-row input[type=checkbox] { margin-top:2px; width:18px; height:18px; accent-color:#DC2626; flex-shrink:0; cursor:pointer; }
        .check-row span { font-size:13px; color:#374151; line-height:1.55; }

        .toast-err { display:none; background:#FEE2E2; border:1.5px solid #FECACA; color:#991B1B; padding:10px 14px; border-radius:10px; font-size:12.5px; margin-bottom:10px; }

        @media (max-width:640px) {
            .grid-2 { grid-template-columns:1fr !important; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div style="width:36px;height:36px;background:rgba(255,255,255,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;">✍️</div>
    <div>
        <div class="topbar-title">Tanda Tangan Kontrak Kerja</div>
        <div class="topbar-sub">{{ $hiring->application->job->company->name ?? 'Perusahaan' }}</div>
    </div>
</div>

<div class="container">

    {{-- Info Kandidat & Detail --}}
    <div class="grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="card">
            <div class="card-header" style="background:#FFF5F5;">
                <i class="bi bi-person-fill" style="color:#DC2626;"></i> Identitas Kandidat
            </div>
            <div class="card-body">
                <div class="detail-row">
                    <div class="detail-lbl">Nama</div>
                    <div class="detail-val">{{ $hiring->application->user->name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-lbl">Email</div>
                    <div class="detail-val" style="font-size:12px;">{{ $hiring->application->user->email }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-lbl">Posisi</div>
                    <div class="detail-val">{{ $hiring->position ?? $hiring->application->job->title ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-lbl">Perusahaan</div>
                    <div class="detail-val">{{ $hiring->application->job->company->name ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header" style="background:#FFF5F5;">
                <i class="bi bi-file-earmark-text" style="color:#DC2626;"></i> Detail Kontrak
            </div>
            <div class="card-body">
                <div class="detail-row">
                    <div class="detail-lbl">Tipe Kontrak</div>
                    <div class="detail-val">{{ $hiring->contract_type }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-lbl">Mulai Kerja</div>
                    <div class="detail-val">{{ $hiring->start_date ? \Carbon\Carbon::parse($hiring->start_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-lbl">Gaji</div>
                    <div class="detail-val" style="color:#059669;">Rp {{ number_format($hiring->offered_salary ?? 0) }}</div>
                </div>
                @if($hiring->notes)
                <div class="detail-row">
                    <div class="detail-lbl">Catatan</div>
                    <div class="detail-val" style="font-size:12px;">{{ $hiring->notes }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Pernyataan --}}
    <div class="card">
        <div class="card-header" style="background:#FFFBEB;">
            <i class="bi bi-file-earmark-check" style="color:#D97706;"></i> Pernyataan Kesepakatan
        </div>
        <div class="card-body" style="font-size:13px;color:#374151;line-height:1.8;">
            <p>Saya yang bertanda tangan di bawah ini, <strong>{{ $hiring->application->user->name }}</strong>,
            dengan ini menyatakan bahwa saya <strong>menyetujui dan menerima</strong> semua syarat dan ketentuan
            kontrak kerja yang telah disampaikan oleh <strong>{{ $hiring->application->job->company->name ?? 'Perusahaan' }}</strong>,
            termasuk posisi, gaji, tipe kontrak, dan ketentuan lainnya sebagaimana tercantum di atas.</p>
            <p style="margin-top:10px;font-size:12px;color:#64748B;">
                Ditandatangani secara digital pada: <strong>{{ now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB</strong>
            </p>
        </div>
    </div>

    {{-- Konfirmasi Identitas --}}
    <div class="card">
        <div class="card-header" style="background:#EFF6FF;">
            <i class="bi bi-shield-check" style="color:#2563EB;"></i> Konfirmasi Identitas
        </div>
        <div class="card-body">
            <label style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748B;display:block;margin-bottom:6px;">
                Ketik Nama Lengkap Anda Sesuai KTP <span style="color:#DC2626;">*</span>
            </label>
            <input type="text" id="full-name" class="type-sig-input"
                value="{{ $hiring->application->user->name }}"
                placeholder="Nama lengkap sesuai identitas">
            <div style="font-size:11px;color:#94A3B8;margin-top:4px;">
                <i class="bi bi-info-circle me-1"></i>Nama harus sama dengan kandidat resmi: <strong>{{ $hiring->application->user->name }}</strong>
            </div>

            <label class="check-row" style="margin-top:14px;margin-bottom:0;">
                <input type="checkbox" id="agree-check">
                <span>
                    Saya menyatakan bahwa data yang saya isi adalah benar, dan saya <strong>menyetujui</strong>
                    seluruh isi kontrak kerja sebagaimana tertera di atas. Tanda tangan digital ini setara dengan tanda tangan basah
                    sesuai UU ITE No. 11 Tahun 2008 dan perubahannya.
                </span>
            </label>
        </div>
    </div>

    {{-- Area TTD --}}
    <div class="card">
        <div class="card-header" style="background:#FFF5F5;">
            <i class="bi bi-pencil-fill" style="color:#DC2626;"></i> Tanda Tangan Digital
            <span style="margin-left:auto;font-size:11px;color:#94A3B8;font-weight:400;">Pilih cara TTD: Gambar / Ketik / Upload</span>
        </div>
        <div class="card-body">
            <div class="sig-tabs">
                <button type="button" class="sig-tab active" data-mode="draw" onclick="switchSigMode('draw')">
                    <i class="bi bi-pencil"></i> Gambar
                </button>
                <button type="button" class="sig-tab" data-mode="type" onclick="switchSigMode('type')">
                    <i class="bi bi-type"></i> Ketik
                </button>
                <button type="button" class="sig-tab" data-mode="upload" onclick="switchSigMode('upload')">
                    <i class="bi bi-cloud-upload"></i> Upload
                </button>
            </div>

            {{-- Mode 1: Draw (signature_pad) --}}
            <div class="sig-pane active" id="pane-draw">
                <div class="sig-canvas-wrap">
                    <canvas id="sig-canvas"></canvas>
                    <div class="sig-watermark" id="sig-watermark">Tanda tangan di sini</div>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;flex-wrap:wrap;gap:8px;">
                    <button type="button" class="btn-outline" onclick="clearDrawSig()">
                        <i class="bi bi-eraser me-1"></i> Hapus
                    </button>
                    <button type="button" class="btn-outline" onclick="undoDrawSig()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Undo
                    </button>
                    <div style="font-size:12px;color:#94A3B8;flex:1;text-align:right;" id="sig-status">Belum ditandatangani</div>
                </div>
            </div>

            {{-- Mode 2: Type --}}
            <div class="sig-pane" id="pane-type">
                <label style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748B;display:block;margin-bottom:6px;">
                    Nama Tanda Tangan
                </label>
                <input type="text" id="type-sig-name" class="type-sig-input" placeholder="Ketik nama Anda untuk dijadikan tanda tangan" oninput="updateTypePreview()">
                <div class="font-options" id="font-options">
                    <button type="button" class="font-opt active" data-font="Caveat" onclick="setTypeFont('Caveat')" style="font-family:'Caveat',cursive;font-size:18px;">Caveat</button>
                    <button type="button" class="font-opt" data-font="Dancing Script" onclick="setTypeFont('Dancing Script')" style="font-family:'Dancing Script',cursive;font-size:17px;">Dancing</button>
                    <button type="button" class="font-opt" data-font="Great Vibes" onclick="setTypeFont('Great Vibes')" style="font-family:'Great Vibes',cursive;font-size:18px;">Great Vibes</button>
                </div>
                <div class="type-sig-preview">
                    <span id="type-sig-preview" style="font-family:'Caveat',cursive;">Preview tanda tangan</span>
                </div>
            </div>

            {{-- Mode 3: Upload --}}
            <div class="sig-pane" id="pane-upload">
                <input type="file" id="upload-input" accept="image/png,image/jpeg" style="display:none;" onchange="handleUploadSig(event)">
                <div class="upload-zone" id="upload-zone" onclick="document.getElementById('upload-input').click()">
                    <div id="upload-empty">
                        <div style="font-size:32px;margin-bottom:6px;">☁️</div>
                        <div style="font-size:13px;font-weight:700;color:#1E293B;">Klik untuk upload gambar tanda tangan</div>
                        <div style="font-size:11px;color:#94A3B8;margin-top:4px;">Format: PNG/JPG, maks 1MB. Latar putih lebih baik.</div>
                    </div>
                    <div id="upload-filled" style="display:none;">
                        <img id="upload-preview-img" class="upload-preview" alt="signature">
                        <div style="font-size:11px;color:#059669;margin-top:8px;font-weight:700;"><i class="bi bi-check-circle-fill"></i> Tanda tangan terupload</div>
                        <button type="button" class="btn-outline" style="margin-top:8px;" onclick="event.stopPropagation();clearUploadSig()">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Submit --}}
    <form method="POST" action="{{ route('contract.save-sign', $hiring) }}?token={{ request('token') }}" id="sign-form">
        @csrf
        <input type="hidden" name="token" value="{{ request('token') }}">
        <input type="hidden" name="signature" id="sig-data">
        <input type="hidden" name="signature_method" id="sig-method" value="draw">
        <input type="hidden" name="signed_full_name" id="sig-fullname">

        <div id="err-toast" class="toast-err"></div>

        <div style="background:#FEF3C7;border:1.5px solid #FDE68A;border-radius:12px;padding:14px 16px;margin-bottom:16px;font-size:13px;color:#92400E;">
            ⚠️ Pastikan data dan tanda tangan Anda sudah benar sebelum menekan tombol <strong>Konfirmasi & Tanda Tangan</strong>.
            Tindakan ini tidak dapat dibatalkan dan akan tercatat secara permanen.
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <button type="button" class="btn-outline" onclick="history.back()">Kembali</button>
            <button type="button" class="btn-red" id="btn-sign" onclick="submitSign()" style="flex:1;justify-content:center;min-width:240px;" disabled>
                <i class="bi bi-check2-circle"></i> Konfirmasi & Tanda Tangan
            </button>
        </div>
    </form>

</div>

{{-- signature_pad library --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.2.0/dist/signature_pad.umd.min.js"></script>
<script>
const expectedName = @json($hiring->application->user->name);

/* ─── State ─── */
let currentMode = 'draw';
let signaturePad = null;
let typeFont = 'Caveat';
let uploadDataUrl = null;

/* ─── Init signature_pad ─── */
const canvas = document.getElementById('sig-canvas');
function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    const data = signaturePad ? signaturePad.toData() : null;
    canvas.width  = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext('2d').scale(ratio, ratio);
    if (signaturePad) {
        signaturePad.clear();
        if (data) signaturePad.fromData(data);
    }
}
window.addEventListener('resize', resizeCanvas);
window.addEventListener('load', () => {
    resizeCanvas();
    signaturePad = new SignaturePad(canvas, {
        minWidth: 1.2,
        maxWidth: 2.8,
        penColor: '#0F172A',
        backgroundColor: 'rgba(0,0,0,0)',
    });
    signaturePad.addEventListener('beginStroke', () => {
        document.getElementById('sig-watermark').style.display = 'none';
    });
    signaturePad.addEventListener('endStroke', validateAll);
});

function clearDrawSig() {
    if (signaturePad) signaturePad.clear();
    document.getElementById('sig-watermark').style.display = 'block';
    validateAll();
}
function undoDrawSig() {
    if (!signaturePad) return;
    const data = signaturePad.toData();
    if (data && data.length) {
        data.pop();
        signaturePad.fromData(data);
        if (data.length === 0) document.getElementById('sig-watermark').style.display = 'block';
    }
    validateAll();
}

/* ─── Switch Mode ─── */
window.switchSigMode = function(mode) {
    currentMode = mode;
    document.getElementById('sig-method').value = mode;
    document.querySelectorAll('.sig-tab').forEach(b => b.classList.toggle('active', b.dataset.mode === mode));
    document.querySelectorAll('.sig-pane').forEach(p => p.classList.remove('active'));
    document.getElementById('pane-' + mode).classList.add('active');
    if (mode === 'draw') setTimeout(resizeCanvas, 50);
    validateAll();
};

/* ─── Type mode ─── */
window.setTypeFont = function(f) {
    typeFont = f;
    document.querySelectorAll('#font-options .font-opt').forEach(b => b.classList.toggle('active', b.dataset.font === f));
    document.getElementById('type-sig-preview').style.fontFamily = `'${f}', cursive`;
    validateAll();
};
window.updateTypePreview = function() {
    const v = document.getElementById('type-sig-name').value.trim();
    document.getElementById('type-sig-preview').textContent = v || 'Preview tanda tangan';
    validateAll();
};

/* Render typed signature to canvas → dataURL */
function typeToDataURL() {
    const text = document.getElementById('type-sig-name').value.trim();
    if (!text) return null;
    const c = document.createElement('canvas');
    c.width = 800; c.height = 240;
    const cx = c.getContext('2d');
    cx.fillStyle = '#0F172A';
    cx.textAlign = 'center';
    cx.textBaseline = 'middle';
    let size = 110;
    cx.font = `${size}px '${typeFont}', cursive`;
    while (cx.measureText(text).width > 760 && size > 30) {
        size -= 5;
        cx.font = `${size}px '${typeFont}', cursive`;
    }
    cx.fillText(text, 400, 120);
    return c.toDataURL('image/png');
}

/* ─── Upload mode ─── */
window.handleUploadSig = function(e) {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 1 * 1024 * 1024) {
        showErr('Ukuran file maks 1MB.');
        e.target.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = ev => {
        uploadDataUrl = ev.target.result;
        document.getElementById('upload-preview-img').src = uploadDataUrl;
        document.getElementById('upload-empty').style.display = 'none';
        document.getElementById('upload-filled').style.display = 'block';
        document.getElementById('upload-zone').classList.add('has-file');
        validateAll();
    };
    reader.readAsDataURL(file);
};
window.clearUploadSig = function() {
    uploadDataUrl = null;
    document.getElementById('upload-input').value = '';
    document.getElementById('upload-empty').style.display = 'block';
    document.getElementById('upload-filled').style.display = 'none';
    document.getElementById('upload-zone').classList.remove('has-file');
    validateAll();
};

/* ─── Validation ─── */
function hasSignature() {
    if (currentMode === 'draw')   return signaturePad && !signaturePad.isEmpty();
    if (currentMode === 'type')   return document.getElementById('type-sig-name').value.trim().length >= 2;
    if (currentMode === 'upload') return !!uploadDataUrl;
    return false;
}
function nameMatches() {
    const v = (document.getElementById('full-name').value || '').trim().toLowerCase();
    return v.length >= 3 && v === expectedName.toLowerCase();
}
function validateAll() {
    const sigOk     = hasSignature();
    const nameOk    = nameMatches();
    const agreedOk  = document.getElementById('agree-check').checked;

    const status = document.getElementById('sig-status');
    status.textContent = sigOk ? '✅ Tanda tangan ada' : 'Belum ditandatangani';
    status.style.color = sigOk ? '#059669' : '#94A3B8';

    document.getElementById('btn-sign').disabled = !(sigOk && nameOk && agreedOk);
}
document.getElementById('full-name').addEventListener('input', validateAll);
document.getElementById('agree-check').addEventListener('change', validateAll);
document.getElementById('type-sig-name')?.addEventListener('input', validateAll);

/* ─── Submit ─── */
function showErr(msg) {
    const t = document.getElementById('err-toast');
    t.textContent = '⚠️ ' + msg;
    t.style.display = 'block';
    setTimeout(() => t.style.display = 'none', 5000);
}

window.submitSign = function() {
    if (!hasSignature())  return showErr('Silakan buat tanda tangan terlebih dahulu.');
    if (!nameMatches())   return showErr('Nama lengkap tidak sesuai dengan kandidat resmi.');
    if (!document.getElementById('agree-check').checked) return showErr('Anda harus mencentang pernyataan persetujuan.');

    let dataUrl = null;
    if (currentMode === 'draw')   dataUrl = signaturePad.toDataURL('image/png');
    if (currentMode === 'type')   dataUrl = typeToDataURL();
    if (currentMode === 'upload') dataUrl = uploadDataUrl;

    if (!dataUrl) return showErr('Gagal memproses tanda tangan.');

    document.getElementById('sig-data').value     = dataUrl;
    document.getElementById('sig-fullname').value = document.getElementById('full-name').value.trim();

    const btn = document.getElementById('btn-sign');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan...';
    document.getElementById('sign-form').submit();
};
</script>
</body>
</html>
