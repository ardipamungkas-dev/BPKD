<?php

namespace App\Livewire\Verifikasi;

use App\Helpers\MainHelper;
use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use Error;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class MainDetail extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?Pengajuan $detailData = null;

    #[Locked]
    public $dokumenState = [];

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
                // V1 menampilkan status 1, 2, dan 3 pada daftar.
                ->whereIn('status', [1, 2, 3])->firstOrFail();
            $this->detailData = $detailData;
        } catch (\Throwable $th) {
            abort(404);
        }
    }

    public function setState()
    {
        try {
            $dokumenState = (new MainHelper)->dokumenState[$this->detailData->kode_jenis_pengajuan] ?? [];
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

                    // Jika dokumen adalah SP2D, kita tidak wajibkan verifikasi manual di sini
                    if ($value->kode_jenis_dokumen === 'sp2d') {
                        continue;
                    }

                    $verifyState[$value->uuid] = $this->detailData->status === 1 ? null : ($value->status_verifikasi ? '1' : '0');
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
        return view('livewire.verifikasi.main-detail');
    }

    // Action
   public function actionForm()
    {
        $this->validate([
            'verifyState' => 'required|array',
            'verifyState.*' => 'required|boolean',
            'hasilVerifikasi' => 'required|boolean',
            'catatanVerifikasi' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $data = Pengajuan::where('uuid', '=', $this->detailData->uuid)->where('status', '=', 1)->firstOrFail();
            
            // Ambil semua dokumen pengajuan termasuk SP2D jika ada
            $dokumen = PengajuanDokumen::where('id_pengajuan', '=', $data->id)->get();

            $isApproved = !!((int) $this->hasilVerifikasi);
            $statusBaru = $isApproved ? 3 : 2; // 3 = Lanjut V2, 2 = Ditolak V1

            // 🌟 TAMBAHKAN LOGIKA REFUND SALDO JIKA DITOLAK ($isApproved == false)
            if (!$isApproved) {
                $transaksi = Transaksi::where('sumberdana', $data->sumber_dana)->first();
                if ($transaksi) {
                    $transaksi->nominal += (float) $data->nominal;
                    $transaksi->save();
                }
            }

            $update = $data->update([
                'status' => $statusBaru,
                'tanggal_verifikasi' => now(),
                'id_verifikator' => Auth::user()->id,
                'nama_verifikator' => Auth::user()->name,
                'catatan_verifikator' => $this->catatanVerifikasi,
            ]);

            // === KIRIM NOTIFIKASI ===
            $namaSkpd = $this->detailData->skpd->nama_skpd ?? 'Pengajuan Dokumen';
            $pesanNotif = $isApproved 
                ? "Pengajuan {$namaSkpd} DISETUJUI oleh Verifikator 1 dan lanjut ke Verifikator 2." 
                : "Pengajuan {$namaSkpd} DITOLAK oleh Verifikator 1 dan dikembalikan ke Operator.";

            (new MainHelper)->kirimNotifikasiGlobal($data, $pesanNotif);
            // ========================

            // 1. Update dokumen utama berdasarkan verifyState
            foreach ($this->verifyState as $key => $value) {
                PengajuanDokumen::where('id_pengajuan', '=', $data->id)
                    ->where('uuid', '=', $key)
                    ->update([
                        'status_verifikasi' => (int) $value,
                        'id_verifikator' => Auth::user()->id,
                        'nama_verifikator' => Auth::user()->name,
                    ]);
            }

            // 2. Tangani dokumen SP2D
            PengajuanDokumen::where('id_pengajuan', '=', $data->id)
                ->where('kode_jenis_dokumen', '=', 'sp2d')
                ->update([
                    'status_verifikasi' => 1, 
                    'id_verifikator' => Auth::user()->id,
                    'nama_verifikator' => Auth::user()->name,
                ]);

            DB::commit();
            (new MainHelper)->doAlert($this, 'success', 'Verifikasi Tahap 1 Berhasil Disimpan !');
            return $this->redirect(route('verifikasi.detail', ['uuid' => $data->uuid]), navigate: true);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd([
                'pesan_error' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine()
            ]);
            (new MainHelper)->doAlert($this);
        }
    }
    // End Action
}