<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 4: Peer Review System
 *
 * table_center_peer_review — Stores individual peer reviews
 *   - reviewer_masv   : SV đang đánh giá
 *   - reviewee_masv   : SV được đánh giá
 *   - submission_id   : ID bài nộp (table_center_bai_tap_nop)
 *   - quiz_attempt_id : Hoặc quiz attempt (nếu peer review cho quiz)
 *   - rubric_scores   : JSON {criterion_id: score, ...}
 *   - total_score     : Tổng điểm tính từ rubric
 *   - comment         : Nhận xét tự do
 *   - status          : draft | submitted
 *
 * table_center_peer_assignment — Phân công reviewer cho bài nộp
 *   - submission_id / quiz_attempt_id
 *   - reviewer_masv
 *   - status: pending | done
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Peer Review records ──────────────────────────────────────────
        Schema::create('table_center_peer_review', function (Blueprint $table) {
            $table->id();

            // Nguồn đánh giá (1 trong 2)
            $table->unsignedBigInteger('submission_id')->nullable()->index()
                  ->comment('FK -> table_center_bai_tap_nop');
            $table->unsignedBigInteger('quiz_attempt_id')->nullable()->index()
                  ->comment('FK -> table_center_quiz_attempt');

            // Người
            $table->string('reviewer_masv', 20)->index();
            $table->string('reviewee_masv', 20)->index();

            // Rubric & Score
            $table->json('rubric_scores')->nullable()
                  ->comment('{"criterion_id": score, ...}');
            $table->float('total_score')->default(0);
            $table->float('max_score')->default(10);

            // Nhận xét
            $table->text('comment')->nullable();

            // Status
            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });

        // ── Peer Assignment — phân công reviewer ────────────────────────
        Schema::create('table_center_peer_assignment', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('submission_id')->nullable()->index();
            $table->unsignedBigInteger('quiz_attempt_id')->nullable()->index();

            $table->string('reviewer_masv', 20)->index();
            $table->string('reviewee_masv', 20)->index();

            // Quiz hoặc bài tập context
            $table->unsignedBigInteger('quiz_id')->nullable();
            $table->unsignedBigInteger('bai_tap_id')->nullable();

            $table->enum('status', ['pending', 'done'])->default('pending');
            $table->timestamp('due_at')->nullable();
            $table->timestamps();

            $table->unique(['submission_id', 'reviewer_masv'], 'uniq_sub_reviewer');
            $table->unique(['quiz_attempt_id', 'reviewer_masv'], 'uniq_attempt_reviewer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_peer_assignment');
        Schema::dropIfExists('table_center_peer_review');
    }
};
