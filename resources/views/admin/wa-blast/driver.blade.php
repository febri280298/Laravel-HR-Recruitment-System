{{-- resources/views/admin/wa-blast/driver.blade.php --}}
@extends('layouts.app')

@section('title', 'Konfigurasi Driver WA')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-semibold">Driver WA Blast</h4>
            <p class="text-muted small mb-0">Pilih metode pengiriman WhatsApp sesuai environment</p>
        </div>
        <span class="badge px-3 py-2" id="envBadge"
              style="font-size:12px;background:#EAF3DE;color:#27500A;">
            Mode: Testing
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <form action="{{ route('admin.wa-blast.driver.save') }}" method="POST">
        @csrf

        {{-- 4 PILIHAN DRIVER --}}
        <div class="row g-3 mb-4">

            {{-- Log --}}
            <div class="col-md-6 col-lg-3">
                <div class="driver-card card border h-100 {{ $currentDriver === 'log' ? 'border-primary' : '' }}"
                     onclick="selectDriver('log')" style="cursor:pointer;transition:border-color .15s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-journal-text fs-5 text-secondary"></i>
                                <span class="fw-semibold small">Log Only</span>
                            </div>
                            <div class="driver-check rounded-circle d-none align-items-center justify-content-center"
                                 style="width:20px;height:20px;background:#DBEAFE;">
                                <i class="bi bi-check" style="font-size:12px;color:#1D4ED8;"></i>
                            </div>
                        </div>
                        <div class="d-flex gap-1 mb-2">
                            <span class="badge" style="background:#EAF3DE;color:#27500A;font-size:10px;">Testing</span>
                            <span class="badge" style="background:#D1FAE5;color:#065F46;font-size:10px;">Gratis</span>
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">Tidak kirim WA sungguhan. Hanya catat ke log. Untuk development.</p>
                    </div>
                </div>
            </div>

            {{-- Baileys --}}
            <div class="col-md-6 col-lg-3">
                <div class="driver-card card border h-100 {{ $currentDriver === 'baileys' ? 'border-primary' : '' }}"
                     onclick="selectDriver('baileys')" style="cursor:pointer;transition:border-color .15s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-gear-fill fs-5 text-secondary"></i>
                                <span class="fw-semibold small">Baileys</span>
                            </div>
                            <div class="driver-check rounded-circle d-none align-items-center justify-content-center"
                                 style="width:20px;height:20px;background:#DBEAFE;">
                                <i class="bi bi-check" style="font-size:12px;color:#1D4ED8;"></i>
                            </div>
                        </div>
                        <div class="d-flex gap-1 mb-2">
                            <span class="badge" style="background:#DBEAFE;color:#1D4ED8;font-size:10px;">Development</span>
                            <span class="badge" style="background:#D1FAE5;color:#065F46;font-size:10px;">Gratis</span>
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">Self-hosted Node.js. Perlu jalankan server Baileys di lokal/VPS.</p>
                    </div>
                </div>
            </div>

            {{-- Fonnte --}}
            <div class="col-md-6 col-lg-3">
                <div class="driver-card card border h-100 {{ $currentDriver === 'fonnte' ? 'border-primary' : '' }}"
                     onclick="selectDriver('fonnte')" style="cursor:pointer;transition:border-color .15s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-rocket-fill fs-5 text-primary"></i>
                                <span class="fw-semibold small">Fonnte</span>
                            </div>
                            <div class="driver-check rounded-circle d-none align-items-center justify-content-center"
                                 style="width:20px;height:20px;background:#DBEAFE;">
                                <i class="bi bi-check" style="font-size:12px;color:#1D4ED8;"></i>
                            </div>
                        </div>
                        <div class="d-flex gap-1 mb-2">
                            <span class="badge" style="background:#EDE9FE;color:#5B21B6;font-size:10px;">Production</span>
                            <span class="badge" style="background:#FEF3C7;color:#92400E;font-size:10px;">Berbayar</span>
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">API lokal Indonesia. Mudah integrasi, tinggal isi token. fonnte.com</p>
                    </div>
                </div>
            </div>

            {{-- WaBlas --}}
            <div class="col-md-6 col-lg-3">
                <div class="driver-card card border h-100 {{ $currentDriver === 'wablas' ? 'border-primary' : '' }}"
                     onclick="selectDriver('wablas')" style="cursor:pointer;transition:border-color .15s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-briefcase-fill fs-5 text-success"></i>
                                <span class="fw-semibold small">WaBlas</span>
                            </div>
                            <div class="driver-check rounded-circle d-none align-items-center justify-content-center"
                                 style="width:20px;height:20px;background:#DBEAFE;">
                                <i class="bi bi-check" style="font-size:12px;color:#1D4ED8;"></i>
                            </div>
                        </div>
                        <div class="d-flex gap-1 mb-2">
                            <span class="badge" style="background:#EDE9FE;color:#5B21B6;font-size:10px;">Production</span>
                            <span class="badge" style="background:#FEF3C7;color:#92400E;font-size:10px;">Berbayar</span>
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">API lokal Indonesia. Alternatif Fonnte. wablas.com</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Hidden input driver terpilih --}}
        <input type="hidden" name="driver" id="driverInput" value="{{ $currentDriver }}">

        {{-- CONFIG FIELDS PER DRIVER --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-bottom py-3">
                <h6 class="mb-0 fw-semibold" id="configTitle">Konfigurasi</h6>
            </div>
            <div class="card-body">

                {{-- Log --}}
                <div id="config-log" class="driver-config">
                    <div class="text-muted small py-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Tidak ada konfigurasi tambahan. WA hanya dicatat ke
                        <code>storage/logs/laravel-YYYY-MM-DD.log</code>
                    </div>
                </div>

                {{-- Baileys --}}
                <div id="config-baileys" class="driver-config d-none">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">URL Server Baileys</label>
                            <input type="text" name="baileys_url" class="form-control form-control-sm"
                                   value="{{ $settings['wa_driver_baileys_url'] ?? 'http://localhost:3000' }}"
                                   placeholder="http://localhost:3000">
                            <p class="text-muted mt-1 mb-0" style="font-size:11px;">URL server Node.js Baileys yang berjalan</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">API Key <span class="text-muted">(opsional)</span></label>
                            <input type="text" name="baileys_api_key" class="form-control form-control-sm"
                                   value="{{ $settings['wa_driver_baileys_api_key'] ?? '' }}"
                                   placeholder="Kosongkan jika tidak pakai auth">
                        </div>
                    </div>
                    <div class="alert alert-info mt-3 py-2 small">
                        <strong>Setup Baileys:</strong> Install Node.js → clone repo baileys-api →
                        <code>npm install</code> → <code>node server.js</code> → scan QR di terminal
                    </div>
                </div>

                {{-- Fonnte --}}
                <div id="config-fonnte" class="driver-config d-none">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-medium">Token Fonnte</label>
                            <input type="password" name="fonnte_token" class="form-control form-control-sm"
                                   value="{{ $settings['wa_driver_fonnte_token'] ?? '' }}"
                                   placeholder="Token dari dashboard fonnte.com">
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 py-2 small">
                        <strong>Cara ambil token:</strong> Login fonnte.com → Dashboard → pilih Device → salin Token
                    </div>
                </div>

                {{-- WaBlas --}}
                <div id="config-wablas" class="driver-config d-none">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-medium">Token WaBlas</label>
                            <input type="password" name="wablas_token" class="form-control form-control-sm"
                                   value="{{ $settings['wa_driver_wablas_token'] ?? '' }}"
                                   placeholder="Token dari dashboard wablas.com">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-medium">Server URL</label>
                            <input type="text" name="wablas_url" class="form-control form-control-sm"
                                   value="{{ $settings['wa_driver_wablas_url'] ?? 'https://console.wablas.com' }}"
                                   placeholder="https://console.wablas.com">
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 py-2 small">
                        <strong>Cara ambil token:</strong> Login wablas.com → Dashboard → Token API
                    </div>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Simpan Konfigurasi
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script>
const driverLabels = {
    log:     { title: 'Log Only — Tidak kirim WA sungguhan', badge: 'Mode: Testing',     bg: '#EAF3DE', color: '#27500A' },
    baileys: { title: 'Baileys — Self-hosted Node.js',       badge: 'Mode: Development', bg: '#DBEAFE', color: '#1D4ED8' },
    fonnte:  { title: 'Fonnte — API Berbayar (Production)',   badge: 'Mode: Production',  bg: '#EDE9FE', color: '#5B21B6' },
    wablas:  { title: 'WaBlas — API Berbayar (Production)',   badge: 'Mode: Production',  bg: '#EDE9FE', color: '#5B21B6' },
};

function selectDriver(driver) {
    // Update kartu
    document.querySelectorAll('.driver-card').forEach(c => c.classList.remove('border-primary'));
    document.querySelectorAll('.driver-check').forEach(c => c.classList.add('d-none'));
    document.getElementById('card-' + driver)?.classList.add('border-primary'); // fallback

    // Mark selected card
    const cards = { log: 0, baileys: 1, fonnte: 2, wablas: 3 };
    document.querySelectorAll('.driver-card')[cards[driver]]?.classList.add('border-primary');
    document.querySelectorAll('.driver-check')[cards[driver]]?.classList.remove('d-none');

    // Tampilkan config yang sesuai
    document.querySelectorAll('.driver-config').forEach(c => c.classList.add('d-none'));
    document.getElementById('config-' + driver)?.classList.remove('d-none');

    // Update title & badge
    const info = driverLabels[driver] || driverLabels.log;
    document.getElementById('configTitle').textContent = info.title;
    const badge = document.getElementById('envBadge');
    badge.textContent = info.badge;
    badge.style.background = info.bg;
    badge.style.color = info.color;

    // Update hidden input
    document.getElementById('driverInput').value = driver;
}

// Init
selectDriver('{{ $currentDriver }}');
</script>
@endpush
@endsection