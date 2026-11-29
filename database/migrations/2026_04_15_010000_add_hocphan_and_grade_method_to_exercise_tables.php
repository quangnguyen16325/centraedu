<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 1: Extend quiz + bai_tap tables to support hocphan-linked exercises.
 * Both tables previously only linked to center_lhp_id (class).
 * Now they can also link to a monhoc (subject) and optionally a baigiang (VOD lesson).
 * grade_method determines how submissions are graded (auto/gv/ai/peer).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── table_center_quiz ─────────────────────────────────────────
        if (Schema::hasTable('table_center_quiz')) {
            Schema::table('table_center_quiz', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_quiz', 'hocphan_id')) {
                    $table->unsignedBigInteger('hocphan_id')->nullable()->after('center_lhp_id')
                          ->comment('FK -> table_center_monhoc; nullable for backward compat');
                }
                if (!Schema::hasColumn('table_center_quiz', 'baigiang_id')) {
                    $table->unsignedBigInteger('baigiang_id')->nullable()->after('hocphan_id')
                          ->comment('Inline exercise after a specific VOD lesson');
                }
                if (!Schema::hasColumn('table_center_quiz', 'grade_method')) {
                    $table->enum('grade_method', ['auto', 'gv', 'ai', 'peer'])->default('auto')
                          ->after('baigiang_id')
                          ->comment('auto=MCQ immediate; gv=teacher grades; ai=AI; peer=peer review');
                }
                if (!Schema::hasColumn('table_center_quiz', 'enable_ai_grade')) {
                    $table->tinyInteger('enable_ai_grade')->default(0)->after('grade_method');
                }
            });
        }

        // ── table_center_bai_tap ──────────────────────────────────────
        if (Schema::hasTable('table_center_bai_tap')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_bai_tap', 'hocphan_id')) {
                    $table->unsignedBigInteger('hocphan_id')->nullable()->after('center_lhp_id')
                          ->comment('FK -> table_center_monhoc');
                }
                if (!Schema::hasColumn('table_center_bai_tap', 'baigiang_id')) {
                    $table->unsignedBigInteger('baigiang_id')->nullable()->after('hocphan_id')
                          ->comment('Inline exercise after a VOD lesson');
                }
                if (!Schema::hasColumn('table_center_bai_tap', 'grade_method')) {
                    $table->enum('grade_method', ['auto', 'gv', 'ai', 'peer'])->default('gv')
                          ->after('baigiang_id');
                }
                if (!Schema::hasColumn('table_center_bai_tap', 'enable_ai_grade')) {
                    $table->tinyInteger('enable_ai_grade')->default(0)->after('grade_method');
                }
                if (!Schema::hasColumn('table_center_bai_tap', 'rubric')) {
                    $table->json('rubric')->nullable()->after('enable_ai_grade')
                          ->comment('Grading rubric for peer/AI review');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('table_center_quiz', function (Blueprint $table) {
            $table->dropColumn(array_filter(['hocphan_id', 'baigiang_id', 'grade_method', 'enable_ai_grade'],
                fn($col) => Schema::hasColumn('table_center_quiz', $col)));
        });
        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            $table->dropColumn(array_filter(['hocphan_id', 'baigiang_id', 'grade_method', 'enable_ai_grade', 'rubric'],
                fn($col) => Schema::hasColumn('table_center_bai_tap', $col)));
        });
    }
};