<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Smartphones
            ['name' => 'iPhone 15 Pro Max', 'category' => 'iphones', 'brand' => 'apple', 'price' => 134900, 'sale_price' => 129900, 'stock' => 50, 'featured' => true,
             'specs' => ['Display' => '6.7" Super Retina XDR', 'Chip' => 'Apple A17 Pro', 'Camera' => '48MP Triple Camera', 'Battery' => '4422 mAh', 'Storage' => '256GB']],
            ['name' => 'Samsung Galaxy S24 Ultra', 'category' => 'android-phones', 'brand' => 'samsung', 'price' => 129999, 'sale_price' => 119999, 'stock' => 40, 'featured' => true,
             'specs' => ['Display' => '6.8" Dynamic AMOLED 2X', 'Processor' => 'Snapdragon 8 Gen 3', 'Camera' => '200MP Quad Camera', 'RAM' => '12GB', 'Storage' => '256GB']],
            ['name' => 'OnePlus 12', 'category' => 'android-phones', 'brand' => 'oneplus', 'price' => 64999, 'sale_price' => 59999, 'stock' => 60,
             'specs' => ['Display' => '6.82" LTPO AMOLED', 'Processor' => 'Snapdragon 8 Gen 3', 'Camera' => '50MP Triple Camera', 'RAM' => '12GB', 'Battery' => '5400 mAh']],
            ['name' => 'Xiaomi 14 Pro', 'category' => 'android-phones', 'brand' => 'xiaomi', 'price' => 94999, 'sale_price' => 89999, 'stock' => 35,
             'specs' => ['Display' => '6.73" LTPO AMOLED', 'Processor' => 'Snapdragon 8 Gen 3', 'Camera' => 'Leica 50MP', 'RAM' => '12GB', 'Charging' => '120W HyperCharge']],
            ['name' => 'iPhone 14', 'category' => 'iphones', 'brand' => 'apple', 'price' => 69900, 'sale_price' => 64900, 'stock' => 80,
             'specs' => ['Display' => '6.1" Super Retina XDR', 'Chip' => 'Apple A15 Bionic', 'Camera' => '12MP Dual Camera', 'Battery' => '3279 mAh', 'Storage' => '128GB']],
            ['name' => 'Redmi Note 13 Pro', 'category' => 'budget-phones', 'brand' => 'xiaomi', 'price' => 26999, 'sale_price' => 23999, 'stock' => 100,
             'specs' => ['Display' => '6.67" AMOLED', 'Processor' => 'Snapdragon 7s Gen 2', 'Camera' => '200MP Triple Camera', 'RAM' => '8GB', 'Battery' => '5000 mAh']],

            // Laptops
            ['name' => 'MacBook Pro 14" M3 Pro', 'category' => 'ultrabooks', 'brand' => 'apple', 'price' => 199900, 'sale_price' => 189900, 'stock' => 20, 'featured' => true,
             'specs' => ['Chip' => 'Apple M3 Pro', 'RAM' => '18GB Unified Memory', 'Storage' => '512GB SSD', 'Display' => '14.2" Liquid Retina XDR', 'Battery' => '22hr']],
            ['name' => 'Dell XPS 15', 'category' => 'ultrabooks', 'brand' => 'dell', 'price' => 159990, 'sale_price' => null, 'stock' => 15,
             'specs' => ['Processor' => 'Intel Core i7-13700H', 'RAM' => '16GB DDR5', 'Storage' => '512GB NVMe SSD', 'Display' => '15.6" OLED 3.5K', 'GPU' => 'RTX 4060']],
            ['name' => 'ASUS ROG Strix G16', 'category' => 'gaming-laptops', 'brand' => 'asus', 'price' => 134990, 'sale_price' => 124990, 'stock' => 25, 'featured' => true,
             'specs' => ['Processor' => 'Intel Core i9-13980HX', 'RAM' => '16GB DDR5', 'GPU' => 'RTX 4070 8GB', 'Display' => '16" FHD 240Hz', 'Storage' => '1TB SSD']],
            ['name' => 'HP Pavilion 15', 'category' => 'business-laptops', 'brand' => 'hp', 'price' => 64990, 'sale_price' => 59990, 'stock' => 45,
             'specs' => ['Processor' => 'Intel Core i5-1335U', 'RAM' => '8GB DDR4', 'Storage' => '512GB SSD', 'Display' => '15.6" FHD IPS', 'OS' => 'Windows 11']],
            ['name' => 'Lenovo ThinkPad X1 Carbon', 'category' => 'business-laptops', 'brand' => 'lenovo', 'price' => 149990, 'sale_price' => 139990, 'stock' => 12,
             'specs' => ['Processor' => 'Intel Core i7-1365U', 'RAM' => '16GB LPDDR5', 'Storage' => '512GB SSD', 'Display' => '14" IPS 2.8K', 'Weight' => '1.12 kg']],

            // Audio
            ['name' => 'Sony WH-1000XM5', 'category' => 'headphones', 'brand' => 'sony', 'price' => 29990, 'sale_price' => 24990, 'stock' => 60, 'featured' => true,
             'specs' => ['Type' => 'Over-ear', 'ANC' => 'Industry Leading ANC', 'Battery' => '30hr', 'Connectivity' => 'Bluetooth 5.2', 'Codec' => 'LDAC, AAC']],
            ['name' => 'Apple AirPods Pro 2nd Gen', 'category' => 'earbuds', 'brand' => 'apple', 'price' => 24900, 'sale_price' => 22900, 'stock' => 80,
             'specs' => ['Type' => 'In-ear TWS', 'ANC' => 'Adaptive Transparency', 'Battery' => '6hr + 24hr case', 'Chip' => 'Apple H2', 'Water Resistance' => 'IPX4']],
            ['name' => 'JBL Charge 5', 'category' => 'speakers', 'brand' => 'jbl', 'price' => 16999, 'sale_price' => 14499, 'stock' => 55,
             'specs' => ['Output' => '30W', 'Battery' => '20hr', 'Water Resistance' => 'IP67', 'Connectivity' => 'Bluetooth 5.1', 'Frequency' => '65Hz-20kHz']],
            ['name' => 'Bose QuietComfort 45', 'category' => 'headphones', 'brand' => 'bose', 'price' => 26900, 'sale_price' => null, 'stock' => 30,
             'specs' => ['Type' => 'Over-ear', 'ANC' => 'QuietComfort ANC', 'Battery' => '24hr', 'Connectivity' => 'Bluetooth 5.1', 'Modes' => 'Quiet/Aware']],
            ['name' => 'Samsung Galaxy Buds2 Pro', 'category' => 'earbuds', 'brand' => 'samsung', 'price' => 14999, 'sale_price' => 11999, 'stock' => 70,
             'specs' => ['Type' => 'In-ear TWS', 'ANC' => 'Intelligent ANC', 'Battery' => '5hr + 18hr case', 'Audio' => '24-bit Hi-Fi', 'Water' => 'IPX7']],

            // TVs & Displays
            ['name' => 'Samsung 65" QLED 4K TV', 'category' => 'smart-tvs', 'brand' => 'samsung', 'price' => 89990, 'sale_price' => 79990, 'stock' => 15, 'featured' => true,
             'specs' => ['Size' => '65 inches', 'Resolution' => '4K UHD', 'Panel' => 'QLED', 'Smart' => 'Tizen OS', 'HDR' => 'HDR10+ / Dolby Vision']],
            ['name' => 'LG C3 OLED 55"', 'category' => 'smart-tvs', 'brand' => 'lg', 'price' => 139990, 'sale_price' => 119990, 'stock' => 10,
             'specs' => ['Size' => '55 inches', 'Panel' => 'OLED evo', 'Resolution' => '4K 120Hz', 'Smart' => 'webOS 23', 'HDR' => 'Dolby Vision IQ']],
            ['name' => 'Dell UltraSharp 27" 4K Monitor', 'category' => 'monitors', 'brand' => 'dell', 'price' => 54990, 'sale_price' => 49990, 'stock' => 20,
             'specs' => ['Size' => '27 inches', 'Resolution' => '3840 x 2160 4K', 'Panel' => 'IPS', 'Refresh Rate' => '60Hz', 'Color' => '99% sRGB, 95% DCI-P3']],

            // Cameras
            ['name' => 'Canon EOS R50', 'category' => 'dslr-cameras', 'brand' => 'canon', 'price' => 64999, 'sale_price' => 59999, 'stock' => 18,
             'specs' => ['Sensor' => '24.2MP APS-C CMOS', 'Video' => '4K 30fps', 'AF' => 'Dual Pixel CMOS II', 'ISO' => '100-32000', 'Connectivity' => 'Wi-Fi, Bluetooth']],
            ['name' => 'GoPro HERO 12 Black', 'category' => 'action-cameras', 'brand' => 'gopro', 'price' => 43500, 'sale_price' => 39500, 'stock' => 30, 'featured' => true,
             'specs' => ['Video' => '5.3K60 / 4K120', 'Stabilization' => 'HyperSmooth 6.0', 'Water' => '10m waterproof', 'Battery' => '1720 mAh', 'Connectivity' => 'Wi-Fi, BT']],

            // Tablets
            ['name' => 'iPad Pro 12.9" M2', 'category' => 'ipad', 'brand' => 'apple', 'price' => 112900, 'sale_price' => null, 'stock' => 25, 'featured' => true,
             'specs' => ['Chip' => 'Apple M2', 'Display' => '12.9" Liquid Retina XDR', 'Storage' => '256GB', 'Camera' => '12MP Wide + 10MP Ultra Wide', 'Connectivity' => 'Wi-Fi 6E']],
            ['name' => 'Samsung Galaxy Tab S9+', 'category' => 'android-tablets', 'brand' => 'samsung', 'price' => 89999, 'sale_price' => 79999, 'stock' => 22,
             'specs' => ['Display' => '12.4" Dynamic AMOLED 2X', 'Processor' => 'Snapdragon 8 Gen 2', 'RAM' => '12GB', 'Storage' => '256GB', 'Battery' => '10090 mAh']],

            // Accessories
            ['name' => 'Apple MagSafe Charger 20W', 'category' => 'chargers-cables', 'brand' => 'apple', 'price' => 4900, 'sale_price' => null, 'stock' => 200,
             'specs' => ['Power' => '20W', 'Compatibility' => 'iPhone 12 and later', 'Cable' => 'USB-C to Lightning (1m)', 'Charging' => 'MagSafe 15W / Qi 7.5W']],
            ['name' => 'Anker PowerCore 26800 mAh', 'category' => 'power-banks', 'brand' => 'xiaomi', 'price' => 3999, 'sale_price' => 2999, 'stock' => 150,
             'specs' => ['Capacity' => '26800 mAh', 'Ports' => '2x USB-A, 1x USB-C', 'Output' => '18W Fast Charge', 'Size' => '161 x 73 x 22mm', 'Weight' => '472g']],

            // More Smartphones (to reach 50+)
            ['name' => 'Samsung Galaxy A54 5G', 'category' => 'android-phones', 'brand' => 'samsung', 'price' => 38999, 'sale_price' => 34999, 'stock' => 75],
            ['name' => 'Xiaomi Redmi 12C', 'category' => 'budget-phones', 'brand' => 'xiaomi', 'price' => 8999, 'sale_price' => 7999, 'stock' => 200],
            ['name' => 'OnePlus Nord CE 3', 'category' => 'android-phones', 'brand' => 'oneplus', 'price' => 24999, 'sale_price' => 22999, 'stock' => 90],
            ['name' => 'iPhone SE 3rd Gen', 'category' => 'iphones', 'brand' => 'apple', 'price' => 49900, 'sale_price' => 44900, 'stock' => 55],
            ['name' => 'Samsung Galaxy M34 5G', 'category' => 'budget-phones', 'brand' => 'samsung', 'price' => 18999, 'sale_price' => 16999, 'stock' => 120],

            // More Laptops
            ['name' => 'ASUS VivoBook 15', 'category' => 'business-laptops', 'brand' => 'asus', 'price' => 49990, 'sale_price' => 44990, 'stock' => 35],
            ['name' => 'HP Spectre x360 14', 'category' => 'ultrabooks', 'brand' => 'hp', 'price' => 179990, 'sale_price' => 164990, 'stock' => 10],
            ['name' => 'Lenovo IdeaPad Gaming 3', 'category' => 'gaming-laptops', 'brand' => 'lenovo', 'price' => 74990, 'sale_price' => 69990, 'stock' => 30],
            ['name' => 'Dell Inspiron 15 3520', 'category' => 'business-laptops', 'brand' => 'dell', 'price' => 52990, 'sale_price' => 47990, 'stock' => 40],

            // More Audio
            ['name' => 'Boat Rockerz 550', 'category' => 'headphones', 'brand' => 'jbl', 'price' => 2999, 'sale_price' => 1999, 'stock' => 300],
            ['name' => 'Sony WF-1000XM5 Earbuds', 'category' => 'earbuds', 'brand' => 'sony', 'price' => 24990, 'sale_price' => 21990, 'stock' => 45],
            ['name' => 'JBL Flip 6', 'category' => 'speakers', 'brand' => 'jbl', 'price' => 11999, 'sale_price' => 9999, 'stock' => 80],
            ['name' => 'Apple HomePod mini', 'category' => 'speakers', 'brand' => 'apple', 'price' => 9900, 'sale_price' => null, 'stock' => 40],

            // More TVs
            ['name' => 'Samsung 43" Crystal 4K TV', 'category' => 'smart-tvs', 'brand' => 'samsung', 'price' => 39990, 'sale_price' => 34990, 'stock' => 25],
            ['name' => 'LG 32" UltraWide Monitor', 'category' => 'monitors', 'brand' => 'lg', 'price' => 36990, 'sale_price' => 32990, 'stock' => 18],

            // More Cameras
            ['name' => 'Nikon Z50 Mirrorless', 'category' => 'dslr-cameras', 'brand' => 'nikon', 'price' => 69990, 'sale_price' => 64990, 'stock' => 15],
            ['name' => 'GoPro HERO 11 Black', 'category' => 'action-cameras', 'brand' => 'gopro', 'price' => 34999, 'sale_price' => 29999, 'stock' => 25],

            // More Accessories
            ['name' => 'USB-C 100W Fast Charger', 'category' => 'chargers-cables', 'brand' => 'samsung', 'price' => 2499, 'sale_price' => 1999, 'stock' => 500],
            ['name' => 'Xiaomi 33W Power Bank 20000', 'category' => 'power-banks', 'brand' => 'xiaomi', 'price' => 1799, 'sale_price' => 1499, 'stock' => 300],
            ['name' => 'Apple iPhone 15 Clear Case', 'category' => 'phone-cases', 'brand' => 'apple', 'price' => 3900, 'sale_price' => null, 'stock' => 200],
            ['name' => 'Samsung Galaxy S24 LED Cover', 'category' => 'phone-cases', 'brand' => 'samsung', 'price' => 2999, 'sale_price' => 2499, 'stock' => 150],

            // More Tablets
            ['name' => 'iPad 10th Gen 64GB', 'category' => 'ipad', 'brand' => 'apple', 'price' => 44900, 'sale_price' => 43900, 'stock' => 35],
            ['name' => 'Lenovo Tab P12 Pro', 'category' => 'android-tablets', 'brand' => 'lenovo', 'price' => 54990, 'sale_price' => 49990, 'stock' => 20],
        ];

        foreach ($products as $data) {
            $category = Category::where('slug', $data['category'])->first();
            $brand    = Brand::where('slug', $data['brand'])->first();

            if (!$category || !$brand) {
                continue;
            }

            $slug = \Illuminate\Support\Str::slug($data['name']);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name'        => $data['name'],
                    'slug'        => $slug,
                    'description' => $this->generateDescription($data['name']),
                    'price'       => $data['price'],
                    'sale_price'  => $data['sale_price'] ?? null,
                    'stock_qty'   => $data['stock'],
                    'sku'         => 'CZ-' . strtoupper(Str::random(8)),
                    'category_id' => $category->id,
                    'brand_id'    => $brand->id,
                    'is_featured' => $data['featured'] ?? false,
                    'is_active'   => true,
                ]
            );

            // Add specifications if provided
            if (!empty($data['specs']) && $product->specifications()->count() === 0) {
                $i = 0;
                foreach ($data['specs'] as $key => $value) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'key'        => $key,
                        'value'      => $value,
                        'sort_order' => $i++,
                    ]);
                }
            }

            // Add Product Images if none exist
            if ($product->images()->count() === 0) {
                $imageUrl = match($data['category']) {
                    'iphones'          => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?q=80&w=800',
                    'android-phones'   => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?q=80&w=800',
                    'budget-phones'    => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?q=80&w=800',
                    'ultrabooks'       => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=800',
                    'gaming-laptops'   => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=800',
                    'business-laptops' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?q=80&w=800',
                    'headphones'       => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=800',
                    'earbuds'          => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?q=80&w=800',
                    'speakers'         => 'https://images.unsplash.com/photo-1589003077984-894e133dabab?q=80&w=800',
                    'smart-tvs'        => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?q=80&w=800',
                    'monitors'         => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=800',
                    'dslr-cameras'     => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=800',
                    'action-cameras'   => 'https://images.unsplash.com/photo-1552168324-d612d779595c?q=80&w=800',
                    'ipad'             => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?q=80&w=800',
                    'android-tablets'  => 'https://images.unsplash.com/photo-1585515320310-259814833e62?q=80&w=800',
                    'chargers-cables'  => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?q=80&w=800',
                    'power-banks'      => 'https://images.unsplash.com/photo-1625842268584-8f3bf9ff16a0?q=80&w=800',
                    'phone-cases'      => 'https://images.unsplash.com/photo-1603313011101-316506ad1884?q=80&w=800',
                    default            => 'https://images.unsplash.com/photo-1511384013446-d24e16d4128b?q=80&w=800',
                };

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imageUrl,
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);

                // Add a second gallery image
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imageUrl . '&auto=format&fit=crop&w=600',
                    'is_primary' => false,
                    'sort_order' => 1,
                ]);
            }
        }
    }

    private function generateDescription(string $name): string
    {
        return "Experience the best of technology with the {$name}. Designed with cutting-edge engineering, this product delivers exceptional performance, reliability, and value. Whether for work or play, it meets all your needs with premium build quality and advanced features that set it apart from the competition.";
    }
}
