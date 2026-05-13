@extends('admin.layouts.app')

@section('title', 'Edit Coupon')
@section('page-title', 'Edit Coupon')
@section('page-subtitle', 'Modify existing discount code')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-[3rem] border border-gray-100 p-10 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Coupon Code</label>
                    <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all uppercase">
                    @error('code') <p class="text-xs text-red-500 font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Coupon Type</label>
                    <select name="type" required class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                        <option value="flat" {{ $coupon->type === 'flat' ? 'selected' : '' }}>Flat Amount (₹)</option>
                        <option value="percent" {{ $coupon->type === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Discount Value</label>
                    <input type="number" name="discount" value="{{ old('discount', $coupon->discount) }}" required
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Min Order Amount (₹)</label>
                    <input type="number" name="min_order" value="{{ old('min_order', $coupon->min_order) }}"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Max Uses</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : '') }}"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 bg-gray-50 p-6 rounded-3xl">
                <input type="checkbox" name="is_active" id="is_active" {{ $coupon->is_active ? 'checked' : '' }} value="1" class="w-5 h-5 rounded-lg text-blue-600 focus:ring-blue-500 border-none bg-white">
                <label for="is_active" class="text-sm font-black text-gray-700 uppercase tracking-tight">Active status</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.coupons.index') }}" class="text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition-colors">Cancel</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase tracking-widest py-5 px-12 rounded-2xl shadow-xl shadow-blue-100 transition-all hover:scale-105">
                Update Coupon
            </button>
        </div>
    </form>
</div>
@endsection
