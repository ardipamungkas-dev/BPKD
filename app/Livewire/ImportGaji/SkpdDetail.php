<?php

namespace App\Livewire\ImportGaji;

use App\Helpers\MainHelper;
use App\Imports\GajiImport;
use App\Models\DataGaji;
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

        // Tampilkan data gaji bulan Januari sebagai tampilan awal.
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
                    'periode' => 'Periode gaji tidak boleh melewati bulan berjalan.',
                ]);
            }

            $this->validate([
                'tahun' => 'required|integer|min:1970|max:2100',
                'bulan' => 'required|integer|min:1|max:12',
                'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ]);
            Excel::import(new GajiImport($this->skpd->id, (int) $this->tahun, (int) $this->bulan), $this->file);
            $this->reset('file');
            $this->resetPage();
            $this->importPopupType = 'success';
            $this->importPopupMessage = 'Data gaji berhasil di-import untuk SKPD ini.';
            (new MainHelper)->doPopup($this, 'success', 'Data gaji berhasil di-import untuk SKPD ini.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $msgs = collect($exception->validator->errors()->all())->join(' | ');
            $this->importPopupType = 'error';
            $this->importPopupMessage = $msgs;
            (new MainHelper)->doPopup($this, 'error', $msgs);
        } catch (\Throwable $th) {
            $message = (new MainHelper)->importError($th, 'gaji');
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
        $record = DataGaji::where('id_skpd', $this->skpd->id)->findOrFail($id);
        $this->editId = $record->id;
        $this->state = $record->only([
            'tgl_gaji', 'nip', 'nama', 'nik', 'npwp', 'tgl_lahir', 'tipe_jabatan', 'nama_jabatan', 'eselon', 'status_asn', 'golongan', 'masa_kerja_golongan', 'alamat', 'status_pernikahan', 'jumlah_istri_suami', 'jumlah_anak', 'jumlah_tanggungan', 'pasangan_pns', 'nip_pasangan', 'kode_bank', 'nama_bank', 'nomor_rekening_bank_pegawai', 'gaji_pokok', 'perhitungan_suami_istri', 'perhitungan_anak', 'tunjangan_keluarga', 'tunjangan_jabatan', 'tunjangan_fungsional', 'tunjangan_fungsional_umum', 'tunjangan_beras', 'tunjangan_pph', 'pembulatan_gaji', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_khusus_papua', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog', 'jumlah_gaji_dan_tunjangan', 'jumlah_potongan', 'jumlah_ditransfer',
        ]);
        $this->formatNominalState();
    }

    public function updateData(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $this->normalizeNominalState();
        $this->validate(['state.nip' => 'required|string', 'state.nama' => 'required|string', 'state.tgl_gaji' => 'nullable|date']);
        $incomeFields = ['gaji_pokok', 'perhitungan_suami_istri', 'perhitungan_anak', 'tunjangan_keluarga', 'tunjangan_jabatan', 'tunjangan_fungsional', 'tunjangan_fungsional_umum', 'tunjangan_beras', 'pembulatan_gaji'];
        $deductionFields = ['tunjangan_pph', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog'];
        $this->state['jumlah_gaji_dan_tunjangan'] = collect($incomeFields)->sum(fn ($field) => (float) ($this->state[$field] ?? 0));
        $this->state['jumlah_potongan'] = collect($deductionFields)->sum(fn ($field) => (float) ($this->state[$field] ?? 0));
        $this->state['jumlah_ditransfer'] = $this->state['jumlah_gaji_dan_tunjangan'] - $this->state['jumlah_potongan'];
        DataGaji::where('id_skpd', $this->skpd->id)->findOrFail($this->editId)->update($this->state);
        $this->reset(['editId', 'state']);
        (new MainHelper)->doAlert($this, 'success', 'Data gaji berhasil diperbarui.');
    }

    public function closeEdit(): void
    {
        $this->reset(['editId', 'state']);
        $this->resetValidation();
    }

    private function normalizeNominalState(): void
    {
        foreach (['gaji_pokok', 'perhitungan_suami_istri', 'perhitungan_anak', 'tunjangan_keluarga', 'tunjangan_jabatan', 'tunjangan_fungsional', 'tunjangan_fungsional_umum', 'tunjangan_beras', 'tunjangan_pph', 'pembulatan_gaji', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_khusus_papua', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog', 'jumlah_gaji_dan_tunjangan', 'jumlah_potongan', 'jumlah_ditransfer'] as $field) {
            if (array_key_exists($field, $this->state)) {
                $this->state[$field] = str_replace(['Rp', 'rp', '.', ' '], '', (string) $this->state[$field]);
            }
        }
    }

    private function formatNominalState(): void
    {
        foreach (['gaji_pokok', 'perhitungan_suami_istri', 'perhitungan_anak', 'tunjangan_keluarga', 'tunjangan_jabatan', 'tunjangan_fungsional', 'tunjangan_fungsional_umum', 'tunjangan_beras', 'tunjangan_pph', 'pembulatan_gaji', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_khusus_papua', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog', 'jumlah_gaji_dan_tunjangan', 'jumlah_potongan', 'jumlah_ditransfer'] as $field) {
            if (isset($this->state[$field]) && $this->state[$field] !== '') {
                $this->state[$field] = number_format((float) $this->state[$field], 0, ',', '.');
            }
        }
    }

    public function openDetail(int $id): void
    {
        $record = DataGaji::where('id_skpd', $this->skpd->id)->findOrFail($id);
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
        DataGaji::where('id_skpd', $this->skpd->id)->findOrFail($id)->delete();
        $this->resetPage();
        (new MainHelper)->doAlert($this, 'success', 'Data gaji berhasil dihapus.');
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $record = DataGaji::where('id_skpd', $this->skpd->id)->findOrFail($id);
        $this->deleteId = $record->id;
        $this->deleteName = $record->nama;
    }

    public function cancelDelete(): void
    {
        $this->reset(['deleteId', 'deleteName']);
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $query = DataGaji::where('id_skpd', $this->skpd->id)
            ->when(trim($this->searchPegawai) !== '', function ($query) {
                $term = trim($this->searchPegawai);
                $query->where(function ($query) use ($term) {
                    $query->where('nama', 'like', '%' . $term . '%')
                        ->orWhere('nip', 'like', '%' . $term . '%');
                });
            })
            ->when(trim($this->searchPegawai) !== '' && $this->tahun, function ($query) {
                $query->whereYear('tgl_gaji', $this->tahun)
                    ->whereMonth('tgl_gaji', '<=', (int) now()->month);
            })
            ->when(trim($this->searchPegawai) === '' && $this->tahun, function ($query) {
                $query->whereYear('tgl_gaji', $this->tahun)
                    ->when($this->bulan, fn ($query) => $query->whereMonth('tgl_gaji', $this->bulan));
            });

        return view('livewire.import-gaji.skpd-detail', [
            'data' => (clone $query)->latest('tgl_gaji')->paginate(10),
            'summary' => [
                'count' => (clone $query)->count(),
                'gaji' => (clone $query)->sum('jumlah_gaji_dan_tunjangan'),
                'potongan' => (clone $query)->sum('jumlah_potongan'),
                'transfer' => (clone $query)->sum('jumlah_ditransfer'),
            ],
            'tukinSummary' => DataTukin::where('id_skpd', $this->skpd->id)
                ->when($this->tahun, fn ($query) => $query->whereYear('tgl_tukin', $this->tahun))
                ->when($this->bulan, fn ($query) => $query->whereMonth('tgl_tukin', $this->bulan))
                ->selectRaw('COUNT(*) as count, COALESCE(SUM(jumlah_tpp), 0) as tpp, COALESCE(SUM(jumlah_potongan), 0) as potongan, COALESCE(SUM(jumlah_ditransfer), 0) as transfer')
                ->first(),
        ]);
    }
}
