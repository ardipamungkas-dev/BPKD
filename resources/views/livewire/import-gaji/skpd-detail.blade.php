<div class="flex flex-col gap-4">
    <x-main.page-header title="Daftar Gaji - {{ $skpd->nama_skpd }}">
        <a href="{{ route('gaji.index') }}" class="btn btn-neutral btn-sm" wire:navigate>Kembali</a>
    </x-main.page-header>


    <button type="button" class="btn btn-success self-start" onclick="document.getElementById('upload-gaji-modal').showModal()">
        Upload Data Gaji
    </button>
    <dialog id="upload-gaji-modal" class="modal" wire:ignore.self>
        <div class="modal-box max-w-lg">
            <button type="button" class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2" onclick="document.getElementById('upload-gaji-modal').close()">x</button>
            <h3 class="text-xl font-bold">Upload Data Gaji</h3>
            <p class="mt-1 text-sm text-base-content/60">Pilih periode dan file Gaji untuk diimport.</p>
            <form wire:submit="doImport" class="mt-6 space-y-5" enctype="multipart/form-data">
                <div class="space-y-5">
                    <div class="flex items-center justify-between gap-4 rounded-lg border border-success/20 bg-success/5 p-3">
                        <div>
                            <p class="text-sm font-semibold text-base-content">Format file import</p>
                            <p class="text-xs text-base-content/60">Gunakan template resmi untuk mencegah kesalahan kolom.</p>
                        </div>
                        <a href="{{ asset('format/FormTemplateGaji.xlsx') }}?v=20261123" download="FormTemplateGaji.xlsx"
                            class="btn btn-outline btn-success btn-sm shrink-0">
                            Unduh Template
                        </a>
                    </div>

                    <label class="form-control w-full">
                        <span class="label-text mb-1 font-semibold">Periode Import</span>
                        <input type="month" wire:model.live="periode" min="1970-01" max="{{ now()->format('Y-m') }}"
                            class="input input-bordered w-full" required>
                        <span class="label-text-alt mt-1 text-base-content/60">Pilih bulan dan tahun sesuai periode pada file. Periode tidak boleh melewati bulan berjalan.</span>
                    </label>
                    @error('periode')
                        <p class="-mt-3 text-xs text-error">{{ $message }}</p>
                    @enderror

                    <label class="form-control w-full">
                        <span class="label-text mb-1 font-semibold">File Data Gaji</span>
                        <input type="file" wire:model="file" accept=".xlsx,.xls,.csv"
                            class="file-input file-input-bordered w-full">
                        <span class="label-text-alt mt-1 text-base-content/60">Format yang didukung: XLSX, XLS, atau CSV.</span>
                    </label>
                    @error('file')
                        <p class="-mt-3 text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="modal-action mt-0 justify-end border-t border-base-300 pt-4">
                    <button type="button" class="btn btn-ghost"
                        onclick="document.getElementById('upload-gaji-modal').close()">Batal</button>
                    <button type="submit" class="btn btn-success" wire:loading.attr="disabled" wire:target="doImport,file">
                        <span wire:loading wire:target="doImport" class="loading loading-spinner loading-sm"></span>
                        <span wire:loading.remove wire:target="doImport">Import Data</span>
                        <span wire:loading wire:target="doImport">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    @if ($importPopupType)
        @teleport('body')
            <div class="import-result-overlay fixed inset-0 z-[2147483647] flex items-center justify-center bg-slate-950/70 p-4" wire:key="gaji-import-result" x-data x-init="document.querySelectorAll('dialog[open]').forEach(dialog => dialog.close())">
                <div class="relative z-[2147483648] w-full max-w-md rounded-2xl bg-base-100 p-6 text-center shadow-2xl">
                    <div class="mx-auto mb-3 text-5xl {{ $importPopupType === 'success' ? 'text-success' : 'text-error' }}">{{ $importPopupType === 'success' ? '✓' : '!' }}</div>
                    <h3 class="text-xl font-bold">{{ $importPopupType === 'success' ? 'Import Gaji Berhasil' : 'Import Gaji Gagal' }}</h3>
                    <p class="py-4 text-sm">{{ $importPopupMessage }}</p>
                    <button type="button" class="btn {{ $importPopupType === 'success' ? 'btn-success' : 'btn-error text-white' }}" wire:click="closeImportPopup">Mengerti</button>
                </div>
            </div>
        @endteleport
    @endif

    <div class="rounded-lg border border-slate-300 bg-base-100 p-4">
        <p class="text-xs text-slate-500">SKPD</p>
        <h2 class="font-bold text-slate-800">{{ $skpd->kode_skpd }} - {{ $skpd->nama_skpd }}</h2>
    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-lg border border-slate-300 bg-base-100 p-3"><p class="text-xs text-slate-500">Pegawai</p><p class="text-lg font-bold">{{ number_format($summary['count']) }}</p></div>
        <div class="rounded-lg border border-slate-300 bg-base-100 p-3"><p class="text-xs text-slate-500">Gaji dan Tunjangan</p><p class="text-lg font-bold">Rp {{ number_format($summary['gaji'], 0, ',', '.') }}</p></div>
        <div class="rounded-lg border border-slate-300 bg-base-100 p-3"><p class="text-xs text-slate-500">Total Potongan</p><p class="text-lg font-bold">Rp {{ number_format($summary['potongan'], 0, ',', '.') }}</p></div>
        <div class="rounded-lg border border-slate-300 bg-base-100 p-3"><p class="text-xs text-slate-500">Total Ditransfer</p><p class="text-lg font-bold text-success">Rp {{ number_format($summary['transfer'], 0, ',', '.') }}</p></div>
    </div>

    <div class="flex flex-col gap-3 rounded-lg border border-slate-300 bg-base-100 p-4 sm:flex-row sm:items-end sm:justify-between">
        <label class="form-control w-full sm:max-w-md">
            <span class="label-text mb-1 font-semibold">Cari pegawai</span>
            <input type="search" wire:model.live.debounce.300ms="searchPegawai" placeholder="Masukkan nama atau NIP..." class="input input-bordered w-full">
            <span class="label-text-alt mt-1 text-base-content/60">Pencarian menampilkan data pegawai dari Januari sampai bulan berjalan.</span>
        </label>
        @if ($searchPegawai !== '')
            <button type="button" wire:click="$set('searchPegawai', '')" class="btn btn-ghost btn-sm">Hapus pencarian</button>
        @endif
    </div>

    <div class="overflow-x-auto rounded-lg border border-slate-300 bg-base-100">
        @php $gajiTableFields = ['periode'=>'Periode','tgl_gaji'=>'Tanggal','nip'=>'NIP','nama'=>'Nama','nik'=>'NIK','npwp'=>'NPWP','tgl_lahir'=>'Tanggal Lahir','tipe_jabatan'=>'Tipe Jabatan','nama_jabatan'=>'Jabatan','eselon'=>'Eselon','status_asn'=>'Status ASN','golongan'=>'Golongan','masa_kerja_golongan'=>'Masa Kerja Golongan','alamat'=>'Alamat','status_pernikahan'=>'Status Pernikahan','jumlah_istri_suami'=>'Jumlah Istri/Suami','jumlah_anak'=>'Jumlah Anak','jumlah_tanggungan'=>'Jumlah Tanggungan','pasangan_pns'=>'Pasangan PNS','nip_pasangan'=>'NIP Pasangan','kode_bank'=>'Kode Bank','nama_bank'=>'Nama Bank','nomor_rekening_bank_pegawai'=>'Nomor Rekening','gaji_pokok'=>'Gaji Pokok','perhitungan_suami_istri'=>'Perhitungan Suami/Istri','perhitungan_anak'=>'Perhitungan Anak','tunjangan_keluarga'=>'Tunjangan Keluarga','tunjangan_jabatan'=>'Tunjangan Jabatan','tunjangan_fungsional'=>'Tunjangan Fungsional','tunjangan_fungsional_umum'=>'Tunjangan Fungsional Umum','tunjangan_beras'=>'Tunjangan Beras','tunjangan_pph'=>'Tunjangan PPh','pembulatan_gaji'=>'Pembulatan Gaji','iuran_jaminan_kesehatan'=>'Iuran Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Kematian','iuran_simpanan_tapera'=>'Iuran Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_khusus_papua'=>'Tunjangan Khusus Papua','tunjangan_jaminan_hari_tua'=>'Tunjangan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_gaji_dan_tunjangan'=>'Jumlah Gaji dan Tunjangan','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Total Ditransfer']; @endphp
        <table class="table table-sm whitespace-nowrap">
            <thead><tr><th>No.</th>@foreach ($gajiTableFields as $label)<th>{{ $label }}</th>@endforeach<th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($data as $row)
                    <tr><th>{{ $loop->iteration + ($data->firstItem() - 1) }}</th>@foreach ($gajiTableFields as $field => $label)<td>{{ $field === 'periode' ? \Illuminate\Support\Carbon::parse($row->tgl_gaji)->locale('id')->translatedFormat('F Y') : (in_array($field, ['gaji_pokok','perhitungan_suami_istri','perhitungan_anak','tunjangan_keluarga','tunjangan_jabatan','tunjangan_fungsional','tunjangan_fungsional_umum','tunjangan_beras','tunjangan_pph','pembulatan_gaji','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_jaminan_kematian','iuran_simpanan_tapera','iuran_pensiun','tunjangan_khusus_papua','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_gaji_dan_tunjangan','jumlah_potongan','jumlah_ditransfer']) ? 'Rp '.number_format($row->$field ?? 0, 0, ',', '.') : ($row->$field ?? '-')) }}</td>@endforeach<td><div class="flex justify-center gap-1"><button type="button" wire:click="openDetail({{ $row->id }})" class="btn btn-info btn-xs">Detail</button>@if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))<button type="button" wire:click="doEdit({{ $row->id }})" class="btn btn-neutral btn-xs">Edit</button><button type="button" wire:click="confirmDelete({{ $row->id }})" class="btn btn-error btn-xs text-white">Hapus</button>@endif</div></td></tr>
                @empty
                    <tr><td colspan="{{ count($gajiTableFields) + 2 }}" class="text-center">Belum ada data gaji untuk SKPD ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $data->links() }}

    @if ($deleteId)
        @teleport('body')
        <div style="position:fixed;inset:0;z-index:2147483647;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(15,23,42,.7);backdrop-filter:blur(5px);">
            <div style="width:100%;max-width:430px;overflow:hidden;border-radius:22px;background:#fff;box-shadow:0 30px 90px rgba(0,0,0,.35);">
                <div style="padding:28px 28px 20px;text-align:center;background:linear-gradient(145deg,#fff7ed,#fff1f2);">
                    <div style="width:68px;height:68px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#fee2e2;color:#dc2626;font-size:34px;">!</div>
                    <h3 style="margin:0;color:#172033;font-size:21px;font-weight:800;">Hapus data gaji?</h3>
                    <p style="margin:8px 0 0;color:#64748b;font-size:13px;">Data berikut akan dihapus secara permanen:</p>
                    <p style="margin:6px 0 0;color:#334155;font-size:15px;font-weight:700;">{{ $deleteName }}</p>
                </div>
                <div style="display:flex;gap:10px;padding:20px 28px 24px;">
                    <button type="button" wire:click="cancelDelete" class="btn" style="flex:1;">Batal</button>
                    <button type="button" wire:click="deleteData({{ $deleteId }})" wire:loading.attr="disabled" class="btn btn-error text-white" style="flex:1;"><span wire:loading class="loading loading-spinner loading-xs"></span>Hapus Data</button>
                </div>
            </div>
        </div>
        @endteleport
    @endif

    @if ($editId)
        @teleport('body')
        <div style="position:fixed;inset:0;width:100vw;height:100vh;z-index:2147483647;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(15,23,42,.65);">
            <form wire:submit.prevent="updateData" style="display:flex;width:min(1100px, calc(100vw - 2rem));height:min(850px, calc(100vh - 2rem));max-height:calc(100vh - 2rem);flex-direction:column;overflow:hidden;border-radius:12px;background:#fff;box-shadow:0 25px 70px rgba(0,0,0,.35);">
                <div class="flex shrink-0 items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h3 class="text-lg font-bold">Edit Data Gaji</h3>
                    <button type="button" wire:click="closeEdit" class="btn btn-sm btn-circle btn-ghost">Tutup</button>
                </div>
                @php
                    $gajiFields = ['tgl_gaji'=>'Tanggal','nip'=>'NIP','nama'=>'Nama','nik'=>'NIK','npwp'=>'NPWP','tgl_lahir'=>'Tanggal Lahir','tipe_jabatan'=>'Tipe Jabatan','nama_jabatan'=>'Jabatan','eselon'=>'Eselon','status_asn'=>'Status ASN','golongan'=>'Golongan','masa_kerja_golongan'=>'Masa Kerja Golongan','alamat'=>'Alamat','status_pernikahan'=>'Status Pernikahan','jumlah_istri_suami'=>'Jumlah Istri/Suami','jumlah_anak'=>'Jumlah Anak','jumlah_tanggungan'=>'Jumlah Tanggungan','pasangan_pns'=>'Pasangan PNS','nip_pasangan'=>'NIP Pasangan','kode_bank'=>'Kode Bank','nama_bank'=>'Nama Bank','nomor_rekening_bank_pegawai'=>'Nomor Rekening','gaji_pokok'=>'Gaji Pokok','perhitungan_suami_istri'=>'Perhitungan Suami/Istri','perhitungan_anak'=>'Perhitungan Anak','tunjangan_keluarga'=>'Tunjangan Keluarga','tunjangan_jabatan'=>'Tunjangan Jabatan','tunjangan_fungsional'=>'Tunjangan Fungsional','tunjangan_fungsional_umum'=>'Tunjangan Fungsional Umum','tunjangan_beras'=>'Tunjangan Beras','tunjangan_pph'=>'Tunjangan PPh','pembulatan_gaji'=>'Pembulatan Gaji','iuran_jaminan_kesehatan'=>'Iuran Jaminan Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Kematian','iuran_simpanan_tapera'=>'Iuran Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_khusus_papua'=>'Tunjangan Khusus Papua','tunjangan_jaminan_hari_tua'=>'Tunjangan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_gaji_dan_tunjangan'=>'Jumlah Gaji dan Tunjangan','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Jumlah Ditransfer'];
                @endphp
                <div class="grid min-h-0 flex-1 grid-cols-1 gap-3 overflow-y-auto px-5 py-4 pr-3 sm:grid-cols-2">
                    @foreach ($gajiFields as $field => $label)
                        <label class="text-sm">{{ $label }}@if (in_array($field, ['gaji_pokok','perhitungan_suami_istri','perhitungan_anak','tunjangan_keluarga','tunjangan_jabatan','tunjangan_fungsional','tunjangan_fungsional_umum','tunjangan_beras','tunjangan_pph','pembulatan_gaji','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_jaminan_kematian','iuran_simpanan_tapera','iuran_pensiun','tunjangan_khusus_papua','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_gaji_dan_tunjangan','jumlah_potongan','jumlah_ditransfer']))<span class="text-xs font-semibold text-emerald-600"> (Rp)</span>@endif<input type="{{ in_array($field, ['tgl_gaji','tgl_lahir']) ? 'date' : (in_array($field, ['masa_kerja_golongan','jumlah_istri_suami','jumlah_anak','jumlah_tanggungan']) ? 'number' : 'text') }}" wire:model.defer="state.{{ $field }}" @if (in_array($field, ['gaji_pokok','perhitungan_suami_istri','perhitungan_anak','tunjangan_keluarga','tunjangan_jabatan','tunjangan_fungsional','tunjangan_fungsional_umum','tunjangan_beras','tunjangan_pph','pembulatan_gaji','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_jaminan_kematian','iuran_simpanan_tapera','iuran_pensiun','tunjangan_khusus_papua','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_gaji_dan_tunjangan','jumlah_potongan','jumlah_ditransfer'])) x-data @focus="$event.target.value = $event.target.value.replace(/\\./g, '')" @input="$event.target.value = $event.target.value.replace(/\\D/g, '').replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.')" @endif class="input input-bordered input-sm mt-1 w-full"></label>
                    @endforeach
                </div>
                <div class="flex shrink-0 justify-end gap-2 border-t border-slate-200 px-5 py-4"><button type="button" wire:click="closeEdit" class="btn btn-sm">Batal</button><button type="submit" class="btn btn-success btn-sm" wire:loading.attr="disabled" wire:target="updateData">Simpan</button></div>
            </form>
        </div>
        @endteleport
    @endif

    @if ($detailId && $detailData)
        @teleport('body')
        <div class="skpd-detail-modal" style="position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:1rem;">
            <div wire:click="closeDetail" style="position:absolute;inset:0;background:rgba(2,6,23,.78);backdrop-filter:blur(6px);"></div>
            <div class="skpd-detail-panel" style="position:relative;z-index:1;width:100%;max-width:1180px;max-height:92vh;overflow-y:auto;background:#0d1527;color:#e2e8f0;border:1px solid #1e293b;border-radius:1.5rem;box-shadow:0 30px 90px rgba(0,0,0,.6);">
                <div class="relative z-10 flex min-h-20 items-center justify-between border-b border-slate-700 bg-[#0d1527] px-6 py-4">
                    <div><h3 class="text-lg font-bold text-white">Profil Pegawai & Rincian Slip Gaji</h3><p class="text-xs text-slate-400">Periode: {{ $detailData->tgl_gaji ?? '-' }}</p></div>
                    <button type="button" wire:click="closeDetail" class="btn btn-sm btn-circle btn-ghost text-white">✕</button>
                </div>
                <div class="space-y-5 p-6">
                    <div class="rounded-2xl border border-slate-700 bg-slate-800/80 p-5 shadow-inner"><h4 class="mb-4 text-xl font-bold text-white">{{ $detailData->nama ?? '-' }}</h4><div class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">@foreach (['nip' => 'NIP', 'nik' => 'NIK', 'npwp' => 'NPWP', 'nama_jabatan' => 'Jabatan', 'golongan' => 'Golongan', 'status_asn' => 'Status ASN'] as $field => $label)<div><span class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</span><p class="mt-1 break-words font-semibold text-slate-100">{{ $detailData->$field ?? '-' }}</p></div>@endforeach</div></div>
                    @php
                        $incomeFields = ['gaji_pokok' => 'Gaji Pokok', 'perhitungan_suami_istri' => 'Tunjangan Suami/Istri', 'perhitungan_anak' => 'Tunjangan Anak', 'tunjangan_keluarga' => 'Tunjangan Keluarga', 'tunjangan_jabatan' => 'Tunjangan Jabatan', 'tunjangan_fungsional' => 'Tunjangan Fungsional', 'tunjangan_fungsional_umum' => 'Tunjangan Fungsional Umum', 'tunjangan_beras' => 'Tunjangan Beras', 'pembulatan_gaji' => 'Pembulatan Gaji'];
                        $deductionFields = ['tunjangan_pph' => 'Tunjangan PPh', 'iuran_jaminan_kesehatan' => 'Iuran Kesehatan', 'iuran_jaminan_kecelakaan_kerja' => 'Iuran Kecelakaan Kerja', 'iuran_jaminan_kematian' => 'Iuran Kematian', 'iuran_simpanan_tapera' => 'Iuran Tapera', 'iuran_pensiun' => 'Iuran Pensiun', 'tunjangan_jaminan_hari_tua' => 'Iuran Hari Tua', 'potongan_iwp' => 'Potongan IWP', 'potongan_pph_21' => 'PPh 21', 'zakat' => 'Zakat', 'bulog' => 'Bulog'];
                        $calculatedIncome = collect(array_keys($incomeFields))->sum(fn ($field) => (float) ($detailData->$field ?? 0));
                        $calculatedDeductions = collect(array_keys($deductionFields))->sum(fn ($field) => (float) ($detailData->$field ?? 0));
                        $calculatedNet = $calculatedIncome - $calculatedDeductions;
                    @endphp
                    <div class="rounded-2xl border border-amber-500/30 bg-amber-950/30 p-5 text-sm"><h4 class="font-bold text-amber-300">Perhitungan Pegawai Ini</h4><p class="mt-2 text-slate-300">Pendapatan = gaji pokok + seluruh tunjangan. Potongan = seluruh iuran dan potongan. Total ditransfer = pendapatan - potongan. Perhitungan ini hanya berlaku untuk <b>{{ $detailData->nama ?? '-' }}</b>, bukan seluruh pegawai.</p></div>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4"><div class="rounded-xl border border-emerald-500/30 bg-emerald-950/40 p-4"><p class="text-xs font-bold uppercase text-emerald-400">Pendapatan Pegawai Ini</p><p class="mt-2 text-lg font-black text-white">Rp {{ number_format($calculatedIncome, 0, ',', '.') }}</p></div><div class="rounded-xl border border-rose-500/30 bg-rose-950/40 p-4"><p class="text-xs font-bold uppercase text-rose-400">Potongan Pegawai Ini</p><p class="mt-2 text-lg font-black text-white">Rp {{ number_format($calculatedDeductions, 0, ',', '.') }}</p></div><div class="rounded-xl border border-blue-500/30 bg-blue-950/40 p-4"><p class="text-xs font-bold uppercase text-blue-400">Perkiraan Bersih Pegawai Ini</p><p class="mt-2 text-lg font-black {{ $calculatedNet < 0 ? 'text-rose-400' : 'text-emerald-400' }}">Rp {{ number_format($calculatedNet, 0, ',', '.') }}</p></div><div class="rounded-xl border border-slate-600 bg-slate-800 p-4"><p class="text-xs font-bold uppercase text-slate-400">Total Ditransfer Pegawai Ini</p><p class="mt-2 text-lg font-black text-white">Rp {{ number_format($detailData->jumlah_ditransfer ?? 0, 0, ',', '.') }}</p></div></div>
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2"><div class="rounded-2xl border border-emerald-500/20 bg-slate-800/80 p-5"><h4 class="mb-3 border-b border-slate-700 pb-3 font-bold text-emerald-300">Pendapatan & Tunjangan</h4>@foreach ($incomeFields as $field => $label)<div class="flex items-center justify-between gap-4 border-b border-slate-700/70 py-2.5 text-sm"><span class="text-slate-400">{{ $label }}</span><strong class="whitespace-nowrap text-slate-100">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</strong></div>@endforeach</div><div class="rounded-2xl border border-rose-500/20 bg-slate-800/80 p-5"><h4 class="mb-3 border-b border-slate-700 pb-3 font-bold text-rose-300">Potongan & Iuran</h4>@foreach ($deductionFields as $field => $label)<div class="flex items-center justify-between gap-4 border-b border-slate-700/70 py-2.5 text-sm"><span class="text-slate-400">{{ $label }}</span><strong class="whitespace-nowrap text-slate-100">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</strong></div>@endforeach</div></div>
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        @foreach ([
                            'Identitas Lengkap' => [
                                'tgl_lahir' => 'Tanggal Lahir', 'tipe_jabatan' => 'Tipe Jabatan', 'eselon' => 'Eselon',
                                'masa_kerja_golongan' => 'Masa Kerja Golongan', 'alamat' => 'Alamat',
                                'status_pernikahan' => 'Status Pernikahan', 'jumlah_istri_suami' => 'Jumlah Istri/Suami',
                                'jumlah_anak' => 'Jumlah Anak', 'jumlah_tanggungan' => 'Jumlah Tanggungan',
                                'pasangan_pns' => 'Pasangan PNS', 'nip_pasangan' => 'NIP Pasangan',
                            ],
                            'Data Bank' => [
                                'kode_bank' => 'Kode Bank', 'nama_bank' => 'Nama Bank',
                                'nomor_rekening_bank_pegawai' => 'Nomor Rekening',
                            ],
                        ] as $title => $fields)
                            <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                                <h4 class="mb-3 font-bold text-white">{{ $title }}</h4>
                                @foreach ($fields as $field => $label)
                                    <div class="flex justify-between gap-4 border-b border-slate-700 py-2 text-sm"><span class="text-slate-400">{{ $label }}</span><strong class="text-right">{{ $detailData->$field ?? '-' }}</strong></div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                        <h4 class="mb-5 border-b border-slate-700 pb-3 font-bold text-white">Rincian Semua Komponen Gaji</h4>
                        <div class="grid grid-cols-1 gap-x-0 md:grid-cols-2 md:divide-x md:divide-slate-600">
                            @foreach ([
                                'perhitungan_suami_istri' => 'Perhitungan Suami/Istri', 'perhitungan_anak' => 'Perhitungan Anak',
                                'tunjangan_fungsional_umum' => 'Tunjangan Fungsional Umum', 'pembulatan_gaji' => 'Pembulatan Gaji',
                                'iuran_jaminan_kecelakaan_kerja' => 'Iuran Kecelakaan Kerja', 'iuran_jaminan_kematian' => 'Iuran Kematian',
                                'iuran_simpanan_tapera' => 'Iuran Tapera', 'tunjangan_khusus_papua' => 'Tunjangan Khusus Papua',
                                'tunjangan_jaminan_hari_tua' => 'Tunjangan Hari Tua',
                            ] as $field => $label)
                                <div class="flex min-h-14 min-w-0 items-center justify-between gap-6 border-b border-slate-700 px-5 py-3 text-sm {{ $loop->iteration % 2 === 1 ? 'md:pr-10' : 'md:pl-10' }}"><span class="min-w-0 break-words text-slate-400">{{ $label }}</span><strong class="shrink-0 whitespace-nowrap text-right text-slate-100">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</strong></div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endteleport
    @endif
</div>

