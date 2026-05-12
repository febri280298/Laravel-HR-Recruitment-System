{{-- resources/views/admin/wa-blast/device-qr.blade.php --}}
@extends('layouts.app')

@section('title', 'QR Code — ' . $device->name)

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.wa-blast.devices') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 fw-semibold">QR Code Device</h4>
            <p class="text-muted small mb-0">{{ $device->name }} — {{ $device->phone_number }}</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-5">
                    <i class="bi bi-qr-code fs-1 text-muted mb-3 d-block"></i>
                    @if($device->qr_code)
                        <img src="{{ $device->qr_code }}" alt="QR Code" class="img-fluid mb-3" style="max-width:250px;">
                        <p class="small text-muted">Scan QR ini menggunakan WhatsApp di HP Anda</p>
                    @else
                        <p class="text-muted small mb-2">QR Code belum tersedia.</p>
                        <p class="text-muted small">Hubungkan device menggunakan library WA (Baileys/Fonnte/WaBlas) untuk mendapatkan QR Code.</p>
                    @endif
                    <div class="mt-3">
                        <span class="badge {{ $device->status === 'connected' ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                            {{ match($device->status) { 'connected'=>'Terhubung','connecting'=>'Menghubungkan',default=>'Terputus' } }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection