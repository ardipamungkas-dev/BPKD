<?php

namespace App\Livewire\Monet;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class UangKeluar extends Component
{
    use WithPagination;

    public $tanggal, $tahun, $dinas, $sumberdana, $subkategori, $penerimaan, $no_spm, $no_sp2d, $realisasi, $keterangan;
    public $selectedId, $deleteId, $isEdit = false;
    public $search = '';
    public $perPage = 10;

    public $filterSumber, $filterSubKategori, $filterTahun;

    public function resetForm() {
        $this->reset(['tanggal', 'tahun', 'dinas', 'sumberdana', 'subkategori', 'penerimaan', 'no_spm', 'no_sp2d', 'realisasi', 'keterangan', 'selectedId', 'isEdit']);
        $this->isEdit = false;
    }

   public function save() {
    $data = [
        'tanggal'         => $this->tanggal,
        'tahun'           => $this->tahun,
        'tb_skpd'         => $this->dinas,
        'sumberdana'      => $this->sumberdana,
        'subkategori'     => $this->subkategori,
        'penerimaan'      => (float)str_replace('.', '', $this->penerimaan),
        'no_spm'          => $this->no_spm,
        'no_sp2d'         => $this->no_sp2d,
        'realisasi'       => (float)str_replace('.', '', $this->realisasi),
        // TAMBAHKAN BARIS INI:
        'total_realisasi' => (float)str_replace('.', '', $this->realisasi), 
        'keterangan'      => $this->keterangan,
    ];

    if ($this->isEdit) {
        DB::table('pengeluaran')->where('id', $this->selectedId)->update($data);
    } else {
        DB::table('pengeluaran')->insert($data);
    }

    $this->resetForm();
    $this->dispatch('closeModal');
}

   public function edit($id) {
    $item = DB::table('pengeluaran')->where('id', $id)->first();
    if ($item) {
        $this->selectedId = $id;
        $this->isEdit = true;
        
        // Isi properti form dengan data dari database
        $this->tanggal = $item->tanggal;
        $this->tahun = $item->tahun;
        $this->dinas = $item->tb_skpd;
        $this->sumberdana = $item->sumberdana;
        $this->subkategori = $item->subkategori;
        $this->penerimaan = number_format($item->penerimaan, 0, ',', '.'); // Format agar rapi di input
        $this->no_spm = $item->no_spm;
        $this->no_sp2d = $item->no_sp2d;
        $this->realisasi = number_format($item->realisasi, 0, ',', '.');
        $this->keterangan = $item->keterangan;

        // Dispatch event untuk buka modal
        $this->dispatch('show-modal-edit');
    }
   }

    public function confirmDelete($id) {
        $this->deleteId = $id;
        $this->dispatch('show-modal-delete');
    }

    public function delete() {
        DB::table('pengeluaran')->where('id', $this->deleteId)->delete();
        $this->dispatch('closeModal');
    }

    public function exportExcel() {
    $data = DB::table('pengeluaran')
        ->where('keterangan', 'like', '%'.$this->search.'%')
        ->where('sumberdana', 'like', '%'.$this->filterSumber.'%')
        ->where('subkategori', 'like', '%'.$this->filterSubKategori.'%')
        ->get();

    $filename = 'Laporan_Uang_Keluar_' . date('Ymd_His') . '.xls';
    
    return response()->streamDownload(function () use ($data) {
        echo "<table border='1'>";
        // Header Kolom harus sesuai dengan urutan tabel di View
        echo "<tr>
                <th>ID</th><th>TANGGAL</th><th>TAHUN</th><th>SUMBER DANA</th>
                <th>SUB KATEGORI</th><th>NO SP2D</th><th>REALISASI</th>
                <th>TOTAL REALISASI</th><th>PENERIMAAN</th><th>NO SPM</th>
                <th>KETERANGAN</th><th>TB SKPD</th><th>DINAS</th>
              </tr>";
        
        // Data per baris
        foreach ($data as $item) {
            echo "<tr>
                    <td>{$item->id}</td>
                    <td>{$item->tanggal}</td>
                    <td>{$item->tahun}</td>
                    <td>{$item->sumberdana}</td>
                    <td>{$item->subkategori}</td>
                    <td>{$item->no_sp2d}</td>
                    <td>{$item->realisasi}</td>
                    <td>{$item->total_realisasi}</td>
                    <td>{$item->penerimaan}</td>
                    <td>{$item->no_spm}</td>
                    <td>{$item->keterangan}</td>
                    <td>{$item->tb_skpd}</td>
                    <td>{$item->dinas}</td>
                  </tr>";
        }
        echo "</table>";
    }, $filename);
}

 public function render() {
    $query = DB::table('pengeluaran');

    // 1. Pencarian
    if (!empty($this->search)) {
        $query->where(function($q) {
            $q->where('keterangan', 'like', '%'.$this->search.'%')
              ->orWhere('no_sp2d', 'like', '%'.$this->search.'%');
        });
    }
    if (!empty($this->filterTahun)) {
        $query->where('tahun', $this->filterTahun);
    }

    // 2. Filter Sumber Dana (Independen)
    if (!empty($this->filterSumber)) {
        $query->where('sumberdana', $this->filterSumber);
    }

    // 3. Filter Sub Kategori (Independen)
    if (!empty($this->filterSubKategori)) {
        $query->where('subkategori', $this->filterSubKategori);
    }

    return view('livewire.monet.pengeluaran-form', [
        'data' => $query->orderBy('id', 'desc')->paginate($this->perPage),
        'skpds' => DB::table('skpds')->get(),
        'sumberdanas' => DB::table('sumber_dana')->get(),
        'subkategoris' => DB::table('subkategori')->get(),
        'tahunList' => DB::table('pengeluaran')->distinct()->pluck('tahun')->sortDesc()
    ])->layout('layouts.master');
}
}