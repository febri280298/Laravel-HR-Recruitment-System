<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laporan' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color:#1F2937; }
        h2 { margin:0 0 4px; font-size:16px; }
        .meta { font-size:10px; color:#64748B; margin-bottom:12px; }
        table { width:100%; border-collapse:collapse; }
        th { background:#F1F5F9; font-size:9.5px; text-transform:uppercase; padding:6px 5px; border:1px solid #CBD5E1; text-align:left; }
        td { padding:5px; border:1px solid #E2E8F0; font-size:9.5px; }
        .footer { margin-top:14px; font-size:9px; color:#94A3B8; }
    </style>
</head>
<body>
    <h2>{{ $title ?? 'Laporan Rekrutmen' }}</h2>
    <div class="meta">
        Periode: {{ $filters['date_from'] ?? '-' }} s.d. {{ $filters['date_to'] ?? '-' }}
        &nbsp;|&nbsp; Dicetak: {{ now()->format('d M Y H:i') }}
    </div>
    <table>
        <thead>
            <tr>
                @foreach($headers as $h)<th>{{ $h }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
            <tr>
                @foreach($row as $cell)<td>{{ $cell }}</td>@endforeach
            </tr>
            @empty
            <tr><td colspan="{{ count($headers) }}" style="text-align:center;color:#94A3B8;padding:14px;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">RecruitSys — Laporan HRD</div>
</body>
</html>
