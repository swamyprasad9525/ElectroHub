<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('customer.account.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');

        return view('customer.account.order-details', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            $this->orderService->cancelOrder($order);
            return redirect()->back()->with('success', 'Order cancelled successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function invoice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['user', 'items']);
        $pdf = Pdf::loadView('emails.invoice', compact('order'));
        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }

    /**
     * Display the order tracking page.
     */
    public function track()
    {
        return view('customer.orders.track');
    }

    /**
     * Handle tracking request.
     */
    public function trackStatus(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'email'        => 'required|email',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->whereHas('user', function ($q) use ($request) {
                $q->where('email', $request->email);
            })
            ->with(['items', 'items.product'])
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'No order found with these details.');
        }

        return view('customer.orders.status', compact('order'));
    }
}
