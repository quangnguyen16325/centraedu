<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_phuhuynh', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 20);                           // FK → table_sinhvien.masv
            $table->string('ho_ten', 100);
            $table->string('moi_quan_he', 30)->default('cha_me'); // cha_me, ong_ba, giam_ho
            $table->string('email', 100)->nullable();
            $table->string('dien_thoai', 20)->nullable();
            $table->string('zalo_uid', 100)->nullable();          // for Zalo OA delivery
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('masv', 'idx_ph_masv');
            $table->index('email', 'idx_ph_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_phuhuynh');
    }
};
