<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return;
        }

        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam_attempt', 'section_state_json')) {
                $table->json('section_state_json')->nullable()->after('answers');
            }
        });
    }

    /**
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return;
        }

        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam_attempt', 'section_state_json')) {
                $table->dropColumn('section_state_json');
            }
        });
    }
};
