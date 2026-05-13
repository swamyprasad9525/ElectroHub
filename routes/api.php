<?php

use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\WishlistController;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ─── Cart API ────────────────────────────────────────────────────────────────

Route::post('/cart/add', [CartController::class, 'add'])->name('api.cart.add');
Route::patch('/cart/{cartId}', [CartController::class, 'update'])->name('api.cart.update');
Route::delete('/cart/{cartId}', [CartController::class, 'remove'])->name('api.cart.remove');

// ─── Wishlist API ─────────────────────────────────────────────────────────────

Route::middleware('auth')->post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])
    ->name('api.wishlist.toggle');

// ─── Product Search Autocomplete ─────────────────────────────────────────────

Route::get('/search/autocomplete', function (Request $request) {
    $term = $request->input('q', '');

    if (strlen($term) < 2) {
        return '';
    }

    $products = \App\Models\Product::active()
        ->where('name', 'like', '%' . $term . '%')
        ->with('primaryImage')
        ->limit(6)
        ->get();

    return view('customer.layouts.partials.search-results', compact('products', 'term'));
})->name('api.search.autocomplete');

// ─── Coupon Validate ─────────────────────────────────────────────────────────

Route::post('/coupon/validate', function (Request $request) {
    $request->validate([
        'code'     => 'required|string',
        'subtotal' => 'required|numeric|min:0',
    ]);

    $coupon = Coupon::where('code', strtoupper($request->code))->first();

    if (!$coupon || !$coupon->isValid()) {
        return response()->json(['valid' => false, 'message' => 'Invalid or expired coupon.']);
    }

    if ($request->subtotal < $coupon->min_order) {
        return response()->json([
            'valid'   => false,
            'message' => 'Minimum order ₹' . number_format($coupon->min_order, 0) . ' required.',
        ]);
    }

    $discount = $coupon->calculateDiscount((float) $request->subtotal);

    return response()->json([
        'valid'          => true,
        'discount'       => $discount,
        'discount_label' => $coupon->discount_label,
        'message'        => 'Coupon applied! You save ' . $coupon->discount_label,
    ]);
})->name('api.coupon.validate');

// ─── Product Filter API ───────────────────────────────────────────────────────

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/products/filter', [\App\Http\Controllers\Api\ProductFilterController::class, 'filter'])
        ->name('api.products.filter');
});

// ─── End of API Routes ────────────────────────────────────────────────────────

