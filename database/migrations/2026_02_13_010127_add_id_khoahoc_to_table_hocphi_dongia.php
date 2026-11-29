<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdKhoahocToTableHocphiDongia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('table_hocphi_dongia') && !Schema::hasColumn('table_hocphi_dongia', 'id_khoahoc')) {
            Schema::table('table_hocphi_dongia', function (Blueprint $table) {
                $table->integer('id_khoahoc')->nullable()->after('linhvuc');
            });

            // Set default value 6 (K19 - 2019-2024) for existing records
            DB::table('table_hocphi_dongia')->whereNull('id_khoahoc')->update(['id_khoahoc' => 6]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('table_hocphi_dongia') && Schema::hasColumn('table_hocphi_dongia', 'id_khoahoc')) {
            Schema::table('table_hocphi_dongia', function (Blueprint $table) {
                $table->dropColumn('id_khoahoc');
            });
        }
    }
}
