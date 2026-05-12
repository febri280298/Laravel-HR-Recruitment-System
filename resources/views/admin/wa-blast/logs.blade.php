{{-- resources/views/admin/wa-blast/logs.blade.php --}}
@extends('layouts.app')

@section('title', 'Log Notifikasi WA')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Log Notifikasi WA</h4>
            <p class="text-muted small mb-0">Riwayat semua pesan WhatsApp yang dikirim sistem</p>
        </div>
        <a href="{{ route('admin.wa-blast.logs.export', request()->query()) }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach(['pending','sent','delivered','read','failed'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-medium mb-1">Event</label>
                    <select name="event" class="form-select form-select-sm">
                        <option value="">Semua Event</option>
                        @foreach($events as $event)
                        <option value="{{ $event }}" {{ request('event') === $event ? 'selected' : '' }}>{{ $event }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Tanggal</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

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
                                <span class="badge bg-light text-dark border" style="font-size:10px">{{ $log->event }}</span>
                            </td>
                            <td class="py-3 small">{{ $log->recipient_phone }}</td>
                            <td class="py-3">
                                @php
                                    $sc = match($log->status) { 'sent','delivered','read'=>'bg-success','pending'=>'bg-warning text-dark','failed'=>'bg-danger',default=>'bg-secondary' };
                                    $sl = match($log->status) { 'sent'=>'Terkirim','delivered'=>'Delivered','read'=>'Dibaca','pending'=>'Pending','failed'=>'Gagal',default=>$log->status };
                                @endphp
                                <span class="badge {{ $sc }}" style="font-size:10px">{{ $sl }}</span>
                                @if($log->error_message)
                                    <p class="mb-0 text-danger" style="font-size:10px">{{ Str::limit($log->error_message, 40) }}</p>
                                @endif
                            </td>
                            <td class="py-3 small text-muted">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3">
                                @if($log->status === 'failed')
                                <form action="{{ route('admin.wa-blast.logs.resend', $log) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:11px">
                                        <i class="bi bi-arrow-repeat"></i> Resend
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-left-dots fs-2 d-block mb-2 opacity-25"></i>
                                Tidak ada log notifikasi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
        <div class="card-footer bg-transparent py-3">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection