<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Mail\OrderStatusUpdateMail;
use Illuminate\Support\Facades\Mail;

class SendOrderStatusEmail
{
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order->load(['items', 'user']);

        Mail::to($order->user->email)
            ->queue(new OrderStatusUpdateMail($order));
    }
}
