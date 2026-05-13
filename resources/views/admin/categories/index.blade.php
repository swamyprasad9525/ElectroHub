@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-subtitle', 'Manage product categories and subcategories')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search categories..."
                   class="input-field py-2 w-64">
            <button type="submit" class="btn-primary py-2 px-6">Search</button>
        </form>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Category
    </a>
</div>

<div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Image</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Name</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Parent</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Products</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" 
                         class="w-10 h-10 object-contain bg-gray-50 rounded-xl border border-gray-100">
                </td>
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-900">{{ $category->name }}</p>
                    <p class="text-xs text-gray-400">{{ $category->slug }}</p>
                </td>
                <td class="px-6 py-4">
                    @if($category->parent)
                    <span class="text-sm font-medium text-gray-600 px-2 py-1 bg-gray-100 rounded-lg">{{ $category->parent->name }}</span>
                    @else
                    <span class="text-xs text-gray-400">None (Primary)</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-bold text-blue-600">{{ $category->products_count ?? $category->products()->count() }}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category? Products will remain but will be uncategorized.')">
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
                <td colspan="6" class="text-center py-20 text-gray-500">
                    No categories found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
    <div class="p-6 border-t border-gray-50">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
