<?php



namespace App\Livewire\Laporan;



use App\Helpers\MainHelper;

use App\Models\Skpd;

use App\Models\Pengajuan;

use Illuminate\Support\Facades\Auth;

use Livewire\Attributes\Layout;

use Livewire\Attributes\Locked;

use Livewire\Attributes\On;

use Livewire\Component;



class MainIndex extends Component

{

    // Form State

    public $state = [];



    #[Locked]

    public $params = [

        'nama_jenis_pengajuan' => null, // Sudah disesuaikan dengan nama kolom DB

        'id_skpd' => null,

        'tanggal_start' => null,

        'tanggal_end' => null,

    ];



    public $canSubmit = false;

    // End Form State



    // Static Data 

    public $staticData = [

        'skpd' => [],

        'jenis_pengajuan' => [], 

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
        $this->isAdmin = Auth::user()->hasAnyRole(['MeGGi', 'Administrator', 'Validator']);

        $this->state = $this->params;

        if (! $this->isAdmin) {
            $userSkpd = Auth::user()->skpd;
            if ($userSkpd) {
                $this->state['id_skpd'] = $userSkpd->uuid;
                $this->tomSelectData['skpd']['value'] = $userSkpd->uuid;
            }
        }

        $this->getStaticData();
        $this->refreshCanSubmit();
    }

    public function getStaticData()
    {
        try {
            // Ambil Data SKPD
            if ($this->isAdmin) {
                $getSkpd = Skpd::query()
                    ->whereHas('pengajuans', function ($query) {
                        $query->whereIn('status', [5, 7]);
                    })
                    ->orderBy('kode_skpd', 'ASC')
                    ->get();
            } else {
                $getSkpd = Skpd::query()
                    ->where('id', Auth::user()->id_skpd)
                    ->get();
            }

            $this->staticData['skpd'] = $getSkpd;

            // AMBIL DATA BERDASARKAN KOLOM nama_jenis_pengajuan
            $this->staticData['jenis_pengajuan'] = Pengajuan::query()
                ->select('nama_jenis_pengajuan')
                ->whereNotNull('nama_jenis_pengajuan')
                ->distinct()
                ->orderBy('nama_jenis_pengajuan', 'ASC')
                ->pluck('nama_jenis_pengajuan')
                ->all();

        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this);
        }
    }



    #[Layout('layouts.master')]

    public function render()

    {

        return view('livewire.laporan.main-index');

    }



    public function updatedStateTanggalStart(): void
    {
        $this->refreshCanSubmit();
    }

    public function updatedStateTanggalEnd(): void
    {
        $this->refreshCanSubmit();
    }

    public function updatedStateNamaJenisPengajuan(): void
    {
        $this->refreshCanSubmit();
    }

    public function updatedStateIdSkpd(): void
    {
        $this->refreshCanSubmit();
    }

    public function setJenisPengajuan(?string $jenis): void
    {
        $this->state['nama_jenis_pengajuan'] = $jenis ?: null;
        $this->refreshCanSubmit();
    }

    public function updatedState(mixed $value = null, ?string $key = null): void
    {
        $this->refreshCanSubmit();
    }

    private function refreshCanSubmit(): void
    {
        $this->canSubmit = filled($this->state['id_skpd'] ?? null)
            && filled($this->state['tanggal_start'] ?? null)
            && filled($this->state['tanggal_end'] ?? null);
    }

    // Event untuk menangkap pilihan dari Blade

    #[On('selectedJenis')]

    public function selectedJenis($value)

    {

        if ($value !== null) {

            $this->state['nama_jenis_pengajuan'] = $value;
            $this->refreshCanSubmit();

        }

    }



    // Event SKPD
    #[On('selectedSkpd')]
    public function selectedSkpd($value)
    {
        if (! $this->isAdmin) {
            return;
        }

        $tomSelectData = $this->tomSelectData;

        if ($value !== null) {
            $this->state['id_skpd'] = $value['uuid'];
            $this->refreshCanSubmit();

            $tomSelectData['skpd']['selectId'] = 'skpd';
            $tomSelectData['skpd']['value'] = $value['uuid'];
            $tomSelectData['skpd']['option'] = null;
        }

        $this->dispatch('setTomSelect', $tomSelectData);
    }

    public function resetSelectedSkpd()
    {
        if (! $this->isAdmin) {
            return;
        }

        $this->state['id_skpd'] = null;
        $this->refreshCanSubmit();

        $tomSelectData = $this->tomSelectData;

        $this->dispatch('setTomSelect', $tomSelectData);
    }

}