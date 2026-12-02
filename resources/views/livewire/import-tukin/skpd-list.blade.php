<div class="flex flex-col gap-4">
    <x-main.page-header title="Daftar Tukin per SKPD">
        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <a href="{{ asset('format/FormTemplateTPP.xlsx') }}?v=20261123" download="FormTemplateTPP.xlsx" class="btn btn-outline btn-success btn-sm">
                Unduh Template Tukin
            </a>
        @endif
    </x-main.page-header>
    <div class="relative w-full max-w-xl">
        <label class="input input-bordered input-sm flex w-full items-center gap-2 bg-base-100">
            <svg class="h-4 w-4 opacity-60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
            <span class="sr-only">Cari nama atau kode SKPD</span>
            <input type="search" wire:model.live.debounce.400ms="search" class="grow" placeholder="Cari nama atau kode SKPD...">
        </label>
    </div>

    <div class="skpd-card-grid grid gap-2" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        @forelse ($skpds as $item)
            <a href="{{ route('tukin.skpd', ['uuid' => $item->uuid]) }}" wire:navigate class="rounded-md border border-slate-200 bg-slate-200 text-left transition hover:border-emerald-400 hover:bg-slate-300">
                <div class="flex min-h-[112px] flex-col justify-between gap-2 p-3">
                    <div class="flex items-center justify-between"><span class="rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-emerald-700">Tukin</span><span class="text-sm font-bold text-slate-900">{{ $item->jumlah_tukin }} <span class="text-[10px] font-medium text-slate-500">data</span></span></div>
                    <div>
                        <p class="truncate text-xs font-bold tracking-wide text-slate-700" title="{{ $item->kode_skpd }}">{{ $item->kode_skpd }}</p>
                        <h2 class="mt-0.5 line-clamp-2 text-[11px] font-semibold leading-4 text-slate-900" title="{{ $item->nama_skpd }}">{{ $item->nama_skpd }}</h2>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-300 pt-1.5">
                        <span class="text-[10px] font-medium text-slate-500">Data tunjangan</span>
                        <span class="rounded bg-white px-2 py-1 text-[10px] font-bold text-emerald-700 shadow-sm">Buka Detail</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full rounded-lg border border-dashed p-8 text-center text-slate-500">Belum ada data SKPD.</div>
        @endforelse
    </div>

    <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-base-100 px-3 py-2">
        <button type="button" wire:click="previousSlide" class="btn btn-sm" @disabled($slide <= 1)>Sebelumnya</button>
        <span class="text-xs font-semibold text-slate-600">Slide {{ $slide }} dari {{ $totalSlides }}</span>
        <button type="button" wire:click="nextSlide" class="btn btn-sm" @disabled($slide >= $totalSlides)>Berikutnya</button>
    </div>

    @if ($skpd)
        <div class="card border border-slate-300 bg-base-100">
            <div class="card-body p-0">
                <div class="flex items-center justify-between border-b p-4"><div><h2 class="font-bold">Daftar Tukin - {{ $skpd->nama_skpd }}</h2><p class="text-xs text-slate-500">{{ $skpd->kode_skpd }}</p></div><button type="button" wire:click="closeSkpd" class="btn btn-sm btn-ghost">Tutup</button></div>
                <div class="overflow-x-auto"><table class="table table-sm"><thead><tr><th>No.</th><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Total Ditransfer</th></tr></thead><tbody>
                    @forelse ($data as $row)
                        <tr><th>{{ $loop->iteration + ($data->firstItem() - 1) }}</th><td>{{ $row->tgl_tukin }}</td><td>{{ $row->nip_pegawai }}</td><td>{{ $row->nama_pegawai }}</td><td>{{ $row->nama_jabatan }}</td><td>Rp {{ number_format($row->jumlah_ditransfer ?? 0, 0, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada data tukin untuk SKPD ini.</td></tr>
                    @endforelse
                </tbody></table></div>
                <div class="p-4">{{ $data->links() }}</div>
            </div>
        </div>
    @endif
</div>
