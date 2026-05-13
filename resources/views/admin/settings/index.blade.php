@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page-title', 'Site Settings')
@section('page-subtitle', 'Configure store preferences and policies')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="space-y-6">
            
            {{-- General Settings --}}
            <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                <h3 class="font-bold text-gray-900 text-lg mb-6 flex items-center gap-2">
                    <span class="text-blue-600">⚙️</span> General Config
                </h3>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Store Name</label>
                        <input type="text" name="site_name" value="{{ $siteSettings['site_name'] ?? '' }}" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Support Email</label>
                        <input type="email" name="site_email" value="{{ $siteSettings['site_email'] ?? '' }}" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Support Phone</label>
                        <input type="text" name="site_phone" value="{{ $siteSettings['site_phone'] ?? '' }}" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Store Address</label>
                        <input type="text" name="address" value="{{ $siteSettings['address'] ?? '' }}" class="input-field">
                    </div>
                </div>
            </div>

            {{-- Tax & Shipping --}}
            <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                <h3 class="font-bold text-gray-900 text-lg mb-6 flex items-center gap-2">
                    <span class="text-orange-500">🚚</span> Tax & Shipping
                </h3>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tax Rate (%)</label>
                        <input type="number" name="tax_rate" value="{{ $siteSettings['tax_rate'] ?? '0' }}" class="input-field" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Shipping Charge (₹)</label>
                        <input type="number" name="shipping_charge" value="{{ $siteSettings['shipping_charge'] ?? '0' }}" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Free Shipping Above (₹)</label>
                        <input type="number" name="free_shipping_above" value="{{ $siteSettings['free_shipping_above'] ?? '0' }}" class="input-field">
                    </div>
                </div>
            </div>

            {{-- Policy Pages --}}
            <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                <h3 class="font-bold text-gray-900 text-lg mb-6 flex items-center gap-2">
                    <span class="text-purple-500">📜</span> Store Policies
                </h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Return Policy</label>
                        <textarea name="return_policy" rows="4" class="input-field h-auto transition-all">{{ $siteSettings['return_policy'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Privacy Policy</label>
                        <textarea name="privacy_policy" rows="4" class="input-field h-auto transition-all">{{ $siteSettings['privacy_policy'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary px-12 py-4 text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-200">
                    Save All Settings
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
