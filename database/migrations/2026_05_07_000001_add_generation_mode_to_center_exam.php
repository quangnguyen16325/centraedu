<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_exam', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam', 'question_generation_mode')) {
                $table->string('question_generation_mode', 30)
                    ->default('fixed')
                    ->after('structure_mode');
                $table->index('question_generation_mode');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_exam', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam', 'question_generation_mode')) {
                try {
                    $table->dropIndex('table_center_exam_question_generation_mode_index');
                } catch (\Throwable $e) {
                }
                $table->dropColumn('question_generation_mode');
            }
        });
    }
};
