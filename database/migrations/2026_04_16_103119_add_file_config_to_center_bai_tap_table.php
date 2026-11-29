<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_bai_tap', 'max_file_size')) {
                $table->integer('max_file_size')->nullable()->comment('Max file size in KB, null = use system default');
            }

            if (!Schema::hasColumn('table_center_bai_tap', 'allowed_file_types')) {
                $table->string('allowed_file_types')->nullable()->comment('Comma-separated allowed file extensions, null = use system default');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_bai_tap', 'max_file_size')) {
                $table->dropColumn('max_file_size');
            }

            if (Schema::hasColumn('table_center_bai_tap', 'allowed_file_types')) {
                $table->dropColumn('allowed_file_types');
            }
        });
    }
};
