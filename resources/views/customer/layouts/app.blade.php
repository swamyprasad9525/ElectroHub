<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'ElectroHub')) — Electronics Store</title>
    <meta name="description" content="@yield('meta_description', 'Shop the latest electronics — Smartphones, Laptops, Audio, TVs and more at ElectroHub.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Scripts -->
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.ElectroHubConfig = {
            cartAddUrl: "{{ route('api.cart.add') }}",
            filterUrl: "{{ route('api.products.filter') }}",
            searchAutocompleteUrl: "{{ route('api.search.autocomplete') }}"
        };
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%); }
        .product-card:hover .product-overlay { opacity: 1; }
        .product-overlay { opacity: 0; transition: opacity 0.3s ease; }
    </style>

    <!-- Scripts -->
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- Flash Messages -->
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="fixed top-4 right-4 z-50 max-w-sm w-full bg-green-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8"
         x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200"
         x-transition:leave-end="opacity-0 translate-x-8">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-sm font-medium">{{ session('success') }}</p>
        <button @click="show = false" class="ml-auto"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
         class="fixed top-4 right-4 z-50 max-w-sm w-full bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8"
         x-transition:enter-end="opacity-100 translate-x-0">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-sm font-medium">{{ session('error') }}</p>
        <button @click="show = false" class="ml-auto"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    @endif

    <!-- ─── Premium Resizable Navbar ─────────────────────────────────────────── -->
    <header class="fixed top-0 left-0 right-0 z-[100] transition-all duration-500 pointer-events-none" 
            x-data="{ 
                scrolled: false, 
                mobileMenuOpen: false
            }" 
            @scroll.window="scrolled = (window.pageYOffset > 50)">
        
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-4 transition-all duration-500"
             :class="scrolled ? 'pt-4' : 'pt-6'">
            
            <div class="pointer-events-auto relative flex items-center justify-between gap-4 px-6 transition-all duration-500"
                 :class="scrolled 
                    ? 'bg-white/80 backdrop-blur-xl border border-gray-200/50 shadow-[0_8px_32px_rgba(0,0,0,0.05)] rounded-full h-16 max-w-4xl mx-auto' 
                    : 'bg-white border border-transparent rounded-[2rem] h-20 w-full shadow-sm'">
                
                {{-- Logo Area --}}
                <a href="/" class="flex items-center gap-2 group shrink-0">
                    <div class="w-8 h-8 bg-black rounded-lg flex items-center justify-center text-white shadow-lg transition-transform group-hover:rotate-6">
                        <span class="text-sm font-black tracking-tighter">EH</span>
                    </div>
                    <span class="text-lg font-bold text-black tracking-tight hidden sm:block">ElectroHub</span>
                </a>

                {{-- Centered Nav Links (NavItems) --}}
                <nav class="hidden lg:flex items-center gap-8">
                    @php $navCategories = \App\Models\Category::active()->whereNull('parent_id')->get(); @endphp
                    @foreach($navCategories->take(3) as $cat)
                        <a href="{{ route('products.index', ['category' => $cat->slug]) }}" 
                           class="text-[10px] font-black text-gray-500 hover:text-black uppercase tracking-[0.2em] transition-colors">{{ $cat->name }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="text-[10px] font-black text-gray-500 hover:text-black uppercase tracking-[0.2em] transition-colors">Store</a>
                </nav>

                {{-- Action Area (NavbarButtons) --}}
                <div class="flex items-center gap-2">
                    {{-- Search --}}
                    <button @click="window.location.href='{{ route('products.search') }}'" class="p-2 text-gray-400 hover:text-black transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-400 hover:text-black transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        @if($cartCount > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-black text-white text-[8px] font-black rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    {{-- Account --}}
                    @auth
                        <div class="relative ml-1" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center gap-1">
                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center border-2 border-transparent hover:border-black transition-all overflow-hidden">
                                    <img src="{{ auth()->user()->avatar_url }}" alt="" class="w-full h-full object-cover">
                                </div>
                            </button>
                            <div x-show="open" x-transition class="absolute right-0 mt-4 w-56 bg-white rounded-2xl shadow-2xl border border-gray-100 py-2 z-50">
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-primary font-bold hover:bg-indigo-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
                                    Admin Dashboard
                                </a>
                                @endif
                                <a href="{{ route('account.dashboard') }}" class="block px-4 py-2.5 text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">Dashboard</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="w-full text-left px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors">Sign Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-[10px] font-black text-white bg-black uppercase tracking-widest ml-2 px-6 py-2.5 rounded-full hover:scale-105 transition-all">Sign In</a>
                    @endauth

                    {{-- Mobile Toggle --}}
                    <button @click="mobileMenuOpen = true" class="lg:hidden p-2 text-gray-400 hover:text-black">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Drawer (Redesigned) --}}
        <div x-show="mobileMenuOpen" class="fixed inset-0 z-[101] lg:hidden">
            <div x-show="mobileMenuOpen" x-transition.opacity class="absolute inset-0 bg-black/20 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" class="relative w-80 h-full bg-white shadow-2xl flex flex-col p-8">
                <div class="flex items-center justify-between mb-12">
                    <span class="text-xl font-black tracking-tight">ElectroHub</span>
                    <button @click="mobileMenuOpen = false" class="text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <nav class="space-y-6">
                    @foreach($navCategories as $cat)
                        <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="block text-lg font-bold text-gray-900">{{ $cat->name }}</a>
                    @endforeach
                </nav>
            </div>
        </div>
    </header>

    <!-- ─── Breadcrumbs ──────────────────────────────────────────────────────── -->
    @if(View::hasSection('breadcrumbs'))
    <div class="bg-transparent">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-3.5">
            <nav class="flex items-center gap-3 overflow-x-auto no-scrollbar">
                <a href="{{ route('home') }}" class="text-[10px] font-black text-gray-400 hover:text-white uppercase tracking-[0.2em] transition-colors shrink-0">Home</a>
                <svg class="w-3 h-3 text-gray-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                <div class="flex items-center gap-3 text-[10px] font-black text-white/40 uppercase tracking-[0.2em] whitespace-nowrap">
                    @yield('breadcrumbs')
                </div>
            </nav>
        </div>
    </div>
    @endif

    <!-- ─── Main Content ─────────────────────────────────────────────────────── -->
    <main class="pt-24">
        @yield('content')
    </main>

    <!-- ─── Elite Taped Footer ────────────────────────────────────────────────── -->
    @include('customer.partials.footer')

    <!-- Back to Top -->
    <button id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"
        class="fixed bottom-6 right-6 z-40 w-11 h-11 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 opacity-0 translate-y-4"
        style="transition: opacity 0.3s, transform 0.3s">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>

    <script>
        const btn = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                btn.style.opacity = '1';
                btn.style.transform = 'translateY(0)';
            } else {
                btn.style.opacity = '0';
                btn.style.transform = 'translateY(16px)';
            }
        });
    </script>

    {{-- ─── Toast Notifications ─────────────────────────────────────────── --}}
    <div x-data="{ 
            toasts: [],
            add(e) {
                const id = Date.now();
                this.toasts.push({ id, type: e.detail.type || 'info', message: e.detail.message });
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id) }, 5000);
            }
         }"
         @toast.window="add($event)"
         class="fixed bottom-8 right-8 z-[9999] flex flex-col gap-3 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="pointer-events-auto flex items-center gap-4 bg-white border border-gray-100 shadow-[0_20px_50px_rgba(0,0,0,0.1)] p-5 rounded-[2rem] min-w-[320px] max-w-md">
                
                <div :class="{
                    'bg-emerald-500 shadow-emerald-200': toast.type === 'success',
                    'bg-rose-500 shadow-rose-200': toast.type === 'error',
                    'bg-amber-500 shadow-amber-200': toast.type === 'warning',
                    'bg-indigo-500 shadow-indigo-200': toast.type === 'info'
                }" class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg text-white flex-shrink-0">
                    <template x-if="toast.type === 'success'"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></template>
                    <template x-if="toast.type === 'error'"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg></template>
                    <template x-if="toast.type === 'warning'"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></template>
                    <template x-if="toast.type === 'info'"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></template>
                </div>

                <div class="flex-1">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1" x-text="toast.type"></p>
                    <p class="text-sm font-bold text-gray-900" x-text="toast.message"></p>
                </div>

                <button @click="toasts = toasts.filter(t => t.id !== toast.id)" class="text-gray-300 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>

    @stack('scripts')
</body>
</html>
