{{-- resources/views/hrd/devices/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Status Device WhatsApp')

@section('content')
<div class="container-fluid px-4">

    {{-- ── HEADER ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Status Device WhatsApp</h4>
            <p class="text-muted small mb-0">Pantau koneksi device WA yang digunakan untuk notifikasi rekrutmen</p>
        </div>
        {{-- HRD hanya bisa lihat — tombol kelola hanya muncul untuk super_admin --}}
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.wa-blast.devices') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-gear-fill me-1"></i> Kelola Device
            </a>
        @endif
    </div>

    {{-- ── STATUS MODUL WA BLAST ── --}}
    <div class="alert {{ $waEnabled ? 'alert-success' : 'alert-warning' }} d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi {{ $waEnabled ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }}"></i>
        <div>
            @if($waEnabled)
                <strong>Modul WA Blast Aktif</strong> — Notifikasi WhatsApp dikirim otomatis ke pelamar.
            @else
                <strong>Modul WA Blast Nonaktif</strong> — Notifikasi WhatsApp sedang dimatikan oleh Super Admin. Email tetap berjalan normal.
            @endif
        </div>
    </div>

    {{-- ── STATISTIK HARI INI ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Terkirim hari ini</p>
                    <h3 class="fw-bold mb-0 text-success">{{ $stats['sent_today'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Pending</p>
                    <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending_today'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Gagal hari ini</p>
                    <h3 class="fw-bold mb-0 text-danger">{{ $stats['failed_today'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total hari ini</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_today'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── DAFTAR DEVICE ── --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-semibold">Device Terdaftar</h6>
                    <span class="badge bg-secondary">{{ $devices->count() }} device</span>
                </div>
                <div class="card-body p-0">
                    @forelse($devices as $device)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">

                        {{-- Indikator status --}}
                        <div class="flex-shrink-0">
                            @php
                                $dotColor = match($device->status) {
                                    'connected'    => 'bg-success',
                                    'connecting'   => 'bg-warning',
                                    'disconnected' => 'bg-secondary',
                                    'banned'       => 'bg-danger',
                                    default        => 'bg-secondary',
                                };
                                $statusLabel = match($device->status) {
                                    'connected'    => 'Terhubung',
                                    'connecting'   => 'Menghubungkan...',
                                    'disconnected' => 'Terputus',
                                    'banned'       => 'Diblokir',
                                    default        => $device->status,
                                };
                            @endphp
                            <span class="badge {{ $dotColor }}">{{ $statusLabel }}</span>
                        </div>

                        {{-- Info device --}}
                        <div class="flex-grow-1 min-width-0">
                            <div class="d-flex align-items-center gap-2">
                                <p class="mb-0 fw-medium small">{{ $device->name }}</p>
                                @if($activeDeviceId == $device->id)
                                    <span class="badge bg-primary" style="font-size:10px">Aktif</span>
                                @endif
                            </div>
                            <p class="mb-0 text-muted" style="font-size:12px">
                                {{ $device->phone_number }}
                                @if($device->connected_at)
                                    &mdash; terhubung sejak {{ $device->connected_at->diffForHumans() }}
                                @endif
                            </p>
                        </div>

                        {{-- Statistik device --}}
                        <div class="text-end flex-shrink-0">
                            <p class="mb-0 small fw-medium text-success">{{ $device->sent_today }} terkirim</p>
                            @if($device->failed_today > 0)
                                <p class="mb-0 text-danger" style="font-size:11px">{{ $device->failed_today }} gagal</p>
                            @else
                                <p class="mb-0 text-muted" style="font-size:11px">{{ $device->total_month }} bulan ini</p>
                            @endif
                        </div>

                    </div>
                    @empty
                    <div class="px-4 py-5 text-center text-muted">
                        <i class="bi bi-phone-fill fs-2 d-block mb-2 opacity-25"></i>
                        <p class="small mb-0">Belum ada device terdaftar.</p>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.wa-blast.devices') }}" class="btn btn-sm btn-outline-primary mt-2">
                                Tambah Device
                            </a>
                        @else
                            <p class="small text-muted mt-1">Hubungi Super Admin untuk menambahkan device.</p>
                        @endif
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ── LOG NOTIFIKASI TERBARU ── --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-semibold">Notifikasi Terbaru Hari Ini</h6>
                    <a href="{{ route('admin.wa-blast.logs') }}" class="small text-primary text-decoration-none">
                        Lihat semua
                    </a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentLogs as $log)
                    <div class="d-flex align-items-start gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-shrink-0 mt-1">
                            @if($log->status === 'sent' || $log->status === 'delivered' || $log->status === 'read')
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @elseif($log->status === 'pending')
                                <i class="bi bi-clock-fill text-warning"></i>
                            @else
                                <i class="bi bi-x-circle-fill text-danger"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <p class="mb-0 small fw-medium text-truncate">
                                {{ $log->application->user->name ?? '-' }}
                            </p>
                            <p class="mb-0 text-muted text-truncate" style="font-size:11px">
                                {{ $log->event }} &mdash; {{ $log->recipient_phone }}
                            </p>
                        </div>
                        <div class="flex-shrink-0 text-muted" style="font-size:11px">
                            {{ $log->created_at->format('H:i') }}
                        </div>
                    </div>
                    @empty
                    <div class="px-4 py-5 text-center text-muted">
                        <i class="bi bi-chat-left-dots fs-2 d-block mb-2 opacity-25"></i>
                        <p class="small mb-0">Belum ada notifikasi hari ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Catatan untuk HRD --}}
            <div class="alert alert-light border mt-3 small mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Halaman ini hanya untuk memantau status. Untuk mengelola device, template pesan, atau mengaktifkan/menonaktifkan WA Blast, hubungi <strong>Super Admin</strong>.
            </div>
        </div>

    </div>
</div>
@endsection