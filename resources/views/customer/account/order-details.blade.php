@extends('customer.layouts.app')
@section('title', 'Order #' . $order->order_number . ' — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .info-card { background:#fff;border-radius:24px;border:1px solid #f0f0ee;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,.04); }
    .label-xs { font-size:9px;font-weight:900;letter-spacing:.18em;text-transform:uppercase;color:#9ca3af; }

    @php
    $statusColors = [
        'pending'    => ['bg'=>'#fff7ed','text'=>'#c2410c','dot'=>'#fb923c'],
        'processing' => ['bg'=>'#eff6ff','text'=>'#1d4ed8','dot'=>'#3b82f6'],
        'shipped'    => ['bg'=>'#f0fdf4','text'=>'#15803d','dot'=>'#22c55e'],
        'delivered'  => ['bg'=>'#f0fdf4','text'=>'#15803d','dot'=>'#16a34a'],
        'cancelled'  => ['bg'=>'#fef2f2','text'=>'#b91c1c','dot'=>'#ef4444'],
    ];
    $sc = $statusColors[$order->status] ?? ['bg'=>'#f3f4f6','text'=>'#374151','dot'=>'#6b7280'];
    @endphp
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">
<div class="grid lg:grid-cols-4 gap-8 items-start">

    {{-- Sidebar --}}
    @include('customer.account.partials.sidebar')

    {{-- Main Content --}}
    <div class="lg:col-span-3 space-y-6">

        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="label-xs mb-1">Order Details</p>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">#{{ $order->order_number }}</h1>
            </div>
            <div class="flex items-center gap-3">
                {{-- Status Badge --}}
                <div class="flex items-center gap-2 px-4 py-2 rounded-full border" style="background:{{ $sc['bg'] }};border-color:{{ $sc['dot'] }}30">
                    <div class="w-2 h-2 rounded-full animate-pulse" style="background:{{ $sc['dot'] }}"></div>
                    <span class="text-[10px] font-black uppercase tracking-widest" style="color:{{ $sc['text'] }}">{{ ucfirst($order->status) }}</span>
                </div>
                {{-- Invoice Download --}}
                <a href="{{ route('account.orders.invoice', $order) }}"
                   class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-2xl text-[10px] font-black uppercase tracking-widest text-gray-600 hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Invoice
                </a>
            </div>
        </div>

        {{-- Info Cards Row --}}
        <div class="grid md:grid-cols-2 gap-5">

            {{-- Shipping Address --}}
            <div class="info-card">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="label-xs" style="color:#2563eb">Shipping Address</span>
                </div>
                <p class="font-black text-gray-900 text-base mb-1">{{ $order->shipping_name }}</p>
                <p class="text-sm text-gray-500 font-medium leading-relaxed">{{ $order->shipping_address }}</p>
                <p class="text-sm text-gray-500 font-medium">{{ $order->shipping_city }}, {{ $order->shipping_state }} — {{ $order->shipping_pincode }}</p>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span class="text-sm font-black text-gray-700">{{ $order->shipping_phone }}</span>
                </div>
            </div>

            {{-- Order Meta --}}
            <div class="info-card">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="label-xs">Order Summary</span>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Order Status</span>
                        <span class="text-xs font-black capitalize px-3 py-1 rounded-full" style="background:{{ $sc['bg'] }};color:{{ $sc['text'] }}">{{ $order->status }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Payment</span>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <span class="text-xs font-black text-gray-700 uppercase">{{ $order->payment_method }} · {{ $order->payment_status }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Order Date</span>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-black text-gray-700">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ordered Items --}}
        <div class="info-card !p-0 overflow-hidden">
            <div class="px-8 py-5 border-b border-gray-50 flex items-center gap-3">
                <div class="w-8 h-8 bg-gray-100 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="label-xs">Ordered Items</h3>
            </div>

            <div class="divide-y divide-gray-50">
                @foreach($order->items as $item)
                <div class="flex items-center gap-6 px-8 py-6">
                    <div class="w-20 h-20 bg-gray-50 rounded-2xl border border-gray-100 p-3 flex-shrink-0">
                        <img src="{{ $item->product->primary_image_url ?? '' }}" alt="{{ $item->product_name }}" class="w-full h-full object-contain">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-black text-gray-900 text-base leading-tight line-clamp-2 mb-2">{{ $item->product_name }}</p>
                        <div class="flex items-center gap-2">
                            <span class="text-[9px] font-black bg-gray-100 text-gray-500 px-2 py-1 rounded-full uppercase tracking-widest">Qty: {{ $item->quantity }}</span>
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">@ ₹{{ number_format($item->price, 0) }} each</span>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xl font-black text-gray-900">₹{{ number_format($item->total, 0) }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Price Breakdown --}}
            <div class="px-8 py-6 bg-gray-50/60 border-t border-gray-100 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="label-xs">Subtotal</span>
                    <span class="font-black text-gray-900">₹{{ number_format($order->subtotal, 0) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="label-xs">Tax</span>
                    <span class="font-black text-gray-900">₹{{ number_format($order->tax, 0) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="label-xs">Shipping</span>
                    <span class="font-black {{ $order->shipping_charge == 0 ? 'text-green-600' : 'text-gray-900' }}">
                        {{ $order->shipping_charge == 0 ? 'FREE' : '₹' . number_format($order->shipping_charge, 0) }}
                    </span>
                </div>
                @if($order->discount > 0)
                <div class="flex justify-between text-sm">
                    <span class="label-xs text-green-600">Discount</span>
                    <span class="font-black text-green-600">−₹{{ number_format($order->discount, 0) }}</span>
                </div>
                @endif

                {{-- Total --}}
                <div class="flex justify-between items-center pt-5 mt-2 border-t border-gray-200">
                    <span class="text-sm font-black text-gray-900 uppercase tracking-widest">Total Paid</span>
                    <span class="text-3xl font-black text-gray-900 tracking-tight">₹{{ number_format($order->total, 0) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
</div>
@endsection
