<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('table_center_exam')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_exam', 'exam_mode')) {
                    $table->string('exam_mode', 30)->default('standard_exam')->after('exam_kind');
                    $table->index('exam_mode');
                }

                if (!Schema::hasColumn('table_center_exam', 'language_code')) {
                    $table->string('language_code', 10)->nullable()->after('exam_mode');
                    $table->index('language_code');
                }

                if (!Schema::hasColumn('table_center_exam', 'framework_code')) {
                    $table->string('framework_code', 50)->nullable()->after('language_code');
                    $table->index('framework_code');
                }

                if (!Schema::hasColumn('table_center_exam', 'level_code')) {
                    $table->string('level_code', 50)->nullable()->after('framework_code');
                }

                if (!Schema::hasColumn('table_center_exam', 'structure_mode')) {
                    $table->string('structure_mode', 20)->default('manual')->after('level_code');
                }

                if (!Schema::hasColumn('table_center_exam', 'config_json')) {
                    $table->json('config_json')->nullable()->after('structure_mode');
                }
            });
        }

        if (!Schema::hasTable('table_center_exam_section')) {
            Schema::create('table_center_exam_section', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_id')->constrained('table_center_exam')->cascadeOnDelete();
                $table->string('section_code', 80)->nullable();
                $table->string('section_name', 255);
                $table->string('skill_code', 50)->nullable();
                $table->string('question_bucket', 20)->default('objective');
                $table->unsignedInteger('question_count')->default(0);
                $table->decimal('section_score', 6, 2)->default(0);
                $table->unsignedInteger('duration_minutes')->nullable();
                $table->string('language_code', 10)->nullable();
                $table->json('question_types_json')->nullable();
                $table->json('selection_rules_json')->nullable();
                $table->text('instructions')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['exam_id', 'sort_order']);
                $table->index('skill_code');
                $table->index('question_bucket');
                $table->index('language_code');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_exam_section')) {
            Schema::dropIfExists('table_center_exam_section');
        }

        if (Schema::hasTable('table_center_exam')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                foreach (['framework_code', 'language_code', 'exam_mode'] as $indexColumn) {
                    $indexName = 'table_center_exam_' . $indexColumn . '_index';

                    if (Schema::hasColumn('table_center_exam', $indexColumn)) {
                        try {
                            $table->dropIndex($indexName);
                        } catch (\Throwable $e) {
                        }
                    }
                }

                $dropColumns = [];

                foreach (['exam_mode', 'language_code', 'framework_code', 'level_code', 'structure_mode', 'config_json'] as $column) {
                    if (Schema::hasColumn('table_center_exam', $column)) {
                        $dropColumns[] = $column;
                    }
                }

                if (!empty($dropColumns)) {
                    $table->dropColumn($dropColumns);
                }
            });
        }
    }
};
