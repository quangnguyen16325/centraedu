<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_khoa_hoc', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_khoa_hoc', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('program_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_khoa_hoc', function (Blueprint $table) {
            $table->dropColumn('category_id');
        });
    }
};
