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
        Schema::table('table_center_quiz_question', function (Blueprint $table) {
            $table->longText('options_json')->nullable()->after('points');
            $table->unsignedBigInteger('parent_id')->nullable()->after('id')->index();
        });

        Schema::table('table_center_exam_question', function (Blueprint $table) {
            $table->longText('options_json')->nullable()->after('points');
            $table->unsignedBigInteger('parent_id')->nullable()->after('id')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_quiz_question', function (Blueprint $table) {
            $table->dropColumn(['options_json', 'parent_id']);
        });

        Schema::table('table_center_exam_question', function (Blueprint $table) {
            $table->dropColumn(['options_json', 'parent_id']);
        });
    }
};
