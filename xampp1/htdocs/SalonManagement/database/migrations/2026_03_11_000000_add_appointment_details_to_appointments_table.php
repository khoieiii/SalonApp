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
            $table->datetime('appointment_date')->nullable();
            $table->time('appointment_time')->nullable();
            $table->integer('duration')->nullable()->comment('duration in minutes');
            $table->string('appointment_type')->nullable();
            $table->string('status')->nullable()->default('pending');
            $table->renameColumn('customer_name', 'client_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['appointment_date', 'appointment_time', 'duration', 'appointment_type', 'status']);
            $table->renameColumn('client_name', 'customer_name');
        });
    }
};
