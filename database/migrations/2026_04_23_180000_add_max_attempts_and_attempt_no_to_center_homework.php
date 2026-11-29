<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_bai_tap') && !Schema::hasColumn('table_center_bai_tap', 'max_attempts')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_bai_tap', 'ti_le_dat')) {
                    $table->unsignedInteger('max_attempts')->default(1)->after('ti_le_dat');
                } else {
                    $table->unsignedInteger('max_attempts')->default(1);
                }
            });
        }

        if (!Schema::hasTable('table_center_bai_tap_nop')) {
            return;
        }

        if (!Schema::hasColumn('table_center_bai_tap_nop', 'attempt_no')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->unsignedInteger('attempt_no')->default(1)->after('masv');
            });
        }

        DB::table('table_center_bai_tap_nop')
            ->whereNull('attempt_no')
            ->update(['attempt_no' => 1]);

        $indexes = collect(DB::select('SHOW INDEX FROM table_center_bai_tap_nop'))
            ->pluck('Key_name')
            ->unique();

        if (!$indexes->contains('table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->unique(
                    ['bai_tap_id', 'masv', 'attempt_no'],
                    'table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique'
                );
            });
        }

        if ($indexes->contains('table_center_bai_tap_nop_bai_tap_id_masv_unique')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropUnique('table_center_bai_tap_nop_bai_tap_id_masv_unique');
            });
        }
    }

    /**
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropUnique('table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique');
            });

            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_bai_tap_nop', 'attempt_no')) {
                    $table->dropColumn('attempt_no');
                }
            });

            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->unique(['bai_tap_id', 'masv'], 'table_center_bai_tap_nop_bai_tap_id_masv_unique');
            });
        }

        if (Schema::hasTable('table_center_bai_tap') && Schema::hasColumn('table_center_bai_tap', 'max_attempts')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table) {
                $table->dropColumn('max_attempts');
            });
        }
    }
};
