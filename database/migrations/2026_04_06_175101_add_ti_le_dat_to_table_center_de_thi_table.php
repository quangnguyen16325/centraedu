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
        Schema::table('table_center_de_thi', function (Blueprint $table) {
            $table->unsignedInteger('ti_le_dat')->default(55)->after('diem_toi_da');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_de_thi', function (Blueprint $table) {
            $table->dropColumn('ti_le_dat');
        });
    }
};
