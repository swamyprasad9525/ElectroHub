<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductFilterController extends Controller
{
    public function filter(Request $request): JsonResponse
    {
        $query = Product::active()->with(['brand', 'category', 'images', 'reviews']);

        // Category Filter (including children)
        if ($request->filled('category')) {
            $categories = (array) $request->category;
            $categoryIds = \App\Models\Category::whereIn('slug', $categories)->pluck('id');
            if ($categoryIds->isNotEmpty()) {
                $allIds = \App\Models\Category::whereIn('parent_id', $categoryIds)->pluck('id')->merge($categoryIds);
                $query->whereIn('category_id', $allIds);
            }
        }

        // Brand Filter
        if ($request->filled('brands')) {
            $brands = (array) $request->brands;
            $brandIds = \App\Models\Brand::whereIn('slug', $brands)->pluck('id');
            if ($brandIds->isNotEmpty()) {
                $query->whereIn('brand_id', $brandIds);
            }
        }

        // Price Range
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

        // Stock Status
        if ($request->boolean('inStock')) {
            $query->where('stock_qty', '>', 0);
        }

        // Sorting
        match ($request->get('sort', 'newest')) {
            'price_low'   => $query->orderBy('price', 'asc'),
            'price_high'  => $query->orderBy('price', 'desc'),
            'popular'     => $query->orderByDesc('views'),
            default       => $query->latest(),
        };

        $products = $query->paginate(12);

        // Map items to include necessary URLs for the frontend
        $items = collect($products->items())->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
                'effective_price' => $product->effective_price,
                'discount_percent' => $product->discount_percent,
                'primary_image_url' => $product->primary_image_url,
                'brand_name' => optional($product->brand)->name,
                'is_in_stock' => $product->is_in_stock,
                'is_featured' => $product->is_featured,
                'show_url' => route('products.show', $product->slug),
            ];
        });

        return response()->json([
            'products'     => $items,
            'total'        => $products->total(),
            'current_page' => $products->currentPage(),
            'last_page'    => $products->lastPage(),
            'per_page'     => $products->perPage(),
        ]);
    }
}
