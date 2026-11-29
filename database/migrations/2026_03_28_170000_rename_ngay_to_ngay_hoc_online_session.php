<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The migration originally defined the column as 'ngay',
        // but all application code uses 'ngay_hoc'. Rename for consistency.
        if (Schema::hasColumn('table_center_online_session', 'ngay') &&
            !Schema::hasColumn('table_center_online_session', 'ngay_hoc')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->renameColumn('ngay', 'ngay_hoc');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('table_center_online_session', 'ngay_hoc')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->renameColumn('ngay_hoc', 'ngay');
            });
        }
    }
};
