<div class="flex flex-col gap-3">
    <x-main.page-header title="Rincian Permohonan Verifikasi 2 - {{ $detailData->nama_jenis_pengajuan ?? '-' }}">
        <a href="{{ route('verifikasi2.index') }}" wire:navigate>
            <button type="button" class="btn btn-warning btn-sm">
                <x-icons.left />
                Daftar Pengajuan
            </button>
        </a>
    </x-main.page-header>

    <div class="w-full flex flex-col gap-1">
        <div class="rounded-lg border border-slate-200 flex flex-col gap-2 lg:gap-1 px-5 py-2 {{ $detailData->status_class }} animate-pulse">
            <h4 class="font-semibold">Status Verifikasi 2 Pengajuan :</h4>
            <div class="w-full flex items-end justify-end font-semibold">
                <button type="button" class="btn w-full border-0 sm:w-auto bg-neutral/90 text-info">
                    {{ $detailData->status_label }}
                </button>
            </div>
        </div>

        <div class="collapse collapse-arrow bg-base-100 border border-slate-300 shadow-lg">
            <input type="checkbox" name="collapse_keterangan_verifikasi" id="collapse_keterangan_verifikasi" />
            <div class="collapse-title font-semibold bg-sky-400/20">Detail Verifikasi 2</div>
            <div class="collapse-content text-sm p-0 border-t-2 border-t-slate-300">
                <div class="grid grid-cols-12 text-sm md:text-sm p-0">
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
                        <h4 class="font-semibold">Keterangan Verifikator 2 :</h4>
                    </div>
                    <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Nama Verifikator 2 : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->nama_verifikator2 ?? 'Belum Ada Informasi' }}</div>
                    </div>
                    <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Tanggal di-Verifikasi 2 : </h4>
                        <div class="w-full flex items-end justify-end">{{ $detailData->tanggal_verifikasi2 != null ? date('d/M/Y', strtotime($detailData->tanggal_verifikasi2)) : 'Belum Ada Informasi' }}</div>
                    </div>
                    <div class="col-span-12 sm:col-span-12 lg:col-span-4 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                        <h4 class="font-semibold">Catatan Verifikator 2 : </h4>
                        <div class="w-full flex items-end justify-end font-semibold">{{ $detailData->catatan_verifikator2 ?? 'Belum Ada Informasi' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border border-slate-300 bg-base-100 w-full">
        <div class="card-body p-0 gap-0">
            <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm flex flex-col md:flex-row items-center justify-between gap-1">
                <div class="flex-auto w-full text-start">Detail Informasi Kegiatan</div>
            </div>
            <div class="grid grid-cols-12 text-sm p-0">
                <div class="col-span-12 sm:col-span-12 lg:col-span-9 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Satuan Kerja Perangkat Daerah :</h4>
                    <div class="w-full flex items-end justify-end font-semibold">{{ $detailData->skpd->kode_skpd ?? '-' }} - {{ $detailData->skpd->nama_skpd ?? '-' }}</div>
                </div>
                <div class="col-span-12 sm:col-span-12 lg:col-span-3 border border-slate-200 flex flex-col gap-1 px-3 py-2">
                    <h4 class="font-semibold">Penginput : </h4>
                    <div class="w-full flex items-end justify-end">{{ $detailData->nama_creator }}</div>
                </div>
                @if ($detailData->kegiatan != null) <div class="col-span-12 border border-slate-200 px-3 py-2"><h4 class="font-semibold">Kegiatan:</h4><div class="w-full flex items-end justify-end">{{ $detailData->kegiatan }}</div></div> @endif
                @if ($detailData->sub_kegiatan != null) <div class="col-span-12 border border-slate-200 px-3 py-2"><h4 class="font-semibold">Sub Kegiatan:</h4><div class="w-full flex items-end justify-end">{{ $detailData->sub_kegiatan }}</div></div> @endif
            </div>
        </div>
    </div>

    <form wire:submit.prevent="actionForm" id="formVerifikasi2" class="w-full">
        <div class="card border border-slate-300 bg-base-100 w-full">
            <div class="card-body p-0 gap-0">
                <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm">Daftar Dokumen Persyaratan (Verifikasi 2)</div>
                <div class="overflow-x-auto border-b border-b-slate-300">
                    <table class="table table-zebra table-sm">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No.</th>
                                <td>Nama Dokumen</td>
                                <td class="text-center">File</td>
                                @if ($detailData->status === 3) <th class="text-center" width="5%">Sesuai</th> @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dokumenState as $key => $item)
                                <tr>
                                    <th class="text-center bg-slate-200">{{ $loop->iteration }}</th>
                                    <td>{{ $item['title'] }}</td>
                                    <td class="text-center">
                                        @if ($item['filename'] != null)
                                            <a href="{{ '/private-file/' . rawurlencode($item['folder']) . '/' . rawurlencode($item['filename']) }}" target="_blank" class="btn btn-xs btn-neutral w-full">Lihat File</a>
                                        @else
                                            <button type="button" class="btn btn-xs btn-warning w-full">Tidak Ada File</button>
                                        @endif
                                    </td>
                                    @if ($detailData->status === 3)
                                        <th class="text-center">
                                            <label><input type="radio" wire:model.live="verifyState.{{ $item['uuid'] }}" value="1" class="checkbox checkbox-success" required /> Sesuai</label>
                                            <label><input type="radio" wire:model.live="verifyState.{{ $item['uuid'] }}" value="0" class="checkbox checkbox-error" /> Tidak</label>
                                        </th>
                                    @endif
                                </tr>
                            @endforeach

                            {{-- 🌟 TAMBAHAN: BARIS DOKUMEN SP2D OPSIONAL KHUSUS VERIFIKASI 2 --}}
                            @if ($detailData->status === 3)
                                <tr class="bg-blue-50/50">
                                    <th class="text-center bg-slate-200">+</th>
                                    <td>
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-blue-900 text-sm">Dokumen SP2D (Opsional Verifikasi 2)</span>
                                            <label class="cursor-pointer flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                <input type="checkbox" wire:model.live="isSp2dOptional" class="checkbox checkbox-sm checkbox-primary" />
                                                Lewati / Kosongkan Dokumen SP2D ini (Tidak wajib di-upload)
                                            </label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if (!$isSp2dOptional)
                                            @if (isset($sp2dFilename) && $sp2dFilename != null)
                                                <a href="{{ '/private-file/' . rawurlencode($sp2dFolder) . '/' . rawurlencode($sp2dFilename) }}" target="_blank" class="btn btn-xs btn-neutral w-full">Lihat File SP2D</a>
                                            @else
                                                <input type="file" wire:model="fileSp2d" class="file-input file-input-bordered file-input-xs w-full" />
                                                @error('fileSp2d') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                                            @endif
                                        @else
                                            <span class="text-xs italic text-gray-400 font-semibold">Dokumen dilewati (Dikosongkan)</span>
                                        @endif
                                    </td>
                                    <th class="text-center">
                                        @if (!$isSp2dOptional)
                                            <span class="text-xs text-info font-medium">Opsional</span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </th>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @if ($detailData->status === 3)
                    <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm bg-warning">Rincian Verifikasi 2</div>
                    <div class="grid grid-cols-12 gap-3 p-5">
                        <div class="col-span-12">
                            <label class="block text-sm font-medium mb-2">Hasil Verifikasi 2 :</label>
                            <select wire:model="hasilVerifikasi" class="w-full select" required>
                                <option value="">Pilih Hasil Verifikasi</option>
                                <option value="1">VALID, LANJUTKAN KE VALIDATOR</option>
                                <option value="0">TOLAK, PENGAJUAN TIDAK SESUAI</option>
                            </select>
                        </div>
                        <div class="col-span-12">
                            <label class="block text-sm font-medium mb-2">Catatan Verifikator 2 :</label>
                            <textarea wire:model="catatanVerifikasi" class="w-full textarea" required></textarea>
                        </div>
                        <div class="col-span-12">
                            <button type="button" 
                                wire:click="actionForm"
                                wire:confirm="Simpan Verifikasi 2? Status pengajuan akan diteruskan ke meja Validasi."
                                class="btn btn-lg btn-block bg-emerald-600 text-white mt-3">
                                Simpan Verifikasi 2
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>

@push('js')
    <script>
        function konfirmasiVerifikasi2() {
            // Validasi form HTML5 dasar sebelum memunculkan SweetAlert
            const form = document.querySelector('#formVerifikasi2');
            if (form && !form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (typeof Swal === 'undefined') {
                alert("Sistem konfirmasi tidak termuat, memproses langsung...");
                @this.call('actionForm');
                return;
            }

            Swal.fire({
                title: "Simpan Verifikasi 2?",
                text: "Status pengajuan akan diteruskan ke meja Validasi.",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#10b981", // Emerald 600
                confirmButtonText: "Ya, Simpan!"
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('actionForm');
                }
            });
        }
    </script>
@endpush