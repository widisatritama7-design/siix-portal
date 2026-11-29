<?php # [BlazeVersion]:{v3} ?>
<?php if (isset($component)) { $__componentOriginal81a506f898233b9e7d58286e6bea3c18 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81a506f898233b9e7d58286e6bea3c18 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app','data' => ['title' => __('ESD Dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('ESD Dashboard'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="flex h-full w-full flex-1 flex-col gap-0 sm:gap-4 rounded-xl p-1 sm:p-2 pt-0 sm:pt-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold text-zinc-800 dark:text-white">ESD Dashboard</h1>
                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'yellow','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Electrostatic Discharge<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'yellow', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                </div>
                <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">
                    Monitor and track measurement progress, targets, and achievements
                </p>
            </div>
        </div>

        <!-- ========== STATS CARDS (dihitung) ========== -->
        <?php
            $now = Carbon\Carbon::now();
            $currentYear = $now->year;
            
            $actualCountStats = App\Models\ESD\Activity\ViewAllMeasurement::whereYear('created_at', $currentYear)->count();
            $targetCountStats = App\Models\ESD\Activity\ViewAllMeasurement::whereYear('next_date', $currentYear)->count();
            $actualProgressStats = $targetCountStats > 0 ? round(($actualCountStats / $targetCountStats) * 100, 2) : 0;
            $percentageStats = $actualProgressStats;
            
            // Trend
            $lastYearActual = App\Models\ESD\Activity\ViewAllMeasurement::whereYear('created_at', $currentYear - 1)->count();
            $trendStats = $lastYearActual > 0 ? round((($actualCountStats - $lastYearActual) / $lastYearActual) * 100, 2) : 0;
            
            // Define available months globally
            $availableMonths = [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
            ];
        ?>

        <!-- ========== ROW: YEARLY CHART (70%) + STATS VERTICAL (30%) ========== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            
            <!-- YEARLY CHART - 70% -->
            <?php
                $yearlySelectedYear = request()->get('yearly_year', $currentYear);
                
                $yearlyMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                $yearlyPercentages = [];
                
                for ($m = 1; $m <= 12; $m++) {
                    $monthlyActual = App\Models\ESD\Activity\ViewAllMeasurement::whereYear('created_at', $yearlySelectedYear)
                        ->whereMonth('created_at', $m)
                        ->distinct('id_table')
                        ->count('id_table');
                        
                    $monthlyTarget = App\Models\ESD\Activity\ViewAllMeasurement::whereYear('next_date', $yearlySelectedYear)
                        ->whereMonth('next_date', $m)
                        ->distinct('id_table')
                        ->count('id_table');
                        
                    if ($monthlyTarget > 0) {
                        $yearlyPercentages[] = round(($monthlyActual / $monthlyTarget) * 100);
                    } else {
                        $yearlyPercentages[] = 0;
                    }
                }
                
                $maxYearly = 100;
                $availableYears = App\Models\ESD\Activity\ViewAllMeasurement::selectRaw('YEAR(created_at) as year')
                    ->union(App\Models\ESD\Activity\ViewAllMeasurement::selectRaw('YEAR(next_date) as year'))
                    ->distinct()
                    ->orderBy('year', 'desc')
                    ->pluck('year');
                    
                if ($availableYears->isEmpty()) {
                    $availableYears = collect([$currentYear]);
                }
            ?>

            <div class="lg:col-span-8">
                <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-4 sm:p-6 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                        <div>
                            <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Progress Percentage By Month<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?>Monthly achievement breakdown for <?php echo e($yearlySelectedYear); ?><?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                        </div>
                        <form method="GET" class="flex items-center gap-2">
                            <input type="hidden" name="weekly_custom_start" value="<?php echo e(request()->get('weekly_custom_start', '')); ?>">
                            <input type="hidden" name="weekly_custom_end" value="<?php echo e(request()->get('weekly_custom_end', '')); ?>">
                            <input type="hidden" name="monthly_start_date" value="<?php echo e(request()->get('monthly_start_date', $now->copy()->startOfWeek(Carbon\Carbon::SUNDAY)->toDateString())); ?>">
                            <input type="hidden" name="monthly_end_date" value="<?php echo e(request()->get('monthly_end_date', $now->copy()->endOfWeek(Carbon\Carbon::SATURDAY)->toDateString())); ?>">
                            <select name="yearly_year" onchange="this.form.submit()" class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yearOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($yearOption); ?>" <?php echo e($yearlySelectedYear == $yearOption ? 'selected' : ''); ?>>
                                        <?php echo e($yearOption); ?>

                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </form>
                    </div>
                    
                    <div class="mt-2">
                        <div class="flex items-end justify-between h-65 w-full">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $yearlyMonths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $percentage = $yearlyPercentages[$index];
                                    $barHeight = ($percentage / $maxYearly) * 120;
                                ?>
                                <div class="flex flex-col items-center flex-1">
                                    <div class="relative flex flex-col items-center w-full">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($percentage > 0): ?>
                                            <span class="text-xs font-semibold text-purple-600 dark:text-purple-400 mb-1">
                                                <?php echo e($percentage); ?>%
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="bg-gradient-to-t from-purple-500 to-purple-600 rounded-full transition-all duration-300 hover:opacity-80 mx-auto" 
                                            style="height: <?php echo e($barHeight); ?>px; width: 60%;">
                                        </div>
                                    </div>
                                    <span class="text-xs text-zinc-500 mt-2 font-medium"><?php echo e($month); ?></span>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        
                        <div class="flex justify-center gap-4 pt-3 mt-3 border-t border-zinc-200 dark:border-zinc-700">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-purple-500 rounded-full"></div>
                                <span class="text-xs text-zinc-600 dark:text-zinc-400">Achievement Percentage</span>
                            </div>
                        </div>
                    </div>
                <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-4 sm:p-6 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
            </div>

            <!-- STATS CARDS VERTICAL - 30% -->
            <div class="lg:col-span-4">
                <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-4 shadow-lg hover:shadow-xl transition-shadow duration-300 bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-700 h-full']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="text-center">
                                <div class="flex items-center justify-center gap-2 mb-1">
                                    <div class="p-1.5 bg-blue-100 dark:bg-blue-900 rounded-lg">
                                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'flag', 'class' => 'w-4 h-4 text-blue-600 dark:text-blue-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'flag','class' => 'w-4 h-4 text-blue-600 dark:text-blue-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'flag', 'class' => 'w-4 h-4 text-blue-600 dark:text-blue-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                    </div>
                                    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-blue-600 dark:text-blue-400']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Target<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-blue-600 dark:text-blue-400'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                                </div>
                                <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'text-blue-700 dark:text-blue-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e(number_format($targetCountStats)); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'text-blue-700 dark:text-blue-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            </div>

                            <div class="text-center">
                                <div class="flex items-center justify-center gap-2 mb-1">
                                    <div class="p-1.5 bg-green-100 dark:bg-green-900 rounded-lg">
                                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'check-circle', 'class' => 'w-4 h-4 text-green-600 dark:text-green-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'check-circle','class' => 'w-4 h-4 text-green-600 dark:text-green-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'check-circle', 'class' => 'w-4 h-4 text-green-600 dark:text-green-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                    </div>
                                    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-green-600 dark:text-green-400']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Actual<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-green-600 dark:text-green-400'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                                </div>
                                <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'text-green-700 dark:text-green-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e(number_format($actualCountStats)); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'text-green-700 dark:text-green-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            </div>
                        </div>

                        <div class="border-t border-zinc-200 dark:border-zinc-700"></div>

                        <!-- Achievement - Speedometer Gauge dengan Animasi -->
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <div class="p-1.5 bg-purple-100 dark:bg-purple-900 rounded-lg">
                                    <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'chart-bar', 'class' => 'w-4 h-4 text-purple-600 dark:text-purple-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'chart-bar','class' => 'w-4 h-4 text-purple-600 dark:text-purple-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'chart-bar', 'class' => 'w-4 h-4 text-purple-600 dark:text-purple-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                </div>
                                <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-purple-600 dark:text-purple-400']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Achievement<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-purple-600 dark:text-purple-400'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            </div>
                            
                            <div class="relative w-48 h-24 mx-auto achievement-gauge" data-percentage="<?php echo e($percentageStats); ?>">
                                <svg class="w-full h-full" viewBox="0 0 200 100">
                                    <!-- Background arc -->
                                    <path d="M 20 90 A 80 80 0 0 1 180 90" fill="none" stroke="#e5e7eb" stroke-width="12" stroke-linecap="round" />
                                    <!-- Colored arc -->
                                    <path class="achievement-arc" d="M 20 90 A 80 80 0 0 1 180 90" fill="none" stroke="#8b5cf6" stroke-width="12" stroke-linecap="round" stroke-dasharray="0 251" />
                                    <!-- Jarum mulai dari -90° (paling kiri) SAMA SEPERTI WEEKLY -->
                                    <line class="achievement-needle" x1="100" y1="85" x2="100" y2="25" stroke="#4b5563" stroke-width="2.5" stroke-linecap="round" transform="rotate(-90, 100, 85)" />
                                    <circle cx="100" cy="85" r="5" fill="#8b5cf6" stroke="#fff" stroke-width="1.5" />
                                </svg>
                            </div>
                            
                            <div class="text-center mt-2">
                                <span class="text-2xl font-bold text-purple-700 dark:text-purple-300 achievement-percentage">0%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-t border-zinc-200 dark:border-zinc-700 mt-4"></div>
                    
                    <div class="mt-6 flex items-center justify-center">
                        <div class="flex flex-col items-center justify-center pr-4 gap-1">
                            <span class="text-sm font-semibold text-purple-600 dark:text-purple-400"><?php echo e($now->format('M')); ?></span>
                            <span class="text-2xl font-bold text-purple-700 dark:text-purple-300"><?php echo e($now->format('d')); ?></span>
                        </div>
                        <div class="w-px h-12 bg-purple-300 dark:bg-purple-700 mx-3"></div>
                        <div class="flex items-center pl-3">
                            <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'purple','size' => 'lg','class' => 'text-xl px-5 py-3 font-bold']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?><?php echo e($now->format('Y')); ?><?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'purple', 'size' => 'lg', 'class' => 'text-xl px-5 py-3 font-bold'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                        </div>
                    </div>
                <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-4 shadow-lg hover:shadow-xl transition-shadow duration-300 bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-700 h-full'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
            </div>
        </div>

        <!-- WEEKLY CHART WITH CUSTOM DATE RANGE - FULL WIDTH -->  
        <?php
            // Check if using custom date range or preset week
            $useCustomRange = request()->has('weekly_custom_start') && request()->has('weekly_custom_end') && 
                              request()->get('weekly_custom_start') && request()->get('weekly_custom_end');
            
            // Define available months if not already defined
            if (!isset($availableMonths)) {
                $availableMonths = [
                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
                ];
            }
            
            if ($useCustomRange) {
                // Gunakan tanggal persis dari input user
                $customStartDate = Carbon\Carbon::parse(request()->get('weekly_custom_start'));
                $customEndDate = Carbon\Carbon::parse(request()->get('weekly_custom_end'));
                
                // Gunakan tanggal yang sama persis untuk query (tanpa modifikasi startOfWeek/endOfWeek)
                $queryStartDate = $customStartDate->copy()->startOfDay();
                $queryEndDate = $customEndDate->copy()->endOfDay();
                
                // Ambil SEMUA measurement types yang ada di database
                $allMeasurementTypes = App\Models\ESD\Activity\ViewAllMeasurement::select('measurement_type')
                    ->distinct()
                    ->pluck('measurement_type');
                
                $totalTarget = 0;
                $totalActual = 0;
                
                // Detail untuk debugging (opsional, bisa dihapus)
                $details = [];
                
                foreach ($allMeasurementTypes as $type) {
                    // Hitung actual (created_at dalam range)
                    $actual = App\Models\ESD\Activity\ViewAllMeasurement::where('measurement_type', $type)
                        ->whereBetween('created_at', [$queryStartDate, $queryEndDate])
                        ->distinct('id_table')
                        ->count('id_table');
                    
                    // Hitung target (next_date dalam range)
                    $target = App\Models\ESD\Activity\ViewAllMeasurement::where('measurement_type', $type)
                        ->whereBetween('next_date', [$queryStartDate, $queryEndDate])
                        ->distinct('id_table')
                        ->count('id_table');
                    
                    $totalTarget += $target;
                    $totalActual += $actual;
                    
                    $details[$type] = ['target' => $target, 'actual' => $actual];
                }
                
                $customPercentage = $totalTarget > 0 ? round(($totalActual / $totalTarget) * 100, 2) : 0;
                $displayTitle = 'Custom Date Range: ' . $customStartDate->format('M d, Y') . ' - ' . $customEndDate->format('M d, Y');
                $weeklySelectedYear = $customStartDate->year;
                $weeklySelectedMonth = $customStartDate->month;
                
                // Set flag untuk mode custom
                $isCustomMode = true;
            } else {
                // Use preset month/year selection - show multiple weeks
                $weeklySelectedYear = request()->get('weekly_year', $currentYear);
                $weeklySelectedMonth = request()->get('weekly_month', $now->month);
                
                $weeklyStartOfMonth = Carbon\Carbon::create($weeklySelectedYear, $weeklySelectedMonth, 1)->startOfMonth();
                $weeklyEndOfMonth = Carbon\Carbon::create($weeklySelectedYear, $weeklySelectedMonth, 1)->endOfMonth();

                $weeklyWeeks = [];
                $weeklyCurrentWeekStart = $weeklyStartOfMonth->copy()->startOfWeek(Carbon\Carbon::SUNDAY);
                $weeklyWeekCounter = 1;

                while ($weeklyCurrentWeekStart <= $weeklyEndOfMonth) {
                    $weekStart = $weeklyCurrentWeekStart->copy();
                    $weekEnd = $weekStart->copy()->endOfWeek(Carbon\Carbon::SATURDAY);
                    $weeklyWeeks[] = [
                        'label' => 'Week ' . $weeklyWeekCounter,
                        'full_label' => 'Week ' . $weeklyWeekCounter . ' (' . $weekStart->format('M d') . ' - ' . $weekEnd->format('M d') . ')',
                        'start' => $weekStart,
                        'end' => $weekEnd,
                    ];
                    $weeklyCurrentWeekStart->addWeek();
                    $weeklyWeekCounter++;
                }
                
                // Calculate percentages for each week
                $weeklyPercentagesData = [];
                foreach ($weeklyWeeks as $week) {
                    $allMeasurements = App\Models\ESD\Activity\ViewAllMeasurement::select('measurement_type')
                        ->where(function($query) use ($week) {
                            $query->whereBetween('created_at', [$week['start'], $week['end']])
                                ->orWhereBetween('next_date', [$week['start'], $week['end']]);
                        })
                        ->distinct()
                        ->pluck('measurement_type');
                    
                    $totalTarget = 0;
                    $totalActual = 0;
                    
                    foreach ($allMeasurements as $type) {
                        $actual = App\Models\ESD\Activity\ViewAllMeasurement::where('measurement_type', $type)
                            ->whereBetween('created_at', [$week['start'], $week['end']])
                            ->distinct('id_table')
                            ->count('id_table');
                            
                        $target = App\Models\ESD\Activity\ViewAllMeasurement::where('measurement_type', $type)
                            ->whereBetween('next_date', [$week['start'], $week['end']])
                            ->distinct('id_table')
                            ->count('id_table');
                        
                        if ($target > 0) {
                            $totalTarget += $target;
                            $totalActual += $actual;
                        }
                    }
                    
                    if ($totalTarget > 0) {
                        $weeklyPercentagesData[] = round(($totalActual / $totalTarget) * 100, 2);
                    } else {
                        $weeklyPercentagesData[] = 0;
                    }
                }
                
                $displayTitle = $availableMonths[$weeklySelectedMonth] . ' ' . $weeklySelectedYear;
                $isCustomMode = false;
            }
            
            $weeklyItemsPerRow = 5;
            if (!$isCustomMode) {
                $weeklyRows = array_chunk($weeklyWeeks, $weeklyItemsPerRow);
                $weeklyPercentagesChunked = array_chunk($weeklyPercentagesData, $weeklyItemsPerRow);
            }
        ?>

        <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 shadow-lg hover:shadow-xl transition-shadow duration-300 mt-0']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                <div>
                    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Completion By <?php echo e($isCustomMode ? 'Date Range' : 'Week'); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?><?php echo e($displayTitle); ?><?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                </div>
                
                <form method="GET" class="flex flex-wrap items-center gap-2" id="weeklyFilterForm">
                    <input type="hidden" name="yearly_year" value="<?php echo e(request()->get('yearly_year', $currentYear)); ?>">
                    <input type="hidden" name="monthly_start_date" value="<?php echo e(request()->get('monthly_start_date', $now->copy()->startOfWeek(Carbon\Carbon::SUNDAY)->toDateString())); ?>">
                    <input type="hidden" name="monthly_end_date" value="<?php echo e(request()->get('monthly_end_date', $now->copy()->endOfWeek(Carbon\Carbon::SATURDAY)->toDateString())); ?>">
                    
                    <!-- Toggle between preset and custom -->
                    <div class="flex items-center gap-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="weekly_mode" value="preset" <?php echo e(!$useCustomRange ? 'checked' : ''); ?> onchange="toggleWeeklyMode('preset')" class="mr-1">
                            <span class="text-sm">Preset</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="weekly_mode" value="custom" <?php echo e($useCustomRange ? 'checked' : ''); ?> onchange="toggleWeeklyMode('custom')" class="mr-1">
                            <span class="text-sm">Custom Range</span>
                        </label>
                    </div>
                    
                    <!-- Preset Mode Controls -->
                    <div id="presetControls" style="<?php echo e($useCustomRange ? 'display: none;' : ''); ?>" class="flex items-center gap-2">
                        <select name="weekly_month" onchange="this.form.submit()" class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableMonths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monthNum => $monthName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($monthNum); ?>" <?php echo e((!$useCustomRange && $weeklySelectedMonth == $monthNum) ? 'selected' : ''); ?>><?php echo e($monthName); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <select name="weekly_year" onchange="this.form.submit()" class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yearOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($yearOption); ?>" <?php echo e((!$useCustomRange && $weeklySelectedYear == $yearOption) ? 'selected' : ''); ?>><?php echo e($yearOption); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    
                    <!-- Custom Range Controls -->
                    <div id="customControls" style="<?php echo e($useCustomRange ? '' : 'display: none;'); ?>" class="flex items-center gap-2">
                        <input type="date" name="weekly_custom_start" value="<?php echo e(request()->get('weekly_custom_start', $customStartDate ?? $now->copy()->startOfMonth()->toDateString())); ?>" 
                               class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-2 py-1">
                        <span class="text-zinc-500">to</span>
                        <input type="date" name="weekly_custom_end" value="<?php echo e(request()->get('weekly_custom_end', $customEndDate ?? $now->copy()->endOfMonth()->toDateString())); ?>" 
                               class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-2 py-1">
                        <button type="submit" class="text-sm bg-purple-600 hover:bg-purple-700 text-white rounded-lg px-3 py-1 transition-colors">Apply Range</button>
                    </div>
                </form>
            </div>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCustomMode): ?>
                <!-- TAMPILAN SINGLE GAUGE UNTUK CUSTOM RANGE -->
                <?php
                    $percentage = $customPercentage;
                    $percentageGauge = min($percentage, 100);
                    $badgeColor = $percentage > 100 ? 'emerald' : ($percentage >= 80 ? 'green' : ($percentage >= 60 ? 'yellow' : ($percentage >= 40 ? 'orange' : 'red')));
                    $gaugeColor = $percentage > 100 ? '#10b981' : ($percentage >= 80 ? '#22c55e' : ($percentage >= 60 ? '#eab308' : ($percentage >= 40 ? '#f97316' : '#ef4444')));
                ?>
                <div class="flex flex-col items-center justify-center py-8 gauge-container" data-actual-percentage="<?php echo e($percentage); ?>">
                    <div class="relative w-64 h-40 mx-auto">
                        <svg class="w-full h-full" viewBox="0 0 200 100">
                            <path d="M 30 85 A 70 70 0 0 1 170 85" fill="none" stroke="#e5e7eb" stroke-width="12" stroke-linecap="round" />
                            <path class="gauge-arc" d="M 30 85 A 70 70 0 0 1 170 85" fill="none" stroke="#22c55e" stroke-width="12" stroke-linecap="round" stroke-dasharray="0 220" />
                            <circle class="gauge-circle" cx="100" cy="85" r="7" fill="#22c55e" stroke="#fff" stroke-width="2" />
                            <line class="gauge-needle" x1="100" y1="85" x2="100" y2="30" stroke="#4b5563" stroke-width="3" stroke-linecap="round" transform="rotate(-90, 100, 85)" />
                        </svg>
                    </div>
                    
                    <div class="text-center mt-4">
                        <span class="text-4xl font-bold gauge-percentage" style="color: <?php echo e($gaugeColor); ?>">0%</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($percentage > 100): ?>
                            <span class="inline-flex ml-2 items-center rounded-full bg-emerald-100 dark:bg-emerald-900 px-2.5 py-0.5 text-sm font-medium text-emerald-700 dark:text-emerald-300">
                                +<?php echo e(number_format($percentage - 100, 1)); ?>%
                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    
                    <div class="text-center mt-3">
                        <span class="text-base font-semibold text-zinc-600 dark:text-zinc-400">
                            Total Achievement
                        </span>
                    </div>
                    
                    <div class="text-center mt-2">
                        <span class="text-sm text-zinc-500">
                            <?php echo e($customStartDate->format('M d, Y')); ?> - <?php echo e($customEndDate->format('M d, Y')); ?>

                        </span>
                    </div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($percentage > 100): ?>
                        <div class="text-center mt-2">
                            <span class="text-sm text-emerald-600 dark:text-emerald-400 font-medium">
                                <?php echo e($percentage); ?>% achieved (<?php echo e(number_format($totalActual)); ?> / <?php echo e(number_format($totalTarget)); ?>)
                            </span>
                        </div>
                    <?php else: ?>
                        <div class="text-center mt-2">
                            <span class="text-sm text-zinc-500">
                                <?php echo e(number_format($totalActual)); ?> of <?php echo e(number_format($totalTarget)); ?> completed
                            </span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php elseif(count($weeklyWeeks) > 0): ?>
                <!-- TAMPILAN MULTIPLE GAUGES UNTUK PRESET MODE -->
                <div class="flex flex-col items-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $weeklyRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIndex => $rowWeeks): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex w-full <?php echo e(!$loop->last ? 'mb-12 border-b border-zinc-100 dark:border-zinc-800 pb-10' : ''); ?>" style="justify-content: space-evenly;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rowWeeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $weekIndex => $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $percentage = $weeklyPercentagesChunked[$rowIndex][$weekIndex] ?? 0;
                                    $percentageGauge = min($percentage, 100);
                                    $badgeColor = $percentage > 100 ? 'emerald' : ($percentage >= 80 ? 'green' : ($percentage >= 60 ? 'yellow' : ($percentage >= 40 ? 'orange' : 'red')));
                                    $gaugeColor = $percentage > 100 ? '#10b981' : ($percentage >= 80 ? '#22c55e' : ($percentage >= 60 ? '#eab308' : ($percentage >= 40 ? '#f97316' : '#ef4444')));
                                ?>
                                <div class="flex flex-col items-center gauge-container" 
                                    style="flex: 1; max-width: 200px; min-width: 140px;" 
                                    data-actual-percentage="<?php echo e($percentage); ?>">
                                    
                                    <div class="relative w-40 h-28 mx-auto">
                                        <svg class="w-full h-full gauge-svg" viewBox="0 0 200 100">
                                            <path d="M 30 85 A 70 70 0 0 1 170 85" fill="none" stroke="#e5e7eb" stroke-width="10" stroke-linecap="round" />
                                            <path class="gauge-arc" d="M 30 85 A 70 70 0 0 1 170 85" fill="none" stroke="#22c55e" stroke-width="10" stroke-linecap="round" stroke-dasharray="0 220" />
                                            <circle class="gauge-circle" cx="100" cy="85" r="6" fill="#22c55e" stroke="#fff" stroke-width="2" />
                                            <line class="gauge-needle" x1="100" y1="85" x2="100" y2="35" stroke="#4b5563" stroke-width="3" stroke-linecap="round" transform="rotate(-90, 100, 85)" />
                                        </svg>
                                    </div>
                                    
                                    <div class="text-center mt-3">
                                        <span class="text-2xl font-bold gauge-percentage">0%</span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($percentage > 100): ?>
                                            <span class="gauge-badge inline-flex ml-1 items-center rounded-full bg-emerald-100 dark:bg-emerald-900 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                                                +<?php echo e(number_format($percentage - 100, 1)); ?>%
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    
                                    <div class="text-center mt-1">
                                        <span class="text-sm font-semibold text-zinc-600 dark:text-zinc-400"><?php echo e($week['label']); ?></span>
                                    </div>
                                    <div class="text-center mt-0.5">
                                        <span class="text-xs text-zinc-400"><?php echo e($week['start']->format('M d')); ?> - <?php echo e($week['end']->format('M d')); ?></span>
                                    </div>
                                    
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($percentage > 100): ?>
                                        <div class="text-center mt-1">
                                            <span class="text-xs text-emerald-600 dark:text-emerald-400 font-medium">
                                                <?php echo e($percentage); ?>% achieved
                                            </span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = count($rowWeeks); $i < $weeklyItemsPerRow; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div style="flex: 1; max-width: 200px; min-width: 140px;"></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="h-48 flex items-center justify-center">
                    <p class="text-zinc-500">No data available for the selected date range</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 shadow-lg hover:shadow-xl transition-shadow duration-300 mt-0'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

        <!-- MONTHLY CHART - FULL WIDTH -->
        <?php
            $monthlyStartDate = request()->get('monthly_start_date', $now->copy()->toDateString());
            $monthlyEndDate = request()->get('monthly_end_date', $now->copy()->toDateString());
            
            // HAPUS startOfWeek dan endOfWeek - gunakan tanggal persis
            $startDate = Carbon\Carbon::parse($monthlyStartDate)->startOfDay();
            $endDate = Carbon\Carbon::parse($monthlyEndDate)->endOfDay();
            
            // Filter jenis measurement yang akan ditampilkan
            $filterMode = request()->get('filter_mode', 'all');
            $selectedTypes = request()->get('selected_types', []);
            if (!is_array($selectedTypes)) {
                $selectedTypes = explode(',', $selectedTypes);
            }
            $exceptTypes = request()->get('except_types', []);
            if (!is_array($exceptTypes)) {
                $exceptTypes = explode(',', $exceptTypes);
            }
            
            $typeLabels = [
                'equipment_ground' => 'Equipment Ground', 'ionizer' => 'Ionizer', 'flooring' => 'Flooring',
                'garment' => 'Garment', 'ground_monitor_box' => 'Ground Monitor Box', 'jig' => 'Jig',
                'magazine' => 'Magazine', 'packaging' => 'Packaging', 'soldering' => 'Soldering',
                'worksurface' => 'Worksurface', 'insulatif_checks' => 'Insulatif', 'patrols' => 'Patrol',
                'shower_details' => 'Shower', 'wrist_straps' => 'Wrist Strap', 'glove' => 'Glove',
            ];
            
            $allExistingTypes = App\Models\ESD\Activity\ViewAllMeasurement::select('measurement_type')
                ->distinct()
                ->pluck('measurement_type')
                ->toArray();
            
            $allTypesList = array_keys($typeLabels);
            $allTypes = array_unique(array_merge($allExistingTypes, $allTypesList));
            sort($allTypes);
            
            // Terapkan filter berdasarkan mode
            $filteredTypes = $allTypes;
            if ($filterMode === 'selected' && !empty($selectedTypes)) {
                $filteredTypes = array_intersect($allTypes, $selectedTypes);
            } elseif ($filterMode === 'except' && !empty($exceptTypes)) {
                $filteredTypes = array_diff($allTypes, $exceptTypes);
            }
            
            $createdCounts = App\Models\ESD\Activity\ViewAllMeasurement::select('measurement_type', DB::raw('COUNT(DISTINCT id_table) as total'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('measurement_type')
                ->pluck('total', 'measurement_type');

            $nextCounts = App\Models\ESD\Activity\ViewAllMeasurement::select('measurement_type', DB::raw('COUNT(DISTINCT id_table) as total'))
                ->whereBetween('next_date', [$startDate, $endDate])
                ->groupBy('measurement_type')
                ->pluck('total', 'measurement_type');

            $chartData = [];
            $maxTarget = 0;

            foreach ($filteredTypes as $type) {
                $created = $createdCounts->get($type, 0);
                $next = $nextCounts->get($type, 0);
                $percentage = $next > 0 ? round(($created / $next) * 100, 2) : 0;
                
                $chartData[] = [
                    'type_key' => $type,
                    'type' => $typeLabels[$type] ?? $type,
                    'target' => $next,
                    'actual' => $created,
                    'percentage' => $percentage,
                ];
                
                $maxTarget = max($maxTarget, $next);
            }
            
            $maxTarget = $maxTarget > 0 ? $maxTarget : 1;
            
            $itemsPerColumn = 5;
            $totalItems = count($chartData);
            $columns = [];
            
            for ($i = 0; $i < $totalItems; $i += $itemsPerColumn) {
                $columns[] = array_slice($chartData, $i, $itemsPerColumn);
            }
            
            while (count($columns) < 3) {
                $columns[] = [];
            }
        ?>

        <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-4 sm:p-6 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                <div>
                    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Measurement Progress By Type<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?><?php echo e($startDate->format('d M Y')); ?> - <?php echo e($endDate->format('d M Y')); ?><?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                </div>
                <form method="GET" class="flex flex-wrap items-center gap-2" id="monthlyFilterForm">
                    <input type="hidden" name="yearly_year" value="<?php echo e(request()->get('yearly_year', $currentYear)); ?>">
                    <input type="hidden" name="weekly_year" value="<?php echo e(request()->get('weekly_year', $currentYear)); ?>">
                    <input type="hidden" name="weekly_month" value="<?php echo e(request()->get('weekly_month', $now->month)); ?>">
                    <input type="hidden" name="weekly_custom_start" value="<?php echo e(request()->get('weekly_custom_start', '')); ?>">
                    <input type="hidden" name="weekly_custom_end" value="<?php echo e(request()->get('weekly_custom_end', '')); ?>">
                    <input type="hidden" name="weekly_mode" value="<?php echo e(request()->get('weekly_mode', 'preset')); ?>">
                    <input type="date" name="monthly_start_date" value="<?php echo e($monthlyStartDate); ?>" class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-2 py-1">
                    <span class="text-zinc-500">to</span>
                    <input type="date" name="monthly_end_date" value="<?php echo e($monthlyEndDate); ?>" class="text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-2 py-1">
                    
                    <!-- Filter Mode Selection (sama seperti sebelumnya) -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="flex items-center gap-1 text-sm rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-1 hover:bg-zinc-50 dark:hover:bg-zinc-700">
                            <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'funnel', 'class' => 'w-4 h-4']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'funnel','class' => 'w-4 h-4']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'funnel', 'class' => 'w-4 h-4'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                            Filter Types
                            <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'chevron-down', 'class' => 'w-3 h-3']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'chevron-down','class' => 'w-3 h-3']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'chevron-down', 'class' => 'w-3 h-3'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white dark:bg-zinc-800 rounded-lg shadow-lg border border-zinc-200 dark:border-zinc-700 z-10 p-3" style="display: none;">
                            <div class="mb-2">
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="radio" name="filter_mode" value="all" <?php echo e($filterMode == 'all' ? 'checked' : ''); ?> onchange="this.form.submit()">
                                    <span>Show All Types</span>
                                </label>
                                <label class="flex items-center gap-2 text-sm mt-1">
                                    <input type="radio" name="filter_mode" value="selected" <?php echo e($filterMode == 'selected' ? 'checked' : ''); ?> onchange="toggleFilterMode('selected')">
                                    <span>Show Selected Only</span>
                                </label>
                                <label class="flex items-center gap-2 text-sm mt-1">
                                    <input type="radio" name="filter_mode" value="except" <?php echo e($filterMode == 'except' ? 'checked' : ''); ?> onchange="toggleFilterMode('except')">
                                    <span>Show All Except</span>
                                </label>
                            </div>
                            
                            <div id="selectedTypesPanel" class="mt-2 border-t border-zinc-200 dark:border-zinc-700 pt-2 <?php echo e($filterMode != 'selected' ? 'hidden' : ''); ?>">
                                <p class="text-xs text-zinc-500 mb-1">Select types to display:</p>
                                <div class="max-h-40 overflow-y-auto space-y-1">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="selected_types[]" value="<?php echo e($type); ?>" 
                                                <?php echo e(in_array($type, $selectedTypes) ? 'checked' : ''); ?>

                                                onchange="this.form.submit()">
                                            <span><?php echo e($typeLabels[$type] ?? $type); ?></span>
                                        </label>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
                            
                            <div id="exceptTypesPanel" class="mt-2 border-t border-zinc-200 dark:border-zinc-700 pt-2 <?php echo e($filterMode != 'except' ? 'hidden' : ''); ?>">
                                <p class="text-xs text-zinc-500 mb-1">Select types to hide:</p>
                                <div class="max-h-40 overflow-y-auto space-y-1">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="except_types[]" value="<?php echo e($type); ?>" 
                                                <?php echo e(in_array($type, $exceptTypes) ? 'checked' : ''); ?>

                                                onchange="this.form.submit()">
                                            <span><?php echo e($typeLabels[$type] ?? $type); ?></span>
                                        </label>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="text-sm bg-purple-600 hover:bg-purple-700 text-white rounded-lg px-3 py-1 transition-colors">Apply</button>
                </form>
            </div>
            
            <!-- Rest of the chart display code remains the same -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($chartData) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colIndex => $columnData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="space-y-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $columnData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $progressPercent = $data['target'] > 0 ? ($data['actual'] / $data['target']) * 100 : 0;
                                    $progressPercent = min($progressPercent, 100);
                                ?>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300"><?php echo e($data['type']); ?></span>
                                        <div class="flex gap-1">
                                            <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'blue','size' => 'xs','class' => 'text-[10px] px-1.5 py-0.5']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Target: <?php echo e($data['target']); ?><?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'blue', 'size' => 'xs', 'class' => 'text-[10px] px-1.5 py-0.5'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                            <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'green','size' => 'xs','class' => 'text-[10px] px-1.5 py-0.5']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Actual: <?php echo e($data['actual']); ?><?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'green', 'size' => 'xs', 'class' => 'text-[10px] px-1.5 py-0.5'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                            <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'yellow','size' => 'xs','class' => 'text-[10px] px-1.5 py-0.5 font-bold']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?><?php echo e($data['percentage']); ?>%<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'yellow', 'size' => 'xs', 'class' => 'text-[10px] px-1.5 py-0.5 font-bold'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div class="w-full bg-zinc-200 dark:bg-zinc-700 rounded-full h-7 overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-green-500 to-green-600 rounded-full transition-all duration-500 flex items-center justify-end px-2 text-white text-xs font-medium"
                                                style="width: <?php echo e($progressPercent); ?>%">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($progressPercent > 15): ?>
                                                    <?php echo e($data['actual']); ?> / <?php echo e($data['target']); ?>

                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = count($columnData); $i < $itemsPerColumn; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="opacity-0">
                                    <div class="h-6 mb-1"></div>
                                    <div class="h-7"></div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'funnel', 'class' => 'w-12 h-12 mx-auto text-zinc-400 mb-3']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'funnel','class' => 'w-12 h-12 mx-auto text-zinc-400 mb-3']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'funnel', 'class' => 'w-12 h-12 mx-auto text-zinc-400 mb-3'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    <p class="text-zinc-500">No data available for the selected filters</p>
                    <p class="text-xs text-zinc-400 mt-1">Try changing your filter settings or date range</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            
            <div class="flex justify-center gap-6 pt-4 mt-4 border-t border-zinc-200 dark:border-zinc-700">
                <div class="flex items-center gap-2"><div class="w-3 h-3 bg-green-500 rounded-full"></div><span class="text-xs">Actual Progress</span></div>
                <div class="flex items-center gap-2"><div class="w-3 h-3 bg-zinc-400 rounded-full"></div><span class="text-xs">Remaining to Target</span></div>
            </div>
        <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-4 sm:p-6 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        function toggleWeeklyMode(mode) {
            const presetControls = document.getElementById('presetControls');
            const customControls = document.getElementById('customControls');
            const form = document.getElementById('weeklyFilterForm');
            
            if (mode === 'preset') {
                presetControls.style.display = 'flex';
                customControls.style.display = 'none';
                // Remove custom date parameters when switching to preset
                const customStartInput = form.querySelector('input[name="weekly_custom_start"]');
                const customEndInput = form.querySelector('input[name="weekly_custom_end"]');
                if (customStartInput) customStartInput.value = '';
                if (customEndInput) customEndInput.value = '';
            } else {
                presetControls.style.display = 'none';
                customControls.style.display = 'flex';
                // Set default dates if empty
                const customStartInput = form.querySelector('input[name="weekly_custom_start"]');
                const customEndInput = form.querySelector('input[name="weekly_custom_end"]');
                if (customStartInput && !customStartInput.value) {
                    const now = new Date();
                    const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                    customStartInput.value = firstDay.toISOString().split('T')[0];
                }
                if (customEndInput && !customEndInput.value) {
                    const now = new Date();
                    const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                    customEndInput.value = lastDay.toISOString().split('T')[0];
                }
            }
            
            form.submit();
        }
        
        function toggleFilterMode(mode) {
            const selectedPanel = document.getElementById('selectedTypesPanel');
            const exceptPanel = document.getElementById('exceptTypesPanel');
            
            if (mode === 'selected') {
                selectedPanel.classList.remove('hidden');
                exceptPanel.classList.add('hidden');
            } else if (mode === 'except') {
                selectedPanel.classList.add('hidden');
                exceptPanel.classList.remove('hidden');
            } else {
                selectedPanel.classList.add('hidden');
                exceptPanel.classList.add('hidden');
            }
            
            const form = document.getElementById('monthlyFilterForm');
            if (form) form.submit();
        }

        // Initialize panel visibility
        document.addEventListener('DOMContentLoaded', function() {
            const filterMode = '<?php echo e($filterMode); ?>';
            if (filterMode === 'selected') {
                document.getElementById('selectedTypesPanel')?.classList.remove('hidden');
                document.getElementById('exceptTypesPanel')?.classList.add('hidden');
            } else if (filterMode === 'except') {
                document.getElementById('selectedTypesPanel')?.classList.add('hidden');
                document.getElementById('exceptTypesPanel')?.classList.remove('hidden');
            }
        });
        
        // Fungsi untuk update warna
        function updateGaugeColors() {
            const gaugeContainers = document.querySelectorAll('.gauge-container');
            
            gaugeContainers.forEach(container => {
                const percentage = parseFloat(container.dataset.actualPercentage) || 0;
                const arcElement = container.querySelector('.gauge-arc');
                const circleElement = container.querySelector('.gauge-circle');
                const percentageElement = container.querySelector('.gauge-percentage');
                
                let color;
                if (percentage > 100) color = '#10b981';
                else if (percentage >= 80) color = '#22c55e';
                else if (percentage >= 60) color = '#eab308';
                else if (percentage >= 40) color = '#f97316';
                else color = '#ef4444';
                
                if (arcElement) arcElement.setAttribute('stroke', color);
                if (circleElement) circleElement.setAttribute('fill', color);
                if (percentageElement) percentageElement.style.color = color;
            });
        }
        
        // Flag untuk mencegah multiple animation
        let isAnimating = false;
        
        // Fungsi animasi gauge
        function animateAllGauges() {
            if (isAnimating) return;
            isAnimating = true;
            
            // ANIMASI WEEKLY GAUGES
            const gaugeContainers = document.querySelectorAll('.gauge-container');
            
            gaugeContainers.forEach(container => {
                const actualPercentage = parseFloat(container.dataset.actualPercentage) || 0;
                const displayPercentage = Math.min(actualPercentage, 100);
                
                const arcElement = container.querySelector('.gauge-arc');
                const needleElement = container.querySelector('.gauge-needle');
                const percentageElement = container.querySelector('.gauge-percentage');
                const badgeElement = container.querySelector('.gauge-badge');
                
                const radius = 70;
                const halfCircumference = Math.PI * radius;
                const arcLength = (displayPercentage / 100) * halfCircumference;
                const dasharray = `${arcLength} ${halfCircumference * 2}`;
                const targetAngle = -90 + (displayPercentage * 1.8);
                
                // Set langsung tanpa reset untuk performa lebih baik
                if (arcElement) {
                    arcElement.style.transition = 'stroke-dasharray 1s ease-out';
                    arcElement.setAttribute('stroke-dasharray', dasharray);
                }
                
                if (needleElement) {
                    needleElement.style.transition = 'transform 1s ease-out';
                    needleElement.setAttribute('transform', `rotate(${targetAngle}, 100, 85)`);
                }
                
                // Animasi angka
                if (percentageElement && actualPercentage > 0) {
                    let current = 0;
                    const increment = actualPercentage / 20; // Lebih cepat
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= actualPercentage) {
                            current = actualPercentage;
                            clearInterval(timer);
                        }
                        percentageElement.textContent = Math.round(current) + '%';
                        
                        if (badgeElement && actualPercentage > 100) {
                            const extraValue = (actualPercentage - 100).toFixed(1);
                            badgeElement.textContent = `+${extraValue}%`;
                        }
                    }, 40);
                } else if (percentageElement) {
                    percentageElement.textContent = '0%';
                }
            });
            
            // ANIMASI ACHIEVEMENT GAUGE
            const achievementContainer = document.querySelector('.achievement-gauge');
            if (achievementContainer) {
                const targetPercentage = parseFloat(achievementContainer.dataset.percentage) || 0;
                const targetPercentageGauge = Math.min(targetPercentage, 100);
                
                const arcElement = document.querySelector('.achievement-arc');
                const needleElement = document.querySelector('.achievement-needle');
                const percentageElement = document.querySelector('.achievement-percentage');
                
                const radius = 80;
                const halfCircumference = Math.PI * radius;
                const arcLength = (targetPercentageGauge / 100) * halfCircumference;
                const dasharray = `${arcLength} ${halfCircumference * 2}`;
                const targetAngle = -90 + (targetPercentageGauge * 1.8);
                
                if (arcElement) {
                    arcElement.style.transition = 'stroke-dasharray 1s ease-out';
                    arcElement.setAttribute('stroke-dasharray', dasharray);
                }
                
                if (needleElement) {
                    needleElement.style.transition = 'transform 1s ease-out';
                    needleElement.setAttribute('transform', `rotate(${targetAngle}, 100, 85)`);
                }
                
                if (percentageElement && targetPercentage > 0) {
                    let current = 0;
                    const increment = targetPercentage / 20;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= targetPercentage) {
                            current = targetPercentage;
                            clearInterval(timer);
                        }
                        percentageElement.textContent = Math.round(current) + '%';
                    }, 40);
                } else if (percentageElement) {
                    percentageElement.textContent = '0%';
                }
            }
            
            // Reset flag setelah animasi selesai
            setTimeout(() => {
                isAnimating = false;
            }, 1200);
        }
        
        // Inisialisasi dengan debounce
        let initTimeout;
        function initDashboard() {
            if (initTimeout) clearTimeout(initTimeout);
            
            initTimeout = setTimeout(() => {
                updateGaugeColors();
                animateAllGauges();
            }, 100);
        }
        
        // Hanya gunakan 1 event listener untuk Livewire
        if (typeof Livewire !== 'undefined') {
            document.addEventListener('livewire:navigated', function() {
                setTimeout(() => {
                    updateGaugeColors();
                    animateAllGauges();
                }, 150);
            });
        }
        
        // Simple DOM ready check
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDashboard);
        } else {
            initDashboard();
        }
        
        // Optional: Refresh saat filter berubah
        const filterForm = document.getElementById('monthlyFilterForm');
        if (filterForm) {
            filterForm.addEventListener('change', function() {
                setTimeout(() => {
                    updateGaugeColors();
                    animateAllGauges();
                }, 500);
            });
        }
    </script>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $attributes = $__attributesOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $component = $__componentOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__componentOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/home/esd_dashboard.blade.php ENDPATH**/ ?>