<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('table_center_exam')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_exam', 'pass_points')) {
                    $table->decimal('pass_points', 6, 2)->nullable()->after('pass_score');
                }
            });

            DB::table('table_center_exam')
                ->select('id', 'pass_score', 'total_score')
                ->orderBy('id')
                ->get()
                ->each(function (object $exam): void {
                    $totalScore = (float) ($exam->total_score ?? 0);
                    $passPercent = (float) ($exam->pass_score ?? 0);
                    $passPoints = $totalScore > 0
                        ? round(($totalScore * $passPercent) / 100, 2)
                        : 0;

                    DB::table('table_center_exam')
                        ->where('id', $exam->id)
                        ->update(['pass_points' => $passPoints]);
                });
        }

        if (Schema::hasTable('table_center_exam_section')) {
            Schema::table('table_center_exam_section', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_exam_section', 'pass_question_count')) {
                    $table->unsignedInteger('pass_question_count')->default(0)->after('question_count');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_exam_section')) {
            Schema::table('table_center_exam_section', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_exam_section', 'pass_question_count')) {
                    $table->dropColumn('pass_question_count');
                }
            });
        }

        if (Schema::hasTable('table_center_exam')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_exam', 'pass_points')) {
                    $table->dropColumn('pass_points');
                }
            });
        }
    }
};
