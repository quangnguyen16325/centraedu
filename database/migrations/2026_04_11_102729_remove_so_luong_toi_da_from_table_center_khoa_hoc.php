<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_khoa_hoc', function (Blueprint $table) {
            $table->dropColumn('so_luong_toi_da');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_khoa_hoc', function (Blueprint $table) {
            $table->integer('so_luong_toi_da')->default(30);
        });
    }
};
