@extends('layouts.app')
@section('title', $mode === 'create' ? 'Tambah Perusahaan' : 'Edit Perusahaan')
@section('page-title', $mode === 'create' ? 'Tambah Perusahaan Baru' : 'Edit: ' . $company->name)

@section('content')
@php
    $action = $mode === 'create' ? route('admin.companies.store') : route('admin.companies.update', $company);
    $method = $mode === 'create' ? 'POST' : 'PUT';
@endphp

<div style="max-width:780px;">

    <a href="{{ route('admin.companies.index') }}" style="display:inline-flex;align-items:center;gap:7px;font-size:13px;color:#64748B;text-decoration:none;margin-bottom:20px;font-weight:600;" onmouseover="this.style.color='#1D4ED8'" onmouseout="this.style.color='#64748B'">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar perusahaan
    </a>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
        @csrf
        @if($method === 'PUT') @method('PUT') @endif

        {{-- Identitas Utama --}}
        <div style="background:#fff;border-radius:20px;border:1.5px solid #E2E8F0;padding:26px;margin-bottom:20px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;margin-bottom:18px;">🏢 Identitas Perusahaan</div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-bold" style="font-size:13px;">Nama Lengkap Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $company->name) }}"
                        placeholder="Contoh: PT Bonecom Tricom" style="border-radius:10px;">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold" style="font-size:13px;">Nama Singkat</label>
                    <input type="text" name="short_name" class="form-control @error('short_name') is-invalid @enderror"
                        value="{{ old('short_name', $company->short_name) }}"
                        placeholder="Contoh: Bonecom Tricom" style="border-radius:10px;">
                    <div style="font-size:11.5px;color:#94A3B8;margin-top:4px;">Tampil di badge & filter rekrutmen</div>
                    @error('short_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold" style="font-size:13px;">Kode Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $company->code) }}"
                        placeholder="Contoh: BTC" maxlength="10"
                        style="border-radius:10px;text-transform:uppercase;font-weight:700;letter-spacing:1px;"
                        oninput="this.value=this.value.toUpperCase()">
                    <div style="font-size:11.5px;color:#94A3B8;margin-top:4px;">Huruf kapital & angka saja, maks 10 karakter. Dipakai untuk nomor surat.</div>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold" style="font-size:13px;">NPWP</label>
                    <input type="text" name="npwp" class="form-control"
                        value="{{ old('npwp', $company->npwp) }}"
                        placeholder="00.000.000.0-000.000" style="border-radius:10px;">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold" style="font-size:13px;">Status</label>
                    <div style="display:flex;align-items:center;gap:12px;margin-top:8px;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $company->is_active ?? true) ? 'checked' : '' }}
                                style="width:18px;height:18px;accent-color:#059669;">
                            <span style="font-size:13.5px;font-weight:600;">Perusahaan Aktif</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kontak & Alamat --}}
        <div style="background:#fff;border-radius:20px;border:1.5px solid #E2E8F0;padding:26px;margin-bottom:20px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;margin-bottom:18px;">📍 Kontak & Alamat</div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-bold" style="font-size:13px;">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="form-control" style="border-radius:10px;resize:none;"
                        placeholder="Jl. Sudirman No. 1, Jakarta Pusat">{{ old('address', $company->address) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:13px;">Kota</label>
                    <input type="text" name="city" class="form-control"
                        value="{{ old('city', $company->city) }}"
                        placeholder="Jakarta" style="border-radius:10px;">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:13px;">No. Telepon</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone', $company->phone) }}"
                        placeholder="021-5550001" style="border-radius:10px;">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:13px;">Email HRD</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $company->email) }}"
                        placeholder="hr@perusahaan.co.id" style="border-radius:10px;">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold" style="font-size:13px;">Website</label>
                    <input type="text" name="website" class="form-control"
                        value="{{ old('website', $company->website) }}"
                        placeholder="www.perusahaan.co.id" style="border-radius:10px;">
                </div>
            </div>
        </div>

        {{-- Logo & Deskripsi --}}
        <div style="background:#fff;border-radius:20px;border:1.5px solid #E2E8F0;padding:26px;margin-bottom:24px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;margin-bottom:18px;">🖼️ Logo & Deskripsi</div>

            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold" style="font-size:13px;">Logo Perusahaan</label>
                    <div id="logo-drop" style="border:2px dashed #CBD5E1;border-radius:12px;padding:20px;text-align:center;cursor:pointer;background:#F8FAFC;transition:all .2s;" onclick="document.getElementById('logo-input').click()" ondragover="event.preventDefault();this.style.background='#EFF6FF';this.style.borderColor='#2563EB'" ondragleave="this.style.background='#F8FAFC';this.style.borderColor='#CBD5E1'" ondrop="handleDrop(event)">
                        <div id="logo-preview-wrap">
                            @if($company->logo)
                            <img id="logo-preview" src="{{ Storage::url($company->logo) }}" style="max-height:80px;max-width:100%;border-radius:8px;object-fit:contain;">
                            @else
                            <div id="logo-placeholder">
                                <i class="bi bi-image" style="font-size:28px;color:#CBD5E1;"></i>
                                <div style="font-size:12.5px;color:#94A3B8;margin-top:6px;">Klik atau drag file logo</div>
                                <div style="font-size:11px;color:#CBD5E1;margin-top:2px;">PNG, JPG, SVG — maks 2MB</div>
                            </div>
                            @endif
                        </div>
                        <input type="file" id="logo-input" name="logo" accept="image/*" style="display:none;" onchange="previewLogo(this)">
                    </div>
                    @error('logo')<div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-7">
                    <label class="form-label fw-bold" style="font-size:13px;">Tentang Perusahaan</label>
                    <textarea name="about" rows="5" class="form-control" style="border-radius:10px;resize:none;"
                        placeholder="Deskripsi singkat perusahaan...">{{ old('about', $company->about) }}</textarea>
                    <div style="font-size:11.5px;color:#94A3B8;margin-top:4px;">Tampil di portal lamaran publik</div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div style="display:flex;gap:10px;justify-content:flex-end;">
            <a href="{{ route('admin.companies.index') }}" class="btn" style="border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;color:#64748B;font-weight:600;padding:10px 22px;">Batal</a>
            <button type="submit" class="btn btn-primary" style="border-radius:10px;font-weight:700;padding:10px 28px;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-{{ $mode === 'create' ? 'plus-lg' : 'check2' }}"></i>
                {{ $mode === 'create' ? 'Tambah Perusahaan' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewLogo(input) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('logo-preview-wrap').innerHTML =
            `<img id="logo-preview" src="${e.target.result}" style="max-height:80px;max-width:100%;border-radius:8px;object-fit:contain;">`;
    };
    reader.readAsDataURL(input.files[0]);
}
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('logo-drop').style.background = '#F8FAFC';
    document.getElementById('logo-drop').style.borderColor = '#CBD5E1';
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('logo-input').files = dt.files;
        previewLogo(document.getElementById('logo-input'));
    }
}
</script>
@endpush
@endsection
