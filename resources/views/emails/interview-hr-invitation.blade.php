<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Undangan Interview HR</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',Arial,sans-serif;background:#F0F4F8;color:#1E293B;}
.wrap{max-width:580px;margin:32px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1);}
.header{background:linear-gradient(135deg,#4C1D95,#7C3AED);padding:32px 36px;text-align:center;}
.header-icon{font-size:48px;margin-bottom:12px;}
.header h1{color:#fff;font-size:22px;font-weight:800;margin-bottom:4px;}
.header p{color:rgba(255,255,255,.75);font-size:13px;}
.body{padding:32px 36px;}
.greeting{font-size:16px;font-weight:600;color:#1E293B;margin-bottom:16px;}
.info-card{background:#F5F3FF;border:1.5px solid #DDD6FE;border-radius:12px;padding:20px 24px;margin:20px 0;}
.info-row{display:flex;align-items:flex-start;gap:12px;padding:8px 0;border-bottom:1px solid #EDE9FE;}
.info-row:last-child{border:none;padding-bottom:0;}
.info-icon{font-size:18px;flex-shrink:0;margin-top:1px;}
.info-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#7C3AED;margin-bottom:2px;}
.info-value{font-size:14px;font-weight:600;color:#1E293B;}
.online-btn{display:inline-block;margin-top:8px;padding:8px 18px;background:linear-gradient(135deg,#4C1D95,#7C3AED);color:#fff;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;}
.note-box{background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:14px 18px;font-size:13px;color:#92400E;margin:16px 0;line-height:1.65;}
.note-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#D97706;margin-bottom:6px;}
.tip-box{background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:14px 18px;font-size:13px;color:#92400E;margin:16px 0;line-height:1.7;}
.footer{background:#F8FAFC;border-top:1px solid #E2E8F0;padding:20px 36px;text-align:center;font-size:12px;color:#94A3B8;}
.company{font-weight:700;color:#7C3AED;}
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        @if($logoUrl)
        <div style="margin-bottom:16px;">
            <img src="{{ $logoUrl }}" alt="Logo Perusahaan"
                 style="max-height:56px;max-width:180px;object-fit:contain;filter:brightness(0) invert(1);opacity:.9;">
        </div>
        @else
        <div class="header-icon">🎙️</div>
        @endif
        <h1>Undangan Interview HR</h1>
        <p>Selamat! Anda berhasil lolos ke tahap Interview HR</p>
    </div>
    <div class="body">
        <div class="greeting">Yth. {{ $recipientName ?? $interview->application->user->name }},</div>
        <p style="font-size:14px;color:#475569;line-height:1.7;margin-bottom:16px;">
            Kami dengan senang hati mengundang Anda untuk mengikuti sesi <strong>Interview HR</strong>
            dalam proses rekrutmen <strong>{{ $interview->application->job->title ?? '-' }}</strong>
            di <strong>{{ $interview->application->job->company->name ?? 'Perusahaan Kami' }}</strong>.
        </p>

        <div class="info-card">
            <div class="info-row">
                <div class="info-icon">💼</div>
                <div>
                    <div class="info-label">Posisi</div>
                    <div class="info-value">{{ $interview->application->job->title ?? '-' }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon">📅</div>
                <div>
                    <div class="info-label">Tanggal & Waktu</div>
                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($interview->scheduled_at)->locale('id')->isoFormat('dddd, D MMMM Y · HH:mm') }} WIB
                    </div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon">📍</div>
                <div>
                    <div class="info-label">Lokasi</div>
                    @php
                        $loc = $interview->location ?? '-';
                        $isOnline = (bool)preg_match('/https?:\/\//i', $loc);
                        $isTeams  = str_contains(strtolower($loc), 'teams');
                        $isZoom   = str_contains(strtolower($loc), 'zoom');
                    @endphp
                    @if($isOnline)
                        <div class="info-value">{{ $isTeams ? 'Microsoft Teams' : ($isZoom ? 'Zoom Meeting' : 'Online Meeting') }}</div>
                        <a href="{{ $loc }}" class="online-btn">
                            {{ $isTeams ? '🔵 Buka MS Teams' : ($isZoom ? '🟣 Buka Zoom' : '🔗 Buka Link') }}
                        </a>
                    @else
                        <div class="info-value">{{ $loc }}</div>
                    @endif
                </div>
            </div>
        </div>

        @if($customNotes)
        <div class="note-box">
            <div class="note-label">📝 Catatan dari HRD</div>
            <div style="white-space:pre-wrap;">{{ $customNotes }}</div>
        </div>
        @endif

        <div class="tip-box">
            <strong>📌 Persiapan Interview:</strong><br>
            Pastikan Anda hadir tepat waktu. Siapkan dokumen identitas dan portofolio yang relevan.
            Jika ada kendala, segera hubungi tim HRD kami.
        </div>

        <p style="font-size:13.5px;color:#475569;line-height:1.7;">
            Kami berharap dapat bertemu dengan Anda. Semoga sukses! 🍀
        </p>
    </div>
    <div class="footer">
        <div>Email ini dikirim otomatis oleh sistem rekrutmen</div>
        <div class="company" style="margin-top:4px;">{{ config('app.name','Bonecom Career') }}</div>
    </div>
</div>
</body>
</html>