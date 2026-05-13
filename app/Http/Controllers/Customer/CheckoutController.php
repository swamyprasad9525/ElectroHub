<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Coupon;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService    $cartService,
        protected OrderService   $orderService,
        protected PaymentService $paymentService
    ) {}

    public function index()
    {
        $couponCode = session('coupon_code');
        $coupon     = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->active()->first();
        }

        $summary   = $this->cartService->getSummary($coupon);
        $addresses = auth()->user()->addresses()->get();

        if ($summary['item_count'] === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('customer.checkout.index', compact('summary', 'addresses', 'couponCode', 'coupon'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address_id'     => 'required_without:name|nullable|string',
            'payment_method' => 'required|in:cod,stripe',
            // New address fields (optional)
            'name'        => 'required_without:address_id|nullable|string|max:191',
            'phone'       => 'required_without:address_id|nullable|string|max:20',
            'address_line1' => 'required_without:address_id|nullable|string|max:255',
            'city'        => 'required_without:address_id|nullable|string|max:100',
            'state'       => 'required_without:address_id|nullable|string|max:100',
            'pincode'     => 'required_without:address_id|nullable|string|max:10',
        ]);

        $addressId = $request->address_id;

        // Create new address if provided
        if (!$addressId && $request->filled('name')) {
            $address = Address::create([
                'user_id'       => auth()->id(),
                'name'          => $request->name,
                'phone'         => $request->phone,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city'          => $request->city,
                'state'         => $request->state,
                'pincode'       => $request->pincode,
                'is_default'    => auth()->user()->addresses()->count() === 0,
            ]);
            $addressId = $address->id;
        }

        try {
            $order = $this->orderService->createOrder(
                auth()->id(),
                $addressId,
                $request->payment_method,
                session('coupon_code')
            );

            session()->forget('coupon_code');

            if ($request->payment_method === 'stripe') {
                $intent = $this->paymentService->createStripeIntent($order->total);
                return redirect()->route('checkout.payment', $order)
                    ->with('stripe_intent', $intent);
            }

            // COD
            return redirect()->route('account.orders.show', $order)
                ->with('success', 'Order placed successfully! Your order #' . $order->order_number . ' is being processed.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function payment(Request $request, \App\Models\Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // If order is already paid, redirect
        if ($order->payment_status === 'paid') {
            return redirect()->route('account.orders.show', $order)->with('success', 'Order is already paid.');
        }

        $stripeKey = config('services.stripe.key');
        $intent    = $request->session()->get('stripe_intent');

        // Re-create intent if missing or failed
        if (!$intent || !isset($intent['client_secret'])) {
            $intent = $this->paymentService->createStripeIntent($order->total);
        }

        if (isset($intent['success']) && !$intent['success']) {
            return redirect()->route('checkout.index')->with('error', $intent['message'] ?? 'Failed to initialize payment.');
        }

        return view('customer.checkout.payment', compact('order', 'stripeKey', 'intent'));
    }

    public function paymentSuccess(Request $request, \App\Models\Order $order)
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
        ]);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $success = $this->paymentService->verifyStripePayment($request->payment_intent_id);

        if ($success) {
            $this->orderService->markAsPaid($order, $request->payment_intent_id);
            return redirect()->route('account.orders.show', $order)
                ->with('success', 'Payment successful! Order #' . $order->order_number . ' confirmed.');
        }

        return redirect()->back()->with('error', 'Payment verification failed. Please contact support.');
    }
}
