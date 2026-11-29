<?php # [BlazeVersion]:{v3} ?>
<div class="relative mb-6 w-full">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <!-- Kiri: Heading + Subheading -->
        <div class="min-w-0">
            <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','level' => '1']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e(__('Settings')); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'level' => '1'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
            <?php if (!function_exists('_8dcc434e753486731ee4e52602c5a84f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/subheading.blade.php'); } ?>
<?php if (isset($__slots8dcc434e753486731ee4e52602c5a84f)) { $__slotsStack8dcc434e753486731ee4e52602c5a84f[] = $__slots8dcc434e753486731ee4e52602c5a84f; } ?>
<?php if (isset($__data8dcc434e753486731ee4e52602c5a84f)) { $__dataStack8dcc434e753486731ee4e52602c5a84f[] = $__data8dcc434e753486731ee4e52602c5a84f; } ?>
<?php $__data8dcc434e753486731ee4e52602c5a84f = ['size' => 'lg']; ?>
<?php $__slots8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__blaze->pushData($__data8dcc434e753486731ee4e52602c5a84f); ?>
<?php ob_start(); ?><?php echo e(__('Manage your profile and account settings')); ?><?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, ['size' => 'lg'], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
        </div>

        <!-- Kanan: Tab Menu -->
        <nav 
            class="flex flex-col gap-2 md:flex-row md:items-center flex-shrink-0"
            aria-label="Settings"
        >
            <!-- Profile -->
            <a 
                href="<?php echo e(route('profile.edit')); ?>" 
                wire:navigate
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex items-center gap-2 px-3 py-2 md:py-1.5 rounded-lg text-sm font-medium transition-all border whitespace-nowrap',
                    'bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 border-zinc-900 dark:border-zinc-100 shadow-sm' => request()->routeIs('profile.edit'),
                    'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100' => !request()->routeIs('profile.edit'),
                ]); ?>"
            >
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-user'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                <span>Profile</span>
            </a>

            <!-- Security -->
            <a 
                href="<?php echo e(route('security.edit')); ?>" 
                wire:navigate
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex items-center gap-2 px-3 py-2 md:py-1.5 rounded-lg text-sm font-medium transition-all border whitespace-nowrap',
                    'bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 border-zinc-900 dark:border-zinc-100 shadow-sm' => request()->routeIs('security.edit'),
                    'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100' => !request()->routeIs('security.edit'),
                ]); ?>"
            >
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-lock-closed'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                <span>Security</span>
            </a>

            <!-- Passkey -->
            <a 
                href="<?php echo e(route('settings.passkeys')); ?>" 
                wire:navigate
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex items-center gap-2 px-3 py-2 md:py-1.5 rounded-lg text-sm font-medium transition-all border whitespace-nowrap',
                    'bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 border-zinc-900 dark:border-zinc-100 shadow-sm' => request()->routeIs('settings.passkeys'),
                    'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100' => !request()->routeIs('settings.passkeys'),
                ]); ?>"
            >
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-finger-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                <span>Passkey</span>
            </a>
        </nav>
    </div>

    <?php if (!function_exists('_e7c758d29b0d30d6bc737b89fbcf03d8')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/separator.blade.php'); } ?>
<?php $__componentData = ['variant' => 'subtle','class' => 'mt-6']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _e7c758d29b0d30d6bc737b89fbcf03d8($__blaze, $__componentData, ['variant' => 'subtle', 'class' => 'mt-6'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
</div><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/partials/settings-heading.blade.php ENDPATH**/ ?>