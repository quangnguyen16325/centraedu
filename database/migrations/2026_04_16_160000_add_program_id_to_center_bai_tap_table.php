<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_bai_tap', 'program_id')) {
                $table->unsignedBigInteger('program_id')->nullable()->after('center_lhp_id');
                $table->foreign('program_id')->references('id')->on('table_center_program')->nullOnDelete();
            }
        });

        if (Schema::hasColumn('table_center_bai_tap', 'program_id') && Schema::hasTable('table_center_lophocphan')) {
            DB::table('table_center_bai_tap AS bt')
                ->join('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
                ->whereNull('bt.program_id')
                ->whereNotNull('l.program_id')
                ->update([
                    'bt.program_id' => DB::raw('l.program_id'),
                    'bt.updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_bai_tap', 'program_id')) {
                try {
                    $table->dropForeign(['program_id']);
                } catch (Throwable $e) {
                }

                $table->dropColumn('program_id');
            }
        });
    }
};
