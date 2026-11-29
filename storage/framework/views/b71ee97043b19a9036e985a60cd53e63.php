<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'description',
]));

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

foreach (array_filter(([
    'title',
    'description',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="flex w-full flex-col text-center">
    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e($title); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_8dcc434e753486731ee4e52602c5a84f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/subheading.blade.php'); } ?>
<?php if (isset($__slots8dcc434e753486731ee4e52602c5a84f)) { $__slotsStack8dcc434e753486731ee4e52602c5a84f[] = $__slots8dcc434e753486731ee4e52602c5a84f; } ?>
<?php if (isset($__data8dcc434e753486731ee4e52602c5a84f)) { $__dataStack8dcc434e753486731ee4e52602c5a84f[] = $__data8dcc434e753486731ee4e52602c5a84f; } ?>
<?php $__data8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__slots8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__blaze->pushData($__data8dcc434e753486731ee4e52602c5a84f); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
</div>
<?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/components/auth-header.blade.php ENDPATH**/ ?>