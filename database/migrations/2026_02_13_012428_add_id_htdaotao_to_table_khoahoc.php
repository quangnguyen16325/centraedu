<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdHtdaotaoToTableKhoahoc extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_khoahoc', function (Blueprint $table) {
            $table->integer('id_htdaotao')->nullable()->after('id');
        });

        // Default existing cohorts to Standard program (id_htdaotao = 1)
        DB::table('table_khoahoc')->whereNull('id_htdaotao')->update(['id_htdaotao' => 1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_khoahoc', function (Blueprint $table) {
            $table->dropColumn('id_htdaotao');
        });
    }
}
