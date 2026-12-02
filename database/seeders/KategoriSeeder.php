<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     */
    public function run(): void
    {
        // TRICK: Gunakan DB::connection('mysql_monet') agar data masuk ke DB Si Monet
        DB::connection('mysql')->table('kategori')->insert([
            [
                'id' => 1,
                'kategori' => '-',
                'jenis' => 'Pemasukan',
                'dinas' => '-',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 2,
                'kategori' => 'Surat Tanda Setor',
                'jenis' => 'Pemasukan',
                'dinas' => 'Surat Tanda Setor',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 30,
                'kategori' => null,
                'jenis' => 'dinas',
                'dinas' => 'DINAS KETAHANAN PANGAN DAN PERIKANAN',
                'created_at' => '2025-05-06 14:00:07',
                'updated_at' => '2025-05-06 15:56:06',
            ],
            [
                'id' => 31,
                'kategori' => null,
                'jenis' => 'dinas',
                'dinas' => 'SATPOLPP Dan DAMKAR',
                'created_at' => '2025-05-06 14:09:46',
                'updated_at' => '2025-05-06 15:59:14',
            ],
            [
                'id' => 37,
                'kategori' => 'KELURAHAN BAROS',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN BAROS',
                'created_at' => '2025-05-14 14:10:05',
                'updated_at' => '2025-05-14 14:10:05',
            ],
            [
                'id' => 38,
                'kategori' => 'KELURAHAN JAYARAKSA',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN JAYARAKSA',
                'created_at' => '2025-05-14 21:06:10',
                'updated_at' => '2025-05-14 21:06:10',
            ],
            [
                'id' => 39,
                'kategori' => 'KELURAHAN SUDAJAYAHILIR',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN SUDAJAYAHILIR',
                'created_at' => '2025-05-14 21:07:19',
                'updated_at' => '2025-05-14 21:07:19',
            ],
            [
                'id' => 40,
                'kategori' => 'KELURAHAN JAYAMEKAR',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN JAYAMEKAR',
                'created_at' => '2025-05-14 21:07:32',
                'updated_at' => '2025-05-14 21:07:32',
            ],
            [
                'id' => 41,
                'kategori' => 'KECAMATAN LEMBURSITU',
                'jenis' => 'dinas',
                'dinas' => 'KECAMATAN LEMBURSITU',
                'created_at' => '2025-05-14 21:07:51',
                'updated_at' => '2025-05-14 21:07:51',
            ],
            [
                'id' => 42,
                'kategori' => 'KELURAHAN SITUMEKAR',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN SITUMEKAR',
                'created_at' => '2025-05-14 21:08:07',
                'updated_at' => '2025-05-14 21:08:07',
            ],
            [
                'id' => 43,
                'kategori' => 'KELURAHAN CIKUNDUL',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN CIKUNDUL',
                'created_at' => '2025-05-14 21:08:17',
                'updated_at' => '2025-05-14 21:08:17',
            ],
            [
                'id' => 44,
                'kategori' => 'KELURAHAN CIPANENGAH',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN CIPANENGAH',
                'created_at' => '2025-05-14 21:08:25',
                'updated_at' => '2025-05-14 21:08:25',
            ],
            [
                'id' => 45,
                'kategori' => 'KELURAHAN SINDANGSARI',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN SINDANGSARI',
                'created_at' => '2025-05-14 21:08:32',
                'updated_at' => '2025-05-14 21:08:32',
            ],
            [
                'id' => 46,
                'kategori' => 'KELURAHAN LEMBURSITU',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN LEMBURSITU',
                'created_at' => '2025-05-14 21:08:40',
                'updated_at' => '2025-05-14 21:08:40',
            ],
            [
                'id' => 47,
                'kategori' => 'KELURAHAN BABAKAN',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN BABAKAN',
                'created_at' => '2025-05-14 21:08:48',
                'updated_at' => '2025-05-14 21:08:48',
            ],
            [
                'id' => 48,
                'kategori' => 'KELURAHAN CIBEUREUM HILIR',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN CIBEUREUM HILIR',
                'created_at' => '2025-05-14 21:08:59',
                'updated_at' => '2025-05-14 21:08:59',
            ],
            [
                'id' => 49,
                'kategori' => 'KELURAHAN SINDANGPALAY',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN SINDANGPALAY',
                'created_at' => '2025-05-14 21:09:09',
                'updated_at' => '2025-05-14 21:09:09',
            ],
            [
                'id' => 50,
                'kategori' => 'KELURAHAN LIMUSNUNGGAL',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN LIMUSNUNGGAL',
                'created_at' => '2025-05-14 21:09:31',
                'updated_at' => '2025-05-14 21:09:31',
            ],
            [
                'id' => 51,
                'kategori' => 'KELURAHAN KEBONJATI',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN KEBONJATI',
                'created_at' => '2025-05-14 21:09:44',
                'updated_at' => '2025-05-14 21:09:44',
            ],
            [
                'id' => 52,
                'kategori' => 'KELURAHAN GUNUNGPARANG',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN GUNUNGPARANG',
                'created_at' => '2025-05-14 21:09:52',
                'updated_at' => '2025-05-14 21:09:52',
            ],
            [
                'id' => 53,
                'kategori' => 'KELURAHAN CISARUA',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN CISARUA',
                'created_at' => '2025-05-14 21:09:58',
                'updated_at' => '2025-05-14 21:09:58',
            ],
            [
                'id' => 54,
                'kategori' => 'KELURAHAN SELABATU',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN SELABATU',
                'created_at' => '2025-05-14 21:10:06',
                'updated_at' => '2025-05-14 21:10:06',
            ],
            [
                'id' => 55,
                'kategori' => 'KELURAHAN SUBANGJAYA',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN SUBANGJAYA',
                'created_at' => '2025-05-14 21:10:20',
                'updated_at' => '2025-05-14 21:10:20',
            ],
            [
                'id' => 56,
                'kategori' => 'KELURAHAN CIKOLE',
                'jenis' => 'dinas',
                'dinas' => 'KELURAHAN CIKOLE',
                'created_at' => '2025-05-14 21:10:29',
                'updated_at' => '2025-05-14 21:10:29',
            ],
        ]);
    }
}