<div class="flex flex-col gap-4">
    <x-main.page-header title="Tarikan Data Hasil Upload" />

    <section class="overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">
        <header class="flex items-center gap-3 border-b border-base-300 bg-primary px-4 py-3 text-primary-content sm:px-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16M7 4v16" /></svg>
            </span>
            <div><h2 class="font-bold">1. Pilih Jenis Tarikan & Periode</h2><p class="text-xs opacity-80">Tentukan bentuk rekap dari data gaji dan tukin tersimpan.</p></div>
        </header>

        <div class="grid gap-5 p-4 sm:p-5 lg:grid-cols-[1.35fr_0.65fr]">
            <div class="space-y-4">
                <label class="form-control w-full">
                    <span class="label-text mb-1 font-semibold">Jenis Tarikan</span>
                    <select class="select select-bordered w-full" wire:model.live="mode">
                        <option value="bulanan">Tarikan Per Bulan</option>
                        <option value="akumulasi">Akumulasi Gaji dan Tukin per Pegawai</option>
                        <option value="setahun">Tarikan Setahun</option>
                        <option value="akhir_tahun">Tarikan Akhir Tahun (Januari sampai bulan pilihan)</option>
                    </select>
                </label>

                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="form-control w-full">
                        <span class="label-text mb-1 font-semibold">Tahun</span>
                        <select class="select select-bordered w-full" wire:model.live="tahun">
                            @for ($year = now()->year; $year >= now()->year - 10; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </label>
                    @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
                        <label class="form-control w-full">
                            <span class="label-text mb-1 font-semibold">SKPD</span>
                            <select class="select select-bordered w-full" wire:model.live="skpdId">
                                <option value="">Semua SKPD</option>
                                @foreach ($skpds as $skpd)
                                    <option value="{{ $skpd->id }}">{{ $skpd->kode_skpd }} - {{ $skpd->nama_skpd }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @if ($mode === 'bulanan')
                        <label class="form-control w-full sm:col-span-2">
                            <span class="label-text mb-1 font-semibold">Bulan</span>
                            <select class="select select-bordered w-full" wire:model.live="bulan">
                                @foreach ([1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $number => $label)
                                    <option value="{{ $number }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    @elseif ($mode === 'akhir_tahun')
                        <label class="form-control w-full sm:col-span-2">
                            <span class="label-text mb-1 font-semibold">Bulan Akhir</span>
                            <select class="select select-bordered w-full" wire:model.live="bulanAkhir">
                                @foreach ([1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $number => $label)
                                    <option value="{{ $number }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                </div>
                <div class="flex flex-wrap justify-end gap-2 border-t border-base-300 pt-4">
                    <button type="button" class="btn btn-ghost btn-sm" wire:click="clearFilters">Bersihkan</button>
                    <button type="button" class="btn btn-primary btn-sm gap-2" wire:click="generate">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M7 15l4-4 3 3 6-7" /></svg>
                        Generate Tarikan
                    </button>
                </div>
                @error('tahun') <p class="text-sm text-error">{{ $message }}</p> @enderror
                @error('bulan') <p class="text-sm text-error">{{ $message }}</p> @enderror
                @error('bulanAkhir') <p class="text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <aside class="rounded-xl border border-base-300 bg-base-200/50 p-4">
                <h3 class="mb-3 font-bold">Keterangan Tarikan</h3>
                <ul class="space-y-2 text-sm text-base-content/80">
                    <li class="flex gap-2"><span class="text-success">✓</span>Per bulan: data pada satu bulan terpilih.</li>
                    <li class="flex gap-2"><span class="text-success">✓</span>Akumulasi: total gaji dan tukin dikelompokkan per pegawai.</li>
                    <li class="flex gap-2"><span class="text-success">✓</span>Setahun: seluruh data pada tahun terpilih.</li>
                    <li class="flex gap-2"><span class="text-success">✓</span>Akhir tahun: akumulasi Januari sampai bulan akhir terpilih.</li>
                </ul>
                <p class="mt-4 rounded-lg border border-info/20 bg-info/10 p-3 text-xs text-info">Tarikan ini membaca database gaji dan tukin. Hasil ditampilkan di halaman, belum disimpan ke tabel BPA2.</p>
            </aside>
        </div>
    </section>

    @if ($result)
        <section class="overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-base-300 bg-primary px-4 py-3 text-primary-content sm:px-5">
                <div><h2 class="font-bold">2. Hasil Tarikan Data</h2><p class="text-xs opacity-80">Data gaji dan tukin berdasarkan filter yang dipilih.</p></div>
                <span class="badge border-white/30 bg-white/10 text-white">{{ $summary['jumlah'] }} baris</span>
            </header>
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-base-300 px-4 py-3 sm:px-5">
                <div class="flex items-center gap-2 text-sm"><span class="font-semibold">Tampil</span><select class="select select-bordered select-sm" wire:model.live="perPage"><option value="10">10</option><option value="25">25</option><option value="50">50</option></select><span>baris</span></div>
                <label class="input input-bordered input-sm flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/></svg><input type="search" class="grow" placeholder="Cari NIP/Nama..." wire:model.live.debounce.400ms="search"></label>
            </div>
            <div class="grid gap-3 border-b border-base-300 bg-base-200/40 p-4 sm:grid-cols-3">
                <div class="rounded-xl border border-base-300 bg-base-100 p-3"><div class="text-xs text-base-content/60">Total Gaji</div><div class="font-bold">Rp {{ number_format($summary['gaji'], 0, ',', '.') }}</div></div>
                <div class="rounded-xl border border-base-300 bg-base-100 p-3"><div class="text-xs text-base-content/60">Total Tukin</div><div class="font-bold">Rp {{ number_format($summary['tukin'], 0, ',', '.') }}</div></div>
                <div class="rounded-xl border border-base-300 bg-base-100 p-3"><div class="text-xs text-base-content/60">Total Baris</div><div class="font-bold">{{ number_format($summary['jumlah']) }}</div></div>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm">
                    <thead><tr><th>No</th><th>Jenis</th><th>Tanggal</th><th>NIP</th><th>Nama Pegawai</th><th>SKPD</th><th class="text-right">{{ in_array($result['mode'], ['akumulasi', 'akhir_tahun']) ? 'Jumlah Periode' : 'Status' }}</th><th class="text-right">Total Ditransfer</th></tr></thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            <tr><td>{{ $rows->firstItem() + $index }}</td><td><span class="badge {{ $row['jenis'] === 'Gaji' ? 'badge-info' : 'badge-success' }} badge-sm">{{ $row['jenis'] }}</span></td><td>{{ $row['tanggal'] ? \Carbon\Carbon::parse($row['tanggal'])->format('d/m/Y') : '-' }}</td><td>{{ $row['nip'] ?: '-' }}</td><td class="font-medium">{{ $row['nama'] ?: '-' }}</td><td>{{ $row['skpd'] }}</td><td class="text-right">{{ in_array($result['mode'], ['akumulasi', 'akhir_tahun']) ? $row['jumlah_periode'] . ' bln' : 'Siap' }}</td><td class="text-right font-semibold">Rp {{ number_format($row['total'], 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="8" class="py-8 text-center text-base-content/60">Tidak ada data untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($rows->hasPages())<div class="border-t border-base-300 px-4 py-3 sm:px-5">{{ $rows->links() }}</div>@endif
        </section>
    @endif
</div>
