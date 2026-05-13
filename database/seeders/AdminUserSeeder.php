<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@coolzone.com'],
            [
                'name'              => 'CoolZone Admin',
                'email'             => 'admin@coolzone.com',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );

        // Demo customer
        User::updateOrCreate(
            ['email' => 'customer@coolzone.com'],
            [
                'name'              => 'John Customer',
                'email'             => 'customer@coolzone.com',
                'phone'             => '9876543210',
                'password'          => Hash::make('password'),
                'role'              => 'customer',
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );
    }
}
