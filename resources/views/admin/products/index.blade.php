@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')
@section('page-subtitle', 'Manage your product catalog')

@section('content')
{{-- Header Actions --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 w-64">
            <select name="category_id" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white rounded-xl px-4 py-2.5 text-sm font-medium hover:bg-blue-700">Filter</button>
            @if(request()->hasAny(['search','category_id','status']))
            <a href="{{ route('admin.products.index') }}" class="border border-gray-200 text-gray-600 rounded-xl px-4 py-2.5 text-sm hover:bg-gray-50">Clear</a>
            @endif
        </form>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.products.export') }}" class="border border-gray-200 text-gray-700 rounded-xl px-4 py-2.5 text-sm font-medium hover:bg-gray-50 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export CSV
        </a>
        <a href="{{ route('admin.products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Product
        </a>
    </div>
</div>

{{-- Bulk Actions --}}
<form id="bulkForm" action="{{ route('admin.products.bulk') }}" method="POST">
    @csrf
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <!-- Bulk Action Bar -->
    <div class="flex items-center gap-3 px-6 py-3 border-b border-gray-100 bg-gray-50" x-data="{ selected: 0 }">
        <span class="text-sm text-gray-600" x-text="selected > 0 ? selected + ' selected' : '{{ $products->total() }} total products'"></span>
        <div class="flex gap-2 ml-auto" x-show="selected > 0" x-transition>
            <button type="submit" name="action" value="activate" onclick="setBulkAction('activate')" class="bg-green-600 text-white text-xs px-3 py-1.5 rounded-lg hover:bg-green-700">Activate</button>
            <button type="submit" name="action" value="deactivate" onclick="setBulkAction('deactivate')" class="bg-yellow-500 text-white text-xs px-3 py-1.5 rounded-lg hover:bg-yellow-600">Deactivate</button>
            <button type="button" onclick="confirmBulkDelete()" class="bg-red-600 text-white text-xs px-3 py-1.5 rounded-lg hover:bg-red-700">Delete</button>
        </div>
    </div>

    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-3 text-left">
                    <input type="checkbox" id="selectAll" onchange="toggleAll(this)" class="rounded border-gray-300 text-blue-600">
                </th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Product</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden md:table-cell">Category</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden lg:table-cell">Price</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden lg:table-cell">Stock</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                    <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                           class="rounded border-gray-300 text-blue-600 product-checkbox"
                           onchange="updateSelected()">
                </td>
                <td class="px-4 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                             class="w-12 h-12 object-contain bg-gray-50 rounded-xl border border-gray-100">
                        <div>
                            <p class="font-semibold text-gray-900 text-sm line-clamp-1">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">SKU: {{ $product->sku }}</p>
                            @if($product->is_featured)
                            <span class="text-xs bg-yellow-100 text-yellow-700 font-medium px-1.5 py-0.5 rounded">⭐ Featured</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-4 py-4 hidden md:table-cell">
                    <span class="text-sm text-gray-600">{{ optional($product->category)->name }}</span>
                </td>
                <td class="px-4 py-4 hidden lg:table-cell">
                    <div>
                        <div class="font-bold text-gray-900 text-sm">₹{{ number_format($product->effective_price, 0) }}</div>
                        @if($product->sale_price && $product->discount_percent > 0)
                        <div class="text-xs text-gray-400 line-through">₹{{ number_format($product->price, 0) }}</div>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-4 hidden lg:table-cell">
                    <span class="text-sm {{ $product->stock_qty > 0 ? ($product->stock_qty <= 5 ? 'text-orange-600' : 'text-gray-700') : 'text-red-600 font-semibold' }}">
                        {{ $product->stock_qty }}
                        @if($product->stock_qty == 0) (Out) @elseif($product->stock_qty <= 5) (Low) @endif
                    </span>
                </td>
                <td class="px-4 py-4">
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-4 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="p-1.5 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Delete this product? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-16 text-gray-500">
                    <div class="text-4xl mb-3">📦</div>
                    <p>No products found. <a href="{{ route('admin.products.create') }}" class="text-blue-600 hover:underline">Add your first product</a></p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($products->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $products->withQueryString()->links() }}
    </div>
    @endif
</div>
</form>

@push('scripts')
<script>
function toggleAll(master) {
    document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = master.checked);
    updateSelected();
}
function updateSelected() {
    const count = document.querySelectorAll('.product-checkbox:checked').length;
    // Alpine component update
}
function confirmBulkDelete() {
    if (confirm('Delete all selected products? This cannot be undone.')) {
        document.querySelector('[name=action]').value = 'delete';
        document.getElementById('bulkForm').submit();
    }
}
function setBulkAction(action) {
    document.querySelector('input[name=action]')?.remove();
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'action';
    input.value = action;
    document.getElementById('bulkForm').appendChild(input);
}
</script>
@endpush
@endsection
