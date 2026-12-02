<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar BMD - Aset Tanah</title>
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
    <table class="table text-ss">
        <tr class="fw-bold">
            <td class="text-right" width="80%">&ensp;</td>
            <td width="5%" style="letter-spacing: 2px !important;">Lampiran</td>
            <td class="text-center" width="2%" style="letter-spacing: 2px !important;">:</td>
            <td width="8%" style="letter-spacing: 2px !important;">Daftar BMD</td>
        </tr>
        <tr class="fw-bold">
            <td class="text-right" width="80%" style="letter-spacing: 2px !important;">&ensp;</td>
            <td width="5%" style="letter-spacing: 2px !important;">Tahun</td>
            <td class="text-center" width="2%" style="letter-spacing: 2px !important;">:</td>
            <td width="8%" style="letter-spacing: 2px !important;">{{ date('Y') }}</td>
        </tr>
    </table>

    <h4 class="text-md text-center judul-cetak">
        DAFTAR BMD
        <br>
        TANAH
        <br>
        KOTA SUKABUMI
    </h4>

    <table class="table text-ss" style="border-spacing: 0px !important;">
        <thead>
            <tr>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2" colspan="7">Kode Barang</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Nama Barang</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">NIBAR</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Nomor Register</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Spesifikasi Nama Barang</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Spesifikasi Lainnya</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Jumlah</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Satuan</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Lokasi</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Titik Koordinat</th>
                <th class="align-middle px-2 py-2 td-l td-t" colspan="4">Bukti Kepemilikan</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Harga Satuan Perolehan (Rp)</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Nilai Perolehan (Rp)</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Cara Perolehan</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Tanggal Perolehan</th>
                <th class="align-middle px-2 py-2 td-l td-t" rowspan="2">Status Penggunaan</th>
                <th class="align-middle px-2 py-2 td-l td-t td-r" rowspan="2">Keterangan</th>
            </tr>
            <tr>
                <th class="align-middle px-2 py-2 td-l td-t">Nama</th>
                <th class="align-middle px-2 py-2 td-l td-t">Nomor</th>
                <th class="align-middle px-2 py-2 td-l td-t">Tanggal</th>
                <th class="align-middle px-2 py-2 td-l td-t">Nama Kepemilikan dalam Dokumen</th>
            </tr>
            <tr>
                <td class="td-all" colspan="27"></td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="align-middle td-l td-b td-r px-2 py-2 text-md" colspan="26">
                    Belum Memiliki Data Aset Tanah.
                </td>
            </tr>
        </tbody>
        <tr>
            <td class="td-l td-b td-r px-2 py-2 fw-bold text-md" colspan="26" style="letter-spacing: 2px !important;">
                Terdapat X Aset Tanah
                <i style="float: right !important;">
                    <br>
                    KOTA SUKABUMI
                </i>
            </td>
        </tr>
    </table>

    <div class="footer text-sm text-center fw-bold" style="margin-top: 12px !important;">
        <i>
            Dicetak Menggunakan Aplikasi E-PBMD Pada Tanggal XX - Badan Pengelolaan
            Keuangan dan Pendapatan Daerah Kota Sukabumi
        </i>
    </div>
</body>

</html>
