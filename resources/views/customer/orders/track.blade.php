@extends('customer.layouts.app')

@section('title', 'Locate Your Order — ElectroHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-20 lg:px-8">
    <div class="bg-white rounded-[4rem] shadow-2xl shadow-indigo-50 overflow-hidden border border-gray-50 flex flex-col md:flex-row">
        
        {{-- Visual Side --}}
        <div class="w-full md:w-5/12 bg-gray-900 p-12 text-white relative flex flex-col justify-between overflow-hidden">
            <div class="absolute inset-0">
                <div class="absolute top-0 right-0 w-64 h-64 bg-primary opacity-20 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-600 opacity-10 rounded-full -ml-32 -mb-32 blur-3xl"></div>
            </div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/10 backdrop-blur-xl rounded-[1.5rem] flex items-center justify-center mb-8 border border-white/10 shadow-2xl">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h1 class="text-3xl font-black tracking-tighter leading-tight mb-4">Track Your Purchase</h1>
                <p class="text-gray-400 text-sm leading-relaxed">Enter your order ID and email to get real-time status updates on your premium electronics.</p>
            </div>

            <div class="relative z-10 mt-12">
                <div class="flex items-center gap-4">
                    <div class="flex -space-x-3">
                        @foreach(['visa', 'mastercard', 'paypal'] as $p)
                        <div class="w-8 h-8 rounded-full bg-white/10 border border-white/5 flex items-center justify-center backdrop-blur-sm">
                            <span class="text-[8px] font-bold opacity-50">EH</span>
                        </div>
                        @endforeach
                    </div>
                    <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Secure Tracking</span>
                </div>
            </div>
        </div>

        {{-- Form Side --}}
        <div class="flex-1 p-12 lg:p-16">
            <form action="{{ route('orders.track.status') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Order Number</label>
                        <input type="text" name="order_number" required placeholder="EH-XXXXX"
                               class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-[1.5rem] text-sm font-black focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all placeholder:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Email Address</label>
                        <input type="email" name="email" required placeholder="your@email.com"
                               class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-[1.5rem] text-sm font-black focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all placeholder:text-gray-200">
                    </div>
                </div>

                <button type="submit" class="btn-premium w-full !py-5 flex items-center justify-center gap-3 text-sm uppercase tracking-widest group">
                    <span>Track Shipment</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
            </form>

            <div class="mt-12 pt-8 border-t border-gray-50">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-gray-900 uppercase tracking-tight mb-1">Finding your ID</h4>
                        <p class="text-[10px] text-gray-400 font-bold leading-relaxed">Check your order confirmation email for the unique ID starting with <span class="text-primary">EH-</span>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
