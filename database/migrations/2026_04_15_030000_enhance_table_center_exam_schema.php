<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_exam', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam', 'exam_type')) {
                $table->enum('exam_type', ['multiple_choice', 'essay', 'mixed'])->default('multiple_choice')->after('status');
            }
            if (!Schema::hasColumn('table_center_exam', 'total_score')) {
                $table->decimal('total_score', 5, 2)->default(10.00)->after('pass_score');
            }
            if (!Schema::hasColumn('table_center_exam', 'multiple_choice_score')) {
                $table->decimal('multiple_choice_score', 5, 2)->default(10.00)->after('total_score');
            }
            if (!Schema::hasColumn('table_center_exam', 'essay_score')) {
                $table->decimal('essay_score', 5, 2)->default(0.00)->after('multiple_choice_score');
            }
            if (!Schema::hasColumn('table_center_exam', 'mc_count')) {
                $table->integer('mc_count')->default(0)->after('multiple_choice_score');
            }
            if (!Schema::hasColumn('table_center_exam', 'essay_count')) {
                $table->integer('essay_count')->default(0)->after('essay_score');
            }
            if (!Schema::hasColumn('table_center_exam', 'publish_grade')) {
                $table->boolean('publish_grade')->default(false)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_exam', function (Blueprint $table) {
            $table->dropColumn([
                'exam_type',
                'total_score',
                'multiple_choice_score',
                'essay_score',
                'mc_count',
                'essay_count',
                'publish_grade'
            ]);
        });
    }
};