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
        Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
            $table->longText('quiz_answers')->nullable()->after('noi_dung_bai_lam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
            $table->dropColumn('quiz_answers');
        });
    }
};
