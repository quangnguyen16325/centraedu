<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            $table->text('gv_chinh_json')->nullable()->after('id_gv');
            $table->text('gv_phu_json')->nullable()->after('id_gv2');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            $table->dropColumn('gv_chinh_json');
            $table->dropColumn('gv_phu_json');
        });
    }
};
