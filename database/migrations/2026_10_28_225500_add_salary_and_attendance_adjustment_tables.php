<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('table_giangvien') && !Schema::hasColumn('table_giangvien', 'don_gia_gio')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                $table->decimal('don_gia_gio', 14, 2)->nullable()->default(150000.00)->comment('Đơn giá thù lao/giờ (VNĐ)');
            });
        }

        if (Schema::hasTable('table_center_online_session')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_online_session', 'so_buoi_tinh_cong')) {
                    $table->decimal('so_buoi_tinh_cong', 4, 2)->nullable()->default(1.00)->comment('Số buổi được tính công');
                }
                if (!Schema::hasColumn('table_center_online_session', 'ghi_chu_cham_cong')) {
                    $table->text('ghi_chu_cham_cong')->nullable()->comment('Ghi chú lý do điều chỉnh chấm công');
                }
                if (!Schema::hasColumn('table_center_online_session', 'dieu_chinh_boi')) {
                    $table->string('dieu_chinh_boi', 100)->nullable()->comment('Admin/PDT thực hiện điều chỉnh');
                }
                if (!Schema::hasColumn('table_center_online_session', 'dieu_chinh_at')) {
                    $table->timestamp('dieu_chinh_at')->nullable()->comment('Thời điểm điều chỉnh chấm công');
                }
            });
        }

        if (!Schema::hasTable('table_center_teacher_attendance_adjustment')) {
            Schema::create('table_center_teacher_attendance_adjustment', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('gv_id');
                $table->unsignedBigInteger('center_lhp_id');
                $table->unsignedBigInteger('session_id')->nullable();
                $table->date('ngay_hoc');
                $table->decimal('so_buoi_goc', 4, 2)->default(1.00);
                $table->decimal('so_buoi_dieu_chinh', 4, 2);
                $table->text('ly_do')->nullable();
                $table->string('created_by', 100)->nullable();
                $table->timestamps();

                $table->index(['gv_id', 'center_lhp_id'], 'idx_cta_gv_lhp');
                $table->index(['center_lhp_id', 'ngay_hoc'], 'idx_cta_lhp_date');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_teacher_attendance_adjustment');

        if (Schema::hasTable('table_center_online_session')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $cols = ['so_buoi_tinh_cong', 'ghi_chu_cham_cong', 'dieu_chinh_boi', 'dieu_chinh_at'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('table_center_online_session', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('table_giangvien') && Schema::hasColumn('table_giangvien', 'don_gia_gio')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                $table->dropColumn('don_gia_gio');
            });
        }
    }
};
