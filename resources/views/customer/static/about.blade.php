@extends('customer.layouts.app')

@section('title', 'About Us — ElectroHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-20">
        <h1 class="text-5xl font-black text-gray-900 mb-6">Redefining Tech Shopping.</h1>
        <p class="text-xl text-gray-500 max-w-2xl mx-auto leading-relaxed">
            ElectroHub is the premier destination for high-end electronics, curated with precision and delivered with a premium touch.
        </p>
    </div>

    <div class="grid lg:grid-cols-2 gap-16 items-center mb-32">
        <div class="relative">
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse"></div>
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse delay-700"></div>
            <div class="relative bg-white p-8 rounded-3xl border border-gray-100 shadow-2xl">
                <img src="/storage/banners/about-1.webp" alt="Innovation" class="w-full h-auto rounded-2xl grayscale hover:grayscale-0 transition-all duration-700">
            </div>
        </div>
        <div class="space-y-8">
            <h2 class="text-3xl font-black text-gray-900 leading-tight">Driven by Quality,<br>Inspired by Innovation.</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                Founded in 2024, ElectroHub started with a simple mission: to bridge the gap between complex technology and everyday consumers. We believe that buying electronics should be as exciting as unboxing them.
            </p>
            <div class="grid sm:grid-cols-2 gap-8">
                <div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Authenticated Gear</h3>
                    <p class="text-sm text-gray-500">Every product is sourced directly from original manufacturers, ensuring 100% authenticity.</p>
                </div>
                <div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Fast Delivery</h3>
                    <p class="text-sm text-gray-500">Our logistics network spans across the globe, bringing your tech to you in record time.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-900 rounded-[3rem] p-12 sm:p-20 text-center relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 rounded-full filter blur-3xl"></div>
        <h2 class="text-white text-3xl sm:text-5xl font-black mb-8 relative z-10">Join 50k+ Tech Hub Enthusiasts.</h2>
        <div class="flex flex-wrap justify-center gap-8 mb-12 relative z-10">
            @foreach(['Fastest Shipping', '24/7 Support', 'Original Warranty', 'Easy Returns'] as $feat)
            <div class="flex items-center gap-2 text-blue-400 font-bold uppercase tracking-widest text-xs">
                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                {{ $feat }}
            </div>
            @endforeach
        </div>
        <a href="{{ route('products.index') }}" class="inline-block bg-white text-gray-900 py-5 px-12 rounded-2xl font-black uppercase tracking-widest hover:scale-105 transition-transform">
            Start Exploring
        </a>
    </div>
</div>
@endsection
