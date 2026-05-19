@extends('customer.layouts.app')

@section('title', 'ElectroHub — Best Electronics Online')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .category-swiper {
        padding-bottom: 80px !important;
        padding-top: 20px !important;
        overflow: visible !important;
    }
    .category-swiper .swiper-slide {
        transition: all 0.5s ease;
        opacity: 0.4;
    }
    .category-swiper .swiper-slide-active {
        opacity: 1;
    }
</style>
@endpush

@section('content')

{{-- ─── Hero Banner Slider ────────────────────────────────────────────────── --}}
{{-- ─── Hero Banner Slider ────────────────────────────────────────────────── --}}
{{-- ─── Premium Hero Section ──────────────────────────────────────────────── --}}
<section class="hero-premium">
    <div class="hero-glow"></div>
    <div class="hero-grid"></div>
    <div class="hero-dots"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center animate-in fade-in slide-in-from-bottom-8 duration-1000">

        <!-- Heading -->
        <h1 class="hero-title-premium text-black mb-5">
            Upgrade your life <br>
            <span class="text-gray-400">with next-gen</span> <br>
            elite performance
        </h1>

        <!-- Subtitle -->
        <p class="text-gray-500 text-lg md:text-xl max-w-2xl mx-auto mb-12 leading-relaxed font-medium">
            Explore a curated collection of world-class electronics, from high-performance workstations to sleek minimalist gadgets. Engineered for those who demand the best.
        </p>

        <!-- CTA -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('products.index') }}" class="btn-browse px-10 py-4 rounded-xl text-lg font-bold text-black border border-gray-200 bg-white hover:bg-gray-50 transition-all shadow-sm flex items-center gap-3 group">
                Explore Collection
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:translate-x-1 transition-transform">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Floating Stats (Repurposed for Premium Look) -->
    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 hidden lg:flex gap-12 z-20 opacity-40">
        <div class="text-center">
            <div class="text-xl font-black text-black tracking-tighter uppercase">50+ Brands</div>
        </div>
        <div class="text-center">
            <div class="text-xl font-black text-black tracking-tighter uppercase">1000+ Products</div>
        </div>
        <div class="text-center">
            <div class="text-xl font-black text-black tracking-tighter uppercase">24/7 Support</div>
        </div>
    </div>
</section>


{{-- ─── Hyper-Premium Trust Ribbon ────────────────────────────────────────── --}}
<section class="py-12 bg-white relative overflow-hidden -mt-10 z-30">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="relative group">
            <!-- Animated Border/Glow Effect -->
            <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 rounded-[3rem] blur-xl opacity-20 group-hover:opacity-40 transition-opacity duration-1000"></div>
            
            <div class="relative bg-white/80 backdrop-blur-2xl border border-gray-100 rounded-[3rem] p-8 lg:p-12 shadow-2xl flex flex-col lg:flex-row items-center divide-y lg:divide-y-0 lg:divide-x divide-gray-100">
                @foreach([
                    ['icon' => 'M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0', 'color' => 'blue', 'title' => 'Elite Logistics', 'sub' => 'Priority Shipping'],
                    ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'color' => 'indigo', 'title' => 'Pristine Returns', 'sub' => '10-Day Assurance'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-7.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'color' => 'violet', 'title' => 'Fortified Safety', 'sub' => 'Secure Payments'],
                    ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'rose', 'title' => 'Expert Concierge', 'sub' => '24/7 Priority'],
                ] as $badge)
                <div class="flex-1 w-full px-8 py-6 lg:py-0 flex items-center gap-6 group/item cursor-default">
                    <div class="w-14 h-14 rounded-2xl bg-{{ $badge['color'] }}-50 flex items-center justify-center text-{{ $badge['color'] }}-600 group-hover/item:bg-{{ $badge['color'] }}-600 group-hover/item:text-white group-hover/item:rotate-12 transition-all duration-500 shadow-lg shadow-{{ $badge['color'] }}-500/10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $badge['icon'] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-{{ $badge['color'] }}-500 uppercase tracking-[0.2em] mb-1">{{ $badge['sub'] }}</div>
                        <h3 class="text-lg font-black text-gray-900 tracking-tight leading-none">{{ $badge['title'] }}</h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ─── Categories Grid ───────────────────────────────────────────────────── --}}
<section class="py-20 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <span class="text-primary font-black text-xs uppercase tracking-[0.3em] mb-3 block">Exploration</span>
                <h2 class="text-4xl font-black text-gray-900 tracking-tighter">Shop by Category</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn-outline !py-2.5 !px-6 text-sm">
                Browse All Categories
            </a>
        </div>

        <div class="swiper category-swiper">
            @php
            $categoryIcons = ['Smartphones' => '📱', 'Laptops' => '💻', 'Tablets' => '📟', 'Audio' => '🎧', 'TVs & Displays' => '📺', 'Cameras' => '📷', 'Accessories' => '🔌', 'Gaming' => '🎮'];
            @endphp
            <div class="swiper-wrapper">
                @php
                $categoryIcons = [
                    'Smartphones' => ['icon' => '📱', 'color' => 'from-blue-500/20 to-indigo-500/20'],
                    'Laptops' => ['icon' => '💻', 'color' => 'from-purple-500/20 to-pink-500/20'],
                    'Tablets' => ['icon' => '📟', 'color' => 'from-emerald-500/20 to-teal-500/20'],
                    'Audio' => ['icon' => '🎧', 'color' => 'from-orange-500/20 to-red-500/20'],
                    'TVs & Displays' => ['icon' => '📺', 'color' => 'from-sky-500/20 to-blue-500/20'],
                    'Cameras' => ['icon' => '📷', 'color' => 'from-rose-500/20 to-pink-500/20'],
                    'Accessories' => ['icon' => '🔌', 'color' => 'from-slate-500/20 to-gray-500/20'],
                    'Gaming' => ['icon' => '🎮', 'color' => 'from-violet-500/20 to-fuchsia-500/20'],
                ];
                @endphp
                @foreach($categories->take(8) as $i => $category)
                @php $theme = $categoryIcons[$category->name] ?? ['icon' => '🔧', 'color' => 'from-gray-500/10 to-slate-500/10']; @endphp
                <div class="swiper-slide !w-[300px] md:!w-[380px]">
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                       class="group relative aspect-[4/5] rounded-[3rem] bg-white p-1 flex flex-col overflow-hidden border border-gray-100 hover:border-primary/20 transition-all duration-700 block shadow-sm hover:shadow-2xl">
                        
                        <!-- Background Gradient Mesh -->
                        <div class="absolute inset-0 bg-gradient-to-br {{ $theme['color'] }} opacity-50 group-hover:scale-110 transition-transform duration-1000"></div>
                        <div class="absolute top-0 right-0 w-48 h-48 bg-white/40 blur-3xl rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        
                        <!-- Content Wrapper -->
                        <div class="relative flex-1 flex flex-col p-8 justify-between z-10">
                            <!-- Top: Icon & Count -->
                            <div class="flex justify-between items-start">
                                <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-4xl shadow-xl shadow-black/5 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                                    {{ $theme['icon'] }}
                                </div>
                                <div class="bg-black/5 backdrop-blur-md px-4 py-2 rounded-2xl border border-white/20">
                                    <span class="text-[10px] font-black text-gray-600 uppercase tracking-widest">{{ $category->total_products_count }} Items</span>
                                </div>
                            </div>

                            <!-- Middle: Decorative Text (Fullness) -->
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-[0.03] select-none pointer-events-none group-hover:opacity-[0.05] transition-opacity duration-700">
                                <span class="text-8xl font-black uppercase tracking-tighter">{{ $category->name }}</span>
                            </div>

                            <!-- Bottom: Info -->
                            <div class="space-y-4">
                                <div>
                                    <span class="text-primary font-black text-[10px] uppercase tracking-[0.4em] mb-1 block">Curated Collection</span>
                                    <h3 class="font-black text-4xl text-gray-900 tracking-tighter leading-none">{{ $category->name }}</h3>
                                </div>
                                
                                <div class="flex items-center gap-3 pt-4 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                                    <span class="text-xs font-black text-gray-900 uppercase tracking-widest">Explore All</span>
                                    <div class="w-10 h-10 bg-black rounded-full flex items-center justify-center text-white shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14M12 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination !-bottom-2"></div>
        </div>
    </div>
</section>

{{-- ─── Featured Products (Focus Cards Effect) ────────────────────────────── --}}
<section class="py-24 bg-[#fbfbff] overflow-hidden" x-data="{ hoveredIndex: null }">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6 relative z-10">
            <div>
                <span class="text-primary font-black text-xs uppercase tracking-[0.4em] mb-4 block">Handpicked</span>
                <h2 class="text-5xl font-black text-gray-900 tracking-tighter leading-tight">Featured Collection</h2>
            </div>
            <div class="flex items-center gap-4">
                <p class="text-gray-400 text-sm font-bold uppercase tracking-widest hidden lg:block">Hover to focus</p>
                <a href="{{ route('products.index') }}" class="btn-outline !py-3 !px-8 text-sm">View All</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts->take(8) as $i => $product)
            <div class="transition-all duration-500 ease-out h-full"
                 @mouseenter="hoveredIndex = {{ $i }}"
                 @mouseleave="hoveredIndex = null"
                 :class="{
                     'scale-[1.02] z-30': hoveredIndex === {{ $i }},
                     'blur-[2px] opacity-40 scale-[0.98] z-10': hoveredIndex !== null && hoveredIndex !== {{ $i }},
                     'z-20': hoveredIndex === null
                 }">
                @include('customer.partials.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ─── New Arrivals ──────────────────────────────────────────────────────── --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <span class="text-primary font-black text-xs uppercase tracking-[0.3em] mb-3 block">Newest</span>
                <h2 class="text-4xl font-black text-gray-900 tracking-tighter">Lately Arrived</h2>
            </div>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="btn-outline !py-2.5 !px-6 text-sm">
                View All Arrivals
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($newArrivals as $product)
            @include('customer.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

{{-- ─── Elite Brand Showcase (Infinite Marquee) ──────────────────────────────── --}}
<section class="py-32 bg-[#F8F9FA] overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-8 mb-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white shadow-sm rounded-full mb-6 border border-gray-100">
            <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
            <span class="text-[10px] font-black text-gray-900 uppercase tracking-[0.3em]">Global Collaboration</span>
        </div>
        <h2 class="text-5xl lg:text-7xl font-black text-gray-900 tracking-tight leading-none mb-6">
            Elite Partnership
        </h2>
        <p class="text-gray-500 font-bold text-xl max-w-2xl mx-auto leading-relaxed">
            Authorized retail partners of the world's most innovative technology brands.
        </p>
    </div>

    <!-- Infinite Scroll Wrapper -->
    <div class="relative flex overflow-hidden py-16">
        {{-- Fade Masks for Cinematic Motion --}}
        <div class="absolute left-0 top-0 bottom-0 w-80 bg-gradient-to-r from-[#F8F9FA] via-[#F8F9FA]/90 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute right-0 top-0 bottom-0 w-80 bg-gradient-to-l from-[#F8F9FA] via-[#F8F9FA]/90 to-transparent z-10 pointer-events-none"></div>

        {{-- The Marquee Track --}}
        <div class="flex animate-marquee hover:[animation-play-state:paused] gap-10 whitespace-nowrap min-w-full">
            @php
                // Duplicate multiple times for a truly infinite feel
                $marqueeBrands = $brands->merge($brands)->merge($brands);
            @endphp
            
            @foreach($marqueeBrands as $brand)
            <a href="{{ route('products.index', ['brand' => $brand->slug]) }}"
               class="group flex-shrink-0 relative">
                
                {{-- High-Visibility Solid Card --}}
                <div class="relative w-64 h-36 bg-white rounded-[2.5rem] border border-gray-100/50 flex items-center justify-center transition-all duration-700 shadow-[0_10px_30px_rgba(0,0,0,0.03)] group-hover:shadow-[0_30px_60px_rgba(0,0,0,0.1)] group-hover:border-blue-600/30 group-hover:-translate-y-2 overflow-hidden">
                    
                    {{-- Premium Background Glow --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/30 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <div x-data="{ imgError: false }" class="relative z-10 w-full flex justify-center px-8">
                        <template x-if="!imgError">
                            <img src="{{ $brand->logo_url }}" 
                                 alt="{{ $brand->name }}" 
                                 x-on:error="imgError = true"
                                 class="h-8 md:h-10 object-contain opacity-100 group-hover:scale-110 transition-all duration-700">
                        </template>
                        
                        {{-- Fallback only if both local and direct assets fail --}}
                        <div x-show="imgError" class="flex flex-col items-center">
                            <span class="text-2xl font-black text-gray-900 group-hover:text-blue-600 transition-all duration-500 uppercase tracking-tighter flex items-center gap-2">
                                {{ $brand->name }}
                                <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                            </span>
                        </div>
                    </div>

                    {{-- Sophisticated Border Animation --}}
                    <div class="absolute inset-x-0 bottom-0 h-1 bg-blue-600 translate-y-full group-hover:translate-y-0 transition-transform duration-700"></div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<style>
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-33.333%); }
    }
    .animate-marquee {
        animation: marquee 50s linear infinite;
    }
</style>
<!-- 
{{-- ─── Why Choose Us ─────────────────────────────────────────────────────── --}}
<section class="py-24 bg-[#0a0a16] relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_20%_30%,rgba(79,70,229,0.15),transparent)] pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="text-primary font-black text-xs uppercase tracking-[0.4em] mb-4 block">The ElectroHub Advantage</span>
                <h2 class="text-5xl font-black text-white tracking-tighter leading-[1.1] mb-6">Redefining Premium Electronics.</h2>
                <p class="text-gray-400 text-lg mb-10 max-w-lg">We don't just sell gadgets; we provide a curated experience of cutting-edge technology for those who demand the best.</p>
                
                <div class="grid grid-cols-2 gap-8">
                    @foreach([
                        ['val' => '50k+', 'label' => 'Global Customers'],
                        ['val' => '1k+', 'label' => 'Curated Products'],
                        ['val' => '24h', 'label' => 'Elite Delivery'],
                        ['val' => '100%', 'label' => 'Genuine Quality'],
                    ] as $stat)
                    <div>
                        <div class="text-3xl font-black text-white mb-1">{{ $stat['val'] }}</div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-widest">{{ $stat['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -inset-4 bg-primary/20 blur-3xl rounded-full"></div>
                <div class="relative bg-white/5 backdrop-blur-xl border border-white/10 p-10 rounded-[3rem] shadow-2xl">
                    <div class="space-y-8">
                        @foreach([
                            ['icon' => '🛡️', 'title' => 'Official Warranty', 'desc' => 'Direct manufacturer support for every product.'],
                            ['icon' => '💎', 'title' => 'Curated Selection', 'desc' => 'Only the highest rated electronics make the cut.'],
                            ['icon' => '🚀', 'title' => 'Next-Day Delivery', 'desc' => 'Priority shipping for all premium electronics.'],
                        ] as $item)
                        <div class="flex gap-6">
                            <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-2xl shrink-0">{{ $item['icon'] }}</div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-1">{{ $item['title'] }}</h4>
                                <p class="text-gray-400 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".category-swiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            loop: true,
            slidesPerView: "auto",
            spaceBetween: 50,
            coverflowEffect: {
                rotate: 0,
                stretch: 0,
                depth: 100,
                modifier: 2.5,
                slideShadows: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });
    });
</script>
@endpush
