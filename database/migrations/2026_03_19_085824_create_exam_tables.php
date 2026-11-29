<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Đề thi/kiểm tra cuối HP
        Schema::create('table_exam', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lophocphan_id'); // references table_lophocphan
            $table->string('title');                      // e.g "Kiểm tra cuối kỳ HP Lập trình Web"
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(60);
            $table->integer('max_attempts')->default(1);
            $table->decimal('pass_score', 5, 2)->default(5.00); // 0-10 scale
            $table->timestamp('start_time')->nullable();        // mở thi
            $table->timestamp('end_time')->nullable();          // đóng thi
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->string('created_by')->nullable();           // admin/gv email
            $table->timestamps();

            $table->index('lophocphan_id');
            $table->index('status');
        });

        // Câu hỏi
        Schema::create('table_exam_question', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->enum('type', ['multiple_choice', 'true_false', 'essay'])->default('multiple_choice');
            $table->text('content');            // nội dung câu hỏi (HTML allowed)
            $table->text('explanation')->nullable(); // giải thích đáp án
            $table->decimal('points', 5, 2)->default(1.00);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('table_exam')->onDelete('cascade');
        });

        // Đáp án cho câu hỏi trắc nghiệm/đúng sai
        Schema::create('table_exam_answer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->text('content');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('question_id')->references('id')->on('table_exam_question')->onDelete('cascade');
        });

        // Lượt thi của SV
        Schema::create('table_exam_attempt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('masv', 20);
            $table->json('answers')->nullable();           // {"q1": "a2", "q2": "a5", ...}
            $table->decimal('score', 5, 2)->nullable();    // 0-10
            $table->integer('correct_count')->default(0);
            $table->integer('total_questions')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->timestamps();

            $table->index(['exam_id', 'masv']);
            $table->foreign('exam_id')->references('id')->on('table_exam')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_exam_attempt');
        Schema::dropIfExists('table_exam_answer');
        Schema::dropIfExists('table_exam_question');
        Schema::dropIfExists('table_exam');
    }
};
