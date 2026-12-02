<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Data Gaji dan Tukin</title>
    <style>
        @page { size: A4 landscape; margin: 10mm 8mm; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #111827; }
        h2 { text-align: center; margin: 0 0 8px; font-size: 15px; }
        p { margin: 0 0 10px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #475569; padding: 4px 3px; vertical-align: top; overflow-wrap: anywhere; word-wrap: break-word; }
        th { background: #e2e8f0; text-align: left; font-size: 7px; }
        tr.gaji { background: #fff; }
        tr.tukin { background: #f8fafc; }
        tr.tukin td { border-top: 1.5px solid #334155; }
        tr.gaji td, tr.tukin td { line-height: 1.35; }
        td.amount { text-align: right; white-space: normal; vertical-align: middle; }
        td.amount .currency { display: block; text-align: right; overflow-wrap: anywhere; }
        td { white-space: normal; }
        .report-table { page-break-inside: auto; }
        .report-table tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <h2>Rekap Data Gaji dan Tukin</h2>
    <p>Dicetak: {{ $printedAt }}</p>
    <table class="report-table">
        <thead>
            <tr>
                @foreach (($rows->first() ?? []) as $heading => $value)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
        @foreach ($rows as $row)
            <tr class="{{ strtolower($row['Jenis'] ?? '') }}">
                @foreach ($row as $heading => $value)
                    <td class="{{ is_numeric($value) && (str_contains(strtolower($heading), 'gaji') || str_contains(strtolower($heading), 'tpp') || str_contains(strtolower($heading), 'jumlah tukin') || str_contains(strtolower($heading), 'pajak') || str_contains(strtolower($heading), 'pph') || str_contains(strtolower($heading), 'transfer')) ? 'amount' : '' }}">
                        @if (is_numeric($value) && (str_contains(strtolower($heading), 'gaji') || str_contains(strtolower($heading), 'tpp') || str_contains(strtolower($heading), 'rincian tukin') || str_contains(strtolower($heading), 'jumlah tukin') || str_contains(strtolower($heading), 'pajak') || str_contains(strtolower($heading), 'pph') || str_contains(strtolower($heading), 'transfer')))
                            <span class="currency">Rp {{ number_format((float) $value, 0, ',', '.') }}</span>
                        @else
                            {{ $value === null || $value === '' ? '-' : $value }}
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
