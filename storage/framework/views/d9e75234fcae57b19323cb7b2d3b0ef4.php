<?php # [BlazeVersion]:{v3} ?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="dark">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('mingle')->mingleScripts(); ?>
    <style>
        [x-cloak] { display: none !important; }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        .dark body {
            background-color: #000000; 
        }
        
        /* Sidebar scrollbar hidden */
        .sidebar-scroll {
            overflow-y: auto !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        .sidebar-scroll::-webkit-scrollbar {
            display: none !important;
        }
        
        /* Active menu styling */
        .menu-active {
            background-color: #f4f4f5;
            color: #18181b;
        }
        .dark .menu-active {
            background-color: #3f3f46;
            color: #f4f4f5;
            border-right: 2px solid #ffffff;
        }
        
        /* Transition */
        .sidebar-transition {
            transition: width 0.3s ease-in-out;
        }
        
        /* Mobile sidebar */
        @media (max-width: 768px) {
            .sidebar-mobile {
                position: fixed;
                z-index: 40;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            
            .sidebar-mobile.open {
                transform: translateX(0);
            }
            
            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 35;
                display: none;
            }
            
            .overlay.open {
                display: block;
            }
        }
        
        /* Group item styling */
        .group-items {
            margin-left: 2.5rem;
        }
        
        /* Animation for collapse */
        .x-collapse {
            transition: all 0.2s ease-out;
        }

        /* Search input styling */
        .search-input {
            transition: all 0.2s ease;
        }

        .search-input:focus {
            outline: none;
            ring: 2px solid #3b82f6;
        }

        /* Hide search when sidebar collapsed */
        .search-collapsed {
            display: none;
        }

        .search-expanded {
            display: block;
        }
        /* Custom scrollbar for modal */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-track {
            background: #1f1f1f;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #3f3f46;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #52525b;
        }
        @keyframes panah-keluar-masuk {
            0%, 100% {
                transform: translateX(0);
                opacity: 1;
            }
            40% {
                transform: translateX(8px); /* Panah bergerak keluar ke kanan */
                opacity: 0; /* Panah memudar saat keluar */
            }
            60% {
                transform: translateX(-8px); /* Panah muncul dari kiri (dalam kotak) */
                opacity: 0; 
            }
            80% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-panah-logout {
            animation: panah-keluar-masuk 1.5s ease-in-out infinite;
        }
        /* Top bar glassmorphism effect */
        .topbar-glass {
            transition: background-color 0.3s ease, backdrop-filter 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .topbar-glass.scrolled {
            background-color: rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-bottom-color: rgba(0, 0, 0, 0.08) !important;
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.04);
        }

        .dark .topbar-glass.scrolled {
            background-color: rgba(0, 0, 0, 0.65) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.04);
        }
        /* Floating sidebar glassmorphism effect */
        .sidebar-glass {
            transition: background-color 0.3s ease, backdrop-filter 0.3s ease, border-color 0.3s ease;
        }

        /* Saat floating (collapsed + hover) → transparan + blur */
        .sidebar-floating {
            background-color: rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-right-color: rgba(0, 0, 0, 0.08) !important;
            box-shadow: 8px 0 32px rgba(0, 0, 0, 0.12) !important;
        }

        .dark .sidebar-floating {
            background-color: rgba(24, 24, 27, 0.72) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-right-color: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 8px 0 32px rgba(0, 0, 0, 0.4) !important;
        }

        /* Pastikan konten di dalam sidebar tetap solid (tidak ikut transparan) */
        .sidebar-floating nav,
        .sidebar-floating .sidebar-header {
            background-color: transparent;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-zinc-900">

    <div x-data="sidebarPersistence()" x-init="init()" x-cloak class="min-h-screen flex">
        
        <!-- Overlay for mobile -->
        <div class="overlay" :class="{'open': sidebarOpen && isMobile}" @click="closeMobileSidebar"></div>

        <!-- Backdrop saat sidebar floating di desktop -->
        <!-- Backdrop saat sidebar floating di desktop -->
        <div x-show="!isMobile && isHovering && !sidebarPinned"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40"
            style="background-color: rgba(0, 0, 0, 0.15); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);"
            x-cloak></div>
        
        <aside x-ref="sidebar"
            @mouseenter="handleMouseEnter"
            @mouseleave="handleMouseLeave"
            class="sidebar-glass bg-white dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700 shadow-lg h-screen overflow-hidden sidebar-transition flex flex-col"
            :class="{
                // Posisi: selalu fixed (mobile & desktop)
                'fixed top-0 left-0 z-40': true,

                // Width
                'w-64': (isMobile && sidebarOpen) || (!isMobile && (sidebarPinned || isHovering)),
                'w-20': !isMobile && !sidebarPinned && !isHovering,

                // Visibilitas mobile
                'hidden': isMobile && !sidebarOpen,

                // Glass effect saat floating (collapsed + hover)
                'sidebar-floating': !isMobile && isHovering && !sidebarPinned
            }"
            :style="(!isMobile && isHovering && !sidebarPinned) 
                ? 'transition: width 0.2s ease-in-out, background-color 0.3s ease, backdrop-filter 0.3s ease;' 
                : 'transition: width 0.3s ease-in-out;'">
            
            <!-- Sidebar Header -->
            <div class="h-16 flex items-center px-4" 
                :class="{
                    'justify-between': isMobile && sidebarOpen,
                    'justify-center': (!isMobile && (sidebarOpen || (isHovering && !sidebarPinned))) || (isMobile && !sidebarOpen)
                }">
                
                <!-- Logo Utama (tampil saat expanded / hover) -->
                <div x-show="(sidebarOpen || isMobile || (isHovering && !sidebarPinned))" 
                    x-cloak
                    class="flex justify-center w-full"
                    :class="{'hidden': !sidebarOpen && !isHovering && !sidebarPinned}">
                    <a href="/" wire:navigate class="inline-block">
                        <img 
                            src="<?php echo e(asset('images/logo-siix.png')); ?>" 
                            alt="SIIX Portal" 
                            class="h-11 w-auto object-contain image-rendering-auto"
                        />
                    </a>
                </div>

                <!-- Favicon (tampil saat collapsed & tidak hover) -->
                <div x-show="!isMobile && !sidebarOpen && !isHovering && !sidebarPinned"
                    x-cloak
                    class="flex justify-center w-full mt-1">
                    <a href="/" wire:navigate class="inline-block">
                        <img 
                            src="<?php echo e(asset('images/favicon.png')); ?>" 
                            alt="SIIX" 
                            class="h-7 w-7 object-contain"
                        />
                    </a>
                </div>
                
                <!-- Close button for mobile -->
                <button x-show="isMobile && sidebarOpen" 
                        @click="closeMobileSidebar"
                        class="p-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                    <svg class="w-5 h-5 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Search Bar with dropdown results -->
            <div x-show="sidebarOpen || !isMobile || (isHovering && !sidebarPinned && !sidebarOpen)"
                x-cloak
                class="px-3 mb-0 mt-2 relative"
                :class="{'hidden': !sidebarOpen && !isHovering && !sidebarPinned}">
                
                <div class="relative">
                    <input type="text"
                        id="sidebar-search"
                        placeholder="Search..."
                        class="search-input w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        x-model="searchQuery"
                        @input="handleSearchInput"
                        @keydown.escape="clearSearch"
                        @keydown.down.prevent="moveDown"
                        @keydown.up.prevent="moveUp"
                        @keydown.enter.prevent="selectResult">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-zinc-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    
                    <!-- Loading indicator -->
                    <div x-show="searchLoading" class="absolute right-3 top-2.5">
                        <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-500 border-t-transparent"></div>
                    </div>
                </div>
                
                <!-- Dropdown Results - Scrollbar hidden tapi tetap bisa scroll -->
                <div x-show="searchQuery.length >= 2 && (searchResults.length > 0 || searchLoading)" 
                    x-cloak
                    class="absolute left-3 right-3 mt-1 bg-white dark:bg-zinc-800 rounded-lg shadow-lg border border-zinc-200 dark:border-zinc-700 overflow-hidden z-50"
                    style="max-height: 300px; overflow-y: auto; scrollbar-width: none; -ms-overflow-style: none;">
                    
                    <!-- Loading -->
                    <div x-show="searchLoading" class="px-3 py-2 text-xs text-zinc-500 dark:text-zinc-400">
                        <div class="flex items-center gap-2">
                            <div class="animate-spin rounded-full h-3 w-3 border-2 border-blue-500 border-t-transparent"></div>
                            Searching...
                        </div>
                    </div>
                    
                    <!-- Results - Support ESD Equipment & Master Sample -->
                    <template x-for="(result, index) in searchResults" :key="result.id">
                        <a :href="result.url" 
                        @click="clearSearch"
                        class="block px-3 py-2 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors cursor-pointer border-b border-zinc-100 dark:border-zinc-700 last:border-0"
                        :class="{'bg-blue-50 dark:bg-blue-900/30': selectedIndex === index}">
                            <div class="flex items-start gap-2">
                                <!-- Icon -->
                                <div class="flex-shrink-0 mt-0.5">
                                    <!-- Icon untuk Master Sample -->
                                    <template x-if="result.type === 'master_sample'">
                                        <div class="w-6 h-6 rounded-md bg-green-100 dark:bg-green-900/50 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                    </template>
                                    <!-- Icon untuk ESD Equipment -->
                                    <template x-if="result.type !== 'master_sample'">
                                        <div class="w-6 h-6 rounded-md bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                                
                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <!-- Nama / Title -->
                                    <span class="text-xs font-medium text-zinc-900 dark:text-zinc-100" x-text="result.machine_name"></span>
                                    
                                    <!-- Sample info untuk Master Sample (model_name, sample_ok, sample_ng) -->
                                    <div x-show="result.type === 'master_sample'" class="flex flex-wrap gap-x-3 gap-y-1 mt-1.5">
                                        <span x-show="result.sample_ok" class="text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-300">
                                            ✓ OK: <span x-text="result.sample_ok"></span>
                                        </span>
                                        <span x-show="result.sample_ng" class="text-[10px] px-2 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300">
                                            ✗ NG: <span x-text="result.sample_ng"></span>
                                        </span>
                                    </div>
                                    
                                    <!-- Type label untuk ESD Equipment -->
                                    <div x-show="result.type !== 'master_sample'" class="text-[10px] text-zinc-400 dark:text-zinc-500 mt-0.5">
                                        <span x-text="result.type?.replace('_', ' ')?.toUpperCase()"></span>
                                    </div>
                                </div>
                                
                                <!-- Arrow -->
                                <div class="flex-shrink-0">
                                    <svg class="w-3 h-3 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </template>
                    
                    <!-- No results -->
                    <div x-show="!searchLoading && searchResults.length === 0 && searchQuery.length >= 2" 
                        class="px-3 py-4 text-center text-xs text-zinc-500 dark:text-zinc-400">
                        <svg class="w-6 h-6 mx-auto mb-1 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p>No results found</p>
                    </div>
                    
                    <!-- Hint min characters -->
                    <div x-show="searchQuery.length > 0 && searchQuery.length < 2 && !searchLoading" 
                        class="px-3 py-2 text-center text-xs text-zinc-400">
                        Type at least 2 characters
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Navigation -->
            <nav class="p-3 h-[calc(100%-4rem)] overflow-y-auto sidebar-scroll" style="overflow-y: auto !important; max-height: calc(100vh - 4rem);">
                
                <!-- Group: HOME -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('home')" 
                            class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                            :class="{
                                'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                            }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <!-- Home Icon Solid - fixed size 16x16 -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                                    <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Home</span>
                            </div>
                            <!-- Chevron Icon -->
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                :class="{'rotate-180': groups.home.open}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Group Items -->
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.home.open" 
                        x-collapse 
                        class="mt-1 relative">
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        <div class="space-y-1 ml-[30px]">
                        <a href="<?php echo e(route('dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">Main Dashboard</span>
                        </a>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view dcc-dashboard')): ?>
                        <a href="<?php echo e(route('dcc-dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('dcc-dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">DCC Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view hr-dashboard')): ?>
                        <a href="<?php echo e(route('hr-dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr-dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">HR Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view esd-dashboard')): ?>
                        <a href="<?php echo e(route('esd-dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('esd-dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">ESD Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view kaizen-dashboard')): ?>
                        <a href="<?php echo e(route('kaizen-dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('kaizen-dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">Kaizen Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view ms-dashboard')): ?>
                        <a href="<?php echo e(route('prod.ms.dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.ms.dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">MS Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view ticket-dashboard')): ?>
                        <a href="<?php echo e(route('ticket-dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('ticket-dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">Ticket Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily report utility')): ?>
                        <a href="<?php echo e(route('uty.daily-report-dashboard')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('uty.daily-report-dashboard') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge w-4 h-4">
                                <path d="m12 14 4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            <span class="truncate">Utility Dashboard</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view inbox')): ?>
                        <a href="<?php echo e(route('inbox')); ?>" wire:navigate
                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('inbox') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                <path d="M1.5 8.67v8.58a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3V8.67l-8.928 5.493a3 3 0 0 1-3.144 0L1.5 8.67Z" />
                                <path d="M22.5 6.908V6.75a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3v.158l9.714 5.978a1.5 1.5 0 0 0 1.572 0L22.5 6.908Z" />
                            </svg>
                            <span class="truncate">Inbox</span>
                            <?php $inboxCount = App\Helpers\InboxHelper::getTotalInboxCount(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inboxCount > 0): ?>
                            <span class="ml-auto bg-blue-500 text-white text-xs px-1.5 py-0.5 rounded-full"><?php echo e($inboxCount); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <!-- Group: MAINTENANCE -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view maintenance'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('maintenance')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z" clip-rule="evenodd" />
                                    <path d="m10.076 8.64-2.201-2.2V4.874a.75.75 0 0 0-.364-.643l-3.75-2.25a.75.75 0 0 0-.916.113l-.75.75a.75.75 0 0 0-.113.916l2.25 3.75a.75.75 0 0 0 .643.364h1.564l2.062 2.062 1.575-1.297Z" />
                                    <path fill-rule="evenodd" d="m12.556 17.329 4.183 4.182a3.375 3.375 0 0 0 4.773-4.773l-3.306-3.305a6.803 6.803 0 0 1-1.53.043c-.394-.034-.682-.006-.867.042a.589.589 0 0 0-.167.063l-3.086 3.748Zm3.414-1.36a.75.75 0 0 1 1.06 0l1.875 1.876a.75.75 0 1 1-1.06 1.06L15.97 17.03a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Maintenance</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                :class="{'rotate-180': groups.maintenance.open}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.maintenance.open" 
                        x-collapse 
                        class="mt-1 relative">
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        <div class="space-y-1 ml-[30px]">
                            
                            <!-- ========== SUB GROUP: ESD MONITORING (dengan grup existing) ========== -->
                            <div class="relative w-full">
                                <button @click="toggleGroup('esdMonitoringMenu')"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="m20.798 11.012-3.188 3.416L9.462 6.28l4.24-4.542a.75.75 0 0 1 1.272.71L12.982 9.75h7.268a.75.75 0 0 1 .548 1.262ZM3.202 12.988 6.39 9.572l8.148 8.148-4.24 4.542a.75.75 0 0 1-1.272-.71l1.992-7.302H3.75a.75.75 0 0 1-.548-1.262ZM3.53 2.47a.75.75 0 0 0-1.06 1.06l18 18a.75.75 0 1 0 1.06-1.06l-18-18Z" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">ESD Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.esdMonitoringMenu.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdMonitoringMenu.open"
                                    x-collapse class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    <div class="space-y-1 ml-[24px]">

                                        <!-- ===== ESD Management ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdManagement')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path d="M18.75 12.75h1.5a.75.75 0 0 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM12 6a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 6ZM12 18a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 18ZM3.75 6.75h1.5a.75.75 0 1 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM5.25 18.75h-1.5a.75.75 0 0 1 0-1.5h1.5a.75.75 0 0 1 0 1.5ZM3 12a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 3 12ZM9 3.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5ZM12.75 12a2.25 2.25 0 1 1 4.5 0 2.25 2.25 0 0 1-4.5 0ZM9 15.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Management</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdManagement.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdManagement.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.calendar')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.calendar') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.calendar') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Calendar</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.events')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.events') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.events') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Event</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.lockers')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.lockers') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.lockers') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Locker</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.product-qualifications')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.product-qualifications') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.product-qualifications') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Product Qualification</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== Stock Management ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdStock')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path d="M10.464 8.746c.227-.18.497-.311.786-.394v2.795a2.252 2.252 0 0 1-.786-.393c-.394-.313-.546-.681-.546-1.004 0-.323.152-.691.546-1.004ZM12.75 15.662v-2.824c.347.085.664.228.921.421.427.32.579.686.579.991 0 .305-.152.671-.579.991a2.534 2.534 0 0 1-.921.42Z" />
                                                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v.816a3.836 3.836 0 0 0-1.72.756c-.712.566-1.112 1.35-1.112 2.178 0 .829.4 1.612 1.113 2.178.502.4 1.102.647 1.719.756v2.978a2.536 2.536 0 0 1-.921-.421l-.879-.66a.75.75 0 0 0-.9 1.2l.879.66c.533.4 1.169.645 1.821.75V18a.75.75 0 0 0 1.5 0v-.81a4.124 4.124 0 0 0 1.821-.749c.745-.559 1.179-1.344 1.179-2.191 0-.847-.434-1.632-1.179-2.191a4.122 4.122 0 0 0-1.821-.75V8.354c.29.082.559.213.786.393l.415.33a.75.75 0 0 0 .933-1.175l-.415-.33a3.836 3.836 0 0 0-1.719-.755V6Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Stock</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdStock.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdStock.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.materials')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.materials') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.materials') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Material</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.transactions')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.transactions') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.transactions') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Transaction</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== Yearly ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdYearly')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Yearly</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdYearly.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdYearly.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.floorings')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.floorings') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.floorings') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Flooring</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.garments')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.garments') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.garments') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Garment</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.ground-monitor-boxs')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.ground-monitor-boxs') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.ground-monitor-boxs') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Ground Monitor Box</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.jigs')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.jigs') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.jigs') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Jig</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.packagings')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.packagings') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.packagings') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Packaging</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.solderings')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.solderings') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.solderings') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Soldering</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.scissors')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.scissors') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.scissors') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Scissors</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.worksurfaces')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.worksurfaces') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.worksurfaces') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Worksurface</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== Monthly ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdMonthly')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path d="M12.75 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM7.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM8.25 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM9.75 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM10.5 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM12.75 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM14.25 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM16.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM16.5 13.5a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" />
                                                        <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm-3 9.75v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5h-16.5Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Monthly</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdMonthly.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdMonthly.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.equipment-grounds')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.equipment-grounds') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.equipment-grounds') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Equipment Ground</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.ionizers')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.ionizers') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.ionizers') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Ionizer</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.wrist-straps')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.wrist-straps') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.wrist-straps') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Wrist Strap</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== 3 Month (lanjutan) ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdThreeMonth')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path d="M12 11.993a.75.75 0 0 0-.75.75v.006c0 .414.336.75.75.75h.006a.75.75 0 0 0 .75-.75v-.006a.75.75 0 0 0-.75-.75H12ZM12 16.494a.75.75 0 0 0-.75.75v.005c0 .414.335.75.75.75h.005a.75.75 0 0 0 .75-.75v-.005a.75.75 0 0 0-.75-.75H12ZM8.999 17.244a.75.75 0 0 1 .75-.75h.006a.75.75 0 0 1 .75.75v.006a.75.75 0 0 1-.75.75h-.006a.75.75 0 0 1-.75-.75v-.006ZM7.499 16.494a.75.75 0 0 0-.75.75v.005c0 .414.336.75.75.75h.005a.75.75 0 0 0 .75-.75v-.005a.75.75 0 0 0-.75-.75H7.5ZM13.499 14.997a.75.75 0 0 1 .75-.75h.006a.75.75 0 0 1 .75.75v.005a.75.75 0 0 1-.75.75h-.006a.75.75 0 0 1-.75-.75v-.005ZM14.25 16.494a.75.75 0 0 0-.75.75v.006c0 .414.335.75.75.75h.005a.75.75 0 0 0 .75-.75v-.006a.75.75 0 0 0-.75-.75h-.005ZM15.75 14.995a.75.75 0 0 1 .75-.75h.005a.75.75 0 0 1 .75.75v.006a.75.75 0 0 1-.75.75H16.5a.75.75 0 0 1-.75-.75v-.006ZM13.498 12.743a.75.75 0 0 1 .75-.75h2.25a.75.75 0 1 1 0 1.5h-2.25a.75.75 0 0 1-.75-.75ZM6.748 14.993a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5a.75.75 0 0 1-.75-.75Z" />
                                                        <path fill-rule="evenodd" d="M18 2.993a.75.75 0 0 0-1.5 0v1.5h-9V2.994a.75.75 0 1 0-1.5 0v1.497h-.752a3 3 0 0 0-3 3v11.252a3 3 0 0 0 3 3h13.5a3 3 0 0 0 3-3V7.492a3 3 0 0 0-3-3H18V2.993ZM3.748 18.743v-7.5a1.5 1.5 0 0 1 1.5-1.5h13.5a1.5 1.5 0 0 1 1.5 1.5v7.5a1.5 1.5 0 0 1-1.5 1.5h-13.5a1.5 1.5 0 0 1-1.5-1.5Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">3 Month</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdThreeMonth.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdThreeMonth.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.magazines')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.magazines') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.magazines') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Magazine</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== Weekly ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdWeekly')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M1.5 5.625c0-1.036.84-1.875 1.875-1.875h17.25c1.035 0 1.875.84 1.875 1.875v12.75c0 1.035-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 0 1 1.5 18.375V5.625ZM21 9.375A.375.375 0 0 0 20.625 9h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5a.375.375 0 0 0 .375-.375v-1.5Zm0 3.75a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5a.375.375 0 0 0 .375-.375v-1.5Zm0 3.75a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5a.375.375 0 0 0 .375-.375v-1.5ZM10.875 18.75a.375.375 0 0 0 .375-.375v-1.5a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5ZM3.375 15h7.5a.375.375 0 0 0 .375-.375v-1.5a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375Zm0-3.75h7.5a.375.375 0 0 0 .375-.375v-1.5A.375.375 0 0 0 10.875 9h-7.5A.375.375 0 0 0 3 9.375v1.5c0 .207.168.375.375.375Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Weekly</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdWeekly.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdWeekly.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.showers')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.showers') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.showers') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Shower</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== Daily ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdDaily')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Daily</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdDaily.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdDaily.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.insulatif-checks')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.insulatif-checks') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.insulatif-checks') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Insulatif Check</span>
                                                    </a>
                                                    <a href="<?php echo e(route('esd.patrols')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.patrols') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.patrols') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Patrol</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== New Admission ===== -->
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('esdNewAdmission')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M9.75 6.75h-3a3 3 0 0 0-3 3v7.5a3 3 0 0 0 3 3h7.5a3 3 0 0 0 3-3v-7.5a3 3 0 0 0-3-3h-3V1.5a.75.75 0 0 0-1.5 0v5.25Zm0 0h1.5v5.69l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 1 1 1.06-1.06l1.72 1.72V6.75Z" clip-rule="evenodd" />
                                                        <path d="M7.151 21.75a2.999 2.999 0 0 0 2.599 1.5h7.5a3 3 0 0 0 3-3v-7.5c0-1.11-.603-2.08-1.5-2.599v7.099a4.5 4.5 0 0 1-4.5 4.5H7.151Z" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">New Admission</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.esdNewAdmission.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.esdNewAdmission.open"
                                                x-collapse class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                <div class="space-y-1 ml-[24px]">
                                                    <a href="<?php echo e(route('esd.gloves')); ?>" wire:navigate
                                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors <?php echo e(request()->routeIs('esd.gloves') ? 'menu-active' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>">
                                                        <span class="w-2 h-2 rounded-full <?php echo e(request()->routeIs('esd.gloves') ? 'bg-blue-500' : 'bg-zinc-400 dark:bg-zinc-500'); ?>"></span>
                                                        <span class="truncate">Glove</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            
                            <!-- MTC Monitoring as SUB GROUP -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view mtc-monitoring'])): ?>
                            <div class="relative w-full">
                                <!-- SUB GRUP 2: MTC Monitoring -->
                                <button @click="toggleGroup('mtcMonitoring')"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon MTC (cog) -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-cog-icon lucide-cog w-4 h-4">
                                            <path d="M11 10.27 7 3.34"/>
                                            <path d="m11 13.73-4 6.93"/>
                                            <path d="M12 22v-2"/>
                                            <path d="M12 2v2"/>
                                            <path d="M14 12h8"/>
                                            <path d="m17 20.66-1-1.73"/>
                                            <path d="m17 3.34-1 1.73"/>
                                            <path d="M2 12h2"/>
                                            <path d="m20.66 17-1.73-1"/>
                                            <path d="m20.66 7-1.73 1"/>
                                            <path d="m3.34 17 1.73-1"/>
                                            <path d="m3.34 7 1.73 1"/>
                                            <circle cx="12" cy="12" r="2"/>
                                            <circle cx="12" cy="12" r="8"/>
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">MTC Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.mtcMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <!-- Konten Sub Grup 2: MTC Monitoring -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.mtcMonitoring.open"
                                    x-collapse
                                    class="mt-1 relative">
                                    <!-- Garis vertikal Sub Grup 2 -->
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>

                                    <div class="space-y-1 ml-[24px]">

                                        <!-- ========== SUB GRUP 3: MONITORING ========== -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view mtc-monitoring'])): ?>
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('mtcMonitoringMenu')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <!-- Icon Monitoring (chart) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 0 1 8.25-8.25.75.75 0 0 1 .75.75v6.75H18a.75.75 0 0 1 .75.75 8.25 8.25 0 0 1-16.5 0Z" clip-rule="evenodd" />
                                                        <path fill-rule="evenodd" d="M12.75 3a.75.75 0 0 1 .75-.75 8.25 8.25 0 0 1 8.25 8.25.75.75 0 0 1-.75.75h-7.5a.75.75 0 0 1-.75-.75V3Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Monitoring</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.mtcMonitoringMenu.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>

                                            <!-- Items Sub Grup 3: Monitoring -->
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.mtcMonitoringMenu.open"
                                                x-collapse
                                                class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>

                                                <div class="space-y-1 ml-[24px]">
                                                    <!-- Daily Dashboard -->
                                                    <a href="<?php echo e(route('mtc.daily-dashboard')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.daily-dashboard') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Daily Routine</span>
                                                    </a>

                                                    <!-- Stencil Dashboard -->
                                                    <a href="<?php echo e(route('mtc.stencil-dashboard')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.stencil-dashboard') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M3 4.875C3 3.839 3.84 3 4.875 3h4.5c1.036 0 1.875.84 1.875 1.875v4.5c0 1.036-.84 1.875-1.875 1.875h-4.5A1.875 1.875 0 0 1 3 9.375v-4.5ZM4.875 4.5a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5Zm7.875.375c0-1.036.84-1.875 1.875-1.875h4.5C20.16 3 21 3.84 21 4.875v4.5c0 1.036-.84 1.875-1.875 1.875h-4.5a1.875 1.875 0 0 1-1.875-1.875v-4.5Zm1.875-.375a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5ZM6 6.75A.75.75 0 0 1 6.75 6h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75A.75.75 0 0 1 6 7.5v-.75Zm9.75 0A.75.75 0 0 1 16.5 6h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75ZM3 14.625c0-1.036.84-1.875 1.875-1.875h4.5c1.036 0 1.875.84 1.875 1.875v4.5c0 1.035-.84 1.875-1.875 1.875h-4.5A1.875 1.875 0 0 1 3 19.125v-4.5Zm1.875-.375a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5Zm7.875-.75a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm6 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75ZM6 16.5a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm9.75 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm-3 3a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm6 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Stencil</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- ========== SUB GRUP 3: MASTER ========== -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view mtc-monitoring'])): ?>
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('mtcMaster')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <!-- Icon Master (database) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path d="M21 6.375c0 2.692-4.03 4.875-9 4.875S3 9.067 3 6.375 7.03 1.5 12 1.5s9 2.183 9 4.875Z" />
                                                        <path d="M12 12.75c2.685 0 5.19-.586 7.078-1.609a8.283 8.283 0 0 0 1.897-1.384c.016.121.025.244.025.368C21 12.817 16.97 15 12 15s-9-2.183-9-4.875c0-.124.009-.247.025-.368a8.285 8.285 0 0 0 1.897 1.384C6.809 12.164 9.315 12.75 12 12.75Z" />
                                                        <path d="M12 16.5c2.685 0 5.19-.586 7.078-1.609a8.282 8.282 0 0 0 1.897-1.384c.016.121.025.244.025.368 0 2.692-4.03 4.875-9 4.875s-9-2.183-9-4.875c0-.124.009-.247.025-.368a8.284 8.284 0 0 0 1.897 1.384C6.809 15.914 9.315 16.5 12 16.5Z" />
                                                        <path d="M12 20.25c2.685 0 5.19-.586 7.078-1.609a8.282 8.282 0 0 0 1.897-1.384c.016.121.025.244.025.368 0 2.692-4.03 4.875-9 4.875s-9-2.183-9-4.875c0-.124.009-.247.025-.368a8.284 8.284 0 0 0 1.897 1.384C6.809 19.664 9.315 20.25 12 20.25Z" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Master</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.mtcMaster.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>

                                            <!-- Items Sub Grup 3: Master -->
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.mtcMaster.open"
                                                x-collapse
                                                class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>

                                                <div class="space-y-1 ml-[24px]">
                                                    <!-- Master Areas -->
                                                    <a href="<?php echo e(route('mtc.master-areas')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.master-areas') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M8.161 2.58a1.875 1.875 0 0 1 1.678 0l4.993 2.498c.106.052.23.052.336 0l3.869-1.935A1.875 1.875 0 0 1 21.75 4.82v12.485c0 .71-.401 1.36-1.037 1.677l-4.875 2.437a1.875 1.875 0 0 1-1.676 0l-4.994-2.497a.375.375 0 0 0-.336 0l-3.868 1.935A1.875 1.875 0 0 1 2.25 19.18V6.695c0-.71.401-1.36 1.036-1.677l4.875-2.437ZM9 6a.75.75 0 0 1 .75.75V15a.75.75 0 0 1-1.5 0V6.75A.75.75 0 0 1 9 6Zm6.75 3a.75.75 0 0 0-1.5 0v8.25a.75.75 0 0 0 1.5 0V9Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Area</span>
                                                    </a>

                                                    <!-- Master Locations -->
                                                    <a href="<?php echo e(route('mtc.master-locations')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.master-locations') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Location</span>
                                                    </a>

                                                    <!-- Master Lines -->
                                                    <a href="<?php echo e(route('mtc.master-lines')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.master-lines') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M3 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 5.25Zm0 4.5A.75.75 0 0 1 3.75 9h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 9.75Zm0 4.5a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Zm0 4.5a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Line</span>
                                                    </a>

                                                    <!-- Master Machines -->
                                                    <a href="<?php echo e(route('mtc.master-machines')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.master-machines') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path d="M3.75 6a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h16.5A2.25 2.25 0 0 0 22.5 17.25v-9A2.25 2.25 0 0 0 20.25 6H3.75ZM4.5 9a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 0 1.5h-.75A.75.75 0 0 1 4.5 9Zm1.5 3.75a.75.75 0 0 0 0 1.5h.75a.75.75 0 0 0 0-1.5h-.75Zm-1.5 3.75a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 0 1.5h-.75a.75.75 0 0 1-.75-.75ZM9.75 9a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 9.75 9Zm0 3.75a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5a.75.75 0 0 1-.75-.75Zm0 3.75a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5a.75.75 0 0 1-.75-.75Z" />
                                                        </svg>
                                                        <span class="truncate">Master Machine</span>
                                                    </a>

                                                    <!-- Stencil Master -->
                                                    <a href="<?php echo e(route('mtc.stencil.index')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('mtc.stencil.index') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M1.5 7.125c0-1.036.84-1.875 1.875-1.875h6c1.036 0 1.875.84 1.875 1.875v3.75c0 1.036-.84 1.875-1.875 1.875h-6A1.875 1.875 0 0 1 1.5 10.875v-3.75Zm12 1.5c0-1.036.84-1.875 1.875-1.875h5.25c1.035 0 1.875.84 1.875 1.875v8.25c0 1.035-.84 1.875-1.875 1.875h-5.25a1.875 1.875 0 0 1-1.875-1.875v-8.25ZM3 16.125c0-1.036.84-1.875 1.875-1.875h5.25c1.036 0 1.875.84 1.875 1.875v2.25c0 1.035-.84 1.875-1.875 1.875h-5.25A1.875 1.875 0 0 1 3 18.375v-2.25Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Stencil</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- ========== SUB GROUP: UTILITY MONITORING ========== -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view daily report utility'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('utilityMonitoring')"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon Utility (bolt) -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M14.615 1.595a.75.75 0 0 1 .359.852L12.982 9.75h7.268a.75.75 0 0 1 .548 1.262l-10.5 11.25a.75.75 0 0 1-1.272-.71l1.992-7.302H3.75a.75.75 0 0 1-.548-1.262l10.5-11.25a.75.75 0 0 1 .913-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Utility Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.utilityMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <!-- Sub-group: Daily Report -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.utilityMonitoring.open"
                                    x-collapse
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>

                                    <div class="space-y-1 ml-[24px]">
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('dailyReportUtility')"
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <!-- Icon Daily Report (clipboard) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                        <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Daily Report</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)"
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.dailyReportUtility.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>

                                            <!-- Sub-group items: Report -->
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.dailyReportUtility.open"
                                                x-collapse
                                                class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>

                                                <div class="space-y-1 ml-[24px]">
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily report utility')): ?>
                                                    <a href="<?php echo e(route('uty.daily-report-utility')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('uty.daily-report-utility') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Report</span>
                                                    </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Locker Monitoring - Hanya untuk yang punya view locker -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view locker')): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('lockerMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon Locker -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Locker Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.lockerMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Locker Monitoring -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.lockerMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">

                                        <!-- Locker Management -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view locker')): ?>
                                        <a href="<?php echo e(route('esd.locker-management')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('esd.locker-management') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Locker Management</span>
                                        </a>
                                        <?php endif; ?>

                                        <!-- Uniform Management -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view esd uniform')): ?>
                                        <a href="<?php echo e(route('esd.uniform-recipients')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('esd.uniform-recipients') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Uniform Send Email</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Group: PRODUCTION -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view production'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('production')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M9.315 7.584C12.195 3.883 16.695 1.5 21.75 1.5a.75.75 0 0 1 .75.75c0 5.056-2.383 9.555-6.084 12.436A6.75 6.75 0 0 1 9.75 22.5a.75.75 0 0 1-.75-.75v-4.131A15.838 15.838 0 0 1 6.382 15H2.25a.75.75 0 0 1-.75-.75 6.75 6.75 0 0 1 7.815-6.666ZM15 6.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z" clip-rule="evenodd" />
                                    <path d="M5.26 17.242a.75.75 0 1 0-.897-1.203 5.243 5.243 0 0 0-2.05 5.022.75.75 0 0 0 .625.627 5.243 5.243 0 0 0 5.022-2.051.75.75 0 1 0-1.202-.897 3.744 3.744 0 0 1-3.008 1.51c0-1.23.592-2.323 1.51-3.008Z" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Production</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                :class="{'rotate-180': groups.production.open}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.production.open" 
                        x-collapse 
                        class="mt-1 relative">
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        <div class="space-y-1 ml-[30px]">
                            <!--<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view kaizen')): ?>-->
                            <!-- Kaizen Monitoring -->
                            <!--<a href="<?php echo e(route('prod.kaizens')); ?>" wire:navigate
                            class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.kaizens') ? 'menu-active' : ''); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M12 1.5a.75.75 0 0 1 .75.75V4.5a.75.75 0 0 1-1.5 0V2.25A.75.75 0 0 1 12 1.5ZM5.636 4.136a.75.75 0 0 1 1.06 0l1.592 1.591a.75.75 0 0 1-1.061 1.06l-1.591-1.59a.75.75 0 0 1 0-1.061Zm12.728 0a.75.75 0 0 1 0 1.06l-1.591 1.592a.75.75 0 0 1-1.06-1.061l1.59-1.591a.75.75 0 0 1 1.061 0Zm-6.816 4.496a.75.75 0 0 1 .82.311l5.228 7.917a.75.75 0 0 1-.777 1.148l-2.097-.43 1.045 3.9a.75.75 0 0 1-1.45.388l-1.044-3.899-1.601 1.42a.75.75 0 0 1-1.247-.606l.569-9.47a.75.75 0 0 1 .554-.68ZM3 10.5a.75.75 0 0 1 .75-.75H6a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 10.5Zm14.25 0a.75.75 0 0 1 .75-.75h2.25a.75.75 0 0 1 0 1.5H18a.75.75 0 0 1-.75-.75Zm-8.962 3.712a.75.75 0 0 1 0 1.061l-1.591 1.591a.75.75 0 1 1-1.061-1.06l1.591-1.592a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                </svg>
                                <span class="truncate">Kaizen Monitoring</span>
                            </a>
                            <?php endif; ?> -->
                            
                            <!-- FCT Monitoring as SUB GROUP -->
                            <!--<div class="relative w-full">
                                <button @click="toggleGroup('fctMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="M16.5 7.5h-9v9h9v-9Z" />
                                            <path fill-rule="evenodd" d="M8.25 2.25A.75.75 0 0 1 9 3v.75h2.25V3a.75.75 0 0 1 1.5 0v.75H15V3a.75.75 0 0 1 1.5 0v.75h.75a3 3 0 0 1 3 3v.75H21A.75.75 0 0 1 21 9h-.75v2.25H21a.75.75 0 0 1 0 1.5h-.75V15H21a.75.75 0 0 1 0 1.5h-.75v.75a3 3 0 0 1-3 3h-.75V21a.75.75 0 0 1-1.5 0v-.75h-2.25V21a.75.75 0 0 1-1.5 0v-.75H9V21a.75.75 0 0 1-1.5 0v-.75h-.75a3 3 0 0 1-3-3v-.75H3A.75.75 0 0 1 3 15h.75v-2.25H3a.75.75 0 0 1 0-1.5h.75V9H3a.75.75 0 0 1 0-1.5h.75v-.75a3 3 0 0 1 3-3h.75V3a.75.75 0 0 1 .75-.75ZM6 6.75A.75.75 0 0 1 6.75 6h10.5a.75.75 0 0 1 .75.75v10.5a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V6.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">FCT Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.fctMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                            <-- Sub-group items for FCT Monitoring -->
                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.fctMonitoring.open" 
                                x-collapse 
                                class="mt-1 relative">
                                <!-- Sub garis vertikal untuk FCT items -->
                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                
                                <div class="space-y-1 ml-[24px]">
                                    <!-- FCT -->
                                    <a href="<?php echo e(route('pcb-scan.fct')); ?>" wire:navigate
                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('pcb-scan.fct') ? 'menu-active' : ''); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="M16.5 7.5h-9v9h9v-9Z" />
                                            <path fill-rule="evenodd" d="M8.25 2.25A.75.75 0 0 1 9 3v.75h2.25V3a.75.75 0 0 1 1.5 0v.75H15V3a.75.75 0 0 1 1.5 0v.75h.75a3 3 0 0 1 3 3v.75H21A.75.75 0 0 1 21 9h-.75v2.25H21a.75.75 0 0 1 0 1.5h-.75V15H21a.75.75 0 0 1 0 1.5h-.75v.75a3 3 0 0 1-3 3h-.75V21a.75.75 0 0 1-1.5 0v-.75h-2.25V21a.75.75 0 0 1-1.5 0v-.75H9V21a.75.75 0 0 1-1.5 0v-.75h-.75a3 3 0 0 1-3-3v-.75H3A.75.75 0 0 1 3 15h.75v-2.25H3a.75.75 0 0 1 0-1.5h.75V9H3a.75.75 0 0 1 0-1.5h.75v-.75a3 3 0 0 1 3-3h.75V3a.75.75 0 0 1 .75-.75ZM6 6.75A.75.75 0 0 1 6.75 6h10.5a.75.75 0 0 1 .75.75v10.5a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V6.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="truncate">FCT</span>
                                    </a>
                                    
                                    <!-- LED Test -->
                                    <a href="<?php echo e(route('pcb-scan.led-test')); ?>" wire:navigate
                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('pcb-scan.led-test') ? 'menu-active' : ''); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="truncate">LED Test</span>
                                    </a>
                                    
                                    <!-- Visual Inspection -->
                                    <a href="<?php echo e(route('pcb-scan.visual-inspection')); ?>" wire:navigate
                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('pcb-scan.visual-inspection') ? 'menu-active' : ''); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                                            <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.49 4.467-5.705 7.69-10.675 7.69-4.973 0-9.19-3.223-10.678-7.69a2.25 2.25 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="truncate">Visual Inspection</span>
                                    </a>
                                    
                                    <!-- Leader -->
                                    <a href="<?php echo e(route('pcb-scan.leader.index')); ?>" wire:navigate
                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('pcb-scan.leader.index') ? 'menu-active' : ''); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 00-.722-.516 11.209 11.209 0 01-7.877-3.08zM12 9a.75.75 0 01.75.75v2.25h2.25a.75.75 0 010 1.5h-2.25v2.25a.75.75 0 01-1.5 0v-2.25H9a.75.75 0 010-1.5h2.25V9.75A.75.75 0 0112 9z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="truncate">Leader</span>
                                    </a>
                                </div>
                            </div>
                            
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view wip'])): ?>
                            <!-- WIP Monitoring as SUB GROUP -->
                            <div class="relative w-full">
                                <button @click="toggleGroup('wipMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M3 4.875C3 3.839 3.84 3 4.875 3h4.5c1.036 0 1.875.84 1.875 1.875v4.5c0 1.036-.84 1.875-1.875 1.875h-4.5A1.875 1.875 0 0 1 3 9.375v-4.5ZM4.875 4.5a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5Zm7.875.375c0-1.036.84-1.875 1.875-1.875h4.5C20.16 3 21 3.84 21 4.875v4.5c0 1.036-.84 1.875-1.875 1.875h-4.5a1.875 1.875 0 0 1-1.875-1.875v-4.5Zm1.875-.375a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5ZM6 6.75A.75.75 0 0 1 6.75 6h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75A.75.75 0 0 1 6 7.5v-.75Zm9.75 0A.75.75 0 0 1 16.5 6h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75ZM3 14.625c0-1.036.84-1.875 1.875-1.875h4.5c1.036 0 1.875.84 1.875 1.875v4.5c0 1.035-.84 1.875-1.875 1.875h-4.5A1.875 1.875 0 0 1 3 19.125v-4.5Zm1.875-.375a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5Zm7.875-.75a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm6 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75ZM6 16.5a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm9.75 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm-3 3a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm6 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">WIP Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.wipMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for WIP Monitoring -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.wipMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <!-- Sub garis vertikal untuk WIP items -->
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <!-- Master Model -->
                                        <a href="<?php echo e(route('prod.master-models')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.master-models') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                                <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Master Model</span>
                                        </a>
                                        <!-- Master WIP -->
                                        <a href="<?php echo e(route('prod.wip.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.wip.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M9.97.97a.75.75 0 0 1 1.06 0l3 3a.75.75 0 0 1-1.06 1.06l-1.72-1.72v3.44h-1.5V3.31L8.03 5.03a.75.75 0 0 1-1.06-1.06l3-3ZM9.75 6.75v6a.75.75 0 0 0 1.5 0v-6h3a3 3 0 0 1 3 3v7.5a3 3 0 0 1-3 3h-7.5a3 3 0 0 1-3-3v-7.5a3 3 0 0 1 3-3h3Z" />
                                                <path d="M7.151 21.75a2.999 2.999 0 0 0 2.599 1.5h7.5a3 3 0 0 0 3-3v-7.5c0-1.11-.603-2.08-1.5-2.599v7.099a4.5 4.5 0 0 1-4.5 4.5H7.151Z" />
                                            </svg>
                                            <span class="truncate">Master WIP</span>
                                        </a>
                                        <!-- Master Rack Lose -->
                                        <a href="<?php echo e(route('prod.rack-lose')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.rack-lose') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M9.75 6.75h-3a3 3 0 0 0-3 3v7.5a3 3 0 0 0 3 3h7.5a3 3 0 0 0 3-3v-7.5a3 3 0 0 0-3-3h-3V1.5a.75.75 0 0 0-1.5 0v5.25Zm0 0h1.5v5.69l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 1 1 1.06-1.06l1.72 1.72V6.75Z" clip-rule="evenodd" />
                                                <path d="M7.151 21.75a2.999 2.999 0 0 0 2.599 1.5h7.5a3 3 0 0 0 3-3v-7.5c0-1.11-.603-2.08-1.5-2.599v7.099a4.5 4.5 0 0 1-4.5 4.5H7.151Z" />
                                            </svg>
                                            <span class="truncate">Master Rack Lose</span>
                                        </a>
                                        <!-- Report -->
                                        <a href="<?php echo e(route('prod.history')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.history') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.875 1.5C6.839 1.5 6 2.34 6 3.375v2.99c-.426.053-.851.11-1.274.174-1.454.218-2.476 1.483-2.476 2.917v6.294a3 3 0 0 0 3 3h.27l-.155 1.705A1.875 1.875 0 0 0 7.232 22.5h9.536a1.875 1.875 0 0 0 1.867-2.045l-.155-1.705h.27a3 3 0 0 0 3-3V9.456c0-1.434-1.022-2.7-2.476-2.917A48.716 48.716 0 0 0 18 6.366V3.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM16.5 6.205v-2.83A.375.375 0 0 0 16.125 3h-8.25a.375.375 0 0 0-.375.375v2.83a49.353 49.353 0 0 1 9 0Zm-.217 8.265c.178.018.317.16.333.337l.526 5.784a.375.375 0 0 1-.374.409H7.232a.375.375 0 0 1-.374-.409l.526-5.784a.373.373 0 0 1 .333-.337 41.741 41.741 0 0 1 8.566 0Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Report</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view master sample'])): ?>
                            <!-- MS Monitoring as SUB GROUP -->
                            <div class="relative w-full">
                                <button @click="toggleGroup('msMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circuit-board-icon lucide-circuit-board">
                                            <rect width="18" height="18" x="3" y="3" rx="2"/>
                                            <path d="M11 9h4a2 2 0 0 0 2-2V3"/>
                                            <circle cx="9" cy="9" r="2"/>
                                            <path d="M7 21v-4a2 2 0 0 1 2-2h4"/>
                                            <circle cx="15" cy="15" r="2"/>
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">MS Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.msMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for MS Monitoring -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.msMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <!-- Sub garis vertikal untuk MS items -->
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view master sample'])): ?>
                                        <!-- Master Sample -->
                                        <a href="<?php echo e(route('prod.ms.master-sample')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.ms.master-sample') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                                <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Master Sample</span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view master sample rack'])): ?>
                                        <!-- Master Rack -->
                                        <a href="<?php echo e(route('prod.ms.master-rack')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.ms.master-rack') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M5.507 4.048A3 3 0 0 1 7.785 3h8.43a3 3 0 0 1 2.278 1.048l1.722 2.008A4.533 4.533 0 0 0 19.5 6h-15c-.243 0-.482.02-.715.056l1.722-2.008Z" />
                                                <path fill-rule="evenodd" d="M1.5 10.5a3 3 0 0 1 3-3h15a3 3 0 1 1 0 6h-15a3 3 0 0 1-3-3Zm15 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm2.25.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM4.5 15a3 3 0 1 0 0 6h15a3 3 0 1 0 0-6h-15Zm11.25 3.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM19.5 18a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Master Rack</span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view master sample task'])): ?>
                                        <!--Approval -->
                                        <a href="<?php echo e(route('prod.ms.sample-checks')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.ms.sample-checks') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 1 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Task</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view result patrol'])): ?>
                            <!-- Patrol Monitoring as SUB GROUP -->
                            <div class="relative w-full">
                                <button @click="toggleGroup('patrolMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 0 0 0-1.5h-3.75V6Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Patrol Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.patrolMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Patrol Monitoring -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.patrolMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <!-- Sub garis vertikal untuk Patrol items -->
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view standard patrol'])): ?>
                                        <!-- Standard Check -->
                                        <a href="<?php echo e(route('prod.patrol.standard-patrol')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.patrol.standard-patrol') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Standard Patrol</span>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view category patrol'])): ?>
                                        <!-- Category -->
                                        <a href="<?php echo e(route('prod.patrol.category-patrol')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.patrol.category-patrol') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M7.5 3.375c0-1.036.84-1.875 1.875-1.875h.375a3.75 3.75 0 0 1 3.75 3.75v1.875C13.5 8.161 14.34 9 15.375 9h1.875A3.75 3.75 0 0 1 21 12.75v3.375C21 17.16 20.16 18 19.125 18h-9.75A1.875 1.875 0 0 1 7.5 16.125V3.375Z" />
                                                <path d="M15 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 17.25 7.5h-1.875A.375.375 0 0 1 15 7.125V5.25ZM4.875 6H6v10.125A3.375 3.375 0 0 0 9.375 19.5H16.5v1.125c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V7.875C3 6.839 3.84 6 4.875 6Z" />
                                            </svg>
                                            <span class="truncate">Category</span>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view result patrol'])): ?>
                                        <!-- Result Patrol -->
                                        <a href="<?php echo e(route('prod.patrol.result-patrol.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.patrol.result-patrol.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Result Patrol</span>
                                        </a>
                                        <?php endif; ?>
                                        
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view tray monitoring'])): ?>
                            <!-- ========== SUB GROUP: TRAY MONITORING ========== -->
                            <div class="relative w-full">
                                <button @click="toggleGroup('trayMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon Tray (box stack) -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                            <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Tray Monitoring</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.trayMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <!-- Sub-group items Tray Monitoring -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.trayMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">

                                        <!-- ========== SUB SUB GROUP: MASTER ========== -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view master rack', 'view master locator', 'view master tray'])): ?>
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('trayMaster')" 
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <!-- Icon Master (database) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path d="M21 6.375c0 2.692-4.03 4.875-9 4.875S3 9.067 3 6.375 7.03 1.5 12 1.5s9 2.183 9 4.875Z" />
                                                        <path d="M12 12.75c2.685 0 5.19-.586 7.078-1.609a8.283 8.283 0 0 0 1.897-1.384c.016.121.025.244.025.368C21 12.817 16.97 15 12 15s-9-2.183-9-4.875c0-.124.009-.247.025-.368a8.285 8.285 0 0 0 1.897 1.384C6.809 12.164 9.315 12.75 12 12.75Z" />
                                                        <path d="M12 16.5c2.685 0 5.19-.586 7.078-1.609a8.282 8.282 0 0 0 1.897-1.384c.016.121.025.244.025.368 0 2.692-4.03 4.875-9 4.875s-9-2.183-9-4.875c0-.124.009-.247.025-.368a8.284 8.284 0 0 0 1.897 1.384C6.809 15.914 9.315 16.5 12 16.5Z" />
                                                        <path d="M12 20.25c2.685 0 5.19-.586 7.078-1.609a8.282 8.282 0 0 0 1.897-1.384c.016.121.025.244.025.368 0 2.692-4.03 4.875-9 4.875s-9-2.183-9-4.875c0-.124.009-.247.025-.368a8.284 8.284 0 0 0 1.897 1.384C6.809 19.664 9.315 20.25 12 20.25Z" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Master</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.trayMaster.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>

                                            <!-- Items Master -->
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.trayMaster.open" 
                                                x-collapse 
                                                class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                
                                                <div class="space-y-1 ml-[24px]">
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view master rack')): ?>
                                                    <!-- Master Rack -->
                                                    <a href="<?php echo e(route('prod.tray.master-rack')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.tray.master-rack') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path d="M5.507 4.048A3 3 0 0 1 7.785 3h8.43a3 3 0 0 1 2.278 1.048l1.722 2.008A4.533 4.533 0 0 0 19.5 6h-15c-.243 0-.482.02-.715.056l1.722-2.008Z" />
                                                            <path fill-rule="evenodd" d="M1.5 10.5a3 3 0 0 1 3-3h15a3 3 0 1 1 0 6h-15a3 3 0 0 1-3-3Zm15 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm2.25.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM4.5 15a3 3 0 1 0 0 6h15a3 3 0 1 0 0-6h-15Zm11.25 3.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM19.5 18a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Rack</span>
                                                    </a>
                                                    <?php endif; ?>

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view master locator')): ?>
                                                    <!-- Master Locator -->
                                                    <a href="<?php echo e(route('prod.tray.master-locator')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.tray.master-locator') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Locator</span>
                                                    </a>
                                                    <?php endif; ?>

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view master tray')): ?>
                                                    <!-- Master Tray -->
                                                    <a href="<?php echo e(route('prod.tray.master-tray')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.tray.master-tray') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                                            <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Master Tray</span>
                                                    </a>
                                                    <?php endif; ?>

                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- ========== SUB SUB GROUP: TRANSACTION ========== -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view tray transaction'])): ?>
                                        <div class="relative w-full">
                                            <button @click="toggleGroup('trayTransaction')" 
                                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <!-- Icon Transaction (arrows) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                        <path fill-rule="evenodd" d="M15.97 2.47a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06l3.22-3.22H7.5a.75.75 0 0 1 0-1.5h11.69l-3.22-3.22a.75.75 0 0 1 0-1.06Zm-7.94 9a.75.75 0 0 1 0 1.06l-3.22 3.22H16.5a.75.75 0 0 1 0 1.5H4.81l3.22 3.22a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                                        class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Transaction</span>
                                                </div>
                                                <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                                    class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                                    :class="{'rotate-180': groups.trayTransaction.open}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>

                                            <!-- Items Transaction -->
                                            <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.trayTransaction.open" 
                                                x-collapse 
                                                class="mt-1 relative">
                                                <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                                
                                                <div class="space-y-1 ml-[24px]">
                                                    <!-- Transaction In -->
                                                    <a href="<?php echo e(route('prod.tray.transaction')); ?>" wire:navigate
                                                    class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.tray.transaction') ? 'menu-active' : ''); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                                                        </svg>
                                                        <span class="truncate">Tray Transaction</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Group: DCC -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view departments', 'view submissions', 'view submissions one user'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('dcc')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                    <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">DCC</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                 class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                 :class="{'rotate-180': groups.dcc.open}"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.dcc.open" 
                         x-collapse 
                         class="mt-1 relative">
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        <div class="space-y-1 ml-[30px]">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view departments')): ?>
                        <a href="<?php echo e(route('dcc.departments')); ?>" wire:navigate
                           class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('dcc.departments') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                <path d="M19.006 3.705a.75.75 0 1 0-.512-1.41L6 6.838V3a.75.75 0 0 0-.75-.75h-1.5A.75.75 0 0 0 3 3v4.93l-1.006.365a.75.75 0 0 0 .512 1.41l16.5-6Z" />
                                <path fill-rule="evenodd" d="M3.019 11.114 18 5.667v3.421l4.006 1.457a.75.75 0 1 1-.512 1.41l-.494-.18v8.475h.75a.75.75 0 0 1 0 1.5H2.25a.75.75 0 0 1 0-1.5H3v-9.129l.019-.007ZM18 20.25v-9.566l1.5.546v9.02H18Zm-9-6a.75.75 0 0 0-.75.75v4.5c0 .414.336.75.75.75h3a.75.75 0 0 0 .75-.75V15a.75.75 0 0 0-.75-.75H9Z" clip-rule="evenodd" />
                            </svg>
                            <span class="truncate">Departments</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view submissions', 'view submissions one user'])): ?>
                        <a href="<?php echo e(route('dcc.submissions')); ?>" wire:navigate
                           class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('dcc.submissions') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                <path fill-rule="evenodd" d="M9.75 6.75h-3a3 3 0 0 0-3 3v7.5a3 3 0 0 0 3 3h7.5a3 3 0 0 0 3-3v-7.5a3 3 0 0 0-3-3h-3V1.5a.75.75 0 0 0-1.5 0v5.25Zm0 0h1.5v5.69l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 1 1 1.06-1.06l1.72 1.72V6.75Z" clip-rule="evenodd" />
                                <path d="M7.151 21.75a2.999 2.999 0 0 0 2.599 1.5h7.5a3 3 0 0 0 3-3v-7.5c0-1.11-.603-2.08-1.5-2.599v7.099a4.5 4.5 0 0 1-4.5 4.5H7.151Z" />
                            </svg>
                            <span class="truncate">Submissions</span>
                        </a>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Group: HR -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view employee', 'view comelate employee', 'view violation employee', 'view employee call', 'view uniform request','view uniform request one user', 'view absence report'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('hr')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                                    <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">HR</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                :class="{'rotate-180': groups.hr.open}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.hr.open" 
                        x-collapse 
                        class="mt-1 relative">
                        <!-- Garis vertikal utama HR -->
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        
                        <div class="space-y-1 ml-[30px]">
                            
                            <!-- ========== SUB GROUP: MASTER ========== -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view employee')): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('hrMaster')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                            <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Master</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.hrMaster.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Master -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.hrMaster.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <!-- Master Employee -->
                                        <a href="<?php echo e(route('hr.employee')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr.employee') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z" />
                                            </svg>
                                            <span class="truncate">Master Employee</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- ========== SUB GROUP: FORM ========== -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view comelate employee', 'view violation employee', 'view employee call'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('hrForm')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M7.875 1.5C6.839 1.5 6 2.34 6 3.375v2.99c-.426.053-.851.11-1.274.174-1.454.218-2.476 1.483-2.476 2.917v6.294a3 3 0 0 0 3 3h.27l-.155 1.705A1.875 1.875 0 0 0 7.232 22.5h9.536a1.875 1.875 0 0 0 1.867-2.045l-.155-1.705h.27a3 3 0 0 0 3-3V9.456c0-1.434-1.022-2.7-2.476-2.917A48.716 48.716 0 0 0 18 6.366V3.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM16.5 6.205v-2.83A.375.375 0 0 0 16.125 3h-8.25a.375.375 0 0 0-.375.375v2.83a49.353 49.353 0 0 1 9 0Zm-.217 8.265c.178.018.317.16.333.337l.526 5.784a.375.375 0 0 1-.374.409H7.232a.375.375 0 0 1-.374-.409l.526-5.784a.373.373 0 0 1 .333-.337 41.741 41.741 0 0 1 8.566 0Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Form</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.hrForm.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Form -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.hrForm.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view comelate employee')): ?>
                                        <a href="<?php echo e(route('hr.comelate.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr.comelate.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Comelate Employee</span>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view violation employee')): ?>
                                        <a href="<?php echo e(route('hr.violation.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr.violation.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Violation Employee</span>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view employee call')): ?>
                                        <a href="<?php echo e(route('hr.employee-call.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr.employee-call.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M15 3.75a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0V5.56l-4.72 4.72a.75.75 0 1 1-1.06-1.06l4.72-4.72h-2.69a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Employee Call</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Uniform Group -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view uniform request', 'view uniform request one user'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('uniformMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon Uniform -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Uniform</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.uniformMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Uniform -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.uniformMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view master uniform'])): ?>
                                        <!-- Master Uniform -->
                                        <a href="<?php echo e(route('prod.uniform.master')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.uniform.master') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                                <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Master Uniform</span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view uniform request', 'view uniform request one user'])): ?>
                                        <!-- Request Uniform -->
                                        <a href="<?php echo e(route('prod.uniform.request.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.uniform.request.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M9.75 6.75h-3a3 3 0 0 0-3 3v7.5a3 3 0 0 0 3 3h7.5a3 3 0 0 0 3-3v-7.5a3 3 0 0 0-3-3h-3V1.5a.75.75 0 0 0-1.5 0v5.25Zm0 0h1.5v5.69l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 1 1 1.06-1.06l1.72 1.72V6.75Z" clip-rule="evenodd" />
                                                <path d="M7.151 21.75a2.999 2.999 0 0 0 2.599 1.5h7.5a3 3 0 0 0 3-3v-7.5c0-1.11-.603-2.08-1.5-2.599v7.099a4.5 4.5 0 0 1-4.5 4.5H7.151Z" />
                                            </svg>
                                            <span class="truncate">Request Uniform</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Absence Group -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view absence report'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('absenceMonitoring')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon Absence -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M12 3.75a6.715 6.715 0 0 0-3.722 1.118.75.75 0 1 1-.828-1.25 8.25 8.25 0 0 1 12.8 6.883c0 3.014-.574 5.897-1.62 8.543a.75.75 0 0 1-1.395-.551A21.69 21.69 0 0 0 18.75 10.5 6.75 6.75 0 0 0 12 3.75ZM6.157 5.739a.75.75 0 0 1 .21 1.04A6.715 6.715 0 0 0 5.25 10.5c0 1.613-.463 3.12-1.265 4.393a.75.75 0 0 1-1.27-.8A6.715 6.715 0 0 0 3.75 10.5c0-1.68.503-3.246 1.367-4.55a.75.75 0 0 1 1.04-.211ZM12 7.5a3 3 0 0 0-3 3c0 3.1-1.176 5.927-3.105 8.056a.75.75 0 1 1-1.112-1.008A10.459 10.459 0 0 0 7.5 10.5a4.5 4.5 0 1 1 9 0c0 .547-.022 1.09-.067 1.626a.75.75 0 0 1-1.495-.123c.041-.495.062-.996.062-1.503a3 3 0 0 0-3-3Zm0 2.25a.75.75 0 0 1 .75.75c0 3.908-1.424 7.485-3.781 10.238a.75.75 0 0 1-1.14-.975A14.19 14.19 0 0 0 11.25 10.5a.75.75 0 0 1 .75-.75Zm3.239 5.183a.75.75 0 0 1 .515.927 19.417 19.417 0 0 1-2.585 5.544.75.75 0 0 1-1.243-.84 17.915 17.915 0 0 0 2.386-5.116.75.75 0 0 1 .927-.515Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Attendance</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.absenceMonitoring.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Absence -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.absenceMonitoring.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view absence report'])): ?>
                                        <!-- Report Absence -->
                                        <a href="<?php echo e(route('prod.absence.dashboard')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.absence.dashboard') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Summary</span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view absence report'])): ?>
                                        <!-- Report Absence -->
                                        <a href="<?php echo e(route('prod.absence.report.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.absence.report.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Attendance Report</span>
                                        </a>
                                        <?php endif; ?>
                                        <!-- Report Absence -->
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['view absence report'])): ?>
                                        <a href="<?php echo e(route('prod.absence.control')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('prod.absence.control') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Attendance Control</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Sub Group: Report -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['export comelate report', 'export violation report'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('hrReport')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M7.875 1.5C6.839 1.5 6 2.34 6 3.375v2.99c-.426.053-.851.11-1.274.174-1.454.218-2.476 1.483-2.476 2.917v6.294a3 3 0 0 0 3 3h.27l-.155 1.705A1.875 1.875 0 0 0 7.232 22.5h9.536a1.875 1.875 0 0 0 1.867-2.045l-.155-1.705h.27a3 3 0 0 0 3-3V9.456c0-1.434-1.022-2.7-2.476-2.917A48.716 48.716 0 0 0 18 6.366V3.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM16.5 6.205v-2.83A.375.375 0 0 0 16.125 3h-8.25a.375.375 0 0 0-.375.375v2.83a49.353 49.353 0 0 1 9 0Zm-.217 8.265c.178.018.317.16.333.337l.526 5.784a.375.375 0 0 1-.374.409H7.232a.375.375 0 0 1-.374-.409l.526-5.784a.373.373 0 0 1 .333-.337 41.741 41.741 0 0 1 8.566 0Zm.967-3.97a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H18a.75.75 0 0 1-.75-.75V10.5ZM15 9.75a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V10.5a.75.75 0 0 0-.75-.75H15Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Report</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.hrReport.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.hrReport.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <!-- Sub garis vertikal untuk Report items -->
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('export comelate report')): ?>
                                        <a href="<?php echo e(route('hr.comelate.report')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr.comelate.report') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Comelate Report</span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('export violation report')): ?>
                                        <a href="<?php echo e(route('hr.violation.report')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('hr.violation.report') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Violation Report</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Group: QA/QC -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view qaqc'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('qaqc')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08Zm3.094 8.016a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">QA/QC</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                :class="{'rotate-180': groups.qaqc.open}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.qaqc.open" 
                        x-collapse 
                        class="mt-1 relative">
                        <!-- Garis vertikal utama QA/QC -->
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        
                        <div class="space-y-1 ml-[30px]">
                            
                            <!-- ========== SUB GROUP: MASTER ========== -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view qaqc master'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('qaqcMaster')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                            <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Master</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.qaqcMaster.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Master -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.qaqcMaster.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <!-- Customer -->
                                        <a href="<?php echo e(route('qaqc.master.customer')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.master.customer') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z" />
                                            </svg>
                                            <span class="truncate">Customer</span>
                                        </a>
                                        
                                        <!-- Model -->
                                        <a href="<?php echo e(route('qaqc.master.model')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.master.model') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                                <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.163 3.75A.75.75 0 0 1 10 12h4a.75.75 0 0 1 0 1.5h-4a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Model</span>
                                        </a>
                                        
                                        <!-- Deffect Item -->
                                        <a href="<?php echo e(route('qaqc.master.deffect')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.master.deffect') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Defect Item</span>
                                        </a>
                                        <!-- Deffect Item -->
                                        <a href="<?php echo e(route('qaqc.master.question')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.master.question') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm11.378-3.917c-.89-.777-2.366-.777-3.255 0a.75.75 0 0 1-.988-1.129c1.454-1.272 3.776-1.272 5.23 0 1.513 1.324 1.513 3.518 0 4.842a3.75 3.75 0 0 1-.837.552c-.676.328-1.028.774-1.028 1.152v.75a.75.75 0 0 1-1.5 0v-.75c0-1.279 1.06-2.107 1.875-2.502.182-.088.351-.199.503-.331.83-.727.83-1.857 0-2.584ZM12 18a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Question</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- ========== SUB GROUP: FORM ========== -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view ncp', 'view blind test', 'view scan xray'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('qaqcForm')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Form</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.qaqcForm.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Form -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.qaqcForm.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view ncp')): ?>
                                        <!-- NCP Management -->
                                        <a href="<?php echo e(route('qaqc.ncp')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.ncp') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M1.5 6.375c0-1.036.84-1.875 1.875-1.875h17.25c1.035 0 1.875.84 1.875 1.875v3.026a.75.75 0 0 1-.375.65 2.249 2.249 0 0 0 0 3.898.75.75 0 0 1 .375.65v3.026c0 1.035-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 0 1 1.5 17.625v-3.026a.75.75 0 0 1 .374-.65 2.249 2.249 0 0 0 0-3.898.75.75 0 0 1-.374-.65V6.375Zm15-1.125a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-1.5 0V6a.75.75 0 0 1 .75-.75Zm.75 4.5a.75.75 0 0 0-1.5 0v.75a.75.75 0 0 0 1.5 0v-.75Zm-.75 3a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-1.5 0v-.75a.75.75 0 0 1 .75-.75Zm.75 4.5a.75.75 0 0 0-1.5 0V18a.75.75 0 0 0 1.5 0v-.75ZM6 12a.75.75 0 0 1 .75-.75H12a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 12Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">NCP</span>
                                        </a>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view blind test')): ?>
                                        <!-- Blind Test Management -->
                                        <a href="<?php echo e(route('qaqc.blind-test')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.blind-test') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Blind Test</span>
                                        </a>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view scan xray')): ?>
                                        <!-- Blind Test Management -->
                                        <a href="<?php echo e(route('qaqc.scan-xray.index')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.scan-xray.index') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M3 4.875C3 3.839 3.84 3 4.875 3h4.5c1.036 0 1.875.84 1.875 1.875v4.5c0 1.036-.84 1.875-1.875 1.875h-4.5A1.875 1.875 0 0 1 3 9.375v-4.5ZM4.875 4.5a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5Zm7.875.375c0-1.036.84-1.875 1.875-1.875h4.5C20.16 3 21 3.84 21 4.875v4.5c0 1.036-.84 1.875-1.875 1.875h-4.5a1.875 1.875 0 0 1-1.875-1.875v-4.5Zm1.875-.375a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5ZM6 6.75A.75.75 0 0 1 6.75 6h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75A.75.75 0 0 1 6 7.5v-.75Zm9.75 0A.75.75 0 0 1 16.5 6h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75ZM3 14.625c0-1.036.84-1.875 1.875-1.875h4.5c1.036 0 1.875.84 1.875 1.875v4.5c0 1.035-.84 1.875-1.875 1.875h-4.5A1.875 1.875 0 0 1 3 19.125v-4.5Zm1.875-.375a.375.375 0 0 0-.375.375v4.5c0 .207.168.375.375.375h4.5a.375.375 0 0 0 .375-.375v-4.5a.375.375 0 0 0-.375-.375h-4.5Zm7.875-.75a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm6 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75ZM6 16.5a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm9.75 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm-3 3a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Zm6 0a.75.75 0 0 1 .75-.75h.75a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-.75.75h-.75a.75.75 0 0 1-.75-.75v-.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Scan X-Ray</span>
                                        </a>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('approve edit scan xray')): ?>
                                        <!-- Blind Test Management -->
                                        <a href="<?php echo e(route('qaqc.edit-approvals')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.edit-approvals') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Approval Request</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- ========== SUB GROUP: REPORT ========== -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view ncp all', 'view blind test'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('qaqcReport')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M7.875 1.5C6.839 1.5 6 2.34 6 3.375v2.99c-.426.053-.851.11-1.274.174-1.454.218-2.476 1.483-2.476 2.917v6.294a3 3 0 0 0 3 3h.27l-.155 1.705A1.875 1.875 0 0 0 7.232 22.5h9.536a1.875 1.875 0 0 0 1.867-2.045l-.155-1.705h.27a3 3 0 0 0 3-3V9.456c0-1.434-1.022-2.7-2.476-2.917A48.716 48.716 0 0 0 18 6.366V3.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM16.5 6.205v-2.83A.375.375 0 0 0 16.125 3h-8.25a.375.375 0 0 0-.375.375v2.83a49.353 49.353 0 0 1 9 0Zm-.217 8.265c.178.018.317.16.333.337l.526 5.784a.375.375 0 0 1-.374.409H7.232a.375.375 0 0 1-.374-.409l.526-5.784a.373.373 0 0 1 .333-.337 41.741 41.741 0 0 1 8.566 0Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Report</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.qaqcReport.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Sub-group items for Report -->
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.qaqcReport.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view ncp all')): ?>
                                        <!-- NCP Report -->
                                        <a href="<?php echo e(route('qaqc.ncp.report')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.ncp.report') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">NCP Report</span>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view blind test')): ?>
                                        <a href="<?php echo e(route('qaqc.blind-test.report')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('qaqc.blind-test.report') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                                <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                                <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Blind Test Report</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Group: TICKETING SUPPORT -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view categories', 'view tickets'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('ticketing')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M19.5 9.75a.75.75 0 0 1-.75.75h-4.5a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 1 1.5 0v2.69l4.72-4.72a.75.75 0 1 1 1.06 1.06L16.06 9h2.69a.75.75 0 0 1 .75.75Z" clip-rule="evenodd" />
                                    <path fill-rule="evenodd" d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z" clip-rule="evenodd" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Ticketing Support</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                 class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                 :class="{'rotate-180': groups.ticketing.open}"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.ticketing.open" 
                         x-collapse 
                         class="mt-1 relative">
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        <div class="space-y-1 ml-[30px]">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view categories')): ?>
                        <a href="<?php echo e(route('ticket.categories')); ?>" wire:navigate
                           class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('ticket.categories') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                <path d="M7.5 3.375c0-1.036.84-1.875 1.875-1.875h.375a3.75 3.75 0 0 1 3.75 3.75v1.875C13.5 8.161 14.34 9 15.375 9h1.875A3.75 3.75 0 0 1 21 12.75v3.375C21 17.16 20.16 18 19.125 18h-9.75A1.875 1.875 0 0 1 7.5 16.125V3.375Z" />
                                <path d="M15 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 17.25 7.5h-1.875A.375.375 0 0 1 15 7.125V5.25ZM4.875 6H6v10.125A3.375 3.375 0 0 0 9.375 19.5H16.5v1.125c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V7.875C3 6.839 3.84 6 4.875 6Z" />
                            </svg>
                            <span class="truncate">Category</span>
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view tickets')): ?>
                        <a href="<?php echo e(route('ticket.list')); ?>" wire:navigate
                           class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('ticket.list') ? 'menu-active' : ''); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                <path fill-rule="evenodd" d="M1.5 6.375c0-1.036.84-1.875 1.875-1.875h17.25c1.035 0 1.875.84 1.875 1.875v3.026a.75.75 0 0 1-.375.65 2.249 2.249 0 0 0 0 3.898.75.75 0 0 1 .375.65v3.026c0 1.035-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 0 1 1.5 17.625v-3.026a.75.75 0 0 1 .374-.65 2.249 2.249 0 0 0 0-3.898.75.75 0 0 1-.374-.65V6.375Zm15-1.125a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-1.5 0V6a.75.75 0 0 1 .75-.75Zm.75 4.5a.75.75 0 0 0-1.5 0v.75a.75.75 0 0 0 1.5 0v-.75Zm-.75 3a.75.75 0 0 1 .75.75v.75a.75.75 0 0 1-1.5 0v-.75a.75.75 0 0 1 .75-.75Zm.75 4.5a.75.75 0 0 0-1.5 0V18a.75.75 0 0 0 1.5 0v-.75ZM6 12a.75.75 0 0 1 .75-.75H12a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 12Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                            </svg>
                            <span class="truncate">Ticket</span>
                        </a>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Group: SETTINGS -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view users', 'view notification', 'view roles', 'view permissions'])): ?>
                <div class="mb-2">
                    <div class="relative w-full">
                        <button @click="toggleGroup('settings')" 
                                class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                                :class="{
                                    'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned),
                                    'justify-between': (sidebarOpen || isMobile) || (isHovering && !sidebarPinned)
                                }">
                            <div class="flex items-center gap-3" 
                                :class="{'justify-center': (!sidebarOpen && !isMobile) && (!isHovering || sidebarPinned)}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path d="M17.004 10.407c.138.435-.216.842-.672.842h-3.465a.75.75 0 0 1-.65-.375l-1.732-3c-.229-.396-.053-.907.393-1.004a5.252 5.252 0 0 1 6.126 3.537ZM8.12 8.464c.307-.338.838-.235 1.066.16l1.732 3a.75.75 0 0 1 0 .75l-1.732 3c-.229.397-.76.5-1.067.161A5.23 5.23 0 0 1 6.75 12a5.23 5.23 0 0 1 1.37-3.536ZM10.878 17.13c-.447-.098-.623-.608-.394-1.004l1.733-3.002a.75.75 0 0 1 .65-.375h3.465c.457 0 .81.407.672.842a5.252 5.252 0 0 1-6.126 3.539Z" />
                                    <path fill-rule="evenodd" d="M21 12.75a.75.75 0 1 0 0-1.5h-.783a8.22 8.22 0 0 0-.237-1.357l.734-.267a.75.75 0 1 0-.513-1.41l-.735.268a8.24 8.24 0 0 0-.689-1.192l.6-.503a.75.75 0 1 0-.964-1.149l-.6.504a8.3 8.3 0 0 0-1.054-.885l.391-.678a.75.75 0 1 0-1.299-.75l-.39.676a8.188 8.188 0 0 0-1.295-.47l.136-.77a.75.75 0 0 0-1.477-.26l-.136.77a8.36 8.36 0 0 0-1.377 0l-.136-.77a.75.75 0 1 0-1.477.26l.136.77c-.448.121-.88.28-1.294.47l-.39-.676a.75.75 0 0 0-1.3.75l.392.678a8.29 8.29 0 0 0-1.054.885l-.6-.504a.75.75 0 1 0-.965 1.149l.6.503a8.243 8.243 0 0 0-.689 1.192L3.8 8.216a.75.75 0 1 0-.513 1.41l.735.267a8.222 8.222 0 0 0-.238 1.356h-.783a.75.75 0 0 0 0 1.5h.783c.042.464.122.917.238 1.356l-.735.268a.75.75 0 0 0 .513 1.41l.735-.268c.197.417.428.816.69 1.191l-.6.504a.75.75 0 0 0 .963 1.15l.601-.505c.326.323.679.62 1.054.885l-.392.68a.75.75 0 0 0 1.3.75l.39-.679c.414.192.847.35 1.294.471l-.136.77a.75.75 0 0 0 1.477.261l.137-.772a8.332 8.332 0 0 0 1.376 0l.136.772a.75.75 0 1 0 1.477-.26l-.136-.771a8.19 8.19 0 0 0 1.294-.47l.391.677a.75.75 0 0 0 1.3-.75l-.393-.679a8.29 8.29 0 0 0 1.054-.885l.601.504a.75.75 0 0 0 .964-1.15l-.6-.503c.261-.375.492-.774.69-1.191l.735.267a.75.75 0 1 0 .512-1.41l-.734-.267c.115-.439.195-.892.237-1.356h.784Zm-2.657-3.06a6.744 6.744 0 0 0-1.19-2.053 6.784 6.784 0 0 0-1.82-1.51A6.705 6.705 0 0 0 12 5.25a6.8 6.8 0 0 0-1.225.11 6.7 6.7 0 0 0-2.15.793 6.784 6.784 0 0 0-2.952 3.489.76.76 0 0 1-.036.098A6.74 6.74 0 0 0 5.251 12a6.74 6.74 0 0 0 3.366 5.842l.009.005a6.704 6.704 0 0 0 2.18.798l.022.003a6.792 6.792 0 0 0 2.368-.004 6.704 6.704 0 0 0 2.205-.811 6.785 6.785 0 0 0 1.762-1.484l.009-.01.009-.01a6.743 6.743 0 0 0 1.18-2.066c.253-.707.39-1.469.39-2.263a6.74 6.74 0 0 0-.408-2.309Z" clip-rule="evenodd" />
                                </svg>
                                <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Settings</span>
                            </div>
                            <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0 ml-auto"
                                :class="{'rotate-180': groups.settings.open}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.settings.open" 
                        x-collapse 
                        class="mt-1 relative">
                        <!-- Garis vertikal utama Settings -->
                        <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-5"></div>
                        
                        <div class="space-y-1 ml-[30px]">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view users')): ?>
                            <a href="<?php echo e(route('users')); ?>" wire:navigate
                            class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('users') ? 'menu-active' : ''); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z" />
                                </svg>
                                <span class="truncate">Users</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view notification')): ?>
                            <a href="<?php echo e(route('notifications.manager')); ?>" wire:navigate
                            class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('notifications.manager') ? 'menu-active' : ''); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                    <path d="M5.85 3.5a.75.75 0 0 0-1.117-1 9.719 9.719 0 0 0-2.348 4.876.75.75 0 0 0 1.479.248A8.219 8.219 0 0 1 5.85 3.5ZM19.267 2.5a.75.75 0 1 0-1.118 1 8.22 8.22 0 0 1 1.987 4.124.75.75 0 0 0 1.48-.248A9.72 9.72 0 0 0 19.266 2.5Z" />
                                    <path fill-rule="evenodd" d="M12 2.25A6.75 6.75 0 0 0 5.25 9v.75a8.217 8.217 0 0 1-2.119 5.52.75.75 0 0 0 .298 1.206c1.544.57 3.16.99 4.831 1.243a3.75 3.75 0 1 0 7.48 0 24.583 24.583 0 0 0 4.83-1.244.75.75 0 0 0 .298-1.205 8.217 8.217 0 0 1-2.118-5.52V9A6.75 6.75 0 0 0 12 2.25ZM9.75 18c0-.034 0-.067.002-.1a25.05 25.05 0 0 0 4.496 0l.002.1a2.25 2.25 0 1 1-4.5 0Z" clip-rule="evenodd" />
                                </svg>
                                <span class="truncate">Notification</span>
                            </a>
                            <?php endif; ?>

                            <!-- Sub Group: AUTH - Sekarang sejajar dengan Users & Notification -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view roles', 'view permissions'])): ?>
                            <div class="relative w-full">
                                <button @click="toggleGroup('auth')" 
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd" />
                                        </svg>
                                        <span x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                            class="text-sm font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">Auth</span>
                                    </div>
                                    <svg x-show="(sidebarOpen || isMobile) || (isHovering && !sidebarPinned)" 
                                        class="w-4 h-4 transition-transform duration-200 text-zinc-500 flex-shrink-0"
                                        :class="{'rotate-180': groups.auth.open}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <div x-show="((sidebarOpen || isMobile) || (isHovering && !sidebarPinned)) && groups.auth.open" 
                                    x-collapse 
                                    class="mt-1 relative">
                                    <!-- Sub garis vertikal untuk Auth items -->
                                    <div class="absolute top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-700 left-[20px]"></div>
                                    
                                    <div class="space-y-1 ml-[24px]">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view roles')): ?>
                                        <a href="<?php echo e(route('role.management')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('role.management') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                                <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08Zm3.094 8.016a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="truncate">Roles</span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view permissions')): ?>
                                        <a href="<?php echo e(route('permission.management')); ?>" wire:navigate
                                        class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 transition-colors <?php echo e(request()->routeIs('permission.management') ? 'menu-active' : ''); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                                <path d="M18.75 12.75h1.5a.75.75 0 0 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM12 6a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 6ZM12 18a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 18ZM3.75 6.75h1.5a.75.75 0 1 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM5.25 18.75h-1.5a.75.75 0 0 1 0-1.5h1.5a.75.75 0 0 1 0 1.5ZM3 12a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 3 12ZM9 3.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5ZM12.75 12a2.25 2.25 0 1 1 4.5 0 2.25 2.25 0 0 1-4.5 0ZM9 15.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z" />
                                            </svg>
                                            <span class="truncate">Permissions</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
            </nav>
        </aside>

        <!-- TOMBOL COLLAPSE DESKTOP (letaknya SETELAH sidebar) -->
        <button @click="toggleSidebar" 
            class="hidden md:flex fixed top-8.5 z-40 items-center justify-center 
                w-9 h-9 rounded-full 
                bg-gray-200 dark:bg-black
                border border-gray-300 dark:border-gray-800
                shadow-sm hover:shadow-md 
                hover:bg-gray-300 dark:hover:bg-gray-900
                transition-all duration-300 ease-in-out group"
            :style="`left: ${(sidebarPinned || isHovering) ? '256px' : '80px'}; transform: translate(-50%, -50%);`">
            
            <!-- Inner circle (biru) — glow dihilangkan -->
            <span class="flex items-center justify-center w-6 h-6 rounded-full 
                bg-blue-500 dark:bg-blue-600 
                border border-blue-600 dark:border-blue-500
                shadow-sm
                transition-all duration-300 ease-out
                group-hover:scale-110">
                <!-- 
                    Kalau mau glow biru balik, tambahkan di class span:
                    group-hover:scale-125
                    group-hover:shadow-lg
                    group-hover:shadow-blue-500/50
                -->
                <svg class="w-3.5 h-3.5 text-white transition-transform duration-300" 
                    :class="(sidebarPinned || isHovering) ? 'rotate-0' : 'rotate-180'"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                </svg>
            </span>
        </button>
        
        <div class="min-w-0 flex-1 transition-[margin] duration-300 ease-in-out"
            :class="isMobile ? 'ml-0' : (sidebarPinned ? 'ml-64' : 'ml-20')">
            <main class="min-w-0 bg-gray-100 dark:bg-black w-full min-h-screen flex flex-col">
                <?php if (!function_exists('_b9a8d86fc9e8c7ffccb30bc3dfb12502')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/header.blade.php'); } ?>
<?php if (isset($__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502)) { $__slotsStackb9a8d86fc9e8c7ffccb30bc3dfb12502[] = $__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502; } ?>
<?php if (isset($__datab9a8d86fc9e8c7ffccb30bc3dfb12502)) { $__dataStackb9a8d86fc9e8c7ffccb30bc3dfb12502[] = $__datab9a8d86fc9e8c7ffccb30bc3dfb12502; } ?>
<?php $__datab9a8d86fc9e8c7ffccb30bc3dfb12502 = ['xData' => '{ scrolled: false }','xInit' => '
                        const onScroll = () => { scrolled = scrollY > 10; };
                        window.addEventListener(\'scroll\', onScroll, { passive: true });
                        onScroll();
                    ','class' => 'topbar-glass sticky top-0 z-10 block! bg-white dark:bg-black border-b border-zinc-200 dark:border-zinc-800 p-0! m-0! w-full shadow-sm',':class' => '{ \'scrolled\': scrolled }']; ?>
<?php $__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502 = []; ?>
<?php $__blaze->pushData($__datab9a8d86fc9e8c7ffccb30bc3dfb12502); ?>
<?php ob_start(); ?>
                    <?php if (!function_exists('_dd6402d2881281006b6e75582a20bae4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/navbar/index.blade.php'); } ?>
<?php if (isset($__slotsdd6402d2881281006b6e75582a20bae4)) { $__slotsStackdd6402d2881281006b6e75582a20bae4[] = $__slotsdd6402d2881281006b6e75582a20bae4; } ?>
<?php if (isset($__datadd6402d2881281006b6e75582a20bae4)) { $__dataStackdd6402d2881281006b6e75582a20bae4[] = $__datadd6402d2881281006b6e75582a20bae4; } ?>
<?php $__datadd6402d2881281006b6e75582a20bae4 = ['class' => 'flex items-center justify-between px-3 lg:px-4 mx-0!']; ?>
<?php $__slotsdd6402d2881281006b6e75582a20bae4 = []; ?>
<?php $__blaze->pushData($__datadd6402d2881281006b6e75582a20bae4); ?>
<?php ob_start(); ?>
                        <div class="flex items-center gap-4">
                            <!-- Tombol Menu Khusus Mobile -->
                            <button @click="sidebarOpen = !sidebarOpen" 
                                class="flex md:hidden p-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                                <svg class="w-5 h-5 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>

                            <!-- Header Badge (tampil inline di kiri) -->
                            <div class="ml-3 md:ml-6 flex flex-wrap items-center gap-1 max-w-[50vw]">
                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('header-badge', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-4040457202-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-1 sm:gap-2">
                            <!-- Profile -->
                            <a href="<?php echo e(route('profile.edit')); ?>" 
                                class="flex items-center gap-2 rounded-lg !p-2 lg:!p-2.5 
                                    text-zinc-700 dark:text-zinc-300 
                                    hover:text-zinc-900 dark:hover:text-zinc-100 
                                    hover:bg-zinc-100 dark:hover:bg-zinc-800 
                                    focus:bg-zinc-100 dark:focus:bg-zinc-800
                                    focus:outline-none focus:ring-2 focus:ring-zinc-400/30
                                    transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                    <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd" />
                                </svg>
                                <span class="hidden lg:inline text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                    <?php echo e(auth()->user()?->name ?? 'Guest'); ?>

                                </span>
                            </a>

                            <?php if (!function_exists('_e7c758d29b0d30d6bc737b89fbcf03d8')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/separator.blade.php'); } ?>
<?php $__componentData = ['vertical' => true,'class' => 'my-2']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _e7c758d29b0d30d6bc737b89fbcf03d8($__blaze, $__componentData, ['vertical' => true, 'class' => 'my-2'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

                            
                            <button 
                                x-data="{ rotating: false }"
                                @click="
                                    rotating = true;
                                    $flux.dark = !$flux.dark;
                                    setTimeout(() => rotating = false, 500);
                                "
                                class="p-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors relative overflow-hidden"
                                :aria-label="$flux.dark ? 'Switch to light mode' : 'Switch to dark mode'">

                                <div 
                                    class="relative w-5 h-5 transition-transform duration-500 ease-in-out"
                                    :class="rotating ? 'rotate-[360deg]' : 'rotate-0'">
                                    
                                    <svg 
                                        class="absolute inset-0 w-5 h-5 text-zinc-600 dark:text-zinc-400 transition-all duration-300 ease-in-out"
                                        :class="$flux.dark ? 'opacity-100 scale-100 rotate-0' : 'opacity-0 scale-50 rotate-90'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>

                                    <svg 
                                        class="absolute inset-0 w-5 h-5 text-zinc-600 dark:text-zinc-400 transition-all duration-300 ease-in-out"
                                        :class="$flux.dark ? 'opacity-0 scale-50 -rotate-90' : 'opacity-100 scale-100 rotate-0'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                    </svg>
                                </div>
                            </button>
                            
                            <!-- Tombol Logout - Hanya tampil jika user bukan guest -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['type' => 'button','variant' => 'danger','size' => 'sm','xData' => '{ loggingOut: false }','@click' => '
                                    if (loggingOut) return;
                                    loggingOut = true;
                                    setTimeout(() => {
                                        $dispatch(\'show-logout-modal\');
                                        loggingOut = false;
                                    }, 200);
                                ','class' => 'relative overflow-hidden transition-all duration-300']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                                
                                <!-- Icon dengan animasi geser ke kanan -->
                                <span class="inline-flex items-center gap-1.5 relative">
                                    <svg 
                                        class="w-4 h-4 transition-all duration-500 ease-in-out"
                                        :class="loggingOut ? 'translate-x-[120px] opacity-0' : 'translate-x-0 opacity-100'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span 
                                        class="hidden lg:inline transition-all duration-500 ease-in-out whitespace-nowrap"
                                        :class="loggingOut ? 'translate-x-8 opacity-0' : 'translate-x-0 opacity-100'">
                                        <?php echo e(__('Logout')); ?>

                                    </span>
                                </span>
                            <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['type' => 'button', 'variant' => 'danger', 'size' => 'sm', 'x-data' => '{ loggingOut: false }', '@click' => '
                                    if (loggingOut) return;
                                    loggingOut = true;
                                    setTimeout(() => {
                                        $dispatch(\'show-logout-modal\');
                                        loggingOut = false;
                                    }, 200);
                                ', 'class' => 'relative overflow-hidden transition-all duration-300'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php $__slotsdd6402d2881281006b6e75582a20bae4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsdd6402d2881281006b6e75582a20bae4); ?>
<?php _dd6402d2881281006b6e75582a20bae4($__blaze, $__datadd6402d2881281006b6e75582a20bae4, ['class' => 'flex items-center justify-between px-3 lg:px-4 mx-0!'], $__slotsdd6402d2881281006b6e75582a20bae4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackdd6402d2881281006b6e75582a20bae4)) { $__slotsdd6402d2881281006b6e75582a20bae4 = array_pop($__slotsStackdd6402d2881281006b6e75582a20bae4); } ?>
<?php if (! empty($__dataStackdd6402d2881281006b6e75582a20bae4)) { $__datadd6402d2881281006b6e75582a20bae4 = array_pop($__dataStackdd6402d2881281006b6e75582a20bae4); } ?>
<?php $__blaze->popData(); ?>
                <?php $__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502); ?>
<?php _b9a8d86fc9e8c7ffccb30bc3dfb12502($__blaze, $__datab9a8d86fc9e8c7ffccb30bc3dfb12502, ['x-data' => '{ scrolled: false }', 'x-init' => '
                        const onScroll = () => { scrolled = scrollY > 10; };
                        window.addEventListener(\'scroll\', onScroll, { passive: true });
                        onScroll();
                    ', 'class' => 'topbar-glass sticky top-0 z-10 block! bg-white dark:bg-black border-b border-zinc-200 dark:border-zinc-800 p-0! m-0! w-full shadow-sm', ':class' => '{ \'scrolled\': scrolled }'], $__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackb9a8d86fc9e8c7ffccb30bc3dfb12502)) { $__slotsb9a8d86fc9e8c7ffccb30bc3dfb12502 = array_pop($__slotsStackb9a8d86fc9e8c7ffccb30bc3dfb12502); } ?>
<?php if (! empty($__dataStackb9a8d86fc9e8c7ffccb30bc3dfb12502)) { $__datab9a8d86fc9e8c7ffccb30bc3dfb12502 = array_pop($__dataStackb9a8d86fc9e8c7ffccb30bc3dfb12502); } ?>
<?php $__blaze->popData(); ?>
                
                <div class="p-0 flex-1 w-full">
                    <?php echo e($slot); ?>

                </div>
            </main>
        </div>
    </div>

    
    <div x-data="{ 
            showLogoutModal: false, 
            timer: null, 
            duration: 10000, 
            startTime: 0,
            remainingTime: 10000,
            
            openModal() {
                this.showLogoutModal = true;
                this.remainingTime = this.duration;
                this.startTime = Date.now();
                this.startTimer();
            },
            
            closeModal() {
                this.showLogoutModal = false;
                clearInterval(this.timer);
            },
            
            startTimer() {
                clearInterval(this.timer);
                this.timer = setInterval(() => {
                    const elapsed = Date.now() - this.startTime;
                    const remaining = Math.max(0, this.duration - elapsed);
                    this.remainingTime = remaining;

                    if (remaining <= 0) {
                        this.closeModal();
                    }
                }, 50); // Update setiap 50ms agar progress bar mulus
            }
        }"
        x-on:show-logout-modal.window="openModal()"
        x-on:keydown.escape.window="closeModal()"
        x-show="showLogoutModal"
        x-cloak
        class="fixed inset-0 z-[9999] flex items-center justify-center p-4">

        
        <div x-show="showLogoutModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="closeModal()"
            class="absolute inset-0 bg-black/60"
            style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);"></div>

        
        <div x-show="showLogoutModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative bg-white dark:bg-zinc-900 rounded-xl shadow-2xl w-full max-w-sm pt-6 px-6 pb-8 border border-zinc-200 dark:border-zinc-700 text-center overflow-hidden">
            
            
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 dark:bg-red-900/30 mb-5">
                <svg class="w-8 h-8 text-red-600 dark:text-red-400 overflow-visible" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    
                    
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    
                    
                    <g class="animate-panah-logout">
                        <path d="M16 17l5-5-5-5" />
                        <path d="M21 12H9" />
                    </g>

                </svg>
            </div>

            
            <h3 class="text-xl font-bold text-zinc-900 dark:text-zinc-100 mb-2">Confirm Logout</h3>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">
                Are you sure you want to log out of this account? You will need to log in again to access the system.
            </p>

            
            <div class="flex flex-col-reverse sm:flex-row justify-center gap-3 w-full mb-6">
                <button type="button"
                        @click="closeModal()"
                        class="w-full sm:w-auto px-5 py-2.5 text-sm font-medium rounded-lg text-zinc-700 dark:text-zinc-300 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-colors">
                    Cancel
                </button>

                <form method="POST" action="<?php echo e(route('logout')); ?>" class="w-full sm:w-auto m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="w-full px-5 py-2.5 text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 transition-colors inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Yes, Logout
                    </button>
                </form>
            </div>

            
            <div class="absolute bottom-3 left-6 right-6 h-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                <div class="h-full bg-red-500 transition-all duration-75 ease-linear rounded-full"
                    :style="`width: ${(remainingTime / duration) * 100}%`"></div>
            </div>
        </div>
    </div>

    <?php app('livewire')->forceAssetInjection(); ?>
<?php echo app('flux')->scripts(); ?>


    <script>
        function sidebarPersistence() {
            return {
                // Sidebar state
                sidebarOpen: true,
                sidebarPinned: true,
                isMobile: window.innerWidth < 768,
                isHovering: false,
                
                // Search state
                searchQuery: '',
                searchResults: [],
                searchLoading: false,
                searchDebounceTimer: null,
                selectedIndex: -1,
                
                groups: {
                    home: { open: false },
                    maintenance: { open: false },
                    production: { open: false },
                    dcc: { open: false },
                    hr: { open: false },
                    hrMaster: { open: false },
                    hrForm: { open: false },
                    hrReport: { open: false },
                    ticketing: { open: false },
                    settings: { open: false },
                    auth: { open: false },
                    wipMonitoring: { open: false },
                    msMonitoring: { open: false },
                    fctMonitoring: { open: false },
                    qaqc: { open: false },
                    qaqcMaster: { open: false },
                    qaqcForm: { open: false },
                    qaqcReport: { open: false },
                    uniformMonitoring: { open: false },
                    absenceMonitoring: { open: false },
                    lockerMonitoring: { open: false },
                    patrolMonitoring: { open: false },
                    utilityMonitoring: { open: false },
                    dailyReportUtility: { open: false },
                    // ===== TAMBAHKAN INI =====
                    mtcMonitoring: { open: false },       // Sub Grup 2
                    mtcMonitoringMenu: { open: false },   // Sub Grup 3 - Monitoring
                    mtcMaster: { open: false },           // Sub Grup 3 - Master
                    trayMonitoring: { open: false },
                    trayMaster: { open: false },
                    trayTransaction: { open: false },
                    esdMonitoringMenu: { open: false },
                    esdManagement: { open: false },
                    esdStock: { open: false },
                    esdYearly: { open: false },
                    esdMonthly: { open: false },
                    esdThreeMonth: { open: false },
                    esdWeekly: { open: false },
                    esdDaily: { open: false },
                    esdNewAdmission: { open: false },
                },
                
                init() {
                    // 1. Event listener Modal (Tutup sidebar saat modal buka di semua device)
                    window.addEventListener('modal-show', () => {
                        this.sidebarOpen = false;
                    });

                    window.addEventListener('modal-close', () => {
                        this.sidebarOpen = true;
                    });

                    // 2. Cek ukuran layar (Mobile / Desktop)
                    window.addEventListener('resize', () => {
                        this.isMobile = window.innerWidth < 768;
                        if (this.isMobile) {
                            this.sidebarOpen = false;
                            this.sidebarPinned = false;
                        } else {
                            const savedPinned = localStorage.getItem('sidebar_pinned');
                            if (savedPinned !== null) {
                                this.sidebarPinned = JSON.parse(savedPinned);
                                this.sidebarOpen = this.sidebarPinned;
                            } else {
                                this.sidebarOpen = true;
                                this.sidebarPinned = true;
                            }
                        }
                    });

                    // 3. Load State Awal (Memastikan desktop langsung terbuka full)
                    if (this.isMobile) {
                        this.sidebarOpen = false;
                        this.sidebarPinned = false;
                    } else {
                        const savedSidebarOpen = localStorage.getItem('sidebar_open');
                        if (savedSidebarOpen !== null) {
                            this.sidebarOpen = JSON.parse(savedSidebarOpen);
                            this.sidebarPinned = this.sidebarOpen;
                        } else {
                            // Default desktop: Buka sidebar
                            this.sidebarOpen = true;
                            this.sidebarPinned = true;
                        }
                    }

                    // 4. Watch perubahan state sidebar
                    this.$watch('sidebarOpen', value => {
                        if (!this.isMobile && !this.isHovering) {
                            this.sidebarPinned = value;
                            localStorage.setItem('sidebar_open', JSON.stringify(value));
                            localStorage.setItem('sidebar_pinned', JSON.stringify(value));
                        }
                    });

                    // 5. Load state group menu (accordion)
                    // 5. Load state group menu (accordion)
                    const groupNames = [
                        'home', 'maintenance', 'production', 'dcc', 'hr', 'hrMaster', 'hrForm', 
                        'hrReport', 'ticketing', 'settings', 'auth', 'wipMonitoring', 'msMonitoring', 
                        'fctMonitoring', 'qaqc', 'qaqcMaster', 'qaqcForm', 'qaqcReport', 
                        'uniformMonitoring', 'absenceMonitoring', 'lockerMonitoring', 'patrolMonitoring', 
                        'utilityMonitoring', 'dailyReportUtility',
                        'mtcMonitoring', 'mtcMonitoringMenu', 'mtcMaster',
                        'trayMonitoring', 'trayMaster', 'trayTransaction',
                        'esdMonitoringMenu', 'esdManagement', 'esdStock', 'esdYearly',
                        'esdMonthly', 'esdThreeMonth', 'esdWeekly', 'esdDaily', 'esdNewAdmission'
                    ];
                    groupNames.forEach(groupName => {
                        const saved = localStorage.getItem(`sidebar_group_${groupName}`);
                        if (saved !== null) {
                            this.groups[groupName].open = JSON.parse(saved);
                        }
                    });
                    
                    // 6. Klik di luar untuk menutup dropdown search
                    document.addEventListener('click', (e) => {
                        const searchContainer = document.querySelector('.relative');
                        if (searchContainer && !searchContainer.contains(e.target)) {
                            this.clearSearch();
                        }
                    });
                },
                
                toggleSidebar() {
                    if (this.isMobile) {
                        this.sidebarOpen = !this.sidebarOpen;
                    } else {
                        this.sidebarPinned = !this.sidebarPinned;
                        this.sidebarOpen = this.sidebarPinned;
                        this.isHovering = false;
                        localStorage.setItem('sidebar_pinned', JSON.stringify(this.sidebarPinned));
                    }
                },
                
                handleMouseEnter() {
                    if (!this.isMobile && !this.sidebarPinned) {
                        this.isHovering = true;
                        this.sidebarOpen = true;
                    }
                },
                
                handleMouseLeave() {
                    if (!this.isMobile && !this.sidebarPinned) {
                        this.isHovering = false;
                        this.sidebarOpen = false;
                    }
                },
                
                closeMobileSidebar() {
                    if (this.isMobile) {
                        this.sidebarOpen = false;
                    }
                },
                
                toggleGroup(groupName) {
                    this.groups[groupName].open = !this.groups[groupName].open;
                    localStorage.setItem(`sidebar_group_${groupName}`, JSON.stringify(this.groups[groupName].open));
                },
                
                // ========== SEARCH METHODS ==========
                async handleSearchInput() {
                    const query = this.searchQuery.trim();
                    
                    if (this.searchDebounceTimer) {
                        clearTimeout(this.searchDebounceTimer);
                    }
                    
                    if (query.length < 2) {
                        this.searchResults = [];
                        this.selectedIndex = -1;
                        this.searchLoading = false;
                        return;
                    }
                    
                    this.searchLoading = true;
                    
                    this.searchDebounceTimer = setTimeout(() => {
                        this.performSearch();
                    }, 300);
                },
                
                async performSearch() {
                    const query = this.searchQuery.trim();
                    
                    if (query.length < 2) {
                        this.searchResults = [];
                        this.searchLoading = false;
                        this.selectedIndex = -1;
                        return;
                    }
                    
                    try {
                        const response = await fetch(`/search/type?q=${encodeURIComponent(query)}`);
                        if (!response.ok) {
                            throw new Error('Search request failed');
                        }
                        const data = await response.json();
                        this.searchResults = data;
                        this.selectedIndex = -1;
                    } catch (error) {
                        console.error('Search error:', error);
                        this.searchResults = [];
                    } finally {
                        this.searchLoading = false;
                    }
                },
                
                clearSearch() {
                    this.searchQuery = '';
                    this.searchResults = [];
                    this.searchLoading = false;
                    this.selectedIndex = -1;
                    if (this.searchDebounceTimer) {
                        clearTimeout(this.searchDebounceTimer);
                    }
                },
                
                moveDown() {
                    if (this.searchResults.length > 0) {
                        this.selectedIndex = (this.selectedIndex + 1) % this.searchResults.length;
                        this.scrollToSelected();
                    }
                },
                
                moveUp() {
                    if (this.searchResults.length > 0) {
                        this.selectedIndex = (this.selectedIndex - 1 + this.searchResults.length) % this.searchResults.length;
                        this.scrollToSelected();
                    }
                },
                
                scrollToSelected() {
                    this.$nextTick(() => {
                        const selected = document.querySelector('.bg-blue-50');
                        if (selected) {
                            selected.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                        }
                    });
                },
                
                selectResult() {
                    if (this.selectedIndex >= 0 && this.searchResults[this.selectedIndex]) {
                        const result = this.searchResults[this.selectedIndex];
                        window.location.href = result.url;
                        this.clearSearch();
                    }
                },
                
                // ========== MENU FILTER METHODS ==========
                filterMenu() {
                    const query = this.searchQuery.toLowerCase().trim();
                    
                    if (!query) {
                        const allLinks = document.querySelectorAll('nav a[href]');
                        allLinks.forEach(link => {
                            link.style.display = 'flex';
                        });
                        this.removeNoResultsMessage();
                        return;
                    }
                    
                    Object.keys(this.groups).forEach(group => {
                        this.groups[group].open = false;
                    });
                    
                    let hasMatches = false;
                    const allGroups = document.querySelectorAll('.mb-2');
                    
                    allGroups.forEach(group => {
                        const links = group.querySelectorAll('a[href]');
                        let groupHasMatch = false;
                        
                        links.forEach(link => {
                            const text = link.textContent.toLowerCase();
                            if (text.includes(query)) {
                                link.style.display = 'flex';
                                groupHasMatch = true;
                                hasMatches = true;
                            } else {
                                link.style.display = 'none';
                            }
                        });
                        
                        if (groupHasMatch) {
                            const groupName = this.getGroupNameFromElement(group);
                            if (groupName && this.groups[groupName]) {
                                this.groups[groupName].open = true;
                            }
                        }
                    });
                    
                    if (!hasMatches) {
                        this.showNoResults();
                    } else {
                        this.removeNoResultsMessage();
                    }
                },
                
                getGroupNameFromElement(groupElement) {
                    const buttonText = groupElement.querySelector('button span')?.textContent.toLowerCase() || '';
                    if (buttonText.includes('home')) return 'home';
                    if (buttonText.includes('maintenance')) return 'maintenance';
                    if (buttonText.includes('production')) return 'production';
                    if (buttonText.includes('dcc')) return 'dcc';
                    if (buttonText.includes('hr')) return 'hr';
                    if (buttonText.includes('ticketing')) return 'ticketing';
                    if (buttonText.includes('setting')) return 'settings';
                    if (buttonText.includes('qaqc') || buttonText.includes('qa/qc')) return 'qaqc';
                    if (buttonText.includes('fct monitoring')) return 'fctMonitoring';
                    if (buttonText.includes('locker monitoring')) return 'lockerMonitoring';
                    return null;
                },
                
                showNoResults() {
                    this.removeNoResultsMessage();
                    const nav = document.querySelector('nav');
                    if (!nav) return;
                    
                    const noResultMsg = document.createElement('div');
                    noResultMsg.id = 'no-search-results';
                    noResultMsg.className = 'text-center text-zinc-500 dark:text-zinc-400 text-sm py-8 px-4';
                    noResultMsg.innerHTML = `
                        <svg class="w-8 h-8 mx-auto mb-2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p>Menu tidak ditemukan</p>
                        <p class="text-xs mt-1">Coba kata kunci lain</p>
                    `;
                    nav.appendChild(noResultMsg);
                },
                
                removeNoResultsMessage() {
                    const existingMsg = document.getElementById('no-search-results');
                    if (existingMsg) existingMsg.remove();
                }
            }
        }
    </script>
</body>
</html><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/layouts/app/sidebar.blade.php ENDPATH**/ ?>