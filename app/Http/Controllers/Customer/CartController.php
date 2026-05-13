<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index()
    {
        $couponCode = session('coupon_code');
        $coupon     = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->active()->first();
        }

        $summary = $this->cartService->getSummary($coupon);

        return view('customer.cart.index', compact('summary', 'coupon', 'couponCode'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'quantity'   => 'nullable|integer|min:1|max:99',
        ]);

        $item = $this->cartService->add(
            $request->product_id,
            (int) $request->input('quantity', 1)
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Added to cart!',
                'cart_count' => $this->cartService->getCount(),
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, string $cartId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $this->cartService->update($cartId, (int) $request->quantity);

        if ($request->wantsJson()) {
            $couponCode = session('coupon_code');
            $coupon     = $couponCode ? Coupon::where('code', $couponCode)->active()->first() : null;
            $summary    = $this->cartService->getSummary($coupon);

            return response()->json([
                'success' => true,
                'summary' => $summary,
                'cart_count' => $this->cartService->getCount(),
            ]);
        }

        return redirect()->back();
    }

    public function remove(string $cartId)
    {
        $this->cartService->remove($cartId);

        if (request()->wantsJson()) {
            return response()->json([
                'success'    => true,
                'cart_count' => $this->cartService->getCount(),
            ]);
        }

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $code   = strtoupper($request->coupon_code);
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValid()) {
            return redirect()->back()->with('error', 'Invalid or expired coupon code.');
        }

        $subtotal = $this->cartService->getSubtotal();

        if ($subtotal < $coupon->min_order) {
            return redirect()->back()->with('error',
                'Minimum order amount of ₹' . number_format($coupon->min_order, 0) . ' required for this coupon.'
            );
        }

        session(['coupon_code' => $code]);

        return redirect()->back()->with('success', 'Coupon "' . $code . '" applied! You save ' . $coupon->discount_label);
    }

    public function removeCoupon()
    {
        session()->forget('coupon_code');
        return redirect()->back()->with('success', 'Coupon removed.');
    }
}
