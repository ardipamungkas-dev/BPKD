<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold mb-4">Record STS</h2>
        <div class="flex flex-wrap justify-between items-center gap-4 bg-white p-4 border rounded-xl shadow-sm">
            <div class="flex gap-2">
                <button onclick="document.getElementById('modal_sts').showModal()" class="btn btn-sm btn-primary">+ RECORD STS</button>
                <button wire:click="exportExcel" class="btn btn-sm btn-outline btn-success">Export Excel</button>
                <button onclick="window.print()" class="btn btn-sm btn-outline btn-info">Print</button>
            </div>
            <div class="flex items-center gap-4">
                <select wire:model.live="perPage" class="select select-sm select-bordered">
                    <option value="10">10</option><option value="25">25</option><option value="50">50</option>
                </select>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search..." class="input input-sm input-bordered">
            </div>
        </div>
    </div>

    <div class="card bg-white shadow-sm border p-4 overflow-x-auto">
        <table class="table table-zebra table-sm w-full text-xs">
            <thead>
                <tr class="bg-gray-100">
                    <th>NO</th><th>TANGGAL</th><th>NOMOR STS</th><th>SKPD</th><th>SUMBER DANA</th><th>NO SP2D</th><th>NOMINAL</th><th>KETERANGAN</th><th>USER</th><th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                <tr>
                    <td>{{ $data->firstItem() + $index }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->tb_nomorsts }}</td>
                    <td>{{ $item->tb_skpd }}</td>
                    <td>{{ $item->sumberdana }}</td>
                    <td>{{ $item->tb_nosp2d }}</td>
                    <td>{{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>{{ $item->user }}</td>
                    <td class="flex gap-1">
                        <button wire:click="edit({{ $item->id }})" class="btn btn-xs btn-warning">Edit</button>
                        <button wire:click="$set('deleteId', {{ $item->id }})" onclick="document.getElementById('modal_delete').showModal()" class="btn btn-xs btn-error">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center">Tidak ada data ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $data->links() }}</div>
    </div>

    <dialog id="modal_sts" class="modal" wire:ignore.self>
        <div class="modal-box bg-white">
            <h3 class="font-bold text-lg mb-4">{{ $isEdit ? 'Ubah' : 'Record' }} Surat Tanda Setoran</h3>
            <form wire:submit.prevent="save" class="space-y-3">
                <input type="date" wire:model="tanggal" class="input input-bordered w-full" required>
                <input type="text" wire:model="tb_nomorsts" placeholder="Nomer STS .." class="input input-bordered w-full" required>
                
                <select wire:model="tb_skpd" class="select select-bordered w-full" required>
                    <option value="">Pilih Dinas SKPD</option>
                    @foreach($skpds as $s) <option value="{{ $s->nama_skpd }}">{{ $s->nama_skpd }}</option> @endforeach
                </select>

                <select wire:model="sumberdana" class="select select-bordered w-full" required>
                    <option value="">Pilih Sumber Dana</option>
                    @foreach($sumber_danas as $sd) <option value="{{ $sd->nama_sumber_dana }}">{{ $sd->nama_sumber_dana }}</option> @endforeach
                </select>

                <select wire:model="tb_nosp2d" class="select select-bordered w-full" required>
                    <option value="">Pilih No SP2D</option>
                    @foreach($sp2ds as $sp) <option value="{{ $sp->no_sp2d }}">{{ $sp->no_sp2d }}</option> @endforeach
                </select>

                <input type="text" wire:model="nominal" placeholder="Masukkan Nominal Uang .." class="input input-bordered w-full" oninput="formatRupiah(this)">
                <textarea wire:model="keterangan" placeholder="Input disini .." class="textarea textarea-bordered w-full"></textarea>

                <div class="modal-action">
                    <button type="button" class="btn" onclick="document.getElementById('modal_sts').close()">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="modal_delete" class="modal" wire:ignore.self>
        <div class="modal-box bg-white">
            <h3 class="font-bold text-lg">Konfirmasi Hapus</h3>
            <p>Yakin ingin menghapus record ini?</p>
            <div class="modal-action">
                <button type="button" onclick="document.getElementById('modal_delete').close()" class="btn">Batal</button>
                <button type="button" wire:click="delete" onclick="document.getElementById('modal_delete').close()" class="btn btn-error">Hapus</button>
            </div>
        </div>
    </dialog>
</div>

<script>
    function formatRupiah(input) {
        let val = input.value.replace(/[^0-9]/g, '');
        input.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    window.addEventListener('close-modal', () => document.getElementById('modal_sts').close());
    window.addEventListener('show-modal', () => document.getElementById('modal_sts').showModal());
</script>

