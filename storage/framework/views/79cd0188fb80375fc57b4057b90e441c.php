<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'field', 'orderBy' => null, 'orderType' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['label', 'field', 'orderBy' => null, 'orderType' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'flex items-center justify-between cursor-pointer hover:scale-105 transition-transform duration-300'])); ?>

    wire:click="$dispatch('setOrderBy', { field: '<?php echo e($field); ?>' })">
    <span class="flex-auto">
        <?php echo e($label); ?>

    </span>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orderBy === $field): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orderType === 'ASC'): ?>
            <?php if (isset($component)) { $__componentOriginala59b3f9596324d942df3108585e3d4f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala59b3f9596324d942df3108585e3d4f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.asc','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icons.asc'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala59b3f9596324d942df3108585e3d4f2)): ?>
<?php $attributes = $__attributesOriginala59b3f9596324d942df3108585e3d4f2; ?>
<?php unset($__attributesOriginala59b3f9596324d942df3108585e3d4f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala59b3f9596324d942df3108585e3d4f2)): ?>
<?php $component = $__componentOriginala59b3f9596324d942df3108585e3d4f2; ?>
<?php unset($__componentOriginala59b3f9596324d942df3108585e3d4f2); ?>
<?php endif; ?>
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginal19b8379c13ff2d7771219acf6c6df1a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal19b8379c13ff2d7771219acf6c6df1a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.desc','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icons.desc'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal19b8379c13ff2d7771219acf6c6df1a1)): ?>
<?php $attributes = $__attributesOriginal19b8379c13ff2d7771219acf6c6df1a1; ?>
<?php unset($__attributesOriginal19b8379c13ff2d7771219acf6c6df1a1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal19b8379c13ff2d7771219acf6c6df1a1)): ?>
<?php $component = $__componentOriginal19b8379c13ff2d7771219acf6c6df1a1; ?>
<?php unset($__componentOriginal19b8379c13ff2d7771219acf6c6df1a1); ?>
<?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginalaac9791c4036b21c7a60dbbe7592ddb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaac9791c4036b21c7a60dbbe7592ddb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.sort','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icons.sort'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaac9791c4036b21c7a60dbbe7592ddb1)): ?>
<?php $attributes = $__attributesOriginalaac9791c4036b21c7a60dbbe7592ddb1; ?>
<?php unset($__attributesOriginalaac9791c4036b21c7a60dbbe7592ddb1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaac9791c4036b21c7a60dbbe7592ddb1)): ?>
<?php $component = $__componentOriginalaac9791c4036b21c7a60dbbe7592ddb1; ?>
<?php unset($__componentOriginalaac9791c4036b21c7a60dbbe7592ddb1); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/components/table/th.blade.php ENDPATH**/ ?>