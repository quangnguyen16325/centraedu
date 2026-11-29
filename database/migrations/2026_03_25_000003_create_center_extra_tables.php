<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Bảo lưu lớp học ───
        Schema::create('table_center_baoluu', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('masv', 20);
            $table->text('ly_do')->nullable();
            $table->enum('trang_thai', ['pending', 'approved', 'rejected'])->default('pending');
            $table->date('ngay_yeu_cau')->nullable();
            $table->date('ngay_xu_ly')->nullable();
            $table->string('xu_ly_boi', 100)->nullable();       // Email người duyệt
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['center_lhp_id', 'masv']);
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });

        // ─── Bài tập về nhà ───
        Schema::create('table_center_baitap', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('hocphan_noidung_id')->nullable();
            $table->string('tieu_de', 255);
            $table->text('noi_dung')->nullable();
            $table->string('file_dinh_kem', 500)->nullable();
            $table->dateTime('han_nop')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });

        // ─── Bài nộp của sinh viên ───
        Schema::create('table_center_baitap_nop', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('baitap_id');
            $table->string('masv', 20);
            $table->text('noi_dung_bai_lam')->nullable();
            $table->string('file_dinh_kem', 500)->nullable();
            $table->decimal('diem', 5, 2)->nullable();
            $table->text('nhan_xet')->nullable();
            $table->dateTime('ngay_nop')->nullable();
            $table->dateTime('ngay_cham')->nullable();
            $table->timestamps();

            $table->index(['baitap_id', 'masv']);
            $table->foreign('baitap_id')->references('id')->on('table_center_baitap')->onDelete('cascade');
        });

        // ─── Kiểm tra đầu vào ───
        Schema::create('table_center_entrance_test', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(30);
            $table->decimal('pass_score', 5, 2)->default(5.00);
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->index('program_id');
        });

        Schema::create('table_center_entrance_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('table_center_entrance_test')->cascadeOnDelete();
            $table->enum('type', ['multiple_choice', 'true_false', 'essay'])->default('multiple_choice');
            $table->text('content');
            $table->text('explanation')->nullable();
            $table->decimal('points', 5, 2)->default(1.00);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_center_entrance_answer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('table_center_entrance_question')->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('table_center_entrance_attempt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('test_id');
            $table->string('masv', 20);
            $table->json('answers')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->integer('correct_count')->default(0);
            $table->integer('total_questions')->default(0);
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['test_id', 'masv']);
            $table->foreign('test_id')->references('id')->on('table_center_entrance_test')->cascadeOnDelete();
        });

        // ─── Buổi học trực tuyến ───
        Schema::create('table_center_online_session', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('meeting_url', 500)->nullable();
            $table->date('ngay');
            $table->time('gio_bat_dau')->nullable();
            $table->time('gio_ket_thuc')->nullable();
            $table->text('tai_lieu')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['center_lhp_id', 'ngay']);
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });

        // ─── Xin nghỉ học ───
        Schema::create('table_center_leave_request', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('masv', 20);
            $table->date('ngay_nghi');
            $table->text('ly_do')->nullable();
            $table->enum('trang_thai', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('xu_ly_boi', 100)->nullable();
            $table->timestamps();

            $table->index(['center_lhp_id', 'masv']);
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });

        // ─── Đánh giá lớp (GV / SV) ───
        Schema::create('table_center_evaluation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('nguoi_danh_gia', 100);              // email
            $table->enum('loai', ['teacher', 'student']);
            $table->text('noi_dung')->nullable();
            $table->tinyInteger('diem')->default(5);             // 1-5
            $table->date('ngay')->nullable();
            $table->timestamps();

            $table->index(['center_lhp_id', 'loai']);
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_evaluation');
        Schema::dropIfExists('table_center_leave_request');
        Schema::dropIfExists('table_center_online_session');
        Schema::dropIfExists('table_center_entrance_attempt');
        Schema::dropIfExists('table_center_entrance_answer');
        Schema::dropIfExists('table_center_entrance_question');
        Schema::dropIfExists('table_center_entrance_test');
        Schema::dropIfExists('table_center_baitap_nop');
        Schema::dropIfExists('table_center_baitap');
        Schema::dropIfExists('table_center_baoluu');
    }
};
