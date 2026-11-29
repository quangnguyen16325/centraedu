<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('table_center_exam_question')) {
            Schema::table('table_center_exam_question', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_exam_question', 'section_code')) {
                    $table->string('section_code', 80)->nullable()->after('exam_id');
                    $table->index(['exam_id', 'section_code']);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_exam_question') && Schema::hasColumn('table_center_exam_question', 'section_code')) {
            Schema::table('table_center_exam_question', function (Blueprint $table) {
                try {
                    $table->dropIndex('table_center_exam_question_exam_id_section_code_index');
                } catch (\Throwable $e) {
                }

                $table->dropColumn('section_code');
            });
        }
    }
};
