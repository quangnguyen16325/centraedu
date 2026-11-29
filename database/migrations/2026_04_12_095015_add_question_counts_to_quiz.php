<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_quiz', function (Blueprint $table) {
            $table->integer('mc_count')->default(0)->after('multiple_choice_score');
            $table->integer('essay_count')->default(0)->after('essay_score');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_quiz', function (Blueprint $table) {
            $table->dropColumn(['mc_count', 'essay_count']);
        });
    }
};
