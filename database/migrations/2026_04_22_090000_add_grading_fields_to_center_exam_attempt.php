<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add grading fields to exam attempts.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam_attempt', 'manual_grades')) {
                $table->json('manual_grades')->nullable()->after('answers');
            }
            if (!Schema::hasColumn('table_center_exam_attempt', 'teacher_feedback')) {
                $table->text('teacher_feedback')->nullable()->after('manual_grades');
            }
            if (!Schema::hasColumn('table_center_exam_attempt', 'essay_score_earned')) {
                $table->decimal('essay_score_earned', 5, 2)->nullable()->after('score');
            }
            if (!Schema::hasColumn('table_center_exam_attempt', 'mc_score_earned')) {
                $table->decimal('mc_score_earned', 5, 2)->nullable()->after('essay_score_earned');
            }
            if (!Schema::hasColumn('table_center_exam_attempt', 'grading_status')) {
                $table->enum('grading_status', ['auto_graded', 'pending_essay', 'fully_graded'])->default('auto_graded')->after('status');
            }
        });
    }

    /**
     * Remove grading fields from exam attempts.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam_attempt', 'manual_grades')) {
                $table->dropColumn('manual_grades');
            }
            if (Schema::hasColumn('table_center_exam_attempt', 'teacher_feedback')) {
                $table->dropColumn('teacher_feedback');
            }
            if (Schema::hasColumn('table_center_exam_attempt', 'essay_score_earned')) {
                $table->dropColumn('essay_score_earned');
            }
            if (Schema::hasColumn('table_center_exam_attempt', 'mc_score_earned')) {
                $table->dropColumn('mc_score_earned');
            }
            if (Schema::hasColumn('table_center_exam_attempt', 'grading_status')) {
                $table->dropColumn('grading_status');
            }
        });
    }
};
