<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:11.5px;color:#000;background:#fff;line-height:1.5;}
.kop-wrap{width:100%;border-bottom:3px double #000;padding-bottom:8px;margin-bottom:16px;display:table;}
.kop-logo{display:table-cell;vertical-align:middle;width:110px;}
.kop-logo img{max-width:105px;max-height:55px;}
.kop-text{display:table-cell;vertical-align:middle;text-align:center;padding:0 10px;}
.kop-text .nama-pt{font-size:16px;font-weight:900;text-transform:uppercase;letter-spacing:1.5px;color:#000;line-height:1.2;}
.kop-text .alamat{font-size:10px;color:#333;margin-top:3px;}
.hal-line{font-size:13px;font-weight:bold;text-decoration:underline;margin:14px 0;}
p.isi{font-size:11.5px;line-height:1.7;text-align:justify;margin-bottom:10px;}
.tabel-data{width:100%;border-collapse:collapse;margin:12px 0;}
.tabel-data td{padding:6px 12px;font-size:11.5px;border:1px solid #D1FAE5;}
.tabel-data tr:nth-child(odd) td{background:#F0FDFA;}
.tabel-data td:first-child{font-weight:700;width:160px;color:#065F46;}
.tabel-data td:nth-child(2){width:12px;}
.benefit-box{background:#F5F3FF;border:1.5px solid #C4B5FD;border-radius:8px;padding:12px 16px;margin:12px 0;font-size:11px;line-height:1.8;}
.ttd-wrap{display:table;width:100%;margin-top:20px;}
.ttd-kanan{display:table-cell;text-align:right;vertical-align:top;width:220px;}
.ttd-kiri{display:table-cell;vertical-align:top;}
.ttd-img{height:50px;margin:4px 0;}
.ttd-nama{font-size:12px;font-weight:bold;text-decoration:underline;margin-top:4px;}
.ttd-jabatan{font-size:11px;}
.sign-box{margin-top:60px;border-top:1px solid #333;width:160px;padding-top:4px;}
</style></head><body>

{{-- KOP --}}
<div class="kop-wrap">
    <div class="kop-logo">
    @php
        $logoPath=null;
        if(!empty($company['logo'])){$logoPath=public_path('storage/'.$company['logo']);}
        if(!$logoPath||!file_exists($logoPath)){$m=['BTC'=>'logo-btc-draft.png','BTP'=>'logo-btp-draft.png'];if(isset($m[$company['code']]))$logoPath=public_path('img/'.$m[$company['code']]);}
        $logoB64=null;if($logoPath&&file_exists($logoPath)){$ext=strtolower(pathinfo($logoPath,PATHINFO_EXTENSION));$mime=$ext==='png'?'image/png':'image/jpeg';$logoB64='data:'.$mime.';base64,'.base64_encode(file_get_contents($logoPath));}
    @endphp
    @if($logoB64)<img src="{{ $logoB64 }}" alt="{{ $company['code'] }}">@else<div style="font-size:18px;font-weight:900;">{{ $company['code'] }}</div>@endif
    </div>
    <div class="kop-text">
        <div class="nama-pt">{{ strtoupper($company['name']) }}</div>
        <div class="alamat">{{ $company['address'] }}</div>
        @if(!empty($company['phone']))<div class="alamat">Telp : {{ $company['phone'] }} | Email : {{ $company['email']??'' }}</div>@endif
    </div>
</div>

{{-- NOMOR & TANGGAL --}}
<div style="display:table;width:100%;margin-bottom:16px;">
    <div style="display:table-cell;"><table><tr><td style="font-size:11.5px;width:80px;">No.</td><td style="font-size:11.5px;width:10px;">:</td><td style="font-size:11.5px;">{{ $nomor_surat }}</td></tr></table></div>
    <div style="display:table-cell;text-align:right;font-size:11.5px;">{{ $company['city']??'Bekasi' }}, {{ $tanggal_surat }}</div>
</div>

{{-- KEPADA --}}
<div style="margin-bottom:14px;">
    <p>Kepada Yth,</p><br>
    <table><tr><td style="font-size:11.5px;width:120px;">Nama</td><td style="font-size:11.5px;width:10px;">:</td><td style="font-size:11.5px;"><strong>{{ $user->name }}</strong></td></tr>
    <tr><td style="font-size:11.5px;">Tempat, Tgl. Lahir</td><td style="font-size:11.5px;">:</td><td style="font-size:11.5px;">{{ $profile->birth_place??'-' }}, {{ $profile->birth_date?\Carbon\Carbon::parse($profile->birth_date)->locale('id')->isoFormat('D MMMM Y'):'-' }}</td></tr></table>
</div>

<div class="hal-line">Hal : Surat Penawaran Kerja (Offering Letter)</div>

<p class="isi">Dengan hormat,</p>
<p class="isi">Berdasarkan hasil seleksi dan wawancara yang telah dilaksanakan, dengan senang hati kami dari <strong>{{ strtoupper($company['name']) }}</strong> bermaksud menawarkan posisi pekerjaan kepada Saudara/i dengan rincian sebagai berikut:</p>

<table class="tabel-data">
    <tr><td>Posisi / Jabatan</td><td>:</td><td><strong>{{ $hiring->position ?? $job->title ?? '-' }}</strong></td></tr>
    <tr><td>Departemen</td><td>:</td><td>{{ $job->department->name ?? '-' }}</td></tr>
    <tr><td>Perusahaan</td><td>:</td><td><strong>{{ $company['name'] }}</strong></td></tr>
    <tr><td>Gaji Pokok</td><td>:</td><td><strong style="color:#059669;">Rp {{ number_format($hiring->offered_salary??0) }},- / bulan</strong></td></tr>
    <tr><td>Tanggal Bergabung</td><td>:</td><td>{{ $hiring->start_date ? \Carbon\Carbon::parse($hiring->start_date)->locale('id')->isoFormat('D MMMM Y') : '(akan dikonfirmasi)' }}</td></tr>
    <tr><td>Berlaku Sampai</td><td>:</td><td>{{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td></tr>
</table>

@if($hiring->offering_notes)
<div class="benefit-box">
    <strong style="font-size:11.5px;">📌 Fasilitas & Keterangan Tambahan:</strong><br>
    {{ $hiring->offering_notes }}
</div>
@endif

<p class="isi">Surat penawaran ini berlaku sampai dengan tanggal <strong>{{ $hiring->offering_expires ? \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMMM Y') : '-' }}</strong>. Mohon konfirmasi penerimaan tawaran ini sebelum tanggal tersebut.</p>
<p class="isi">Apabila Saudara/i menerima tawaran ini, harap menghubungi Tim HRD kami untuk proses administrasi selanjutnya.</p>
<p class="isi">Kami berharap Saudara/i dapat bergabung bersama tim kami. Atas perhatian dan kepercayaan Saudara/i, kami ucapkan terima kasih.</p>

{{-- TTD --}}
<div class="ttd-wrap">
    <div class="ttd-kiri">
        <p style="font-size:11.5px;color:#555;margin-bottom:4px;">Disetujui oleh kandidat:</p>
        <div class="sign-box"><div style="font-size:11.5px;font-weight:700;">{{ $user->name }}</div><div style="font-size:11px;color:#555;">Kandidat</div></div>
    </div>
    <div class="ttd-kanan">
        <p>Hormat kami,</p><br>
        <p>{{ $company['name'] }}</p>
        @php $ttdPath=null;if(!empty($company['hrd_signature'])){$ttdPath=public_path('storage/'.$company['hrd_signature']);}if(!$ttdPath||!file_exists($ttdPath)){$ttdPath=public_path('img/ttd-intan.jpeg');}$ttdB64=null;if($ttdPath&&file_exists($ttdPath)){$ext=strtolower(pathinfo($ttdPath,PATHINFO_EXTENSION));$mime=in_array($ext,['jpg','jpeg'])?'image/jpeg':'image/png';$ttdB64='data:'.$mime.';base64,'.base64_encode(file_get_contents($ttdPath));}@endphp
        @if($ttdB64)<img src="{{ $ttdB64 }}" class="ttd-img" alt="ttd">@else<div style="height:50px;"></div>@endif
        <div class="ttd-nama">{{ $company['hrd_name']??'HRD' }}</div>
        <div class="ttd-jabatan"><em>{{ $company['hrd_title']??'Human Resources Development' }}</em></div>
    </div>
</div>

</body></html>
