@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')
@section('page-subtitle', 'Track and manage customer orders')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, customer name..."
                   class="input-field py-2 w-64">
            <select name="status" class="input-field py-2">
                <option value="">All Statuses</option>
                @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary py-2 px-6">Filter</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Order #</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Customer</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Date</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Total</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Payment</th>
                <th class="px-6 py-4 text-right font-bold text-gray-500 uppercase tracking-widest">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <span class="font-bold text-gray-900">#{{ $order->order_number }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-[10px]">
                            {{ substr($order->user->name ?? 'G', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">{{ $order->user->name ?? 'Guest' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $order->user->email ?? 'N/A' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">
                    {{ $order->created_at->format('M d, Y') }}
                </td>
                <td class="px-6 py-4">
                    <span class="font-black text-gray-900">₹{{ number_format($order->total, 0) }}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full 
                        {{ match($order->status) {
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'processing' => 'bg-blue-100 text-blue-700',
                            'shipped' => 'bg-indigo-100 text-indigo-700',
                            'delivered' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                            default => 'bg-gray-100 text-gray-500'
                        } }}">
                        {{ $order->status }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-600 uppercase">{{ $order->payment_method }}</span>
                        <span class="text-[10px] {{ $order->payment_status === 'paid' ? 'text-green-500' : 'text-orange-500' }} font-bold uppercase">{{ $order->payment_status }}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.orders.show', $order) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        <a href="{{ route('admin.orders.invoice', $order) }}" class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-20 text-gray-500">
                    No orders found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($orders->hasPages())
    <div class="p-6 border-t border-gray-50">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
