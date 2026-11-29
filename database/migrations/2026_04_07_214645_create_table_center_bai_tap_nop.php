<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_bai_tap_nop', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bai_tap_id');
            $table->string('masv', 50);
            $table->text('noi_dung_bai_lam')->nullable();
            $table->string('file_dinh_kem')->nullable();
            $table->decimal('diem', 5, 2)->nullable();
            $table->text('nhan_xet')->nullable();
            $table->timestamp('ngay_nop')->nullable();
            $table->timestamp('ngay_cham')->nullable();
            $table->timestamps();
            $table->unique(['bai_tap_id', 'masv']);
            $table->foreign('bai_tap_id')
                  ->references('id')
                  ->on('table_center_bai_tap')
                  ->onDelete('cascade');
        });
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bai_tap_nop');
    }
};
