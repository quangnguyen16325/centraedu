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
        if (Schema::hasTable('table_center_quy_dinh_gv')) {
            Schema::table('table_center_quy_dinh_gv', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_quy_dinh_gv', 'file_path')) {
                    $table->string('file_path', 500)->nullable()->after('is_active');
                }

                if (!Schema::hasColumn('table_center_quy_dinh_gv', 'file_name')) {
                    $table->string('file_name', 255)->nullable()->after('file_path');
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
        if (Schema::hasTable('table_center_quy_dinh_gv')) {
            Schema::table('table_center_quy_dinh_gv', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_quy_dinh_gv', 'file_path')) {
                    $table->dropColumn('file_path');
                }

                if (Schema::hasColumn('table_center_quy_dinh_gv', 'file_name')) {
                    $table->dropColumn('file_name');
                }
            });
        }
    }
};
