@extends('customer.layouts.app')
@section('title', 'Addresses — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .form-input { width:100%;border:1.5px solid #e5e7eb;border-radius:12px;padding:13px 16px;font-size:13px;font-weight:600;color:#111;background:#fff;outline:none;transition:border-color .25s,box-shadow .25s; }
    .form-input:focus { border-color:#2563eb;box-shadow:0 0 0 4px rgba(37,99,235,.08); }
    .form-label { display:block;font-size:9px;font-weight:900;letter-spacing:.15em;text-transform:uppercase;color:#9ca3af;margin-bottom:7px; }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">
<div class="grid lg:grid-cols-4 gap-8 items-start">

    @include('customer.account.partials.sidebar')

    <div class="lg:col-span-3 space-y-6" x-data="{ showForm: {{ session('errors') ? 'true' : 'false' }} }">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-[9px] font-black text-gray-300 uppercase tracking-[.25em] mb-1">Account</p>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Addresses</h1>
            </div>
            <button @click="showForm = !showForm"
                    class="flex items-center gap-2 bg-gray-900 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span x-text="showForm ? 'Cancel' : 'Add Address'"></span>
            </button>
        </div>

        {{-- Add Address Form --}}
        <div x-show="showForm" x-transition class="bg-white rounded-3xl border border-blue-100 p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h2 class="font-black text-gray-900 tracking-tight">New Delivery Address</h2>
            </div>
            <form action="{{ route('account.addresses.store') }}" method="POST">
                @csrf
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="John Doe">
                        @error('name')<p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Phone Number *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required class="form-input" placeholder="+91 XXXX XXXXXX">
                        @error('phone')<p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Address Line 1 *</label>
                        <input type="text" name="address_line1" value="{{ old('address_line1') }}" required class="form-input" placeholder="House/Flat No., Apartment, Building">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" name="address_line2" value="{{ old('address_line2') }}" class="form-input" placeholder="Street, Area, Landmark">
                    </div>
                    <div>
                        <label class="form-label">City *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">State *</label>
                        <input type="text" name="state" value="{{ old('state') }}" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">PIN Code *</label>
                        <input type="text" name="pincode" value="{{ old('pincode') }}" required class="form-input" placeholder="6 digits">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                                class="w-full h-[50px] bg-gray-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Save Address
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Address Grid --}}
        <div class="grid sm:grid-cols-2 gap-5">
            @forelse($addresses as $address)
            <div class="bg-white rounded-3xl border p-7 shadow-sm flex flex-col transition-all hover:shadow-md {{ $address->is_default ? 'border-blue-200 ring-2 ring-blue-50' : 'border-gray-100' }}">
                @if($address->is_default)
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                    <span class="text-[9px] font-black text-blue-600 uppercase tracking-[.2em]">Primary Address</span>
                </div>
                @endif

                <div class="flex items-start gap-3 mb-4">
                    <div class="w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center shrink-0 mt-0.5 border border-gray-100">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-black text-gray-900 text-base">{{ $address->name }}</h3>
                        <p class="text-sm text-gray-500 font-medium leading-relaxed mt-1">
                            {{ $address->address_line1 }}
                            @if($address->address_line2), {{ $address->address_line2 }}@endif<br>
                            {{ $address->city }}, {{ $address->state }} — {{ $address->pincode }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 mb-5">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span class="text-sm font-black text-gray-700">{{ $address->phone }}</span>
                </div>

                <div class="flex items-center gap-3 mt-auto pt-5 border-t border-gray-50">
                    @if(!$address->is_default)
                    <form action="{{ route('account.addresses.default', $address) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="text-[9px] font-black text-blue-600 uppercase tracking-widest hover:underline flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Set Default
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('account.addresses.delete', $address) }}" method="POST" class="ml-auto">
                        @csrf @method('DELETE')
                        <button class="text-[9px] font-black text-red-400 uppercase tracking-widest hover:text-red-600 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Remove
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="sm:col-span-2 bg-white rounded-3xl border border-dashed border-gray-200 py-20 text-center">
                <div class="w-16 h-16 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-5 border border-gray-100">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                </div>
                <h3 class="font-black text-gray-900 text-xl mb-2">No addresses saved</h3>
                <p class="text-gray-400 font-bold text-sm">Add your first delivery address above.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
</div>
</div>
@endsection
