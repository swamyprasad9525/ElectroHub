<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            BannerSeeder::class,
            CouponSeeder::class,
            SettingsSeeder::class,
        ]);

        $this->command->info('✅ ElectroHub database seeded successfully!');
        $this->command->info('');
        $this->command->info('Admin: admin@electrohub.com / password');
        $this->command->info('Customer: customer@electrohub.com / password');
    }
}
