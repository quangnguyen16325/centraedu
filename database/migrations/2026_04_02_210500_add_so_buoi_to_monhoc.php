<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('table_center_monhoc', function (Blueprint $t) {
            if (!Schema::hasColumn('table_center_monhoc', 'so_buoi')) {
                $t->unsignedSmallInteger('so_buoi')->default(0)->after('so_tiet_thuc_hanh');
            }
        });
    }
    public function down(): void
    {
        Schema::table('table_center_monhoc', function (Blueprint $t) {
            $t->dropColumn('so_buoi');
        });
    }
};
