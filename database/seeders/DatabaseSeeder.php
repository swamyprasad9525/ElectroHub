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

        $this->command->info('✅ CoolZone database seeded successfully!');
        $this->command->info('');
        $this->command->info('Admin: admin@coolzone.com / password');
        $this->command->info('Customer: customer@coolzone.com / password');
    }
}
