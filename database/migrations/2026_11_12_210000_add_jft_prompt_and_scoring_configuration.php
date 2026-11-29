<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add optional prompt translations and JFT scoring configuration.
     *
     * @return void
     */
    public function up(): void
    {
        foreach (['table_center_question_bank', 'table_center_exam_question'] as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->longText('content_translations_json')->nullable();
            });
        }

        Schema::table('table_center_exam_mondai', function (Blueprint $table): void {
            $table->text('question_points_json')->nullable();
        });
        Schema::table('table_center_exam_section', function (Blueprint $table): void {
            $table->string('prompt_language_code', 5)->nullable();
        });
    }

    /**
     * Remove optional JFT configuration fields.
     *
     * @return void
     */
    public function down(): void
    {
        foreach (['table_center_question_bank', 'table_center_exam_question'] as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->dropColumn('content_translations_json');
            });
        }

        Schema::table('table_center_exam_mondai', function (Blueprint $table): void {
            $table->dropColumn('question_points_json');
        });
        Schema::table('table_center_exam_section', function (Blueprint $table): void {
            $table->dropColumn('prompt_language_code');
        });
    }
};
