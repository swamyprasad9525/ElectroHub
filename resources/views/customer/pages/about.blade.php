@extends('customer.layouts.app')

@section('title', 'Our Story — ElectroHub')

@section('content')
<div class="overflow-hidden">
    {{-- Cinematic Hero --}}
    <section class="relative min-h-[70vh] flex items-center pt-20">
        <div class="absolute inset-0 z-0">
            <img src="/storage/about_hero_bg_1776876977357.png" class="w-full h-full object-cover grayscale opacity-20" alt="Tech Background">
            <div class="absolute inset-0 bg-gradient-to-b from-white via-white/80 to-white"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
            <div class="max-w-3xl">
                <span class="bg-primary/10 text-primary px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-8 inline-block">Since 2024</span>
                <h1 class="text-6xl md:text-8xl font-black text-gray-900 tracking-[ -0.05em] leading-[0.9] mb-10">
                    Redefining the <span class="text-primary">Digital</span> Experience.
                </h1>
                <p class="text-xl text-gray-500 font-medium leading-relaxed mb-12">
                    ElectroHub was born from a simple observation: technology is moving faster than ever, but the way we buy it hasn't changed in a decade. We're here to fix that.
                </p>
                <div class="flex flex-wrap gap-6">
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xl shadow-indigo-50/50">
                        <p class="text-4xl font-black text-gray-900 tracking-tighter">50K+</p>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1">Active Users</p>
                    </div>
                    <div class="bg-gray-900 p-6 rounded-3xl shadow-2xl shadow-indigo-100">
                        <p class="text-4xl font-black text-white tracking-tighter">120+</p>
                        <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mt-1">Global Brands</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission Section --}}
    <section class="py-32 bg-surface">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-primary/5 rounded-full blur-3xl"></div>
                    <h2 class="text-xs font-black text-primary uppercase tracking-[0.4em] mb-6">Our Philosophy</h2>
                    <h3 class="text-4xl font-black text-gray-900 tracking-tighter mb-8 leading-tight">Authenticity isn't an option. It's our foundation.</h3>
                    <p class="text-gray-500 text-lg leading-relaxed mb-10">
                        Every product in our catalog undergoes a rigorous verification process. We partner directly with manufacturers to ensure that what you receive is 100% genuine, backed by global warranties.
                    </p>
                    <div class="space-y-6">
                        @foreach(['Direct Brand Partnerships', '256-bit Secure Transactions', 'Eco-Friendly Logistics'] as $value)
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-black text-gray-900 text-sm uppercase tracking-tight">{{ $value }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div class="aspect-[4/5] bg-gray-200 rounded-[3rem] overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&q=80" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" alt="Culture">
                    </div>
                    <div class="aspect-[4/5] bg-gray-200 rounded-[3rem] mt-12 overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" alt="Culture">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision Grid --}}
    <section class="py-32">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-20">
                <h2 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] mb-4 text-center">Core Values</h2>
                <h3 class="text-4xl font-black text-gray-900 tracking-tighter">Built for the next generation.</h3>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="card-modern group hover:bg-primary transition-all duration-500 p-12">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-white/20">🚀</div>
                    <h4 class="text-xl font-black text-gray-900 group-hover:text-white mb-4">Innovation First</h4>
                    <p class="text-gray-500 group-hover:text-white/70 text-sm leading-relaxed">We constantly evolve our platform to provide the smoothest shopping experience in the world.</p>
                </div>
                <div class="card-modern group hover:bg-gray-900 transition-all duration-500 p-12">
                    <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-white/10">🛡️</div>
                    <h4 class="text-xl font-black text-gray-900 group-hover:text-white mb-4">Unmatched Trust</h4>
                    <p class="text-gray-500 group-hover:text-white/70 text-sm leading-relaxed">Security is woven into our DNA. Your data and transactions are protected by military-grade encryption.</p>
                </div>
                <div class="card-modern group hover:bg-primary transition-all duration-500 p-12">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-white/20">💎</div>
                    <h4 class="text-xl font-black text-gray-900 group-hover:text-white mb-4">Premium Curation</h4>
                    <p class="text-gray-500 group-hover:text-white/70 text-sm leading-relaxed">We don't list everything. We only list the best. Every item is handpicked for quality and performance.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="bg-primary rounded-[4rem] p-16 text-center text-white relative overflow-hidden shadow-2xl shadow-indigo-200">
                <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary opacity-50"></div>
                <div class="relative z-10">
                    <h3 class="text-4xl md:text-5xl font-black tracking-tighter mb-8 leading-none">Ready to upgrade your life?</h3>
                    <p class="text-white/70 font-medium mb-10 max-w-xl mx-auto">Join thousands of others who have discovered the ElectroHub difference. Premium technology, delivered with care.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-3 bg-white text-primary px-10 py-5 rounded-3xl font-black uppercase tracking-widest text-xs hover:scale-105 active:scale-95 transition-all shadow-2xl shadow-indigo-900/20">
                        Browse the Catalog
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
