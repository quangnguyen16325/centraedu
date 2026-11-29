<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add masv column to wishlist table for student portal
        if (Schema::hasTable('table_center_wishlist') && !Schema::hasColumn('table_center_wishlist', 'masv')) {
            Schema::table('table_center_wishlist', function (Blueprint $table) {
                $table->string('masv', 20)->nullable()->after('lead_id');
                $table->index('masv');
            });
            // Drop the unique constraint on lead_id+khoa_hoc_id if exists, add new one
            try {
                Schema::table('table_center_wishlist', function (Blueprint $table) {
                    $table->dropUnique(['lead_id', 'khoa_hoc_id']);
                });
            } catch (\Exception $e) {}
            // Make lead_id nullable since students use masv
            Schema::table('table_center_wishlist', function (Blueprint $table) {
                $table->unsignedBigInteger('lead_id')->nullable()->change();
            });
        }

        // Add masv column to reviews table for student portal
        if (Schema::hasTable('table_center_reviews') && !Schema::hasColumn('table_center_reviews', 'masv')) {
            Schema::table('table_center_reviews', function (Blueprint $table) {
                $table->string('masv', 20)->nullable()->after('lead_id');
                $table->index('masv');
            });
            // Drop the unique constraint on lead_id+khoa_hoc_id if exists
            try {
                Schema::table('table_center_reviews', function (Blueprint $table) {
                    $table->dropUnique(['lead_id', 'khoa_hoc_id']);
                });
            } catch (\Exception $e) {}
            // Make lead_id nullable since students use masv
            Schema::table('table_center_reviews', function (Blueprint $table) {
                $table->unsignedBigInteger('lead_id')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('table_center_wishlist', 'masv')) {
            Schema::table('table_center_wishlist', function (Blueprint $table) {
                $table->dropIndex(['masv']);
                $table->dropColumn('masv');
            });
        }
        if (Schema::hasColumn('table_center_reviews', 'masv')) {
            Schema::table('table_center_reviews', function (Blueprint $table) {
                $table->dropIndex(['masv']);
                $table->dropColumn('masv');
            });
        }
    }
};
