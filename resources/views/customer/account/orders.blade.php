@extends('customer.layouts.app')
@section('title', 'My Orders — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">
<div class="grid lg:grid-cols-4 gap-8 items-start">

    @include('customer.account.partials.sidebar')

    <div class="lg:col-span-3 space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-[9px] font-black text-gray-300 uppercase tracking-[.25em] mb-1">Account</p>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">My Orders</h1>
            </div>
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-white border border-gray-100 px-4 py-2 rounded-full shadow-sm">
                {{ $orders->total() }} Total
            </span>
        </div>

        <div class="space-y-4">
            @forelse($orders as $order)
            @php
            $sc = match($order->status) {
                'pending'    => ['bg'=>'#fff7ed','text'=>'#c2410c','dot'=>'#fb923c'],
                'processing' => ['bg'=>'#eff6ff','text'=>'#1d4ed8','dot'=>'#3b82f6'],
                'shipped'    => ['bg'=>'#eef2ff','text'=>'#4338ca','dot'=>'#6366f1'],
                'delivered'  => ['bg'=>'#f0fdf4','text'=>'#15803d','dot'=>'#22c55e'],
                'cancelled'  => ['bg'=>'#fef2f2','text'=>'#b91c1c','dot'=>'#ef4444'],
                default      => ['bg'=>'#f3f4f6','text'=>'#374151','dot'=>'#9ca3af'],
            };
            @endphp
            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                {{-- Header Row --}}
                <div class="flex flex-wrap items-center justify-between gap-4 px-8 py-5 bg-gray-50/60 border-b border-gray-50">
                    <div class="flex items-center gap-8 flex-wrap">
                        <div>
                            <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest mb-1">Order No.</p>
                            <p class="font-black text-gray-900 text-sm">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest mb-1">Placed On</p>
                            <p class="font-bold text-gray-700 text-sm">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest mb-1">Amount</p>
                            <p class="font-black text-gray-900 text-base">₹{{ number_format($order->total, 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-full border" style="background:{{ $sc['bg'] }};border-color:{{ $sc['dot'] }}30">
                            <div class="w-1.5 h-1.5 rounded-full" style="background:{{ $sc['dot'] }}"></div>
                            <span class="text-[9px] font-black uppercase tracking-widest" style="color:{{ $sc['text'] }}">{{ ucfirst($order->status) }}</span>
                        </div>
                        <a href="{{ route('account.orders.show', $order) }}"
                           class="flex items-center gap-1.5 text-[10px] font-black text-gray-500 uppercase tracking-widest hover:text-gray-900 transition-colors bg-white border border-gray-200 px-4 py-2 rounded-xl hover:border-gray-900 hover:shadow-sm">
                            Details
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Product Thumbnails --}}
                <div class="px-8 py-5 flex items-center gap-4 overflow-x-auto no-scrollbar">
                    @foreach($order->items as $item)
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl border border-gray-100 p-2 flex-shrink-0">
                        <img src="{{ $item->product->primary_image_url ?? '' }}" alt="{{ $item->product_name }}" class="w-full h-full object-contain">
                    </div>
                    @endforeach
                    <div class="flex-1 min-w-0 ml-2">
                        <p class="font-black text-gray-900 text-sm line-clamp-1">{{ $order->items->first()?->product_name }}</p>
                        @if($order->items->count() > 1)
                        <p class="text-[10px] font-bold text-gray-400 mt-0.5">+{{ $order->items->count() - 1 }} more item(s)</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-3xl border border-dashed border-gray-200 py-24 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-gray-100">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h2 class="text-2xl font-black text-gray-900 mb-2 tracking-tight">No orders yet</h2>
                <p class="text-gray-400 font-bold text-sm mb-8">Start your tech journey and place your first order.</p>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all">
                    Shop Now
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            @endforelse
        </div>

        @if($orders->count() > 0)
        <div class="pt-2">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
</div>
</div>
@endsection
