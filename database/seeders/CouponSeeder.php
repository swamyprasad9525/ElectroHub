<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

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
