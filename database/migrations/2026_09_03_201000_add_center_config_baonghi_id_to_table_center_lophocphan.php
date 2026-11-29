<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_lophocphan', 'center_config_baonghi_id')) {
                $table->unsignedBigInteger('center_config_baonghi_id')->nullable()->after('so_buoi_gv_nghi_toi_da');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_lophocphan', 'center_config_baonghi_id')) {
                $table->dropColumn('center_config_baonghi_id');
            }
        });
    }
};
