<?php

namespace App\Livewire\ImportTukin;

use App\Helpers\MainHelper;
use App\Imports\TukinImport;
use App\Models\DataTukin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class MainIndex extends Component
{
    use WithFileUploads, WithPagination;

    public $file;
    public string $tahun = '';
    public string $bulan = '';
    public string $periode = '';

    public function mount(): void
    {
        $this->periode = date('Y-m');
        $this->updatedPeriode($this->periode);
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

    #[Locked]
    public $form = false;

    public $editId = null;
    public $state = [];
    public $deleteId = null;
    public $deleteName = null;
    public $detailId = null;
    public $detailData = null;

    public array $detailIncomeFields = [
        'tpp_beban_kerja' => 'TPP Beban Kerja',
        'tpp_tempat_bertugas' => 'TPP Tempat Bertugas',
        'tpp_kondisi_kerja' => 'TPP Kondisi Kerja',
        'tpp_kelangkaan_profesi' => 'TPP Kelangkaan Profesi',
        'tpp_prestasi_kerja' => 'TPP Prestasi Kerja',
        'tunjangan_pph' => 'Tunjangan PPh',
        'iuran_jaminan_kesehatan' => 'Iuran Jaminan Kesehatan',
        'iuran_jaminan_kecelakaan_kerja' => 'Iuran Jaminan Kecelakaan Kerja',
        'iuran_jaminan_kematian' => 'Iuran Jaminan Kematian',
    ];

    public array $detailDeductionFields = [
        'iuran_jaminan_kesehatan' => 'Iuran Jaminan Kesehatan',
        'iuran_jaminan_kecelakaan_kerja' => 'Iuran Jaminan Kecelakaan Kerja',
        'iuran_jaminan_kematian' => 'Iuran Jaminan Kematian',
        'iuran_simpanan_tapera' => 'Iuran Simpanan Tapera',
        'iuran_pensiun' => 'Iuran Pensiun',
        'tunjangan_jaminan_hari_tua' => 'Tunjangan Jaminan Hari Tua',
        'potongan_iwp' => 'Potongan IWP',
        'potongan_pph_21' => 'Potongan PPh 21',
        'zakat' => 'Zakat',
        'bulog' => 'Bulog',
    ];

    // Filter
    #[Url(except: '')]
    public ?string $search = '';

    #[Url(except: '')]
    public $filter_tahun = '';

    #[Url(except: '')]
    public $order_by = 'created_at';

    #[Url(except: '')]
    public $order_type = 'DESC';

    private function scopedQuery()
    {
        $query = DataTukin::query();
        if (! Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])) {
            $query->where('id_skpd', Auth::user()->id_skpd);
        }
        return $query;
    }
    // End Filter

    #[Layout('layouts.master')]
    public function render()
    {
        $data = $this->scopedQuery();

        // Logika Pencarian
        if ($this->search != null) {
            $data->where(function ($q) {
                $q->where('nip_pegawai', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('nama_pegawai', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('nik_pegawai', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('nama_jabatan', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('status_asn', 'LIKE', '%' . $this->search . '%');
            });
        }

        // Logika Filter Tahun
        if ($this->filter_tahun != null) {
            $data->where(function ($q) {
                $q->whereYear('tgl_tukin', $this->filter_tahun)
                    ->orWhereYear('created_at', $this->filter_tahun);
            });
        }

        $data->orderBy($this->order_by, $this->order_type);

        return view('livewire.import-tukin.main-index', [
            'data' => $data->paginate(10),
        ]);
    }

    // Reset halaman saat filter diubah
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterTahun()
    {
        $this->resetPage();
    }

    public function showForm(bool $open, $edit = false)
    {
        $this->form = $open;
        $this->resetErrorBag();
        $this->reset([
            'file',
            'editId',
            'state',
            'deleteId',
            'deleteName',
            'detailId',
            'detailData',
        ]);
    }

    /**
     * Membuka data tukin untuk diedit.
     */
    public function doEdit($id)
    {
        try {
            $record = $this->scopedQuery()->where(function ($query) use ($id) {
                $query->where('id', $id)->orWhere('uuid', $id);
            })->firstOrFail();

            $this->editId = $record->id;

            $this->state = [
                ...$record->only([
                    'tgl_tukin', 'nip_pegawai', 'nama_pegawai', 'nik_pegawai', 'npwp_pegawai',
                    'tanggal_lahir_pegawai', 'tipe_jabatan', 'nama_jabatan', 'eselon',
                    'status_asn', 'golongan', 'masa_kerja_golongan', 'alamat',
                    'kode_bank', 'nama_bank', 'nomor_rekening_bank_pegawai',
                    'tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja',
                    'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph',
                    'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja',
                    'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun',
                    'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21',
                    'zakat', 'bulog', 'jumlah_tpp', 'jumlah_potongan', 'jumlah_ditransfer',
                ]),
            ];

            $this->form = true;
        } catch (\Throwable $th) {
            Log::error('Gagal membuka data tukin untuk edit', [
                'id' => $id,
                'message' => $th->getMessage(),
            ]);

            (new MainHelper)->doAlert(
                $this,
                'error',
                'Data tidak ditemukan: ' . $th->getMessage()
            );
        }
    }

    /**
     * Update data tukin.
     */
    public function updateData()
    {
        try {
            $this->validate([
                'state.nip_pegawai' => 'required|string',
                'state.nama_pegawai' => 'required|string',
                'state.tgl_tukin' => 'nullable|date',
                'state.masa_kerja_golongan' => 'nullable|integer',
            ]);

            $record = $this->scopedQuery()->findOrFail($this->editId);

            $currencyFields = [
                'tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja',
                'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph',
                'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja',
                'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun',
                'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21',
                'zakat', 'bulog', 'jumlah_tpp', 'jumlah_potongan', 'jumlah_ditransfer',
            ];

            foreach ($currencyFields as $field) {
                if (array_key_exists($field, $this->state)) {
                    $this->state[$field] = (float) str_replace(['.', ','], ['', '.'], (string) $this->state[$field]);
                }
            }

            $record->update($this->state);

            (new MainHelper)->doAlert(
                $this,
                'success',
                'Data Tukin Berhasil di-Perbarui!'
            );

            $this->reset([
                'file',
                'form',
                'editId',
                'state',
            ]);
        } catch (\Throwable $th) {
            Log::error('Gagal memperbarui data tukin', [
                'id' => $this->editId,
                'message' => $th->getMessage(),
            ]);

            (new MainHelper)->doAlert(
                $this,
                'error',
                'Gagal memperbarui data: ' . $th->getMessage()
            );
        }
    }

    public function openDetail($id)
    {
        $record = $this->scopedQuery()->where(function ($query) use ($id) {
            $query->where('id', $id)->orWhere('uuid', $id);
        })->firstOrFail();

        $this->detailId = $record->id;
        $this->detailData = $record;
    }

    public function closeDetail()
    {
        $this->reset(['detailId', 'detailData']);
    }

    public function confirmDelete($id, $name = null)
    {
        $this->deleteId = $id;
        $this->deleteName = $name ?: 'data tukin ini';
    }

    public function cancelDelete()
    {
        $this->reset(['deleteId', 'deleteName']);
    }

    public function deleteData($id = null)
    {
        $id = $id ?? $this->deleteId;

        if (!$id) {
            return;
        }

        try {
            $this->scopedQuery()->where(function ($query) use ($id) {
                $query->where('id', $id)->orWhere('uuid', $id);
            })->firstOrFail()->delete();
            (new MainHelper)->doAlert($this, 'success', 'Data Tukin berhasil dihapus.');
            $this->cancelDelete();
            $this->resetPage();
        } catch (\Throwable $th) {
            Log::error('Gagal menghapus data tukin', [
                'id' => $id,
                'message' => $th->getMessage(),
            ]);
            (new MainHelper)->doAlert($this, 'error', 'Gagal menghapus data: ' . $th->getMessage());
        }
    }

    /**
     * Tombol Save:
     * - Edit  -> updateData()
     * - Baru  -> doImport()
     */
    public function save()
    {
        if ($this->editId) {
            $this->updateData();
        } else {
            $this->doImport();
        }
    }

    public function doImport()
    {
        try {
            Log::info('IMPORT TUKIN - STEP 1', [
                'file_exists' => $this->file !== null,
                'file_class' => $this->file ? get_class($this->file) : null,
            ]);

            $this->validate([
                'tahun' => 'required|integer|min:1970|max:2100',
                'bulan' => 'required|integer|min:1|max:12',
                'file' => [
                    'required',
                    'file',
                    'mimes:xlsx,xls,csv',
                    'max:10240',
                ],
            ]);

            Log::info('IMPORT TUKIN - STEP 2 VALIDASI LOLOS', [
                'original_name' => $this->file->getClientOriginalName(),
                'real_path' => $this->file->getRealPath(),
                'mime_type' => $this->file->getMimeType(),
            ]);

            if (
                !$this->file->getRealPath()
                || !file_exists($this->file->getRealPath())
            ) {
                throw new \Exception(
                    'File Excel tidak ditemukan di temporary storage.'
                );
            }

            // Bersihkan data lama agar tidak menumpuk/ganda
            $idSkpd = Auth::user()?->id_skpd;
            if (!$idSkpd) {
                throw new \RuntimeException('SKPD pengguna tidak ditemukan.');
            }

            DataTukin::where('id_skpd', $idSkpd)
                ->whereYear('tgl_tukin', $this->tahun)
                ->whereMonth('tgl_tukin', $this->bulan)
                ->forceDelete();

            Log::info('IMPORT TUKIN - STEP 3 SEBELUM EXCEL::IMPORT');

            Excel::import(
                new TukinImport($this->file->getClientOriginalName(), (int) $idSkpd, (int) $this->tahun, (int) $this->bulan),
                $this->file->getRealPath()
            );

            Log::info('IMPORT TUKIN - STEP 4 EXCEL::IMPORT SELESAI');

            (new MainHelper)->doPopup($this, 'success', 'Data Tukin Berhasil di-Import dan Diperbarui!');

            $this->reset(['file', 'form']);
            $this->resetPage(); 
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('IMPORT TUKIN - VALIDASI GAGAL', [
                'errors' => $e->errors(),
            ]);
            (new MainHelper)->doAlert($this, 'error', collect($e->errors())->flatten()->join(' | '));
        } catch (\Throwable $th) {
            Log::error('IMPORT TUKIN - GAGAL', [
                'message' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine(),
                'trace' => $th->getTraceAsString(),
            ]);

            (new MainHelper)->doAlert($this, 'error', (new MainHelper)->importError($th, 'tukin'));
        }
    }

    public function downloadTemplate()
    {
        $filePath = public_path('format/FormTemplateTPP.xlsx');

        if (file_exists($filePath)) {
            return response()->download($filePath, 'FormTemplateTPP.xlsx');
        } else {
            (new MainHelper)->doAlert($this, 'error', 'File template Tukin tidak ditemukan di folder public/format!');
        }
    }
}