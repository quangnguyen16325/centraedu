<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_program', 'yeu_cau_chuong_trinh')) {
            Schema::table('table_center_program', function (Blueprint $table) {
                $table->text('yeu_cau_chuong_trinh')->nullable()->after('quy_dinh_dang_ky');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('table_center_program', 'yeu_cau_chuong_trinh')) {
            Schema::table('table_center_program', function (Blueprint $table) {
                $table->dropColumn('yeu_cau_chuong_trinh');
            });
        }
    }
};
