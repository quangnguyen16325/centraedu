<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Rename column
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $table->renameColumn('duration_minutes', 'duration_seconds');
        });

        // Step 2: Convert existing minute values → seconds
        DB::table('table_center_baigiang')
            ->where('duration_seconds', '>', 0)
            ->update(['duration_seconds' => DB::raw('duration_seconds * 60')]);

        // Also rename in lesson_contents if the column exists
        if (Schema::hasColumn('table_center_lesson_contents', 'duration_minutes')) {
            Schema::table('table_center_lesson_contents', function (Blueprint $table) {
                $table->renameColumn('duration_minutes', 'duration_seconds');
            });

            DB::table('table_center_lesson_contents')
                ->where('duration_seconds', '>', 0)
                ->update(['duration_seconds' => DB::raw('duration_seconds * 60')]);
        }
    }

    public function down(): void
    {
        // Convert seconds back to minutes first
        DB::table('table_center_baigiang')
            ->where('duration_seconds', '>', 0)
            ->update(['duration_seconds' => DB::raw('FLOOR(duration_seconds / 60)')]);

        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $table->renameColumn('duration_seconds', 'duration_minutes');
        });

        if (Schema::hasColumn('table_center_lesson_contents', 'duration_seconds')) {
            DB::table('table_center_lesson_contents')
                ->where('duration_seconds', '>', 0)
                ->update(['duration_seconds' => DB::raw('FLOOR(duration_seconds / 60)')]);

            Schema::table('table_center_lesson_contents', function (Blueprint $table) {
                $table->renameColumn('duration_seconds', 'duration_minutes');
            });
        }
    }
};
