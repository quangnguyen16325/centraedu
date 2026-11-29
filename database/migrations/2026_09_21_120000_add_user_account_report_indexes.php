<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Add composite indexes for user account report queries.
     *
     * @return void
     */
    public function up(): void
    {
        if (
            Schema::hasTable('table_sinhvien')
            && !Schema::hasIndex('table_sinhvien', 'idx_sv_center_created')
        ) {
            Schema::table('table_sinhvien', function (Blueprint $table): void {
                $table->index(['is_center', 'created_at'], 'idx_sv_center_created');
            });
        }

        if (
            Schema::hasTable('table_sinhvien')
            && !Schema::hasIndex('table_sinhvien', 'idx_sv_center_trangthai')
        ) {
            Schema::table('table_sinhvien', function (Blueprint $table): void {
                $table->index(['is_center', 'trangthai'], 'idx_sv_center_trangthai');
            });
        }

        if (
            Schema::hasTable('table_giangvien')
            && !Schema::hasIndex('table_giangvien', 'idx_gv_center_created')
        ) {
            Schema::table('table_giangvien', function (Blueprint $table): void {
                $table->index(['is_center', 'created_at'], 'idx_gv_center_created');
            });
        }

        if (
            Schema::hasTable('table_giangvien')
            && !Schema::hasIndex('table_giangvien', 'idx_gv_center_activated')
        ) {
            Schema::table('table_giangvien', function (Blueprint $table): void {
                $table->index(['is_center', 'is_activated'], 'idx_gv_center_activated');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (
            Schema::hasTable('table_sinhvien')
            && Schema::hasIndex('table_sinhvien', 'idx_sv_center_created')
        ) {
            Schema::table('table_sinhvien', function (Blueprint $table): void {
                $table->dropIndex('idx_sv_center_created');
            });
        }

        if (
            Schema::hasTable('table_sinhvien')
            && Schema::hasIndex('table_sinhvien', 'idx_sv_center_trangthai')
        ) {
            Schema::table('table_sinhvien', function (Blueprint $table): void {
                $table->dropIndex('idx_sv_center_trangthai');
            });
        }

        if (
            Schema::hasTable('table_giangvien')
            && Schema::hasIndex('table_giangvien', 'idx_gv_center_created')
        ) {
            Schema::table('table_giangvien', function (Blueprint $table): void {
                $table->dropIndex('idx_gv_center_created');
            });
        }

        if (
            Schema::hasTable('table_giangvien')
            && Schema::hasIndex('table_giangvien', 'idx_gv_center_activated')
        ) {
            Schema::table('table_giangvien', function (Blueprint $table): void {
                $table->dropIndex('idx_gv_center_activated');
            });
        }
    }
};
