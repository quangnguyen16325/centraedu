<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('table_center_program_exam', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('exam_id');
            $table->integer('thu_tu')->default(0);
            $table->timestamp('created_at')->nullable();

            $table->unique(['program_id', 'exam_id']);
            $table->foreign('program_id')->references('id')->on('table_center_program')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_program_exam');
    }
};
