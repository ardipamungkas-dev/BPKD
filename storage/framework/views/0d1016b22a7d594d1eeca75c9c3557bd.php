<div class="flex flex-col gap-3">
    <?php if (isset($component)) { $__componentOriginal07d9d5fac2f8f222264058c795efacbf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07d9d5fac2f8f222264058c795efacbf = $attributes; } ?>
<?php $component = App\View\Components\Main\PageHeader::resolve(['title' => 'Formulir Permohonan Pengajuan Pencairan - Gaji / JKK / JKM / BPJS | '.e(isset($editData) ? 'Ubah Data' : 'Tambah Data').''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('main.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Main\PageHeader::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <a href="<?php echo e(route('pencairan.index')); ?>" wire:navigate>
            <button type="button" class="btn btn-warning btn-sm">
                <?php if (isset($component)) { $__componentOriginal669aa5800ce85df08f943dfd07bb2433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal669aa5800ce85df08f943dfd07bb2433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.left','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icons.left'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal669aa5800ce85df08f943dfd07bb2433)): ?>
<?php $attributes = $__attributesOriginal669aa5800ce85df08f943dfd07bb2433; ?>
<?php unset($__attributesOriginal669aa5800ce85df08f943dfd07bb2433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal669aa5800ce85df08f943dfd07bb2433)): ?>
<?php $component = $__componentOriginal669aa5800ce85df08f943dfd07bb2433; ?>
<?php unset($__componentOriginal669aa5800ce85df08f943dfd07bb2433); ?>
<?php endif; ?>

                Daftar Pengajuan
            </button>
        </a>
        <a href="<?php echo e(route('pencairan.create')); ?>" wire:navigate>
            <button type="button" class="btn btn-error btn-sm">
                <?php if (isset($component)) { $__componentOriginal32022bdceaa704d305484041fc21cb4a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal32022bdceaa704d305484041fc21cb4a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.edit','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icons.edit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal32022bdceaa704d305484041fc21cb4a)): ?>
<?php $attributes = $__attributesOriginal32022bdceaa704d305484041fc21cb4a; ?>
<?php unset($__attributesOriginal32022bdceaa704d305484041fc21cb4a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal32022bdceaa704d305484041fc21cb4a)): ?>
<?php $component = $__componentOriginal32022bdceaa704d305484041fc21cb4a; ?>
<?php unset($__componentOriginal32022bdceaa704d305484041fc21cb4a); ?>
<?php endif; ?>

                Daftar Formulir
            </button>
        </a>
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

    <div class="card border border-slate-300 bg-base-100 w-full">
        <div class="card-body p-0 gap-0">
            <form wire:submit="actionForm">
                <div class="flex flex-col gap-2">
                    <h5 class="py-2 px-3 font-semibold bg-sky-200 rounded-t">Informasi Kegiatan</h5>

                    <div class="w-full grid grid-cols-12 px-4 gap-3">
                        <div class="col-span-12">
                            <div class="flex flex-col sm:flex-row justify-between gap-1 mb-2">
                                <span
                                    class="flex-auto block text-sm font-medium <?php echo e($errors->has('state.id_skpd') ? 'text-red-500' : ''); ?>"
                                    wire:click="$dispatchTo('modal.data-skpd', 'open-data-skpd-modal')">
                                    Satuan Kerja Perangkat Daerah (SKPD) :
                                </span>
                                <div class="ms-auto">
                                    <div class="flex gap-x-1">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($state['id_skpd'] != null): ?>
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
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                                    class="w-full <?php $__errorArgs = ['state.id_skpd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> select-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="skpd-helper">
                                    <option value="">Pilih Kelompok SKPD</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $staticData['skpd']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item->uuid); ?>">
                                            <?php echo e($item->kode_skpd); ?> - <?php echo e($item->nama_skpd); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.id_skpd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="skpd-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="kegiatan"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.kegiatan') ? 'text-red-500' : ''); ?>">
                                Kegiatan :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.kegiatan" id="kegiatan" name="kegiatan"
                                    class="w-full input <?php $__errorArgs = ['state.kegiatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="kegiatan-helper" placeholder="Masukan Kegiatan..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.kegiatan') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.kegiatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="kegiatan-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="jenis_pembayaran"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.jenis_pembayaran') ? 'text-red-500' : ''); ?>">
                                Jenis Pembayaran :
                            </label>
                            <div class="relative">
                                <select wire:model="state.jenis_pembayaran" id="jenis_pembayaran"
                                    name="jenis_pembayaran"
                                    class="w-full select <?php $__errorArgs = ['state.jenis_pembayaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> select-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="jenis_pembayaran-helper"
                                    placeholder="Masukan Jenis Pembayaran..." required autocomplete="false">
                                    <option disabled>Pilih Jenis Pembayaran</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $staticData['jenis_pembayaran']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item); ?>"><?php echo e($item); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <div
                                    class="absolute inset-y-0 end-6 <?php echo e($errors->has('state.jenis_pembayaran') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.jenis_pembayaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="jenis_pembayaran-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="bulan"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.bulan') ? 'text-red-500' : ''); ?>">
                                Pembayaran Bulan :
                            </label>
                            <div class="relative">
                                <select wire:model.live="state.bulan" id="bulan" name="bulan"
                                    class="w-full select <?php $__errorArgs = ['state.bulan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> select-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="bulan-helper"
                                    autocomplete="false">
                                    <option value="">Semua Bulan</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $staticData['bulan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>"><?php echo e($item); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <div
                                    class="absolute inset-y-0 end-6 <?php echo e($errors->has('state.bulan') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.bulan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="bulan-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 rounded-lg border border-emerald-200 bg-emerald-50 p-4" wire:key="gaji-summary-<?php echo e($state['id_skpd'] ?? 'none'); ?>-<?php echo e($state['bulan'] ?? 'all'); ?>-<?php echo e($state['tahun'] ?? 'all'); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($state['id_skpd'])): ?>
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-emerald-900">Total Gaji Import - <?php echo e(!empty($state['bulan']) ? ($staticData['bulan'][$state['bulan']] ?? '') : 'Semua Bulan'); ?> (<?php echo e(!empty($state['tahun']) ? $state['tahun'] : 'Semua Tahun'); ?>)</p>
                                        <p class="mt-1 text-xs text-emerald-700"><?php echo e(number_format($jumlahPegawaiGaji)); ?> pegawai pada SKPD terpilih.</p>
                                    </div>
                                    <p class="text-xl font-bold text-emerald-800">Rp <?php echo e(number_format($totalGajiBulan, 0, ',', '.')); ?></p>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jumlahPegawaiGaji === 0): ?>
                                    <p class="mt-2 text-xs text-amber-700">Belum ada data import gaji untuk SKPD dan periode ini.</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                <p class="text-sm text-emerald-900">Pilih SKPD untuk melihat total gaji import.</p>
                                <p class="mt-1 text-xl font-bold text-emerald-800">Rp 0</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="tahun_gaji" class="block text-sm font-medium mb-2">Tahun Pembayaran :</label>
                            <select wire:model.live="state.tahun" id="tahun_gaji" name="tahun_gaji" class="w-full select <?php $__errorArgs = ['state.tahun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> select-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="">Semua Tahun</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = range((int) now()->year, 2020); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($year); ?>"><?php echo e($year); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.tahun'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nomor_spm"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nomor_spm') ? 'text-red-500' : ''); ?>">
                                Nomor SPM :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nomor_spm" id="nomor_spm" name="nomor_spm"
                                    class="w-full input <?php $__errorArgs = ['state.nomor_spm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="nomor_spm-helper" placeholder="Masukan Nomor SPM..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.nomor_spm') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nomor_spm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="nomor_spm-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="tanggal_spm"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.tanggal_spm') ? 'text-red-500' : ''); ?>">
                                Tanggal SPM :
                            </label>
                            <div class="relative">
                                <input type="date" wire:model="state.tanggal_spm" id="tanggal_spm"
                                    name="tanggal_spm"
                                    class="w-full input <?php $__errorArgs = ['state.tanggal_spm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> justify-center"
                                    aria-describedby="tanggal_spm-helper" placeholder="Masukan Tanggal SPM..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-6 <?php echo e($errors->has('state.tanggal_spm') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.tanggal_spm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="tanggal_spm-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nominal"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nominal') ? 'text-red-500' : ''); ?>">
                                Nominal :
                            </label>

                            <div class="relative">
                                <input type="text" wire:model="state.nominal_text" id="nominal" name="nominal"
                                    class="w-full ps-12 input <?php $__errorArgs = ['state.nominal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="nominal-helper" placeholder="Masukan Nominal..."
                                    autocomplete="false" x-data
                                    x-on:input="
                                        let raw = $el.value.replace(/[^\d]/g, '');
                                        $wire.set('state.nominal', raw);
                                        $wire.set('state.nominal_text', new Intl.NumberFormat('id-ID').format(raw));
                                    ">
                                <div
                                    class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                    <span class="text-gray-500 text-sm font-semibold">Rp.</span>
                                </div>
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.nominal') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nominal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="nominal-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12">
                            <label for="keterangan"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.keterangan') ? 'text-red-500' : ''); ?>">
                                Keterangan :
                            </label>
                            <div class="relative">
                                <textarea type="text" wire:model="state.keterangan" id="keterangan" name="keterangan"
                                    class="w-full textarea <?php $__errorArgs = ['state.keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> textarea-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" aria-describedby="keterangan-helper"
                                    placeholder="Masukan Keterangan..." autocomplete="false"></textarea>
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.keterangan') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="keterangan-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <h5 class="py-2 px-3 font-semibold bg-sky-200">Informasi Penanggung Jawab Kegiatan</h5>

                    <div class="w-full grid grid-cols-12 px-4 pb-1 gap-3">
                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nip_pa_kpa"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nip_pa_kpa') ? 'text-red-500' : ''); ?>">
                                NIP PA / KPA :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nip_pa_kpa" id="nip_pa_kpa"
                                    name="nip_pa_kpa"
                                    class="w-full input <?php $__errorArgs = ['state.nip_pa_kpa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="nip_pa_kpa-helper" placeholder="Masukan Nama PA / KPA..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.nip_pa_kpa') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nip_pa_kpa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="nip_pa_kpa-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_pa_kpa"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nama_pa_kpa') ? 'text-red-500' : ''); ?>">
                                Nama PA / KPA :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_pa_kpa" id="nama_pa_kpa"
                                    name="nama_pa_kpa"
                                    class="w-full input <?php $__errorArgs = ['state.nama_pa_kpa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="nama_pa_kpa-helper" placeholder="Masukan Nama PA / KPA..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.nama_pa_kpa') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nama_pa_kpa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="nama_pa_kpa-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="jabatan_pa_kpa"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.jabatan_pa_kpa') ? 'text-red-500' : ''); ?>">
                                Jabatan PA / KPA :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.jabatan_pa_kpa" id="jabatan_pa_kpa"
                                    name="jabatan_pa_kpa"
                                    class="w-full input <?php $__errorArgs = ['state.jabatan_pa_kpa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="jabatan_pa_kpa-helper" placeholder="Masukan Jabatan PA / KPA..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.jabatan_pa_kpa') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.jabatan_pa_kpa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="jabatan_pa_kpa-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nip_ppk"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nip_ppk') ? 'text-red-500' : ''); ?>">
                                NIP PPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nip_ppk" id="nip_ppk" name="nip_ppk"
                                    class="w-full input <?php $__errorArgs = ['state.nip_ppk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="nip_ppk-helper" placeholder="Masukan Nama PPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.nip_ppk') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nip_ppk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="nip_ppk-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="nama_ppk"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nama_ppk') ? 'text-red-500' : ''); ?>">
                                Nama PPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.nama_ppk" id="nama_ppk" name="nama_ppk"
                                    class="w-full input <?php $__errorArgs = ['state.nama_ppk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="nama_ppk-helper" placeholder="Masukan Nama PPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.nama_ppk') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nama_ppk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="nama_ppk-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="col-span-12 md:col-span-12 lg:col-span-12">
                            <label for="jabatan_ppk"
                                class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.jabatan_ppk') ? 'text-red-500' : ''); ?>">
                                Jabatan PPK :
                            </label>
                            <div class="relative">
                                <input type="text" wire:model="state.jabatan_ppk" id="jabatan_ppk"
                                    name="jabatan_ppk"
                                    class="w-full input <?php $__errorArgs = ['state.jabatan_ppk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    aria-describedby="jabatan_ppk-helper" placeholder="Masukan Jabatan PPK..."
                                    autocomplete="false">
                                <div
                                    class="absolute inset-y-0 end-0 <?php echo e($errors->has('state.jabatan_ppk') ? 'flex' : 'hidden'); ?> items-center pointer-events-none pe-3">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.jabatan_ppk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1" id="jabatan_ppk-helper">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <hr class="border-t-1 border-t-slate-300">

                    <div class="w-full grid grid-cols-12 px-4 pb-3 pt-1 gap-3">
                        <div class="col-span-12 md:col-span-6 lg:col-span-3">
                            <button type="submit" class="btn btn-neutral w-full">
                                <?php echo e(isset($editData) ? 'Simpan Data' : 'Buat Data'); ?>

                            </button>
                        </div>
                        <div class="col-span-12 md:col-span-6 lg:col-span-3">
                            <button type="<?php echo e($editData ? 'button' : 'reset'); ?>" class="btn btn-error w-full"
                                <?php if(isset($editData)): ?> wire:click="showForm(false)" <?php endif; ?>>
                                <?php echo e(isset($editData) ? 'Batalkan' : 'Reset Input'); ?>

                            </button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2">
                Formulir Permohonan Pengajuan Pencairan - Gaji / JKK / JKM / BPJS |
                <?php echo e(isset($editData) ? 'Ubah Data' : 'Tambah Data'); ?>

            </div>
        </div>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('modal.data-skpd', []);

$__key = 'gaji-jkk-skpd-modal';

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-661752643-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div>

<?php $__env->startPush('js'); ?>
    <script>
        document.addEventListener("livewire:navigated", () => {
            initTomSelect('#skpd', {
                maxItems: 1
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/livewire/pencairan/gaji-jkk-jkm-bpjs.blade.php ENDPATH**/ ?>