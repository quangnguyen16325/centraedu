<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Khóa học (course = chương trình + thời gian cụ thể) ───
        Schema::create('table_center_khoa_hoc', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khoa_hoc', 50)->nullable();
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->date('ngay_bat_dau')->nullable();
            $table->date('ngay_ket_thuc')->nullable();
            $table->enum('trang_thai', ['sap_mo', 'dang_dien_ra', 'da_ket_thuc'])->default('sap_mo');
            $table->unsignedInteger('so_luong_toi_da')->default(0);
            $table->decimal('hoc_phi', 12, 0)->default(0);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('program_id')->references('id')->on('table_center_program')->nullOnDelete();
            $table->index('trang_thai');
        });

        // ─── Đề thi (exam templates for reuse) ───
        Schema::create('table_center_de_thi', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->unsignedInteger('thoi_gian_phut')->default(60);
            $table->unsignedInteger('so_cau')->default(0);
            $table->decimal('diem_toi_da', 5, 2)->default(10);
            $table->enum('loai', ['trac_nghiem', 'tu_luan', 'hon_hop'])->default('trac_nghiem');
            $table->text('noi_dung_json')->nullable(); // JSON: question IDs + points
            $table->boolean('is_active')->default(true);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('monhoc_id')->references('id')->on('table_center_monhoc')->nullOnDelete();
        });

        // ─── Lịch dạy trực tuyến ───
        Schema::create('table_center_lich_day', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('email_gv', 100);
            $table->date('ngay');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
            $table->string('phong_hoc', 50)->nullable(); // room name or online link
            $table->string('link_meeting', 500)->nullable();
            $table->text('noi_dung')->nullable();
            $table->enum('trang_thai', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->cascadeOnDelete();
            $table->index(['ngay', 'email_gv']);
        });

        // ─── Đánh giá lớp trực tuyến (GV + HV) ───
        Schema::create('table_center_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('lich_day_id')->nullable();
            $table->enum('nguoi_danh_gia', ['gv', 'hv']); // teacher or student
            $table->string('email_or_masv', 100); // email for GV, masv for HV
            $table->unsignedTinyInteger('diem_so')->default(5); // 1-5 stars
            $table->text('nhan_xet')->nullable();
            $table->text('gop_y')->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->cascadeOnDelete();
            $table->foreign('lich_day_id')->references('id')->on('table_center_lich_day')->nullOnDelete();
            $table->index(['nguoi_danh_gia', 'center_lhp_id']);
        });

        // ─── Chất lượng thiết bị HV ───
        Schema::create('table_center_thiet_bi', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 20);
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->string('loai_thiet_bi', 100)->nullable(); // laptop/desktop/tablet/phone
            $table->string('he_dieu_hanh', 100)->nullable();
            $table->string('trinh_duyet', 100)->nullable();
            $table->boolean('co_camera')->default(false);
            $table->boolean('co_mic')->default(false);
            $table->enum('chat_luong_mang', ['tot', 'trung_binh', 'yeu'])->default('trung_binh');
            $table->text('ghi_chu')->nullable();
            $table->string('reported_by', 100)->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->nullOnDelete();
            $table->index('masv');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_thiet_bi');
        Schema::dropIfExists('table_center_danh_gia');
        Schema::dropIfExists('table_center_lich_day');
        Schema::dropIfExists('table_center_de_thi');
        Schema::dropIfExists('table_center_khoa_hoc');
    }
};
