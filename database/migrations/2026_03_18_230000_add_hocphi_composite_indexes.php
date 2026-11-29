<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add composite indexes for tuition issue queries (thongkeHPTrucTrac2).
     * The NOT EXISTS subquery needs (masv, hocphan_id, namhoc, hocky) lookup on table_hocphi.
     */
    public function up(): void
    {
        // Composite index on table_hocphi for the NOT EXISTS subquery
        // Used by getTuitionIssuesType2() in HocphiHandler
        Schema::table('table_hocphi', function (Blueprint $table) {
            $table->index(['masv', 'hocphan_id', 'namhoc', 'hocky'], 'idx_hocphi_masv_hpid_namhoc_hocky');
        });

        // Also add index on table_hocphi for trangthai lookups (used by dashboard, hocphi stats)
        Schema::table('table_hocphi', function (Blueprint $table) {
            $table->index(['namhoc', 'hocky', 'trangthai'], 'idx_hocphi_namhoc_hocky_trangthai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_hocphi', function (Blueprint $table) {
            $table->dropIndex('idx_hocphi_masv_hpid_namhoc_hocky');
        });

        Schema::table('table_hocphi', function (Blueprint $table) {
            $table->dropIndex('idx_hocphi_namhoc_hocky_trangthai');
        });
    }
};
