<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_quy_dinh_gv')) {
            Schema::create('table_center_quy_dinh_gv', function (Blueprint $table) {
                $table->id();
                $table->string('tieu_de', 255);
                $table->text('noi_dung');
                $table->string('loai', 50)->default('general');
                $table->tinyInteger('is_active')->default(1);
                $table->string('created_by', 255)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_quy_dinh_gv');
    }
};
