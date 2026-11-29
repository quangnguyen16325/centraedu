<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableHocphiDongiaPdfAndAddIdHtdaotao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Create table_hocphi_dongia_pdf
        if (!Schema::hasTable('table_hocphi_dongia_pdf')) {
            Schema::create('table_hocphi_dongia_pdf', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('namhoc')->nullable();
                $table->text('ghichu')->nullable(); // PDF URL
                $table->timestamps();
            });
        }

        // 2. Add id_htdaotao column to table_hocphi_dongia
        if (Schema::hasTable('table_hocphi_dongia') && !Schema::hasColumn('table_hocphi_dongia', 'id_htdaotao')) {
            Schema::table('table_hocphi_dongia', function (Blueprint $table) {
                $table->integer('id_htdaotao')->nullable()->after('id_khoahoc');
            });

            // Set default value 1 (standard program) for existing records
            DB::table('table_hocphi_dongia')->whereNull('id_htdaotao')->update(['id_htdaotao' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('table_hocphi_dongia') && Schema::hasColumn('table_hocphi_dongia', 'id_htdaotao')) {
            Schema::table('table_hocphi_dongia', function (Blueprint $table) {
                $table->dropColumn('id_htdaotao');
            });
        }

        Schema::dropIfExists('table_hocphi_dongia_pdf');
    }
}
