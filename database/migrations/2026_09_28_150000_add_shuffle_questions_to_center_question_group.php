<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_question_group', function (Blueprint $table) {
            $table->boolean('shuffle_questions')->default(false)->after('so_cau_tron');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_question_group', function (Blueprint $table) {
            $table->dropColumn('shuffle_questions');
        });
    }
};
