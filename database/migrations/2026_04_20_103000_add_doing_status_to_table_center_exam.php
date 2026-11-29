<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam')) {
            return;
        }

        Schema::table('table_center_exam', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam', 'doing_status')) {
                $table->string('doing_status', 20)->default('lam_truoc')->after('exam_kind');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam')) {
            return;
        }

        Schema::table('table_center_exam', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam', 'doing_status')) {
                $table->dropColumn('doing_status');
            }
        });
    }
};
