<div class="flex flex-col gap-4">
    <x-main.page-header title="Import Data SKPD - {{ $skpd->nama_skpd }}">
        <a href="{{ auth()->user()->hasAnyRole(['MeGGi', 'Administrator']) ? route('skpd.index') : route('dashboard') }}" class="btn btn-neutral btn-sm" wire:navigate>
            Kembali
        </a>
    </x-main.page-header>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <div class="card border border-slate-300 bg-base-100">
            <div class="card-body">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <h2 class="card-title text-base">Import Data Gaji</h2>
                    <div class="flex items-center gap-2">
                        <a href="{{ asset('format/FormTemplateGaji.xlsx') }}?v=20261123" download="FormTemplateGaji.xlsx"
                            class="btn btn-outline btn-success btn-xs">
                            Unduh Template
                        </a>
                        <span class="badge badge-success badge-outline">Gaji</span>
                    </div>
                </div>

                <div class="hidden"><form wire:submit.prevent="importGaji" enctype="multipart/form-data">
                    <div class="space-y-3">
                        <label class="text-sm font-medium">Periode import<input type="month" wire:model.live="periode" class="input input-bordered input-sm mt-1 w-full"></label>
                        <label for="gaji_file" class="block text-sm font-medium">
                            File Import Data Gaji (Excel / CSV)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="gaji_file" wire:model="gaji_file"
                            class="file-input file-input-bordered w-full @error('gaji_file') border-red-500 @enderror">
                        @error('gaji_file')
                            <p class="text-xs text-red-500 italic">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="btn btn-success btn-sm w-full" wire:loading.attr="disabled">
                            <span wire:loading wire:target="importGaji" class="loading loading-spinner loading-xs"></span>
                            Import Data Gaji
                        </button>
                    </div>
                </form></div>
                <button type="button" class="btn btn-success w-full" onclick="document.getElementById('upload-gaji-modal').showModal()">Upload Data Gaji</button>
            </div>
        </div>

        <div class="card border border-slate-300 bg-base-100">
            <div class="card-body">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <h2 class="card-title text-base">Import Data Tukin</h2>
                    <div class="flex items-center gap-2">
                        <a href="{{ asset('format/FormTemplateTPP.xlsx') }}?v=20261123" download="FormTemplateTPP.xlsx"
                            class="btn btn-outline btn-warning btn-xs">
                            Unduh Template
                        </a>
                        <span class="badge badge-warning badge-outline">Tukin</span>
                    </div>
                </div>

                <div class="hidden"><form wire:submit.prevent="importTukin" enctype="multipart/form-data">
                    <div class="space-y-3">
                        <label class="text-sm font-medium">Periode import<input type="month" wire:model.live="periode" min="1970-01" max="2100-12" class="input input-bordered input-sm mt-1 w-full"></label>
                        <label for="tukin_file" class="block text-sm font-medium">
                            File Import Data Tukin (Excel / CSV)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="tukin_file" wire:model="tukin_file"
                            class="file-input file-input-bordered w-full @error('tukin_file') border-red-500 @enderror">
                        @error('tukin_file')
                            <p class="text-xs text-red-500 italic">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="btn btn-warning btn-sm w-full text-white" wire:loading.attr="disabled">
                            <span wire:loading wire:target="importTukin" class="loading loading-spinner loading-xs"></span>
                            Import Data Tukin
                        </button>
                    </div>
                </form></div>
                <button type="button" class="btn btn-warning w-full text-white" onclick="document.getElementById('upload-tukin-modal').showModal()">Upload Data Tukin</button>
            </div>
        </div>
    </div>

    <dialog id="upload-gaji-modal" class="modal">
        <div class="modal-box max-w-lg">
            <form method="dialog"><button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">x</button></form>
            <h3 class="text-xl font-bold">Upload Data Gaji</h3>
            <p class="mt-1 text-sm text-base-content/60">Pilih periode dan file Excel yang akan diimport.</p>
            <form wire:submit.prevent="importGaji" enctype="multipart/form-data" class="mt-5 space-y-4">
                <label class="block text-sm font-medium">Periode (GAJI)<input type="month" wire:model.live="periode" class="input input-bordered mt-1 w-full"></label>
                <label class="block text-sm font-medium">File Gaji<input type="file" wire:model="gaji_file" accept=".xlsx,.xls,.csv" class="file-input file-input-bordered mt-1 w-full"></label>
                @error('gaji_file') <p class="text-xs text-error">{{ $message }}</p> @enderror
                <div class="modal-action"><button type="button" class="btn" onclick="document.getElementById('upload-gaji-modal').close()">Batal</button><button type="submit" class="btn btn-success" wire:loading.attr="disabled"><span wire:loading wire:target="importGaji" class="loading loading-spinner loading-xs"></span>Upload Sekarang</button></div>
            </form>
        </div>
    </dialog>

    <dialog id="upload-tukin-modal" class="modal">
        <div class="modal-box max-w-lg">
            <form method="dialog"><button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">x</button></form>
            <h3 class="text-xl font-bold">Upload Data Tukin</h3>
            <p class="mt-1 text-sm text-base-content/60">Pilih periode dan file Excel yang akan diimport.</p>
            <form wire:submit.prevent="importTukin" enctype="multipart/form-data" class="mt-5 space-y-4">
                <label class="block text-sm font-medium">Periode (TUKIN)<input type="month" wire:model.live="periode" min="1970-01" max="2100-12" class="input input-bordered mt-1 w-full"></label>
                <label class="block text-sm font-medium">File Tukin<input type="file" wire:model="tukin_file" accept=".xlsx,.xls,.csv" class="file-input file-input-bordered mt-1 w-full"></label>
                @error('tukin_file') <p class="text-xs text-error">{{ $message }}</p> @enderror
                <div class="modal-action"><button type="button" class="btn" onclick="document.getElementById('upload-tukin-modal').close()">Batal</button><button type="submit" class="btn btn-warning text-white" wire:loading.attr="disabled"><span wire:loading wire:target="importTukin" class="loading loading-spinner loading-xs"></span>Upload Sekarang</button></div>
            </form>
        </div>
    </dialog>
</div>
