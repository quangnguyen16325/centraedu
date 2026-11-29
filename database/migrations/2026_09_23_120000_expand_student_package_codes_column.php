<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Expand the package-code field to support multiple packages per student.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_sinhvien') && Schema::hasColumn('table_sinhvien', 'ma_goi_hoc')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('ALTER TABLE table_sinhvien MODIFY ma_goi_hoc TEXT NULL');
            }
        }
    }

    /**
     * Restore the original package-code field length.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_sinhvien') && Schema::hasColumn('table_sinhvien', 'ma_goi_hoc')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('ALTER TABLE table_sinhvien MODIFY ma_goi_hoc VARCHAR(100) NULL');
            }
        }
    }
};
