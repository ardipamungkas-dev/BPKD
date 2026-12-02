<?php

namespace App\Livewire\Validasi;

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
    public ?Pengajuan $detailData;

    #[Locked]
    public $dokumenState = [];

    public $verifyState = [];
    public $hasilValidasi = null;
    public $catatanValidasi = null;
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
                ->whereIn('status', [5,7])->firstOrFail();
            $this->detailData = $detailData;
        } catch (\Throwable $th) {
            abort(404);
        }
    }

    public function setState()
    {
        try {
            $dokumenState = (new MainHelper)->dokumenState[$this->detailData->kode_jenis_pengajuan];
            $verifyState = [];

            // 1. BERIKAN NILAI DEFAULT AWAL KE SEMUA DOKUMEN
            // Ini untuk mencegah error "Undefined array key" jika dokumen (misal SP2D) tidak diupload / tidak ada di database
            foreach ($dokumenState as $k => $v) {
                $dokumenState[$k]['uuid'] = null;
                $dokumenState[$k]['status_verifikasi'] = 0;
                $dokumenState[$k]['status_validasi'] = 0;
                $dokumenState[$k]['filename'] = null;
            }

            // 2. TIMPA DENGAN DATA DARI DATABASE (JIKA ADA)
            foreach ($this->detailData->dokumen as $key => $value) {
                if (isset($dokumenState[$value->kode_jenis_dokumen])) {
                    $dokumenState[$value->kode_jenis_dokumen]['uuid'] = $value->uuid;
                    $dokumenState[$value->kode_jenis_dokumen]['disk'] = $value->disk;
                    $dokumenState[$value->kode_jenis_dokumen]['folder'] = $value->folder;
                    $dokumenState[$value->kode_jenis_dokumen]['filename'] = $value->filename;
                    $dokumenState[$value->kode_jenis_dokumen]['path'] = $value->path;
                    $dokumenState[$value->kode_jenis_dokumen]['status_verifikasi'] = $value->status_verifikasi ?? 0;
                    $dokumenState[$value->kode_jenis_dokumen]['status_validasi'] = $value->status_validasi ?? 0;

                    // Jika dokumen adalah SP2D, abaikan dari validasi radio button agar form bisa disubmit
                    if (strtoupper($value->kode_jenis_dokumen) === 'SP2D' || $value->kode_jenis_dokumen === 'sp2d') {
                        continue;
                    }

                    $verifyState[$value->uuid] = $this->detailData->status === 5 ? null : ($value->status_validasi ? '1' : '0');
                }
            }

            $this->dokumenState = $dokumenState;
            $this->verifyState = $verifyState;
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this);
        }
    }

    #[Layout('layouts.master')]
    public function render()
    {
        return view('livewire.validasi.main-detail');
    }

    // Action
   public function actionForm()
    {
        $this->validate([
            'verifyState' => 'required|array',
            'verifyState.*' => 'nullable|boolean', 
            'hasilValidasi' => 'required|boolean',
            'catatanValidasi' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // Validator memproses data yang statusnya 5 (Sudah lulus Verifikasi 2)
            $data = Pengajuan::where('uuid', '=', $this->detailData->uuid)->where('status', '=', 5)->firstOrFail();
            
            // Tentukan status akhir: 7 (Selesai/Disetujui) atau 6 (Ditolak Validator)
            $isApproved = !!((int) $this->hasilValidasi);
            $statusBaru = $isApproved ? 7 : 6; 

            // 🌟 TAMBAHKAN LOGIKA REFUND SALDO JIKA DITOLAK OLEH VALIDATOR
            if (!$isApproved) {
                $transaksi = Transaksi::where('sumberdana', $data->sumber_dana)->first();
                if ($transaksi) {
                    $transaksi->nominal += (float) $data->nominal;
                    $transaksi->save();
                }
            }

            $update = $data->update([
                'status' => $statusBaru,
                'tanggal_validasi' => now(),
                'id_validator' => Auth::user()->id,
                'nama_validator' => Auth::user()->name,
                'catatan_validator' => $this->catatanValidasi,
            ]);

            // === KIRIM NOTIFIKASI ===
            $namaSkpd = $this->detailData->skpd->nama_skpd ?? 'Pengajuan Dokumen';
            $pesanNotif = $isApproved 
                ? "SAH! Pengajuan {$namaSkpd} telah DISETUJUI SEPENUHNYA oleh Validator." 
                : "Pengajuan {$namaSkpd} DITOLAK oleh Validator dan dikembalikan ke Operator.";

            (new MainHelper)->kirimNotifikasiGlobal($data, $pesanNotif);
            // ========================

            // 1. Update status validasi dokumen utama
            foreach ($this->verifyState as $key => $value) {
                if ($value !== null) {
                    PengajuanDokumen::where('id_pengajuan', '=', $data->id)
                        ->where('uuid', '=', $key)
                        ->update([
                            'status_validasi' => (int) $value,
                            'id_validator' => Auth::user()->id,
                            'nama_validator' => Auth::user()->name,
                        ]);
                }
            }

            // 2. Tangani dokumen SP2D secara otomatis (jika ada atau dikosongkan)
            PengajuanDokumen::where('id_pengajuan', '=', $data->id)
                ->where('kode_jenis_dokumen', '=', 'sp2d')
                ->update([
                    'status_validasi' => 1, 
                    'id_validator' => Auth::user()->id,
                    'nama_validator' => Auth::user()->name,
                ]);

            DB::commit();
            (new MainHelper)->doAlert($this, 'success', 'Validasi Akhir Berhasil Disimpan !');
            return $this->redirect(route('validasi.detail', ['uuid' => $data->uuid]), navigate: true);
        } catch (\Throwable $th) {
            DB::rollBack();
            // Debugging jika masih ada error tertahan
            dd([
                'pesan_error' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine()
            ]);
            (new MainHelper)->doAlert($this);
        }
    }
}