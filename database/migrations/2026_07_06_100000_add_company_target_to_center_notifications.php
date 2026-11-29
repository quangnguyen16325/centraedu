<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_notification', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_notification', 'dn_id')) {
                $table->unsignedBigInteger('dn_id')->nullable()->after('gv_id');
            }

            if (!Schema::hasColumn('table_center_notification', 'app_push_sent_count')) {
                $table->unsignedInteger('app_push_sent_count')->default(0)->after('zalo_sent_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_notification', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_notification', 'dn_id')) {
                $table->dropColumn('dn_id');
            }

            if (Schema::hasColumn('table_center_notification', 'app_push_sent_count')) {
                $table->dropColumn('app_push_sent_count');
            }
        });
    }
};
