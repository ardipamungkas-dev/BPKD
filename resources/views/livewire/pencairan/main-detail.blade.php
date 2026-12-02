<div class="flex flex-col gap-3">
    <x-main.page-header title="Rincian Permohonan Pengajuan Pencairan - {{ $detailData->nama_jenis_pengajuan ?? '-' }}">
        <a href="{{ route('pencairan.index') }}" wire:navigate>
            <button type="button" class="btn btn-warning btn-sm">
                <x-icons.left />
                Daftar Pengajuan
            </button>
        </a>
    </x-main.page-header>

    @if ($detailData->status < 5)
        <div class="rounded-lg border border-slate-200 flex flex-col gap-2 lg:gap-1 px-5 py-2 {{ $detailData->status_class }} animate-pulse">
            <h4 class="font-semibold">Status Verifikasi / Validasi Pengajuan :</h4>
            <div class="w-full flex items-end justify-end font-semibold">
                <button type="button" class="btn w-full border-0 sm:w-auto bg-neutral/90 text-info">
                    {{ $detailData->status_label }}
                </button>
            </div>
        </div>
    @endif

    @if ($detailData->status === 5)
        <a href="{{ route('cetak-pkd', $detailData->uuid) }}" target="_blank"
            class="rounded-lg border border-slate-200 flex flex-col gap-4 lg:gap-1 px-5 py-2 bg-neutral text-info">
            <h4 class="font-semibold animate-pulse text-lg">Permohonan Selesai di-Verifikasi dan di-Validasi !</h4>
            <div class="w-full flex items-end justify-end font-semibold">
                <button type="button"
                    class="btn btn-info min-h-auto text-neutral w-full sm:w-auto bg border-0 -neutral/90">
                    <x-icons.print-check class="size-5" />
                    Cetak Lembar Penelitian Dokumen Kelengkapan
                    <x-icons.print-check class="size-5" />
                </button>
            </div>
        </a>
    @endif

    <div class="card border border-slate-300 bg-base-100 w-full">
        <div class="card-body p-0 gap-0">
            <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm flex flex-col md:flex-row items-center justify-between gap-1">
                <div class="flex-auto w-full text-start">
                    Detail Informasi Kegiatan
                </div>
                <div class="w-full text-end">
                    {{-- Tombol Edit diaktifkan saat status 0 (Draft) atau status ditolak (2, 4, 6) --}}
                    @if ($detailData->status === 0 || in_array($detailData->status, [2, 4, 6]))
                        <button type="button" class="btn bg-neutral text-white btn-xs" wire:click="doEdit">
                            <x-icons.edit />
                            Ubah Informasi Kegiatan
                        </button>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-12 text-sm md:text-sm p-0">
                <div class="col-span-12 sm:col-span-12 lg:col-span-9 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Satuan Kerja Perangkat Daerah :</h4>
                    <div class="w-full flex items-end justify-end font-semibold">
                        {{ $detailData->skpd->kode_skpd ?? '-' }} - {{ $detailData->skpd->nama_skpd ?? '-' }}
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-12 lg:col-span-3 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Penginput : </h4>
                    <div class="w-full flex items-end justify-end">
                        {{ $detailData->nama_creator }}
                    </div>
                </div>

                <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2 bg-sky-300/60">
                    <h4 class="font-semibold">Detail Kegiatan :</h4>
                </div>

                @if ($detailData->kegiatan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Kegiatan : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->kegiatan }}</div>
                    </div>
                @endif

                @if ($detailData->sub_kegiatan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Sub Kegiatan : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->sub_kegiatan }}</div>
                    </div>
                @endif

                @if ($detailData->pekerjaan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Pekerjaan : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->pekerjaan }}</div>
                    </div>
                @endif

                @if ($detailData->kode_rekening_belanja != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Kode Rekening Belanja : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->kode_rekening_belanja }}</div>
                    </div>
                @endif

                @if ($detailData->nama_rekening_belanja != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nama Rekening Belanja : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nama_rekening_belanja }}</div>
                    </div>
                @endif

                @if ($detailData->sumber_dana != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Sumber Dana : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->sumber_dana }}</div>
                    </div>
                @endif

                @if ($detailData->nomor_sp_spk != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nomor SP / SPK : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nomor_sp_spk }}</div>
                    </div>
                @endif

                @if ($detailData->lokasi != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Lokasi : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->lokasi }}</div>
                    </div>
                @endif

                @if ($detailData->nomor_spm != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nomor SPM : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nomor_spm }}</div>
                    </div>
                @endif

                @if ($detailData->tanggal_spm != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Tanggal SPM : </h4>
                        <div class="w-full flex items-end justify-end">{{ date('d/m/Y', strtotime($detailData->tanggal_spm)) }}</div>
                    </div>
                @endif

                @if ($detailData->nominal != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nominal : </h4>
                        <div class="w-full flex items-end justify-end">Rp. {{ number_format($detailData->nominal, 0, ',', '.') }}</div>
                    </div>
                @endif

                @if ($detailData->nama_pihak_ketiga != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nama Pihak Ketiga : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nama_pihak_ketiga }}</div>
                    </div>
                @endif

                @if ($detailData->nomor_rekening != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nomor Rekening : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nomor_rekening }}</div>
                    </div>
                @endif

                @if ($detailData->nama_bank != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nama Bank : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nama_bank }}</div>
                    </div>
                @endif

                @if ($detailData->jangka_kontrak != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Jangka Kontrak : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->jangka_kontrak }}</div>
                    </div>
                @endif

                @if ($detailData->tanggal_mulai_pekerjaan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Tanggal Mulai Pekerjaan : </h4>
                        <div class="w-full flex items-end justify-end">{{ date('d/m/Y', strtotime($detailData->tanggal_mulai_pekerjaan)) }}</div>
                    </div>
                @endif

                @if ($detailData->tanggal_selesai_pekerjaan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Tanggal Selesai Pekerjaan : </h4>
                        <div class="w-full flex items-end justify-end">{{ date('d/m/Y', strtotime($detailData->tanggal_selesai_pekerjaan)) }}</div>
                    </div>
                @endif

                @if ($detailData->bpdp_filename != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Bukti Pembayaran / Daftar Penerima : </h4>
                        <div class="w-full flex items-end justify-end">
                                            <a href="{{ '/private-file/' . rawurlencode($detailData->bpdp_folder) . '/' . rawurlencode($detailData->bpdp_filename) }}"
                                target="_blank" class="btn btn-sm btn-neutral w-full sm:w-auto">
                                Lihat File
                            </a>
                        </div>
                    </div>
                @endif

                @if ($detailData->jenis_pembayaran != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Jenis Pembayaran : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->jenis_pembayaran }}</div>
                    </div>
                @endif

                @if ($detailData->jenis_belanja != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Jenis Belanja : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->jenis_belanja }}</div>
                    </div>
                @endif

                @if ($detailData->nama_bulan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Pembayaran Bulan : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nama_bulan }}</div>
                    </div>
                @endif

                @if ($detailData->keterangan != null)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Keterangan : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->keterangan }}</div>
                    </div>
                @endif

                <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2 bg-sky-300/60">
                    <h4 class="font-semibold">Informasi Penanggung Jawab Kegiatan :</h4>
                </div>
                <div class="col-span-12 sm:col-span-6 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">NIP PA / KPA : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nip_pa_kpa }}</div>
                </div>
                <div class="col-span-12 sm:col-span-6 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Nama PA / KPA : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nama_pa_kpa }}</div>
                </div>
                <div class="col-span-12 sm:col-span-6 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Jabatan PA / KPA : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->jabatan_pa_kpa }}</div>
                </div>
                <div class="col-span-12 sm:col-span-6 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">NIP PPK : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nip_ppk }}</div>
                </div>
                <div class="col-span-12 sm:col-span-6 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Nama PPK : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nama_ppk }}</div>
                </div>
                <div class="col-span-12 sm:col-span-6 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Jabatan PPK : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->jabatan_ppk }}</div>
                </div>

                <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-1 bg-sky-300/60"></div>

                {{-- Tombol cetak dokumen saat draft (status 0) --}}
                @if ($detailData->status === 0)
                    <div class="col-span-12 lg:col-span-4 flex flex-col gap-1 px-3 py-2">
                        <a href="{{ $cetakResumeUrl }}" target="_blank"
                            class="btn btn-lg btn-block bg-success/60 hover:bg-success hover:text-white gap-3 text-sm lg:text-xs">
                            <x-icons.print class="size-5" />
                            Cetak Resume Kegiatan
                            <x-icons.print class="size-5" />
                        </a>
                    </div>

                    <div class="col-span-12 lg:col-span-4 flex flex-col gap-1 px-3 py-2">
                        <a href="{{ $cetakSuratTanggungJawabMutlak }}" target="_blank"
                            class="btn btn-lg btn-block bg-info/60 hover:bg-success hover:text-white gap-3 text-sm lg:text-xs">
                            <x-icons.print class="size-5" />
                            Cetak Surat Tanggung Jawab Mutlak
                            <x-icons.file-pen class="size-5" />
                        </a>
                    </div>

                    <div class="col-span-12 lg:col-span-4 flex flex-col gap-1 px-3 py-2">
                        <a href="{{ $cetakSuratTanggungJawabVerifikasi }}" target="_blank"
                            class="btn btn-lg btn-block bg-warning/60 hover:bg-success hover:text-white gap-3 text-sm lg:text-xs">
                            <x-icons.file-pen class="size-5" />
                            Cetak Surat Tanggung Jawab Verifikasi
                            <x-icons.print class="size-5" />
                        </a>
                    </div>
                @endif
            </div>

            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2 border-t border-t-slate-300">
                Rincian Permohonan Pengajuan Pencairan - {{ $detailData->nama_jenis_pengajuan ?? '-' }}
            </div>
        </div>
    </div>

    <div class="card border border-slate-300 bg-base-100 w-full">
        <div class="card-body p-0 gap-0">
            <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm flex flex-col md:flex-row items-center justify-between gap-1">
                <div class="flex-auto w-full text-start">
                    Daftar Dokumen Persyaratan
                </div>
            </div>

            <div class="w-full flex flex-col text-sm md:text-sm p-0">
                <div class="overflow-x-auto border-b border-b-slate-300">
                    <table class="table table-zebra table-sm table-pin-rows table-pin-cols min-w-4xl md:min-w-full">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No.</th>
                                <td>Nama Dokumen</td>
                                <td class="text-center">File</td>
                                {{-- Kolom Aksi / Upload dimunculkan saat status 0 atau saat ditolak (2, 4, 6) --}}
                                @if ($detailData->status === 0 || in_array($detailData->status, [2, 4, 6]))
                                    <td class="text-center">Aksi / Upload</td>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($dokumenState as $key => $item)
                                    @php
                                        $item = array_merge([
                                            'title' => strtoupper(str_replace('-', ' ', $key)),
                                            'filename' => null,
                                            'folder' => null,
                                            'status_verifikasi' => 0,
                                            'status_validasi' => 0,
                                        ], $item ?? []);
                                    @endphp
                                <tr>
                                    <th class="text-center bg-slate-200">{{ $loop->iteration }}</th>
                                    <td>
                                        <div class="flex flex-col gap-2">
                                            <h6 class="underline underline-offset-4 text-sm">{{ $item['title'] }}</h6>
                                            <div class="flex flex-col gap-1">
                                                <div class="btn btn-info btn-outline btn-xs btn-wide justify-start group">
                                                    <div class="group-hover:text-white">Status Verifikasi</div>
                                                    <div class="group-hover:text-white">:</div>
                                                    <div class="font-semibold">
                                                        @if ($detailData->status < 2)
                                                            Belum di-Validasi
                                                        @else
                                                            @if (isset($item['status_verifikasi']) && $item['status_verifikasi'])
                                                                <span class="text-info group-hover:text-white">Sesuai</span>
                                                            @else
                                                                <span class="text-red-500">Tidak Sesuai</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="btn btn-success btn-outline btn-xs btn-wide justify-start group">
                                                    <div class="group-hover:text-white">Status Validasi</div>
                                                    <div class="group-hover:text-white">:</div>
                                                    <div class="font-semibold">
                                                        @if ($detailData->status < 4)
                                                            Belum di-Validasi
                                                        @else
                                                            @if (isset($item['status_validasi']) && $item['status_validasi'])
                                                                <span class="text-success group-hover:text-white">Sesuai</span>
                                                            @else
                                                                <span class="text-red-500">Tidak Sesuai</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if (isset($item['filename']) && $item['filename'] != null)
                                            <a href="{{ '/private-file/' . rawurlencode($item['folder']) . '/' . rawurlencode($item['filename']) }}"
                                                target="_blank" class="btn btn-xs btn-neutral w-full">
                                                Lihat File
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-xs btn-warning w-full">
                                                Belum Ada File
                                            </button>
                                        @endif
                                    </td>

                                    {{-- Tombol upload per baris diaktifkan saat status 0 atau saat ditolak (2, 4, 6) --}}
                                    @if ($detailData->status === 0 || in_array($detailData->status, [2, 4, 6]))
                                        <td class="text-center align-middle">
                                            @if (str_contains(strtoupper($item['title']), 'SP2D'))
                                                <span class="text-[11px] text-slate-400 italic font-medium block py-1">
                                                    Diisi Verifikator 2
                                                </span>
                                            @else
                                                <div>
                                                    <input type="file" 
                                                        id="upload-file-{{ $key }}"
                                                        wire:model="files.{{ $key }}" 
                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                        class="hidden">

                                                    <button type="button" 
                                                        onclick="document.getElementById('upload-file-{{ $key }}').click()"
                                                        class="btn btn-xs btn-primary w-full cursor-pointer">
                                                        <span wire:loading.remove wire:target="files.{{ $key }}">Pilih & Upload</span>
                                                        <span wire:loading wire:target="files.{{ $key }}">Mengunggah...</span>
                                                    </button>
                                                </div>

                                                @error('files.' . $key)
                                                    <span class="text-[10px] text-red-500 block mt-1">{{ $message }}</span>
                                                @enderror
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2">
                Daftar Dokumen Persyaratan Permohonan Pengajuan Pencairan - {{ $detailData->nama_jenis_pengajuan ?? '-' }}
            </div>
        </div>
    </div>

    <div class="card border border-slate-300 bg-base-100 w-full">
        <div class="card-body p-0 gap-0">
            <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm flex flex-col md:flex-row items-center justify-between gap-1">
                <div class="flex-auto w-full text-start">
                    Aksi & Keterangan Verifikasi / Validasi
                </div>
            </div>

            <div class="grid grid-cols-12 text-sm md:text-sm p-0">
                <div class="col-span-12 sm:col-span-12 lg:col-span-12 border border-slate-200 flex flex-col gap-2 lg:gap-1 px-5 py-2 {{ $detailData->status_class }}">
                    <h4 class="font-semibold">Status Verifikasi / Validasi Pengajuan :</h4>
                    <div class="w-full flex items-end justify-end font-semibold">
                        <button type="button" class="btn w-full border-0 sm:w-auto bg-neutral/90 text-info">
                            {{ $detailData->status_label }}
                        </button>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-12 lg:col-span-9 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Tanggal Pengajuan Verifikasi :</h4>
                    <div class="w-full flex items-end justify-end font-semibold">
                        {{ $detailData->tanggal_pengajuan_verifikasi != null ? date('d/M/Y', strtotime($detailData->tanggal_pengajuan_verifikasi)) : 'Belum Ada Informasi' }}
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-12 lg:col-span-3 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Penginput : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nama_creator }}</div>
                </div>

                <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2 bg-red-600/60">
                    <h4 class="font-semibold">Keterangan Verifikator :</h4>
                </div>

                <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Nama Verifikator : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nama_verifikator ?? 'Belum Ada Informasi' }}</div>
                </div>

                <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Tanggal di-Verifikasi : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->tanggal_verifikasi != null ? date('d/M/Y', strtotime($detailData->tanggal_verifikasi)) : 'Belum Ada Informasi' }}</div>
                </div>

                <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Catatan Verifikator : </h4>
                    <div class="w-full flex items-end justify-end font-semibold">{{ $detailData->catatan_verifikator ?? 'Belum Ada Informasi' }}</div>
                </div>

                <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-2 bg-rose-600/60">
                    <h4 class="font-semibold">Keterangan Validator :</h4>
                </div>

                <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Nama Validator : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nama_validator ?? 'Belum Ada Informasi' }}</div>
                </div>

                <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Tanggal di-Validasi : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->tanggal_validasi != null ? date('d/M/Y', strtotime($detailData->tanggal_validasi)) : 'Belum Ada Informasi' }}</div>
                </div>

                <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Catatan Validator : </h4>
                    <div class="w-full flex items-end justify-end font-semibold">{{ $detailData->catatan_validator ?? 'Belum Ada Informasi' }}</div>
                </div>

                {{-- Tombol Ajukan & Ubah Informasi muncul saat status 0 atau saat ditolak (2, 4, 6) --}}
                @if ($detailData->status === 0 || in_array($detailData->status, [2, 4, 6]))
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-[2px] bg-neutral/30"></div>

                    <div class="col-span-12 lg:col-span-6 flex flex-col gap-1 px-3 py-2">
                        <button type="button"
                            class="confirm-btn btn btn-lg btn-block bg-blue-800/60 hover:bg-blue-800 hover:text-white gap-3 text-sm lg:text-xs"
                            wire:click="doVerify">
                            <x-icons.square-check class="size-5" />
                            Ajukan Permohonan Verifikasi
                            <x-icons.square-check class="size-5" />
                        </button>
                    </div>

                    <div class="col-span-12 lg:col-span-6 flex flex-col gap-1 px-3 py-2">
                        <button type="button"
                            class="btn btn-lg btn-block bg-orange-800/60 hover:bg-orange-800 hover:text-white gap-3 text-sm lg:text-xs"
                            wire:click="doEdit">
                            <x-icons.edit class="size-5" />
                            Ubah Informasi Kegiatan
                            <x-icons.edit class="size-5" />
                        </button>
                    </div>
                @endif

                @if ($detailData->status === 1 || $detailData->status === 3 || $detailData->status === 5)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-[2px] bg-neutral/30"></div>

                    <div class="col-span-12 lg:col-span-12 flex flex-col gap-1 px-3 py-2">
                        <button type="button"
                            wire:click="doCancelVerify"
                            wire:confirm="Apakah Anda yakin ingin membatalkan pengajuan verifikasi ini?"
                            class="btn btn-lg btn-block text-slate-300 bg-red-600/90 hover:bg-red-600 hover:text-white gap-3 text-sm lg:text-sm">
                            <x-icons.file-x class="size-5" />
                            Batalkan Pengajuan Verifikasi
                            <x-icons.file-x class="size-5" />
                        </button>
                    </div>
                @endif
                          
                @if ($detailData->status === 2 || $detailData->status === 4 || $detailData->status === 6)
                    <div class="col-span-12 border border-slate-200 flex flex-col gap-1 px-3 py-[2px] bg-neutral/30"></div>

                    <div class="col-span-12 lg:col-span-12 flex flex-col gap-1 px-3 py-2">
                      <button type="button"
                        wire:click="resetProses"
                        wire:confirm="Apakah Anda yakin ingin menerima dan mereset proses verifikasi ini ke status awal?"
                        class="btn btn-lg btn-block bg-cyan-600 text-white hover:bg-cyan-700 gap-3 text-sm lg:text-sm">
                        <x-icons.history class="size-5" />
                        Terima dan Reset Proses Verifikasi
                        <x-icons.history class="size-5" />
                    </button>
                    </div>
                @endif
            </div>

            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2 border-t border-t-slate-300">
                Aksi & Keterangan Verifikasi / Validasi - {{ $detailData->nama_jenis_pengajuan ?? '-' }}
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        waitForLivewireReady(() => {
            document.addEventListener('click', (e) => {
                if (e.target.closest('.confirm-btn')) {
                    const compTarget = e.target.closest('.confirm-btn').dataset.target;
                    verifySwal(() => {
                        Livewire.dispatchTo(compTarget, 'doVerify');
                    });
                }
            })
        });

        waitForLivewireReady(() => {
            document.addEventListener('click', (e) => {
                if (e.target.closest('.accept-btn')) {
                    const compTarget = e.target.closest('.accept-btn').dataset.target;
                    doSwal(() => {
                        Livewire.dispatchTo(compTarget, 'doResetVerify');
                    }, {
                        title: "Buka dan Reset Proses Verifikasi ?",
                        text: "Informasi dan File Dapat di-Ubah Setelahnya !",
                        icon: "info",
                        confirmButtonColor: '#1a9ec0',
                        confirmButtonText: "Ya !",
                    });
                }
            })
        });
    </script>
@endpush