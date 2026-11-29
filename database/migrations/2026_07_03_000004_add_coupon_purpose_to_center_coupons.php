<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        if (Schema::hasTable('table_center_coupons') && !Schema::hasColumn('table_center_coupons', 'coupon_purpose')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->string('coupon_purpose', 30)->default('public')->after('code')->index();
            });

            DB::table('table_center_coupons')
                ->where('created_by', 'system:leaderboard')
                ->update(['coupon_purpose' => 'personal_reward']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_coupons') && Schema::hasColumn('table_center_coupons', 'coupon_purpose')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->dropColumn('coupon_purpose');
            });
        }
    }
};
