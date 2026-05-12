@extends('layouts.app')
@section('title','Manajemen Perusahaan')
@section('page-title','Manajemen Perusahaan')

@section('content')
@if(session('success'))
<div class="alert" style="background:#D1FAE5;color:#065F46;border:1.5px solid #6EE7B7;border-radius:12px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert" style="background:#FEE2E2;color:#DC2626;border:1.5px solid #FCA5A5;border-radius:12px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
</div>
@endif

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 style="font-weight:800;margin:0;">Daftar Perusahaan</h5>
        <div style="font-size:13px;color:#64748B;margin-top:2px;">Kelola data 3 perusahaan grup</div>
    </div>
    <a href="{{ route('admin.companies.create') }}" class="btn btn-primary" style="border-radius:10px;font-weight:700;display:flex;align-items:center;gap:7px;">
        <i class="bi bi-plus-lg"></i> Tambah Perusahaan
    </a>
</div>

<div class="row g-4">
@foreach($companies as $c)
@php
    $cColors = ['BTC'=>['#1D4ED8','#EFF6FF','#BFDBFE','#2563EB'],'BTP'=>['#059669','#F0FDF4','#BBF7D0','#10B981'],'RIM'=>['#7C3AED','#F5F3FF','#DDD6FE','#8B5CF6']];
    $col = $cColors[$c->code] ?? ['#64748B','#F8FAFC','#E2E8F0','#94A3B8'];
@endphp
<div class="col-md-4">
    <div style="background:#fff;border-radius:20px;border:1.5px solid {{ $c->is_active ? $col[2] : '#E2E8F0' }};overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:box-shadow .2s;" onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,.1)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,.06)'">

        {{-- Header --}}
        <div style="padding:20px 22px 16px;background:linear-gradient(135deg,{{ $col[0] }},{{ $col[3] }});position:relative;overflow:hidden;">
            <div style="position:absolute;top:-20px;right:-15px;width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.1);"></div>
            <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;">
                <div style="display:flex;align-items:center;gap:12px;">
                    @if($c->logo)
                    <img src="{{ Storage::url($c->logo) }}" alt="logo" style="width:52px;height:52px;border-radius:12px;object-fit:contain;background:#fff;padding:4px;">
                    @else
                    <div style="width:52px;height:52px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:900;color:#fff;letter-spacing:-1px;">{{ $c->code }}</div>
                    @endif
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.65);">Kode: {{ $c->code }}</div>
                        <div style="font-size:15px;font-weight:800;color:#fff;line-height:1.3;margin-top:2px;">{{ $c->short_name ?? $c->name }}</div>
                    </div>
                </div>
                <span style="background:{{ $c->is_active ? 'rgba(255,255,255,.2)' : 'rgba(0,0,0,.2)' }};color:#fff;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;white-space:nowrap;">
                    {{ $c->is_active ? '● Aktif' : '○ Nonaktif' }}
                </span>
            </div>
        </div>

        {{-- Body --}}
        <div style="padding:18px 22px;">
            <div style="font-size:13.5px;font-weight:700;color:#0F172A;margin-bottom:10px;">{{ $c->name }}</div>

            <div style="display:flex;flex-direction:column;gap:7px;margin-bottom:14px;">
                @if($c->address)
                <div style="display:flex;gap:8px;font-size:12.5px;color:#64748B;">
                    <i class="bi bi-geo-alt" style="color:{{ $col[0] }};flex-shrink:0;margin-top:1px;"></i>
                    <span>{{ $c->address }}{{ $c->city ? ', '.$c->city : '' }}</span>
                </div>
                @endif
                @if($c->phone)
                <div style="display:flex;gap:8px;font-size:12.5px;color:#64748B;">
                    <i class="bi bi-telephone" style="color:{{ $col[0] }};flex-shrink:0;"></i>
                    <span>{{ $c->phone }}</span>
                </div>
                @endif
                @if($c->email)
                <div style="display:flex;gap:8px;font-size:12.5px;color:#64748B;">
                    <i class="bi bi-envelope" style="color:{{ $col[0] }};flex-shrink:0;"></i>
                    <span>{{ $c->email }}</span>
                </div>
                @endif
                @if($c->npwp)
                <div style="display:flex;gap:8px;font-size:12.5px;color:#64748B;">
                    <i class="bi bi-card-text" style="color:{{ $col[0] }};flex-shrink:0;"></i>
                    <span>NPWP: {{ $c->npwp }}</span>
                </div>
                @endif
            </div>

            {{-- Stats --}}
            <div style="display:flex;gap:8px;margin-bottom:16px;">
                <div style="flex:1;text-align:center;padding:10px 8px;background:{{ $col[1] }};border-radius:10px;border:1px solid {{ $col[2] }};">
                    <div style="font-size:20px;font-weight:800;color:{{ $col[0] }};">{{ $c->job_positions_count }}</div>
                    <div style="font-size:10.5px;color:{{ $col[0] }};font-weight:600;">Lowongan</div>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:8px;">
                <a href="{{ route('admin.companies.edit', $c) }}" style="flex:1;padding:9px;border-radius:10px;background:{{ $col[1] }};color:{{ $col[0] }};font-size:13px;font-weight:700;text-align:center;text-decoration:none;border:1.5px solid {{ $col[2] }};transition:all .18s;" onmouseover="this.style.background='{{ $col[0] }}';this.style.color='#fff'" onmouseout="this.style.background='{{ $col[1] }}';this.style.color='{{ $col[0] }}'">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>

                <form method="POST" action="{{ route('admin.companies.toggle', $c) }}" style="flex:0;">
                    @csrf @method('PATCH')
                    <button type="submit" style="padding:9px 12px;border-radius:10px;border:1.5px solid #E2E8F0;background:#F8FAFC;color:#64748B;font-size:13px;cursor:pointer;font-weight:600;transition:all .18s;" title="{{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}" onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                        <i class="bi bi-{{ $c->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                    </button>
                </form>

                @if($c->job_positions_count == 0)
                <form method="POST" action="{{ route('admin.companies.destroy', $c) }}" style="flex:0;" onsubmit="return confirm('Hapus perusahaan {{ addslashes($c->name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding:9px 12px;border-radius:10px;border:1.5px solid #FEE2E2;background:#FFF5F5;color:#DC2626;font-size:13px;cursor:pointer;transition:all .18s;" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FFF5F5'">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection
