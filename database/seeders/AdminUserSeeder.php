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
            ['email' => 'admin@electrohub.com'],
            [
                'name'              => 'ElectroHub Admin',
                'email'             => 'admin@electrohub.com',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );

        // Demo customer
        User::updateOrCreate(
            ['email' => 'customer@electrohub.com'],
            [
                'name'              => 'John Customer',
                'email'             => 'customer@electrohub.com',
                'phone'             => '9876543210',
                'password'          => Hash::make('password'),
                'role'              => 'customer',
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );
    }
}
