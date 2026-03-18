<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // 1. Bảng danh sách Dịch vụ (Cắt, Gội, Nhuộm...)
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('price');
        $table->timestamps();
    });

    // 2. Bảng Lịch sử dịch vụ & Thanh toán
    Schema::create('service_histories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained();
        $table->foreignId('employee_id')->constrained(); // Nhân viên thực hiện
        $table->integer('total_amount');
        $table->string('image_path')->nullable(); // Ảnh sản phẩm (tóc/nail đã làm)
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
