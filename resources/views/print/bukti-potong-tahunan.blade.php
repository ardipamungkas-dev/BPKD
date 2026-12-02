<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Potong Tahunan</title>
    <style>
        @page { size: A3 landscape; margin: 7mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 5.5px; color: #111; }
        h2 { margin: 0 0 3px; text-align: center; font-size: 11px; }
        p { margin: 0 0 5px; text-align: center; color: #555; font-size: 7px; }
        table { width: 100%; table-layout: fixed; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: .35px solid #555; padding: 2px 1.5px; vertical-align: middle; overflow-wrap: break-word; word-break: break-word; }
        th { background: #e5e7eb; text-align: center; font-weight: bold; line-height: 1.1; }
        td { line-height: 1.05; }
        td.num { text-align: right; white-space: nowrap; }
        th:nth-child(1) { width: 3%; }
        th:nth-child(2) { width: 8%; }
        th:nth-child(3), th:nth-child(4) { width: 3.5%; }
        th:nth-child(5) { width: 4%; }
        th:nth-child(6) { width: 6%; }
        th:nth-child(7) { width: 6.5%; }
        th:nth-child(8) { width: 4%; }
        th:nth-child(9) { width: 7%; }
        th:nth-child(10) { width: 5%; }
        th:nth-child(11) { width: 4%; }
        th:nth-child(12), th:nth-child(13) { width: 4.5%; }
        th:nth-child(n+14) { width: 4.8%; }
    </style>
</head>
<body>
    <h2>BUKTI PEMOTONGAN PAJAK PENGHASILAN PASAL 21 TAHUNAN</h2>
    <p>Tahun Pajak: {{ $year }} | Dicetak: {{ $printedAt }}</p>
    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($headings as $heading)
                        <td class="{{ in_array($heading, ['Jumlah Bulan Bekerja', 'Gaji', 'Tunjangan Istri'], true) ? 'num' : '' }}">
                            @php($value = $row[$heading] ?? '')
                            {{ is_numeric($value) && in_array($heading, ['Gaji', 'Tunjangan Istri'], true) ? number_format((float) $value, 0, ',', '.') : $value }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headings) }}" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
