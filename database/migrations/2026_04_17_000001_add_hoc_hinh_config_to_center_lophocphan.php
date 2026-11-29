<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_lophocphan', 'loai_hinh_hoc')) {
                $table->text('loai_hinh_hoc')->nullable()->after('ghi_chu')
                    ->comment('JSON array: truc_tuyen, video');
            }

            if (!Schema::hasColumn('table_center_lophocphan', 'cau_hinh_truc_tuyen')) {
                $table->text('cau_hinh_truc_tuyen')->nullable()->after('loai_hinh_hoc')
                    ->comment('JSON: lich_thu[], sv_vao_truoc, sv_hoan_thanh_sau, gv_vao_truoc, gv_hoan_thanh_sau');
            }

            if (!Schema::hasColumn('table_center_lophocphan', 'cau_hinh_video')) {
                $table->text('cau_hinh_video')->nullable()->after('cau_hinh_truc_tuyen')
                    ->comment('JSON: thoi_gian_hoc, phan_tram_hoan_thanh, lich_mo, hoc_ngay_le');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            $table->dropColumn(['loai_hinh_hoc', 'cau_hinh_truc_tuyen', 'cau_hinh_video']);
        });
    }
};
