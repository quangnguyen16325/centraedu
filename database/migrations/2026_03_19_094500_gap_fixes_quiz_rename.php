<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rename table_sv_baihoc_hoanthanh → table_sinhvien_baihoc_hoanthanh
        if (Schema::hasTable('table_sv_baihoc_hoanthanh') && !Schema::hasTable('table_sinhvien_baihoc_hoanthanh')) {
            Schema::rename('table_sv_baihoc_hoanthanh', 'table_sinhvien_baihoc_hoanthanh');
        }

        // 2. Create Quiz tables (quiz per lesson / hocphan_noidung)
        Schema::create('table_quiz', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('hocphan_noidung_id');  // linked to lesson
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(10);
            $table->integer('max_attempts')->default(3);
            $table->decimal('pass_score', 4, 1)->default(5.0);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();

            $table->index('hocphan_noidung_id');
        });

        Schema::create('table_quiz_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('table_quiz')->cascadeOnDelete();
            $table->enum('type', ['multiple_choice', 'true_false']);
            $table->text('content');
            $table->text('explanation')->nullable();
            $table->decimal('points', 4, 1)->default(1.0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_quiz_answer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('table_quiz_question')->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();
        });

        Schema::create('table_quiz_attempt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('table_quiz')->cascadeOnDelete();
            $table->string('masv', 20);
            $table->json('answers')->nullable();
            $table->decimal('score', 4, 1)->nullable();
            $table->integer('correct_count')->default(0);
            $table->integer('total_questions')->default(0);
            $table->enum('status', ['in_progress', 'submitted'])->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['masv', 'quiz_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_quiz_attempt');
        Schema::dropIfExists('table_quiz_answer');
        Schema::dropIfExists('table_quiz_question');
        Schema::dropIfExists('table_quiz');

        if (Schema::hasTable('table_sinhvien_baihoc_hoanthanh') && !Schema::hasTable('table_sv_baihoc_hoanthanh')) {
            Schema::rename('table_sinhvien_baihoc_hoanthanh', 'table_sv_baihoc_hoanthanh');
        }
    }
};
