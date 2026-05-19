@extends('customer.layouts.app')
@section('title', 'Checkout — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }

    .form-input {
        width: 100%;
        border: 1.5px solid #e5e7eb;
        border-radius: 14px;
        padding: 14px 18px;
        font-size: 14px;
        font-weight: 600;
        color: #111;
        background: #fff;
        outline: none;
        transition: border-color .25s, box-shadow .25s;
    }
    .form-input:focus { border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37,99,235,.08); }
    .form-label { display:block; font-size:10px; font-weight:900; letter-spacing:.12em; text-transform:uppercase; color:#9ca3af; margin-bottom:8px; }

    .step-badge { width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:900;flex-shrink:0; }

    .payment-option { display:flex;align-items:center;gap:16px;padding:18px 20px;border:2px solid #e5e7eb;border-radius:16px;cursor:pointer;transition:all .25s; }
    .payment-option:hover { border-color:#93c5fd; background:#f0f7ff; }
    .payment-option.selected { border-color:#2563eb; background:#eff6ff; }

    .address-option { display:flex;align-items:flex-start;gap:16px;padding:18px 20px;border:2px solid #e5e7eb;border-radius:16px;cursor:pointer;transition:all .25s; }
    .address-option:hover { border-color:#93c5fd; }
    .address-option.selected { border-color:#2563eb; background:#eff6ff; }

    .section-card { background:#fff;border-radius:24px;border:1px solid #f0f0ee;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,.04); }

    .place-order-btn {
        width:100%;background:#111;color:#fff;border-radius:16px;
        font-size:12px;font-weight:900;letter-spacing:.2em;text-transform:uppercase;
        padding:20px;display:flex;align-items:center;justify-content:center;gap:10px;
        transition:all .4s;border:none;cursor:pointer;
    }
    .place-order-btn:hover { background:#2563eb; transform:translateY(-2px); box-shadow:0 20px 40px rgba(37,99,235,.25); }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-6xl mx-auto px-6 lg:px-10">

    {{-- Page Header --}}
    <div class="mb-12">
        <p class="text-[10px] font-black text-gray-300 uppercase tracking-[.25em] mb-2">Secure Checkout</p>
        <h1 class="text-4xl font-black text-gray-900 tracking-tight">Complete Your Order</h1>
    </div>

    @if($errors->has('address_id'))
    <div class="bg-red-50 border border-red-200 text-red-600 px-6 py-4 rounded-2xl mb-8 text-sm font-bold flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        Please select or fill in a delivery address.
    </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid lg:grid-cols-5 gap-8 items-start">

            {{-- ── LEFT COLUMN (3/5) ─────────────────────────────────────── --}}
            <div class="lg:col-span-3 space-y-6">

                {{-- Step 1: Delivery Address --}}
                <div class="section-card">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="step-badge bg-gray-900 text-white">1</div>
                        <div>
                            <h2 class="text-lg font-black text-gray-900 tracking-tight">Delivery Address</h2>
                            <p class="text-xs text-gray-400 font-bold mt-0.5">Where should we send your order?</p>
                        </div>
                    </div>

                    @if($addresses->isNotEmpty())
                    <div class="space-y-3 mb-6">
                        @foreach($addresses as $address)
                        <label class="address-option {{ $address->is_default ? 'selected' : '' }} block">
                            <input type="radio" name="address_id" value="{{ $address->id }}"
                                   {{ $address->is_default ? 'checked' : '' }}
                                   class="mt-1 accent-blue-600 w-4 h-4 shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="font-black text-gray-900 text-sm">{{ $address->name }}</p>
                                    @if($address->is_default)
                                    <span class="text-[9px] font-black bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full uppercase tracking-wide">Default</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 font-medium leading-relaxed">{{ $address->full_address }}</p>
                                <p class="text-xs text-gray-400 font-bold mt-1">📞 {{ $address->phone }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @endif

                    <div x-data="{ addNew: {{ $addresses->isEmpty() ? 'true' : 'false' }} }">
                        @if($addresses->isNotEmpty())
                        <button type="button" @click="addNew = !addNew"
                                class="flex items-center gap-2 text-[10px] font-black text-blue-600 uppercase tracking-widest hover:text-blue-800 transition-colors mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span x-text="addNew ? 'Hide Form' : 'Add New Address'"></span>
                        </button>
                        @endif

                        <div x-show="addNew" x-transition class="grid sm:grid-cols-2 gap-5">
                            @foreach([
                                ['name'=>'name','label'=>'Full Name','req'=>true,'full'=>false],
                                ['name'=>'phone','label'=>'Phone Number','req'=>true,'full'=>false],
                                ['name'=>'address_line1','label'=>'Address Line 1','req'=>true,'full'=>true],
                                ['name'=>'address_line2','label'=>'Address Line 2 (Optional)','req'=>false,'full'=>true],
                                ['name'=>'city','label'=>'City','req'=>true,'full'=>false],
                                ['name'=>'state','label'=>'State','req'=>true,'full'=>false],
                                ['name'=>'pincode','label'=>'PIN Code','req'=>true,'full'=>false],
                            ] as $f)
                            <div class="{{ $f['full'] ? 'sm:col-span-2' : '' }}">
                                <label class="form-label">{{ $f['label'] }}@if($f['req'])<span class="text-red-400 ml-0.5">*</span>@endif</label>
                                <input type="text" name="{{ $f['name'] }}" value="{{ old($f['name']) }}"
                                       class="form-input @error($f['name']) border-red-400 @enderror">
                                @error($f['name'])<p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>@enderror
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Step 2: Payment --}}
                <div class="section-card">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="step-badge bg-gray-900 text-white">2</div>
                        <div>
                            <h2 class="text-lg font-black text-gray-900 tracking-tight">Payment Method</h2>
                            <p class="text-xs text-gray-400 font-bold mt-0.5">Choose how you'd like to pay</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="payment-option selected block">
                            <input type="radio" name="payment_method" value="cod" checked class="accent-blue-600 w-4 h-4 shrink-0">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-2xl shrink-0">💵</div>
                                <div>
                                    <p class="font-black text-gray-900 text-sm">Cash on Delivery</p>
                                    <p class="text-xs text-gray-400 font-bold mt-0.5">Pay when your order arrives at your door</p>
                                </div>
                                <div class="ml-auto">
                                    <span class="text-[9px] font-black bg-green-100 text-green-600 px-2 py-1 rounded-full uppercase tracking-wide">Free</span>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option block">
                            <input type="radio" name="payment_method" value="stripe" class="accent-blue-600 w-4 h-4 shrink-0">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl shrink-0">💳</div>
                                <div>
                                    <p class="font-black text-gray-900 text-sm">Credit / Debit Card</p>
                                    <p class="text-xs text-gray-400 font-bold mt-0.5">Secure online payment via Stripe</p>
                                </div>
                                <div class="ml-auto">
                                    <span class="text-[9px] font-black bg-blue-100 text-blue-600 px-2 py-1 rounded-full uppercase tracking-wide">Instant</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Step 3: Notes --}}
                <div class="section-card">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="step-badge bg-gray-100 text-gray-400">3</div>
                        <div>
                            <h2 class="text-lg font-black text-gray-900 tracking-tight">Order Notes</h2>
                            <p class="text-xs text-gray-400 font-bold mt-0.5">Optional — special delivery instructions</p>
                        </div>
                    </div>
                    <textarea name="notes" rows="3" placeholder="E.g. Leave at door, ring twice, gate code 1234..."
                              class="form-input resize-none"></textarea>
                </div>
            </div>

            {{-- ── RIGHT COLUMN (2/5) ────────────────────────────────────── --}}
            <div class="lg:col-span-2">
                <div class="section-card sticky top-28">
                    <h2 class="text-lg font-black text-gray-900 tracking-tight mb-6">Order Summary</h2>

                    {{-- Items --}}
                    <div class="space-y-4 mb-6">
                        @foreach($summary['items'] as $item)
                        <div class="flex gap-4">
                            <div class="w-16 h-16 bg-gray-50 rounded-2xl overflow-hidden flex-shrink-0 border border-gray-100">
                                <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}"
                                     class="w-full h-full object-contain p-2">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-black text-gray-900 text-sm leading-tight line-clamp-2">{{ $item->product->name }}</p>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1">Qty: {{ $item->quantity }}</p>
                            </div>
                            <span class="font-black text-gray-900 text-sm whitespace-nowrap">₹{{ number_format($item->subtotal, 0) }}</span>
                        </div>
                        @endforeach
                    </div>

                    {{-- Divider --}}
                    <div class="h-px bg-gray-100 mb-5"></div>

                    {{-- Price Breakdown --}}
                    <div class="space-y-3 mb-5">
                        <div class="flex justify-between text-sm">
                            <span class="font-bold text-gray-500">Subtotal</span>
                            <span class="font-black text-gray-900">₹{{ number_format($summary['subtotal'], 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="font-bold text-gray-500">Tax ({{ $summary['tax_rate'] }}%)</span>
                            <span class="font-black text-gray-900">₹{{ number_format($summary['tax'], 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="font-bold text-gray-500">Shipping</span>
                            <span class="font-black {{ $summary['shipping_charge'] == 0 ? 'text-green-600' : 'text-gray-900' }}">
                                {{ $summary['shipping_charge'] == 0 ? 'FREE' : '₹' . number_format($summary['shipping_charge'], 0) }}
                            </span>
                        </div>
                        @if($summary['discount'] > 0)
                        <div class="flex justify-between text-sm">
                            <span class="font-bold text-green-600">Discount</span>
                            <span class="font-black text-green-600">−₹{{ number_format($summary['discount'], 0) }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Total --}}
                    <div class="bg-gray-50 rounded-2xl px-5 py-4 flex justify-between items-center mb-6 border border-gray-100">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Amount</span>
                        <span class="text-2xl font-black text-gray-900 tracking-tight">₹{{ number_format($summary['total'], 0) }}</span>
                    </div>

                    @if($coupon)
                    <div class="flex items-center gap-3 bg-green-50 border border-green-200 rounded-2xl px-4 py-3 mb-5">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-sm font-black text-green-700">Coupon <span class="underline">{{ $couponCode }}</span> applied!</p>
                    </div>
                    @endif

                    <button type="submit" class="place-order-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Place Order
                    </button>

                    <div class="flex items-center justify-center gap-2 mt-5">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Secured & Encrypted</p>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
</div>

<script>
// Highlight payment option on select
document.querySelectorAll('input[name="payment_method"]').forEach(r => {
    r.addEventListener('change', () => {
        document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
        r.closest('.payment-option').classList.add('selected');
    });
});
// Highlight address option on select
document.querySelectorAll('input[name="address_id"]').forEach(r => {
    r.addEventListener('change', () => {
        document.querySelectorAll('.address-option').forEach(el => el.classList.remove('selected'));
        r.closest('.address-option').classList.add('selected');
    });
});
</script>
@endsection
