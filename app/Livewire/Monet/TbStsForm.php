<?php
namespace App\Livewire\Monet;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class TbStsForm extends Component
{
    use WithPagination;

    public $tanggal, $tb_nomorsts, $tb_skpd, $sumberdana, $tb_nosp2d, $nominal, $keterangan;
    public $perPage = 10, $search = '';
    public $selectedId, $deleteId, $isEdit = false;

    public function save()
{
    $data = [
        'tanggal' => $this->tanggal,
        'tb_nomorsts' => $this->tb_nomorsts,
        'tb_skpd' => $this->tb_skpd,
        'sumberdana' => $this->sumberdana,
        'tb_nosp2d' => $this->tb_nosp2d,
        'nominal' => (float)str_replace('.', '', $this->nominal),
        'keterangan' => $this->keterangan,
        'user' => auth()->user()->name ?? 'Admin',
    ];

    if ($this->isEdit) {
        DB::table('tb_sts')->where('id', $this->selectedId)->update($data);
    } else {
        DB::table('tb_sts')->insert($data);
    }

    $this->reset(['tanggal', 'tb_nomorsts', 'tb_skpd', 'sumberdana', 'tb_nosp2d', 'nominal', 'keterangan', 'isEdit', 'selectedId']);
    $this->dispatch('close-modal');
}

   public function edit($id)
{
    $item = DB::table('tb_sts')->where('id', $id)->first();
    
    // Pastikan semua variabel sudah diisi
    $this->selectedId = $id;
    $this->isEdit = true;
    $this->tanggal = $item->tanggal;
    $this->tb_nomorsts = $item->tb_nomorsts;
    $this->tb_skpd = $item->tb_skpd;
    $this->sumberdana = $item->sumberdana;
    $this->tb_nosp2d = $item->tb_nosp2d;
    $this->nominal = number_format($item->nominal, 0, ',', '.');
    $this->keterangan = $item->keterangan;
    
    // Ini adalah kunci agar modal terbuka
    $this->dispatch('show-modal'); 
}

public function exportExcel()
{
    // Mengambil semua data dari tabel tb_sts
    $data = DB::table('tb_sts')->get();

    $filename = 'Data_STS_' . date('Ymd_His') . '.xls';

    return response()->streamDownload(function () use ($data) {
        echo "<table border='1'>";
        // Header harus sama persis dengan urutan kolom di tabel/database Anda
        echo "<tr>
                <th>ID</th><th>TANGGAL</th><th>TB NOMORSTS</th><th>TB SKPD</th>
                <th>SUMBERDANA</th><th>TB NOSP2D</th><th>NOMINAL</th>
                <th>KETERANGAN</th><th>USER</th>
              </tr>";
        
        foreach ($data as $item) {
            echo "<tr>
                    <td>{$item->id}</td>
                    <td>{$item->tanggal}</td>
                    <td>{$item->tb_nomorsts}</td>
                    <td>{$item->tb_skpd}</td>
                    <td>{$item->sumberdana}</td>
                    <td>{$item->tb_nosp2d}</td>
                    <td>{$item->nominal}</td>
                    <td>{$item->keterangan}</td>
                    <td>{$item->user}</td>
                  </tr>";
        }
        echo "</table>";
    }, $filename);
}

// Fungsi hapus
public function delete()
{
    DB::table('tb_sts')->where('id', $this->deleteId)->delete();
        $this->deleteId = null;
    $this->dispatch('close-modal');
}

    public function render()
    {
        return view('livewire.monet.sts', [
            'data' => DB::table('tb_sts')->where('tb_nomorsts', 'like', "%$this->search%")->paginate($this->perPage),
            // Data untuk dropdown
            'skpds' => DB::table('skpds')->get(),
            'sumber_danas' => DB::table('sumber_dana')->get(),
            'sp2ds' => DB::table('pengeluaran')->select('no_sp2d')->distinct()->get(), // Mengambil data SP2D unik
        ])->layout('layouts.master');
    }
}


