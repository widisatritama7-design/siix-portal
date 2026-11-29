<?php # [BlazeVersion]:{v3} ?>
<?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'p-0 shadow-lg flex flex-col overflow-hidden']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>

    
    <div class="relative px-6 py-4 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 overflow-hidden">
        <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-8 w-16 h-16 rounded-full bg-white/10"></div>

        <div class="relative flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white">
                        <path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625ZM7.5 15a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 7.5 15Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H8.25Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] text-white/70 uppercase tracking-wider font-semibold">Management</div>
                    <div class="text-base font-bold text-white leading-tight">Blind Test List</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedDate): ?>
                    <?php $selDate = \Carbon\Carbon::parse($selectedDate); ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm border border-white/30 text-white text-xs font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
                            <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z" clip-rule="evenodd" />
                        </svg>
                        <?php echo e($selDate->translatedFormat('d M Y')); ?>

                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm border border-white/30 text-white text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                        All Dates
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm border border-white/30 text-white text-xs font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
                        <path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z" clip-rule="evenodd" />
                    </svg>
                    <?php echo e($blindTests->total()); ?> total
                </span>
            </div>
        </div>
    </div>

    
    <div class="p-6 flex flex-col flex-1">
        <div
            x-data="{
                showScroll: false,
                onEnter() { this.showScroll = true; },
                onLeave() { this.showScroll = false; }
            }"
            @mouseenter="onEnter()"
            @mouseleave="onLeave()"
            class="relative flex-1"
        >
            <div x-show="showScroll" x-transition.opacity.duration.300ms
                class="pointer-events-none absolute left-0 top-0 bottom-0 w-8 z-10 bg-gradient-to-r from-white dark:from-zinc-900 to-transparent"></div>
            <div x-show="showScroll" x-transition.opacity.duration.300ms
                class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 z-10 bg-gradient-to-l from-white dark:from-zinc-900 to-transparent"></div>

            <div class="overflow-x-auto flex-1 transition-all duration-300 custom-scroll-x"
                :class="showScroll ? 'scrollbar-visible' : 'scrollbar-hidden'">

                <table class="w-full" style="min-width: 1600px; white-space: nowrap;">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-800/50">
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">#</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">NIK</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Name</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Department</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Shift | Group</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Section</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Customer | Model</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Durasi</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Result</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase">Created</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-zinc-500 uppercase sticky right-0 bg-zinc-50 dark:bg-zinc-800 z-20 shadow-[-4px_0_6px_-4px_rgba(0,0,0,0.1)]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $blindTests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $isTrashed = $bt->trashed(); ?>
                        <tr class="group hover:bg-zinc-50 dark:hover:bg-zinc-800/50 <?php echo e($isTrashed ? 'opacity-60' : ''); ?>" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bt-'.e($bt->id).''; ?>wire:key="bt-<?php echo e($bt->id); ?>">
                            <td class="px-4 py-3 text-sm text-center"><?php echo e($blindTests->firstItem() + $index); ?></td>
                            <td class="px-4 py-3 text-sm text-center font-semibold"><?php echo e($bt->employee->nik ?? '-'); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo e($bt->employee->name ?? '-'); ?></td>
                            <td class="px-4 py-3 text-sm text-center font-semibold"><?php echo e($bt->employee->department ?? '-'); ?></td>

                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-semibold">
                                        <?php echo e($bt->shift ?? '-'); ?>

                                    </span>
                                    <span class="text-zinc-400 text-xs">|</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-semibold">
                                        <?php echo e($bt->group ?? '-'); ?>

                                    </span>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->section): ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold
                                        <?php if($bt->section === 'QC'): ?> bg-blue-100 text-blue-700
                                        <?php elseif($bt->section === 'SMT'): ?> bg-green-100 text-green-700
                                        <?php elseif($bt->section === 'BE'): ?> bg-yellow-100 text-yellow-700
                                        <?php else: ?> bg-purple-100 text-purple-700 <?php endif; ?>">
                                        <?php echo e($bt->section); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-400">-</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="px-4 py-3 text-sm text-center">
                                <div class="flex flex-col items-center gap-1">
                                    <span class="font-medium text-zinc-800 dark:text-zinc-200">
                                        <?php echo e($bt->customer->customer_name ?? '-'); ?>

                                    </span>
                                    <?php
                                        $snapshotModels = collect($bt->question_snapshot ?? [])
                                            ->flatMap(function ($q) {
                                                $items = $q['items'] ?? [];
                                                if (!empty($items) && isset($items[0]['model_id'])) {
                                                    return collect($items)->map(fn ($g) => [
                                                        'model_id'   => $g['model_id'] ?? null,
                                                        'model_name' => $g['model_name'] ?? null,
                                                    ])->filter(fn ($m) => $m['model_id']);
                                                }
                                                if (!empty($q['model_id'])) {
                                                    $m = \App\Models\QAQC\BlindTest\Model::find($q['model_id']);
                                                    return $m ? [['model_id' => $m->id, 'model_name' => $m->model_name]] : [];
                                                }
                                                return [];
                                            })
                                            ->unique('model_id')
                                            ->values();

                                        if ($snapshotModels->isEmpty() && $bt->model_id) {
                                            $m = \App\Models\QAQC\BlindTest\Model::find($bt->model_id);
                                            if ($m) $snapshotModels = collect([['model_id' => $m->id, 'model_name' => $m->model_name]]);
                                        }
                                    ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($snapshotModels->count() > 0): ?>
                                        <div class="flex flex-wrap items-center justify-center gap-1">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $snapshotModels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold
                                                    <?php echo e($snapshotModels->count() > 1
                                                        ? 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300'
                                                        : 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300'); ?>">
                                                    <?php echo e($sm['model_name']); ?>

                                                </span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($snapshotModels->count() > 1): ?>
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                                                    <?php echo e($snapshotModels->count()); ?> models
                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-zinc-400">-</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->duration_minutes): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300 text-xs font-semibold">
                                        <?php echo e($bt->duration_minutes); ?> menit
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-400">-</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isTrashed): ?>
                                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['size' => 'sm','color' => 'zinc']; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>Deleted<?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['size' => 'sm', 'color' => 'zinc'], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                <?php else: ?>
                                    <?php $sc = ['pending' => 'yellow', 'in_progress' => 'blue', 'completed' => 'green']; ?>
                                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['size' => 'sm','color' => e($sc[$bt->status] ?? 'gray')]; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>
                                        <?php echo e(ucfirst(str_replace('_', ' ', $bt->status))); ?>

                                    <?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['size' => 'sm', 'color' => $__data7477cdf3e599b95879e647f1be0a7b24['color']], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->auto_saved): ?>
                                        <div class="text-[10px] text-orange-500 font-semibold mt-0.5 uppercase">Auto Saved</div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->status === 'completed' && !$bt->is_reviewed): ?>
                                    <div class="inline-flex flex-col items-center gap-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 text-xs font-bold border border-amber-300 dark:border-amber-700">
                                            Pending Review
                                        </span>
                                        <div class="text-[10px] text-amber-600 font-semibold">Menunggu QC</div>
                                    </div>
                                <?php elseif($bt->overall_result): ?>
                                    <?php if (!function_exists('_7477cdf3e599b95879e647f1be0a7b24')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/badge/index.blade.php'); } ?>
<?php if (isset($__slots7477cdf3e599b95879e647f1be0a7b24)) { $__slotsStack7477cdf3e599b95879e647f1be0a7b24[] = $__slots7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php if (isset($__data7477cdf3e599b95879e647f1be0a7b24)) { $__dataStack7477cdf3e599b95879e647f1be0a7b24[] = $__data7477cdf3e599b95879e647f1be0a7b24; } ?>
<?php $__data7477cdf3e599b95879e647f1be0a7b24 = ['size' => 'sm','color' => e($bt->overall_result === 'PASS' ? 'green' : 'red')]; ?>
<?php $__slots7477cdf3e599b95879e647f1be0a7b24 = []; ?>
<?php $__blaze->pushData($__data7477cdf3e599b95879e647f1be0a7b24); ?>
<?php ob_start(); ?>
                                        <?php echo e($bt->overall_result); ?>

                                    <?php $__slots7477cdf3e599b95879e647f1be0a7b24['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7477cdf3e599b95879e647f1be0a7b24); ?>
<?php _7477cdf3e599b95879e647f1be0a7b24($__blaze, $__data7477cdf3e599b95879e647f1be0a7b24, ['size' => 'sm', 'color' => $__data7477cdf3e599b95879e647f1be0a7b24['color']], $__slots7477cdf3e599b95879e647f1be0a7b24, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7477cdf3e599b95879e647f1be0a7b24)) { $__slots7477cdf3e599b95879e647f1be0a7b24 = array_pop($__slotsStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php if (! empty($__dataStack7477cdf3e599b95879e647f1be0a7b24)) { $__data7477cdf3e599b95879e647f1be0a7b24 = array_pop($__dataStack7477cdf3e599b95879e647f1be0a7b24); } ?>
<?php $__blaze->popData(); ?>
                                    <div class="text-xs text-zinc-500 mt-1"><?php echo e($bt->total_correct); ?>/<?php echo e($bt->total_items); ?></div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->max_attempt > 1): ?>
                                        <div class="text-[10px] font-semibold mt-0.5
                                            <?php echo e($bt->attempt > 1 ? 'text-purple-600' : 'text-zinc-500'); ?>">
                                            Attempt <?php echo e($bt->attempt); ?>/<?php echo e($bt->max_attempt); ?>

                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-400">-</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-col items-center gap-0.5">
                                    <div class="inline-flex items-center gap-1 text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                                        <?php echo e($bt->creator->name ?? '-'); ?>

                                    </div>
                                    <div class="text-[10px] text-zinc-500 whitespace-nowrap">
                                        <?php echo e($bt->created_at ? $bt->created_at->format('d/m/Y H:i') : '-'); ?>

                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-center sticky right-0 bg-white dark:bg-zinc-900 z-10 shadow-[-4px_0_6px_-4px_rgba(0,0,0,0.1)] group-hover:bg-zinc-50 dark:group-hover:bg-zinc-800/50">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isTrashed): ?>
                                    <div class="flex flex-col items-center gap-1.5 max-w-[220px] mx-auto">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-[10px] font-bold uppercase tracking-wider">
                                            Deleted
                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->deleted_reason): ?>
                                            <div class="text-xs text-red-600 font-semibold italic text-center leading-tight break-words"
                                                title="<?php echo e($bt->deleted_reason); ?>">
                                                <?php echo e($bt->deleted_reason); ?>

                                            </div>
                                        <?php else: ?>
                                            <div class="text-[10px] text-zinc-400 italic">No reason provided</div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center justify-center gap-1 flex-wrap">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('review blind test location')): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->status === 'completed' && !$bt->is_reviewed): ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Review Location','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <a href="<?php echo e(route('qaqc.blind-test.review', $bt->id)); ?>">
                                                        <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'clipboard-document-check','variant' => 'primary','color' => 'purple','class' => '!p-2']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'clipboard-document-check', 'variant' => 'primary', 'color' => 'purple', 'class' => '!p-2'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                    </a>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Review Location', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('execute blind test')): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->status === 'completed'): ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'View Result','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <a href="<?php echo e(route('qaqc.blind-test.execute', $bt->id)); ?>">
                                                        <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'eye','variant' => 'primary','color' => 'black','class' => '!p-2']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'eye', 'variant' => 'primary', 'color' => 'black', 'class' => '!p-2'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                    </a>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'View Result', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bt->overall_result === 'FAIL' && $bt->canRetry()): ?>
                                                    <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Retry Test (Attempt '.e($bt->attempt + 1).'/'.e($bt->max_attempt).')','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                        <a href="<?php echo e(route('qaqc.blind-test.execute', ['id' => $bt->id, 'retry' => 1])); ?>">
                                                            <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'arrow-path','variant' => 'primary','color' => 'orange','class' => '!p-2']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'arrow-path', 'variant' => 'primary', 'color' => 'orange', 'class' => '!p-2'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                        </a>
                                                    <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => $__data5961450e49b0ec8ad12f26dc1b23916e['content'], 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php else: ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Start Test','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <a href="<?php echo e(route('qaqc.blind-test.execute', $bt->id)); ?>">
                                                        <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'play','variant' => 'primary','color' => 'green','class' => '!p-2']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'play', 'variant' => 'primary', 'color' => 'green', 'class' => '!p-2'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                    </a>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Start Test', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('check blind test qc')): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$bt->check_by_qc): ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Approve as Check By QC','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'check-circle','variant' => 'primary','color' => 'blue','class' => '!p-2','wire:click' => 'openApprovalModal('.e($bt->id).', \'qc\')']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'check-circle', 'variant' => 'primary', 'color' => 'blue', 'class' => '!p-2', 'wire:click' => $__componentData['wire:click']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Approve as Check By QC', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('check blind test prod')): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$bt->check_by_prod): ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Approve as Check By Production','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'check-circle','variant' => 'primary','color' => 'blue','class' => '!p-2','wire:click' => 'openApprovalModal('.e($bt->id).', \'prod\')']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'check-circle', 'variant' => 'primary', 'color' => 'blue', 'class' => '!p-2', 'wire:click' => $__componentData['wire:click']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Approve as Check By Production', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('acknowledge blind test spv')): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$bt->acknowledge_by_spv): ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Acknowledge as SPV','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'check-circle','variant' => 'primary','color' => 'blue','class' => '!p-2','wire:click' => 'openApprovalModal('.e($bt->id).', \'spv\')']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'check-circle', 'variant' => 'primary', 'color' => 'blue', 'class' => '!p-2', 'wire:click' => $__componentData['wire:click']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Acknowledge as SPV', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('acknowledge blind test qc spv')): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$bt->acknowledge_qc_spv): ?>
                                                <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Acknowledge as QC SPV','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                    <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'check-circle','variant' => 'primary','color' => 'blue','class' => '!p-2','wire:click' => 'openApprovalModal('.e($bt->id).', \'qc_spv\')']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'check-circle', 'variant' => 'primary', 'color' => 'blue', 'class' => '!p-2', 'wire:click' => $__componentData['wire:click']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                                <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Acknowledge as QC SPV', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete blind test')): ?>
                                            <?php if (!function_exists('_5961450e49b0ec8ad12f26dc1b23916e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slots5961450e49b0ec8ad12f26dc1b23916e)) { $__slotsStack5961450e49b0ec8ad12f26dc1b23916e[] = $__slots5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php if (isset($__data5961450e49b0ec8ad12f26dc1b23916e)) { $__dataStack5961450e49b0ec8ad12f26dc1b23916e[] = $__data5961450e49b0ec8ad12f26dc1b23916e; } ?>
<?php $__data5961450e49b0ec8ad12f26dc1b23916e = ['content' => 'Delete','position' => 'top']; ?>
<?php $__slots5961450e49b0ec8ad12f26dc1b23916e = []; ?>
<?php $__blaze->pushData($__data5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php ob_start(); ?>
                                                <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php $__componentData = ['size' => 'sm','icon' => 'trash','variant' => 'danger','color' => 'red','class' => '!p-2','wire:click' => 'confirmDelete('.e($bt->id).')']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__componentData, ['size' => 'sm', 'icon' => 'trash', 'variant' => 'danger', 'color' => 'red', 'class' => '!p-2', 'wire:click' => $__componentData['wire:click']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                                            <?php $__slots5961450e49b0ec8ad12f26dc1b23916e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5961450e49b0ec8ad12f26dc1b23916e); ?>
<?php _5961450e49b0ec8ad12f26dc1b23916e($__blaze, $__data5961450e49b0ec8ad12f26dc1b23916e, ['content' => 'Delete', 'position' => 'top'], $__slots5961450e49b0ec8ad12f26dc1b23916e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5961450e49b0ec8ad12f26dc1b23916e)) { $__slots5961450e49b0ec8ad12f26dc1b23916e = array_pop($__slotsStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php if (! empty($__dataStack5961450e49b0ec8ad12f26dc1b23916e)) { $__data5961450e49b0ec8ad12f26dc1b23916e = array_pop($__dataStack5961450e49b0ec8ad12f26dc1b23916e); } ?>
<?php $__blaze->popData(); ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="12" class="px-4 py-8 text-center">
                                <div class="flex flex-col items-center gap-2 py-6">
                                    <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'clipboard-document-check', 'class' => 'w-10 h-10 text-zinc-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'clipboard-document-check','class' => 'w-10 h-10 text-zinc-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'clipboard-document-check', 'class' => 'w-10 h-10 text-zinc-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                    <h3 class="text-base font-medium text-zinc-900 dark:text-white">No blind test records found</h3>
                                    <p class="text-sm text-zinc-500">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search || $filterDepartment || $filterShift || $filterGroup || $filterSection || $filterCustomer || $filterModel || $filterResult || $filterDateFrom || $filterDateTo): ?>
                                            Try adjusting your search or filters
                                        <?php else: ?>
                                            Klik salah satu soal di bank soal di atas untuk memulai
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blindTests->hasPages()): ?>
        <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
            <?php echo e($blindTests->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'p-0 shadow-lg flex flex-col overflow-hidden'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/livewire/qaqc/blind-test/partials/blind-test-table.blade.php ENDPATH**/ ?>