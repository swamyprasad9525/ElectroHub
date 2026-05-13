<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    /**
     * Get the current cart identifier (user_id or session_id).
     */
    protected function getCartQuery()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id());
        }

        return Cart::where('session_id', session()->getId());
    }

    /**
     * Get all cart items with product relationship.
     */
    public function getItems(): Collection
    {
        return $this->getCartQuery()
            ->with('product.images')
            ->get();
    }

    /**
     * Add a product to the cart or increment quantity.
     */
    public function add(string|int $productId, int $quantity = 1): Cart
    {
        $product = Product::findOrFail($productId);

        $query = auth()->check()
            ? ['user_id' => auth()->id(), 'product_id' => $productId]
            : ['session_id' => session()->getId(), 'product_id' => $productId];

        $cartItem = Cart::where($query)->first();

        if ($cartItem) {
            $newQty = min($cartItem->quantity + $quantity, $product->stock_qty);
            $cartItem->update(['quantity' => $newQty]);
        } else {
            $data = array_merge($query, ['quantity' => min($quantity, $product->stock_qty)]);
            if (auth()->check()) {
                $data['session_id'] = null;
            }
            $cartItem = Cart::create($data);
        }

        return $cartItem;
    }

    /**
     * Update quantity for a specific cart item.
     */
    public function update(string|int $cartId, int $quantity): void
    {
        $cartItem = $this->getCartQuery()->where('_id', $cartId)->firstOrFail();
        $maxQty = $cartItem->product ? $cartItem->product->stock_qty : 0;

        if ($quantity < 1) {
            $cartItem->delete();
            return;
        }

        $cartItem->update(['quantity' => min($quantity, $maxQty)]);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(string|int $cartId): void
    {
        $this->getCartQuery()->where('_id', $cartId)->delete();
    }

    /**
     * Clear all items from the cart.
     */
    public function clear(): void
    {
        $this->getCartQuery()->delete();
    }

    /**
     * Get cart subtotal.
     */
    public function getSubtotal(): float
    {
        return $this->getItems()->sum(fn($item) =>
            $item->product
                ? (($item->product->sale_price ?: $item->product->price) * $item->quantity)
                : 0
        );
    }

    /**
     * Get cart count (total items).
     */
    public function getCount(): int
    {
        return $this->getCartQuery()->sum('quantity');
    }

    /**
     * Merge guest cart into user cart after login.
     */
    public function mergeGuestCart(string|int $userId, ?string $sessionId = null): void
    {
        $sessionId = $sessionId ?: session()->getId();

        $guestItems = Cart::where('session_id', $sessionId)->get();

        foreach ($guestItems as $guestItem) {
            $existing = Cart::where('user_id', $userId)
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($existing) {
                $product = $existing->product;
                $newQty = min($existing->quantity + $guestItem->quantity, $product->stock_qty);
                $existing->update(['quantity' => $newQty]);
                $guestItem->delete();
            } else {
                $guestItem->update(['user_id' => $userId, 'session_id' => null]);
            }
        }
    }

    /**
     * Calculate full cart summary including tax and shipping.
     */
    public function getSummary(?Coupon $coupon = null): array
    {
        $items    = $this->getItems();
        $subtotal = $this->getSubtotal();

        $taxRate        = (float) env('TAX_RATE', 18);
        $shippingCharge = $subtotal >= (float) env('FREE_SHIPPING_ABOVE', 999)
            ? 0
            : (float) env('SHIPPING_CHARGE', 50);

        $tax      = round(($subtotal * $taxRate) / 100, 2);
        $discount = 0;

        if ($coupon && $coupon->isValid()) {
            $discount = $coupon->calculateDiscount($subtotal);
        }

        $total = $subtotal + $tax + $shippingCharge - $discount;

        return [
            'items'           => $items,
            'subtotal'        => $subtotal,
            'tax'             => $tax,
            'tax_rate'        => $taxRate,
            'shipping_charge' => $shippingCharge,
            'discount'        => $discount,
            'total'           => max(0, $total),
            'item_count'      => $items->sum('quantity'),
        ];
    }
}
