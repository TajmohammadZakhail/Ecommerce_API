<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'مدیر فروشگاه',
            'email' => 'admin@shop.com',
            'password' => bcrypt('password'),
            'phone' => '09370000000',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'کاربر عادی',
            'email' => 'user@shop.com',
            'password' => bcrypt('password'),
            'phone' => '09371111111',
            'role' => 'user',
        ]);
    }
}