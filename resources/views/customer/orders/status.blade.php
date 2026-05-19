@extends('customer.layouts.app')

@section('title', 'Order Tracking: ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto px-4 py-16 lg:px-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
        <div>
            <div class="flex items-center gap-3 mb-4">
                <span class="bg-primary/10 text-primary px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">Order Details</span>
                <span class="w-1.5 h-1.5 bg-gray-200 rounded-full"></span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">ID: #{{ $order->order_number }}</span>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter leading-none mb-4">Tracking Your Shipment</h1>
            <p class="text-gray-500 font-medium">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
        </div>
        <div class="flex flex-col items-end gap-2">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Current Status</span>
            <span class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-50 border border-gray-50
                @if($order->status === 'delivered') bg-emerald-500 text-white
                @elseif($order->status === 'cancelled') bg-rose-500 text-white
                @elseif($order->status === 'processing') bg-amber-500 text-white
                @else bg-primary text-white @endif">
                {{ $order->status }}
            </span>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2 space-y-12">
            {{-- Tracking Stepper --}}
            <div class="bg-white rounded-[3rem] p-12 border border-gray-100 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-50/30 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-12 relative">Journey Timeline</h3>
                
                @php
                    $steps = [
                        ['label' => 'Order Confirmed', 'desc' => 'We have received your order.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'status' => 'completed'],
                        ['label' => 'Processing',      'desc' => 'Your items are being prepared.', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'status' => $order->status !== 'pending' ? 'completed' : 'current'],
                        ['label' => 'Out for Delivery', 'desc' => 'Package is on its way to you.', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'status' => in_array($order->status, ['shipped', 'delivered']) ? 'completed' : ($order->status === 'processing' ? 'current' : 'pending')],
                        ['label' => 'Delivered',       'desc' => 'Enjoy your new electronics!', 'icon' => 'M5 13l4 4L19 7', 'status' => $order->status === 'delivered' ? 'completed' : 'pending'],
                    ];
                @endphp

                <div class="relative space-y-12">
                    @foreach($steps as $index => $step)
                    <div class="flex items-start gap-8 relative group">
                        {{-- Vertical Line --}}
                        @if(!$loop->last)
                        <div class="absolute left-7 top-14 bottom-[-48px] w-0.5 {{ $step['status'] === 'completed' ? 'bg-primary' : 'bg-gray-100' }} transition-colors duration-1000"></div>
                        @endif

                        {{-- Icon Orb --}}
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 z-10 transition-all duration-700 border-2
                            @if($step['status'] === 'completed') bg-primary border-primary text-white shadow-2xl shadow-indigo-200
                            @elseif($step['status'] === 'current') bg-white border-primary text-primary shadow-xl scale-110
                            @else bg-gray-50 border-gray-50 text-gray-300 @endif">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $step['icon'] }}"/></svg>
                        </div>
                        
                        <div class="pt-2">
                            <h4 class="text-sm font-black uppercase tracking-tight {{ $step['status'] === 'pending' ? 'text-gray-300' : 'text-gray-900' }}">{{ $step['label'] }}</h4>
                            <p class="text-xs font-medium {{ $step['status'] === 'pending' ? 'text-gray-200' : 'text-gray-500' }} mt-1">{{ $step['desc'] }}</p>
                            
                            @if($step['status'] === 'current')
                            <div class="mt-4 flex items-center gap-2">
                                <span class="flex h-2 w-2 relative">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                                </span>
                                <span class="text-[10px] font-black text-primary uppercase tracking-widest">In Progress</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Items --}}
            <div class="bg-white rounded-[3rem] p-12 border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-10">Package Contents</h3>
                <div class="space-y-8">
                    @foreach($order->items as $item)
                    <div class="flex flex-col sm:flex-row sm:items-center gap-8 group">
                        <div class="w-24 h-24 bg-[#fbfbff] rounded-[2rem] flex-shrink-0 p-4 border border-gray-50 group-hover:scale-105 transition-transform">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain">
                        </div>
                        <div class="flex-1">
                            <p class="text-[9px] font-black text-primary uppercase tracking-widest mb-1">{{ $item->product->brand->name ?? 'ElectroHub' }}</p>
                            <h4 class="text-lg font-black text-gray-900 tracking-tight leading-snug">{{ $item->product->name }}</h4>
                            <div class="flex items-center gap-4 mt-2">
                                <span class="text-xs font-bold text-gray-400">Qty: {{ $item->quantity }}</span>
                                <span class="w-1 h-1 bg-gray-100 rounded-full"></span>
                                <span class="text-xs font-bold text-gray-400">₹{{ number_format($item->price, 0) }} / item</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-black text-gray-900 tracking-tighter">₹{{ number_format($item->price * $item->quantity, 0) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-12">
            {{-- Summary --}}
            <div class="bg-gray-900 rounded-[3rem] p-10 text-white shadow-2xl shadow-indigo-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary opacity-20 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                <h3 class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em] mb-8">Financial Summary</h3>
                <div class="space-y-5 text-sm">
                    <div class="flex justify-between text-gray-400 font-bold uppercase tracking-widest text-[10px]">
                        <span>Subtotal</span>
                        <span class="text-white tracking-normal text-sm">₹{{ number_format($order->subtotal, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400 font-bold uppercase tracking-widest text-[10px]">
                        <span>Shipping</span>
                        <span class="text-white tracking-normal text-sm">{{ $order->shipping_cost > 0 ? '₹' . number_format($order->shipping_cost, 0) : 'FREE' }}</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-emerald-400 font-bold uppercase tracking-widest text-[10px]">
                        <span>Discount</span>
                        <span class="tracking-normal text-sm">-₹{{ number_format($order->discount, 0) }}</span>
                    </div>
                    @endif
                    <div class="pt-6 border-t border-white/10 mt-6">
                        <div class="flex justify-between items-end">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Paid</span>
                            <span class="text-4xl font-black text-white tracking-tighter">₹{{ number_format($order->total, 0) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Address --}}
            <div class="bg-white rounded-[3rem] p-10 border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6">Delivery Address</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-lg">📍</div>
                        <div>
                            <p class="text-sm font-black text-gray-900 tracking-tight">{{ $order->address['name'] ?? 'Customer' }}</p>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $order->address['phone'] ?? '' }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 leading-relaxed font-medium pl-14">
                        {{ $order->address['street'] ?? '' }}<br>
                        {{ $order->address['city'] ?? '' }}, {{ $order->address['state'] ?? '' }} - {{ $order->address['pincode'] ?? '' }}
                    </p>
                </div>
            </div>

            <a href="{{ route('track.order') }}" class="btn-outline w-full !py-6 flex items-center justify-center gap-3 text-xs uppercase tracking-widest font-black group rounded-3xl">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Track Another
            </a>
        </div>
    </div>
</div>
@endsection
