<div class="w-full">
    <div class="bg-white p-4 border rounded-xl shadow-sm mb-6 flex flex-wrap gap-3 items-center">
        <button type="button" onclick="document.getElementById('my_modal_filter').showModal()" 
            class="btn btn-sm btn-outline border-blue-400 text-blue-600 hover:bg-blue-50 hover:border-blue-500 bg-white px-4 normal-case flex items-center gap-2" 
            style="height: 36px; border-radius: 6px;">
            <i class="fas fa-filter"></i> Filter
        </button>

        <button type="button" wire:click="resetForm" onclick="document.getElementById('my_modal_uang_masuk').showModal()" 
            class="btn btn-sm text-white border-0 px-4 normal-case flex items-center gap-2" 
            style="background-color: #2563eb; font-weight: 600; height: 36px; border-radius: 6px;">
            <i class="fas fa-plus text-xs"></i> Tambah Data
        </button>

       <button type="button" wire:click="exportExcel" 
            class="btn btn-sm text-white border-0 px-4 normal-case flex items-center gap-2 hover:opacity-80" 
            style="background-color: #10b981; font-weight: 600; height: 36px; border-radius: 6px;">
            <i class="fas fa-file-excel"></i> Export Excel
        </button>
    </div>

    <div class="card bg-white shadow-sm border border-slate-200">
        <div class="overflow-x-auto">
            <table class="table table-zebra table-sm">
                <thead class="bg-slate-100">
                    <tr>
                        <th>NO</th>
                        <th>TANGGAL</th>
                        <th>SUMBER</th>
                        <th>SUB KATEGORI</th>
                        <th>TAHAPAN</th>
                        <th>PAGU</th>
                        <th>TERIMA</th>
                        <th>SISA</th>
                        <th>SILPA</th>
                        <th>KETERANGAN</th>
                        <th>OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataUangMasuk as $index => $item)
                    <tr>
                        <td>{{ $dataUangMasuk->firstItem() + $index }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                        <td>{{ $item->sumberdana }}</td>
                        <td>{{ $item->subkategori }}</td>
                        <td>{{ $item->tahapan }}</td>
                        <td>{{ number_format($item->pagu, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->sisa_transfer, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->kolom_silva, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan }}</td>
                        <td class="flex gap-2">
                            <button wire:click="edit({{ $item->id }})" class="btn btn-xs btn-warning">Edit</button>
                            <button wire:click="confirmDelete({{ $item->id }})" class="btn btn-xs btn-error">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4 text-slate-500">Tidak ada data transaksi yang ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $dataUangMasuk->links() }}
        </div>
    </div>

    <dialog id="my_modal_filter" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-md p-0 rounded-xl overflow-hidden shadow-2xl">
            <div class="flex justify-between items-center px-5 py-4 border-b bg-slate-50">
                <h3 class="font-bold text-slate-800 text-lg">Filter Laporan</h3>
                <button type="button" onclick="closeModalManual('my_modal_filter')" class="text-slate-400 hover:text-slate-700">✕</button>
            </div>
            
            <form wire:submit.prevent="applyFilter">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Sumber Dana</label>
                        <select wire:model="filterSumberDana" class="select select-bordered w-full">
                            <option value="">-- Semua Sumber Dana --</option>
                            @foreach(DB::table('sumber_dana')->get() as $s) 
                                <option value="{{ $s->nama_sumber_dana }}">{{ $s->nama_sumber_dana }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Sub Kategori</label>
                        <select wire:model="filterSubKategori" class="select select-bordered w-full">
                            <option value="">-- Semua Sub Kategori --</option>
                            @foreach(DB::table('subkategori')->get() as $sub) 
                                <option value="{{ $sub->subname }}">{{ $sub->subname }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tahun Anggaran/SP2D</label>
                        <select wire:model="filterTahun" class="select select-bordered w-full">
                            <option value="">-- Semua Tahun --</option>
                            @php $currentYear = date('Y'); @endphp
                            @for($i = $currentYear; $i >= $currentYear - 5; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end gap-2 px-5 py-4 border-t bg-slate-50">
                    <button type="button" wire:click="resetFilter" class="btn btn-sm bg-slate-200 text-slate-700">Reset Filter</button>
                    <button type="submit" class="btn btn-sm text-white" style="background-color: #1e3a8a;">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="my_modal_uang_masuk" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-2xl p-0 rounded-xl overflow-hidden shadow-2xl">
            <div class="flex justify-between items-center px-5 py-4 border-b bg-slate-50">
                <h3 class="font-bold text-slate-800 text-lg">{{ $isEdit ? 'Ubah Transaksi' : 'Tambah Transaksi' }}</h3>
                <button type="button" onclick="closeModalManual('my_modal_uang_masuk')" class="text-slate-400 hover:text-slate-700">✕</button>
            </div>
            
            <div class="px-6 pt-6">
                @if (session()->has('error'))
                    <div class="alert bg-red-100 border border-red-200 text-red-800 rounded-lg p-3 flex items-center gap-2 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-5 w-5 text-red-700" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert bg-amber-100 border border-amber-200 text-amber-900 rounded-lg p-3 shadow-sm">
                        <ul class="list-disc list-inside text-sm font-medium space-y-0.5">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <form wire:submit.prevent="save">
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div><label class="block text-sm font-semibold mb-1">Tahun Anggaran</label>
                            <input type="number" class="input input-bordered w-full" wire:model.live="tahun_anggaran">
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Sumber Dana</label>
                            <select class="select select-bordered w-full" wire:model.live="sumberdana">
                                <option value="">-- Pilih --</option>
                                @foreach(DB::table('sumber_dana')->get() as $s) <option value="{{ $s->nama_sumber_dana }}">{{ $s->nama_sumber_dana }}</option> @endforeach
                            </select>
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Tahapan</label>
                            <input type="text" class="input input-bordered w-full" wire:model.live="tahapan">
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Nominal Penerimaan</label>
                            <input type="text" wire:model.live.lazy="nominal" oninput="formatRupiah(this)" class="input input-bordered w-full format-rupiah">
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Kolom Silva</label>
                            <input type="text" wire:model.live.lazy="kolom_silva" oninput="formatRupiah(this)" class="input input-bordered w-full format-rupiah">
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div><label class="block text-sm font-semibold mb-1">Tanggal</label>
                            <input type="date" class="input input-bordered w-full" wire:model.live="tanggal">
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Sub Kategori</label>
                            <select class="select select-bordered w-full" wire:model.live="subkategori">
                                <option value="">-- Pilih --</option>
                                @foreach(DB::table('subkategori')->get() as $sub) <option value="{{ $sub->subname }}">{{ $sub->subname }}</option> @endforeach
                            </select>
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Pagu Anggaran</label>
                            <input type="text" wire:model.live.lazy="pagu" oninput="formatRupiah(this)" class="input input-bordered w-full format-rupiah">
                        </div>
                        <div><label class="block text-sm font-semibold text-slate-700 mb-1">Sisa Belum Transfer</label>
                            <input type="text" disabled value="{{ number_format((float)($sisa_transfer ?? 0), 0, ',', '.') }}" class="input input-bordered w-full bg-slate-100 text-slate-500 cursor-not-allowed">
                        </div>
                        <div><label class="block text-sm font-semibold mb-1">Keterangan</label>
                            <textarea class="textarea textarea-bordered w-full" wire:model.live="keterangan"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end gap-2 px-5 py-4 border-t bg-slate-50">
                    <button type="button" onclick="closeModalManual('my_modal_uang_masuk')" class="btn btn-sm bg-slate-200">Batal</button>
                    <button type="submit" class="btn btn-sm text-white" style="background-color: #1e3a8a;">Simpan</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="my_modal_confirm_delete" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-sm rounded-xl text-center">
            <h3 class="font-bold text-lg text-slate-800">Konfirmasi Hapus</h3>
            <p class="py-4 text-slate-600">Apakah Anda yakin ingin menghapus transaksi ini? Data tidak dapat dikembalikan.</p>
            <div class="modal-action justify-center">
                <button type="button" onclick="closeModalManual('my_modal_confirm_delete')" class="btn btn-sm bg-slate-200 text-slate-700">Batal</button>
                <button type="button" wire:click="executeDelete" class="btn btn-sm btn-error text-white">Ya, Hapus</button>
            </div>
        </div>
    </dialog>
</div>

<script>
    function formatRupiah(input) {
        let val = input.value.replace(/[^0-9]/g, '');
        input.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function closeModalManual(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.close();
    }

    // Gunakan livewire:navigated agar listener dipasang ulang setiap pindah halaman
    document.addEventListener('livewire:navigated', () => {
        
        // Listener untuk Edit
        Livewire.on('show-modal-edit', () => {
            const modal = document.getElementById('my_modal_uang_masuk') || document.getElementById('modal_uang_keluar');
            if (modal) {
                modal.showModal();
                setTimeout(() => { 
                    document.querySelectorAll('.format-rupiah').forEach(el => {
                        if (el.value) formatRupiah(el);
                    }); 
                }, 100);
            }
        });

        // Listener untuk Delete
        Livewire.on('show-modal-delete', () => {
            const modal = document.getElementById('my_modal_confirm_delete') || document.getElementById('modal_confirm_delete');
            if (modal) modal.showModal();
        });

        // Listener untuk Tutup Modal
        Livewire.on('closeModal', () => {
            ['my_modal_uang_masuk', 'modal_uang_keluar', 'my_modal_confirm_delete', 'modal_confirm_delete'].forEach(id => {
                closeModalManual(id);
            });
        });

        // Listener untuk Tutup Filter
        Livewire.on('closeModalFilter', () => {
            closeModalManual('my_modal_filter');
        });

    }, { once: false }); // Memastikan listener bisa dipasang berkali-kali
</script>