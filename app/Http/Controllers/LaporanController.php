<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use App\Models\Skpd;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPengajuanExport;

class LaporanController extends Controller
{
    public function cetak(Request $request)
    {
        $skpd = $request->get('skpd', null);
        $start = $request->get('tanggal_start', null);
        $end = $request->get('tanggal_end', null);
        $jenis = $request->get('jenis');

        if ($skpd === null || $start === null || $end === null || $end < $start) {
            abort(422, 'Filter laporan tidak lengkap atau rentang tanggal tidak valid.');
        }

        try {
            $checkSkpd = Skpd::where('uuid', '=', $skpd)->firstOrFail();
            abort_unless(
                Auth::user()->hasAnyRole(['MeGGi', 'Administrator', 'Validator'])
                    || (int) Auth::user()->id_skpd === (int) $checkSkpd->id,
                403
            );

            $query = Pengajuan::with('dokumen')
                ->where('id_skpd', $checkSkpd->id)
                ->whereIn('status', [5, 7])
                ->whereBetween('tanggal_spm', [$start, $end])
                ->when($jenis, fn ($q) => $q->where('nama_jenis_pengajuan', $jenis))
                ->orderBy('tanggal_spm')
                ->orderBy('id');
            $dataPengajuan = $query->get();

            $rows = $dataPengajuan->map(function (Pengajuan $item) {
                $sp2d = $item->dokumen->first(fn (PengajuanDokumen $dokumen) => strtolower($dokumen->kode_jenis_dokumen) === 'sp2d');

                return [
                    'tanggal' => $item->tanggal_spm,
                    'skpd' => $item->nama_skpd,
                    'sumber_dana' => $item->sumber_dana,
                    'sub_kegiatan' => $item->sub_kegiatan ?: $item->kegiatan,
                    'metode_pengajuan' => $item->jenis_pembayaran ?: $item->nama_jenis_pengajuan,
                    'nomor_spm' => $item->nomor_spm,
                    'nomor_sp2d' => $sp2d?->nomor_sp2d ?: ($sp2d?->filename ?: ''),
                    'nominal' => (float) $item->nominal,
                        'status' => (int) $item->status === 7 ? 'Sudah Tervalidasi' : 'Menunggu Validasi',
                ];
            });

            $format = strtolower((string) $request->query('format', 'pdf'));
            abort_unless(in_array($format, ['pdf', 'excel'], true), 422, 'Format laporan tidak valid.');

            $baseName = 'LAPORAN-PENCAIRAN-' . strtoupper(str()->slug($checkSkpd->nama_skpd)) . '-' . $start . '-sd-' . $end;

            if ($format === 'excel') {
                return Excel::download(new LaporanPengajuanExport($rows, $checkSkpd->nama_skpd), $baseName . '.xlsx');
            }

            $data = [
                'dataPengajuan' => $dataPengajuan,
                'rows' => $rows,
                'skpd' => $checkSkpd->toArray(),
                'config' => [
                    'jumlahData' => number_format(count($dataPengajuan)),
                    'printDate' => date('d/m/Y H:i:s'),
                    'tanggalStart' => $start,
                    'tanggalEnd' => $end,
                    'totalNominal' => $rows->sum('nominal'),
                ],
            ];

            $pdf = Pdf::loadView('print.laporan.pengajuan', $data)
                ->setPaper('a4', 'landscape');

            return $pdf->stream($baseName . '.pdf');
            
        } catch (\Throwable $th) {
            // Uncomment baris di bawah jika ingin melihat detail error saat debugging
            // dd($th);
            abort(500);
        }
    }
}