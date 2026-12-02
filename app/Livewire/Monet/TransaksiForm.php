<?php

namespace App\Livewire\Monet;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class TransaksiForm extends Component
{
    public $tanggal, $tahun, $sumberdana, $subkategori, $pagu, $nominal, $keterangan;
    public $kolom_silva, $sp2d, $sisa_transfer, $tahapan, $tb_nomorsts, $tb_nominalpengembalian, $tgl_pengembalian;

    protected $rules = [
        'tanggal' => 'required|date',
        'nominal' => 'required|numeric',
    ];

    public function save()
    {
        $this->validate();

        DB::connection('mysql_monet')->table('transaksi')->insert([
            'tanggal' => $this->tanggal,
            'tahun' => $this->tahun,
            'sumberdana' => $this->sumberdana,
            'subkategori' => $this->subkategori,
            'pagu' => $this->pagu,
            'nominal' => $this->nominal,
            'keterangan' => $this->keterangan,
            'kolom_silva' => $this->kolom_silva,
            'sp2d' => $this->sp2d,
            'sisa_transfer' => $this->sisa_transfer,
            'tahapan' => $this->tahapan,
            'tb_nomorsts' => $this->tb_nomorsts,
            'tb_nominalpengembalian' => $this->tb_nominalpengembalian,
            'tgl_pengembalian' => $this->tgl_pengembalian,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->flash('message', 'Data Transaksi berhasil diposting ke Si Monet!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.monet.transaksi-form')->layout('layouts.app');
    }
}