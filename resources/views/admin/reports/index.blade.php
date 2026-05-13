@extends('admin.layouts.app')

@section('title', 'Financial Reports')
@section('page-title', 'Business Intelligence')
@section('page-subtitle', 'Financial performance and order analytics')

@section('content')
<div class="bg-white p-8 rounded-[3rem] border border-gray-100 shadow-sm mb-8">
    <form method="GET" class="flex flex-wrap items-end gap-6">
        <div class="space-y-2">
            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">From Date</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="bg-gray-50 border-none rounded-2xl px-6 py-3 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
        </div>
        <div class="space-y-2">
            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">To Date</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="bg-gray-50 border-none rounded-2xl px-6 py-3 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase tracking-widest py-3 px-8 rounded-2xl shadow-lg shadow-blue-100 transition-all">
                Update Report
            </button>
            <a href="{{ route('admin.reports.export', request()->all()) }}" class="bg-gray-900 hover:bg-black text-white font-black text-xs uppercase tracking-widest py-3 px-8 rounded-2xl transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-full -mr-12 -mt-12 transition-transform group-hover:scale-110"></div>
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 relative z-10">Total Revenue</p>
        <h3 class="text-3xl font-black text-gray-900 relative z-10">₹{{ number_format($totalRevenue) }}</h3>
        <p class="text-[10px] font-bold text-emerald-500 mt-2">Paid orders only</p>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-50 rounded-full -mr-12 -mt-12 transition-transform group-hover:scale-110"></div>
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 relative z-10">Total Orders</p>
        <h3 class="text-3xl font-black text-gray-900 relative z-10">{{ number_format($totalOrders) }}</h3>
        <p class="text-[10px] font-bold text-gray-400 mt-2">In selected period</p>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-violet-50 rounded-full -mr-12 -mt-12 transition-transform group-hover:scale-110"></div>
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 relative z-10">Avg Order Value</p>
        <h3 class="text-3xl font-black text-gray-900 relative z-10">₹{{ number_format($avgOrderValue) }}</h3>
        <p class="text-[10px] font-bold text-gray-400 mt-2">Revenue / Total Orders</p>
    </div>
</div>

<div class="bg-white rounded-[3rem] border border-gray-100 overflow-hidden shadow-sm">
    <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between">
        <h3 class="font-black text-gray-900 uppercase tracking-tight text-sm">Order Log</h3>
        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ count($orders) }} Transactions</span>
    </div>
    <table class="w-full">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Order #</th>
                <th class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Date</th>
                <th class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                <th class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Payment</th>
                <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
            <tr>
                <td class="px-8 py-5 text-sm font-black text-gray-900">#{{ $order->order_number }}</td>
                <td class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-tighter">{{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg bg-gray-100 text-gray-600">{{ $order->status }}</span>
                </td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $order->payment_status }}
                    </span>
                </td>
                <td class="px-8 py-5 text-right text-sm font-black text-gray-900">₹{{ number_format($order->total) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-8 py-20 text-center text-gray-400 font-bold">No orders found in this period.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
