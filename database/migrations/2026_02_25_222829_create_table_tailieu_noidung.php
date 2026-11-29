<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableTailieuNoidung extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_tailieu_noidung', function (Blueprint $table) {
            $table->id();
            $table->integer('id_noidung')->unsigned();
            $table->string('ten_file');
            $table->string('duong_dan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_tailieu_noidung');
    }
}
