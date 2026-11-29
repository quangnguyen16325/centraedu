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
        Schema::table('table_center_monhoc', function (Blueprint $table) {
            $table->text('giao_trinh_files')->nullable()->after('sessions_json');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_monhoc', function (Blueprint $table) {
            $table->dropColumn('giao_trinh_files');
        });
    }
};
