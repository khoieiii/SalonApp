<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(ServiceSeeder::class);
        $this->call(StaffSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(ServiceStaffSeeder::class);
        $this->call(WorkShiftSeeder::class);
        $this->call(AppointmentSeeder::class);
        $this->call(ProductSeeder::class);
    }
}
