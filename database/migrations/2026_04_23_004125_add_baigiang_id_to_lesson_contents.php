<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_lesson_contents', function (Blueprint $table) {
            $table->unsignedBigInteger('baigiang_id')->nullable()->after('content_url');
            $table->index('baigiang_id');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_lesson_contents', function (Blueprint $table) {
            $table->dropIndex(['baigiang_id']);
            $table->dropColumn('baigiang_id');
        });
    }
};
