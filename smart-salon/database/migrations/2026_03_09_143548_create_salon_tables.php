<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
// 1. Bảng Khách hàng (CRM)
    Schema::create('customers', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('phone')->unique();
        $table->date('birthday')->nullable();
        $table->enum('rank', ['Standard', 'Silver', 'Gold', 'VIP'])->default('Standard');
        $table->text('preferences')->nullable(); // Sở thích: màu nhuộm, kiểu nail
        $table->timestamps();
    });

    // 2. Bảng Nhân viên
    Schema::create('employees', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('position'); // Thợ chính, thợ phụ, tư vấn
        $table->integer('commission_rate'); // % hoa hồng mặc định
        $table->string('shift')->default('Sáng'); // Ca làm việc
        $table->timestamps();
    });

    // 3. Bảng Dịch vụ & Giao dịch (Tính hoa hồng)
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained();
        $table->foreignId('employee_id')->constrained();
        $table->string('service_name');
        $table->decimal('price', 15, 2);
        $table->decimal('commission_amount', 15, 2); // Tiền hoa hồng thợ nhận được
        $table->string('result_image')->nullable(); // Đường dẫn ảnh kết quả
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salon_tables');
    }
};
