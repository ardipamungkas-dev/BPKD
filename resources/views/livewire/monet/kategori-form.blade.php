<div class="w-full animate__animated animate__fadeIn">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h3 class="font-bold text-slate-800 m-0" style="font-size: 24px;">Data DINAS / KATEGORI</h3>
            <div class="text-slate-400 text-sm">Dashboard &gt; Kategori</div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success shadow-md mb-4 rounded-lg bg-emerald-500 text-white border-0 flex justify-between p-3 animate__animated animate__fadeInDown">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('message') }}</span>
            </div>
            <button type="button" class="btn btn-ghost btn-xs text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <div class="bg-white p-4 border rounded-xl shadow-sm mb-4">
        <div class="flex flex-row justify-between items-center w-full mb-4">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <select wire:model.live="perPageDinas" class="select select-bordered select-sm rounded-md bg-white border-slate-300" style="height: 32px; min-height: 32px;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span>entries per page</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <span class="font-medium">Search:</span>
                    <input wire:model.live="searchDinas" type="search" placeholder="Cari data..." class="input input-bordered input-sm bg-white border-slate-300 rounded-md" style="height: 32px; width: 180px;">
                </div>

                <div class="dropdown dropdown-end relative inline-block">
                    <div tabindex="0" role="button" wire:click="resetForm" class="btn btn-sm text-white border-0 px-4 flex items-center justify-center normal-case gap-2" style="background-color: #2563eb; font-size: 13px; font-weight: 600; height: 32px; min-height: 32px; border-radius: 6px;">
                        Tambah Data <i class="fas fa-caret-down text-xs"></i>
                    </div>
                    
                    <ul tabindex="0" class="dropdown-content menu p-1 shadow-xl bg-white border border-slate-200 rounded-lg w-56 mt-2 absolute right-0 z-[999] text-slate-700">
                        <li>
                            <a href="javascript:void(0)" onclick="document.getElementById('my_modal_dinas').showModal()" class="flex items-center gap-2 px-3 py-2.5 hover:bg-slate-100 rounded-md text-sm font-medium whitespace-nowrap">
                                <i class="fas fa-plus text-slate-500 text-xs"></i> Tambah Dinas
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" onclick="document.getElementById('my_modal_sumber').showModal()" class="flex items-center gap-2 px-3 py-2.5 hover:bg-slate-100 rounded-md text-sm font-medium whitespace-nowrap">
                                <i class="fas fa-plus text-slate-500 text-xs"></i> Tambah Sumber Dana
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" onclick="document.getElementById('my_modal_sub').showModal()" class="flex items-center gap-2 px-3 py-2.5 hover:bg-slate-100 rounded-md text-sm font-medium whitespace-nowrap">
                                <i class="fas fa-plus text-slate-500 text-xs"></i> Tambah Sub Kegiatan
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="table table-bordered w-full text-slate-800 m-0" style="font-size: 13px; border: 1px solid #000; border-collapse: collapse;">
                <thead class="bg-slate-50 text-center" style="border-bottom: 2px solid #000; font-weight: bold; color: #000;">
                    <tr style="border-color: #000;">
                        <th width="5%" style="border-color: #000; padding: 12px 8px;">NO</th>
                        <th style="border-color: #000; padding: 12px 8px;" class="text-start px-3">NAMA DINAS / KATEGORI</th>
                        <th width="12%" style="border-color: #000; padding: 12px 8px;">OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataDinas as $index => $item)
                        <tr style="border-color: #000; background-color: #fff;">
                            <td class="text-center" style="border-color: #000; padding: 10px 8px;">
                                {{ ($dataDinas->currentPage() - 1) * $dataDinas->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-3" style="border-color: #000; padding: 10px 8px;">
                                {{ $item->dinas }}
                            </td>
                            <td class="text-center" style="border-color: #000; padding: 10px 8px;">
                                <div class="flex justify-center gap-2">
                                    <button type="button" wire:click="editDinas({{ $item->id }})" class="btn btn-xs btn-warning text-white flex items-center justify-center rounded shadow-sm" style="width: 28px; height: 28px; min-height: 28px; background-color: #f59e0b; border: none;">
                                        <i class="fas fa-edit" style="font-size: 12px;"></i>
                                    </button>
                                    
                                    <button type="button" wire:click="confirmDelete({{ $item->id }}, 'dinas')" class="btn btn-xs btn-error text-white flex items-center justify-center rounded shadow-sm" style="width: 28px; height: 28px; min-height: 28px; background-color: #dc2626; border: none;">
                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr style="border-color: #000;">
                            <td colspan="3" class="text-center py-6 text-slate-400" style="border-color: #000;">Tidak ada record data kategori yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-row justify-between items-center mt-4 text-sm text-slate-500 w-full border-t pt-3 border-slate-100">
            <div>
                Showing <span class="font-semibold text-slate-700">{{ $dataDinas->firstItem() ?? 0 }}</span> to 
                <span class="font-semibold text-slate-700">{{ $dataDinas->lastItem() ?? 0 }}</span> of 
                <span class="font-semibold text-slate-700">{{ $dataDinas->total() }}</span> entries
            </div>
            <div class="flex items-center">
                <div class="join bg-white border border-slate-200 rounded-lg shadow-sm">
                    <button wire:click="previousPage('pageDinas')" class="join-item btn btn-sm btn-ghost text-slate-600 rounded-none border-r hover:bg-slate-50" @if($dataDinas->onFirstPage()) disabled style="color:#cbd5e1" @endif>« Prev</button>
                    <button class="join-item btn btn-sm btn-active pointer-events-none bg-blue-50 text-blue-600 font-bold border-0 px-4">
                        Page {{ $dataDinas->currentPage() }} of {{ $dataDinas->lastPage() }}
                    </button>
                    <button wire:click="nextPage('pageDinas')" class="join-item btn btn-sm btn-ghost text-slate-600 rounded-none border-l hover:bg-slate-50" @if(!$dataDinas->hasMorePages()) disabled style="color:#cbd5e1" @endif>Next »</button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 border rounded-xl shadow-sm mb-4">
        <div class="flex flex-row justify-between items-center w-full mb-4">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <select wire:model.live="perPageSumber" class="select select-bordered select-sm rounded-md bg-white border-slate-300" style="height: 32px; min-height: 32px;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span>entries per page</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <span class="font-medium">Search:</span>
                    <input wire:model.live="searchSumber" type="search" placeholder="Cari data..." class="input input-bordered input-sm bg-white border-slate-300 rounded-md" style="height: 32px; width: 180px;">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="table table-bordered w-full text-slate-800 m-0" style="font-size: 13px; border: 1px solid #000; border-collapse: collapse;">
                <thead class="bg-slate-50 text-center" style="border-bottom: 2px solid #000; font-weight: bold; color: #000;">
                    <tr style="border-color: #000;">
                        <th width="5%" style="border-color: #000; padding: 12px 8px;">NO</th>
                        <th style="border-color: #000; padding: 12px 8px;" class="text-start px-3">SUMBER DANA (NAMA)</th>
                        <th width="12%" style="border-color: #000; padding: 12px 8px;">OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataSumber as $index => $item)
                        <tr style="border-color: #000; background-color: #fff;">
                            <td class="text-center" style="border-color: #000; padding: 10px 8px;">
                                {{ ($dataSumber->currentPage() - 1) * $dataSumber->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-3" style="border-color: #000; padding: 10px 8px; font-weight: 600;">
                                {{ $item->nama_sumber_dana }}
                            </td>
                            <td class="text-center" style="border-color: #000; padding: 10px 8px;">
                                <div class="flex justify-center gap-2">
                                    <button type="button" wire:click="editSumberDana({{ $item->id }})" class="btn btn-xs btn-warning text-white flex items-center justify-center rounded shadow-sm" style="width: 28px; height: 28px; min-height: 28px; background-color: #f59e0b; border: none;">
                                        <i class="fas fa-edit" style="font-size: 12px;"></i>
                                    </button>
                                    
                                    <button type="button" wire:click="confirmDelete({{ $item->id }}, 'sumber')" class="btn btn-xs btn-error text-white flex items-center justify-center rounded shadow-sm" style="width: 28px; height: 28px; min-height: 28px; background-color: #dc2626; border: none;">
                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr style="border-color: #000;">
                            <td colspan="3" class="text-center py-6 text-slate-400" style="border-color: #000;">Tidak ada record data sumber dana yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-row justify-between items-center mt-4 text-sm text-slate-500 w-full border-t pt-3 border-slate-100">
            <div>
                Showing <span class="font-semibold text-slate-700">{{ $dataSumber->firstItem() ?? 0 }}</span> to 
                <span class="font-semibold text-slate-700">{{ $dataSumber->lastItem() ?? 0 }}</span> of 
                <span class="font-semibold text-slate-700">{{ $dataSumber->total() }}</span> entries
            </div>
            <div class="flex items-center">
                <div class="join bg-white border border-slate-200 rounded-lg shadow-sm">
                    <button wire:click="previousPage('pageSumber')" class="join-item btn btn-sm btn-ghost text-slate-600 rounded-none border-r hover:bg-slate-50" @if($dataSumber->onFirstPage()) disabled style="color:#cbd5e1" @endif>« Prev</button>
                    <button class="join-item btn btn-sm btn-active pointer-events-none bg-blue-50 text-blue-600 font-bold border-0 px-4">
                        Page {{ $dataSumber->currentPage() }} of {{ $dataSumber->lastPage() }}
                    </button>
                    <button wire:click="nextPage('pageSumber')" class="join-item btn btn-sm btn-ghost text-slate-600 rounded-none border-l hover:bg-slate-50" @if(!$dataSumber->hasMorePages()) disabled style="color:#cbd5e1" @endif>Next »</button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 border rounded-xl shadow-sm mb-4">
        <div class="flex flex-row justify-between items-center w-full mb-4">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <select wire:model.live="perPageSub" class="select select-bordered select-sm rounded-md bg-white border-slate-300" style="height: 32px; min-height: 32px;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span>entries per page</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <span class="font-medium">Search:</span>
                    <input wire:model.live="searchSub" type="search" placeholder="Cari data..." class="input input-bordered input-sm bg-white border-slate-300 rounded-md" style="height: 32px; width: 180px;">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="table table-bordered w-full text-slate-800 m-0" style="font-size: 13px; border: 1px solid #000; border-collapse: collapse;">
                <thead class="bg-slate-50 text-center" style="border-bottom: 2px solid #000; font-weight: bold; color: #000;">
                    <tr style="border-color: #000;">
                        <th width="5%" style="border-color: #000; padding: 12px 8px;">NO</th>
                        <th style="border-color: #000; padding: 12px 8px;" class="text-start px-3">NAMA SUB KEGIATAN</th>
                        <th width="12%" style="border-color: #000; padding: 12px 8px;">OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataSub as $index => $item)
                        <tr style="border-color: #000; background-color: #fff;">
                            <td class="text-center" style="border-color: #000; padding: 10px 8px;">
                                {{ ($dataSub->currentPage() - 1) * $dataSub->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-3" style="border-color: #000; padding: 10px 8px;">
                                {{ $item->subname }}
                            </td>
                            <td class="text-center" style="border-color: #000; padding: 10px 8px;">
                                <div class="flex justify-center gap-2">
                                    <button type="button" wire:click="editSub({{ $item->id }})" class="btn btn-xs btn-warning text-white flex items-center justify-center rounded shadow-sm" style="width: 28px; height: 28px; min-height: 28px; background-color: #f59e0b; border: none;">
                                        <i class="fas fa-edit" style="font-size: 12px;"></i>
                                    </button>
                                    
                                    <button type="button" wire:click="confirmDelete({{ $item->id }}, 'sub')" class="btn btn-xs btn-error text-white flex items-center justify-center rounded shadow-sm" style="width: 28px; height: 28px; min-height: 28px; background-color: #dc2626; border: none;">
                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr style="border-color: #000;">
                            <td colspan="3" class="text-center py-6 text-slate-400" style="border-color: #000;">Tidak ada record data sub kegiatan yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-row justify-between items-center mt-4 text-sm text-slate-500 w-full border-t pt-3 border-slate-100">
            <div>
                Showing <span class="font-semibold text-slate-700">{{ $dataSub->firstItem() ?? 0 }}</span> to 
                <span class="font-semibold text-slate-700">{{ $dataSub->lastItem() ?? 0 }}</span> of 
                <span class="font-semibold text-slate-700">{{ $dataSub->total() }}</span> entries
            </div>
            <div class="flex items-center">
                <div class="join bg-white border border-slate-200 rounded-lg shadow-sm">
                    <button wire:click="previousPage('pageSub')" class="join-item btn btn-sm btn-ghost text-slate-600 rounded-none border-r hover:bg-slate-50" @if($dataSub->onFirstPage()) disabled style="color:#cbd5e1" @endif>« Prev</button>
                    <button class="join-item btn btn-sm btn-active pointer-events-none bg-blue-50 text-blue-600 font-bold border-0 px-4">
                        Page {{ $dataSub->currentPage() }} of {{ $dataSub->lastPage() }}
                    </button>
                    <button wire:click="nextPage('pageSub')" class="join-item btn btn-sm btn-ghost text-slate-600 rounded-none border-l hover:bg-slate-50" @if(!$dataSub->hasMorePages()) disabled style="color:#cbd5e1" @endif>Next »</button>
                </div>
            </div>
        </div>
    </div>

    <dialog id="my_modal_dinas" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-lg p-0 rounded-xl overflow-hidden shadow-2xl border border-slate-100">
            <div class="flex justify-between items-center px-5 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-bold text-slate-800 text-lg">{{ $isEdit ? 'Ubah Dinas' : 'Tambah Dinas' }}</h3>
                <button type="button" onclick="document.getElementById('my_modal_dinas').close()" class="btn btn-sm btn-circle btn-ghost text-slate-400 hover:text-slate-600">✕</button>
            </div>
            
            <form wire:submit.prevent="saveDinas">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Dinas <span class="text-red-500">*</span></label>
                        <input type="text" placeholder="Input Disini" class="input input-bordered w-full bg-white text-slate-800 border-slate-300 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 rounded-lg @error('dinas') border-red-500 @enderror" wire:model="dinas">
                        @error('dinas') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 px-5 py-4 border-t border-slate-100 bg-slate-50">
                    <button type="button" onclick="document.getElementById('my_modal_dinas').close()" class="btn btn-sm bg-slate-100 hover:bg-slate-200 text-slate-700 border-0 px-4 rounded-lg font-medium">
                        ✕ Tutup
                    </button>
                    <button type="submit" class="btn btn-sm text-white border-0 px-5 rounded-lg flex items-center gap-1.5 font-semibold" style="background-color: #1e3a8a;">
                        <i class="fas fa-paper-plane text-xs"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="my_modal_sumber" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-lg p-0 rounded-xl overflow-hidden shadow-2xl border border-slate-100">
            <div class="flex justify-between items-center px-5 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-bold text-slate-800 text-lg">{{ $isEdit ? 'Ubah Sumber Dana' : 'Tambah Sumber Dana' }}</h3>
                <button type="button" onclick="document.getElementById('my_modal_sumber').close()" class="btn btn-sm btn-circle btn-ghost text-slate-400 hover:text-slate-600">✕</button>
            </div>
            
            <form wire:submit.prevent="saveSumberDana">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Sumber Dana <span class="text-red-500">*</span></label>
                        <input type="text" placeholder="Contoh: GOW, APBD, dll" class="input input-bordered w-full bg-white text-slate-800 border-slate-300 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 rounded-lg @error('nama_sumber_dana') border-red-500 @enderror" wire:model.live="nama_sumber_dana">
                        @error('nama_sumber_dana') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 px-5 py-4 border-t border-slate-100 bg-slate-50">
                    <button type="button" onclick="document.getElementById('my_modal_sumber').close()" class="btn btn-sm bg-slate-100 hover:bg-slate-200 text-slate-700 border-0 px-4 rounded-lg font-medium">
                        ✕ Tutup
                    </button>
                    <button type="submit" class="btn btn-sm text-white border-0 px-5 rounded-lg flex items-center gap-1.5 font-semibold" style="background-color: #1e3a8a;">
                        <i class="fas fa-paper-plane text-xs"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="my_modal_sub" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-lg p-0 rounded-xl overflow-hidden shadow-2xl border border-slate-100">
            <div class="flex justify-between items-center px-5 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-bold text-slate-800 text-lg">{{ $isEdit ? 'Ubah Sub Kegiatan' : 'Tambah Sub Kegiatan' }}</h3>
                <button type="button" onclick="document.getElementById('my_modal_sub').close()" class="btn btn-sm btn-circle btn-ghost text-slate-400 hover:text-slate-600">✕</button>
            </div>
            
            <form wire:submit.prevent="saveSub">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Sub Kegiatan <span class="text-red-500">*</span></label>
                        <input type="text" placeholder="Input Sub Kegiatan Disini" class="input input-bordered w-full bg-white text-slate-800 border-slate-300 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 rounded-lg @error('subname') border-red-500 @enderror" wire:model.live="subname">
                        @error('subname') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 px-5 py-4 border-t border-slate-100 bg-slate-50">
                    <button type="button" onclick="document.getElementById('my_modal_sub').close()" class="btn btn-sm bg-slate-100 hover:bg-slate-200 text-slate-700 border-0 px-4 rounded-lg font-medium">
                        ✕ Tutup
                    </button>
                    <button type="submit" class="btn btn-sm text-white border-0 px-5 rounded-lg flex items-center gap-1.5 font-semibold" style="background-color: #1e3a8a;">
                        <i class="fas fa-paper-plane text-xs"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="my_modal_confirm_delete" wire:ignore.self class="modal">
        <div class="modal-box bg-white max-w-sm p-6 rounded-xl text-center shadow-2xl border border-slate-100">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 mb-4 border border-red-100 animate__animated animate__pulse animate__infinite">
                <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
            </div>
            
            <h3 class="font-bold text-slate-800 text-xl mb-1">Hapus Record Data?</h3>
            <p class="text-slate-400 text-sm mb-6">Tindakan ini tidak bisa dibatalkan. Data akan hilang secara permanen dari database.</p>
            
            <div class="flex justify-center gap-3 w-full">
                <button type="button" onclick="document.getElementById('my_modal_confirm_delete').close()" class="btn btn-sm bg-slate-100 hover:bg-slate-200 text-slate-700 border-0 px-5 rounded-lg font-semibold w-1/2 normal-case">
                    Batal
                </button>
                <button type="button" wire:click="executeDelete" class="btn btn-sm flex items-center justify-center gap-1 px-5 rounded-lg font-semibold w-1/2 normal-case border-0" 
                        style="background-color: #dc2626 !important; color: #ffffff !important;">
                    <i class="fas fa-trash-alt text-xs" style="color: #ffffff !important;"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </dialog>
</div>

<script>
    window.addEventListener('livewire:init', () => {
        Livewire.on('openModal', (event) => {
            const targetModal = document.getElementById(event.modalId);
            if(targetModal) targetModal.showModal();
        });

        Livewire.on('closeModal', () => {
            const modalDinas = document.getElementById('my_modal_dinas');
            const modalSumber = document.getElementById('my_modal_sumber');
            const modalSub = document.getElementById('my_modal_sub');
            const modalDelete = document.getElementById('my_modal_confirm_delete');
            
            if(modalDinas) modalDinas.close();
            if(modalSumber) modalSumber.close();
            if(modalSub) modalSub.close();
            if(modalDelete) modalDelete.close();

            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.opacity = '0';
                setTimeout(() => { preloader.style.visibility = 'hidden'; }, 600);
            }
        });
    });
</script>