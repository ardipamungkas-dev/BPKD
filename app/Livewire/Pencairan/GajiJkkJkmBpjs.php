<?php

namespace App\Livewire\Pencairan;

use App\Helpers\MainHelper;
use App\Models\DataGaji;
use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use App\Models\Skpd;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class GajiJkkJkmBpjs extends Component
{
    // Form State
    public $state = [];

    #[Locked]
    public $params = [
        'id_skpd' => null,
        'kegiatan' => null,
        'jenis_pembayaran' => "Gaji PNS",
        'bulan' => "",
        'tahun' => '',
        'nomor_spm' => null,
        'tanggal_spm' => null,
        'nominal' => null,
        'nominal_text' => null,
        'keterangan' => null,
        'nip_pa_kpa' => null,
        'nama_pa_kpa' => null,
        'jabatan_pa_kpa' => null,
        'nip_ppk' => null,
        'nama_ppk' => null,
        'jabatan_ppk' => null,
    ];

    #[Locked]
    public ?Pengajuan $editData;
    // End Form State

    // Static Data 
    #[Locked]
    public $staticData = [
        'skpd' => [],
        'bulan' => [],
        'jenis_pembayaran' => [],
    ];
    // End Static Data

    // Tom Select
    #[Locked]
    public $tomSelectData = [
        'skpd' => [
            'selectId' => 'skpd',
            'value' => '',
            'option' => null,
        ],
    ];
    // End Tom Select

    // User Info
    #[Locked]
    public $isAdmin = false;
    // End User Info

    public function mount($uuid = null)
    {
        $this->isAdmin = Auth::user()->hasAnyRole(['MeGGi', 'Administrator']);

        $this->state = $this->params;
        $this->state['bulan'] = '';
        $this->state['tahun'] = '';
        $this->getStaticData();

        if ($uuid != null) {
            $this->getDetail($uuid);
            $this->setState();
        }
    }

    public function getStaticData()
    {
        try {
            $getSkpd = Skpd::query()
                ->where(function ($query) {
                    $query->whereHas('dataGajis')->orWhereHas('dataTukins');
                });

            if (!$this->isAdmin) {
                $getSkpd->where('id', Auth::user()->id_skpd);
            }

            $getSkpd = $getSkpd->orderBy('kode_skpd', 'ASC')->get();

            $this->staticData['skpd'] = $getSkpd;
            $this->staticData['bulan'] = (new MainHelper)->bulan;
            $this->staticData['jenis_pembayaran'] = [
                'Gaji PNS',
                'P3K',
                'JKK',
                'JKM',
                'BPJS'
            ];
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this);
        }
    }

    public function getDetail($uuid)
    {
        try {

            $editData = Pengajuan::with(['skpd'])->where('uuid', '=', $uuid)->where('status', '=', 0);
            if (!$this->isAdmin) $editData = $editData->where('id_creator', '=', Auth::id());
            $editData = $editData->firstOrFail();
            $this->editData = $editData;
        } catch (\Throwable $th) {
            abort(404);
        }
    }

    public function setState()
    {
        if (isset($this->editData)) {
            $this->state = [
                'id_skpd' => $this->editData->skpd->uuid,
                'kegiatan' => $this->editData->kegiatan,
                'jenis_pembayaran' => $this->editData->jenis_pembayaran,
                'bulan' => (string) $this->editData->kode_bulan,
                'tahun' => (string) ($this->editData->tahun ?? ($this->editData->tanggal_spm ? date('Y', strtotime($this->editData->tanggal_spm)) : now()->year)),
                'nomor_spm' => $this->editData->nomor_spm,
                'tanggal_spm' => $this->editData->tanggal_spm,
                'nominal' => $this->editData->nominal,
                'nominal_text' => number_format($this->editData->nominal, 0, ',', '.'),
                'keterangan' => $this->editData->keterangan,
                'nip_pa_kpa' => $this->editData->nip_pa_kpa,
                'nama_pa_kpa' => $this->editData->nama_pa_kpa,
                'jabatan_pa_kpa' => $this->editData->jabatan_pa_kpa,
                'nip_ppk' => $this->editData->nip_ppk,
                'nama_ppk' => $this->editData->nama_ppk,
                'jabatan_ppk' => $this->editData->jabatan_ppk,
            ];
        }
    }

    #[On('selectedSkpd')]
    public function selectedSkpd($value): void
    {
        if (!is_array($value) || empty($value['uuid'])) {
            return;
        }

        $this->state['id_skpd'] = $value['uuid'];
        $this->tomSelectData['skpd']['value'] = $value['uuid'];
        $this->tomSelectData['skpd']['option'] = null;
        $this->dispatch('setTomSelect', $this->tomSelectData);
    }

    public function updatedStateTahun(): void
    {
        $this->dispatch('refreshGajiSummary');
    }

    public function resetSelectedSkpd(): void
    {
        $this->state['id_skpd'] = null;
        $this->tomSelectData['skpd']['value'] = '';
        $this->tomSelectData['skpd']['option'] = null;
        $this->dispatch('setTomSelect', $this->tomSelectData);
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $skpdId = !empty($this->state['id_skpd'])
            ? Skpd::where('uuid', $this->state['id_skpd'])->value('id')
            : null;
        $gajiBulanQuery = DataGaji::query()->whereRaw('1 = 0');

        if ($skpdId) {
            $gajiBulanQuery = DataGaji::query()
                ->where('id_skpd', $skpdId)
                ->whereNull('deleted_at');

            if (!empty($this->state['bulan'])) {
                $gajiBulanQuery->whereMonth('tgl_gaji', (int) $this->state['bulan']);
            }

            if (!empty($this->state['tahun'])) {
                $gajiBulanQuery->whereYear('tgl_gaji', (int) $this->state['tahun']);
            }
        }

        $totalGajiBulan = (clone $gajiBulanQuery)->sum('jumlah_gaji_dan_tunjangan');
        $jumlahPegawaiGaji = (clone $gajiBulanQuery)->count();

        return view('livewire.pencairan.gaji-jkk-jkm-bpjs', [
            'totalGajiBulan' => $totalGajiBulan,
            'jumlahPegawaiGaji' => $jumlahPegawaiGaji,
        ]);
    }

    public function updatedStateBulan(): void
    {
        $this->dispatch('refreshGajiSummary');
    }

    public function updatedStateIdSkpd(): void
    {
        $this->dispatch('refreshGajiSummary');
    }

    public function actionForm()
    {
        if (isset($this->editData)) {
            $this->doUpdate();
        } else {
            $this->doCreate();
        }
    }

    public function doCreate()
    {
        $this->validate([
            'state.id_skpd' => 'required|string|exists:skpds,uuid',
            'state.kegiatan' => 'required|string',
            'state.jenis_pembayaran' => 'required|string',
            'state.bulan' => 'nullable|string',
            'state.tahun' => 'nullable|integer|min:1970|max:2100',
            'state.nomor_spm' => 'required|string',
            'state.tanggal_spm' => 'required|date',
            'state.nominal' => 'required|numeric',
            'state.nominal_text' => 'required|string',
            'state.keterangan' => 'required|string',
            'state.nip_pa_kpa' => 'required|string',
            'state.nama_pa_kpa' => 'required|string',
            'state.jabatan_pa_kpa' => 'required|string',
            'state.nip_ppk' => 'required|string',
            'state.nama_ppk' => 'required|string',
            'state.jabatan_ppk' => 'required|string',
        ], [], [
            'state.id_skpd' => 'Satuan Kerja Perangkat Daerah (SKPD)',
            'state.kegiatan' => 'Kegiatan',
            'state.jenis_pembayaran' => 'Jenis Pembayaran',
            'state.bulan' => 'Pembayaran Bulan',
            'state.nomor_spm' => 'Nomor SPM',
            'state.tanggal_spm' => 'Tanggal SPM',
            'state.nominal' => 'Nominal',
            'state.nominal_text' => 'Nominal',
            'state.keterangan' => 'Keterangan',
            'state.nip_pa_kpa' => 'NIP PA / KPA',
            'state.nama_pa_kpa' => 'Nama PA / KPA',
            'state.jabatan_pa_kpa' => 'Jabatan PA / KPA',
            'state.nip_ppk' => 'NIP PPK',
            'state.nama_ppk' => 'Nama PPK',
            'state.jabatan_ppk' => 'Jabatan PPK',
        ]);

        DB::beginTransaction();
        try {
            $skpd = Skpd::where('uuid', '=', $this->state['id_skpd'])->firstOrFail();

            $data = Pengajuan::firstOrCreate([
                'id_skpd' => $skpd->id,
                'kode_skpd' => $skpd->kode_skpd,
                'nama_skpd' => $skpd->nama_skpd,

                'kode_jenis_pengajuan' => 'gaji-jkk-jkm-bpjs',
                'nama_jenis_pengajuan' => 'Gaji / JKK / JKM / BPJS',

                'kegiatan' => $this->state['kegiatan'] ?? null,
                'nomor_spm' => $this->state['nomor_spm'] ?? null,
                'tanggal_spm' => $this->state['tanggal_spm'] ?? null,
                'nominal' => (float) $this->state['nominal'] ?? null,
                'keterangan' => $this->state['keterangan'] ?? null,

                'kode_bulan' => $this->state['bulan'] !== '' ? (int) $this->state['bulan'] : null,
                'nama_bulan' => $this->state['bulan'] !== '' ? ($this->staticData['bulan'][$this->state['bulan']] ?? null) : 'Semua Bulan',
                'tahun' => $this->state['tahun'] !== '' ? (int) $this->state['tahun'] : null,
                'jenis_pembayaran' => $this->state['jenis_pembayaran'] ?? null,

                'nip_pa_kpa' => $this->state['nip_pa_kpa'] ?? null,
                'nama_pa_kpa' => $this->state['nama_pa_kpa'] ?? null,
                'jabatan_pa_kpa' => $this->state['jabatan_pa_kpa'] ?? null,

                'nip_ppk' => $this->state['nip_ppk'] ?? null,
                'nama_ppk' => $this->state['nama_ppk'] ?? null,
                'jabatan_ppk' => $this->state['jabatan_ppk'] ?? null,
            ]);

            $dokumenState = (new MainHelper)->dokumenState['gaji-jkk-jkm-bpjs'];
            foreach ($dokumenState as $key => $value) {
                $insertDokumen = PengajuanDokumen::firstOrCreate([
                    'id_pengajuan' => $data->id,

                    'kode_jenis_dokumen' => $value['type'],
                    'nama_jenis_dokumen' => $value['title'],

                    'filename' => null,
                    'disk' => null,
                    'folder' => null,
                    'path' => null,

                    'status_verifikasi' => 0,
                    'id_verifikator' => null,
                    'nama_verifikator' => null,

                    'status_validasi' => 0,
                    'id_validator' => null,
                    'nama_validator' => null,
                ]);
            }

            DB::commit();
            (new MainHelper)->doAlert($this, 'success', 'Data Berhasil di-Buat !');
            return $this->redirect(route('pencairan.gaji-jkk-jkm-bpjs.detail', ['uuid' => $data->uuid]), navigate: true);
        } catch (\Throwable $th) {
            DB::rollBack();
            (new MainHelper)->doAlert($this);
        }
    }

    public function doUpdate()
    {
        $this->validate([
            'state.id_skpd' => 'required|string|exists:skpds,uuid',
            'state.kegiatan' => 'required|string',
            'state.jenis_pembayaran' => 'required|string',
            'state.bulan' => 'nullable|string',
            'state.tahun' => 'nullable|integer|min:1970|max:2100',
            'state.nomor_spm' => 'required|string',
            'state.tanggal_spm' => 'required|date',
            'state.nominal' => 'required|numeric',
            'state.nominal_text' => 'required|string',
            'state.keterangan' => 'required|string',
            'state.nip_pa_kpa' => 'required|string',
            'state.nama_pa_kpa' => 'required|string',
            'state.jabatan_pa_kpa' => 'required|string',
            'state.nip_ppk' => 'required|string',
            'state.nama_ppk' => 'required|string',
            'state.jabatan_ppk' => 'required|string',
        ], [], [
            'state.id_skpd' => 'Satuan Kerja Perangkat Daerah (SKPD)',
            'state.kegiatan' => 'Kegiatan',
            'state.jenis_pembayaran' => 'Jenis Pembayaran',
            'state.bulan' => 'Pembayaran Bulan',
            'state.nomor_spm' => 'Nomor SPM',
            'state.tanggal_spm' => 'Tanggal SPM',
            'state.nominal' => 'Nominal',
            'state.nominal_text' => 'Nominal',
            'state.keterangan' => 'Keterangan',
            'state.nip_pa_kpa' => 'NIP PA / KPA',
            'state.nama_pa_kpa' => 'Nama PA / KPA',
            'state.jabatan_pa_kpa' => 'Jabatan PA / KPA',
            'state.nip_ppk' => 'NIP PPK',
            'state.nama_ppk' => 'Nama PPK',
            'state.jabatan_ppk' => 'Jabatan PPK',
        ]);

        DB::beginTransaction();
        try {
            $skpd = Skpd::where('uuid', '=', $this->state['id_skpd'])->firstOrFail();

            $data = Pengajuan::where('uuid', '=', $this->editData->uuid)->firstOrFail();
            $update = $data->update([
                'id_skpd' => $skpd->id,
                'kode_skpd' => $skpd->kode_skpd,
                'nama_skpd' => $skpd->nama_skpd,

                'kode_jenis_pengajuan' => 'gaji-jkk-jkm-bpjs',
                'nama_jenis_pengajuan' => 'Gaji / JKK / JKM / BPJS',

                'kegiatan' => $this->state['kegiatan'] ?? null,
                'nomor_spm' => $this->state['nomor_spm'] ?? null,
                'tanggal_spm' => $this->state['tanggal_spm'] ?? null,
                'nominal' => (float) $this->state['nominal'] ?? null,
                'keterangan' => $this->state['keterangan'] ?? null,

                'kode_bulan' => $this->state['bulan'] !== '' ? (int) $this->state['bulan'] : null,
                'nama_bulan' => $this->state['bulan'] !== '' ? ($this->staticData['bulan'][$this->state['bulan']] ?? null) : 'Semua Bulan',
                'tahun' => $this->state['tahun'] !== '' ? (int) $this->state['tahun'] : null,
                'jenis_pembayaran' => $this->state['jenis_pembayaran'] ?? null,

                'nip_pa_kpa' => $this->state['nip_pa_kpa'] ?? null,
                'nama_pa_kpa' => $this->state['nama_pa_kpa'] ?? null,
                'jabatan_pa_kpa' => $this->state['jabatan_pa_kpa'] ?? null,

                'nip_ppk' => $this->state['nip_ppk'] ?? null,
                'nama_ppk' => $this->state['nama_ppk'] ?? null,
                'jabatan_ppk' => $this->state['jabatan_ppk'] ?? null,
            ]);

            DB::commit();
            (new MainHelper)->doAlert($this, 'info', 'Perubahan Data Berhasil di-Simpan !');
            return $this->redirect(route('pencairan.gaji-jkk-jkm-bpjs.detail', ['uuid' => $data->uuid]), navigate: true);
        } catch (\Throwable $th) {
            DB::rollBack();
            (new MainHelper)->doAlert($this);
        }
    }

}
