<?php

namespace App\Livewire\Skpd;

use App\Helpers\MainHelper;
use App\Imports\GajiImport;
use App\Imports\TukinImport;
use App\Models\Skpd;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class ImportData extends Component
{
    use WithFileUploads;

    public ?Skpd $skpd = null;

    public $uuid;

    public $gaji_file;

    public $tukin_file;
    public string $tahun = '';
    public string $bulan = '';
    public string $periode = '';

    public function updatedPeriode($value): void
    {
        if (preg_match('/^(\d{4})-(\d{2})$/', (string) $value, $matches)) {
            $this->tahun = $matches[1];
            $this->bulan = (string) (int) $matches[2];
        } else {
            $this->tahun = '';
            $this->bulan = '';
        }
    }

    public function mount(string $uuid): void
    {
        $this->uuid = $uuid;
        $this->periode = date('Y-m');
        $this->updatedPeriode($this->periode);
        $this->tahun = (string) date('Y');
        $this->skpd = Skpd::where('uuid', $uuid)->firstOrFail();

        // Operator hanya boleh mengimpor data untuk SKPD yang terhubung ke akunnya.
        if (! Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])) {
            $this->skpd = Auth::user()->skpd()->firstOrFail();
            $this->uuid = $this->skpd->uuid;
        }
    }

    #[Layout('layouts.master')]
    public function render()
    {
        return view('livewire.skpd.import-data', [
            'skpd' => $this->skpd,
        ]);
    }

    public function importGaji()
    {
        try {
            $this->validate([
            'tahun' => 'required|integer|min:1970|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
            'gaji_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [], [
            'gaji_file' => 'File Data Gaji',
            ]);

            Excel::import(new GajiImport($this->skpd->id, (int) $this->tahun, (int) $this->bulan), $this->gaji_file);

            (new MainHelper)->doPopup(
                $this,
                'success',
                'Data gaji SKPD ' . $this->skpd->nama_skpd . ' berhasil di-import.'
            );

            $this->reset('gaji_file');
        } catch (\Throwable $th) {
            (new MainHelper)->doPopup(
                $this,
                'error',
                (new MainHelper)->importError($th, 'gaji')
            );
        }
    }

    public function importTukin()
    {
        try {
            $this->validate([
            'tahun' => 'required|integer|min:1970|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
            'tukin_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [], [
            'tukin_file' => 'File Data Tukin',
            ]);

            Excel::import(new TukinImport('', $this->skpd->id, (int) $this->tahun, (int) $this->bulan), $this->tukin_file);

            (new MainHelper)->doAlert(
                $this,
                'success',
                'Data tukin SKPD ' . $this->skpd->nama_skpd . ' berhasil di-import.'
            );

            $this->reset('tukin_file');
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert(
                $this,
                'error',
                (new MainHelper)->importError($th, 'tukin')
            );
        }
    }
}
