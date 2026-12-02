<?php

namespace App\Livewire\Monet;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Laporan extends Component
{
    public $tgl_awal, $tgl_akhir;

    public function mount() {
        $this->tgl_awal = date('Y-m-01');
        $this->tgl_akhir = date('Y-m-d');
    }

    public function exportExcel()
{
    $data = DB::table('tb_sts')
                ->whereBetween('tanggal', [$this->tgl_awal, $this->tgl_akhir])
                ->get();

    return response()->streamDownload(function () use ($data) {
        echo "<table border='1'>";
        echo "<tr>
                <th>NO</th><th>TANGGAL</th><th>NOMOR STS</th><th>SKPD</th>
                <th>SUMBER DANA</th><th>NO SP2D</th><th>NOMINAL</th>
                <th>KETERANGAN</th><th>USER</th>
              </tr>";
        
        foreach ($data as $index => $item) {
            echo "<tr>
                    <td>".($index + 1)."</td>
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
    }, 'Laporan_Siadik_' . date('Ymd_His') . '.xls');
}

    public function render() {
        $data = DB::table('peng_skpd') // Sesuaikan dengan tabel target Anda
            ->whereBetween('tanggal', [$this->tgl_awal, $this->tgl_akhir])
            ->get();

        return view('livewire.monet.laporan', ['data' => $data])->layout('layouts.master');
    }
}