{{-- Futuristic Premium Product Card with Background Gradient --}}
<div class="group relative p-[2px] rounded-[2.5rem] overflow-hidden transition-all duration-700 h-full">
    {{-- Animated Background Gradient (Aceternity Style) --}}
    <div class="absolute inset-0 bg-gradient-mesh animate-moving-gradient opacity-0 group-hover:opacity-100 transition-opacity duration-700 blur-xl scale-110"></div>
    <div class="absolute inset-0 bg-gradient-mesh animate-moving-gradient opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

    {{-- Main Card Content --}}
    <div class="relative flex flex-col h-full bg-white rounded-[2.4rem] overflow-hidden transition-all duration-700 group-hover:shadow-[0_40px_100px_rgba(0,0,0,0.08)] border border-gray-100/50">
        
        {{-- Top: Visual Container --}}
        <div class="relative aspect-square w-full overflow-hidden bg-gray-50">
            <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
                <img src="{{ $product->primary_image_url }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-110">
            </a>

            {{-- Premium Glass Badges --}}
            <div class="absolute top-6 left-6 flex flex-col gap-2 z-20">
                @if($product->discount_percent > 0)
                    <div class="px-3 py-1 bg-red-500 text-white text-[10px] font-black rounded-full shadow-lg shadow-red-200">
                        -{{ $product->discount_percent }}%
                    </div>
                @endif
                @if($product->is_featured)
                    <div class="px-3 py-1 bg-white/80 backdrop-blur-md text-black text-[10px] font-black rounded-full border border-white/20 shadow-sm uppercase tracking-widest">
                        Elite
                    </div>
                @endif
            </div>

            {{-- Floating Action Bar --}}
            <div class="absolute inset-x-0 bottom-6 px-6 translate-y-12 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 z-30 flex justify-center gap-3">
                @auth
                <button onclick="toggleWishlist({{ $product->id }}, this)"
                        class="w-12 h-12 bg-white/90 backdrop-blur-md hover:bg-red-500 hover:text-white text-gray-900 rounded-2xl shadow-xl flex items-center justify-center transition-all hover:scale-110 group/btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </button>
                @endauth
                <a href="{{ route('products.show', $product->slug) }}"
                   class="flex-1 bg-black text-white rounded-2xl px-6 flex items-center justify-center gap-2 font-bold text-xs uppercase tracking-widest hover:bg-gray-800 transition-all hover:scale-[1.02]">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                   Details
                </a>
            </div>

            {{-- Subtle Overlay --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
        </div>

        {{-- Bottom: Content Container --}}
        <div class="p-8 flex flex-col flex-1 bg-white relative">
            <!-- Stock Indicator -->
            <div class="flex items-center gap-2 mb-4">
                @if($product->is_in_stock)
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Live Stock</span>
                @else
                    <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Awaiting Stock</span>
                @endif
            </div>

            <!-- Brand & Title -->
            <div class="space-y-1 mb-6 flex-1">
                @if($product->brand)
                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest block">{{ $product->brand->name }}</span>
                @endif
                <h3 class="text-xl font-black text-gray-900 leading-tight tracking-tighter group-hover:text-indigo-600 transition-colors duration-500 line-clamp-2">
                    <a href="{{ route('products.show', $product->slug) }}">
                        {{ $product->name }}
                    </a>
                </h3>
            </div>

            <!-- Footer: Pricing & Quick Add -->
            <div class="flex items-center justify-between gap-4 pt-6 border-t border-gray-50">
                <div class="flex flex-col">
                    <span class="text-2xl font-black text-gray-900 tracking-tighter leading-none">₹{{ number_format($product->effective_price, 0) }}</span>
                    @if($product->sale_price > 0)
                        <span class="text-xs text-gray-400 line-through mt-1 font-medium">₹{{ number_format($product->price, 0) }}</span>
                    @endif
                </div>

                @if($product->is_in_stock)
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="w-12 h-12 bg-gray-50 hover:bg-black text-black hover:text-white rounded-2xl transition-all duration-500 flex items-center justify-center group/add shadow-sm">
                            <svg class="w-6 h-6 transition-transform duration-500 group-hover/add:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
