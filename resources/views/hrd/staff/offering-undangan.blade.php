@extends('layouts.app')
@section('title','Kirim Offering Letter — ' . $user->name)
@section('page-title','Staff — Kirim Offering Letter')
@section('content')
@php $currentStep = 4; @endphp
@include('hrd.staff._flow')

@if(session('success'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;padding:10px 16px;font-size:13px;"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert border-0 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#FEE2E2;color:#991B1B;padding:10px 16px;font-size:13px;"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>@endif

<div class="row g-4">
    {{-- KIRI: Form --}}
    <div class="col-lg-5">
        <div class="card h-100" style="border:1.5px solid #DDD6FE;">
            <div class="card-header d-flex align-items-center gap-2" style="background:#F5F3FF;border-color:#DDD6FE;">
                <div style="width:30px;height:30px;border-radius:8px;background:#9333EA;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-send-fill text-white" style="font-size:13px;"></i>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:#4C1D95;">Kirim Offering Letter</div>
                    <div style="font-size:11px;color:#7C3AED;">Email penawaran kerja resmi ke kandidat</div>
                </div>
            </div>
            <div class="card-body">
                {{-- Info Kandidat --}}
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#F5F3FF;border-radius:10px;border:1.5px solid #DDD6FE;margin-bottom:16px;">
                    <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#9333EA,#581C87);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:16px;flex-shrink:0;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size:13.5px;font-weight:700;color:#4C1D95;">{{ $user->name }}</div>
                        <div style="font-size:11.5px;color:#7C3AED;">{{ $hiring->position ?? $job->title ?? '-' }}</div>
                        <div style="font-size:11px;color:#64748B;">{{ $company['name'] }}</div>
                    </div>
                </div>

                {{-- Riwayat kirim --}}
                @if($hiring->invitation_sent_at)
                <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:#92400E;">
                    <i class="bi bi-clock-history me-1"></i>
                    Terakhir dikirim ke <strong>{{ $hiring->invitation_sent_to }}</strong>
                    pada {{ \Carbon\Carbon::parse($hiring->invitation_sent_at)->format('d M Y H:i') }}
                </div>
                @endif

                <form method="POST" action="{{ route('hrd.staff.offering.kirim-undangan', $hiring) }}" id="form-ol">
                    @csrf
                    <div class="mb-3">
                        <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;display:block;margin-bottom:6px;">
                            <i class="bi bi-envelope me-1"></i>Alamat Email Penerima *
                        </label>
                        <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                            style="width:100%;border:1.5px solid #E2E8F0;border-radius:10px;padding:9px 12px;font-size:13px;outline:none;transition:border .2s;"
                            onfocus="this.style.borderColor='#9333EA'" onblur="this.style.borderColor='#E2E8F0'">
                        <div style="font-size:11px;color:#94A3B8;margin-top:4px;"><i class="bi bi-info-circle me-1"></i>Bisa diubah jika berbeda dengan data kandidat</div>
                    </div>

                    {{-- Detail offering --}}
                    <div style="background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:10px;padding:12px 14px;margin-bottom:16px;">
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;margin-bottom:8px;">Detail Offering Letter</div>
                        <table style="width:100%;font-size:12.5px;border-collapse:collapse;">
                            <tr><td style="color:#64748B;padding:3px 0;width:90px;">Posisi</td><td style="color:#64748B;width:8px;">:</td>
                                <td style="font-weight:600;color:#1E293B;">{{ $hiring->position ?? $job->title ?? '-' }}</td></tr>
                            <tr><td style="color:#64748B;padding:3px 0;">Gaji</td><td style="color:#64748B;">:</td>
                                <td style="font-weight:700;color:#059669;">Rp {{ number_format($hiring->offered_salary ?? 0) }}</td></tr>
                            <tr><td style="color:#64748B;padding:3px 0;">Tgl Offering</td><td style="color:#64748B;">:</td>
                                <td style="color:#475569;">{{ $hiring->offering_date ? \Carbon\Carbon::parse($hiring->offering_date)->format('d M Y') : '-' }}</td></tr>
                            <tr><td style="color:#64748B;padding:3px 0;">Berlaku s/d</td><td style="color:#64748B;">:</td>
                                <td style="color:#475569;">{{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->format('d M Y') : '-' }}</td></tr>
                            @if($hiring->offering_notes)
                            <tr><td style="color:#64748B;padding:3px 0;vertical-align:top;">Catatan</td><td style="color:#64748B;">:</td>
                                <td style="color:#475569;font-size:12px;">{{ $hiring->offering_notes }}</td></tr>
                            @endif
                        </table>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('hrd.staff.offering') }}"
                            style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;text-align:center;text-decoration:none;">
                            Kembali
                        </a>
                        <button type="submit" id="btn-ol-kirim"
                            style="flex:2;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#581C87,#9333EA);color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <i class="bi bi-send-fill" style="font-size:12px;"></i>
                            {{ $hiring->invitation_sent_at ? 'Kirim Ulang' : 'Kirim Offering Letter' }}
                        </button>
                    </div>
                </form>

                {{-- ── Upload File Offering Letter ── --}}
                <div style="margin-top:16px;border-top:1px solid #E2E8F0;padding-top:16px;">
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94A3B8;margin-bottom:10px;">
                        <i class="bi bi-paperclip me-1"></i>File Offering Letter
                    </div>

                    {{-- File sudah ada --}}
                    @if($hiring->offering_file)
                    <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:#F0FDF4;border:1.5px solid #86EFAC;border-radius:10px;margin-bottom:10px;">
                        <i class="bi bi-file-earmark-pdf-fill" style="color:#059669;font-size:20px;flex-shrink:0;"></i>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12.5px;font-weight:600;color:#065F46;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $hiring->offering_file_name }}</div>
                            <div style="font-size:11px;color:#059669;">File tersimpan</div>
                        </div>
                        <a href="{{ route('hrd.staff.offering.preview-file', $hiring) }}" target="_blank"
                            style="padding:5px 12px;background:#059669;color:#fff;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none;white-space:nowrap;">
                            <i class="bi bi-eye me-1"></i>Preview
                        </a>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('hrd.staff.offering.upload-file', $hiring) }}" enctype="multipart/form-data">
                        @csrf
                        <div style="border:2px dashed #E2E8F0;border-radius:10px;padding:14px;text-align:center;cursor:pointer;transition:border .2s;background:#FAFAFA;"
                            id="drop-zone"
                            ondragover="event.preventDefault();this.style.borderColor='#9333EA';this.style.background='#F5F3FF';"
                            ondragleave="this.style.borderColor='#E2E8F0';this.style.background='#FAFAFA';"
                            ondrop="handleDrop(event)">
                            <i class="bi bi-cloud-upload" style="font-size:24px;color:#94A3B8;"></i>
                            <div style="font-size:12.5px;color:#64748B;margin-top:6px;">Drag & drop file atau <label for="ol-file-input" style="color:#9333EA;font-weight:600;cursor:pointer;">pilih file</label></div>
                            <div style="font-size:11px;color:#94A3B8;margin-top:3px;">PDF, DOC, DOCX — Maks. 5MB</div>
                            <input type="file" name="offering_file" id="ol-file-input" accept=".pdf,.doc,.docx"
                                style="display:none;" onchange="showFileName(this)">
                        </div>
                        <div id="ol-file-name" style="font-size:12px;color:#059669;margin-top:6px;display:none;">
                            <i class="bi bi-check-circle me-1"></i><span></span>
                        </div>
                        <button type="submit" id="btn-upload"
                            style="width:100%;margin-top:10px;padding:9px;border-radius:10px;border:none;background:linear-gradient(135deg,#374151,#1F2937);color:#fff;font-size:12.5px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <i class="bi bi-upload" style="font-size:12px;"></i>
                            {{ $hiring->offering_file ? 'Ganti File' : 'Upload File' }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- KANAN: Preview Email --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-eye me-1" style="color:#9333EA;"></i>
                <span style="font-weight:600;font-size:13.5px;">Preview Email Offering Letter</span>
                <span style="background:#F3E8FF;color:#9333EA;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;margin-left:auto;">Preview</span>
            </div>
            <div class="card-body p-0">
                <div style="padding:10px 20px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
                    <span style="font-size:10px;color:#94A3B8;text-transform:uppercase;font-weight:700;">Subjek: </span>
                    <span style="font-size:13px;font-weight:600;color:#1E293B;">📄 Offering Letter — {{ $hiring->position ?? $job->title ?? 'Posisi' }}</span>
                </div>
                <div style="padding:20px;max-height:520px;overflow-y:auto;">
                    <div style="max-width:540px;margin:0 auto;">
                        {{-- Header --}}
                        <div style="background:linear-gradient(135deg,#581C87,#9333EA);border-radius:12px 12px 0 0;padding:28px;text-align:center;">
                            <div style="font-size:40px;margin-bottom:8px;">📄</div>
                            <div style="font-size:18px;font-weight:800;color:#fff;">Offering Letter</div>
                            <div style="font-size:12px;color:rgba(255,255,255,.75);margin-top:4px;">Penawaran Kerja Resmi — {{ strtoupper($company['name']) }}</div>
                        </div>
                        {{-- Body --}}
                        <div style="background:#fff;padding:24px;border:1px solid #E2E8F0;border-top:none;">
                            <p style="font-size:14px;margin-bottom:12px;">Yth. <strong>{{ $user->name }}</strong>,</p>
                            <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:16px;">
                                Selamat! Dengan bangga kami menyampaikan bahwa Anda telah berhasil melewati seluruh tahapan seleksi dan kami mengundang Anda untuk bergabung bersama <strong>{{ $company['name'] }}</strong>.
                            </p>

                            {{-- Detail penawaran --}}
                            <div style="background:#F5F3FF;border:1px solid #DDD6FE;border-radius:10px;padding:16px 20px;margin-bottom:16px;">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#7C3AED;margin-bottom:10px;">📋 Detail Penawaran</div>
                                <table style="width:100%;font-size:12.5px;border-collapse:collapse;">
                                    <tr style="border-bottom:1px solid #EDE9FE;">
                                        <td style="color:#7C3AED;padding:6px 0;width:120px;font-weight:600;">Posisi</td>
                                        <td style="font-weight:700;color:#1E293B;padding:6px 0;">{{ $hiring->position ?? $job->title ?? '-' }}</td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #EDE9FE;">
                                        <td style="color:#7C3AED;padding:6px 0;font-weight:600;">Gaji Pokok</td>
                                        <td style="font-weight:700;color:#059669;padding:6px 0;font-size:14px;">Rp {{ number_format($hiring->offered_salary ?? 0) }}</td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #EDE9FE;">
                                        <td style="color:#7C3AED;padding:6px 0;font-weight:600;">Tgl Offering</td>
                                        <td style="color:#374151;padding:6px 0;">{{ $hiring->offering_date ? \Carbon\Carbon::parse($hiring->offering_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#7C3AED;padding:6px 0;font-weight:600;">Berlaku Sampai</td>
                                        <td style="color:#DC2626;font-weight:600;padding:6px 0;">{{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td>
                                    </tr>
                                </table>
                            </div>

                            @if($hiring->offering_notes)
                            <div style="background:#F0FDF4;border:1px solid #86EFAC;border-radius:10px;padding:14px 16px;margin-bottom:16px;">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#166534;margin-bottom:6px;">🎁 Benefit & Fasilitas</div>
                                <p style="font-size:12.5px;color:#166534;line-height:1.7;margin:0;">{{ $hiring->offering_notes }}</p>
                            </div>
                            @endif

                            <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:12.5px;color:#92400E;">
                                ⚠️ Mohon konfirmasi penerimaan offering ini sebelum <strong>{{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->format('d M Y') : '-' }}</strong>.
                                Jika tidak ada konfirmasi, offering dianggap tidak diterima.
                            </div>

                            <p style="font-size:13px;color:#64748B;line-height:1.7;">
                                Untuk konfirmasi atau pertanyaan lebih lanjut, silakan hubungi tim HRD kami di
                                <strong>{{ $company['email'] ?? '-' }}</strong>.
                            </p>
                            <p style="font-size:13px;margin-top:14px;">Hormat kami,<br><strong>{{ $company['hrd_name'] ?? 'HRD' }}</strong><br>
                            <span style="font-size:12px;color:#64748B;">{{ $company['hrd_title'] ?? 'Human Resources Department' }}<br>{{ $company['name'] }}</span></p>
                        </div>
                        {{-- Footer --}}
                        <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-top:none;border-radius:0 0 12px 12px;padding:14px;text-align:center;font-size:11px;color:#94A3B8;">
                            © {{ date('Y') }} {{ $company['name'] }} — Dokumen ini bersifat rahasia
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('form-ol').addEventListener('submit', function() {
    const btn = document.getElementById('btn-ol-kirim');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Mengirim...';
});

function showFileName(input) {
    const nameEl = document.getElementById('ol-file-name');
    if (input.files && input.files[0]) {
        nameEl.style.display = 'block';
        nameEl.querySelector('span').textContent = input.files[0].name;
        document.getElementById('drop-zone').style.borderColor = '#9333EA';
        document.getElementById('drop-zone').style.background = '#F5F3FF';
    }
}

function handleDrop(e) {
    e.preventDefault();
    const dt   = e.dataTransfer;
    const file = dt.files[0];
    if (!file) return;
    const input = document.getElementById('ol-file-input');
    const dz    = document.getElementById('drop-zone');
    // Validasi tipe
    const allowed = ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!allowed.includes(file.type)) {
        alert('Hanya file PDF, DOC, atau DOCX yang diperbolehkan.');
        dz.style.borderColor = '#E2E8F0'; dz.style.background = '#FAFAFA';
        return;
    }
    // Set file ke input
    const dt2 = new DataTransfer();
    dt2.items.add(file);
    input.files = dt2.files;
    showFileName(input);
}
</script>
@endpush
@endsection