<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexesToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_svlophocphan', function (Blueprint $table) {
            $indexes = collect(DB::select('SHOW INDEXES FROM table_svlophocphan'))->pluck('Key_name');

            if (!$indexes->contains('idx_svlhp_idlop')) {
                $table->index('idlop', 'idx_svlhp_idlop');
            }

            if (!$indexes->contains('idx_svlhp_masv')) {
                $table->index('masv', 'idx_svlhp_masv');
            }
        });

        Schema::table('table_lophocphan', function (Blueprint $table) {
            $indexes = collect(DB::select('SHOW INDEXES FROM table_lophocphan'))->pluck('Key_name');

            if (!$indexes->contains('idx_lhp_hocky_namhoc')) {
                $table->index(['hocky', 'namhoc'], 'idx_lhp_hocky_namhoc');
            }
        });

        Schema::table('table_sinhvien', function (Blueprint $table) {
            $indexes = collect(DB::select('SHOW INDEXES FROM table_sinhvien'))->pluck('Key_name');

            if (!$indexes->contains('idx_sv_masv')) {
                $table->index('masv', 'idx_sv_masv');
            }

            if (!$indexes->contains('idx_sv_nganh_id')) {
                $table->index('nganh_id', 'idx_sv_nganh_id');
            }

            if (!$indexes->contains('idx_sv_lopsh_id')) {
                $table->index('lopsh_id', 'idx_sv_lopsh_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_svlophocphan', function (Blueprint $table) {
            $table->dropIndex('idx_svlhp_idlop');
            $table->dropIndex('idx_svlhp_masv');
        });

        Schema::table('table_lophocphan', function (Blueprint $table) {
            $table->dropIndex('idx_lhp_hocky_namhoc');
        });

        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->dropIndex('idx_sv_masv');
            $table->dropIndex('idx_sv_nganh_id');
            $table->dropIndex('idx_sv_lopsh_id');
        });
    }
}
