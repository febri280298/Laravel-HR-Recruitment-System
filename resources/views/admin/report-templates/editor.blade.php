@extends('layouts.app')

@section('title', ($isNew ? 'Buat Template' : 'Edit Template') . ' — ' . ($template->name ?? 'Baru'))

@push('styles')
{{-- GrapesJS (drag-and-drop visual builder) — assets lokal --}}
<link rel="stylesheet" href="{{ asset('vendor/grapesjs/css/grapes.min.css') }}">
<style>
    /* ───── LAYOUT EDITOR (compress padding parent) ───── */
    .page-content, .topnav-content { padding: 0 !important; }
    #rt-editor-shell { display:flex; flex-direction:column; height:calc(100vh - 60px); background:#f6f7f9; }
    #rt-toolbar { padding:8px 14px; background:#fff; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
    #rt-toolbar .form-control, #rt-toolbar .form-select { font-size:13px; }
    #rt-main { flex:1; display:flex; min-height:0; }
    #rt-tokens { width:280px; background:#fff; border-right:1px solid #e5e7eb; overflow:auto; }
    #rt-tokens .group-title { padding:10px 12px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.5px; background:#f8fafc; border-bottom:1px solid #e5e7eb; position:sticky; top:0; }
    #rt-tokens .token-item { padding:8px 12px; border-bottom:1px solid #f1f5f9; cursor:pointer; font-size:12px; transition:background .15s; }
    #rt-tokens .token-item:hover { background:#eff6ff; }
    #rt-tokens .token-item code { background:#f1f5f9; padding:2px 6px; border-radius:3px; color:#2563eb; font-size:11px; }
    #rt-tokens .token-item .desc { color:#64748b; font-size:11px; margin-top:2px; }
    #rt-tokens .filter-search { padding:8px 10px; border-bottom:1px solid #e5e7eb; background:#fff; position:sticky; top:0; z-index:5; }

    #rt-canvas-wrap { flex:1; position:relative; min-width:0; }
    #gjs { height:100% !important; border:none !important; }

    /* GrapesJS panel tweaks */
    .gjs-pn-panels { background:#fff; }
    .gjs-pn-views, .gjs-pn-views-container { background:#fff !important; }
    .gjs-block { width:46% !important; min-height:80px; }
    .gjs-block-label { font-size:11px !important; font-weight:600; }

    /* ───── BANNER ───── */
    .gjs-banner {
        background: linear-gradient(135deg, #2563EB, #7C3AED);
        color: #fff; padding: 8px 14px; font-size:12px; display:flex; align-items:center; justify-content:space-between;
    }
    .gjs-banner .badge-tip { background:rgba(255,255,255,.2); padding:3px 8px; border-radius:4px; font-size:11px; }
</style>
@endpush

@section('content')
<div id="rt-editor-shell">

    <div class="gjs-banner">
        <div>
            <i class="bi bi-magic me-1"></i>
            <strong>{{ $isNew ? 'Buat Template Baru' : 'Edit: '.$template->name }}</strong>
            <span class="ms-3 badge-tip">
                <i class="bi bi-lightbulb-fill me-1"></i>
                Drag block dari panel kanan, lalu klik token di kiri untuk sisip placeholder
            </span>
        </div>
        <a href="{{ route('admin.report-templates.index') }}" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- ── TOOLBAR / META FORM ── --}}
    <form id="rt-form" method="POST"
          action="{{ $isNew ? route('admin.report-templates.store') : route('admin.report-templates.update', $template) }}">
        @csrf
        @if(!$isNew)@method('PUT')@endif

        <div id="rt-toolbar">
            <input type="text" name="name" class="form-control form-control-sm" style="max-width:240px;"
                   placeholder="Nama Template *" required value="{{ old('name', $template->name) }}">

            <select name="type" class="form-select form-select-sm" style="max-width:200px;" required>
                @foreach($types as $key => $label)
                    <option value="{{ $key }}" {{ (old('type', $template->type) === $key) ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <select name="company_id" class="form-select form-select-sm" style="max-width:180px;">
                <option value="">— Global (Semua Perusahaan) —</option>
                @foreach($companies as $c)
                    <option value="{{ $c->id }}" {{ (string)old('company_id', $template->company_id) === (string)$c->id ? 'selected' : '' }}>
                        [{{ $c->code }}] {{ $c->short_name ?? $c->name }}
                    </option>
                @endforeach
            </select>

            <select name="paper_size" class="form-select form-select-sm" style="max-width:90px;">
                @foreach(['A4','A3','Letter','Legal','F4'] as $p)
                    <option value="{{ $p }}" {{ old('paper_size', $template->paper_size) === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>

            <select name="orientation" class="form-select form-select-sm" style="max-width:130px;">
                <option value="portrait"  {{ old('orientation', $template->orientation) === 'portrait'  ? 'selected' : '' }}>Portrait</option>
                <option value="landscape" {{ old('orientation', $template->orientation) === 'landscape' ? 'selected' : '' }}>Landscape</option>
            </select>

            <div class="form-check form-switch ms-1">
                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                       {{ old('is_active', $template->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label small" for="isActive">Aktif</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_default" id="isDefault" value="1"
                       {{ old('is_default', $template->is_default ?? false) ? 'checked' : '' }}>
                <label class="form-check-label small" for="isDefault">Default</label>
            </div>

            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-info" id="btnPreviewPdf">
                    <i class="bi bi-file-earmark-pdf"></i> Preview PDF
                </button>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-save-fill me-1"></i> Simpan
                </button>
            </div>

            {{-- hidden fields populated dari GrapesJS sebelum submit --}}
            <input type="hidden" name="html" id="field-html">
            <input type="hidden" name="css"  id="field-css">
            <input type="hidden" name="grapes_data" id="field-grapes">
            <input type="hidden" name="description" value="{{ old('description', $template->description) }}">
        </div>
    </form>

    {{-- ── MAIN ── --}}
    <div id="rt-main">

        {{-- ── PANEL TOKEN ── --}}
        <div id="rt-tokens">
            <div class="filter-search">
                <input type="text" id="tokenSearch" class="form-control form-control-sm" placeholder="🔍 Cari token...">
            </div>

            <div id="tokensList">
                @foreach($tokens as $group => $items)
                    <div class="group-title">{{ $group }}</div>
                    @foreach($items as $key => $desc)
                        @php $tk = '{{'.$key.'}}'; @endphp
                        <div class="token-item" data-token="{{ $tk }}">
                            <code>{{ $tk }}</code>
                            <div class="desc">{{ $desc }}</div>
                        </div>
                    @endforeach
                @endforeach

                <div class="group-title">Filter / Modifier</div>
                <div class="token-item" data-token="@{{hiring.offered_salary|money}}">
                    <code>|money</code><div class="desc">Format Rupiah: Rp 8.500.000</div>
                </div>
                <div class="token-item" data-token="@{{profile.birth_date|date}}">
                    <code>|date</code><div class="desc">Format tanggal: 15 Januari 1995</div>
                </div>
                <div class="token-item" data-token="@{{company.name|upper}}">
                    <code>|upper</code><div class="desc">Kapital semua</div>
                </div>

                <div class="group-title">Loop (Tabel)</div>
                @php $loopExample = '{{#each rows}}<tr><td>{{this.no}}</td><td>{{this.name}}</td></tr>{{/each}}'; @endphp
                <div class="token-item" data-token="{{ $loopExample }}">
                    <code>@{{#each rows}}…@{{/each}}</code>
                    <div class="desc">Ulang konten untuk setiap baris data laporan</div>
                </div>
            </div>
        </div>

        {{-- ── CANVAS GRAPESJS ── --}}
        <div id="rt-canvas-wrap">
            <div id="gjs"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/grapesjs/js/grapes.min.js') }}"></script>
<script src="{{ asset('vendor/grapesjs/js/grapesjs-preset-webpage.min.js') }}"></script>
<script>
(function() {
    // ── Init GrapesJS ──
    const editor = grapesjs.init({
        container: '#gjs',
        height: '100%',
        width: 'auto',
        fromElement: false,
        storageManager: false,
        plugins: ['gjs-preset-webpage'],
        pluginsOpts: {
            'gjs-preset-webpage': {
                modalImportTitle: 'Import HTML',
                modalImportLabel: 'Paste HTML/CSS template Anda di sini',
                modalImportContent: '',
                showStylesOnChange: true,
                useCustomTheme: true,
            },
        },
        canvas: { styles: [], scripts: [] },
        deviceManager: {
            devices: [
                { name: 'A4 Portrait',  width: '794px',  height: '1123px' },
                { name: 'A4 Landscape', width: '1123px', height: '794px'  },
                { name: 'Letter',       width: '816px',  height: '1056px' },
            ]
        },

        // ───── STYLE MANAGER: panel spacing & layout yang gampang ─────
        styleManager: {
            sectors: [
                {
                    name: '📏 Spacing (Padding & Margin)',
                    open: true,
                    buildProps: ['padding', 'margin'],
                    properties: [
                        {
                            property: 'padding',
                            type: 'composite',
                            properties: [
                                { name: 'Atas',   property: 'padding-top',    type: 'integer', units: ['px','em','%'], defaults: '0', min: 0 },
                                { name: 'Kanan',  property: 'padding-right',  type: 'integer', units: ['px','em','%'], defaults: '0', min: 0 },
                                { name: 'Bawah',  property: 'padding-bottom', type: 'integer', units: ['px','em','%'], defaults: '0', min: 0 },
                                { name: 'Kiri',   property: 'padding-left',   type: 'integer', units: ['px','em','%'], defaults: '0', min: 0 },
                            ]
                        },
                        {
                            property: 'margin',
                            type: 'composite',
                            properties: [
                                { name: 'Atas',   property: 'margin-top',    type: 'integer', units: ['px','em','%','auto'], defaults: '0' },
                                { name: 'Kanan',  property: 'margin-right',  type: 'integer', units: ['px','em','%','auto'], defaults: '0' },
                                { name: 'Bawah',  property: 'margin-bottom', type: 'integer', units: ['px','em','%','auto'], defaults: '0' },
                                { name: 'Kiri',   property: 'margin-left',   type: 'integer', units: ['px','em','%','auto'], defaults: '0' },
                            ]
                        },
                    ]
                },
                {
                    name: '📐 Ukuran',
                    open: false,
                    buildProps: ['width','min-width','max-width','height','min-height','max-height'],
                },
                {
                    name: '🎨 Tampilan',
                    open: false,
                    buildProps: ['background-color','color','border','border-radius','box-shadow','opacity'],
                },
                {
                    name: '🔤 Tipografi',
                    open: false,
                    buildProps: ['font-family','font-size','font-weight','line-height','letter-spacing','text-align','text-decoration','color'],
                },
                {
                    name: '📦 Layout',
                    open: false,
                    buildProps: ['display','position','top','right','bottom','left','float'],
                },
            ]
        },
    });

    // ───── PRESET PADDING TOOLBAR (di atas elemen yang dipilih) ─────
    // Tambah toolbar quick-action: padding 0/8/16/24/40 langsung
    editor.on('component:selected', (cmp) => {
        if (!cmp) return;
        const tb = cmp.get('toolbar') || [];
        // Tidak duplikat
        if (tb.find(t => t.id === 'rt-pad')) return;
        cmp.set('toolbar', [
            ...tb,
            {
                id: 'rt-pad',
                attributes: { class: 'fa fa-arrows-alt-h', title: 'Padding cepat: klik untuk pilih preset' },
                command: (ed) => {
                    const c = ed.getSelected(); if (!c) return;
                    const opts = ['0','8px','16px','24px','40px'];
                    const choice = prompt(
                        'Pilih padding (top right bottom left):\n'
                        + ' 1 → 0\n 2 → 8px\n 3 → 16px (default)\n 4 → 24px\n 5 → 40px\n'
                        + 'Atau ketik manual mis: "20px 40px"',
                        '16px'
                    );
                    if (!choice) return;
                    let val = choice.trim();
                    if (['1','2','3','4','5'].includes(val)) val = opts[parseInt(val)-1];
                    c.addStyle({ padding: val });
                }
            },
            {
                id: 'rt-mar',
                attributes: { class: 'fa fa-arrows-alt-v', title: 'Margin cepat' },
                command: (ed) => {
                    const c = ed.getSelected(); if (!c) return;
                    const choice = prompt('Margin (top right bottom left):', '8px 0');
                    if (!choice) return;
                    c.addStyle({ margin: choice.trim() });
                }
            },
        ]);
    });

    // ── Set initial content ──
    const initialHtml = @json($template->html ?? '');
    const initialCss  = @json($template->css ?? '');
    const initialGrapes = @json($template->grapes_data ?? null);

    if (initialGrapes) {
        try { editor.loadProjectData(JSON.parse(initialGrapes)); }
        catch(e) { editor.setComponents(initialHtml); editor.setStyle(initialCss); }
    } else {
        editor.setComponents(initialHtml);
        editor.setStyle(initialCss);
    }

    // ── Custom Blocks (template-specific) ──
    const bm = editor.BlockManager;

    @verbatim
    bm.add('rt-header', {
        label: '<i class="fa fa-heading"></i><br>Kop Surat',
        category: 'Template',
        content: `
<div class="kop" style="border-bottom:3px double #000;padding-bottom:8px;margin-bottom:14px;">
  <table style="width:100%"><tr>
    <td style="width:90px;vertical-align:middle;">
      <img src="{{company.logo_url}}" style="max-width:80px;max-height:50px;" alt="Logo">
    </td>
    <td style="text-align:center;">
      <div style="font-size:16px;font-weight:900;text-transform:uppercase;">{{company.name}}</div>
      <div style="font-size:10px;color:#333;">{{company.address}}</div>
      <div style="font-size:10px;color:#333;">Telp: {{company.phone}} | Email: {{company.email}}</div>
    </td>
  </tr></table>
</div>`
    });

    bm.add('rt-letter-info', {
        label: '<i class="fa fa-info"></i><br>Nomor & Tanggal',
        category: 'Template',
        content: `
<table style="width:100%;margin-bottom:14px;font-size:11.5px;"><tr>
  <td>No. : {{nomor_surat}}</td>
  <td style="text-align:right;">{{company.city}}, {{tanggal_surat}}</td>
</tr></table>`
    });

    bm.add('rt-data-table', {
        label: '<i class="fa fa-table"></i><br>Tabel Data',
        category: 'Template',
        content: `
<table style="width:100%;border-collapse:collapse;margin:10px 0;">
  <tr><td style="font-weight:700;width:160px;background:#f5f5f5;padding:6px 10px;border:1px solid #ddd;">Label</td>
      <td style="padding:6px 10px;border:1px solid #ddd;">{{user.name}}</td></tr>
  <tr><td style="font-weight:700;background:#f5f5f5;padding:6px 10px;border:1px solid #ddd;">Label 2</td>
      <td style="padding:6px 10px;border:1px solid #ddd;">{{job.title}}</td></tr>
</table>`
    });

    bm.add('rt-signature', {
        label: '<i class="fa fa-pen-nib"></i><br>Tanda Tangan',
        category: 'Template',
        content: `
<div style="margin-top:30px;text-align:right;">
  <div>Hormat kami,</div>
  <div>{{company.name}}</div>
  <img src="{{company.hrd_signature_url}}" style="height:50px;margin:4px 0;" alt="">
  <div style="font-weight:bold;text-decoration:underline;">{{company.hrd_name}}</div>
  <div><em>{{company.hrd_title}}</em></div>
</div>`
    });

    bm.add('rt-loop-table', {
        label: '<i class="fa fa-list"></i><br>Tabel Loop',
        category: 'Template',
        content: `
<table style="width:100%;border-collapse:collapse;margin:10px 0;">
  <thead>
    <tr style="background:#f1f5f9;">
      <th style="border:1px solid #ccc;padding:6px;">No</th>
      <th style="border:1px solid #ccc;padding:6px;">Nama</th>
      <th style="border:1px solid #ccc;padding:6px;">Posisi</th>
      <th style="border:1px solid #ccc;padding:6px;">Status</th>
    </tr>
  </thead>
  <tbody>
    {{#each rows}}
    <tr>
      <td style="border:1px solid #ddd;padding:5px;text-align:center;">{{this.no}}</td>
      <td style="border:1px solid #ddd;padding:5px;">{{this.name}}</td>
      <td style="border:1px solid #ddd;padding:5px;">{{this.position}}</td>
      <td style="border:1px solid #ddd;padding:5px;">{{this.status}}</td>
    </tr>
    {{/each}}
  </tbody>
</table>`
    });

    bm.add('rt-token-inline', {
        label: '<i class="fa fa-tag"></i><br>Token Inline',
        category: 'Template',
        content: `<span style="background:#fef3c7;padding:1px 6px;border-radius:3px;color:#92400e;">{{user.name}}</span>`
    });
    @endverbatim

    // ───── LAYOUT BLOCKS dengan padding bawaan ─────
    bm.add('rt-container-padded', {
        label: '<i class="fa fa-square"></i><br>Container (Padded)',
        category: 'Layout',
        content: {
            tagName: 'div',
            attributes: { class: 'rt-container' },
            style: { padding: '24px 40px', 'margin-bottom': '12px' },
            components: '<p style="margin:0;color:#94a3b8;">Drag konten ke sini. Padding kiri-kanan 40px, atas-bawah 24px.</p>'
        }
    });

    bm.add('rt-spacer-v', {
        label: '<i class="fa fa-arrows-alt-v"></i><br>Spacer Vertikal',
        category: 'Layout',
        content: '<div style="height:24px;width:100%;"></div>'
    });

    bm.add('rt-row-2col', {
        label: '<i class="fa fa-columns"></i><br>2 Kolom',
        category: 'Layout',
        content: `
<table style="width:100%;border-collapse:collapse;margin-bottom:12px;">
  <tr>
    <td style="width:50%;padding:12px 20px;vertical-align:top;">
      <p style="margin:0;color:#94a3b8;">Kolom Kiri (padding 12px 20px)</p>
    </td>
    <td style="width:50%;padding:12px 20px;vertical-align:top;">
      <p style="margin:0;color:#94a3b8;">Kolom Kanan</p>
    </td>
  </tr>
</table>`
    });

    bm.add('rt-row-3col', {
        label: '<i class="fa fa-th-large"></i><br>3 Kolom',
        category: 'Layout',
        content: `
<table style="width:100%;border-collapse:collapse;margin-bottom:12px;">
  <tr>
    <td style="width:33.33%;padding:12px 16px;vertical-align:top;">Kolom 1</td>
    <td style="width:33.33%;padding:12px 16px;vertical-align:top;">Kolom 2</td>
    <td style="width:33.34%;padding:12px 16px;vertical-align:top;">Kolom 3</td>
  </tr>
</table>`
    });

    bm.add('rt-section', {
        label: '<i class="fa fa-square-full"></i><br>Section (full)',
        category: 'Layout',
        content: {
            tagName: 'section',
            style: { padding: '32px 48px', margin: '0 0 16px 0', background: '#f8fafc', 'border-radius': '8px' },
            components: '<h3 style="margin:0 0 8px 0;">Judul Section</h3><p style="margin:0;">Konten section di sini. Padding kiri-kanan 48px.</p>'
        }
    });

    bm.add('rt-pagebreak', {
        label: '<i class="fa fa-file"></i><br>Page Break',
        category: 'Template',
        content: `<div style="page-break-after:always;height:0;"></div>`
    });

    // ── Token sidebar: click to insert token at cursor (in last selected text component) ──
    document.querySelectorAll('#tokensList .token-item').forEach(el => {
        el.addEventListener('click', () => {
            const token = el.dataset.token;
            const sel = editor.getSelected();
            if (sel && sel.is('text')) {
                // try insert as inline content
                const inner = sel.get('content') || '';
                sel.set('content', inner + ' ' + token);
                editor.trigger('change:canvasOffset');
            } else {
                // append a span block to body
                editor.addComponents(`<span>${token}</span>`);
            }
            // copy to clipboard as fallback
            try { navigator.clipboard.writeText(token); } catch(e){}
            toast(`Token disisip: ${token} (juga di-copy ke clipboard)`);
        });
    });

    // ── Token search ──
    document.getElementById('tokenSearch').addEventListener('input', e => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('#tokensList .token-item').forEach(it => {
            it.style.display = it.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    // ── Save: populate hidden fields then submit ──
    document.getElementById('rt-form').addEventListener('submit', function() {
        document.getElementById('field-html').value = editor.getHtml();
        document.getElementById('field-css').value  = editor.getCss();
        document.getElementById('field-grapes').value = JSON.stringify(editor.getProjectData());
    });

    // ── Preview PDF (post current canvas to live-preview-pdf endpoint) ──
    document.getElementById('btnPreviewPdf').addEventListener('click', () => {
        const f = document.createElement('form');
        f.method = 'POST'; f.target = '_blank';
        f.action = "{{ route('admin.report-templates.preview-pdf.live') }}";
        const fields = {
            _token: '{{ csrf_token() }}',
            type: document.querySelector('select[name=type]').value,
            paper_size: document.querySelector('select[name=paper_size]').value,
            orientation: document.querySelector('select[name=orientation]').value,
            html: editor.getHtml(),
            css:  editor.getCss(),
        };
        Object.entries(fields).forEach(([k,v]) => {
            const i = document.createElement('input');
            i.type = 'hidden'; i.name = k; i.value = v;
            f.appendChild(i);
        });
        document.body.appendChild(f); f.submit(); f.remove();
    });

    // ── Tiny toast ──
    function toast(msg) {
        const t = document.createElement('div');
        t.textContent = msg;
        t.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#1f2937;color:#fff;padding:10px 16px;border-radius:6px;font-size:13px;z-index:99999;box-shadow:0 6px 20px rgba(0,0,0,.2);';
        document.body.appendChild(t);
        setTimeout(()=>t.remove(), 2200);
    }

    // ── When type changes on a NEW template, reload to refresh token list ──
    @if($isNew)
    document.querySelector('select[name=type]').addEventListener('change', function() {
        if (confirm('Ganti tipe template? Halaman akan dimuat ulang untuk memperbarui daftar token.')) {
            window.location = "{{ route('admin.report-templates.create') }}?type=" + encodeURIComponent(this.value);
        }
    });
    @endif

})();
</script>
@endpush
