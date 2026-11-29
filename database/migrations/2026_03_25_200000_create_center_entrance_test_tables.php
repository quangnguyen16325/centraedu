<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCenterEntranceTestTables extends Migration
{
    public function up()
    {
        // Main entrance test table
        if (!Schema::hasTable('table_center_kiemtra_dauvao')) {
            Schema::create('table_center_kiemtra_dauvao', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('program_id')->nullable();
                $table->string('title', 255);
                $table->integer('duration_minutes')->default(60);
                $table->decimal('pass_score', 5, 2)->default(50);
                $table->string('status', 20)->default('draft'); // draft, active, archived
                $table->timestamps();
            });
        }

        // Questions
        if (!Schema::hasTable('table_center_kiemtra_dauvao_question')) {
            Schema::create('table_center_kiemtra_dauvao_question', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('test_id');
                $table->text('content');
                $table->string('type', 20)->default('single'); // single, multiple
                $table->text('explanation')->nullable();
                $table->integer('points')->default(1);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index('test_id');
            });
        }

        // Answers
        if (!Schema::hasTable('table_center_kiemtra_dauvao_answer')) {
            Schema::create('table_center_kiemtra_dauvao_answer', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('question_id');
                $table->text('content');
                $table->tinyInteger('is_correct')->default(0);
                $table->timestamps();

                $table->index('question_id');
            });
        }

        // Student attempts
        if (!Schema::hasTable('table_center_kiemtra_dauvao_attempt')) {
            Schema::create('table_center_kiemtra_dauvao_attempt', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('test_id');
                $table->string('masv', 20);
                $table->decimal('score', 5, 2)->nullable();
                $table->text('answers_json')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();

                $table->index(['test_id', 'masv']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('table_center_kiemtra_dauvao_attempt');
        Schema::dropIfExists('table_center_kiemtra_dauvao_answer');
        Schema::dropIfExists('table_center_kiemtra_dauvao_question');
        Schema::dropIfExists('table_center_kiemtra_dauvao');
    }
}
