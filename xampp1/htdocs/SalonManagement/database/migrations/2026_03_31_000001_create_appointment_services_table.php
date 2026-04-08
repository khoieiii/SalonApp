<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services');
            $table->foreignId('staff_id')->nullable()->constrained('staffs');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('duration')->default(0);
            $table->enum('work_status', ['not_started', 'in_progress', 'completed'])->default('not_started');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['appointment_id', 'service_id', 'staff_id'], 'appointment_service_unique');
            $table->index(['appointment_id', 'work_status']);
            $table->index(['staff_id', 'work_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_services');
    }
};
