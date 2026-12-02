<?php

namespace App\Livewire\Verifikasi2;

use App\Helpers\MainHelper;
use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use Error;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class MainDetail extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?Pengajuan $detailData = null;

    #[Locked]
    public $dokumenState = [];

    // Form State untuk SP2D Opsional
    public $isSp2dOptional = false; 
    public $fileSp2d;
    public $sp2dFilename = null;
    public $sp2dFolder = 'sp2d';

    public $verifyState = [];
    public $hasilVerifikasi = null;
    public $catatanVerifikasi = null;
    // End Form State

    public function mount($uuid = null)
    {
        $this->getStaticData();

        if ($uuid != null) {
            $this->getDetail($uuid);

            if (isset($this->detailData)) {
                $this->setState();
            }
        }
    }

    public function getStaticData()
    {
        try {
            // 
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this);
        }
    }

    public function getDetail($uuid)
    {
        try {
            $detailData = Pengajuan::with([
                'skpd',
                'dokumen'
            ])->where('uuid', '=', $uuid)
                // Filter "Semua Status" menampilkan seluruh status pengajuan.
                // Detail harus tetap dapat dibuka untuk setiap status tersebut.
                ->whereIn('status', [0, 1, 2, 3, 4, 5, 6, 7])->firstOrFail();
            $this->detailData = $detailData;

            // Cek apakah dokumen SP2D sudah pernah diupload sebelumnya untuk pengajuan ini
            $sp2dDoc = PengajuanDokumen::where('id_pengajuan', $this->detailData->id)
                ->where('kode_jenis_dokumen', 'sp2d')
                ->first();

            if ($sp2dDoc && $sp2dDoc->filename) {
                $this->sp2dFilename = $sp2dDoc->filename;
                $this->sp2dFolder = $sp2dDoc->folder ?? 'sp2d';
            }
        } catch (\Throwable $th) {
            report($th);
            abort(404);
        }
    }

    public function setState()
    {
        try {
            $dokumenState = (new MainHelper)->dokumenState[$this->detailData->kode_jenis_pengajuan] ?? [];
            if ($dokumenState === []) {
                throw new \RuntimeException('Konfigurasi dokumen pengajuan tidak ditemukan.');
            }
            $verifyState = [];

            foreach ($this->detailData->dokumen as $key => $value) {
                if (isset($dokumenState[$value->kode_jenis_dokumen])) {
                    $dokumenState[$value->kode_jenis_dokumen]['uuid'] = $value->uuid;
                    $dokumenState[$value->kode_jenis_dokumen]['disk'] = $value->disk;
                    $dokumenState[$value->kode_jenis_dokumen]['folder'] = $value->folder;
                    $dokumenState[$value->kode_jenis_dokumen]['filename'] = $value->filename;
                    $dokumenState[$value->kode_jenis_dokumen]['path'] = $value->path;
                    $dokumenState[$value->kode_jenis_dokumen]['status_verifikasi'] = $value->status_verifikasi ?? 0;
                    $dokumenState[$value->kode_jenis_dokumen]['status_validasi'] = $value->status_validasi ?? 0;

                    // Mengosongkan ceklis jika status == 3 agar Verifikator 2 mengecek ulang
                    $verifyState[$value->uuid] = $this->detailData->status === 3 ? null : ($value->status_verifikasi ? '1' : '0');
                }
            }

            $this->dokumenState = $dokumenState;
            $this->verifyState = $verifyState;
        } catch (\Throwable $th) {
            report($th);
            (new MainHelper)->doAlert($this);
        }
    }

    #[Layout('layouts.master')]
    public function render()
    {
        return view('livewire.verifikasi2.main-detail');
    }

    // Action
   public function actionForm()
    {
        // Validasi opsional untuk file SP2D jika tidak dilewati
        if (!$this->isSp2dOptional && $this->fileSp2d) {
            $this->validate([
                'fileSp2d' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        }

        DB::beginTransaction();
        try {
            // 2. Ambil data dengan status 3
            $data = Pengajuan::where('uuid', $this->detailData->uuid)
                             ->where('status', 3)
                             ->firstOrFail();

            // 3. Tentukan status
            $isApproved = ((int) $this->hasilVerifikasi);
            $statusBaru = $isApproved ? 5 : 4;  

            // 🌟 4. TAMBAHKAN LOGIKA REFUND SALDO JIKA DITOLAK OLEH VERIFIKATOR 2 ($isApproved bernilai 0 / false)
            if (!$isApproved) {
                $transaksi = Transaksi::where('sumberdana', $data->sumber_dana)->first();
                if ($transaksi) {
                    $transaksi->nominal += (float) $data->nominal;
                    $transaksi->save();
                }
            }

            // 5. Update data pengajuan
            $data->update([
                'status' => $statusBaru,
                'tanggal_verifikasi2' => now(),
                'id_verifikator2' => Auth::user()->id,
                'nama_verifikator2' => Auth::user()->name,
                'catatan_verifikator2' => $this->catatanVerifikasi,
            ]);

            // 6. Update dokumen persyaratan utama
            foreach ($this->verifyState as $key => $value) {
                PengajuanDokumen::where('id_pengajuan', $data->id)
                    ->where('uuid', $key)
                    ->update([
                        'status_verifikasi' => (int) $value,
                        'id_verifikator2' => Auth::user()->id,
                        'nama_verifikator2' => Auth::user()->name,
                    ]);
            }

            // 7. Tangani Upload Dokumen SP2D Opsional
            if (!$this->isSp2dOptional && $this->fileSp2d) {
                $disk = 'private-path';
                $folder = 'sp2d';
                $mimes = $this->fileSp2d->getClientOriginalExtension();
                $filename = date('mdYHis') . '-sp2d-' . $data->id . '.' . $mimes;
                $path = $disk . '/' . $folder . '/' . $filename;

                $this->fileSp2d->storeAs($folder, $filename, $disk);

                PengajuanDokumen::updateOrCreate(
                    [
                        'id_pengajuan' => $data->id, 
                        'kode_jenis_dokumen' => 'sp2d'
                    ],
                    [
                        'uuid' => str()->uuid(),
                        'nama_jenis_dokumen' => 'SP2D',
                        'disk' => $disk,
                        'folder' => $folder,
                        'filename' => $filename,
                        'path' => $path,
                        'status_verifikasi' => 1,
                        'id_verifikator2' => Auth::user()->id,
                        'nama_verifikator2' => Auth::user()->name,
                    ]
                );
            } elseif ($this->isSp2dOptional) {
                // Jika dicentang opsional / dilewati, hapus dokumen SP2D jika sebelumnya pernah tersimpan
                PengajuanDokumen::where('id_pengajuan', $data->id)
                    ->where('kode_jenis_dokumen', 'sp2d')
                    ->delete();
            }

            DB::commit();
            
            // Redirect sukses
            session()->flash('success', 'Verifikasi Tahap 2 Berhasil!');
            return redirect()->route('verifikasi2.index'); 
            
        } catch (\Throwable $th) {
            DB::rollBack();
            // Tampilkan error ke browser agar Anda tahu masalahnya
            dd($th->getMessage()); 
        }
    }
}