<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_lophocphan', 'so_sv_toi_thieu')) {
                $table->integer('so_sv_toi_thieu')->default(1)->after('so_luong_toi_da');
            }
            if (!Schema::hasColumn('table_center_lophocphan', 'so_gv_toi_thieu')) {
                $table->integer('so_gv_toi_thieu')->default(1)->after('so_sv_toi_thieu');
            }
            if (!Schema::hasColumn('table_center_lophocphan', 'so_gv_toi_da')) {
                $table->integer('so_gv_toi_da')->default(1)->after('so_gv_toi_thieu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            $table->dropColumn(['so_sv_toi_thieu', 'so_gv_toi_thieu', 'so_gv_toi_da']);
        });
    }
};
