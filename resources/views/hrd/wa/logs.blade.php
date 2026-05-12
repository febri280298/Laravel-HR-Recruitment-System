{{-- resources/views/hrd/wa/logs.blade.php --}}
@extends('layouts.app')

@section('title', 'Log Notifikasi WA')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Log Notifikasi WA</h4>
            <p class="text-muted small mb-0">Riwayat semua pesan WhatsApp yang dikirim sistem</p>
        </div>
        <a href="{{ route('hrd.wa.send') }}" class="btn btn-success btn-sm">
            <i class="bi bi-send-fill me-1"></i> Kirim WA Manual
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-medium mb-1">Cari Nama Pelamar</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Nama pelamar..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="sent"      {{ request('status') === 'sent'      ? 'selected' : '' }}>Terkirim</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="read"      {{ request('status') === 'read'      ? 'selected' : '' }}>Dibaca</option>
                        <option value="failed"    {{ request('status') === 'failed'    ? 'selected' : '' }}>Gagal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Event</label>
                    <select name="event" class="form-select form-select-sm">
                        <option value="">Semua Event</option>
                        @foreach($events as $event)
                        <option value="{{ $event }}" {{ request('event') === $event ? 'selected' : '' }}>
                            {{ $event }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control form-control-sm"
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control form-control-sm"
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL LOG --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 small fw-semibold">Pelamar</th>
                            <th class="py-3 small fw-semibold">Event</th>
                            <th class="py-3 small fw-semibold">Nomor HP</th>
                            <th class="py-3 small fw-semibold">Status</th>
                            <th class="py-3 small fw-semibold">Waktu</th>
                            <th class="py-3 small fw-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="mb-0 fw-medium small">{{ $log->application->user->name ?? '-' }}</p>
                                <p class="mb-0 text-muted" style="font-size:11px">{{ $log->application->job?->title ?? '-' }}</p>
                            </td>
                            <td class="py-3">
                                <span class="badge bg-light text-dark border" style="font-size:10px">
                                    {{ $log->event }}
                                </span>
                            </td>
                            <td class="py-3 small">{{ $log->recipient_phone }}</td>
                            <td class="py-3">
                                @php
                                    $badgeClass = match($log->status) {
                                        'sent','delivered','read' => 'bg-success',
                                        'pending'                 => 'bg-warning text-dark',
                                        'failed'                  => 'bg-danger',
                                        default                   => 'bg-secondary',
                                    };
                                    $statusLabel = match($log->status) {
                                        'sent'      => 'Terkirim',
                                        'delivered' => 'Delivered',
                                        'read'      => 'Dibaca',
                                        'pending'   => 'Pending',
                                        'failed'    => 'Gagal',
                                        default     => $log->status,
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}" style="font-size:10px">{{ $statusLabel }}</span>
                                @if($log->status === 'failed' && $log->error_message)
                                    <p class="mb-0 text-danger" style="font-size:10px">{{ Str::limit($log->error_message, 40) }}</p>
                                @endif
                            </td>
                            <td class="py-3 small text-muted">
                                {{ $log->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="py-3">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('hrd.wa.applicant.timeline', $log->application_id) }}"
                                       class="btn btn-outline-secondary btn-sm py-0 px-2"
                                       style="font-size:11px">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                    @if($log->status === 'failed')
                                    <form action="{{ route('hrd.wa.resend', $log) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:11px">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-left-dots fs-2 d-block mb-2 opacity-25"></i>
                                Tidak ada log notifikasi ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
        <div class="card-footer bg-transparent py-3">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

</div>
@endsection