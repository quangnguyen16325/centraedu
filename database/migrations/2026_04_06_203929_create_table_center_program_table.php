<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            $table->integer('so_buoi_hoc')->nullable()->after('muc_tieu');
            $table->integer('so_buoi_nghi_toi_da')->nullable()->after('so_buoi_hoc');
            $table->integer('so_ngay_bao_luu')->nullable()->after('so_buoi_nghi_toi_da');
        });
    }

    public function down()
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            $table->dropColumn([
                'so_buoi_hoc',
                'so_buoi_nghi_toi_da',
                'so_ngay_bao_luu',
            ]);
        });
    }
};