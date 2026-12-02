<?php

// namespace App\Imports;

// use App\Models\DataGaji;
// use Illuminate\Support\Collection;
// use Maatwebsite\Excel\Concerns\ToCollection;
// use Maatwebsite\Excel\Concerns\WithHeadingRow;
// use Maatwebsite\Excel\Concerns\WithChunkReading;
// use Illuminate\Support\Facades\Auth;

// class GajiImport implements ToCollection, WithHeadingRow, WithChunkReading
// {
//     private function num($value)
//     {
//         if ($value === null || $value === '') {
//             return 0.0;
//         }
//         if (is_string($value)) {
//             $value = str_replace(',', '', $value);
//             $value = preg_replace('/[^\d.\-]/', '', $value);
//         }
//         return is_numeric($value) ? (float) $value : 0.0;
//     }

//     public function collection(Collection $rows)
//     {
//         // Bersihkan data lama terlebih dahulu jika diperlukan
//         DataGaji::truncate();

//         foreach ($rows as $row) {
//             // Ambil NIP sebagai kunci utama (mencari berbagai variasi header)
//             $nip = trim((string) ($row['nip_pegawai'] ?? $row['nip'] ?? $row['nip_PNS'] ?? ''));
            
//             if (empty($nip)) {
//                 continue;
//             }

//             DataGaji::create([
//                 'nip'                            => $nip,
//                 'nama'                           => trim((string) ($row['nama_pegawai'] ?? $row['nama'] ?? '')),
//                 'nik'                            => trim((string) ($row['nik_pegawai'] ?? $row['nik'] ?? '')),
//                 'npwp'                           => trim((string) ($row['npwp_pegawai'] ?? $row['npwp'] ?? '')),
//                 'tgl_lahir'                      => trim((string) ($row['tanggal_lahir_pegawai'] ?? $row['tanggal_lahir'] ?? $row['tgl_lahir'] ?? '')),
//                 'tipe_jabatan'                   => trim((string) ($row['tipe_jabatan'] ?? '')),
//                 'nama_jabatan'                   => trim((string) ($row['nama_jabatan'] ?? $row['jabatan'] ?? '')),
//                 'eselon'                         => trim((string) ($row['eselon'] ?? '')),
//                 'status_asn'                     => trim((string) ($row['status_asn'] ?? '')),
//                 'golongan'                       => trim((string) ($row['golongan'] ?? '')),
//                 'masa_kerja_golongan'            => (int) $this->num($row['masa_kerja_golongan'] ?? $row['masa_kerja'] ?? 0),
//                 'alamat'                         => trim((string) ($row['alamat'] ?? '')),
//                 'status_pernikahan'              => trim((string) ($row['status_pernikahan'] ?? '')),
                
//                 'jml_istri_suami'                => (int) $this->num($row['jumlah_istri_suami'] ?? 0),
//                 'jml_anak'                       => (int) $this->num($row['jumlah_anak'] ?? 0),
//                 'jumlah_tanggungan'              => (int) $this->num($row['jumlah_tanggungan'] ?? 0),
                
//                 'pasangan_pns'                   => trim((string) ($row['pasangan_pns'] ?? '')),
//                 'nip_pasangan'                   => trim((string) ($row['nip_pasangan'] ?? '')),
//                 'kode_bank'                      => trim((string) ($row['kode_bank'] ?? '')),
//                 'nama_bank'                      => trim((string) ($row['nama_bank'] ?? '')),
//                 'nomor_rekening_bank_pegawai'    => trim((string) ($row['nomor_rekening_bank_pegawai'] ?? $row['nomor_rekening'] ?? '')),
                
//                 // Kolom Finansial Lengkap
//                 'gaji_pokok'                     => $this->num($row['gaji_pokok'] ?? 0),
//                 'perhitungan_suami_istri'        => $this->num($row['perhitungan_suami_istri'] ?? 0),
//                 'perhitungan_anak'               => $this->num($row['perhitungan_anak'] ?? 0),
//                 'jumlah_istri_suami'             => $this->num($row['jumlah_istri_suami'] ?? 0),
//                 'jumlah_anak'                    => $this->num($row['jumlah_anak'] ?? 0),
//                 'tunjangan_keluarga'             => $this->num($row['tunjangan_keluarga'] ?? 0),
//                 'tunjangan_jabatan'              => $this->num($row['tunjangan_jabatan'] ?? 0),
//                 'tunjangan_fungsional'           => $this->num($row['tunjangan_fungsional'] ?? 0),
//                 'tunjangan_fungsional_umum'      => $this->num($row['tunjangan_fungsional_umum'] ?? 0),
//                 'tunjangan_beras'                => $this->num($row['tunjangan_beras'] ?? 0),
//                 'tunjangan_pph'                  => $this->num($row['tunjangan_pph'] ?? 0),
//                 'pembulatan_gaji'                => $this->num($row['pembulatan_gaji'] ?? 0),
//                 'iuran_jaminan_kesehatan'        => $this->num($row['iuran_jaminan_kesehatan'] ?? 0),
//                 'iuran_jaminan_kecelakaan_kerja' => $this->num($row['iuran_jaminan_kecelakaan_kerja'] ?? 0),
//                 'iuran_jaminan_kematian'         => $this->num($row['iuran_jaminan_kematian'] ?? 0),
//                 'iuran_simpanan_tapera'          => $this->num($row['iuran_simpanan_tapera'] ?? 0),
//                 'iuran_pensiun'                  => $this->num($row['iuran_pensiun'] ?? 0),
//                 'tunjangan_khusus_papua'         => $this->num($row['tunjangan_khusus_papua'] ?? 0),
//                 'tunjangan_jaminan_hari_tua'     => $this->num($row['tunjangan_jaminan_hari_tua'] ?? 0),
//                 'potongan_iwp'                   => $this->num($row['potongan_iwp'] ?? 0),
//                 'potongan_pph_21'                => $this->num($row['potongan_pph_21'] ?? 0),
//                 'zakat'                          => $this->num($row['zakat'] ?? 0),
//                 'bulog'                          => $this->num($row['bulog'] ?? 0), 
//                 'jumlah_gaji_dan_tunjangan'      => $this->num($row['jumlah_gaji_dan_tunjangan'] ?? 0),
//                 'jumlah_potongan'                => $this->num($row['jumlah_potongan'] ?? 0),
//                 'jumlah_ditransfer'              => $this->num($row['jumlah_ditransfer'] ?? 0),

//                 'tgl_gaji'                       => now()->toDateString(),
//                 'nama_creator'                   => Auth::user()->name ?? 'System',
//             ]);
//         }
//     }

//     public function chunkSize(): int
//     {
//         return 1000;
//     }
// }


namespace App\Imports;

use App\Models\DataGaji;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GajiImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public function __construct(private readonly ?int $idSkpd = null, private readonly ?int $tahun = null, private readonly ?int $bulan = null)
    {
    }

    private function num($value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = trim((string) $value);

        if ($value === '') {
            return 0.0;
        }

        $value = str_replace(
            ['Rp', 'rp', 'IDR', 'idr', ' '],
            '',
            $value
        );

        // Format Indonesia: 5.399.900,50
        if (
            str_contains($value, '.')
            && str_contains($value, ',')
        ) {
            $lastDot = strrpos($value, '.');
            $lastComma = strrpos($value, ',');

            if ($lastComma > $lastDot) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif (str_contains($value, ',')) {

            $parts = explode(',', $value);

            if (
                count($parts) === 2
                && strlen($parts[1]) <= 2
            ) {
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }

        } elseif (substr_count($value, '.') > 1) {

            $value = str_replace('.', '', $value);
        }

        $value = preg_replace(
            '/[^\d.\-]/',
            '',
            $value
        );

        return is_numeric($value)
            ? (float) $value
            : 0.0;
    }

    private function formulaValue($value, $row): float
    {
        if (!is_string($value) || !str_starts_with($value, '=')) {
            return $this->num($value);
        }

        $values = array_values($row instanceof Collection ? $row->all() : (array) $row);
        preg_match_all('/([A-Z]+)\d+/i', $value, $matches);
        $total = 0.0;

        foreach ($matches[1] as $letters) {
            $index = 0;
            foreach (str_split(strtoupper($letters)) as $letter) {
                $index = ($index * 26) + ord($letter) - 64;
            }
            $total += $this->num($values[$index - 1] ?? 0);
        }

        return $total;
    }

    private function getValue(
        $row,
        array $keys,
        $default = ''
    ) {
        foreach ($keys as $key) {

            if (
                isset($row[$key])
                && $row[$key] !== ''
                && $row[$key] !== null
            ) {
                return $row[$key];
            }
        }

        // Fallback for headers whose punctuation/case is slugged differently.
        $normalized = [];
        foreach ($keys as $key) {
            $normalized[preg_replace('/[^a-z0-9]/', '', strtolower($key))] = true;
        }

        foreach ($row as $key => $value) {
            $normalizedKey = preg_replace('/[^a-z0-9]/', '', strtolower((string) $key));
            if (isset($normalized[$normalizedKey]) && $value !== '' && $value !== null) {
                return $value;
            }
        }

        return $default;
    }

    private function normalizePeriodValue($value): ?\DateTimeInterface
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value;
        }

        if (is_numeric($value) && (float) $value > 30000 && (float) $value < 100000) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value);
            } catch (\Throwable) {
            }
        }

        $str = trim((string) $value);
        if ($str === '') {
            return null;
        }

        $months = [
            'januari' => 'January',
            'februari' => 'February',
            'pebruari' => 'February',
            'maret' => 'March',
            'april' => 'April',
            'mei' => 'May',
            'juni' => 'June',
            'juli' => 'July',
            'agustus' => 'August',
            'september' => 'September',
            'oktober' => 'October',
            'november' => 'November',
            'nopember' => 'November',
            'desember' => 'December',
            'jan' => 'Jan',
            'feb' => 'Feb',
            'peb' => 'Feb',
            'mar' => 'Mar',
            'apr' => 'Apr',
            'may' => 'May',
            'jun' => 'Jun',
            'jul' => 'Jul',
            'agu' => 'Aug',
            'agt' => 'Aug',
            'sep' => 'Sep',
            'okt' => 'Oct',
            'nov' => 'Nov',
            'nop' => 'Nov',
            'des' => 'Dec',
        ];

        $normalized = preg_replace_callback('/\b([a-zA-Z]+)\b/u', function ($matches) use ($months) {
            $lower = strtolower($matches[1]);
            return $months[$lower] ?? $matches[1];
        }, $str);

        $normalized = trim((string) preg_replace('/\s+/', ' ', str_replace(',', ' ', $normalized)));

        foreach (['!F Y', '!M Y', '!Y-m-d', '!d-m-Y', '!m-Y', '!Y-m', '!d/m/Y', '!m/d/Y', '!Y/m'] as $format) {
            $parsed = \DateTimeImmutable::createFromFormat($format, $normalized, new \DateTimeZone(config('app.timezone', 'UTC')));
            $errors = \DateTimeImmutable::getLastErrors();
            if ($parsed !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return $parsed;
            }
        }

        try {
            return \Carbon\Carbon::parse($normalized, config('app.timezone', 'UTC'))->startOfMonth();
        } catch (\Throwable) {
            return null;
        }
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            throw new \UnexpectedValueException('Kolom file Gaji tidak sesuai template.');
        }

        $firstRow = $rows->first();
        $headers = collect($firstRow->keys())->map(fn ($key) => preg_replace('/[^a-z0-9]/', '', strtolower((string) $key)))->all();
        $requiredHeaders = [
            'nippegawai', 'namapegawai', 'nikpegawai', 'npwppegawai',
            'tanggallahirpegawai', 'tipejabatan', 'namajabatan', 'eselon',
            'statusasn', 'golongan', 'masakerjagolongan', 'alamat',
            'statuspernikahan', 'jumlahistrisuami', 'jumlahanak',
            'jumlahtanggungan', 'pasanganpns', 'nippasangan', 'kodebank',
            'namabank', 'nomorrekeningbankpegawai', 'gajipokok',
            'perhitungansuamiistri', 'perhitungananak', 'tunjangankeluarga',
            'tunjanganjabatan', 'tunjanganfungsional', 'tunjanganfungsionalumum',
            'tunjanganberas', 'tunjanganpph', 'pembulatangaji',
            'iuranjaminankesehatan', 'iuranjaminankecelakaankerja',
            'iuranjaminankematian', 'iuransimpanantapera', 'iuranpensiun',
            'tunjanganjaminanharitua', 'potonganiwp', 'potonganpph21',
            'zakat', 'bulog', 'jumlahgajidantunjangan', 'jumlahpotongan',
            'jumlahditransfer',
        ];
        $requiredHeaders = array_map(fn ($header) => preg_replace('/[^a-z0-9]/', '', strtolower($header)), $requiredHeaders);
        $missing = collect($requiredHeaders)->reject(fn ($header) => in_array($header, $headers, true));
        if ($missing->isNotEmpty()) {
            throw new \UnexpectedValueException('Header file Gaji tidak sesuai template. Kolom kurang: ' . $missing->implode(', '));
        }

        $hasNip = $this->getValue($firstRow, ['nip_pegawai', 'nip', 'nip_pns'], null) !== null;
        $hasName = $this->getValue($firstRow, ['nama_pegawai', 'nama'], null) !== null;
        if (!$hasNip || !$hasName) {
            throw new \UnexpectedValueException('Kolom file Gaji tidak sesuai template.');
        }

        $hasPeriodeHeader = in_array('periode', $headers, true);
        if (! $hasPeriodeHeader) {
            throw new \UnexpectedValueException('Template Gaji belum memiliki kolom Periode. Unduh template terbaru terlebih dahulu.');
        }

        $filePeriod = null;
        foreach ($rows as $row) {
            $periodeFile = $this->getValue($row, ['periode'], null);
            if ($periodeFile === null || trim((string) $periodeFile) === '') {
                continue;
            }

            $periodeDate = $this->normalizePeriodValue($periodeFile);
            if ($periodeDate === null || $periodeDate->format('Y') < '1970' || $periodeDate->format('Y') > '2100') {
                throw new \UnexpectedValueException('Nilai kolom Periode pada template tidak valid (' . (string) $periodeFile . '). Gunakan format bulan dan tahun, contoh: Oktober 2026 atau October 2026.');
            }

            $rowPeriod = $periodeDate->format('Y-m');
            if ($filePeriod !== null && $filePeriod !== $rowPeriod) {
                throw new \UnexpectedValueException('Kolom Periode pada setiap baris harus sama.');
            }
            $filePeriod = $rowPeriod;
        }

        if ($filePeriod === null) {
            throw new \UnexpectedValueException('Kolom Periode pada template masih kosong. Isi periode bulan dan tahun sebelum mengimpor.');
        }

        if ($filePeriod !== sprintf('%04d-%02d', $this->tahun, $this->bulan)) {
            throw new \UnexpectedValueException('Periode pada template tidak sesuai dengan periode yang dipilih. Periode template: ' . $this->formatPeriod($filePeriod) . '.');
        }

        $idSkpd = $this->idSkpd ?? Auth::user()?->id_skpd;
        if (!$idSkpd) {
            throw new \RuntimeException('SKPD tidak ditemukan untuk import data gaji.');
        }

        // Setiap import menggantikan seluruh data Gaji pada SKPD terkait.
        $query = DataGaji::query();
        $query->where('id_skpd', $idSkpd);
        if ($this->tahun && $this->bulan) {
            $query->whereYear('tgl_gaji', $this->tahun)->whereMonth('tgl_gaji', $this->bulan);
        }
        $query->forceDelete();

        Log::info(
            'GajiImport::collection() BERJALAN',
            [
                'jumlah_rows' => $rows->count(),
                'row_pertama' => $rows->first(),
            ]
        );

        foreach ($rows as $row) {
            /*
             * ==========================================================
             * IDENTITAS
             * ==========================================================
             */

            $nip = trim((string) $this->getValue(
                $row,
                [
                    'nip_pegawai',
                    'nip',
                    'nip_pns',
                ],
                ''
            ));

            if ($nip === '') {
                Log::warning(
                    'Baris Excel dilewati karena NIP kosong',
                    [
                        'row' => $row,
                    ]
                );

                continue;
            }

            $data = [

                // ------------------------------------------------------
                // Identitas pegawai
                // ------------------------------------------------------

                'nip' => $nip,

                'nama' => trim((string) $this->getValue(
                    $row,
                    [
                        'nama_pegawai',
                        'nama',
                    ],
                    ''
                )),

                'nik' => trim((string) $this->getValue(
                    $row,
                    [
                        'nik_pegawai',
                        'nik',
                    ],
                    ''
                )),

                'npwp' => trim((string) $this->getValue(
                    $row,
                    [
                        'npwp_pegawai',
                        'npwp',
                    ],
                    ''
                )),

                'tgl_lahir' => trim((string) $this->getValue(
                    $row,
                    [
                        'tanggal_lahir_pegawai',
                        'tanggal_lahir',
                        'tgl_lahir',
                    ],
                    ''
                )),

                'tipe_jabatan' => trim((string) $this->getValue(
                    $row,
                    [
                        'tipe_jabatan',
                    ],
                    ''
                )),

                'nama_jabatan' => trim((string) $this->getValue(
                    $row,
                    [
                        'nama_jabatan',
                        'jabatan',
                    ],
                    ''
                )),

                'eselon' => trim((string) $this->getValue(
                    $row,
                    [
                        'eselon',
                    ],
                    ''
                )),

                'status_asn' => trim((string) $this->getValue(
                    $row,
                    [
                        'status_asn',
                    ],
                    ''
                )),

                'golongan' => trim((string) $this->getValue(
                    $row,
                    [
                        'golongan',
                    ],
                    ''
                )),

                'masa_kerja_golongan' => (int) $this->num(
                    $this->getValue(
                        $row,
                        [
                            'masa_kerja_golongan',
                            'masa_kerja',
                        ],
                        0
                    )
                ),

                'alamat' => trim((string) $this->getValue(
                    $row,
                    [
                        'alamat',
                    ],
                    ''
                )),

                'status_pernikahan' => trim((string) $this->getValue(
                    $row,
                    [
                        'status_pernikahan',
                    ],
                    ''
                )),

                // ------------------------------------------------------
                // Jumlah keluarga
                // Field database mengikuti nama header Excel.
                // ------------------------------------------------------

                'jumlah_istri_suami' => (int) $this->num(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_istri_suami',
                        ],
                        0
                    )
                ),

                'jumlah_anak' => (int) $this->num(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_anak',
                        ],
                        0
                    )
                ),

                'jumlah_tanggungan' => (int) $this->num(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_tanggungan',
                        ],
                        0
                    )
                ),

                'pasangan_pns' => trim((string) $this->getValue(
                    $row,
                    [
                        'pasangan_pns',
                    ],
                    ''
                )),

                'nip_pasangan' => trim((string) $this->getValue(
                    $row,
                    [
                        'nip_pasangan',
                    ],
                    ''
                )),

                /*
                 * ======================================================
                 * BANK
                 * ======================================================
                 */

                'kode_bank' => trim((string) $this->getValue(
                    $row,
                    [
                        'kode_bank',
                    ],
                    ''
                )),

                'nama_bank' => trim((string) $this->getValue(
                    $row,
                    [
                        'nama_bank',
                    ],
                    ''
                )),

                'nomor_rekening_bank_pegawai' => trim((string) $this->getValue(
                    $row,
                    [
                        'nomor_rekening_bank_pegawai',
                        'nomor_rekening',
                    ],
                    ''
                )),

                /*
                 * ======================================================
                 * GAJI & TUNJANGAN
                 * ======================================================
                 *
                 * Nama key di sini HARUS sama dengan nama kolom DB.
                 */

                'gaji_pokok' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'gaji_pokok',
                        ],
                        0
                    )
                ),

                'perhitungan_suami_istri' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'perhitungan_suami_istri',
                        ],
                        0
                    )
                ),

                'perhitungan_anak' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'perhitungan_anak',
                        ],
                        0
                    )
                ),

                'tunjangan_keluarga' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_keluarga',
                        ],
                        0
                    )
                ),

                'tunjangan_jabatan' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_jabatan',
                        ],
                        0
                    )
                ),

                'tunjangan_fungsional' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_fungsional',
                        ],
                        0
                    )
                ),

                'tunjangan_fungsional_umum' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_fungsional_umum',
                        ],
                        0
                    )
                ),

                'tunjangan_beras' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_beras',
                        ],
                        0
                    )
                ),

                'tunjangan_pph' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_pph',
                            'tunjangan_pph_gaji',
                            'tunjangan_p_p_h',
                            'tunjangan_pajak_penghasilan',
                        ],
                        0
                    )
                ),

                'pembulatan_gaji' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'pembulatan_gaji',
                        ],
                        0
                    )
                ),

                /*
                 * ======================================================
                 * IURAN
                 * ======================================================
                 */

                'iuran_jaminan_kesehatan' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'iuran_jaminan_kesehatan',
                        ],
                        0
                    )
                ),

                'iuran_jaminan_kecelakaan_kerja' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'iuran_jaminan_kecelakaan_kerja',
                        ],
                        0
                    )
                ),

                'iuran_jaminan_kematian' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'iuran_jaminan_kematian',
                        ],
                        0
                    )
                ),

                'iuran_simpanan_tapera' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'iuran_simpanan_tapera',
                        ],
                        0
                    )
                ),

                'iuran_pensiun' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'iuran_pensiun',
                        ],
                        0
                    )
                ),

                'tunjangan_khusus_papua' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_khusus_papua',
                        ],
                        0
                    )
                ),

                'tunjangan_jaminan_hari_tua' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_jaminan_hari_tua',
                        ],
                        0
                    )
                ),

                /*
                 * ======================================================
                 * POTONGAN
                 * ======================================================
                 */

                'potongan_iwp' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'potongan_iwp',
                        ],
                        0
                    )
                ),

                'potongan_pph_21' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'potongan_pph_21',
                        ],
                        0
                    )
                ),

                'zakat' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'zakat',
                        ],
                        0
                    )
                ),

                'bulog' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'bulog',
                        ],
                        0
                    )
                ),

                /*
                 * ======================================================
                 * TOTAL
                 * ======================================================
                 */

                'jumlah_gaji_dan_tunjangan' => $this->formulaValue(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_gaji_dan_tunjangan',
                            'jumlah_gaji_tunjangan',
                            'total_gaji_dan_tunjangan',
                        ],
                        0
                    ),
                    $row
                ),

                'jumlah_potongan' => $this->formulaValue(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_potongan',
                            'total_potongan',
                        ],
                        0
                    ),
                    $row
                ),

                'jumlah_ditransfer' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_ditransfer',
                        ],
                        0
                    )
                ),

                /*
                 * ======================================================
                 * SISTEM
                 * ======================================================
                 */

                'tgl_gaji' => sprintf('%04d-%02d-01', $this->tahun, $this->bulan),
                'id_skpd' => $idSkpd,

                'nama_creator' => Auth::user()->name ?? 'System',
            ];

            // Gunakan total yang konsisten dengan rincian komponen per pegawai.
            $incomeFields = [
                'gaji_pokok', 'perhitungan_suami_istri', 'perhitungan_anak',
                'tunjangan_keluarga', 'tunjangan_jabatan', 'tunjangan_fungsional',
                'tunjangan_fungsional_umum', 'tunjangan_beras',
                'pembulatan_gaji',
            ];
            $deductionFields = [
                'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja',
                'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun',
                'tunjangan_pph', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21',
                'zakat', 'bulog',
            ];

            $data['jumlah_gaji_dan_tunjangan'] = array_sum(array_map(
                fn (string $field): float => (float) ($data[$field] ?? 0),
                $incomeFields
            ));
            $data['jumlah_potongan'] = array_sum(array_map(
                fn (string $field): float => (float) ($data[$field] ?? 0),
                $deductionFields
            ));
            $data['jumlah_ditransfer'] =
                $data['jumlah_gaji_dan_tunjangan'] - $data['jumlah_potongan'];

            /*
             * LOG DATA SEBELUM INSERT
             */
            Log::info(
                'GajiImport - DATA SEBELUM INSERT',
                [
                    'nip' => $data['nip'],
                    'nama' => $data['nama'],
                    'gaji_pokok' => $data['gaji_pokok'],
                    'perhitungan_suami_istri' =>
                        $data['perhitungan_suami_istri'],
                    'perhitungan_anak' =>
                        $data['perhitungan_anak'],
                    'tunjangan_keluarga' =>
                        $data['tunjangan_keluarga'],
                    'tunjangan_jabatan' =>
                        $data['tunjangan_jabatan'],
                    'iuran_jaminan_kesehatan' =>
                        $data['iuran_jaminan_kesehatan'],
                    'iuran_jaminan_kecelakaan_kerja' =>
                        $data['iuran_jaminan_kecelakaan_kerja'],
                    'iuran_jaminan_kematian' =>
                        $data['iuran_jaminan_kematian'],
                    'jumlah_gaji_dan_tunjangan' =>
                        $data['jumlah_gaji_dan_tunjangan'],
                    'jumlah_potongan' =>
                        $data['jumlah_potongan'],
                    'jumlah_ditransfer' =>
                        $data['jumlah_ditransfer'],
                ]
            );

            DataGaji::create($data);
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    private function formatPeriod(string $period): string
    {
        return \Illuminate\Support\Carbon::createFromFormat('!Y-m', $period)->locale('id')->translatedFormat('F Y');
    }
}