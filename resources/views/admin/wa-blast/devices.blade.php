{{-- resources/views/admin/wa-blast/devices.blade.php --}}
@extends('layouts.app')

@section('title', 'Device WhatsApp')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Device WhatsApp</h4>
            <p class="text-muted small mb-0">Kelola device WhatsApp untuk pengiriman notifikasi</p>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDeviceModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Device
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @forelse($devices as $device)
            <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="flex-shrink-0">
                    @php $sc = match($device->status) { 'connected'=>'bg-success','connecting'=>'bg-warning text-dark','banned'=>'bg-danger',default=>'bg-secondary' }; @endphp
                    <span class="badge {{ $sc }}">{{ match($device->status) { 'connected'=>'Terhubung','connecting'=>'Menghubungkan','banned'=>'Diblokir',default=>'Terputus' } }}</span>
                </div>
                <div class="flex-grow-1">
                    <p class="mb-0 fw-medium small">
                        {{ $device->name }}
                        @if($activeDeviceId == $device->id)
                            <span class="badge bg-primary ms-1" style="font-size:10px">Aktif</span>
                        @endif
                    </p>
                    <p class="mb-0 text-muted" style="font-size:11px">
                        {{ $device->phone_number }}
                        @if($device->connected_at) &mdash; terhubung {{ $device->connected_at->diffForHumans() }} @endif
                    </p>
                </div>
                <div class="d-flex gap-2">
                    @if($activeDeviceId != $device->id && $device->status === 'connected')
                    <form action="{{ route('admin.wa-blast.devices.set-active', $device) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-primary btn-sm">Jadikan Aktif</button>
                    </form>
                    @endif
                    <form action="{{ route('admin.wa-blast.devices.toggle', $device) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm">
                            {{ $device->status === 'connected' ? 'Disconnect' : 'Connect' }}
                        </button>
                    </form>
                    <a href="{{ route('admin.wa-blast.devices.qr', $device) }}" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-qr-code"></i>
                    </a>
                    <form action="{{ route('admin.wa-blast.devices.destroy', $device) }}" method="POST"
                          onsubmit="return confirm('Hapus device ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @empty
            <div class="px-4 py-5 text-center text-muted">
                <i class="bi bi-phone fs-2 d-block mb-2 opacity-25"></i>
                <p class="small mb-0">Belum ada device terdaftar.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Modal Tambah Device --}}
<div class="modal fade" id="addDeviceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-semibold">Tambah Device WhatsApp</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.wa-blast.devices.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Device</label>
                        <input type="text" name="name" class="form-control form-control-sm"
                               placeholder="Contoh: Device Utama HRD" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nomor WhatsApp</label>
                        <input type="text" name="phone_number" class="form-control form-control-sm"
                               placeholder="628123456789" required>
                        <p class="text-muted mt-1 mb-0" style="font-size:11px">Format: 628xxx (tanpa + dan spasi)</p>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection