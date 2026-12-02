<?php

namespace App\Livewire\ImportTukin;

use App\Helpers\MainHelper;
use App\Imports\TukinImport;
use App\Models\DataTukin;
use App\Models\Skpd;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class SkpdDetail extends Component
{
    use WithFileUploads, WithPagination;

    public Skpd $skpd;
    public $file;
    public $editId;
    public $detailId = null;
    public $detailData = null;
    public $deleteId = null;
    public $deleteName = null;
    public array $state = [];
    public string $tahun = '';
    public string $bulan = ''; 
    public string $periode = '';
    public string $searchPegawai = '';
    public string $importPopupType = '';
    public string $importPopupMessage = '';

    private function periodeBolehDiimpor(): bool
    {
        return preg_match('/^(\d{4})-(\d{2})$/', $this->periode)
            && $this->periode <= now()->format('Y-m');
    }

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
        $this->skpd = Skpd::where('uuid', $uuid)->firstOrFail();

        if (! Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])) {
            $this->skpd = Auth::user()->skpd()->firstOrFail();
        }

        // Tampilkan data tukin bulan Januari sebagai tampilan awal.
        $this->periode = now()->startOfYear()->format('Y-m');
        $this->updatedPeriode($this->periode);
    }

    public function doImport(): void
    {
        $this->importPopupType = '';
        $this->importPopupMessage = '';
        try {
            if (! $this->periodeBolehDiimpor()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'periode' => 'Periode Tukin tidak boleh melewati bulan berjalan.',
                ]);
            }
            $this->validate([
                'tahun' => 'required|integer|min:1970|max:2100',
                'bulan' => 'required|integer|min:1|max:12',
                'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ]);
            Excel::import(new TukinImport('', $this->skpd->id, (int) $this->tahun, (int) $this->bulan), $this->file);
            $this->reset('file');
            $this->resetPage();
            $this->importPopupType = 'success';
            $this->importPopupMessage = 'Data tukin berhasil di-import untuk SKPD ini.';
            (new MainHelper)->doPopup($this, 'success', 'Data tukin berhasil di-import untuk SKPD ini.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->join(' | ');
            $this->importPopupType = 'error';
            $this->importPopupMessage = $message;
            (new MainHelper)->doPopup($this, 'error', $message);
        } catch (\Throwable $th) {
            $message = (new MainHelper)->importError($th, 'tukin');
            $this->importPopupType = 'error';
            $this->importPopupMessage = $message;
            (new MainHelper)->doPopup($this, 'error', $message);
        }
    }

    public function closeImportPopup(): void
    {
        $this->importPopupType = '';
        $this->importPopupMessage = '';
    }

    public function updatedSearchPegawai(): void
    {
        $this->resetPage();
    }

    public function doEdit(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $record = DataTukin::where('id_skpd', $this->skpd->id)->findOrFail($id);
        $this->editId = $record->id;
        $this->state = $record->only([
            'tgl_tukin', 'nip_pegawai', 'nama_pegawai', 'nik_pegawai', 'npwp_pegawai', 'tanggal_lahir_pegawai', 'tipe_jabatan', 'nama_jabatan', 'eselon', 'status_asn', 'golongan', 'masa_kerja_golongan', 'alamat', 'kode_bank', 'nama_bank', 'nomor_rekening_bank_pegawai', 'tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja', 'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog', 'jumlah_tpp', 'jumlah_potongan', 'jumlah_ditransfer',
        ]);
        $this->formatNominalState();
    }

    public function updateData(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $this->normalizeNominalState();
        $this->validate(['state.nip_pegawai' => 'required|string', 'state.nama_pegawai' => 'required|string', 'state.tgl_tukin' => 'nullable|date']);
        $incomeFields = ['tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja', 'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph'];
        $deductionFields = ['iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog'];
        $this->state['jumlah_tpp'] = collect($incomeFields)->sum(fn ($field) => (float) ($this->state[$field] ?? 0));
        $this->state['jumlah_potongan'] = collect($deductionFields)->sum(fn ($field) => (float) ($this->state[$field] ?? 0));
        $this->state['jumlah_ditransfer'] = $this->state['jumlah_tpp'] - $this->state['jumlah_potongan'];
        DataTukin::where('id_skpd', $this->skpd->id)->findOrFail($this->editId)->update($this->state);
        $this->reset(['editId', 'state']);
        (new MainHelper)->doAlert($this, 'success', 'Data tukin berhasil diperbarui.');
    }

    public function closeEdit(): void
    {
        $this->reset(['editId', 'state']);
        $this->resetValidation();
    }

    private function normalizeNominalState(): void
    {
        foreach (['tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja', 'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog', 'jumlah_tpp', 'jumlah_potongan', 'jumlah_ditransfer'] as $field) {
            if (array_key_exists($field, $this->state)) {
                $this->state[$field] = str_replace(['Rp', 'rp', '.', ' '], '', (string) $this->state[$field]);
            }
        }
    }

    private function formatNominalState(): void
    {
        foreach (['tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja', 'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog', 'jumlah_tpp', 'jumlah_potongan', 'jumlah_ditransfer'] as $field) {
            if (isset($this->state[$field]) && $this->state[$field] !== '') {
                $this->state[$field] = number_format((float) $this->state[$field], 0, ',', '.');
            }
        }
    }

    public function openDetail(int $id): void
    {
        $record = DataTukin::where('id_skpd', $this->skpd->id)->findOrFail($id);
        $this->detailId = $record->id;
        $this->detailData = $record;
    }

    public function closeDetail(): void
    {
        $this->reset(['detailId', 'detailData']);
    }

    public function deleteData(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        DataTukin::where('id_skpd', $this->skpd->id)->findOrFail($id)->delete();
        $this->resetPage();
        (new MainHelper)->doAlert($this, 'success', 'Data tukin berhasil dihapus.');
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $record = DataTukin::where('id_skpd', $this->skpd->id)->findOrFail($id);
        $this->deleteId = $record->id;
        $this->deleteName = $record->nama_pegawai;
    }

    public function cancelDelete(): void
    {
        $this->reset(['deleteId', 'deleteName']);
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $query = DataTukin::where('id_skpd', $this->skpd->id)
            ->when(trim($this->searchPegawai) !== '', function ($query) {
                $term = trim($this->searchPegawai);
                $query->where(function ($query) use ($term) {
                    $query->where('nama_pegawai', 'like', '%' . $term . '%')
                        ->orWhere('nip_pegawai', 'like', '%' . $term . '%');
                });
            })
            ->when(trim($this->searchPegawai) !== '' && $this->tahun, function ($query) {
                $query->whereYear('tgl_tukin', $this->tahun)
                    ->whereMonth('tgl_tukin', '<=', (int) now()->month);
            })
            ->when(trim($this->searchPegawai) === '' && $this->tahun, function ($query) {
                $query->whereYear('tgl_tukin', $this->tahun)
                    ->when($this->bulan, fn ($query) => $query->whereMonth('tgl_tukin', $this->bulan));
            });

        return view('livewire.import-tukin.skpd-detail', [
            'data' => (clone $query)->latest('tgl_tukin')->paginate(10),
            'summary' => [
                'count' => (clone $query)->count(),
                'tpp' => (clone $query)->sum('jumlah_tpp'),
                'potongan' => (clone $query)->sum('jumlah_potongan'),
                'transfer' => (clone $query)->sum('jumlah_ditransfer'),
            ],
        ]);
    }
}
