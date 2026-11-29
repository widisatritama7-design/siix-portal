<?php # [BlazeVersion]:{v3} ?>
<?php
// Di bagian atas blade, sebelum stats cards
$user = auth()->user();
$hasViewOneUser = $user->can('view tickets one user');

// Base query untuk tickets dengan filter
$ticketQuery = \App\Models\Ticket\Ticket::query();

if ($hasViewOneUser) {
    $ticketQuery->where('created_by', $user->id);
}

// Stats Cards by Status
$totalTickets = (clone $ticketQuery)->count();
$openTickets = (clone $ticketQuery)->where('status', 'Open')->count();
$inProgressTickets = (clone $ticketQuery)->where('status', 'In Progress')->count();
$pendingTickets = (clone $ticketQuery)->where('status', 'Pending')->count();
$closedTickets = (clone $ticketQuery)->where('status', 'Closed')->count();

// Monthly Chart - Status Summary by Month with Priority Breakdown
// Get available years from tickets (with filter)
$availableYears = (clone $ticketQuery)
    ->selectRaw('YEAR(created_at) as year')
    ->distinct()
    ->orderBy('year', 'desc')
    ->pluck('year')
    ->toArray();

// If no tickets exist, use current year
if (empty($availableYears)) {
    $availableYears = [now()->year];
}

// Get selected year from request or default to current year
$selectedYear = request()->get('year', now()->year);

// Ensure selected year is in available years
if (!in_array($selectedYear, $availableYears)) {
    $selectedYear = $availableYears[0] ?? now()->year;
}

$months = [];
$priorityData = [
    'Low' => [],
    'Medium' => [],
    'Urgent' => [],
    'Critical' => []
];

$priorityColors = [
    'Low' => 'bg-green-500',
    'Medium' => 'bg-yellow-500',
    'Urgent' => 'bg-orange-500',
    'Critical' => 'bg-red-500'
];

$priorityLabels = [
    'Low' => 'L',
    'Medium' => 'M',
    'Urgent' => 'U',
    'Critical' => 'C'
];

// Get data for each month of selected year (with filter)
for ($month = 1; $month <= 12; $month++) {
    $monthName = Carbon\Carbon::create($selectedYear, $month, 1)->format('M');
    $months[] = $monthName;
    
    // Get priority breakdown for this month with filter
    foreach ($priorityData as $priority => &$data) {
        $countQuery = (clone $ticketQuery)
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $month)
            ->where('priority', $priority);
        
        $count = $countQuery->count();
        $data[] = $count;
    }
}

// Find maximum total per month for scaling
$monthlyTotals = [];
foreach ($months as $index => $month) {
    $total = 0;
    foreach ($priorityData as $priority => $data) {
        $total += $data[$index] ?? 0;
    }
    $monthlyTotals[] = $total;
}
$maxTotal = !empty($monthlyTotals) ? max($monthlyTotals) : 1;
$totalYearlyTickets = array_sum($monthlyTotals);

// Latest 5 Tickets Section (with filter)
$latestTickets = (clone $ticketQuery)
    ->with(['category', 'creator'])
    ->latest()
    ->limit(5)
    ->get();
?>

<?php if (isset($component)) { $__componentOriginal81a506f898233b9e7d58286e6bea3c18 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81a506f898233b9e7d58286e6bea3c18 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app','data' => ['title' => __('Ticket Dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Ticket Dashboard'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="flex h-full w-full flex-1 flex-col gap-0 sm:gap-1 rounded-xl p-1 sm:p-2 pt-0 sm:pt-0">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-2">
            <div class="w-full lg:w-auto">
                <div class="flex items-center gap-3">
                    <h1 class="text-xl sm:text-2xl font-bold text-zinc-800 dark:text-white">Ticket Dashboard</h1>
                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'blue','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Ticketing Support<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'blue', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasViewOneUser): ?>
                        <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'purple','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>My Tickets Only<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'purple', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 mt-1">
                    Manage and monitor your tickets
                </p>
            </div>
        </div>

        <!-- Stats Cards by Status -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mt-2">
            <!-- Total Card -->
            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 bg-gray-50 dark:bg-gray-900/20 border-gray-200 dark:border-gray-800 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <div class="flex items-center justify-between">
                    <div>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'sm','class' => 'text-gray-700 dark:text-gray-300']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Total Tickets<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'sm', 'class' => 'text-gray-700 dark:text-gray-300'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'xl','class' => 'mt-1 text-gray-800 dark:text-gray-200']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e($totalTickets); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-gray-800 dark:text-gray-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-gray-200 dark:bg-gray-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'ticket', 'class' => 'w-5 h-5 text-gray-700 dark:text-gray-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'ticket','class' => 'w-5 h-5 text-gray-700 dark:text-gray-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'ticket', 'class' => 'w-5 h-5 text-gray-700 dark:text-gray-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-gray-50 dark:bg-gray-900/20 border-gray-200 dark:border-gray-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- Open Card - Red -->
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
<?php ob_start(); ?>Open<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?><?php echo e($openTickets); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-red-800 dark:text-red-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-red-200 dark:bg-red-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'folder-open', 'class' => 'w-5 h-5 text-red-700 dark:text-red-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'folder-open','class' => 'w-5 h-5 text-red-700 dark:text-red-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'folder-open', 'class' => 'w-5 h-5 text-red-700 dark:text-red-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- In Progress Card -->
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
<?php ob_start(); ?>In Progress<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?><?php echo e($inProgressTickets); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-yellow-800 dark:text-yellow-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-yellow-200 dark:bg-yellow-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'arrow-path', 'class' => 'w-5 h-5 text-yellow-700 dark:text-yellow-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'arrow-path','class' => 'w-5 h-5 text-yellow-700 dark:text-yellow-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'arrow-path', 'class' => 'w-5 h-5 text-yellow-700 dark:text-yellow-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- Pending Card - Blue -->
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
<?php ob_start(); ?>Pending<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?><?php echo e($pendingTickets); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'xl', 'class' => 'mt-1 text-blue-800 dark:text-blue-200'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                    </div>
                    <div class="p-3 bg-blue-200 dark:bg-blue-800 rounded-lg">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'clock', 'class' => 'w-5 h-5 text-blue-700 dark:text-blue-200']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'clock','class' => 'w-5 h-5 text-blue-700 dark:text-blue-200']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'clock', 'class' => 'w-5 h-5 text-blue-700 dark:text-blue-200'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

            <!-- Closed Card - Green -->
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
<?php ob_start(); ?>Closed<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?><?php echo e($closedTickets); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
        </div>

        <!-- Monthly Chart - Status Summary by Month with Priority Breakdown -->
        <div class="mt-4">
            <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-6 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Monthly Ticket Summary<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasViewOneUser): ?>
                            <p class="text-xs text-purple-600 dark:text-purple-400 mt-1">Showing only tickets created by you</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="relative">
                        <select 
                            id="yearFilter" 
                            class="appearance-none block w-32 px-3 py-2 pr-8 text-sm font-medium border border-zinc-300 dark:border-zinc-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors duration-200"
                            onchange="window.location.href=this.value"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e(request()->fullUrlWithQuery(['year' => $year])); ?>" <?php echo e($selectedYear == $year ? 'selected' : ''); ?>>
                                    <?php echo e($year); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        
                        <!-- Custom dropdown icon -->
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <svg class="w-4 h-4 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <!-- Stacked Bar Chart with Rounded Bars and Gaps -->
                <div class="overflow-x-auto">
                    <div class="min-w-[900px]">
                        <div class="h-60 relative">
                            <div class="absolute inset-0 flex items-end justify-around">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $lowCount = $priorityData['Low'][$index] ?? 0;
                                        $mediumCount = $priorityData['Medium'][$index] ?? 0;
                                        $urgentCount = $priorityData['Urgent'][$index] ?? 0;
                                        $criticalCount = $priorityData['Critical'][$index] ?? 0;
                                        $totalMonth = $lowCount + $mediumCount + $urgentCount + $criticalCount;
                                        
                                        $totalHeight = ($maxTotal > 0) ? ($totalMonth / $maxTotal) * 160 : 0;
                                        $barHeight = max($totalHeight, 4);
                                        
                                        // Calculate heights for each priority segment with gaps
                                        $gap = 2; // 2px gap between segments
                                        $lowHeight = $totalMonth > 0 ? ($lowCount / $totalMonth) * ($barHeight - (3 * $gap)) : 0;
                                        $mediumHeight = $totalMonth > 0 ? ($mediumCount / $totalMonth) * ($barHeight - (3 * $gap)) : 0;
                                        $urgentHeight = $totalMonth > 0 ? ($urgentCount / $totalMonth) * ($barHeight - (3 * $gap)) : 0;
                                        $criticalHeight = $totalMonth > 0 ? ($criticalCount / $totalMonth) * ($barHeight - (3 * $gap)) : 0;
                                        
                                        // Calculate cumulative positions
                                        $lowPosition = 0;
                                        $mediumPosition = $lowHeight + $gap;
                                        $urgentPosition = $lowHeight + $mediumHeight + ($gap * 2);
                                        $criticalPosition = $lowHeight + $mediumHeight + $urgentHeight + ($gap * 3);
                                        
                                        // Adjust to reduce top gap - add a small offset if needed
                                        // This ensures the top bar doesn't have extra space above it
                                        $topOffset = 0; // Set to negative value like -2 to move bars upward
                                    ?>
                                    
                                    <div class="flex flex-col items-center group" style="width: 80px;">
                                        <!-- Stacked Bar Container with Rounded Bars -->
                                        <div class="relative mb-1" style="height: <?php echo e($barHeight); ?>px; width: 36px;">
                                            <!-- Critical (top) - Rounded Top -->
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($criticalHeight > 0): ?>
                                                <div class="absolute w-full <?php echo e($priorityColors['Critical']); ?> transition-all duration-300 shadow-sm"
                                                    style="height: <?php echo e($criticalHeight); ?>px; bottom: <?php echo e($criticalPosition + $topOffset); ?>px; border-radius: 8px 8px 4px 4px;">
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            
                                            <!-- Urgent -->
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($urgentHeight > 0): ?>
                                                <div class="absolute w-full <?php echo e($priorityColors['Urgent']); ?> transition-all duration-300 shadow-sm"
                                                    style="height: <?php echo e($urgentHeight); ?>px; bottom: <?php echo e($urgentPosition + $topOffset); ?>px; border-radius: 4px;">
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            
                                            <!-- Medium -->
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mediumHeight > 0): ?>
                                                <div class="absolute w-full <?php echo e($priorityColors['Medium']); ?> transition-all duration-300 shadow-sm"
                                                    style="height: <?php echo e($mediumHeight); ?>px; bottom: <?php echo e($mediumPosition + $topOffset); ?>px; border-radius: 4px;">
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            
                                            <!-- Low (bottom) - Rounded Bottom -->
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lowHeight > 0): ?>
                                                <div class="absolute w-full <?php echo e($priorityColors['Low']); ?> transition-all duration-300 shadow-sm"
                                                    style="height: <?php echo e($lowHeight); ?>px; bottom: <?php echo e($lowPosition + $topOffset); ?>px; border-radius: 4px 4px 8px 8px;">
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        
                                        <!-- Month Label -->
                                        <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">
                                            <?php echo e($month); ?>

                                        </span>
                                        
                                        <!-- Priority Labels with Counts - Horizontal Layout -->
                                        <div class="flex items-center gap-1 text-[10px]">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lowCount > 0): ?>
                                                <div class="flex items-center gap-1">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-white font-medium text-[10px] bg-green-600 dark:bg-green-500"><?php echo e($lowCount); ?></span>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mediumCount > 0): ?>
                                                <div class="flex items-center gap-1">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-white font-medium text-[10px] bg-yellow-500 dark:bg-yellow-500"><?php echo e($mediumCount); ?></span>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($urgentCount > 0): ?>
                                                <div class="flex items-center gap-1">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-white font-medium text-[10px] bg-orange-500 dark:bg-orange-500"><?php echo e($urgentCount); ?></span>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($criticalCount > 0): ?>
                                                <div class="flex items-center gap-1">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-white font-medium text-[10px] bg-red-600 dark:bg-red-500"><?php echo e($criticalCount); ?></span>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalMonth == 0): ?>
                                                <span class="text-zinc-400">-</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Legend -->
                <div class="flex flex-wrap items-center justify-center gap-6 mt-6 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded"></div>
                        <span class="text-xs text-zinc-600 dark:text-zinc-400">Low Priority</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-yellow-500 rounded"></div>
                        <span class="text-xs text-zinc-600 dark:text-zinc-400">Medium Priority</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-orange-500 rounded"></div>
                        <span class="text-xs text-zinc-600 dark:text-zinc-400">Urgent Priority</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-red-500 rounded"></div>
                        <span class="text-xs text-zinc-600 dark:text-zinc-400">Critical Priority</span>
                    </div>
                </div>
            <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-6 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
        </div>

        <!-- Latest 5 Tickets Section -->
        <div class="mt-4">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>Latest Tickets<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasViewOneUser): ?>
                        <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => 'purple','size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>My Tickets Only<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => 'purple', 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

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
<?php ob_start(); ?>Ticket #<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?>Title<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?>Category<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?>Priority<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?>Date<?php $__slots233710e97d739dc52d63341b248507d1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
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
                                    <span class="font-mono text-sm font-medium text-blue-600 dark:text-blue-400">
                                        <?php echo e($ticket->ticket_number); ?>

                                    </span>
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
                                    <div>
                                        <div class="font-medium line-clamp-1"><?php echo e($ticket->title); ?></div>
                                        <div class="text-xs text-zinc-500 line-clamp-1"><?php echo e(Str::limit($ticket->description, 50)); ?></div>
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
                                    <span class="text-sm"><?php echo e($ticket->category->name ?? 'N/A'); ?></span>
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
                                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => e($ticket->priority === 'Critical' ? 'red' : ($ticket->priority === 'Urgent' ? 'orange' : ($ticket->priority === 'Medium' ? 'yellow' : 'green'))),'size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>
                                        <?php echo e($ticket->priority); ?>

                                    <?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => $__data7477cdf3e599b95879e647f1be0a7b24['color'], 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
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
                                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['color' => e($ticket->status === 'Open' ? 'emerald' : ($ticket->status === 'In Progress' ? 'yellow' : ($ticket->status === 'Pending' ? 'orange' : 'gray'))),'size' => 'sm']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>
                                        <?php echo e($ticket->status); ?>

                                    <?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['color' => $__data7477cdf3e599b95879e647f1be0a7b24['color'], 'size' => 'sm'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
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
                                    <span class="text-sm"><?php echo e($ticket->created_at->format('d M Y')); ?></span>
                                    <span class="text-xs text-zinc-500 block"><?php echo e($ticket->created_at->diffForHumans()); ?></span>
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
<?php $__dataf505acc67734011012a95c5eab25900e = ['colspan' => '7','class' => 'text-center py-12']; ?>
<?php $__slotsf505acc67734011012a95c5eab25900e = []; ?>
<?php $__blaze->pushData($__dataf505acc67734011012a95c5eab25900e); ?>
<?php ob_start(); ?>
                                    <div class="flex flex-col items-center gap-3">
                                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'ticket', 'class' => 'w-12 h-12 text-zinc-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'ticket','class' => 'w-12 h-12 text-zinc-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'ticket', 'class' => 'w-12 h-12 text-zinc-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg','class' => 'text-zinc-400']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>No tickets yet<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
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
<?php ob_start(); ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasViewOneUser): ?>
                                                You haven't created any tickets yet.
                                            <?php else: ?>
                                                Get started by creating a new ticket
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php $__slots8dcc434e753486731ee4e52602c5a84f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8dcc434e753486731ee4e52602c5a84f); ?>
<?php _8dcc434e753486731ee4e52602c5a84f($__blaze, $__data8dcc434e753486731ee4e52602c5a84f, [], $__slots8dcc434e753486731ee4e52602c5a84f, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8dcc434e753486731ee4e52602c5a84f)) { $__slots8dcc434e753486731ee4e52602c5a84f = array_pop($__slotsStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php if (! empty($__dataStack8dcc434e753486731ee4e52602c5a84f)) { $__data8dcc434e753486731ee4e52602c5a84f = array_pop($__dataStack8dcc434e753486731ee4e52602c5a84f); } ?>
<?php $__blaze->popData(); ?>
                                    </div>
                                <?php $__slotsf505acc67734011012a95c5eab25900e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf505acc67734011012a95c5eab25900e); ?>
<?php _f505acc67734011012a95c5eab25900e($__blaze, $__dataf505acc67734011012a95c5eab25900e, ['colspan' => '7', 'class' => 'text-center py-12'], $__slotsf505acc67734011012a95c5eab25900e, $__this ?? (isset($this) ? $this : null)); ?>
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
<?php endif; ?><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/home/ticket_dashboard.blade.php ENDPATH**/ ?>