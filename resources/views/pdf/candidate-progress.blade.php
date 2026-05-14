<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Candidates List Progress Report — {{ $period }}</title>
<style>
    @page { margin: 8mm 6mm; }
    *    { box-sizing: border-box; }
    body { margin:0; padding:0; font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 7.5px; color:#000; }
    table { border-collapse: collapse; }
    .header-title { font-size:14px; font-weight:bold; }
    .header-period { font-size:11px; font-weight:bold; }
    .meta-label { font-weight:bold; padding:2px 4px; vertical-align:top; }
    .meta-val   { border:1px solid #999; padding:3px 6px; background:#FFFFE0; }
    .sig-th     { border:1px solid #999; padding:3px; font-weight:bold; background:#f0f0f0; font-size:9px; text-align:center; }
    .sig-box    { border:1px solid #999; height:50px; }
    .sig-name   { border:1px solid #999; padding:3px; font-size:8.5px; text-align:center; }
    .data       { width:100%; }
    .data th    { background:#DCE6F1; border:1px solid #555; padding:3px; font-weight:bold; text-align:center; }
    .data td    { border:1px solid #555; padding:4px; text-align:center; vertical-align:middle; font-size:7.5px; }
    .data td.tl { text-align:left; }
    .data td.bold { font-weight:bold; }
    .ok    { color:#000; font-weight:bold; }
    .gagal { color:#C00; font-weight:bold; }

    /* HTML preview mode — beri padding biar konten tidak nempel ke edge
       browser. @page margin hanya berlaku saat PDF generation, tidak di
       browser HTML view. @media screen tidak diterapkan saat DomPDF render
       (DomPDF default ke 'print' media), jadi PDF tetap pakai @page margin. */
    @media screen {
        body { padding: 24px 32px 40px; background:#F8FAFC; }
        body > table, body > div { background:#fff; }
        body > table:first-of-type, body > table:nth-of-type(2) { padding-left:8px; padding-right:8px; }
    }
</style>
</head>
<body>

{{-- HEADER --}}
<table style="width:100%;margin-bottom:6px;">
    <tr>
        <td style="width:80px;vertical-align:middle;">
            @php
                $logoPath = null;
                if (!empty($company['logo_url']) && str_starts_with($company['logo_url'], 'http')) {
                    // skip remote (DomPDF tidak fetch)
                } elseif (!empty($company['code'])) {
                    $m = ['BTC'=>'logo-btc-draft.png','BTP'=>'logo-btp-draft.png'];
                    $f = $m[$company['code']] ?? null;
                    if ($f && file_exists(public_path('img/'.$f))) $logoPath = public_path('img/'.$f);
                }
                $logoB64 = null;
                if ($logoPath && file_exists($logoPath)) {
                    $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
                    $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
                    $logoB64 = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoPath));
                }
            @endphp
            @if($logoB64)
                <img src="{{ $logoB64 }}" style="max-width:75px;max-height:55px;" alt="">
            @else
                <div style="font-size:14px;font-weight:bold;">{{ $company['code'] ?? '' }}</div>
            @endif
        </td>
        <td style="text-align:center;vertical-align:middle;">
            <div class="header-title">CANDIDATES LIST PROGRESS REPORT</div>
            <div class="header-period">Period : {{ $period }}</div>
        </td>
        <td style="width:80px;"></td>
    </tr>
</table>

{{-- META + SIGNATURE BOX --}}
<table style="width:100%;margin-bottom:8px;font-size:9px;">
    <tr>
        <td style="width:65%;vertical-align:top;">
            <table style="width:100%;">
                <tr>
                    <td class="meta-label" style="width:90px;">Position</td>
                    <td class="meta-val">{{ $position }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Qualification</td>
                    <td class="meta-val" style="white-space:pre-line;">{{ $qualification }}</td>
                </tr>
                <tr>
                    <td class="meta-label">User</td>
                    <td class="meta-val">: {{ $user_pic }}</td>
                </tr>
            </table>
        </td>
        <td style="width:35%;vertical-align:top;padding-left:10px;">
            <table style="width:100%;text-align:center;">
                <tr><td colspan="3" style="text-align:left;font-size:9px;padding-bottom:2px;">{{ $city }}, {{ $report_date }}</td></tr>
                <tr>
                    <td class="sig-th">Approved</td>
                    <td class="sig-th">Checked</td>
                    <td class="sig-th">Prepared</td>
                </tr>
                <tr>
                    <td class="sig-box"></td>
                    <td class="sig-box"></td>
                    <td class="sig-box"></td>
                </tr>
                <tr>
                    <td class="sig-name">{{ $signers['approved'] }}</td>
                    <td class="sig-name">{{ $signers['checked'] }}</td>
                    <td class="sig-name">{{ $signers['prepared'] }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<div style="font-size:9px;font-weight:bold;margin:6px 0 4px;">List of Candidate :</div>

{{-- TABEL KANDIDAT --}}
<table class="data">
    <thead>
        <tr>
            <th rowspan="2" style="width:18px;">No.</th>
            <th colspan="12">Profile</th>
            <th rowspan="2" style="width:38px;">Pre - Screening</th>
            <th rowspan="2" style="width:38px;">Interview HRD</th>
            <th rowspan="2" style="width:38px;">Interview User</th>
            <th rowspan="2" style="width:42px;">Interview Management User</th>
            <th rowspan="2" style="width:38px;">Psikotes</th>
            <th rowspan="2" style="width:30px;">MCU</th>
            <th rowspan="2" style="width:50px;">Judgement</th>
            <th rowspan="2" style="width:80px;">Remarks</th>
        </tr>
        <tr>
            <th>Name</th>
            <th>Birth of Place</th>
            <th>Born Date</th>
            <th style="width:24px;">Age</th>
            <th style="width:30px;">Gender</th>
            <th>Address</th>
            <th>School/<br>University</th>
            <th>Major</th>
            <th>Phone Number</th>
            <th>Last Experience</th>
            <th>KEAHLIAN</th>
            <th>Reference</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rows as $r)
        <tr>
            <td>{{ $r['no'] }}</td>
            <td class="tl">{{ $r['name'] }}</td>
            <td>{{ $r['birth_place'] }}</td>
            <td>{{ $r['born_date'] }}</td>
            <td>{{ $r['age'] }}</td>
            <td>{{ $r['gender'] }}</td>
            <td class="tl">{{ $r['address'] }}</td>
            <td class="tl">{{ $r['school'] }}</td>
            <td class="tl">{{ $r['major'] }}</td>
            <td>{{ $r['phone'] }}</td>
            <td>{{ $r['last_experience'] }}</td>
            <td>{{ $r['skills'] }}</td>
            <td>{{ $r['reference'] }}</td>
            <td class="bold">{{ $r['pre_screening'] }}</td>
            <td class="bold">{{ $r['interview_hrd'] }}</td>
            <td class="bold">{{ $r['interview_user'] }}</td>
            <td class="bold">{{ $r['interview_mgmt'] }}</td>
            <td class="bold">{{ $r['psikotes'] }}</td>
            <td class="bold">{{ $r['mcu'] }}</td>
            <td class="bold {{ $r['judgement']==='GAGAL' ? 'gagal' : 'ok' }}">{{ $r['judgement'] }}</td>
            <td class="tl">{{ $r['remarks'] }}</td>
        </tr>
        @empty
        <tr><td colspan="21" style="text-align:center;padding:10px;color:#888;">Tidak ada kandidat pada periode dan posisi ini.</td></tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
