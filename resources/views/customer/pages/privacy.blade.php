@extends('customer.layouts.app')

@section('title', 'Privacy Policy')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <div class="bg-white rounded-[2.5rem] p-10 sm:p-16 border border-gray-100 shadow-2xl shadow-indigo-50">
        <h1 class="text-4xl font-black text-gray-900 mb-8 uppercase tracking-tighter">Privacy <span class="text-indigo-600">Policy</span></h1>
        
        <div class="prose prose-indigo max-w-none space-y-8 text-gray-600">
            <section>
                <h3 class="text-xl font-bold text-gray-900 mb-3 uppercase tracking-tight">1. Information We Collect</h3>
                <p>We collect information you provide directly to us when you create an account, make a purchase, or contact us for support. This may include your name, email address, phone number, and billing information.</p>
            </section>

            <section>
                <h3 class="text-xl font-bold text-gray-900 mb-3 uppercase tracking-tight">2. How We Use Your Information</h3>
                <p>Your information is used to process your orders, maintain your account, and send you important updates about our services. We never sell your personal data to third parties.</p>
            </section>

            <section>
                <h3 class="text-xl font-bold text-gray-900 mb-3 uppercase tracking-tight">3. Data Security</h3>
                <p>We implement industry-standard encryption and security protocols to protect your personal data. All payment information is processed securely via Stripe.</p>
            </section>

            <section>
                <h3 class="text-xl font-bold text-gray-900 mb-3 uppercase tracking-tight">4. Cookies</h3>
                <p>We use cookies to enhance your browsing experience, remember your cart items, and understand how you use our store.</p>
            </section>

            <div class="mt-12 pt-8 border-t border-gray-100">
                <p class="text-xs text-gray-400 font-medium">Last Updated: {{ date('F j, Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
