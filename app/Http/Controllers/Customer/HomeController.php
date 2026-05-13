<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $heroBanners    = Banner::active()->position('home_hero')->get();
        $middleBanners  = Banner::active()->position('home_middle')->get();
        $categories     = Category::active()->whereNull('parent_id')->with('children')->limit(8)->get();
        $featuredProducts = Product::featured()->with(['primaryImage', 'brand', 'reviews'])->limit(8)->get();
        $newArrivals    = Product::active()->with(['primaryImage', 'brand', 'reviews'])->latest()->limit(8)->get();
        $brands         = Brand::active()->limit(12)->get();

        return view('customer.home.index', compact(
            'heroBanners',
            'middleBanners',
            'categories',
            'featuredProducts',
            'newArrivals',
            'brands'
        ));
    }
}
