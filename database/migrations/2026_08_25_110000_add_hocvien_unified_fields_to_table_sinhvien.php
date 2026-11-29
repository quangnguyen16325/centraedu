<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('table_sinhvien')) {
            Schema::table('table_sinhvien', function (Blueprint $table) {
                if (!Schema::hasColumn('table_sinhvien', 'ten_hien_thi')) {
                    $table->string('ten_hien_thi')->nullable()->after('ten');
                }
                if (!Schema::hasColumn('table_sinhvien', 'sdt_zalo_line')) {
                    $table->string('sdt_zalo_line')->nullable()->after('dienthoai');
                }
                if (!Schema::hasColumn('table_sinhvien', 'link_facebook')) {
                    $table->string('link_facebook', 500)->nullable()->after('sdt_zalo_line');
                }
                if (!Schema::hasColumn('table_sinhvien', 'link_qr_ket_ban')) {
                    $table->string('link_qr_ket_ban', 500)->nullable()->after('link_facebook');
                }
                if (!Schema::hasColumn('table_sinhvien', 'quoc_gia')) {
                    $table->string('quoc_gia', 50)->nullable()->default('VN')->after('link_qr_ket_ban');
                }
                if (!Schema::hasColumn('table_sinhvien', 'thong_tin_ban_giao')) {
                    $table->text('thong_tin_ban_giao')->nullable()->after('quoc_gia');
                }
                if (!Schema::hasColumn('table_sinhvien', 'ma_goi_hoc')) {
                    $table->string('ma_goi_hoc', 100)->nullable()->after('thong_tin_ban_giao');
                }
                if (!Schema::hasColumn('table_sinhvien', 'trinh_do_dau_vao')) {
                    $table->string('trinh_do_dau_vao', 100)->nullable()->after('ma_goi_hoc');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_sinhvien')) {
            Schema::table('table_sinhvien', function (Blueprint $table) {
                $columns = [
                    'ten_hien_thi',
                    'sdt_zalo_line',
                    'link_facebook',
                    'link_qr_ket_ban',
                    'quoc_gia',
                    'thong_tin_ban_giao',
                    'ma_goi_hoc',
                    'trinh_do_dau_vao',
                ];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('table_sinhvien', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
