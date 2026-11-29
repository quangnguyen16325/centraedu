<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Danh mục phân loại ───
        Schema::create('table_center_category', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->string('slug', 255)->nullable();
            $table->string('loai', 50)->default('general'); // general, monhoc, tailieu, baigiang
            $table->integer('thu_tu')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('loai');
        });

        // ─── Môn học trung tâm ───
        Schema::create('table_center_monhoc', function (Blueprint $table) {
            $table->id();
            $table->string('ma_monhoc', 20)->unique();
            $table->string('ten_monhoc', 255);
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('so_tin_chi')->default(0);
            $table->unsignedInteger('so_tiet_ly_thuyet')->default(0);
            $table->unsignedInteger('so_tiet_thuc_hanh')->default(0);
            $table->unsignedBigInteger('category_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('table_center_category')->nullOnDelete();
        });

        // ─── Giáo trình & tài liệu ───
        Schema::create('table_center_tailieu', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->enum('loai', ['pdf', 'word', 'ppt', 'excel', 'image', 'other'])->default('pdf');
            $table->string('file_path', 500)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->unsignedInteger('file_size')->default(0); // bytes
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->string('uploaded_by', 100)->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_public')->default(true);
            $table->timestamps();

            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
            $table->foreign('program_id')->references('id')->on('table_center_program')->nullOnDelete();
        });

        // ─── Ngân hàng câu hỏi đơn ───
        Schema::create('table_center_question_bank', function (Blueprint $table) {
            $table->id();
            $table->text('noi_dung');
            $table->enum('loai', ['trac_nghiem', 'dien_khuyet', 'tu_luan', 'dung_sai'])->default('trac_nghiem');
            $table->enum('do_kho', ['de', 'trung_binh', 'kho'])->default('trung_binh');
            $table->text('dap_an_a')->nullable();
            $table->text('dap_an_b')->nullable();
            $table->text('dap_an_c')->nullable();
            $table->text('dap_an_d')->nullable();
            $table->string('dap_an_dung', 10)->nullable(); // A,B,C,D or true/false
            $table->text('giai_thich')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
            $table->foreign('category_id')->references('id')->on('table_center_category')->nullOnDelete();
            $table->index(['loai', 'do_kho']);
        });

        // ─── Ngân hàng câu hỏi nhóm ───
        Schema::create('table_center_question_group', function (Blueprint $table) {
            $table->id();
            $table->string('ten_nhom', 255);
            $table->text('mo_ta')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
        });

        // ─── Liên kết nhóm ↔ câu hỏi ───
        Schema::create('table_center_question_group_item', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('thu_tu')->default(0);

            $table->unique(['group_id', 'question_id']);
            $table->foreign('group_id')->references('id')->on('table_center_question_group')->cascadeOnDelete();
            $table->foreign('question_id')->references('id')->on('table_center_question_bank')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_question_group_item');
        Schema::dropIfExists('table_center_question_group');
        Schema::dropIfExists('table_center_question_bank');
        Schema::dropIfExists('table_center_tailieu');
        Schema::dropIfExists('table_center_monhoc');
        Schema::dropIfExists('table_center_category');
    }
};
