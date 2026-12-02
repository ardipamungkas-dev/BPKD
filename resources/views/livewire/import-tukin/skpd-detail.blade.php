<div class="flex flex-col gap-4">
    <x-main.page-header title="Daftar Tukin - {{ $skpd->nama_skpd }}">
        <a href="{{ route('tukin.index') }}" class="btn btn-neutral btn-sm" wire:navigate>Kembali</a>
    </x-main.page-header>


    <button type="button" class="btn btn-warning self-start text-white" onclick="document.getElementById('upload-tukin-modal').showModal()">
        Upload Data Tukin
    </button>
    <dialog id="upload-tukin-modal" class="modal" wire:ignore.self>
        <div class="modal-box max-w-lg">
            <button type="button" class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2" onclick="document.getElementById('upload-tukin-modal').close()">x</button>
            <h3 class="text-xl font-bold">Upload Data Tukin</h3>
            <p class="mt-1 text-sm text-base-content/60">Pilih periode dan file Tukin untuk diimport.</p>
            <form wire:submit="doImport" class="mt-5 space-y-4" enctype="multipart/form-data">
        <div class="card-body gap-4 p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-sm font-semibold text-slate-700">Format file import</span>
            <a href="{{ asset('format/FormTemplateTPP.xlsx') }}?v=20261123" download="FormTemplateTPP.xlsx"
                class="btn btn-outline btn-warning btn-xs">
                Unduh Template Tukin
            </a>
        </div>
        <div class="mb-3"><label class="text-sm font-semibold">Periode import<input type="month" wire:model.live="periode" min="1970-01" max="{{ now()->format('Y-m') }}" class="input input-bordered input-sm mt-1 w-full"></label><p class="text-xs text-base-content/60">Harus sama dengan kolom Periode di template.</p>@error('periode')<p class="text-xs text-error">{{ $message }}</p>@enderror</div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end"><label class="flex-1 text-sm font-semibold">Import Data Tukin<input type="file" wire:model="file" class="file-input file-input-bordered file-input-sm mt-1 w-full"></label><button type="submit" class="btn btn-success btn-sm" wire:loading.attr="disabled" wire:target="doImport,file"><span wire:loading wire:target="doImport" class="loading loading-spinner loading-xs"></span> Import Data</button></div>
        @error('file') <p class="text-xs text-error">{{ $message }}</p> @enderror
        <div class="modal-action justify-end">
            <button type="button" class="btn" onclick="document.getElementById('upload-tukin-modal').close()">Close</button>
        </div>
        </div>
            </form>
        </div>
    </dialog>

    @if ($importPopupType)
        @teleport('body')
            <div class="import-result-overlay fixed inset-0 z-[2147483647] flex items-center justify-center bg-slate-950/70 p-4" wire:key="tukin-import-result" x-data x-init="document.querySelectorAll('dialog[open]').forEach(dialog => dialog.close())">
                <div class="relative z-[2147483648] w-full max-w-md rounded-2xl bg-base-100 p-6 text-center shadow-2xl">
                    <div class="mx-auto mb-3 text-5xl {{ $importPopupType === 'success' ? 'text-success' : 'text-error' }}">{{ $importPopupType === 'success' ? '✓' : '!' }}</div
                    <h3 class="text-xl font-bold">{{ $importPopupType === 'success' ? 'Import Tukin Berhasil' : 'Import Tukin Gagal' }}</h3>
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
        <div class="rounded-lg border border-slate-300 bg-base-100 p-3"><p class="text-xs text-slate-500">Jumlah TPP</p><p class="text-lg font-bold">Rp {{ number_format($summary['tpp'], 0, ',', '.') }}</p></div>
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
        @php $tukinTableFields = ['periode'=>'Periode','tgl_tukin'=>'Tanggal','nip_pegawai'=>'NIP','nama_pegawai'=>'Nama','nik_pegawai'=>'NIK','npwp_pegawai'=>'NPWP','tanggal_lahir_pegawai'=>'Tanggal Lahir','tipe_jabatan'=>'Tipe Jabatan','nama_jabatan'=>'Jabatan','eselon'=>'Eselon','status_asn'=>'Status ASN','golongan'=>'Golongan','masa_kerja_golongan'=>'Masa Kerja Golongan','ptkp'=>'PTKP','kategori_tarif_efektif_pajak'=>'Kategori Tarif Efektif Pajak','alamat'=>'Alamat','kode_bank'=>'Kode Bank','nama_bank'=>'Nama Bank','nomor_rekening_bank_pegawai'=>'Nomor Rekening','tpp_beban_kerja'=>'TPP Beban Kerja','tpp_tempat_bertugas'=>'TPP Tempat Bertugas','tpp_kondisi_kerja'=>'TPP Kondisi Kerja','tpp_kelangkaan_profesi'=>'TPP Kelangkaan Profesi','tpp_prestasi_kerja'=>'TPP Prestasi Kerja','tunjangan_pph'=>'Tunjangan PPh','iuran_jaminan_kesehatan'=>'Iuran Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Kematian','iuran_simpanan_tapera'=>'Iuran Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_jaminan_hari_tua'=>'Tunjangan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_tpp'=>'Jumlah TPP','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Total Ditransfer']; @endphp
        <table class="table table-sm whitespace-nowrap">
            <thead><tr><th>No.</th>@foreach ($tukinTableFields as $label)<th>{{ $label }}</th>@endforeach<th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($data as $row)
                    <tr><th>{{ $loop->iteration + ($data->firstItem() - 1) }}</th>@foreach ($tukinTableFields as $field => $label)<td>{{ $field === 'periode' ? \Illuminate\Support\Carbon::parse($row->tgl_tukin)->locale('id')->translatedFormat('F Y') : (in_array($field, ['tpp_beban_kerja','tpp_tempat_bertugas','tpp_kondisi_kerja','tpp_kelangkaan_profesi','tpp_prestasi_kerja','tunjangan_pph','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_jaminan_kematian','iuran_simpanan_tapera','iuran_pensiun','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_tpp','jumlah_potongan','jumlah_ditransfer']) ? 'Rp '.number_format($row->$field ?? 0, 0, ',', '.') : ($row->$field ?? '-')) }}</td>@endforeach<td><div class="flex justify-center gap-1"><button type="button" wire:click="openDetail({{ $row->id }})" class="btn btn-info btn-xs">Detail</button>@if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))<button type="button" wire:click="doEdit({{ $row->id }})" class="btn btn-neutral btn-xs">Edit</button><button type="button" wire:click="confirmDelete({{ $row->id }})" class="btn btn-error btn-xs text-white">Hapus</button>@endif</div></td></tr>
                @empty
                    <tr><td colspan="{{ count($tukinTableFields) + 2 }}" class="text-center">Belum ada data tukin untuk SKPD ini.</td></tr>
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
                    <h3 style="margin:0;color:#172033;font-size:21px;font-weight:800;">Hapus data tukin?</h3>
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
        @php $tukinFields = ['tgl_tukin'=>'Tanggal','nip_pegawai'=>'NIP','nama_pegawai'=>'Nama','nik_pegawai'=>'NIK','npwp_pegawai'=>'NPWP','tanggal_lahir_pegawai'=>'Tanggal Lahir','tipe_jabatan'=>'Tipe Jabatan','nama_jabatan'=>'Jabatan','eselon'=>'Eselon','status_asn'=>'Status ASN','golongan'=>'Golongan','masa_kerja_golongan'=>'Masa Kerja Golongan','ptkp'=>'PTKP','kategori_tarif_efektif_pajak'=>'Kategori Tarif Efektif Pajak','alamat'=>'Alamat','kode_bank'=>'Kode Bank','nama_bank'=>'Nama Bank','nomor_rekening_bank_pegawai'=>'Nomor Rekening','tpp_beban_kerja'=>'TPP Beban Kerja','tpp_tempat_bertugas'=>'TPP Tempat Bertugas','tpp_kondisi_kerja'=>'TPP Kondisi Kerja','tpp_kelangkaan_profesi'=>'TPP Kelangkaan Profesi','tpp_prestasi_kerja'=>'TPP Prestasi Kerja','tunjangan_pph'=>'Tunjangan PPh','iuran_jaminan_kesehatan'=>'Iuran Jaminan Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Kematian','iuran_simpanan_tapera'=>'Iuran Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_jaminan_hari_tua'=>'Tunjangan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_tpp'=>'Jumlah TPP','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Jumlah Ditransfer']; @endphp
        @teleport('body')
        <div style="position:fixed;inset:0;width:100vw;height:100vh;z-index:2147483647;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(15,23,42,.65);"><form wire:submit="updateData" style="display:flex;width:min(1100px, calc(100vw - 2rem));height:min(850px, calc(100vh - 2rem));max-height:calc(100vh - 2rem);flex-direction:column;overflow:hidden;border-radius:12px;background:#fff;box-shadow:0 25px 70px rgba(0,0,0,.35);"><div class="flex shrink-0 items-center justify-between border-b border-slate-200 px-5 py-4"><h3 class="text-lg font-bold">Edit Data Tukin</h3><button type="button" wire:click="closeEdit" class="btn btn-sm btn-circle btn-ghost">✕</button></div><div class="grid min-h-0 flex-1 grid-cols-1 gap-3 overflow-y-auto px-5 py-4 pr-3 sm:grid-cols-2">@foreach ($tukinFields as $field => $label)<label class="text-sm">{{ $label }}@if (in_array($field, ['tpp_beban_kerja','tpp_tempat_bertugas','tpp_kondisi_kerja','tpp_kelangkaan_profesi','tpp_prestasi_kerja','tunjangan_pph','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_simpanan_tapera','iuran_pensiun','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_tpp','jumlah_potongan','jumlah_ditransfer']))<span class="text-xs font-semibold text-emerald-600"> (Rp)</span>@endif<input type="{{ in_array($field, ['tgl_tukin','tanggal_lahir_pegawai']) ? 'date' : (in_array($field, ['masa_kerja_golongan']) ? 'number' : 'text') }}" wire:model.defer="state.{{ $field }}" @if (in_array($field, ['tpp_beban_kerja','tpp_tempat_bertugas','tpp_kondisi_kerja','tpp_kelangkaan_profesi','tpp_prestasi_kerja','tunjangan_pph','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_jaminan_kematian','iuran_simpanan_tapera','iuran_pensiun','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_tpp','jumlah_potongan','jumlah_ditransfer'])) x-data @focus="$event.target.value = $event.target.value.replace(/\\./g, '')" @input="$event.target.value = $event.target.value.replace(/\\D/g, '').replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.')" @endif class="input input-bordered input-sm mt-1 w-full"></label>@endforeach</div><div class="flex shrink-0 justify-end gap-2 border-t border-slate-200 px-5 py-4"><button type="button" wire:click="closeEdit" class="btn btn-sm">Batal</button><button class="btn btn-success btn-sm">Simpan</button></div></form></div>
        @endteleport
    @endif

    @if ($detailId && $detailData)
        @teleport('body')
        <div class="skpd-detail-modal" style="position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:1rem;"><div wire:click="closeDetail" style="position:absolute;inset:0;background:rgba(2,6,23,.78);backdrop-filter:blur(6px);"></div><div class="skpd-detail-panel" style="position:relative;z-index:1;width:100%;max-width:1180px;max-height:92vh;overflow-y:auto;background:#0d1527;color:#e2e8f0;border:1px solid #1e293b;border-radius:1.5rem;box-shadow:0 30px 90px rgba(0,0,0,.6);"><div class="flex items-center justify-between border-b border-slate-700 px-6 py-4"><div><h3 class="text-lg font-bold text-white">Profil Pegawai & Rincian Slip Tukin</h3><p class="text-xs text-slate-400">Periode: {{ $detailData->tgl_tukin ?? '-' }}</p></div><button type="button" wire:click="closeDetail" class="btn btn-sm btn-circle btn-ghost text-white">✕</button></div><div class="space-y-5 p-6"><div class="rounded-xl border border-slate-700 bg-slate-800 p-5"><h4 class="mb-3 text-xl font-bold text-white">{{ $detailData->nama_pegawai ?? '-' }}</h4><div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-3"><div><span class="text-slate-400">NIP</span><p class="font-semibold">{{ $detailData->nip_pegawai ?? '-' }}</p></div><div><span class="text-slate-400">NIK</span><p class="font-semibold">{{ $detailData->nik_pegawai ?? '-' }}</p></div><div><span class="text-slate-400">Jabatan</span><p class="font-semibold">{{ $detailData->nama_jabatan ?? '-' }}</p></div><div><span class="text-slate-400">Golongan</span><p class="font-semibold">{{ $detailData->golongan ?? '-' }}</p></div><div><span class="text-slate-400">Status ASN</span><p class="font-semibold">{{ $detailData->status_asn ?? '-' }}</p></div></div></div><div class="grid grid-cols-1 gap-4 md:grid-cols-3"><div class="rounded-xl border border-emerald-500/30 bg-emerald-950/40 p-5"><p class="text-xs font-bold uppercase text-emerald-400">Total TPP</p><p class="mt-2 text-xl font-black text-white">Rp {{ number_format($detailData->jumlah_tpp ?? 0, 0, ',', '.') }}</p></div><div class="rounded-xl border border-rose-500/30 bg-rose-950/40 p-5"><p class="text-xs font-bold uppercase text-rose-400">Total Potongan</p><p class="mt-2 text-xl font-black text-white">Rp {{ number_format($detailData->jumlah_potongan ?? 0, 0, ',', '.') }}</p></div><div class="rounded-xl border border-blue-500/30 bg-blue-950/40 p-5"><p class="text-xs font-bold uppercase text-blue-400">Total Ditransfer</p><p class="mt-2 text-xl font-black text-emerald-400">Rp {{ number_format($detailData->jumlah_ditransfer ?? 0, 0, ',', '.') }}</p></div></div><div class="grid grid-cols-1 gap-x-0 md:grid-cols-2 md:divide-x md:divide-slate-600"><div class="rounded-xl border border-slate-700 bg-slate-800 p-5"><h4 class="mb-3 font-bold text-white">Pendapatan TPP</h4>@foreach (['tpp_beban_kerja' => 'Beban Kerja', 'tpp_tempat_bertugas' => 'Tempat Bertugas', 'tpp_kondisi_kerja' => 'Kondisi Kerja', 'tpp_kelangkaan_profesi' => 'Kelangkaan Profesi', 'tpp_prestasi_kerja' => 'Prestasi Kerja', 'tunjangan_pph' => 'Tunjangan PPh'] as $field => $label)<div class="flex min-h-14 min-w-0 items-center justify-between gap-6 border-b border-slate-700 px-5 py-3 text-sm"><span class="text-slate-400">{{ $label }}</span><strong>Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</strong></div>@endforeach</div><div class="rounded-xl border border-slate-700 bg-slate-800 p-5"><h4 class="mb-3 font-bold text-white">Potongan & Iuran</h4>@foreach (['iuran_jaminan_kesehatan' => 'Iuran Kesehatan', 'iuran_pensiun' => 'Iuran Pensiun', 'potongan_iwp' => 'Potongan IWP', 'potongan_pph_21' => 'PPh 21', 'zakat' => 'Zakat', 'bulog' => 'Bulog'] as $field => $label)<div class="flex min-h-14 min-w-0 items-center justify-between gap-6 border-b border-slate-700 px-5 py-3 text-sm"><span class="text-slate-400">{{ $label }}</span><strong>Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</strong></div>@endforeach</div></div></div></div></div>
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                        <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                            <h4 class="mb-4 border-b border-slate-700 pb-3 font-bold text-white">Identitas Lengkap</h4>
                            @foreach ([
                                'npwp_pegawai' => 'NPWP', 'tanggal_lahir_pegawai' => 'Tanggal Lahir', 'tipe_jabatan' => 'Tipe Jabatan',
                                'eselon' => 'Eselon', 'masa_kerja_golongan' => 'Masa Kerja Golongan',
                                'ptkp' => 'PTKP', 'kategori_tarif_efektif_pajak' => 'Kategori Tarif Efektif Pajak', 'alamat' => 'Alamat'
                            ] as $field => $label)
                                <div class="flex min-h-14 items-center justify-between gap-6 border-b border-slate-700 px-1 py-3 text-sm"><span class="text-slate-400">{{ $label }}</span><strong class="text-right">{{ $detailData->$field ?? '-' }}</strong></div>
                            @endforeach
                        </div>
                        <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                            <h4 class="mb-4 border-b border-slate-700 pb-3 font-bold text-white">Data Bank</h4>
                            @foreach (['kode_bank' => 'Kode Bank', 'nama_bank' => 'Nama Bank', 'nomor_rekening_bank_pegawai' => 'Nomor Rekening'] as $field => $label)
                                <div class="flex min-h-14 items-center justify-between gap-6 border-b border-slate-700 px-1 py-3 text-sm"><span class="text-slate-400">{{ $label }}</span><strong class="text-right">{{ $detailData->$field ?? '-' }}</strong></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                        <h4 class="mb-4 border-b border-slate-700 pb-3 font-bold text-white">Rincian Semua Komponen Tukin</h4>
                        <div class="grid grid-cols-1 gap-x-0 md:grid-cols-2 md:divide-x md:divide-slate-600">
                            @foreach ([
                                'tunjangan_pph' => 'Tunjangan PPh', 'iuran_jaminan_kecelakaan_kerja' => 'Iuran Kecelakaan Kerja',
                                'iuran_jaminan_kematian' => 'Iuran Kematian', 'iuran_simpanan_tapera' => 'Iuran Tapera',
                                'iuran_pensiun' => 'Iuran Pensiun', 'tunjangan_jaminan_hari_tua' => 'Tunjangan Hari Tua',
                                'potongan_iwp' => 'Potongan IWP', 'potongan_pph_21' => 'Potongan PPh 21', 'zakat' => 'Zakat', 'bulog' => 'Bulog'
                            ] as $field => $label)
                                <div class="flex min-h-14 items-center justify-between gap-6 border-b border-slate-700 px-5 py-3 text-sm"><span class="text-slate-400">{{ $label }}</span><strong class="shrink-0 whitespace-nowrap text-right">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</strong></div>
                            @endforeach
                        </div>
                    </div>    @endif
</div>



