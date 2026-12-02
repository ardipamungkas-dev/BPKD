<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Transaksi;
use App\Models\Pengajuan;
use App\Models\DataGaji;
use App\Models\DataTukin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function main()
    {
        return view('auth.login');
    }

    public function dashboard(Request $request)
  {
    // 1. Ambil filter dari request, default 'semua'
        $filter = $request->query('filter', 'semua');
        $user = Auth::user();
        $welcomeName = $user?->name ?? 'Pengguna';
        $welcomeRole = $user?->hasRole('admin') ? 'Admin' : 'Pengguna';
        $isOperator = $user?->hasRole('Operator') ?? false;
        
        // 2. Buat query berdasarkan filter
        $transaksiQuery = Transaksi::query();
        $pengajuanQuery = Pengajuan::where('pengajuans.status', 'diterima');

        if ($isOperator && $user->id_skpd) {
            $pengajuanQuery->where('pengajuans.id_skpd', $user->id_skpd);
        }

        if ($filter == 'hari_ini') {
            $transaksiQuery->whereDate('created_at', Carbon::today());
            $pengajuanQuery->whereDate('pengajuans.created_at', Carbon::today());
        } elseif ($filter == 'bulan_ini') {
            $transaksiQuery->whereMonth('created_at', Carbon::now()->month);
            $pengajuanQuery->whereMonth('pengajuans.created_at', Carbon::now()->month)
                ->whereYear('pengajuans.created_at', Carbon::now()->year);
        } elseif ($filter == 'tahun_ini') {
            $transaksiQuery->whereYear('created_at', Carbon::now()->year);
            $pengajuanQuery->whereYear('pengajuans.created_at', Carbon::now()->year);
        }
    // Hitung data kartu berdasarkan filter yang sama dengan grafik.
    $totalPagu = (clone $transaksiQuery)->sum('pagu');
    $totalPemasukan = (clone $transaksiQuery)->sum('nominal');
    $totalPengeluaran = (clone $pengajuanQuery)->sum('nominal');
    $saldoKeseluruhan = $totalPemasukan - $totalPengeluaran;

    // Ringkasan data hasil import Gaji dan Tukin berdasarkan waktu import,
    // bukan periode gaji/tukin yang bisa berasal dari bulan sebelumnya.
    $gajiQuery = DataGaji::query();
    $tukinQuery = DataTukin::query();
    if ($isOperator) {
        $gajiQuery->where('id_skpd', $user->id_skpd);
        $tukinQuery->where('id_skpd', $user->id_skpd);
    }
    if ($filter == 'hari_ini') {
        $gajiQuery->whereDate('created_at', Carbon::today());
        $tukinQuery->whereDate('created_at', Carbon::today());
    } elseif ($filter == 'bulan_ini') {
        $gajiQuery->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
        $tukinQuery->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
    } elseif ($filter == 'tahun_ini') {
        $gajiQuery->whereYear('created_at', Carbon::now()->year);
        $tukinQuery->whereYear('created_at', Carbon::now()->year);
    }
    $totalDataGaji = (clone $gajiQuery)->count();
    $totalDataTukin = (clone $tukinQuery)->count();
    $totalNominalGaji = (clone $gajiQuery)->sum('jumlah_ditransfer');
    $totalNominalTukin = (clone $tukinQuery)->sum('jumlah_ditransfer');

    // Data untuk Grafik Garis (Pemasukan/Pengeluaran per bulan)
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $dataMasuk = collect(range(1, 12))->map(fn ($month) => (clone $transaksiQuery)->whereMonth('created_at', $month)->sum('nominal'))->values()->all();
    $dataKeluar = collect(range(1, 12))->map(fn ($month) => (clone $pengajuanQuery)->whereMonth('created_at', $month)->sum('nominal'))->values()->all();

    // Data untuk Grafik Batang (Per tahun)
    $transaksiTahunan = Transaksi::query();
    $pengajuanTahunan = Pengajuan::where('pengajuans.status', 'diterima');
    if ($isOperator && $user->id_skpd) {
        $pengajuanTahunan->where('pengajuans.id_skpd', $user->id_skpd);
    }
    $tahun = (clone $transaksiTahunan)->selectRaw('YEAR(created_at) as tahun')->distinct()->orderBy('tahun')->pluck('tahun')->map(fn ($year) => (string) $year)->values()->all();
    $barMasuk = collect($tahun)->map(fn ($year) => (clone $transaksiTahunan)->whereYear('created_at', $year)->sum('nominal'))->values()->all();
    $barKeluar = collect($tahun)->map(fn ($year) => (clone $pengajuanTahunan)->whereYear('pengajuans.created_at', $year)->sum('nominal'))->values()->all();

    $realisasiSkpd = (clone $pengajuanQuery)->where('pengajuans.status', 'diterima')
            ->join('skpds', 'pengajuans.id_skpd', '=', 'skpds.id')
            ->select('skpds.nama_skpd', \DB::raw('SUM(pengajuans.nominal) as total'))
            ->groupBy('skpds.nama_skpd')
            ->get();

        $labelsSkpd = $realisasiSkpd->pluck('nama_skpd');
        $dataSkpd = $realisasiSkpd->pluck('total');

        // Perbaikan pada dataKategori (tambahkan pengajuans.status agar aman dari ambiguous)
        $dataKategori = (clone $pengajuanQuery)->where('pengajuans.status', 'diterima')
            ->join('skpds', 'pengajuans.id_skpd', '=', 'skpds.id')
            ->select('skpds.nama_skpd', \DB::raw('SUM(pengajuans.nominal) as total'))
            ->groupBy('skpds.nama_skpd')
            ->get();

    $labelsKategori = $dataKategori->pluck('nama_skpd');
    $dataNominalKategori = $dataKategori->pluck('total');

    

    return view('dashboard', compact(
        'totalPagu', 'totalPemasukan', 'saldoKeseluruhan', 'totalPengeluaran',
        'bulan', 'dataMasuk', 'dataKeluar', 'tahun', 'barMasuk', 'barKeluar','labelsSkpd', 'dataSkpd','labelsKategori', 'dataNominalKategori','filter',
        'totalDataGaji', 'totalDataTukin', 'totalNominalGaji', 'totalNominalTukin', 'isOperator'
    ));
}
}
