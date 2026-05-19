<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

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
