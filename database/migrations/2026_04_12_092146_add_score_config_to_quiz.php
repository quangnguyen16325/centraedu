<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_quiz', function (Blueprint $table) {
            $table->enum('quiz_type', ['multiple_choice', 'essay', 'mixed'])->default('multiple_choice')->after('hocphan_noidung_id');
            $table->decimal('total_score', 5, 2)->default(10.00)->after('pass_score');
            $table->decimal('multiple_choice_score', 5, 2)->default(10.00)->after('total_score');
            $table->decimal('essay_score', 5, 2)->default(0.00)->after('multiple_choice_score');
            $table->boolean('publish_grade')->default(false)->after('status')->comment('Publish grades immediately');
        });

        Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
            $table->decimal('essay_score_earned', 5, 2)->nullable()->after('score');
            $table->decimal('mc_score_earned', 5, 2)->nullable()->after('essay_score_earned');
            $table->enum('grading_status', ['auto_graded', 'pending_essay', 'fully_graded'])->default('auto_graded')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_quiz', function (Blueprint $table) {
            $table->dropColumn(['quiz_type', 'total_score', 'multiple_choice_score', 'essay_score', 'publish_grade']);
        });

        Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
            $table->dropColumn(['essay_score_earned', 'mc_score_earned', 'grading_status']);
        });
    }
};
