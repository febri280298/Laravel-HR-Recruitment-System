<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>TTD Kontrak Kerja</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Arial,sans-serif;background:#F1F5F9;color:#0F172A}
.wrap{max-width:600px;margin:40px auto}
.head{background:linear-gradient(135deg,#7F1D1D,#DC2626);border-radius:16px 16px 0 0;padding:40px 32px;text-align:center}
.body{background:#fff;padding:32px}
.foot{background:#F8FAFC;border-top:1px solid #E2E8F0;border-radius:0 0 16px 16px;padding:20px 32px;text-align:center;font-size:12px;color:#94A3B8}
.box{background:#FFF5F5;border:1px solid #FECACA;border-radius:12px;padding:20px 24px;margin:20px 0}
.row{display:table;width:100%;border-bottom:1px solid #FEE2E2}
.row:last-child{border-bottom:none}
.lbl{display:table-cell;padding:7px 0;font-size:12px;font-weight:700;color:#DC2626;width:130px}
.val{display:table-cell;padding:7px 0;font-size:13px;font-weight:600;color:#1E293B}
.btn{display:inline-block;padding:14px 32px;background:linear-gradient(135deg,#7F1D1D,#DC2626);color:#fff;text-decoration:none;border-radius:10px;font-size:15px;font-weight:800}
</style>
</head>
<body>
<div class="wrap">
    <div class="head">
        <div style="font-size:48px;margin-bottom:12px">✍️</div>
        <h1 style="color:#fff;font-size:22px;font-weight:800">Tanda Tangan Kontrak Kerja</h1>
        <p style="color:rgba(255,255,255,.75);font-size:14px;margin-top:6px">{{ strtoupper($hiring->application->job->company->name ?? 'Perusahaan') }}</p>
    </div>
    <div class="body">
        <p style="font-size:15px;margin-bottom:16px">Yth. <strong>{{ $hiring->application->user->name ?? 'Kandidat' }}</strong>,</p>
        <p style="font-size:14px;color:#475569;line-height:1.7;margin-bottom:20px">
            Selamat! Anda telah diterima dan kontrak kerja Anda sudah siap untuk ditandatangani.
            Silakan klik tombol di bawah untuk melakukan tanda tangan secara online.
        </p>
        <div class="box">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#DC2626;margin-bottom:12px;">📋 Detail Kontrak</div>
            <div class="row"><div class="lbl">Posisi</div><div class="val">{{ $hiring->position ?? $hiring->application->job->title ?? '-' }}</div></div>
            <div class="row"><div class="lbl">Tipe Kontrak</div><div class="val">{{ $hiring->contract_type ?? '-' }}</div></div>
            <div class="row"><div class="lbl">Mulai Kerja</div><div class="val">{{ $hiring->start_date ? \Carbon\Carbon::parse($hiring->start_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</div></div>
            <div class="row"><div class="lbl">Gaji</div><div class="val" style="color:#059669;">Rp {{ number_format($hiring->offered_salary ?? 0) }}</div></div>
            @if($hiring->notes)
            <div class="row"><div class="lbl">Catatan</div><div class="val">{{ $hiring->notes }}</div></div>
            @endif
        </div>
        <div style="text-align:center;margin:24px 0;">
            <a href="{{ url('/contract/'.$hiring->id.'/sign?token='.$hiring->sign_token) }}" class="btn">
                ✍️ Tanda Tangani Kontrak Sekarang
            </a>
        </div>
        <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:14px;font-size:13px;color:#92400E;">
            ⚠️ Link tanda tangan bersifat unik dan rahasia. Jangan bagikan kepada siapapun.
        </div>
        <p style="font-size:13px;color:#64748B;margin-top:20px;line-height:1.7">
            Jika ada pertanyaan, silakan hubungi tim HRD kami. Selamat bergabung! 🎉
        </p>
        <p style="font-size:14px;margin-top:16px">Hormat kami,<br>
            <strong>{{ $hiring->application->job->company->name ?? 'HRD' }}</strong><br>
            <span style="font-size:12px;color:#64748B;">Human Resources Department</span>
        </p>
    </div>
    <div class="foot">© {{ date('Y') }} {{ $hiring->application->job->company->name ?? 'Perusahaan' }} — Email ini bersifat rahasia</div>
</div>
</body>
</html>
