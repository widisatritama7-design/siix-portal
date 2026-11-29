<?php # [BlazeVersion]:{v3} ?>
<?php if (isset($component)) { $__componentOriginal81a506f898233b9e7d58286e6bea3c18 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81a506f898233b9e7d58286e6bea3c18 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app','data' => ['title' => __('DCC Dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('DCC Dashboard'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="flex h-full w-full flex-1 flex-col gap-0 sm:gap-1 rounded-xl p-1 sm:p-2 pt-0 sm:pt-0">
        <!-- Header dengan Welcome Back -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-2">
            <div class="w-full lg:w-auto">
                <div class="flex items-center gap-3">
                    <h1 class="text-xl sm:text-2xl font-bold text-zinc-800 dark:text-white">DCC Dashboard</h1>
                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'blue','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Document Control<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'blue', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                </div>
                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 mt-1">
                    Manage and monitoring your document
                </p>
            </div>
        </div>

        <!-- Stats Cards dengan FluxUI -->
        <?php
            $totalSubmissions = \App\Models\DCC\Submission::count();
            $waitingSubmissions = \App\Models\DCC\Submission::where('status', 'Waiting Received')->count();
            $completedSubmissions = \App\Models\DCC\Submission::where('status_distribute', 'Distributed')->count();
            $overdueSubmissions = \App\Models\DCC\Submission::where('due_date', '<', now())
                ->where('status', 'Waiting Received')
                ->count();
        ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
            <!-- Total Card -->
            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <div class="flex items-center justify-between">
                    <div>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-blue-700 dark:text-blue-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Total Submissions<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-blue-700 dark:text-blue-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'mt-1 text-blue-800 dark:text-blue-200']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e($totalSubmissions); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-blue-800 dark:text-blue-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-blue-200 dark:bg-blue-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'document-text', 'class' => 'w-5 h-5 text-blue-700 dark:text-blue-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'document-text','class' => 'w-5 h-5 text-blue-700 dark:text-blue-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'document-text', 'class' => 'w-5 h-5 text-blue-700 dark:text-blue-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- Waiting Card -->
            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <div class="flex items-center justify-between">
                    <div>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-yellow-700 dark:text-yellow-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Waiting<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-yellow-700 dark:text-yellow-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'mt-1 text-yellow-800 dark:text-yellow-200']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e($waitingSubmissions); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-yellow-800 dark:text-yellow-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-yellow-200 dark:bg-yellow-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'clock', 'class' => 'w-5 h-5 text-yellow-700 dark:text-yellow-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'clock','class' => 'w-5 h-5 text-yellow-700 dark:text-yellow-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'clock', 'class' => 'w-5 h-5 text-yellow-700 dark:text-yellow-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- Completed Card -->
            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <div class="flex items-center justify-between">
                    <div>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-green-700 dark:text-green-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Completed<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-green-700 dark:text-green-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'mt-1 text-green-800 dark:text-green-200']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e($completedSubmissions); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-green-800 dark:text-green-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-green-200 dark:bg-green-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'check-circle', 'class' => 'w-5 h-5 text-green-700 dark:text-green-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'check-circle','class' => 'w-5 h-5 text-green-700 dark:text-green-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'check-circle', 'class' => 'w-5 h-5 text-green-700 dark:text-green-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- Overdue Card -->
            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <div class="flex items-center justify-between">
                    <div>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-red-700 dark:text-red-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Overdue<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-red-700 dark:text-red-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'mt-1 text-red-800 dark:text-red-200']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e($overdueSubmissions); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-red-800 dark:text-red-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-red-200 dark:bg-red-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'exclamation-triangle', 'class' => 'w-5 h-5 text-red-700 dark:text-red-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'exclamation-triangle','class' => 'w-5 h-5 text-red-700 dark:text-red-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'exclamation-triangle', 'class' => 'w-5 h-5 text-red-700 dark:text-red-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
        </div>

        <!-- Charts Section: Bar Chart Weekly 70% (Left) and Year Chart Vertical 30% (Right) -->
        <?php
            // Data untuk chart weekly in this month (BAR CHART)
            $now = now();
            $startOfMonth = $now->copy()->startOfMonth();
            $endOfMonth = $now->copy()->endOfMonth();
            
            // Get weeks in current month
            $weeks = [];
            $weekData = [];
            
            // Loop through each week of the month
            $weekStart = $startOfMonth->copy()->startOfWeek();
            
            // If week starts before month, use month start
            if ($weekStart < $startOfMonth) {
                $weekStart = $startOfMonth->copy();
            }
            
            while ($weekStart <= $endOfMonth) {
                // Calculate week end (7 days from week start or end of month)
                $weekEnd = $weekStart->copy()->addDays(6);
                
                // If week end goes beyond month end, use month end
                if ($weekEnd > $endOfMonth) {
                    $weekEnd = $endOfMonth->copy();
                }
                
                // Create week label
                if ($weekStart->format('M') != $weekEnd->format('M')) {
                    $weekLabel = $weekStart->format('M d') . ' - ' . $weekEnd->format('M d');
                } else {
                    $weekLabel = $weekStart->format('M d') . ' - ' . $weekEnd->format('d');
                }
                
                // Count submissions in this week
                $count = \App\Models\DCC\Submission::whereBetween('created_at', [
                    $weekStart->startOfDay(), 
                    $weekEnd->endOfDay()
                ])->count();
                
                $weeks[] = $weekLabel;
                $weekData[] = $count;
                
                // Move to next week
                $weekStart = $weekStart->copy()->addDays(7);
                
                // Safety break to prevent infinite loop (max 5 weeks in a month)
                if (count($weeks) >= 5) break;
            }

            // Data untuk chart tahunan (vertical bars)
            $years = collect(range(now()->year - 3, now()->year));
            $yearlyData = $years->map(function($year) {
                return \App\Models\DCC\Submission::whereYear('created_at', $year)->count();
            });
            
            $maxWeeklyData = !empty($weekData) ? max($weekData) : 1;
            $maxYearlyData = !empty($yearlyData) ? max($yearlyData->toArray()) : 1;
        ?>

        <div class="flex flex-col lg:flex-row gap-4 mt-4">
            <!-- Bar Chart Weekly - 70% width -->
            <div class="w-full lg:w-[70%]">
                <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 h-full shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Weekly Submissions<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            <?php if (!function_exists('_8dcc434e753486731ee4e52602c5a84f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/subheading.blade.php'); } ?>
<?php if (isset($__slots8dcc434e753486731ee4e52602c5a84f)) { $__slotsStack8dcc434e753486731ee4e52602c5a84f[] = $__slots8dcc434e753486731ee4e52602c5a84f; } ?>
<?php if (isset($__data8dcc434e753486731ee4e52602c5a84f)) { $__dataStack8dcc434e753486731ee4e52602c5a84f[] = $__data8dcc434e753486731ee4e52602c5a84f; } ?>
<?php $__data8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__slots8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__blaze->pushData($__data8dcc434e753486731ee4e52602c5a84f); ?>
<?php ob_start(); ?><?php echo e(now()->format('F Y')); ?> - Weekly statistics<?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                        </div>
                    </div>
                    
                    <!-- Bar Chart Visualization - tanpa garis grid -->
                    <div class="h-52 relative">
                        <!-- Container bars dengan margin merata -->
                        <div class="absolute inset-0 flex items-end justify-around mx-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $weekData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $height = ($maxWeeklyData > 0) ? ($count / $maxWeeklyData) * 100 : 0;
                                    $barHeight = max($height, 5); // Minimal 5% untuk visibility
                                ?>
                                <div class="flex flex-col items-center w-1/<?php echo e(count($weekData)); ?> relative group px-2">
                                    <!-- Label count di atas bar - warna hitam -->
                                    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                        <?php echo e($count); ?>

                                    </div>
                                    
                                    <!-- Bar -->
                                    <div class="w-full bg-gradient-to-t from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 rounded-t-lg transition-all duration-300"
                                        style="height: <?php echo e($barHeight); ?>px;">
                                    </div>
                                    
                                    <!-- Week label -->
                                    <span class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 text-center">
                                        <?php echo e($weeks[$index]); ?>

                                    </span>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Legend -->
                    <div class="flex items-center justify-start gap-4 mt-8 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-blue-500 dark:bg-blue-600 rounded"></div>
                            <span class="text-xs text-zinc-600 dark:text-zinc-400">Weekly Submission Count</span>
                        </div>
                    </div>
                <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 h-full shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
            </div>

            <!-- Year Chart Vertical Bar - 30% width -->
            <div class="w-full lg:w-[30%]">
                <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 h-full shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Yearly<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            <?php if (!function_exists('_8dcc434e753486731ee4e52602c5a84f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/subheading.blade.php'); } ?>
<?php if (isset($__slots8dcc434e753486731ee4e52602c5a84f)) { $__slotsStack8dcc434e753486731ee4e52602c5a84f[] = $__slots8dcc434e753486731ee4e52602c5a84f; } ?>
<?php if (isset($__data8dcc434e753486731ee4e52602c5a84f)) { $__dataStack8dcc434e753486731ee4e52602c5a84f[] = $__data8dcc434e753486731ee4e52602c5a84f; } ?>
<?php $__data8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__slots8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__blaze->pushData($__data8dcc434e753486731ee4e52602c5a84f); ?>
<?php ob_start(); ?>Last 4 years<?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                        </div>
                    </div>
                    
                    <!-- Vertical Bar Chart - dengan count di samping tahun -->
                    <div class="h-64 flex flex-col justify-between gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $yearlyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $barWidth = ($maxYearlyData > 0) ? ($count / $maxYearlyData) * 100 : 0;
                            ?>
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium text-zinc-700 dark:text-zinc-300"><?php echo e($years[$index]); ?></span>
                                        <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 bg-purple-50 dark:bg-purple-900/30 px-2 py-0.5 rounded-full">
                                            <?php echo e($count); ?>

                                        </span>
                                    </div>
                                </div>
                                <div class="relative w-full h-8 bg-zinc-100 dark:bg-zinc-800 rounded-lg overflow-hidden">
                                    <!-- Bar -->
                                    <div class="absolute left-0 top-0 h-full bg-gradient-to-r from-purple-500 to-purple-600 dark:from-purple-600 dark:to-purple-700 rounded-lg transition-all duration-500"
                                        style="width: <?php echo e($barWidth); ?>%;">
                                    </div>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    
                    <!-- Legend -->
                    <div class="flex items-center justify-start gap-4 mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-purple-500 dark:bg-purple-600 rounded"></div>
                            <span class="text-xs text-zinc-600 dark:text-zinc-400">Yearly Total</span>
                        </div>
                    </div>
                <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 h-full shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
            </div>
        </div>

        <!-- Recent Submissions Section (Full Width) -->
        <div class="mt-4">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Recent Submissions<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'blue','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Latest 5<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'blue', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                </div>
                <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['href' => e(route('dcc.submissions')),'variant' => 'ghost','size' => 'sm','icon' => 'arrow-right','iconTrailing' => true]; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                    View All
                <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['href' => $__data19e9f12f8a300195bcfcda1eb1bbca00['href'], 'variant' => 'ghost', 'size' => 'sm', 'icon' => 'arrow-right', 'icon-trailing' => true], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>
            </div>

            <?php
                $recentSubmissions = \App\Models\DCC\Submission::with('department')
                    ->latest()
                    ->limit(5)
                    ->get();
            ?>

            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <?php if (!function_exists('_4321e179d68669076ae438cbfc240025')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/index.blade.php'); } ?>
<?php if (isset($__slots4321e179d68669076ae438cbfc240025)) { $__slotsStack4321e179d68669076ae438cbfc240025[] = $__slots4321e179d68669076ae438cbfc240025; } ?>
<?php if (isset($__data4321e179d68669076ae438cbfc240025)) { $__dataStack4321e179d68669076ae438cbfc240025[] = $__data4321e179d68669076ae438cbfc240025; } ?>
<?php $__data4321e179d68669076ae438cbfc240025 = []; ?>
<?php $__slots4321e179d68669076ae438cbfc240025 = []; ?>
<?php $__blaze->pushData($__data4321e179d68669076ae438cbfc240025); ?>
<?php ob_start(); ?>
                    <?php if (!function_exists('_ef3b8deee77b1e2e2c680f866ab397ee')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/columns.blade.php'); } ?>
<?php if (isset($__slotsef3b8deee77b1e2e2c680f866ab397ee)) { $__slotsStackef3b8deee77b1e2e2c680f866ab397ee[] = $__slotsef3b8deee77b1e2e2c680f866ab397ee; } ?>
<?php if (isset($__dataef3b8deee77b1e2e2c680f866ab397ee)) { $__dataStackef3b8deee77b1e2e2c680f866ab397ee[] = $__dataef3b8deee77b1e2e2c680f866ab397ee; } ?>
<?php $__dataef3b8deee77b1e2e2c680f866ab397ee = []; ?>
<?php $__slotsef3b8deee77b1e2e2c680f866ab397ee = []; ?>
<?php $__blaze->pushData($__dataef3b8deee77b1e2e2c680f866ab397ee); ?>
<?php ob_start(); ?>
                        <?php if (!function_exists('_233710e97d739dc52d63341b248507d1')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/column.blade.php'); } ?>
<?php if (isset($__slots233710e97d739dc52d63341b248507d1)) { $__slotsStack233710e97d739dc52d63341b248507d1[] = $__slots233710e97d739dc52d63341b248507d1; } ?>
<?php if (isset($__data233710e97d739dc52d63341b248507d1)) { $__dataStack233710e97d739dc52d63341b248507d1[] = $__data233710e97d739dc52d63341b248507d1; } ?>
<?php $__data233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__slots233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__blaze->pushData($__data233710e97d739dc52d63341b248507d1); ?>
<?php ob_start(); ?>Description<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots233710e97d739dc52d63341b248507d1); ?>
<?php _233710e97d739dc52d63341b248507d1($__blaze, $__data233710e97d739dc52d63341b248507d1, [], $__slots233710e97d739dc52d63341b248507d1, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack233710e97d739dc52d63341b248507d1)) { $__slots233710e97d739dc52d63341b248507d1 = array_pop($__slotsStack233710e97d739dc52d63341b248507d1); } ?>
<?php if (! empty($__dataStack233710e97d739dc52d63341b248507d1)) { $__data233710e97d739dc52d63341b248507d1 = array_pop($__dataStack233710e97d739dc52d63341b248507d1); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_233710e97d739dc52d63341b248507d1')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/column.blade.php'); } ?>
<?php if (isset($__slots233710e97d739dc52d63341b248507d1)) { $__slotsStack233710e97d739dc52d63341b248507d1[] = $__slots233710e97d739dc52d63341b248507d1; } ?>
<?php if (isset($__data233710e97d739dc52d63341b248507d1)) { $__dataStack233710e97d739dc52d63341b248507d1[] = $__data233710e97d739dc52d63341b248507d1; } ?>
<?php $__data233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__slots233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__blaze->pushData($__data233710e97d739dc52d63341b248507d1); ?>
<?php ob_start(); ?>Department<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots233710e97d739dc52d63341b248507d1); ?>
<?php _233710e97d739dc52d63341b248507d1($__blaze, $__data233710e97d739dc52d63341b248507d1, [], $__slots233710e97d739dc52d63341b248507d1, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack233710e97d739dc52d63341b248507d1)) { $__slots233710e97d739dc52d63341b248507d1 = array_pop($__slotsStack233710e97d739dc52d63341b248507d1); } ?>
<?php if (! empty($__dataStack233710e97d739dc52d63341b248507d1)) { $__data233710e97d739dc52d63341b248507d1 = array_pop($__dataStack233710e97d739dc52d63341b248507d1); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_233710e97d739dc52d63341b248507d1')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/column.blade.php'); } ?>
<?php if (isset($__slots233710e97d739dc52d63341b248507d1)) { $__slotsStack233710e97d739dc52d63341b248507d1[] = $__slots233710e97d739dc52d63341b248507d1; } ?>
<?php if (isset($__data233710e97d739dc52d63341b248507d1)) { $__dataStack233710e97d739dc52d63341b248507d1[] = $__data233710e97d739dc52d63341b248507d1; } ?>
<?php $__data233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__slots233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__blaze->pushData($__data233710e97d739dc52d63341b248507d1); ?>
<?php ob_start(); ?>Status<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots233710e97d739dc52d63341b248507d1); ?>
<?php _233710e97d739dc52d63341b248507d1($__blaze, $__data233710e97d739dc52d63341b248507d1, [], $__slots233710e97d739dc52d63341b248507d1, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack233710e97d739dc52d63341b248507d1)) { $__slots233710e97d739dc52d63341b248507d1 = array_pop($__slotsStack233710e97d739dc52d63341b248507d1); } ?>
<?php if (! empty($__dataStack233710e97d739dc52d63341b248507d1)) { $__data233710e97d739dc52d63341b248507d1 = array_pop($__dataStack233710e97d739dc52d63341b248507d1); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_233710e97d739dc52d63341b248507d1')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/column.blade.php'); } ?>
<?php if (isset($__slots233710e97d739dc52d63341b248507d1)) { $__slotsStack233710e97d739dc52d63341b248507d1[] = $__slots233710e97d739dc52d63341b248507d1; } ?>
<?php if (isset($__data233710e97d739dc52d63341b248507d1)) { $__dataStack233710e97d739dc52d63341b248507d1[] = $__data233710e97d739dc52d63341b248507d1; } ?>
<?php $__data233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__slots233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__blaze->pushData($__data233710e97d739dc52d63341b248507d1); ?>
<?php ob_start(); ?>Due Date<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots233710e97d739dc52d63341b248507d1); ?>
<?php _233710e97d739dc52d63341b248507d1($__blaze, $__data233710e97d739dc52d63341b248507d1, [], $__slots233710e97d739dc52d63341b248507d1, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack233710e97d739dc52d63341b248507d1)) { $__slots233710e97d739dc52d63341b248507d1 = array_pop($__slotsStack233710e97d739dc52d63341b248507d1); } ?>
<?php if (! empty($__dataStack233710e97d739dc52d63341b248507d1)) { $__data233710e97d739dc52d63341b248507d1 = array_pop($__dataStack233710e97d739dc52d63341b248507d1); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_233710e97d739dc52d63341b248507d1')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/column.blade.php'); } ?>
<?php if (isset($__slots233710e97d739dc52d63341b248507d1)) { $__slotsStack233710e97d739dc52d63341b248507d1[] = $__slots233710e97d739dc52d63341b248507d1; } ?>
<?php if (isset($__data233710e97d739dc52d63341b248507d1)) { $__dataStack233710e97d739dc52d63341b248507d1[] = $__data233710e97d739dc52d63341b248507d1; } ?>
<?php $__data233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__slots233710e97d739dc52d63341b248507d1 = []; ?>
<?php $__blaze->pushData($__data233710e97d739dc52d63341b248507d1); ?>
<?php ob_start(); ?>Created<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots233710e97d739dc52d63341b248507d1); ?>
<?php _233710e97d739dc52d63341b248507d1($__blaze, $__data233710e97d739dc52d63341b248507d1, [], $__slots233710e97d739dc52d63341b248507d1, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack233710e97d739dc52d63341b248507d1)) { $__slots233710e97d739dc52d63341b248507d1 = array_pop($__slotsStack233710e97d739dc52d63341b248507d1); } ?>
<?php if (! empty($__dataStack233710e97d739dc52d63341b248507d1)) { $__data233710e97d739dc52d63341b248507d1 = array_pop($__dataStack233710e97d739dc52d63341b248507d1); } ?>
<?php $__blaze->popData(); ?>
                    <?php $__slotsef3b8deee77b1e2e2c680f866ab397ee['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsef3b8deee77b1e2e2c680f866ab397ee); ?>
<?php _ef3b8deee77b1e2e2c680f866ab397ee($__blaze, $__dataef3b8deee77b1e2e2c680f866ab397ee, [], $__slotsef3b8deee77b1e2e2c680f866ab397ee, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackef3b8deee77b1e2e2c680f866ab397ee)) { $__slotsef3b8deee77b1e2e2c680f866ab397ee = array_pop($__slotsStackef3b8deee77b1e2e2c680f866ab397ee); } ?>
<?php if (! empty($__dataStackef3b8deee77b1e2e2c680f866ab397ee)) { $__dataef3b8deee77b1e2e2c680f866ab397ee = array_pop($__dataStackef3b8deee77b1e2e2c680f866ab397ee); } ?>
<?php $__blaze->popData(); ?>

                    <?php if (!function_exists('_763c5aa275f387e3000a13886c42e0f3')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/rows.blade.php'); } ?>
<?php if (isset($__slots763c5aa275f387e3000a13886c42e0f3)) { $__slotsStack763c5aa275f387e3000a13886c42e0f3[] = $__slots763c5aa275f387e3000a13886c42e0f3; } ?>
<?php if (isset($__data763c5aa275f387e3000a13886c42e0f3)) { $__dataStack763c5aa275f387e3000a13886c42e0f3[] = $__data763c5aa275f387e3000a13886c42e0f3; } ?>
<?php $__data763c5aa275f387e3000a13886c42e0f3 = []; ?>
<?php $__slots763c5aa275f387e3000a13886c42e0f3 = []; ?>
<?php $__blaze->pushData($__data763c5aa275f387e3000a13886c42e0f3); ?>
<?php ob_start(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentSubmissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php if (!function_exists('_a2f75f8dd4780c0cbcdbf94cd0ddf603')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/row.blade.php'); } ?>
<?php if (isset($__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__slotsStacka2f75f8dd4780c0cbcdbf94cd0ddf603[] = $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603; } ?>
<?php if (isset($__dataa2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__dataStacka2f75f8dd4780c0cbcdbf94cd0ddf603[] = $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603; } ?>
<?php $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603 = []; ?>
<?php $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603 = []; ?>
<?php $__blaze->pushData($__dataa2f75f8dd4780c0cbcdbf94cd0ddf603); ?>
<?php ob_start(); ?>
                                <?php if (!function_exists('_f505acc67734011012a95c5eab25900e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/cell.blade.php'); } ?>
<?php if (isset($__slotsf505acc67734011012a95c5eab25900e)) { $__slotsStackf505acc67734011012a95c5eab25900e[] = $__slotsf505acc67734011012a95c5eab25900e; } ?>
<?php if (isset($__dataf505acc67734011012a95c5eab25900e)) { $__dataStackf505acc67734011012a95c5eab25900e[] = $__dataf505acc67734011012a95c5eab25900e; } ?>
<?php $__dataf505acc67734011012a95c5eab25900e = []; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?>
                                    <div>
                                        <div class="font-medium"><?php echo e($submission->description); ?></div>
                                        <div class="text-xs text-zinc-500">Rev: <?php echo e($submission->revision); ?></div>
                                    </div>
                                <?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, [], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf505acc67734011012a95c5eab25900e)) { $__slotsf505acc67734011012a95c5eab25900e = array_pop($__slotsStackf505acc67734011012a95c5eab25900e); } ?>
<?php if (! empty($__dataStackf505acc67734011012a95c5eab25900e)) { $__dataf505acc67734011012a95c5eab25900e = array_pop($__dataStackf505acc67734011012a95c5eab25900e); } ?>
<?php $__blaze->popData(); ?>
                                <?php if (!function_exists('_f505acc67734011012a95c5eab25900e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/cell.blade.php'); } ?>
<?php if (isset($__slotsf505acc67734011012a95c5eab25900e)) { $__slotsStackf505acc67734011012a95c5eab25900e[] = $__slotsf505acc67734011012a95c5eab25900e; } ?>
<?php if (isset($__dataf505acc67734011012a95c5eab25900e)) { $__dataStackf505acc67734011012a95c5eab25900e[] = $__dataf505acc67734011012a95c5eab25900e; } ?>
<?php $__dataf505acc67734011012a95c5eab25900e = []; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?><?php echo e($submission->department->dept_name ?? 'N/A'); ?><?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, [], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf505acc67734011012a95c5eab25900e)) { $__slotsf505acc67734011012a95c5eab25900e = array_pop($__slotsStackf505acc67734011012a95c5eab25900e); } ?>
<?php if (! empty($__dataStackf505acc67734011012a95c5eab25900e)) { $__dataf505acc67734011012a95c5eab25900e = array_pop($__dataStackf505acc67734011012a95c5eab25900e); } ?>
<?php $__blaze->popData(); ?>
                                <?php if (!function_exists('_f505acc67734011012a95c5eab25900e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/cell.blade.php'); } ?>
<?php if (isset($__slotsf505acc67734011012a95c5eab25900e)) { $__slotsStackf505acc67734011012a95c5eab25900e[] = $__slotsf505acc67734011012a95c5eab25900e; } ?>
<?php if (isset($__dataf505acc67734011012a95c5eab25900e)) { $__dataStackf505acc67734011012a95c5eab25900e[] = $__dataf505acc67734011012a95c5eab25900e; } ?>
<?php $__dataf505acc67734011012a95c5eab25900e = []; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?>
                                    <div class="flex gap-1">
                                        <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => e($submission->status === 'Waiting Received' ? 'yellow' : ($submission->status === 'Received' ? 'blue' : ($submission->status === 'Completed' ? 'green' : 'red'))),'size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>
                                            <?php echo e($submission->status); ?>

                                        <?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => $__data7477cdf3e599b95879e647f1be0a7b24['color'], 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($submission->status_distribute === 'Distributed'): ?>
                                            <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'purple','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Distributed<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'purple', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, [], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf505acc67734011012a95c5eab25900e)) { $__slotsf505acc67734011012a95c5eab25900e = array_pop($__slotsStackf505acc67734011012a95c5eab25900e); } ?>
<?php if (! empty($__dataStackf505acc67734011012a95c5eab25900e)) { $__dataf505acc67734011012a95c5eab25900e = array_pop($__dataStackf505acc67734011012a95c5eab25900e); } ?>
<?php $__blaze->popData(); ?>
                                <?php if (!function_exists('_f505acc67734011012a95c5eab25900e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/cell.blade.php'); } ?>
<?php if (isset($__slotsf505acc67734011012a95c5eab25900e)) { $__slotsStackf505acc67734011012a95c5eab25900e[] = $__slotsf505acc67734011012a95c5eab25900e; } ?>
<?php if (isset($__dataf505acc67734011012a95c5eab25900e)) { $__dataStackf505acc67734011012a95c5eab25900e[] = $__dataf505acc67734011012a95c5eab25900e; } ?>
<?php $__dataf505acc67734011012a95c5eab25900e = []; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($submission->due_date): ?>
                                        <span class="<?php echo e($submission->due_date->isPast() && $submission->status === 'Waiting Received' ? 'text-red-600 dark:text-red-400 font-medium' : ''); ?>">
                                            <?php echo e($submission->due_date->format('d M Y')); ?>

                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, [], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf505acc67734011012a95c5eab25900e)) { $__slotsf505acc67734011012a95c5eab25900e = array_pop($__slotsStackf505acc67734011012a95c5eab25900e); } ?>
<?php if (! empty($__dataStackf505acc67734011012a95c5eab25900e)) { $__dataf505acc67734011012a95c5eab25900e = array_pop($__dataStackf505acc67734011012a95c5eab25900e); } ?>
<?php $__blaze->popData(); ?>
                                <?php if (!function_exists('_f505acc67734011012a95c5eab25900e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/cell.blade.php'); } ?>
<?php if (isset($__slotsf505acc67734011012a95c5eab25900e)) { $__slotsStackf505acc67734011012a95c5eab25900e[] = $__slotsf505acc67734011012a95c5eab25900e; } ?>
<?php if (isset($__dataf505acc67734011012a95c5eab25900e)) { $__dataStackf505acc67734011012a95c5eab25900e[] = $__dataf505acc67734011012a95c5eab25900e; } ?>
<?php $__dataf505acc67734011012a95c5eab25900e = []; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?>
                                    <span class="text-sm"><?php echo e($submission->created_at->format('d M Y')); ?></span>
                                    <span class="text-xs text-zinc-500 block"><?php echo e($submission->created_at->diffForHumans()); ?></span>
                                <?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, [], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf505acc67734011012a95c5eab25900e)) { $__slotsf505acc67734011012a95c5eab25900e = array_pop($__slotsStackf505acc67734011012a95c5eab25900e); } ?>
<?php if (! empty($__dataStackf505acc67734011012a95c5eab25900e)) { $__dataf505acc67734011012a95c5eab25900e = array_pop($__dataStackf505acc67734011012a95c5eab25900e); } ?>
<?php $__blaze->popData(); ?>
                            <?php $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603); ?>
<?php _a2f75f8dd4780c0cbcdbf94cd0ddf603($__blaze, $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603, [], $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacka2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603 = array_pop($__slotsStacka2f75f8dd4780c0cbcdbf94cd0ddf603); } ?>
<?php if (! empty($__dataStacka2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603 = array_pop($__dataStacka2f75f8dd4780c0cbcdbf94cd0ddf603); } ?>
<?php $__blaze->popData(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php if (!function_exists('_a2f75f8dd4780c0cbcdbf94cd0ddf603')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/row.blade.php'); } ?>
<?php if (isset($__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__slotsStacka2f75f8dd4780c0cbcdbf94cd0ddf603[] = $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603; } ?>
<?php if (isset($__dataa2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__dataStacka2f75f8dd4780c0cbcdbf94cd0ddf603[] = $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603; } ?>
<?php $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603 = []; ?>
<?php $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603 = []; ?>
<?php $__blaze->pushData($__dataa2f75f8dd4780c0cbcdbf94cd0ddf603); ?>
<?php ob_start(); ?>
                                <?php if (!function_exists('_f505acc67734011012a95c5eab25900e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/table/cell.blade.php'); } ?>
<?php if (isset($__slotsf505acc67734011012a95c5eab25900e)) { $__slotsStackf505acc67734011012a95c5eab25900e[] = $__slotsf505acc67734011012a95c5eab25900e; } ?>
<?php if (isset($__dataf505acc67734011012a95c5eab25900e)) { $__dataStackf505acc67734011012a95c5eab25900e[] = $__dataf505acc67734011012a95c5eab25900e; } ?>
<?php $__dataf505acc67734011012a95c5eab25900e = ['colspan' => '6','class' => 'text-center py-12']; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?>
                                    <div class="flex flex-col items-center gap-3">
                                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'document-text', 'class' => 'w-12 h-12 text-zinc-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'document-text','class' => 'w-12 h-12 text-zinc-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'document-text', 'class' => 'w-12 h-12 text-zinc-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg','class' => 'text-zinc-400']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>No submissions yet<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg', 'class' => 'text-zinc-400'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                                        <?php if (!function_exists('_8dcc434e753486731ee4e52602c5a84f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/subheading.blade.php'); } ?>
<?php if (isset($__slots8dcc434e753486731ee4e52602c5a84f)) { $__slotsStack8dcc434e753486731ee4e52602c5a84f[] = $__slots8dcc434e753486731ee4e52602c5a84f; } ?>
<?php if (isset($__data8dcc434e753486731ee4e52602c5a84f)) { $__dataStack8dcc434e753486731ee4e52602c5a84f[] = $__data8dcc434e753486731ee4e52602c5a84f; } ?>
<?php $__data8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__slots8dcc434e753486731ee4e52602c5a84f = []; ?>
<?php $__blaze->pushData($__data8dcc434e753486731ee4e52602c5a84f); ?>
<?php ob_start(); ?>Get started by creating a new submission<?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create submissions')): ?>
                                            <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['wire:click' => 'goToCreate','size' => 'sm','variant' => 'primary','class' => 'mt-2']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                                                Create Your First Submission
                                            <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['wire:click' => 'goToCreate', 'size' => 'sm', 'variant' => 'primary', 'class' => 'mt-2'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>
                                        <?php endif; ?>
                                    </div>
                                <?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, ['colspan' => '6', 'class' => 'text-center py-12'], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf505acc67734011012a95c5eab25900e)) { $__slotsf505acc67734011012a95c5eab25900e = array_pop($__slotsStackf505acc67734011012a95c5eab25900e); } ?>
<?php if (! empty($__dataStackf505acc67734011012a95c5eab25900e)) { $__dataf505acc67734011012a95c5eab25900e = array_pop($__dataStackf505acc67734011012a95c5eab25900e); } ?>
<?php $__blaze->popData(); ?>
                            <?php $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603); ?>
<?php _a2f75f8dd4780c0cbcdbf94cd0ddf603($__blaze, $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603, [], $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacka2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__slotsa2f75f8dd4780c0cbcdbf94cd0ddf603 = array_pop($__slotsStacka2f75f8dd4780c0cbcdbf94cd0ddf603); } ?>
<?php if (! empty($__dataStacka2f75f8dd4780c0cbcdbf94cd0ddf603)) { $__dataa2f75f8dd4780c0cbcdbf94cd0ddf603 = array_pop($__dataStacka2f75f8dd4780c0cbcdbf94cd0ddf603); } ?>
<?php $__blaze->popData(); ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php $__slots763c5aa275f387e3000a13886c42e0f3['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots763c5aa275f387e3000a13886c42e0f3); ?>
<?php _763c5aa275f387e3000a13886c42e0f3($__blaze, $__data763c5aa275f387e3000a13886c42e0f3, [], $__slots763c5aa275f387e3000a13886c42e0f3, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack763c5aa275f387e3000a13886c42e0f3)) { $__slots763c5aa275f387e3000a13886c42e0f3 = array_pop($__slotsStack763c5aa275f387e3000a13886c42e0f3); } ?>
<?php if (! empty($__dataStack763c5aa275f387e3000a13886c42e0f3)) { $__data763c5aa275f387e3000a13886c42e0f3 = array_pop($__dataStack763c5aa275f387e3000a13886c42e0f3); } ?>
<?php $__blaze->popData(); ?>
                <?php $__slots4321e179d68669076ae438cbfc240025['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4321e179d68669076ae438cbfc240025); ?>
<?php _4321e179d68669076ae438cbfc240025($__blaze, $__data4321e179d68669076ae438cbfc240025, [], $__slots4321e179d68669076ae438cbfc240025, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4321e179d68669076ae438cbfc240025)) { $__slots4321e179d68669076ae438cbfc240025 = array_pop($__slotsStack4321e179d68669076ae438cbfc240025); } ?>
<?php if (! empty($__dataStack4321e179d68669076ae438cbfc240025)) { $__data4321e179d68669076ae438cbfc240025 = array_pop($__dataStack4321e179d68669076ae438cbfc240025); } ?>
<?php $__blaze->popData(); ?>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $attributes = $__attributesOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $component = $__componentOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__componentOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/home/dcc_dashboard.blade.php ENDPATH**/ ?>