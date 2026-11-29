<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam')) {
            return;
        }

        if (!Schema::hasColumn('table_center_exam', 'category_id')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable()->after('center_lhp_id');
                $table->foreign('category_id')->references('id')->on('table_center_category')->nullOnDelete();
            });
        }

        $this->dropForeignIfExists('table_center_exam', 'table_center_exam_center_lhp_id_foreign');
        $this->dropIndexIfExists('table_center_exam', 'table_center_exam_center_lhp_id_index');

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement('ALTER TABLE table_center_exam MODIFY center_lhp_id BIGINT UNSIGNED NULL');
        }

        Schema::table('table_center_exam', function (Blueprint $table) {
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam')) {
            return;
        }

        $this->dropForeignIfExists('table_center_exam', 'table_center_exam_category_id_foreign');
        $this->dropIndexIfExists('table_center_exam', 'table_center_exam_category_id_index');

        if (Schema::hasColumn('table_center_exam', 'category_id')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                $table->dropColumn('category_id');
            });
        }

        $this->dropForeignIfExists('table_center_exam', 'table_center_exam_center_lhp_id_foreign');
        $this->dropIndexIfExists('table_center_exam', 'table_center_exam_center_lhp_id_index');

        $fallbackLhpId = DB::table('table_center_lophocphan')->orderBy('id')->value('id');

        if ($fallbackLhpId === null) {
            return;
        }

        DB::table('table_center_exam')->whereNull('center_lhp_id')->update(['center_lhp_id' => $fallbackLhpId]);
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement('ALTER TABLE table_center_exam MODIFY center_lhp_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('table_center_exam', function (Blueprint $table) {
            $table->foreign('center_lhp_id')->references('id')->on('table_center_lophocphan')->cascadeOnDelete();
        });
    }

    private function dropForeignIfExists(string $table, string $foreignName): void
    {
        try {
            Schema::table($table, function (Blueprint $blueprint) use ($foreignName) {
                $blueprint->dropForeign($foreignName);
            });
        } catch (Throwable) {
            // Ignore when the foreign key is already missing.
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        try {
            Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
                $blueprint->dropIndex($indexName);
            });
        } catch (Throwable) {
            // Ignore when the index is already missing.
        }
    }
};
