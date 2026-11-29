<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_exam', 'exam_kind')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                $table->enum('exam_kind', ['test', 'practice'])
                    ->default('test')
                    ->after('exam_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('table_center_exam', 'exam_kind')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                $table->dropColumn('exam_kind');
            });
        }
    }
};
