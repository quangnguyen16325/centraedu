<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_bai_tap') || Schema::hasColumn('table_center_bai_tap', 'ti_le_dat')) {
            return;
        }

        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_bai_tap', 'total_score')) {
                $table->unsignedInteger('ti_le_dat')->default(50)->after('total_score');
            } else {
                $table->unsignedInteger('ti_le_dat')->default(50);
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_bai_tap') || !Schema::hasColumn('table_center_bai_tap', 'ti_le_dat')) {
            return;
        }

        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            $table->dropColumn('ti_le_dat');
        });
    }
};
