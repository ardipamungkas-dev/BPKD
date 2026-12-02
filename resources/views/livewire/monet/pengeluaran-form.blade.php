<div> 
    <div class="bg-white p-4 border rounded-xl shadow-sm mb-6 flex flex-wrap gap-2 items-center">
        <button wire:click="resetForm" onclick="document.getElementById('modal_uang_keluar').showModal()" class="btn btn-sm btn-primary">Tambah</button>
        
        <button type="button" wire:click="$dispatch('open-filter-modal')" class="btn btn-sm btn-info text-white">Filter</button>
        
        <button wire:click="exportExcel" class="btn btn-sm btn-success text-white">Export Excel</button>

        <div class="flex-grow flex justify-end gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari keterangan/sp2d..." class="input input-sm input-bordered w-full max-w-xs">
        </div>
    </div>

    <div class="card bg-white shadow-sm border overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="table table-zebra table-sm w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="whitespace-nowrap">NO</th>
                        <th class="whitespace-nowrap">TANGGAL</th>
                        <th class="whitespace-nowrap">TAHUN</th>
                        <th class="whitespace-nowrap">SUMBER</th>
                        <th class="whitespace-nowrap">SUB KATEGORI</th>
                        <th class="whitespace-nowrap">NO SP2D</th>
                        <th class="whitespace-nowrap">REALISASI</th>
                        <th class="whitespace-nowrap">TOTAL</th>
                        <th class="whitespace-nowrap">PENERIMAAN</th>
                        <th class="whitespace-nowrap">NO SPM</th>
                        <th class="whitespace-nowrap">KETERANGAN</th>
                        <th class="whitespace-nowrap">SKPD</th>
                        <th class="whitespace-nowrap">OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $index => $item)
                    <tr>
                        <td>{{ $data->firstItem() + $index }}</td>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>{{ $item->sumberdana }}</td>
                        <td>{{ $item->subkategori }}</td>
                        <td>{{ $item->no_sp2d }}</td>
                        <td>{{ number_format($item->realisasi, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->total_realisasi, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->penerimaan, 0, ',', '.') }}</td>
                        <td>{{ $item->no_spm }}</td>
                        <td class="max-w-xs truncate">{{ $item->keterangan }}</td>
                        <td>{{ $item->tb_skpd }}</td>
                        <td class="flex gap-1">
                            <button wire:click="edit({{ $item->id }})" class="btn btn-xs btn-warning">Edit</button>
                            <button wire:click="confirmDelete({{ $item->id }})" class="btn btn-xs btn-error">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $data->links() }}</div>
    </div>

    <dialog id="modal_filter" wire:ignore class="modal">
    <div class="modal-box bg-white">
        <h3 class="font-bold text-lg mb-4">Filter Data</h3>
        
        <div class="py-4 space-y-4">
            <div class="form-control">
                <label class="label py-0"><span class="label-text text-xs">Tahun</span></label>
                <select wire:model.live="filterTahun" class="select select-sm select-bordered w-full">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $thn)
                        <option value="{{ $thn }}">{{ $thn }}</option>
                    @endforeach
                </select>
            </div>

            <select wire:model.live="filterSumber" class="select select-sm select-bordered w-full">
                <option value="">Semua Sumber Dana</option>
                @foreach($sumberdanas as $sd)
                    <option value="{{ $sd->nama_sumber_dana }}">{{ $sd->nama_sumber_dana }}</option>
                @endforeach
            </select>

            <select wire:model.live="filterSubKategori" class="select select-sm select-bordered w-full">
                <option value="">Semua Sub Kategori</option>
                @foreach($subkategoris as $sk)
                    <option value="{{ $sk->subname }}">{{ $sk->subname }}</option>
                @endforeach
            </select>
        </div>

        <div class="modal-action">
            <button onclick="document.getElementById('modal_filter').close()" class="btn btn-sm btn-primary">Tutup</button>
            <button wire:click="$set('filterSumber', ''); $set('filterSubKategori', ''); $set('filterTahun', '')" class="btn btn-sm btn-ghost">Reset</button>
        </div>
    </div>
</dialog>

    <dialog id="modal_uang_keluar" wire:ignore.self class="modal">
        <div class="modal-box w-11/12 max-w-lg bg-white p-0 rounded-xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
            <div class="px-5 py-3 border-b bg-slate-50 flex justify-between">
                <h3 class="font-bold text-md">{{ $isEdit ? 'Ubah' : 'Tambah' }} Pengeluaran</h3>
                <button type="button" wire:click="resetForm" onclick="document.getElementById('modal_uang_keluar').close()">✕</button>
            </div>
            <form wire:submit.prevent="save" class="overflow-y-auto p-5 space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div class="form-control"><label class="label py-0"><span class="label-text text-xs">Tanggal</span></label><input type="date" wire:model="tanggal" class="input input-sm input-bordered w-full"></div>
                    <div class="form-control"><label class="label py-0"><span class="label-text text-xs">Tahun</span></label><input type="number" wire:model="tahun" class="input input-sm input-bordered w-full"></div>
                </div>
                <div class="form-control"><label class="label py-0"><span class="label-text text-xs">SKPD</span></label>
                    <select wire:model="dinas" class="select select-sm select-bordered w-full">
                        <option value="">Pilih SKPD</option>
                        @foreach($skpds as $s) <option value="{{ $s->nama_skpd }}">{{ $s->nama_skpd }}</option> @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="form-control"><label class="label py-0"><span class="label-text text-xs">Sumber</span></label>
                        <select wire:model="sumberdana" class="select select-sm select-bordered w-full">
                            <option value="">Pilih</option>
                            @foreach($sumberdanas as $sd) <option value="{{ $sd->nama_sumber_dana }}">{{ $sd->nama_sumber_dana }}</option> @endforeach
                        </select>
                    </div>
                    <div class="form-control"><label class="label py-0"><span class="label-text text-xs">Sub Kategori</span></label>
                        <select wire:model="subkategori" class="select select-sm select-bordered w-full">
                            <option value="">Pilih</option>
                            @foreach($subkategoris as $sk) <option value="{{ $sk->subname }}">{{ $sk->subname }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-control"><label class="label py-0"><span class="label-text text-xs">Penerimaan</span></label><input type="text" wire:model="penerimaan" oninput="formatRupiah(this)" class="input input-sm input-bordered w-full format-rupiah"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="form-control"><label class="label py-0"><span class="label-text text-xs">SPM</span></label><input type="text" wire:model="no_spm" class="input input-sm input-bordered w-full"></div>
                    <div class="form-control"><label class="label py-0"><span class="label-text text-xs">SP2D</span></label><input type="text" wire:model="no_sp2d" class="input input-sm input-bordered w-full"></div>
                </div>
                <div class="form-control"><label class="label py-0"><span class="label-text text-xs">Keterangan</span></label><textarea wire:model="keterangan" class="textarea textarea-sm textarea-bordered w-full"></textarea></div>
                <div class="modal-action mt-2">
                    <button type="button" wire:click="resetForm" onclick="document.getElementById('modal_uang_keluar').close()" class="btn btn-sm">Tutup</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="modal_confirm_delete" wire:ignore.self class="modal">
        <div class="modal-box bg-white text-center">
            <h3 class="font-bold">Konfirmasi</h3>
            <p>Yakin ingin hapus?</p>
            <div class="modal-action justify-center">
                <button onclick="document.getElementById('modal_confirm_delete').close()" class="btn btn-sm">Batal</button>
                <button wire:click="delete" class="btn btn-sm btn-error">Hapus</button>
            </div>
        </div>
    </dialog>
</div>

<script>
    function formatRupiah(input) {
        let val = input.value.replace(/[^0-9]/g, '');
        input.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    document.addEventListener('livewire:navigated', () => {
        Livewire.on('show-modal-edit', () => {
            document.getElementById('modal_uang_keluar').showModal();
        });

        Livewire.on('show-modal-delete', () => {
            document.getElementById('modal_confirm_delete').showModal();
        });

        Livewire.on('open-filter-modal', () => {
            document.getElementById('modal_filter').showModal();
        });

        Livewire.on('closeModal', () => {
            document.getElementById('modal_uang_keluar').close();
            document.getElementById('modal_confirm_delete').close();
        });
    });
</script>