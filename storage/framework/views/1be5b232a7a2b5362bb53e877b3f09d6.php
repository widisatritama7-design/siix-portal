<?php # [BlazeVersion]:{v3} ?>
<?php if (isset($component)) { $__componentOriginal23399719f391f3076fe3bf0929a84741 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23399719f391f3076fe3bf0929a84741 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app.sidebar','data' => ['title' => $title ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app.sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title ?? null)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (!function_exists('_9ee2fd4a5daf329e401e6e13434d5db8')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/main.blade.php'); } ?>
<?php if (isset($__slots9ee2fd4a5daf329e401e6e13434d5db8)) { $__slotsStack9ee2fd4a5daf329e401e6e13434d5db8[] = $__slots9ee2fd4a5daf329e401e6e13434d5db8; } ?>
<?php if (isset($__data9ee2fd4a5daf329e401e6e13434d5db8)) { $__dataStack9ee2fd4a5daf329e401e6e13434d5db8[] = $__data9ee2fd4a5daf329e401e6e13434d5db8; } ?>
<?php $__data9ee2fd4a5daf329e401e6e13434d5db8 = []; ?>
<?php $__slots9ee2fd4a5daf329e401e6e13434d5db8 = []; ?>
<?php $__blaze->pushData($__data9ee2fd4a5daf329e401e6e13434d5db8); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots9ee2fd4a5daf329e401e6e13434d5db8['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots9ee2fd4a5daf329e401e6e13434d5db8); ?>
<?php _9ee2fd4a5daf329e401e6e13434d5db8($__blaze, $__data9ee2fd4a5daf329e401e6e13434d5db8, [], $__slots9ee2fd4a5daf329e401e6e13434d5db8, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack9ee2fd4a5daf329e401e6e13434d5db8)) { $__slots9ee2fd4a5daf329e401e6e13434d5db8 = array_pop($__slotsStack9ee2fd4a5daf329e401e6e13434d5db8); } ?>
<?php if (! empty($__dataStack9ee2fd4a5daf329e401e6e13434d5db8)) { $__data9ee2fd4a5daf329e401e6e13434d5db8 = array_pop($__dataStack9ee2fd4a5daf329e401e6e13434d5db8); } ?>
<?php $__blaze->popData(); ?>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23399719f391f3076fe3bf0929a84741)): ?>
<?php $attributes = $__attributesOriginal23399719f391f3076fe3bf0929a84741; ?>
<?php unset($__attributesOriginal23399719f391f3076fe3bf0929a84741); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23399719f391f3076fe3bf0929a84741)): ?>
<?php $component = $__componentOriginal23399719f391f3076fe3bf0929a84741; ?>
<?php unset($__componentOriginal23399719f391f3076fe3bf0929a84741); ?>
<?php endif; ?><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/layouts/app.blade.php ENDPATH**/ ?>