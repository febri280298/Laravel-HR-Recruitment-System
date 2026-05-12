<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pemberitahuan Lolos {{ $stageLabel }}</title>
</head>
<body style="margin:0;padding:0;font-family:'Segoe UI',Arial,sans-serif;background:#F1F5F9;color:#1E293B;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#F1F5F9;padding:32px 16px;">
        <tr><td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.06);">

                {{-- Header --}}
                <tr><td style="background:linear-gradient(135deg,#1E40AF,#2563EB,#0891B2);padding:32px 28px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.7);margin-bottom:6px;">{{ $application->job->company->name ?? 'Tim Rekrutmen' }}</div>
                    <h1 style="font-size:22px;font-weight:800;color:#fff;margin:0;letter-spacing:.3px;">🎉 Selamat — Anda Lolos {{ $stageLabel }}!</h1>
                </td></tr>

                {{-- Body --}}
                <tr><td style="padding:28px;">
                    <p style="font-size:14.5px;margin:0 0 14px;">Yth. <strong>{{ $application->user->name }}</strong>,</p>

                    <div style="background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:10px;padding:14px 16px;margin-bottom:18px;">
                        <div style="font-size:11.5px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#065F46;margin-bottom:4px;">Status Lamaran</div>
                        <div style="font-size:15px;font-weight:700;color:#047857;">✅ Lulus tahap "{{ $stageLabel }}"</div>
                    </div>

                    <div style="font-size:14px;line-height:1.7;color:#374151;white-space:pre-line;">{{ $bodyMessage }}</div>

                    <table width="100%" cellpadding="0" cellspacing="0" style="margin:22px 0 6px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;">
                        <tr><td style="padding:14px 18px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#94A3B8;margin-bottom:8px;">Detail Lamaran</div>
                            <table width="100%" cellpadding="3" cellspacing="0" style="font-size:13px;">
                                <tr><td style="color:#64748B;width:140px;">Posisi</td><td style="font-weight:600;">{{ $application->job->title ?? '-' }}</td></tr>
                                <tr><td style="color:#64748B;">Perusahaan</td><td style="font-weight:600;">{{ $application->job->company->name ?? '-' }}</td></tr>
                                <tr><td style="color:#64748B;">Departemen</td><td>{{ $application->job->department->name ?? '-' }}</td></tr>
                                <tr><td style="color:#64748B;">Tahap Berikutnya</td><td style="font-weight:700;color:#2563EB;">{{ $nextStage }}</td></tr>
                            </table>
                        </td></tr>
                    </table>

                    <p style="font-size:13.5px;color:#64748B;line-height:1.65;margin:18px 0 0;">
                        Tim HRD akan menghubungi Anda untuk informasi lebih lanjut terkait <strong>{{ $nextStage }}</strong>.
                        Apabila ada pertanyaan, silakan balas email ini.
                    </p>

                    <p style="font-size:14px;margin:22px 0 0;">Hormat kami,<br><strong>Tim Rekrutmen {{ $application->job->company->name ?? 'Perusahaan' }}</strong></p>
                </td></tr>

                {{-- Footer --}}
                <tr><td style="background:#F8FAFC;padding:14px 28px;text-align:center;border-top:1px solid #E2E8F0;">
                    <p style="font-size:11.5px;color:#94A3B8;margin:0;">Email ini dikirim otomatis oleh sistem RecruitSys. Mohon tidak membalas ke alamat ini.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
