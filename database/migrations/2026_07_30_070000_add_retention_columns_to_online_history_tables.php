<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add soft delete support to online session and attendance log tables.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_online_session') && !Schema::hasColumn('table_center_online_session', 'deleted_at')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
                $table->index('deleted_at');
            });
        }

        if (Schema::hasTable('table_center_online_attendance_log') && !Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            Schema::table('table_center_online_attendance_log', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
                $table->index('deleted_at');
            });
        }
    }
    
    /**
     * Remove soft delete support from online session and attendance log tables.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_online_attendance_log') && Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            Schema::table('table_center_online_attendance_log', function (Blueprint $table) {
                $table->dropIndex(['deleted_at']);
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('table_center_online_session') && Schema::hasColumn('table_center_online_session', 'deleted_at')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->dropIndex(['deleted_at']);
                $table->dropSoftDeletes();
            });
        }
    }
};
