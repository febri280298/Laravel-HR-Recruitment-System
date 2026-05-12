@extends('layouts.app')
@section('title','Buat Lowongan')
@section('page-title','Buat Lowongan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Form Lowongan Kerja</div>
            <div class="card-body">
                <form method="POST" action="{{ route('hrd.jobs.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Perusahaan <span class="text-danger">*</span></label>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach($companies ?? [] as $c)
                                @php
                                    $cColors = ['BTC'=>['#1D4ED8','#EFF6FF','#BFDBFE'],'BTP'=>['#059669','#F0FDF4','#BBF7D0'],'RIM'=>['#7C3AED','#F5F3FF','#DDD6FE']];
                                    $col = $cColors[$c->code] ?? ['#64748B','#F8FAFC','#E2E8F0'];
                                @endphp
                                <label style="cursor:pointer;">
                                    <input type="radio" name="company_id" value="{{ $c->id }}" {{ old('company_id')==$c->id ? 'checked' : '' }} required style="display:none;" class="company-radio" onchange="updateCompanyCard()">
                                    <div class="company-card" data-id="{{ $c->id }}" style="padding:10px 18px;border-radius:12px;border:2px solid {{ $col[2] }};background:{{ $col[1] }};color:{{ $col[0] }};font-weight:700;font-size:13.5px;transition:all .2s;user-select:none;display:flex;align-items:center;gap:8px;">
                                        <span style="font-size:11px;font-weight:800;background:{{ $col[0] }};color:#fff;padding:2px 7px;border-radius:20px;">{{ $c->code }}</span>
                                        {{ $c->short_name ?? $c->name }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('company_id')<div class="text-danger" style="font-size:12.5px;margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8"><label class="form-label">Judul Posisi <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="cth: Senior Laravel Developer"></div>
                        <div class="col-md-4"><label class="form-label">Kode Posisi <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="IT-001"></div>
                        <div class="col-md-6"><label class="form-label">Departemen <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select" required>
                                <option value="">Pilih departemen</option>
                                @foreach($departments ?? [] as $d)<option value="{{ $d->id }}" @selected(old('department_id')==$d->id)>{{ $d->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categories ?? [] as $c)<option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Tipe Pekerjaan</label>
                            <select name="employment_type" class="form-select">
                                <option value="full_time">Full Time</option>
                                <option value="part_time">Part Time</option>
                                <option value="contract">Kontrak</option>
                                <option value="internship">Magang</option>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Tipe Kerja</label>
                            <select name="work_type" class="form-select">
                                <option value="onsite">Onsite</option>
                                <option value="remote">Remote</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Kuota</label><input type="number" name="quota" class="form-control" value="{{ old('quota',1) }}" min="1"></div>
                        <div class="col-12"><label class="form-label">Lokasi</label><input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="Jakarta / Remote"></div>
                        <div class="col-md-6"><label class="form-label">Gaji Minimum (Rp)</label><input type="number" name="salary_min" class="form-control" value="{{ old('salary_min') }}" placeholder="5000000"></div>
                        <div class="col-md-6"><label class="form-label">Gaji Maksimum (Rp)</label><input type="number" name="salary_max" class="form-control" value="{{ old('salary_max') }}" placeholder="10000000"></div>
                        <div class="col-md-6"><label class="form-label">Tanggal Buka</label><input type="date" name="open_date" class="form-control" value="{{ old('open_date',date('Y-m-d')) }}"></div>
                        <div class="col-md-6"><label class="form-label">Tanggal Tutup</label><input type="date" name="close_date" class="form-control" value="{{ old('close_date') }}"></div>
                        <div class="col-12"><label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label><textarea name="description" class="form-control" rows="5" required placeholder="Deskripsi detail pekerjaan...">{{ old('description') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft">Draft</option>
                                <option value="active">Aktif (Publish)</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('hrd.jobs') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Simpan Lowongan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const cColors = {
    @foreach($companies ?? [] as $c)
    '{{ $c->id }}': { border:'{{ ["BTC"=>"#BFDBFE","BTP"=>"#BBF7D0","RIM"=>"#DDD6FE"][$c->code] ?? "#E2E8F0" }}', active:'{{ ["BTC"=>"#1D4ED8","BTP"=>"#059669","RIM"=>"#7C3AED"][$c->code] ?? "#64748B" }}', light:'{{ ["BTC"=>"#EFF6FF","BTP"=>"#F0FDF4","RIM"=>"#F5F3FF"][$c->code] ?? "#F8FAFC" }}' },
    @endforeach
};
function updateCompanyCard() {
    const checked = document.querySelector('.company-radio:checked');
    document.querySelectorAll('.company-card').forEach(card => {
        const id = card.dataset.id;
        const c = cColors[id] || {};
        if (checked && checked.value == id) {
            card.style.border = '2.5px solid ' + c.active;
            card.style.background = c.active;
            card.style.color = '#fff';
            card.style.boxShadow = '0 4px 14px rgba(0,0,0,.18)';
            card.style.transform = 'translateY(-1px)';
        } else {
            card.style.border = '2px solid ' + c.border;
            card.style.background = c.light;
            card.style.color = c.active;
            card.style.boxShadow = 'none';
            card.style.transform = '';
        }
    });
}
// init on load (jika old value ada)
document.addEventListener('DOMContentLoaded', updateCompanyCard);
</script>
@endpush
@endsection
