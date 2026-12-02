<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPengajuanExport implements FromCollection, ShouldAutoSize, WithEvents, WithStyles
{
    public function __construct(
        private readonly Collection $rows,
        private readonly string $namaSkpd,
    ) {
    }

    public function collection(): Collection
    {
        $result = collect([
            ['Laporan Realisasi Pengeluaran'],
            [$this->namaSkpd],
            [],
            ['No.', 'Tanggal', 'SKPD', 'Sumber Dana', 'Sub Kegiatan', 'Metode Pengajuan', 'No SPM', 'No SP2D', 'Uang Keluar (Rp)', 'Status'],
        ]);

        foreach ($this->rows as $index => $row) {
            $result->push([
                $index + 1,
                $row['tanggal'] ? date('d-m-Y', strtotime($row['tanggal'])) : '',
                $row['skpd'],
                $row['sumber_dana'],
                $row['sub_kegiatan'],
                $row['metode_pengajuan'],
                $row['nomor_spm'],
                $row['nomor_sp2d'],
                $row['nominal'],
                $row['status'],
            ]);
        }

        $result->push(['Jumlah', '', '', '', '', '', '', '', $this->rows->sum('nominal'), '']);

        return $result;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DCE6F1']]],
            $this->rows->count() + 5 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $sheet->mergeCells('A1:J1');
                $sheet->mergeCells('A2:J2');
                $sheet->getStyle('A1:J' . ($this->rows->count() + 5))->getBorders()->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle('I5:I' . ($this->rows->count() + 5))->getNumberFormat()
                    ->setFormatCode('#,##0.00');
                $sheet->freezePane('A5');
                $sheet->setAutoFilter('A4:J' . ($this->rows->count() + 4));
            },
        ];
    }
}
