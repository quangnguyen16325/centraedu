<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('table_center_online_session') || Schema::hasColumn('table_center_online_session', 'attendance_lesson_ids')) {
            return;
        }

        Schema::table('table_center_online_session', function (Blueprint $table) {
            $table->json('attendance_lesson_ids')->nullable();
        });
    }

    public function down(): void
    {
    }
};
