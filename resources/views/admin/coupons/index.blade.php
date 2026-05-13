@extends('admin.layouts.app')

@section('title', 'Coupons')
@section('page-title', 'Coupons')
@section('page-subtitle', 'Manage discount codes and promotions')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search coupons..."
                   class="bg-white border border-gray-100 rounded-xl text-xs font-bold px-4 py-2 w-64 focus:outline-none focus:border-blue-500">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-6 rounded-xl transition-all">Search</button>
        </form>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-6 rounded-xl flex items-center gap-2 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Coupon
    </a>
</div>

<div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Code</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Type</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Discount</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Min Order</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Usage</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Expiry</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($coupons as $coupon)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <span class="bg-slate-900 text-white font-black text-[10px] px-3 py-1 rounded-lg tracking-widest">{{ $coupon->code }}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-xs font-bold text-gray-600 uppercase">{{ $coupon->type }}</span>
                </td>
                <td class="px-6 py-4 font-black text-gray-900">
                    {{ $coupon->type === 'percent' ? $coupon->discount . '%' : '₹' . number_format($coupon->discount) }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 font-medium">
                    ₹{{ number_format($coupon->min_order) }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-gray-700">{{ $coupon->used_count ?? 0 }} / {{ $coupon->max_uses ?: '∞' }}</span>
                        <div class="w-16 h-1 bg-gray-100 rounded-full mt-1 overflow-hidden">
                            <div class="h-full bg-blue-500" style="width: {{ $coupon->max_uses ? ($coupon->used_count / $coupon->max_uses * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-xs font-bold text-gray-400">
                    {{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'No Expiry' }}
                </td>
                <td class="px-6 py-4">
                    <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full {{ $coupon->is_active ? 'bg-green-100 text-green-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                        </button>
                    </form>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete this coupon?')">
                            @csrf @method('DELETE')
                            <button class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-20 text-gray-500">
                    No coupons found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($coupons->hasPages())
    <div class="p-6 border-t border-gray-50">
        {{ $coupons->links() }}
    </div>
    @endif
</div>
@endsection
