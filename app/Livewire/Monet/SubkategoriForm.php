<?php

namespace App\Livewire\Monet;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class SubkategoriForm extends Component
{
    public $subname;

    protected function rules() {
        return [
            // Cek unique langsung ke koneksi database mysql_monet
            'subname' => 'nullable|string|max:100|unique:mysql_monet.subkategori,subname',
        ];
    }

    public function save()
    {
        $this->validate();

        DB::connection('mysql_monet')->table('subkategori')->insert([
            'subname' => $this->subname,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->flash('message', 'Subkategori baru berhasil ditambahkan!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.monet.subkategori-form')->layout('layouts.app');
    }
}