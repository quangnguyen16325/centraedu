<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Coupons / Mã giảm giá ───
        if (!Schema::hasTable('table_center_coupons')) {
            Schema::create('table_center_coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->enum('type', ['percent', 'fixed'])->default('percent');
                $table->decimal('value', 12, 2)->default(0); // % or VND amount
                $table->decimal('min_order', 12, 2)->default(0); // minimum order value
                $table->decimal('max_discount', 12, 2)->nullable(); // cap for percent type
                $table->unsignedInteger('max_uses')->default(0); // 0 = unlimited
                $table->unsignedInteger('used_count')->default(0);
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->text('description')->nullable();
                $table->string('created_by', 100)->nullable();
                $table->timestamps();
            });
        }

        // ─── Wishlist / Yêu thích ───
        if (!Schema::hasTable('table_center_wishlist')) {
            Schema::create('table_center_wishlist', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('khoa_hoc_id');
                $table->timestamps();
                $table->unique(['lead_id', 'khoa_hoc_id']);
                $table->foreign('lead_id')->references('id')->on('table_center_leads')->cascadeOnDelete();
                $table->foreign('khoa_hoc_id')->references('id')->on('table_center_khoa_hoc')->cascadeOnDelete();
            });
        }

        // Add discount columns to orders table
        if (Schema::hasTable('table_center_orders') && !Schema::hasColumn('table_center_orders', 'coupon_code')) {
            Schema::table('table_center_orders', function (Blueprint $table) {
                $table->string('coupon_code', 50)->nullable()->after('thanh_toan');
                $table->decimal('discount_amount', 12, 2)->default(0)->after('coupon_code');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_wishlist');
        Schema::dropIfExists('table_center_coupons');

        if (Schema::hasColumn('table_center_orders', 'coupon_code')) {
            Schema::table('table_center_orders', function (Blueprint $table) {
                $table->dropColumn(['coupon_code', 'discount_amount']);
            });
        }
    }
};
