<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Alter table_center_notification — expand target + add delivery columns
        Schema::table('table_center_notification', function (Blueprint $table) {
            // Change target from ENUM to VARCHAR to support new values
            // MySQL: need raw statement for ENUM→VARCHAR
        });

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE table_center_notification MODIFY COLUMN target VARCHAR(30) NOT NULL DEFAULT 'all_students'");
        }

        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->unsignedBigInteger('gv_id')->nullable()->after('masv');
            $table->unsignedBigInteger('parent_id')->nullable()->after('gv_id');
            $table->string('hinh_thuc', 20)->default('web')->after('loai');
            $table->unsignedInteger('email_sent_count')->default(0)->after('sent_by');
            $table->unsignedInteger('zalo_sent_count')->default(0)->after('email_sent_count');
        });

        // Migrate old 'all' → 'all_students' for backward compat
        DB::table('table_center_notification')
            ->where('target', 'all')
            ->update(['target' => 'all_students']);

        // 2. Alter table_center_notification_read — support multi reader types
        Schema::table('table_center_notification_read', function (Blueprint $table) {
            $table->string('reader_type', 20)->default('student')->after('masv');
            $table->string('reader_id', 100)->nullable()->after('reader_type');
        });

        // Drop old unique index and create new composite one
        try {
            Schema::table('table_center_notification_read', function (Blueprint $table) {
                $table->dropUnique(['notification_id', 'masv']);
            });
        } catch (\Exception $e) {
            // Index may not exist with that name — ignore
        }

        Schema::table('table_center_notification_read', function (Blueprint $table) {
            $table->index(['notification_id', 'reader_type', 'reader_id'], 'notif_read_type_idx');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_notification_read', function (Blueprint $table) {
            $table->dropIndex('notif_read_type_idx');
            $table->dropColumn(['reader_type', 'reader_id']);
        });

        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->dropColumn(['gv_id', 'parent_id', 'hinh_thuc', 'email_sent_count', 'zalo_sent_count']);
        });

        DB::table('table_center_notification')
            ->where('target', 'all_students')
            ->update(['target' => 'all']);

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE table_center_notification MODIFY COLUMN target ENUM('all','class','student') NOT NULL DEFAULT 'all'");
        }
    }
};
