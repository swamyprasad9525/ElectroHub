<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Apple',     'slug' => 'apple',     'logo' => 'https://logo.clearbit.com/apple.com'],
            ['name' => 'Samsung',   'slug' => 'samsung',   'logo' => 'https://logo.clearbit.com/samsung.com'],
            ['name' => 'Sony',      'slug' => 'sony',      'logo' => 'https://logo.clearbit.com/sony.com'],
            ['name' => 'LG',        'slug' => 'lg',        'logo' => 'https://logo.clearbit.com/lg.com'],
            ['name' => 'Xiaomi',    'slug' => 'xiaomi',    'logo' => 'https://logo.clearbit.com/mi.com'],
            ['name' => 'OnePlus',   'slug' => 'oneplus',   'logo' => 'https://logo.clearbit.com/oneplus.com'],
            ['name' => 'Dell',      'slug' => 'dell',      'logo' => 'https://logo.clearbit.com/dell.com'],
            ['name' => 'HP',        'slug' => 'hp',        'logo' => 'https://logo.clearbit.com/hp.com'],
            ['name' => 'Lenovo',    'slug' => 'lenovo',    'logo' => 'https://logo.clearbit.com/lenovo.com'],
            ['name' => 'Asus',      'slug' => 'asus',      'logo' => 'https://logo.clearbit.com/asus.com'],
            ['name' => 'Bose',      'slug' => 'bose',      'logo' => 'https://logo.clearbit.com/bose.com'],
            ['name' => 'JBL',       'slug' => 'jbl',       'logo' => 'https://logo.clearbit.com/jbl.com'],
            ['name' => 'Canon',     'slug' => 'canon',     'logo' => 'https://logo.clearbit.com/canon.com'],
            ['name' => 'Nikon',     'slug' => 'nikon',     'logo' => 'https://logo.clearbit.com/nikon.com'],
            ['name' => 'GoPro',     'slug' => 'gopro',     'logo' => 'https://logo.clearbit.com/gopro.com'],
            ['name' => 'Microsoft', 'slug' => 'microsoft', 'logo' => 'https://logo.clearbit.com/microsoft.com'],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => $brand['slug']],
                array_merge($brand, ['is_active' => true])
            );
        }
    }
}
