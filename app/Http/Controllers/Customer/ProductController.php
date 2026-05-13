<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['primaryImage', 'brand', 'reviews', 'category']);

        // Filters
        if ($request->filled('category')) {
            $categories = (array) $request->category;
            $categoryIds = Category::whereIn('slug', $categories)->pluck('id');
            
            if ($categoryIds->isNotEmpty()) {
                $allIds = Category::whereIn('parent_id', $categoryIds)->pluck('id')->merge($categoryIds);
                $query->whereIn('category_id', $allIds);
            }
        }
        if ($request->filled('brands')) {
            $brands = (array) $request->brands;
            $brandIds = Brand::whereIn('slug', $brands)->pluck('id');
            if ($brandIds->isNotEmpty()) {
                $query->whereIn('brand_id', $brandIds);
            }
        }
        if ($request->filled('minPrice')) {
            $minPrice = (float) $request->minPrice;
            $query->where(function ($q) use ($minPrice) {
                $q->where(function ($q1) use ($minPrice) {
                    $q1->whereNotNull('sale_price')->where('sale_price', '>=', $minPrice);
                })->orWhere(function ($q2) use ($minPrice) {
                    $q2->whereNull('sale_price')->where('price', '>=', $minPrice);
                });
            });
        }
        if ($request->filled('maxPrice')) {
            $maxPrice = (float) $request->maxPrice;
            $query->where(function ($q) use ($maxPrice) {
                $q->where(function ($q1) use ($maxPrice) {
                    $q1->whereNotNull('sale_price')->where('sale_price', '<=', $maxPrice);
                })->orWhere(function ($q2) use ($maxPrice) {
                    $q2->whereNull('sale_price')->where('price', '<=', $maxPrice);
                });
            });
        }
        if ($request->filled('rating')) {
            $rating = (float) $request->rating;
            $approvedReviews = Review::where('is_approved', true)->get(['product_id', 'rating']);
            $productIds = $approvedReviews->groupBy('product_id')->filter(function ($reviews) use ($rating) {
                return $reviews->avg('rating') >= $rating;
            })->keys();
            
            $query->whereIn('_id', $productIds);
        }
        if ($request->boolean('inStock')) {
            $query->where('stock_qty', '>', 0);
        }

        // Sorting
        switch ($request->input('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderByDesc('views');
                break;
            default: // newest
                $query->latest();
        }

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::active()->whereNull('parent_id')->with('children')->get();
        $brands     = Brand::active()->get();

        $priceRange = [
            'min' => Product::active()->min('price') ?? 0,
            'max' => Product::active()->max('price') ?? 100000,
        ];

        return view('customer.products.index', compact(
            'products', 'categories', 'brands', 'priceRange'
        ));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with(['images', 'specifications', 'brand', 'category', 'reviews.user'])
            ->firstOrFail();

        // Increment view count
        $product->increment('views');

        // Related products (same category, excluding current)
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('primaryImage')
            ->limit(4)
            ->get();

        // Check if in wishlist
        $inWishlist = false;
        if (auth()->check()) {
            $inWishlist = Wishlist::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        }

        // User already reviewed?
        $userReview = null;
        if (auth()->check()) {
            $userReview = Review::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->first();
        }

        return view('customer.products.show', compact(
            'product', 'relatedProducts', 'inWishlist', 'userReview'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');

        $products = Product::active()
            ->fullTextSearch($query)
            ->with(['primaryImage', 'brand'])
            ->paginate(12)
            ->withQueryString();

        $categories = Category::active()->whereNull('parent_id')->get();
        $brands     = Brand::active()->get();

        return view('customer.search.index', compact('products', 'query', 'categories', 'brands'));
    }

    public function submitReview(Request $request, Product $product)
    {
        $request->validate([
            'rating'  => 'required|integer|between:1,5',
            'title'   => 'nullable|string|max:100',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $product->id],
            [
                'rating'      => $request->rating,
                'title'       => $request->title,
                'comment'     => $request->comment,
                'is_approved' => false,
            ]
        );

        return redirect()->back()->with('success', 'Review submitted! It will appear after approval.');
    }
}
