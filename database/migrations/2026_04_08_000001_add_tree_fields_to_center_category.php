<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_category', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_category', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('table_center_category', 'icon')) {
                $table->string('icon', 255)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('table_center_category', 'mo_ta')) {
                $table->text('mo_ta')->nullable()->after('icon');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_category', function (Blueprint $table) {
            $table->dropColumn(['parent_id', 'icon', 'mo_ta']);
        });
    }
};
