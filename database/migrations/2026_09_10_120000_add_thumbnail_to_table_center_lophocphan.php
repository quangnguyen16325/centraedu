<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add the thumbnail column to center classes.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_lophocphan')
            || Schema::hasColumn('table_center_lophocphan', 'thumbnail')) {
            return;
        }

        Schema::table('table_center_lophocphan', function (Blueprint $table): void {
            $table->string('thumbnail', 500)->nullable()->after('cau_hinh_video');
        });
    }

    /**
     * Remove the thumbnail column from center classes.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_lophocphan')
            || !Schema::hasColumn('table_center_lophocphan', 'thumbnail')) {
            return;
        }

        Schema::table('table_center_lophocphan', function (Blueprint $table): void {
            $table->dropColumn('thumbnail');
        });
    }
};
