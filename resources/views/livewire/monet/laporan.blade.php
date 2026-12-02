<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold mb-4">Laporan Siadik</h2>
        
        <div class="bg-white p-4 border rounded-xl shadow-sm flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium">Dari Tanggal</label>
                <input type="date" wire:model.live="tgl_awal" class="input input-sm input-bordered">
            </div>
            <div>
                <label class="block text-sm font-medium">Sampai Tanggal</label>
                <input type="date" wire:model.live="tgl_akhir" class="input input-sm input-bordered">
            </div>
            <button wire:click="exportExcel" class="btn btn-sm btn-success text-white">Export Excel</button>
            <button onclick="window.print()" class="btn btn-sm btn-outline">Print Laporan</button>
        </div>
    </div>

    <div class="card bg-white shadow-sm border p-4 overflow-x-auto">
        <table class="table table-zebra table-sm w-full text-xs">
            <thead>
                <tr class="bg-gray-100">
                    <th>NO</th>
                    <th>TANGGAL</th>
                    <th>NOMOR STS</th>
                    <th>SKPD</th>
                    <th>SUMBER DANA</th>
                    <th>NO SP2D</th>
                    <th>NOMINAL</th>
                    <th>KETERANGAN</th>
                    <th>USER</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->tb_nomorsts }}</td>
                    <td>{{ $item->tb_skpd }}</td>
                    <td>{{ $item->sumberdana }}</td>
                    <td>{{ $item->tb_nosp2d }}</td>
                    <td>{{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>{{ $item->user }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="font-bold bg-gray-100">
                    <td colspan="6" class="text-right">TOTAL</td>
                    <td>{{ number_format($data->sum('nominal'), 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; }
            .card, .card * { visibility: visible; }
            .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: none !important; }
            @page { size: landscape; }
        }
    </style>
</div>