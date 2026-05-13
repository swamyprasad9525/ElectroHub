<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use App\Models\Product;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CartCountMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (auth()->check()) {
                $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
            } else {
                $sessionId = session()->getId();
                $cartItems = Cart::where('session_id', $sessionId)->with('product')->get();
            }

            $cartCount = $cartItems->sum('quantity');
            $cartTotal = $cartItems->sum(fn($item) =>
                ($item->product ? ($item->product->sale_price ?: $item->product->price) * $item->quantity : 0)
            );
        } catch (\Exception $e) {
            $cartCount = 0;
            $cartTotal = 0;
        }

        view()->share('cartCount', $cartCount);
        view()->share('cartTotal', $cartTotal);

        return $next($request);
    }
}
