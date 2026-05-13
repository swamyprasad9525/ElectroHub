<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->input('date_to', now()->toDateString());

        $orders = Order::with('items')
            ->where('created_at', '>=', Carbon::parse($dateFrom)->startOfDay())
            ->where('created_at', '<=', Carbon::parse($dateTo)->endOfDay())
            ->get();

        $totalRevenue   = $orders->where('payment_status', 'paid')->sum('total');
        $totalOrders    = $orders->count();
        $avgOrderValue  = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Daily revenue breakdown
        $dailyRevenue = $orders->where('payment_status', 'paid')
            ->groupBy(fn($o) => $o->created_at ? Carbon::parse($o->created_at)->format('Y-m-d') : 'unknown')
            ->filter(fn($group, $key) => $key !== 'unknown')
            ->map(fn($group) => $group->sum('total'))
            ->sortKeys();

        return view('admin.reports.index', compact(
            'orders',
            'totalRevenue',
            'totalOrders',
            'avgOrderValue',
            'dailyRevenue',
            'dateFrom',
            'dateTo'
        ));
    }

    public function exportCsv(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->input('date_to', now()->toDateString());

        $orders = Order::with(['user', 'items'])
            ->where('created_at', '>=', Carbon::parse($dateFrom)->startOfDay())
            ->where('created_at', '<=', Carbon::parse($dateTo)->endOfDay())
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sales-report-' . $dateFrom . '-' . $dateTo . '.csv"',
        ];

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order #', 'Date', 'Customer', 'Status', 'Payment', 'Total']);
            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at ? Carbon::parse($order->created_at)->format('Y-m-d') : 'N/A',
                    $order->user->name ?? 'Guest',
                    $order->status,
                    $order->payment_status,
                    $order->total,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
