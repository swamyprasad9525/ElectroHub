@extends('customer.layouts.app')

@section('title', 'Shopping Cart — ElectroHub')

@section('breadcrumbs')
<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
<span class="font-medium text-gray-800">Cart</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
        <div>
            <span class="text-primary font-black text-xs uppercase tracking-[0.3em] mb-3 block">Review Order</span>
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter">Your Shopping Bag</h1>
        </div>
        <div class="bg-gray-50 px-6 py-3 rounded-2xl border border-gray-100">
            <span class="text-sm font-bold text-gray-400 mr-2 uppercase tracking-widest">Total Items:</span>
            <span class="text-lg font-black text-gray-900">{{ $summary['item_count'] }}</span>
        </div>
    </div>

    @if($summary['item_count'] > 0)
    <div class="grid lg:grid-cols-3 gap-12">

        {{-- ─── Cart Items ──────────────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-6">
            @foreach($summary['items'] as $item)
            <div class="group bg-white rounded-[2rem] border border-gray-100 p-6 flex flex-col sm:flex-row gap-8 hover:border-primary/20 hover:shadow-2xl hover:shadow-indigo-100 transition-all duration-500" id="cart-item-{{ $item->id }}">
                {{-- Image --}}
                <a href="{{ route('products.show', $item->product->slug) }}" class="shrink-0 w-32 h-32 bg-[#fbfbff] rounded-3xl overflow-hidden group-hover:scale-105 transition-transform duration-500">
                    <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain p-4">
                </a>

                {{-- Info --}}
                <div class="flex-1 flex flex-col justify-between py-1">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            @if($item->product->brand)
                            <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-1">{{ $item->product->brand->name }}</p>
                            @endif
                            <a href="{{ route('products.show', $item->product->slug) }}" class="text-lg font-black text-gray-900 hover:text-primary tracking-tight transition-colors line-clamp-2">
                                {{ $item->product->name }}
                            </a>
                        </div>
                        <button onclick="removeFromCart({{ $item->id }})" class="w-10 h-10 bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 rounded-xl flex items-center justify-center transition-all group-hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        {{-- Qty --}}
                        <div class="flex items-center bg-gray-50 border border-gray-100 rounded-xl p-1">
                            <button onclick="updateCart({{ $item->id }}, {{ $item->quantity - 1 }})" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-primary font-black transition-colors">－</button>
                            <span class="w-10 text-center font-black text-gray-900 text-sm">{{ $item->quantity }}</span>
                            <button onclick="updateCart({{ $item->id }}, {{ $item->quantity + 1 }})" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-primary font-black transition-colors">＋</button>
                        </div>

                        {{-- Price --}}
                        <div class="text-right">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Subtotal</p>
                            <p class="text-xl font-black text-gray-900 tracking-tight">₹{{ number_format($item->subtotal, 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Coupon --}}
            <div class="bg-surface rounded-[2.5rem] p-10 border border-gray-100">
                <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                    <div>
                        <h3 class="font-black text-xl text-gray-900 tracking-tight mb-1">Have a promo code?</h3>
                        <p class="text-sm text-gray-500">Apply it below to get an instant discount on your order.</p>
                    </div>
                    
                    @if($coupon)
                    <div class="flex items-center gap-4 bg-green-500 text-white px-6 py-4 rounded-[1.5rem] shadow-xl shadow-green-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="font-black text-sm uppercase tracking-widest">{{ $couponCode }} Applied</p>
                            <p class="text-[10px] font-bold opacity-80">Saving {{ $coupon->discount_label }}</p>
                        </div>
                        <form action="{{ route('cart.coupon.remove') }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 bg-white/20 hover:bg-white/40 rounded-lg flex items-center justify-center transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex-1 max-w-sm flex gap-3">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="ENTER CODE" class="flex-1 bg-white border-transparent rounded-2xl px-6 py-4 text-sm font-black focus:ring-4 focus:ring-indigo-100 transition-all">
                        <button type="submit" class="bg-gray-900 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:scale-105 active:scale-95 transition-all">Apply</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- ─── Order Summary ────────────────────────────────────────────────── --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2.5rem] border border-gray-100 p-10 sticky top-32 shadow-sm">
                <h2 class="font-black text-2xl text-gray-900 tracking-tight mb-8">Summary</h2>

                <div class="space-y-6 mb-10 pb-10 border-b border-gray-50">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Subtotal</span>
                        <span class="text-sm font-black text-gray-900 tracking-tight">₹{{ number_format($summary['subtotal'], 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Shipping</span>
                        <span class="text-sm font-black {{ $summary['shipping_charge'] == 0 ? 'text-green-600' : 'text-gray-900' }}">
                            {{ $summary['shipping_charge'] == 0 ? 'FREE' : '₹' . number_format($summary['shipping_charge'], 0) }}
                        </span>
                    </div>
                    @if($summary['discount'] > 0)
                    <div class="flex justify-between items-center text-green-600">
                        <span class="text-sm font-bold uppercase tracking-widest">Discount</span>
                        <span class="text-sm font-black">-₹{{ number_format($summary['discount'], 0) }}</span>
                    </div>
                    @endif
                </div>

                <div class="mb-12">
                    <div class="flex justify-between items-end mb-2">
                        <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Grand Total</span>
                        <span class="text-3xl font-black text-gray-900 tracking-tighter">₹{{ number_format($summary['total'], 0) }}</span>
                    </div>
                    @if($summary['shipping_charge'] > 0)
                        <div class="w-full h-1.5 bg-gray-50 rounded-full mt-4 overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all duration-1000" style="width: {{ min(($summary['subtotal'] / 999) * 100, 100) }}%"></div>
                        </div>
                        <p class="text-[10px] font-bold text-gray-400 mt-2 uppercase tracking-widest">Add ₹{{ number_format(999 - $summary['subtotal'], 0) }} for free shipping</p>
                    @else
                        <p class="text-[10px] font-black text-green-600 mt-2 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            Elite Free Shipping Applied
                        </p>
                    @endif
                </div>

                @auth
                <a href="{{ route('checkout.index') }}" class="btn-premium w-full !py-5 flex items-center justify-center gap-3 text-sm">
                    Checkout Now
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                @else
                <a href="{{ route('login', ['redirect' => route('checkout.index')]) }}" class="btn-premium w-full !py-5">Login to Checkout</a>
                @endauth

                <div class="mt-8 flex flex-wrap justify-center gap-6">
                    @foreach(['visa', 'mastercard', 'paypal'] as $p)
                    <img src="https://upload.wikimedia.org/wikipedia/commons/{{ $p === 'visa' ? '5/5e/Visa_Inc._logo.svg' : ($p === 'mastercard' ? '2/2a/Mastercard-logo.svg' : 'b/b5/PayPal.svg') }}" class="h-4 grayscale opacity-30 hover:opacity-100 transition-all" alt="{{ $p }}">
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-32 bg-white rounded-[4rem] border border-gray-100 shadow-sm">
        <div class="w-32 h-32 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-10 text-6xl">🛍️</div>
        <h2 class="text-4xl font-black text-gray-900 tracking-tighter mb-4">Your bag is currently empty</h2>
        <p class="text-gray-500 mb-10 max-w-sm mx-auto font-medium">It looks like you haven't added any premium electronics to your bag yet.</p>
        <a href="{{ route('products.index') }}" class="btn-premium inline-flex !px-12 items-center gap-3">
            Start Exploring
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
    @endif
</div>
</div>

@push('scripts')
<script>
async function updateCart(cartId, quantity) {
    const res = await fetch(`/cart/${cartId}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity })
    });

    if (res.ok) {
        window.location.reload();
    }
}

async function removeFromCart(cartId) {
    if (!confirm('Remove this item from cart?')) return;

    const res = await fetch(`/cart/${cartId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json'
        }
    });

    if (res.ok) {
        const el = document.getElementById(`cart-item-${cartId}`);
        if (el) el.remove();
        window.location.reload();
    }
}
</script>
@endpush
@endsection
