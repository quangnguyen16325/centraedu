<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_lophocphan', 'cau_hinh_truc_tiep')) {
                $table->text('cau_hinh_truc_tiep')->nullable()->after('cau_hinh_truc_tuyen')
                    ->comment('JSON: co_so, phong_hoc, quy_che_diem_danh, lich_thu_gio');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_lophocphan', 'cau_hinh_truc_tiep')) {
                $table->dropColumn('cau_hinh_truc_tiep');
            }
        });
    }
};
