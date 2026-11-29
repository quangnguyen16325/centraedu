<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add make up session fields to table_center_lich_day.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_lich_day') && !Schema::hasColumn('table_center_lich_day', 'is_bu')) {
            Schema::table('table_center_lich_day', function (Blueprint $table): void {
                $table->boolean('is_bu')->default(false)->after('trang_thai');
                $table->unsignedBigInteger('gv_baonghi_id')->nullable()->after('is_bu');
                $table->index('is_bu');
                $table->index('gv_baonghi_id');
            });
        }
    }

    /**
     * Remove make up session fields from table_center_lich_day.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_lich_day') && Schema::hasColumn('table_center_lich_day', 'is_bu')) {
            Schema::table('table_center_lich_day', function (Blueprint $table): void {
                $table->dropIndex('table_center_lich_day_is_bu_index');
                $table->dropIndex('table_center_lich_day_gv_baonghi_id_index');
                $table->dropColumn(['is_bu', 'gv_baonghi_id']);
            });
        }
    }
};
