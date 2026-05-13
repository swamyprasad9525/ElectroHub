<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PageController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// ─── Customer / Public Routes ────────────────────────────────────────────────

Route::middleware(['web', App\Http\Middleware\CartCountMiddleware::class])->group(function () {

    // Homepage
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/track-order', [OrderController::class, 'track'])->name('track.order');
    Route::post('/track-order', [OrderController::class, 'trackStatus'])->name('orders.track.status');

    // Static Pages
    Route::get('/about',   [PageController::class, 'about'])->name('about');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');
    Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/search', [ProductController::class, 'search'])->name('products.search');

    // Cart (accessible to guests)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
    Route::delete('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

    // Auth Routes (Breeze style)
    Route::middleware('guest')->group(function () {
        Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('/register', [RegisteredUserController::class, 'store']);

        Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

        Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])->name('password.email');
        Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('/reset-password', [\App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

        // Checkout (auth required)
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/checkout/{order}/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
        Route::post('/checkout/{order}/payment-success', [CheckoutController::class, 'paymentSuccess'])->name('checkout.payment.success');

        // Reviews
        Route::post('/product/{product}/review', [ProductController::class, 'submitReview'])->name('products.review');

        // Wishlist
        Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
        Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'remove'])->name('wishlist.remove');
        Route::get('/account/wishlist', [WishlistController::class, 'index'])->name('account.wishlist');

        // My Account
        Route::prefix('account')->name('account.')->group(function () {
            Route::get('/',         [AccountController::class, 'dashboard'])->name('dashboard');
            Route::get('/profile',  [AccountController::class, 'editProfile'])->name('profile');
            Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
            Route::post('/password', [AccountController::class, 'changePassword'])->name('password.update');

            // Addresses
            Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
            Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
            Route::put('/addresses/{address}', [AccountController::class, 'updateAddress'])->name('addresses.update');
            Route::delete('/addresses/{address}', [AccountController::class, 'deleteAddress'])->name('addresses.delete');
            Route::patch('/addresses/{address}/default', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');

            // Orders
            Route::get('/orders',         [OrderController::class, 'index'])->name('orders');
            Route::get('/orders/{order}',  [OrderController::class, 'show'])->name('orders.show');
            Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
            Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
        });
    });
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['web', 'auth', App\Http\Middleware\AdminMiddleware::class])
    ->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Products
        Route::get('/products/export', [Admin\ProductController::class, 'exportCsv'])->name('products.export');
        Route::post('/products/bulk', [Admin\ProductController::class, 'bulkAction'])->name('products.bulk');
        Route::resource('products', Admin\ProductController::class);

        // Categories
        Route::resource('categories', Admin\CategoryController::class);

        // Brands
        Route::resource('brands', Admin\BrandController::class);

        // Orders
        Route::get('/orders',                      [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',              [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status',      [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/orders/{order}/invoice',      [Admin\OrderController::class, 'invoice'])->name('orders.invoice');

        // Users
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}/toggle-block', [Admin\UserController::class, 'toggleBlock'])->name('users.toggle-block');

        // Coupons
        Route::patch('/coupons/{coupon}/toggle', [Admin\CouponController::class, 'toggle'])->name('coupons.toggle');
        Route::resource('coupons', Admin\CouponController::class);

        // Reviews
        Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/approve', [Admin\ReviewController::class, 'approve'])->name('reviews.approve');
        Route::patch('/reviews/{review}/reject',  [Admin\ReviewController::class, 'reject'])->name('reviews.reject');
        Route::delete('/reviews/{review}',         [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

        // Banners
        Route::resource('banners', Admin\BannerController::class);

        // Reports
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [Admin\ReportController::class, 'exportCsv'])->name('reports.export');

        // Settings
        Route::get('/settings', [Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');

        // Robust Image Upload API (Internal)
        Route::post('/images/upload', function (Illuminate\Http\Request $request) {
            $request->validate([
                'image' => 'required|image|max:5120', // 5MB
            ]);

            try {
                $path = $request->file('image')->store('temp/uploads', 'public');
                return response()->json([
                    'success' => true,
                    'path'    => $path,
                    'url'     => asset('storage/' . $path)
                ]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
        })->name('images.upload');
    });