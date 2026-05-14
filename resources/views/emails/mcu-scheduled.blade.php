<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Medical Check Up</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#F1F5F9;color:#0F172A}
        .wrap{max-width:600px;margin:40px auto}
        .head{background:linear-gradient(135deg,#0F766E,#0891B2);border-radius:16px 16px 0 0;padding:40px 32px;text-align:center}
        .body{background:#fff;padding:32px}
        .foot{background:#F8FAFC;border-top:1px solid #E2E8F0;border-radius:0 0 16px 16px;padding:20px 32px;text-align:center;font-size:12px;color:#94A3B8}
        .box{background:#F0FDFA;border:1px solid #99F6E4;border-radius:12px;padding:20px 24px;margin:20px 0}
        .row{display:flex;align-items:flex-start;gap:12px;margin-bottom:14px}
        .row:last-child{margin-bottom:0}
        .icon{width:36px;height:36px;border-radius:8px;background:#CCFBF1;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
        .lbl{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#64748B;margin-bottom:2px}
        .val{font-size:14px;font-weight:600;color:#0F172A}
        .warn{background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:16px;margin-top:20px;font-size:13px;color:#92400E;line-height:1.7}
    </style>
</head>
<body>
<div class="wrap">
    <div class="head">
        <div style="font-size:48px;margin-bottom:12px">🏥</div>
        <h1 style="color:#fff;font-size:22px;font-weight:800">Jadwal Medical Check Up</h1>
        <p style="color:rgba(255,255,255,.75);font-size:14px;margin-top:6px">Tahap selanjutnya dalam proses rekrutmen Anda</p>
    </div>
    <div class="body">
        <p style="font-size:15px;margin-bottom:16px">Yth. <strong>{{ $mcu->application->user->name ?? 'Kandidat' }}</strong>,</p>
        <p style="font-size:14px;color:#475569;line-height:1.7;margin-bottom:20px">
            Selamat! Anda telah lulus tahap interview dan diwajibkan mengikuti <strong>Medical Check Up (MCU)</strong> sebagai bagian dari proses seleksi posisi <strong>{{ $mcu->application->job->title ?? '-' }}</strong>.
        </p>
        <div class="box">
            <div class="row">
                <div class="icon">📅</div>
                <div>
                    <div class="lbl">Tanggal MCU</div>
                    <div class="val">{{ \Carbon\Carbon::parse($mcu->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
                </div>
            </div>
            <div class="row">
                <div class="icon">🏥</div>
                <div>
                    <div class="lbl">Klinik / Rumah Sakit</div>
                    <div class="val">{{ $mcu->clinic_name ?? 'Akan dikonfirmasi' }}</div>
                </div>
            </div>
            @if($mcu->clinic_address)
            <div class="row">
                <div class="icon">📍</div>
                <div>
                    <div class="lbl">Alamat</div>
                    <div class="val">{{ $mcu->clinic_address }}</div>
                </div>
            </div>
            @endif
            @if($mcu->clinic_phone)
            <div class="row">
                <div class="icon">📞</div>
                <div>
                    <div class="lbl">No. Telpon Klinik</div>
                    <div class="val">{{ $mcu->clinic_phone }}</div>
                </div>
            </div>
            @endif
        </div>
        @if($mcu->candidate_notes)
        <div class="warn">
            <strong>📝 Catatan dari HRD:</strong><br>{{ $mcu->candidate_notes }}
        </div>
        @endif
        <div style="background:#F0FDF4;border:1px solid #86EFAC;border-radius:10px;padding:16px;margin-top:20px">
            <div style="font-size:13px;font-weight:700;color:#166534;margin-bottom:8px">✅ Yang Perlu Disiapkan:</div>
            <ul style="font-size:13px;color:#166534;padding-left:20px;line-height:1.9">
                <li>Kartu identitas (KTP)</li>
                <li>Hadir puasa minimal 8 jam sebelumnya (untuk cek darah)</li>
                <li>Pakaian yang nyaman dan mudah dilepas</li>
                <li>Datang tepat waktu sesuai jadwal</li>
            </ul>
        </div>
        <p style="font-size:13px;color:#64748B;margin-top:20px;line-height:1.7">
            Jika ada pertanyaan, silakan hubungi tim HRD kami. Semoga lancar! 🙏
        </p>
        <p style="font-size:14px;margin-top:20px">Salam hormat,<br><strong>Tim HRD {{ $brandText ?? config('app.name','Bonecom Career') }}</strong></p>
    </div>
    <div class="foot">
        <p>© {{ date('Y') }} {{ $brandText ?? config('app.name','Bonecom Career') }} — Sistem Rekrutmen Digital</p>
    </div>
</div>
</body>
</html>
