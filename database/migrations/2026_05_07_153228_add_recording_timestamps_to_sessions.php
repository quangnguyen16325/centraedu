<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_online_session', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_online_session', 'recording_timestamps')) {
                $table->json('recording_timestamps')->nullable()->after('recording_url')->comment('Store video markers/chapters');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_online_session', function (Blueprint $table) {
            $table->dropColumn('recording_timestamps');
        });
    }
};
