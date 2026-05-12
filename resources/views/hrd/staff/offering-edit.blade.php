@extends('layouts.app')
@section('title','Edit Offering Letter — ' . $user->name)
@section('page-title','Staff — Edit Offering Letter')
@section('content')
@php $currentStep = 4; @endphp
@include('hrd.staff._flow')

@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;font-size:13px;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;font-size:13px;"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>@endif
@if($errors->any())<div class="alert border-0 rounded-3 mb-3" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;font-size:13px;"><i class="bi bi-x-circle-fill me-2"></i>{{ $errors->first() }}</div>@endif

<div class="row g-4">

    {{-- KIRI: Form Edit --}}
    <div class="col-lg-5">
        <div class="card h-100" style="border:1.5px solid #DDD6FE;">
            <div class="card-header d-flex align-items-center gap-2" style="background:#F5F3FF;border-color:#DDD6FE;">
                <div style="width:30px;height:30px;border-radius:8px;background:#9333EA;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-pencil-fill text-white" style="font-size:13px;"></i>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:#4C1D95;">Edit Offering Letter</div>
                    <div style="font-size:11px;color:#7C3AED;">Perbarui detail penawaran kerja</div>
                </div>
            </div>
            <div class="card-body">

                {{-- Info Kandidat --}}
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#F5F3FF;border-radius:10px;border:1.5px solid #DDD6FE;margin-bottom:20px;">
                    <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#9333EA,#581C87);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:16px;flex-shrink:0;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size:13.5px;font-weight:700;color:#4C1D95;">{{ $user->name }}</div>
                        <div style="font-size:11.5px;color:#7C3AED;">{{ $hiring->position ?? $job->title ?? '-' }}</div>
                        <div style="font-size:11px;color:#64748B;">{{ $company['name'] }}</div>
                    </div>
                    <div style="margin-left:auto;">
                        @php
                            $st = $hiring->status ?? 'pending';
                            $sc = ['pending'=>['#FEF3C7','#92400E','⏳ Menunggu'],'accepted'=>['#D1FAE5','#065F46','✅ Diterima'],'rejected'=>['#FEE2E2','#991B1B','❌ Ditolak']];
                            $c = $sc[$st] ?? $sc['pending'];
                        @endphp
                        <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $c[2] }}</span>
                    </div>
                </div>

                @if($hiring->email_sent)
                <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:#92400E;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Offering sudah dikirim ke <strong>{{ $hiring->invitation_sent_to }}</strong>.
                    Pastikan kirim ulang email setelah update.
                </div>
                @endif

                <form method="POST" action="{{ route('hrd.staff.offering.update', $hiring) }}">
                    @csrf

                    <div class="mb-3">
                        <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">Posisi / Jabatan *</label>
                        <input type="text" name="position" required
                            value="{{ old('position', $hiring->position ?? $job->title ?? '') }}"
                            style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;transition:border .2s;"
                            onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">
                    </div>

                    <div class="mb-3">
                        <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">Gaji Ditawarkan (Rp) *</label>
                        <input type="number" name="offered_salary" required
                            value="{{ old('offered_salary', $hiring->offered_salary ?? '') }}"
                            placeholder="cth: 8000000"
                            style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;transition:border .2s;"
                            onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">Tgl Offering *</label>
                            <input type="date" name="offering_date" required
                                value="{{ old('offering_date', $hiring->offering_date ? \Carbon\Carbon::parse($hiring->offering_date)->format('Y-m-d') : '') }}"
                                style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;">
                        </div>
                        <div class="col-6">
                            <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">Berlaku Sampai *</label>
                            <input type="date" name="offering_expires" required
                                value="{{ old('offering_expires', $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->format('Y-m-d') : '') }}"
                                style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">Catatan / Benefit</label>
                        <textarea name="offering_notes" rows="4"
                            placeholder="Fasilitas, tunjangan, asuransi, dll..."
                            style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;resize:none;transition:border .2s;"
                            onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">{{ old('offering_notes', $hiring->offering_notes ?? '') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('hrd.staff.offering') }}"
                            style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;text-align:center;text-decoration:none;">
                            Kembali
                        </a>
                        <button type="submit"
                            style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#581C87,#9333EA);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <i class="bi bi-check2" style="font-size:14px;"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KANAN: Preview --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-eye me-1" style="color:#9333EA;"></i>
                <span style="font-weight:600;font-size:13.5px;">Data Offering Saat Ini</span>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0 align-middle">
                    <tbody>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;width:160px;">Kandidat</td>
                            <td style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Email</td>
                            <td style="font-size:13px;color:#64748B;">{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Posisi</td>
                            <td style="font-size:13px;font-weight:600;">{{ $hiring->position ?? $job->title ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Gaji Ditawarkan</td>
                            <td style="font-size:14px;font-weight:800;color:#059669;">Rp {{ number_format($hiring->offered_salary ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Tgl Offering</td>
                            <td style="font-size:13px;">{{ $hiring->offering_date ? \Carbon\Carbon::parse($hiring->offering_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Berlaku Sampai</td>
                            <td style="font-size:13px;">
                                {{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMMM Y') : '-' }}
                                @if($hiring->offering_expires && now()->gt(\Carbon\Carbon::parse($hiring->offering_expires)))
                                <span style="background:#FEE2E2;color:#DC2626;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;margin-left:6px;">Kadaluarsa</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Status Respon</td>
                            <td>
                                @php $c = ['pending'=>['#FEF3C7','#92400E','⏳ Menunggu'],'accepted'=>['#D1FAE5','#065F46','✅ Diterima'],'rejected'=>['#FEE2E2','#991B1B','❌ Ditolak']][$hiring->status ?? 'pending'] ?? ['#F1F5F9','#64748B','-']; @endphp
                                <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $c[2] }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;">Email Terkirim</td>
                            <td style="font-size:12.5px;">
                                @if($hiring->invitation_sent_at)
                                <span style="color:#059669;"><i class="bi bi-check-circle-fill me-1"></i>{{ \Carbon\Carbon::parse($hiring->invitation_sent_at)->format('d M Y H:i') }}</span>
                                <div style="font-size:11px;color:#64748B;">ke {{ $hiring->invitation_sent_to }}</div>
                                @else
                                <span style="color:#94A3B8;"><i class="bi bi-x-circle me-1"></i>Belum dikirim</span>
                                @endif
                            </td>
                        </tr>
                        @if($hiring->offering_notes)
                        <tr>
                            <td style="padding:12px 16px;font-size:12px;color:#64748B;font-weight:600;vertical-align:top;">Catatan</td>
                            <td style="font-size:12.5px;color:#475569;line-height:1.6;">{{ $hiring->offering_notes }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection