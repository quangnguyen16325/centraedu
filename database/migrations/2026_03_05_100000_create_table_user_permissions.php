<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableUserPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_user_permissions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_gv')->nullable()->comment('FK tới table_giangvien.id (nullable cho tài khoản chức năng)');
            $table->string('email')->unique()->comment('Email đăng nhập Google (khoá tra cứu chính)');
            $table->string('login_role')->comment('Vai trò: khaothi|thanhtra|csvc|ctsv|taichinhketoan|pdt_chuyenvien|hanhchinh|pdt_caocap');
            $table->string('redirect_route')->comment('Tên route Laravel redirect sau login');
            $table->text('session_flags')->nullable()->comment('JSON: các session key cần set. Giá trị: "email"|"admin"|null');
            $table->tinyInteger('is_active')->default(1)->comment('1=active, 0=disabled');
            $table->timestamps();

            $table->foreign('id_gv')->references('id')->on('table_giangvien')->onDelete('set null');
            $table->index('email');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_user_permissions');
    }
}
