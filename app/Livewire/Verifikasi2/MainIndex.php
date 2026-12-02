<?php

namespace App\Livewire\Verifikasi2;

use App\Helpers\MainHelper;
use App\Models\Pengajuan;
use App\Models\Skpd;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class MainIndex extends Component
{
    use WithPagination;

    #[Locked]
    public $staticData = [
        'kelompok_skpd' => [],
        'status' => [
            3 => 'Menunggu Verifikasi 2',
            4 => 'Verifikasi 2 Ditolak',
            5 => 'Terverifikasi 2, Menunggu Validasi',
        ],
        'list_jenis' => [],
    ];

    #[Locked]
    public $tomSelectData = [
        'kelompok_skpd' => [
            'selectId' => 'kelompok_skpd',
            'value' => '',
            'option' => null,
        ],
    ];

    // Filter Properties
    #[Url(except: '')]
    public ?string $search = '';

    #[Url(except: 'created_at')]
    public $order_by = 'created_at';

    #[Url(except: 'DESC')]
    public $order_type = 'DESC';

    #[Url(except: '3')]
    public $status = '3'; // Diubah agar default langsung memfilter status 3 (Menunggu Verifikasi 2)

    #[Url(except: '')]
    public $jenis = '';

    #[Url(except: '')]
    public $filter_tahun = ''; 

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
            // Jika ingin daftar dropdown SKPD tetap tampil semua untuk verifikator 2, hapus kondisi if di bawah atau biarkan
            // if (!$this->isAdmin) $getSkpd = $getSkpd->where('id', '=', Auth::user()->id_skpd);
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

        // 1. FILTER SKPD DIMATIKAN/DIUBAH 
        // Agar akun verifikator 2 (seperti bagian perbendaharaan) bisa melihat permohonan dari semua SKPD
        /*
        if (!$this->isAdmin) {
            $data = $data->where('id_skpd', '=', Auth::user()->id_skpd);
        }
        */

        // 2. Filter Status Dinamis. Saat kosong, tampilkan semua status.
        if ($this->status !== '' && $this->status !== null) {
            $data = $data->where('status', '=', $this->status);
        } else {
            $data = $data->whereIn('status', [0, 1, 2, 3, 4, 5, 6, 7]);
        }

        // 3. Filter Jenis Pencairan
        if (!empty($this->jenis)) {
            $data = $data->where('kode_jenis_pengajuan', '=', $this->jenis);
        }

        // 4. Filter Tahun berdasarkan created_at
        if (!empty($this->filter_tahun)) {
            $data = $data->whereYear('created_at', '=', $this->filter_tahun);
        }

        // 5. Pencarian Keyword (Nama Jenis Pengajuan atau Nomor SPM)
        if (!empty($this->search)) {
            $data = $data->where(function ($q) {
                $q->where('nama_jenis_pengajuan', 'LIKE', '%' . $this->search . '%')
                  ->orWhere('nomor_spm', 'LIKE', '%' . $this->search . '%');
            });
        }

        return view('livewire.verifikasi2.main-index', [
            'data' => $data->orderBy($this->order_by, $this->order_type)->paginate(10)
        ]);
    }

    // Filter Hooks (Reset Pagination saat filter berubah)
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

    // Sorting Event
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

    public function doDetail($jenis, $uuid)
    {
        $this->redirect(route('verifikasi2.detail', ['uuid' => $uuid]), navigate: true);
    }
}