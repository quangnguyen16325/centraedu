<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt_question')) {
            Schema::create('table_center_exam_attempt_question', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('attempt_id');
                $table->unsignedBigInteger('bank_question_id')->nullable();
                $table->string('section_code', 80)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->decimal('points', 6, 2)->default(0);
                $table->longText('question_snapshot_json')->nullable();
                $table->longText('answers_snapshot_json')->nullable();
                $table->timestamps();

                $table->foreign('attempt_id')
                    ->references('id')
                    ->on('table_center_exam_attempt')
                    ->cascadeOnDelete();

                $table->index(['attempt_id', 'sort_order']);
                $table->index(['attempt_id', 'section_code']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_exam_attempt_question');
    }
};
