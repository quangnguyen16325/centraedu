<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('table_sinhvien') && !Schema::hasColumn('table_sinhvien', 'deleted_at')) {
            Schema::table('table_sinhvien', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('table_giangvien') && !Schema::hasColumn('table_giangvien', 'deleted_at')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('table_center_leads') && !Schema::hasColumn('table_center_leads', 'deleted_at')) {
            Schema::table('table_center_leads', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('table_sinhvien') && Schema::hasColumn('table_sinhvien', 'deleted_at')) {
            Schema::table('table_sinhvien', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('table_giangvien') && Schema::hasColumn('table_giangvien', 'deleted_at')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('table_center_leads') && Schema::hasColumn('table_center_leads', 'deleted_at')) {
            Schema::table('table_center_leads', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
