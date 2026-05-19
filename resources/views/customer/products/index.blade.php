@extends('customer.layouts.app')

@section('title', 'Products — ElectroHub')

@section('breadcrumbs')
<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
<span class="text-gray-800 font-medium">Products</span>
@endsection

@section('content')
<style>
    body { background-color: #0A0A0A !important; }
    header :after { display: none !important; }
    .text-outline { -webkit-text-stroke: 1px rgba(255,255,255,0.3); color: transparent; }
    nav.flex.items-center.gap-3 { display: none !important; } /* Hide breadcrumbs */
</style>

<div class="bg-[#0A0A0A] min-h-screen pt-12 pb-16 relative overflow-hidden">
    {{-- Decorative Background Elements --}}
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 40px 40px;"></div>
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-blue-600/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>

    <div class="max-w-[1500px] mx-auto px-6 lg:px-12 relative z-10" 
         x-data="{
            filters: {
                category: [],
                brands:   [],
                minPrice: {{ $priceRange['min'] }},
                maxPrice: {{ $priceRange['max'] }},
                rating:   null,
                inStock:  false,
                sort:     'newest',
                q:        '{{ request('q') }}'
            },
            products:    [],
            loading:     false,
            totalCount:  0,
            currentPage: 1,
            debounceTimer: null,

            init() {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('category[]')) this.filters.category = urlParams.getAll('category[]');
                else if (urlParams.has('category')) this.filters.category = urlParams.get('category').split(',');

                if (urlParams.has('brands[]')) this.filters.brands = urlParams.getAll('brands[]');
                else if (urlParams.has('brands')) this.filters.brands = urlParams.get('brands').split(',');
                else if (urlParams.has('brand')) this.filters.brands = urlParams.get('brand').split(',');
                
                this.fetchProducts();
            },

            updateFilter(key, value) {
                if (Array.isArray(this.filters[key])) {
                    const index = this.filters[key].indexOf(value);
                    if (index > -1) this.filters[key].splice(index, 1);
                    else this.filters[key].push(value);
                } else {
                    this.filters[key] = value;
                }
                this.currentPage = 1;
                this.debouncedFetch();
            },

            debouncedFetch(delay = 350) {
                clearTimeout(this.debounceTimer);
                this.debounceTimer = setTimeout(() => {
                    this.fetchProducts();
                }, delay);
            },

            async fetchProducts() {
                this.loading = true;
                try {
                    const params = new URLSearchParams();
                    for (let key in this.filters) {
                        if (Array.isArray(this.filters[key])) {
                            this.filters[key].forEach(v => params.append(`${key}[]`, v));
                        } else if (this.filters[key] !== null) {
                            params.append(key, this.filters[key]);
                        }
                    }
                    params.append('page', this.currentPage);

                    const res = await fetch('/api/products/filter?' + params.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    });
                    if (!res.ok) throw new Error('Filter request failed');
                    const data = await res.json();
                    
                    this.products = data.products;
                    this.totalCount = data.total;
                    
                    window.history.replaceState({}, '', `${window.location.pathname}?${params.toString()}`);
                } catch (error) {
                    console.error('Filter error:', error);
                } finally {
                    this.loading = false;
                }
            },

            clearFilters() {
                this.filters = {
                    category: [], brands: [], minPrice: {{ $priceRange['min'] }}, maxPrice: {{ $priceRange['max'] }},
                    rating: null, inStock: false, sort: 'newest', q: ''
                };
                this.fetchProducts();
            }
         }">
        
        {{-- High-End Page Header --}}
        <div class="mb-20">
            <div class="flex items-center gap-4 mb-6">
                <div class="h-px bg-white/20 flex-1"></div>
                <span class="text-[10px] font-black text-white/40 uppercase tracking-[0.5em]">Global Hardware Terminal</span>
                <div class="h-px bg-white/20 flex-1"></div>
            </div>
            
            <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
                <div class="text-center lg:text-left">
                    <h1 class="text-7xl lg:text-9xl font-black text-white tracking-tighter leading-none flex flex-col sm:flex-row items-center gap-x-6">
                        <span>TECH</span>
                        <span class="text-outline italic">EXPLORER</span>
                    </h1>
                </div>

                <div class="flex flex-col items-center lg:items-end gap-4">
                    <div class="flex items-center gap-3 p-1.5 bg-white/5 border border-white/20 rounded-2xl">
                        <template x-for="option in ['newest', 'price_low', 'price_high', 'popular']">
                            <button @click="filters.sort = option; fetchProducts()"
                                    :class="filters.sort === option ? 'bg-white text-black shadow-lg' : 'text-white/40 hover:text-white'"
                                    class="px-5 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all duration-500">
                                <span x-text="option.replace('_', ' ')"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col xl:flex-row gap-12">

            {{-- ─── The Command Deck (Sidebar) ────────────────────────────────── --}}
            <aside class="w-full xl:w-[320px] flex-shrink-0">
                <div class="sticky top-32 space-y-8">
                    
                    {{-- Navigation Hub --}}
                    <div class="bg-black border border-white/50 rounded-[2rem] p-8 shadow-2xl relative overflow-hidden group">
                        <div class="flex items-center justify-between mb-10">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-blue-500 uppercase tracking-widest mb-1">Navigation_</span>
                                <h2 class="text-xl font-black text-white tracking-tight uppercase italic">Command_Deck</h2>
                            </div>
                            <button @click="clearFilters()" class="w-8 h-8 bg-white/5 border border-white/10 rounded-full flex items-center justify-center hover:bg-white text-black transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="space-y-10">
                            {{-- Categories as 'Modules' --}}
                            <div class="grid grid-cols-1 gap-1.5">
                                @foreach($categories as $cat)
                                <button @click="updateFilter('category', '{{ $cat->slug }}')"
                                        :class="filters.category.includes('{{ $cat->slug }}') ? 'bg-white text-black border-white' : 'bg-white/5 text-white/50 border-white/5 hover:border-white/20'"
                                        class="flex items-center justify-between px-6 py-4 rounded-xl border transition-all duration-500 text-[10px] font-black uppercase tracking-widest group/btn">
                                    <div class="flex items-center gap-3">
                                        <div class="w-1.5 h-1.5 rounded-full" :class="filters.category.includes('{{ $cat->slug }}') ? 'bg-black' : 'bg-white/20'"></div>
                                        <span>{{ $cat->name }}</span>
                                    </div>
                                    <span class="opacity-30">[{{ $cat->products()->active()->count() }}]</span>
                                </button>
                                @endforeach
                            </div>

                            {{-- Partner Matrix --}}
                            <div>
                                <h3 class="text-[8px] font-black text-white/40 uppercase tracking-[0.4em] mb-4 text-center">Partner_Matrix</h3>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($brands as $brand)
                                    <button @click="updateFilter('brands', '{{ $brand->slug }}')"
                                            :class="filters.brands.includes('{{ $brand->slug }}') ? 'bg-blue-600 text-white border-blue-600' : 'bg-white/5 text-white/40 border-white/10 hover:border-white/30'"
                                            class="px-3 py-3 rounded-lg border transition-all duration-500 text-[9px] font-black uppercase tracking-tighter">
                                        {{ $brand->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </aside>

            {{-- ─── Showroom Grid ──────────────────────────────────────────────── --}}
            <div class="flex-1">
                {{-- Status Bar --}}
                <div class="flex items-center gap-6 mb-10 px-2">
                    <div class="flex items-center gap-2.5 px-4 py-1.5 bg-white/5 border border-white/20 rounded-full">
                        <div class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-pulse"></div>
                        <span class="text-[9px] font-black text-white/60 uppercase tracking-widest"><span x-text="totalCount"></span> Active_Modules</span>
                    </div>
                    <div x-show="loading" class="text-white/20 text-[9px] font-black uppercase tracking-[0.3em] animate-pulse">Syncing_...</div>
                </div>

                {{-- Loading --}}
                <div x-show="loading" class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-8">
                    <template x-for="i in 6" :key="i">
                        <div class="aspect-[3/4] bg-white/5 rounded-[2.5rem] border border-white/10 animate-pulse"></div>
                    </template>
                </div>

                {{-- Grid --}}
                <div x-show="!loading" class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-8">
                    <template x-for="product in products" :key="product.id">
                        <div class="group relative flex flex-col h-full bg-black border border-white/10 rounded-[2.5rem] p-3 hover:border-white/40 hover:-translate-y-3 transition-all duration-700 overflow-hidden">
                            
                            {{-- Image --}}
                            <div class="relative aspect-[3/4] rounded-[2rem] bg-white/5 overflow-hidden mb-6">
                                <a :href="product.show_url" class="block h-full w-full">
                                    <img :src="product.primary_image_url" :alt="product.name" 
                                         class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-1000 ease-out">
                                </a>

                                <div class="absolute bottom-5 right-5 z-20 px-5 py-3.5 bg-black/60 backdrop-blur-2xl rounded-2xl border border-white/20 shadow-2xl">
                                    <span class="text-white font-black text-xl tracking-tighter" x-text="'₹' + Number(product.effective_price).toLocaleString()"></span>
                                </div>

                                <div class="absolute top-6 left-6 flex flex-col gap-2 z-20">
                                    <template x-if="product.discount_percent > 0">
                                        <div class="px-3 py-1.5 bg-red-600 text-white text-[9px] font-black rounded-lg">
                                            -<span x-text="product.discount_percent"></span>%
                                        </div>
                                    </template>
                                </div>
                            </div>
                            
                            {{-- Info --}}
                            <div class="px-5 pb-5 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="text-[9px] font-black text-white/40 uppercase tracking-[0.4em]" x-text="product.brand_name || ''"></span>
                                    <div class="h-px bg-white/10 flex-1"></div>
                                    <div class="w-1.5 h-1.5 rounded-full" :class="product.is_in_stock ? 'bg-blue-600' : 'bg-red-600'"></div>
                                </div>

                                <h3 class="font-black text-white text-2xl tracking-tighter leading-tight mb-8 line-clamp-2 uppercase italic">
                                    <a :href="product.show_url" x-text="product.name" class="hover:text-blue-500 transition-colors"></a>
                                </h3>
                                
                                <button @click="$dispatch('add-to-cart', { id: product.id })" 
                                        :disabled="!product.is_in_stock"
                                        class="w-full h-16 bg-white text-black rounded-xl font-black uppercase tracking-[0.2em] text-[9px] flex items-center justify-center gap-3 hover:bg-blue-600 hover:text-white hover:scale-[1.02] transition-all duration-500 disabled:opacity-10 group/btn shadow-2xl">
                                    Deploy_Unit
                                    <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Empty --}}
                <div x-show="!loading && products.length === 0" class="text-center py-32 bg-black border border-white/10 rounded-[3rem]">
                    <div class="text-[60px] font-black text-white/5 mb-6 tracking-tighter select-none">404_NOT_FOUND</div>
                    <h3 class="text-3xl font-black text-white mb-3 tracking-tighter uppercase">Signal Lost_</h3>
                    <button @click="clearFilters()" class="px-10 py-4 bg-white text-black rounded-xl font-black uppercase tracking-[0.3em] text-[9px] hover:scale-105 transition-all shadow-2xl">Reinitialize</button>
                </div>

                {{-- Pagination --}}
                <div x-show="!loading && products.length > 0" class="mt-20 flex items-center justify-center gap-8">
                    <button @click="currentPage--; fetchProducts()" :disabled="currentPage === 1"
                            class="w-14 h-14 bg-white/5 border border-white/20 rounded-2xl disabled:opacity-10 hover:bg-white/10 transition-all flex items-center justify-center group">
                        <svg class="w-5 h-5 text-white group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-[8px] font-black text-white/30 uppercase tracking-[0.4em]">Frame_</span>
                        <span class="text-3xl font-black text-white tracking-tighter italic" x-text="currentPage"></span>
                    </div>
                    <button @click="currentPage++; fetchProducts()" :disabled="products.length < 12"
                            class="w-14 h-14 bg-white/5 border border-white/20 rounded-2xl disabled:opacity-10 hover:bg-white/10 transition-all flex items-center justify-center group">
                        <svg class="w-5 h-5 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
