<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_exam', function (Blueprint $table) {
            $table->unsignedTinyInteger('pct_easy')->default(0)->after('essay_count');
            $table->unsignedTinyInteger('pct_medium')->default(0)->after('pct_easy');
            $table->unsignedTinyInteger('pct_hard')->default(0)->after('pct_medium');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_exam', function (Blueprint $table) {
            $table->dropColumn(['pct_easy', 'pct_medium', 'pct_hard']);
        });
    }
};
