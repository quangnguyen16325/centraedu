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
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->unique('masv', 'idx_sv_masv_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->dropUnique('idx_sv_masv_unique');
        });
    }
};
