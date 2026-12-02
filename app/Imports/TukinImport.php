<?php

namespace App\Imports;

use App\Models\DataTukin;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class TukinImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    protected $filename;
    protected $tglTukin;
    protected ?int $idSkpd;
    protected ?int $tahun;
    protected ?int $bulan;

    public function __construct($filename = '', ?int $idSkpd = null, ?int $tahun = null, ?int $bulan = null)
    {
        $this->filename = $filename;
        $this->idSkpd = $idSkpd;
        $this->tahun = $tahun;
        $this->bulan = $bulan;
        if ($tahun && $bulan) {
            $this->tglTukin = Carbon::create($tahun, $bulan, 1)->format('Y-m-d');
        } elseif ($filename && preg_match('/([A-Z]+)\s+(\d{4})/i', $filename, $match)) {
            $parsed = $this->normalizePeriodValue($match[1] . ' ' . $match[2]);
            $this->tglTukin = $parsed ? $parsed->format('Y-m-d') : now()->startOfMonth()->format('Y-m-d');
        } else {
            $this->tglTukin = now()->startOfMonth()->format('Y-m-d');
        }
    }

    private function normalizePeriodValue($value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value)->startOfMonth();
        }

        if (is_numeric($value) && (float) $value > 30000 && (float) $value < 100000) {
            try {
                $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value);
                return Carbon::instance($excelDate)->startOfMonth();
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
            $parsed = \DateTimeImmutable::createFromFormat($format, $normalized);
            $errors = \DateTimeImmutable::getLastErrors();
            if ($parsed !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return Carbon::instance($parsed)->startOfMonth();
            }
        }

        try {
            return Carbon::parse($normalized, config('app.timezone', 'UTC'))->startOfMonth();
        } catch (\Throwable) {
            return null;
        }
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

        // Resolve referenced formula cells recursively. The total columns in
        // the template are formulas, so casting the formula string directly
        // would produce incorrect values such as -2.
        $resolve = function (string $letters) use (&$resolve, $values): float {
            $index = $this->columnLetterToIndex($letters);
            $cell = $values[$index] ?? 0;

            if (is_string($cell) && str_starts_with($cell, '=')) {
                return $this->formulaValue($cell, $values);
            }

            return $this->num($cell);
        };

        // Handle formula pengurangan sederhana misal =AF2-AG2.
        if (preg_match('/^=([A-Z]+)\d+\s*-\s*([A-Z]+)\d+$/i', $value, $subMatches)) {
            return $resolve($subMatches[1]) - $resolve($subMatches[2]);
        }

        preg_match_all('/([A-Z]+)\d+/i', $value, $matches);
        $total = 0.0;

        foreach ($matches[1] as $letters) {
            $total += $resolve($letters);
        }

        return $total;
    }

    private function columnLetterToIndex(string $letters): int
    {
        $index = 0;
        foreach (str_split(strtoupper($letters)) as $letter) {
            $index = ($index * 26) + ord($letter) - 64;
        }
        return $index - 1;
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                // ignore
            }
        }

        if (is_string($value)) {
            $value = trim($value);
            if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $value, $m)) {
                return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return $value;
            }
            try {
                return Carbon::parse($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return $value;
            }
        }

        return (string) $value;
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

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            throw new \UnexpectedValueException('Kolom file Tukin tidak sesuai template.');
        }

        $firstRow = $rows->first();
        $headers = collect($firstRow->keys())->map(fn ($key) => preg_replace('/[^a-z0-9]/', '', strtolower((string) $key)))->all();
        $requiredHeaders = [
            'nippegawai', 'namapegawai', 'nikpegawai', 'npwppegawai',
            'tanggallahirpegawai', 'tipejabatan', 'namajabatan', 'eselon',
            'statusasn', 'golongan', 'masakerjagolongan', 'ptkp',
            'kategoritarifefektifpajak', 'alamat', 'kodebank', 'namabank',
            'nomorrekeningbankpegawai', 'tppbebankerja', 'tpptempatbertugas',
            'tppkondisikerja', 'tppkelangkaanprofesi', 'tppprestasikerja',
            'iuranjaminankesehatan', 'iuranjaminankecelakaankerja',
            'iuranjaminankematian', 'iuransimpanantapera', 'iuranpensiun',
            'tunjanganjaminanharitua', 'potonganiwp', 'potonganpph21',
            'zakat', 'bulog', 'jumlahtpp', 'jumlahpotongan', 'jumlahditransfer',
        ];
        $missing = collect($requiredHeaders)->reject(fn ($header) => in_array($header, $headers, true));
        if ($missing->isNotEmpty()) {
            throw new \UnexpectedValueException('Header file Tukin tidak sesuai template. Kolom kurang: ' . $missing->implode(', '));
        }

        $hasNip = $this->getValue($firstRow, ['nip_pegawai', 'nip', 'nip_pns'], null) !== null;
        $hasName = $this->getValue($firstRow, ['nama_pegawai', 'nama'], null) !== null;
        if (!$hasNip || !$hasName) {
            throw new \UnexpectedValueException('Kolom file Tukin tidak sesuai template.');
        }

        // Template resmi dapat memakai periode dari form import, tanpa kolom Periode
        // di baris header. Jika kolom tersedia, nilainya tetap divalidasi per baris.
        $hasPeriodeHeader = in_array('periode', $headers, true);
        $filePeriod = $hasPeriodeHeader ? null : sprintf('%04d-%02d', $this->tahun, $this->bulan);
        foreach ($rows as $row) {
            $periodValue = $hasPeriodeHeader ? $this->getValue($row, ['periode'], '') : '';
            if ($periodValue === '' || $periodValue === null) {
                continue;
            }

            $periodDate = $this->normalizePeriodValue($periodValue);
            if ($periodDate === null) {
                throw new \UnexpectedValueException('Nilai kolom Periode pada template Tukin tidak valid (' . (string) $periodValue . '). Contoh format: Oktober 2026 atau October 2026.');
            }

            $rowPeriod = $periodDate->format('Y-m');
            if ($filePeriod !== null && $filePeriod !== $rowPeriod) {
                throw new \UnexpectedValueException('Kolom Periode pada setiap baris file Tukin harus sama.');
            }
            $filePeriod = $rowPeriod;
        }

        if ($filePeriod === null) {
            throw new \UnexpectedValueException('Kolom Periode pada template Tukin masih kosong. Isi periode bulan dan tahun sebelum mengimpor.');
        }

        if ($this->tahun === null || $this->bulan === null || $filePeriod !== sprintf('%04d-%02d', $this->tahun, $this->bulan)) {
            $periodLabel = Carbon::createFromFormat('!Y-m', $filePeriod)->locale('id')->translatedFormat('F Y');
            throw new \UnexpectedValueException('Periode pada template Tukin (' . $periodLabel . ') tidak sesuai dengan periode yang dipilih di form.');
        }

        $idSkpd = $this->idSkpd ?? Auth::user()?->id_skpd;
        if (!$idSkpd) {
            throw new \RuntimeException('SKPD tidak ditemukan untuk import data tukin.');
        }

        // Setiap import menggantikan seluruh data Tukin pada SKPD terkait.
        $query = DataTukin::query();
        $query->where('id_skpd', $idSkpd);
        if ($this->tahun && $this->bulan) {
            $query->whereYear('tgl_tukin', $this->tahun)->whereMonth('tgl_tukin', $this->bulan);
        }
        $query->forceDelete();

        Log::info(
            'TukinImport::collection() BERJALAN',
            [
                'jumlah_rows' => $rows->count(),
                'row_pertama' => $rows->first(),
            ]
        );

        foreach ($rows as $row) {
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
                    'Baris Excel Tukin dilewati karena NIP kosong',
                    [
                        'row' => $row,
                    ]
                );
                continue;
            }

            $rawTglLahir = $this->getValue(
                $row,
                [
                    'tanggal_lahir_pegawai',
                    'tanggal_lahir',
                    'tgl_lahir',
                ],
                ''
            );

            $data = [
                'tgl_tukin' => $this->tglTukin,
                'nip_pegawai' => $nip,
                'nama_pegawai' => trim((string) $this->getValue(
                    $row,
                    [
                        'nama_pegawai',
                        'nama',
                    ],
                    ''
                )),
                'nik_pegawai' => trim((string) $this->getValue(
                    $row,
                    [
                        'nik_pegawai',
                        'nik',
                    ],
                    ''
                )),
                'npwp_pegawai' => trim((string) $this->getValue(
                    $row,
                    [
                        'npwp_pegawai',
                        'npwp',
                    ],
                    ''
                )),
                'tanggal_lahir_pegawai' => $this->parseDate($rawTglLahir),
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
                'ptkp' => trim((string) $this->getValue($row, ['ptkp'], '')),
                'kategori_tarif_efektif_pajak' => trim((string) $this->getValue($row, ['kategori_tarif_efektif_pajak', 'kategori_tarif_pajak'], '')),
                'alamat' => trim((string) $this->getValue(
                    $row,
                    [
                        'alamat',
                    ],
                    ''
                )),

                // Bank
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

                // Rincian TPP / Tukin (Nominal)
                'tpp_beban_kerja' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tpp_beban_kerja',
                        ],
                        0
                    )
                ),
                'tpp_tempat_bertugas' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tpp_tempat_bertugas',
                        ],
                        0
                    )
                ),
                'tpp_kondisi_kerja' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tpp_kondisi_kerja',
                        ],
                        0
                    )
                ),
                'tpp_kelangkaan_profesi' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tpp_kelangkaan_profesi',
                        ],
                        0
                    )
                ),
                'tpp_prestasi_kerja' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tpp_prestasi_kerja',
                        ],
                        0
                    )
                ),
                // FormTemplateTPP terbaru tidak memiliki kolom Tunjangan PPh.
                // Kolom Ptkp dan Kategori Tarif Efektif Pajak berada di posisi
                // ini, sehingga jangan membaca nilai iuran sebagai tunjangan.
                'tunjangan_pph' => 0,

                // POTONGAN & IURAN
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
                'tunjangan_jaminan_hari_tua' => $this->num(
                    $this->getValue(
                        $row,
                        [
                            'tunjangan_jaminan_hari_tua',
                        ],
                        0
                    )
                ),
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

                // TOTAL
                'jumlah_tpp' => $this->formulaValue(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_tpp',
                            'total_tpp',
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
                'jumlah_ditransfer' => $this->formulaValue(
                    $this->getValue(
                        $row,
                        [
                            'jumlah_ditransfer',
                            'total_ditransfer',
                        ],
                        0
                    ),
                    $row
                ),

                'id_skpd' => $idSkpd,
                'nama_creator' => Auth::user()->name ?? 'System',
            ];

            // Hitung ulang total setiap pegawai dari komponen yang tersimpan.
            $incomeFields = [
                'tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja',
                'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja',
                // Pada template TPP, Iuran Jaminan Kesehatan ikut masuk ke
                // formula Jumlah TPP, sekaligus tetap tercatat sebagai potongan.
                'iuran_jaminan_kesehatan',
            ];
            $deductionFields = [
                'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja',
                'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun',
                'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21',
                'zakat', 'bulog',
            ];

            $data['jumlah_tpp'] = array_sum(array_map(
                fn (string $field): float => (float) ($data[$field] ?? 0),
                $incomeFields
            ));
            $data['jumlah_potongan'] = array_sum(array_map(
                fn (string $field): float => (float) ($data[$field] ?? 0),
                $deductionFields
            ));
            $data['jumlah_ditransfer'] =
                $data['jumlah_tpp'] - $data['jumlah_potongan'];

            Log::info(
                'TukinImport - DATA SEBELUM INSERT',
                [
                    'nip' => $data['nip_pegawai'],
                    'nama' => $data['nama_pegawai'],
                    'jumlah_tpp' => $data['jumlah_tpp'],
                    'jumlah_potongan' => $data['jumlah_potongan'],
                    'jumlah_ditransfer' => $data['jumlah_ditransfer'],
                ]
            );

            DataTukin::create($data);
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}