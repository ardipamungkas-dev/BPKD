<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat Tanggung Jawab Verifikasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
            padding: 0;
        }

        /* KOP SURAT */
        .kop-surat {
            width: 100%;
            text-align: center;
            border-bottom: 3px solid black;
            padding-bottom: 10px;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }

        .kop-surat-logo {
            float: left;
            width: 10%;
            height: auto;
        }

        .kop-surat-logo img {
            width: 80px;
        }

        .kop-surat-info {
            width: 100%;
            padding-left: 4px;
        }

        .kop-surat-info h1 {
            font-size: 18px;
            text-transform: uppercase;
        }

        .kop-surat-info h2 {
            font-size: 16px;
        }

        .kop-surat-info p {
            margin: 2px 0;
            font-size: 12px;
        }

        /* END KOP SURAT */

        .table {
            width: 100%;
            border-spacing: 0px;
            letter-spacing: 1px;
        }

        .text-center {
            text-align: center;
        }

        h1 {
            margin: 0px;
            padding: 0px;
        }

        h2 {
            margin: 0px;
            padding: 0px;
        }

        h3 {
            margin: 0px;
            padding: 0px;
        }

        h4 {
            margin: 0px;
            padding: 0px;
        }

        h5 {
            margin: 0px;
            padding: 0px;
        }

        p {
            margin: 0px;
            padding: 0px;
        }

        .title {
            padding-top: 15px;
            padding-bottom: 35px;
        }

        .align-top {
            vertical-align: top !important;
        }

        .align-middle {
            vertical-align: middle !important;
        }

        td {
            font-size: 14px;
            padding: 4px 2px;
        }

        .tanda-tangan {
            position: fixed;
            bottom: 12px;
            right: 12px;
            text-align: center;
            width: 250px;
            line-height: 20px;
        }
    </style>
</head>

<body>
    <div class="kop-surat">
        <div class="kop-surat-logo">
            <div style="width: 100%; text-align: center; margin: 0 auto;">
                <img src="{{ public_path('img/LogoSukabumi.png') }}" alt="Logo">
            </div>
        </div>
        <div class="kop-surat-info">
            <div style="width: 100%; text-align: center;">
                <h2>PEMERINTAH KOTA SUKABUMI</h2>
                <h1>{{ $skpd['nama_skpd'] }}</h1>
                <p>Jl. Contoh Alamat No. 123, Sukabumi, Jawa Barat</p>
                <p>Telp: (0266) 123456 | Email: contoh@email.com | Website: www.sukabumikota.go.id</p>
            </div>
        </div>
    </div>

    <h3 class="text-center title">
        <span style="border-bottom: 2px solid #000; padding-bottom: 2px;">SURAT PERNYATAAN VERIFIKASI</span>
    </h3>

    <p style="width: 90%; margin: 0 auto; font-size: 14px !important; text-indent: 40px !important;">
        Saya Pejabat penatausahaan keuangan {{ $skpd['nama_skpd'] }} Kota Sukabumi dengan ini menyatakan
        dengan sebenarnya bahwa :
    </p>

    <table style="border-collapse: collapse; width: 90%; margin: 0 auto; padding: 20px !important;">
        <tr>
            <td style="vertical-align: top; width: 5%;">
                1.
            </td>
            <td style="vertical-align: top; text-align: left;">
                Pembiayaan sebesar <b> Rp. {{ $info['nominal'] }} </b> digunakan untuk keperluan
                <b><i>{{ $info['keterangan'] }}</i></b> sesuai dengan DPA-SKPPD
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top; width: 5%;">
                2.
            </td>
            <td style="vertical-align: top; text-align: left;">
                Kelengkapan dokumen sudah sesuai
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top; width: 5%;">
                3.
            </td>
            <td style="vertical-align: top; text-align: left;">
                Keabsahan Dokumen pengajuan sepenuhnya adalah tanggungjawab dari PA/KPA.
            </td>
        </tr>
    </table>

    <p style="width: 90%; margin: 0 auto; font-size: 14px !important; text-indent: 40px !important;">
        Demikian Surat Penyataan ini dibuat untuk melengkapi persyaratan pengajuan SPP-LS
        Barang dan Jasa SKPD Kami.
    </p>


    <div class="tanda-tangan">
        <p style="font-size: 14px;">Sukabumi, {{ $tanggal_cetak }}</p>
        <p style="font-size: 14px;">{{ $penanda_tangan['jabatan_ppk'] }}</p>
        <br><br><br>
        <h5 style="font-size: 14px;"><u>{{ $penanda_tangan['nama_ppk'] }}</u></h5>
        <p style="font-size: 14px">NIP. {{ $penanda_tangan['nip_ppk'] }}</p>
    </div>

</body>

</html>
