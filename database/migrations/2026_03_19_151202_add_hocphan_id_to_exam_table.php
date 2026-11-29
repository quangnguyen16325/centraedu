<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_exam', function (Blueprint $table) {
            if (!Schema::hasColumn('table_exam', 'hocphan_id')) {
                $table->unsignedBigInteger('hocphan_id')->nullable()->after('lophocphan_id');
            }
            if (!Schema::hasColumn('table_exam', 'hocphan_noidung_id')) {
                $table->unsignedBigInteger('hocphan_noidung_id')->nullable()->after('hocphan_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_exam', function (Blueprint $table) {
            if (Schema::hasColumn('table_exam', 'hocphan_id')) {
                $table->dropColumn('hocphan_id');
            }
            if (Schema::hasColumn('table_exam', 'hocphan_noidung_id')) {
                $table->dropColumn('hocphan_noidung_id');
            }
        });
    }
};
