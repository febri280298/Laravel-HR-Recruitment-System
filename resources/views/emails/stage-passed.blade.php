@php
    // Branding & data perusahaan
    $brand        = $brandText ?? config('app.name', 'Bonecom Career');
    $brandLogoUrl = ($brandLogo ?? null) ? rtrim(config('app.url'), '/') . '/storage/' . $brandLogo : null;
    $company      = $application->job->company ?? null;
    $companyName  = $company->name ?? $brand;
    $companyLogoUrl = ($company && $company->logo) ? rtrim(config('app.url'), '/') . '/storage/' . $company->logo : null;
    // Prioritas logo di header email: logo perusahaan → logo branding → text fallback
    $headerLogoUrl = $companyLogoUrl ?: $brandLogoUrl;

    // Auto-linkify bodyMessage:
    // - URL http(s)://... → wrap <a> (untuk link meeting Zoom/Teams/Meet/psikotest)
    // - Line "📍 Lokasi : <alamat>" → wrap alamat dengan link Google Maps search
    // - Escape HTML dulu supaya aman dari injection
    $bodyHtml = e($bodyMessage);
    // Linkify URL → <a href> (process dulu sebelum location agar URL di lokasi tidak double-wrap)
    $bodyHtml = preg_replace_callback(
        '/(https?:\/\/[^\s<>"]+)/i',
        fn($m) => '<a href="'.$m[1].'" target="_blank" style="color:#2563EB;text-decoration:underline;font-weight:600;word-break:break-all;">'.$m[1].'</a>',
        $bodyHtml
    );
    // Linkify location line: "📍 Lokasi : <alamat>" → clickable Google Maps
    // Skip kalau value sudah berisi URL (online meeting) — already linked above
    $bodyHtml = preg_replace_callback(
        '/(📍\s*Lokasi\s*[:：]\s*)([^\n<]+)/u',
        function($m) {
            $loc = trim($m[2]);
            // Skip kalau sudah ke-linkify (mengandung <a href)
            if (str_contains($loc, '<a ')) return $m[0];
            $q = urlencode($loc);
            $mapsUrl = "https://www.google.com/maps/search/?api=1&query={$q}";
            return $m[1].'<a href="'.$mapsUrl.'" target="_blank" style="color:#2563EB;text-decoration:underline;font-weight:600;">'.$loc.' 🗺️</a>';
        },
        $bodyHtml
    );
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pemberitahuan Lolos {{ $stageLabel }}</title>
</head>
<body style="margin:0;padding:0;font-family:'Segoe UI',Arial,sans-serif;background:#F1F5F9;color:#1E293B;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#F1F5F9;padding:32px 16px;">
        <tr><td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">

                {{-- ═══ HEADER PUTIH dengan LOGO ═══ --}}
                <tr><td style="background:#ffffff;padding:28px 28px 22px;text-align:center;border-bottom:1px solid #F1F5F9;">
                    @if($headerLogoUrl)
                        <img src="{{ $headerLogoUrl }}" alt="{{ $companyName }}" style="max-height:60px;max-width:200px;display:block;margin:0 auto 12px;object-fit:contain;">
                    @else
                        <div style="display:inline-block;width:60px;height:60px;border-radius:12px;background:linear-gradient(135deg,#1E40AF,#2563EB);color:#fff;font-size:24px;font-weight:800;line-height:60px;margin-bottom:12px;">{{ strtoupper(substr($companyName, 0, 2)) }}</div>
                    @endif
                    <div style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#94A3B8;">{{ $companyName }}</div>
                </td></tr>

                {{-- ═══ BANNER LULUS ═══ --}}
                <tr><td style="background:linear-gradient(135deg,#059669,#10B981);padding:24px 28px;text-align:center;">
                    <div style="font-size:34px;line-height:1;margin-bottom:6px;">🎉</div>
                    <h1 style="font-size:22px;font-weight:800;color:#fff;margin:0;letter-spacing:.3px;">Selamat — Anda Lolos {{ $stageLabel }}!</h1>
                </td></tr>

                {{-- ═══ BODY ═══ --}}
                <tr><td style="padding:28px;">
                    <p style="font-size:14.5px;margin:0 0 14px;">Yth. <strong>{{ $application->user->name }}</strong>,</p>

                    <div style="background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:10px;padding:14px 16px;margin-bottom:18px;">
                        <div style="font-size:11.5px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#065F46;margin-bottom:4px;">Status Lamaran</div>
                        <div style="font-size:15px;font-weight:700;color:#047857;">✅ Lulus tahap "{{ $stageLabel }}"</div>
                    </div>

                    <div style="font-size:14px;line-height:1.7;color:#374151;white-space:pre-line;">{!! $bodyHtml !!}</div>

                    <table width="100%" cellpadding="0" cellspacing="0" style="margin:22px 0 6px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;">
                        <tr><td style="padding:14px 18px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#94A3B8;margin-bottom:8px;">Detail Lamaran</div>
                            <table width="100%" cellpadding="3" cellspacing="0" style="font-size:13px;">
                                <tr><td style="color:#64748B;width:140px;">Posisi</td><td style="font-weight:600;">{{ $application->job->title ?? '-' }}</td></tr>
                                <tr><td style="color:#64748B;">Perusahaan</td><td style="font-weight:600;">{{ $companyName }}</td></tr>
                                <tr><td style="color:#64748B;">Departemen</td><td>{{ $application->job->department->name ?? '-' }}</td></tr>
                                <tr><td style="color:#64748B;">Tahap Berikutnya</td><td style="font-weight:700;color:#2563EB;">{{ $nextStage }}</td></tr>
                            </table>
                        </td></tr>
                    </table>

                    {{-- ═══ INFO NEXT STAGE ═══ --}}
                    <div style="margin-top:18px;padding:14px 16px;background:#EFF6FF;border:1.5px solid #BFDBFE;border-radius:10px;">
                        <div style="font-size:13.5px;font-weight:700;color:#1E40AF;margin-bottom:4px;">📞 Informasi Selanjutnya</div>
                        <p style="font-size:13px;color:#1E3A8A;line-height:1.65;margin:0;">
                            Tim HRD akan menghubungi Anda melalui <strong>WhatsApp atau telepon</strong> untuk informasi lebih lanjut terkait <strong>{{ $nextStage }}</strong>. Pastikan nomor kontak Anda aktif dan dapat dihubungi.
                        </p>
                    </div>

                    <p style="font-size:14px;margin:22px 0 0;">Hormat kami,<br><strong>Tim Rekrutmen {{ $companyName }}</strong></p>
                </td></tr>

                {{-- ═══ FOOTER — NO REPLY ═══ --}}
                <tr><td style="background:#FEF2F2;padding:14px 28px;text-align:center;border-top:1px solid #FECACA;">
                    <p style="font-size:11.5px;color:#991B1B;margin:0;font-weight:600;">
                        ⚠️ Email ini dikirim otomatis — <strong>mohon TIDAK membalas ke alamat ini</strong>.
                    </p>
                    <p style="font-size:11px;color:#B91C1C;margin:4px 0 0;">
                        Pertanyaan? Hubungi tim HRD melalui kontak resmi {{ $companyName }}.
                    </p>
                </td></tr>

                {{-- Brand footer --}}
                <tr><td style="background:#F8FAFC;padding:10px 28px;text-align:center;border-top:1px solid #E2E8F0;">
                    <p style="font-size:10.5px;color:#94A3B8;margin:0;letter-spacing:.5px;">
                        © {{ date('Y') }} {{ $brand }} · Powered by {{ $brand }}
                    </p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
