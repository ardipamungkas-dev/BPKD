<?php

namespace App\Livewire\Monet;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class KategoriForm extends Component
{
    use WithPagination;

    // Properti Form Input
    public $dinas;
    public $nama_sumber_dana; 
    public $subname; 
    public $kategori; // Menghindari sisa state lama
    
    // Properti Pendukung CRUD
    public $selectedId;
    public $deleteId;
    public $deleteType;
    public $isEdit = false;
    public $currentModalType = ''; 
    
    // Properti Toolbar Datatable
    public $perPageDinas = 10;
    public $searchDinas = ''; 
    public $perPageSumber = 10;
    public $searchSumber = ''; 
    public $perPageSub = 10;   
    public $searchSub = '';    

    protected $queryString = [
        'searchDinas' => ['except' => ''],
        'searchSumber' => ['except' => ''],
        'searchSub' => ['except' => ''],
    ];

    public function mount()
    {
        $this->nama_sumber_dana = '';
        $this->dinas = '';
        $this->subname = '';
        $this->kategori = '';
    }

    public function updatedPerPageDinas() { $this->resetPage('pageDinas'); }
    public function updatedSearchDinas() { $this->resetPage('pageDinas'); }
    public function updatedPerPageSumber() { $this->resetPage('pageSumber'); }
    public function updatedSearchSumber() { $this->resetPage('pageSumber'); }
    public function updatedPerPageSub() { $this->resetPage('pageSub'); }
    public function updatedSearchSub() { $this->resetPage('pageSub'); }

    public function resetForm()
    {
        $this->dinas = null;
        $this->kategori = null;
        $this->nama_sumber_dana = null;
        $this->subname = null;
        $this->selectedId = null;
        $this->deleteId = null;
        $this->deleteType = '';
        $this->isEdit = false;
        $this->currentModalType = '';
        $this->resetErrorBag();
    }

    public function editDinas($id)
    {
        $this->resetForm();
        $this->isEdit = true;
        $this->selectedId = $id;
        $this->currentModalType = 'dinas';

        $data = DB::table('kategori')->where('id', $id)->first();
        if ($data) {
            $this->dinas = $data->dinas;
            $this->dispatch('openModal', modalId: 'my_modal_dinas');
        }
    }

    public function editSumberDana($id)
    {
        $this->resetForm();
        $this->isEdit = true;
        $this->selectedId = $id;
        $this->currentModalType = 'sumber';

        $data = DB::table('sumber_dana')->where('id', $id)->first();
        if ($data) {
            $this->nama_sumber_dana = $data->nama_sumber_dana;
            $this->dispatch('openModal', modalId: 'my_modal_sumber');
        }
    }

    public function editSub($id)
    {
        $this->resetForm();
        $this->isEdit = true;
        $this->selectedId = $id;
        $this->currentModalType = 'sub';

        $data = DB::table('subkategori')->where('id', $id)->first();
        if ($data) {
            $this->subname = $data->subname;
            $this->dispatch('openModal', modalId: 'my_modal_sub');
        }
    }

    public function saveDinas()
    {
        $this->validate(['dinas' => 'required|min:3']);

        if ($this->isEdit && $this->currentModalType === 'dinas') {
            DB::table('kategori')->where('id', $this->selectedId)->update([
                'dinas'      => $this->dinas,
                'updated_at' => now(),
            ]);
            session()->flash('message', 'Data Dinas berhasil diperbarui!');
        } else {
            DB::table('kategori')->insert([
                'jenis'      => 'dinas', 
                'dinas'      => $this->dinas,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            session()->flash('message', 'Data Dinas berhasil disimpan!');
        }

        $this->resetForm();
        $this->dispatch('closeModal'); 
    }

    public function saveSumberDana()
    {
        $this->validate(['nama_sumber_dana' => 'required|min:2']);

        if ($this->isEdit && $this->currentModalType === 'sumber') {
            DB::table('sumber_dana')->where('id', $this->selectedId)->update([
                'nama_sumber_dana' => $this->nama_sumber_dana,
                'updated_at'       => now(),
            ]);
            session()->flash('message', 'Data Sumber Dana berhasil diperbarui!');
        } else {
            DB::table('sumber_dana')->insert([
                'nama_sumber_dana' => $this->nama_sumber_dana,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
            session()->flash('message', 'Data Sumber Dana berhasil disimpan!');
        }

        $this->resetForm();
        $this->dispatch('closeModal'); 
    }

    public function saveSub()
    {
        $this->validate(['subname' => 'required|min:3']);

        if ($this->isEdit && $this->currentModalType === 'sub') {
            DB::table('subkategori')->where('id', $this->selectedId)->update([
                'subname'    => $this->subname,
                'updated_at' => now(),
            ]);
            session()->flash('message', 'Data Sub Kegiatan berhasil diperbarui!');
        } else {
            DB::table('subkategori')->insert([
                'subname'    => $this->subname,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            session()->flash('message', 'Data Sub Kegiatan berhasil disimpan!');
        }

        $this->resetForm();
        $this->dispatch('closeModal'); 
    }

    public function confirmDelete($id, $type)
    {
        $this->deleteId = $id;
        $this->deleteType = $type;
        $this->dispatch('openModal', modalId: 'my_modal_confirm_delete');
    }

    public function executeDelete()
    {
        if ($this->deleteType === 'dinas') {
            DB::table('kategori')->where('id', $this->deleteId)->delete();
        } elseif ($this->deleteType === 'sumber') {
            DB::table('sumber_dana')->where('id', $this->deleteId)->delete();
        } elseif ($this->deleteType === 'sub') {
            DB::table('subkategori')->where('id', $this->deleteId)->delete();
        }

        session()->flash('message', 'Data berhasil dihapus!');
        $this->resetForm();
        $this->dispatch('closeModal');
    }

    public function render()
    {
        $searchDinasLower = strtolower($this->searchDinas);
        $searchSumberLower = strtolower($this->searchSumber);
        $searchSubLower = strtolower($this->searchSub);

        $dataDinas = DB::table('kategori')
            ->whereRaw('LOWER(dinas) LIKE ?', ['%' . $searchDinasLower . '%'])
            ->orderBy('id', 'desc')
            ->paginate($this->perPageDinas, ['*'], 'pageDinas');

        $dataSumber = DB::table('sumber_dana')
            ->whereRaw('LOWER(nama_sumber_dana) LIKE ?', ['%' . $searchSumberLower . '%'])
            ->orderBy('id', 'desc')
            ->paginate($this->perPageSumber, ['*'], 'pageSumber');

        $dataSub = DB::table('subkategori')
            ->whereRaw('LOWER(subname) LIKE ?', ['%' . $searchSubLower . '%'])
            ->orderBy('id', 'desc')
            ->paginate($this->perPageSub, ['*'], 'pageSub');

        return view('livewire.monet.kategori-form', [
            'dataDinas'  => $dataDinas,
            'dataSumber' => $dataSumber,
            'dataSub'    => $dataSub,
        ])->layout('layouts.master');
    }
}