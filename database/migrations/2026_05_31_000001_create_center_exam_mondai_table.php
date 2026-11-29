<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam_mondai')) {
            Schema::create('table_center_exam_mondai', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_id')->constrained('table_center_exam')->cascadeOnDelete();
                $table->foreignId('section_id')->constrained('table_center_exam_section')->cascadeOnDelete();
                $table->string('mondai_code', 80)->nullable();
                $table->string('mondai_name', 255);
                $table->string('scoring_mode', 20)->default('uniform'); // 'uniform', 'custom'
                $table->decimal('points_per_question', 5, 2)->default(1.00);
                $table->decimal('total_score', 6, 2)->default(0.00);
                $table->unsignedInteger('question_count')->default(0);
                $table->unsignedInteger('sort_order')->default(0);
                $table->text('instructions')->nullable();
                $table->timestamps();

                $table->index(['exam_id', 'section_id']);
                $table->index('mondai_code');
            });
        }

        if (Schema::hasTable('table_center_exam_question')) {
            Schema::table('table_center_exam_question', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_exam_question', 'mondai_id')) {
                    $table->unsignedBigInteger('mondai_id')->nullable()->after('exam_id');
                    $table->foreign('mondai_id')->references('id')->on('table_center_exam_mondai')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_exam_question') && Schema::hasColumn('table_center_exam_question', 'mondai_id')) {
            Schema::table('table_center_exam_question', function (Blueprint $table) {
                $table->dropForeign(['mondai_id']);
                $table->dropColumn('mondai_id');
            });
        }

        Schema::dropIfExists('table_center_exam_mondai');
    }
};
