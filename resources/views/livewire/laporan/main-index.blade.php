
<div class="flex flex-col gap-3">

    <x-main.page-header title="Laporan Data Pencairan Yang Ter-validasi">

    </x-main.page-header>



    <div class="card border border-slate-300 bg-base-100 w-full">

        <div class="card-body p-0 gap-0">

            <div class="flex flex-col gap-2">

                <h5 class="py-2 px-3 font-semibold bg-sky-200 rounded-t">Filter Laporan</h5>



                <div class="w-full grid grid-cols-12 px-4 gap-3">

                    

                    {{-- FILTER JENIS PENGAJUAN (BARU) --}}

                    <div class="col-span-12">

                        <label for="nama_jenis_pengajuan" class="block text-sm font-medium mb-2 {{ $errors->has('state.nama_jenis_pengajuan') ? 'text-red-500' : '' }}">

                            Kategori Pengajuan :

                        </label>

                        <select wire:model.live="state.nama_jenis_pengajuan" id="nama_jenis_pengajuan"
                            class="select select-bordered w-full @error('state.nama_jenis_pengajuan') select-error @enderror text-black">

                            <option value="">Pilih Jenis Pengajuan</option>

                            @foreach ($staticData['jenis_pengajuan'] as $jenisPengajuan)

                                <option value="{{ $jenisPengajuan }}">

                                    {{ $jenisPengajuan }}

                                </option>

                            @endforeach

                        </select>

                        @error('state.nama_jenis_pengajuan')

                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>

                        @enderror

                    </div>



                    {{-- FILTER SKPD --}}
                    <div class="col-span-12">
                        <div class="flex flex-col sm:flex-row justify-between gap-1 mb-2">
                            <span class="flex-auto block text-sm font-medium {{ $errors->has('state.id_skpd') ? 'text-red-500' : '' }}">
                                Satuan Kerja Perangkat Daerah (SKPD) :
                            </span>
                            @if ($isAdmin)
                                <div class="ms-auto">
                                    <div class="flex gap-x-1">
                                        @if ($state['id_skpd'] != null)
                                            <span class="badge badge-xs badge-error cursor-pointer text-white" wire:click="resetSelectedSkpd">
                                                <svg class="shrink-0 size-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                                    <path d="M3 3v5h5" />
                                                </svg>
                                                Reset Pilihan
                                            </span>
                                        @endif
                                        <span class="badge badge-xs badge-success cursor-pointer text-white" wire:click="$dispatchTo('modal.data-skpd', 'open-data-skpd-modal')">
                                            <svg class="shrink-0 size-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <line x1="3" x2="21" y1="9" y2="9" />
                                                <line x1="3" x2="21" y1="15" y2="15" />
                                                <line x1="9" x2="9" y1="9" y2="21" />
                                                <line x1="15" x2="15" y1="9" y2="21" />
                                            </svg>
                                            Daftar Data
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if ($isAdmin)
                            <div wire:ignore>
                                <select wire:model="state.id_skpd" id="skpd" name="skpd"
                                    class="w-full @error('state.id_skpd') select-error @enderror"
                                    aria-describedby="skpd-helper">
                                    <option value="">Pilih Kelompok SKPD</option>
                                    @foreach ($staticData['skpd'] as $item)
                                        <option value="{{ $item->uuid }}">
                                            {{ $item->kode_skpd }} - {{ $item->nama_skpd }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div>
                                <input type="text" class="input input-bordered w-full bg-slate-100 text-slate-800 font-semibold"
                                    value="{{ auth()->user()->skpd ? auth()->user()->skpd->kode_skpd . ' - ' . auth()->user()->skpd->nama_skpd : 'SKPD Tidak Ditemukan' }}"
                                    readonly disabled>
                            </div>
                        @endif

                        @error('state.id_skpd')
                            <p class="text-xs text-red-600 mt-1" id="skpd-helper">{{ $message }}</p>
                        @enderror
                    </div>



                    {{-- FILTER TANGGAL --}}

                    <div class="col-span-12 md:col-span-6 lg:col-span-6">

                        <label for="tanggal_start" class="block text-sm font-medium mb-2 {{ $errors->has('state.tanggal_start') ? 'text-red-500' : '' }}">

                            Dari Tanggal :

                        </label>

                        <div class="relative">

                            <input type="date" wire:model.live="state.tanggal_start" id="tanggal_start" class="w-full input @error('state.tanggal_start') input-error @enderror justify-center text-black">

                        </div>

                        @error('state.tanggal_start')

                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>

                        @enderror

                    </div>



                    <div class="col-span-12 md:col-span-6 lg:col-span-6">

                        <label for="tanggal_end" class="block text-sm font-medium mb-2 {{ $errors->has('state.tanggal_end') ? 'text-red-500' : '' }}">

                            Hingga Tanggal :

                        </label>

                        <div class="relative">

                            <input type="date" wire:model.live="state.tanggal_end" id="tanggal_end" class="w-full input @error('state.tanggal_end') input-error @enderror justify-center text-black">

                        </div>

                        @error('state.tanggal_end')

                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>

                        @enderror

                    </div>

                </div>



                <hr class="border-t-1 border-t-slate-300">



                <div class="w-full grid grid-cols-12 px-4 pb-3 pt-1 gap-3">

                    <div class="col-span-12">

                        @if ($canSubmit)
                            <div class="flex flex-col gap-2 sm:flex-row">
                                @foreach (['excel' => 'Unduh Excel', 'pdf' => 'Buka PDF'] as $format => $label)
                                    <a href="{{ route('laporan.cetak', ['skpd' => $state['id_skpd'], 'jenis' => $state['nama_jenis_pengajuan'], 'tanggal_start' => $state['tanggal_start'], 'tanggal_end' => $state['tanggal_end'], 'format' => $format]) }}"
                                        class="btn {{ $format === 'excel' ? 'btn-success' : 'btn-neutral' }} flex-1" target="_blank">
                                        {{ $label }}
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <button type="button" class="btn btn-success flex-1" disabled>Unduh Excel</button>
                                <button type="button" class="btn btn-neutral flex-1" disabled>Buka PDF</button>
                            </div>
                        @endif

                    </div>

                </div>

            </div>

            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2">

                Laporan Data Pencairan Yang Ter-validasi

            </div>

        </div>

    </div>



    <div>
        <livewire:modal.data-skpd :pengajuan-only="true" />
    </div>

</div>



@push('js')

    <script>

        document.addEventListener("livewire:navigated", () => {

            initTomSelect('#skpd', {

                maxItems: 1

            });

        });

    </script>

@endpush