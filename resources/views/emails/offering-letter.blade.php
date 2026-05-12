<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Offering Letter</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Arial,sans-serif;background:#F1F5F9;color:#0F172A}
.wrap{max-width:560px;margin:40px auto}
.head{background:linear-gradient(135deg,#581C87,#9333EA);border-radius:16px 16px 0 0;padding:36px 28px;text-align:center}
.body{background:#fff;padding:32px 28px}
.foot{background:#F8FAFC;border-top:1px solid #E2E8F0;border-radius:0 0 16px 16px;padding:18px 28px;text-align:center;font-size:11.5px;color:#94A3B8;line-height:1.6}
.cta{display:inline-block;padding:14px 32px;background:linear-gradient(135deg,#581C87,#9333EA);color:#fff;text-decoration:none;border-radius:10px;font-size:14px;font-weight:700}
.warn{background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:12px 14px;margin-top:18px;font-size:12.5px;color:#92400E;line-height:1.6}
</style>
</head>
<body>
<div class="wrap">
    <div class="head">
        <div style="font-size:44px;margin-bottom:10px">📄</div>
        <h1 style="color:#fff;font-size:21px;font-weight:800">Offering Letter Anda Siap</h1>
        <p style="color:rgba(255,255,255,.78);font-size:13px;margin-top:6px">
            {{ strtoupper($hiring->application->job->company->name ?? 'Perusahaan') }}
        </p>
    </div>
    <div class="body">
        <p style="font-size:15px;margin-bottom:14px">Yth. <strong>{{ $hiring->application->user->name ?? 'Kandidat' }}</strong>,</p>

        <p style="font-size:14px;color:#475569;line-height:1.7;margin-bottom:18px">
            Selamat! Anda telah berhasil melewati seluruh tahapan seleksi untuk posisi
            <strong>{{ $hiring->position ?? $hiring->application->job->title ?? '-' }}</strong>
            di <strong>{{ $hiring->application->job->company->name ?? 'Perusahaan' }}</strong>.
        </p>

        <p style="font-size:14px;color:#475569;line-height:1.7;margin-bottom:22px">
            Detail penawaran (gaji, masa berlaku, tanggal mulai) serta tombol <strong>Terima</strong> /
            <strong>Tolak</strong> tersedia di portal kandidat Anda. Silakan login untuk melihat
            offering letter lengkap & memberi konfirmasi.
        </p>

        <div style="text-align:center;margin:22px 0;">
            <a href="{{ url('/applicant/applications/'.$hiring->application_id) }}" class="cta">
                🔓 Buka Portal & Lihat Offering
            </a>
        </div>

        <div class="warn">
            ⚠️ Mohon konfirmasi sebelum
            <strong>{{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMMM Y') : '-' }}</strong>.
            Jika tidak ada konfirmasi sampai tanggal tersebut, offering dianggap tidak diterima.
        </div>

        <p style="font-size:12.5px;color:#64748B;margin-top:20px;line-height:1.7">
            Untuk pertanyaan lebih lanjut, hubungi tim HRD kami. Kami menantikan kehadiran Anda. 🙏
        </p>
        <p style="font-size:13.5px;margin-top:18px">
            Hormat kami,<br>
            <strong>{{ $hiring->application->job->company->name ?? 'HRD' }}</strong>
        </p>
    </div>
    <div class="foot">
        © {{ date('Y') }} {{ $hiring->application->job->company->name ?? 'Perusahaan' }} — Email otomatis, jangan dibalas.
    </div>
</div>
</body>
</html>
