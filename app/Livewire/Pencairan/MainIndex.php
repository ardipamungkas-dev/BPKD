<?php

namespace App\Livewire\Pencairan;

use App\Helpers\MainHelper;
use App\Models\Pengajuan;
use App\Models\Skpd;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class MainIndex extends Component
{
    use WithPagination;

    // Static Data 
    #[Locked]
    public $staticData = [
        'kelompok_skpd' => [],
        'status' => [
            0 => 'Draft / Belum di-Ajukan Verifikasi',
            1 => 'Menunggu Untuk di-Verifikasi',
            2 => 'Verifikasi di-Tolak',
            3 => 'Terverifikasi, Menunggu Untuk di-verifikasi2',
            4 => 'Verifikasi 2 di-Tolak',
            5 => 'Validasi',
            6 => 'Validasi Ditolak',
            7 => 'Data Terverifikasi dan Tervalidasi',
        ],
        'list_jenis' => [],
    ];
    // End Static Data

    // Tom Select
    #[Locked]
    public $tomSelectData = [
        'kelompok_skpd' => [
            'selectId' => 'kelompok_skpd',
            'value' => '',
            'option' => null,
        ],
    ];
    // End Tom Select

    // Filter 
    #[Url(except: '')]
    public ?string $search = '';

    #[Url(except: '')]
    public $order_by = 'created_at';

    #[Url(except: '')]
    public $order_type = 'DESC';

    public $status;
    public $jenis;
    // End Filter

    // User Info
    #[Locked]
    public $isAdmin = false;
    // End User Info

    public function mount()
    {
        $this->isAdmin = Auth::user()->is_admin;
        $this->getStaticData();
    }

    public function getStaticData()
    {
        try {
            $getSkpd = Skpd::where('tingkat', '=', 1);
            if (!$this->isAdmin) $getSkpd = $getSkpd->where('id', '=', Auth::user()->id_skpd);
            $getSkpd = $getSkpd->orderBy('kode_skpd', 'ASC')->get();

            $this->staticData['kelompok_skpd'] = $getSkpd;
            $this->staticData['list_jenis'] = (new MainHelper)->listJenis;
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this);
        }
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $data = new Pengajuan();

        if (!$this->isAdmin) {
            $data = $data->where('id_creator', '=', Auth::id());
        }

        if ($this->search != null) {
            $data = $data->where(function ($q) {
                $q->where('nama_jenis_pengajuan', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('nomor_spm', 'LIKE', '%' . $this->search . '%');
            });
        }

        if ($this->status !== null && $this->status !== '') {
        $data = $data->where('status', '=', (int) $this->status);
    }   

        if ($this->jenis != null) {
            $data = $data->where('kode_jenis_pengajuan', '=', $this->jenis);
        }

        $data = $data->orderBy($this->order_by, $this->order_type);

        $data = $data->paginate(10);

        return view('livewire.pencairan.main-index', [
            'data' => $data
        ]);
    }

    // Event
    #[On('selectedSkpd')]
    public function selectedSkpd($value)
    {
        $tomSelectData = $this->tomSelectData;

        if ($value !== null) {
            $this->state['kode_kelompok_skpd'] = $value['kode_skpd'];
            $this->state['nama_kelompok_skpd'] = $value['nama_skpd'];

            $tomSelectData['kelompok_skpd']['selectId'] = 'kelompok_skpd';
            $tomSelectData['kelompok_skpd']['value'] = $value['kode_skpd'];
            $tomSelectData['kelompok_skpd']['option'] = null;
        }

        $this->dispatch('setTomSelect', $tomSelectData);
    }

    public function resetSelectedSkpd()
    {
        $this->state['kode_kelompok_skpd'] = null;
        $this->state['nama_kelompok_skpd'] = null;
        $tomSelectData = $this->tomSelectData;
        $this->dispatch('setTomSelect', $tomSelectData);
    }

    // Filter Event
    #[On('setOrderBy')]
    public function setOrderBy($field)
    {
        if ($this->order_by === $field) {
            $this->order_type = $this->order_type === 'ASC' ? 'DESC' : 'ASC';
        } else {
            $this->order_by = $field;
            $this->order_type = 'DESC';
        }
    }

    public function updatedSearch($value)
    {
        $this->resetPage();
    }

    public function updatedStatus($value)
    {
        $this->resetPage();
    }

    public function actionPath($jenis, $uuid, $action)
    {
        $route = false;

        switch ($jenis) {
            case 'ls-belanja-barang-dan-jasa-kontrak':
                $route = route('pencairan.barjas-kontrak.' . $action, ['uuid' => $uuid]);
                break;
            case 'ls-belanja-barang-dan-jasa-non-kontrak':
                $route = route('pencairan.barjas-non-kontrak.' . $action, ['uuid' => $uuid]);
                break;
            case 'ls-hibah-dan-bansos':
                $route = route('pencairan.hibah-bansos.' . $action, ['uuid' => $uuid]);
                break;
            case 'tambah-uang':
                $route = route('pencairan.tambah-uang.' . $action, ['uuid' => $uuid]);
                break;
            case 'tunjangan-kinerja':
                $route = route('pencairan.tunjangan-kinerja.' . $action, ['uuid' => $uuid]);
                break;
            case 'gaji-jkk-jkm-bpjs':
                $route = route('pencairan.gaji-jkk-jkm-bpjs.' . $action, ['uuid' => $uuid]);
                break;
            case 'up-gu':
                $route = route('pencairan.up-gu.' . $action, ['uuid' => $uuid]);
                break;

            default:
                $route = false;
                break;
        }

        return $route;
    }

    // Action
    public function doEdit($jenis, $uuid)
    {
        if (!$route = $this->actionPath($jenis, $uuid, 'edit')) return (new MainHelper)->doAlert($this);
        $this->redirect($route, navigate: true);
    }

    public function doDetail($jenis, $uuid)
    {
        if (!$route = $this->actionPath($jenis, $uuid, 'detail')) return (new MainHelper)->doAlert($this);
        $this->redirect($route, navigate: true);
    }

   #[On('doDelete')]
   public function doDelete(String $uuid)
    {
        DB::beginTransaction();
        try {
            $data = Pengajuan::where('uuid', '=', $uuid)->firstOrFail();

            // 1. KEMBALIKAN SALDO (Refund) ke tabel Transaksi
            $transaksi = Transaksi::where('sumberdana', $data->sumber_dana)->first();
            if ($transaksi) {
                $transaksi->nominal += (float) $data->nominal;
                $transaksi->save();
            }

            // 2. Hapus dokumen terkait
            $data->dokumen()->delete();
            
            // 3. Hapus data pengajuannya
            $data->delete();

            DB::commit();
            (new MainHelper)->doAlert($this, 'warning', 'Data Berhasil di-Hapus dan Saldo Telah Dikembalikan!');
        } catch (\Throwable $th) {
            DB::rollBack();
            
            // 🌟 Cek error aslinya jika masih gagal terhapus
            dd($th->getMessage()); 
            
            // (new MainHelper)->doAlert($this);
        }
    }


    public function dummy()
    {
        $this->redirect('/pencairan/formulir', navigate: true);
    }
}
