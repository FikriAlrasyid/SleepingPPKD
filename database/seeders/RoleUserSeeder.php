<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@sleepingppkd.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);
        User::create([
            'name' => 'Front Office',
            'email' => 'fo@sleepingppkd.com',
            'password' => Hash::make('password'),
            'role' => 'front_office',
        ]);
        User::create([
            'name' => 'House Keeping',
            'email' => 'hk@sleepingppkd.com',
            'password' => Hash::make('password'),
            'role' => 'house_keeping',
        ]);
        User::create([
            'name' => 'F&B Staff',
            'email' => 'fb@sleepingppkd.com',
            'password' => Hash::make('password'),
            'role' => 'fb',
        ]);
    }
}
