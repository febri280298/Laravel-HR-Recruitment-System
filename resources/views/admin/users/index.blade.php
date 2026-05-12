@extends('layouts.app')
@section('title','Kelola User')
@section('page-title','Manajemen User')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-people me-2 text-primary"></i>Daftar User ({{ $users->total() }})</span>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm" style="border-radius:8px;"><i class="bi bi-person-plus me-1"></i>Tambah User</a>
            </div>
            <div class="card-body border-bottom py-3">
                <form method="GET" class="row g-2">
                    <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / email..." value="{{ request('search') }}"></div>
                    <div class="col-md-2"><select name="role" class="form-select form-select-sm"><option value="">Semua Role</option>@foreach($roles as $r)<option value="{{ $r->slug }}" @selected(request('role')==$r->slug)>{{ $r->name }}</option>@endforeach</select></div>
                    <div class="col-md-2"><select name="status" class="form-select form-select-sm"><option value="">Semua Status</option><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
                </form>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>User</th><th>NIK</th><th>Role</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ substr($user->name,0,1) }}</div><div><div style="font-size:13.5px;font-weight:600;">{{ $user->name }}</div><div style="font-size:11px;color:#64748B;">{{ $user->email }}</div></div></div></td>
                            <td style="font-size:13px;font-family:monospace;color:#64748B;">{{ $user->nik ?? '-' }}</td>
                            <td>@php $rc=['admin'=>['#EDE9FE','#6D28D9'],'hrd'=>['#DBEAFE','#1D4ED8'],'applicant'=>['#D1FAE5','#065F46']]; $c=$rc[$user->role->slug??'']??['#F1F5F9','#475569']; @endphp<span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ $user->role->name??'-' }}</span></td>
                            <td><span style="background:{{ $user->status==='active'?'#D1FAE5':'#FEE2E2' }};color:{{ $user->status==='active'?'#065F46':'#991B1B' }};font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ ucfirst($user->status) }}</span></td>
                            <td style="font-size:13px;color:#64748B;">{{ $user->created_at->format('d M Y') }}</td>
                            <td><div class="d-flex gap-1">
                                <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;border-radius:6px;padding:3px 10px;">Edit</a>
                                <form method="POST" action="{{ route('admin.users.toggle',$user) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-outline-{{ $user->status==='active'?'warning':'success' }}" style="font-size:11px;border-radius:6px;padding:3px 10px;">{{ $user->status==='active'?'Non-aktifkan':'Aktifkan' }}</button></form>
                                <form method="POST" action="{{ route('admin.users.destroy',$user) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:11px;border-radius:6px;padding:3px 10px;">Hapus</button></form>
                            </div></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5" style="color:#64748B;"><i class="bi bi-people" style="font-size:32px;color:#CBD5E1;"></i><div class="mt-2">Tidak ada user</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $users->withQueryString()->links() }}</div>
        </div>
    </div>
</div>
@endsection
