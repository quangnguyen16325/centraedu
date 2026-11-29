<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_coupons') && !Schema::hasColumn('table_center_coupons', 'assigned_masv')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->string('assigned_masv', 20)->nullable()->after('created_by')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_coupons') && Schema::hasColumn('table_center_coupons', 'assigned_masv')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->dropColumn('assigned_masv');
            });
        }
    }
};
