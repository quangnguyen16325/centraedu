<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameTableTailieuNoidungToHocphanNoidungTailieu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('table_tailieu_noidung', 'table_hocphan_noidung_tailieu');
        Schema::table('table_hocphan_noidung_tailieu', function (Blueprint $table) {
            $table->string('kich_thuoc')->nullable()->after('duong_dan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_hocphan_noidung_tailieu', function (Blueprint $table) {
            $table->dropColumn('kich_thuoc');
        });
        Schema::rename('table_hocphan_noidung_tailieu', 'table_tailieu_noidung');
    }
}
