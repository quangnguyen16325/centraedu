<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Preserve the time selected for homework assignment and deadline.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_bai_tap')) {
            return;
        }

        Schema::table('table_center_bai_tap', function (Blueprint $table): void {
            $table->dateTime('ngay_giao')->nullable()->change();
            $table->dateTime('han_nop')->nullable()->change();
        });
    }

    /**
     * Restore the original date-only columns.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_bai_tap')) {
            return;
        }

        Schema::table('table_center_bai_tap', function (Blueprint $table): void {
            $table->date('ngay_giao')->nullable()->change();
            $table->date('han_nop')->nullable()->change();
        });
    }
};
