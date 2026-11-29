<?php # [BlazeVersion]:{v3} ?>

<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification): ?>
        <!-- Desktop Version - Full Text -->
        <div class="hidden md:block">
            <div class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full whitespace-nowrap <?php echo e($notification->getColorClasses()); ?> border border-black/10 dark:border-white/20">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->icon): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_contains($notification->icon, '<svg')): ?>
                        <?php echo $notification->icon; ?>

                    <?php else: ?>
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => $notification->icon, 'class' => 'w-4 h-4 mr-1.5']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => $notification->icon,'class' => 'w-4 h-4 mr-1.5']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['name']), 'class' => 'w-4 h-4 mr-1.5'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if (!function_exists('_254217a91582560ec95dd75f67b6c534')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/star.blade.php'); } ?>
<?php $__componentData = ['class' => 'w-4 h-4 mr-1.5']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _254217a91582560ec95dd75f67b6c534($__blaze, $__componentData, ['class' => 'w-4 h-4 mr-1.5'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                <?php endif; ?>
                
                <?php echo e($notification->message); ?>

                
                <?php if($notification->button_text && $notification->button_url): ?>
                    <a href="<?php echo e($notification->button_url); ?>" 
                       class="ml-2 px-2 py-0.5 text-xs font-medium rounded-full transition-colors text-black hover:opacity-80 border border-black/20 dark:border-white/20"
                       style="background-color: rgba(255,255,255,0.6);">
                        <?php echo e($notification->button_text); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Mobile Version - Icon with Dropdown -->
        <div x-data="{ open: <?php if ((object) ('dropdownOpen') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('dropdownOpen'->value()); ?>')<?php echo e('dropdownOpen'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('dropdownOpen'); ?>')<?php endif; ?> }" class="relative md:hidden">
            <button 
                @click="open = !open"
                @click.outside="open = false"
                class="inline-flex items-center justify-center w-8 h-8 rounded-full transition-colors <?php echo e($notification->getColorClasses()); ?> hover:opacity-80 border border-black/10 dark:border-white/20"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->icon): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_contains($notification->icon, '<svg')): ?>
                        <?php echo str_replace('class="', 'class="w-5 h-5 ', $notification->icon); ?>

                    <?php else: ?>
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => $notification->icon, 'class' => 'w-5 h-5']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => $notification->icon,'class' => 'w-5 h-5']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['name']), 'class' => 'w-5 h-5'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if (!function_exists('_254217a91582560ec95dd75f67b6c534')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/star.blade.php'); } ?>
<?php $__componentData = ['class' => 'w-5 h-5']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _254217a91582560ec95dd75f67b6c534($__blaze, $__componentData, ['class' => 'w-5 h-5'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                <?php endif; ?>
            </button>
            
            <div 
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-1"
                class="absolute left-0 top-full mt-2 w-80 bg-white dark:bg-zinc-800 rounded-lg shadow-lg border border-zinc-200 dark:border-zinc-700 z-50"
            >
                <div class="p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->icon): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_contains($notification->icon, '<svg')): ?>
                                    <?php echo str_replace('class="', 'class="w-5 h-5 ' . $notification->getIconColorClasses() . ' ', $notification->icon); ?>

                                <?php else: ?>
                                    <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => $notification->icon, 'class' => 'w-5 h-5 '.e($notification->getIconColorClasses())]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => $notification->icon,'class' => 'w-5 h-5 '.e($notification->getIconColorClasses())]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['name']), 'class' => $__componentData['class']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (!function_exists('_254217a91582560ec95dd75f67b6c534')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/star.blade.php'); } ?>
<?php $__componentData = ['class' => 'w-5 h-5 '.e($notification->getIconColorClasses())]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _254217a91582560ec95dd75f67b6c534($__blaze, $__componentData, ['class' => $__componentData['class']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                <?php echo e($notification->message); ?>

                            </p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->button_text && $notification->button_url): ?>
                                <div class="mt-3">
                                    <a href="<?php echo e($notification->button_url); ?>" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg transition-colors text-black dark:text-black hover:opacity-80 border border-black/20 dark:border-white/20"
                                       style="background-color: rgba(255,255,255,0.7);">
                                        <?php echo e($notification->button_text); ?>

                                        <?php if (!function_exists('_597e883cab01750c834a7b7be0b8c9e5')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/arrow-right.blade.php'); } ?>
<?php $__componentData = ['class' => 'w-3 h-3 ml-1']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _597e883cab01750c834a7b7be0b8c9e5($__blaze, $__componentData, ['class' => 'w-3 h-3 ml-1'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                    </a>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/livewire/settings/header-badge.blade.php ENDPATH**/ ?>