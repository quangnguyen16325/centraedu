<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const ATTENDANCE_TABLE = 'table_center_online_attendance_log';
    private const ATTENDANCE_INDEX = 'center_attendance_session_email_deleted_idx';
    private const STUDENT_LEAVE_TABLE = 'table_center_don_nghi';
    private const STUDENT_LEAVE_INDEX = 'center_student_leave_class_date_status_idx';
    private const TEACHER_LEAVE_TABLE = 'table_center_gv_baonghi';
    private const TEACHER_LEAVE_INDEX = 'center_teacher_leave_class_teacher_date_idx';

    /**
     * Add lookup indexes for the teacher attendance report.
     *
     * @return void
     */
    public function up(): void
    {
        $this->addIndex(
            self::ATTENDANCE_TABLE,
            ['online_session_id', 'participant_email', 'deleted_at'],
            self::ATTENDANCE_INDEX
        );
        $this->addIndex(
            self::STUDENT_LEAVE_TABLE,
            ['center_lhp_id', 'ngay_nghi', 'trang_thai'],
            self::STUDENT_LEAVE_INDEX
        );
        $this->addIndex(
            self::TEACHER_LEAVE_TABLE,
            ['center_lhp_id', 'gv_id', 'ngay_nghi'],
            self::TEACHER_LEAVE_INDEX
        );
    }

    /**
     * Remove lookup indexes for the teacher attendance report.
     *
     * @return void
     */
    public function down(): void
    {
        $this->dropIndex(self::ATTENDANCE_TABLE, self::ATTENDANCE_INDEX);
        $this->dropIndex(self::STUDENT_LEAVE_TABLE, self::STUDENT_LEAVE_INDEX);
        $this->dropIndex(self::TEACHER_LEAVE_TABLE, self::TEACHER_LEAVE_INDEX);
    }

    /**
     * Add an index when its table and columns are available.
     *
     * @param string $tableName
     * @param array $columns
     * @param string $indexName
     *
     * @return void
     */
    private function addIndex(string $tableName, array $columns, string $indexName): void
    {
        if (!Schema::hasTable($tableName) || Schema::hasIndex($tableName, $indexName)) {
            return;
        }

        foreach ($columns as $column) {
            if (!Schema::hasColumn($tableName, $column)) {
                return;
            }
        }

        Schema::table($tableName, function (Blueprint $table) use ($columns, $indexName): void {
            $table->index($columns, $indexName);
        });
    }

    /**
     * Drop an index when it exists.
     *
     * @param string $tableName
     * @param string $indexName
     *
     * @return void
     */
    private function dropIndex(string $tableName, string $indexName): void
    {
        if (!Schema::hasTable($tableName) || !Schema::hasIndex($tableName, $indexName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
            $table->dropIndex($indexName);
        });
    }
};
