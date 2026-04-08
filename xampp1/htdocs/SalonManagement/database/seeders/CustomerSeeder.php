<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Nguyễn Thị Lan',
                'email' => 'lan.nguyen@email.com',
                'phone' => '0901234561',
                'address' => '123 Đường Nguyễn Trãi, Quận 1, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Trần Minh Tuấn',
                'email' => 'tuan.tran@email.com',
                'phone' => '0901234562',
                'address' => '45 Đường Lê Lợi, Quận 3, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Lê Hoàng Phương',
                'email' => 'phuong.le@email.com',
                'phone' => '0901234563',
                'address' => '78 Đường Cái Khế, Quận 5, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Phạm Thu Hà',
                'email' => 'ha.pham@email.com',
                'phone' => '0901234564',
                'address' => '21 Đường Đề Thám, Quận 1, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Vũ Đình Khoa',
                'email' => 'khoa.vu@email.com',
                'phone' => '0901234565',
                'address' => '56 Đường Nguyễn Cư Trinh, Quận 1, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Đặng Mai Anh',
                'email' => 'anh.dang@email.com',
                'phone' => '0901234566',
                'address' => '34 Đường Võ Văn Tần, Quận 3, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Bùi Quang Đức',
                'email' => 'duc.bui@email.com',
                'phone' => '0901234567',
                'address' => '90 Đường Phạm Ngũ Lão, Quận 1, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Ngô Thị Yến',
                'email' => 'yen.ngo@email.com',
                'phone' => '0901234568',
                'address' => '12 Đường Pasteur, Quận 1, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Hoàng Nam Khánh',
                'email' => 'khanh.hoang@email.com',
                'phone' => '0901234569',
                'address' => '67 Đường Trần Hưng Đạo, Quận 1, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
            [
                'name' => 'Đỗ Thị Ngọc',
                'email' => 'ngoc.do@email.com',
                'phone' => '0901234570',
                'address' => '88 Đường Trần Cao Vân, Quận 3, TP.HCM',
                'password' => Hash::make('customer123'),
            ],
        ];

        foreach ($customers as $customer) {
            Customer::firstOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}
