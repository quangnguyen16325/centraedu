<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_phong_phanhoi', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('phong_id');
            $table->enum('loai_phanhoi', ['baohanh', 'suachua', 'ykien', 'khac'])->default('ykien');
            $table->text('noidung');
            $table->string('nguoi_gui');
            $table->enum('vai_tro', ['sv', 'gv', 'admin'])->default('sv');
            $table->tinyInteger('trangthai')->default(0); // 0=pending, 1=processing, 2=done
            $table->text('ghi_chu_xu_ly')->nullable();
            $table->timestamps();

            $table->index('phong_id');
            $table->index('trangthai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_phong_phanhoi');
    }
};
