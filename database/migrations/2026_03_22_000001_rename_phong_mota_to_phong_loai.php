<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rename table (if not already renamed)
        if (Schema::hasTable('table_phong_mota') && !Schema::hasTable('table_phong_loai')) {
            Schema::rename('table_phong_mota', 'table_phong_loai');
        }

        // 2. Handle columns: table originally had both 'loaiphong' and 'mota'
        // 'loaiphong' contained the type name, 'mota' contained seat capacity
        // User wants 'loaiphong' renamed to 'mota' (description)
        // Since both exist, we drop the old 'mota' (seat capacity) and rename 'loaiphong' to 'mota'
        if (Schema::hasColumn('table_phong_loai', 'loaiphong') && Schema::hasColumn('table_phong_loai', 'mota')) {
            // Drop the old 'mota' column (was seat capacity, not needed)
            Schema::table('table_phong_loai', function (Blueprint $table) {
                $table->dropColumn('mota');
            });
            // Rename 'loaiphong' to 'mota'
            Schema::table('table_phong_loai', function (Blueprint $table) {
                $table->renameColumn('loaiphong', 'mota');
            });
        } elseif (Schema::hasColumn('table_phong_loai', 'loaiphong') && !Schema::hasColumn('table_phong_loai', 'mota')) {
            Schema::table('table_phong_loai', function (Blueprint $table) {
                $table->renameColumn('loaiphong', 'mota');
            });
        }

        // 3. Add is_phong_lab column
        if (!Schema::hasColumn('table_phong_loai', 'is_phong_lab')) {
            Schema::table('table_phong_loai', function (Blueprint $table) {
                $table->boolean('is_phong_lab')->default(false)->after('mota');
            });
        }

        // 4. Set is_phong_lab = true for IDs 3, 4, 5, 7
        DB::table('table_phong_loai')
            ->whereIn('id', [3, 4, 5, 7])
            ->update(['is_phong_lab' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('table_phong_loai', 'is_phong_lab')) {
            Schema::table('table_phong_loai', function (Blueprint $table) {
                $table->dropColumn('is_phong_lab');
            });
        }

        if (Schema::hasColumn('table_phong_loai', 'mota') && !Schema::hasColumn('table_phong_loai', 'loaiphong')) {
            Schema::table('table_phong_loai', function (Blueprint $table) {
                $table->renameColumn('mota', 'loaiphong');
            });
        }

        if (Schema::hasTable('table_phong_loai') && !Schema::hasTable('table_phong_mota')) {
            Schema::rename('table_phong_loai', 'table_phong_mota');
        }
    }
};
