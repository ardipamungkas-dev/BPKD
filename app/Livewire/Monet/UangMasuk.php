<?php

namespace App\Livewire\Monet;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class UangMasuk extends Component
{
    use WithPagination;

    public $tanggal, $sumberdana, $subkategori, $keterangan, $nominal;
    public $tahapan, $pagu, $sisa_transfer, $kolom_silva, $tahun_anggaran;

    public $filterSumberDana = '';
    public $filterSubKategori = '';
    public $filterTahun = '';

    public $selectedId, $deleteId, $isEdit = false;
    public $perPage = 10, $search = '';

    // Variabel penampung data print
    public $printData = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'filterSumberDana' => ['except' => ''],
        'filterSubKategori' => ['except' => ''],
        'filterTahun' => ['except' => ''],
    ];

    public function mount() { 
        $this->tanggal = date('Y-m-d'); 
        $this->tahun_anggaran = date('Y');
    }

    public function resetForm()
    {
        $this->tanggal = date('Y-m-d');
        $this->tahun_anggaran = date('Y');
        $this->sumberdana = null; $this->subkategori = null; $this->keterangan = null;
        $this->nominal = 0; $this->tahapan = null; $this->pagu = 0;
        $this->sisa_transfer = 0; $this->kolom_silva = 0;
        $this->selectedId = null; $this->deleteId = null;
        $this->isEdit = false;
        $this->resetErrorBag();
    }

    public function resetFilter()
    {
        $this->filterSumberDana = '';
        $this->filterSubKategori = '';
        $this->filterTahun = '';
        $this->resetPage();
        $this->dispatch('closeModalFilter');
    }

    public function applyFilter()
    {
        $this->resetPage();
        $this->dispatch('closeModalFilter');
    }

    // --- FUNGSI PRINT REPORT ---
    public function printReport()
    {
        $query = DB::table('transaksi');

        if (!empty($this->filterSumberDana)) {
            $query->where('sumberdana', 'like', '%' . trim($this->filterSumberDana) . '%');
        }
        if (!empty($this->filterSubKategori)) {
            $query->where('subkategori', 'like', '%' . trim($this->filterSubKategori) . '%');
        }
        if (!empty($this->filterTahun)) {
            $query->where('tahun', 'like', '%' . trim($this->filterTahun) . '%');
        }

        // PERBAIKAN: Ubah object menjadi Array Murni agar Livewire tidak Error 500!
        $this->printData = $query->orderBy('tanggal', 'desc')->get()->map(function($item) {
            return (array) $item;
        })->toArray();

        // Memicu javascript untuk buka dialog print
        $this->dispatch('trigger-print');
    }

    // --- FUNGSI EXPORT EXCEL ---
    public function exportExcel()
    {
        $query = DB::table('transaksi');

        if (!empty($this->filterSumberDana)) {
            $query->where('sumberdana', 'like', '%' . trim($this->filterSumberDana) . '%');
        }
        if (!empty($this->filterSubKategori)) {
            $query->where('subkategori', 'like', '%' . trim($this->filterSubKategori) . '%');
        }
        if (!empty($this->filterTahun)) {
            $query->where('tahun', 'like', '%' . trim($this->filterTahun) . '%');
        }

        $data = $query->orderBy('tanggal', 'desc')->get();
        $filename = 'Laporan_Uang_Masuk_' . date('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($data) {
            echo "<table border='1'>";
            echo "<thead style='background-color: #2563eb; color: #ffffff; font-weight: bold;'>";
            echo "<tr>";
            echo "<th style='padding: 8px;'>NO</th>";
            echo "<th style='padding: 8px;'>TANGGAL</th>";
            echo "<th style='padding: 8px;'>SUMBER DANA</th>";
            echo "<th style='padding: 8px;'>SUB KATEGORI</th>";
            echo "<th style='padding: 8px;'>TAHAPAN</th>";
            echo "<th style='padding: 8px;'>PAGU</th>";
            echo "<th style='padding: 8px;'>TERIMA</th>";
            echo "<th style='padding: 8px;'>SISA</th>";
            echo "<th style='padding: 8px;'>SILPA</th>";
            echo "<th style='padding: 8px;'>KETERANGAN</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            foreach ($data as $index => $item) {
                echo "<tr>";
                echo "<td style='text-align:center;'>" . ($index + 1) . "</td>";
                echo "<td style='text-align:center;'>" . date('d-m-Y', strtotime($item->tanggal)) . "</td>";
                echo "<td>" . e($item->sumberdana) . "</td>";
                echo "<td>" . e($item->subkategori) . "</td>";
                echo "<td>" . e($item->tahapan) . "</td>";
                echo "<td style='text-align:right;'>" . (float)$item->pagu . "</td>";
                echo "<td style='text-align:right;'>" . (float)$item->nominal . "</td>";
                echo "<td style='text-align:right;'>" . (float)$item->sisa_transfer . "</td>";
                echo "<td style='text-align:right;'>" . (float)$item->kolom_silva . "</td>";
                echo "<td>" . e($item->keterangan) . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function updatedPagu() { $this->hitungSisa(); }
    public function updatedNominal() { $this->hitungSisa(); }
    
    public function hitungSisa() {
        $paguClear = (float)str_replace('.', '', $this->pagu ?? 0);
        $nominalClear = (float)str_replace('.', '', $this->nominal ?? 0);
        $this->sisa_transfer = $paguClear - $nominalClear;
    }

    public function save()
    {
        $this->nominal = $this->nominal ? (float)str_replace('.', '', $this->nominal) : 0;
        $this->pagu = $this->pagu ? (float)str_replace('.', '', $this->pagu) : 0;
        $this->kolom_silva = $this->kolom_silva ? (float)str_replace('.', '', $this->kolom_silva) : 0;
        
        $this->sisa_transfer = $this->pagu - $this->nominal;

        if ($this->nominal > $this->pagu) {
            session()->flash('error', 'Melebihi pagu anggaran dan tidak bisa melakukan upload!');
            return;
        }

        $this->validate([
            'tanggal'       => 'required|date',
            'tahun_anggaran'=> 'required',
            'sumberdana'    => 'required',
            'tahapan'       => 'required',
            'pagu'          => 'required|numeric',
            'nominal'       => 'required|numeric',
            'keterangan'    => 'required',
        ]);

        $data = [
            'tanggal'       => $this->tanggal,
            'tahun'         => $this->tahun_anggaran,
            'sumberdana'    => $this->sumberdana,
            'subkategori'   => $this->subkategori,
            'tahapan'       => $this->tahapan,
            'pagu'          => $this->pagu,
            'nominal'       => $this->nominal,
            'sisa_transfer' => $this->sisa_transfer,
            'kolom_silva'   => $this->kolom_silva,
            'keterangan'    => $this->keterangan,
            'updated_at'    => now(),
        ];

        if ($this->isEdit) {
            DB::table('transaksi')->where('id', $this->selectedId)->update($data);
            session()->flash('message', 'Data berhasil diperbarui!');
        } else {
            $data['created_at'] = now();
            DB::table('transaksi')->insert($data);
            session()->flash('message', 'Data berhasil disimpan!');
        }

        $this->resetForm();
        $this->dispatch('closeModal');
    }

    public function edit($id)
{
    $data = DB::table('transaksi')->where('id', $id)->first();
    if ($data) {
        $this->selectedId = $id;
        $this->isEdit = true;
        $this->tanggal = $data->tanggal;
        $this->tahun_anggaran = $data->tahun;
        $this->sumberdana = $data->sumberdana;
        $this->subkategori = $data->subkategori;
        $this->keterangan = $data->keterangan;
        $this->nominal = $data->nominal;
        $this->tahapan = $data->tahapan;
        $this->pagu = $data->pagu;
        $this->sisa_transfer = $data->sisa_transfer;
        $this->kolom_silva = $data->kolom_silva;
        
        // Gunakan dispatch standar
        $this->dispatch('show-modal-edit');
    }
}

public function confirmDelete($id) { 
    $this->deleteId = $id; 
    $this->dispatch('show-modal-delete');
}

    public function executeDelete() {
        DB::table('transaksi')->where('id', $this->deleteId)->delete();
        session()->flash('message', 'Data berhasil dihapus!');
        $this->deleteId = null;
        $this->dispatch('closeModal');
    }

    public function render()
    {
        $query = DB::table('transaksi');

        if (!empty($this->filterSumberDana)) {
            $query->where('sumberdana', 'like', '%' . trim($this->filterSumberDana) . '%');
        }
        if (!empty($this->filterSubKategori)) {
            $query->where('subkategori', 'like', '%' . trim($this->filterSubKategori) . '%');
        }
        if (!empty($this->filterTahun)) {
            $query->where('tahun', 'like', '%' . trim($this->filterTahun) . '%');
        }

        return view('livewire.monet.uangmasuk', [
            'dataUangMasuk' => $query->orderBy('tanggal', 'desc')->paginate($this->perPage)
        ])->layout('layouts.master');
    }
}