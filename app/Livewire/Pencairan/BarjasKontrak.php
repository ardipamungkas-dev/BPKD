<?php

namespace App\Livewire\Pencairan;

use App\Helpers\MainHelper;
use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use App\Models\Skpd;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class BarjasKontrak extends Component
{
    // Form State
    public $state = [];
    public $saldoTersedia = 0;

    #[Locked]
    public $params = [
        'id_skpd' => null,
        'kegiatan' => null,
        'sub_kegiatan' => null,
        'pekerjaan' => null,
        'kode_rekening_belanja' => null,
        'nama_rekening_belanja' => null,
        'sumber_dana' => null,
        'nomor_sp_spk' => null,
        'lokasi' => null,
        'nomor_spm' => null,
        'tanggal_spm' => null,
        'nominal' => null,
        'nama_pihak_ketiga' => null,
        'nomor_rekening' => null,
        'nama_bank' => null,
        'jangka_kontrak' => null,
        'tanggal_mulai_pekerjaan' => null,
        'tanggal_selesai_pekerjaan' => null,
        'keterangan' => null,
        'nip_pa_kpa' => null,
        'nama_pa_kpa' => null,
        'jabatan_pa_kpa' => null,
        'nip_ppk' => null,
        'nama_ppk' => null,
        'jabatan_ppk' => null,
    ];

    #[Locked]
    public ?Pengajuan $editData = null;

    #[Locked]
    public $staticData = [
        'skpd' => [],
        'sumber_dana' => [],
    ];

    #[Locked]
    public $tomSelectData = [
        'skpd' => [
            'selectId' => 'skpd',
            'value' => '',
            'option' => null,
        ],
    ];

    #[Locked]
    public $isAdmin = false;

    public function rules()
    {
        return [
            'state.id_skpd' => 'required|string',
            'state.kegiatan' => 'required|string',
            'state.sub_kegiatan' => 'required|string',
            'state.pekerjaan' => 'required|string',
            'state.kode_rekening_belanja' => 'required|string',
            'state.nama_rekening_belanja' => 'required|string',
            'state.sumber_dana' => 'required|string',
            'state.nomor_sp_spk' => 'required|string',
            'state.lokasi' => 'required|string',
            'state.nomor_spm' => 'required|string',
            'state.tanggal_spm' => 'required|date',
            'state.nominal' => 'required',
            'state.nama_pihak_ketiga' => 'required|string',
            'state.nomor_rekening' => 'required|string',
            'state.nama_bank' => 'required|string',
            'state.jangka_kontrak' => 'required|string',
            'state.tanggal_mulai_pekerjaan' => 'required|date',
            'state.tanggal_selesai_pekerjaan' => 'required|date',
            'state.keterangan' => 'required|string',
            'state.nip_pa_kpa' => 'required|string',
            'state.nama_pa_kpa' => 'required|string',
            'state.jabatan_pa_kpa' => 'required|string',
            'state.nip_ppk' => 'required|string',
            'state.nama_ppk' => 'required|string',
            'state.jabatan_ppk' => 'required|string',
        ];
    }

    public function mount($uuid = null)
    {
        $this->isAdmin = Auth::user()->is_admin;
        $this->state = $this->params;
        $this->getStaticData();
        $this->hitungSaldo(); 

        if ($uuid != null) {
            $this->getDetail($uuid);
            $this->setState();
        }
    }

    // Menggunakan Lifecycle Hook Bawaan Livewire v3 yang lebih aman
    public function updated($property, $value)
    {
        if ($property === 'state.sumber_dana') {
            $this->hitungSaldo();
        }
    }

    public function getStaticData()
    {
        try {
            $getSkpd = new Skpd();
            if (!$this->isAdmin) {
                $getSkpd = $getSkpd->where('id', '=', Auth::user()->id_skpd);
            }
            $this->staticData['skpd'] = $getSkpd->orderBy('kode_skpd', 'ASC')->get();

            $this->staticData['sumber_dana'] = Transaksi::whereNotNull('sumberdana')
                ->where('sumberdana', '!=', '')
                ->pluck('sumberdana')
                ->unique()
                ->values()
                ->toArray();
                
            if (count($this->staticData['sumber_dana']) === 1) {
                $this->state['sumber_dana'] = $this->staticData['sumber_dana'][0];
                $this->hitungSaldo();
            }
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this, 'error', 'Gagal memuat data statis.');
        }
    }

    public function getDetail($uuid)
    {
        try {
            // Diubah agar mengizinkan status draft (0) atau status ditolak (2, 4, 6)
            $editData = Pengajuan::with(['skpd'])->where('uuid', '=', $uuid)->whereIn('status', [0, 2, 4, 6]);
            if (!$this->isAdmin) {
                $editData = $editData->where('id_creator', '=', Auth::id());
            }
            $this->editData = $editData->firstOrFail();
        } catch (\Throwable $th) {
            abort(404);
        }
    }

    public function setState()
    {
        if (isset($this->editData) && $this->editData->skpd) {
            $this->state = [
                'id_skpd' => $this->editData->skpd->uuid ?? $this->editData->skpd->id,
                'kegiatan' => $this->editData->kegiatan,
                'sub_kegiatan' => $this->editData->sub_kegiatan,
                'pekerjaan' => $this->editData->pekerjaan,
                'kode_rekening_belanja' => $this->editData->kode_rekening_belanja,
                'nama_rekening_belanja' => $this->editData->nama_rekening_belanja,
                'sumber_dana' => $this->editData->sumber_dana,
                'nomor_sp_spk' => $this->editData->nomor_sp_spk,
                'lokasi' => $this->editData->lokasi,
                'nomor_spm' => $this->editData->nomor_spm,
                'tanggal_spm' => $this->editData->tanggal_spm,
                'nominal' => $this->editData->nominal,
                'nama_pihak_ketiga' => $this->editData->nama_pihak_ketiga,
                'nomor_rekening' => $this->editData->nomor_rekening,
                'nama_bank' => $this->editData->nama_bank,
                'jangka_kontrak' => $this->editData->jangka_kontrak,
                'tanggal_mulai_pekerjaan' => $this->editData->tanggal_mulai_pekerjaan,
                'tanggal_selesai_pekerjaan' => $this->editData->tanggal_selesai_pekerjaan,
                'keterangan' => $this->editData->keterangan,
                'nip_pa_kpa' => $this->editData->nip_pa_kpa,
                'nama_pa_kpa' => $this->editData->nama_pa_kpa,
                'jabatan_pa_kpa' => $this->editData->jabatan_pa_kpa,
                'nip_ppk' => $this->editData->nip_ppk,
                'nama_ppk' => $this->editData->nama_ppk,
                'jabatan_ppk' => $this->editData->jabatan_ppk,
            ];
            $this->hitungSaldo();
        }
    }

    #[Layout('layouts.master')]
    public function render()
    {
        return view('livewire.pencairan.barjas-kontrak');
    }

    public function actionForm()
    {
        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Mohon lengkapi semua field yang wajib diisi!']);
            return;
        }

        if ((float)$this->state['nominal'] > $this->saldoTersedia) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Saldo tidak cukup!']);
            return;
        }

        if (isset($this->editData)) {
            $this->doUpdate();
        } else {
            $this->doCreate();
        }
    }

    public function doCreate()
    {
        DB::beginTransaction();
        try {
            $skpd = Skpd::where('uuid', '=', $this->state['id_skpd'])->firstOrFail();
            $nominalDiajukan = (float) $this->state['nominal'];
            $sumberDana = $this->state['sumber_dana'];

            $saldoTotal = Transaksi::where('sumberdana', $sumberDana)->sum('nominal');

            if ($nominalDiajukan > $saldoTotal) {
                $this->dispatch('alert', ['type' => 'error', 'message' => 'Saldo sumber dana tidak mencukupi!']);
                DB::rollBack();
                return;
            }

            $data = Pengajuan::create([
                'id_skpd' => $skpd->id,
                'kode_skpd' => $skpd->kode_skpd,
                'nama_skpd' => $skpd->nama_skpd,
                'kode_jenis_pengajuan' => 'ls-belanja-barang-dan-jasa-kontrak',
                'nama_jenis_pengajuan' => 'LS - Belanja Barang dan Jasa | Kontrak',
                'kegiatan' => $this->state['kegiatan'] ?? null,
                'sub_kegiatan' => $this->state['sub_kegiatan'] ?? null,
                'pekerjaan' => $this->state['pekerjaan'] ?? null,
                'kode_rekening_belanja' => $this->state['kode_rekening_belanja'] ?? null,
                'nama_rekening_belanja' => $this->state['nama_rekening_belanja'] ?? null,
                'sumber_dana' => $sumberDana,
                'nomor_sp_spk' => $this->state['nomor_sp_spk'] ?? null,
                'lokasi' => $this->state['lokasi'] ?? null,
                'nomor_spm' => $this->state['nomor_spm'] ?? null,
                'tanggal_spm' => $this->state['tanggal_spm'] ?? null,
                'nominal' => $nominalDiajukan,
                'nama_pihak_ketiga' => $this->state['nama_pihak_ketiga'] ?? null,
                'nomor_rekening' => $this->state['nomor_rekening'] ?? null,
                'nama_bank' => $this->state['nama_bank'] ?? null,
                'jangka_kontrak' => $this->state['jangka_kontrak'] ?? null,
                'tanggal_mulai_pekerjaan' => $this->state['tanggal_mulai_pekerjaan'] ?? null,
                'tanggal_selesai_pekerjaan' => $this->state['tanggal_selesai_pekerjaan'] ?? null,
                'keterangan' => $this->state['keterangan'] ?? null,
                'nip_pa_kpa' => $this->state['nip_pa_kpa'] ?? null,
                'nama_pa_kpa' => $this->state['nama_pa_kpa'] ?? null,
                'jabatan_pa_kpa' => $this->state['jabatan_pa_kpa'] ?? null,
                'nip_ppk' => $this->state['nip_ppk'] ?? null,
                'nama_ppk' => $this->state['nama_ppk'] ?? null,
                'jabatan_ppk' => $this->state['jabatan_ppk'] ?? null,
            ]);

            $transaksi = Transaksi::where('sumberdana', $sumberDana)->first();
            if ($transaksi) {
                $transaksi->nominal -= $nominalDiajukan;
                $transaksi->save();
            }

            $dokumenState = (new MainHelper)->dokumenState['ls-belanja-barang-dan-jasa-kontrak'] ?? [];
            foreach ($dokumenState as $key => $value) {
                PengajuanDokumen::firstOrCreate([
                    'id_pengajuan' => $data->id,
                    'kode_jenis_dokumen' => $value['type'],
                    'nama_jenis_dokumen' => $value['title'],
                ]);
            }

            DB::commit();
            (new MainHelper)->doAlert($this, 'success', 'Data Berhasil di-Buat dan Saldo Telah Dipotong !');
            return $this->redirect(route('pencairan.barjas-kontrak.detail', ['uuid' => $data->uuid]), navigate: true);
        } catch (\Throwable $th) {
            DB::rollBack();
            (new MainHelper)->doAlert($this, 'error', 'Terjadi kesalahan sistem: ' . $th->getMessage());
        }
    }

    public function doUpdate()
    {
        DB::beginTransaction();
        try {
            $skpd = Skpd::where('uuid', '=', $this->state['id_skpd'])->firstOrFail();
            
            // Diubah juga agar aman saat mengambil data pengajuan yang berstatus ditolak
            $data = Pengajuan::where('uuid', '=', $this->editData->uuid)
                ->whereIn('status', [0, 2, 4, 6])
                ->firstOrFail();
            
            $nominalBaru = (float) $this->state['nominal'];
            $nominalLama = (float) $data->nominal;
            $selisih = $nominalBaru - $nominalLama; 

            if ($selisih != 0) {
                $transaksi = Transaksi::where('sumberdana', $this->state['sumber_dana'])->first();
                if ($transaksi) {
                    $transaksi->nominal -= $selisih;
                    $transaksi->save();
                }
            }

            $data->update([
                'id_skpd' => $skpd->id,
                'kode_skpd' => $skpd->kode_skpd,
                'nama_skpd' => $skpd->nama_skpd,
                'kegiatan' => $this->state['kegiatan'] ?? null,
                'sub_kegiatan' => $this->state['sub_kegiatan'] ?? null,
                'pekerjaan' => $this->state['pekerjaan'] ?? null,
                'kode_rekening_belanja' => $this->state['kode_rekening_belanja'] ?? null,
                'nama_rekening_belanja' => $this->state['nama_rekening_belanja'] ?? null,
                'sumber_dana' => $this->state['sumber_dana'] ?? null,
                'nomor_sp_spk' => $this->state['nomor_sp_spk'] ?? null,
                'lokasi' => $this->state['lokasi'] ?? null,
                'nomor_spm' => $this->state['nomor_spm'] ?? null,
                'tanggal_spm' => $this->state['tanggal_spm'] ?? null,
                'nominal' => $nominalBaru,
                'nama_pihak_ketiga' => $this->state['nama_pihak_ketiga'] ?? null,
                'nomor_rekening' => $this->state['nomor_rekening'] ?? null,
                'nama_bank' => $this->state['nama_bank'] ?? null,
                'jangka_kontrak' => $this->state['jangka_kontrak'] ?? null,
                'tanggal_mulai_pekerjaan' => $this->state['tanggal_mulai_pekerjaan'] ?? null,
                'tanggal_selesai_pekerjaan' => $this->state['tanggal_selesai_pekerjaan'] ?? null,
                'keterangan' => $this->state['keterangan'] ?? null,
                'nip_pa_kpa' => $this->state['nip_pa_kpa'] ?? null,
                'nama_pa_kpa' => $this->state['nama_pa_kpa'] ?? null,
                'jabatan_pa_kpa' => $this->state['jabatan_pa_kpa'] ?? null,
                'nip_ppk' => $this->state['nip_ppk'] ?? null,
                'nama_ppk' => $this->state['nama_ppk'] ?? null,
                'jabatan_ppk' => $this->state['jabatan_ppk'] ?? null,
            ]);

            DB::commit();
            (new MainHelper)->doAlert($this, 'info', 'Perubahan Data Berhasil di-Simpan !');
            return $this->redirect(route('pencairan.barjas-kontrak.detail', ['uuid' => $data->uuid]), navigate: true);
        } catch (\Throwable $th) {
            DB::rollBack();
            (new MainHelper)->doAlert($this, 'error', 'Gagal memperbarui data: ' . $th->getMessage());
        }
    }

    public function hitungSaldo()
    {
        if (empty($this->state['sumber_dana'])) {
            $this->saldoTersedia = 0;
            return;
        }
        $this->saldoTersedia = Transaksi::where('sumberdana', $this->state['sumber_dana'])->sum('nominal');
    }

    #[On('selectedSkpd')]
    public function selectedSkpd($value)
    {
        $tomSelectData = $this->tomSelectData;
        if ($value !== null) {
            $this->state['id_skpd'] = $value['uuid'];
            $tomSelectData['skpd']['value'] = $value['uuid'];
            $this->dispatch('setTomSelect', $tomSelectData);
        }
    }

    public function resetSelectedSkpd()
    {
        $this->state['id_skpd'] = null;
        $tomSelectData = $this->tomSelectData;
        $this->dispatch('setTomSelect', $tomSelectData);
    }
}