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
        Schema::table('table_center_program', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_program', 'thumbnail_url')) {
                $table->dropColumn('thumbnail_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_program', 'thumbnail_url')) {
                $table->string('thumbnail_url', 500)->nullable();
            }
        });
    }
};
