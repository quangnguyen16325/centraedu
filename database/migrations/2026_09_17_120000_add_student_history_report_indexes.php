<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Add indexes used by the student learning-history report.
     *
     * @return void
     */
    public function up(): void
    {
        if (
            Schema::hasTable('table_center_progress')
            && Schema::hasColumn('table_center_progress', 'center_lhp_id')
            && !Schema::hasIndex('table_center_progress', 'idx_history_progress_student_class_content')
        ) {
            Schema::table('table_center_progress', function (Blueprint $table): void {
                $table->index(
                    ['masv', 'center_lhp_id', 'content_type', 'content_id'],
                    'idx_history_progress_student_class_content'
                );
            });
        }

        if (
            Schema::hasTable('table_center_lesson_contents')
            && !Schema::hasIndex('table_center_lesson_contents', 'idx_history_lesson_class_active_type')
        ) {
            Schema::table('table_center_lesson_contents', function (Blueprint $table): void {
                $table->index(
                    ['center_lhp_id', 'is_active', 'content_type'],
                    'idx_history_lesson_class_active_type'
                );
            });
        }

        if (
            Schema::hasTable('table_center_online_session')
            && !Schema::hasIndex('table_center_online_session', 'idx_history_session_class_date_time')
        ) {
            Schema::table('table_center_online_session', function (Blueprint $table): void {
                $table->index(
                    ['center_lhp_id', 'ngay_hoc', 'gio_bat_dau'],
                    'idx_history_session_class_date_time'
                );
            });
        }

        if (
            Schema::hasTable('table_center_online_attendance_log')
            && !Schema::hasIndex('table_center_online_attendance_log', 'idx_history_attendance_session_student_time')
        ) {
            Schema::table('table_center_online_attendance_log', function (Blueprint $table): void {
                $table->index(
                    ['online_session_id', 'masv', 'joined_at', 'left_at'],
                    'idx_history_attendance_session_student_time'
                );
            });
        }
    }

    /**
     * Remove indexes used by the student learning-history report.
     *
     * @return void
     */
    public function down(): void
    {
        if (
            Schema::hasTable('table_center_progress')
            && Schema::hasIndex('table_center_progress', 'idx_history_progress_student_class_content')
        ) {
            Schema::table('table_center_progress', function (Blueprint $table): void {
                $table->dropIndex('idx_history_progress_student_class_content');
            });
        }

        if (
            Schema::hasTable('table_center_lesson_contents')
            && Schema::hasIndex('table_center_lesson_contents', 'idx_history_lesson_class_active_type')
        ) {
            Schema::table('table_center_lesson_contents', function (Blueprint $table): void {
                $table->dropIndex('idx_history_lesson_class_active_type');
            });
        }

        if (
            Schema::hasTable('table_center_online_session')
            && Schema::hasIndex('table_center_online_session', 'idx_history_session_class_date_time')
        ) {
            Schema::table('table_center_online_session', function (Blueprint $table): void {
                $table->dropIndex('idx_history_session_class_date_time');
            });
        }

        if (
            Schema::hasTable('table_center_online_attendance_log')
            && Schema::hasIndex('table_center_online_attendance_log', 'idx_history_attendance_session_student_time')
        ) {
            Schema::table('table_center_online_attendance_log', function (Blueprint $table): void {
                $table->dropIndex('idx_history_attendance_session_student_time');
            });
        }
    }
};
