<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrak Ditandatangani</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#F1F5F9;min-height:100vh;padding:20px}
        .wrap{max-width:560px;margin:0 auto;}
        .card{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,.08);padding:32px;text-align:center;margin-bottom:14px}
        .icon{font-size:56px;margin-bottom:16px}
        h1{font-size:22px;font-weight:800;color:#0F172A;margin-bottom:10px}
        p{font-size:13.5px;color:#64748B;line-height:1.7;margin-bottom:10px}
        .badge{display:inline-block;padding:6px 16px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:14px}
        .badge-hired{background:#D1FAE5;color:#065F46}
        .badge-already{background:#DBEAFE;color:#1D4ED8}
        .divider{border:none;border-top:1px solid #F1F5F9;margin:18px 0}
        .brand{font-size:11.5px;color:#94A3B8;margin-top:16px}

        .sig-box{margin:16px 0;padding:14px;border:1.5px dashed #CBD5E1;border-radius:12px;background:#FAFAFA;}
        .sig-box img{max-width:100%;max-height:140px;object-fit:contain;}
        .sig-cap{font-size:10.5px;color:#94A3B8;margin-top:6px;text-transform:uppercase;letter-spacing:.6px;font-weight:700;}

        .audit-card{padding:18px 22px;text-align:left;}
        .audit-title{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#64748B;margin-bottom:10px;display:flex;align-items:center;gap:6px;}
        .audit-row{display:flex;padding:7px 0;border-bottom:1px solid #F1F5F9;font-size:12.5px;}
        .audit-row:last-child{border-bottom:none}
        .audit-lbl{color:#64748B;font-weight:600;min-width:120px;flex-shrink:0;}
        .audit-val{color:#1E293B;font-weight:600;flex:1;word-break:break-all}
        .audit-hash{font-family:'Courier New',monospace;font-size:10.5px;color:#475569;}

        .method-badge{display:inline-block;padding:2px 8px;border-radius:6px;font-size:10.5px;font-weight:700;text-transform:uppercase;}
        .m-draw{background:#DBEAFE;color:#1D4ED8}
        .m-type{background:#FEF3C7;color:#92400E}
        .m-upload{background:#D1FAE5;color:#065F46}
    </style>
</head>
<body>
<div class="wrap">

<div class="card">
    @if($already)
        <div class="icon">✅</div>
        <h1>Sudah Ditandatangani</h1>
        <span class="badge badge-already">Kontrak Aktif</span>
        <p>Kontrak ini sudah pernah ditandatangani pada
            <strong>{{ $hiring->signed_at ? \Carbon\Carbon::parse($hiring->signed_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') : '-' }}</strong>.
        </p>
    @else
        <div class="icon">🎉</div>
        <h1>Selamat Bergabung!</h1>
        <span class="badge badge-hired">✅ Resmi Hired</span>
        <p>Kontrak Anda telah berhasil ditandatangani secara digital.
            Anda kini resmi menjadi bagian dari
            <strong>{{ $hiring->application->job->company->name ?? 'Perusahaan' }}</strong>.</p>
        <hr class="divider">
        <p style="font-size:13px;color:#374151;">
            Tim HRD akan menghubungi Anda sebelum tanggal mulai kerja
            <strong>{{ $hiring->start_date ? \Carbon\Carbon::parse($hiring->start_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</strong>.
        </p>
    @endif

    @if($hiring->candidate_signature)
        <div class="sig-box">
            <img src="{{ $hiring->candidate_signature }}" alt="Tanda tangan">
            <div class="sig-cap">— {{ $hiring->signed_full_name ?: ($hiring->application->user->name ?? '') }} —</div>
        </div>
    @endif

    <div class="brand">RecruitSys — Sistem Rekrutmen Digital</div>
</div>

{{-- Audit Trail --}}
@if($hiring->signed_at)
<div class="card audit-card">
    <div class="audit-title">
        <i class="bi bi-shield-lock-fill" style="color:#2563EB;"></i> Audit Trail Tanda Tangan
    </div>
    <div class="audit-row">
        <div class="audit-lbl">Penandatangan</div>
        <div class="audit-val">{{ $hiring->signed_full_name ?: ($hiring->application->user->name ?? '-') }}</div>
    </div>
    <div class="audit-row">
        <div class="audit-lbl">Waktu</div>
        <div class="audit-val">{{ \Carbon\Carbon::parse($hiring->signed_at)->locale('id')->isoFormat('D MMMM Y, HH:mm:ss') }} WIB</div>
    </div>
    @if($hiring->signature_method)
    <div class="audit-row">
        <div class="audit-lbl">Metode</div>
        <div class="audit-val">
            <span class="method-badge m-{{ $hiring->signature_method }}">
                @switch($hiring->signature_method)
                    @case('draw')   ✍️ Gambar  @break
                    @case('type')   ⌨️ Ketik   @break
                    @case('upload') ☁️ Upload  @break
                @endswitch
            </span>
        </div>
    </div>
    @endif
    @if($hiring->signed_ip)
    <div class="audit-row">
        <div class="audit-lbl">IP Address</div>
        <div class="audit-val" style="font-family:'Courier New',monospace;font-size:11.5px;">{{ $hiring->signed_ip }}</div>
    </div>
    @endif
    @if($hiring->signature_hash)
    <div class="audit-row">
        <div class="audit-lbl">Hash SHA-256</div>
        <div class="audit-val audit-hash">{{ $hiring->signature_hash }}</div>
    </div>
    @endif
    <div style="font-size:11px;color:#94A3B8;margin-top:12px;line-height:1.6;">
        <i class="bi bi-info-circle"></i> Tanda tangan digital ini sah secara hukum berdasarkan UU ITE No. 11 Tahun 2008
        beserta perubahannya. Hash SHA-256 dapat digunakan untuk verifikasi keaslian dokumen.
    </div>
</div>
@endif

</div>
</body>
</html>
