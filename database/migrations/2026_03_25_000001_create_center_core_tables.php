<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Chương trình đào tạo ngắn hạn ───
        Schema::create('table_center_program', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 255);                          // Tên chương trình
            $table->text('mota')->nullable();                    // Mô tả
            $table->string('tags', 500)->nullable();             // Tags phân loại (comma-separated)
            $table->string('thumbnail', 500)->nullable();        // Ảnh đại diện
            $table->enum('trang_thai', ['draft', 'active', 'archived'])->default('draft');
            $table->string('created_by', 100)->nullable();       // Email admin tạo
            $table->timestamps();
            $table->softDeletes();

            $table->index('trang_thai');
        });

        // ─── Học phần trong chương trình ───
        Schema::create('table_center_program_hocphan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedInteger('id_hocphan');               // FK → table_hocphan.id
            $table->integer('thu_tu')->default(0);               // Thứ tự hiển thị
            $table->boolean('bat_buoc')->default(true);          // Bắt buộc hay tự chọn
            $table->timestamps();

            $table->unique(['program_id', 'id_hocphan']);
            $table->foreign('program_id')->references('id')->on('table_center_program')->onDelete('cascade');
        });

        // ─── Chuẩn đầu ra chương trình ───
        Schema::create('table_center_program_cdr', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->string('ten_cdr', 50);                      // Ký hiệu: CLO1, CLO2...
            $table->text('noidung');                             // Nội dung chuẩn đầu ra
            $table->integer('thu_tu')->default(0);
            $table->timestamps();

            $table->foreign('program_id')->references('id')->on('table_center_program')->onDelete('cascade');
        });

        // ─── Lớp học phần trung tâm ───
        Schema::create('table_center_lophocphan', function (Blueprint $table) {
            $table->id();
            $table->string('ten_lop', 255);                     // Tên lớp
            $table->string('ma_lop', 50)->nullable();            // Mã lớp
            $table->unsignedBigInteger('program_id')->nullable(); // FK → table_center_program
            $table->unsignedInteger('id_hocphan')->nullable();   // FK → table_hocphan.id
            $table->unsignedInteger('id_gv')->nullable();        // FK → table_giangvien.id
            $table->unsignedInteger('id_gv2')->nullable();       // GV phụ
            $table->date('ngay_bat_dau')->nullable();            // Ngày bắt đầu
            $table->date('ngay_ket_thuc')->nullable();           // Ngày kết thúc
            $table->json('lich_hoc')->nullable();                // [{"thu":"T2","gio_bat_dau":"08:00","gio_ket_thuc":"10:00"},...]
            $table->string('phong', 100)->nullable();            // Phòng học
            $table->integer('so_luong_toi_da')->default(30);
            $table->enum('trang_thai', ['draft', 'active', 'completed', 'cancelled'])->default('draft');
            $table->text('ghi_chu')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('program_id');
            $table->index('id_hocphan');
            $table->index('id_gv');
            $table->index('trang_thai');
        });

        // ─── Đăng ký học viên ───
        Schema::create('table_center_sv_lophocphan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');         // FK → table_center_lophocphan
            $table->string('masv', 20);                          // FK → table_sinhvien.masv
            $table->date('ngay_dang_ky')->nullable();
            $table->tinyInteger('trang_thai')->default(0);       // 0=active, 2=withdrawn
            $table->decimal('diem_cuoi_ky', 5, 2)->nullable();
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->unique(['center_lhp_id', 'masv']);
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
            $table->index('masv');
        });

        // ─── Điểm danh ───
        Schema::create('table_center_diemdanh', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 20);
            $table->unsignedBigInteger('center_lhp_id');
            $table->date('ngay');
            $table->enum('trang_thai', ['present', 'absent', 'late', 'excused'])->default('present');
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['center_lhp_id', 'ngay']);
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
            $table->index('masv');
        });

        // ─── Nội dung buổi học đã dạy ───
        Schema::create('table_center_lhp_noidung', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('hocphan_noidung_id')->nullable(); // FK → table_hocphan_noidung.id
            $table->text('noidung')->nullable();                 // Nội dung tự nhập
            $table->date('ngay_day')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_lhp_noidung');
        Schema::dropIfExists('table_center_diemdanh');
        Schema::dropIfExists('table_center_sv_lophocphan');
        Schema::dropIfExists('table_center_lophocphan');
        Schema::dropIfExists('table_center_program_cdr');
        Schema::dropIfExists('table_center_program_hocphan');
        Schema::dropIfExists('table_center_program');
    }
};
