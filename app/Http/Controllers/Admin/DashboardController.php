<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue  = Order::where('payment_status', 'paid')->sum('total');
        $totalOrders   = Order::count();
        $totalProducts = Product::count();
        $totalUsers    = User::customers()->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Revenue chart: last 30 days
        $recentPaidOrders = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(29))
            ->get(['created_at', 'total']);

        $revenueChart = $recentPaidOrders->groupBy(function($order) {
            return \Carbon\Carbon::parse($order->created_at)->format('Y-m-d');
        })->map(function ($group) {
            return $group->sum('total');
        })->toArray();

        // Fill missing days with 0
        $chartData = [];
        $chartLabels = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('M d');
            $chartData[]   = $revenueChart[$date] ?? 0;
        }

        // Top selling products
        $topProducts = \App\Models\OrderItem::raw(function($collection) {
            return $collection->aggregate([
                ['$group' => ['_id' => '$product_name', 'total_sold' => ['$sum' => '$quantity'], 'revenue' => ['$sum' => '$total']]],
                ['$sort' => ['total_sold' => -1]],
                ['$limit' => 5]
            ]);
        });
        $topProducts = collect($topProducts)->map(function($item) {
            return (object) [
                'product_name' => $item['_id'],
                'total_sold' => $item['total_sold'],
                'revenue' => $item['revenue']
            ];
        });

        // Order status distribution
        $orderStats = Order::get(['status'])
            ->groupBy('status')
            ->map(function ($group) {
                return $group->count();
            })
            ->toArray();

        return view('admin.dashboard.index', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalUsers',
            'recentOrders',
            'chartLabels',
            'chartData',
            'topProducts',
            'orderStats'
        ));
    }
}
