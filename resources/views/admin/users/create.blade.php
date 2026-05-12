@extends('layouts.app')
@section('title','Tambah User')
@section('page-title','Tambah User Baru')
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="card">
        <div class="card-header"><i class="bi bi-person-plus me-2 text-primary"></i>Form User Baru</div>
        <div class="card-body">
            @if($errors->any())<div class="alert alert-danger border-0 rounded-3 mb-3" style="font-size:13px;">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Nama <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
                    <div class="col-12"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                    <div class="col-12"><label class="form-label">NIK (khusus pelamar)</label><input type="text" name="nik" class="form-control" value="{{ old('nik') }}" maxlength="16" placeholder="16 digit NIK"></div>
                    <div class="col-12"><label class="form-label">Role <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-select" required>
                            <option value="">Pilih role</option>
                            @foreach($roles as $r)<option value="{{ $r->id }}" @selected(old('role_id')==$r->id)>{{ $r->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Buat User</button>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
