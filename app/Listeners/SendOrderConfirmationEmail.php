<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail
{
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->load(['items', 'user']);

        Mail::to($order->user->email)
            ->queue(new OrderConfirmationMail($order));
    }
}
