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
        Schema::table('table_center_exam_section', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam_section', 'correct_points')) {
                $table->decimal('correct_points', 6, 2)->nullable()->after('section_score');
            }
            if (!Schema::hasColumn('table_center_exam_section', 'wrong_points')) {
                $table->decimal('wrong_points', 6, 2)->default(0.00)->after('correct_points');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_exam_section', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam_section', 'correct_points')) {
                $table->dropColumn('correct_points');
            }
            if (Schema::hasColumn('table_center_exam_section', 'wrong_points')) {
                $table->dropColumn('wrong_points');
            }
        });
    }
};
