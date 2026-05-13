@extends('customer.layouts.app')
@section('title', 'Secure Payment — Order #' . $order->order_number)

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .payment-card { background:#fff;border-radius:40px;border:1px solid #f0f0ee;padding:48px;box-shadow:0 1px 3px rgba(0,0,0,.04); }
    .stripe-input { background:#fff;border:1.5px solid #e5e7eb;border-radius:14px;padding:16px 18px;transition:all .25s; }
    .stripe-input.StripeElement--focus { border-color:#2563eb;box-shadow:0 0 0 4px rgba(37,99,235,.08); }
    .pay-btn { background:#111;color:#fff;border-radius:18px;font-size:12px;font-weight:900;letter-spacing:.2em;text-transform:uppercase;padding:22px;display:flex;align-items:center;justify-content:center;gap:12px;transition:all .4s;border:none;cursor:pointer;width:100%; }
    .pay-btn:hover:not(:disabled) { background:#2563eb;transform:translateY(-2px);box-shadow:0 20px 40px rgba(37,99,235,.25); }
    .pay-btn:disabled { opacity:0.6;cursor:not-allowed; }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-16 pb-24">
<div class="max-w-xl mx-auto px-6">

    {{-- Order Summary Mini --}}
    <div class="flex items-center justify-center gap-2 mb-8 opacity-40">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        <span class="text-[10px] font-black uppercase tracking-[.25em]">End-to-End Encrypted</span>
    </div>

    <div class="payment-card relative overflow-hidden">
        {{-- Decorative Glow --}}
        <div class="absolute top-0 right-0 w-48 h-48 bg-blue-50 rounded-full -mr-24 -mt-24 filter blur-3xl opacity-60"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-indigo-50 rounded-full -ml-16 -mb-16 filter blur-3xl opacity-40"></div>

        <div class="relative text-center mb-12">
            <p class="text-[9px] font-black text-blue-600 uppercase tracking-[.3em] mb-3">Gateway Initialize</p>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">Finalize Payment</h1>
            <p class="text-sm font-bold text-gray-400">Secure transaction for Order <span class="text-gray-900">#{{ $order->order_number }}</span></p>
        </div>

        <div class="bg-gray-50/50 rounded-3xl p-6 mb-10 border border-gray-50 flex items-center justify-between">
            <div>
                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Amount</p>
                <p class="text-2xl font-black text-gray-900">₹{{ number_format($order->total, 0) }}</p>
            </div>
            <div class="text-right">
                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Items</p>
                <p class="text-sm font-black text-gray-900">{{ $order->items->count() }} Product(s)</p>
            </div>
        </div>

        <form id="payment-form" action="{{ route('checkout.payment.success', $order) }}" method="POST">
            @csrf
            <input type="hidden" name="payment_intent_id" id="payment-intent-id">

            <div class="space-y-8">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 ml-1">Card Credentials</label>
                    <div id="card-element" class="stripe-input">
                        <!-- Stripe Card Element -->
                    </div>
                    <div id="card-errors" role="alert" class="text-red-500 text-xs mt-4 font-bold px-1"></div>
                </div>

                <div class="space-y-4">
                    <button id="submit-button" class="pay-btn group">
                        <span id="button-text" class="flex items-center gap-3">
                            Confirm & Pay ₹{{ number_format($order->total, 0) }}
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                        <div id="spinner" class="hidden">
                            <svg class="animate-spin h-6 w-6 text-white" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </button>

                    <p class="text-center text-[10px] font-bold text-gray-300 leading-relaxed max-w-[280px] mx-auto">
                        Safe checkout with Stripe. Your payment credentials are never stored on our servers.
                    </p>
                </div>
            </div>
        </form>
    </div>

    {{-- Trusted Badges --}}
    <div class="mt-12 flex justify-center items-center gap-10 opacity-20 grayscale transition-all hover:opacity-40">
        <span class="font-black italic text-2xl tracking-tighter">VISA</span>
        <span class="font-black text-xl tracking-tight">mastercard</span>
        <span class="font-black text-2xl tracking-tighter uppercase">Amex</span>
        <span class="font-bold text-sm tracking-widest border-2 border-gray-900 px-2 py-0.5">PCI-DSS</span>
    </div>
</div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('{{ $stripeKey }}');
    const elements = stripe.elements();

    const card = elements.create("card", {
        style: {
            base: {
                color: "#111827",
                fontFamily: 'Inter, system-ui, sans-serif',
                fontSmoothing: "antialiased",
                fontSize: "15px",
                fontWeight: "600",
                "::placeholder": { color: "#9ca3af" }
            },
            invalid: { color: "#ef4444", iconColor: "#ef4444" }
        }
    });
    card.mount("#card-element");

    const form = document.getElementById('payment-form');
    const submitBtn = document.getElementById('submit-button');
    const btnText = document.getElementById('button-text');
    const spinner = document.getElementById('spinner');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        setLoading(true);

        const { paymentIntent, error } = await stripe.confirmCardPayment('{{ $intent['client_secret'] ?? '' }}', {
            payment_method: {
                card: card,
                billing_details: {
                    name: '{{ auth()->user()->name }}',
                    email: '{{ auth()->user()->email }}'
                }
            }
        });

        if (error) {
            const errorElement = document.getElementById('card-errors');
            errorElement.textContent = error.message;
            setLoading(false);
        } else {
            if (paymentIntent.status === 'succeeded') {
                document.getElementById('payment-intent-id').value = paymentIntent.id;
                form.submit();
            }
        }
    });

    function setLoading(isLoading) {
        if (isLoading) {
            submitBtn.disabled = true;
            spinner.classList.remove('hidden');
            btnText.classList.add('hidden');
        } else {
            submitBtn.disabled = false;
            spinner.classList.add('hidden');
            btnText.classList.remove('hidden');
        }
    }
</script>
@endsection
