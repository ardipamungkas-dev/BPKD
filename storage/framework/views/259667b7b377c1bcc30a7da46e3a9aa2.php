<div class="flex flex-col gap-4">
    <?php if (isset($component)) { $__componentOriginal07d9d5fac2f8f222264058c795efacbf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07d9d5fac2f8f222264058c795efacbf = $attributes; } ?>
<?php $component = App\View\Components\Main\PageHeader::resolve(['title' => 'Rekapitulasi Data Gaji & Tukin'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('main.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Main\PageHeader::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal07d9d5fac2f8f222264058c795efacbf)): ?>
<?php $attributes = $__attributesOriginal07d9d5fac2f8f222264058c795efacbf; ?>
<?php unset($__attributesOriginal07d9d5fac2f8f222264058c795efacbf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal07d9d5fac2f8f222264058c795efacbf)): ?>
<?php $component = $__componentOriginal07d9d5fac2f8f222264058c795efacbf; ?>
<?php unset($__componentOriginal07d9d5fac2f8f222264058c795efacbf); ?>
<?php endif; ?>

    <div class="card border border-slate-300 bg-base-100 shadow-sm">
        <div class="card-body gap-4 p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3 border-b border-base-300 pb-4">
                <div>
                    <h2 class="text-base font-bold text-base-content">Filter Rekapitulasi</h2>
                    <p class="text-xs text-base-content/60">Pilih jenis data, tahun, dan rentang bulan yang ingin ditampilkan.</p>
                </div>
                <button type="button" class="btn btn-sm gap-1.5 border border-base-300 bg-base-100 text-base-content/80 shadow-sm transition hover:border-warning hover:bg-warning/10 hover:text-warning" wire:click="resetFilters">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h5M20 20v-5h-5M5.2 9A7.5 7.5 0 0118.8 15M18.8 15A7.5 7.5 0 015.2 9" />
                    </svg>
                    Reset
                </button>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <label class="form-control w-full xl:col-span-2">
                    <span class="label-text mb-1 font-semibold">Nama</span>
                    <input type="search" class="input input-bordered w-full" wire:model.live.debounce.400ms="nama" placeholder="Cari nama...">
                </label>
                <label class="form-control w-full xl:col-span-2">
                    <span class="label-text mb-1 font-semibold">NIP</span>
                    <input type="search" inputmode="numeric" class="input input-bordered w-full" wire:model.live.debounce.400ms="nip" placeholder="Cari NIP...">
                </label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyRole(['MeGGi', 'Administrator'])): ?>
                    <label class="form-control w-full xl:col-span-2">
                        <span class="label-text mb-1 font-semibold">SKPD</span>
                        <select class="select select-bordered w-full" wire:model.live="skpdId">
                            <option value="">Semua SKPD</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $skpds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skpd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($skpd->id); ?>"><?php echo e($skpd->kode_skpd); ?> - <?php echo e($skpd->nama_skpd); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </label>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <label class="form-control w-full">
                    <span class="label-text mb-1 font-semibold">Jenis Data</span>
                    <select class="select select-bordered w-full" wire:model.live="jenis">
                        <option value="semua">Semua Data</option>
                        <option value="gaji">Gaji</option>
                        <option value="tukin">Tukin</option>
                    </select>
                </label>
                <label class="form-control w-full">
                    <span class="label-text mb-1 font-semibold">Tahun</span>
                    <select class="select select-bordered w-full" wire:model.live="tahun">
                        <option value="">Semua Tahun</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year); ?>"><?php echo e($year); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </label>
                <?php
                    $namaBulan = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ];
                ?>
                <div class="rounded-xl border border-base-300 bg-base-50 p-3 md:col-span-2 xl:col-span-3">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <h3 class="text-sm font-bold text-base-content">Filter Bulan</h3>
                        </div>
                        <span class="badge badge-outline badge-sm">Periode</span>
                    </div>

                    <div class="grid gap-3 md:grid-cols-[1fr_1fr] xl:grid-cols-[minmax(0,0.8fr)_minmax(0,1fr)_minmax(0,1fr)]">
                        <label class="form-control w-full" wire:key="month-mode-select">
                            <span class="label-text mb-1 font-semibold">Mode</span>
                            <select class="select select-bordered w-full" wire:model.live="modeBulan">
                                <option value="rentang">Rentang Bulan</option>
                                <option value="satu">Satu Bulan</option>
                            </select>
                        </label>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($modeBulan === 'satu'): ?>
                            <div wire:key="month-mode-single">
                                <label class="form-control w-full">
                                    <span class="label-text mb-1 font-semibold">Bulan</span>
                                    <select class="select select-bordered w-full" wire:model.live="bulan">
                                        <option value="">Semua Bulan</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $namaBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($month); ?>"><?php echo e($label); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </select>
                                </label>
                            </div>
                        <?php else: ?>
                            <div class="md:col-span-2 xl:col-span-2" wire:key="month-mode-range">
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <label class="form-control w-full">
                                        <span class="label-text mb-1 font-semibold">Bulan Awal</span>
                                        <select class="select select-bordered w-full" wire:model.live="bulanMulai">
                                            <option value="">Semua Bulan</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $namaBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($month); ?>"><?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </select>
                                    </label>
                                    <label class="form-control w-full">
                                        <span class="label-text mb-1 font-semibold">Bulan Akhir</span>
                                        <select class="select select-bordered w-full" wire:model.live="bulanAkhir">
                                            <option value="">Semua Bulan</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $namaBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($month); ?>"><?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </select>
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-3 sm:grid-cols-2">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['gaji' => 'Gaji', 'tukin' => 'Tukin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $item = $summary[$key] ?? ['total' => 0, 'jumlah' => 0];
            ?>
            <div class="card border border-slate-300 bg-base-100">
                <div class="card-body p-4">
                    <h2 class="card-title text-base">Total <?php echo e($label); ?></h2>
                    <p class="text-2xl font-bold">Rp <?php echo e(number_format($item['total'], 0, ',', '.')); ?></p>
                    <p class="text-sm text-slate-500"><?php echo e(number_format($item['jumlah'])); ?> baris data</p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="overflow-hidden rounded-box border border-slate-300 bg-base-100 shadow-sm">
        <div class="flex items-center justify-between border-b border-base-300 px-4 py-3 sm:px-5">
            <div>
                <h2 class="font-bold">Rincian Rekapitulasi</h2>
                <p class="text-xs text-base-content/60">Data dikelompokkan berdasarkan jenis, tahun, dan bulan.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr><th>Jenis</th><th>Tahun</th><th>Bulan</th><th class="text-right">Jumlah Baris</th><th class="text-right">Total Ditransfer</th></tr>
                </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($row['jenis']); ?></td>
                        <td><?php echo e($row['tahun']); ?></td>
                        <td><?php echo e(\Carbon\Carbon::create()->month($row['bulan'])->locale('id')->translatedFormat('F')); ?></td>
                        <td class="text-right"><?php echo e(number_format($row['jumlah'])); ?></td>
                        <td class="text-right">Rp <?php echo e(number_format($row['total'], 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada data pada periode ini.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rows->hasPages()): ?>
            <div class="border-t border-base-300 px-4 py-3 sm:px-5">
                <?php echo e($rows->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="overflow-hidden rounded-box border border-slate-300 bg-base-100 shadow-sm">
        <div class="border-b border-base-300 px-4 py-3 sm:px-5">
            <h2 class="font-bold">Detail Data Terfilter</h2>
            <p class="text-xs text-base-content/60">Rincian asal data gaji dan tukin berdasarkan filter yang dipilih.</p>
        </div>
        <?php
            $exportFilters = array_filter([
                'jenis' => $jenis === 'semua' ? '' : $jenis,
                'tahun' => $tahun,
                'modeBulan' => $modeBulan,
                'bulan' => $bulan,
                'bulanMulai' => $bulanMulai,
                'bulanAkhir' => $bulanAkhir,
                'nama' => $nama,
                'nip' => $nip,
                'skpdId' => $skpdId,
            ], fn ($value) => $value !== '');
        ?>
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-base-300 px-4 py-3 sm:px-5">
            <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-[0.12em] text-base-content/50">
                <span>Export</span>
            </div>
            <div class="flex flex-wrap justify-end gap-2">
                <a class="btn btn-sm gap-1.5 border border-primary/20 bg-primary/5 text-primary shadow-sm hover:bg-primary hover:text-primary-content" target="_blank" href="<?php echo e(route('import-data.rekap.export', ['format' => 'pdf'] + $exportFilters)); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17.5V19a1.5 1.5 0 001.5 1.5h13A1.5 1.5 0 0020 19v-1.5" />
                    </svg>
                    Cetak PDF
                </a>
                <a class="btn btn-sm gap-1.5 border border-success/20 bg-success/10 text-success shadow-sm hover:bg-success hover:text-success-content" href="<?php echo e(route('import-data.rekap.export', ['format' => 'excel'] + $exportFilters)); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17.5V19a1.5 1.5 0 001.5 1.5h13A1.5 1.5 0 0020 19v-1.5" />
                    </svg>
                    Export Excel
                </a>
                <a class="btn btn-sm btn-outline btn-secondary" href="<?php echo e(route('import-data.rekap.bukti-potong', ['jenis' => 'tahunan'] + $exportFilters)); ?>">Bukti Potong Tahunan Excel</a>
                <a class="btn btn-sm btn-outline btn-error" target="_blank" href="<?php echo e(route('import-data.rekap.bukti-potong', ['jenis' => 'tahunan', 'pdf' => 1] + $exportFilters)); ?>">Bukti Potong Tahunan PDF</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Jenis</th><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Alamat</th><th>SKPD</th><th class="text-right">Total Ditransfer</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($detail['jenis']); ?></td>
                            <td><?php echo e($detail['tanggal'] ? \Carbon\Carbon::parse($detail['tanggal'])->format('d/m/Y') : '-'); ?></td>
                            <td><?php echo e($detail['nip'] ?: '-'); ?></td>
                            <td><?php echo e($detail['nama'] ?: '-'); ?></td>
                            <td><?php echo e($detail['alamat'] ?: '-'); ?></td>
                            <td><?php echo e($detail['skpd']); ?></td>
                            <td class="text-right">
                                <div>Total Ditransfer: Rp <?php echo e(number_format($detail['total'], 0, ',', '.')); ?></div>
                                <button type="button" class="btn btn-xs btn-primary mt-1" onclick="this.closest('tr').nextElementSibling.classList.toggle('hidden')">Detail</button>
                            </td>
                        </tr>
                        <tr class="hidden bg-base-200">
                            <td colspan="7" class="p-4">
                                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $detail['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded border border-base-300 bg-base-100 p-2">
                                            <div class="text-xs font-semibold text-base-content/60"><?php echo e($label); ?></div>
                                            <div class="break-words text-sm">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label === 'Tgl Gaji' || $label === 'Tgl Tukin' || $label === 'Tanggal Lahir Pegawai'): ?>
                                                    <?php echo e($value ? \Carbon\Carbon::parse($value)->format('d/m/Y') : '-'); ?>

                                                <?php elseif(is_numeric($value) && (str_contains(strtolower($label), 'jumlah') || str_contains(strtolower($label), 'gaji') || str_contains(strtolower($label), 'tunjangan') || str_contains(strtolower($label), 'iuran') || str_contains(strtolower($label), 'potongan') || str_contains(strtolower($label), 'tpp') || str_contains(strtolower($label), 'zakat') || str_contains(strtolower($label), 'bulog'))): ?>
                                                    Rp <?php echo e(number_format((float) $value, 0, ',', '.')); ?>

                                                <?php else: ?>
                                                    <?php echo e($value ?: '-'); ?>

                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label === 'Nama Jabatan'): ?>
                                            <div class="rounded border border-base-300 bg-base-100 p-2">
                                                <div class="text-xs font-semibold text-base-content/60">PTKP</div>
                                                <div class="break-words text-sm"><?php echo e($detail['ptkp'] ?: '-'); ?></div>
                                            </div>
                                        <?php elseif($label === 'Gaji Pokok'): ?>
                                            <div class="rounded border border-base-300 bg-base-100 p-2">
                                                <div class="text-xs font-semibold text-base-content/60">Jumlah Tukin</div>
                                                <div class="break-words text-sm">Rp <?php echo e(number_format((float) ($detail['jumlah_tukin'] ?? 0), 0, ',', '.')); ?></div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="py-6 text-center text-slate-500">Belum ada detail data pada filter ini.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details->hasPages()): ?>
            <div class="border-t border-base-300 px-4 py-3 sm:px-5">
                <?php echo e($details->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/livewire/import-data/rekap.blade.php ENDPATH**/ ?>