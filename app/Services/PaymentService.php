<?php

namespace App\Services;

use App\Models\Order;
use Exception;

class PaymentService
{
    protected bool $stripeReady = false;

    public function __construct()
    {
        try {
            if (class_exists(\Stripe\Stripe::class)) {
                $secret = config('services.stripe.secret');
                if ($secret && !str_starts_with($secret, 'sk_test_your')) {
                    \Stripe\Stripe::setApiKey($secret);
                    $this->stripeReady = true;
                }
            }
        } catch (Exception $e) {
            $this->stripeReady = false;
        }
    }

    /**
     * Create a Stripe PaymentIntent and return client secret.
     */
    public function createStripeIntent(float $amount): array
    {
        try {
            $intent = \Stripe\PaymentIntent::create([
                'amount'   => (int) ($amount * 100), // in paise/cents
                'currency' => 'inr',
                'metadata' => ['integration' => 'electrohub_ecommerce'],
            ]);

            return [
                'success'       => true,
                'client_secret' => $intent->client_secret,
                'intent_id'     => $intent->id,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify a Stripe payment was successful.
     */
    public function verifyStripePayment(string $paymentIntentId): bool
    {
        try {
            $intent = \Stripe\PaymentIntent::retrieve($paymentIntentId);
            return $intent->status === 'succeeded';
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get Razorpay order data (requires razorpay/razorpay package).
     * Returns array with order_id for frontend.
     */
    public function createRazorpayOrder(float $amount, string $orderNumber): array
    {
        // If razorpay/razorpay package is installed:
        // $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        // $razorOrder = $api->order->create([
        //     'amount'   => (int)($amount * 100),
        //     'currency' => 'INR',
        //     'receipt'  => $orderNumber,
        // ]);
        // return ['success' => true, 'order_id' => $razorOrder->id, 'amount' => (int)($amount * 100)];

        // Placeholder return when package not installed:
        return [
            'success'  => false,
            'message'  => 'Razorpay package not installed. Run: composer require razorpay/razorpay',
        ];
    }

    /**
     * Verify Razorpay payment signature.
     */
    public function verifyRazorpaySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $generatedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, config('services.razorpay.secret', env('RAZORPAY_SECRET')));
        return hash_equals($generatedSignature, $signature);
    }
}
