<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddJitsiPermissionsToClassroomConfig extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('table_center_classroom_config', 'jitsi_teacher_perms')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement("ALTER TABLE table_center_classroom_config ADD COLUMN jitsi_teacher_perms JSON DEFAULT NULL COMMENT 'GV permissions' AFTER enable_whiteboard");
            }
        }
        if (!Schema::hasColumn('table_center_classroom_config', 'jitsi_student_perms')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement("ALTER TABLE table_center_classroom_config ADD COLUMN jitsi_student_perms JSON DEFAULT NULL COMMENT 'SV permissions' AFTER jitsi_teacher_perms");
            }
        }
    }

    public function down()
    {
        if (Schema::hasColumn('table_center_classroom_config', 'jitsi_teacher_perms')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('ALTER TABLE table_center_classroom_config DROP COLUMN jitsi_teacher_perms');
            }
        }
        if (Schema::hasColumn('table_center_classroom_config', 'jitsi_student_perms')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('ALTER TABLE table_center_classroom_config DROP COLUMN jitsi_student_perms');
            }
        }
    }
}
