<?php

namespace App\Http\Controllers;

use App\Exports\BuktiPotongExport;
use App\Exports\BuktiPotongTahunanTemplate;
use App\Exports\RekapGajiTukinExport;
use App\Models\DataGaji;
use App\Models\DataTukin;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RekapDataController extends Controller
{
    public function export(Request $request, string $format)
    {
        abort_unless(in_array($format, ['pdf', 'excel'], true), 404);

        @ini_set('memory_limit', '1024M');
        @set_time_limit(900);

        $rows = $this->filteredRows($request);
        $filename = 'REKAP-GAJI-TUKIN-' . now()->format('Ymd-His');

        if ($format === 'excel') {
            return Excel::download(new RekapGajiTukinExport($rows), $filename . '.xlsx');
        }

        $pdf = Pdf::loadView('print.rekap-data', [
            'rows' => $rows,
            'printedAt' => now()->format('d/m/Y H:i:s'),
        ]);

        // Keep DomPDF lightweight on production servers with large filtered results.
        $pdf->setOption('isRemoteEnabled', false)
            ->setOption('isPhpEnabled', false)
            ->setOption('isJavascriptEnabled', false)
            ->setOption('debugKeepTemp', false)
            ->setOption('dpi', 72)
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            static function () use ($pdf): void {
                echo $pdf->output();
            },
            $filename . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    public function buktiPotong(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, ['bulanan', 'tahunan'], true), 404);

        $headings = $jenis === 'bulanan'
            ? ['Masa Pajak', 'Nama', 'Tahun Pajak', 'Status Pegawai', 'NPWP/NIK/TIN', 'Nomor Passport', 'Status', 'Posisi', 'Sertifikat/Fasilitas', 'Kode Objek Pajak', 'Penghasilan Kotor', 'Tarif', 'ID TKU', 'Tgl Pemotongan', 'TER A', 'TER B', 'TER C']
            : ['Pemberi Kerja Selanjutnya', 'Nama', 'Masa Pajak Awal', 'Masa Pajak Akhir', 'Tahun Pajak', 'NPWP', 'NIP/NRP', 'Status PTKP', 'Posisi', 'Pangkat/Golongan', 'Kode Objek Pajak', 'Status Bukti Potong', 'Jumlah Bulan Bekerja', 'Gaji', 'Jumlah Tukin', 'Tunjangan Istri', 'Tunjangan Anak', 'Tunjangan Perbaikan Penghasilan', 'Tunjangan Struktural / Fungsional', 'Tunjangan Beras', 'Tunjangan Lain-lain', 'Penghasilan Tetap dan Teratur Lain Terpisah dari Pemb. Gaji', 'Iuran Pensiun atau Biaya THT/JHT', 'Zakat', 'Nomor Bukti Potong Sebelumnya', 'PPh Pasal 21 Yang Telah Dipotong', 'ID TKU Pemotong', 'Tanggal Pemotongan'];

        $rows = $jenis === 'tahunan'
            ? (new BuktiPotongTahunanTemplate)->rowsForPdf($request)->map(fn (array $row) => $this->annualPdfRow($row))
            : $this->buktiPotongRows($request, $jenis);

        if ($jenis === 'tahunan' && $request->boolean('pdf')) {
            $pdf = Pdf::loadView('print.bukti-potong-tahunan', [
                'rows' => $rows,
                'headings' => $headings,
                'year' => $request->integer('tahun') ?: now()->year,
                'printedAt' => now()->format('d/m/Y H:i:s'),
            ])->setPaper('a3', 'landscape');

            return response()->streamDownload(
                static fn () => print($pdf->output()),
                'BUKTI-POTONG-TAHUNAN-' . now()->format('Ymd-His') . '.pdf',
                ['Content-Type' => 'application/pdf']
            );
        }

        if ($jenis === 'tahunan') {
            $path = (new BuktiPotongTahunanTemplate)->generate($request);
            return response()->download($path, 'BUKTI-POTONG-TAHUNAN-' . now()->format('Ymd-His') . '.xlsx')->deleteFileAfterSend(true);
        }

        return Excel::download(new BuktiPotongExport($rows, $headings), 'BUKTI-POTONG-' . strtoupper($jenis) . '-' . now()->format('Ymd-His') . '.xlsx');
    }

    private function annualPdfRow(array $row): array
    {
        $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC'];
        $headings = ['Pemberi Kerja Selanjutnya', 'Nama', 'Masa Pajak Awal', 'Masa Pajak Akhir', 'Tahun Pajak', 'NPWP', 'NIP/NRP', 'Status PTKP', 'Posisi', 'Pangkat/Golongan', 'Kode Objek Pajak', 'Status Bukti Potong', 'Jumlah Bulan Bekerja', 'Gaji', 'Jumlah Tukin', 'Tunjangan Istri', 'Tunjangan Anak', 'Tunjangan Perbaikan Penghasilan', 'Tunjangan Struktural / Fungsional', 'Tunjangan Beras', 'Tunjangan Lain-lain', 'Penghasilan Tetap dan Teratur Lain Terpisah dari Pemb. Gaji', 'Iuran Pensiun atau Biaya THT/JHT', 'Zakat', 'Nomor Bukti Potong Sebelumnya', 'PPh Pasal 21 Yang Telah Dipotong', 'ID TKU Pemotong', 'Tanggal Pemotongan'];

        return collect($columns)->mapWithKeys(fn (string $column, int $index) => [$headings[$index] => $row[$column] ?? ''])->all();
    }

    private function buktiPotongRows(Request $request, string $jenis): Collection
    {
        if ($jenis === 'tahunan') {
            return collect();
        }

        $user = Auth::user();
        $rows = collect();
        foreach ([
            [DataGaji::class, 'tgl_gaji', 'nama', 'nip', 'nik', 'npwp', 'status_pernikahan', 'jumlah_gaji_dan_tunjangan'],
            [DataTukin::class, 'tgl_tukin', 'nama_pegawai', 'nip_pegawai', 'nik_pegawai', 'npwp_pegawai', 'ptkp', 'jumlah_tpp'],
        ] as [$modelClass, $dateColumn, $nameColumn, $nipColumn, $nikColumn, $npwpColumn, $statusColumn, $grossColumn]) {
            $query = $modelClass::query();
            if ($user->hasRole('Operator')) $query->where('id_skpd', $user->id_skpd);
            if ($request->filled('skpdId') && ! $user->hasRole('Operator')) $query->where('id_skpd', $request->integer('skpdId'));
            if ($request->filled('tahun')) $query->whereYear($dateColumn, $request->integer('tahun'));
            if ($request->filled('nama')) $query->where($nameColumn, 'like', '%' . $request->string('nama')->toString() . '%');
            if ($request->filled('nip')) $query->where($nipColumn, 'like', '%' . $request->string('nip')->toString() . '%');
            if ($request->string('modeBulan')->toString() === 'satu' && $request->filled('bulan')) $query->whereMonth($dateColumn, $request->integer('bulan'));

            foreach ($query->orderBy($dateColumn)->orderBy($nipColumn)->get() as $record) {
                $date = \Carbon\Carbon::parse($record->{$dateColumn});
                $key = $date->year . '-' . $date->month . '-' . (string) $record->{$nipColumn};
                if (! isset($rows[$key])) {
                    $rows[$key] = [
                        'Masa Pajak' => $date->month,
                        'Nama' => $record->{$nameColumn},
                        'Tahun Pajak' => $date->year,
                        'Status Pegawai' => 'Resident',
                        'NPWP/NIK/TIN' => $record->{$nikColumn} ?: $record->{$npwpColumn},
                        'Nomor Passport' => '',
                        'Status' => $record->{$statusColumn} ?? '',
                        'Posisi' => $record->nama_jabatan ?? '',
                        'Sertifikat/Fasilitas' => 'N/A',
                        'Kode Objek Pajak' => '21-100-01',
                        'Penghasilan Kotor' => 0,
                        'Tarif' => 0,
                        'ID TKU' => '',
                        'Tgl Pemotongan' => $record->{$dateColumn},
                        'TER A' => '', 'TER B' => '', 'TER C' => '',
                    ];
                }
                $rows[$key]['Penghasilan Kotor'] += (float) ($record->{$grossColumn} ?? 0);
            }
        }

        return $rows->sortBy(fn (array $row) => [$row['Tahun Pajak'], $row['Masa Pajak'], $row['Nama']])->values();
    }

    private function filteredRows(Request $request): Collection
    {
        $rows = collect();
        $user = Auth::user();
        $year = $request->integer('tahun') ?: now()->year;
        if ($request->string('modeBulan')->toString() === 'satu' && $request->filled('bulan')) {
            $throughMonth = $request->integer('bulan');
        } elseif ($request->filled('bulanAkhir')) {
            $throughMonth = $request->integer('bulanAkhir');
        } else {
            $throughMonth = now()->month;
        }
        $taxPaidThroughMonth = [];

        foreach ([
            [DataGaji::class, 'tgl_gaji', 'nip'],
            [DataTukin::class, 'tgl_tukin', 'nip_pegawai'],
        ] as [$taxModel, $taxDateColumn, $taxNipColumn]) {
            $taxQuery = $taxModel::query()
                ->whereYear($taxDateColumn, $year)
                ->whereMonth($taxDateColumn, '<=', $throughMonth);
            if ($user->hasRole('Operator')) {
                abort_unless($user->id_skpd, 403);
                $taxQuery->where('id_skpd', $user->id_skpd);
            } elseif ($request->filled('skpdId')) {
                $taxQuery->where('id_skpd', $request->integer('skpdId'));
            }

            foreach ($taxQuery->get([$taxNipColumn, 'potongan_pph_21'])->groupBy($taxNipColumn) as $nip => $personRecords) {
                $taxPaidThroughMonth[$nip] = ($taxPaidThroughMonth[$nip] ?? 0)
                    + (float) $personRecords->sum('potongan_pph_21');
            }
        }
        $tukinQuery = DataTukin::query()
            ->whereYear('tgl_tukin', $year)
            ->when($user->hasRole('Operator'), fn ($query) => $query->where('id_skpd', $user->id_skpd))
            ->when($request->filled('skpdId') && ! $user->hasRole('Operator'), fn ($query) => $query->where('id_skpd', $request->integer('skpdId')));
        if ($request->filled('bulanMulai')) {
            $tukinQuery->whereMonth('tgl_tukin', '>=', $request->integer('bulanMulai'));
        }
        if ($request->filled('bulanAkhir')) {
            $tukinQuery->whereMonth('tgl_tukin', '<=', $request->integer('bulanAkhir'));
        }
        $tukinByNip = $tukinQuery->get()
            ->groupBy(fn ($record) => trim((string) $record->nip_pegawai))
            ->map(function ($records) {
                // The same monthly payroll can be imported for several SKPD scopes.
                return (float) $records
                    ->groupBy(fn ($record) => \Carbon\Carbon::parse($record->tgl_tukin)->format('Y-m'))
                    ->sum(fn ($monthRecords) => (float) $monthRecords->max('jumlah_tpp'));
            });
        $ptkpByNip = DataTukin::query()
            ->when($request->filled('tahun'), fn ($query) => $query->whereYear('tgl_tukin', $request->integer('tahun')))
            ->whereNotNull('ptkp')
            ->where('ptkp', '<>', '')
            ->pluck('ptkp', 'nip_pegawai');

        foreach ([
            'Gaji' => [DataGaji::class, 'tgl_gaji', 'nama', 'nip'],
            'Tukin' => [DataTukin::class, 'tgl_tukin', 'nama_pegawai', 'nip_pegawai'],
        ] as $jenis => [$model, $dateColumn, $nameColumn, $nipColumn]) {
            if ($request->filled('jenis') && strtolower($request->string('jenis')->toString()) !== strtolower($jenis)) {
                continue;
            }

            $query = $model::query()->with('skpd');
            if ($user->hasRole('Operator')) {
                abort_unless($user->id_skpd, 403);
                $query->where('id_skpd', $user->id_skpd);
            }
            if ($request->filled('skpdId') && ! $user->hasRole('Operator')) {
                $query->where('id_skpd', $request->integer('skpdId'));
            }
            if ($request->filled('tahun')) {
                $query->whereYear($dateColumn, $request->integer('tahun'));
            }
            if ($request->filled('nama')) {
                $query->where($nameColumn, 'like', '%' . $request->string('nama')->toString() . '%');
            }
            if ($request->filled('nip')) {
                $query->where($nipColumn, 'like', '%' . $request->string('nip')->toString() . '%');
            }
            if ($request->string('modeBulan')->toString() === 'satu' && $request->filled('bulan')) {
                $query->whereMonth($dateColumn, $request->integer('bulan'));
            } elseif ($request->string('modeBulan')->toString() !== 'satu' && $request->filled('tahun')) {
                [$monthStart, $monthEnd] = $this->selectedMonthRange($request);
                $query->whereMonth($dateColumn, '>=', $monthStart)
                    ->whereMonth($dateColumn, '<=', $monthEnd);
            }

            $query
                ->with('skpd:id,nama_skpd')
                ->orderBy($dateColumn)
                ->chunk(500, function ($records) use (&$rows, $jenis, $ptkpByNip, $taxPaidThroughMonth, $tukinByNip) {
                    foreach ($records as $record) {
                        $allFields = $record->getAttributes();
                        $tax = (float) ($allFields['potongan_pph_21'] ?? 0);
                        $monthlyTax = (float) ($allFields['tunjangan_pph'] ?? 0);

                        $gajiPokok = (float) ($allFields['gaji_pokok'] ?? 0);
                        $gajiDanTunjangan = (float) ($allFields['jumlah_gaji_dan_tunjangan'] ?? 0);
                        $totalTpp = (float) ($allFields['jumlah_tpp'] ?? 0);
                        $nipValue = $allFields['nip'] ?? $allFields['nip_pegawai'] ?? '';
                        $ptkp = $allFields['ptkp'] ?? ($ptkpByNip[$nipValue] ?? '');
                        $monthlyTukin = $jenis === 'Tukin'
                            ? $totalTpp
                            : (float) ($tukinByNip[trim((string) $nipValue)] ?? 0);
                        $shared = [
                            'SKPD' => $record->skpd?->nama_skpd ?? '-',
                            'Jenis' => strtoupper($jenis),
                            'Uraian Bulan' => $this->monthDescription($allFields['tgl_gaji'] ?? $allFields['tgl_tukin'] ?? null),
                            'NIP' => $allFields['nip'] ?? $allFields['nip_pegawai'] ?? null,
                            'Nama' => $allFields['nama'] ?? $allFields['nama_pegawai'] ?? null,
                            'Nama Jabatan' => $allFields['nama_jabatan'] ?? null,
                            'PTKP' => $ptkp ?: '-',
                            'Jumlah Tukin' => $monthlyTukin,
                        ];

                        if ($jenis === 'Gaji') {
                            $fields = [
                                'Rincian Gaji Per Bulan' => $gajiPokok,
                                'Jumlah Gaji dan Tunjangan' => $gajiDanTunjangan,
                                'Pajak PPh 21' => $tax,
                                'Pajak PPh 21 Per Bulan' => $monthlyTax,
                                'Pajak PPh 21 Akumulasi' => (float) ($taxPaidThroughMonth[$nipValue] ?? 0),
                            ];
                        } else {
                            $fields = [
                                'Rincian Tukin Per Bulan' => $totalTpp,
                                'Jumlah TPP' => $totalTpp,
                                'PTKP' => $ptkp,
                                'Pajak PPh 21' => $tax,
                                'Pajak PPh 21 Per Bulan' => $monthlyTax,
                                'Pajak PPh 21 Akumulasi' => (float) ($taxPaidThroughMonth[$nipValue] ?? 0),
                            ];
                        }

                        $rows->push(array_merge($shared, $fields));
                    }
                });
        }

        return $rows->values();
    }

    private function selectedMonthRange(Request $request): array
    {
        if ($request->string('modeBulan')->toString() === 'satu' && $request->filled('bulan')) {
            $month = $request->integer('bulan');
            return [$month, $month];
        }

        $start = $request->filled('bulanMulai') ? $request->integer('bulanMulai') : 1;
        $end = $request->filled('bulanAkhir') ? $request->integer('bulanAkhir') : 12;
        if ($start > $end) {
            return [$end, $start];
        }

        return [$start, $end];
    }

    private function monthDescription(mixed $date): string
    {
        return $date ? \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('F Y') : '-';
    }

    private function labelField(string $field): string
    {
        $label = str($field)->replace('_', ' ')->title()->toString();

        return str($label)
            ->replace(['Nip', 'Nik', 'Npwp', 'Skpd', 'Tpp', 'Pph', 'Iwp', 'Asn', 'Spm', 'Sp2d'], ['NIP', 'NIK', 'NPWP', 'SKPD', 'TPP', 'PPH', 'IWP', 'ASN', 'SPM', 'SP2D'])
            ->toString();
    }
}
