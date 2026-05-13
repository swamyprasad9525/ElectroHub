<?php

namespace App\Providers;

use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
        $this->app->singleton(PaymentService::class);
        $this->app->bind(OrderService::class, function ($app) {
            return new OrderService($app->make(CartService::class));
        });
    }

    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::defaultView('vendor.pagination.tailwind');

        // Share site settings globally
        view()->composer('*', function ($view) {
            $settings = Cache::remember('site_settings', 3600, function () {
                return \App\Models\Setting::pluck('value', 'key')->toArray();
            });
            $view->with('siteSettings', $settings);
        });
    }
}
