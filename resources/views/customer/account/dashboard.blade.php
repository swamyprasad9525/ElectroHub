@extends('customer.layouts.app')
@section('title', 'My Account — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .stat-card { background:#fff;border-radius:20px;border:1px solid #f0f0ee;padding:24px 28px;display:flex;align-items:center;gap:18px;box-shadow:0 1px 3px rgba(0,0,0,.04);transition:all .3s; }
    .stat-card:hover { box-shadow:0 8px 24px rgba(0,0,0,.08);transform:translateY(-2px); }
    .stat-icon { width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
    .order-row { display:flex;flex-wrap:wrap;align-items:center;gap:16px;padding:20px 24px;transition:background .2s; }
    .order-row:hover { background:#fafafa; }
    .status-pill { display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;font-size:9px;font-weight:900;letter-spacing:.12em;text-transform:uppercase; }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">
<div class="grid lg:grid-cols-4 gap-8 items-start">

    {{-- Sidebar --}}
    @include('customer.account.partials.sidebar')

    {{-- Content --}}
    <div class="lg:col-span-3 space-y-6">

        {{-- Header --}}
        <div>
            <p class="text-[9px] font-black text-gray-300 uppercase tracking-[.25em] mb-1">Welcome back</p>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">My Dashboard</h1>
        </div>

        {{-- Stat Cards --}}
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="stat-icon bg-blue-50">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <p class="text-3xl font-black text-gray-900 tracking-tight">{{ $totalOrders }}</p>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-0.5">Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-red-50">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <div>
                    <p class="text-3xl font-black text-gray-900 tracking-tight">{{ $wishlistCount }}</p>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-0.5">Wishlist Items</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-green-50">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <p class="text-3xl font-black text-gray-900 tracking-tight">Active</p>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-0.5">Account Status</p>
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
            <div class="flex items-center justify-between px-8 py-5 border-b border-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h2 class="font-black text-gray-900 tracking-tight">Recent Orders</h2>
                </div>
                <a href="{{ route('account.orders') }}" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:text-gray-900 transition-colors flex items-center gap-1">
                    View All
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if($recentOrders->isNotEmpty())
            <div class="divide-y divide-gray-50">
                @foreach($recentOrders as $order)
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
                <div class="order-row">
                    <div class="flex-1 min-w-0">
                        <p class="font-black text-gray-900 text-sm">{{ $order->order_number }}</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">
                            {{ $order->created_at->format('d M Y') }} · {{ $order->items->count() }} item(s)
                        </p>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full" style="background:{{ $sc['bg'] }}">
                        <div class="w-1.5 h-1.5 rounded-full" style="background:{{ $sc['dot'] }}"></div>
                        <span class="text-[9px] font-black uppercase tracking-widest" style="color:{{ $sc['text'] }}">{{ ucfirst($order->status) }}</span>
                    </div>
                    <span class="font-black text-gray-900 text-base">₹{{ number_format($order->total, 0) }}</span>
                    <a href="{{ route('account.orders.show', $order) }}"
                       class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-blue-600 transition-colors flex items-center gap-1">
                        View
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-20 px-8">
                <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-gray-100">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 mb-2 tracking-tight">No orders yet</h3>
                <p class="text-gray-400 font-bold text-sm mb-8">Start your tech journey and place your first order.</p>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all">
                    Shop Now
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
</div>
</div>
@endsection
