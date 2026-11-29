<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('table_center_online_session') || Schema::hasColumn('table_center_online_session', 'so_bai_day')) {
            return;
        }

        Schema::table('table_center_online_session', function (Blueprint $table) {
            $table->unsignedTinyInteger('so_bai_day')->default(1)->after('diem_danh_status');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('table_center_online_session', 'so_bai_day')) {
            return;
        }

        Schema::table('table_center_online_session', function (Blueprint $table) {
            $table->dropColumn('so_bai_day');
        });
    }
};
