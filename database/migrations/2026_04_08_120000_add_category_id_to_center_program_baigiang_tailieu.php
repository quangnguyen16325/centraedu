<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['table_center_program', 'table_center_baigiang', 'table_center_tailieu'] as $table) {
            if (!Schema::hasTable($table) || Schema::hasColumn($table, 'category_id')) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->unsignedBigInteger('category_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        foreach (['table_center_program', 'table_center_baigiang', 'table_center_tailieu'] as $table) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'category_id')) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropIndex(['category_id']);
                $blueprint->dropColumn('category_id');
            });
        }
    }
};
