<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengajuan Pencairan Yang Tervalidasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .table {
            width: 100%;
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto
        }

        thead {
            display: table-header-group
        }

        tfoot {
            display: table-footer-group
        }

        .text-center {
            text-align: center !important;
        }

        .double-line {
            border-bottom: solid 3px #000 !important;
            padding-bottom: 1px !important;
        }

        .logo {
            max-width: 100% !important;
        }

        .kop-surat {
            font-family: 'Times New Roman', Times, serif;
        }

        .judul-cetak {
            margin: 8px 0px 14px 0px;
            word-spacing: 1px;
            line-height: 18px !important;
            letter-spacing: 1px !important;
        }

        .fw-bold {
            font-weight: bold !important;
        }

        .td-all {
            border: solid 1px #000;
        }

        .td-t {
            border-top-width: 1px !important;
            border-top-style: solid !important;
            border-top-color: rgb(0, 0, 0) !important;
        }

        .td-r {
            border-right-width: 1px !important;
            border-right-style: solid !important;
            border-right-color: rgb(0, 0, 0) !important;
        }

        .td-b {
            border-bottom-width: 1px !important;
            border-bottom-style: solid !important;
            border-bottom-color: rgb(0, 0, 0) !important;
        }

        .td-l {
            border-left-width: 1px !important;
            border-left-style: solid !important;
            border-left-color: rgb(0, 0, 0) !important;
        }

        .py-2 {
            padding-top: 8px !important;
            padding-bottom: 8px !important;
        }

        .py-1 {
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .px-2 {
            padding-left: 8px !important;
            padding-right: 8px !important;
        }

        .px-1 {
            padding-left: 4px !important;
            padding-right: 4px !important;
        }

        .text-md {
            font-size: 14px !important;
        }

        .text-sm {
            font-size: 12px !important;
        }

        .text-ss {
            font-size: 10px !important;
        }

        .text-xs {
            font-size: 8px !important;
        }

        .align-top {
            vertical-align: top !important;
        }

        .align-middle {
            vertical-align: middle !important;
        }

        .text-right {
            text-align: right !important;
        }
    </style>
</head>

<body>
    <h4 class="text-md text-center judul-cetak">
        LAPORAN PENGAJUAN PENCAIRAN
        <br>
        TERVERIFIKASI / TERVALIDASI
        <br>
        @if (isset($skpd['nama_skpd']))
            {{ strtoupper($skpd['nama_skpd']) }}
            <br>
        @endif
        KOTA SUKABUMI
    </h4>

    <table class="table text-ss" style="border-spacing: 0px !important;">
        <thead>
            <tr>
                <th class="align-middle px-2 py-2 td-l td-t">No.</th>
                <th class="align-middle px-2 py-2 td-l td-t">Tanggal</th>
                <th class="align-middle px-2 py-2 td-l td-t">SKPD</th>
                <th class="align-middle px-2 py-2 td-l td-t">Sumber Dana</th>
                <th class="align-middle px-2 py-2 td-l td-t">Sub Kegiatan</th>
                <th class="align-middle px-2 py-2 td-l td-t">Metode Pengajuan</th>
                <th class="align-middle px-2 py-2 td-l td-t">Nomor SPM</th>
                <th class="align-middle px-2 py-2 td-l td-t">Nomor SP2D</th>
                <th class="align-middle px-2 py-2 td-l td-t">Uang Keluar (Rp)</th>
                <th class="align-middle px-2 py-2 td-l td-t td-r">Status</th>
            </tr>
            <tr>
                <td class="td-all" colspan="10"></td>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $item)
                <tr>
                    <td class="align-middle td-l td-b px-2 py-2 text-center">{{ $loop->iteration }}</td>
                    <td class="align-middle td-l td-b px-2 py-2 text-center">{{ $item['tanggal'] ? date('d-m-Y', strtotime($item['tanggal'])) : '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2">{{ $item['skpd'] ?: '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2">{{ $item['sumber_dana'] ?: '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2">{{ $item['sub_kegiatan'] ?: '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2 text-center">{{ $item['metode_pengajuan'] ?: '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2">{{ $item['nomor_spm'] ?: '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2">{{ $item['nomor_sp2d'] ?: '-' }}</td>
                    <td class="align-middle td-l td-b px-2 py-2 text-right">{{ number_format($item['nominal'], 0, ',', '.') }}</td>
                    <td class="align-middle td-l td-b td-r px-2 py-2 text-center">{{ $item['status'] }}</td>
                </tr>
            @empty
                <tr>
                            <td class="align-middle td-l td-b td-r px-2 py-2 text-md" colspan="10">
                        Belum Memiliki Data.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td class="td-l td-b px-2 py-2 fw-bold" colspan="8">Jumlah ({{ $config['jumlahData'] }} data)</td>
                <td class="td-l td-b px-2 py-2 fw-bold text-right">{{ number_format($config['totalNominal'], 0, ',', '.') }}</td>
                <td class="td-l td-b td-r px-2 py-2"></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer text-sm text-center fw-bold" style="margin-top: 12px !important;">
        <i>
            Dicetak Menggunakan Aplikasi SIADIK Pada Tanggal {{ $config['printDate'] }} - Badan Pengelolaan
            Keuangan dan Pendapatan Daerah Kota Sukabumi
        </i>
    </div>
</body>

</html>
