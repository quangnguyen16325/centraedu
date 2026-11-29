<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('table_center_notification') || Schema::hasColumn('table_center_notification', 'link_url')) {
            return;
        }

        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->string('link_url', 500)->nullable()->after('content');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('table_center_notification', 'link_url')) {
            return;
        }

        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->dropColumn('link_url');
        });
    }
};
