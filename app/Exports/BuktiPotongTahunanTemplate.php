<?php

namespace App\Exports;

use App\Models\DataGaji;
use App\Models\DataTukin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class BuktiPotongTahunanTemplate
{
    private const FIRST_DATA_ROW = 4;

    public function generate(Request $request): string
    {
        $rows = $this->rows($request);
        $template = base_path('Bukti Pemotongan Pegawai Akhir Tahun BPA2 ( Si Adik ) (1).xlsx');
        $book = IOFactory::load($template);
        $sheet = $book->getSheetByName('DATA') ?? $book->getActiveSheet();
        $sheet->insertNewColumnBefore('P', 1);
        $sheet->getCell('P3')->setValue('Jumlah Tukin');

        $rowStyles = [];
        $rowHeight = $sheet->getRowDimension(self::FIRST_DATA_ROW)->getRowHeight();
        foreach (range(1, 29) as $column) {
            $coordinate = $sheet->getCellByColumnAndRow($column, self::FIRST_DATA_ROW)->getCoordinate();
            $rowStyles[$coordinate] = clone $sheet->getStyle($coordinate);
        }

        $highestRow = $sheet->getHighestRow();
        if ($highestRow > self::FIRST_DATA_ROW) {
            $sheet->removeRow(self::FIRST_DATA_ROW + 1, $highestRow - self::FIRST_DATA_ROW);
        }

        foreach ($rows as $index => $data) {
            $row = self::FIRST_DATA_ROW + $index;
            if ($row > self::FIRST_DATA_ROW) {
                $sheet->insertNewRowBefore($row, 1);
                foreach (range(1, 29) as $column) {
                    $source = $sheet->getCellByColumnAndRow($column, self::FIRST_DATA_ROW)->getCoordinate();
                    $target = $sheet->getCellByColumnAndRow($column, $row)->getCoordinate();
                    $sheet->duplicateStyle($rowStyles[$source], $target);
                }
                $sheet->getRowDimension($row)->setRowHeight($rowHeight);
            }

            foreach ($data as $column => $value) {
                $coordinate = $column . $row;
                if (in_array($column, ['G', 'H', 'AB'], true)) {
                    $sheet->setCellValueExplicit($coordinate, (string) $value, DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($coordinate, $value);
                }
            }
        }

        $lastRow = max(self::FIRST_DATA_ROW, self::FIRST_DATA_ROW + $rows->count() - 1);
        $sheet->getStyle('D4:F' . $lastRow)->getNumberFormat()->setFormatCode('0');
        $sheet->getStyle('G4:H' . $lastRow)->getNumberFormat()->setFormatCode('@');
        $sheet->getStyle('N4:N' . $lastRow)->getNumberFormat()->setFormatCode('0');
        $sheet->getStyle('AA4:AA' . $lastRow)->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');
        foreach (range(self::FIRST_DATA_ROW, $lastRow) as $row) {
            // Force monetary fields to numeric format so Excel does not display them as dates.
            $sheet->getStyle('O' . $row . ':Z' . $row)
                ->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');
        }
        $sheet->getStyle('AC4:AC' . $lastRow)->getNumberFormat()->setFormatCode('dd/mm/yyyy');
        foreach (['C' => 32, 'I' => 14, 'J' => 24, 'K' => 16, 'L' => 16, 'M' => 18, 'N' => 14, 'O' => 18, 'P' => 18, 'Q' => 18, 'R' => 22, 'S' => 22, 'T' => 18, 'U' => 18, 'V' => 26, 'W' => 22, 'X' => 16, 'Y' => 24, 'Z' => 22, 'AA' => 26, 'AB' => 18] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $path = tempnam(sys_get_temp_dir(), 'bukti-potong-tahunan-') . '.xlsx';
        IOFactory::createWriter($book, 'Xlsx')->save($path);

        return $path;
    }

    public function rowsForPdf(Request $request): Collection
    {
        return $this->rows($request);
    }

    private function rows(Request $request): Collection
    {
        $user = Auth::user();
        $year = $request->integer('tahun') ?: now()->year;
        $grouped = collect();

        $gaji = $this->query(DataGaji::query(), 'tgl_gaji', $request, $user)->get();
        foreach ($gaji as $record) {
            $key = (string) $record->nip;
            $item = $grouped->get($key) ?? $this->blank($record->nip, $record->nama);
            $date = Carbon::parse($record->tgl_gaji);
            $item['nik'] = $this->taxIdentifier($record->nik, $record->npwp, $item['nik']);
            $item['status'] = $item['status'] ?: ($record->ptkp ?? '');
            $item['position'] = $item['position'] ?: ($record->nama_jabatan ?? '');
            $item['rank'] = $item['rank'] ?: ($record->golongan ?? '');
            $item['start'] = min($item['start'], $date->month);
            $item['end'] = max($item['end'], $date->month);
            $item['salary'] += (float) $record->gaji_pokok;
            $item['wife'] += (float) $record->perhitungan_suami_istri;
            $item['child'] += (float) $record->perhitungan_anak;
            $item['improvement'] += (float) $record->pembulatan_gaji;
            $item['structural'] += (float) $record->tunjangan_jabatan + (float) $record->tunjangan_fungsional;
            $item['rice'] += (float) $record->tunjangan_beras;
            $item['other_benefit'] += (float) ($record->tunjangan_khusus_papua + $record->tunjangan_fungsional_umum + $record->tunjangan_keluarga + $record->tunjangan_pph + $record->tunjangan_jaminan_hari_tua);
            $item['pension'] += (float) $record->iuran_pensiun;
            $item['zakat'] += (float) $record->zakat;
            $item['pph21'] += (float) $record->potongan_pph_21;
            $item['months'][$date->format('Y-m')] = true;
            $grouped->put($key, $item);
        }

        $tukin = $this->query(DataTukin::query(), 'tgl_tukin', $request, $user)->get();
        foreach ($tukin as $record) {
            $key = (string) $record->nip_pegawai;
            $item = $grouped->get($key) ?? $this->blank($record->nip_pegawai, $record->nama_pegawai);
            $date = Carbon::parse($record->tgl_tukin);
            $item['nik'] = $this->taxIdentifier($record->nik_pegawai, $record->npwp_pegawai, $item['nik']);
            $item['status'] = $record->ptkp ?: $item['status'];
            $item['position'] = $item['position'] ?: ($record->nama_jabatan ?? '');
            $item['rank'] = $item['rank'] ?: ($record->golongan ?? '');
            $item['start'] = min($item['start'], $date->month);
            $item['end'] = max($item['end'], $date->month);
            $item['tukin'] += (float) $record->jumlah_tpp;
            $item['other_regular_income'] += (float) ($record->tpp_beban_kerja + $record->tpp_tempat_bertugas + $record->tpp_kondisi_kerja + $record->tpp_kelangkaan_profesi + $record->tpp_prestasi_kerja + $record->tunjangan_pph + $record->tunjangan_jaminan_hari_tua);
            $item['pension'] += (float) $record->iuran_pensiun;
            $item['zakat'] += (float) $record->zakat;
            $item['pph21'] += (float) $record->potongan_pph_21;
            $item['months'][$date->format('Y-m')] = true;
            $grouped->put($key, $item);
        }

        return $grouped->sortBy('name')->map(function (array $item) use ($year) {
            $monthsWorked = count($item['months']);

            return [
                'B' => 'No',
                'C' => $item['name'],
                'D' => $item['start'],
                'E' => $item['end'],
                'F' => $year,
                'G' => $item['nik'],
                'H' => $item['nip'],
                'I' => $this->normalizePtkp($item['status']),
                'J' => $item['position'], 
                'K' => $item['rank'],
                'L' => '21-100-01',
                'M' => $monthsWorked === 12 ? 'Annualized' : 'PartialYear',
                'N' => $monthsWorked,
                'O' => $item['salary'],
                'P' => $item['tukin'],
                'Q' => $item['wife'],
                'R' => $item['child'],
                'S' => $item['improvement'],
                'T' => $item['structural'],
                'U' => $item['rice'],
                'V' => $item['other_benefit'],
                'W' => $item['other_regular_income'],
                'X' => $item['pension'],
                'Y' => $item['zakat'],
                'Z' => '',
                'AA' => $item['pph21'],
                'AB' => '',
                'AC' => Date::PHPToExcel(now()),
            ];
        })->values();
    }

    private function normalizePtkp(?string $status): string
    {
        $status = trim((string) $status);

        // Preserve PTKP values already supplied in the expected format.
        if (preg_match('/^(TK|K)\\s*\\/\\s*[0-3]$/i', $status, $matches)) {
            return strtoupper($matches[1]) . '/' . substr($status, -1);
        }

        return $status !== '' ? $status : '';
    }

    private function taxIdentifier(?string $nik, ?string $npwp, ?string $current): string
    {
        return trim((string) ($nik ?: $npwp ?: $current ?: ''));
    }

    private function query($query, string $date, Request $request, $user)
    {
        if ($user->hasRole('Operator')) {
            $query->where('id_skpd', $user->id_skpd);
        }
        if ($request->filled('skpdId') && ! $user->hasRole('Operator')) {
            $query->where('id_skpd', $request->integer('skpdId'));
        }
        $query->whereYear($date, $request->integer('tahun') ?: now()->year);

        if ($request->filled('nama')) {
            $nameColumn = $date === 'tgl_gaji' ? 'nama' : 'nama_pegawai';
            $query->where($nameColumn, 'like', '%' . $request->string('nama')->toString() . '%');
        }
        if ($request->filled('nip')) {
            $nipColumn = $date === 'tgl_gaji' ? 'nip' : 'nip_pegawai';
            $query->where($nipColumn, 'like', '%' . $request->string('nip')->toString() . '%');
        }

        return $query;
    }

    private function blank(string $nip, string $name): array
    {
        return [
            'nip' => $nip,
            'name' => $name,
            'nik' => '',
            'status' => '',
            'married' => false,
            'children' => 0,
            'position' => '',
            'rank' => '',
            'start' => 12,
            'end' => 1,
            'salary' => 0,
            'tukin' => 0,
            'wife' => 0,
            'child' => 0,
            'improvement' => 0,
            'structural' => 0,
            'rice' => 0,
            'other_benefit' => 0,
            'other_regular_income' => 0,
            'pension' => 0,
            'zakat' => 0,
            'pph21' => 0,
            'months' => [],
        ];
    }
}
