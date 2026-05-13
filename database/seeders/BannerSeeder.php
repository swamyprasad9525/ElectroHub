<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title'       => 'Up to 40% OFF on Smartphones',
                'subtitle'    => 'Shop the latest flagship phones from Apple, Samsung & more',
                'image'       => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?q=80&w=1600',
                'link'        => '/products?category=smartphones',
                'button_text' => 'Shop Now',
                'position'    => 'home_hero',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'title'       => 'New Arrivals — Laptops 2024',
                'subtitle'    => 'Gaming, Ultrabooks, and Business Laptops at best prices',
                'image'       => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=1600',
                'link'        => '/products?category=laptops',
                'button_text' => 'Explore',
                'position'    => 'home_hero',
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'title'       => 'Premium Audio Experience',
                'subtitle'    => 'Bose, Sony, JBL — Free shipping above ₹999',
                'image'       => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?q=80&w=1600',
                'link'        => '/products?category=audio',
                'button_text' => 'Listen Now',
                'position'    => 'home_hero',
                'sort_order'  => 3,
                'is_active'   => true,
            ],
            [
                'title'       => 'TV Sale — Up to 30% OFF',
                'subtitle'    => 'OLED, QLED & Smart TVs',
                'image'       => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?q=80&w=800',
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
