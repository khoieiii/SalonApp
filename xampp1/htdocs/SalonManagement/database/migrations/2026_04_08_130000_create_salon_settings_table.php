<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salon_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed mặc định
        DB::table('salon_settings')->insert([
            ['key' => 'salon_name',      'value' => 'OG Salon',           'created_at' => now(), 'updated_at' => now()],
            ['key' => 'salon_address',   'value' => '',                   'created_at' => now(), 'updated_at' => now()],
            ['key' => 'salon_phone',     'value' => '0703590420',          'created_at' => now(), 'updated_at' => now()],
            ['key' => 'salon_email',     'value' => 'ogsalon@example.com', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'open_time',       'value' => '08:00',              'created_at' => now(), 'updated_at' => now()],
            ['key' => 'close_time',      'value' => '20:00',              'created_at' => now(), 'updated_at' => now()],
            ['key' => 'open_days',       'value' => json_encode([1,2,3,4,5,6,7]), 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'bank_id',         'value' => 'MB',                 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'bank_account_no',  'value' => '0937989681',         'created_at' => now(), 'updated_at' => now()],
            ['key' => 'bank_account_name', 'value' => 'CHU SALON',       'created_at' => now(), 'updated_at' => now()],
            ['key' => 'currency_symbol', 'value' => 'đ',                  'created_at' => now(), 'updated_at' => now()],
            ['key' => 'salon_description', 'value' => '',                  'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('salon_settings');
    }
};
