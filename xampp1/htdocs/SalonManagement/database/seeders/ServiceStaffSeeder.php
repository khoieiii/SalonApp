<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceStaffSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa service_staff cũ để tái tạo đúng
        DB::table('service_staff')->delete();

        $data = [];

        // Dịch vụ tóc (1-5): staff ID 1 (Trần Thị Hoa), 5 (Anna), 6 (John)
        foreach ([1, 5, 6] as $staffId) {
            for ($serviceId = 1; $serviceId <= 5; $serviceId++) {
                $data[] = ['service_id' => $serviceId, 'staff_id' => $staffId];
            }
        }

        // Dịch vụ nail (6-9): staff ID 5 (Anna), 6 (John), 7 (Helen), 8 (Jane)
        foreach ([5, 6, 7, 8] as $staffId) {
            for ($serviceId = 6; $serviceId <= 9; $serviceId++) {
                $data[] = ['service_id' => $serviceId, 'staff_id' => $staffId];
            }
        }

        // Dịch vụ da (10-11): staff ID 9 (Amelia)
        for ($serviceId = 10; $serviceId <= 11; $serviceId++) {
            $data[] = ['service_id' => $serviceId, 'staff_id' => 9];
        }

        foreach ($data as $row) {
            DB::table('service_staff')->updateOrInsert(
                ['service_id' => $row['service_id'], 'staff_id' => $row['staff_id']],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $this->command->info('ServiceStaffSeeder: ' . count($data) . ' bản ghi service_staff.');
    }
}
