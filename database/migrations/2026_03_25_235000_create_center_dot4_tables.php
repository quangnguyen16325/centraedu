<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Vào muộn (HV + GV unified) ───
        Schema::create('table_center_vao_muon', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('lich_day_id')->nullable();
            $table->enum('doi_tuong', ['hv', 'gv']); // student or teacher
            $table->string('email_or_masv', 100);     // email for GV, masv for HV
            $table->date('ngay');
            $table->time('gio_vao')->nullable();       // actual join time
            $table->time('gio_bat_dau')->nullable();   // scheduled start time
            $table->unsignedInteger('muon_phut')->default(0); // minutes late
            $table->text('ly_do')->nullable();
            $table->string('reported_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->cascadeOnDelete();
            $table->foreign('lich_day_id')->references('id')->on('table_center_lich_day')->nullOnDelete();
            $table->index(['doi_tuong', 'ngay']);
        });

        // ─── Bài tập về nhà ───
        Schema::create('table_center_bai_tap', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->date('ngay_giao')->nullable();
            $table->date('han_nop')->nullable();
            $table->string('file_path', 500)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->enum('trang_thai', ['draft', 'published', 'closed'])->default('draft');
            $table->unsignedInteger('so_bai_nop')->default(0);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->nullOnDelete();
            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
        });

        // ─── Đơn xin nghỉ ───
        Schema::create('table_center_don_nghi', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 20);
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('lich_day_id')->nullable();
            $table->date('ngay_nghi');
            $table->text('ly_do');
            $table->string('file_minh_chung', 500)->nullable(); // evidence file
            $table->enum('trang_thai', ['cho_duyet', 'dong_y', 'tu_choi'])->default('cho_duyet');
            $table->text('ghi_chu_duyet')->nullable();
            $table->string('duyet_boi', 100)->nullable();
            $table->timestamp('ngay_duyet')->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->cascadeOnDelete();
            $table->foreign('lich_day_id')->references('id')->on('table_center_lich_day')->nullOnDelete();
            $table->index(['masv', 'trang_thai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_don_nghi');
        Schema::dropIfExists('table_center_bai_tap');
        Schema::dropIfExists('table_center_vao_muon');
    }
};
