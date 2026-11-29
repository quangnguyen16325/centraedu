<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_bai_tap_nop')) {
            return;
        }

        if (!Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->unsignedBigInteger('center_lhp_id')->nullable()->after('bai_tap_id');
                $table->index('center_lhp_id', 'table_center_bai_tap_nop_center_lhp_id_index');
            });
        }

        if (Schema::hasTable('table_center_bai_tap')) {
            DB::table('table_center_bai_tap_nop AS sub')
                ->join('table_center_bai_tap AS hw', 'hw.id', '=', 'sub.bai_tap_id')
                ->whereNull('sub.center_lhp_id')
                ->whereNotNull('hw.center_lhp_id')
                ->update(['sub.center_lhp_id' => DB::raw('hw.center_lhp_id')]);
        }

        $indexes = collect(DB::select('SHOW INDEX FROM table_center_bai_tap_nop'))
            ->pluck('Key_name')
            ->unique();

        $hasAttemptNo = Schema::hasColumn('table_center_bai_tap_nop', 'attempt_no');

        if ($hasAttemptNo && !$indexes->contains('table_center_bai_tap_nop_homework_student_class_attempt_unique')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->unique(
                    ['bai_tap_id', 'masv', 'center_lhp_id', 'attempt_no'],
                    'table_center_bai_tap_nop_homework_student_class_attempt_unique'
                );
            });
        }

        $indexes = collect(DB::select('SHOW INDEX FROM table_center_bai_tap_nop'))
            ->pluck('Key_name')
            ->unique();

        if ($hasAttemptNo && $indexes->contains('table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropUnique('table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique');
            });
        }
    }

    /**
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_bai_tap_nop')) {
            return;
        }

        $indexes = collect(DB::select('SHOW INDEX FROM table_center_bai_tap_nop'))
            ->pluck('Key_name')
            ->unique();

        if ($indexes->contains('table_center_bai_tap_nop_homework_student_class_attempt_unique')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropUnique('table_center_bai_tap_nop_homework_student_class_attempt_unique');
            });
        }

        if (!$indexes->contains('table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique')
            && Schema::hasColumn('table_center_bai_tap_nop', 'attempt_no')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->unique(
                    ['bai_tap_id', 'masv', 'attempt_no'],
                    'table_center_bai_tap_nop_bai_tap_id_masv_attempt_no_unique'
                );
            });
        }

        if (Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropIndex('table_center_bai_tap_nop_center_lhp_id_index');
                $table->dropColumn('center_lhp_id');
            });
        }
    }
};
