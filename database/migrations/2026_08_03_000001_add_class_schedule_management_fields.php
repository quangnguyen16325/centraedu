<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add class schedule management fields.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_lophocphan')
            && !Schema::hasColumn('table_center_lophocphan', 'class_name_mode')) {
            Schema::table('table_center_lophocphan', function (Blueprint $table): void {
                $table->string('class_name_mode', 20)->default('manual')->after('ten_lop');
                $table->index('class_name_mode');
            });
        }

        if (Schema::hasTable('table_center_online_session')
            && !Schema::hasColumn('table_center_online_session', 'schedule_source')) {
            Schema::table('table_center_online_session', function (Blueprint $table): void {
                $table->string('schedule_source', 20)->default('automatic')->after('trang_thai');
                $table->index(['center_lhp_id', 'schedule_source']);
            });
        }

        if (Schema::hasTable('table_center_lich_day')
            && !Schema::hasColumn('table_center_lich_day', 'schedule_source')) {
            Schema::table('table_center_lich_day', function (Blueprint $table): void {
                $table->string('schedule_source', 20)->default('automatic')->after('trang_thai');
                $table->index(['center_lhp_id', 'schedule_source']);
            });
        }
    }

    /**
     * Remove class schedule management fields.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_lophocphan')
            && Schema::hasColumn('table_center_lophocphan', 'class_name_mode')) {
            Schema::table('table_center_lophocphan', function (Blueprint $table): void {
                $table->dropIndex('table_center_lophocphan_class_name_mode_index');
                $table->dropColumn('class_name_mode');
            });
        }

        if (Schema::hasTable('table_center_online_session')
            && Schema::hasColumn('table_center_online_session', 'schedule_source')) {
            Schema::table('table_center_online_session', function (Blueprint $table): void {
                $table->dropIndex('table_center_online_session_center_lhp_id_schedule_source_index');
                $table->dropColumn('schedule_source');
            });
        }

        if (Schema::hasTable('table_center_lich_day')
            && Schema::hasColumn('table_center_lich_day', 'schedule_source')) {
            Schema::table('table_center_lich_day', function (Blueprint $table): void {
                $table->dropIndex('table_center_lich_day_center_lhp_id_schedule_source_index');
                $table->dropColumn('schedule_source');
            });
        }
    }
};
