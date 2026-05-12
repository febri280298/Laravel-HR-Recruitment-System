{{-- resources/views/hrd/wa/applicant-timeline.blade.php --}}
@extends('layouts.app')

@section('title', 'Riwayat WA — ' . $application->user->name)

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('hrd.wa.logs') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 fw-semibold">Riwayat WA — {{ $application->user->name }}</h4>
            <p class="text-muted small mb-0">
                {{ $application->job?->title ?? '-' }}
                &mdash; {{ $application->user->profile?->phone ?? 'Tidak ada HP' }}
            </p>
        </div>
        <div class="ms-auto">
            <a href="{{ route('hrd.wa.send') }}?application_id={{ $application->id }}"
               class="btn btn-success btn-sm">
                <i class="bi bi-send-fill me-1"></i> Kirim WA ke Pelamar Ini
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            @if($timeline->isEmpty())
            <div class="card border-0 shadow-sm">
                <div class="card-body py-5 text-center text-muted">
                    <i class="bi bi-chat-left-dots fs-2 d-block mb-2 opacity-25"></i>
                    <p class="small mb-0">Belum ada notifikasi WA yang dikirim ke pelamar ini.</p>
                    <a href="{{ route('hrd.wa.send') }}?application_id={{ $application->id }}"
                       class="btn btn-outline-success btn-sm mt-3">
                        Kirim WA Pertama
                    </a>
                </div>
            </div>
            @else
            {{-- Timeline --}}
            <div class="position-relative">
                {{-- Garis vertikal --}}
                <div style="position:absolute;left:20px;top:0;bottom:0;width:2px;background:var(--bs-border-color);z-index:0"></div>

                @foreach($timeline as $log)
                <div class="d-flex gap-3 mb-3 position-relative">
                    {{-- Dot --}}
                    <div class="flex-shrink-0 d-flex align-items-start pt-1" style="z-index:1">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:40px;height:40px;background:{{ in_array($log->status,['sent','delivered','read']) ? '#d1fae5' : ($log->status === 'failed' ? '#fee2e2' : '#fef3c7') }}">
                            @if(in_array($log->status, ['sent','delivered','read']))
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @elseif($log->status === 'failed')
                                <i class="bi bi-x-circle-fill text-danger"></i>
                            @else
                                <i class="bi bi-clock-fill text-warning"></i>
                            @endif
                        </div>
                    </div>

                    {{-- Konten --}}
                    <div class="card border-0 shadow-sm flex-grow-1">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div>
                                    <span class="badge bg-light text-dark border me-2" style="font-size:10px">
                                        {{ $log->event }}
                                    </span>
                                    @php
                                        $sc = match($log->status) {
                                            'sent','delivered','read' => 'bg-success',
                                            'failed'  => 'bg-danger',
                                            default   => 'bg-warning text-dark',
                                        };
                                        $sl = match($log->status) {
                                            'sent'      => 'Terkirim',
                                            'delivered' => 'Delivered',
                                            'read'      => 'Dibaca',
                                            'failed'    => 'Gagal',
                                            default     => 'Pending',
                                        };
                                    @endphp
                                    <span class="badge {{ $sc }}" style="font-size:10px">{{ $sl }}</span>
                                </div>
                                <span class="text-muted" style="font-size:11px">
                                    {{ $log->created_at->translatedFormat('d M Y H:i') }}
                                </span>
                            </div>

                            {{-- Isi pesan --}}
                            <p class="mb-0 small" style="white-space:pre-line;background:var(--bs-light);padding:8px 12px;border-radius:8px;font-size:12px">{{ $log->message_body }}</p>

                            @if($log->status === 'failed' && $log->error_message)
                            <p class="mb-0 mt-2 text-danger small">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $log->error_message }}
                            </p>
                            @endif

                            @if($log->status === 'failed')
                            <div class="mt-2">
                                <form action="{{ route('hrd.wa.resend', $log) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:11px">
                                        <i class="bi bi-arrow-repeat me-1"></i> Kirim Ulang
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>
@endsection