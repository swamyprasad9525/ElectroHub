@extends('customer.layouts.app')

@section('title', 'Contact Us — ElectroHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid lg:grid-cols-2 gap-16">
        
        <div>
            <h1 class="text-5xl font-black text-gray-900 mb-6 leading-tight">Get in touch with<br>the <span class="text-blue-600">ElectroHub</span> team.</h1>
            <p class="text-gray-500 text-lg mb-12 max-w-md">Our support team is always here to help you with your order, product queries, or technical issues.</p>
            
            <div class="space-y-10">
                <div class="flex gap-6">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-lg border border-gray-50 flex items-center justify-center text-2xl">📍</div>
                    <div>
                        <h3 class="font-black text-gray-900 mb-1">Our HQ</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Tech Plaza, Sector 44,<br>Gurgaon, Haryana - 122003</p>
                    </div>
                </div>
                <div class="flex gap-6">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-lg border border-gray-50 flex items-center justify-center text-2xl">📧</div>
                    <div>
                        <h3 class="font-black text-gray-900 mb-1">Email Us</h3>
                        <p class="text-gray-500 text-sm">support@electrohub.com<br>info@electrohub.com</p>
                    </div>
                </div>
                <div class="flex gap-6">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-lg border border-gray-50 flex items-center justify-center text-2xl">📞</div>
                    <div>
                        <h3 class="font-black text-gray-900 mb-1">Phone Line</h3>
                        <p class="text-gray-500 text-sm">+91 98765 43210<br>(Mon-Sat, 9AM - 8PM)</p>
                    </div>
                </div>
            </div>

            {{-- Socials --}}
            <div class="mt-16 flex gap-4">
                @foreach(['Instagram', 'X', 'LinkedIn', 'Facebook'] as $social)
                <a href="#" class="px-4 py-2 bg-gray-50 rounded-xl text-xs font-black uppercase tracking-widest text-gray-400 hover:bg-blue-600 hover:text-white transition-all">{{ $social }}</a>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-gray-100 p-10 shadow-2xl relative shadow-blue-100">
            @if(session('success'))
            <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl text-sm font-bold flex items-center gap-3">
                <span class="text-xl">✅</span> {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Your Name</label>
                        <input type="text" name="name" required class="input-field" placeholder="John Doe">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" required class="input-field" placeholder="john@example.com">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Subject</label>
                    <select name="subject" class="input-field">
                        <option>General Inquiry</option>
                        <option>Order Support</option>
                        <option>Product feedback</option>
                        <option>Technical Issue</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Message</label>
                    <textarea name="message" rows="5" required class="input-field h-auto" placeholder="How can we help?"></textarea>
                </div>
                <button type="submit" class="btn-primary w-full py-5 text-sm font-black uppercase tracking-widest shadow-xl shadow-blue-100">
                    Send Message 🚀
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
