<?php

namespace App\Services;

use App\Events\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(protected CartService $cartService) {}

    /**
     * Create a new order from the current cart.
     */
    public function createOrder(
        string|int $userId,
        string|int $addressId,
        string $paymentMethod,
        ?string $couponCode = null
    ): Order {
        $address  = Address::where('user_id', $userId)->where('_id', $addressId)->firstOrFail();
        $coupon   = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', strtoupper($couponCode))->active()->first();
        }

        $summary = $this->cartService->getSummary($coupon);

        if ($summary['item_count'] === 0) {
            throw new \Exception('Your cart is empty.');
        }

        // MongoDB standalone may not support multi-document transactions — degrade gracefully
        $transactionFn = function () use ($userId, $address, $paymentMethod, $coupon, $summary, $couponCode) {
            $order = Order::create([
                'user_id'         => $userId,
                'status'          => 'pending',
                'subtotal'        => $summary['subtotal'],
                'tax'             => $summary['tax'],
                'shipping_charge' => $summary['shipping_charge'],
                'discount'        => $summary['discount'],
                'total'           => $summary['total'],
                'payment_method'  => $paymentMethod,
                'payment_status'  => $paymentMethod === 'cod' ? 'pending' : 'pending',
                'coupon_code'     => $couponCode ? strtoupper($couponCode) : null,
                'shipping_name'   => $address->name,
                'shipping_phone'  => $address->phone,
                'shipping_address' => $address->address_line1 . ($address->address_line2 ? ', ' . $address->address_line2 : ''),
                'shipping_city'   => $address->city,
                'shipping_state'  => $address->state,
                'shipping_pincode' => $address->pincode,
            ]);

            // Create order items
            foreach ($summary['items'] as $cartItem) {
                $product = $cartItem->product;
                $price   = $product->sale_price ?: $product->price;

                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_sku'   => $product->sku,
                    'product_image' => optional($product->images->where('is_primary', true)->first())->image_path
                                    ?? optional($product->images->first())->image_path,
                    'price'         => $price,
                    'quantity'      => $cartItem->quantity,
                    'total'         => $price * $cartItem->quantity,
                ]);

                // Decrement stock
                $product->decrement('stock_qty', $cartItem->quantity);
            }

            // Increment coupon usage
            if ($coupon) {
                $coupon->increment('used_count');
            }

            // Clear cart
            $this->cartService->clear();

            // Fire event
            event(new OrderPlaced($order));

            return $order;
        };

        try {
            return DB::transaction($transactionFn);
        } catch (\Exception $e) {
            // Fallback: run without transaction (e.g., MongoDB without replica set)
            if (str_contains($e->getMessage(), 'Transaction') || str_contains($e->getMessage(), 'replica')) {
                return $transactionFn();
            }
            throw $e;
        }
    }

    /**
     * Update order status.
     */
    public function updateStatus(Order $order, string $status): void
    {
        $order->update(['status' => $status]);

        event(new \App\Events\OrderStatusUpdated($order));
    }

    /**
     * Mark order as paid after online payment success.
     */
    public function markAsPaid(Order $order, string $transactionId): void
    {
        $order->update([
            'payment_status' => 'paid',
            'transaction_id' => $transactionId,
            'status'         => 'processing',
        ]);
    }

    /**
     * Cancel an order and restore stock.
     */
    public function cancelOrder(Order $order): void
    {
        if (!in_array($order->status, ['pending', 'processing'])) {
            throw new \Exception('This order cannot be cancelled.');
        }

        $cancelFn = function () use ($order) {
            // Restore product stock
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock_qty', $item->quantity);
                }
            }

            $order->update([
                'status' => 'cancelled',
            ]);
        };

        try {
            DB::transaction($cancelFn);
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'Transaction') || str_contains($e->getMessage(), 'replica')) {
                $cancelFn();
            } else {
                throw $e;
            }
        }
    }
}
