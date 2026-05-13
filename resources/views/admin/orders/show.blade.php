@extends('admin.layouts.app')

@section('title', 'Order Details #' . $order->order_number)
@section('page-title', 'Order Details')
@section('page-subtitle', '#' . $order->order_number)

@section('content')
<div class="grid lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        {{-- Order Info --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <h3 class="font-bold text-gray-900 text-lg">Items Ordered</h3>
                <span class="px-4 py-2 text-xs font-black uppercase tracking-widest rounded-xl {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                    Payment: {{ $order->payment_status }}
                </span>
            </div>

            <div class="space-y-6">
                @foreach($order->items as $item)
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl border border-gray-100 flex-shrink-0">
                        <img src="{{ $item->product ? $item->product->primary_image_url : '' }}" alt="{{ $item->product_name }}" 
                             class="w-full h-full object-contain p-2">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-900 line-clamp-1">{{ $item->product_name }}</p>
                        <p class="text-xs text-gray-400">₹{{ number_format($item->price, 0) }} × {{ $item->quantity }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-gray-900">₹{{ number_format($item->total, 0) }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-10 pt-8 border-t border-gray-50 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-bold text-gray-900">₹{{ number_format($order->subtotal, 0) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Tax</span>
                    <span class="font-bold text-gray-900">₹{{ number_format($order->tax, 0) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Shipping</span>
                    <span class="font-bold {{ $order->shipping_charge == 0 ? 'text-green-500' : 'text-gray-900' }}">
                        {{ $order->shipping_charge == 0 ? 'FREE' : '₹' . number_format($order->shipping_charge, 0) }}
                    </span>
                </div>
                @if($order->discount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-green-500">Discount ({{ $order->coupon_code }})</span>
                    <span class="font-bold text-green-500">-₹{{ number_format($order->discount, 0) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-xl pt-4 border-t border-gray-50">
                    <span class="font-black text-gray-900">Total</span>
                    <span class="font-black text-blue-600">₹{{ number_format($order->total, 0) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Status Update --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
            <h3 class="font-bold text-gray-900 mb-6">Order Status</h3>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf @method('PATCH')
                <div class="space-y-4">
                    <select name="status" class="input-field">
                        @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary w-full py-3 text-[10px] font-black uppercase tracking-widest">
                        Update Status
                    </button>
                </div>
            </form>
        </div>

        {{-- Shipping/Customer Info --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm space-y-6">
            <div>
                <h3 class="font-bold text-gray-900 mb-4">Customer Details</h3>
                <div class="text-sm space-y-1">
                    <p class="font-bold text-gray-700">{{ $order->user->name ?? 'Guest' }}</p>
                    <p class="text-gray-500">{{ $order->user->email ?? 'N/A' }}</p>
                    <p class="text-gray-500">{{ $order->user->phone ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="pt-6 border-t border-gray-50">
                <h3 class="font-bold text-gray-900 mb-4">Shipping Address</h3>
                <div class="text-sm space-y-1">
                    <p class="font-bold text-gray-700">{{ $order->shipping_name }}</p>
                    <p class="text-gray-500">{{ $order->shipping_address }}</p>
                    <p class="text-gray-500">{{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}</p>
                    <p class="text-gray-500">📞 {{ $order->shipping_phone }}</p>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn-primary w-full flex items-center justify-center gap-2 py-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download Invoice
        </a>
    </div>
</div>
@endsection
