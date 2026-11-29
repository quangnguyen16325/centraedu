<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add reservation limits and the assessment threshold to leave configurations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_config_baonghi')) {
            return;
        }

        foreach ([
            'hv_baoluu_max_count',
            'hv_baoluu_max_days',
            'hv_baoluu_min_sessions',
            'hv_baoluu_nguong_ngay_kiem_tra_trinh_do',
        ] as $column) {
            if (!Schema::hasColumn('table_center_config_baonghi', $column)) {
                Schema::table('table_center_config_baonghi', function (Blueprint $table) use ($column): void {
                    $table->unsignedInteger($column)->nullable();
                });
            }
        }
    }

    /**
     * Preserve saved reservation rules on rollback.
     *
     * @return void
     */
    public function down(): void
    {
    }
};
