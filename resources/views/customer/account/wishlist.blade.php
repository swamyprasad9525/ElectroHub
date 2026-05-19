@extends('customer.layouts.app')
@section('title', 'My Wishlist — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .wish-card { background:#fff;border-radius:24px;border:1px solid #f0f0ee;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.04);transition:all .35s; }
    .wish-card:hover { box-shadow:0 12px 32px rgba(0,0,0,.09);transform:translateY(-3px); }
    .add-btn { flex:1;background:#111;color:#fff;border-radius:12px;font-size:10px;font-weight:900;letter-spacing:.15em;text-transform:uppercase;padding:12px;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .3s;border:none;cursor:pointer; }
    .add-btn:hover { background:#2563eb; }
    .remove-btn { width:44px;height:44px;background:#fff;border:1.5px solid #fee2e2;border-radius:12px;display:flex;align-items:center;justify-content:center;transition:all .3s;cursor:pointer; }
    .remove-btn:hover { background:#fef2f2;border-color:#ef4444; }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">
<div class="grid lg:grid-cols-4 gap-8 items-start">

    @include('customer.account.partials.sidebar')

    <div class="lg:col-span-3 space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-[9px] font-black text-gray-300 uppercase tracking-[.25em] mb-1">Account</p>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Wishlist</h1>
            </div>
            @if($wishlist->isNotEmpty())
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-white border border-gray-100 px-4 py-2 rounded-full shadow-sm">
                {{ $wishlist->count() }} saved
            </span>
            @endif
        </div>

        @if($wishlist->isNotEmpty())
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($wishlist as $product)
            <div class="wish-card group">
                {{-- Image --}}
                <a href="{{ route('products.show', $product->slug) }}" class="block">
                    <div class="aspect-square bg-gray-50 border-b border-gray-50 overflow-hidden p-6">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-700">
                    </div>
                </a>

                <div class="p-5">
                    {{-- Brand + Name --}}
                    @if($product->brand)
                    <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-1">{{ $product->brand->name }}</p>
                    @endif
                    <a href="{{ route('products.show', $product->slug) }}"
                       class="block font-black text-gray-900 text-base leading-tight line-clamp-2 hover:text-blue-600 transition-colors mb-3">
                        {{ $product->name }}
                    </a>

                    {{-- Price --}}
                    <div class="flex items-baseline gap-3 mb-5">
                        <span class="text-xl font-black text-gray-900">₹{{ number_format($product->effective_price, 0) }}</span>
                        @if($product->is_on_sale)
                        <span class="text-sm text-gray-400 line-through font-bold">₹{{ number_format($product->price, 0) }}</span>
                        <span class="text-[9px] font-black bg-green-50 text-green-600 px-2 py-0.5 rounded-full">Save {{ $product->discount_percent }}%</span>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2">
                        <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="add-btn w-full">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                Add to Cart
                            </button>
                        </form>
                        <form action="{{ route('wishlist.remove', $product) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="remove-btn">
                                <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <div class="bg-white rounded-3xl border border-dashed border-gray-200 py-24 text-center">
            <div class="w-20 h-20 bg-red-50 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-red-100">
                <svg class="w-10 h-10 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2 tracking-tight">Your wishlist is empty</h2>
            <p class="text-gray-400 font-bold text-sm mb-8">Save products you love to find them easily later.</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all">
                Explore Products
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        @endif
    </div>
</div>
</div>
</div>
@endsection
