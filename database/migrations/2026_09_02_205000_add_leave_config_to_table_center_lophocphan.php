<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_lophocphan', 'so_buoi_hv_nghi_toi_da')) {
                $table->integer('so_buoi_hv_nghi_toi_da')->default(0)->after('so_luong_toi_da');
            }
            if (!Schema::hasColumn('table_center_lophocphan', 'so_buoi_gv_nghi_toi_da')) {
                $table->integer('so_buoi_gv_nghi_toi_da')->default(0)->after('so_buoi_hv_nghi_toi_da');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_lophocphan', 'so_buoi_hv_nghi_toi_da')) {
                $table->dropColumn('so_buoi_hv_nghi_toi_da');
            }
            if (Schema::hasColumn('table_center_lophocphan', 'so_buoi_gv_nghi_toi_da')) {
                $table->dropColumn('so_buoi_gv_nghi_toi_da');
            }
        });
    }
};
