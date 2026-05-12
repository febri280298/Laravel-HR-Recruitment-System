@extends('layouts.app')
@section('title','Edit Departemen')
@section('page-title','Edit Departemen')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card" style="border-radius:16px;overflow:hidden;">
            <div class="card-header d-flex align-items-center gap-3" style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF);border-bottom:1px solid #E0E7FF;padding:18px 20px;">
                <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#4F46E5,#6D28D9);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0;">
                    <i class="bi bi-building-gear"></i>
                </div>
                <div>
                    <div style="font-size:14px;font-weight:700;color:#1E293B;">Edit Departemen</div>
                    <div style="font-size:12px;color:#64748B;">{{ $department->name }}</div>
                </div>
            </div>

            <div class="card-body" style="padding:28px;">
                <form method="POST" action="{{ route('admin.departments.update', $department) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">

                        {{-- Nama Departemen --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13.5px;">
                                Nama Departemen <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $department->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Kode --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13.5px;">
                                Kode <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $department->code) }}" required
                                style="font-family:monospace;text-transform:uppercase;"
                                oninput="this.value=this.value.toUpperCase()">
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13.5px;">Status</label>
                            <select name="status" class="form-select">
                                <option value="active"   @selected($department->status==='active')>Aktif</option>
                                <option value="inactive" @selected($department->status==='inactive')>Nonaktif</option>
                            </select>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13.5px;">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $department->description) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3" style="border-top:1px solid #F1F5F9;">
                        <a href="{{ route('admin.departments.index') }}"
                            style="padding:9px 20px;border-radius:10px;border:1.5px solid #E2E8F0;color:#475569;background:#F8FAFC;font-size:13.5px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;"
                            onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit"
                            style="padding:9px 24px;border-radius:10px;border:none;background:linear-gradient(135deg,#4F46E5,#6D28D9);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(79,70,229,.3);display:inline-flex;align-items:center;gap:6px;"
                            onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                            <i class="bi bi-check2-circle"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
