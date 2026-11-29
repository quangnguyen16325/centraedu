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
        Schema::create('table_center_bai_tap_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bai_tap_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('thu_tu')->default(0);
            $table->timestamps();

            $table->index('bai_tap_id');
            $table->index('question_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bai_tap_questions');
    }
};
