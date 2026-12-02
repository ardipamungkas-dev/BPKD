<?php

namespace App\Livewire\Verifikasi;

use App\Helpers\MainHelper;
use App\Models\Pengajuan;
use App\Models\Skpd;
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
            1 => 'Menunggu Verifikasi 1',
            2 => 'Verifikasi 1 Ditolak',
            3 => 'Terverifikasi 1, Menunggu Verifikasi 2',
        ],
        'list_jenis' => [],
    ];

    // Tom Select
    #[Locked]
    public $tomSelectData = [
        'kelompok_skpd' => [
            'selectId' => 'kelompok_skpd',
            'value' => '',
            'option' => null,
        ],
    ];

    // Filter 
    #[Url(except: '')]
    public ?string $search = '';

    #[Url(except: 'created_at')]
    public $order_by = 'created_at';

    #[Url(except: 'DESC')]
    public $order_type = 'DESC';

    #[Url(except: '')]
    public $status = 1; // Default menampilkan Menunggu Verifikasi 1

    #[Url(except: '')]
    public $jenis = '';

    #[Url(except: '')]
    public $filter_tahun = ''; 
    // End Filter

    // User Info
    #[Locked]
    public $isAdmin = false;

    public function mount()
    {
        $this->isAdmin = Auth::user()->is_admin;
        $this->getStaticData();
    }

    public function getStaticData()
    {
        try {
            $getSkpd = Skpd::where('status', '=', 1);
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
        $data = Pengajuan::query();

        // 1. Filter SKPD (Tetap pertahankan)
        if (!$this->isAdmin) {
            $data = $data->where('id_skpd', '=', Auth::user()->id_skpd);
        }

        // 2. Filter Status Dinamis untuk Verifikasi 1
        if ($this->status !== '' && $this->status !== null) {
            // Jika user memilih salah satu status di dropdown
            $data = $data->where('status', '=', $this->status);
        } else {
            // Jika user memilih "Semua Status", tampilkan semua data yang masuk dalam ranah Verifikasi 1 (status 1, 2, dan 3)
            $data = $data->whereIn('status', [1, 2, 3]);
        }

        // 3. Filter Jenis Pencairan
        if (!empty($this->jenis)) {
            $data = $data->where('kode_jenis_pengajuan', '=', $this->jenis);
        }

        // 4. Filter Tahun
        if (!empty($this->filter_tahun)) {
            $data = $data->whereYear('created_at', '=', $this->filter_tahun);
        }
       
        // 5. Pencarian Keyword
        if ($this->search != null) {
            $data = $data->where(function ($q) {
                $q->where('nama_jenis_pengajuan', 'LIKE', '%' . $this->search . '%')
                  ->orWhere('nomor_spm', 'LIKE', '%' . $this->search . '%');
            });
        }

        $data = $data->orderBy($this->order_by, $this->order_type);
        $data = $data->paginate(10);

        return view('livewire.verifikasi.main-index', [
            'data' => $data
        ]);
    }

    // Filter Hooks
    public function updatedSearch($value)
    {
        $this->resetPage();
    }

    public function updatedStatus($value)
    {
        $this->resetPage();
    }

    public function updatedJenis($value)
    {
        $this->resetPage();
    }

    public function updatedFilterTahun($value)
    {
        $this->resetPage();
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

    public function actionPath($jenis, $uuid, $action)
    {
        $route = false;

        switch ($jenis) {
            case 'ls-belanja-barang-dan-jasa-kontrak':
                $route = route('verifikasi.barjas-kontrak.' . $action, ['uuid' => $uuid]);
                break;
            case 'ls-belanja-barang-dan-jasa-non-kontrak':
                $route = route('verifikasi.barjas-non-kontrak.' . $action, ['uuid' => $uuid]);
                break;
            case 'ls-hibah-dan-bansos':
                $route = route('verifikasi.hibah-bansos.' . $action, ['uuid' => $uuid]);
                break;
            case 'tambah-uang':
                $route = route('verifikasi.tambah-uang.' . $action, ['uuid' => $uuid]);
                break;
            case 'tunjangan-kinerja':
                $route = route('verifikasi.tunjangan-kinerja.' . $action, ['uuid' => $uuid]);
                break;
            case 'gaji-jkk-jkm-bpjs':
                $route = route('verifikasi.gaji-jkk-jkm-bpjs.' . $action, ['uuid' => $uuid]);
                break;
            case 'up-gu':
                $route = route('verifikasi.up-gu.' . $action, ['uuid' => $uuid]);
                break;

            default:
                $route = false;
                break;
        }

        return $route;
    }

    // Action
    public function doDetail($jenis, $uuid)
    {
        if (!$route = $this->actionPath($jenis, $uuid, 'detail')) return (new MainHelper)->doAlert($this);
        $this->redirect($route, navigate: true);
    }

    public function dummy()
    {
        $this->redirect('/pencairan/formulir', navigate: true);
    }
}