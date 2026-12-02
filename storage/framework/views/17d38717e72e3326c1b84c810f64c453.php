
<div class="flex flex-col gap-3">

    <?php if (isset($component)) { $__componentOriginal07d9d5fac2f8f222264058c795efacbf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07d9d5fac2f8f222264058c795efacbf = $attributes; } ?>
<?php $component = App\View\Components\Main\PageHeader::resolve(['title' => 'Laporan Data Pencairan Yang Ter-validasi'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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



    <div class="card border border-slate-300 bg-base-100 w-full">

        <div class="card-body p-0 gap-0">

            <div class="flex flex-col gap-2">

                <h5 class="py-2 px-3 font-semibold bg-sky-200 rounded-t">Filter Laporan</h5>



                <div class="w-full grid grid-cols-12 px-4 gap-3">

                    

                    

                    <div class="col-span-12">

                        <label for="nama_jenis_pengajuan" class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.nama_jenis_pengajuan') ? 'text-red-500' : ''); ?>">

                            Kategori Pengajuan :

                        </label>

                        <select wire:model.live="state.nama_jenis_pengajuan" id="nama_jenis_pengajuan"
                            class="select select-bordered w-full <?php $__errorArgs = ['state.nama_jenis_pengajuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> select-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> text-black">

                            <option value="">Pilih Jenis Pengajuan</option>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $staticData['jenis_pengajuan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenisPengajuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <option value="<?php echo e($jenisPengajuan); ?>">

                                    <?php echo e($jenisPengajuan); ?>


                                </option>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        </select>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.nama_jenis_pengajuan'];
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



                    
                    <div class="col-span-12">
                        <div class="flex flex-col sm:flex-row justify-between gap-1 mb-2">
                            <span class="flex-auto block text-sm font-medium <?php echo e($errors->has('state.id_skpd') ? 'text-red-500' : ''); ?>">
                                Satuan Kerja Perangkat Daerah (SKPD) :
                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
                                <div class="ms-auto">
                                    <div class="flex gap-x-1">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($state['id_skpd'] != null): ?>
                                            <span class="badge badge-xs badge-error cursor-pointer text-white" wire:click="resetSelectedSkpd">
                                                <svg class="shrink-0 size-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                                    <path d="M3 3v5h5" />
                                                </svg>
                                                Reset Pilihan
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <span class="badge badge-xs badge-success cursor-pointer text-white" wire:click="$dispatchTo('modal.data-skpd', 'open-data-skpd-modal')">
                                            <svg class="shrink-0 size-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <line x1="3" x2="21" y1="9" y2="9" />
                                                <line x1="3" x2="21" y1="15" y2="15" />
                                                <line x1="9" x2="9" y1="9" y2="21" />
                                                <line x1="15" x2="15" y1="9" y2="21" />
                                            </svg>
                                            Daftar Data
                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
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
                        <?php else: ?>
                            <div>
                                <input type="text" class="input input-bordered w-full bg-slate-100 text-slate-800 font-semibold"
                                    value="<?php echo e(auth()->user()->skpd ? auth()->user()->skpd->kode_skpd . ' - ' . auth()->user()->skpd->nama_skpd : 'SKPD Tidak Ditemukan'); ?>"
                                    readonly disabled>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.id_skpd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600 mt-1" id="skpd-helper"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>



                    

                    <div class="col-span-12 md:col-span-6 lg:col-span-6">

                        <label for="tanggal_start" class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.tanggal_start') ? 'text-red-500' : ''); ?>">

                            Dari Tanggal :

                        </label>

                        <div class="relative">

                            <input type="date" wire:model.live="state.tanggal_start" id="tanggal_start" class="w-full input <?php $__errorArgs = ['state.tanggal_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> justify-center text-black">

                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.tanggal_start'];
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



                    <div class="col-span-12 md:col-span-6 lg:col-span-6">

                        <label for="tanggal_end" class="block text-sm font-medium mb-2 <?php echo e($errors->has('state.tanggal_end') ? 'text-red-500' : ''); ?>">

                            Hingga Tanggal :

                        </label>

                        <div class="relative">

                            <input type="date" wire:model.live="state.tanggal_end" id="tanggal_end" class="w-full input <?php $__errorArgs = ['state.tanggal_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> justify-center text-black">

                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state.tanggal_end'];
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

                </div>



                <hr class="border-t-1 border-t-slate-300">



                <div class="w-full grid grid-cols-12 px-4 pb-3 pt-1 gap-3">

                    <div class="col-span-12">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canSubmit): ?>
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['excel' => 'Unduh Excel', 'pdf' => 'Buka PDF']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $format => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('laporan.cetak', ['skpd' => $state['id_skpd'], 'jenis' => $state['nama_jenis_pengajuan'], 'tanggal_start' => $state['tanggal_start'], 'tanggal_end' => $state['tanggal_end'], 'format' => $format])); ?>"
                                        class="btn <?php echo e($format === 'excel' ? 'btn-success' : 'btn-neutral'); ?> flex-1" target="_blank">
                                        <?php echo e($label); ?>

                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <button type="button" class="btn btn-success flex-1" disabled>Unduh Excel</button>
                                <button type="button" class="btn btn-neutral flex-1" disabled>Buka PDF</button>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </div>

                </div>

            </div>

            <div class="card-actions text-xs font-semibold text-slate-600 bg-slate-200 rounded-b-lg px-5 py-2">

                Laporan Data Pencairan Yang Ter-validasi

            </div>

        </div>

    </div>



    <div>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('modal.data-skpd', ['pengajuanOnly' => true]);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3883946266-0', $__key);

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

</div>



<?php $__env->startPush('js'); ?>

    <script>

        document.addEventListener("livewire:navigated", () => {

            initTomSelect('#skpd', {

                maxItems: 1

            });

        });

    </script>

<?php $__env->stopPush(); ?><?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/livewire/laporan/main-index.blade.php ENDPATH**/ ?>