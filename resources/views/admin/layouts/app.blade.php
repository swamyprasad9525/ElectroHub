<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — ElectroHub Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" 
          href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" 
          href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Premium Analytics Plugins -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>body { font-family: 'Inter', sans-serif; }</style>
    @stack('styles')
</head>
<body class="h-full bg-gray-50 overflow-hidden" x-data="{ sidebarOpen: true, mobileSidebar: false }">

    <!-- Mobile Overlay -->
    <div x-show="mobileSidebar" @click="mobileSidebar = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden" x-transition:opacity></div>

    <div class="flex h-screen w-full overflow-hidden">
        <!-- ─── Expandable Sidebar ────────────────────────────────────────────────── -->
        <aside class="fixed lg:relative h-full bg-slate-900 border-r border-slate-800 z-50 flex flex-col transition-all duration-500 ease-in-out shrink-0"
               :class="[
                   sidebarOpen ? 'w-64' : 'w-20',
                   mobileSidebar ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0'
               ]">
            
            <!-- Toggle Button (Desktop) -->
            <button @click="sidebarOpen = !sidebarOpen" 
                    class="hidden lg:flex absolute -right-3 top-10 w-6 h-6 bg-blue-600 text-white rounded-full items-center justify-center shadow-lg hover:scale-110 transition-all z-50">
                <svg class="w-4 h-4 transition-transform duration-500" :class="sidebarOpen ? 'rotate-0' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <!-- Logo -->
            <div class="flex items-center gap-3 px-6 py-6 border-b border-slate-800/50 h-20 shrink-0">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/20 shrink-0">
                    <span class="text-white font-black text-sm">EH</span>
                </div>
                <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="overflow-hidden">
                    <p class="font-black text-white text-lg tracking-tighter leading-none">ElectroHub</p>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Elite Admin</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1 custom-scrollbar">
                @php
                $navItems = [
                    ['route' => 'admin.dashboard',       'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard'],
                    ['route' => 'admin.products.index',  'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'label' => 'Products'],
                    ['route' => 'admin.categories.index','icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'label' => 'Categories'],
                    ['route' => 'admin.brands.index',    'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z', 'label' => 'Brands'],
                    ['route' => 'admin.orders.index',    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Orders'],
                    ['route' => 'admin.users.index',     'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Users'],
                    ['route' => 'admin.coupons.index',   'icon' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z', 'label' => 'Coupons'],
                    ['route' => 'admin.reviews.index',   'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z', 'label' => 'Reviews'],
                    ['route' => 'admin.banners.index',   'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Banners'],
                    ['route' => 'admin.reports.index',   'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Reports'],
                    ['route' => 'admin.settings.index',  'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'Settings'],
                ];
                @endphp

                @foreach($navItems as $item)
                @php $isActive = request()->routeIs(rtrim($item['route'], '.index') . '.*') || request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 group {{ $isActive ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <div class="w-6 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 transition-colors {{ $isActive ? '' : 'group-hover:text-blue-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                        </svg>
                    </div>
                    <span x-show="sidebarOpen" x-transition:enter="transition delay-150 duration-300" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0" class="text-sm font-bold whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
                @endforeach
            </nav>

            <!-- Profile Area -->
            <div class="p-4 border-t border-slate-800/50 bg-slate-900/50">
                <div class="flex items-center gap-3 px-2 py-3 rounded-2xl bg-slate-800/40">
                    <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full border-2 border-slate-700 shrink-0" alt="">
                    <div x-show="sidebarOpen" x-transition class="min-w-0 flex-1">
                        <p class="text-xs font-black text-white truncate uppercase tracking-tighter">{{ auth()->user()->name }}</p>
                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Admin</p>
                    </div>
                </div>
                
                <div class="mt-4 space-y-1" x-show="sidebarOpen" x-transition>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 text-[10px] font-black text-slate-400 hover:text-white uppercase tracking-widest transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        View Store
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="flex items-center gap-2 w-full px-3 py-2 text-[10px] font-black text-red-400 hover:text-red-300 uppercase tracking-widest transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4-4H3"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ─── Main Content Area ────────────────────────────────────────────────── -->
        <main class="flex-1 flex flex-col min-w-0 bg-gray-100 relative">
            
            <!-- Content Wrapper (Rounded Aceternity Style) -->
            <div class="flex-1 flex flex-col bg-white lg:rounded-tl-[3rem] border-l border-t border-gray-200/50 shadow-[0_-8px_40px_rgba(0,0,0,0.03)] overflow-hidden m-0 lg:m-0 mt-0">
                
                <!-- Top Header -->
                <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-8 shrink-0">
                    <div class="flex items-center gap-6">
                        <button @click="mobileSidebar = true" class="lg:hidden p-2 hover:bg-gray-100 rounded-xl">
                            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <h1 class="text-xl font-black text-gray-900 tracking-tight">@yield('page-title', 'Dashboard')</h1>
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full"></span>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">@yield('page-subtitle', 'System Overview')</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="hidden md:block text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ now()->format('l, d M Y') }}</span>
                        <div class="w-10 h-10 bg-gray-50 rounded-2xl flex items-center justify-center text-slate-600 shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                    </div>
                </header>

                <!-- Page Scrollable Area -->
                <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                    {{-- Flash Messages --}}
                    @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3">
                        <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-sm font-bold text-emerald-800">{{ session('success') }}</p>
                    </div>
                    @endif

                    @yield('content')
                </div>

                <footer class="h-14 border-t border-gray-100 px-8 flex items-center justify-between text-[10px] font-black text-gray-400 uppercase tracking-widest shrink-0">
                    <span>ElectroHub Elite Panel</span>
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-blue-600 transition-colors">Privacy</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Support</a>
                    </div>
                </footer>
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
