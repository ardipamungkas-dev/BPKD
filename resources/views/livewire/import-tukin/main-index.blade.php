<div>
<style>
    @media print {
        body * {
            visibility: hidden !important;
        }

        .print-slip,
        .print-slip * {
            visibility: visible !important;
        }

        .print-slip {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            max-width: none !important;
            max-height: none !important;
            overflow: visible !important;
            border: 0 !important;
            border-radius: 0 !important;
            background: #fff !important;
            color: #0f172a !important;
            box-shadow: none !important;
        }

        .print-slip .no-print,
        .print-slip button,
        .print-slip [wire\\:click] {
            display: none !important;
        }

        .print-slip .print-section {
            break-inside: avoid;
            border-color: #cbd5e1 !important;
            background: #fff !important;
            color: #0f172a !important;
            box-shadow: none !important;
        }

        .print-slip .text-white,
        .print-slip .text-slate-100,
        .print-slip .text-slate-200,
        .print-slip .text-slate-300,
        .print-slip .text-slate-400,
        .print-slip .text-slate-500 {
            color: #334155 !important;
        }

        .print-slip .bg-slate-900,
        .print-slip .bg-slate-900\\/90,
        .print-slip .bg-slate-950\\/50,
        .print-slip .bg-slate-950\\/60 {
            background: #fff !important;
        }

        .print-slip .border-slate-800,
        .print-slip .border-slate-800\\/90 {
            border-color: #cbd5e1 !important;
        }

        .print-slip .print-header {
            position: static !important;
            border-bottom: 2px solid #0f172a !important;
            background: #fff !important;
        }

        .print-slip .print-chart {
            display: none !important;
        }
    }

    @page {
        size: A4 portrait;
        margin: 12mm;
    }
</style>

<div class="flex flex-col gap-3">
    <x-main.page-header title="Data Import Data Tukin">
        <button type="button" class="btn btn-neutral btn-sm" wire:click="showForm(true)" onclick="document.getElementById('import-tukin-modal').showModal()"
            @if ($form) disabled @endif>Tambah Data</button>
    </x-main.page-header>

    <dialog id="import-tukin-modal" class="modal" wire:ignore.self>
    <div class="modal-box max-w-3xl border border-slate-300 bg-base-100 p-0">
        <div class="card-body p-0">
            <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm flex items-center justify-between">
                <div class="flex-auto">
                    Formulir Import Data Tukin
                </div>

                <div class="flex gap-2">
                    {{-- Tombol Download Template --}}
                    <button type="button" class="btn btn-outline btn-success btn-xs" wire:click="downloadTemplate">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh Template
                    </button>
                    
                    <button type="button" class="btn bg-red-500 text-white btn-xs" wire:click="showForm(false)" onclick="document.getElementById('import-tukin-modal').close()">
                        Tutup Formulir
                    </button>
                </div>
            </div>
            
            <form wire:submit.prevent="doImport" class="space-y-4" enctype="multipart/form-data">
                <div class="w-full grid grid-cols-6 px-6 pb-2 gap-3">
                    <div class="col-span-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="block text-sm font-medium">Periode import<input type="month" wire:model.live="periode" min="1970-01" max="2100-12" class="input input-bordered w-full"></label>
                    </div>
                    <div class="col-span-6 md:col-span-6">
                         <label for="file"
                            class="block text-sm font-medium mb-2 {{ $errors->has('file') ? 'text-red-500' : '' }}">
                            File Import Data Tukin (Excel / CSV) :
                            <span class="text-red-500 text-xs">*</span>
                        </label>
                        <input
                            type="file"
                            id="file"
                            wire:model="file"
                            class="file-input file-input-bordered w-full @error('file') border-red-500 @enderror"
                        >
                        @error('file') <span class="text-red-500 text-xs mt-1 block italic font-semibold">{{ $message }}</span> @enderror
                    </div>

                    {{-- Loading State --}}
                    <div wire:loading wire:target="file" class="text-sm text-info col-span-6 italic">
                        <span class="loading loading-spinner loading-xs"></span> Mengunggah file...
                    </div>

                    <div class="col-span-6">
                        <hr class="border-t-1 border-t-slate-300">
                    </div>

                    <div class="col-span-6 md:col-span-6">
                        <div class="card-actions">
                            <button
                                type="submit"
                                class="btn btn-success"
                                wire:loading.attr="disabled"
                                wire:target="doImport"
                            >
                                <span wire:loading wire:target="doImport" class="loading loading-spinner loading-xs"></span>
                                Import File Excel / CSV
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </dialog>

    {{-- Filter Search & Tahun --}}
    <div class="w-full grid grid-cols-12 gap-3">
        {{-- Input Search --}}
        <div class="relative w-full col-span-12 md:col-span-8 lg:col-span-4">
            <label class="sr-only" for="filter-search-tukin">Cari Data :</label>
            <input type="text" name="filter-search-tukin" id="filter-search-tukin"
                wire:model.live.debounce.500ms="search"
                class="py-2 px-3 ps-9 block w-full border border-gray-300 text-sm rounded outline-none focus:ring-1 focus:ring-blue-500"
                placeholder="Cari NIP, Nama, atau Jabatan...">
            <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                <svg class="size-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
            </div>
        </div>

        {{-- Dropdown Filter Tahun --}}
        <div class="col-span-12 md:col-span-4 lg:col-span-2">
            <select wire:model.live="filter_tahun" 
                class="py-2 px-3 block w-full border border-gray-300 text-sm rounded outline-none focus:ring-1 focus:ring-blue-500 bg-white">
                <option value="">Semua Tahun</option>
                @php
                    $tahunSekarang = date('Y');
                @endphp
                @for ($i = $tahunSekarang + 2; $i >= $tahunSekarang - 5; $i--)
                    <option value="{{ $i }}">Tahun {{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>

    @if ($editId)
        @teleport('body')
        <div style="position:fixed; inset:0; z-index:99999; display:flex; align-items:center; justify-content:center; padding:1rem;">
            <div wire:click="showForm(false)" style="position:absolute; inset:0; background:rgba(15,23,42,.65);"></div>
            <div style="position:relative; z-index:1; width:100%; max-width:80rem; max-height:92vh; overflow-y:auto; overscroll-behavior:contain; background:#f8fafc; border-radius:1rem; box-shadow:0 25px 60px rgba(0,0,0,.35);">
                <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Edit Data TPP</h3>
                        <p class="mt-1 text-xs text-slate-500">Perbarui data sesuai kolom template TPP</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-circle btn-ghost text-slate-500" wire:click="showForm(false)">&times;</button>
                </div>
                <form wire:submit.prevent="updateData" class="space-y-6 p-6">
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h4 class="mb-4 border-b border-slate-100 pb-2 text-sm font-bold uppercase tracking-wide text-slate-600">Identitas Pegawai</h4>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        @foreach ([
                            'tgl_tukin' => 'Tanggal TPP', 'nip_pegawai' => 'NIP Pegawai', 'nama_pegawai' => 'Nama Pegawai',
                            'nik_pegawai' => 'NIK Pegawai', 'npwp_pegawai' => 'NPWP Pegawai', 'tanggal_lahir_pegawai' => 'Tanggal Lahir Pegawai',
                            'tipe_jabatan' => 'Tipe Jabatan', 'nama_jabatan' => 'Nama Jabatan', 'eselon' => 'Eselon',
                            'status_asn' => 'Status ASN', 'golongan' => 'Golongan', 'masa_kerja_golongan' => 'Masa Kerja Golongan',
                            'alamat' => 'Alamat'
                        ] as $field => $label)
                            <label class="form-control"><span class="label-text mb-1 text-xs font-medium text-slate-600">{{ $label }}</span><input type="text" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full bg-white"></label>
                        @endforeach
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h4 class="mb-4 border-b border-slate-100 pb-2 text-sm font-bold uppercase tracking-wide text-slate-600">Data Bank</h4>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        @foreach (['kode_bank' => 'Kode Bank', 'nama_bank' => 'Nama Bank', 'nomor_rekening_bank_pegawai' => 'Nomor Rekening Bank Pegawai'] as $field => $label)
                            <label class="form-control"><span class="label-text mb-1 text-xs font-medium text-slate-600">{{ $label }}</span><input type="text" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full bg-white"></label>
                        @endforeach
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h4 class="mb-4 border-b border-slate-100 pb-2 text-sm font-bold uppercase tracking-wide text-slate-600">Rincian TPP dan Potongan</h4>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        @foreach ([
                            'tpp_beban_kerja' => 'TPP Beban Kerja', 'tpp_tempat_bertugas' => 'TPP Tempat Bertugas', 'tpp_kondisi_kerja' => 'TPP Kondisi Kerja',
                            'tpp_kelangkaan_profesi' => 'TPP Kelangkaan Profesi', 'tpp_prestasi_kerja' => 'TPP Prestasi Kerja', 'tunjangan_pph' => 'Tunjangan PPh',
                            'iuran_jaminan_kesehatan' => 'Iuran Jaminan Kesehatan', 'iuran_jaminan_kecelakaan_kerja' => 'Iuran Jaminan Kecelakaan Kerja',
                            'iuran_jaminan_kematian' => 'Iuran Jaminan Kematian', 'iuran_simpanan_tapera' => 'Iuran Simpanan Tapera',
                            'iuran_pensiun' => 'Iuran Pensiun', 'tunjangan_jaminan_hari_tua' => 'Tunjangan Jaminan Hari Tua',
                            'potongan_iwp' => 'Potongan IWP', 'potongan_pph_21' => 'Potongan PPh 21', 'zakat' => 'Zakat', 'bulog' => 'Bulog'
                        ] as $field => $label)
                            <label class="form-control"><span class="label-text mb-1 text-xs font-medium text-slate-600">{{ $label }} (Rp)</span><div class="join w-full"><span class="join-item flex items-center border border-r-0 border-slate-300 bg-slate-100 px-2 text-xs font-semibold text-slate-500">Rp</span><input type="text" inputmode="numeric" wire:model.defer="state.{{ $field }}" x-data x-on:blur="$el.value = $el.value.replace(/\\D/g, '').replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.')" placeholder="900.000" class="input input-bordered input-sm join-item w-full bg-white text-right"></div></label>
                        @endforeach
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h4 class="mb-4 border-b border-slate-100 pb-2 text-sm font-bold uppercase tracking-wide text-slate-600">Total</h4>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        @foreach (['jumlah_tpp' => 'Jumlah TPP', 'jumlah_potongan' => 'Jumlah Potongan', 'jumlah_ditransfer' => 'Jumlah Ditransfer'] as $field => $label)
                            <label class="form-control"><span class="label-text mb-1 text-xs font-medium text-slate-600">{{ $label }} (Rp)</span><div class="join w-full"><span class="join-item flex items-center border border-r-0 border-slate-300 bg-slate-100 px-2 text-xs font-semibold text-slate-500">Rp</span><input type="text" inputmode="numeric" wire:model.defer="state.{{ $field }}" x-data x-on:blur="$el.value = $el.value.replace(/\\D/g, '').replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.')" placeholder="900.000" class="input input-bordered input-sm join-item w-full bg-white text-right"></div></label>
                        @endforeach
                        </div>
                    </div>
                    <div class="sticky bottom-0 -mx-6 flex justify-end gap-2 border-t border-slate-200 bg-white/95 px-6 py-4 backdrop-blur">
                        <button type="button" class="btn btn-outline" wire:click="showForm(false)">Batal</button>
                        <button type="submit" class="btn btn-success" wire:loading.attr="disabled">
                            <span wire:loading wire:target="updateData" class="loading loading-spinner loading-xs"></span>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endteleport
    @endif

    @if ($detailId && $detailData)
        @teleport('body')
        <div style="position:fixed; inset:0; z-index:99999; display:flex; align-items:center; justify-content:center; padding:1rem;">
            <div wire:click="closeDetail" style="position:absolute; inset:0; background:rgba(15,23,42,.65);"></div>
            <div class="print-slip" style="position:relative; z-index:1; width:100%; max-width:1280px; max-height:94vh; overflow-y:auto; overscroll-behavior:contain; background:#0f1115; color:#e2e8f0; border:1px solid #272b33; border-radius:1.25rem; box-shadow:0 30px 90px rgba(0,0,0,.6);">
                <div class="print-header sticky top-0 z-20 flex items-center justify-between border-b border-slate-800 bg-[#0f1115]/95 px-6 py-4 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <div class="hidden text-xs font-bold uppercase tracking-[.2em] text-slate-500 md:block">DATA PEGAWAI &amp; SLIP TPP</div>
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-blue-500/30 bg-blue-600/20 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold uppercase tracking-wide text-white">DATA PEGAWAI & SLIP TPP</h3>
                            <p class="mt-1 text-xs text-slate-400">Periode: {{ $detailData->tgl_tukin ? strtoupper(date('F Y', strtotime($detailData->tgl_tukin))) : strtoupper(date('F Y')) }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-circle btn-ghost text-slate-400 hover:bg-slate-800 hover:text-white" wire:click="closeDetail">&times;</button>
                </div>
                <div class="mx-6 mt-5 overflow-hidden rounded-2xl border border-slate-700/80 bg-[#16191e] p-5 shadow-xl shadow-black/20">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="avatar placeholder">
                                <div class="w-16 rounded-full border-2 border-amber-500 bg-amber-500/10 text-xl font-black text-amber-400 shadow-lg shadow-amber-900/20"><span>{{ strtoupper(substr($detailData->nama_pegawai ?? 'P', 0, 1)) }}</span></div>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2"><h3 class="text-xl font-bold text-white">{{ $detailData->nama_pegawai ?? '-' }}</h3><span class="badge badge-warning badge-sm">{{ $detailData->tipe_jabatan ?? 'TPP' }}</span><span class="badge badge-success badge-sm">{{ $detailData->status_asn == '1' ? 'Active ASN' : ($detailData->status_asn ?? 'ASN') }}</span></div>
                                <div class="mt-1 flex flex-wrap gap-x-4 text-xs text-slate-400"><span><strong class="text-slate-300">NIP:</strong> {{ $detailData->nip_pegawai ?? '-' }}</span><span><strong class="text-slate-300">NIK:</strong> {{ $detailData->nik_pegawai ?? '-' }}</span><span><strong class="text-slate-300">NPWP:</strong> {{ $detailData->npwp_pegawai ?? '-' }}</span></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                            @foreach ([['Jabatan', $detailData->nama_jabatan ?? '-'], ['Gol / MKG', ($detailData->golongan ?? '-') . ' (' . ($detailData->masa_kerja_golongan ?? 0) . ' Th)'], ['Eselon / Status', ($detailData->eselon ?? '-') . ' / ' . ($detailData->status_asn ?? '-')], ['Rekening Bank', ($detailData->nama_bank ?? 'Bank') . ': ' . ($detailData->nomor_rekening_bank_pegawai ?? '-')]] as $profile)
                                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-2.5"><div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ $profile[0] }}</div><div class="mt-0.5 max-w-[150px] truncate text-xs font-bold text-slate-200" title="{{ $profile[1] }}">{{ $profile[1] }}</div></div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @php
                    $totalTpp = (float) ($detailData->jumlah_tpp ?? 0);
                    $totalPotongan = (float) ($detailData->jumlah_potongan ?? 0);
                    $totalTransfer = (float) ($detailData->jumlah_ditransfer ?? 0);
                    $potonganPct = $totalTpp > 0 ? round(($totalPotongan / $totalTpp) * 100, 1) : 0;
                    $transferPct = $totalTpp > 0 ? round(($totalTransfer / $totalTpp) * 100, 1) : 0;
                    $currencyFields = [
                        'tpp_beban_kerja', 'tpp_tempat_bertugas', 'tpp_kondisi_kerja',
                        'tpp_kelangkaan_profesi', 'tpp_prestasi_kerja', 'tunjangan_pph',
                        'iuran_jaminan_kesehatan', 'iuran_jaminan_kecelakaan_kerja',
                        'iuran_jaminan_kematian', 'iuran_simpanan_tapera', 'iuran_pensiun',
                        'tunjangan_jaminan_hari_tua', 'potongan_iwp', 'potongan_pph_21',
                        'zakat', 'bulog', 'jumlah_tpp', 'jumlah_potongan', 'jumlah_ditransfer'
                    ];
                @endphp
                <div class="grid grid-cols-1 gap-3 px-6 pt-5 md:grid-cols-3">
                    <div class="stats overflow-hidden border border-emerald-500/20 bg-[#16191e] shadow-lg">
                        <div class="stat p-4">
                            <div class="stat-figure text-emerald-400"><div class="rounded-xl bg-emerald-900/50 p-2">$</div></div>
                            <div class="stat-title text-[10px] uppercase tracking-wider text-slate-400">Total TPP</div>
                            <div class="stat-value text-xl text-emerald-400">Rp {{ number_format($totalTpp, 0, ',', '.') }}</div>
                            <div class="stat-desc text-slate-500">Periode berjalan</div>
                        </div>
                    </div>
                    <div class="stats overflow-hidden border border-rose-500/20 bg-[#16191e] shadow-lg">
                        <div class="stat p-4">
                            <div class="stat-figure text-rose-400"><div class="rounded-xl bg-rose-900/50 p-2">−</div></div>
                            <div class="stat-title text-[10px] uppercase tracking-wider text-slate-400">Total Potongan</div>
                            <div class="stat-value text-xl text-rose-400">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</div>
                            <div class="stat-desc text-slate-500">Iuran dan potongan</div>
                        </div>
                    </div>
                    <div class="stats overflow-hidden border border-sky-500/20 bg-[#16191e] shadow-lg">
                        <div class="stat p-4">
                            <div class="stat-figure text-sky-400"><div class="rounded-xl bg-sky-900/50 p-2">✓</div></div>
                            <div class="stat-title text-[10px] uppercase tracking-wider text-slate-400">Netto Ditransfer</div>
                            <div class="stat-value text-xl text-sky-400">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
                            <div class="stat-desc text-slate-500">Setelah potongan</div>
                        </div>
                    </div>
                </div>

                @php
                    $incomeChart = [
                        ['label' => 'Beban Kerja', 'value' => (float) ($detailData->tpp_beban_kerja ?? 0), 'color' => '#22c55e'],
                        ['label' => 'Tempat Bertugas', 'value' => (float) ($detailData->tpp_tempat_bertugas ?? 0), 'color' => '#06b6d4'],
                        ['label' => 'Kondisi Kerja', 'value' => (float) ($detailData->tpp_kondisi_kerja ?? 0), 'color' => '#3b82f6'],
                        ['label' => 'Kelangkaan Profesi', 'value' => (float) ($detailData->tpp_kelangkaan_profesi ?? 0), 'color' => '#8b5cf6'],
                        ['label' => 'Prestasi Kerja', 'value' => (float) ($detailData->tpp_prestasi_kerja ?? 0), 'color' => '#f59e0b'],
                        ['label' => 'Tunjangan PPh', 'value' => (float) ($detailData->tunjangan_pph ?? 0), 'color' => '#ec4899'],
                    ];
                    $deductionChart = [
                        ['label' => 'BPJS Kesehatan', 'value' => (float) ($detailData->iuran_jaminan_kesehatan ?? 0), 'color' => '#f43f5e'],
                        ['label' => 'JKK', 'value' => (float) ($detailData->iuran_jaminan_kecelakaan_kerja ?? 0), 'color' => '#fb7185'],
                        ['label' => 'JKM', 'value' => (float) ($detailData->iuran_jaminan_kematian ?? 0), 'color' => '#f97316'],
                        ['label' => 'Tapera', 'value' => (float) ($detailData->iuran_simpanan_tapera ?? 0), 'color' => '#eab308'],
                        ['label' => 'Pensiun', 'value' => (float) ($detailData->iuran_pensiun ?? 0), 'color' => '#a855f7'],
                        ['label' => 'PPh 21', 'value' => (float) ($detailData->potongan_pph_21 ?? 0), 'color' => '#ef4444'],
                    ];
                @endphp
                <div class="print-chart mx-6 mt-4 overflow-hidden rounded-xl border border-cyan-500/30 bg-slate-900 p-3 shadow-lg shadow-cyan-950/30">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 border-b border-cyan-500/20 pb-2">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-cyan-500/20 text-cyan-300 ring-1 ring-cyan-400/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 16l3-4 3 2 5-7" /></svg>
                            </div>
                            <div><h4 class="text-xs font-black uppercase tracking-wider text-cyan-300">Grafik Komposisi TPP</h4><p class="text-[10px] text-slate-300">Distribusi penghasilan dan potongan</p></div>
                        </div>
                        <span class="rounded-full border border-cyan-400/30 bg-cyan-400/15 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-cyan-200">Bulanan</span>
                    </div>
                    <div class="mb-3">
                        <div class="mb-2 flex items-center justify-between text-xs text-slate-300"><span>TPP Bersih vs Potongan</span><span class="font-mono text-slate-400">{{ $transferPct }}% / {{ $potonganPct }}%</span></div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-700" role="progressbar" aria-valuenow="{{ $transferPct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full rounded-full" style="width:{{ min(max($transferPct, 0), 100) }}%; background:linear-gradient(90deg,#22c55e 0%,#06b6d4 50%,#3b82f6 100%);"></div>
                        </div>
                        <div class="mt-1 flex justify-between text-[9px] text-slate-300"><span style="color:#4ade80">Netto {{ $transferPct }}%</span><span style="color:#fb7185">Potongan {{ $potonganPct }}%</span></div>
                    </div>
                    <div class="mb-3 grid grid-cols-1 gap-2 md:grid-cols-3">
                        <div class="card border border-success/30 bg-slate-800/80 shadow-sm">
                            <div class="card-body items-center p-2 text-center">
                                <div class="radial-progress" style="--value:{{ min(max($transferPct, 0), 100) }}; --size:4.5rem; --thickness:0.45rem; --radial-progress-color:#22c55e; color:#4ade80;" role="progressbar" aria-valuenow="{{ $transferPct }}">{{ $transferPct }}%</div>
                                <div class="mt-2 text-xs font-bold uppercase" style="color:#4ade80">TPP Netto</div>
                                <div class="font-mono text-xs text-base-content/70">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="card border border-error/30 bg-base-300 shadow-sm">
                            <div class="card-body items-center p-2 text-center">
                                <div class="radial-progress" style="--value:{{ min(max($potonganPct, 0), 100) }}; --size:4.5rem; --thickness:0.45rem; --radial-progress-color:#f43f5e; color:#fb7185;" role="progressbar" aria-valuenow="{{ $potonganPct }}">{{ $potonganPct }}%</div>
                                <div class="mt-2 text-xs font-bold uppercase" style="color:#fb7185">Potongan</div>
                                <div class="font-mono text-xs text-base-content/70">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="card border border-info/30 bg-base-300 shadow-sm">
                            <div class="card-body items-center p-2 text-center">
                                <div class="radial-progress" style="--value:100; --size:4.5rem; --thickness:0.45rem; --radial-progress-color:#06b6d4; color:#67e8f9;" role="progressbar" aria-valuenow="100">100%</div>
                                <div class="mt-2 text-xs font-bold uppercase" style="color:#67e8f9">Total TPP</div>
                                <div class="font-mono text-xs text-base-content/70">Rp {{ number_format($totalTpp, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                        @foreach ([['title' => 'Komponen Penghasilan', 'items' => $incomeChart, 'total' => $totalTpp, 'accent' => 'text-emerald-400'], ['title' => 'Komponen Potongan', 'items' => $deductionChart, 'total' => $totalPotongan, 'accent' => 'text-rose-400']] as $chart)
                            <div class="rounded-xl border border-indigo-400/30 bg-slate-800/80 p-3 shadow-md shadow-indigo-950/30">
                                <div class="mb-2 flex items-center justify-between"><h5 class="text-[10px] font-bold uppercase tracking-wider {{ $chart['accent'] }}">{{ $chart['title'] }}</h5><span class="text-[9px] text-slate-300">Nominal (Rp)</span></div>
                                <div class="space-y-2">
                                    @foreach ($chart['items'] as $bar)
                                        @php $barPercent = $chart['total'] > 0 ? round(($bar['value'] / $chart['total']) * 100, 1) : 0; @endphp
                                        <div>
                                            <div class="mb-0.5 flex justify-between gap-2 text-[10px]"><span class="truncate text-slate-300">{{ $bar['label'] }}</span><span class="shrink-0 font-mono text-[10px] text-slate-300">Rp {{ number_format($bar['value'], 0, ',', '.') }}</span></div>
                                            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-700" role="progressbar" aria-valuenow="{{ $barPercent }}" aria-valuemin="0" aria-valuemax="100">
                                                <div class="h-full rounded-full" style="width:{{ min(max($barPercent, 0), 100) }}%; background:{{ $bar['color'] }}; box-shadow:0 0 10px {{ $bar['color'] }};"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6 p-6">
                    <div class="print-section rounded-2xl border border-slate-800 bg-slate-900/90 p-5 shadow-inner">
                        <div class="mb-4 flex items-center justify-between border-b border-slate-800 pb-3">
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-wider text-white">Rincian Komponen TPP</h4>
                                <p class="text-xs text-slate-400">Detail rincian hak penerimaan dan potongan bulanan</p>
                            </div>
                            <button type="button" class="no-print btn btn-xs btn-outline border-slate-700 text-slate-300 hover:bg-slate-800" onclick="window.print()">Cetak Slip</button>
                        </div>
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                            <div class="rounded-xl border border-slate-800/90 bg-slate-950/50 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs uppercase tracking-wider"><span class="h-2 w-2 rounded-full bg-emerald-400"></span>A. Penghasilan & Tunjangan</div>
                                    <span class="text-[11px] text-slate-500">Nominal (Rp)</span>
                                </div>
                                <div class="divide-y divide-slate-800/60 text-xs">
                                    @foreach (['tpp_beban_kerja'=>'TPP Beban Kerja','tpp_tempat_bertugas'=>'TPP Tempat Bertugas','tpp_kondisi_kerja'=>'TPP Kondisi Kerja','tpp_kelangkaan_profesi'=>'TPP Kelangkaan Profesi','tpp_prestasi_kerja'=>'TPP Prestasi Kerja','tunjangan_pph'=>'Tunjangan PPh'] as $field => $label)
                                        <div class="flex items-center justify-between rounded px-1 py-2 hover:bg-slate-900/40"><span class="text-slate-300">{{ $label }}</span><span class="font-mono font-semibold text-slate-100">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</span></div>
                                    @endforeach
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t-2 border-slate-700/80 px-1 pt-2.5"><span class="font-bold text-xs uppercase text-white">Jumlah TPP</span><span class="font-mono text-sm font-black text-emerald-400">Rp {{ number_format($totalTpp, 0, ',', '.') }}</span></div>
                            </div>
                            <div class="rounded-xl border border-slate-800/90 bg-slate-950/50 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-rose-400 font-bold text-xs uppercase tracking-wider"><span class="h-2 w-2 rounded-full bg-rose-400"></span>B. Potongan & Iuran Wajib</div>
                                    <span class="text-[11px] text-slate-500">Nominal (Rp)</span>
                                </div>
                                <div class="divide-y divide-slate-800/60 text-xs">
                                    @foreach (['iuran_jaminan_kesehatan'=>'Iuran Jaminan Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran JKK','iuran_jaminan_kematian'=>'Iuran JKM','iuran_simpanan_tapera'=>'Simpanan Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_jaminan_hari_tua'=>'Jaminan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_tpp'=>'Jumlah TPP','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Jumlah Ditransfer'] as $field => $label)
                                        <div class="flex items-center justify-between rounded px-1 py-2 hover:bg-slate-900/40"><span class="text-slate-300">{{ $label }}</span><span class="font-mono font-semibold text-slate-100">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</span></div>
                                    @endforeach
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t-2 border-slate-700/80 px-1 pt-2.5"><span class="font-bold text-xs uppercase text-white">Jumlah Total Potongan</span><span class="font-mono text-sm font-black text-rose-400">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/90 p-5 shadow-inner">
                        <h4 class="mb-3 border-b border-slate-800 pb-3 text-sm font-bold uppercase tracking-wider text-white">Identitas dan Bank</h4>
                        <div class="divide-y divide-slate-800/60">
                            @foreach (['nip_pegawai'=>'NIP Pegawai','nama_pegawai'=>'Nama Pegawai','nik_pegawai'=>'NIK Pegawai','npwp_pegawai'=>'NPWP Pegawai','tanggal_lahir_pegawai'=>'Tanggal Lahir Pegawai','tipe_jabatan'=>'Tipe Jabatan','nama_jabatan'=>'Nama Jabatan','eselon'=>'Eselon','status_asn'=>'Status ASN','golongan'=>'Golongan','masa_kerja_golongan'=>'Masa Kerja Golongan','alamat'=>'Alamat','kode_bank'=>'Kode Bank','nama_bank'=>'Nama Bank','nomor_rekening_bank_pegawai'=>'Nomor Rekening Bank Pegawai','tpp_beban_kerja'=>'TPP Beban Kerja','tpp_tempat_bertugas'=>'TPP Tempat Bertugas','tpp_kondisi_kerja'=>'TPP Kondisi Kerja','tpp_kelangkaan_profesi'=>'TPP Kelangkaan Profesi','tpp_prestasi_kerja'=>'TPP Prestasi Kerja','tunjangan_pph'=>'Tunjangan PPh','iuran_jaminan_kesehatan'=>'Iuran Jaminan Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Jaminan Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Jaminan Kematian','iuran_simpanan_tapera'=>'Iuran Simpanan Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_jaminan_hari_tua'=>'Tunjangan Jaminan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_tpp'=>'Jumlah TPP','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Jumlah Ditransfer'] as $field => $label)
                                <div class="grid grid-cols-2 gap-4 py-2 text-sm">
                                    <span class="text-slate-400">{{ $label }}</span>
                                    <span class="break-words text-right font-medium text-slate-100">@if (in_array($field, $currencyFields)) Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }} @else {{ $detailData->$field ?? '-' }} @endif</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/90 p-5 shadow-inner">
                        <h4 class="mb-3 border-b border-slate-800 pb-3 text-sm font-bold uppercase tracking-wider text-white">Rincian TPP, Iuran, dan Potongan</h4>
                        <div class="divide-y divide-slate-800/60">
                            @foreach (['tpp_beban_kerja'=>'TPP Beban Kerja','tpp_tempat_bertugas'=>'TPP Tempat Bertugas','tpp_kondisi_kerja'=>'TPP Kondisi Kerja','tpp_kelangkaan_profesi'=>'TPP Kelangkaan Profesi','tpp_prestasi_kerja'=>'TPP Prestasi Kerja','tunjangan_pph'=>'Tunjangan PPh','iuran_jaminan_kesehatan'=>'Iuran Jaminan Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Jaminan Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Jaminan Kematian','iuran_simpanan_tapera'=>'Iuran Simpanan Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_jaminan_hari_tua'=>'Tunjangan Jaminan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_tpp'=>'Jumlah TPP','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Jumlah Ditransfer'] as $field => $label)
                                <div class="grid grid-cols-2 gap-4 py-2 text-sm">
                                    <span class="text-slate-400">{{ $label }}</span>
                                    <span class="text-right font-mono font-semibold text-slate-100">Rp {{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mx-6 mb-6 rounded-xl border border-blue-500/30 bg-gradient-to-r from-blue-950/40 via-indigo-950/30 to-blue-950/40 p-4">
                    <div class="flex flex-col items-center justify-between gap-2 sm:flex-row">
                        <div><div class="text-xs font-bold uppercase tracking-wide text-blue-300">Jumlah Bersih yang Ditransfer</div><div class="text-xs text-slate-400">Total TPP dikurangi seluruh potongan dan iuran</div></div>
                        <div class="font-mono text-2xl font-black text-emerald-400">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="no-print flex justify-end border-t border-slate-800 bg-slate-950/40 px-6 py-4">
                    <button type="button" class="btn btn-sm btn-outline" wire:click="closeDetail">Tutup</button>
                </div>
            </div>
        </div>
        @endteleport
    @endif

    <div class="overflow-x-auto border rounded-lg border-slate-300">
        <table class="table table-sm table-pin-rows table-pin-cols whitespace-nowrap">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No.</th>
                    @foreach (['tgl_tukin'=>'Tanggal TPP','nip_pegawai'=>'NIP Pegawai','nama_pegawai'=>'Nama Pegawai','nik_pegawai'=>'NIK Pegawai','npwp_pegawai'=>'NPWP Pegawai','tanggal_lahir_pegawai'=>'Tanggal Lahir','tipe_jabatan'=>'Tipe Jabatan','nama_jabatan'=>'Nama Jabatan','eselon'=>'Eselon','status_asn'=>'Status ASN','golongan'=>'Golongan','masa_kerja_golongan'=>'Masa Kerja Golongan','alamat'=>'Alamat','kode_bank'=>'Kode Bank','nama_bank'=>'Nama Bank','nomor_rekening_bank_pegawai'=>'Nomor Rekening Bank Pegawai','tpp_beban_kerja'=>'TPP Beban Kerja','tpp_tempat_bertugas'=>'TPP Tempat Bertugas','tpp_kondisi_kerja'=>'TPP Kondisi Kerja','tpp_kelangkaan_profesi'=>'TPP Kelangkaan Profesi','tpp_prestasi_kerja'=>'TPP Prestasi Kerja','tunjangan_pph'=>'Tunjangan PPh','iuran_jaminan_kesehatan'=>'Iuran Jaminan Kesehatan','iuran_jaminan_kecelakaan_kerja'=>'Iuran Jaminan Kecelakaan Kerja','iuran_jaminan_kematian'=>'Iuran Jaminan Kematian','iuran_simpanan_tapera'=>'Iuran Simpanan Tapera','iuran_pensiun'=>'Iuran Pensiun','tunjangan_jaminan_hari_tua'=>'Tunjangan Jaminan Hari Tua','potongan_iwp'=>'Potongan IWP','potongan_pph_21'=>'Potongan PPh 21','zakat'=>'Zakat','bulog'=>'Bulog','jumlah_tpp'=>'Jumlah TPP','jumlah_potongan'=>'Jumlah Potongan','jumlah_ditransfer'=>'Jumlah Ditransfer'] as $field => $label)
                        <td><x-table.th label="{{ $label }}" field="{{ $field }}" :orderBy="$order_by" :orderType="$order_type" /></td>
                    @endforeach
                    <td><x-table.th label="Pembuat" field="nama_creator" :orderBy="$order_by" :orderType="$order_type" /></td>
                    <th class="text-center" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr wire:key="row-{{ $item->uuid }}">
                        <th class="text-center bg-slate-200">{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}.</th>
                        @foreach (['tgl_tukin','nip_pegawai','nama_pegawai','nik_pegawai','npwp_pegawai','tanggal_lahir_pegawai','tipe_jabatan','nama_jabatan','eselon','status_asn','golongan','masa_kerja_golongan','alamat','kode_bank','nama_bank','nomor_rekening_bank_pegawai'] as $field)
                            <td>{{ $item->$field ?? '-' }}</td>
                        @endforeach
                        @foreach (['tpp_beban_kerja','tpp_tempat_bertugas','tpp_kondisi_kerja','tpp_kelangkaan_profesi','tpp_prestasi_kerja','tunjangan_pph','iuran_jaminan_kesehatan','iuran_jaminan_kecelakaan_kerja','iuran_jaminan_kematian','iuran_simpanan_tapera','iuran_pensiun','tunjangan_jaminan_hari_tua','potongan_iwp','potongan_pph_21','zakat','bulog','jumlah_tpp','jumlah_potongan','jumlah_ditransfer'] as $field)
                            <td>Rp {{ number_format($item->$field ?? 0, 0, ',', '.') }}</td>
                        @endforeach
                        <td>{{ $item->nama_creator }}</td>
                        <th class="text-center">
                            <div class="flex justify-center gap-1">
                                <button type="button" class="btn btn-xs btn-neutral" wire:click="openDetail('{{ $item->id }}')">Detail</button>
                                <button type="button" class="btn btn-xs btn-neutral" wire:click="doEdit('{{ $item->id }}')">Edit</button>
                                <button type="button" class="btn btn-xs btn-error text-white" wire:click="confirmDelete('{{ $item->id }}', '{{ addslashes($item->nama_pegawai) }}')">Hapus</button>
                            </div>
                        </th>
                    </tr>
                @empty
                    <tr>
                        <td colspan="40" class="text-center p-5 italic text-slate-500">Belum Ada Data Tukin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="w-full">
        {{ $data->onEachSide(1)->links() }}
    </div>
</div>
</div>