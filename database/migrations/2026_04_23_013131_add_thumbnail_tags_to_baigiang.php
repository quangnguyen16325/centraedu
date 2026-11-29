<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $table->string('thumbnail', 500)->nullable()->after('file_name');
            $table->string('tags', 500)->nullable()->after('thumbnail');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $table->dropColumn(['thumbnail', 'tags']);
        });
    }
};
