<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
            $table->json('manual_grades')->nullable()->after('mc_score_earned');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_quiz_attempt', function (Blueprint $table) {
            $table->dropColumn('manual_grades');
        });
    }
};
