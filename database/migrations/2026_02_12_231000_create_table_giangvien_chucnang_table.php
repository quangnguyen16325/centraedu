<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableGiangvienChucnangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_giangvien_chucnang', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_gv')->unsigned();
            $table->text('chucnangquanly')->nullable();
            $table->text('chucnanggiangday')->nullable();
            $table->text('chucnangnghiencuukhoahoc')->nullable();
            $table->text('chucnangphucvucongdong')->nullable();
            $table->datetime('dateUpdated')->nullable();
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
        Schema::dropIfExists('table_giangvien_chucnang');
    }
}
