<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        if (!Schema::hasTable('table_center_phong_dt_program')) {
            Schema::create('table_center_phong_dt_program', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('phong_dt_id');
                $table->unsignedBigInteger('program_id');
                $table->timestamps();

                $table->unique(['phong_dt_id', 'program_id']);
                $table->index('program_id');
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
        Schema::dropIfExists('table_center_phong_dt_program');
    }
};
