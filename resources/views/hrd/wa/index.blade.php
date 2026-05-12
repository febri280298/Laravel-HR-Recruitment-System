{{-- resources/views/hrd/wa/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard WA Blast')

@section('content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Dashboard WA Blast</h4>
            <p class="text-muted small mb-0">Monitor dan kelola notifikasi WhatsApp rekrutmen</p>
        </div>
        <a href="{{ route('hrd.wa.send') }}" class="btn btn-success btn-sm">
            <i class="bi bi-send-fill me-1"></i> Kirim WA Manual
        </a>
    </div>

    {{-- STATUS MODUL --}}
    <div class="alert {{ $waEnabled ? 'alert-success' : 'alert-warning' }} d-flex align-items-center gap-2 mb-4">
        <i class="bi {{ $waEnabled ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }}"></i>
        <div>
            @if($waEnabled)
                <strong>Modul WA Blast Aktif</strong> — Notifikasi WhatsApp dikirim otomatis ke pelamar sesuai tahap seleksi.
            @else
                <strong>Modul WA Blast Nonaktif</strong> — Hubungi Super Admin untuk mengaktifkan. Email tetap berjalan normal.
            @endif
        </div>
    </div>

    {{-- STATISTIK --}}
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
                    <p class="text-muted small mb-1">Total bulan ini</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_month'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- PELAMAR BELUM DAPAT NOTIFIKASI --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-semibold">Pelamar Belum Dapat Notifikasi WA</h6>
                    <span class="badge bg-warning text-dark">{{ $belumDapat->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @forelse($belumDapat as $app)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-medium small">{{ $app->user->name }}</p>
                            <p class="mb-0 text-muted" style="font-size:11px">
                                {{ $app->job?->title ?? '-' }} — {{ $app->status }}
                            </p>
                        </div>
                        <a href="{{ route('hrd.wa.send') }}?application_id={{ $app->id }}"
                           class="btn btn-outline-success btn-sm">
                            <i class="bi bi-send-fill"></i> Kirim
                        </a>
                    </div>
                    @empty
                    <div class="px-4 py-5 text-center text-muted">
                        <i class="bi bi-check-circle fs-2 d-block mb-2 opacity-25"></i>
                        <p class="small mb-0">Semua pelamar aktif sudah mendapat notifikasi WA.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- LOG TERBARU + STATUS DEVICE --}}
        <div class="col-lg-6">

            {{-- Status Device --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">Status Device WhatsApp</h6>
                </div>
                <div class="card-body p-0">
                    @forelse($devices as $device)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <span class="badge {{ match($device->status) {
                            'connected'    => 'bg-success',
                            'connecting'   => 'bg-warning text-dark',
                            'banned'       => 'bg-danger',
                            default        => 'bg-secondary'
                        } }}">
                            {{ match($device->status) {
                                'connected'  => 'Terhubung',
                                'connecting' => 'Menghubungkan',
                                'banned'     => 'Diblokir',
                                default      => 'Terputus'
                            } }}
                        </span>
                        <div class="flex-grow-1">
                            <p class="mb-0 small fw-medium">{{ $device->name }}</p>
                            <p class="mb-0 text-muted" style="font-size:11px">{{ $device->phone_number }}</p>
                        </div>
                        @if($activeDeviceId == $device->id)
                            <span class="badge bg-primary" style="font-size:10px">Aktif</span>
                        @endif
                    </div>
                    @empty
                    <div class="px-4 py-3 text-center text-muted small">
                        Belum ada device terdaftar. Hubungi Super Admin.
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Log Terbaru --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-semibold">Notifikasi Terbaru</h6>
                    <a href="{{ route('hrd.wa.logs') }}" class="small text-primary text-decoration-none">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentLogs as $log)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-shrink-0">
                            @if(in_array($log->status, ['sent','delivered','read']))
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @elseif($log->status === 'pending')
                                <i class="bi bi-clock-fill text-warning"></i>
                            @else
                                <i class="bi bi-x-circle-fill text-danger"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <p class="mb-0 small fw-medium text-truncate">{{ $log->application->user->name ?? '-' }}</p>
                            <p class="mb-0 text-muted text-truncate" style="font-size:11px">{{ $log->event }}</p>
                        </div>
                        <div class="flex-shrink-0 text-end">
                            <p class="mb-0 text-muted" style="font-size:11px">{{ $log->created_at->format('H:i') }}</p>
                            @if($log->status === 'failed')
                            <form action="{{ route('hrd.wa.resend', $log) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm py-0 px-1" style="font-size:10px">
                                    Resend
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="px-4 py-4 text-center text-muted small">
                        Belum ada notifikasi hari ini.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection