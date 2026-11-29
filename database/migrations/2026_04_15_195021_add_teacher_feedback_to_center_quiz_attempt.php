<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
            $table->text('teacher_feedback')->nullable()->after('manual_grades');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
            $table->dropColumn('teacher_feedback');
        });
    }
};