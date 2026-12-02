<?php

namespace App\Livewire\ImportTukin;

use App\Models\DataTukin;
use App\Models\Skpd;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class SkpdList extends Component
{
    public ?int $selectedSkpd = null;
    public int $slide = 1;
    public string $search = '';

    public function openSkpd(int $id): void
    {
        $isAdmin = Auth::user()->hasAnyRole(['MeGGi', 'Administrator']);

        abort_unless($isAdmin || (int) Auth::user()->id_skpd === $id, 403);

        $this->selectedSkpd = $id;
    }

    public function closeSkpd(): void
    {
        $this->selectedSkpd = null;
    }

    public function nextSlide(): void
    {
        $this->slide++;
    }

    public function previousSlide(): void
    {
        $this->slide = max(1, $this->slide - 1);
    }

    public function updatedSearch(): void
    {
        $this->slide = 1;
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $query = Skpd::query()
            ->withCount(['dataTukins as jumlah_tukin'])
            ->where(function ($builder) {
                $builder->where('nama_skpd', 'not like', 'SD %')
                    ->where('nama_skpd', 'not like', 'SD-%')
                    ->where('nama_skpd', 'not like', 'SDN %')
                    ->where('nama_skpd', 'not like', 'SMP %')
                    ->where('nama_skpd', 'not like', 'SMP-%')
                    ->where('nama_skpd', 'not like', 'TK %')
                    ->where('nama_skpd', 'not like', 'TK-%')
                    ->where('nama_skpd', 'not like', 'PAUD %')
                    ->where('nama_skpd', 'not like', 'PAUD-%')
                    ->where('nama_skpd', 'not like', 'RSUD%')
                    ->where('nama_skpd', 'not like', 'UPTD%');
            })
            ->orderBy('kode_skpd');

        if (trim($this->search) !== '') {
            $search = trim($this->search);
            $query->where(function ($builder) use ($search) {
                $builder->where('kode_skpd', 'like', '%' . $search . '%')
                    ->orWhere('nama_skpd', 'like', '%' . $search . '%');
            });
        }

        if (! Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])) {
            $query->where('id', Auth::user()->id_skpd);
        }

        $allSkpds = $query->get();

        $totalSlides = max(1, (int) ceil($allSkpds->count() / 10));
        $this->slide = min($this->slide, $totalSlides);
        $skpds = $allSkpds->forPage($this->slide, 10);

        $skpd = $this->selectedSkpd ? (clone $query)->whereKey($this->selectedSkpd)->first() : null;
        $this->selectedSkpd = $skpd?->id;
        $data = $skpd
            ? DataTukin::where('id_skpd', $skpd->id)->latest('tgl_tukin')->paginate(10)
            : null;

        return view('livewire.import-tukin.skpd-list', compact('skpds', 'skpd', 'data', 'totalSlides'));
    }
}
