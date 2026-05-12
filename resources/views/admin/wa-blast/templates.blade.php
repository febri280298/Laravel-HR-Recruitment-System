{{-- resources/views/admin/wa-blast/templates.blade.php --}}
@extends('layouts.app')

@section('title', 'Template Pesan WA')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Template Pesan WA</h4>
            <p class="text-muted small mb-0">Kelola isi pesan WhatsApp per event rekrutmen</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @foreach($grouped as $type => $group)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-bottom py-3">
            <h6 class="mb-0 fw-semibold text-capitalize">
                {{ $type === 'non_staff' ? 'Non-Staff' : ($type === 'staff' ? 'Staff' : 'Shared / Reminder') }}
            </h6>
        </div>
        <div class="card-body p-0">
            @foreach($group as $tpl)
            <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="flex-grow-1">
                    <p class="mb-0 fw-medium small">{{ $tpl->name }}</p>
                    <p class="mb-0 text-muted" style="font-size:11px">
                        Event: <code>{{ $tpl->event }}</code>
                    </p>
                </div>
                <span class="badge {{ $tpl->is_active ? 'bg-success' : 'bg-secondary' }}" style="font-size:10px">
                    {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.wa-blast.templates.edit', $tpl) }}"
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.wa-blast.templates.toggle', $tpl) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm">
                            {{ $tpl->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

    @if($templates->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body py-5 text-center text-muted">
            <i class="bi bi-chat-left-text fs-2 d-block mb-2 opacity-25"></i>
            <p class="small mb-2">Belum ada template. Jalankan seeder terlebih dahulu.</p>
            <code class="small">php artisan db:seed --class=WaNotificationTemplateSeeder</code>
        </div>
    </div>
    @endif

</div>
@endsection