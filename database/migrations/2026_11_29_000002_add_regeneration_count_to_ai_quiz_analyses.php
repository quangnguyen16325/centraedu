<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_ai_quiz_analyses') && !Schema::hasColumn('table_center_ai_quiz_analyses', 'regeneration_count')) {
            Schema::table('table_center_ai_quiz_analyses', function (Blueprint $table) {
                $table->unsignedSmallInteger('regeneration_count')->default(0)->after('model_used');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_ai_quiz_analyses') && Schema::hasColumn('table_center_ai_quiz_analyses', 'regeneration_count')) {
            Schema::table('table_center_ai_quiz_analyses', function (Blueprint $table) {
                $table->dropColumn('regeneration_count');
            });
        }
    }
};
