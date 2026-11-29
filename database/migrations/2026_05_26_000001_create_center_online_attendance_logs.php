<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('table_center_online_attendance_log')) {
            return;
        }

        Schema::create('table_center_online_attendance_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('masv', 20)->nullable();
            $table->string('participant_id', 120)->nullable();
            $table->string('participant_email', 180)->nullable();
            $table->string('participant_name', 180)->nullable();
            $table->dateTime('joined_at')->nullable();
            $table->dateTime('left_at')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->timestamps();

            $table->index(['online_session_id', 'masv']);
            $table->index(['center_lhp_id', 'masv']);
            $table->index('participant_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_online_attendance_log');
    }
};
