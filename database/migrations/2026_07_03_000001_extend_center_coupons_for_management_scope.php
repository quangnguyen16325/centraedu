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
        if (Schema::hasTable('table_center_coupons') && !Schema::hasColumn('table_center_coupons', 'apply_scope')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->string('apply_scope', 30)->default('all')->after('description');
            });
        }

        if (!Schema::hasTable('table_center_coupon_courses')) {
            Schema::create('table_center_coupon_courses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('coupon_id');
                $table->unsignedBigInteger('khoa_hoc_id');
                $table->timestamps();
                $table->unique(['coupon_id', 'khoa_hoc_id']);
                $table->foreign('coupon_id')->references('id')->on('table_center_coupons')->cascadeOnDelete();
                $table->foreign('khoa_hoc_id')->references('id')->on('table_center_khoa_hoc')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('table_center_coupon_categories')) {
            Schema::create('table_center_coupon_categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('coupon_id');
                $table->unsignedBigInteger('category_id');
                $table->timestamps();
                $table->unique(['coupon_id', 'category_id']);
                $table->foreign('coupon_id')->references('id')->on('table_center_coupons')->cascadeOnDelete();
                $table->foreign('category_id')->references('id')->on('table_center_category')->cascadeOnDelete();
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
        Schema::dropIfExists('table_center_coupon_categories');
        Schema::dropIfExists('table_center_coupon_courses');

        if (Schema::hasTable('table_center_coupons') && Schema::hasColumn('table_center_coupons', 'apply_scope')) {
            Schema::table('table_center_coupons', function (Blueprint $table) {
                $table->dropColumn('apply_scope');
            });
        }
    }
};
