<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Document' }}</title>
    <style>
        @page { margin: 20mm; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11.5px; color: #000; }
        img { max-width: 100%; }
        table { border-collapse: collapse; }
        {!! $css ?? '' !!}
    </style>
</head>
<body>
{!! $html ?? '' !!}
</body>
</html>
