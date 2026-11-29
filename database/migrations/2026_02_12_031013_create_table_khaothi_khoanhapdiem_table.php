<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableKhaothiKhoanhapdiemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('table_khaothi_khoanhapdiem')) {
            Schema::create('table_khaothi_khoanhapdiem', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('idlop')->index()->nullable();
                $table->dateTime('khoagiuaky')->nullable();
                $table->dateTime('khoathanhphan')->nullable();
                $table->dateTime('khoacuoiky')->nullable();
                $table->dateTime('khoagiuaky_giahan')->nullable();
                $table->dateTime('khoathanhphan_giahan')->nullable();
                $table->dateTime('khoacuoiky_giahan')->nullable();
                $table->tinyInteger('xacnhangiuaky')->nullable();
                $table->tinyInteger('xacnhanthanhphan')->nullable();
                $table->tinyInteger('xacnhancuoiky')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_khaothi_khoanhapdiem');
    }
}
