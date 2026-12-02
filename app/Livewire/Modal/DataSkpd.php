<?php

namespace App\Livewire\Modal;

use App\Helpers\MainHelper;
use App\Models\Skpd;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DataSkpd extends Component
{
    use WithPagination;

    public $search = "";
    public $modal = false;

    #[Locked]
    public $tingkat = 0;

    #[Locked]
    public $all = 0;

    #[Locked]
    public bool $pengajuanOnly = false;

    public function mount($tingkat = 0, $all = false, $pengajuanOnly = false)
    {
        $this->tingkat = $tingkat;
        $this->all = $all;
        $this->pengajuanOnly = (bool) $pengajuanOnly;
    }

    public function render()
    {
        $data = new Skpd();

        if (!$this->all && !Auth::user()->is_admin) {
            $data = $data->where('id', '=', Auth::user()->id_skpd);
        }

        if ($this->tingkat > 0) {
            $data = $data->where('tingkat', '=', $this->tingkat);
        }

        if ($this->pengajuanOnly) {
            $data = $data->whereHas('pengajuans', function ($query) {
                $query->whereIn('status', [5, 7]);
            });
        }

        if ($this->search) {
            $search = $this->search;
            $data = $data->where(function ($query) use ($search) {
                $query->where('kode_skpd', 'LIKE', '%' . $search . '%')
                    ->orWhere('nama_skpd', 'LIKE', '%' . $search . '%');
            });
        }

        $data = $data->paginate(5);

        return view('livewire.modal.data-skpd', [
            'data' => $data,
        ]);
    }

    #[On('open-data-skpd-modal')]
    public function openModal()
    {
        $this->reset('search');
        $this->modal = true;
    }

    #[On('close-data-skpd-modal')]
    public function closeModal()
    {
        $this->reset('search');
        $this->modal = false;
    }

    public function selectSkpd($uuid)
    {
        try {
            $data = Skpd::where('uuid', '=', $uuid)->firstOrFail();

            // Kirim data ke form utama dan tutup modal
            $this->dispatch('selectedSkpd', $data->toArray());
            $this->modal = false;
        } catch (\Throwable $th) {
            (new MainHelper)->doAlert($this);
        }
    }
}