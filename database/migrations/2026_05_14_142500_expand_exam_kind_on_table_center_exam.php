<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam') || !Schema::hasColumn('table_center_exam', 'exam_kind')) {
            return;
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_exam` MODIFY `exam_kind` ENUM('test','practice','mock_test') NOT NULL DEFAULT 'test'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam') || !Schema::hasColumn('table_center_exam', 'exam_kind')) {
            return;
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("UPDATE `table_center_exam` SET `exam_kind` = 'test' WHERE `exam_kind` = 'mock_test'");
        }
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_exam` MODIFY `exam_kind` ENUM('test','practice') NOT NULL DEFAULT 'test'");
        }
    }
};
