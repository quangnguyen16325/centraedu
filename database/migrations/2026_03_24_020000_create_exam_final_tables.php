<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ngân hàng câu hỏi — thuộc học phần, chia sẻ giữa các đề thi
        Schema::create('table_question_bank', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hocphan_id');
            $table->unsignedBigInteger('noidung_id')->nullable()->comment('Map to table_hocphan_noidung (chương)');
            $table->unsignedBigInteger('clo_id')->nullable()->comment('Chuẩn đầu ra HP');
            $table->enum('question_type', ['multiple_choice', 'true_false', 'essay'])->default('multiple_choice');
            $table->tinyInteger('difficulty')->default(1)->comment('1=Dễ, 2=Trung bình, 3=Khó');
            $table->text('question_text');
            $table->json('options')->nullable()->comment('Array of {text, is_correct} for MCQ/TF');
            $table->text('correct_answer')->nullable()->comment('For essay: sample answer');
            $table->text('explanation')->nullable();
            $table->decimal('default_score', 5, 2)->default(1.00);
            $table->string('tags')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();

            $table->index('hocphan_id');
            $table->index('noidung_id');
            $table->index('clo_id');
            $table->index('difficulty');
        });

        // Đề thi kết thúc HP
        Schema::create('table_exam_final', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hocphan_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(60);
            $table->decimal('total_score', 5, 2)->default(10.00);
            $table->decimal('pass_score', 5, 2)->default(5.00);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->string('created_by')->nullable();
            $table->timestamps();

            $table->index('hocphan_id');
        });

        // Câu hỏi trong đề thi (lấy từ ngân hàng)
        Schema::create('table_exam_final_question', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_final_id');
            $table->unsignedBigInteger('question_bank_id');
            $table->decimal('score', 5, 2)->default(1.00);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('exam_final_id')->references('id')->on('table_exam_final')->onDelete('cascade');
            $table->foreign('question_bank_id')->references('id')->on('table_question_bank')->onDelete('cascade');
        });

        // Ma trận đề thi
        Schema::create('table_exam_final_matrix', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_final_id');
            $table->unsignedBigInteger('noidung_id')->nullable()->comment('Chương');
            $table->unsignedBigInteger('clo_id')->nullable();
            $table->tinyInteger('difficulty')->default(1);
            $table->integer('question_count')->default(0);
            $table->decimal('total_score', 5, 2)->default(0);
            $table->timestamps();

            $table->foreign('exam_final_id')->references('id')->on('table_exam_final')->onDelete('cascade');
        });

        // Suất thi kết thúc HP
        Schema::create('table_exam_final_session', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_final_id');
            $table->unsignedBigInteger('lophocphan_id')->nullable();
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->integer('duration_override')->nullable()->comment('Override duration from exam');
            $table->integer('max_attempts')->default(1);
            $table->enum('grading_policy', ['highest', 'latest', 'average'])->default('highest');
            $table->string('location')->nullable();
            $table->string('password')->nullable()->comment('Optional entry password');
            $table->enum('status', ['scheduled', 'open', 'closed'])->default('scheduled');
            $table->timestamps();

            $table->foreign('exam_final_id')->references('id')->on('table_exam_final')->onDelete('cascade');
            $table->index('lophocphan_id');
        });

        // Lượt thi SV
        Schema::create('table_exam_final_attempt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->string('masv', 20);
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->json('answers')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->foreign('session_id')->references('id')->on('table_exam_final_session')->onDelete('cascade');
            $table->index(['session_id', 'masv']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_exam_final_attempt');
        Schema::dropIfExists('table_exam_final_session');
        Schema::dropIfExists('table_exam_final_matrix');
        Schema::dropIfExists('table_exam_final_question');
        Schema::dropIfExists('table_exam_final');
        Schema::dropIfExists('table_question_bank');
    }
};
