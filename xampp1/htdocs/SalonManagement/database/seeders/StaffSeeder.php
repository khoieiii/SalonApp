<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        Staff::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('admin123'),
                'phone'    => '0123450000',
                'specialty'=> null,
                'role'     => 'admin',
                'active'   => true,
            ]
        );

        // General staff
        Staff::updateOrCreate(
            ['email' => 'staffa@example.com'],
            [
                'name'     => 'Nguyễn Văn A',
                'password' => Hash::make('123456'),
                'phone'    => '0123456789',
                'specialty'=> null,
                'role'     => 'general',
                'active'   => true,
            ]
        );

        // Employees – tất cả password: 123456
        $employees = [
            ['email' => 'staffc@example.com', 'name' => 'Anna',       'phone' => '0123456788', 'specialty' => 'hair', 'role' => 'employee', 'active' => true],
            ['email' => 'staffd@example.com', 'name' => 'John',        'phone' => '0123456787', 'specialty' => 'hair', 'role' => 'employee', 'active' => true],
            ['email' => 'staffe@example.com', 'name' => 'Helen',       'phone' => '0123456786', 'specialty' => 'nail', 'role' => 'employee', 'active' => true],
            ['email' => 'stafff@example.com', 'name' => 'Jane',        'phone' => '0123456785', 'specialty' => 'nail', 'role' => 'employee', 'active' => true],
            ['email' => 'staffg@example.com', 'name' => 'Amelia',     'phone' => '0123456784', 'specialty' => 'face', 'role' => 'employee', 'active' => true],
            ['email' => 'staffh@example.com', 'name' => 'Trần Thị Hoa','phone' => '0134567890', 'specialty' => 'hair', 'role' => 'employee', 'active' => true],
            ['email' => 'staffi@example.com', 'name' => 'Lê Văn Đức', 'phone' => '0134567891', 'specialty' => 'nail', 'role' => 'employee', 'active' => false],
        ];

        foreach ($employees as $emp) {
            Staff::updateOrCreate(
                ['email' => $emp['email']],
                array_merge($emp, ['password' => Hash::make('123456')])
            );
        }

        $this->command->info('StaffSeeder: đã tạo/cập nhật ' . Staff::count() . ' tài khoản.');
    }
}
