<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Offering Letter</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#F1F5F9; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
        .card { background:#fff; border-radius:20px; box-shadow:0 20px 60px rgba(0,0,0,.1); padding:40px; max-width:480px; width:100%; text-align:center; }
        .icon { font-size:64px; margin-bottom:20px; }
        h1 { font-size:22px; font-weight:800; color:#0F172A; margin-bottom:10px; }
        p { font-size:14px; color:#64748B; line-height:1.7; margin-bottom:20px; }
        .badge { display:inline-block; padding:6px 16px; border-radius:20px; font-size:12px; font-weight:700; margin-bottom:20px; }
        .badge-accepted { background:#D1FAE5; color:#065F46; }
        .badge-rejected { background:#FEE2E2; color:#991B1B; }
        .badge-error    { background:#FEF3C7; color:#92400E; }
        .btn { display:inline-block; padding:12px 28px; background:linear-gradient(135deg,#0F172A,#1E293B); color:#fff; text-decoration:none; border-radius:10px; font-size:13px; font-weight:700; margin-top:8px; }
        .divider { border:none; border-top:1px solid #F1F5F9; margin:24px 0; }
        .brand { font-size:12px; color:#94A3B8; margin-top:20px; }
    </style>
</head>
<body>
<div class="card">
    @if(!$success)
        <div class="icon">⚠️</div>
        <h1>Link Tidak Valid</h1>
        <span class="badge badge-error">Error</span>
        <p>{{ $message }}</p>
        <p style="font-size:12px;">Jika Anda membutuhkan bantuan, silakan hubungi tim HRD.</p>

    @elseif($already)
        <div class="icon">{{ $status === 'accepted' ? '✅' : '❌' }}</div>
        <h1>Sudah Dikonfirmasi</h1>
        <span class="badge {{ $status === 'accepted' ? 'badge-accepted' : 'badge-rejected' }}">
            {{ $status === 'accepted' ? 'Diterima' : 'Ditolak' }}
        </span>
        <p>{{ $message }}</p>

    @elseif($status === 'accepted')
        <div class="icon">🎉</div>
        <h1>Selamat, {{ $name }}!</h1>
        <span class="badge badge-accepted">✅ Offering Diterima</span>
        <p>{{ $message }}</p>
        <hr class="divider">
        <p style="font-size:13px;color:#374151;">Tim HRD akan segera menghubungi Anda untuk proses selanjutnya yaitu <strong>penandatanganan kontrak kerja</strong>.</p>

    @else
        <div class="icon">🙏</div>
        <h1>Offering Ditolak</h1>
        <span class="badge badge-rejected">❌ Offering Ditolak</span>
        <p>{{ $message }}</p>
        <hr class="divider">
        <p style="font-size:13px;color:#374151;">Kami menghargai waktu dan kesempatan yang telah Anda berikan. Semoga sukses dalam perjalanan karir Anda.</p>
    @endif

    <div class="brand">RecruitSys — Sistem Rekrutmen Digital</div>
</div>
</body>
</html>
