<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Service::create(['name' => 'Cắt tóc', 'category' => 'Tóc', 'price' => 120000, 'duration' => 30]);
        \App\Models\Service::create(['name' => 'Duỗi/uốn tóc', 'category' => 'Tóc', 'price' => 300000, 'duration' => 90]);
        \App\Models\Service::create(['name' => 'Nhuộm chân tóc', 'category' => 'Tóc', 'price' => 250000, 'duration' => 60]);
        \App\Models\Service::create(['name' => 'Hấp phục hồi', 'category' => 'Tóc', 'price' => 200000, 'duration' => 60]);
        \App\Models\Service::create(['name' => 'Massage da đầu', 'category' => 'Tóc', 'price' => 150000, 'duration' => 30]);
        \App\Models\Service::create(['name' => 'Manicure thường', 'category' => 'Nail', 'price' => 100000, 'duration' => 45]);
        \App\Models\Service::create(['name' => 'Làm móng chân', 'category' => 'Nail', 'price' => 120000, 'duration' => 45]);
        \App\Models\Service::create(['name' => 'Làm móng tay gel', 'category' => 'Nail', 'price' => 150000, 'duration' => 60]);
        \App\Models\Service::create(['name' => 'Đắp móng acrylic', 'category' => 'Nail', 'price' => 300000, 'duration' => 90]);
        \App\Models\Service::create(['name' => 'Chăm sóc da cơ bản', 'category' => 'Da', 'price' => 250000, 'duration' => 60]);
        \App\Models\Service::create(['name' => 'Chăm sóc da nâng cao', 'category' => 'Da', 'price' => 400000, 'duration' => 90]);
    }
}
