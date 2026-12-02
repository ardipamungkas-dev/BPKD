<?php

// namespace App\Livewire\ImportGaji;

// use App\Helpers\MainHelper;
// use App\Models\DataGaji;
// use Illuminate\Support\Facades\Auth;
// use Livewire\Attributes\Layout;
// use Livewire\Attributes\Locked;
// use Livewire\Attributes\Url;
// use Livewire\Component;
// use Livewire\WithFileUploads;
// use Livewire\WithPagination;
// use Maatwebsite\Excel\Facades\Excel;

// class MainIndex extends Component
// {
//     use WithFileUploads, WithPagination;

//     public $file;

//     #[Locked]
//     public $form = false;

//     public $editId = null; 
//     public $state = [];    

//     #[Url(except: '')]
//     public ?string $search = '';

//     #[Url(except: '')]
//     public $filter_tahun = ''; 

//     #[Url(except: '')]
//     public $order_by = 'tgl_gaji';

//     #[Url(except: '')]
//     public $order_type = 'ASC';

//     #[Layout('layouts.master')]
//     public function render()
//     {
//         $data = DataGaji::query();

//         // Pencarian difokuskan khusus berdasarkan nama saja sesuai permintaan
//         if ($this->search != null) {
//             $data = $data->where('nama', 'LIKE', '%' . $this->search . '%');
//         }

//         if ($this->filter_tahun != null) {
//             $data = $data->whereYear('tgl_gaji', $this->filter_tahun);
//         }

//         $data = $data->orderBy($this->order_by, $this->order_type);

//         return view('livewire.import-gaji.main-index', [
//             'data' => $data->paginate(10),
//         ]);
//     }

//     public function updatedSearch() { $this->resetPage(); }
//     public function updatedFilterTahun() { $this->resetPage(); }

//     public function showForm(bool $open, $edit = false)
//     {
//         $this->form = $open;
//         $this->resetErrorBag();
//         $this->reset(['file', 'editId', 'state']); 
//     }

//     public function doEdit($id)
//     {
//         try {
//             $record = DataGaji::findOrFail($id);
//             $this->editId = $record->id;
            
//             $this->state = [
//                 'nip' => $record->nip,
//                 'nama' => $record->nama,
//                 'gaji_pokok' => $record->gaji_pokok,
//                 'jumlah_ditransfer' => $record->jumlah_ditransfer,
//             ];

//             $this->form = true; 
//         } catch (\Throwable $th) {
//             (new MainHelper)->doAlert($this, 'error', 'Data tidak ditemukan: ' . $th->getMessage());
//         }
//     }

//     public function updateData()
//     {
//         try {
//             $this->validate([
//                 'state.nip' => 'required|string',
//                 'state.nama' => 'required|string',
//                 'state.gaji_pokok' => 'required|numeric',
//                 'state.jumlah_ditransfer' => 'required|numeric',
//             ]);

//             $record = DataGaji::findOrFail($this->editId);
//             $record->update($this->state);

//             (new MainHelper)->doAlert($this, 'success', 'Data Gaji Berhasil di-Perbarui!');
//             $this->reset(['file', 'form', 'editId', 'state']);
//         } catch (\Throwable $th) {
//             (new MainHelper)->doAlert($this, 'error', 'Gagal memperbarui data: ' . $th->getMessage());
//         }
//     }

//     public function save()
//     {
//         if ($this->editId) {
//             $this->updateData();
//         } else {
//             $this->doImport();
//         }
//     }

//     public function doImport()
//     {
//         try {
//             $this->validate([
//                 'file' => 'required|mimes:xlsx,xls,csv|max:10240',
//             ]);

//             // Memanggil library Excel Import secara langsung
//             Excel::import(new \App\Imports\GajiImport, $this->file->getRealPath());

//             (new MainHelper)->doAlert($this, 'success', "Data Gaji Berhasil di-Import Menggunakan Library!");
//             $this->reset(['file', 'form']);
            
//         } catch (\Throwable $th) {
//             (new MainHelper)->doAlert($this, 'error', 'Terjadi kesalahan: ' . $th->getMessage() . ' di baris ' . $th->getLine());
//         }
//     }

//     public function downloadTemplate()
//     {
//         $filePath = public_path('format/FormTemplateGaji.xlsx');
//         if (file_exists($filePath)) {
//             return response()->download($filePath, 'FormTemplateGaji.xlsx');
//         } else {
//             (new MainHelper)->doAlert($this, 'error', 'File template tidak ditemukan di folder public/format!');
//         }
//     }
// }


namespace App\Livewire\ImportGaji;

use App\Helpers\MainHelper;
use App\Imports\GajiImport;
use App\Models\DataGaji;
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
        'gaji_pokok' => 'Gaji Pokok',
        'tunjangan_keluarga' => 'Tunjangan Keluarga',
        'tunjangan_jabatan' => 'Tunjangan Jabatan',
        'tunjangan_fungsional' => 'Tunjangan Fungsional',
        'tunjangan_fungsional_umum' => 'Tunjangan Fungsional Umum',
        'tunjangan_beras' => 'Tunjangan Beras',
        'tunjangan_pph' => 'Tunjangan PPh',
        'pembulatan_gaji' => 'Pembulatan Gaji',
    ];

    public array $detailDeductionFields = [
        'iuran_jaminan_kesehatan' => 'Iuran Kesehatan',
        'iuran_jaminan_kecelakaan_kerja' => 'Jaminan Kecelakaan',
        'iuran_jaminan_kematian' => 'Jaminan Kematian',
        'iuran_simpanan_tapera' => 'Tapera',
        'iuran_pensiun' => 'Iuran Pensiun',
        'potongan_iwp' => 'IWP',
        'potongan_pph_21' => 'PPh 21',
        'zakat' => 'Zakat',
        'bulog' => 'Bulog',
    ];

    #[Url(except: '')]
    public ?string $search = '';

    #[Url(except: '')]
    public $filter_tahun = '';

    #[Url(except: '')]
    public $order_by = 'tgl_gaji';

    #[Url(except: '')]
    public $order_type = 'ASC';

    private function scopedQuery()
    {
        $query = DataGaji::query();
        if (! Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])) {
            $query->where('id_skpd', Auth::user()->id_skpd);
        }
        return $query;
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $data = $this->scopedQuery();

        if ($this->search != null) {
            $data->where(
                'nama',
                'LIKE',
                '%' . $this->search . '%'
            );
        }

        if ($this->filter_tahun != null) {
            $data->whereYear(
                'tgl_gaji',
                $this->filter_tahun
            );
        }

        $data->orderBy(
            $this->order_by,
            $this->order_type
        );

        return view(
            'livewire.import-gaji.main-index',
            [
                'data' => $data->paginate(10),
            ]
        );
    }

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
     * Membuka data untuk diedit.
     */
    public function doEdit($id)
    {
        try {

            $record = $this->scopedQuery()->findOrFail($id);

            $this->editId = $record->id;

            $this->state = [
                ...$record->only([
                    'tgl_gaji', 'nip', 'nama', 'nik', 'npwp', 'tgl_lahir',
                    'tipe_jabatan', 'nama_jabatan', 'eselon', 'status_asn', 'golongan',
                    'masa_kerja_golongan', 'alamat', 'status_pernikahan',
                    'jumlah_istri_suami', 'jumlah_anak', 'jumlah_tanggungan',
                    'pasangan_pns', 'nip_pasangan', 'kode_bank', 'nama_bank',
                    'nomor_rekening_bank_pegawai', 'gaji_pokok',
                    'perhitungan_suami_istri', 'perhitungan_anak', 'tunjangan_keluarga',
                    'tunjangan_jabatan', 'tunjangan_fungsional', 'tunjangan_fungsional_umum',
                    'tunjangan_beras', 'tunjangan_pph', 'pembulatan_gaji',
                    'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja',
                    'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun',
                    'tunjangan_khusus_papua', 'tunjangan_jaminan_hari_tua', 'potongan_iwp',
                    'potongan_pph_21', 'zakat', 'bulog', 'jumlah_gaji_dan_tunjangan',
                    'jumlah_potongan', 'jumlah_ditransfer',
                ]),
            ];

            $this->form = true;

        } catch (\Throwable $th) {

            Log::error(
                'Gagal membuka data gaji untuk edit',
                [
                    'id' => $id,
                    'message' => $th->getMessage(),
                    'file' => $th->getFile(),
                    'line' => $th->getLine(),
                ]
            );

            (new MainHelper)->doPopup(
                $this,
                'error',
                'Data tidak ditemukan: ' . $th->getMessage()
            );
        }
    }

    /**
     * Update data gaji.
     */
    public function updateData()
    {
        try {

            $this->validate([
                'state.nip' => 'required|string',
                'state.nama' => 'required|string',
                'state.tgl_gaji' => 'nullable|date',
                'state.masa_kerja_golongan' => 'nullable|integer',
                'state.jumlah_istri_suami' => 'nullable|integer',
                'state.jumlah_anak' => 'nullable|integer',
                'state.jumlah_tanggungan' => 'nullable|integer',
            ]);

            $record = $this->scopedQuery()->findOrFail($this->editId);

            $incomeFields = ['gaji_pokok', 'perhitungan_suami_istri', 'perhitungan_anak', 'tunjangan_keluarga', 'tunjangan_jabatan', 'tunjangan_fungsional', 'tunjangan_fungsional_umum', 'tunjangan_beras', 'pembulatan_gaji'];
            $deductionFields = ['tunjangan_pph', 'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja', 'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun', 'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21', 'zakat', 'bulog'];
            $this->state['jumlah_gaji_dan_tunjangan'] = collect($incomeFields)->sum(fn ($field) => (float) ($this->state[$field] ?? 0));
            $this->state['jumlah_potongan'] = collect($deductionFields)->sum(fn ($field) => (float) ($this->state[$field] ?? 0));
            $this->state['jumlah_ditransfer'] = $this->state['jumlah_gaji_dan_tunjangan'] - $this->state['jumlah_potongan'];

            $record->update($this->state);

            (new MainHelper)->doAlert(
                $this,
                'success',
                'Data Gaji Berhasil di-Perbarui!'
            );

            $this->reset([
                'file',
                'form',
                'editId',
                'state',
            ]);

        } catch (\Throwable $th) {

            Log::error(
                'Gagal memperbarui data gaji',
                [
                    'id' => $this->editId,
                    'message' => $th->getMessage(),
                    'file' => $th->getFile(),
                    'line' => $th->getLine(),
                ]
            );

            (new MainHelper)->doAlert(
                $this,
                'error',
                'Gagal memperbarui data: ' . $th->getMessage()
            );
        }
    }

    public function openDetail($id)
    {
        $record = $this->scopedQuery()->findOrFail($id);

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
        $this->deleteName = $name ?: 'data gaji ini';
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
            $this->scopedQuery()->findOrFail($id)->delete();
            (new MainHelper)->doAlert($this, 'success', 'Data Gaji berhasil dihapus.');
            $this->cancelDelete();
            $this->resetPage();
        } catch (\Throwable $th) {
            Log::error('Gagal menghapus data gaji', [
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

    /**
     * Import Excel.
     */
    public function doImport()
    {
        try {

            // =====================================================
            // STEP 1 - Pastikan file ada
            // =====================================================

            Log::info('IMPORT GAJI - STEP 1', [
                'file_exists' => $this->file !== null,
                'file_class' => $this->file
                    ? get_class($this->file)
                    : null,
            ]);

            // =====================================================
            // STEP 2 - Validasi file
            // =====================================================

            $this->validate([
                'file' => [
                    'required',
                    'file',
                    'mimes:xlsx,xls,csv',
                    'max:10240',
                ],
            ]);

            Log::info('IMPORT GAJI - STEP 2 VALIDASI LOLOS', [
                'original_name' => $this->file->getClientOriginalName(),
                'real_path' => $this->file->getRealPath(),
                'mime_type' => $this->file->getMimeType(),
            ]);

            // =====================================================
            // STEP 3 - Pastikan file bisa dibaca
            // =====================================================

            if (
                !$this->file->getRealPath()
                || !file_exists($this->file->getRealPath())
            ) {
                throw new \Exception(
                    'File Excel tidak ditemukan di temporary storage.'
                );
            }

            // =====================================================
            // STEP 3.5 - Bersihkan data lama agar tidak menumpuk/ganda
            // =====================================================
            // Opsi: Hapus seluruh data lama sebelum data baru dimasukkan
            // Hapus hanya setelah file lolos validasi; import dibungkus transaksi oleh Excel.
            $idSkpd = Auth::user()?->id_skpd;
            if (!$idSkpd) {
                throw new \RuntimeException('SKPD pengguna tidak ditemukan.');
            }

            DataGaji::where('id_skpd', $idSkpd)
                ->whereYear('tgl_gaji', $this->tahun)
                ->whereMonth('tgl_gaji', $this->bulan)
                ->forceDelete();

            // =====================================================
            // STEP 4 - Jalankan GajiImport
            // =====================================================

            Log::info('IMPORT GAJI - STEP 3 SEBELUM EXCEL::IMPORT');

            Excel::import(
                new GajiImport((int) $idSkpd, (int) $this->tahun, (int) $this->bulan),
                $this->file->getRealPath()
            );

            Log::info(
                'IMPORT GAJI - STEP 4 EXCEL::IMPORT SELESAI'
            );

            // =====================================================
            // SUCCESS
            // =====================================================

            (new MainHelper)->doAlert(
                $this,
                'success',
                'Data Gaji Berhasil di-Import dan Diperbarui!'
            );

            $this->reset([
                'file',
                'form',
            ]);

            $this->resetPage();

        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::warning(
                'IMPORT GAJI - VALIDASI GAGAL',
                [
                    'errors' => $e->errors(),
                ]
            );

            (new MainHelper)->doAlert($this, 'error', collect($e->errors())->flatten()->join(' | '));

        } catch (\Throwable $th) {

            Log::error(
                'IMPORT GAJI - GAGAL',
                [
                    'message' => $th->getMessage(),
                    'file' => $th->getFile(),
                    'line' => $th->getLine(),
                    'trace' => $th->getTraceAsString(),
                ]
            );

            (new MainHelper)->doAlert(
                $this,
                'error',
                (new MainHelper)->importError($th, 'gaji')
            );
        }
    }

    /**
     * Download template Excel.
     */
    public function downloadTemplate()
    {
        $filePath = public_path(
            'format/FormTemplateGaji.xlsx'
        );

        if (file_exists($filePath)) {

            return response()->download(
                $filePath,
                'FormTemplateGaji.xlsx'
            );

        } else {

            (new MainHelper)->doAlert(
                $this,
                'error',
                'File template tidak ditemukan di folder public/format!'
            );
        }
    }
}