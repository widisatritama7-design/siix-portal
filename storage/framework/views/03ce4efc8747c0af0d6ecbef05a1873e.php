<?php # [BlazeVersion]:{v3} ?>
<div class="p-1 space-y-2"
     x-data="{ showLoading: <?php if ((object) ('isLoading') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('isLoading'->value()); ?>')<?php echo e('isLoading'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('isLoading'); ?>')<?php endif; ?> }"
     x-init="$watch('showLoading', value => {
         if (value) {
             document.body.classList.add('overflow-hidden');
         } else {
             document.body.classList.remove('overflow-hidden');
         }
     })">
    
    <!-- Loading Overlay -->
    <div x-show="showLoading" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
        <div class="bg-white dark:bg-zinc-900 rounded-lg p-8 flex flex-col items-center shadow-2xl">
            <svg class="animate-spin h-12 w-12 text-blue-600 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-lg font-medium text-zinc-700 dark:text-zinc-300">Processing...</span>
            <span class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Please wait a moment</span>
        </div>
    </div>

    <!-- Breadcrumbs -->
    <?php if (!function_exists('_5445fc74c4f66cf69fc73db35e4f67b3')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/breadcrumbs/index.blade.php'); } ?>
<?php if (isset($__slots5445fc74c4f66cf69fc73db35e4f67b3)) { $__slotsStack5445fc74c4f66cf69fc73db35e4f67b3[] = $__slots5445fc74c4f66cf69fc73db35e4f67b3; } ?>
<?php if (isset($__data5445fc74c4f66cf69fc73db35e4f67b3)) { $__dataStack5445fc74c4f66cf69fc73db35e4f67b3[] = $__data5445fc74c4f66cf69fc73db35e4f67b3; } ?>
<?php $__data5445fc74c4f66cf69fc73db35e4f67b3 = []; ?>
<?php $__slots5445fc74c4f66cf69fc73db35e4f67b3 = []; ?>
<?php $__blaze->pushData($__data5445fc74c4f66cf69fc73db35e4f67b3); ?>
<?php ob_start(); ?>
        <?php if (!function_exists('_1e458aebbd4033357c172a25595afd62')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/breadcrumbs/item.blade.php'); } ?>
<?php if (isset($__slots1e458aebbd4033357c172a25595afd62)) { $__slotsStack1e458aebbd4033357c172a25595afd62[] = $__slots1e458aebbd4033357c172a25595afd62; } ?>
<?php if (isset($__data1e458aebbd4033357c172a25595afd62)) { $__dataStack1e458aebbd4033357c172a25595afd62[] = $__data1e458aebbd4033357c172a25595afd62; } ?>
<?php $__data1e458aebbd4033357c172a25595afd62 = ['href' => e(route('dashboard')),'wire:navigate' => true,'separator' => 'slash']; ?>
<?php $__slots1e458aebbd4033357c172a25595afd62 = []; ?>
<?php $__blaze->pushData($__data1e458aebbd4033357c172a25595afd62); ?>
<?php ob_start(); ?>
            Dashboard
        <?php $__slots1e458aebbd4033357c172a25595afd62['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1e458aebbd4033357c172a25595afd62); ?>
<?php _1e458aebbd4033357c172a25595afd62($__blaze, $__data1e458aebbd4033357c172a25595afd62, ['href' => $__data1e458aebbd4033357c172a25595afd62['href'], 'wire:navigate' => true, 'separator' => 'slash'], $__slots1e458aebbd4033357c172a25595afd62, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1e458aebbd4033357c172a25595afd62)) { $__slots1e458aebbd4033357c172a25595afd62 = array_pop($__slotsStack1e458aebbd4033357c172a25595afd62); } ?>
<?php if (! empty($__dataStack1e458aebbd4033357c172a25595afd62)) { $__data1e458aebbd4033357c172a25595afd62 = array_pop($__dataStack1e458aebbd4033357c172a25595afd62); } ?>
<?php $__blaze->popData(); ?>
        <?php if (!function_exists('_1e458aebbd4033357c172a25595afd62')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/breadcrumbs/item.blade.php'); } ?>
<?php if (isset($__slots1e458aebbd4033357c172a25595afd62)) { $__slotsStack1e458aebbd4033357c172a25595afd62[] = $__slots1e458aebbd4033357c172a25595afd62; } ?>
<?php if (isset($__data1e458aebbd4033357c172a25595afd62)) { $__dataStack1e458aebbd4033357c172a25595afd62[] = $__data1e458aebbd4033357c172a25595afd62; } ?>
<?php $__data1e458aebbd4033357c172a25595afd62 = ['separator' => 'slash','class' => 'font-semibold text-blue-600 dark:text-blue-400']; ?>
<?php $__slots1e458aebbd4033357c172a25595afd62 = []; ?>
<?php $__blaze->pushData($__data1e458aebbd4033357c172a25595afd62); ?>
<?php ob_start(); ?>
            DCC
        <?php $__slots1e458aebbd4033357c172a25595afd62['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1e458aebbd4033357c172a25595afd62); ?>
<?php _1e458aebbd4033357c172a25595afd62($__blaze, $__data1e458aebbd4033357c172a25595afd62, ['separator' => 'slash', 'class' => 'font-semibold text-blue-600 dark:text-blue-400'], $__slots1e458aebbd4033357c172a25595afd62, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1e458aebbd4033357c172a25595afd62)) { $__slots1e458aebbd4033357c172a25595afd62 = array_pop($__slotsStack1e458aebbd4033357c172a25595afd62); } ?>
<?php if (! empty($__dataStack1e458aebbd4033357c172a25595afd62)) { $__data1e458aebbd4033357c172a25595afd62 = array_pop($__dataStack1e458aebbd4033357c172a25595afd62); } ?>
<?php $__blaze->popData(); ?>
        <?php if (!function_exists('_1e458aebbd4033357c172a25595afd62')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/breadcrumbs/item.blade.php'); } ?>
<?php if (isset($__slots1e458aebbd4033357c172a25595afd62)) { $__slotsStack1e458aebbd4033357c172a25595afd62[] = $__slots1e458aebbd4033357c172a25595afd62; } ?>
<?php if (isset($__data1e458aebbd4033357c172a25595afd62)) { $__dataStack1e458aebbd4033357c172a25595afd62[] = $__data1e458aebbd4033357c172a25595afd62; } ?>
<?php $__data1e458aebbd4033357c172a25595afd62 = ['separator' => 'slash','class' => 'font-semibold text-blue-600 dark:text-blue-400']; ?>
<?php $__slots1e458aebbd4033357c172a25595afd62 = []; ?>
<?php $__blaze->pushData($__data1e458aebbd4033357c172a25595afd62); ?>
<?php ob_start(); ?>
            Submission
        <?php $__slots1e458aebbd4033357c172a25595afd62['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1e458aebbd4033357c172a25595afd62); ?>
<?php _1e458aebbd4033357c172a25595afd62($__blaze, $__data1e458aebbd4033357c172a25595afd62, ['separator' => 'slash', 'class' => 'font-semibold text-blue-600 dark:text-blue-400'], $__slots1e458aebbd4033357c172a25595afd62, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1e458aebbd4033357c172a25595afd62)) { $__slots1e458aebbd4033357c172a25595afd62 = array_pop($__slotsStack1e458aebbd4033357c172a25595afd62); } ?>
<?php if (! empty($__dataStack1e458aebbd4033357c172a25595afd62)) { $__data1e458aebbd4033357c172a25595afd62 = array_pop($__dataStack1e458aebbd4033357c172a25595afd62); } ?>
<?php $__blaze->popData(); ?>
    <?php $__slots5445fc74c4f66cf69fc73db35e4f67b3['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5445fc74c4f66cf69fc73db35e4f67b3); ?>
<?php _5445fc74c4f66cf69fc73db35e4f67b3($__blaze, $__data5445fc74c4f66cf69fc73db35e4f67b3, [], $__slots5445fc74c4f66cf69fc73db35e4f67b3, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5445fc74c4f66cf69fc73db35e4f67b3)) { $__slots5445fc74c4f66cf69fc73db35e4f67b3 = array_pop($__slotsStack5445fc74c4f66cf69fc73db35e4f67b3); } ?>
<?php if (! empty($__dataStack5445fc74c4f66cf69fc73db35e4f67b3)) { $__data5445fc74c4f66cf69fc73db35e4f67b3 = array_pop($__dataStack5445fc74c4f66cf69fc73db35e4f67b3); } ?>
<?php $__blaze->popData(); ?>

    <!-- Dynamic Pages -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentPage === 'index'): ?>
        <?php echo $__env->make('livewire.dcc.pages.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($currentPage === 'create'): ?>
        <?php echo $__env->make('livewire.dcc.pages.create', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($currentPage === 'edit'): ?>
        <?php echo $__env->make('livewire.dcc.pages.edit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($currentPage === 'show'): ?>
        <?php echo $__env->make('livewire.dcc.pages.show', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($currentPage === 'receive'): ?>
        <?php echo $__env->make('livewire.dcc.pages.receive', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($currentPage === 'distribute'): ?>
        <?php echo $__env->make('livewire.dcc.pages.distribute', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($currentPage === 'delete'): ?>
        <?php echo $__env->make('livewire.dcc.pages.delete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Notifikasi -->
    <div x-data="{ show: false, message: '', type: 'success' }" 
         x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type || 'success'; setTimeout(() => show = false, 3000)"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-4 right-4 z-50">
        <div :class="{
            'bg-green-500': type === 'success',
            'bg-red-500': type === 'error',
            'bg-yellow-500': type === 'warning',
            'bg-blue-500': type === 'info'
        }" class="text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 min-w-[300px]">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <template x-if="type === 'success'">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </template>
                <template x-if="type === 'error'">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </template>
                <template x-if="type === 'warning'">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </template>
                <template x-if="type === 'info'">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </template>
            </svg>
            <span class="flex-1" x-text="message"></span>
            <button @click="show = false" class="hover:opacity-75">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</div><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/livewire/dcc/submission-management.blade.php ENDPATH**/ ?>