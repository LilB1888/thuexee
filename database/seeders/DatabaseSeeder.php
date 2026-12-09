<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tài khoản Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Quản trị viên',
                'phone' => '0988888888',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ]
        );

        // Tài khoản Khách hàng
        User::updateOrCreate(
            ['email' => 'dautraumatngua@gmail.com'],
            [
                'name' => 'Dau trau mat ngua',
                'phone' => '0912345678',
                'password' => Hash::make('123456'),
                'role' => 'customer',
            ]
        );

        // Tạo danh sách xe
        $this->call(VehicleSeeder::class);
    }
}
