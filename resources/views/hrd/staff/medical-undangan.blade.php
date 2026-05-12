@extends('layouts.app')
@section('title','Kirim Undangan MCU — ' . $user->name)
@section('page-title','Staff — Kirim Undangan MCU')
@section('content')
@php $currentStep = 3; @endphp
@include('hrd.staff._flow')

@if(session('success'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;font-size:13px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;font-size:13px;">
    <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
</div>
@endif

<div class="row g-4">
    {{-- KIRI: Form --}}
    <div class="col-lg-5">
        <div class="card h-100" style="border:1.5px solid #99F6E4;">
            <div class="card-header d-flex align-items-center gap-2" style="background:#F0FDFA;border-color:#99F6E4;">
                <div style="width:30px;height:30px;border-radius:8px;background:#0F766E;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-send-fill text-white" style="font-size:13px;"></i>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:#134E4A;">Kirim Undangan MCU</div>
                    <div style="font-size:11px;color:#0F766E;">Email notifikasi jadwal pemeriksaan kesehatan</div>
                </div>
            </div>
            <div class="card-body">
                {{-- Info Kandidat --}}
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#F0FDFA;border-radius:10px;border:1.5px solid #99F6E4;margin-bottom:16px;">
                    <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#0F766E,#0891B2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:16px;flex-shrink:0;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size:13.5px;font-weight:700;color:#134E4A;">{{ $user->name }}</div>
                        <div style="font-size:11.5px;color:#0F766E;">{{ $job->title ?? '-' }}</div>
                        <div style="font-size:11px;color:#64748B;">{{ $company['name'] }}</div>
                    </div>
                </div>

                {{-- Riwayat kirim --}}
                @if($mcu->invitation_sent_at)
                <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:#92400E;">
                    <i class="bi bi-clock-history me-1"></i>
                    Terakhir dikirim ke <strong>{{ $mcu->invitation_sent_to }}</strong>
                    pada {{ \Carbon\Carbon::parse($mcu->invitation_sent_at)->format('d M Y H:i') }}
                </div>
                @endif

                <form method="POST" action="{{ route('hrd.staff.medical.kirim-undangan', $mcu) }}" id="form-undangan">
                    @csrf
                    <div class="mb-3">
                        <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">
                            <i class="bi bi-envelope me-1"></i>Alamat Email Penerima *
                        </label>
                        <input type="email" name="email" required
                            value="{{ old('email', $user->email) }}"
                            style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;transition:border .2s;"
                            onfocus="this.style.borderColor='#0F766E'" onblur="this.style.borderColor='#E2E8F0'">
                        <div style="font-size:11px;color:#94A3B8;margin-top:4px;">
                            <i class="bi bi-info-circle me-1"></i>Bisa diubah jika berbeda dengan data kandidat
                        </div>
                    </div>

                    {{-- Detail jadwal --}}
                    <div style="background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:10px;padding:12px 14px;margin-bottom:16px;">
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;margin-bottom:8px;">Detail Jadwal MCU</div>
                        <table style="width:100%;font-size:12.5px;border-collapse:collapse;">
                            <tr><td style="color:#64748B;padding:3px 0;width:90px;">Tanggal</td><td style="color:#64748B;width:8px;">:</td>
                                <td style="font-weight:600;color:#1E293B;">{{ $mcu->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y') : '-' }}</td></tr>
                            <tr><td style="color:#64748B;padding:3px 0;">Klinik</td><td style="color:#64748B;">:</td>
                                <td style="font-weight:600;color:#1E293B;">{{ $mcu->clinic_name ?? '-' }}</td></tr>
                            @if($mcu->clinic_address)
                            <tr><td style="color:#64748B;padding:3px 0;">Alamat</td><td style="color:#64748B;">:</td>
                                <td style="color:#475569;">{{ $mcu->clinic_address }}</td></tr>
                            @endif
                            @if($mcu->clinic_phone)
                            <tr><td style="color:#64748B;padding:3px 0;">Telp</td><td style="color:#64748B;">:</td>
                                <td style="color:#475569;">{{ $mcu->clinic_phone }}</td></tr>
                            @endif
                        </table>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('hrd.staff.medical') }}"
                            style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;text-align:center;text-decoration:none;">
                            Kembali
                        </a>
                        <button type="submit" id="btn-kirim"
                            style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#134E4A,#0F766E);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <i class="bi bi-send-fill" style="font-size:12px;"></i>
                            {{ $mcu->invitation_sent_at ? 'Kirim Ulang' : 'Kirim Undangan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KANAN: Preview Email --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-eye me-1" style="color:#0F766E;"></i>
                <span style="font-weight:600;font-size:13.5px;">Preview Email</span>
                <span style="background:#D1FAE5;color:#065F46;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;margin-left:auto;">Preview</span>
            </div>
            <div class="card-body p-0">
                <div style="padding:10px 20px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
                    <span style="font-size:10px;color:#94A3B8;text-transform:uppercase;font-weight:700;">Subjek: </span>
                    <span style="font-size:13px;font-weight:600;color:#1E293B;">🏥 Jadwal Medical Check Up — {{ $job->title ?? 'Rekrutmen' }}</span>
                </div>
                <div style="padding:20px;max-height:500px;overflow-y:auto;">
                    <div style="max-width:540px;margin:0 auto;">
                        <div style="background:linear-gradient(135deg,#0F766E,#0891B2);border-radius:12px 12px 0 0;padding:28px;text-align:center;">
                            <div style="font-size:40px;margin-bottom:8px;">🏥</div>
                            <div style="font-size:18px;font-weight:800;color:#fff;">Jadwal Medical Check Up</div>
                            <div style="font-size:12px;color:rgba(255,255,255,.75);margin-top:4px;">Tahap selanjutnya dalam proses rekrutmen Anda</div>
                        </div>
                        <div style="background:#fff;padding:24px;border:1px solid #E2E8F0;border-top:none;">
                            <p style="font-size:14px;margin-bottom:12px;">Yth. <strong>{{ $user->name }}</strong>,</p>
                            <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:16px;">
                                Selamat! Anda telah lulus tahap interview dan diwajibkan mengikuti <strong>Medical Check Up (MCU)</strong> sebagai bagian dari proses seleksi posisi <strong>{{ $job->title ?? '-' }}</strong>.
                            </p>
                            <div style="background:#F0FDFA;border:1px solid #99F6E4;border-radius:10px;padding:16px 20px;margin-bottom:16px;">
                                <div style="display:flex;gap:10px;margin-bottom:12px;">
                                    <div style="width:32px;height:32px;border-radius:8px;background:#CCFBF1;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">📅</div>
                                    <div><div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#64748B;margin-bottom:2px;">Tanggal MCU</div>
                                        <div style="font-size:13.5px;font-weight:600;color:#0F172A;">{{ $mcu->scheduled_date ? \Carbon\Carbon::parse($mcu->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y') : '-' }}</div>
                                    </div>
                                </div>
                                <div style="display:flex;gap:10px;">
                                    <div style="width:32px;height:32px;border-radius:8px;background:#CCFBF1;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">🏥</div>
                                    <div><div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#64748B;margin-bottom:2px;">Klinik / Rumah Sakit</div>
                                        <div style="font-size:13.5px;font-weight:600;color:#0F172A;">{{ $mcu->clinic_name ?? 'Akan dikonfirmasi' }}</div>
                                        @if($mcu->clinic_address)<div style="font-size:12px;color:#64748B;margin-top:2px;">{{ $mcu->clinic_address }}</div>@endif
                                    </div>
                                </div>
                            </div>
                            <div style="background:#F0FDF4;border:1px solid #86EFAC;border-radius:10px;padding:14px 16px;margin-bottom:16px;">
                                <div style="font-size:12px;font-weight:700;color:#166534;margin-bottom:6px;">✅ Yang Perlu Disiapkan:</div>
                                <ul style="font-size:12px;color:#166534;padding-left:18px;line-height:1.9;margin:0;">
                                    <li>Kartu identitas (KTP)</li>
                                    <li>Puasa minimal 8 jam sebelumnya (untuk cek darah)</li>
                                    <li>Pakaian yang nyaman dan mudah dilepas</li>
                                    <li>Datang tepat waktu sesuai jadwal</li>
                                </ul>
                            </div>
                            <p style="font-size:13px;color:#64748B;line-height:1.7;">Jika ada pertanyaan, silakan hubungi tim HRD kami. Semoga lancar! 🙏</p>
                            <p style="font-size:13px;margin-top:14px;">Salam hormat,<br><strong>Tim HRD {{ $company['name'] }}</strong></p>
                        </div>
                        <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-top:none;border-radius:0 0 12px 12px;padding:14px;text-align:center;font-size:11px;color:#94A3B8;">
                            © {{ date('Y') }} {{ $company['name'] }} — Sistem Rekrutmen Digital
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('form-undangan').addEventListener('submit', function() {
    const btn = document.getElementById('btn-kirim');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Mengirim...';
});
</script>
@endpush
@endsection