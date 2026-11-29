<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {

            if (!Schema::hasColumn('table_center_baigiang', 'storage_type')) {
                $table->string('storage_type', 50)->nullable()->default('public')->after('category_id');
            }

            if (!Schema::hasColumn('table_center_baigiang', 'r2_key')) {
                $table->string('r2_key', 255)->nullable()->after('storage_type');
            }

        });
    }

    public function down(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $table->dropColumn(['storage_type', 'r2_key']);
        });
    }
};
