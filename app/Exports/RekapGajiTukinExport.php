<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class RekapGajiTukinExport implements FromCollection, ShouldAutoSize, WithHeadings, WithChunkReading
{
    public function __construct(private readonly Collection $rows)
    {
    }

    public function headings(): array
    {
        return $this->rows->isEmpty() ? [] : array_keys($this->rows->first());
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function chunkSize(): int
    {
        return 500;
    }
}
