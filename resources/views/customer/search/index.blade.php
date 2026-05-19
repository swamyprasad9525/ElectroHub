@extends('customer.layouts.app')

@section('title', 'Search Results for "' . $query . '" — ElectroHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
    {{-- Search Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-12">
        <div>
            <div class="flex items-center gap-3 mb-4">
                <span class="bg-primary/10 text-primary px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">Discovery</span>
                <span class="w-1.5 h-1.5 bg-gray-200 rounded-full"></span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $products->total() }} Results Found</span>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter leading-none mb-4">Results for <span class="text-primary">"{{ $query }}"</span></h1>
            <p class="text-gray-500 font-medium">Explore the best tech matching your search criteria.</p>
        </div>
        
        {{-- Quick Filters / Search Bar --}}
        <div class="w-full md:w-96">
            <form action="{{ route('products.search') }}" method="GET" class="relative group">
                <input type="text" name="q" value="{{ $query }}" placeholder="Search again..." 
                       class="w-full pl-14 pr-6 py-4 bg-white border border-gray-100 rounded-2xl text-sm font-bold shadow-xl shadow-indigo-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-primary transition-all outline-none">
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </form>
        </div>
    </div>

    @if($products->total() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($products->unique('id') as $product)
            @include('customer.partials.product-card', ['product' => $product])
        @endforeach
    </div>

    <div class="mt-16">
        {{ $products->links() }}
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-32 bg-white rounded-[4rem] border border-gray-50 shadow-sm">
        <div class="w-32 h-32 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8">
            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <h2 class="text-3xl font-black text-gray-900 tracking-tighter mb-4">No results for "{{ $query }}"</h2>
        <p class="text-gray-500 mb-10 max-w-sm mx-auto font-medium">We couldn't find any products matching your search. Try checking your spelling or using different keywords.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('products.index') }}" class="btn-primary !px-10 !py-4 rounded-2xl">Browse All Products</a>
            <a href="{{ route('home') }}" class="btn-outline !px-10 !py-4 rounded-2xl">Return Home</a>
        </div>
    </div>

    {{-- Popular Categories --}}
    <div class="mt-24">
        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] mb-12 text-center">Or Explore Categories</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories->take(4) as $cat)
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-50 hover:border-primary/20 hover:shadow-2xl hover:shadow-indigo-50 transition-all duration-500 text-center">
                <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform text-2xl">📦</div>
                <h4 class="font-black text-gray-900 tracking-tight group-hover:text-primary transition-colors">{{ $cat->name }}</h4>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
