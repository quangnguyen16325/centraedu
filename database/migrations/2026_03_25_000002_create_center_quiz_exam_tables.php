<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Quiz per lesson (cloned from table_quiz*) ───
        Schema::create('table_center_quiz', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('hocphan_noidung_id')->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(10);
            $table->integer('max_attempts')->default(3);
            $table->decimal('pass_score', 5, 2)->default(5.00);
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });

        Schema::create('table_center_quiz_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('table_center_quiz')->cascadeOnDelete();
            $table->enum('type', ['multiple_choice', 'true_false', 'essay'])->default('multiple_choice');
            $table->text('content');
            $table->text('explanation')->nullable();
            $table->decimal('points', 5, 2)->default(1.00);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_center_quiz_answer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('table_center_quiz_question')->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_center_quiz_attempt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id');
            $table->string('masv', 20);
            $table->json('answers')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->integer('correct_count')->default(0);
            $table->integer('total_questions')->default(0);
            $table->enum('status', ['in_progress', 'submitted'])->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['quiz_id', 'masv']);
            $table->foreign('quiz_id')->references('id')->on('table_center_quiz')->cascadeOnDelete();
        });

        // ─── Exam cuối HP (cloned from table_exam*, self-contained) ───
        Schema::create('table_center_exam', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(60);
            $table->integer('max_attempts')->default(1);
            $table->decimal('pass_score', 5, 2)->default(5.00);
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
            $table->index('status');
        });

        Schema::create('table_center_exam_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('table_center_exam')->cascadeOnDelete();
            $table->enum('type', ['multiple_choice', 'true_false', 'essay'])->default('multiple_choice');
            $table->text('content');
            $table->text('explanation')->nullable();
            $table->decimal('points', 5, 2)->default(1.00);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_center_exam_answer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('table_center_exam_question')->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_center_exam_attempt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('masv', 20);
            $table->json('answers')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->integer('correct_count')->default(0);
            $table->integer('total_questions')->default(0);
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['exam_id', 'masv']);
            $table->foreign('exam_id')->references('id')->on('table_center_exam')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_exam_attempt');
        Schema::dropIfExists('table_center_exam_answer');
        Schema::dropIfExists('table_center_exam_question');
        Schema::dropIfExists('table_center_exam');
        Schema::dropIfExists('table_center_quiz_attempt');
        Schema::dropIfExists('table_center_quiz_answer');
        Schema::dropIfExists('table_center_quiz_question');
        Schema::dropIfExists('table_center_quiz');
    }
};
