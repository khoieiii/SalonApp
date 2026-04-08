<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // work_status: trạng thái làm việc của nhân viên với cuộc hẹn này
            // not_started = chưa làm, in_progress = đang làm, completed = đã làm
            $table->enum('work_status', ['not_started', 'in_progress', 'completed'])
                ->default('not_started')
                ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('work_status');
        });
    }
};
