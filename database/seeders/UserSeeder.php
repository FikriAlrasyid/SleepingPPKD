<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'superadmin@hotel.com',
                'name'  => 'Super Admin',
                'role'  => 'superadmin',
            ],
            [
                'email' => 'fo@hotel.com',
                'name'  => 'Front Office',
                'role'  => 'front_office',
            ],
            [
                'email' => 'hk@hotel.com',
                'name'  => 'House Keeping',
                'role'  => 'house_keeping',
            ],
            [
                'email' => 'fb@hotel.com',
                'name'  => 'Food & Beverage',
                'role'  => 'fb',
            ],
            [
                'email' => 'customer@test.com',
                'name'  => 'Customer Test',
                'role'  => 'user',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name'              => $account['name'],
                    'password'          => Hash::make('password123'),
                    'role'              => $account['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
