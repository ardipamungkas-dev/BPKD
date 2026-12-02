<div class="flex flex-col gap-3">
    <x-main.page-header
        title="Formulir Permohonan Pengajuan Pencairan - LS Barang dan Jasa (Kontrak) | {{ isset($editData) ? 'Ubah Data' : 'Tambah Data' }}">
        <a href="{{ route('pencairan.index') }}" wire:navigate>
            <button type="button" class="btn btn-warning btn-sm">
                <x-icons.left />

                Daftar Pengajuan
            </button>
        </a>
        <a href="{{ route('pencairan.create') }}" wire:navigate>
            <button type="button" class="btn btn-error btn-sm">
                <x-icons.edit />

                Daftar Formulir
            </button>
        </a>
    </x-main.page-header>

    <div class="card border border-slate-300 bg-base-100 w-full">
        <div class="card-body p-0 gap-0">
            <form wire:submit.prevent="actionForm">
                <div class="flex flex-col gap-2">
                    <h5 class="py-2 px-3 font-semibold bg-sky-200 rounded-t">Informasi Kegiatan</h5>

                    <div class="w-full grid grid-cols-12 px-4 gap-3">
                        <div class="col-span-12">
                            <div class="flex flex-col sm:flex-row justify-between gap-1 mb-2">
                                <span
                                    class="flex-auto block text-sm font-medium {{ $errors->has('state.id_skpd') ? 'text-red-500' : '' }}"
                                    wire:click="$dispatchTo('modal.data-skpd', 'open-data-skpd-modal')">
                                    Satuan Kerja Perangkat Daerah (SKPD) :
                                    <span class="text-red-500 text-xs">*</span>
                                </span>
                                <div class="ms-auto">
                                    <div class="flex gap-x-1">
                                        @if ($state['id_skpd'] != null)
                                            <span class="badge badge-xs badge-error cursor-pointer text-white"
                                                wire:click="resetSelectedSkpd">
                                                <svg class="shrink-0 size-2" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" class="lucide lucide-rotate-ccw">
                                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                                    <path d="M3 3v5h5" />
                                                </svg>

                                                Reset Pilihan
                                            </span>
                                        @endif
                                        <span class="badge badge-xs badge-success cursor-pointer text-white"
                                            wire:click="$dispatchTo('modal.data-skpd', 'open-data-skpd-modal')">
                                            <svg class="shrink-0 size-2" xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="lucide lucide-sheet-icon lucide-sheet">
                                                <rect width="18" height="18" x="3" y="3" rx="2"
                                                    ry="2" />
                                                <line x1="3" x2="21" y1="9" y2="9" />
                                                <line x1="3" x2="21" y1="15" y2="15" />
                                                <line x1="9" x2="9" y1="9" y2="21" />
                                                <line x1="15" x2="15" y1="9" y2="21" />
                                            </svg>

                                            Daftar Data
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div wire:ignore>
                                <select wire:model="state.id_skpd" id="skpd" name="skpd"
                                    class="w-full @error('state.id_skpd') select-error @enderror"
                                    aria-describedby="skpd-helper" >
                                    <option value="">Pilih Kelompok SKPD</option>
                                    @foreach ($staticData['skpd'] as $item)
                                        <option value="{{ $item->uuid }}">
                                            {{ $item->kode_skpd }} - {{ $item->nama_skpd }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('state.id_skpd')
                                <p class="text-xs text-red-600 mt-1" id="skpd-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="kegiatan"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.kegiatan') ? 'text-red-500' : '' }}">
                                Kegiatan :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.kegiatan" id="kegiatan" name="kegiatan"
                                    class="w-full input @error('state.kegiatan') input-error @enderror"
                                    aria-describedby="kegiatan-helper" placeholder="Masukan Kegiatan..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.kegiatan') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.kegiatan')
                                <p class="text-xs text-red-600 mt-1" id="kegiatan-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="sub_kegiatan"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.sub_kegiatan') ? 'text-red-500' : '' }}">
                                Sub Kegiatan :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.sub_kegiatan" id="sub_kegiatan"
                                    name="sub_kegiatan"
                                    class="w-full input @error('state.sub_kegiatan') input-error @enderror"
                                    aria-describedby="sub_kegiatan-helper" placeholder="Masukan Sub Kegiatan..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.sub_kegiatan') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.sub_kegiatan')
                                <p class="text-xs text-red-600 mt-1" id="sub_kegiatan-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="pekerjaan"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.pekerjaan') ? 'text-red-500' : '' }}">
                                Pekerjaan :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.pekerjaan" id="pekerjaan" name="pekerjaan"
                                    class="w-full input @error('state.pekerjaan') input-error @enderror"
                                    aria-describedby="pekerjaan-helper" placeholder="Masukan Pekerjaan..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.pekerjaan') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.pekerjaan')
                                <p class="text-xs text-red-600 mt-1" id="pekerjaan-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="kode_rekening_belanja"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.kode_rekening_belanja') ? 'text-red-500' : '' }}">
                                Kode Rekening Belanja :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.kode_rekening_belanja"
                                    id="kode_rekening_belanja" name="kode_rekening_belanja"
                                    class="w-full input @error('state.kode_rekening_belanja') input-error @enderror"
                                    aria-describedby="kode_rekening_belanja-helper"
                                    placeholder="Masukan Kode Rekening Belanja..." autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.kode_rekening_belanja') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.kode_rekening_belanja')
                                <p class="text-xs text-red-600 mt-1" id="kode_rekening_belanja-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_rekening_belanja"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nama_rekening_belanja') ? 'text-red-500' : '' }}">
                                Nama Rekening Belanja :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_rekening_belanja"
                                    id="nama_rekening_belanja" name="nama_rekening_belanja"
                                    class="w-full input @error('state.nama_rekening_belanja') input-error @enderror"
                                    aria-describedby="nama_rekening_belanja-helper"
                                    placeholder="Masukan Nama Rekening Belanja..." autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nama_rekening_belanja') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nama_rekening_belanja')
                                <p class="text-xs text-red-600 mt-1" id="nama_rekening_belanja-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="sumber_dana"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.sumber_dana') ? 'text-red-500' : '' }}">
                                Sumber Dana :
                            </label>
                            <div class="relative">
                                <select wire:model.live="state.sumber_dana" id="sumber_dana" name="sumber_dana"
                                    class="w-full select @error('state.sumber_dana') select-error @enderror"
                                    aria-describedby="sumber_dana-helper" placeholder="Masukan sumber_dana..."
                                    >
                                    
                                    {{-- 🌟 TAMBAHKAN selected dan value="" di sini agar ada default state --}}
                                    <option value="">Pilih Sumber Dana</option>
                                    
                                    @foreach ($staticData['sumber_dana'] as $key => $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                                <div
                                    class="absolute inset-y-0 end-6 {{ $errors->has('state.sumber_dana') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.sumber_dana')
                                <p class="text-xs text-red-600 mt-1" id="sumber_dana-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nomor_sp_spk"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nomor_sp_spk') ? 'text-red-500' : '' }}">
                                Nomor SP / SPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nomor_sp_spk" id="nomor_sp_spk"
                                    name="nomor_sp_spk"
                                    class="w-full input @error('state.nomor_sp_spk') input-error @enderror"
                                    aria-describedby="nomor_sp_spk-helper" placeholder="Masukan Nomor SP / SPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nomor_sp_spk') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nomor_sp_spk')
                                <p class="text-xs text-red-600 mt-1" id="nomor_sp_spk-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="lokasi"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.lokasi') ? 'text-red-500' : '' }}">
                                Lokasi :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.lokasi" id="lokasi" name="lokasi"
                                    class="w-full input @error('state.lokasi') input-error @enderror"
                                    aria-describedby="lokasi-helper" placeholder="Masukan Lokasi..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.lokasi') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.lokasi')
                                <p class="text-xs text-red-600 mt-1" id="lokasi-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nomor_spm"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nomor_spm') ? 'text-red-500' : '' }}">
                                Nomor SPM :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nomor_spm" id="nomor_spm" name="nomor_spm"
                                    class="w-full input @error('state.nomor_spm') input-error @enderror"
                                    aria-describedby="nomor_spm-helper" placeholder="Masukan Nomor SPM..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nomor_spm') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nomor_spm')
                                <p class="text-xs text-red-600 mt-1" id="nomor_spm-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="tanggal_spm"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.tanggal_spm') ? 'text-red-500' : '' }}">
                                Tanggal SPM :
                            </label>
                            <div class="relative">
                                <input type="date" wire:model="state.tanggal_spm" id="tanggal_spm"
                                    name="tanggal_spm"
                                    class="w-full input @error('state.tanggal_spm') input-error @enderror justify-center"
                                    aria-describedby="tanggal_spm-helper" placeholder="Masukan Tanggal SPM..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-6 {{ $errors->has('state.tanggal_spm') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.tanggal_spm')
                                <p class="text-xs text-red-600 mt-1" id="tanggal_spm-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12" x-data="{
                            format(val) {
                                if (!val) return '';
                                return new Intl.NumberFormat('id-ID').format(val.toString().replace(/\D/g, ''));
                            }
                        }">
                         
                            <label for="nominal"
                                class="flex justify-between block text-sm font-medium mb-2 {{ $errors->has('state.nominal') ? 'text-red-500' : '' }}">
                                <span>Sisa Saldo :</span>
                                <span class="font-bold text-sky-700">
                                    Rp. {{ number_format($saldoTersedia, 0, ',', '.') }}
                                </span>
                            </label>
                            <div class="flex justify-between items-center text-sm font-medium mb-2">
                                <span class="text-slate-600">Nominal yang Diinput :</span>
                                <span class="font-bold text-primary">
                                    Rp. <span x-text="$wire.state.nominal ? format($wire.state.nominal) : '0'"></span>
                                </span>
                            </div>
                            <div class="relative">
                                <input type="text" id="nominal" name="nominal"
                                    class="w-full ps-12 input @error('state.nominal') input-error @enderror"
                                    placeholder="Masukan Nominal..."
                                    x-bind:value="format($wire.state.nominal)"
                                    x-on:input="
                                        let raw = $event.target.value.replace(/\D/g, '');
                                        $wire.set('state.nominal', raw);
                                        $event.target.value = format(raw);
                                    ">
                                <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                    <span class="text-gray-500 text-sm font-semibold">Rp.</span>
                                </div>
                            </div>
                            @error('state.nominal')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_pihak_ketiga"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nama_pihak_ketiga') ? 'text-red-500' : '' }}">
                                Nama Pihak Ketiga :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_pihak_ketiga" id="nama_pihak_ketiga"
                                    name="nama_pihak_ketiga"
                                    class="w-full input @error('state.nama_pihak_ketiga') input-error @enderror"
                                    aria-describedby="nama_pihak_ketiga-helper"
                                    placeholder="Masukan Nama Pihak Ketiga..." autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nama_pihak_ketiga') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nama_pihak_ketiga')
                                <p class="text-xs text-red-600 mt-1" id="nama_pihak_ketiga-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nomor_rekening"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nomor_rekening') ? 'text-red-500' : '' }}">
                                Nomor Rekening :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nomor_rekening" id="nomor_rekening"
                                    name="nomor_rekening"
                                    class="w-full input @error('state.nomor_rekening') input-error @enderror"
                                    aria-describedby="nomor_rekening-helper" placeholder="Masukan Nomor Rekening..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nomor_rekening') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nomor_rekening')
                                <p class="text-xs text-red-600 mt-1" id="nomor_rekening-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_bank"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nama_bank') ? 'text-red-500' : '' }}">
                                Nama Bank :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_bank" id="nama_bank" name="nama_bank"
                                    class="w-full input @error('state.nama_bank') input-error @enderror"
                                    aria-describedby="nama_bank-helper" placeholder="Masukan Nama Bank..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nama_bank') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nama_bank')
                                <p class="text-xs text-red-600 mt-1" id="nama_bank-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="jangka_kontrak"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.jangka_kontrak') ? 'text-red-500' : '' }}">
                                Jangka Kontrak :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.jangka_kontrak" id="jangka_kontrak"
                                    name="jangka_kontrak"
                                    class="w-full input @error('state.jangka_kontrak') input-error @enderror"
                                    aria-describedby="jangka_kontrak-helper" placeholder="Masukan Jangka Kontrak..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.jangka_kontrak') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.jangka_kontrak')
                                <p class="text-xs text-red-600 mt-1" id="jangka_kontrak-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="tanggal_mulai_pekerjaan"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.tanggal_mulai_pekerjaan') ? 'text-red-500' : '' }}">
                                Tanggal Mulai Pekerjaan :
                            </label>
                            <div class="relative">
                                <input type="date" wire:model="state.tanggal_mulai_pekerjaan"
                                    id="tanggal_mulai_pekerjaan" name="tanggal_mulai_pekerjaan"
                                    class="w-full input @error('state.tanggal_mulai_pekerjaan') input-error @enderror justify-center"
                                    aria-describedby="tanggal_mulai_pekerjaan-helper"
                                    placeholder="Masukan Tanggal Mulai Pekerjaan..." autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-6 {{ $errors->has('state.tanggal_mulai_pekerjaan') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.tanggal_mulai_pekerjaan')
                                <p class="text-xs text-red-600 mt-1" id="tanggal_mulai_pekerjaan-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="tanggal_selesai_pekerjaan"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.tanggal_selesai_pekerjaan') ? 'text-red-500' : '' }}">
                                Tanggal Selesai Pekerjaan :
                            </label>
                            <div class="relative">
                                <input type="date" wire:model="state.tanggal_selesai_pekerjaan"
                                    id="tanggal_selesai_pekerjaan" name="tanggal_selesai_pekerjaan"
                                    class="w-full input @error('state.tanggal_selesai_pekerjaan') input-error @enderror justify-center"
                                    aria-describedby="tanggal_selesai_pekerjaan-helper"
                                    placeholder="Masukan Tanggal Selesai Pekerjaan..." autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-6 {{ $errors->has('state.tanggal_selesai_pekerjaan') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.tanggal_selesai_pekerjaan')
                                <p class="text-xs text-red-600 mt-1" id="tanggal_selesai_pekerjaan-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12">
                            <label for="keterangan"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.keterangan') ? 'text-red-500' : '' }}">
                                Keterangan :
                            </label>
                            <div class="relative">
                                <textarea type="text" wire:model="state.keterangan" id="keterangan" name="keterangan"
                                    class="w-full textarea @error('state.keterangan') textarea-error @enderror"
                                    aria-describedby="keterangan-helper" placeholder="Masukan Keterangan..."
                                    autocomplete="false"></textarea>
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.keterangan') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.keterangan')
                                <p class="text-xs text-red-600 mt-1" id="keterangan-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <h5 class="py-2 px-3 font-semibold bg-sky-200">Informasi Penanggung Jawab Kegiatan</h5>

                    <div class="w-full grid grid-cols-12 px-4 pb-1 gap-3">
                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nip_pa_kpa"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nip_pa_kpa') ? 'text-red-500' : '' }}">
                                NIP PA / KPA :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nip_pa_kpa" id="nip_pa_kpa"
                                    name="nip_pa_kpa"
                                    class="w-full input @error('state.nip_pa_kpa') input-error @enderror"
                                    aria-describedby="nip_pa_kpa-helper" placeholder="Masukan Nama PA / KPA..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nip_pa_kpa') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nip_pa_kpa')
                                <p class="text-xs text-red-600 mt-1" id="nip_pa_kpa-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_pa_kpa"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nama_pa_kpa') ? 'text-red-500' : '' }}">
                                Nama PA / KPA :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_pa_kpa" id="nama_pa_kpa"
                                    name="nama_pa_kpa"
                                    class="w-full input @error('state.nama_pa_kpa') input-error @enderror"
                                    aria-describedby="nama_pa_kpa-helper" placeholder="Masukan Nama PA / KPA..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nama_pa_kpa') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nama_pa_kpa')
                                <p class="text-xs text-red-600 mt-1" id="nama_pa_kpa-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="jabatan_pa_kpa"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.jabatan_pa_kpa') ? 'text-red-500' : '' }}">
                                Jabatan PA / KPA :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.jabatan_pa_kpa" id="jabatan_pa_kpa"
                                    name="jabatan_pa_kpa"
                                    class="w-full input @error('state.jabatan_pa_kpa') input-error @enderror"
                                    aria-describedby="jabatan_pa_kpa-helper" placeholder="Masukan Jabatan PA / KPA..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.jabatan_pa_kpa') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.jabatan_pa_kpa')
                                <p class="text-xs text-red-600 mt-1" id="jabatan_pa_kpa-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nip_ppk"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nip_ppk') ? 'text-red-500' : '' }}">
                                NIP PPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nip_ppk" id="nip_ppk" name="nip_ppk"
                                    class="w-full input @error('state.nip_ppk') input-error @enderror"
                                    aria-describedby="nip_ppk-helper" placeholder="Masukan Nama PPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nip_ppk') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nip_ppk')
                                <p class="text-xs text-red-600 mt-1" id="nip_ppk-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_ppk"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.nama_ppk') ? 'text-red-500' : '' }}">
                                Nama PPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_ppk" id="nama_ppk" name="nama_ppk"
                                    class="w-full input @error('state.nama_ppk') input-error @enderror"
                                    aria-describedby="nama_ppk-helper" placeholder="Masukan Nama PPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.nama_ppk') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.nama_ppk')
                                <p class="text-xs text-red-600 mt-1" id="nama_ppk-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="jabatan_ppk"
                                class="block text-sm font-medium mb-2 {{ $errors->has('state.jabatan_ppk') ? 'text-red-500' : '' }}">
                                Jabatan PPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.jabatan_ppk" id="jabatan_ppk"
                                    name="jabatan_ppk"
                                    class="w-full input @error('state.jabatan_ppk') input-error @enderror"
                                    aria-describedby="jabatan_ppk-helper" placeholder="Masukan Jabatan PPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 {{ $errors->has('state.jabatan_ppk') ? 'flex' : 'hidden' }} items-center pointer-events-none pe-3">
                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" x2="12" y1="8" y2="12">
                                        </line>
                                        <line x1="12" x2="12.01" y1="16" y2="16">
                                        </line>
                                    </svg>
                                </div>
                            </div>
                            @error('state.jabatan_ppk')
                                <p class="text-xs text-red-600 mt-1" id="jabatan_ppk-helper">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <hr class="border-t-1 border-t-slate-300">
                    <div class="w-full grid grid-cols-12 px-4 pb-3 pt-1 gap-3">
                        <div class="col-span-12 md:col-span-6 lg:col-span-3">
                            <button type="submit" class="btn btn-neutral w-full">
                                {{ isset($editData) ? 'Simpan Data' : 'Buat Data' }}
                            </button>
                        </div>
                        <div class="col-span-12 md:col-span-6 lg:col-span-3">
                            <button type="{{ $editData ? 'button' : 'reset' }}" class="btn btn-error w-full"
                                @isset($editData) wire:click="showForm(false)" @endisset>
                                {{ isset($editData) ? 'Batalkan' : 'Reset Input' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2">
                Formulir Permohonan Pengajuan Pencairan - LS Barang dan Jasa (Kontrak) |
                {{ isset($editData) ? 'Ubah Data' : 'Tambah Data' }}
            </div>
        </div>
    </div>

    <livewire:modal.data-skpd />
</div>

@push('js')
    <script>
        document.addEventListener("livewire:navigated", () => {
            // 1. Ambil instance TomSelect jika sudah ada dan hancurkan (destroy) agar fresh
            const el = document.querySelector('#skpd');
            if (el.tomselect) {
                el.tomselect.destroy();
            }

            // 2. Inisialisasi ulang
            let select = initTomSelect('#skpd', {
                maxItems: 1
            });
            
            // 3. Pastikan event listener tidak menumpuk
            select.on('change', function(value) {
                @this.set('state.id_skpd', value);
            });
        });
    </script>
@endpush