@extends('layouts.app')
@section('title','Edit User')
@section('page-title','Edit User')
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="card">
        <div class="card-header"><i class="bi bi-person-gear me-2 text-primary"></i>Edit User — {{ $user->name }}</div>
        <div class="card-body">
            @if($errors->any())<div class="alert alert-danger border-0 rounded-3 mb-3" style="font-size:13px;">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('admin.users.update',$user) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required></div>
                    <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Role</label>
                        <select name="role_id" class="form-select" required>
                            @foreach($roles as $r)<option value="{{ $r->id }}" @selected($user->role_id==$r->id)>{{ $r->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Status</label>
                        <select name="status" class="form-select"><option value="active" @selected($user->status==='active')>Aktif</option><option value="inactive" @selected($user->status==='inactive')>Nonaktif</option><option value="suspended" @selected($user->status==='suspended')>Suspended</option></select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Password Baru (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
