<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add the homework results lookup index.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_bai_tap_nop')
            && !Schema::hasIndex('table_center_bai_tap_nop', 'idx_homework_report_class_homework_student')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table): void {
                $table->index(
                    ['center_lhp_id', 'bai_tap_id', 'masv', 'id'],
                    'idx_homework_report_class_homework_student'
                );
            });
        }
    }

    /**
     * Remove the homework results lookup index.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_bai_tap_nop')
            && Schema::hasIndex('table_center_bai_tap_nop', 'idx_homework_report_class_homework_student')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table): void {
                $table->dropIndex('idx_homework_report_class_homework_student');
            });
        }
    }
};
