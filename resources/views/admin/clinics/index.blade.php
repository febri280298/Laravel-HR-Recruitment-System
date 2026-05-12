@extends('layouts.app')
@section('title','Master Klinik / RS')
@section('page-title','Master Klinik & Rumah Sakit')

@section('content')
<style>
.cl-card { background:#fff; border:1.5px solid #E2E8F0; border-radius:14px; }
.cl-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.cl-overlay.show { display:block; opacity:1; }
.cl-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(640px,96vw); max-height:92vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.cl-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.cl-input { width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; box-sizing:border-box; font-family:inherit; }
.cl-input:focus { border-color:#0891B2; box-shadow:0 0 0 3px rgba(8,145,178,.12); }
.cl-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:5px; }
</style>

@if(session('success'))
<div class="alert mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;border:none;border-radius:10px;padding:11px 16px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;border:none;border-radius:10px;padding:11px 16px;">
    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
</div>
@endif

<div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
    <div>
        <div style="font-size:18px;font-weight:800;color:#0F172A;">
            <i class="bi bi-hospital me-2" style="color:#0891B2;"></i>Master Klinik & RS
        </div>
        <div style="font-size:12.5px;color:#64748B;margin-top:2px;">Kelola daftar Klinik / Rumah Sakit yang dipakai untuk Medical Check Up kandidat.</div>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" placeholder="Cari nama / kode / kota..." value="{{ request('search') }}"
                style="padding:8px 12px;border:1.5px solid #E2E8F0;border-radius:9px;font-size:12.5px;outline:none;width:220px;">
            <select name="status" style="padding:8px 10px;border:1.5px solid #E2E8F0;border-radius:9px;font-size:12.5px;outline:none;">
                <option value="">Semua status</option>
                <option value="active"   @selected(request('status')==='active')>Aktif</option>
                <option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option>
            </select>
            <button type="submit" style="padding:8px 14px;background:#1E293B;color:#fff;border:none;border-radius:9px;font-size:12.5px;font-weight:700;cursor:pointer;">
                <i class="bi bi-funnel-fill"></i>
            </button>
        </form>
        <button type="button" onclick="clOpenForm()" style="padding:8px 16px;background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;border:none;border-radius:9px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 4px 14px rgba(8,145,178,.3);">
            <i class="bi bi-plus-circle-fill"></i> Tambah Klinik / RS
        </button>
    </div>
</div>

<div class="cl-card">
    <div class="card-body p-0">
        <table class="table mb-0 align-middle">
            <thead style="background:#F8FAFC;">
                <tr>
                    <th style="padding:11px 14px;font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;width:80px;">Kode</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Nama Klinik / RS</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Lokasi</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Kontak</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Harga MCU</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Pakai</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Status</th>
                    <th style="font-size:11px;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clinics as $c)
                <tr style="border-top:1px solid #F1F5F9;transition:background .15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                    <td style="padding:12px 14px;">
                        <span style="background:#F1F5F9;color:#0F172A;font-size:11px;font-weight:800;padding:3px 9px;border-radius:6px;">{{ $c->code }}</span>
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:700;color:#0F172A;">{{ $c->name }}</div>
                        @if($c->mcu_packages)
                        <div style="font-size:11px;color:#64748B;margin-top:2px;">{{ Str::limit($c->mcu_packages, 60) }}</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-size:12.5px;color:#374151;">{{ $c->city ?? '-' }}</div>
                        @if($c->address)
                        <div style="font-size:11px;color:#94A3B8;">{{ Str::limit($c->address, 40) }}</div>
                        @endif
                    </td>
                    <td>
                        @if($c->phone)<div style="font-size:12px;color:#374151;"><i class="bi bi-telephone me-1" style="color:#0891B2;"></i>{{ $c->phone }}</div>@endif
                        @if($c->pic_name)<div style="font-size:11px;color:#94A3B8;margin-top:2px;">PIC: {{ $c->pic_name }}</div>@endif
                    </td>
                    <td>
                        @if($c->price_mcu)
                        <div style="font-size:12.5px;font-weight:700;color:#059669;">Rp {{ number_format($c->price_mcu, 0, ',', '.') }}</div>
                        @else
                        <span style="color:#CBD5E1;font-size:12px;">—</span>
                        @endif
                    </td>
                    <td>
                        <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $c->medical_checkups_count }}</span>
                    </td>
                    <td>
                        @php $on = $c->status === 'active'; @endphp
                        <span style="background:{{ $on?'#D1FAE5':'#F1F5F9' }};color:{{ $on?'#065F46':'#64748B' }};font-size:11px;font-weight:700;padding:2px 9px;border-radius:20px;">{{ $on?'Aktif':'Nonaktif' }}</span>
                    </td>
                    <td style="text-align:center;">
                        <div class="d-flex gap-1 justify-content-center">
                            <button type="button" onclick="clEdit({{ json_encode($c) }})"
                                style="background:#EFF6FF;color:#1D4ED8;border:1.5px solid #BFDBFE;border-radius:7px;padding:5px 10px;font-size:11px;font-weight:700;cursor:pointer;">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.clinics.toggle', $c) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" style="background:{{ $on?'#FEF3C7':'#D1FAE5' }};color:{{ $on?'#92400E':'#065F46' }};border:1.5px solid {{ $on?'#FDE68A':'#A7F3D0' }};border-radius:7px;padding:5px 10px;font-size:11px;font-weight:700;cursor:pointer;">
                                    {{ $on?'Nonaktifkan':'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.clinics.destroy', $c) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus klinik {{ addslashes($c->name) }}?\n\nKalau klinik sudah dipakai MCU, sebaiknya cukup nonaktifkan.');">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:#FEE2E2;color:#DC2626;border:1.5px solid #FECACA;border-radius:7px;padding:5px 10px;font-size:11px;font-weight:700;cursor:pointer;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px 16px;color:#94A3B8;">
                    <div style="font-size:32px;margin-bottom:8px;">🏥</div>
                    <div style="font-size:13px;">Belum ada klinik / RS terdaftar.</div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clinics->hasPages())
    <div style="padding:12px 16px;border-top:1px solid #F1F5F9;">{{ $clinics->links() }}</div>
    @endif
</div>

{{-- ══ MODAL: Tambah / Edit Klinik ══ --}}
<div id="clOverlay" class="cl-overlay" onclick="clCloseForm()"></div>
<div id="clPanel" class="cl-panel">
    <div style="padding:18px 22px 14px;background:linear-gradient(135deg,#0E7490,#0891B2,#06B6D4);position:relative;overflow:hidden;flex-shrink:0;">
        <div style="position:absolute;top:-25px;right:-25px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Master Data</div>
                <h4 id="clTitle" style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">🏥 Tambah Klinik / RS</h4>
            </div>
            <button onclick="clCloseForm()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;">✕</button>
        </div>
    </div>
    <form method="POST" id="clForm" action="{{ route('admin.clinics.store') }}">
        @csrf
        <input type="hidden" name="_method" id="clMethod" value="POST">
        <div style="padding:18px 22px;overflow-y:auto;flex:1;max-height:calc(92vh - 180px);">
            <div style="display:grid;grid-template-columns:1fr 100px;gap:12px;margin-bottom:12px;">
                <div>
                    <label class="cl-label">Nama Klinik / RS *</label>
                    <input type="text" name="name" id="cl-name" required class="cl-input" placeholder="Contoh: RS. Premier Bintaro">
                </div>
                <div>
                    <label class="cl-label">Kode *</label>
                    <input type="text" name="code" id="cl-code" required class="cl-input" placeholder="RSPB" maxlength="30" style="text-transform:uppercase;">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:2fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label class="cl-label">Alamat</label>
                    <textarea name="address" id="cl-address" rows="2" class="cl-input" style="resize:vertical;" placeholder="Jl. ..."></textarea>
                </div>
                <div>
                    <label class="cl-label">Kota</label>
                    <input type="text" name="city" id="cl-city" class="cl-input" placeholder="Jakarta Selatan">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label class="cl-label">Telepon</label>
                    <input type="text" name="phone" id="cl-phone" class="cl-input" placeholder="021-7456789">
                </div>
                <div>
                    <label class="cl-label">Email</label>
                    <input type="email" name="email" id="cl-email" class="cl-input" placeholder="mcu@klinik.co.id">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label class="cl-label">PIC / Contact Person</label>
                    <input type="text" name="pic_name" id="cl-pic_name" class="cl-input" placeholder="dr. Andi Setiawan">
                </div>
                <div>
                    <label class="cl-label">No. HP PIC</label>
                    <input type="text" name="pic_phone" id="cl-pic_phone" class="cl-input" placeholder="0812-3456-7890">
                </div>
            </div>

            <label class="cl-label">Paket MCU yang Ditawarkan</label>
            <textarea name="mcu_packages" id="cl-mcu_packages" rows="2" class="cl-input" style="resize:vertical;margin-bottom:12px;" placeholder="MCU Pre-Employment Lengkap (lab + thorax + EKG)..."></textarea>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label class="cl-label">Harga MCU (Rp)</label>
                    <input type="number" name="price_mcu" id="cl-price_mcu" class="cl-input" min="0" step="1000" placeholder="850000">
                </div>
                <div id="cl-status-wrap" style="display:none;">
                    <label class="cl-label">Status</label>
                    <select name="status" id="cl-status" class="cl-input">
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>

            <label class="cl-label">Catatan / Info Tambahan</label>
            <textarea name="notes" id="cl-notes" rows="2" class="cl-input" style="resize:vertical;" placeholder="Operasional Senin–Sabtu, reservasi via PIC..."></textarea>
        </div>
        <div style="padding:14px 22px 18px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
            <button type="button" onclick="clCloseForm()" style="flex:1;padding:10px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;">Batal</button>
            <button type="submit" style="flex:2;padding:10px;border-radius:11px;border:none;background:linear-gradient(135deg,#0E7490,#0891B2);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(8,145,178,.35);">
                <i class="bi bi-save-fill"></i> <span id="clSubmitLbl">Simpan Klinik</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
const CL_STORE_URL = '{{ route("admin.clinics.store") }}';

function clOpenForm() {
    document.getElementById('clTitle').innerHTML = '🏥 Tambah Klinik / RS';
    document.getElementById('clSubmitLbl').textContent = 'Simpan Klinik';
    document.getElementById('clForm').action = CL_STORE_URL;
    document.getElementById('clMethod').value = 'POST';
    document.getElementById('cl-status-wrap').style.display = 'none';
    ['name','code','address','city','phone','email','pic_name','pic_phone','mcu_packages','price_mcu','notes'].forEach(f => {
        const el = document.getElementById('cl-'+f); if (el) el.value = '';
    });
    _clShow();
}

function clEdit(c) {
    document.getElementById('clTitle').innerHTML = '✏️ Edit: ' + c.name;
    document.getElementById('clSubmitLbl').textContent = 'Simpan Perubahan';
    document.getElementById('clForm').action = '/admin/clinics/' + c.id;
    document.getElementById('clMethod').value = 'PUT';
    document.getElementById('cl-status-wrap').style.display = 'block';

    ['name','code','address','city','phone','email','pic_name','pic_phone','mcu_packages','price_mcu','notes','status'].forEach(f => {
        const el = document.getElementById('cl-'+f);
        if (el) el.value = c[f] ?? '';
    });
    _clShow();
}

function _clShow() {
    const bd = document.getElementById('clOverlay');
    const pn = document.getElementById('clPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
}

function clCloseForm() {
    const bd = document.getElementById('clOverlay');
    const pn = document.getElementById('clPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') clCloseForm(); });
</script>
@endpush
@endsection
