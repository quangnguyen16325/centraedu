<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $fkExists = DB::select("
            SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_NAME = 'table_center_khoa_hoc'
              AND CONSTRAINT_NAME = 'table_center_khoa_hoc_program_id_foreign'
              AND TABLE_SCHEMA = DATABASE()
        ");

        if (!empty($fkExists)) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('ALTER TABLE table_center_khoa_hoc DROP FOREIGN KEY table_center_khoa_hoc_program_id_foreign');
            }
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('ALTER TABLE table_center_khoa_hoc DROP INDEX table_center_khoa_hoc_program_id_foreign');
            }
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement('ALTER TABLE table_center_khoa_hoc MODIFY COLUMN program_id TEXT NULL');
        }
    }

    public function down(): void
    {
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement('ALTER TABLE table_center_khoa_hoc MODIFY COLUMN program_id BIGINT(20) UNSIGNED NULL');
        }

        Schema::table('table_center_khoa_hoc', function ($table) {
            $table->foreign('program_id')->references('id')->on('table_center_program');
        });
    }
};
