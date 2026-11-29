<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Bài giảng (unified: video/audio/scorm/xapi) ───
        Schema::create('table_center_baigiang', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->enum('loai', ['video', 'audio', 'scorm', 'xapi'])->default('video');
            $table->string('url', 500)->nullable();           // YouTube/Vimeo URL or xAPI endpoint
            $table->string('file_path', 500)->nullable();     // uploaded file (audio/scorm package)
            $table->string('file_name', 255)->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->unsignedInteger('view_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
            $table->foreign('program_id')->references('id')->on('table_center_program')->nullOnDelete();
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->nullOnDelete();
            $table->index('loai');
        });

        // ─── FAQ chương trình ───
        Schema::create('table_center_faq', function (Blueprint $table) {
            $table->id();
            $table->text('cau_hoi');
            $table->text('tra_loi');
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->integer('thu_tu')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('program_id')->references('id')->on('table_center_program')->nullOnDelete();
            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
        });

        // ─── Mẫu khảo sát ───
        Schema::create('table_center_survey', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->enum('trang_thai', ['draft', 'active', 'closed'])->default('draft');
            $table->timestamp('ngay_bat_dau')->nullable();
            $table->timestamp('ngay_ket_thuc')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('program_id')->references('id')->on('table_center_program')->nullOnDelete();
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->nullOnDelete();
        });

        Schema::create('table_center_survey_question', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('survey_id');
            $table->text('noi_dung');
            $table->enum('loai', ['text', 'rating', 'single_choice', 'multi_choice'])->default('text');
            $table->text('options')->nullable(); // JSON for choices
            $table->integer('thu_tu')->default(0);
            $table->boolean('required')->default(true);

            $table->foreign('survey_id')->references('id')->on('table_center_survey')->cascadeOnDelete();
        });

        Schema::create('table_center_survey_response', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('survey_id');
            $table->unsignedBigInteger('question_id');
            $table->string('masv', 20);
            $table->text('answer')->nullable();
            $table->unsignedInteger('rating')->nullable();
            $table->timestamps();

            $table->foreign('survey_id')->references('id')->on('table_center_survey')->cascadeOnDelete();
            $table->foreign('question_id')->references('id')->on('table_center_survey_question')->cascadeOnDelete();
            $table->index('masv');
        });

        // ─── Cài đặt ngày nghỉ ───
        Schema::create('table_center_holiday', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->unsignedBigInteger('center_lhp_id')->nullable(); // null = all classes
            $table->text('ghi_chu')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->nullOnDelete();
        });

        // ─── Phôi chứng chỉ ───
        Schema::create('table_center_cert_template', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->text('html_content'); // HTML template with placeholders
            $table->string('orientation', 20)->default('landscape'); // landscape/portrait
            $table->string('paper_size', 10)->default('A4');
            $table->boolean('is_default')->default(false);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_cert_template');
        Schema::dropIfExists('table_center_holiday');
        Schema::dropIfExists('table_center_survey_response');
        Schema::dropIfExists('table_center_survey_question');
        Schema::dropIfExists('table_center_survey');
        Schema::dropIfExists('table_center_faq');
        Schema::dropIfExists('table_center_baigiang');
    }
};
