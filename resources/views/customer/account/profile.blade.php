@extends('customer.layouts.app')
@section('title', 'My Profile — ElectroHub')

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .form-input { width:100%;border:1.5px solid #e5e7eb;border-radius:12px;padding:13px 16px;font-size:14px;font-weight:600;color:#111;background:#fff;outline:none;transition:border-color .25s,box-shadow .25s; }
    .form-input:focus { border-color:#2563eb;box-shadow:0 0 0 4px rgba(37,99,235,.08); }
    .form-label { display:block;font-size:9px;font-weight:900;letter-spacing:.15em;text-transform:uppercase;color:#9ca3af;margin-bottom:7px; }
    .save-btn { background:#111;color:#fff;border-radius:14px;font-size:10px;font-weight:900;letter-spacing:.2em;text-transform:uppercase;padding:14px 32px;display:inline-flex;align-items:center;gap:8px;transition:all .3s;border:none;cursor:pointer; }
    .save-btn:hover { background:#2563eb;transform:translateY(-1px);box-shadow:0 10px 30px rgba(37,99,235,.2); }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">
<div class="grid lg:grid-cols-4 gap-8 items-start">

    @include('customer.account.partials.sidebar')

    <div class="lg:col-span-3 space-y-6">

        <div>
            <p class="text-[9px] font-black text-gray-300 uppercase tracking-[.25em] mb-1">Account</p>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">My Profile</h1>
        </div>

        @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl text-sm font-bold">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- Profile Info --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h2 class="font-black text-gray-900 tracking-tight">Personal Information</h2>
                    <p class="text-[10px] font-bold text-gray-400 mt-0.5">Update your name, phone, and avatar</p>
                </div>
            </div>

            <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Avatar --}}
                <div class="flex flex-col sm:flex-row items-center gap-8 pb-8 border-b border-gray-50">
                    <div class="relative group cursor-pointer">
                        <img src="{{ auth()->user()->avatar_url }}" class="w-28 h-28 rounded-3xl object-cover border-2 border-gray-100 shadow-md">
                        <label class="absolute inset-0 flex flex-col items-center justify-center bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl cursor-pointer gap-1">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-white text-[9px] font-black uppercase tracking-widest">Change</span>
                            <input type="file" name="avatar" class="hidden" accept="image/*">
                        </label>
                    </div>
                    <div>
                        <h3 class="font-black text-xl text-gray-900 tracking-tight">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-400 font-bold text-sm mt-1">{{ auth()->user()->email }}</p>
                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest mt-3">Hover over photo to change avatar</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="form-input">
                        @error('name')<p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-input">
                        @error('phone')<p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>

                <button type="submit" class="save-btn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Update Profile
                </button>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div>
                    <h2 class="font-black text-gray-900 tracking-tight">Change Password</h2>
                    <p class="text-[10px] font-bold text-gray-400 mt-0.5">Keep your account secure with a strong password</p>
                </div>
            </div>

            <form action="{{ route('account.password.update') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="form-label">Current Password *</label>
                    <input type="password" name="current_password" required class="form-input" placeholder="••••••••">
                    @error('current_password')<p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">New Password *</label>
                        <input type="password" name="password" required class="form-input" placeholder="Min. 8 characters">
                        @error('password')<p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" required class="form-input" placeholder="Repeat new password">
                    </div>
                </div>

                <button type="submit" class="save-btn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Update Password
                </button>
            </form>
        </div>

    </div>
</div>
</div>
</div>
@endsection
