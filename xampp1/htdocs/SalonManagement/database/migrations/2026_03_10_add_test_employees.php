<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Staff;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 2 test employees
        Staff::firstOrCreate(
            ['email' => 'staffh@example.com'],
            [
                'name' => 'Trần Thị Hoa',
                'phone' => '0134567890',
                'specialty' => 'hair',
                'role' => 'employee',
                'active' => true,
            ]
        );

        Staff::firstOrCreate(
            ['email' => 'staffi@example.com'],
            [
                'name' => 'Lê Văn Đức',
                'phone' => '0134567891',
                'specialty' => 'nail',
                'role' => 'employee',
                'active' => false,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Staff::whereIn('email', ['staffh@example.com', 'staffi@example.com'])->delete();
    }
};
