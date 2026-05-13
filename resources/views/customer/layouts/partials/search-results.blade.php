@if(count($products) > 0)
    <div class="py-2">
        @foreach($products as $p)
        <a href="{{ route('products.show', $p->slug) }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors">
            <img src="{{ $p->primary_image_url }}" class="w-10 h-10 object-cover rounded border border-gray-100" alt="">
            <div>
                <div class="text-sm font-semibold text-gray-900 line-clamp-1">{{ $p->name }}</div>
                <div class="text-xs text-blue-600 font-bold">₹{{ number_format($p->effective_price, 0) }}</div>
            </div>
        </a>
        @endforeach
    </div>
    <a href="{{ route('products.search', ['q' => $term]) }}" class="block text-center py-2.5 bg-gray-50 text-xs font-bold text-blue-600 hover:bg-gray-100 border-t border-gray-100 uppercase tracking-wider">
        See all results for "{{ $term }}"
    </a>
@else
    <div class="p-5 text-center">
        <div class="text-gray-400 mb-1">
            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-sm text-gray-500">No products found for "{{ $term }}"</p>
    </div>
@endif
