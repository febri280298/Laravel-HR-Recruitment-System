{{-- resources/views/admin/wa-blast/index.blade.php --}}
{{-- Extend layout admin yang sudah ada di recruitsys --}}
@extends('layouts.app')

@section('title', 'Pengaturan WA Blast')

@section('content')
<div class="container-fluid px-4">

    {{-- ── HEADER ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">WA Blast</h4>
            <p class="text-muted small mb-0">Kontrol notifikasi WhatsApp sistem rekrutmen</p>
        </div>
        <a href="{{ route('admin.wa-blast.logs') }}" class="btn btn-outline-secondary btn-sm">
            Lihat Log Notifikasi
        </a>
    </div>

    {{-- ── ALERT FLASH ── --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── STATISTIK HARI INI ── --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted small mb-1">Terkirim hari ini</p>
                    <h3 class="fw-bold mb-0 text-success">{{ $stats['sent_today'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted small mb-1">Gagal hari ini</p>
                    <h3 class="fw-bold mb-0 text-danger">{{ $stats['failed_today'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total hari ini</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_today'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total bulan ini</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_month'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- ── MASTER SWITCH ── --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    @php $enabled = $settings->get('wa_enabled')?->value === '1'; @endphp
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;background:{{ $enabled ? '#E1F5EE' : '#F1EFE8' }}">
                        <span style="font-size:22px">📲</span>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="fw-semibold mb-0">Modul WA Blast</h6>
                        <p class="text-muted small mb-0">
                            @if($enabled)
                                <span class="text-success fw-medium">Aktif</span> — notifikasi WA dikirim otomatis
                            @else
                                <span class="text-danger fw-medium">Nonaktif</span> — semua WA diblokir, email tetap jalan
                            @endif
                        </p>
                    </div>
                    <form action="{{ route('admin.wa-blast.toggle-master') }}" method="POST">
                        @csrf
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch"
                                   style="width:3rem;height:1.5rem"
                                   {{ $enabled ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
            </div>

            {{-- ── EVENT TOGGLES ── --}}
            @foreach($eventGroups as $groupLabel => $groupSettings)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="mb-0 fw-semibold text-muted">Event {{ $groupLabel }}</h6>
                </div>
                <div class="card-body p-0">
                    @foreach($groupSettings as $i => $s)
                    <div class="d-flex align-items-center px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-grow-1">
                            <span class="small fw-medium">{{ $s->label }}</span>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input event-toggle"
                                   type="checkbox" role="switch"
                                   data-key="{{ $s->key }}"
                                   {{ $s->value === '1' ? 'checked' : '' }}
                                   {{ !$enabled ? 'disabled' : '' }}>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach

        </div>

        <div class="col-lg-4">

            {{-- ── PILIH DEVICE ── --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">Device WhatsApp</h6>
                </div>
                <div class="card-body">
                    @php $activeDeviceId = $settings->get('wa_active_device_id')?->value; @endphp
                    @forelse($devices as $device)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="flex-grow-1">
                            <p class="mb-0 small fw-medium">{{ $device->name }}</p>
                            <p class="mb-0 text-muted" style="font-size:11px">{{ $device->phone_number }}</p>
                        </div>
                        <span class="badge {{ $device->status === 'connected' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $device->status === 'connected' ? 'Terhubung' : 'Terputus' }}
                        </span>
                        @if($activeDeviceId == $device->id)
                            <span class="badge bg-primary">Aktif</span>
                        @else
                        <form action="{{ route('admin.wa-blast.set-device') }}" method="POST">
                            @csrf
                            <input type="hidden" name="device_id" value="{{ $device->id }}">
                            <button class="btn btn-outline-primary btn-sm" {{ $device->status !== 'connected' ? 'disabled' : '' }}>
                                Pilih
                            </button>
                        </form>
                        @endif
                    </div>
                    @empty
                    <p class="text-muted small mb-0">Belum ada device. Tambahkan di menu Device.</p>
                    @endforelse
                    <a href="{{ route('hrd.devices') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">
                        Kelola Device
                    </a>
                </div>
            </div>

            {{-- ── TEST KIRIM ── --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">Kirim Pesan Test</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.wa-blast.test-send') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Nomor HP (62xxx)</label>
                            <input type="text" name="phone" class="form-control form-control-sm"
                                   placeholder="6281234567890">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Pesan</label>
                            <textarea name="message" class="form-control form-control-sm" rows="3"
                                      placeholder="Halo, ini pesan test dari sistem rekrutmen."></textarea>
                        </div>
                        <button class="btn btn-success btn-sm w-100" {{ !$enabled ? 'disabled' : '' }}>
                            Kirim Test
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
// Toggle event via AJAX — tanpa reload halaman
document.querySelectorAll('.event-toggle').forEach(toggle => {
    toggle.addEventListener('change', async function () {
        const key = this.dataset.key;
        const res = await fetch('{{ route('admin.wa-blast.toggle-event') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ key })
        });
        if (!res.ok) {
            // Revert kalau gagal
            this.checked = !this.checked;
            alert('Gagal menyimpan perubahan.');
        }
    });
});
</script>
@endpush

@endsection