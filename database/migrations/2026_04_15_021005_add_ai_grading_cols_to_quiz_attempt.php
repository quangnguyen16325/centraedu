<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 catch-up: add ai_grading columns to table_center_quiz_attempt
 * Also add admin_score column for manual override.
 *
 * Phase 4 catch-up: add peer review fields to table_center_bai_tap_nop
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── quiz attempt: AI grading columns ──────────────────────────────
        if (Schema::hasTable('table_center_quiz_attempt')) {
            Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_quiz_attempt', 'ai_grades')) {
                    $table->json('ai_grades')->nullable()->after('answers')->comment('Per-question AI grade JSON');
                }
                if (!Schema::hasColumn('table_center_quiz_attempt', 'ai_grading_status')) {
                    $table->string('ai_grading_status', 20)->nullable()->after('ai_grades')->comment('pending|processing|done|failed');
                }
                if (!Schema::hasColumn('table_center_quiz_attempt', 'ai_graded_at')) {
                    $table->timestamp('ai_graded_at')->nullable()->after('ai_grading_status');
                }
                if (!Schema::hasColumn('table_center_quiz_attempt', 'admin_score')) {
                    $table->float('admin_score')->nullable()->after('score')->comment('Admin manual override score');
                }
            });
        }

        // ── bai_tap_nop: peer review fields ───────────────────────────────
        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_bai_tap_nop', 'peer_review_status')) {
                    $table->string('peer_review_status', 20)->nullable()->after('diem')
                          ->comment('pending|assigned|done');
                }
                if (!Schema::hasColumn('table_center_bai_tap_nop', 'peer_final_score')) {
                    $table->float('peer_final_score')->nullable()->after('peer_review_status')
                          ->comment('Aggregated peer score');
                }
                if (!Schema::hasColumn('table_center_bai_tap_nop', 'peer_feedback')) {
                    $table->text('peer_feedback')->nullable()->after('peer_final_score');
                }
            });
        }

    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_quiz_attempt')) {
            Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
                $table->dropColumn(['ai_grades', 'ai_grading_status', 'ai_graded_at', 'admin_score']);
            });
        }

        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropColumn(['peer_review_status', 'peer_final_score', 'peer_feedback']);
            });
        }
    }
};
