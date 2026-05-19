@extends('customer.layouts.app')

@section('title', 'Register — ElectroHub')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden bg-gray-50">
    <!-- Decorative Background Elements -->
    <div class="absolute top-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-gradient-to-br from-gray-200 to-gray-100 blur-3xl opacity-70 animate-pulse"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-gradient-to-br from-gray-300 to-gray-200 blur-3xl opacity-70"></div>

    <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl shadow-gray-200/80 overflow-hidden flex flex-col md:flex-row relative z-10 border border-white/60 backdrop-blur-xl">
        
        <!-- Left Side: Branding / Visual -->
        <div class="w-full md:w-5/12 bg-black text-white p-12 flex flex-col justify-between relative overflow-hidden group">
            <!-- Subtle animated gradient background inside the black panel -->
            <div class="absolute inset-0 bg-gradient-to-bl from-gray-900 via-black to-black z-0"></div>
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-1000"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-1000"></div>

            <div class="relative z-10">
                <div class="w-12 h-12 bg-white text-black flex items-center justify-center rounded-xl font-black text-xl mb-8 transform transition-transform hover:-rotate-12 hover:scale-110 duration-300 cursor-default shadow-lg shadow-white/20">CZ</div>
                <h2 class="text-4xl font-black tracking-tight mb-4 leading-tight">Join the Tech Elite.</h2>
                <p class="text-gray-400 font-medium">Create your profile to access our exclusive catalogue of state-of-the-art electronics.</p>
            </div>

            <div class="relative z-10 mt-12 md:mt-0">
                <div class="flex items-center gap-4 text-sm font-bold text-gray-400 uppercase tracking-widest">
                    <span>100% Secure</span>
                    <span class="w-1 h-1 rounded-full bg-gray-600"></span>
                    <span>Verified</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full md:w-7/12 p-8 md:p-12 lg:p-16 bg-white relative">
            <div class="max-w-xl mx-auto">
                <h1 class="text-3xl font-black text-gray-900 mb-2">Create Account</h1>
                <p class="text-gray-500 mb-10 font-medium">Fill in your details to start your journey.</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Floating Label Input: Name -->
                        <div class="relative group">
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                                   class="block w-full px-0 py-3 text-gray-900 bg-transparent border-0 border-b-2 border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-black peer transition-colors duration-300"
                                   placeholder=" ">
                            <label for="name" class="absolute text-sm text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 origin-[0] peer-focus:left-0 peer-focus:text-black peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 font-bold tracking-wide pointer-events-none">
                                Full Name
                            </label>
                            <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-black transition-all duration-500 ease-out group-hover:w-full peer-focus:w-full"></div>
                            @error('name')<p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>@enderror
                        </div>

                        <!-- Floating Label Input: Phone -->
                        <div class="relative group">
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                   class="block w-full px-0 py-3 text-gray-900 bg-transparent border-0 border-b-2 border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-black peer transition-colors duration-300"
                                   placeholder=" ">
                            <label for="phone" class="absolute text-sm text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 origin-[0] peer-focus:left-0 peer-focus:text-black peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 font-bold tracking-wide pointer-events-none">
                                Phone Number
                            </label>
                            <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-black transition-all duration-500 ease-out group-hover:w-full peer-focus:w-full"></div>
                            @error('phone')<p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Floating Label Input: Email -->
                    <div class="relative group">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="block w-full px-0 py-3 text-gray-900 bg-transparent border-0 border-b-2 border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-black peer transition-colors duration-300"
                               placeholder=" ">
                        <label for="email" class="absolute text-sm text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 origin-[0] peer-focus:left-0 peer-focus:text-black peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 font-bold tracking-wide pointer-events-none">
                            Email Address
                        </label>
                        <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-black transition-all duration-500 ease-out group-hover:w-full peer-focus:w-full"></div>
                        @error('email')<p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Floating Label Input: Password -->
                        <div class="relative group">
                            <input type="password" id="password" name="password" required
                                   class="block w-full px-0 py-3 text-gray-900 bg-transparent border-0 border-b-2 border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-black peer transition-colors duration-300"
                                   placeholder=" ">
                            <label for="password" class="absolute text-sm text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 origin-[0] peer-focus:left-0 peer-focus:text-black peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 font-bold tracking-wide pointer-events-none">
                                Password
                            </label>
                            <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-black transition-all duration-500 ease-out group-hover:w-full peer-focus:w-full"></div>
                            @error('password')<p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>@enderror
                        </div>

                        <!-- Floating Label Input: Confirm Password -->
                        <div class="relative group">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                   class="block w-full px-0 py-3 text-gray-900 bg-transparent border-0 border-b-2 border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-black peer transition-colors duration-300"
                                   placeholder=" ">
                            <label for="password_confirmation" class="absolute text-sm text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 origin-[0] peer-focus:left-0 peer-focus:text-black peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 font-bold tracking-wide pointer-events-none">
                                Confirm Password
                            </label>
                            <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-black transition-all duration-500 ease-out group-hover:w-full peer-focus:w-full"></div>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-black text-white bg-black hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 uppercase tracking-widest overflow-hidden rounded-xl transition-all hover:shadow-2xl hover:shadow-black/30 transform hover:-translate-y-1">
                            <span class="absolute inset-0 w-full h-full bg-white/10 transform -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out"></span>
                            <span class="relative">Create Profile</span>
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-sm font-bold text-gray-400">
                        Already an elite member? 
                        <a href="{{ route('login') }}" class="text-black hover:underline relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-black after:origin-bottom-right after:transition-transform after:duration-300 hover:after:scale-x-100 hover:after:origin-bottom-left">Authenticate</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
