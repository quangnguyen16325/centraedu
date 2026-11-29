<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
    {
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_exam_question` MODIFY `type` VARCHAR(30) NOT NULL DEFAULT 'single'");
        }
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_quiz_question` MODIFY `type` VARCHAR(30) NOT NULL DEFAULT 'single'");
        }

        if (!Schema::hasColumn('table_center_exam_answer', 'match_content')) {
            Schema::table('table_center_exam_answer', function (Blueprint $table) {
                $table->text('match_content')->nullable()->after('content');
            });
        }

        if (!Schema::hasColumn('table_center_quiz_answer', 'match_content')) {
            Schema::table('table_center_quiz_answer', function (Blueprint $table) {
                $table->text('match_content')->nullable()->after('content');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('table_center_exam_answer', 'match_content')) {
            Schema::table('table_center_exam_answer', function (Blueprint $table) {
                $table->dropColumn('match_content');
            });
        }

        if (Schema::hasColumn('table_center_quiz_answer', 'match_content')) {
            Schema::table('table_center_quiz_answer', function (Blueprint $table) {
                $table->dropColumn('match_content');
            });
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_exam_question` MODIFY `type` ENUM('multiple_choice','true_false','essay') NOT NULL DEFAULT 'multiple_choice'");
        }
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_quiz_question` MODIFY `type` ENUM('multiple_choice','true_false','essay') NOT NULL DEFAULT 'multiple_choice'");
        }
    }
};
