<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #111827; }
        h1 { font-size: 17px; margin: 0 0 4px; }
        .meta { color: #6b7280; margin: 0 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #9ca3af; padding: 4px 5px; text-align: left; vertical-align: top; }
        th { background-color: #e5f3e8; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="meta">Export généré le {{ $generatedAt }} — {{ count($rows) }} inscription(s)</p>
    <table>
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $value)
                        <td>{{ filled($value) ? $value : '—' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headers) }}">Aucune inscription.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
