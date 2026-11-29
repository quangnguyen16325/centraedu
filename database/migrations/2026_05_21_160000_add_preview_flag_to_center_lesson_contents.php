<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add per-lesson free demo flag.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_lesson_contents', 'cho_phep_xem_truoc')) {
            Schema::table('table_center_lesson_contents', function (Blueprint $table) {
                $table->boolean('cho_phep_xem_truoc')->default(false)->after('is_active');
            });
        }
    }

    /**
     * Remove per-lesson free demo flag.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasColumn('table_center_lesson_contents', 'cho_phep_xem_truoc')) {
            Schema::table('table_center_lesson_contents', function (Blueprint $table) {
                $table->dropColumn('cho_phep_xem_truoc');
            });
        }
    }
};
