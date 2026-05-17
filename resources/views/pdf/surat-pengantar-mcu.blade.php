<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: 'DejaVu Sans', Arial, sans-serif;
    font-size: 11.5px;
    color: #000;
    background: #fff;
    line-height: 1.5;
    padding: 40px 50px 40px 50px;
}

/* ── KOP SURAT ── */
.kop-wrap {
    width: 100%;
    border-bottom: 3px double #000;
    padding-bottom: 8px;
    margin-bottom: 16px;
    display: table;
}
.kop-logo {
    display: table-cell;
    vertical-align: middle;
    width: 110px;
}
.kop-logo img {
    max-width: 105px;
    max-height: 55px;
}
.kop-text {
    display: table-cell;
    vertical-align: middle;
    text-align: center;
    padding: 0 10px;
}
.kop-text .nama-pt {
    font-size: 16px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #000;
    line-height: 1.2;
}
.kop-text .alamat {
    font-size: 10px;
    color: #333;
    margin-top: 3px;
}

/* ── HEADER INFO ── */
.header-info {
    display: table;
    width: 100%;
    margin-bottom: 16px;
}
.header-info-left  { display: table-cell; vertical-align: top; width: 55%; }
.header-info-right { display: table-cell; vertical-align: top; text-align: right; }

.row-surat { display: table; width: 100%; margin-bottom: 2px; }
.row-surat td { font-size: 11.5px; vertical-align: top; padding: 1px 0; }
.row-surat .lbl { width: 100px; }
.row-surat .sep { width: 10px; }

/* ── KEPADA ── */
.kepada-block { margin-bottom: 14px; }
.kepada-block table td { font-size: 11.5px; padding: 1.5px 0; vertical-align: top; }
.kepada-block table td.lbl { width: 115px; }
.kepada-block table td.sep { width: 10px; }

/* ── HAL ── */
.hal-line {
    font-size: 12.5px;
    font-weight: bold;
    text-decoration: underline;
    margin: 14px 0 14px;
}

/* ── ISI ── */
p.isi {
    font-size: 11.5px;
    line-height: 1.7;
    text-align: justify;
    margin-bottom: 10px;
}

/* ── TABEL JADWAL ── */
.jadwal-block { margin: 12px 0; }
.jadwal-block table td { font-size: 11.5px; padding: 2px 0; vertical-align: top; }
.jadwal-block table td.lbl { width: 120px; padding-left: 20px; }
.jadwal-block table td.sep { width: 12px; }
.jadwal-block table td.val { font-weight: bold; }

/* ── PENUTUP ── */
.penutup { margin-top: 14px; }

/* ── TTD ── */
.ttd-wrap {
    display: table;
    width: 100%;
    margin-top: 20px;
}
.ttd-kanan {
    display: table-cell;
    text-align: right;
    vertical-align: top;
    width: 220px;
}
.ttd-kiri {
    display: table-cell;
    vertical-align: top;
}
.ttd-img {
    height: 50px;
    margin: 4px 0;
}
.ttd-nama {
    font-size: 12px;
    font-weight: bold;
    text-decoration: underline;
    margin-top: 4px;
}
.ttd-jabatan {
    font-size: 11px;
}
</style>
</head>
<body>

{{-- ══ KOP SURAT ══ --}}
@php
    // Safety net: kalau caller pass array company minimal (mis. controller lama yg
    // belum di-update), pastikan semua key yang dipakai template selalu ada
    // supaya tidak throw "Undefined array key".
    $company = array_merge([
        'code' => '', 'name' => '-', 'address' => '-', 'phone' => '', 'email' => '',
        'city' => '', 'logo' => null, 'hrd_name' => 'HRD',
        'hrd_title' => 'Human Resources Development', 'hrd_signature' => null,
        'mcu_clinic_name' => null, 'mcu_clinic_address' => null, 'mcu_clinic_phone' => null,
    ], (array) ($company ?? []));
@endphp
<div class="kop-wrap">
    <div class="kop-logo">
        @php
            // Logo dari DB (storage) atau fallback ke draft image
            $logoPath = null;
            if (!empty($company['logo'])) {
                $logoPath = public_path('storage/' . $company['logo']);
            }
            if (!$logoPath || !file_exists($logoPath)) {
                $logoMap = ['BTC' => 'logo-btc-draft.png', 'BTP' => 'logo-btp-draft.png'];
                $fallback = $logoMap[$company['code']] ?? null;
                if ($fallback) $logoPath = public_path('img/' . $fallback);
            }
            $logoB64 = null;
            if ($logoPath && file_exists($logoPath)) {
                $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
                $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
                $logoB64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
            }
        @endphp
        @if($logoB64)
            <img src="{{ $logoB64 }}" alt="{{ $company['code'] ?: $company['name'] }}">
        @else
            <div style="font-size:18px;font-weight:900;color:#000;">{{ $company['code'] ?: strtoupper(substr($company['name'], 0, 3)) }}</div>
        @endif
    </div>
    <div class="kop-text">
        <div class="nama-pt">{{ strtoupper($company['name']) }}</div>
        <div class="alamat">{{ $company['address'] }}</div>
        @if(!empty($company['phone']))
        <div class="alamat">Telp : {{ $company['phone'] }} | Email : {{ $company['email'] ?? '' }}</div>
        @endif
    </div>
</div>

{{-- ══ NOMOR & TANGGAL ══ --}}
<div class="header-info">
    <div class="header-info-left">
        <table>
            <tr>
                <td class="lbl">No.</td>
                <td class="sep">:</td>
                <td>{{ $nomor_surat }}</td>
            </tr>
        </table>
    </div>
    <div class="header-info-right">
        {{ $company['city'] ?: 'Bekasi' }}, {{ $tanggal_surat }}
    </div>
</div>

{{-- ══ KEPADA ══ --}}
<div class="kepada-block">
    <p>Kepada Yth,</p>
    <br>
    <table>
        <tr>
            <td class="lbl">Nama</td>
            <td class="sep">:</td>
            <td><strong>{{ $user->name }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Tempat, Tgl. Lahir</td>
            <td class="sep">:</td>
            <td>
                {{ $profile->birth_place ?? '-' }},
                {{ $profile->birth_date
                    ? \Carbon\Carbon::parse($profile->birth_date)->locale('id')->isoFormat('D MMMM Y')
                    : '-' }}
            </td>
        </tr>
    </table>
</div>

{{-- ══ HAL ══ --}}
<div class="hal-line">Hal : Surat Pengantar Medical Check Up</div>

{{-- ══ SALAM PEMBUKA ══ --}}
<p class="isi">Dengan hormat,</p>

{{-- ══ ISI SURAT ══ --}}
<p class="isi">
    Sehubungan dengan proses seleksi penerimaan karyawan baru di <strong>{{ strtoupper($company['name']) }}</strong>,
    maka dengan ini kami memberikan surat pengantar kepada saudara untuk mengikuti Test Medical Check Up pada :
</p>

{{-- ══ JADWAL MCU ══ --}}
<div class="jadwal-block">
    <table>
        <tr>
            <td class="lbl">Hari/Tanggal</td>
            <td class="sep">:</td>
            <td class="val">
                @if($mcu && $mcu->scheduled_date)
                    {{ \Carbon\Carbon::parse($mcu->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                @else
                    —
                @endif
            </td>
        </tr>
        <tr>
            <td class="lbl">Waktu</td>
            <td class="sep">:</td>
            <td class="val">08.00 WIB s/d selesai</td>
        </tr>
        <tr>
            <td class="lbl">Tempat</td>
            <td class="sep">:</td>
            <td class="val">
                @php
                    $klinik     = $mcu?->clinic_name    ?: ($company['mcu_clinic_name']    ?? '-');
                    $klinikAdr  = $mcu?->clinic_address ?: ($company['mcu_clinic_address'] ?? '');
                    $klinikTlp  = $mcu?->clinic_phone   ?: ($company['mcu_clinic_phone']   ?? '');
                @endphp
                {{ strtoupper($klinik) }}
            </td>
        </tr>
        @if($klinikAdr)
        <tr>
            <td class="lbl"></td>
            <td class="sep"></td>
            <td>{{ $klinikAdr }}</td>
        </tr>
        @endif
        @if($klinikTlp)
        <tr>
            <td class="lbl"></td>
            <td class="sep"></td>
            <td>Telp : {{ $klinikTlp }}</td>
        </tr>
        @endif
    </table>
</div>

{{-- ══ KALIMAT WAJIB ══ --}}
<p class="isi" style="margin-top:12px;">
    Selanjutnya kami mohon surat pengantar ini wajib di bawa &amp; di serahkan kepada petugas MCU
    dengan melampirkan kartu identitas / KTP.
</p>

{{-- ══ PENUTUP ══ --}}
<div class="penutup">
    <p class="isi">
        Demikianlah hal tersebut kami sampaikan, atas perhatiannya kami ucapkan Terima Kasih.
    </p>
</div>

{{-- ══ TTD ══ --}}
<div class="ttd-wrap">
    <div class="ttd-kiri"></div>
    <div class="ttd-kanan">
        <p>Hormat kami,</p>
        <br>
        <p>Human Resources Development</p>

        @php
            // Ambil TTD dari DB, fallback ke draft image
            $ttdPath = null;
            if (!empty($company['hrd_signature'])) {
                $ttdPath = public_path('storage/' . $company['hrd_signature']);
            }
            if (!$ttdPath || !file_exists($ttdPath)) {
                $ttdPath = public_path('img/ttd-intan.jpeg');
            }
            $ttdB64 = null;
            if ($ttdPath && file_exists($ttdPath)) {
                $ext = strtolower(pathinfo($ttdPath, PATHINFO_EXTENSION));
                $mime = in_array($ext,['jpg','jpeg']) ? 'image/jpeg' : 'image/png';
                $ttdB64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($ttdPath));
            }
        @endphp
        @if($ttdB64)
            <img src="{{ $ttdB64 }}" class="ttd-img" alt="ttd">
        @else
            <div style="height:50px;"></div>
        @endif

        <div class="ttd-nama">{{ $company['hrd_name'] ?? 'HRD' }}</div>
        <div class="ttd-jabatan"><em>{{ $company['hrd_title'] ?? 'Human Resources Development' }}</em></div>
    </div>
</div>

</body>
</html>