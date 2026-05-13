<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'      => 'Smartphones',
                'slug'      => 'smartphones',
                'image'     => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'Android Phones', 'slug' => 'android-phones'],
                    ['name' => 'iPhones', 'slug' => 'iphones'],
                    ['name' => 'Budget Phones', 'slug' => 'budget-phones'],
                ],
            ],
            [
                'name'      => 'Laptops',
                'slug'      => 'laptops',
                'image'     => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'Gaming Laptops', 'slug' => 'gaming-laptops'],
                    ['name' => 'Ultrabooks', 'slug' => 'ultrabooks'],
                    ['name' => 'Business Laptops', 'slug' => 'business-laptops'],
                ],
            ],
            [
                'name'      => 'Tablets',
                'slug'      => 'tablets',
                'image'     => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'iPad', 'slug' => 'ipad'],
                    ['name' => 'Android Tablets', 'slug' => 'android-tablets'],
                ],
            ],
            [
                'name'      => 'Audio',
                'slug'      => 'audio',
                'image'     => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'Headphones', 'slug' => 'headphones'],
                    ['name' => 'Earbuds', 'slug' => 'earbuds'],
                    ['name' => 'Speakers', 'slug' => 'speakers'],
                ],
            ],
            [
                'name'      => 'TVs & Displays',
                'slug'      => 'tvs-displays',
                'image'     => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'Smart TVs', 'slug' => 'smart-tvs'],
                    ['name' => 'Monitors', 'slug' => 'monitors'],
                ],
            ],
            [
                'name'      => 'Cameras',
                'slug'      => 'cameras',
                'image'     => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'DSLR Cameras', 'slug' => 'dslr-cameras'],
                    ['name' => 'Action Cameras', 'slug' => 'action-cameras'],
                ],
            ],
            [
                'name'      => 'Accessories',
                'slug'      => 'accessories',
                'image'     => 'https://images.unsplash.com/photo-1511384013446-d24e16d4128b?q=80&w=400',
                'is_active' => true,
                'children'  => [
                    ['name' => 'Phone Cases', 'slug' => 'phone-cases'],
                    ['name' => 'Chargers & Cables', 'slug' => 'chargers-cables'],
                    ['name' => 'Power Banks', 'slug' => 'power-banks'],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $children = $catData['children'] ?? [];
            unset($catData['children']);

            $parent = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['is_active' => true])
            );

            foreach ($children as $index => $child) {
                Category::updateOrCreate(
                    ['slug' => $child['slug']],
                    [
                        'name'       => $child['name'],
                        'slug'       => $child['slug'],
                        'parent_id'  => $parent->id,
                        'is_active'  => true,
                        'sort_order' => $index,
                    ]
                );
            }
        }
    }
}
