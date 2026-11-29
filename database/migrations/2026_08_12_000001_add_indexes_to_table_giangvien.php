<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add performance indexes to table_giangvien for center teacher queries.
 */
class AddIndexesToTableGiangvien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_giangvien', function (Blueprint $table) {
            if (Schema::hasColumn('table_giangvien', 'is_center')) {
                $table->index('is_center', 'idx_gv_is_center');
            }

            if (Schema::hasColumn('table_giangvien', 'is_activated')) {
                $table->index('is_activated', 'idx_gv_is_activated');
            }

            if (Schema::hasColumn('table_giangvien', 'gioitinh')) {
                $table->index('gioitinh', 'idx_gv_gioitinh');
            }
            
            if (Schema::hasColumn('table_giangvien', 'is_center') && Schema::hasColumn('table_giangvien', 'is_activated')) {
                $table->index(['is_center', 'is_activated'], 'idx_gv_center_act');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_giangvien', function (Blueprint $table) {
            $table->dropIndex('idx_gv_is_center');
            $table->dropIndex('idx_gv_is_activated');
            $table->dropIndex('idx_gv_gioitinh');
            $table->dropIndex('idx_gv_center_act');
        });
    }
}
