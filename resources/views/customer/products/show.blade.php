@extends('customer.layouts.app')
@section('title', $product->name . ' — ElectroHub')
@section('meta_description', Str::limit(strip_tags($product->description), 160))

@section('content')
<style>
    body { background-color: #f8f8f6 !important; }
    nav.flex.items-center.gap-3 { display: none !important; }
    .tag-pill { display:inline-flex;align-items:center;gap:6px;padding:6px 16px;border-radius:999px;font-size:10px;font-weight:900;letter-spacing:.15em;text-transform:uppercase; }
    .btn-primary { background:#111;color:#fff;border-radius:1.25rem;font-weight:900;font-size:11px;letter-spacing:.2em;text-transform:uppercase;transition:all .4s;display:flex;align-items:center;justify-content:center;gap:12px; }
    .btn-primary:hover { background:#2563eb;transform:translateY(-2px);box-shadow:0 20px 40px rgba(37,99,235,.25); }
    .spec-card { background:#fff;border:1px solid #f0f0f0;border-radius:1.5rem;padding:1.5rem 2rem;transition:all .3s; }
    .spec-card:hover { border-color:#2563eb;box-shadow:0 8px 30px rgba(37,99,235,.08); }
    .review-card { background:#fff;border:1px solid #f0f0f0;border-radius:2rem;padding:2rem; }
    .tab-btn { padding:10px 28px;border-radius:999px;font-size:10px;font-weight:900;letter-spacing:.15em;text-transform:uppercase;transition:all .3s;cursor:pointer; }
    .tab-btn.active { background:#111;color:#fff; }
    .tab-btn:not(.active) { background:#fff;color:#9ca3af;border:1px solid #f0f0f0; }
    .tab-btn:not(.active):hover { border-color:#111;color:#111; }
    .qty-btn { width:44px;height:44px;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900;color:#9ca3af;transition:color .2s; }
    .qty-btn:hover { color:#111; }
</style>

<div class="min-h-screen bg-[#f8f8f6] pt-10 pb-24">
<div class="max-w-7xl mx-auto px-6 lg:px-10">

    {{-- ── BREADCRUMB ────────────────────────────────────────────────── --}}
    <div class="flex items-center gap-2 mb-10 text-[10px] font-black uppercase tracking-widest text-gray-300">
        <a href="{{ route('home') }}" class="hover:text-gray-600 transition-colors">Home</a>
        <span>›</span>
        <a href="{{ route('products.index') }}" class="hover:text-gray-600 transition-colors">Products</a>
        <span>›</span>
        <span class="text-gray-500">{{ $product->name }}</span>
    </div>

    {{-- ── MAIN GRID ─────────────────────────────────────────────────── --}}
    <div class="grid lg:grid-cols-2 gap-16 mb-24 items-start">

        {{-- LEFT: Gallery --}}
        <div x-data="{ active: '{{ $product->images->first()?->image_path }}', zoom: false }" class="sticky top-28 space-y-5">

            {{-- Main Image --}}
            <div @click="zoom=true"
                 class="relative bg-white rounded-[2.5rem] overflow-hidden aspect-square shadow-sm border border-gray-100 cursor-zoom-in group">
                <img :src="'/storage/'+active" alt="{{ $product->name }}"
                     class="w-full h-full object-contain p-12 group-hover:scale-105 transition-transform duration-700 ease-out">

                @if($product->discount_percent > 0)
                <div class="absolute top-6 left-6 bg-red-500 text-white text-[10px] font-black px-3 py-1.5 rounded-xl shadow-lg">
                    −{{ $product->discount_percent }}% OFF
                </div>
                @endif

                <div class="absolute bottom-6 right-6 w-11 h-11 bg-white border border-gray-100 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-md">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            {{-- Thumbnails --}}
            @if($product->images->count() > 1)
            <div class="flex gap-3 overflow-x-auto pb-2 no-scrollbar">
                @foreach($product->images as $img)
                <button @click="active='{{ $img->image_path }}'"
                        :class="active==='{{ $img->image_path }}' ? 'border-gray-900 shadow-md' : 'border-gray-100 hover:border-gray-300'"
                        class="flex-shrink-0 w-20 h-20 bg-white border-2 rounded-2xl overflow-hidden p-2 transition-all duration-300">
                    <img src="{{ $img->url }}" alt="" class="w-full h-full object-contain">
                </button>
                @endforeach
            </div>
            @endif

            {{-- Zoom Modal --}}
            <div x-show="zoom" x-cloak @click.self="zoom=false" @keydown.escape.window="zoom=false"
                 class="fixed inset-0 z-[999] bg-black/80 backdrop-blur-sm flex items-center justify-center p-8" x-transition>
                <button @click="zoom=false" class="absolute top-6 right-6 text-white/60 hover:text-white">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <img :src="'/storage/'+active" class="max-w-full max-h-full object-contain rounded-2xl shadow-2xl">
            </div>
        </div>

        {{-- RIGHT: Product Info --}}
        <div class="pt-4 flex flex-col gap-8">

            {{-- Brand + Status --}}
            <div class="flex items-center gap-3 flex-wrap">
                @if($product->brand)
                <a href="{{ route('products.index', ['brand' => $product->brand->slug]) }}"
                   class="tag-pill bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all">
                    {{ $product->brand->name }}
                </a>
                @endif
                <span class="tag-pill {{ $product->is_in_stock ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $product->is_in_stock ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}"></span>
                    {{ $product->is_in_stock ? 'In Stock' : 'Out of Stock' }}
                </span>
                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">SKU: {{ $product->sku }}</span>
            </div>

            {{-- Title --}}
            <h1 class="text-4xl lg:text-5xl font-black text-gray-900 tracking-tight leading-tight">{{ $product->name }}</h1>

            {{-- Rating --}}
            @php $avgRating = $product->average_rating; $reviewCount = $product->reviews->count(); @endphp
            <div class="flex items-center gap-4">
                <div class="flex text-yellow-400">
                    @for($s=1;$s<=5;$s++)
                    <svg class="w-5 h-5 {{ $s<=$avgRating?'fill-current':'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <span class="font-black text-gray-900">{{ $avgRating }}</span>
                <a href="#reviews" class="text-sm font-bold text-gray-400 hover:text-blue-600 transition-colors">({{ $reviewCount }} reviews)</a>
            </div>

            {{-- Price --}}
            <div class="p-8 bg-white rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-baseline gap-4 mb-1">
                    <span class="text-5xl font-black text-gray-900 tracking-tight">₹{{ number_format($product->effective_price, 0) }}</span>
                    @if($product->sale_price && $product->discount_percent > 0)
                    <span class="text-2xl text-gray-300 line-through font-bold">₹{{ number_format($product->price, 0) }}</span>
                    <span class="tag-pill bg-green-50 text-green-600">Save {{ $product->discount_percent }}%</span>
                    @endif
                </div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-2">Includes all taxes & official warranty</p>
            </div>

            {{-- Add to Cart --}}
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="flex flex-col sm:flex-row gap-4 items-stretch">
                    {{-- Qty --}}
                    <div class="flex items-center bg-white border border-gray-100 rounded-2xl px-2 shrink-0 shadow-sm">
                        <button type="button" onclick="adjustQty(-1)" class="qty-btn">−</button>
                        <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $product->stock_qty }}"
                               class="w-12 text-center bg-transparent border-none font-black text-gray-900 focus:ring-0 text-lg">
                        <button type="button" onclick="adjustQty(1)" class="qty-btn">+</button>
                    </div>

                    {{-- CTA --}}
                    <div class="flex-1 flex gap-3">
                        @if($product->is_in_stock)
                        <button type="submit" class="btn-primary flex-1 h-16 shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            Add to Bag
                        </button>
                        @else
                        <button disabled class="flex-1 h-16 bg-gray-100 text-gray-400 font-black rounded-2xl uppercase tracking-widest text-[10px] cursor-not-allowed">Out of Stock</button>
                        @endif
                        @auth
                        <button type="button" onclick="toggleWishlist({{ $product->id }},this)" id="wishlist-btn"
                                class="w-16 h-16 shrink-0 bg-white border-2 {{ $inWishlist?'border-red-500 text-red-500':'border-gray-100 text-gray-300' }} hover:border-red-500 hover:text-red-500 rounded-2xl transition-all flex items-center justify-center group shadow-sm">
                            <svg class="w-6 h-6 transition-transform group-hover:scale-125" fill="{{ $inWishlist?'currentColor':'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        @endauth
                    </div>
                </div>
            </form>

            {{-- Perks --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="flex items-center gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-2xl">🛡️</span>
                    <div>
                        <p class="text-[10px] font-black text-gray-800 uppercase tracking-widest">1 Year Warranty</p>
                        <p class="text-[10px] font-bold text-gray-400 mt-0.5">Official manufacturer cover</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-2xl">⚡</span>
                    <div>
                        <p class="text-[10px] font-black text-gray-800 uppercase tracking-widest">Fast Shipping</p>
                        <p class="text-[10px] font-bold text-gray-400 mt-0.5">Delivery within 2–4 days</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── TABS ──────────────────────────────────────────────────────────── --}}
    <div x-data="{ tab: 'specs' }" class="mb-24">
        <div class="flex gap-3 mb-12 flex-wrap">
            @foreach(['specs'=>'Technical Specs','description'=>'Description','reviews'=>"Reviews ({$reviewCount})"] as $k=>$lbl)
            <button @click="tab='{{ $k }}'" :class="tab==='{{ $k }}'?'active':''" class="tab-btn">{{ $lbl }}</button>
            @endforeach
        </div>

        {{-- Specs --}}
        <div x-show="tab==='specs'" x-transition>
            @if($product->specifications->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($product->specifications as $spec)
                <div class="spec-card">
                    <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-2">{{ $spec->key }}</p>
                    <p class="text-lg font-black text-gray-900 tracking-tight">{{ $spec->value }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="py-20 text-center bg-white rounded-3xl border border-gray-100">
                <p class="text-gray-400 font-bold text-sm">No specifications listed.</p>
            </div>
            @endif
        </div>

        {{-- Description --}}
        <div x-show="tab==='description'" x-transition>
            <div class="bg-white rounded-3xl border border-gray-100 p-10 prose prose-gray max-w-none shadow-sm text-gray-600 leading-relaxed">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>

        {{-- Reviews --}}
        <div x-show="tab==='reviews'" x-transition class="space-y-10" id="reviews">
            <div class="flex flex-col md:flex-row gap-8 bg-white border border-gray-100 rounded-3xl p-10 shadow-sm items-center">
                <div class="text-center shrink-0">
                    <div class="text-7xl font-black text-gray-900 tracking-tight">{{ $avgRating }}</div>
                    <div class="flex justify-center text-yellow-400 my-2">
                        @for($s=1;$s<=5;$s++)<svg class="w-5 h-5 {{ $s<=$avgRating?'fill-current':'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                    </div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $reviewCount }} Reviews</p>
                </div>
                <div class="flex-1 space-y-3 w-full">
                    @foreach([5,4,3,2,1] as $star)
                    @php $cnt=$product->reviews->where('rating',$star)->count(); $pct=$reviewCount>0?($cnt/$reviewCount)*100:0; @endphp
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-black text-gray-400 w-6">{{ $star }}</span>
                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full transition-all" style="width:{{ $pct }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-gray-400 w-6 text-right">{{ $cnt }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                @forelse($product->reviews->where('is_approved',true) as $review)
                <div class="review-card shadow-sm">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center font-black text-sm">
                                {{ strtoupper(substr($review->user->name,0,2)) }}
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 text-sm">{{ $review->user->name }}</h4>
                                <p class="text-[10px] font-bold text-gray-400">{{ $review->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="flex text-yellow-400">
                            @for($s=1;$s<=5;$s++)<svg class="w-4 h-4 {{ $s<=$review->rating?'fill-current':'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                        </div>
                    </div>
                    @if($review->title)<h5 class="font-black text-gray-900 mb-2">{{ $review->title }}</h5>@endif
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $review->comment }}</p>
                </div>
                @empty
                <div class="col-span-full py-20 text-center bg-white border border-dashed border-gray-200 rounded-3xl">
                    <div class="text-4xl mb-3">💬</div>
                    <p class="text-gray-400 font-bold text-sm">No reviews yet. Be the first!</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── RELATED PRODUCTS ──────────────────────────────────────────────── --}}
    @if($relatedProducts->isNotEmpty())
    <section>
        <div class="flex items-center gap-6 mb-8">
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">You May Also Like</h2>
            <div class="h-px bg-gray-200 flex-1"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($relatedProducts as $rp)
            <a href="{{ route('products.show', $rp->slug) }}" class="group block">
                <div class="bg-white rounded-3xl border border-gray-100 p-4 hover:shadow-lg hover:-translate-y-1 transition-all duration-400">
                    <div class="aspect-square rounded-2xl bg-gray-50 overflow-hidden mb-4">
                        <img src="{{ $rp->primary_image_url }}" alt="{{ $rp->name }}" class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-1">{{ $rp->brand?->name }}</p>
                    <h3 class="font-black text-gray-900 text-sm leading-tight line-clamp-2 mb-2">{{ $rp->name }}</h3>
                    <p class="font-black text-gray-900">₹{{ number_format($rp->effective_price, 0) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
</div>

@push('scripts')
<script>
function adjustQty(d){const i=document.getElementById('qty');const v=parseInt(i.value)+d;if(v>=parseInt(i.min)&&v<=parseInt(i.max))i.value=v;}
async function toggleWishlist(id,btn){
    const r=await fetch(`/wishlist/${id}/toggle`,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}});
    const data=await r.json();const svg=btn.querySelector('svg');
    if(data.added){svg.setAttribute('fill','currentColor');btn.classList.add('border-red-500','text-red-500');btn.classList.remove('border-gray-100','text-gray-300');}
    else{svg.setAttribute('fill','none');btn.classList.remove('border-red-500','text-red-500');btn.classList.add('border-gray-100','text-gray-300');}
}
</script>
@endpush
@endsection
