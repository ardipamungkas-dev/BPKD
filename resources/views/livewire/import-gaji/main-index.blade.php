<div class="flex flex-col gap-3">
    <x-main.page-header title="Data Import Data Gaji">
        <button type="button" class="btn btn-neutral btn-sm" wire:click="showForm(true)" onclick="document.getElementById('import-gaji-modal').showModal()"
            @if ($form) disabled @endif>Tambah Data</button>
    </x-main.page-header>

    <dialog id="import-gaji-modal" class="modal" wire:ignore.self>
    <div class="modal-box max-w-3xl border border-slate-300 bg-base-100 p-0">
        <div class="card-body p-0">
            <div class="card-title px-5 py-3 border-b border-b-slate-300 text-sm flex items-center justify-between">
                <div class="flex-auto">
                    Formulir Import Data Gaji
                </div>
                
                <div class="flex gap-2">
                    <button type="button" class="btn btn-outline btn-success btn-xs" wire:click="downloadTemplate">
                        <span class="text-xs">Excel</span>
                        Unduh Template
                    </button>
                    <button type="button" class="btn bg-red-500 text-white btn-xs" wire:click="showForm(false)" onclick="document.getElementById('import-gaji-modal').close()">
                        Tutup Formulir
                    </button>
                </div>
            </div>
            
            <form wire:submit.prevent="doImport" class="space-y-4" enctype="multipart/form-data">
                <div class="w-full grid grid-cols-6 px-6 pb-2 gap-3">
                    <div class="col-span-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="block text-sm font-medium">Periode import<input type="month" wire:model.live="periode" min="1970-01" max="2100-12" class="input input-bordered w-full"></label>
                    </div>
                    <div class="col-span-6">
                        <label for="file" class="block text-sm font-medium mb-2">File Import Data Gaji (Excel / CSV) : <span class="text-red-500">*</span></label>
                        <input type="file" id="file" wire:model="file" class="file-input file-input-bordered w-full">
                        @error('file') <p class="text-red-500 text-xs mt-1 italic">{{ $message }}</p> @enderror
                    </div>
                    
                    <div wire:loading wire:target="file" class="col-span-6 text-sm text-info italic">
                        <span class="loading loading-spinner loading-xs"></span> Mengunggah file...
                    </div>

                    <div class="col-span-6"><hr class="border-t-1 border-t-slate-300"></div>
                    
                    <div class="col-span-6">
                        <button type="submit" class="btn btn-success" wire:loading.attr="disabled" wire:target="doImport, file">
                            <span wire:loading wire:target="doImport" class="loading loading-spinner loading-xs"></span>
                            Import File Excel / CSV
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </dialog>

    @if ($deleteId)
        <div style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;">
            <div style="position:absolute;inset:0;background:rgba(15,23,42,0.58);backdrop-filter:blur(3px);" wire:click="cancelDelete"></div>
            <div style="position:relative;z-index:1;width:100%;max-width:28rem;background:#fff;border-radius:1rem;padding:1.5rem;box-shadow:0 25px 60px rgba(15,23,42,0.25);border:1px solid rgba(148,163,184,0.2);">
                <div class="flex justify-center mb-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 3h.01M5.07 19h13.86a2 2 0 001.94-2.54L13.94 3.64a2 2 0 00-3.88 0L3.13 16.46A2 2 0 005.07 19z" />
                        </svg>
                    </div>
                </div>
                <div class="text-center">
                    <h3 class="text-xl font-bold text-slate-800">Hapus Data?</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Anda yakin ingin menghapus <span class="font-semibold text-slate-700">{{ $deleteName }}</span>?
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" class="btn btn-outline flex-1" wire:click="cancelDelete">Batal</button>
                    <button type="button" class="btn btn-error flex-1 text-white" wire:click="deleteData({{ $deleteId }})">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif

    @if ($detailId && $detailData)
        <div style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;">
            <div style="position:absolute;inset:0;background:rgba(2,6,23,0.75);backdrop-filter:blur(6px);" wire:click="closeDetail"></div>
            <div style="position:relative;z-index:1;width:100%;max-width:1180px;max-height:92vh;overflow-y:auto;border-radius:1.5rem;background:#0d1527;color:#e2e8f0;border:1px solid #1e293b;box-shadow:0 30px 90px rgba(0,0,0,0.6);">
                
                {{-- Header Modal --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600/20 text-blue-400 border border-blue-500/30">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-white tracking-wide uppercase">Profil Pegawai & Rincian Slip Gaji</h2>
                            <p class="text-xs text-slate-400">Periode: {{ $detailData->tgl_gaji ? date('F Y', strtotime($detailData->tgl_gaji)) : date('F Y') }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-circle btn-ghost text-slate-400 hover:text-white hover:bg-slate-800" wire:click="closeDetail">✕</button>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Profile Header Card --}}
                    <div class="rounded-2xl border border-slate-800/80 bg-slate-900/90 p-5 relative overflow-hidden shadow-inner">
                        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-blue-500/5 blur-2xl pointer-events-none"></div>
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-amber-500 text-2xl font-black text-white shadow-lg shadow-indigo-950">
                                    {{ strtoupper(substr($detailData->nama ?? 'P', 0, 1)) }}
                                </div>
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-xl font-bold text-white tracking-tight">{{ $detailData->nama ?? '-' }}</h3>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-semibold text-emerald-400 border border-emerald-500/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                            {{ $detailData->status_asn == '1' || strtolower($detailData->status_asn) == 'pns' ? 'PNS' : ($detailData->status_asn ?? 'ASN') }}
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-400">
                                        <span><strong class="text-slate-300">NIP:</strong> {{ $detailData->nip ?? '-' }}</span>
                                        <span>•</span>
                                        <span><strong class="text-slate-300">NIK:</strong> {{ $detailData->nik ?? '-' }}</span>
                                        <span>•</span>
                                        <span><strong class="text-slate-300">NPWP:</strong> {{ $detailData->npwp ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-2.5">
                                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Jabatan</div>
                                    <div class="mt-0.5 text-xs font-bold text-slate-200 truncate" title="{{ $detailData->nama_jabatan }}">{{ $detailData->nama_jabatan ?? '-' }}</div>
                                </div>
                                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-2.5">
                                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Gol / MKG</div>
                                    <div class="mt-0.5 text-xs font-bold text-slate-200">{{ $detailData->golongan ?? '-' }} ({{ $detailData->masa_kerja_golongan ?? 0 }} Th)</div>
                                </div>
                                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-2.5">
                                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Eselon / Status</div>
                                    <div class="mt-0.5 text-xs font-bold text-slate-200">{{ $detailData->eselon ?? '-' }} / St: {{ $detailData->status_pernikahan ?? '-' }}</div>
                                </div>
                                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-2.5">
                                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Rekening Bank</div>
                                    <div class="mt-0.5 text-xs font-bold text-emerald-400 truncate">{{ $detailData->nama_bank ?? 'Bank' }}: {{ $detailData->nomor_rekening_bank_pegawai ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Metric Cards (3 Big Stats with Sparkline & Progress Bar) --}}
                    @php
                        $totGaji = $detailData->jumlah_gaji_dan_tunjangan > 0 ? $detailData->jumlah_gaji_dan_tunjangan : 1;
                        $pctPotongan = round((($detailData->jumlah_potongan ?? 0) / $totGaji) * 100, 1);
                        $pctNetto = round((($detailData->jumlah_ditransfer ?? 0) / $totGaji) * 100, 1);
                        $gapokPct = round((($detailData->gaji_pokok ?? 0) / $totGaji) * 100, 1);
                    @endphp

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        {{-- Total Gaji --}}
                        <div class="rounded-2xl border border-emerald-500/20 bg-gradient-to-br from-emerald-950/40 via-slate-900 to-slate-900 p-5 shadow-lg relative overflow-hidden">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Total Pendapatan Kotor</span>
                                <span class="rounded-lg bg-emerald-500/10 px-2 py-0.5 text-[10px] font-semibold text-emerald-400 border border-emerald-500/20">100% Bruto</span>
                            </div>
                            <div class="mt-3 text-2xl font-black text-white tracking-tight">
                                Rp {{ number_format($detailData->jumlah_gaji_dan_tunjangan ?? 0, 0, ',', '.') }}
                            </div>
                            <div class="mt-3">
                                <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                                    <span>Gaji Pokok ({{ $gapokPct }}%)</span>
                                    <span>Rp {{ number_format($detailData->gaji_pokok ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2 rounded-full" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Total Potongan --}}
                        <div class="rounded-2xl border border-rose-500/20 bg-gradient-to-br from-rose-950/40 via-slate-900 to-slate-900 p-5 shadow-lg relative overflow-hidden">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-rose-400">Total Potongan & Iuran</span>
                                <span class="rounded-lg bg-rose-500/10 px-2 py-0.5 text-[10px] font-semibold text-rose-400 border border-rose-500/20">{{ $pctPotongan }}% dari Gaji</span>
                            </div>
                            <div class="mt-3 text-2xl font-black text-white tracking-tight">
                                Rp {{ number_format($detailData->jumlah_potongan ?? 0, 0, ',', '.') }}
                            </div>
                            <div class="mt-3">
                                <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                                    <span>Persentase Potongan</span>
                                    <span>{{ $pctPotongan }}%</span>
                                </div>
                                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-rose-500 to-amber-500 h-2 rounded-full" style="width: {{ min($pctPotongan, 100) }}%"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Netto Ditransfer --}}
                        <div class="rounded-2xl border border-blue-500/30 bg-gradient-to-br from-blue-950/50 via-indigo-950/30 to-slate-900 p-5 shadow-lg relative overflow-hidden">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-blue-400">Gaji Bersih (Netto)</span>
                                <span class="rounded-lg bg-blue-500/10 px-2 py-0.5 text-[10px] font-semibold text-blue-300 border border-blue-500/20">{{ $pctNetto }}% Diterima</span>
                            </div>
                            <div class="mt-3 text-2xl font-black text-emerald-400 tracking-tight">
                                Rp {{ number_format($detailData->jumlah_ditransfer ?? 0, 0, ',', '.') }}
                            </div>
                            <div class="mt-3">
                                <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                                    <span>Rasio Take Home Pay</span>
                                    <span>{{ $pctNetto }}%</span>
                                </div>
                                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-500 via-indigo-400 to-emerald-400 h-2 rounded-full" style="width: {{ min($pctNetto, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Visualisasi Grafik Komparasi & Proporsi --}}
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/90 p-5 shadow-inner space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-3">
                            <div class="flex items-center gap-2">
                                <div class="p-1.5 rounded-lg bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-white uppercase tracking-wider">Grafik Komposisi & Distribusi Gaji</h4>
                                    <p class="text-xs text-slate-400">Visualisasi rasio penerimaan take-home pay dan perbandingan tunjangan utama</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-xs">
                                <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-emerald-500"></span> Bersih (Netto)</span>
                                <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-rose-500"></span> Potongan</span>
                            </div>
                        </div>

                        {{-- Bar Stack Komposisi Keseluruhan --}}
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs text-slate-300">
                                <span>Distribusi Penerimaan Gaji (Total 100%)</span>
                                <span class="font-mono text-slate-400">Rp {{ number_format($detailData->jumlah_gaji_dan_tunjangan ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div style="width:100%;background:#020617;height:28px;border-radius:12px;padding:3px;border:1px solid #1e293b;display:flex;gap:4px;box-sizing:border-box;">
                                <div style="width: {{ max($pctNetto, 5) }}%;background:linear-gradient(90deg, #10b981, #14b8a6);height:100%;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:bold;color:#020617;transition:all 0.5s;">
                                    {{ $pctNetto }}% Netto
                                </div>
                                <div style="width: {{ max($pctPotongan, 5) }}%;background:linear-gradient(90deg, #f43f5e, #f97316);height:100%;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:bold;color:#ffffff;transition:all 0.5s;">
                                    {{ $pctPotongan }}% Potongan
                                </div>
                            </div>
                        </div>

                        {{-- Bar Chart Horizontal Komponen Utama --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                            {{-- Bar Chart Tunjangan Utama --}}
                            <div class="rounded-xl border border-slate-800/80 bg-slate-950/60 p-3.5 space-y-2.5">
                                <div class="text-xs font-semibold text-emerald-400 uppercase tracking-wider flex items-center justify-between">
                                    <span>Top Komponen Penghasilan</span>
                                    <span class="text-[10px] text-slate-500">Rasio terhadap Gaji</span>
                                </div>
                                @php
                                    $topIncomes = [
                                        ['label' => 'Gaji Pokok', 'val' => $detailData->gaji_pokok ?? 0, 'bg' => '#10b981'],
                                        ['label' => 'Tj. Jabatan', 'val' => $detailData->tunjangan_jabatan ?? 0, 'bg' => '#2dd4bf'],
                                        ['label' => 'Tj. Keluarga', 'val' => $detailData->tunjangan_keluarga ?? 0, 'bg' => '#22d3ee'],
                                        ['label' => 'Tj. Beras', 'val' => $detailData->tunjangan_beras ?? 0, 'bg' => '#60a5fa'],
                                        ['label' => 'Tj. PPh', 'val' => $detailData->tunjangan_pph ?? 0, 'bg' => '#818cf8'],
                                    ];
                                @endphp
                                @foreach($topIncomes as $item)
                                    @php $barWidth = $totGaji > 0 ? round(($item['val'] / $totGaji) * 100, 1) : 0; @endphp
                                    <div class="space-y-1">
                                        <div class="flex justify-between text-[11px]">
                                            <span class="text-slate-300">{{ $item['label'] }}</span>
                                            <span class="font-mono text-slate-200">Rp {{ number_format($item['val'], 0, ',', '.') }} ({{ $barWidth }}%)</span>
                                        </div>
                                        <div style="width:100%;background:#020617;height:8px;border-radius:999px;overflow:hidden;">
                                            <div style="width: {{ max($barWidth, $item['val'] > 0 ? 2 : 0) }}%;background:{{ $item['bg'] }};height:100%;border-radius:999px;transition:width 0.5s;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Bar Chart Potongan Utama --}}
                            <div class="rounded-xl border border-slate-800/80 bg-slate-950/60 p-3.5 space-y-2.5">
                                <div class="text-xs font-semibold text-rose-400 uppercase tracking-wider flex items-center justify-between">
                                    <span>Top Komponen Potongan</span>
                                    <span class="text-[10px] text-slate-500">Rasio terhadap Potongan</span>
                                </div>
                                @php
                                    $totPot = ($detailData->jumlah_potongan ?? 0) > 0 ? $detailData->jumlah_potongan : 1;
                                    $topDeductions = [
                                        ['label' => 'Potongan IWP', 'val' => $detailData->potongan_iwp ?? 0, 'bg' => '#f43f5e'],
                                        ['label' => 'Potongan PPh 21', 'val' => $detailData->potongan_pph_21 ?? 0, 'bg' => '#f87171'],
                                        ['label' => 'Iuran BPJS Kes.', 'val' => $detailData->iuran_jaminan_kesehatan ?? 0, 'bg' => '#fb923c'],
                                        ['label' => 'Bulog / Pangan', 'val' => $detailData->bulog ?? 0, 'bg' => '#fbbf24'],
                                        ['label' => 'Jaminan Hari Tua', 'val' => $detailData->tunjangan_jaminan_hari_tua ?? 0, 'bg' => '#f472b6'],
                                    ];
                                @endphp
                                @foreach($topDeductions as $item)
                                    @php $barWidthPot = $totPot > 0 ? round(($item['val'] / $totPot) * 100, 1) : 0; @endphp
                                    <div class="space-y-1">
                                        <div class="flex justify-between text-[11px]">
                                            <span class="text-slate-300">{{ $item['label'] }}</span>
                                            <span class="font-mono text-slate-200">Rp {{ number_format($item['val'], 0, ',', '.') }} ({{ $barWidthPot }}%)</span>
                                        </div>
                                        <div style="width:100%;background:#020617;height:8px;border-radius:999px;overflow:hidden;">
                                            <div style="width: {{ max($barWidthPot, $item['val'] > 0 ? 2 : 0) }}%;background:{{ $item['bg'] }};height:100%;border-radius:999px;transition:width 0.5s;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Detail Breakdown Tables (2 Columns) --}}
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5 shadow-inner">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-3">
                            <div>
                                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Rincian Komponen Gaji</h4>
                                <p class="text-xs text-slate-400">Detail rincian hak penerimaan dan potongan bulanan</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" class="btn btn-xs btn-outline text-slate-300 border-slate-700 hover:bg-slate-800" onclick="window.print()">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Cetak Slip
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                            {{-- Kolom Pendapatan --}}
                            <div class="rounded-xl border border-slate-800/90 bg-slate-950/50 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs uppercase tracking-wider">
                                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                        A. Penghasilan & Tunjangan
                                    </div>
                                    <span class="text-[11px] text-slate-500">Nominal (Rp)</span>
                                </div>
                                <div class="divide-y divide-slate-800/60 text-xs">
                                    @foreach($detailIncomeFields as $field => $label)
                                        <div class="flex items-center justify-between py-2 hover:bg-slate-900/40 px-1 rounded transition">
                                            <span class="text-slate-300">{{ $label }}</span>
                                            <span class="font-semibold text-slate-100 font-mono">{{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                    <div class="flex items-center justify-between py-2 hover:bg-slate-900/40 px-1 rounded transition">
                                        <span class="text-slate-300">Tunjangan Khusus Papua</span>
                                        <span class="font-semibold text-slate-100 font-mono">{{ number_format($detailData->tunjangan_khusus_papua ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t-2 border-slate-700/80 pt-2.5 px-1">
                                    <span class="font-bold text-xs text-white uppercase">Jumlah Gaji & Tunjangan</span>
                                    <span class="text-sm font-black text-emerald-400 font-mono">Rp {{ number_format($detailData->jumlah_gaji_dan_tunjangan ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Kolom Potongan --}}
                            <div class="rounded-xl border border-slate-800/90 bg-slate-950/50 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-rose-400 font-bold text-xs uppercase tracking-wider">
                                        <span class="h-2 w-2 rounded-full bg-rose-400"></span>
                                        B. Potongan & Iuran Wajib
                                    </div>
                                    <span class="text-[11px] text-slate-500">Nominal (Rp)</span>
                                </div>
                                <div class="divide-y divide-slate-800/60 text-xs">
                                    @foreach($detailDeductionFields as $field => $label)
                                        <div class="flex items-center justify-between py-2 hover:bg-slate-900/40 px-1 rounded transition">
                                            <span class="text-slate-300">{{ $label }}</span>
                                            <span class="font-semibold text-slate-100 font-mono">{{ number_format($detailData->$field ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                    <div class="flex items-center justify-between py-2 hover:bg-slate-900/40 px-1 rounded transition">
                                        <span class="text-slate-300">Tunjangan Jaminan Hari Tua</span>
                                        <span class="font-semibold text-slate-100 font-mono">{{ number_format($detailData->tunjangan_jaminan_hari_tua ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t-2 border-slate-700/80 pt-2.5 px-1">
                                    <span class="font-bold text-xs text-white uppercase">Jumlah Total Potongan</span>
                                    <span class="text-sm font-black text-rose-400 font-mono">Rp {{ number_format($detailData->jumlah_potongan ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Final Transfer Banner --}}
                        <div class="mt-5 rounded-xl border border-blue-500/30 bg-gradient-to-r from-blue-950/40 via-indigo-950/30 to-blue-950/40 p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-blue-400 border border-blue-500/30 font-bold">
                                    Rp
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-blue-300 uppercase tracking-wide">Jumlah Bersih Yang Ditransfer (A - B)</div>
                                    <div class="text-xs text-slate-400">Dibayarkan langsung ke {{ $detailData->nama_bank ?? 'Bank' }} Rek. {{ $detailData->nomor_rekening_bank_pegawai ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-black text-emerald-400 font-mono tracking-tight">
                                    Rp {{ number_format($detailData->jumlah_ditransfer ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="flex items-center justify-between px-6 py-4 border-t border-slate-800 bg-slate-950/40 rounded-b-3xl">
                    <div class="text-[11px] text-slate-500">
                        Data dicatat oleh: <span class="text-slate-400">{{ $detailData->nama_creator ?? 'System' }}</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline border-slate-700 text-slate-300 hover:bg-slate-800" wire:click="closeDetail">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if ($editId)
        <div style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;">
            {{-- Backdrop --}}
            <div style="position:absolute;inset:0;background:rgba(0,0,0,0.5);" wire:click="showForm(false)"></div>
            {{-- Modal Content --}}
            <div style="position:relative;z-index:1;width:100%;max-width:80rem;max-height:90vh;overflow-y:auto;background:#fff;border-radius:0.75rem;padding:1.5rem;box-shadow:0 25px 50px rgba(0,0,0,0.25);">
                <div class="flex items-center justify-between border-b pb-3 mb-4">
                    <h3 class="font-bold text-lg">Edit Data Gaji</h3>
                    <button type="button" class="btn btn-sm btn-circle btn-ghost" wire:click="showForm(false)">✕</button>
                </div>
                <form wire:submit.prevent="updateData" class="space-y-5">
                    {{-- Identitas Pegawai --}}
                    <h4 class="font-semibold text-sm text-slate-500 border-b pb-1">Identitas Pegawai</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach ([
                            'tgl_gaji' => 'Tanggal Gaji', 'nip' => 'NIP Pegawai', 'nama' => 'Nama Pegawai',
                            'nik' => 'NIK Pegawai', 'npwp' => 'NPWP Pegawai', 'tgl_lahir' => 'Tanggal Lahir',
                            'tipe_jabatan' => 'Tipe Jabatan', 'nama_jabatan' => 'Nama Jabatan', 'eselon' => 'Eselon',
                            'status_asn' => 'Status ASN', 'golongan' => 'Golongan',
                            'masa_kerja_golongan' => 'Masa Kerja Golongan', 'alamat' => 'Alamat',
                            'status_pernikahan' => 'Status Pernikahan', 'jumlah_istri_suami' => 'Jumlah Istri/Suami',
                            'jumlah_anak' => 'Jumlah Anak', 'jumlah_tanggungan' => 'Jumlah Tanggungan',
                            'pasangan_pns' => 'Pasangan PNS', 'nip_pasangan' => 'NIP Pasangan',
                        ] as $field => $label)
                            <label class="form-control">
                                <span class="label-text text-xs font-medium">{{ $label }}</span>
                                <input type="text" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full">
                            </label>
                        @endforeach
                    </div>

                    {{-- Data Bank --}}
                    <h4 class="font-semibold text-sm text-slate-500 border-b pb-1">Data Bank</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach ([
                            'kode_bank' => 'Kode Bank', 'nama_bank' => 'Nama Bank',
                            'nomor_rekening_bank_pegawai' => 'Nomor Rekening Bank Pegawai',
                        ] as $field => $label)
                            <label class="form-control">
                                <span class="label-text text-xs font-medium">{{ $label }}</span>
                                <input type="text" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full">
                            </label>
                        @endforeach
                    </div>

                    {{-- Gaji & Tunjangan --}}
                    <h4 class="font-semibold text-sm text-slate-500 border-b pb-1">Gaji & Tunjangan</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach ([
                            'gaji_pokok' => 'Gaji Pokok', 'perhitungan_suami_istri' => 'Perhitungan Suami Istri',
                            'perhitungan_anak' => 'Perhitungan Anak', 'tunjangan_keluarga' => 'Tunjangan Keluarga',
                            'tunjangan_jabatan' => 'Tunjangan Jabatan', 'tunjangan_fungsional' => 'Tunjangan Fungsional',
                            'tunjangan_fungsional_umum' => 'Tunjangan Fungsional Umum', 'tunjangan_beras' => 'Tunjangan Beras',
                            'tunjangan_pph' => 'Tunjangan PPh', 'pembulatan_gaji' => 'Pembulatan Gaji',
                        ] as $field => $label)
                            <label class="form-control">
                                <span class="label-text text-xs font-medium">{{ $label }}</span>
                                <input type="number" step="any" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full">
                            </label>
                        @endforeach
                    </div>

                    {{-- Iuran & Potongan --}}
                    <h4 class="font-semibold text-sm text-slate-500 border-b pb-1">Iuran & Potongan</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach ([
                            'iuran_jaminan_kesehatan' => 'Iuran Jaminan Kesehatan',
                            'iuran_jaminan_kecelakaan_kerja' => 'Iuran Jaminan Kecelakaan Kerja',
                            'iuran_jaminan_kematian' => 'Iuran Jaminan Kematian',
                            'iuran_simpanan_tapera' => 'Iuran Simpanan Tapera', 'iuran_pensiun' => 'Iuran Pensiun',
                            'tunjangan_khusus_papua' => 'Tunjangan Khusus Papua',
                            'tunjangan_jaminan_hari_tua' => 'Tunjangan Jaminan Hari Tua',
                            'potongan_iwp' => 'Potongan IWP', 'potongan_pph_21' => 'Potongan PPh 21',
                            'zakat' => 'Zakat', 'bulog' => 'Bulog',
                        ] as $field => $label)
                            <label class="form-control">
                                <span class="label-text text-xs font-medium">{{ $label }}</span>
                                <input type="number" step="any" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full">
                            </label>
                        @endforeach
                    </div>

                    {{-- Total --}}
                    <h4 class="font-semibold text-sm text-slate-500 border-b pb-1">Total</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach ([
                            'jumlah_gaji_dan_tunjangan' => 'Jumlah Gaji dan Tunjangan',
                            'jumlah_potongan' => 'Jumlah Potongan',
                            'jumlah_ditransfer' => 'Jumlah Ditransfer',
                        ] as $field => $label)
                            <label class="form-control">
                                <span class="label-text text-xs font-medium">{{ $label }}</span>
                                <input type="number" step="any" wire:model.defer="state.{{ $field }}" class="input input-bordered input-sm w-full">
                            </label>
                        @endforeach
                    </div>

                    {{-- Actions --}}
                    <div class="flex justify-end gap-2 border-t pt-4">
                        <button type="button" class="btn btn-outline" wire:click="showForm(false)">Batal</button>
                        <button type="submit" class="btn btn-success" wire:loading.attr="disabled">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Filter Search & Tahun --}}
    <div class="w-full grid grid-cols-12 gap-3">
        <div class="relative w-full col-span-12 md:col-span-8 lg:col-span-4">
            <input type="text" wire:model.live.debounce.500ms="search" class="py-2 px-3 ps-9 block w-full border border-gray-300 text-sm rounded outline-none" placeholder="Cari Nama Pegawai...">
        </div>
        <div class="col-span-12 md:col-span-4 lg:col-span-2">
            <select wire:model.live="filter_tahun" class="py-2 px-3 block w-full border border-gray-300 text-sm rounded outline-none bg-white">
                <option value="">Semua Tahun</option>
                @php $tahunSekarang = date('Y'); @endphp
                @for ($i = $tahunSekarang + 2; $i >= $tahunSekarang - 5; $i--)
                    <option value="{{ $i }}">Tahun {{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>

    {{-- Tabel Data Gaji Lengkap Sesuai Kolom Database --}}
    <div class="overflow-x-auto border rounded-lg border-slate-300">
        <table class="table table-sm table-pin-rows table-pin-cols whitespace-nowrap">
            <thead>
                <tr>
                    <th class="text-center bg-slate-100" width="4%">No.</th>
                    <td>Tanggal Gaji</td>
                    <td>NIP Pegawai</td>
                    <td>Nama Pegawai</td>
                    <td>NIK Pegawai</td>
                    <td>NPWP Pegawai</td>
                    <td>Tanggal Lahir</td>
                    <td>Tipe Jabatan</td>
                    <td>Nama Jabatan</td>
                    <td>Eselon</td>
                    <td>Status ASN</td>
                    <td>Golongan</td>
                    <td>Masa Kerja Gol.</td>
                    <td>Alamat</td>
                    <td>Status Pernikahan</td>
                    <td>Jumlah Istri Suami</td>
                    <td>Jumlah Anak</td>
                    <td>Jumlah Tanggungan</td>
                    <td>Pasangan PNS</td>
                    <td>NIP Pasangan</td>
                    <td>Kode Bank</td>
                    <td>Nama Bank</td>
                    <td>Nomor Rekening Bank Pegawai</td>
                    <td>Gaji Pokok</td>
                    <td>Perhitungan Suami Istri</td>
                    <td>Perhitungan Anak</td>
                    <td>Tunjangan Keluarga</td>
                    <td>Tunjangan Jabatan</td>
                    <td>Tunjangan Fungsional</td>
                    <td>Tunjangan Fungsional Umum</td>
                    <td>Tunjangan Beras</td>
                    <td>Tunjangan PPh</td>
                    <td>Pembulatan Gaji</td>
                    <td>Iuran Jaminan Kesehatan</td>
                    <td>Iuran Jaminan Kecelakaan Kerja</td>
                    <td>Iuran Jaminan Kematian</td>
                    <td>Iuran Simpanan Tapera</td>
                    <td>Iuran Pensiun</td>
                    <td>Tunjangan Khusus Papua</td>
                    <td>Tunjangan Jaminan Hari Tua</td>
                    <td>Potongan IWP</td>
                    <td>Potongan PPh 21</td>
                    <td>Zakat</td>
                    <td>Bulog</td>
                    <td>Jumlah Gaji dan Tunjangan</td>
                    <td>Jumlah Potongan</td>
                    <td>Jumlah Ditransfer</td>
                    <td>Pembuat</td>
                    <th class="text-center bg-slate-100" width="8%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr wire:key="row-{{ $item->id ?? $loop->index }}">
                        <th class="text-center bg-slate-200">{{ $loop->iteration + ($data->firstItem() - 1) }}.</th>
                        <td>{{ $item->tgl_gaji ?? '-' }}</td>
                        <td class="font-semibold">{{ $item->nip ?? '-' }}</td>
                        <td>{{ $item->nama ?? '-' }}</td>
                        <td>{{ $item->nik ?? '-' }}</td>
                        <td>{{ $item->npwp ?? '-' }}</td>
                        <td>{{ $item->tgl_lahir ?? '-' }}</td>
                        <td>{{ $item->tipe_jabatan ?? '-' }}</td>
                        <td>{{ $item->nama_jabatan ?? '-' }}</td>
                        <td>{{ $item->eselon ?? '-' }}</td>
                        <td>{{ $item->status_asn ?? '-' }}</td>
                        <td>{{ $item->golongan ?? '-' }}</td>
                        <td>{{ $item->masa_kerja_golongan ?? '-' }}</td>
                        <td>{{ $item->alamat ?? '-' }}</td>
                        <td>{{ $item->status_pernikahan ?? '-' }}</td>
                        <td>{{ $item->jumlah_istri_suami ?? 0 }}</td>
                        <td>{{ $item->jumlah_anak ?? 0 }}</td>
                        <td>{{ $item->jumlah_tanggungan ?? 0 }}</td>
                        <td>{{ $item->pasangan_pns ?? '-' }}</td>
                        <td>{{ $item->nip_pasangan ?? '-' }}</td>
                        <td>{{ $item->kode_bank ?? '-' }}</td>
                        <td>{{ $item->nama_bank ?? '-' }}</td>
                        <td>{{ $item->nomor_rekening_bank_pegawai ?? '-' }}</td>
                        
                        {{-- Kolom Finansial Sesuai Nama Kolom Database Utama --}}
                        <td>Rp {{ number_format($item->gaji_pokok ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->perhitungan_suami_istri ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->perhitungan_anak ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_keluarga ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_jabatan ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_fungsional ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_fungsional_umum ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_beras ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_pph ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->pembulatan_gaji ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->iuran_jaminan_kesehatan ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->iuran_jaminan_kecelakaan_kerja ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->iuran_jaminan_kematian ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->iuran_simpanan_tapera ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->iuran_pensiun ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_khusus_papua ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tunjangan_jaminan_hari_tua ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->potongan_iwp ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->potongan_pph_21 ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->zakat ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->bulog ?? 0, 0, ',', '.') }}</td>
                        <td class="font-semibold text-blue-600">Rp {{ number_format($item->jumlah_gaji_dan_tunjangan ?? 0, 0, ',', '.') }}</td>
                        <td class="text-red-500">Rp {{ number_format($item->jumlah_potongan ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-green-600">Rp {{ number_format($item->jumlah_ditransfer ?? 0, 0, ',', '.') }}</td>
                        
                        <td>{{ $item->nama_creator ?? '-' }}</td>
                        <th class="text-center">
                            <div class="flex justify-center gap-1">
                                <button type="button" class="btn btn-xs btn-neutral" wire:click="openDetail('{{ $item->id }}')">Detail</button>
                                <button type="button" class="btn btn-xs btn-neutral" wire:click="doEdit('{{ $item->id }}')">Edit</button>
                                <button type="button" class="btn btn-xs btn-error text-white" wire:click="confirmDelete('{{ $item->id }}', '{{ addslashes($item->nama) }}')">Hapus</button>
                            </div>
                        </th>
                    </tr>
                @empty
                    <tr>
                        <td colspan="50" class="text-center p-4 italic text-slate-500">Belum Ada Data Gaji</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Bagian Footer Informasi & Navigasi Pagination dengan DaisyUI --}}
    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-3 px-1 py-3">
        <div class="text-sm text-slate-600">
            Showing <span class="font-semibold">{{ $data->firstItem() ?? 0 }}</span> to <span class="font-semibold">{{ $data->lastItem() ?? 0 }}</span> of <span class="font-semibold">{{ $data->total() }}</span> results
        </div>
        <div>
            @if ($data->hasPages())
                <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
                    <div class="join shadow-sm">
                        {{-- Tombol Previous (<) --}}
                        @if ($data->onFirstPage())
                            <button class="join-item btn btn-sm btn-disabled bg-base-100 text-base-content/30 border-base-300" aria-disabled="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                        @else
                            <button type="button" wire:click="previousPage" wire:loading.attr="disabled" rel="prev" class="join-item btn btn-sm btn-outline border-base-300 hover:bg-base-200 hover:text-base-content">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                        @endif

                        {{-- Nomor Halaman --}}
                        @foreach ($data->linkCollection() as $link)
                            @if (is_numeric($link['label']))
                                @if ($link['active'])
                                    <button class="join-item btn btn-sm btn-active bg-base-200 border-base-300 font-semibold cursor-default" aria-current="page">
                                        {{ $link['label'] }}
                                    </button>
                                @else
                                    <button type="button" wire:click="gotoPage({{ $link['label'] }})" class="join-item btn btn-sm btn-outline border-base-300 hover:bg-base-200 hover:text-base-content">
                                        {{ $link['label'] }}
                                    </button>
                                @endif
                            @endif
                        @endforeach

                        {{-- Tombol Next (>) --}}
                        @if ($data->hasMorePages())
                            <button type="button" wire:click="nextPage" wire:loading.attr="disabled" rel="next" class="join-item btn btn-sm btn-outline border-base-300 hover:bg-base-200 hover:text-base-content">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        @else
                            <button class="join-item btn btn-sm btn-disabled bg-base-100 text-base-content/30 border-base-300" aria-disabled="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </div>
</div>