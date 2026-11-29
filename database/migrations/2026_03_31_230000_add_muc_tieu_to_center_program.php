<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            $table->text('muc_tieu')->nullable()->after('mota'); // Mục tiêu chương trình
            $table->string('tac_gia', 255)->nullable()->after('ten'); // Tác giả
            $table->text('quy_dinh_dang_ky')->nullable()->after('muc_tieu'); // Quy định đăng ký
            $table->text('dieu_kien_tot_nghiep')->nullable()->after('quy_dinh_dang_ky'); // Điều kiện tốt nghiệp
            $table->string('ma', 50)->nullable()->after('id'); // Mã chương trình
        });
    }

    public function down(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            $table->dropColumn(['muc_tieu', 'tac_gia', 'quy_dinh_dang_ky', 'dieu_kien_tot_nghiep', 'ma']);
        });
    }
};
