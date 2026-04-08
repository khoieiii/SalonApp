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
        Schema::table('appointments', function (Blueprint $table) {
            $table->decimal('amount', 10, 2)->default(0)->after('status');
            $table->decimal('paid_amount', 10, 2)->default(0)->after('amount');
            $table->enum('payment_status', ['unpaid', 'paid', 'partial'])->default('unpaid')->after('paid_amount');
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->string('viet_qr_id')->nullable()->after('payment_method');
            $table->timestamp('payment_date')->nullable()->after('viet_qr_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['amount', 'paid_amount', 'payment_status', 'payment_method', 'viet_qr_id', 'payment_date']);
        });
    }
};
