<?php

namespace Database\Seeders;

use App\Models\Skpd;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSkpdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = [
            [
                'skpd' => 'Dinas Pendidikan Dan Kebudayaan',

                'name' => 'BP DISDIK',
                'username' => 'BP DISDIK',
                'password' => Hash::make('disdikkotasmi@'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Kesehatan',

                'name' => 'BP DINKES',
                'username' => 'BP DINKES',
                'password' => Hash::make('Dinkes41@'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Pekerjaan Umum Dan Tata Ruang',

                'name' => 'BP DPUTR',
                'username' => 'BP DPUTR',
                'password' => Hash::make('@Dputr2025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Satuan Polisi Pamong Praja dan Pemadam Kebakaran',

                'name' => 'BP SATPOLPP',
                'username' => 'BP SATPOLPP',
                'password' => Hash::make('satpolpp1950'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Penanggulangan Bencana Daerah',

                'name' => 'BP BPBD',
                'username' => 'BP BPBD',
                'password' => Hash::make('@Bpbd247'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Sosial',

                'name' => 'BP DINSOS',
                'username' => 'BP DINSOS',
                'password' => Hash::make('dinsos126'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Tenaga Kerja',

                'name' => 'BP DSNAKER',
                'username' => 'BP DSNAKER',
                'password' => Hash::make('ciaule63'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Pengendalian Penduduk Keluarga Berencana dan Pemberdayaan Perempuan Perlindungan Anak',

                'name' => 'BP DALDUKKB',
                'username' => 'BP DALDUKKB',
                'password' => Hash::make('Kenari1A'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Ketahanan Pangan, Pertanian Dan Perikanan',

                'name' => 'BP DISTAN',
                'username' => 'BP DISTAN',
                'password' => Hash::make('dakdkp32025'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Lingkungan Hidup',

                'name' => 'BP DLH ',
                'username' => 'BP DLH ',
                'password' => Hash::make('@dlh712025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Kependudukan Dan Pencatatan Sipil',

                'name' => 'BP DUKCAPIL',
                'username' => 'BP DUKCAPIL',
                'password' => Hash::make('disdukcapil3272'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Perhubungan',

                'name' => 'BP DISHUB',
                'username' => 'BP DISHUB',
                'password' => Hash::make('Dishub01!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Komunikasi Dan Informatika',

                'name' => 'BP DISKOMINFO',
                'username' => 'BP DISKOMINFO',
                'password' => Hash::make('diskominfo123*'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Koperasi, Usaha Mikro, Perindustrian, dan Perdagangan',

                'name' => 'BP DISKOPERINDAG',
                'username' => 'BP DISKOPERINDAG',
                'password' => Hash::make('Diskumindag78@'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Penanaman Modal Dan Pelayanan Terpadu Satu Pintu',

                'name' => 'BP DPMPTSP',
                'username' => 'BP DPMPTSP',
                'password' => Hash::make('mayawati@11'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Kepemudaan, Olahraga, dan Pariwisata',

                'name' => 'BP DISPORA',
                'username' => 'BP DISPORA',
                'password' => Hash::make('Dispora01'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Perpustakaan dan Arsip Daerah',

                'name' => 'BP DISPUSIP',
                'username' => 'BP DISPUSIP',
                'password' => Hash::make('Dispusip123@'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Sekretariat Daerah',

                'name' => 'BP SETDA',
                'username' => 'BP SETDA',
                'password' => Hash::make('Setda@012025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Sekretariat Dewan Perwakilan Rakyat Daerah',

                'name' => 'BP SETWAN',
                'username' => 'BP SETWAN',
                'password' => Hash::make('Setwan@102025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Perencanaan Pembangunan Daerah',

                'name' => 'BP BAPPEDA',
                'username' => 'BP BAPPEDA',
                'password' => Hash::make('Bappeda@66'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Pengelolaan Keuangan Dan Pendapatan Daerah',

                'name' => 'BP BPKPD',
                'username' => 'BP BPKPD',
                'password' => Hash::make('Bpkpd2025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Kepegawaian Dan Pengembangan Sumber Daya Manusia',

                'name' => 'BP XX',
                'username' => 'BP XX',
                'password' => Hash::make('XX'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Inspektorat Daerah',

                'name' => 'BP INSPEKTORAT ',
                'username' => 'BP INSPEKTORAT ',
                'password' => Hash::make('Itda1234#'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Cikole',

                'name' => 'BP CIKOLE',
                'username' => 'BP CIKOLE',
                'password' => Hash::make('Cikole10'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Gunung Puyuh',

                'name' => 'BP GUNPUY',
                'username' => 'BP GUNPUY',
                'password' => Hash::make('Gunpuy2025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Citamiang',

                'name' => 'BP CITAMIANG ',
                'username' => 'BP CITAMIANG ',
                'password' => Hash::make('Citamiang1!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Warudoyong',

                'name' => 'BP WARDOY',
                'username' => 'BP WARDOY',
                'password' => Hash::make('Wardoy123'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Baros',

                'name' => 'BP BAROS',
                'username' => 'BP BAROS',
                'password' => Hash::make('baros123!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Lembur Situ',

                'name' => 'BP LBST',
                'username' => 'BP LBST',
                'password' => Hash::make('Lemburisitu607'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Cibeureum',

                'name' => 'BP CIBEUREUM,',
                'username' => 'BP CIBEUREUM,',
                'password' => Hash::make('Cibeureum2025!'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Kesatuan Bangsa dan Politik',

                'name' => 'BP KESBANGPOL',
                'username' => 'BP KESBANGPOL',
                'password' => Hash::make('kesbang22'),

                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
        ];

        $verifikator = [
            [
                'skpd' => 'Dinas Pendidikan Dan Kebudayaan',

                'name' => 'PPK DISDIK',
                'username' => 'PPK DISDIK',
                'password' => Hash::make('disdikkotasmi@'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Kesehatan',

                'name' => 'PPK DINKES',
                'username' => 'PPK DINKES',
                'password' => Hash::make('Dinkes41@'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Pekerjaan Umum Dan Tata Ruang',

                'name' => 'PPK DPUTR',
                'username' => 'PPK DPUTR',
                'password' => Hash::make('@Dputr2025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Satuan Polisi Pamong Praja dan Pemadam Kebakaran',

                'name' => 'PPK SATPOLPP',
                'username' => 'PPK SATPOLPP',
                'password' => Hash::make('satpolpp1950'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Penanggulangan Bencana Daerah',

                'name' => 'PPK PPKBD',
                'username' => 'PPK PPKBD',
                'password' => Hash::make('@Bpbd247'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Sosial',

                'name' => 'PPK DINSOS',
                'username' => 'PPK DINSOS',
                'password' => Hash::make('dinsos126'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Tenaga Kerja',

                'name' => 'PPK DSNAKER',
                'username' => 'PPK DSNAKER',
                'password' => Hash::make('ciaule63'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Pengendalian Penduduk Keluarga Berencana dan Pemberdayaan Perempuan Perlindungan Anak',

                'name' => 'PPK DALDUKKB',
                'username' => 'PPK DALDUKKB',
                'password' => Hash::make('Kenari1A'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Ketahanan Pangan, Pertanian Dan Perikanan',

                'name' => 'PPK DISTAN',
                'username' => 'PPK DISTAN',
                'password' => Hash::make('dakdkp32025'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Lingkungan Hidup',

                'name' => 'PPK DLH ',
                'username' => 'PPK DLH ',
                'password' => Hash::make('@dlh712025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Kependudukan Dan Pencatatan Sipil',

                'name' => 'PPK DUKCAPIL',
                'username' => 'PPK DUKCAPIL',
                'password' => Hash::make('disdukcapil3272'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Perhubungan',

                'name' => 'PPK DISHUB',
                'username' => 'PPK DISHUB',
                'password' => Hash::make('Dishub01!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Komunikasi Dan Informatika',

                'name' => 'PPK DISKOMINFO',
                'username' => 'PPK DISKOMINFO',
                'password' => Hash::make('diskominfo123*'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Koperasi, Usaha Mikro, Perindustrian, dan Perdagangan',

                'name' => 'PPK DISKOPERINDAG',
                'username' => 'PPK DISKOPERINDAG',
                'password' => Hash::make('Diskumindag78@'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Penanaman Modal Dan Pelayanan Terpadu Satu Pintu',

                'name' => 'PPK DPMPTSP',
                'username' => 'PPK DPMPTSP',
                'password' => Hash::make('mayawati@11'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Kepemudaan, Olahraga, dan Pariwisata',

                'name' => 'PPK DISPORA',
                'username' => 'PPK DISPORA',
                'password' => Hash::make('Dispora01'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Dinas Perpustakaan dan Arsip Daerah',

                'name' => 'PPK DISPUSIP',
                'username' => 'PPK DISPUSIP',
                'password' => Hash::make('Dispusip123@'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Sekretariat Daerah',

                'name' => 'PPK SETDA',
                'username' => 'PPK SETDA',
                'password' => Hash::make('Setda@012025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Sekretariat Dewan Perwakilan Rakyat Daerah',

                'name' => 'PPK SETWAN',
                'username' => 'PPK SETWAN',
                'password' => Hash::make('Setwan@102025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Perencanaan Pembangunan Daerah',

                'name' => 'PPK BAPPEDA',
                'username' => 'PPK BAPPEDA',
                'password' => Hash::make('Bappeda@66'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Pengelolaan Keuangan Dan Pendapatan Daerah',

                'name' => 'PPK PPKKPD',
                'username' => 'PPK PPKKPD',
                'password' => Hash::make('Bpkpd2025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Kepegawaian Dan Pengembangan Sumber Daya Manusia',

                'name' => 'PPK XX',
                'username' => 'PPK XX',
                'password' => Hash::make('XX'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Inspektorat Daerah',

                'name' => 'PPK INSPEKTORAT ',
                'username' => 'PPK INSPEKTORAT ',
                'password' => Hash::make('Itda1234#'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Cikole',

                'name' => 'PPK CIKOLE',
                'username' => 'PPK CIKOLE',
                'password' => Hash::make('Cikole10'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Gunung Puyuh',

                'name' => 'PPK GUNPUY',
                'username' => 'PPK GUNPUY',
                'password' => Hash::make('Gunpuy2025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Citamiang',

                'name' => 'PPK CITAMIANG ',
                'username' => 'PPK CITAMIANG ',
                'password' => Hash::make('Citamiang1!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Warudoyong',

                'name' => 'PPK WARDOY',
                'username' => 'PPK WARDOY',
                'password' => Hash::make('Wardoy123'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Baros',

                'name' => 'PPK BAROS',
                'username' => 'PPK BAROS',
                'password' => Hash::make('baros123!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Lembur Situ',

                'name' => 'PPK LEMBURSITU',
                'username' => 'PPK LEMBURSITU',
                'password' => Hash::make('Lemburisitu607'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Kecamatan Cibeureum',

                'name' => 'PPK CIBEUREUM',
                'username' => 'PPK CIBEUREUM',
                'password' => Hash::make('Cibeureum2025!'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
            [
                'skpd' => 'Badan Kesatuan Bangsa dan Politik',

                'name' => 'PPK KESBANGPOL',
                'username' => 'PPK KESBANGPOL',
                'password' => Hash::make('kesbang22'),

                'roles' => ['Verifikator'],
                'nama_creator' => 'Generated'
            ],
        ];

        $validator = [
            [
                'skpd' => 'Badan Pengelolaan Keuangan Dan Pendapatan Daerah',

                'name' => 'M.IQBAL INAYATULLAH.,S.S.i.Apt.MAP',
                'nip' => '198503132010011011',
                'jabatan' => 'Kuasa Bendahara Umum Daerah',

                'username' => 'KBUD KOTA SUKABUMI',
                'email' => 'penatausahaankeuanganperbend21@gmail.com',
                'password' => Hash::make('ValidatorKBUD!'),
                'roles' => ['Validator'],
                'nama_creator' => 'Generated'
            ]
        ];

        // Operator
        try {
            foreach ($operator as $key => $value) {
                $roles = $value['roles'];
                $skpd = $value['skpd'];

                unset($value['roles']);
                unset($value['skpd']);

                $checkSkpd = Skpd::where('nama_skpd', '=', $skpd)->firstOrFail();

                $value['email'] = str()->slug(strtolower($value['username'])) . '@mail.com';
                $value['id_skpd'] = $checkSkpd->id;

                $data = User::where('email', '=', $value['email'])->first();
                $data = User::updateOrCreate(
                    ['email' => $value['email']],
                    $value
                );

                $data->syncRoles($roles);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        // Verifikator
        try {
            foreach ($verifikator as $key => $value) {
                $roles = $value['roles'];
                $skpd = $value['skpd'];

                unset($value['roles']);
                unset($value['skpd']);

                $checkSkpd = Skpd::where('nama_skpd', '=', $skpd)->firstOrFail();

                $value['email'] = str()->slug(strtolower($value['username'])) . '@mail.com';
                $value['id_skpd'] = $checkSkpd->id;

                $data = User::where('email', '=', $value['email'])->first();
                $data = User::updateOrCreate(
                    ['email' => $value['email']],
                    $value
                );

                $data->syncRoles($roles);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        // Validator
        try {
            foreach ($validator as $key => $value) {
                $roles = $value['roles'];
                $skpd = $value['skpd'];

                unset($value['roles']);
                unset($value['skpd']);

                $checkSkpd = Skpd::where('nama_skpd', '=', $skpd)->firstOrFail();

                $value['email'] = str()->slug(strtolower($value['username'])) . '@mail.com';
                $value['id_skpd'] = $checkSkpd->id;

                $data = User::where('email', '=', $value['email'])->first();
                $data = User::updateOrCreate(
                    ['email' => $value['email']],
                    $value
                );

                $data->syncRoles($roles);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
