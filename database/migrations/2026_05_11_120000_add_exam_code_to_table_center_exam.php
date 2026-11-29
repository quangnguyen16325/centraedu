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
        if (Schema::hasTable('table_center_exam')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_exam', 'exam_code')) {
                    $table->string('exam_code', 50)->nullable()->unique()->after('id')->comment('Mã định danh cho bộ đề');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_exam')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_exam', 'exam_code')) {
                    $table->dropColumn('exam_code');
                }
            });
        }
    }
};
