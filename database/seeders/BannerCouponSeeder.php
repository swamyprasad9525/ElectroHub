<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title'       => 'Up to 40% OFF on Smartphones',
                'subtitle'    => 'Shop the latest flagship phones from Apple, Samsung & more',
                'image'       => 'banners/hero-1.jpg',
                'link'        => '/products?category=smartphones',
                'button_text' => 'Shop Now',
                'position'    => 'home_hero',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'title'       => 'New Arrivals — Laptops 2024',
                'subtitle'    => 'Gaming, Ultrabooks, and Business Laptops at best prices',
                'image'       => 'banners/hero-2.jpg',
                'link'        => '/products?category=laptops',
                'button_text' => 'Explore',
                'position'    => 'home_hero',
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'title'       => 'Premium Audio Experience',
                'subtitle'    => 'Bose, Sony, JBL — Free shipping above ₹999',
                'image'       => 'banners/hero-3.jpg',
                'link'        => '/products?category=audio',
                'button_text' => 'Listen Now',
                'position'    => 'home_hero',
                'sort_order'  => 3,
                'is_active'   => true,
            ],
            [
                'title'       => 'TV Sale — Up to 30% OFF',
                'subtitle'    => 'OLED, QLED & Smart TVs',
                'image'       => 'banners/mid-1.jpg',
                'link'        => '/products?category=tvs-displays',
                'button_text' => 'View Deals',
                'position'    => 'home_middle',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['title' => $banner['title']],
                $banner
            );
        }
    }
}

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            ['code' => 'WELCOME10', 'type' => 'percent', 'discount' => 10, 'min_order' => 999,  'max_uses' => 1000, 'expires_at' => now()->addYear()],
            ['code' => 'FLAT500',   'type' => 'flat',    'discount' => 500, 'min_order' => 2999, 'max_uses' => 500,  'expires_at' => now()->addMonths(6)],
            ['code' => 'SAVE20',    'type' => 'percent', 'discount' => 20, 'min_order' => 4999,  'max_uses' => 200,  'expires_at' => now()->addMonths(3)],
            ['code' => 'NEW1000',   'type' => 'flat',    'discount' => 1000, 'min_order' => 9999,'max_uses' => 100,  'expires_at' => now()->addMonths(2)],
            ['code' => 'GADGET15',  'type' => 'percent', 'discount' => 15, 'min_order' => 1999,  'max_uses' => 0,    'expires_at' => null],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(
                ['code' => $coupon['code']],
                array_merge($coupon, ['is_active' => true])
            );
        }
    }
}

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name'           => 'ElectroHub',
            'site_email'          => 'support@electrohub.com',
            'site_phone'          => '+91 98765 43210',
            'tax_rate'            => '18',
            'shipping_charge'     => '50',
            'free_shipping_above' => '999',
            'address'             => '123 Tech Street, Electronic City, Bangalore - 560100, Karnataka, India',
            'maintenance_mode'    => '0',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
