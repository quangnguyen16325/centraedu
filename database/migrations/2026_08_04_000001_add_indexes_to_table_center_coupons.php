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
        if (Schema::hasTable('table_center_coupons')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_coupons', 'coupon_purpose') && Schema::hasColumn('table_center_coupons', 'is_active')) {
                    $table->index(['coupon_purpose', 'is_active'], 'idx_coupons_purpose_active');
                }

                if (Schema::hasColumn('table_center_coupons', 'code') && Schema::hasColumn('table_center_coupons', 'is_active')) {
                    $table->index(['code', 'is_active'], 'idx_coupons_code_active');
                }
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
        if (Schema::hasTable('table_center_coupons')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->dropIndex('idx_coupons_purpose_active');
                $table->dropIndex('idx_coupons_code_active');
            });
        }
    }
};
