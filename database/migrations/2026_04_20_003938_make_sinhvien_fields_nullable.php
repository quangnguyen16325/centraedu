<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->date('ngaysinh')->nullable()->change();
            $table->tinyInteger('gioitinh')->nullable()->change();
            $table->string('dienthoai', 20)->nullable()->change();
            $table->string('diachi', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->date('ngaysinh')->nullable(false)->change();
            $table->tinyInteger('gioitinh')->nullable(false)->change();
            $table->string('dienthoai', 20)->nullable(false)->change();
            $table->string('diachi', 255)->nullable(false)->change();
        });
    }
};
