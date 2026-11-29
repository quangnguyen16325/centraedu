<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam')) {
            return;
        }

        Schema::table('table_center_exam', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam', 'question_generation_mode')) {
                $table->string('question_generation_mode', 30)
                    ->default('fixed')
                    ->after('structure_mode');
            }

            if (!Schema::hasColumn('table_center_exam', 'audience_mode')) {
                $table->string('audience_mode', 30)
                    ->default('student_only')
                    ->after('doing_status');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam')) {
            return;
        }

        Schema::table('table_center_exam', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam', 'audience_mode')) {
                $table->dropColumn('audience_mode');
            }
        });
    }
};
